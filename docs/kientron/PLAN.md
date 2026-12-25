# Kiến Tròn Studio • kế hoạch triển khai

[Canva gốc](https://www.canva.com/design/DAHea93H9Zk/pEnrYTv3XvJrEbE8edY-DQ/edit) · 6 màn hình. Đã đọc văn bản và xem cả sáu ảnh thu nhỏ. Metadata ghi 1366 × 768 nhưng ảnh xem trước dài khác nhau. Đối chiếu theo từng khối, không khóa chiều cao trang. Bản đầu dùng Arial và khoảng cách ước tính. Cần xác minh font, logo, ảnh, icon, lớp nền và kích thước từ bản xuất gốc.

## Kiến trúc và phạm vi

main tại 3c3f33e277c32877f2f33e778deff65efc71f479 là bản nhập Theratio và child. Parent nạp Bootstrap, Swiper, script Elementor, có archive/single ot_portfolio và taxonomy portfolio_cat. Repo không chứng minh môi trường live có cùng plugin, dữ liệu hay phiên bản. Giữ parent nguyên trạng, CSS giới hạn bởi body.kt26. template_include ưu tiên 99 chuyển theo ID trang, không thay post_content. Trang không gán giữ template cũ. Trang preview dùng template cũ. Chi tiết bật riêng cho toàn bộ ot_portfolio. Kiểm tra xung đột URL archive và trang dự án trước khi gán.

|Canva|ACF và nội dung cần nhập|Điểm cần đối chiếu|
|---|---|---|
|1 Trang chủ|Ảnh hero, lời mở đầu, 3 số liệu 4+/160+/160+, 4 dịch vụ, gallery đối tác, 4 dự án, 4 bước|Menu đen, hero 37/63, dải số tối, nền nét vẽ, dải ảnh liền, mũi tên quy trình, thanh mạng xã hội dọc|
|2 Về chúng tôi|Ảnh, câu chuyện, 3 triết lý, 4 giá trị|Logo và phong thư, ảnh đơn sắc, sơ đồ tròn bên trái danh sách|
|3 Dịch vụ|Dùng lại dịch vụ trang chủ, 3 dòng bảng giá|Kiến trúc 140.000–250.000, nội thất 100.000–150.000, cảnh quan 30.000–80.000 đồng/m². Xác nhận giá trước công bố|
|4 Dự án|Ảnh đại diện, tiêu đề và portfolio_cat|Lưới 3 cột, lọc tất cả, nhà ở, nội thất, công trình dịch vụ, cảnh quan. Mở Nhà chị Trang sang mẫu 5|
|5 Chi tiết|Trong từng dự án nhập đơn vị, địa điểm, câu chuyện, gallery|Ảnh và lời kể song song, gallery bất đối xứng. Kiểm tra nội dung Elementor cũ khi thiếu câu chuyện|
|6 Liên hệ|Lời mời, thông tin chung, chọn form|Form trắng bo góc trên nền tối. Họ tên, điện thoại, dịch vụ, loại công trình, lời nhắn. Bản mẫu không hiện footer, trang 5 không hiện khung chung. Bản đầu dùng header/footer chung, cần đối chiếu|

## Lộ trình và tiêu chí hoàn thành

1. **KT01 • nền tảng đã push.** Mã ở theratio-child. ACF Pro đăng ký trường bằng PHP, tiền tố kt26_. Options dùng chung toàn site, hồ sơ lưu từng dự án. Không kèm plugin trả phí. Kiểm tra parent, PHP, ACF Pro, plugin đăng ký CPT và taxonomy, Contact Form 7 (lựa chọn tạm cho form) trên bản sao staging.
2. **KT02 • dữ liệu.** Sao lưu DB, uploads và theme đang chạy. Ghi ID, slug, template, ảnh, menu, permalink và ảnh chụp trước đổi. Bật child trên staging. Mở Kiến Tròn Studio, nhập nội dung bảng trên, chọn 5 Page khác nhau, đặt Trang chủ tĩnh đúng ID ở Cài đặt → Đọc. Không dùng trang bài viết làm Page đích. Chọn form đã cấu hình gửi thử vào hộp thư kiểm thử. Nhập logo, nền bản vẽ, địa chỉ, email, điện thoại và URL mạng xã hội. Chỉ bật chi tiết sau khi kiểm tra dữ liệu cũ. Không tự tạo bản sao trang. Xóa cache, mở URL thật ở cửa sổ khách, kiểm tra body.kt26 và thay thử một trường. Nếu còn nội dung cũ, kiểm tra ID, trang tĩnh, rewrite archive, Elementor, cache máy chủ/CDN và template thực tế.
3. **KT03 • hoàn thiện hình ảnh.** Xuất từng asset được phép dùng, gắn Media Library, alt và kích thước phù hợp. Hoàn thiện các chi tiết trong cột cuối, trạng thái focus, bộ lọc đang chọn, menu di động. Bổ sung cảnh báo thiếu plugin, trùng ID, dữ liệu rỗng. Kiểm tra CSS và JS parent trên cả trang cũ lẫn mới.
4. **KT04 • nghiệm thu.** PHP lint, kiểm tra console và debug.log. Chụp cả 6 trang tại 390, 768, 1366, 1920 px, so với Canva, ghi sai lệch. Thử bàn phím, bộ lọc và trang 2, liên kết, form lỗi/thành công, thiếu ảnh, tắt ACF và CF7, dự án bảo vệ mật khẩu. Không gửi mail khách thật. Chỉ đạt khi thay dữ liệu ACF thấy ngay ở URL khách, không tràn ngang, không lỗi PHP/JS và không mất URL cũ.
5. **KT05 • phát hành.** Tạo ZIP chỉ chứa theratio-child/ với style.css ngay dưới thư mục đó, cài thử trên staging có parent. Ghi phiên bản, checksum và kết quả. Chờ duyệt trước merge/live. Hoàn tác bằng bỏ gán Page và tắt chi tiết, phục hồi theme và thiết lập trang tĩnh trước đó, xóa cache, kiểm tra URL. Khôi phục DB từ snapshot nếu có migration sai, tránh ghi đè dữ liệu mới.
