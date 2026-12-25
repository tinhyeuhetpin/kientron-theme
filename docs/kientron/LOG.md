# Nhật ký Kiến Tròn

## 25/12/2026 • KT01

- Đọc Canva DAHea93H9Zk, 6 trang, đối chiếu văn bản, thumbnail và liên kết trang 4 → 5. Chưa xuất asset gốc.
- GitHub main 3c3f33e277c32877f2f33e778deff65efc71f479. Đọc style.css child, functions.php và single-ot_portfolio.php parent. Clone HTTPS lỗi chứng chỉ, dùng kết nối GitHub để đọc, ghi và kiểm tra commit.
- Tạo nhánh codex/kientron-canva-acf. Commit 814d859b06e346d4639239bf6a84b733220faa52 thêm functions.php (ACF và chọn template), studio.php (6 view), studio.css (bố cục responsive). Đã kiểm tra diff GitHub chỉ có 3 tệp mới. Tree-sitter PHP không phát hiện lỗi cú pháp ở hai tệp. Môi trường không có PHP CLI, chưa chạy WordPress, chưa test form, chưa đối chiếu ảnh render.
- Ghi PLAN.md, LOG.md, CODEX.md. Không thay đổi live, DB, parent hoặc main. Tiếp theo KT02. Chưa có ZIP đã kiểm thử.

## Mẫu ghi tiếp

Ngày giờ GMT+7 | mã việc | SHA gốc | thay đổi và lý do | tệp/ID ảnh hưởng | lệnh thử và kết quả | bằng chứng | tồn đọng | hoàn tác | bước tiếp. Ghi SHA kết quả tại mục kế tiếp hoặc tham chiếu lịch sử Git.
## 2026-12-25 13:47 GMT+7 | KT02 | từ 52a4ab6

- Fetch, switch đúng nhánh sạch. Đọc mã và so sáu màn hình Canva. Thêm inc/routing.php, inc/status.php và mẫu form.txt. Giữ key ACF, bỏ qua ID trùng, archive trùng URL, preview và trang bài viết.
- PHP 8.4 lint đạt. Kích hoạt trên WP 7.1 SQLite riêng, ACF Pro 6.5.0.1 đăng ký 29 trường, CF7 6.1.7. Kiểm tra kt26_mapping() trả 5 URL hợp lệ (ID thử 4–8), form 31, dự án 17–30, CPT/taxonomy thử. Chặn mail ra ngoài. Parent có notice bản dịch sớm cả trước khi bật child.
- Chưa có staging/DB thật để sao lưu, kiểm tra URL và nhập liệu thật. Không đưa dữ liệu khách vào Git. Hoàn tác bằng bỏ gán và tắt single hoặc revert commit. Tiếp KT03.

## 2026-12-25 13:51 GMT+7 | KT03 | từ c0ea155

- Tách studio.php, inc/render.php và parts, thêm studio.js và CSS giới hạn kt26. Đối chiếu mẫu Canva gồm hero, dải số, thư mở, triết lý, sơ đồ, giá, lưới, gallery và form. Bỏ header/footer trang chi tiết và footer liên hệ theo mẫu. Thêm URL TikTok, giữ các key cũ.
- Tải từng ảnh riêng vào Media Library thử, không chụp trang làm giao diện. Ảnh dịch vụ, triết lý, đối tác dùng thay thế, font hệ thống, nội dung rút gọn, liên hệ giả và giá chỉ để thử. Thiếu bản xuất đầy đủ và xác nhận giá.
- PHP lint, node --check và 6 URL khách trả 200 đúng body. Đã sửa xung đột biến toàn cục page làm sai tiêu đề WP. Chưa kiểm Elementor thật. Hoàn tác revert KT03. Tiếp KT04.
