<?php defined('ABSPATH') || exit; ?>
<section class="kt-story">
<h1>Câu chuyện của Kiến Tròn</h1>
<div><?php kt26_picture(kt26_opt('story') ?: $logo); ?>
<details class="kt-letter" data-duration="<?php echo (int)kt26_config('letter')['duration']; ?>">
    <summary>
        <span class="kt-envelope"><span class="kt-envelope-back"></span>
            <?php $stamp = kt26_opt('letter_logo'); ?>
            <span class="kt-paper<?php if (!$stamp) echo ' kt-invert'; ?>"><?php kt26_picture($stamp ?: $logo,'thumbnail'); ?>
                <small><?php echo esc_html(kt26_opt('letter_brand') ?: 'Kiến Tròn'); ?></small>
                <?php echo nl2br(esc_html(kt26_opt('letter_title') ?: "Bình yên trong những\nđiều bình thường")); ?>
            </span>
            <span class="kt-fold"></span>
        </span>
        <span class="kt-read">Đọc thư</span><span class="kt-close">Đóng thư</span>
    </summary>
    <p><?php echo nl2br(esc_html(kt26_opt('history') ?: 'Câu chuyện đang được cập nhật.')); ?></p>
    <button type="button" hidden>Đóng thư ↑</button>
</details></div></section>
<?php
kt26_cards('principles','Triết lý làm việc','Kiến Tròn Studio');
kt26_cards('values','Giá trị cốt lõi'); ?>
