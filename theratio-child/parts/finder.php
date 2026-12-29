<?php defined('ABSPATH') || exit;
$search = kt26_config('search'); ?>
<details class="kt-finder">
    <summary aria-label="Tìm kiếm"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15l7 7"/></svg></summary>
    <div>
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" data-live="<?php echo $search['live'] ? esc_url(rest_url('kt26/v1/search')) : ''; ?>">
            <input type="hidden" name="ktstudio" value="1">
            <input type="search" name="s" required maxlength="100" aria-label="Từ khóa" placeholder="<?php echo esc_attr($search['placeholder']); ?>">
            <button type="submit">Tìm</button>
            <button type="button" hidden aria-label="Đóng tìm kiếm">×</button>
        </form>
        <div aria-live="polite"></div>
    </div>
</details>
