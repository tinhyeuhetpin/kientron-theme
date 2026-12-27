# KT06A · Vì sao kích hoạt v1.1.0 vẫn thấy Theratio

Ngày 27/12/2026, GET công khai [trang chủ](https://kientron.com/) trả HTTP 200. Body có home, page-id-3599, wp-child-theme-theratio-child và royal_preloader. Có stylesheet theratio-style trỏ đến style.css của child, JS preloader, Theratio Elementor, CF7 và ảnh uploads/2020/05/client1.svg đến client6.svg. Không có kt26, kt-home, studio.css hoặc studio.js. Đọc riêng ba tệp style.css, studio.css, studio.js khớp f3595fd sau chuẩn hóa xuống dòng. ID này chỉ là quan sát, không phải giá trị cài đặt.

## Đã xác minh

HTML khách nhận là bố cục cũ. studio.php luôn thêm lớp body, còn inc/routing.php chỉ gắn wp_enqueue_scripts khi template_include ưu tiên 99 chọn được view. Mất cả lớp và hai tài nguyên cho thấy HTML không được tạo bởi Studio. CSS của Studio không thể khắc phục HTML này. Parent nạp style.css child qua get_stylesheet_uri nên sự hiện diện của tệp đó chỉ chứng minh theme đang hoạt động.

Lỗi triển khai tái hiện được từ mã và quy trình KT02–KT05. ZIP 1.1.0 chỉ có 18 tệp theme. Kích hoạt không gán Page, không nhập ảnh, không điền options. Script seed.php bên ngoài ZIP đã tạo trang và dự án thử, gọi update_field bằng key, đổi page_on_front và show_on_front trước khi chụp. KT05 cài lại trên cùng DB nên các giá trị đó vẫn còn. Trên site chưa cấu hình, get_field('kt26_home','option') rỗng, kt26_mapping coi ID 0 là chưa chọn. kt26_view trả chuỗi rỗng và trả template gốc ngay cả khi WordPress đã có trang chủ tĩnh. Đây là thiếu sót trong khâu cài đặt và nghiệm thu.

## Cần quyền quản trị hoặc staging để phân biệt

Không thể đọc option hoặc xác nhận template PHP cuối cùng từ HTML công khai. Có thể thiếu ACF Pro (kt26_ready), sai ID, ID trùng, Page chưa công khai, trùng page_for_posts hoặc archive, show_on_front và page_on_front khác cấu hình. Preview, feed, embed và 404 bị loại theo thiết kế. Thiếu ot_portfolio hoặc portfolio_cat ảnh hưởng dữ liệu dự án và lọc, không tự chặn view home. JS Elementor do parent nạp không chứng minh Elementor hoạt động hoặc đã chặn template. Không có bằng chứng đủ để quy lỗi cho CDN, cache, plugin tối ưu hay filter ưu tiên cao hơn. Chưa xác định nguyên nhân riêng của lưới và SVG trong template cũ.

Sau thiết lập, đối chiếu Kiểm tra hệ thống với URL khách, kiểm tra mã HTML, yêu cầu CSS/JS và cache trang, máy chủ, CDN. Nếu mapping hợp lệ nhưng HTML khác, kiểm tra filter thay template trên staging. Không thay DB, nội dung Elementor hoặc bật/tắt plugin trên website thật.
