<?php
// CLI only. No writes. Pass the root of the isolated WordPress fixture.
if (PHP_SAPI !== 'cli' || empty($argv[1])) exit(1);
$_SERVER['HTTP_HOST'] = '127.0.0.1:18762';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
require $argv[1].'/wp-load.php';
function check_kt($ok, $case) {
    if (!$ok) throw new RuntimeException($case);
    echo "OK $case\n";
}
$map = kt26_mapping();
foreach ($map as $key => $item) {
    check_kt($item['id'] && !$item['error'], $key);
}
$duplicate = function () use ($map) { return $map['home']['id']; };
add_filter('acf/load_value/name=kt26_about', $duplicate);
acf_flush_value_cache('options','kt26_about');
$bad = kt26_mapping();
check_kt($bad['home']['error'] && $bad['about']['error'], 'duplicate mapping');
remove_filter('acf/load_value/name=kt26_about', $duplicate);
acf_flush_value_cache('options','kt26_about');
add_filter('pre_option_page_for_posts', function () use ($map) { return $map['about']['id']; });
check_kt(kt26_mapping()['about']['error'], 'posts page');
add_filter('post_type_archive_link', function () use ($map) { return $map['projects']['url']; });
check_kt(kt26_mapping()['projects']['error'], 'archive conflict');
wp_set_current_user(1);
require_once get_stylesheet_directory().'/inc/status.php';
ob_start();
kt26_status();
check_kt(strpos(ob_get_clean(),'Kiểm tra Kiến Tròn') !== false, 'admin diagnostics');
wp_set_current_user(0);
ob_start();
kt26_status();
check_kt(ob_get_clean() === '', 'guest denied');
