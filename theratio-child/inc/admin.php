<?php
defined('ABSPATH') || exit;

function kt26_admin_link($page) {
    return admin_url('admin.php?page=kt26-'.$page);
}

add_action('admin_menu', function () {
    add_menu_page('Kiến Tròn Studio','Kiến Tròn Studio','manage_options','kt26','kt26_overview','dashicons-admin-home',58);
    add_submenu_page('kt26','Tổng quan','Tổng quan','manage_options','kt26','kt26_overview');
    add_submenu_page('kt26','Thiết lập giao diện','Thiết lập giao diện','manage_options','kt26-setup','kt26_setup');
});
add_action('admin_menu', function () {
    add_submenu_page('kt26','Kiểm tra hệ thống','Kiểm tra hệ thống','manage_options','kt26-status','kt26_status');
    add_submenu_page('kt26','Sao lưu và khôi phục cấu hình','Sao lưu và khôi phục cấu hình','manage_options','kt26-backup','kt26_backup_screen');
}, 110);

function kt26_overview() {
    echo '<div class="wrap"><h1>Kiến Tròn Studio</h1><p>Kích hoạt theme giữ nguyên nội dung cũ. Chọn trang, nhập gói mẫu nếu cần rồi kiểm tra bằng cửa sổ khách.</p>';
    echo '<a class="button button-primary" href="'.esc_url(kt26_admin_link('setup')).'">Thiết lập giao diện Kiến Tròn</a> ';
    echo '<a class="button" href="'.esc_url(kt26_admin_link('status')).'">Kiểm tra hệ thống</a></div>';
}

function kt26_candidates($key, $pages) {
    $aliases = [
        'home'=>['trang-chu','home','homepage'],
        'about'=>['ve-chung-toi','gioi-thieu','ve-kien-tron','about','about-us'],
        'services'=>['dich-vu','services','service'],
        'projects'=>['du-an','cong-trinh','portfolio','projects','our-projects'],
        'contact'=>['lien-he','contact','contact-us'],
    ];
    return array_filter($pages, function ($page) use ($key,$aliases) {
        return in_array($page->post_name,$aliases[$key],true)
            || in_array(sanitize_title($page->post_title),$aliases[$key],true);
    });
}

function kt26_existing($type, $statuses = ['publish']) {
    if (!post_type_exists($type)) return [];
    $posts = get_posts(['post_type'=>$type,'numberposts'=>-1,'post_status'=>$statuses,'orderby'=>'title','order'=>'ASC','suppress_filters'=>false]);
    return array_column($posts, null, 'ID');
}

function kt26_form_start($action) {
    echo '<form action="'.esc_url(admin_url('admin-post.php')).'" method="post" enctype="multipart/form-data">';
    wp_nonce_field('kt26_'.$action);
    echo '<input type="hidden" name="action" value="kt26_run"><input type="hidden" name="task" value="'.esc_attr($action).'">';
}

function kt26_picker($name, $items, $selected, $prompt) {
    echo '<select name="'.esc_attr($name).'"><option value="">'.esc_html($prompt).'</option>';
    foreach ($items as $item) {
        printf('<option value="%d" %s>%s · #%d</option>', $item->ID,selected($selected,$item->ID,false),esc_html($item->post_title),$item->ID);
    }
    echo '</select>';
}

function kt26_setup() {
    if (!kt26_ready()) { echo '<p>Cần kích hoạt ACF Pro để thiết lập.</p>'; return; }
    $pages = kt26_existing('page',['publish','draft','private','pending','future']);
    $published = wp_list_filter($pages,['post_status'=>'publish']);
    $front = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
    $posts = (int) get_option('page_for_posts');
    $projects = kt26_existing('ot_portfolio');
    $forms = kt26_existing('wpcf7_contact_form');
    $terms = taxonomy_exists('portfolio_cat') ? get_terms(['taxonomy'=>'portfolio_cat','hide_empty'=>false,'fields'=>'names']) : [];
    echo '<div class="wrap"><h1>Thiết lập giao diện Kiến Tròn</h1>';
    kt26_show_log();
    printf('<p>Trang chủ tĩnh hiện tại <b>%s</b> · Trang bài viết #%d · %d dự án đã xuất bản · %d form</p>',
        esc_html($front ? get_the_title($front).' #'.$front : 'Chưa đặt'),$posts,count($projects),count($forms));
    echo '<details><summary>Dự án và danh mục hiện có</summary><p>'.esc_html(implode(', ',wp_list_pluck($projects,'post_title')) ?: 'Chưa có dự án').'</p><p>'.esc_html(is_wp_error($terms) ? $terms->get_error_message() : (implode(', ',$terms) ?: 'Chưa có danh mục')).'</p></details>';
    kt26_form_start('setup');
    echo '<h2>1. Kiểm tra các trang được nhận diện</h2><p>Chọn trang đã xuất bản. Nếu có nhiều kết quả, hãy chọn thủ công. Để trống trang phụ để giữ mẫu cũ, bỏ gán nếu trước đây đã chọn.</p><table class="widefat striped">';
    foreach (kt26_pages() as $key=>$label) {
        $matches = kt26_candidates($key,$pages);
        $id = $key === 'home' && $front ? $front : (int) kt26_opt($key);
        if (!$id && count($matches) === 1) $id = reset($matches)->ID;
        echo '<tr><th>'.esc_html($label).'</th><td>';
        kt26_picker('map['.$key.']',$published,$id,'— Chưa gán —');
        echo '</td><td>';
        if (!$matches && !$id) {
            echo '<label><input type="checkbox" name="create['.esc_attr($key).']" value="1"> Tạo và xuất bản trang còn thiếu</label>';
        } elseif ($matches) {
            foreach ($matches as $match) echo esc_html('#'.$match->ID.' '.$match->post_title.' ('.$match->post_status.') ').'<br>';
        }
        echo '</td></tr>';
    }
    echo '</table><p>Form liên hệ ';
    kt26_picker('form',$forms,kt26_form_id() ?: (count($forms)===1 ? reset($forms)->ID : 0),'— Không gán —');
    echo '</p><p><label><input type="checkbox" name="single" value="1" '.checked((bool)kt26_opt('single'),true,false).'> Dùng Studio cho tất cả chi tiết dự án, giữ nội dung gốc khi chưa có câu chuyện</label></p>';
    do_action('kt26_import_controls');
    echo '<h2>3. Xác nhận</h2><label><input type="checkbox" required name="confirm" value="1"> Đặt trang chủ tĩnh theo lựa chọn và áp dụng cấu hình trên. Không sửa nội dung các trang hiện có.</label>';
    submit_button('Hoàn thành thiết lập');
    echo '<progress hidden aria-label="Đang xử lý"></progress> <span role="status"></span></form>';
    kt26_image_form();
    echo '</div>';
    wp_enqueue_script('kt26-setup',get_stylesheet_directory_uri().'/setup.js',[],'1.3.0',true);
}

function kt26_show_log() {
    $result = get_transient('kt26_result_'.get_current_user_id());
    if (!$result) return;
    echo '<div class="notice notice-'.($result['error'] ? 'error' : 'success').' inline"><p>'.esc_html(implode(' · ',$result['lines'])).'</p></div>';
}

function kt26_snapshot() {
    $data = ['front'=>get_option('page_on_front'),'mode'=>get_option('show_on_front'),'fields'=>[],'created'=>[],'log'=>[]];
    foreach (kt26_option_fields() as $field) {
        $data['fields'][$field['key']] = acf_get_metadata('options',$field['name']) === null
            ? null : get_field($field['key'],'option',false);
        if ($field['type']==='true_false' && $data['fields'][$field['key']] !== null) {
            $data['fields'][$field['key']] = (int)$data['fields'][$field['key']];
        }
    }
    return $data;
}

function kt26_restore($snapshot) {
    foreach ($snapshot['fields'] as $key=>$value) {
        if ($value === null || $value === false) delete_field($key,'option');
        else update_field($key,$value,'option');
    }
    update_option('page_on_front',$snapshot['front']);
    update_option('show_on_front',$snapshot['mode']);
    foreach ($snapshot['created'] as $id=>$fingerprint) {
        $post = get_post($id);
        if ($post && kt26_fingerprint($post) === $fingerprint && current_user_can('delete_post',$id) && EMPTY_TRASH_DAYS) {
            wp_trash_post($id);
        }
    }
}

function kt26_fingerprint($post) {
    return hash('sha256',serialize([$post->post_title,$post->post_name,$post->post_content,$post->post_modified_gmt,$post->post_status]));
}

function kt26_backup_screen() {
    echo '<div class="wrap"><h1>Sao lưu và khôi phục cấu hình</h1>';
    kt26_show_log();
    echo '<p>Sao lưu các trường Studio dùng chung và thiết lập trang chủ trên website này. Khôi phục sẽ thay thế các giá trị đó. Ảnh đã nhập được giữ để tránh mất tệp đang dùng.</p>';
    foreach (['manual'=>'Bản lưu thủ công','auto'=>'Trước lần thiết lập gần nhất','pending'=>'Trước lần thiết lập gián đoạn'] as $slot=>$title) {
        $backup = get_option($slot === 'pending' ? 'kt26_pending' : 'kt26_backup_'.$slot);
        if (!$backup) continue;
        echo '<h2>'.esc_html($title.' · '.$backup['date']).'</h2><p>'.esc_html(implode(' · ',$backup['log'])).'</p>';
        kt26_form_start($slot);
        echo '<label><input type="checkbox" name="confirm" value="1" required> Xác nhận phục hồi. Trang mới tạo chưa chỉnh sửa sẽ chuyển vào thùng rác nếu có.</label>';
        submit_button('Khôi phục '.$title,'secondary');
        echo '</form>';
    }
    kt26_form_start('save');
    submit_button('Lưu bản thủ công mới thay bản cũ');
    echo '</form></div>';
}

function kt26_apply(&$backup, &$log) {
    $map = [];
    $all = kt26_existing('page',['publish','draft','private','pending','future']);
    foreach (kt26_pages() as $key=>$label) {
        $id = absint($_POST['map'][$key] ?? 0);
        if (!$id && !empty($_POST['create'][$key])) {
            if (kt26_candidates($key,$all) || !current_user_can('publish_pages')) {
                throw new RuntimeException('Đã có trang tương ứng hoặc thiếu quyền tạo '.$label);
            }
            $id = wp_insert_post(['post_type'=>'page','post_title'=>$label,'post_status'=>'publish'],true);
            if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
            $backup['created'][$id] = kt26_fingerprint(get_post($id));
            $log[] = 'Đã tạo '.$label.' #'.$id;
        }
        if (!$id && $key !== 'home') continue;
        if (!$id || !current_user_can('edit_post',$id) || get_post_type($id)!=='page' || get_post_status($id)!=='publish'
            || $id === (int)get_option('page_for_posts') || in_array($id,$map,true) || get_post_field('post_password',$id) !== '') {
            throw new RuntimeException('Kiểm tra '.$label.' (thiếu, trùng, khóa, sai quyền hoặc là trang bài viết).');
        }
        $map[$key] = $id;
    }
    $form = absint($_POST['form'] ?? 0);
    if ($form && (get_post_type($form)!=='wpcf7_contact_form' || get_post_status($form)!=='publish')) throw new RuntimeException('Form không hợp lệ');
    do_action_ref_array('kt26_before_apply',[&$backup,&$log,&$form]);
    foreach (kt26_pages() as $key=>$label) update_field('field_kt26_'.$key,$map[$key] ?? null,'option');
    update_field('field_kt26_single', !empty($_POST['single']) ? 1 : 0,'option');
    update_field('field_kt26_form',$form ?: null,'option');
    update_option('page_on_front',$map['home']);
    update_option('show_on_front','page');
    foreach (kt26_mapping() as $key=>$page) {
        if (isset($map[$key]) && ($page['error'] || $page['id'] !== $map[$key])) throw new RuntimeException($key.' · '.$page['error'].' Kiểm tra lại ID.');
    }
    if (!kt26_front_ready()) throw new RuntimeException('Không thể đặt trang chủ tĩnh');
    $log[] = 'Đã thiết lập '.count($map).' trang. Mở trang chủ bằng cửa sổ khách để kiểm tra.';
}

add_action('admin_post_kt26_run', function () {
    $task = sanitize_key($_POST['task'] ?? '');
    $applying = in_array($task,['setup','images'],true);
    if (!current_user_can('manage_options') || !kt26_ready() || !in_array($task,['setup','images','save','auto','manual','pending'],true)) wp_die('Không thể thực hiện',403);
    check_admin_referer('kt26_'.$task);
    if ($task !== 'save' && empty($_POST['confirm'])) wp_die('Cần xác nhận');
    if (!add_option('kt26_lock',time(),'','no')) {
        if (time() - (int)get_option('kt26_lock') < 600) wp_die('Đang xử lý. Vui lòng thử lại sau.');
        delete_option('kt26_lock');
        if (!add_option('kt26_lock',time(),'','no')) wp_die('Đang xử lý');
    }
    $log = [];
    $error = false;
    try {
        if ($task === 'save' || $applying) {
            $backup = kt26_snapshot();
            $backup['date'] = current_time('mysql');
            if ($applying) {
                update_option('kt26_pending',$backup,false);
                if ($task === 'images') kt26_update_images($backup,$log);
                else kt26_apply($backup,$log);
            }
            else $log[] = 'Đã sao lưu';
            $backup['log'] = $log;
            $latest = kt26_snapshot();
            if ($task === 'save' || $backup['created'] || $latest['fields'] != $backup['fields']
                || $latest['front'] != $backup['front'] || $latest['mode'] !== $backup['mode']) {
                update_option('kt26_backup_'.($task === 'save' ? 'manual':'auto'),$backup,false);
            }
        } else {
            $saved = get_option($task === 'pending' ? 'kt26_pending' : 'kt26_backup_'.$task);
            if (!$saved) throw new RuntimeException('Không tìm thấy bản lưu');
            kt26_restore($saved);
            if ($task === 'pending') delete_option('kt26_pending');
            $log[] = 'Đã khôi phục cấu hình';
        }
    } catch (Throwable $e) {
        $error = true;
        $log[] = $e->getMessage();
        if ($applying && isset($backup)) {
            kt26_restore($backup);
            $log[] = 'Đã phục hồi cấu hình trước khi nhập';
        }
    } finally {
        if ($applying) delete_option('kt26_pending');
        delete_option('kt26_lock');
    }
    set_transient('kt26_result_'.get_current_user_id(),compact('log','error')+['lines'=>$log],600);
    wp_safe_redirect(kt26_admin_link($applying ? 'setup':'backup'));
    exit;
});
