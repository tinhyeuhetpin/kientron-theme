<?php
defined('ABSPATH') || exit;
$view = get_query_var('kt26_view');
$id = get_queried_object_id();
$pic = function ($image) {
    if ($image) echo wp_get_attachment_image((int)$image,'large');
};
$url = function ($key) {
    return kt26_opt($key) ? get_permalink(kt26_opt($key)) : '';
};
$cards = function ($key,$heading) use ($pic) {
    $rows = kt26_opt($key);
    if (!$rows) return;
    echo '<section class="'.esc_attr($key).'"><h2>'.esc_html($heading).'</h2><div class="tiles">';
    foreach ($rows as $row) {
        $prefix = 'kt26_'.$key.'_';
        echo '<article>';
        $pic($row[$prefix.'image'] ?? 0);
        echo '<h3>'.esc_html($row[$prefix.'title']).'</h3><p>'.nl2br(esc_html($row[$prefix.'text'])).'</p></article>';
    }
    echo '</div></section>';
};
$projects = function ($mode) use ($url) {
    if (!post_type_exists('ot_portfolio')) return;
    $args = ['post_type'=>'ot_portfolio','post_status'=>'publish','posts_per_page'=>3];
    if ($mode==='featured') {
        $args['posts_per_page']=4;
        if ($ids=kt26_opt('featured')) {
            $args['post__in']=$ids;
            $args['orderby']='post__in';
        }
    }
    if ($mode==='list') {
        $args['posts_per_page']=9;
        $args['paged']=max(1,absint($_GET['ktpg'] ?? 1));
        $cat=absint($_GET['ktcat'] ?? 0);
        $base=$url('projects');
        echo '<nav><a href="'.esc_url($base).'">Tất cả</a>';
        $terms=get_terms(['taxonomy'=>'portfolio_cat']);
        if (!is_wp_error($terms)) foreach ($terms as $term) {
            echo '<a href="'.esc_url(add_query_arg('ktcat',$term->term_id,$base)).'">'.esc_html($term->name).'</a>';
        }
        echo '</nav>';
        if ($cat) $args['tax_query']=[['taxonomy'=>'portfolio_cat','terms'=>[$cat],'field'=>'term_id']];
    }
    $q=new WP_Query($args);
    echo '<div class="tiles '.esc_attr($mode).'">';
    foreach ($q->posts as $item) {
        echo '<a href="'.esc_url(get_permalink($item)).'">';
        if ($mode!=='recent') echo get_the_post_thumbnail($item,'large');
        echo '<span>'.esc_html(get_the_title($item)).'</span></a>';
    }
    echo '</div>';
    if (!$q->posts && $mode==='list') echo '<p>Chưa có dự án trong nhóm này.</p>';
    if ($mode==='list' && $q->max_num_pages>1) {
        echo wp_kses_post(paginate_links(['base'=>add_query_arg(['ktpg'=>'%#%','ktcat'=>$cat],$base),'format'=>'','total'=>$q->max_num_pages,'current'=>$args['paged']]));
    }
};
$contact = function () {
    echo '<p>'.esc_html(kt26_opt('address')).'</p>';
    foreach (['phone'=>'tel:','email'=>'mailto:','facebook'=>'','instagram'=>'','zalo'=>''] as $key=>$prefix) {
        if ($value=kt26_opt($key)) echo '<a href="'.esc_url($prefix.($key==='phone'?preg_replace('/[^+0-9]/','',$value):$value)).'">'.esc_html($prefix?$value:ucfirst($key)).'</a> ';
    }
};
?><!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('kt26'); ?>><?php wp_body_open(); ?>
<header id="kt-top"><a href="<?php echo esc_url(home_url('/')); ?>"><?php $pic(kt26_opt('logo')); ?> Kiến Tròn Studio</a><nav>
<?php foreach (kt26_pages() as $key=>$label) if ($link=$url($key)) echo '<a href="'.esc_url($link).'">'.esc_html($label).'</a>'; ?>
</nav></header>
<main style="--plan:url('<?php echo esc_url(wp_get_attachment_image_url(kt26_opt('drawing'),'full')); ?>')">
<?php if (post_password_required($id)) {
    echo get_the_password_form($id);
} elseif ($view==='home') { ?>
<div class="hero"><div><h1>Kiến Tròn</h1><p><?php echo esc_html(kt26_opt('intro')); ?></p>
<?php if ($url('projects')) { ?><a class="cta" href="<?php echo esc_url($url('projects')); ?>">Xem dự án →</a><?php } ?></div>
<?php $pic(kt26_opt('hero')); ?></div>
<?php
$cards('numbers','Những con số nổi bật');
$cards('services_list','Chúng tôi cung cấp');
if ($logos=kt26_opt('partners')) {
    echo '<section><h2>Đối tác công việc</h2><div class="partners">';
    foreach ($logos as $logo) $pic($logo);
    echo '</div></section>';
}
echo '<section><h2>Dự án nổi bật</h2>';
$projects('featured');
echo '</section>';
$cards('steps','Quy trình làm việc');
} elseif ($view==='about') { ?>
<section><h1>Câu chuyện của Kiến Tròn</h1><div class="pair"><?php $pic(kt26_opt('story')); ?><p><?php echo nl2br(esc_html(kt26_opt('history'))); ?></p></div></section>
<?php
$cards('principles','Triết lý làm việc');
$cards('values','Giá trị cốt lõi');
} elseif ($view==='services') {
    echo '<h1>Dịch vụ</h1>';
    $cards('services_list','Chúng tôi cung cấp');
    $cards('prices','Bảng giá dịch vụ');
} elseif ($view==='projects') {
    echo '<section><h1>Các dự án đã thực hiện</h1>';
    $projects('list');
    echo '</section>';
} elseif ($view==='single') { ?>
<section><div class="pair"><div><h1><?php echo esc_html(get_the_title($id)); ?></h1><?php echo get_the_post_thumbnail($id,'large'); ?>
<?php foreach (['designer'=>'Đơn vị thiết kế','place'=>'Địa điểm'] as $key=>$label) if ($value=get_field('kt26_'.$key,$id)) echo '<p>'.esc_html($label.' · '.$value).'</p>'; ?></div>
<div><?php if ($story=get_field('kt26_description',$id)) echo nl2br(esc_html($story)); else while (have_posts()) { the_post(); the_content(); } ?></div></div>
<div class="pair"><?php foreach ((array)get_field('kt26_photos',$id) as $photo) $pic($photo); ?></div></section>
<?php } elseif ($view==='contact') { ?>
<section class="pair contact"><div><h1>Liên hệ</h1>
<?php if (($form=kt26_opt('form')) && shortcode_exists('contact-form-7')) echo do_shortcode('[contact-form-7 id="'.absint($form).'"]'); else $contact(); ?>
</div><div><h2>Bạn muốn thiết kế</h2><p><?php echo esc_html(kt26_opt('pitch')); ?></p><?php $contact(); ?></div></section>
<?php } ?></main>
<footer><div><strong>Liên hệ</strong><?php $contact(); ?></div><div><?php $pic(kt26_opt('logo')); ?><p><?php echo esc_html(kt26_opt('tagline')); ?></p><a href="#kt-top">↑ Đầu trang</a></div>
<div>Dự án gần đây<?php $projects('recent'); ?></div></footer><?php wp_footer(); ?></body></html>