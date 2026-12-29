# KT08 · Báo cáo kiểm thử 1.4.0 · 29/12/2026

**Đề xuất thử trên staging. Chưa nghiệm thu với khách hàng.** Không truy cập quản trị production, không merge main và không triển khai.

## Phương pháp

WordPress 7.1, PHP 8.4.13, SQLite, Theratio 1.3.8, ACF Pro 6.5.0.1, OT Portfolios 1.0 và CF7 6.1.7. Chặn email qua pre_wp_mail. Hai database và uploads riêng. Cài WordPress bằng giao diện, lưu trạng thái trước cài child để có thể kiểm thử lại chính ZIP cuối. Sau khi sửa WebKit và chuyển cảnh thư, cài lại từ các trạng thái ban đầu bằng WP Admin. So SHA-256 từng tệp trong ZIP với tệp trên đĩa, đạt 33/33 ở cả X và Y.

- X, cổng 18864, WordPress mới, cài child và nhập ZIP 1.4.0 qua Thiết lập giao diện. Trang #8–12, bốn dự án mẫu, form và slider Zoom In 6 giây, 900 ms. Sau nhập, dùng PHP riêng trong site thử để tạo thêm 14 dự án, 4 danh mục, bài viết các trạng thái, địa điểm có dấu, meta riêng và mô tả triết lý dài. Các bản ghi thử không nằm trong ZIP bàn giao.
- Y, cổng 18861, bản sao 1.3.0 đã sửa lời mở đầu và mô tả Kiến trúc. Bấm thay theme hiện tại trong WP Admin, không nhập lại demo. Trang #30–34, form #40, dự án nổi bật #35–38, slider trượt 5 giây, 480 ms. So dữ liệu ACF thô trước và sau cả lần khôi phục thủ công, 37/37 khóa cũ trùng, tổng cộng 61 trường cấp cao. So 10 Page và dự án công khai theo ID, URL, tiêu đề, nội dung, thumbnail và gallery, cùng SHA-256 f40c02c051a212c752d09bf10da758495d3486c26ea8cd8d6293e14a5cc4e1ce.
- Chrome chụp sáu trang ở 360, 390, 768, 1024, 1280, 1366, 1440, 1920 và 2048 px. X và Y mỗi site 54 ảnh. Không tràn ngang, không lỗi JS ứng dụng hoặc HTTP từ 400 trong ma trận khách. Đã xem sáu bảng ảnh và các ảnh cận, so các pha chuyển động với frame FFmpeg của bốn clip. Các yêu cầu bên ngoài bị chặn, loại log do antivirus máy thử chèn.
- PHP -l 22 tệp child, node --check 5 tệp JS và kịch bản kiểm thử. Không ghi nhận lỗi PHP từ child. Có notice tải bản dịch sớm Theratio, lỗi kiểm tra cập nhật do chặn mạng và cảnh báo biến trong lần đầu chạy script thử ngoài theme, đã sửa script. 403 do thử nonce sai được tách khỏi lượt chụp.

Kịch bản tương tác trên ZIP cuối đạt trong Chrome, Edge, Firefox và WebKit Windows ở 1366 × 840. WebKit Windows không phải Safari trên iOS.

## Kết quả theo hạng mục

| Kiểm tra | Quan sát |
|---|---|
| 1–5 Slider | Đổi 5 thành 2 giây, 550 ms và Zoom Out qua WP Admin Y. Kiểm tra riêng năm hiệu ứng trên X ở 2 giây và 850 ms. Đo hai lần đổi aria-hidden liên tiếp bằng MutationObserver. Trượt 2016,6 ms, Fade 2010,9 ms, Zoom In 2003,5 ms, Zoom Out 2005 ms, Ken Burns 2002,2 ms. Animation báo 850 ms. Thử giới hạn 99 → 30, 55 → 300, các cờ tắt giữ false. Mở đúng #35, #36, #37 theo từng URL và tiêu đề. Vòng 3 → 1, pause, hover, focus, Tab, vuốt Chrome, giảm chuyển động, không JS và mô phỏng tab ẩn đạt. |
| 6–7 Dịch vụ | Rê từng thẻ trên hai trang, đo dịch lên 12 px rồi về vị trí ban đầu. Chọn Tắt trong WP Admin và thử Phóng ảnh 117% qua API ACF. Chưa đo riêng mọi tổ hợp bóng và hiệu ứng. |
| 8–9 Thư | Rê, Enter, Space, Escape, bấm nhanh trong quá trình mở, chạm và nút đóng cuối thư. Có khóa ngắn trong lúc chuyển. Xem chậm bản đầu thấy một đoạn nền trống, sửa giữ nền giấy rồi cài lại, xem lại chuỗi 7 fps. |
| 10–11 Triết lý | Bấm từng thẻ rồi dùng phím quay lại, so chiều cao ba thẻ, kiểm tra mô tả dài không bị cắt. Phát hiện WebKit hiện chữ ngược ở mặt khuất, sửa đổi visibility tại 50% thời lượng và xem lại hai mặt. |
| 12 Quỹ đạo | Tâm và chữ đứng yên. Góc chấm thay đổi khi hiển thị, dừng khi cuộn ra ngoài và khi giảm chuyển động. Đã lập trình dừng theo visibilitychange, chưa đo riêng chuyển tab thật cho vòng tròn. |
| 13–14 Header | Tâm menu lệch dưới 1 px ở độ rộng desktop đã thử, gồm một lượt đăng nhập admin 1366 px. Menu di động Enter, Escape và tap. |
| 15–20 Tìm kiếm | Tự focus, Escape, bấm ngoài và trả focus. Gợi ý Không gian tối đa 6, kết quả đầy đủ 12 + 2. Vườn xanh chỉ trả bài công khai trong nhóm publish, draft, private và mật khẩu. Tìm đúng Page Về chúng tôi, dự án theo tên, địa điểm Đà Lạt, không tìm thấy meta riêng và chuỗi vô nghĩa. Tắt JS vẫn gửi form chuẩn. |
| 21–24 Dự án | Tạo nhóm thử theo thứ tự khác mẫu, tự nhận diện đúng 4 nhóm. Đảo thứ tự bằng repeater ACF và phục hồi. Lọc Nhà ở còn 9 + 5, tải lại giữ nhóm, sang trang 2 vẫn có ktcat, đổi nhóm về đầu. Hover có thanh CTA, chạm một lần mở đúng URL. |
| 25–30 Hồi quy | 108 ảnh, 10 kiểm tra check-routing.php. Chạy bản regression.cjs điều chỉnh selector hamburger và thời gian thư trên bản sao KT04, gồm 24 kích thước, bài khóa, thiếu ảnh, trang cũ, bộ lọc và CF7 invalid/sent giả lập. Mở rộng kiểm tra KT07 cho 9 độ rộng, so link, hover và vị trí trả về. Nhập lại ZIP 1.2 và 1.3 ở Y đều xử lý 0 trường. Thử lưu và khôi phục false, 0, thứ tự và mặc định. Hai nonce sai trả 403. |

## Chi phí tải trang

Số byte tệp CSS và JS chưa nén trên đĩa sau giải nén, không tính plugin. Đếm yêu cầu tài nguyên cùng origin trong Performance API ở 1366 × 900 trên Y, sau tải khoảng 500 ms. Số yêu cầu có thể thay đổi do ảnh tải lười và cache.

| Trang | CSS trước → sau | JS trước → sau | Yêu cầu trước → sau |
|---|---|---|---|
| Trang chủ | 19096 → 15248 | 4238 → 7639 | 19 → 21 |
| Về chúng tôi | 19096 → 23643 | 4238 → 6660 | 15 → 17 |
| Dịch vụ | 19096 → 14315 | 4238 → 2559 | 15 → 15 |
| Dự án | 19096 → 15261 | 4238 → 2559 | 15 → 16 |
| Liên hệ | 19096 → 14315 | 4238 → 2559 | 11 → 11 |

Không thêm thư viện chuyển động. Tách home và about thành CSS/JS riêng, projects thêm CSS. Số yêu cầu tăng 1–2 ở các trang này. Chưa đo tải trên dữ liệu lớn hoặc CDN.

## Phạm vi bằng chứng

- Video interactions.mp4 ghi Chrome trên ZIP cuối. slider.mp4 ghi năm hiệu ứng trên cùng mã home.js trước lần chỉnh cuối chỉ liên quan about.js và about.css. Ảnh X/Y là hai ma trận khách. Ảnh slide-1 đến slide-3 dùng dữ liệu Y. Script kt08-matrix.cjs nhận X hoặc Y, kt08-qa.cjs nhận chrome, msedge, firefox hoặc webkit. Dùng Playwright Core, cài trình duyệt và FFmpeg của Playwright để ghi hình. Các script đòi đúng dữ liệu thử và cổng trên, không chạy vào website thật.
- Khác video tham chiếu ở font hệ thống, ảnh dự án của dữ liệu thử, thời điểm giấy thu về và tốc độ quỹ đạo ước lượng. Lá thư dùng chiều rộng cột hiện có, tăng chiều dài trang để đọc hết thay vì khung cuộn. Chuyển động không sao chép video vào website.
- Chưa thử Safari/iOS thật, thiết bị vật lý, SMTP thật, plugin cache, rewrite production, dữ liệu Elementor khách, xung đột plugin trên staging hoặc nghiệm thu chính thức.

## SHA-256 · dist

| Gói | SHA-256 |
|---|---|
| theratio-child-1.4.0.zip | C72B04E9ECE9892AF1374DED94570182D3F54699382C375173CFBF4EC3FB303F |
| kientron-demo-import-1.4.0.zip | 1FF2D7DF56A96CCEC7E4236AD9C8C80DE9C7B3C9CC0E52F532D5DDD84705429F |
| KT08-QA.zip | 156FD305E08B832A48E109D9FB73B8702418C8A568D7A292B91FCC15D09F3503 |

KT08-QA.zip chứa 185 mục. U chứa ảnh từng slide trên Y. final-modes chứa ảnh năm hiệu ứng. Thư mục chrome và các trình duyệt còn lại chứa bằng chứng tương tác. Các video tham chiếu không có trong theme hoặc Git.
