<?php
defined('ABSPATH') || exit;

// One schema for ACF, runtime bounds and snapshots.
function kt26_controls() {
    return [
        'slider'=>['home','Cấu hình Slider',[
            'autoplay'=>['Tự động phát',true,'Tự chuyển ảnh khi mở trang.'],
            'interval'=>['Khoảng chuyển',5,'Tính từ đầu lần chuyển này đến lần tiếp theo.',2,30,'giây'],
            'duration'=>['Thời gian chuyển',480,'Thời gian trượt hoặc hòa ảnh.',300,2000,'ms'],
            'effect'=>['Hiệu ứng','slide','Zoom kết hợp hòa ảnh. Ken Burns thêm chuyển động ngang.',
                ['slide'=>'Trượt','fade'=>'Hòa ảnh','zoom-in'=>'Zoom In','zoom-out'=>'Zoom Out','ken-burns'=>'Ken Burns']],
            'zoom'=>['Độ phóng',108,'Mức phóng tối đa với hiệu ứng zoom.',105,125,'%'],
            'pause_hover'=>['Dừng khi rê chuột',true,'Tạm dừng khi con trỏ ở trên ảnh.'],
            'indicators'=>['Vạch chọn ảnh',true,'Tắt để thay bằng hai nút trước và sau.'],
            'swipe'=>['Vuốt chuyển ảnh',true,'Cho phép vuốt ngang trên màn hình cảm ứng.'],
        ]],
        'service'=>['services','Hiệu ứng hiển thị',[
            'effect'=>['Hiệu ứng','lift-shadow','Dùng chung trên Trang chủ và Dịch vụ.',
                ['none'=>'Tắt','lift-shadow'=>'Nâng và tạo bóng','bounce'=>'Nảy','zoom'=>'Phóng thẻ','image-zoom'=>'Phóng ảnh','lift-zoom'=>'Nâng và phóng']],
            'lift'=>['Độ nâng',12,'Khoảng cách thẻ đi lên.',2,30,'px'],
            'duration'=>['Thời lượng',350,'Thời gian vào hoặc rời.',150,1000,'ms'],
            'shadow'=>['Bóng','medium','Độ đậm của bóng.',['off'=>'Tắt','light'=>'Nhẹ','medium'=>'Vừa','strong'=>'Đậm']],
            'zoom'=>['Phóng to',105,'Áp dụng cho chế độ phóng.',100,120,'%'],
        ]],
        'letter'=>['about','Chuyển động phong thư',[
            'duration'=>['Thời lượng mở thư',820,'Đặt 0 để tắt chuyển động.',0,2000,'ms'],
        ]],
        'principle'=>['about','Triết lý làm việc',[
            'trigger'=>['Thao tác','click','Cảm ứng luôn dùng chạm.',['click'=>'Nhấn','hover'=>'Rê chuột']],
            'effect'=>['Hiệu ứng','flip-horizontal','Hướng lật của từng thẻ.',['flip-horizontal'=>'Lật ngang','flip-vertical'=>'Lật dọc','fade'=>'Hòa mờ','none'=>'Tắt']],
            'duration'=>['Thời lượng',600,'Thời gian lật một mặt.',300,1500,'ms'],
        ]],
        'orbit'=>['about','Quỹ đạo giá trị',[
            'enabled'=>['Chuyển động',true,'Tắt để giữ nguyên các chi tiết trang trí.'],
            'speed'=>['Thời gian một vòng',52,'Chu kỳ lớp chính, lớp phụ quay chậm hơn.',10,120,'giây'],
            'direction'=>['Chiều quay','normal','Chiều quay của chấm xám.',['normal'=>'Thuận chiều kim đồng hồ','reverse'=>'Ngược chiều kim đồng hồ']],
        ]],
        'search'=>['shared','Tìm kiếm',[
            'enabled'=>['Bật tìm kiếm',true,'Hiện kính lúp trên thanh đầu trang.'],
            'placeholder'=>['Gợi ý nhập','Tìm kiếm nội dung, dự án...','Dòng chữ khi chưa nhập từ khóa.'],
            'live'=>['Gợi ý trực tiếp',true,'Tối đa 6 kết quả khi nhập từ hai ký tự.'],
        ]],
    ];
}

function kt26_config($group) {
    $settings = [];
    foreach (kt26_controls()[$group][2] as $name=>$spec) {
        $default = $spec[1];
        $value = get_field('field_kt26_'.$group.'_'.$name,'option');
        if ($value === null || $value === '') $value = $default;
        if (is_bool($default)) $value = (bool)$value;
        elseif (is_int($default)) $value = is_numeric($value) ? min($spec[4],max($spec[3],(int)$value)) : $default;
        elseif (isset($spec[3])) $value = is_string($value) && isset($spec[3][$value]) ? $value : $default;
        else $value = sanitize_text_field($value);
        $settings[$name] = $value;
    }
    return $settings;
}

function kt26_register_controls($make) {
    foreach (kt26_controls() as $group=>[$page,$title,$specs]) {
        $fields = [];
        foreach ($specs as $name=>$spec) {
            [$label,$default,$help] = $spec;
            $extra = ['default_value'=>$default,'instructions'=>$help];
            if (is_bool($default)) {
                $type = 'true_false';
                $extra['ui'] = 1;
            } elseif (is_int($default)) {
                $type = 'number';
                $extra += ['min'=>$spec[3],'max'=>$spec[4],'append'=>$spec[5],'step'=>1];
            } elseif (isset($spec[3])) {
                $type = 'select';
                $extra['choices'] = $spec[3];
            } else $type = 'text';
            $fields[] = $make($group.'_'.$name,$label,$type,$extra);
        }
        acf_add_local_field_group(['key'=>'group_kt26_'.$group,'title'=>$title,'fields'=>$fields,'menu_order'=>10,
            'location'=>[[['param'=>'options_page','operator'=>'==','value'=>'kt26-'.$page]]]]);
    }
}
