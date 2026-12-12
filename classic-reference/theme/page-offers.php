<?php

if (!defined('ABSPATH')) exit();

/**
 * Template Name: Offers page
 */

get_header();

global $wp;

// Get banner image for offers page
$banner_image_id = get_post_meta(get_the_ID(), '_offers_banner_image', true);
$banner_image_url = $banner_image_id ? wp_get_attachment_image_url($banner_image_id, 'full') : '';

// Use WooCommerce's optimized function to get on-sale product IDs (uses caching)
$sale_product_ids = wc_get_product_ids_on_sale();

// Filter out out-of-stock products if needed
$hide_out_of_stock = get_option('woocommerce_hide_out_of_stock_items', 'no');
if ($hide_out_of_stock === 'yes' && !empty($sale_product_ids)) {
    // Get transient cache key
    $transient_key = 'ishop_instock_sale_ids_' . md5(serialize($sale_product_ids));
    $instock_sale_ids = get_transient($transient_key);

    if (false === $instock_sale_ids) {
        global $wpdb;
        // Efficient query to filter only in-stock products
        $ids_placeholder = implode(',', array_fill(0, count($sale_product_ids), '%d'));
        $instock_sale_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = '_stock_status'
            AND meta_value = 'instock'
            AND post_id IN ($ids_placeholder)",
            $sale_product_ids
        ));
        $instock_sale_ids = array_map('intval', $instock_sale_ids);

        // Cache for 1 hour
        set_transient($transient_key, $instock_sale_ids, HOUR_IN_SECONDS);
    }

    $sale_product_ids = $instock_sale_ids;
}

// Get total count
$total_products = count($sale_product_ids);

// Build optimized query for first page
$args = array(
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'paged'          => 1,
    'post__in'       => !empty($sale_product_ids) ? $sale_product_ids : array(0), // Use 0 if empty to return no results
    'orderby'        => 'post__in', // Maintain the order from wc_get_product_ids_on_sale
    'fields'         => 'ids' // Only get IDs first for better performance
);

// Get IDs only first (faster)
$product_ids = get_posts($args);

// Now get full post objects only for the IDs we need
if (!empty($product_ids)) {
    $args['fields'] = ''; // Get full posts
    $args['post__in'] = $product_ids;
    $query = new WP_Query($args);
} else {
    $query = new WP_Query(array('post__in' => array(0)));
}

?>

<main>
    <?php if ($banner_image_url): ?>
        <div class="container">
            <section class="offers-banner">
                <div class="offers-banner__image">
                    <img src="<?php echo esc_url($banner_image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                </div>
            </section>
        </div>
    <?php endif; ?>

    <section class="archive-content">
        <div class="container">
            <!--breadcrumb-->
            <div class="archive-content__title">
                <?php if (class_exists('WooCommerce') && is_woocommerce()) { ?>
                    <?= woocommerce_breadcrumb() ?>
                <?php } ?>

                <div class="archive-content__product-count">
                    <em><?= $total_products ?></em>
                    <span>محصول</span>
                </div>
            </div>
            <div class="container" id="archive_container">
                <div class="row p32">
                    <div class="archive-content__content">
                        <div class="row p32 mb-archive" id="msk_product_archive">
                            <?php if ($query->have_posts()) {
                                while ($query->have_posts()) {
                                    $query->the_post();
                                    set_query_var('product_id', get_the_ID());
                                    set_query_var('extra_class', 'post--archive'); ?>
                                    <?php get_template_part('template-parts/content/content', 'product') ?>
                            <?php }
                            } ?>
                        </div>
                    </div>
                </div>

            </div>

            <?php if ($total_products > 6) { ?>
                <div class="offers-content__load-more">
                    <button id="load-more-offer-products" data-page="1">بارگذاری بیشتر</button>
                </div>
            <?php } ?>

        </div>
    </section>

</main>

<?php
get_footer();
?>