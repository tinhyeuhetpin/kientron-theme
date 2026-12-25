<?php
defined('ABSPATH') || exit;

function kt26_picture($id, $size = 'large') {
    if ($id) echo wp_get_attachment_image((int) $id, $size);
}

function kt26_social($rail = false) {
    $channels = $rail ? ['email'=>'Email','facebook'=>'Facebook','instagram'=>'Instagram']
                      : ['zalo'=>'Zalo','facebook'=>'Facebook','tiktok'=>'TikTok','instagram'=>'Instagram'];
    echo '<div class="kt-social">';
    foreach ($channels as $key => $label) {
        if ($value = kt26_opt($key)) {
            echo '<a href="'.esc_url(($key === 'email' ? 'mailto:' : '').$value).'">'.esc_html($label).'</a>';
        }
    }
    echo '</div>';
}

function kt26_contact() {
    if ($address = kt26_opt('address')) echo '<p>⌖ '.esc_html($address).'</p>';
    foreach (['email'=>'mailto:', 'phone'=>'tel:'] as $key => $prefix) {
        if ($value = kt26_opt($key)) {
            $target = $key === 'phone' ? preg_replace('/[^+0-9]/', '', $value) : $value;
            echo '<a href="'.esc_url($prefix.$target).'">'.($key === 'phone' ? '☏ ' : '✉ ').esc_html($value).'</a>';
        }
    }
}

function kt26_cards($key, $heading, $caption = '') {
    $rows = kt26_opt($key);
    if (!$rows) return;
    $prefix = 'kt26_'.$key.'_';
    require dirname(__DIR__).'/parts/cards.php';
}

function kt26_projects($mode) {
    if (!post_type_exists('ot_portfolio')) {
        echo '<p>Dự án đang được cập nhật.</p>';
        return;
    }
    $args = ['post_type'=>'ot_portfolio', 'post_status'=>'publish', 'posts_per_page'=>3,
             'orderby'=>['date'=>'DESC','ID'=>'DESC'], 'no_found_rows'=>true];
    if ($mode === 'featured') {
        $args['posts_per_page'] = 4;
        if ($ids = kt26_opt('featured')) {
            $args['post__in'] = array_map('absint', $ids);
            $args['orderby'] = 'post__in';
        }
    } elseif ($mode === 'list') {
        $base = get_permalink(get_queried_object_id());
        $terms = is_object_in_taxonomy('ot_portfolio','portfolio_cat')
            ? get_terms(['taxonomy'=>'portfolio_cat']) : [];
        if (is_wp_error($terms)) $terms = [];
        $cat = kt26_number('ktcat');
        if (!in_array($cat, array_column($terms, 'term_id'), true)) $cat = 0;
        if ($cat) $args['tax_query'] = [['taxonomy'=>'portfolio_cat','terms'=>[$cat],'field'=>'term_id']];
        $args['posts_per_page'] = 9;
        $args['paged'] = max(1, kt26_number('ktpg'));
        $args['no_found_rows'] = false;
    }
    $query = new WP_Query($args);
    require dirname(__DIR__).'/parts/grid.php';
}

function kt26_number($key) {
    $raw = $_GET[$key] ?? '';
    return is_string($raw) && preg_match('/^[0-9]{1,10}$/D', $raw) ? (int) $raw : 0;
}
