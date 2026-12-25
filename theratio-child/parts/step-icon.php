<?php
defined('ABSPATH') || exit;
$paths = [
    'M3 5h22v13H13l-6 6v-6H3z M10 10h9 M10 14h6 M29 13h7v14h-4v6l-6-6H15v-5',
    'M30 9V4H5v32h25V24 M10 11h12 M10 16h8 M15 29l2-7L32 7l5 5-15 15z M29 10l5 5',
    'M4 5v31h31z M10 20v10h10z M15 5h21v21 M21 5v5 M27 5v5',
    'M4 33V7h13l4 5h14v5 M4 33l5-15h29l-5 15z',
];
?>
<svg aria-hidden="true" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.8"><path d="<?php echo esc_attr($paths[$i%4]); ?>"/></svg>
