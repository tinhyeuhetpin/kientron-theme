# Kiểm thử KT06 · 27/12/2026

## Môi trường và phương pháp

WordPress 7.1, PHP 8.4.13, SQLite Integration 3.2.1, Theratio 1.3.8, ACF Pro 6.5.0.1, OT Portfolios 1.0 từ nguồn plugin của Theratio và Contact Form 7 6.1.7. Chrome chạy bằng Playwright. Mỗi lần cài có thư mục, uploads và DB riêng. Không dùng DB KT04, không chạy seed.php, PHP hay SQL để nạp sẵn cấu hình Studio. Cài WordPress, bật plugin, tạo nội dung cũ của B, tải ZIP, kích hoạt, nhập, sửa và phục hồi qua giao diện quản trị. Thư bị chặn bằng pre_wp_mail trong môi trường thử. Các yêu cầu ngoài máy thử bị chặn, kể cả script do phần mềm chống virus trên máy chèn.

| Môi trường | Dữ liệu ban đầu | Kết quả |
|---|---|---|
| A | WordPress mới, chưa gán Studio | Trình thiết lập tạo năm Page khi xác nhận, trang chủ #8. Kiểm tra chạy lại, sửa ACF, phục hồi và nhập lại. |
| B | Classic Editor, sáu Page cũ gồm trang tĩnh #9, 11 công trình cũ gồm 1 nháp, chưa có Studio | Nhận đúng #9 theo Cài đặt → Đọc và #11, #13, #15, #17 theo tên. Không tạo lại Page. Đọc lại 17/17 ID và chuỗi nội dung gốc trong màn hình sửa. |
| F | WordPress mới lần nữa cho ZIP cuối sau khi sửa CF7 | Cài trực tiếp qua Thêm giao diện. Chọn tạo Page, bốn công trình Canva và form riêng trên site trống. Trang chủ #8, form #24, đủ sáu view. |
| C | Bản sao website thật | Chưa có quyền truy cập staging. Chỉ đọc website công khai. |

Môi trường F và B khớp từng byte 22/22 tệp trong ZIP cuối. Không tự áp cấu hình khi bật theme. Tên thư mục A trong bằng chứng là vòng kiểm thử ban đầu và thử nâng cấp. Dùng F và B để đối chiếu bản cuối.

## Kết quả quan sát

- Trên cả A, B và F, lưu lời mở đầu từ ACF thấy ngay trên URL khách. Chạy lại gói với cài đặt mặc định xử lý 0 trường nội dung, giữ lời đã sửa, số Page, dự án công khai và form không tăng. Có đúng bảy tệp ảnh nguồn sau khi nhập lại. Khôi phục thủ công trả nội dung đã lưu, gói sai bị từ chối, khôi phục tự động trả A và F về danh sách bài và B về trang chủ cũ #9. Trang ngoài phạm vi vẫn hiện nội dung gốc. Không xóa tệp ảnh khi hoàn tác.
- Sau phục hồi A, tra cứu form bằng slug từng nhận cả mục đã bỏ vào thùng rác, làm mất lựa chọn tạo form. Đã sửa để chỉ dùng lại form cùng tên đang xuất bản. Tải lại ZIP qua WP Admin trên A và B, chọn tạo form và kiểm tra trên F. CF7 trả lỗi khi bỏ trống và trạng thái sent khi hợp lệ trong A và F. Chưa thử giao thư thật.
- Hai ma trận cuối F và B gồm 96 ảnh toàn trang. Mỗi ma trận có 6 view × 360, 390, 768, 1024, 1280, 1366, 1440 và 1920 px. Đã mở bảng ảnh từng trang và so với 24 ảnh KT04 tại bốn kích thước chung. Logo header cao 49–68 px, logo đối tác 100 px. Hero desktop chiếm 63%, số liệu, dịch vụ, dải ảnh và quy trình bám bố cục KT04. Menu mở bằng Enter và đóng bằng Escape. Không tràn ngang, không có client1–6.svg, không thấy lỗi console ứng dụng hay tài nguyên 404 trong lượt chụp khách. Body và cả hai tệp Studio có trên từng view.
- Kiểm tra dự án B theo danh mục Nhà ở. Lúc đầu bài thử kỳ vọng hai kết quả trang 2, WP Admin xác nhận chỉ 10 bài xuất bản. Đã kiểm tra lại 9 + 1, giữ ktcat và ktpg, không lặp. Khi đổi viewport, Chrome có thể hủy decode đang chạy nếu đổi srcset. Bài thử chờ kích thước ảnh thực trước khi chụp lại.
- Công trình cũ không ảnh hiển thị thẻ tên thay vì gán sai ảnh. Trang chi tiết B dùng nội dung cũ. F dùng một ảnh gallery của chính công trình thay vì ảnh của công trình khác. Các ảnh dịch vụ, triết lý và logo đối tác là tài nguyên thay thế từng dùng ở KT04. Gói dùng văn bản Canva đầy đủ hơn, không sao chép số điện thoại thử, liên kết thử và dự án giả. Font hệ thống, số dự án và độ dài trang có thể khác. Dropdown CF7 theo ngôn ngữ WordPress thử.
- PHP lint 16 tệp và node --check 3 tệp JS đạt. Không ghi nhận warning của child. Có notice bản dịch sớm của Theratio và cảnh báo cập nhật WordPress.org khi mạng ngoài bị chặn. Khi quay về giao diện cha có warning mobile_builder trong builder.php trên B thiếu Meta Box và deprecated str_replace trong template-tags.php trên trang bài viết A và F sau khi phục hồi. Không sửa parent.

## Phạm vi bằng chứng

KT06-QA.zip chứa ảnh, matrix.json, bảng compare theo thứ tự KT04, F, B và kết quả kiểm thử. kt06-matrix.cjs là kiểm tra khách cho hai bộ dữ liệu cục bộ, cần playwright-core và Chrome. Không chạy vào site thật. Chưa kiểm tra dữ liệu Elementor thật, chính sách CDN, rewrite máy chủ production, xung đột plugin live, SMTP hay thiết bị vật lý. Chưa phê duyệt giá, liên hệ và ghép ảnh với tên công trình để công bố.
