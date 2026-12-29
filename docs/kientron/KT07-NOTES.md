# KT07 · Ghi chú thay đổi theo bốn ảnh ngày 29/12/2026

Trạng thái **đặc tả chờ triển khai**. Mốc đối chiếu [v1.2.0](https://github.com/tinhyeuhetpin/kientron-theme/tree/fd84934d43ae7886a7aa853f99a2c6cc95cc7347/theratio-child). Đề xuất v1.3.0. Xem [lệnh thực thi](KT07-CODEX.md). Ảnh khách nằm trong cuộc trao đổi, không đính kèm ảnh riêng tư vào Git. [Canva](https://www.canva.com/design/DAHea93H9Zk/pEnrYTv3XvJrEbE8edY-DQ/edit) là nguồn đối chiếu phụ.

## A · Trang chủ · image(20261229-140422).webp

parts/home.php hiện gọi kt26_picture một lần. Giữ menu đen, cột giới thiệu trắng khoảng 37%, liên kết mạng xã hội dọc, chữ và nút Xem dự án dẫn tới danh sách. Chỉ vùng ảnh bên phải 63% chuyển giữa 3 công trình. Bấm ảnh mở đúng permalink dự án hiện tại. Ba vạch ngang mảnh ở góc dưới phải, vạch hoạt động sáng. Không dựng avatar bình luận màu tím của Canva. Không đổi khối Dự án nổi bật 4 ảnh phía dưới. Khách chưa chỉ định 3 ID. Admin chọn và kéo sắp xếp.

## B · Trang chủ và Dịch vụ · image(20261229-140551).webp

4 thẻ nền xám rất nhạt, ảnh ngang khoảng 1,84:1, lề trong đều, tiêu đề đậm, mô tả xám căn giữa. Giữ đúng từng ảnh, thứ tự và chữ. Tọa độ dưới đây là vùng ảnh tham chiếu gần đúng trên bản 2048 × 509, x tính từ trái, y khoảng 20–256. Kiểm tra mép trước khi xuất. Ưu tiên ảnh gốc tương ứng.

|Dịch vụ|Ảnh cần nhận diện|x|Mô tả|
|---|---|---|---|
|Kiến trúc|Biệt thự trắng mái tối, sân lát đá|20–454|Tư vấn và thiết kế kiến trúc|
|Nội thất|Phòng khách trắng kem, cửa vòm, đèn chùm|539–973|Tư vấn và thiết kế nội thất|
|Cảnh quan|Phối cảnh nhìn từ trên cao, nhà mái đen, sân vườn|1059–1492|Tư vấn, thiết kế và thi công cảnh quan|
|Giám sát thi công|Người đội mũ cạnh máy đo trên chân máy|1578–2011|Theo dõi tiến độ và kiểm tra chất lượng thi công|

inc/import.php hiện dùng $photo($i) chung cho services_list và principles. Tách nguồn dịch vụ. ZIP được kiểm tra theo SHA-256 cố định và trường đã có dữ liệu bị bỏ qua mặc định. Chỉ sửa ảnh mẫu trong ZIP mới sẽ không cập nhật site 1.2.0. Cần đường nâng cấp riêng từng ảnh.

## C · Về chúng tôi · image(20261229-140715).webp

parts/about.php đã có details.kt-letter. Ảnh mẫu 807 × 418, phong bì rộng khoảng 360, thân cao 246, giấy nhô khoảng 65. Nền trắng, giấy ngà, hai nếp gấp tam giác màu be và vạt trước hình thang, bóng mềm phía dưới. Logo nhỏ đen giữa đỉnh giấy, KIẾN TRÒN màu cam đất, dưới là hai dòng đen “BÌNH YÊN TRONG NHỮNG” / “ĐIỀU BÌNH THƯỜNG”. Giữ chữ thật, vùng kích hoạt rõ bằng focus. Đưa hướng dẫn đọc ra ngoài mặt giấy. Mở và cuộn tới phần câu chuyện, giữ thao tác đóng.

## D · Giá trị cốt lõi · image(20261229-140825).webp

Trái là vòng tròn đen, quỹ đạo mảnh, chấm cam, chữ Kiến Tròn / Giá trị cốt lõi / Bốn giá trị tạo nên tinh thần Kiến Tròn. Phải là bốn dòng theo cung, 02 và 03 thụt sang phải. Số đứng ngoài icon tròn đen, nhãn nhỏ cam đất viết hoa giãn chữ phía trên tiêu đề đen đậm và mô tả xám. Nền bản vẽ rất nhạt. Dưới đây là nội dung mẫu cho dữ liệu mới.

|Số và icon|Nhãn|Tiêu đề|
|---|---|---|
|01 · nhà|KIẾN TẠO|Thấu hiểu để kiến tạo|
|02 · bóng đèn|KHỞI Ý|Mỗi công trình, một câu chuyện|
|03 · thước góc|TINH GIẢN|Đơn giản nhưng không đơn điệu|
|04 · dấu kiểm tròn|VẸN TRÒN|Hoàn thiện để tạo giá trị|

1. Lấy con người và bối cảnh làm điểm khởi đầu, Kiến Tròn tìm kiếm giải pháp không gian phù hợp với nhu cầu, lối sống và giá trị riêng.
2. Mỗi thiết kế là sự chuyển hóa từ những câu chuyện, cá tính và cảm hứng riêng thành ý niệm kiến trúc độc đáo, không rập khuôn.
3. Theo đuổi vẻ đẹp giản dị có chủ đích, chắt lọc hình khối, tỷ lệ, vật liệu, ánh sáng và chi tiết. Không cầu kỳ hay phô trương, vẫn có chiều sâu và dấu ấn riêng.
4. Hướng đến sự đồng điệu giữa ý tưởng, kiến trúc, thi công và trải nghiệm, mỗi công trình không chỉ hoàn thiện về hình thức mà còn trọn vẹn về công năng, cảm xúc và giá trị sử dụng.

B và D chỉ nâng đúng thẻ hoặc dòng đang trỏ, trả lại khi rời. Đề xuất dịch lên 6–8 px, nảy nhẹ một lần trong 260–320 ms, bóng nhẹ cho thẻ dịch vụ. Giữ vùng nhận chuột cố định để không rung ở mép. Không làm di chuyển các mục bên cạnh.
