<?php
defined('ABSPATH') || exit;

function kt26_open_demo($file, &$version) {
    $versions = [
        '1ff2d7df56a96ccec7e4236ad9c8c80de9c7b3c9cc0e52f532d5ddd84705429f'=>'1.4.0',
        '7f292588197fcb7cee830a27335c976cd5cd4df6e3c4698057c5fc2b3b791c49'=>'1.2.0',
        'ba95a217b71b9a0239bd938ea139c42038faf3f9e1b661775543bf056ee8ffce'=>'1.3.0',
    ];
    if (!current_user_can('upload_files') || !class_exists('ZipArchive')) throw new RuntimeException('Kiểm tra quyền tải tệp và PHP ZipArchive');
    if (!empty($file['error']) || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])
        || !($version = $versions[hash_file('sha256',$file['tmp_name'])] ?? null)) {
        throw new RuntimeException('Cần ZIP gốc 1.2.0, 1.3.0 hoặc 1.4.0 và đủ dung lượng tải lên.');
    }
    $zip = new ZipArchive();
    if ($zip->open($file['tmp_name']) !== true) throw new RuntimeException('Không thể đọc ZIP');
    $sizes = ['drawing'=>[1599,1066,3],'hero'=>[1599,1052,18],'logo'=>[150,150,3],
        'nha-chi-trang'=>[800,450,3],'project-3'=>[800,601,2],'project-4'=>[800,450,18],'story'=>[800,800,3]];
    if ($version !== '1.2.0') {
        foreach (kt26_service_titles() as $i=>$title) $sizes['service-'.$i] = [434,236,IMAGETYPE_PNG];
    }
    foreach ($sizes as $name=>$size) {
        $info = getimagesizefromstring($zip->getFromName($name.'.png'));
        if (!$info || array_slice($info,0,3) !== $size) throw new RuntimeException('Sai định dạng hoặc kích thước ảnh '.$name);
    }
    return $zip;
}

function kt26_service_titles() {
    return ['Kiến trúc','Nội thất','Cảnh quan','Giám sát thi công'];
}

// Stable service identity, independent of row order. Refuse ambiguous titles.
function kt26_image_options($rows) {
    $matches = [];
    $titles = array_map('sanitize_title',kt26_service_titles());
    foreach ($rows ?: [] as $index=>$row) {
        $id = array_search(sanitize_title($row['field_kt26_services_list_title'] ?? ''),$titles,true);
        if ($id !== false) $matches[$id][] = $index;
    }
    $options = [];
    foreach ($matches as $id=>$indices) {
        if (count($indices)!==1) continue;
        $index = $indices[0];
        $old = (int)($rows[$index]['field_kt26_services_list_image'] ?? 0);
        $options[$id.'-'.$old] = compact('index','id','old');
    }
    return $options;
}

function kt26_image_form() {
    if (!kt26_opt('services_list') || !current_user_can('upload_files')) return;
    echo '<h2 id="kt-images">Chỉ cập nhật ảnh dịch vụ</h2><p>Chọn gói 1.3.0 hoặc 1.4.0 và đánh dấu từng ảnh muốn thay. Bỏ qua tên không khớp hoặc trùng. Giữ nguyên nội dung và thiết lập trang.</p>';
    kt26_form_start('images');
    echo '<input type="file" name="images_zip" required accept=".zip">
        <div aria-live="polite"></div><label><input type="checkbox" name="confirm" required value="1"> Xác nhận thay ảnh đã chọn</label>';
    submit_button('Cập nhật ảnh đã chọn','secondary');
    echo '</form>';
}

add_action('wp_ajax_kt26_preview',function () {
    check_ajax_referer('kt26_images','_wpnonce');
    if (!current_user_can('manage_options') || !kt26_ready()) wp_die('',403);
    try {
        $zip = kt26_open_demo($_FILES['images_zip'] ?? [],$version);
        if ($version === '1.2.0') throw new RuntimeException('Chỉ gói 1.3.0 và 1.4.0 có ảnh dịch vụ mới.');
        $options = kt26_image_options(get_field('field_kt26_services_list','option',false));
        if (!$options) throw new RuntimeException('Không có dịch vụ khớp duy nhất.');
        $html = '';
        foreach ($options as $token=>$item) {
            $src = base64_encode($zip->getFromName('service-'.$item['id'].'.png'));
            $html .= '<p><label><input type="checkbox" name="photos[]" value="'.esc_attr($token).'"> '.esc_html(kt26_service_titles()[$item['id']]).
                '<br>Hiện tại '.(wp_get_attachment_image($item['old'],[150,82]) ?: 'Chưa có ảnh').
                ' → Mới <img width="150" alt="" src="data:image/png;base64,'.$src.'"></label></p>';
        }
        $zip->close();
        wp_send_json_success($html);
    } catch (Throwable $e) {
        wp_send_json_error($e->getMessage());
    }
});

function kt26_update_images($backup,&$log) {
    $rows = $backup['fields']['field_kt26_services_list'] ?? [];
    $options = kt26_image_options($rows);
    $selected = array_intersect_key($options,array_flip(array_filter((array)($_POST['photos'] ?? []),'is_string')));
    if (!$selected) throw new RuntimeException('Chọn ảnh hợp lệ sau khi xem trước.');
    $zip = kt26_open_demo($_FILES['images_zip'] ?? [],$version);
    if ($version === '1.2.0') throw new RuntimeException('Cần ZIP 1.3.0 hoặc 1.4.0.');
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/file.php';
    foreach ($selected as $item) {
        $image = kt26_import_image($zip,'service-'.$item['id'],$log);
        if ($item['old'] === (int)$image) continue;
        if (!update_sub_field(['field_kt26_services_list',$item['index']+1,'field_kt26_services_list_image'],$image,'option')) {
            throw new RuntimeException('Không thể cập nhật ảnh.');
        }
        $log[] = kt26_service_titles()[$item['id']].' → #'.$image;
    }
    $zip->close();
    acf_flush_value_cache(acf_get_valid_post_id('option'),'kt26_services_list');
    if (!$log) $log[] = 'Ảnh đã khớp.';
}
