# Kiến Tròn Studio 1.3.0 · Cài và nâng cấp

## Chuẩn bị bản thử

- Sao lưu database, uploads và hai theme. Ghi lại URL và ID trang, form, dự án. Trên 1.2.0 vào **Kiến Tròn Studio → Sao lưu và khôi phục cấu hình** và lưu bản thủ công. Giữ riêng bản sao toàn site vì bản lưu Studio chỉ chứa cấu hình.
- Giữ Theratio trong thư mục theratio, ACF Pro, OT Portfolios và Contact Form 7 nếu dùng form. Không cần Elementor cho các mẫu Studio. Giữ plugin mà nội dung cũ cần. Để nhập ảnh cần PHP ZipArchive, GD hoặc Imagick và quyền tải tệp. Nên đặt giới hạn tải và POST từ 8 MB.
- Dùng **Giao diện → Thêm giao diện → Tải giao diện lên**, chọn **theratio-child-1.3.0.zip**. Nếu đã cài, kiểm tra tên và số phiên bản rồi chọn thay bản hiện tại. Kích hoạt nếu cần. Gói demo và QA không phải theme.

## Site đang chạy 1.2.0

**Không cần chạy lại thiết lập trang hoặc nhập lại ACF.** Cập nhật theme giữ nguyên các ảnh dịch vụ cũ cho đến khi bạn chọn thay.

1. Vào **Kiến Tròn Studio → Trang chủ → Dự án đầu trang**. Chọn tối đa ba công trình công khai, không mật khẩu, đủ ảnh đại diện và URL. Kéo theo thứ tự rồi lưu. Để trống sẽ dùng tối đa ba mục hợp lệ đầu tiên trong **Dự án → Dự án nổi bật**. Khi đã chọn riêng, hệ thống không tự bù. Không có mục hợp lệ thì dùng ảnh trang chủ hoặc ảnh đại diện Page. Một mục hiển thị ảnh tĩnh có liên kết.
2. Vào **Kiến Tròn Studio → Thiết lập giao diện**, cuộn xuống **Chỉ cập nhật ảnh dịch vụ** bên dưới nút Hoàn thành thiết lập. Chọn nguyên tệp **kientron-demo-import-1.3.0.zip** tại đây. Đợi xem trước, so từng cặp, đánh dấu ảnh muốn thay, xác nhận rồi bấm **Cập nhật ảnh đã chọn**. Để trống các ảnh riêng muốn giữ. Không cần chọn thay toàn bộ trường. Ảnh dùng chung cho Trang chủ và Dịch vụ.
3. Ghép tự động chỉ áp dụng khi nhận diện được một hàng duy nhất theo tên Kiến trúc, Nội thất, Cảnh quan, Giám sát thi công. Với tên riêng hoặc tên trùng, chọn ảnh thủ công trong **Kiến Tròn Studio → Dịch vụ**. Gói 1.2.0 vẫn dùng được trong phần nhập thông thường, không có bốn ảnh mới. Không nén lại gói vì hệ thống kiểm SHA-256.
4. Tại **Về chúng tôi**, sửa tên, tiêu đề và nội dung thư. Logo mặc định là logo đầu trang đảo màu. Có thể chọn riêng logo đen nền trong suốt. Chỉnh tên, tiêu đề và chú thích vòng tròn. Trong **Giá trị cốt lõi**, kiểm tra **Nhãn** từng hàng trước khi kéo sắp xếp và lưu. Hàng cũ lấy nhãn theo tiêu đề chuẩn, sau đó theo vị trí 1–4 nếu chưa khớp. Kiểm tra lại nhãn nếu đã đổi cả tên và thứ tự. Ảnh biểu tượng chọn riêng được ưu tiên.
5. Tại **Kiểm tra hệ thống**, xem cảnh báo dự án và bấm **Kiểm tra HTML khách**. Xóa cache trang, máy chủ và CDN trên môi trường được phép. Mở cửa sổ riêng tư để kiểm tra menu, ba ảnh và URL đích, bốn dịch vụ ở hai trang, thư, nhãn, danh mục và form.

## Site mới

Sau khi kích hoạt, làm theo [thiết lập 1.2.0](KT06-INSTALL.md) mục 3 nhưng dùng gói demo **1.3.0** trong phần **Nhập giao diện mẫu giống bản bàn giao**. Chọn năm Page, cho phép tạo nếu còn thiếu, xác nhận trang chủ tĩnh và chọn giao diện chi tiết nếu phù hợp. Chỉ chọn tạo bốn dự án và form khi đã xác nhận dữ liệu. Không ghi đè trường đã có. Kiểm tra giá, ảnh, thông tin liên hệ và địa chỉ nhận thư trước khi công bố. Bản mới chưa gán trang vẫn giữ giao diện cũ.

## Hoàn tác

Giữ lại thay đổi mới phát sinh trước khi phục hồi. Trong **Sao lưu và khôi phục cấu hình**, kiểm tra thời điểm, chọn bản trước lần cập nhật ảnh hoặc bản thủ công rồi xác nhận. Bản tự động được thay khi thiết lập lần sau có thay đổi. Khôi phục có thể đưa đối tượng mới do thiết lập tạo chưa chỉnh sửa vào thùng rác. Ảnh vẫn trong Media Library để tái sử dụng. Nếu cần quay lại mã 1.2.0, cài lại ZIP child đã lưu sau khi phục hồi cấu hình. Kiểm tra trang tĩnh, URL và cache. Với dữ liệu ngoài Studio, dùng bản sao toàn site có kiểm soát.
