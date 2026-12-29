<?php defined('ABSPATH') || exit; ?>
<section class="kt-<?php echo esc_attr($key); ?>">
    <?php if ($caption) echo '<small>'.esc_html($caption).'</small>'; ?>
    <h2><?php echo esc_html($heading); ?></h2>
    <div class="kt-cards">
    <?php foreach ($rows as $i => $row) :
        $title = esc_html($row[$prefix.'title'] ?? '');
        $body = nl2br(esc_html($row[$prefix.'text'] ?? ''));
        $image = $row[$prefix.'image'] ?? 0;
        if ($key === 'principles') : ?>
        <details><summary><?php kt26_picture($image); ?><strong><?php echo $title; ?></strong><small>Nhấn để xem</small></summary><p><?php echo $body; ?></p></details>
        <?php elseif ($key === 'services_list') : ?>
        <article><div class="kt-lift"><?php kt26_picture($image); ?>
            <h3><?php echo $title; ?></h3><p><?php echo $body; ?></p>
        </div></article>
        <?php else : ?>
        <article>
            <?php if ($key === 'steps') : ?>
            <div><?php if ($image) kt26_picture($image); else require __DIR__.'/step-icon.php'; ?></div>
            <?php else : kt26_picture($image); endif; ?>
            <h3><?php echo $title; ?></h3><p><?php echo $body; ?></p>
        </article>
        <?php endif; endforeach; ?>
    </div>
</section>
