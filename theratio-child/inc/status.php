<?php
defined('ABSPATH') || exit;

function kt26_front_ready() {
    $home = kt26_mapping()['home'];
    return !$home['error'] && get_option('show_on_front') === 'page' && (int)get_option('page_on_front') === $home['id'];
}

add_action('admin_notices', function () {
    if (!current_user_can('manage_options')) return;
    if (!kt26_front_ready()) {
        $reason = !kt26_ready() ? 'Cần kích hoạt ACF Pro' : (kt26_mapping()['home']['error'] ?: 'Trang chủ tĩnh chưa khớp');
        echo '<div class="notice notice-warning"><p><strong>Kiến Tròn Studio · '.esc_html($reason).'</strong> — Trang chủ có thể vẫn dùng giao diện cũ. <a href="'.esc_url(kt26_admin_link('setup')).'">Thiết lập giao diện Kiến Tròn</a></p></div>';
    } elseif (!kt26_opt('intro') && !kt26_opt('hero')) {
        echo '<div class="notice notice-warning"><p>Studio đã gán trang chủ nhưng thiếu lời mở đầu và ảnh. <a href="'.esc_url(kt26_admin_link('setup')).'">Nhập nội dung mẫu</a></p></div>';
    } else {
        foreach (kt26_mapping() as $page) {
            if ($page['id'] && $page['error']) {
                echo '<div class="notice notice-warning"><p>Kiến Tròn · '.esc_html($page['error']).' <a href="'.esc_url(kt26_admin_link('status')).'">Kiểm tra hệ thống</a></p></div>';
                break;
            }
        }
    }
});
function kt26_status() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>Kiểm tra Kiến Tròn</h1>';
    wp_enqueue_script('kt26-status',get_stylesheet_directory_uri().'/status.js',[],'1.3.0',true);
    echo '<p>Trang chủ thực tế #'.(int)get_option('page_on_front').' · Trang bài viết #'.(int)get_option('page_for_posts').' · '.esc_html(get_option('show_on_front')).'</p>';
    echo '<button type="button" class="button" id="kt26-verify" data-url="'.esc_url(home_url('/')).'">Kiểm tra HTML khách</button> <span id="kt26-result" role="status"></span>';
    if (kt26_ready()) {
        kt26_project_filters($warnings);
        foreach ($warnings as $warning) echo '<p>'.esc_html($warning).' · Kiến Tròn Studio → Dự án</p>';
        $slides = kt26_slides($issues);
        echo '<h2>Dự án đầu trang · '.count($slides).'/3</h2>';
        foreach ($issues as $issue) echo '<p>'.esc_html($issue).'</p>';
        if (count($slides)<3) echo '<p>Chưa đủ ba dự án hợp lệ. Kiểm tra Trang chủ → Dự án đầu trang hoặc Dự án → Dự án nổi bật.</p>';
    }
    $map = kt26_mapping();
    $checks = [
        'ACF Pro' => kt26_ready(),
        'Loại bài ot_portfolio' => post_type_exists('ot_portfolio'),
        'Bộ lọc portfolio_cat' => is_object_in_taxonomy('ot_portfolio', 'portfolio_cat'),
        'Chi tiết dự án' => kt26_opt('single'),
        'Contact Form 7' => shortcode_exists('contact-form-7'),
        'Form đã xuất bản' => kt26_form_id(),
        'Cài đặt → Đọc trỏ đúng trang chủ' => $map['home']['id'] && get_option('show_on_front') === 'page'
            && (int) get_option('page_on_front') === $map['home']['id'],
    ];
    foreach ($checks as $name => $ok) {
        echo '<p>'.esc_html(($ok ? '✓ ' : 'Chưa sẵn sàng · ').$name).'</p>';
    }
    echo '<table class="widefat striped"><thead><tr><th>Trang</th><th>ID</th><th>URL</th><th>Mẫu dự kiến</th></tr></thead><tbody>';
    foreach (kt26_pages() as $key => $label) {
        $page = $map[$key];
        printf('<tr><td>%s</td><td>%d</td><td><a href="%s">%s</a></td><td>%s</td></tr>',
            esc_html($label), $page['id'], esc_url($page['url']), esc_html($page['url']),
            esc_html($page['error'] ?: 'studio.php · '.$key));
    }
    echo '</tbody></table><h2>Trường còn trống</h2>';
    foreach (kt26_option_fields() as $field) {
        if (!in_array($field['type'],['true_false','number'],true) && !get_field($field['key'], 'option')) echo '<p>'.esc_html($field['label']).'</p>';
    }
    echo '<p>Kiểm tra URL bằng cửa sổ khách, tìm body.kt26 trong mã HTML. Bản xem trước giữ giao diện cũ. Nếu kết quả khác bảng trên, kiểm tra đường dẫn tĩnh, mẫu Elementor, cache trang và CDN.</p></div>';
}

function kt26_option_fields() {
    $fields = [];
    if (kt26_ready()) {
        foreach (array_merge(['mapping','shared'],array_keys(kt26_pages()),array_keys(kt26_controls())) as $section) {
            $fields = array_merge($fields,acf_get_fields('group_kt26_'.$section) ?: []);
        }
    }
    return $fields;
}
