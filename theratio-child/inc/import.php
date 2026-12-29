<?php
defined('ABSPATH') || exit;

require __DIR__.'/service-images.php';

function kt26_sections() {
    return [
        'brand'=>['Header và Footer',['logo','drawing','tagline']],
        'home'=>['Trang chủ, thống kê, đối tác và quy trình',['intro','hero','numbers','steps','partners']],
        'about'=>['Câu chuyện, triết lý và giá trị',['history','story','principles','values']],
        'services'=>['Bốn dịch vụ',['services_list']],
        'prices'=>['Bảng giá tham khảo, cần duyệt trước khi công bố',['prices']],
        'contact'=>['Lời mời, địa chỉ, email và điện thoại theo Canva',['pitch','address','email','phone']],
        'projects'=>['Chọn tối đa bốn dự án công khai hiện có',['featured']],
    ];
}

add_action('kt26_import_controls', function () {
    echo '<h2>2. Nhập giao diện mẫu giống bản bàn giao</h2>
    <p>Không chọn tệp để chỉ thiết lập trang. Gói kientron-demo-import-1.4.0.zip chứa ảnh và nội dung theo Canva. Mặc định giữ dữ liệu hiện có, chỉ điền trường trống trong mục được chọn.</p>
    <input type="file" name="demo" accept=".zip">';
    foreach (kt26_sections() as $key=>$section) {
        echo '<p><label><input type="checkbox" name="sections[]" value="'.esc_attr($key).'" checked> '.esc_html($section[0]).'</label></p>';
    }
    echo '<p><label><input type="checkbox" name="replace" value="1"> Thay cả trường đã có trong các mục đã chọn (bao gồm liên hệ nếu được chọn)</label></p>';
    if (post_type_exists('ot_portfolio') && !kt26_existing('ot_portfolio',['publish','draft','pending','private','future'])) {
        echo '<p><label><input type="checkbox" name="canva_projects" value="1"> Website chưa có dự án. Tôi đã đối chiếu ảnh và đồng ý xuất bản bốn công trình theo danh sách Canva (Nhà chị Trang, Kim Đồng House, Tân Hội House, Chill Villa). Chỉ chọn khi đã xác nhận đúng tên và ảnh.</label></p>';
    }
    if (class_exists('WPCF7_ContactForm')) {
        echo '<p><label><input type="checkbox" name="new_form" value="1"> Dùng form Kiến Tròn Studio thay cho lựa chọn trên. Tạo theo mẫu nếu chưa có form cùng tên đang xuất bản. Không sửa form cũ. Kiểm tra địa chỉ nhận trong CF7 trước khi sử dụng.</label></p>';
    }
    if (!class_exists('ZipArchive')) echo '<p>Máy chủ cần bật PHP ZipArchive để nhập gói.</p>';
});

function kt26_import_image($zip,$name,&$log) {
    static $loaded = [];
    if (isset($loaded[$name])) return $loaded[$name];
    $bytes = $zip->getFromName($name.'.png');
    if (!$bytes) throw new RuntimeException('Thiếu ảnh '.$name);
    $hash = hash('sha256',$bytes);
    $ids = get_posts(['post_type'=>'attachment','post_status'=>'inherit','meta_key'=>'_kt26_asset',
        'meta_value'=>$hash,'fields'=>'ids','numberposts'=>1]);
    if ($ids && wp_attachment_is_image($ids[0])) return $loaded[$name] = $ids[0];
    $titles = ['logo'=>'Kiến Tròn Studio','story'=>'Ant Circle','drawing'=>'Bản vẽ kiến trúc',
        'hero'=>'Nhà phố','nha-chi-trang'=>'Nhà chị Trang','project-3'=>'Biệt thự','project-4'=>'Mặt tiền công trình'];
    foreach (kt26_service_titles() as $i=>$title) $titles['service-'.$i] = $title;
    $file = wp_tempnam($name.'.png');
    if (!$file) throw new RuntimeException('Không thể tạo tệp tạm');
    try {
        if (file_put_contents($file,$bytes) !== strlen($bytes)) throw new RuntimeException('Không thể lưu '.$name);
        $id = media_handle_sideload(['name'=>'kt26-'.$name.'.png','tmp_name'=>$file],0,$titles[$name]);
        if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
        update_post_meta($id,'_wp_attachment_image_alt',$titles[$name]);
        update_post_meta($id,'_kt26_asset',$hash);
        $log[] = $name.' #'.$id;
        return $loaded[$name] = $id;
    } finally {
        if (file_exists($file)) wp_delete_file($file);
    }
}

function kt26_project_selection($images,&$backup,&$log) {
    if (!post_type_exists('ot_portfolio')) {
        $log[] = 'Thiếu OT Portfolio, bỏ qua dự án';
        return [];
    }
    $args = ['post_type'=>'ot_portfolio','post_status'=>'publish','has_password'=>false,'numberposts'=>4,'orderby'=>'ID','order'=>'DESC','fields'=>'ids'];
    $ids = get_posts($args);
    if (!empty($_POST['canva_projects']) && !kt26_existing('ot_portfolio',['publish','draft','pending','private','future'])) {
        if (!current_user_can('publish_posts')) throw new RuntimeException('Thiếu quyền đăng dự án');
        foreach (['Nhà chị Trang','Kim Đồng House','Tân Hội House','Chill Villa'] as $i=>$title) {
            $id = wp_insert_post(['post_type'=>'ot_portfolio','post_title'=>$title,'post_status'=>'publish'],true);
            if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
            $backup['created'][$id] = kt26_fingerprint(get_post($id));
            $attachment = $images($i);
            set_post_thumbnail($id,$attachment);
            update_field('field_kt26_photos',[$attachment],$id);
            $ids[] = $id;
        }
        $log[] = 'Đã tạo bốn công trình theo xác nhận';
    }
    if (!$ids) $log[] = 'Chưa có dự án công khai không khóa';
    return $ids;
}

function kt26_create_form($zip,&$backup) {
    if (!class_exists('WPCF7_ContactForm') || !current_user_can('wpcf7_edit_contact_forms')) {
        throw new RuntimeException('Cần Contact Form 7 và quyền sửa form');
    }
    foreach (kt26_existing('wpcf7_contact_form') as $existing) {
        if ($existing->post_title === 'Kiến Tròn Studio') return $existing->ID;
    }
    $form = WPCF7_ContactForm::get_template(['title'=>'Kiến Tròn Studio']);
    $props = $form->get_properties();
    $props['form'] = $zip->getFromName('form.txt');
    $props['mail']['additional_headers'] = '';
    $props['mail']['subject'] = 'Liên hệ từ [your-name]';
    $props['mail']['body'] = "[your-name]\n[your-phone]\n[service]\n[building]\n[message]";
    $form->set_properties($props);
    $id = $form->save();
    if (!$id || is_wp_error($id)) throw new RuntimeException('Không thể tạo form');
    $backup['created'][$id] = kt26_fingerprint(get_post($id));
    return $id;
}

add_action('kt26_before_apply',function (&$backup,&$log,&$form) {
    $file = $_FILES['demo'] ?? [];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        if (!empty($_POST['new_form']) || !empty($_POST['canva_projects'])) throw new RuntimeException('Cần chọn gói ZIP nội dung');
        return;
    }
    $zip = kt26_open_demo($file,$version);
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    $values = json_decode($zip->getFromName('noi-dung.json'),true);
    $photo = function ($index) use ($zip,&$log) {
        return kt26_import_image($zip,['nha-chi-trang','hero','project-3','project-4'][$index],$log);
    };
    $count = 0;
    foreach (kt26_sections() as $group=>$section) {
        if (!in_array($group,(array)($_POST['sections'] ?? []),true)) continue;
        foreach ($section[1] as $key) {
            $field = 'field_kt26_'.$key;
            $before = $backup['fields'][$field] ?? null;
            if (empty($_POST['replace']) && !in_array($before,[null,false,'',[]],true)) continue;
            if (in_array($key,['logo','drawing','hero','story'],true)) {
                $value = kt26_import_image($zip,$key,$log);
            } elseif ($key === 'partners') {
                $value = [kt26_import_image($zip,'logo',$log)];
            } elseif ($key === 'featured') {
                $value = kt26_project_selection($photo,$backup,$log);
                if (!$value) continue;
            } else {
                $value = $values['kt26_'.$key];
                if (is_array($value)) {
                    foreach ($value as $i=>$row) {
                        $value[$i] = [];
                        foreach ($row as $sub=>$text) $value[$i]['field_'.$sub] = $text;
                        if ($key === 'services_list' && $version !== '1.2.0') {
                            $value[$i][$field.'_image'] = kt26_import_image($zip,'service-'.$i,$log);
                        } elseif ($key === 'services_list' || $key === 'principles') {
                            $value[$i][$field.'_image'] = $photo($i);
                        }
                    }
                }
            }
            update_field($field,$value,'option');
            if (!get_field($field,'option',false)) throw new RuntimeException('Không lưu được '.$key);
            $count++;
        }
    }
    if ($version === '1.4.0') {
        $demo = json_decode($zip->getFromName('settings.json'),true);
        foreach (kt26_controls() as $group=>[$page,$title,$specs]) {
            $section = $page === 'shared' ? 'brand' : $page;
            if (!in_array($section,(array)($_POST['sections'] ?? []),true)) continue;
            foreach ($specs as $key=>$spec) {
                $name = $group.'_'.$key;
                $field = 'field_kt26_'.$name;
                if (isset($backup['fields'][$field]) && empty($_POST['replace'])) continue;
                update_field($field,$demo[$name],'option');
                $count++;
            }
        }
    }
    if (!empty($_POST['new_form'])) $form = kt26_create_form($zip,$backup);
    $zip->close();
    $log[] = 'Đã xử lý '.$count.' trường nội dung';
},10,3);
