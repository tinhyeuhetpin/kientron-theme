# Cài đặt và nâng cấp 1.4.0

## Nâng cấp trực tiếp từ 1.3.0

1. Dùng staging riêng. Sao lưu database, uploads và mã child, giữ ZIP 1.3.0. Ghi lại trang tĩnh, ID, liên kết dự án và form. Trong **Kiến Tròn Studio → Sao lưu và khôi phục cấu hình**, lưu bản thủ công. Bản này nằm cùng database, không thay thế bản sao toàn site.
2. Giữ Theratio, ACF Pro, plugin đăng ký ot_portfolio cùng portfolio_cat, Contact Form 7 và các plugin nội dung cũ. Studio không cần Elementor cho bố cục mới.
3. Vào **Giao diện → Thêm giao diện → Tải giao diện lên**, chọn **theratio-child-1.4.0.zip**. Xác nhận thay phiên bản đang cài. Nếu child chưa kích hoạt, kích hoạt đúng Kiến Tròn Studio. Không sửa theme cha.
4. Không cần nhập lại dữ liệu hoặc gán lại Page. Mở **Kiểm tra hệ thống** để kiểm tra HTML khách, slider và danh mục. Đặt bộ lọc nếu tên danh mục khác chuẩn. Xem **KT08-ADMIN-GUIDE.md**. Xóa cache có liên quan và thử trong cửa sổ riêng tư.
5. Đối chiếu Menu, slider 5 giây cũ, ảnh dịch vụ, thư, thẻ, quỹ đạo, tìm kiếm, URL chi tiết, biểu mẫu và các trang ngoài Studio. Chỉ thử gửi form ở nơi có chặn email thật.

## WordPress mới

Cài đủ theme cha và plugin như trên. Sau khi bật child, mở **Kiến Tròn Studio → Thiết lập giao diện**. Gán năm Page riêng hoặc chọn tạo khi thiếu, chọn trang tĩnh và bật giao diện chi tiết nếu phù hợp. Chọn nguyên gói **kientron-demo-import-1.4.0.zip** ở phần nhập nội dung, cần PHP ZipArchive, GD hoặc Imagick và giới hạn tải lên/POST đủ lớn, đề xuất từ 8 MB. Giữ các nhóm muốn dùng, tránh ghi đè dữ liệu đã có. Chỉ chọn tạo dự án mẫu hoặc form sau khi xác nhận nội dung và quyền sử dụng. Xác nhận và bấm Hoàn thành thiết lập. Kiểm tra giá, liên hệ và nơi nhận thư. Demo không tự tạo danh mục hoặc nhập ID từ máy khác.

Gói 1.4.0 bổ sung settings.json. Khi nhập bình thường chỉ điền cấu hình chưa lưu, kể cả khi dữ liệu hiện có là 0 vẫn được giữ. Các gói 1.2 và 1.3 vẫn được chấp nhận. Riêng chức năng cập nhật ảnh dịch vụ cần 1.3 hoặc 1.4. Không đổi nội dung hay nén lại các ZIP, trình nhập kiểm SHA-256.

## Phục hồi

Lưu lại dữ liệu mới trước khi phục hồi. Mở **Sao lưu và khôi phục cấu hình**, kiểm tra ngày và phạm vi rồi chọn bản phù hợp. Bản 1.3 chỉ có các trường cũ. Muốn phục hồi cả thiết lập mới, tạo bản lưu sau khi nâng cấp và trước khi tùy chỉnh. Bản tự động có thể đưa nội dung vừa tạo chưa chỉnh sửa vào thùng rác, ảnh được giữ. Nếu phải quay về 1.3.0, phục hồi cấu hình và cài lại child đã sao lưu qua WP Admin. Kiểm tra lại trang tĩnh, URL, dữ liệu và cache. Không phục hồi toàn database nếu chưa xử lý các thay đổi phát sinh.
