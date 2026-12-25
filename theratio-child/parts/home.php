<?php defined('ABSPATH') || exit; ?>
<div class="kt-hero">
    <?php kt26_social(true); ?>
    <div><h1>Kiến Tròn</h1><p><?php echo nl2br(esc_html(kt26_opt('intro'))); ?></p>
    <?php if (!empty($links['projects'])) : ?><a class="kt-cta" href="<?php echo esc_url($links['projects']); ?>">Xem dự án</a><?php endif; ?></div>
    <?php kt26_picture(kt26_opt('hero') ?: get_post_thumbnail_id($id),'full'); ?>
</div>
<?php
kt26_cards('numbers','Những con số nổi bật');
kt26_cards('services_list','Chúng tôi cung cấp','Dịch vụ');
if ($partners = kt26_opt('partners')) : ?>
<section class="kt-partners"><h2>Đối tác công việc</h2><div><?php foreach ($partners as $partner) kt26_picture($partner); ?></div></section>
<?php endif; ?>
<section class="kt-showcase"><h2>Dự án nổi bật</h2><?php kt26_projects('featured'); ?></section>
<?php kt26_cards('steps','Quy trình làm việc','Kiến Tròn Studio'); ?>
