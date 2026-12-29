<?php defined('ABSPATH') || exit;
if ($mode === 'list') : ?>
<nav class="kt-filter" aria-label="Lọc dự án">
<?php foreach ([0=>'Tất cả'] + $terms as $term => $name) : ?>
    <a href="<?php echo esc_url($term ? add_query_arg('ktcat',$term,$base) : $base); ?>" <?php if ($cat === $term) echo 'aria-current="page"'; ?>><?php echo esc_html($name); ?></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
<div class="kt-grid kt-<?php echo esc_attr($mode); ?>">
<?php foreach ($query->posts as $item) : ?>
    <a href="<?php echo esc_url(get_permalink($item)); ?>">
        <?php if ($mode !== 'recent' && !post_password_required($item)) echo get_the_post_thumbnail($item,'large'); ?>
        <?php if ($mode === 'list') : ?>
        <span><b><?php echo esc_html(get_the_title($item)); ?></b><em>Xem dự án →</em></span>
        <?php else : ?><span><?php echo esc_html(get_the_title($item)); ?></span><?php endif; ?>
    </a>
<?php endforeach; ?>
</div>
<?php
if (!$query->posts) echo '<p>Chưa có dự án để hiển thị.</p>';
if ($mode === 'list' && $query->max_num_pages > 1) {
    $url = $cat ? add_query_arg('ktcat',$cat,$base) : $base;
    $pattern = str_replace('KT_PAGE','%#%',add_query_arg('ktpg','KT_PAGE',$url));
    echo '<nav class="kt-pagination" aria-label="Phân trang">';
    echo wp_kses_post(paginate_links(['base'=>$pattern,'format'=>'','total'=>$query->max_num_pages,
        'current'=>$args['paged'],'prev_text'=>'← Trước','next_text'=>'Sau →']));
    echo '</nav>';
}
