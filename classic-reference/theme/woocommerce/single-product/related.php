<?php
/**
 * Related Products.
 *
 * @package WooCommerce\Templates
 * @version 10.3.0
 */

defined('ABSPATH') || exit;

global $product;

if (empty($related_products) || !$product instanceof WC_Product) {
    return;
}

$product_id = $product->get_id();
$categories = get_the_terms($product_id, 'product_cat');

if (is_wp_error($categories) || empty($categories)) {
    return;
}

$category = reset($categories);
if (!$category instanceof WP_Term) {
    return;
}

$at_top       = (bool) get_query_var('ishop_related_at_top');
$slides_view  = $at_top ? 6 : 4;
$slide_count  = $at_top ? 6 : 5;
$slider_id    = wp_unique_id('ishop-related-');
$related_args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => 'rand',
    'post__not_in'   => array($product_id),
    'tax_query'      => array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $category->term_id,
            'operator' => 'IN',
        ),
    ),
    'meta_query'     => array(
        array(
            'key'     => '_stock_status',
            'value'   => 'instock',
            'compare' => '=',
        ),
    ),
);
$related_query = ishop_cached_query($related_args);

if (!$related_query instanceof WP_Query) {
    return;
}
?>

<div
    id="<?php echo esc_attr($slider_id); ?>"
    class="latest-products-index latest-products-index--single-product<?php echo $at_top ? ' latest-products-index--top' : ''; ?>"
    data-ishop-product-slider="related"
    data-ishop-slides-per-view="<?php echo esc_attr($slides_view); ?>"
    <?php echo $at_top ? 'style="margin-top: 30px;"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
>
    <div class="container">
        <h2 class="product-related__title"><?php esc_html_e('کالاهای مشابه', 'ishop'); ?></h2>
        <div class="con-inner-new" style="padding-bottom: 5px;">
            <div class="swiper-container ishop-product-related_swiper-container">
                <div class="swiper-wrapper">
                    <?php
                    if ($related_query->have_posts()) {
                        while ($related_query->have_posts()) {
                            $related_query->the_post();
                            set_query_var('product_id', get_the_ID());
                            set_query_var('extra_class', 'post--slider-min');
                            set_query_var('slide_count', $slide_count);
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
