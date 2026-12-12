<?php
/**
 * Single Product Up-Sells.
 *
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined('ABSPATH') || exit;

global $product;

if (empty($upsells) || !$product instanceof WC_Product) {
    return;
}

$upsell_ids = array_filter(array_map('absint', $product->get_upsell_ids()));
if (empty($upsell_ids)) {
    $upsell_ids = array_filter(
        array_map(
            static function ($upsell) {
                return $upsell instanceof WC_Product ? $upsell->get_id() : 0;
            },
            $upsells
        )
    );
}

if (empty($upsell_ids)) {
    return;
}

$slider_id = wp_unique_id('ishop-upsells-');
$query_args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'post__in'       => $upsell_ids,
    'orderby'        => 'post__in',
);
$upsell_query = ishop_cached_query($query_args);

if (!$upsell_query instanceof WP_Query) {
    return;
}
?>

<div
    id="<?php echo esc_attr($slider_id); ?>"
    class="latest-products-index latest-products-index--single-product"
    data-ishop-product-slider="upsells"
    data-ishop-slides-per-view="4"
>
    <div class="container">
        <div class="head-section head-section--offer-single">
            <div class="head-section__right head-section__right--relate">
                <span><?php esc_html_e('همچنین شاید علاقه‌مند باشید', 'ishop'); ?></span>
            </div>
        </div>
        <div class="con-inner-new">
            <div class="latest-products-index__navigation">
                <div class="swiper-next-latest-products">
                    <i class="icon-arr-right"></i>
                </div>
                <div class="swiper-prev-latest-products">
                    <i class="icon-arr-left"></i>
                </div>
            </div>
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php
                    if ($upsell_query->have_posts()) {
                        while ($upsell_query->have_posts()) {
                            $upsell_query->the_post();
                            set_query_var('product_id', get_the_ID());
                            set_query_var('extra_class', 'post--slider-min');
                            set_query_var('slide_count', 5);
                            ?>
                            <div class="swiper-slide">
                                <?php get_template_part('template-parts/content/content', 'product'); ?>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
wp_reset_postdata();
set_query_var('product_id', null);
set_query_var('extra_class', null);
set_query_var('slide_count', null);
