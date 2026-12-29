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

## 2026-12-25 13:57 GMT+7 | KT04 | từ be9d4c0

- PHP 8.4.13 check-routing.php với WP thử đạt 10 kiểm tra. Chrome + playwright-core chạy regression.cjs trên localhost 18762, fixture KT02 (Nhà ở term 2, 11 bài, 9 bài/trang, ID 29 thiếu ảnh, 30 khóa). KT_MAIL_INTERCEPTED=1 chỉ sau khi chặn pre_wp_mail. Cả 24 ảnh ở 390/768/1366/1920 không tràn ngang. Bằng chứng cục bộ dist/KT04-QA.zip gồm matrix.json, results.txt và ảnh. Đã sửa CF7 tự bọc hai select trong đoạn và chụp sau khi ảnh vẽ xong.
- Đạt menu Enter/Escape, mở thư và thẻ, lọc và trang 2, tới Nhà chị Trang, tham số mảng, khóa mật khẩu, thiếu ảnh, nội dung cũ, Page không gán, CF7 lỗi và sent giả lập vận chuyển. Đổi ACF thấy ngay URL khách, tắt CF7 và ACF lần lượt rồi khôi phục đạt. Không gửi email thật.
- Lint PHP và node --check đạt. Không lỗi JS từ view mới, cô lập request ngoài do antivirus chèn. debug.log còn notice dịch sớm của Theratio và warning mobile_builder tại builder.php dòng 56 trên trang cũ thiếu Meta Box. Chưa xác minh staging, SMTP, CDN, Elementor và plugin CPT thật. Hoàn tác revert KT04. Tiếp KT05.

## 2026-12-25 13:58 GMT+7 | KT05 | từ bfd9a1d

- style.css phiên bản 1.1.0. git archive cây đã stage chỉ lấy theratio-child/ (18 tệp), dist/theratio-child-1.1.0.zip, SHA256 E95FDB9D4250683436D9A2107C886E9C64E7C54122447AABF83234EAFA86623D. Không kèm parent, plugin, dữ liệu hay asset khách. Tư liệu Canva riêng và bằng chứng chỉ lưu cục bộ.
- Chuyển sang parent, đưa child thử ra ngoài, cài ZIP bằng Theme_Upgrader và bật lại trên WP 7.1 cục bộ. Kiểm tra checksum URL, post_content và ID ảnh của các bản ghi mẫu trước/sau giống nhau. 6 view khách 200 đúng kt26, Page 9 vẫn mẫu cũ, check-routing đạt 10/10. Có cảnh báo kiểm tra cập nhật WordPress.org do môi trường thử chặn mạng ngoài.
- Cần Theratio, ACF Pro, plugin cung cấp ot_portfolio và portfolio_cat, CF7 cho form. Kích hoạt không tự nhập dữ liệu. Gán 5 Page có sẵn ở Kiến Tròn Studio, chọn trang tĩnh, đối chiếu Giao diện → Kiến Tròn · Kiểm tra trước khi bật chi tiết. Chưa nghiệm thu staging. Hoàn tác theo PLAN. Không merge main hoặc đưa lên production.

## 2026-12-27 10:42 GMT+7 | KT06A | từ f3595fd

- GET trang chủ và 3 tài nguyên, đọc lại mã, seed và 3 ZIP. Xác nhận HTML cũ thiếu cả hai asset Studio. KT05 dùng lại options. Chi tiết và giả thuyết trong KT06-ROOT-CAUSE.md.
- Không thay live. Hoàn tác revert tài liệu. Tiếp KT06B.

## 2026-12-27 10:44 GMT+7 | KT06B | từ 4be8a54

- Menu quản trị, 6 màn ACF giữ field key, nhận diện Page theo trang tĩnh, slug và tên, xem trước form và dự án. Xác nhận trước khi tạo hoặc gán, kiểm tra quyền, nonce, khóa và bản lưu.
- PHP lint đạt. Chuẩn bị hai bộ WP mới tách hẳn SQLite cũ, chưa áp dụng cấu hình. Kiểm thử UI ở KT06F. Hoàn tác từ Sao lưu hoặc revert. Tiếp KT06C.

## 2026-12-27 10:45 GMT+7 | KT06C | từ fd24c9e

- Gói riêng dist/kientron-demo-import-1.2.0.zip, 7 PNG, nội dung Canva và form. Đối chiếu SHA256 trước khi đọc, tái sử dụng attachment theo hash. Giữ trường đã có, cho phép chọn nhóm. Không gán ID thử. Tạo công trình hoặc CF7 chỉ khi chọn riêng.
- Lint PHP đạt. SHA256 7F292588197FCB7CEE830A27335C976CD5CD4DF6E3C4698057C5FC2B3B791C49. Hoàn tác qua bản lưu, giữ ảnh để tái sử dụng. Tiếp KT06D.

## 2026-12-27 10:46 GMT+7 | KT06D | từ 9c556ab

- Nâng ưu tiên chọn template, chỉ bỏ qua Elementor preview của người được sửa. Cảnh báo cấu hình sai, thiếu nội dung. Thêm nút đọc trang chủ không cookie để đối chiếu lớp body và liên kết hai tệp Studio.
- PHP lint và node --check đạt. Không sửa parent hay tắt Elementor toàn site. Hoàn tác revert. Tiếp kiểm thử giao diện và cài đặt.

## 2026-12-27 10:50 GMT+7 | KT06E | từ a54a588

- Đóng ZIP ứng viên 1.2.0 trước KT06F. Cải thiện ô thiếu ảnh, giới hạn logo và nội dung nhúng, giữ bản phục hồi khi chạy lại không có thay đổi. Cài WP Admin trước khi chụp, ghi chi tiết KT06F.
- Xem 96 ảnh A/B qua bảng ảnh theo trang, đối chiếu 24 ảnh KT04. Mỗi site có 6 trang × 8 chiều rộng, không tràn, không lỗi console ứng dụng hoặc tài nguyên HTTP 4xx trong ma trận. B có 10 dự án công khai và 1 nháp, sửa kỳ vọng trang 2 từ 2 xuống 1 sau khi đối chiếu WP Admin. Giữ dự án thiếu ảnh ở dạng thẻ tên. Script kt06-matrix.cjs dành cho hai môi trường thử. Hoàn tác revert. Tiếp KT06F.

## 2026-12-27 11:01 GMT+7 | KT06F | từ 21fb01f

- Cài bằng WP Admin trong ba database độc lập A, B và F. Sửa chọn lại form khi bản cũ ở thùng rác. Tải lại ZIP trên A/B và cài ZIP cuối trên F mới. So 22/22 tệp ZIP với F/B. Đổi ACF, chạy lại, từ chối ZIP sai và khôi phục đã kiểm chứng. B giữ 17/17 bản ghi. CF7 kiểm tra invalid và sent với mail bị chặn.
- Chi tiết KT06-TEST-REPORT.md và KT06-INSTALL.md. Không có staging C hoặc SMTP thật. Hoàn tác theo hướng dẫn. Tiếp KT06G.

## 2026-12-27 11:01 GMT+7 | KT06G | từ 289dcf1

- Đã kiểm tra đọc lại cả ba ZIP. dist/theratio-child-1.2.0.zip (22 tệp, SHA256 66D83D8A2E74A157626E77E036661A5BA71F4250682F4C96BEF3EC0FAB011ACF), kientron-demo-import-1.2.0.zip (9 tệp, SHA256 7F292588197FCB7CEE830A27335C976CD5CD4DF6E3C4698057C5FC2B3B791C49), KT06-QA.zip (198 tệp, SHA256 A33CFB823450FE92D8F7CAB56A7D9A237F8E778C9360E0CB160E550653C497E6). Kèm KT06-INSTALLATION-GUIDE.md và KT06-CHANGELOG.md. Lưu riêng ở dist để tránh đưa dữ liệu khách lên Git.
- Giữ bộ KT04/05. Dừng các máy chủ cục bộ sau thử. Hoàn tác theo KT06-INSTALL.md. Chờ duyệt và staging, không merge hoặc deploy.


## 29/12/2026 GMT+7 · KT07 · Tiếp nhận yêu cầu, chưa triển khai theme

- Đối chiếu GitHub từ f3595fd đến fd84934d43ae7886a7aa853f99a2c6cc95cc7347 (7 commit KT06) với bốn ảnh khách. Không chạy lại QA của KT06.
- [Ghi chú thay đổi](KT07-NOTES.md) gồm slider 3 dự án, ảnh và chuyển động dịch vụ, phong bì và 4 nhãn giá trị. [Prompt Codex](KT07-CODEX.md) quy định nâng cấp, kiểm thử và bàn giao.
- Cần kiểm chứng nguồn ảnh gốc và lựa chọn 3 dự án. Lưu ý hash ZIP cố định và cách bỏ qua trường cũ. Chưa sửa PHP/CSS/JS, chưa phát hành 1.3.0. Tiếp theo KT07A. Hoàn tác tài liệu bằng revert commit này.

## 2026-12-29 21:25 GMT+7 | KT07A | từ 7d4aa71

- Thêm Relationship trong Trang chủ, tự vào snapshot theo nhóm. Kiểm tra ID, ảnh và permalink, thêm điều khiển, vuốt và giảm chuyển động. PHP -l và node --check đạt. Kiểm tra Chrome trên ZIP ở KT07E. Hoàn tác bằng revert KT07A.

## 2026-12-29 21:27 GMT+7 | KT07B | từ 0d413a7

- Canva và tài nguyên cũ không có bốn tệp riêng. kt07-package.php tách PNG 434×236 từ ảnh 2 tại x 20,539,1059,1578 y 20. Gói riêng SHA256 ba95a217b71b9a0239bd938ea139c42038faf3f9e1b661775543bf056ee8ffce. Kiểm tra phiên bản và kích thước, xem trước theo tên duy nhất, chỉ ghi subfield đã chọn. CSS nảy nhẹ. PHP -l và node --check đạt. Chrome chụp 48 ảnh trước nâng cấp. Thử nhập ở E. Hoàn tác từ bản lưu trước cập nhật và revert KT07B.

## 2026-12-29 21:27 GMT+7 | KT07C | từ c5cdeb7

- HTML details, nếp gấp CSS, tiêu đề và tên trên thư trong ACF, logo và history cũ. PHP -l và node --check đạt. Đợi đối chiếu ảnh, bàn phím và zoom trên ZIP tại E. Hoàn tác revert KT07C.

## 2026-12-29 21:28 GMT+7 | KT07D | từ 790314e

- Thêm nhãn theo hàng ACF và nội dung vòng tròn, ánh xạ dữ liệu cũ khi hiển thị và khi sửa, ưu tiên icon khách. Bố cục dọc dưới 1001px. PHP -l đạt sau sửa cú pháp nhánh icon. Đã tạo ứng viên 1.3.0 qua git archive. Kiểm tra hiển thị ở E. Hoàn tác revert KT07D.

## 2026-12-29 21:35 GMT+7 | KT07E | từ 0ad4f0d

- Sửa logo, ngắt dòng vòng tròn và sizes sau xem ảnh. git archive, PHP -l, node --check, WP Admin N và U cài ZIP cuối khớp 24/24 tệp mỗi site. Chrome 48 ảnh trước, 96 sau, 96 lượt hover và 24 lượt chọn ảnh qua 8 chiều rộng đạt. Kiểm tra ACF, URL, form chặn mail, ZIP cũ/mới, nonce, rollback. Đọc lại ba ZIP trong dist, SHA-256 và giới hạn ở KT07-TEST-REPORT.md. Hoàn tác theo KT07-UPGRADE.md. Chờ duyệt staging, chưa merge main hoặc triển khai production.

## 2026-12-29 22:29 GMT+7 | KT08A | từ d68b938

- Thay timer cố định bằng schema inc/settings.php có 8 trường slider, đăng ký functions và snapshot status. parts/slider.php truyền JSON cho studio.js và CSS. PHP lint và node --check đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08A.

## 2026-12-29 22:29 GMT+7 | KT08B | từ 22ae4b5

- Thay nảy cố định bằng service effect, lift, duration, shadow, zoom. CSS và cards.php giữ vùng hover cố định, không thay ảnh. PHP -l đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08B.

## 2026-12-29 22:29 GMT+7 | KT08C | từ 7808350

- Thay cuộn tự động bằng hai pha đảo chiều và khóa thao tác chồng. about.php, studio.js/css và letter_duration. PHP -l, node --check đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08C.

## 2026-12-29 22:30 GMT+7 | KT08D | từ 8c79692

- Chuyển details thành hai mặt grid tự giãn theo nội dung. cards.php và studio.js/css dùng principle_trigger/effect/duration. PHP -l và node --check đạt. Cần đối chiếu WebKit. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08D.

## 2026-12-29 22:30 GMT+7 | KT08E | từ 58ca0f2

- Thay chấm tĩnh trong cards.php và CSS, JS theo dõi viewport và tab. orbit_enabled/speed/direction, 52 giây cho lớp chính. PHP -l và node --check đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08E.

## 2026-12-29 22:31 GMT+7 | KT08F | từ d3105d2

- Header grid và details tìm kiếm trong studio, finder, search và routing. search_enabled/placeholder/live. WP_Query giới hạn post, page, portfolio và 3 khóa công khai theo ID. PHP -l và node --check đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08F.

## 2026-12-29 22:32 GMT+7 | KT08G | từ 515f491

- Bỏ sắp tên tự động. project_filters với filter_term và filter_label trong functions. render, status và grid giữ ID, URL, phân trang. CSS chỉ áp thanh CTA lên danh sách. PHP -l đạt. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08G.

## 2026-12-29 22:32 GMT+7 | KT08H | từ 2465f2e

- Tách home, about, projects. routing chỉ tải theo trang. admin phân biệt 0 và chưa lưu, import settings.json theo nhóm, giữ ZIP 1.2 và 1.3. PHP -l và node --check đạt. Bộ tạo kt08-package.php giữ nguyên các ảnh, không mang ID danh mục giữa site. Kiểm thử tích hợp tại KT08I. Hoàn tác theo KT08-UPGRADE.md hoặc revert KT08H.

## 2026-12-29 22:43 GMT+7 | KT08I | từ b33906c

- Sửa chữ ngược WebKit trong about.css, giữ giấy qua hai pha trong about.js, cập nhật home.js, render, search và style.css. Không thêm field. Cài ZIP cuối qua WP Admin khớp 33/33 tệp trên mỗi site. PHP -l 22 tệp, node --check 5 JS, 108 ảnh, Chrome, Edge, Firefox và WebKit đạt. Xem KT08-TEST-REPORT.md cho thử nghiệm và giới hạn. Chưa có Safari thật, staging và production. Hoàn tác theo KT08-UPGRADE.md.

### Đối chiếu KT08A–I · 29/12/2026 GMT+7

| ID | SHA kết quả | Đối chiếu thực tế |
|---|---|---|
| A | 22ae4b5 | Năm hiệu ứng và timer 2 giây, xem slider.mp4 |
| B | 7808350 | Hai trang, độ nâng 12 px, tắt và phóng ảnh |
| C | 8c79692 | Chuỗi giấy mở và đóng, tinh chỉnh tại I |
| D | 58ca0f2 | Kiểm tra nội dung dài, sửa WebKit tại I |
| E | d3105d2 | Góc chấm thay đổi, tâm đứng yên |
| F | 515f491 | Menu căn giữa, kiểm tra gợi ý, quyền công khai và trang 2 |
| G | 2465f2e | Đảo bộ lọc rồi phục hồi, giữ ktcat và URL |
| H | b33906c | Gói demo mới và hai phiên bản cũ, 37/37 trường cũ khớp |
| I | 314473e | Báo cáo KT08-TEST-REPORT.md và kiểm thử ZIP cuối |

Các tệp, trường, lệnh và phạm vi thử theo từng mục trên và KT08-TEST-REPORT.md. SHA của mốc bàn giao J tra bằng git log -1 --grep=KT08J. Không có thay đổi mã theme sau KT08I.

## 2026-12-29 22:44 GMT+7 | KT08J | từ 314473e

- Bàn giao dist, đọc lại ba ZIP qua ZipFile, Get-FileHash SHA256 trong báo cáo và KT08-SHA256.txt. LOG và KT08-TEST-REPORT cập nhật. Không thêm field hay đổi theme, đã tắt các máy chủ thử. Hoàn tác gói theo KT08-UPGRADE.md. Chờ duyệt staging và xác minh thiết bị thực.
