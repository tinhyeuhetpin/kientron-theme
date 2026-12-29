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
        $terms = kt26_project_filters($warnings);
        $cat = kt26_number('ktcat');
        if (!isset($terms[$cat])) $cat = 0;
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

// Read raw IDs so unpublished or deleted selections remain diagnosable.
function kt26_slides(&$issues) {
    $issues = $slides = $seen = [];
    $ids = get_field('kt26_hero_projects','option',false) ?: get_field('kt26_featured','option',false);
    foreach ((array)$ids as $raw) {
        if (!$raw) continue;
        $id = absint($raw);
        $post = $id ? get_post($id) : null;
        if (!$post || $post->post_type !== 'ot_portfolio' || !post_type_exists('ot_portfolio')) $error = 'Không tìm thấy công trình';
        elseif (isset($seen[$id])) $error = 'Trùng dự án';
        elseif ($post->post_status !== 'publish') $error = 'Chưa xuất bản';
        elseif ($post->post_password !== '') $error = 'Có mật khẩu';
        elseif (!($url = esc_url_raw(get_permalink($id),['http','https']))) $error = 'Thiếu liên kết';
        elseif (!($image = get_post_thumbnail_id($id)) || !wp_attachment_is_image($image) || !wp_get_attachment_image_src($image,'full')) $error = 'Thiếu ảnh đại diện';
        else {
            $title = get_the_title($id) ?: 'Dự án #'.$id;
            $slides[] = compact('id','url','image','title');
            $seen[$id] = true;
            if (count($slides) === 3) break;
            continue;
        }
        $issues[] = '#'.$id.' '.($post->post_title ?? '').' — '.$error;
    }
    return $slides;
}

function kt26_value_index($title,$position) {
    $titles = ['Thấu hiểu để kiến tạo','Mỗi công trình, một câu chuyện','Đơn giản nhưng không đơn điệu','Hoàn thiện để tạo giá trị'];
    $index = array_search(trim($title),$titles,true);
    return $index === false ? $position : $index;
}

function kt26_default_label($index) {
    return ['Kiến tạo','Khởi ý','Tinh giản','Vẹn tròn'][$index] ?? '';
}

// Populate the editor before sorting, leaving stored values untouched until Save.
add_filter('acf/prepare_field/key=field_kt26_values',function ($field) {
    $position = 0;
    foreach ($field['value'] ?: [] as $key=>$row) {
        if (empty($row['field_kt26_values_label'])) {
            $index = kt26_value_index($row['field_kt26_values_title'] ?? '',$position);
            $field['value'][$key]['field_kt26_values_label'] = kt26_default_label($index);
        }
        $position++;
    }
    return $field;
});

function kt26_project_filters(&$warnings) {
    $warnings = $ordered = [];
    if (!is_object_in_taxonomy('ot_portfolio','portfolio_cat')) {
        $warnings[] = 'Thiếu portfolio_cat';
        return [];
    }
    $terms = get_terms(['taxonomy'=>'portfolio_cat','hide_empty'=>false,'orderby'=>'term_id']);
    if (is_wp_error($terms)) {
        $warnings[] = $terms->get_error_message();
        return [];
    }
    $by_id = array_column($terms,null,'term_id');
    $selected = kt26_opt('project_filters');
    if ($selected) {
        foreach ($selected as $row) {
            $id = (int)($row['kt26_filter_term'] ?? 0);
            if (!$id || !isset($by_id[$id]) || isset($ordered[$id])) {
                $warnings[] = 'Danh mục bị trùng hoặc không tồn tại #'.$id;
                continue;
            }
            $ordered[$id] = ($row['kt26_filter_label'] ?? '') ?: $by_id[$id]->name;
        }
    } else {
        foreach (['Nhà ở'=>['nha-o'],'Nội thất'=>['noi-that'],'Công trình dịch vụ'=>['cong-trinh-dich-vu','dich-vu'],
            'Công trình cảnh quan'=>['cong-trinh-canh-quan','canh-quan']] as $label=>$slugs) {
            $matches = array_filter($terms,function ($term) use ($slugs) {
                return in_array($term->slug,$slugs,true) || in_array(sanitize_title($term->name),$slugs,true);
            });
            if (count($matches) !== 1) $warnings[] = 'Cần chọn danh mục cho '.$label;
            else $ordered[reset($matches)->term_id] = $label;
        }
        // Preserve access to existing non-standard categories.
        foreach ($terms as $term) {
            if ($term->count && !isset($ordered[$term->term_id])) $ordered[$term->term_id] = $term->name;
        }
    }
    return array_filter($ordered, function ($label) { return strtolower(trim($label)) !== 'all'; });
}
