<?php

/**
 * Proceed to checkout button
 *
 * Contains the markup for the proceed to checkout button on the cart.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/proceed-to-checkout-button.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$checkout = WC()->checkout();
?>
<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" data-auth-redirect="<?php echo esc_url(wc_get_checkout_url()); ?>" id="proceed-to-checkout" class="cart-side-table--checkout-button checkout-button button alt wc-forward<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?> <?php echo (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() && ishop_theme_util::get_theme_option('popup_login_activity') == 1 && ishop_theme_util::get_theme_option('digits_activation') == 0) ? 'checkout-popup-login-handler' : '' ?>">
    <?php esc_html_e('Proceed to checkout', 'woocommerce'); ?>
</a>
