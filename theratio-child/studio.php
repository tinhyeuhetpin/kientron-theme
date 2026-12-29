<?php
defined('ABSPATH') || exit;
$view = get_query_var('kt26_view');
$id = get_queried_object_id();
$kt_pages = kt26_mapping();
$links = [];
foreach ($kt_pages as $key => $kt_page) {
    if (!$kt_page['error']) $links[$key] = $kt_page['url'];
}
$logo = kt26_opt('logo');
$drawing = wp_get_attachment_image_url(kt26_opt('drawing'), 'full');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('kt26 kt-'.$view); ?> id="kt-top">
<?php wp_body_open(); ?>
<a class="kt-skip" href="#kt-main">Đến nội dung</a>
<?php if ($view !== 'single') : ?>
<header class="kt-bar">
    <a class="kt-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php kt26_picture($logo); ?>Kiến Tròn<br>Studio</a>
    <button type="button" hidden aria-controls="kt-nav" aria-expanded="false">☰ Menu</button>
    <nav id="kt-nav" aria-label="Điều hướng chính">
    <?php foreach (kt26_pages() as $key => $label) : if (empty($links[$key])) continue; ?>
        <a href="<?php echo esc_url($links[$key]); ?>" <?php if ($view === $key) echo 'aria-current="page"'; ?>><?php echo esc_html($label); ?></a>
    <?php endforeach; ?>
    </nav>
    <?php if (kt26_config('search')['enabled']) require __DIR__.'/parts/finder.php'; ?>
</header>
<?php endif; ?>
<main id="kt-main" tabindex="-1" <?php if ($drawing) echo 'style="--plan:url(&quot;'.esc_url($drawing).'&quot;)"'; ?>>
<?php
if ($view === 'search') {
    require __DIR__.'/parts/search.php';
} elseif (post_password_required($id)) {
    echo get_the_password_form($id);
} elseif (isset($kt_pages[$view]) || $view === 'single') {
    require __DIR__.'/parts/'.$view.'.php';
}
?>
</main>
<?php if (!in_array($view, ['contact','single'], true)) : ?>
<footer class="kt-foot">
    <a class="kt-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php kt26_picture($logo); ?><span>Kiến Tròn<br>Studio</span></a>
    <div><strong>Liên hệ</strong><?php kt26_contact(); ?></div>
    <div>KIẾN TRÚC KIẾN TRÒN<p><?php echo esc_html(kt26_opt('tagline')); ?></p><?php kt26_social(); ?></div>
    <div><strong>Dự án gần đây</strong><?php kt26_projects('recent'); ?></div>
    <small>© <?php echo esc_html(wp_date('Y')); ?> Kiến Tròn Studio</small>
    <a href="#kt-top" aria-label="Về đầu trang">↑</a>
</footer>
<?php endif; wp_footer(); ?>
</body></html>
