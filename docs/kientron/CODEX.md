# Prompt thực thi cho Codex

Làm việc trong tinhyeuhetpin/kientron-theme, nhánh codex/kientron-canva-acf. Fetch và kiểm tra git status, đọc AGENTS.md nếu có, docs/kientron/PLAN.md, LOG.md và toàn bộ theratio-child. Giữ thay đổi của người dùng. Tiếp tục từ KT02 đến KT05, thực thi code và kiểm thử, không dừng ở đề xuất.

Mở https://www.canva.com/design/DAHea93H9Zk/pEnrYTv3XvJrEbE8edY-DQ/edit và so sánh từng màn hình theo PLAN. Dùng ảnh xuất riêng, không dùng ảnh chụp toàn trang làm website. Nếu thiếu quyền hoặc staging, ghi rõ phần bị chặn và tiếp tục các việc độc lập. Không giả lập kết quả đạt.

Kiểm tra dữ liệu hiện có trước khi sửa. Giữ parent, URL, ot_portfolio, portfolio_cat và key ACF. Không ghi đè Elementor, không tự sửa DB production. Tách studio.php thành template parts có escaping đúng ngữ cảnh. Hoàn thiện responsive và từng chi tiết còn thiếu trong bảng PLAN, kiểm tra CSS parent, fallback thiếu plugin, kiểm tra ID trùng, trạng thái rỗng và gửi form trên staging. Bổ sung công cụ kiểm tra cấu hình chỉ đọc cho admin để xác định lý do URL còn hiện trang cũ. Viết test hồi quy cho mapping Page, lọc, phân trang và fallback. Chạy ma trận KT04, sửa lỗi rồi chạy lại. Đóng gói và cài thử theo KT05.

Sau mỗi hạng mục cập nhật docs/kientron/LOG.md theo mẫu, commit và push lên cùng nhánh. Không commit key, DB, thông tin khách hoặc plugin thương mại. Không merge và không deploy live. Báo cáo bằng tiếng Việt kèm SHA, đường dẫn ZIP, bằng chứng kiểm thử, sai lệch và phần còn bị chặn.