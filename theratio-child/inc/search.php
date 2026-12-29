<?php
defined('ABSPATH') || exit;

function kt26_keyword($value) {
    return is_string($value) ? trim(wp_html_excerpt(sanitize_text_field($value),100,'')) : '';
}

function kt26_search_args($term) {
    $types = array_values(array_filter(['post','page','ot_portfolio'],function ($type) {
        return post_type_exists($type) && is_post_type_viewable($type);
    }));
    return ['kt26_public'=>true,'s'=>$term,'post_type'=>$types,'post_status'=>'publish',
        'ignore_sticky_posts'=>true,'has_password'=>false,'posts_per_page'=>12];
}

add_action('pre_get_posts',function ($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_search() || $query->is_feed()
        || ($_GET['ktstudio'] ?? '') !== '1' || !kt26_ready() || !kt26_config('search')['enabled']) return;
    foreach (kt26_search_args(kt26_keyword($query->get('s'))) as $key=>$value) $query->set($key,$value);
});

// Look up only public portfolio fields by post ID. Keep WordPress visibility clauses.
add_filter('posts_search',function ($sql,$query) {
    if (!$query->get('kt26_public')) return $sql;
    global $wpdb;
    if ($query->get('s') === '') return ' AND 1=0 ';
    $like = '%'.$wpdb->esc_like($query->get('s')).'%';
    $p = $wpdb->posts;
    return $wpdb->prepare(" AND $p.post_password = '' AND $p.post_status = 'publish'
        AND ($p.post_title LIKE %s OR $p.post_excerpt LIKE %s OR $p.post_content LIKE %s
        OR ($p.post_type = 'ot_portfolio' AND EXISTS (
            SELECT 1 FROM $wpdb->postmeta pm WHERE pm.post_id = $p.ID
            AND pm.meta_key IN ('kt26_description','kt26_place','kt26_designer') AND pm.meta_value LIKE %s
        ))) ",$like,$like,$like,$like);
},10,2);

add_filter('posts_orderby',function ($sql,$query) {
    if (!$query->get('kt26_public')) return $sql;
    global $wpdb;
    $p = $wpdb->posts;
    $like = '%'.$wpdb->esc_like($query->get('s')).'%';
    return $wpdb->prepare("CASE WHEN $p.post_type='ot_portfolio' AND $p.post_title LIKE %s THEN 0
        WHEN $p.post_title LIKE %s THEN 1 ELSE 2 END, $p.post_date DESC, $p.ID DESC",$like,$like);
},10,2);

function kt26_hit($post) {
    if ($post->post_password !== '' || !is_post_publicly_viewable($post)) return;
    $type = ['post'=>'Bài viết','page'=>'Trang','ot_portfolio'=>'Dự án'][$post->post_type] ?? '';
    if (!$type) return;
    echo '<a class="kt-hit" href="'.esc_url(get_permalink($post)).'">'.get_the_post_thumbnail($post,'thumbnail').
        '<span><small>'.esc_html($type).'</small>'.esc_html(get_the_title($post) ?: 'Chưa đặt tiêu đề').'</span></a>';
}

add_action('rest_api_init',function () {
    register_rest_route('kt26/v1','/search',[
        'methods'=>'GET','permission_callback'=>'__return_true',
        'callback'=>function ($request) {
            if (!kt26_ready()) return [];
            $cfg = kt26_config('search');
            $term = kt26_keyword($request->get_param('q'));
            if (!$cfg['enabled'] || !$cfg['live'] || !preg_match('/^.{2}/u',$term)) return [];
            $args = kt26_search_args($term);
            $args['posts_per_page'] = 6;
            $args['no_found_rows'] = true;
            $results = new WP_Query($args);
            ob_start();
            foreach ($results->posts as $post) kt26_hit($post);
            if (!$results->posts) echo '<p>Không tìm thấy kết quả.</p>';
            return ['html'=>ob_get_clean()];
        }
    ]);
});
