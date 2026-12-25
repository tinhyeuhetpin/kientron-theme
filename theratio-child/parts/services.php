<?php defined('ABSPATH') || exit; ?>
<h1 class="kt-label">Dịch vụ</h1>
<?php
if (!kt26_opt('services_list') && !kt26_opt('prices')) echo '<p>Thông tin dịch vụ đang được cập nhật.</p>';
kt26_cards('services_list','Chúng tôi cung cấp');
kt26_cards('prices','Bảng giá dịch vụ','Kiến Tròn Studio'); ?>
