<?php

/**
 * Checkout login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.0.0
 */

defined('ABSPATH') || exit;

if (is_user_logged_in() || 'no' === get_option('woocommerce_enable_checkout_login_reminder')) {
	return;
}

?>
<div class="woocommerce-form-login-toggle">
	<?php
	// wc_print_notice(apply_filters('woocommerce_checkout_login_message', esc_html__('Returning customer?', 'woocommerce')) . ' <a href="#" class="showlogin">' . esc_html__('Click here to login', 'woocommerce') . '</a>', 'notice'); 
	$login_url = ishop_get_auth_url(ishop_get_current_auth_redirect(wc_get_checkout_url()));
	?>

	<div class="checkout-login-title">
		<div><?= esc_html__('Returning customer?', 'woocommerce') ?></div>
		<a href="<?php echo esc_url($login_url); ?>"><?= esc_html__('Click here to login', 'woocommerce') ?></a>
	</div>
	<div class="checkout-login-icon">
		<svg xmlns="http://www.w3.org/2000/svg" width="21" height="22" viewBox="0 0 21 22" fill="none">
			<path d="M10.5 19.8594C15.3125 19.8594 19.25 15.9219 19.25 11.1094C19.25 6.29687 15.3125 2.35938 10.5 2.35938C5.6875 2.35938 1.75 6.29687 1.75 11.1094C1.75 15.9219 5.6875 19.8594 10.5 19.8594Z" stroke="#D5DDE9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			<path d="M10.5 7.60938V11.9844" stroke="#D5DDE9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			<path d="M10.4961 14.6094H10.504" stroke="#D5DDE9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
		</svg>
	</div>
</div>
<?php

// woocommerce_login_form(
// 	array(
// 		'message'  => esc_html__('If you have shopped with us before, please enter your details below. If you are a new customer, please proceed to the Billing section.', 'woocommerce'),
// 		'redirect' => wc_get_checkout_url(),
// 		'hidden'   => true,
// 	)
// );
