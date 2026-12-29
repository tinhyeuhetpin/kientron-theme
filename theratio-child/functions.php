<?php
defined('ABSPATH') || exit;

require __DIR__.'/inc/settings.php';

function kt26_pages() {
    return ['home'=>'Trang chủ','about'=>'Về chúng tôi','services'=>'Dịch vụ','projects'=>'Dự án','contact'=>'Liên hệ'];
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_options_page')) return;
    $fields = [];
    $make = function ($name, $label, $type='text', $extra=[]) {
        return ['key'=>'field_kt26_'.$name,'name'=>'kt26_'.$name,'label'=>$label,'type'=>$type] + $extra;
    };
    kt26_register_controls($make);
    foreach (kt26_pages() as $key=>$label) {
        $fields[] = $make($key,$label,'post_object',['post_type'=>['page'],'return_format'=>'id','allow_null'=>1]);
    }
    $fields[] = $make('single','Áp dụng cho chi tiết dự án','true_false',['ui'=>1]);
    foreach (['logo'=>'Logo','hero'=>'Ảnh trang chủ','story'=>'Ảnh câu chuyện','drawing'=>'Nền bản vẽ'] as $key=>$label) {
        $fields[] = $make($key,$label,'image',['return_format'=>'id']);
    }
    $fields[] = $make('letter_logo','Logo đen trên thư (để trống dùng logo đầu trang đảo màu)','image',['return_format'=>'id']);
    $fields[] = $make('letter_title','Tiêu đề thư','textarea',['rows'=>2]);
    $fields[] = $make('letter_brand','Tên trên thư');
    foreach (['intro'=>'Lời mở đầu','history'=>'Câu chuyện','pitch'=>'Lời mời liên hệ','address'=>'Địa chỉ','phone'=>'Điện thoại','email'=>'Email','facebook'=>'Facebook URL','instagram'=>'Instagram URL','tiktok'=>'TikTok URL','zalo'=>'Zalo URL','tagline'=>'Khẩu hiệu'] as $key=>$label) {
        $fields[] = $make($key,$label,in_array($key,['intro','history','pitch'])?'textarea':(in_array($key,['facebook','instagram','zalo','tiktok'])?'url':($key==='email'?'email':'text')));
    }
    foreach (['numbers'=>'Con số','services_list'=>'Dịch vụ','prices'=>'Bảng giá (ghi cả đơn vị)','steps'=>'Quy trình','principles'=>'Triết lý','values'=>'Giá trị cốt lõi'] as $k=>$label) {
        $fields[] = $make($k,$label,'repeater',['layout'=>'block','sub_fields'=>[
            $make($k.'_title','Tiêu đề'),$make($k.'_text','Nội dung / giá trị','textarea'),
            $make($k.'_image','Ảnh / biểu tượng','image',['return_format'=>'id'])
        ]]);
        if ($k === 'values') $fields[count($fields)-1]['sub_fields'][] = $make('values_label','Nhãn');
    }
    $fields[] = $make('values_brand','Tên trên vòng tròn');
    $fields[] = $make('values_heading','Tiêu đề vòng tròn');
    $fields[] = $make('values_note','Chú thích vòng tròn');
    $fields[] = $make('partners','Logo đối tác','gallery',['return_format'=>'id']);
    $fields[] = $make('hero_projects','Dự án đầu trang','relationship',[
        'post_type'=>['ot_portfolio'],'return_format'=>'id','max'=>3,
        'instructions'=>'Kéo để sắp thứ tự. Để trống để dùng tối đa ba dự án nổi bật có ảnh đại diện.'
    ]);
    $fields[] = $make('project_filters','Bộ lọc dự án','repeater',[
        'instructions'=>'Kéo hàng để sắp xếp. Để trống để nhận diện tự động. Tất cả luôn đứng đầu.',
        'sub_fields'=>[
            $make('filter_term','Danh mục','taxonomy',['taxonomy'=>'portfolio_cat','field_type'=>'select','return_format'=>'id','add_term'=>0,'required'=>1]),
            $make('filter_label','Nhãn thay thế (tùy chọn)'),
        ],
    ]);
    $fields[] = $make('featured','Dự án nổi bật','relationship',['post_type'=>['ot_portfolio'],'return_format'=>'id','max'=>4]);
    $fields[] = $make('form','Form liên hệ (Contact Form 7)','post_object',['post_type'=>['wpcf7_contact_form'],'allow_null'=>1,'return_format'=>'id']);
    $groups = [
        'mapping'=>array_merge(array_keys(kt26_pages()),['single']),
        'home'=>['hero','hero_projects','intro','numbers','partners','steps'],
        'about'=>['story','letter_logo','letter_title','letter_brand','history','principles','values','values_brand','values_heading','values_note'],
        'services'=>['services_list','prices'],
        'projects'=>['featured','project_filters'],
        'contact'=>['pitch','form','address','phone','email'],
        'shared'=>['logo','drawing','tagline','facebook','instagram','zalo','tiktok'],
    ];
    $labels = kt26_pages() + ['shared'=>'Header và Footer','mapping'=>'Chọn trang'];
    foreach ($groups as $section=>$keys) {
        $slug = 'kt26-'.$section;
        if ($section !== 'mapping') {
            acf_add_options_page(['page_title'=>$labels[$section],'parent_slug'=>'kt26','menu_slug'=>$slug,'capability'=>'manage_options','redirect'=>false]);
        }
        $subset = array_values(array_filter($fields, function ($field) use ($keys) {
            return in_array(substr($field['name'],5),$keys,true);
        }));
        acf_add_local_field_group(['key'=>'group_kt26_'.$section,'title'=>$labels[$section],'fields'=>$subset,
            'location'=>[[['param'=>'options_page','operator'=>'==','value'=>$slug]]]]);
    }
    acf_add_local_field_group(['key'=>'group_kt26_project','title'=>'Hồ sơ công trình','fields'=>[
        $make('designer','Đơn vị thiết kế'),$make('place','Địa điểm'),$make('description','Câu chuyện dự án','textarea'),$make('photos','Ảnh công trình','gallery',['return_format'=>'id'])
    ],'location'=>[[['param'=>'post_type','operator'=>'==','value'=>'ot_portfolio']]]]);
});

function kt26_form_id() {
    $id = (int) kt26_opt('form');
    return $id && get_post_type($id) === 'wpcf7_contact_form' && get_post_status($id) === 'publish' ? $id : 0;
}

require __DIR__.'/inc/routing.php';
require __DIR__.'/inc/search.php';
if (is_admin()) {
    require __DIR__.'/inc/status.php';
    require __DIR__.'/inc/admin.php';
    require __DIR__.'/inc/import.php';
}
require __DIR__.'/inc/render.php';
