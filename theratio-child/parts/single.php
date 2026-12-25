<?php defined('ABSPATH') || exit; ?>
<section class="kt-project">
<div>
    <div class="kt-cover"><h1><?php echo esc_html(get_the_title($id)); ?></h1><?php echo get_the_post_thumbnail($id,'large'); ?></div>
    <dl>
    <?php foreach (['place'=>'Địa điểm','designer'=>'Đơn vị thiết kế'] as $key => $label) : ?>
        <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html(get_field('kt26_'.$key,$id) ?: 'Đang cập nhật'); ?></dd></div>
    <?php endforeach; ?>
    </dl>
</div>
<div class="kt-description">
<?php
if ($story = get_field('kt26_description',$id)) {
    echo nl2br(esc_html($story));
} elseif (get_post_field('post_content',$id) || get_post_meta($id,'_elementor_data',true)) {
    while (have_posts()) { the_post(); the_content(); }
} else {
    echo 'Câu chuyện dự án đang được cập nhật.';
}
?>
</div>
</section>
<div class="kt-gallery"><?php foreach (get_field('kt26_photos',$id) ?: [] as $photo) kt26_picture($photo,'full'); ?></div>
<a class="kt-back" href="<?php echo esc_url($links['projects'] ?? home_url('/')); ?>">← <?php echo isset($links['projects']) ? 'Dự án' : 'Trang chủ'; ?></a>
