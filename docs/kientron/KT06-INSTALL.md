# Cài Kiến Tròn Studio 1.2.0

**Kích hoạt theme giữ nguyên giao diện cũ cho đến khi quản trị viên gán trang.** Hãy thử trên staging trước. Không nhập lại dữ liệu mẫu của KT04 và không lấy ID từ ảnh minh họa.

## 1. Chuẩn bị

1. Sao lưu database, uploads, theme và ghi lại trang chủ, trang bài viết, URL các Page và dự án. Kiểm tra có thể khôi phục. Không nhập dữ liệu thử lên production.
2. Giữ thư mục theme cha **theratio**. Bật ACF Pro, OT Portfolios (ot_portfolio và portfolio_cat) và Contact Form 7 nếu cần form. Không cần Elementor cho Studio. Nếu site cũ dùng Elementor hoặc Meta Box, giữ các plugin đó.
3. Kiểm tra PHP có ZipArchive, GD hoặc Imagick và giới hạn tải lên đủ cho gói hơn 2 MB. Nên đặt giới hạn tệp và POST ít nhất 8 MB.
4. Giữ nguyên hai tệp ZIP. Không giải nén, đổi nội dung hay nén lại gói nhập vì trình nhập kiểm tra SHA-256.

## 2. Cài hoặc cập nhật từ 1.1.0

Vào **Giao diện → Thêm giao diện → Tải giao diện lên**. Chọn **theratio-child-1.2.0.zip**, bấm **Cài đặt**. Nếu WordPress phát hiện phiên bản cũ, kiểm tra đã sao lưu sửa đổi riêng của child rồi chọn thay phiên bản hiện có. Kích hoạt Kiến Tròn Studio nếu chưa bật.

Mở **Kiến Tròn Studio → Sao lưu và khôi phục cấu hình** và lưu thủ công trước khi thay đổi. Mục này lưu các trường Studio dùng chung và cài đặt trang chủ trong cùng database. Cần bản sao lưu toàn site riêng để khôi phục tệp, dự án hay dữ liệu plugin.

## 3. Thiết lập giao diện Kiến Tròn

1. Vào **Kiến Tròn Studio → Thiết lập giao diện**. Xem trang chủ tĩnh, danh sách dự án, nhóm dự án và form. So từng ID với URL đang sử dụng. Trình thiết lập ưu tiên trang chủ hiện tại, các mục còn lại theo cấu hình, slug hoặc tiêu đề. Nếu có nhiều kết quả, chọn đúng Page.
2. Chọn đủ năm Page khác nhau. Không dùng trang bài viết, trang khóa, bản nháp hoặc URL trùng kho lưu trữ dự án. Không đổi slug. Chỉ đánh dấu **Tạo và xuất bản trang còn thiếu** khi không có Page phù hợp. Trang phụ bỏ trống sẽ không áp dụng Studio.
3. Chọn form hiện hữu hoặc chọn dùng form Kiến Tròn Studio nếu muốn bố cục năm trường. Nếu đã có form công khai cùng tên, trình nhập dùng lại. Bật **Dùng Studio cho tất cả chi tiết dự án** để có giao diện thứ sáu sau khi kiểm tra nội dung cũ. Không cần tạo Page chi tiết riêng.
4. Trong **Nhập giao diện mẫu giống bản bàn giao**, chọn **kientron-demo-import-1.2.0.zip**. Đây là gói dữ liệu, không tải qua mục cài theme. Giữ các mục cần nhập. Không đánh dấu thay trường đã có nếu muốn bảo toàn nội dung. Không chọn tệp khi chỉ gán trang. Một repeater đã có hàng được giữ nguyên cả nhóm.
5. Trên site đã có dự án, để Studio chọn tối đa bốn công trình công khai không khóa hoặc chỉnh tại **Dự án**. Trên site trống, chỉ chọn đăng bốn công trình khi đã kiểm tra tên, ảnh và quyền sử dụng. Nếu chưa xác nhận, bỏ chọn. Không tạo công trình giả để lấp chỗ trống.
6. Kiểm tra thông tin liên hệ, giá và quyền ảnh trước khi xuất bản. Nếu website dùng trường liên hệ riêng ngoài Studio, bỏ chọn nhóm liên hệ và đối chiếu thủ công. Không tự sao chép thông tin từ các plugin khác.
7. Xác nhận đặt trang chủ tĩnh rồi nhấn **Hoàn thành thiết lập** một lần. Đợi thanh tiến trình kết thúc. Đọc thông báo kết quả và số trường đã xử lý. Hệ thống lưu ID Media Library ngay trên site này.

## 4. Kiểm tra sau cài

- Vào **Kiểm tra hệ thống → Kiểm tra HTML khách**. Mong đợi body.kt26.kt-home và liên kết studio.css, studio.js. Nút này kiểm tra HTML trang chủ, không đo trạng thái tải tài nguyên. Plugin gộp tệp có thể đổi tên asset.
- Mở cửa sổ ẩn danh, kiểm tra năm mục menu và mở một dự án. Sửa thử lời mở đầu tại **Trang chủ**, lưu và tải lại URL khách. Các trang nội dung và Header và Footer dùng trường ACF Pro. Ảnh chi tiết chỉnh ở hồ sơ từng công trình.
- Xác nhận form đúng người nhận, trường và cấu hình SMTP trong CF7. Chỉ dùng hộp thư kiểm thử khi chưa được phép gửi thư thật. Kiểm tra di động, lọc và phân trang.
- Nếu vẫn thấy giao diện cũ, kiểm tra **Cài đặt → Đọc**, Page trùng, archive, trạng thái plugin và URL khách thay vì preview. Xóa cache trang, máy chủ và CDN trên môi trường được phép. Kiểm tra filter template của plugin nếu HTML vẫn khác. Không sửa theme cha.

## 5. Hoàn tác

Vào **Sao lưu và khôi phục cấu hình**, chọn bản trước lần thiết lập gần nhất hoặc bản lưu thủ công, đọc phạm vi và xác nhận. Phục hồi ghi đè các giá trị Studio dùng chung hiện tại. Bản tự động có thể chuyển Page, công trình và form vừa tạo chưa thay đổi vào thùng rác khi có quyền và thùng rác được bật. Kiểm tra lại các mục này trước và sau phục hồi. Tệp ảnh được giữ và tái sử dụng theo hash. Khi tiến trình bị ngắt, kiểm tra bản lưu gián đoạn và các đối tượng đã tạo. Kiểm tra lại cache, trang tĩnh và URL cũ. Không khôi phục toàn bộ database nếu có dữ liệu mới chưa sao lưu.
