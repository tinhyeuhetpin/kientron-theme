<?php defined('ABSPATH') || exit; ?>
<section class="kt-inquiry">
<div><h1>Liên hệ</h1>
<?php if (($form = kt26_form_id()) && shortcode_exists('contact-form-7')) {
    echo do_shortcode('[contact-form-7 id="'.$form.'"]');
} else {
    echo '<p>Biểu mẫu tạm thời chưa khả dụng. Vui lòng liên hệ trực tiếp.</p>';
    kt26_social();
} ?>
</div>
<div><h2>Bạn muốn thiết kế</h2><p><?php echo nl2br(esc_html(kt26_opt('pitch'))); ?></p><?php kt26_contact(); ?></div>
</section>
