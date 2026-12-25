<?php
defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_theme_page('Kiến Tròn', 'Kiến Tròn · Kiểm tra', 'manage_options', 'kt26-status', 'kt26_status');
});

add_action('admin_notices', function () {
    if (current_user_can('manage_options') && !kt26_ready()) {
        echo '<div class="notice notice-warning"><p>Kiến Tròn cần ACF Pro. Các URL đang dùng giao diện cũ.</p></div>';
    }
});

function kt26_status() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>Kiểm tra Kiến Tròn</h1>';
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
        if (!get_field($field['name'], 'option')) echo '<p>'.esc_html($field['label']).'</p>';
    }
    echo '<p>Kiểm tra URL bằng cửa sổ khách, tìm body.kt26 trong mã HTML. Bản xem trước giữ giao diện cũ. Nếu kết quả khác bảng trên, kiểm tra đường dẫn tĩnh, mẫu Elementor, cache trang và CDN.</p></div>';
}

function kt26_option_fields() {
    return kt26_ready() ? (array) acf_get_fields('group_kt26') : [];
}
