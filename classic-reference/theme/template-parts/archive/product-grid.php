<?php
/**
 * Archive product grid (the live-filtered loop).
 * Shared by the fallback archive template and the product-grid Elementor widget.
 * The #msk_product_archive container id is the AJAX filter/sort refresh target.
 */
if (!defined('ABSPATH')) exit;

$ctx   = ishop_archive_context();
$query = $ctx['query'];
// Shared memoized query: rewind so a second render (e.g. widget placed twice)
// still iterates from the first product instead of an exhausted pointer.
$query->rewind_posts();
?>
<div class="row p32 mb-archive" id="msk_product_archive">
    <?php if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            set_query_var('slide_count', 5);
            set_query_var('product_id', get_the_ID());
            set_query_var('extra_class', 'post--archive'); ?>
            <?php get_template_part('template-parts/content/content', 'product') ?>
    <?php }
        wp_reset_postdata();
    } else {
        echo '<div class="col-24 product-archive-notfound">موردی یافت نشد</div>';
    } ?>
</div>
