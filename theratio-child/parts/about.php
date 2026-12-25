<?php defined('ABSPATH') || exit; ?>
<section class="kt-story">
<h1>Câu chuyện của Kiến Tròn</h1>
<div><?php kt26_picture(kt26_opt('story') ?: $logo); ?>
<details class="kt-letter">
    <summary><small>Kiến Tròn</small>Bình yên trong những điều bình thường<small>Đọc thư</small></summary>
    <p><?php echo nl2br(esc_html(kt26_opt('history') ?: 'Câu chuyện đang được cập nhật.')); ?></p>
</details></div></section>
<?php
kt26_cards('principles','Triết lý làm việc','Kiến Tròn Studio');
kt26_cards('values','Giá trị cốt lõi'); ?>
