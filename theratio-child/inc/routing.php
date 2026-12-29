<?php
defined('ABSPATH') || exit;

function kt26_ready() {
    return function_exists('acf_add_options_page') && function_exists('get_field');
}

function kt26_opt($key) {
    return kt26_ready() ? get_field('kt26_'.$key, 'option') : null;
}

function kt26_mapping() {
    $ids = array_map(function ($key) {
        return (int) kt26_opt($key);
    }, array_keys(kt26_pages()));
    $counts = array_count_values($ids);
    $archive = get_post_type_archive_link('ot_portfolio');
    $mapping = [];
    foreach (array_keys(kt26_pages()) as $i => $key) {
        $id = $ids[$i];
        $url = $id ? get_permalink($id) : '';
        $error = '';
        if (!$id) {
            $error = 'Chưa chọn Page';
        } elseif ($counts[$id] > 1) {
            $error = 'Trùng ID, cần chọn các Page khác nhau';
        } elseif (get_post_type($id) !== 'page' || get_post_status($id) !== 'publish' || !$url) {
            $error = 'Page không tồn tại hoặc chưa xuất bản';
        } elseif (get_option('show_on_front') === 'page' && (int) get_option('page_for_posts') === $id) {
            $error = 'Đây là trang bài viết';
        } elseif ($archive && untrailingslashit($archive) === untrailingslashit($url)) {
            $error = 'URL trùng archive ot_portfolio';
        }
        $mapping[$key] = compact('id','url','error');
    }
    return $mapping;
}

function kt26_view() {
    if (!kt26_ready() || is_preview() || is_feed() || is_embed() || is_404() || (isset($_GET['elementor-preview']) && current_user_can('edit_post',get_queried_object_id()))) {
        return '';
    }
    if (is_search() && get_query_var('kt26_public')) return 'search';
    if (is_singular('ot_portfolio') && kt26_opt('single')) {
        return 'single';
    }
    if (is_page()) {
        foreach (kt26_mapping() as $key => $page) {
            if (!$page['error'] && $page['id'] === get_queried_object_id()) return $key;
        }
    }
    return '';
}

add_filter('template_include', function ($original) {
    $view = kt26_view();
    if (!$view) return $original;
    set_query_var('kt26_view', $view);
    // Keep the original assets for legacy Elementor project content.
    $id = get_queried_object_id();
    $legacy = $view === 'single' && !post_password_required($id)
        && !get_field('kt26_description',$id) && get_post_meta($id,'_elementor_data',true);
    if (!$legacy) {
        remove_action('wp_enqueue_scripts','theratio_scripts');
        remove_action('wp_enqueue_scripts','theratio_script_and_styles',1);
        remove_action('wp_enqueue_scripts','theratio_preload_scripts');
        remove_action('wp_body_open','theratio_add_preloader_body_open');
        remove_filter('body_class','theratio_body_classes');
        remove_action('wp_head','theratio_color_scheme');
        remove_action('wp_head','theratio_change_typo');
        remove_action('wp_footer','theratio_custom_back_to_top');
    }
    add_action('wp_enqueue_scripts', function () use ($view) {
        wp_enqueue_script('kt26-menu',get_stylesheet_directory_uri().'/studio.js',[],filemtime(__DIR__.'/../studio.js'),true);
        wp_enqueue_style('kt26', get_stylesheet_directory_uri().'/studio.css', [], filemtime(__DIR__.'/../studio.css'));
        $dir = get_stylesheet_directory_uri();
        if (in_array($view,['home','about','projects'],true)) {
            wp_enqueue_style('kt26-'.$view,$dir.'/'.$view.'.css',['kt26'],filemtime(__DIR__.'/../'.$view.'.css'));
        }
        if (in_array($view,['home','about'],true)) {
            wp_enqueue_script('kt26-'.$view,$dir.'/'.$view.'.js',['kt26-menu'],filemtime(__DIR__.'/../'.$view.'.js'),true);
        }
    }, 999);
    return dirname(__DIR__).'/studio.php';
}, 999);
