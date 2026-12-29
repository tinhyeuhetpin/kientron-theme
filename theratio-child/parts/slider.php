<?php
defined('ABSPATH') || exit;
$slides = kt26_slides($issues);
if (!$slides) {
    kt26_picture(kt26_opt('hero') ?: get_post_thumbnail_id($id),'full');
    return;
}
?>
<div class="kt-slider" data-settings="<?php echo esc_attr(wp_json_encode(kt26_config('slider'))); ?>" role="group" aria-label="Dự án tiêu biểu">
    <?php foreach ($slides as $index=>$slide) : ?>
    <a href="<?php echo esc_url($slide['url']); ?>" <?php if ($index) echo 'inert aria-hidden="true"'; ?>>
        <?php echo wp_get_attachment_image($slide['image'],'full',false,[
            'alt'=>$slide['title'],'loading'=>'eager','fetchpriority'=>$index ? 'low' : 'high',
            'sizes'=>'(max-width:760px) 100vw, (max-width:1000px) 52vw, 63vw','draggable'=>'false'
        ]); ?>
    </a>
    <?php endforeach; ?>
    <?php if (count($slides)>1) : ?>
    <div hidden>
        <button type="button" aria-label="Tạm dừng">Ⅱ</button>
        <?php foreach ($slides as $slide) : ?>
        <button type="button" aria-label="<?php echo esc_attr('Xem ảnh '.$slide['title']); ?>"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
