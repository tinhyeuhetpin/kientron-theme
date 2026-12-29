<?php defined('ABSPATH') || exit; ?>
<section class="kt-<?php echo esc_attr($key); ?>" <?php if ($key === 'services_list') :
    $cfg = kt26_config('service');
    $alpha = ['off'=>0,'light'=>.09,'medium'=>.16,'strong'=>.25][$cfg['shadow']];
    printf('data-motion="%s" style="--up:-%dpx;--time:%dms;--scale:%s;--shade:%s"',esc_attr($cfg['effect']),$cfg['lift'],$cfg['duration'],$cfg['zoom']/100,$alpha);
elseif ($key === 'principles') :
    $cfg = kt26_config('principle');
    printf('data-flip="%s" data-trigger="%s" style="--turn:%dms"',esc_attr($cfg['effect']),esc_attr($cfg['trigger']),$cfg['duration']);
endif; ?>>
    <?php if ($caption) echo '<small>'.esc_html($caption).'</small>'; ?>
    <?php if ($key === 'values') : ?>
    <?php $orbit = kt26_config('orbit'); ?>
    <div class="kt-orbit" data-spin="<?php echo (int)$orbit['enabled']; ?>" style="--period:<?php echo (int)$orbit['speed']; ?>s;--dir:<?php echo esc_attr($orbit['direction']); ?>;--counter:<?php echo $orbit['direction']==='normal'?'reverse':'normal'; ?>">
        <i aria-hidden="true"></i><i aria-hidden="true"></i>
        <small><?php echo esc_html(kt26_opt('values_brand') ?: 'Kiến Tròn'); ?></small>
        <h2><?php echo esc_html(kt26_opt('values_heading') ?: $heading); ?></h2>
        <span><?php echo esc_html(kt26_opt('values_note') ?: 'Bốn giá trị tạo nên tinh thần Kiến Tròn'); ?></span>
    </div>
    <?php else : ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
    <div class="kt-cards">
    <?php foreach ($rows as $i => $row) :
        $title = esc_html($row[$prefix.'title'] ?? '');
        $body = nl2br(esc_html($row[$prefix.'text'] ?? ''));
        $image = $row[$prefix.'image'] ?? 0;
        if ($key === 'principles') : ?>
        <button type="button" aria-expanded="false" class="kt-flip">
            <span class="kt-faces">
                <span class="kt-front"><?php kt26_picture($image); ?><strong><?php echo $title; ?></strong><small>Nhấn để xem</small></span>
                <span class="kt-reverse" aria-hidden="true"><strong><?php echo $title; ?></strong><span><?php echo $body; ?></span><small>Nhấn để quay lại</small></span>
            </span>
        </button>
        <noscript><p><?php echo $body; ?></p></noscript>
        <?php elseif ($key === 'values') :
            $index = kt26_value_index($row[$prefix.'title'] ?? '',$i);
            $label = ($row[$prefix.'label'] ?? '') ?: kt26_default_label($index);
            $paths = [
                'M2 11L12 2l10 9M5 9v12h5v-7h4v7h5V9',
                'M8 16c0-3-4-4-3-9a7 7 0 0 1 14 0c1 5-3 6-3 9zM9 19h6m-5 3h4',
                'M3 2v19h19M3 21L21 3M9 21v-3m4 3v-2m4 2v-3',
                'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M8 12l3 3 5-6'
            ]; ?>
        <article><div class="kt-lift">
            <span class="kt-symbol"><?php if ($image) : kt26_picture($image); else : ?>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"><path d="<?php echo esc_attr($paths[$index%4]); ?>"/></svg>
            <?php endif; ?></span>
            <div><small><?php echo esc_html($label); ?></small><h3><?php echo $title; ?></h3><p><?php echo $body; ?></p></div>
        </div></article>
        <?php elseif ($key === 'services_list') : ?>
        <article><div class="kt-lift"><?php if ($image) : ?><div class="kt-crop"><?php kt26_picture($image); ?></div><?php endif; ?>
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
