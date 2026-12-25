<?php
defined('ABSPATH') || exit;

function kt26_pages() {
    return ['home'=>'Trang chủ','about'=>'Về chúng tôi','services'=>'Dịch vụ','projects'=>'Dự án','contact'=>'Liên hệ'];
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_options_page')) return;
    acf_add_options_page(['page_title'=>'Kiến Tròn Studio','menu_slug'=>'kt26','capability'=>'manage_options','redirect'=>false]);
    $fields = [];
    $make = function ($name, $label, $type='text', $extra=[]) {
        return ['key'=>'field_kt26_'.$name,'name'=>'kt26_'.$name,'label'=>$label,'type'=>$type] + $extra;
    };
    foreach (kt26_pages() as $key=>$label) {
        $fields[] = $make($key,$label,'post_object',['post_type'=>['page'],'return_format'=>'id','allow_null'=>1]);
    }
    $fields[] = $make('single','Áp dụng cho chi tiết dự án','true_false',['ui'=>1]);
    foreach (['logo'=>'Logo','hero'=>'Ảnh trang chủ','story'=>'Ảnh câu chuyện','drawing'=>'Nền bản vẽ'] as $key=>$label) {
        $fields[] = $make($key,$label,'image',['return_format'=>'id']);
    }
    foreach (['intro'=>'Lời mở đầu','history'=>'Câu chuyện','pitch'=>'Lời mời liên hệ','address'=>'Địa chỉ','phone'=>'Điện thoại','email'=>'Email','facebook'=>'Facebook URL','instagram'=>'Instagram URL','zalo'=>'Zalo URL','tagline'=>'Khẩu hiệu'] as $key=>$label) {
        $fields[] = $make($key,$label,in_array($key,['intro','history','pitch'])?'textarea':(in_array($key,['facebook','instagram','zalo'])?'url':($key==='email'?'email':'text')));
    }
    foreach (['numbers'=>'Con số','services_list'=>'Dịch vụ','prices'=>'Bảng giá (ghi cả đơn vị)','steps'=>'Quy trình','principles'=>'Triết lý','values'=>'Giá trị cốt lõi'] as $k=>$label) {
        $fields[] = $make($k,$label,'repeater',['layout'=>'block','sub_fields'=>[
            $make($k.'_title','Tiêu đề'),$make($k.'_text','Nội dung / giá trị','textarea'),
            $make($k.'_image','Ảnh / biểu tượng','image',['return_format'=>'id'])
        ]]);
    }
    $fields[] = $make('partners','Logo đối tác','gallery',['return_format'=>'id']);
    $fields[] = $make('featured','Dự án nổi bật','relationship',['post_type'=>['ot_portfolio'],'return_format'=>'id','max'=>4]);
    $fields[] = $make('form','Form liên hệ (Contact Form 7)','post_object',['post_type'=>['wpcf7_contact_form'],'allow_null'=>1,'return_format'=>'id']);
    acf_add_local_field_group(['key'=>'group_kt26','title'=>'Cấu hình giao diện','fields'=>$fields,'location'=>[[['param'=>'options_page','operator'=>'==','value'=>'kt26']]]]);
    acf_add_local_field_group(['key'=>'group_kt26_project','title'=>'Hồ sơ công trình','fields'=>[
        $make('designer','Đơn vị thiết kế'),$make('place','Địa điểm'),$make('description','Câu chuyện dự án','textarea'),$make('photos','Ảnh công trình','gallery',['return_format'=>'id'])
    ],'location'=>[[['param'=>'post_type','operator'=>'==','value'=>'ot_portfolio']]]]);
});

function kt26_opt($key) {
    return get_field('kt26_'.$key,'option');
}

add_filter('template_include', function ($original) {
    if (!function_exists('acf_add_options_page') || is_preview() || is_feed() || is_embed()) return $original;
    $view = '';
    if (is_page()) {
        foreach (kt26_pages() as $key=>$label) {
            if ((int) kt26_opt($key) === get_queried_object_id()) {
                $view = $key;
                break;
            }
        }
    } elseif (is_singular('ot_portfolio') && kt26_opt('single')) {
        $view = 'single';
    }
    if (!$view) return $original;
    set_query_var('kt26_view',$view);
    add_action('wp_enqueue_scripts', function () {
        wp_enqueue_style('kt26',get_stylesheet_directory_uri().'/studio.css',[],filemtime(__DIR__.'/studio.css'));
    },100);
    return __DIR__.'/studio.php';
}, 99);
