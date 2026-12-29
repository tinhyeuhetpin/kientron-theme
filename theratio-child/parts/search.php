<?php defined('ABSPATH') || exit; ?>
<section class="kt-results">
    <h1>Kết quả cho “<?php echo esc_html(get_search_query(false)); ?>”</h1>
    <?php if (!have_posts()) echo '<p>Không tìm thấy kết quả.</p>';
    while (have_posts()) {
        the_post();
        kt26_hit(get_post());
    }
    the_posts_pagination(['add_args'=>['ktstudio'=>1],'prev_text'=>'← Trước','next_text'=>'Sau →']);
    ?>
</section>
