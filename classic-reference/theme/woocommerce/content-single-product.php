<?php
/**
 * Product content used by the theme fallback when no Elementor Product
 * location is available.
 *
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

if (
    !$product instanceof WC_Product ||
    !class_exists('IShop_Product_Single_Renderer')
) {
    return;
}
?>
<div
    id="product-<?php echo esc_attr($product->get_id()); ?>"
    <?php wc_product_class('', $product); ?>
    data-ishop-product-root="fallback"
>
    <?php IShop_Product_Single_Renderer::render_fallback(); ?>
</div>

<?php do_action('woocommerce_after_single_product'); ?>
