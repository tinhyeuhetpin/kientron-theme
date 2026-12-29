# Kiến Tròn Studio 1.4.0 · Quản trị giao diện

Đăng nhập bằng tài khoản quản trị, mở **Kiến Tròn Studio**. Trước khi sửa, vào **Sao lưu và khôi phục cấu hình** và lưu bản thủ công. Các mục dưới đây thuộc ACF Pro. Sau khi thay đổi từng màn, bấm **Cập nhật** và tải lại trang khách. Nếu chưa thấy thay đổi, kiểm tra cache WordPress, máy chủ và CDN trên môi trường được phép.

## Trang chủ → Cấu hình Slider

1. Trong **Dự án đầu trang**, chọn và kéo tối đa ba công trình công khai có ảnh đại diện, không đặt mật khẩu. Để trống sẽ lấy tối đa ba mục hợp lệ trong **Dự án → Dự án nổi bật**. Khi chọn riêng, hệ thống không tự bù. Một công trình hiển thị ảnh tĩnh có liên kết. Nếu không có mục hợp lệ, giữ ảnh trang chủ cũ.
2. Bật **Tự động phát** và nhập **Khoảng chuyển** từ 2 đến 30 giây. Đây là thời gian giữa hai lần bắt đầu chuyển. **Thời gian chuyển** từ 300 đến 2000 ms là thời lượng trượt hoặc hòa ảnh. Để ảnh có thời gian đứng yên, nên đặt thời lượng ngắn hơn khoảng chuyển.
3. **Trượt** chuyển ngang. **Hòa ảnh** làm mờ ảnh trước. **Zoom In** phóng dần, **Zoom Out** thu dần từ mức đã chọn. **Ken Burns** kết hợp phóng với dịch ngang nhẹ. Chọn **Độ phóng** 105–125%. Demo dùng Zoom In, 108%, 6 giây và 900 ms. Site 1.3 chưa cấu hình giữ Trượt, 5 giây và 480 ms.
4. **Dừng khi rê chuột** tạm dừng khi trỏ vào ảnh. **Vạch chọn ảnh** có thể đổi thành hai mũi tên bằng cách tắt. **Vuốt chuyển ảnh** dành cho cảm ứng. Khi focus nằm trong slider hoặc khi tab ẩn, thời gian tự chuyển tạm dừng. Nếu trình duyệt bật giảm chuyển động, dùng nút chọn ảnh thủ công.

## Dịch vụ → Hiệu ứng hiển thị

Dùng chung cho Trang chủ và Dịch vụ. Chọn Tắt, Nâng và tạo bóng, Nảy, Phóng thẻ, Phóng ảnh hoặc Nâng và phóng. Chọn độ nâng 2–30 px, thời lượng 150–1000 ms, bóng Tắt/Nhẹ/Vừa/Đậm, phóng 100–120%. Mặc định nâng 12 px, 350 ms và bóng vừa. Để kiểm tra, rê từ mép thẻ này sang thẻ khác trên thiết bị có chuột. Ảnh, tiêu đề và mô tả sửa riêng trong danh sách dịch vụ.

## Về chúng tôi

- **Chuyển động phong thư** điều chỉnh thời gian mở và đóng 0–2000 ms. Mặc định 820 ms, 0 tắt chuyển động. Logo đen nền trong suốt phù hợp với giấy ngà. Để trống logo sẽ dùng logo đầu trang đảo màu. Sửa tên trên thư, tiêu đề và Câu chuyện ở phần nội dung. Bấm hoặc chạm để mở, dùng Escape khi đang focus trong thư, bấm lại tiêu đề hoặc nút cuối thư để đóng.
- **Triết lý làm việc** chọn Nhấn hoặc Rê chuột, sau đó chọn Lật ngang, Lật dọc, Hòa mờ hoặc Tắt. Thời lượng 300–1500 ms, mặc định 600 ms. Tắt hiệu ứng vẫn cho xem nội dung. Cảm ứng chạm để xem và chạm lại để trở về. Ảnh, tiêu đề và nội dung lấy từ từng hàng triết lý. Hàng dài làm tăng chiều cao chung khi tải trang, không cắt chữ lúc lật.
- **Quỹ đạo giá trị** bật hoặc tắt, chọn 10–120 giây cho mỗi vòng chính. Số lớn quay chậm hơn. Mặc định 52 giây. Chiều quay áp dụng cho chấm xám, chấm cam đi ngược. Chỉ chuyển động khi nhìn thấy vòng tròn. Chữ và nhãn vẫn sửa ở các trường giá trị hiện có.

## Header và Footer → Tìm kiếm

Bật kính lúp, sửa dòng gợi ý và bật hoặc tắt gợi ý trực tiếp. Từ hai ký tự, chờ khoảng 300 ms để nhận tối đa sáu kết quả. Enter mở danh sách đầy đủ 12 mục mỗi trang. Tắt gợi ý trực tiếp vẫn có thể dùng Enter. Nút ×, Escape hoặc bấm ra ngoài đóng bảng. Chỉ tìm bài viết, Page và dự án đã công bố không khóa, gồm tên, nội dung, trích dẫn, địa điểm, đơn vị thiết kế và câu chuyện dự án. Không tìm mọi trường ACF hoặc nội dung chỉ lưu trong tùy chọn toàn site.

## Dự án → Bộ lọc dự án

- Để danh sách trống để tự nhận diện theo tên hoặc slug. **Tất cả** luôn ở đầu. Các nhóm chuẩn tiếp theo là Nhà ở, Nội thất, Công trình dịch vụ và Công trình cảnh quan. Nhóm khác có bài được xếp sau để giữ quyền truy cập cũ.
- Để chọn chính xác, thêm từng hàng, chọn danh mục có sẵn trong portfolio_cat, nhập nhãn thay thế nếu cần rồi kéo tay cầm số thứ tự. Không thêm hàng Tất cả. Khi đã chọn thủ công chỉ các hàng hợp lệ được hiển thị. Trình thiết lập không tạo danh mục.
- Mở **Kiểm tra hệ thống** để xem nhóm thiếu, trùng hoặc không khớp. Kiểm tra trang dự án bằng cửa sổ khách, chọn danh mục, sang trang kế tiếp, tải lại và mở một công trình. URL giữ ktcat khi phân trang, đổi nhóm đưa về trang đầu.
