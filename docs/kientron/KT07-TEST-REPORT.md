# KT07 · Kiểm thử bản 1.3.0 ngày 29/12/2026

## Kết luận

Đề xuất đưa 1.3.0 lên staging để khách duyệt. Chỉ chạy tại localhost. Không thay theme cha, không merge main, không triển khai production. Dữ liệu thử không đại diện cho toàn bộ dữ liệu thật.

## Hai lần cài ZIP cuối qua WP Admin

WordPress 7.1, PHP 8.4.13, SQLite, Theratio 1.3.8, ACF Pro 6.5.0.1, OT Portfolios 1.0, CF7 6.1.7. Chrome và Playwright. Mỗi site có database và uploads riêng. Sau khi sửa logo và ngắt dòng từ lượt thử đầu, tạo lại database mới và bản sao 1.2.0 để cài lại đúng ZIP cuối. Kiểm tra SHA-256 từng tệp đã cài đạt 24/24 trên mỗi site.

| Site | Kết quả quan sát |
|---|---|
| N, cổng 18864 | Cài WordPress mới, kích hoạt plugin, tải ZIP, kích hoạt child. Chỉ sau khi xác nhận thiết lập và nhập demo mới tạo 5 Page, 4 dự án và form. Kiểm tra HTML khách nhận diện trang chủ và cả hai asset. |
| U, cổng 18861 | Từ bản 1.2.0 có sửa lời mở đầu và mô tả Kiến trúc trong ACF, chọn thay phiên bản đã cài. Giữ trang #30–34, form #40 và danh sách nổi bật #35–38. Giữ cả hai đoạn tùy chỉnh khi thay ảnh và nhập lại. |
| Đối chiếu | 10 Page và dự án công khai có cùng ID, URL, tiêu đề, post_content, ID ảnh đại diện và gallery. SHA-256 tập dữ liệu đối chiếu trước và sau đều là f40c02c051a212c752d09bf10da758495d3486c26ea8cd8d6293e14a5cc4e1ce. |

## Kiểm tra chức năng

- PHP lint 18 tệp child, node --check ba tệp JS. Kiểm tra 0/1/2/3 bằng ACF và render PHP, đảo ID, trùng, ID mất, sai loại, khôi phục thứ tự và dự phòng. Mô phỏng draft, mật khẩu, thiếu thumbnail và thiếu URL bằng cache hoặc filter trong tiến trình PHP, xác nhận đúng tên và lý do bị loại.
- Chrome trên U chạy tự động sau 5 giây, 1 → 2 → 3 → 1. Bấm từng ảnh mở đúng URL, tiêu đề và lớp postid của Nhà chị Trang #35, Kim Đồng House #36, Tân Hội House #37. N chọn riêng #24, #26, #23 trong ACF, đối chiếu ID cả ba trang đích rồi xóa lựa chọn thử. Nút Xem dự án mở danh sách. Đạt dừng thủ công, hover, focus, Tab, Enter, mô phỏng document.hidden và visibilitychange, vuốt bằng sự kiện cảm ứng Chrome, giảm chuyển động, tắt JS vẫn bấm ảnh đầu.
- Nhập lại ZIP 1.3.0 ở N xử lý 0 trường, số Page, dự án và form giữ nguyên. Lời thử hiển thị với khách, khôi phục thủ công thành công. Từ chối ZIP theme đưa nhầm vào trình nhập. U nhận ZIP 1.2.0 theo chế độ giữ trường đã có, xử lý 0 trường.
- U chọn riêng ảnh 1, xác minh ba ảnh khác, tiêu đề, mô tả, URL menu và ảnh Triết lý vẫn giữ. Phục hồi tự động trả danh sách ban đầu. Thay cả bốn, lặp lại báo ảnh đã khớp, không tạo bản sao. SHA từng tệp nguồn trong uploads khớp gói. Kiểm tra hàm ghép khi đảo hàng và tên trùng. Nonce sai cho xem trước và cập nhật đều trả 403.
- Bốn nhãn hiện đúng trên dữ liệu 1.2.0, đảo hai hàng trong ACF, lưu và kiểm tra nhãn đi cùng rồi trả thứ tự cũ. Enter và Space mở đóng thư, cuộn đến nội dung. Trên 360 px thử chạm ở cỡ chữ gốc và 200%, không mất chữ.
- Menu di động Enter và Escape đạt. Tạo danh mục thử trên U, lọc từ 4 xuống đúng một công trình rồi bỏ danh mục thử. CF7 trả invalid và sent, mail bị chặn bằng pre_wp_mail. Chưa kiểm tra SMTP thật.
- Không thấy lỗi JS ứng dụng, HTTP 4xx hoặc tràn ngang trong hai ma trận khách. Chặn yêu cầu ngoài, loại log script antivirus chèn. Không ghi nhận warning child. Có notice tải bản dịch Theratio sớm và cảnh báo kiểm tra cập nhật WordPress.org khi chặn mạng.

## Hình ảnh và giới hạn

Đã xem sáu bảng so sánh 48 ảnh trước và 96 ảnh sau cho Trang chủ, Về chúng tôi, Dịch vụ, Dự án, Liên hệ và Chi tiết ở 360, 390, 768, 1024, 1280, 1366, 1440, 1920 px. Kiểm tra riêng từng slide, thư, thẻ và hàng giá trị. Hai trang dịch vụ dùng cùng bốn ảnh. Khi rê chuột, một mục nâng 7 px và trả về vị trí cũ. Ảnh cận cảnh trong N, ảnh dự án và kiểm tra nâng cấp trong U. Thư mục before dùng bản sao 1.2.0 cùng dữ liệu sửa thử. Các bảng compare xếp từ trên xuống theo before, N và U.

| Mẫu | Đối chiếu |
|---|---|
| 1 | Hero desktop 37/63, ảnh nhà đầu tiên và ba vạch, thêm nút dừng. Không có avatar Canva. Chỉ hiện liên kết mạng xã hội đã nhập, bộ thử chỉ có email ở cột dọc. |
| 2 | Tách chính xác bốn PNG 434 × 236 từ ảnh 2048 × 509, không có chữ, lề hoặc ảnh dựng lại. Có thể mềm trên màn hình mật độ cao. Khác chiều dài mô tả tùy nội dung ACF. |
| 3 | Phong bì rộng tối đa 360 px, giấy thật bằng HTML, hai nếp gấp, vạt và bóng CSS. Đã sửa nền logo đen sau lượt đầu. Dòng hướng dẫn nằm ngoài thư. |
| 4 | Vòng tròn, cung và icon vẽ lại bằng CSS/SVG, nền dùng bản vẽ đã có. Font hệ thống, hình nền và độ cong khác mẫu. Từ 1000 px trở xuống dùng danh sách dọc. |

Chưa thử trên thiết bị vật lý, Safari, Firefox, staging, Elementor thật, cache CDN hoặc production. Cần xác nhận ba dự án thật, quyền ảnh, giá, thông tin liên hệ và địa chỉ nhận form trước khi công bố. Chưa gửi email ra ngoài.

## Tái kiểm tra

Dùng Chrome và playwright-core với hai site thử trên. Chạy node docs/kientron/kt07-matrix.cjs N và U riêng, sau đó node docs/kientron/kt07-interactions.cjs trên U. Không chạy các kịch bản form ở nơi chưa chặn gửi thư. Bộ tạo gói kt07-package.php cần PHP GD, ZipArchive, dist/Canva và đường dẫn ảnh tham chiếu 2. Khi tạo lại, kiểm tra SHA trước khi dùng. Tệp khách và ZIP chỉ lưu ở dist.

Trên U, kiểm tra 8 chiều rộng với 24 lần chọn slide, 8 lần mở và đóng thư, 96 lượt rê vào và rời mục (4 dịch vụ × 2 trang và 4 giá trị ở mỗi độ rộng). So URL slide với thẻ nổi bật, vị trí sau chuyển động, thứ tự ảnh dịch vụ và transform từng mục đều đạt.

## SHA-256 tại dist

| Tệp | SHA-256 |
|---|---|
| theratio-child-1.3.0.zip | 2F621FE3377A801B9FF3437362D3414F4EAFBC0094848CC18DAD3DBA19DBCCFA |
| kientron-demo-import-1.3.0.zip | BA95A217B71B9A0239BD938EA139C42038FAF3F9E1B661775543BF056EE8FFCE |
| KT07-QA.zip | F5E90D21986F7EF6B9D94AF4C3BDA9946C0949F64BD25D9730ECA35DC5F8E3FF |
