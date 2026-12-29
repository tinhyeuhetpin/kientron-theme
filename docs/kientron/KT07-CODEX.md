# TASK-007 · Thực thi nâng cấp Kiến Tròn Studio từ 1.2.0

Bạn là Codex làm việc tại C:\Users\Black Wind\Desktop\Work\kientrontheme, repo tinhyeuhetpin/kientron-theme, nhánh codex/kientron-canva-acf. Thực thi lập trình, kiểm thử, đóng gói và push. Đọc AGENTS.md nếu có, docs/kientron/KT07-NOTES.md (đặc tả bắt buộc), LOG.md, KT06-INSTALL.md, KT06-TEST-REPORT.md và mã child. Fetch, kiểm tra trạng thái, bảo toàn thay đổi cục bộ và xác nhận fd84934 là tổ tiên. Không reset, force push, sửa parent, merge main hoặc deploy live. Không chạy lại nhiệm vụ KT02 từ đầu.

## KT07A · Slider

- Trong functions.php thêm Relationship kt26_hero_projects ở nhóm Trang chủ, ot_portfolio, trả ID, tối đa 3, giữ thứ tự. Giữ kt26_hero làm dự phòng. Cập nhật phân nhóm admin, backup/restore và kiểm tra cấu hình. Thiếu 3 ảnh hợp lệ phải báo admin tên dự án và lý do.
- Ở parts/home.php dùng danh sách đã chọn, nếu chưa cấu hình thì thử 3 dự án hợp lệ đầu từ kt26_featured. Loại trùng, sai loại, chưa publish, khóa mật khẩu, thiếu ảnh hoặc URL. Không tự thêm bài khi admin đã chọn. 0 dùng ảnh tĩnh cũ, 1 ảnh tĩnh có link, 2–3 chạy đúng số có sẵn. Không tạo dự án giả. Dùng ảnh đại diện responsive, liên kết get_permalink từng bài, ảnh đầu tải ưu tiên. Giữ khung ổn định.
- JS thuần, khởi tạo tách khỏi return sớm khi thiếu nút menu trong studio.js. Trượt ngang tự động mỗi 5 giây, lặp vòng. Ba vạch là nút có tên và trạng thái, có nút dừng/phát, hỗ trợ vuốt không gây mở nhầm link. Dừng khi hover, focus hoặc tab ẩn. Không tự phát lại sau khi người dùng bấm dừng. Chỉ slide hiện hành nhận Tab. Không JS vẫn có ảnh đầu bấm được. Tắt tự chạy và chuyển động khi prefers-reduced-motion.

## KT07B · Đúng ảnh dịch vụ

- Tìm ảnh gốc trong Canva, dist/Canva-Kien-Tron.zip, thư mục tài nguyên và ảnh khách theo NOTES. Nếu chỉ có ảnh số 2, tách riêng đúng bốn vùng ảnh, không lấy chữ hay viền, ghi rõ độ phân giải. Không lấy ảnh tương tự, ảnh dự án thay thế hoặc dựng lại bằng AI. Nếu thiếu nguồn, ghi BLOCKED cho phần ảnh, liệt kê tệp cần bổ sung và làm tiếp các phần độc lập.
- Dùng chung kt26_services_list cho hai trang. Sửa bộ tạo ZIP và inc/import.php, thêm kiểm tra định dạng, kích thước và danh sách hash được chấp nhận theo phiên bản, vẫn nhận ZIP cũ. Tính hash sau khi chốt gói dữ liệu, trước khi đóng theme. Không bỏ xác minh ZIP. Bổ sung lựa chọn chỉ cập nhật ảnh dịch vụ có xem trước từng cặp cũ/mới, khớp theo dịch vụ kể cả khi đảo thứ tự. Bỏ qua mục mơ hồ, giữ tiêu đề, mô tả, ảnh tùy chỉnh chưa chọn và principles. Kiểm tra quyền, nonce, backup, rollback và chống nhập trùng. Không yêu cầu bật thay toàn bộ trường.
- Áp dụng chuyển động NOTES cho riêng .kt-services_list và .kt-values. Giới hạn CSS trong body.kt26, dùng transform trên lớp trong, hover trên thiết bị hỗ trợ và focus-within khi có điều khiển. Trên cảm ứng luôn đọc được toàn bộ. Không thêm link giả.

## KT07C–D · Trang Về chúng tôi

- Dựng phong bì theo NOTES bằng CSS/SVG và HTML. Giữ details/summary, logo, kt26_history, Enter/Space, đóng mở và cuộn tới nội dung khi mở. Không che chữ khi zoom hoặc vỡ khung ở 360px.
- Trong repeater kt26_values thêm subfield riêng kt26_values_label, không đổi key cũ. Hiển thị trong parts/cards.php chỉ với values. Dữ liệu cũ thiếu nhãn dùng ánh xạ theo tiêu đề chuẩn rồi theo thứ tự cho 4 hàng mặc định. Lưu nhãn cùng hàng khi sắp xếp lại. Cập nhật import mẫu, giữ mô tả khách và icon. Không áp dụng nhãn hay hiệu ứng sang steps, prices, principles, numbers. Kiểm tra selector CSS, số thứ tự và icon sau thay DOM. Mobile chuyển sang danh sách dọc.

## KT07E · Nghiệm thu và bàn giao

1. Chạy lint PHP, JS, mở rộng kt06-matrix.cjs hoặc thêm test riêng. Cài mới qua WP Admin và nâng cấp từ bản 1.2.0 có dữ liệu đã sửa trên hai DB riêng. Kiểm tra sáu trang ở 360, 390, 768, 1024, 1280, 1366, 1440, 1920. Kiểm tra HTML khách, menu, lọc, form với mail chặn, không lỗi console/404. Không tính trường hợp chưa chạy là PASS.
2. Kiểm thử 0/1/2/3 slide, 3→1, đổi thứ tự ACF, bấm từng ảnh và so URL cùng ID chi tiết, tạm dừng, tab ẩn, vuốt, bàn phím, giảm chuyển động. Chụp từng slide. Kiểm tra từng thẻ dịch vụ trên hai trang và từng dòng giá trị khi rê vào/rời, thư đóng/mở, ảnh đúng nội dung. Đối chiếu trực quan bốn ảnh, ghi sai lệch. Thử import hai lần và rollback trên dữ liệu tùy chỉnh. Kiểm tra ZIP cũ và mới.
3. Ghi LOG.md sau từng bước gồm SHA gốc, thay đổi, lệnh, kết quả, tồn đọng, hoàn tác. Commit và push trên nhánh hiện tại, xác minh SHA remote. Viết docs/kientron/KT07-TEST-REPORT.md và KT07-UPGRADE.md gồm đường dẫn admin chọn 3 dự án, cập nhật riêng ảnh dịch vụ, sửa nhãn, xóa cache và hoàn tác.
4. Đề xuất phát hành 1.3.0 khi đủ điều kiện. Xuất dist/theratio-child-1.3.0.zip, kientron-demo-import-1.3.0.zip và KT07-QA.zip kèm SHA-256. Cài thử chính các ZIP cuối. Giữ dist và ảnh khách ngoài Git. Nếu còn thiếu ảnh hoặc kiểm thử thì ghi bản thử và phần bị chặn. Báo cáo tiếng Việt, tách local, staging và production.
