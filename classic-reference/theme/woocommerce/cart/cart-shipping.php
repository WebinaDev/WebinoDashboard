<?php

/**
 * Shipping Methods Display
 *
 * In 2.1 we show methods per package. This allows for multiple methods per order if so desired.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-shipping.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.8.0
 */

defined('ABSPATH') || exit;

$formatted_destination    = isset($formatted_destination) ? $formatted_destination : WC()->countries->get_formatted_address($package['destination'], ', ');
$has_calculated_shipping  = ! empty($has_calculated_shipping);
$show_shipping_calculator = ! empty($show_shipping_calculator);
$calculator_text          = '';
$checkout_methods_direction = ishop_theme_util::get_theme_option('checkout_methods_direction');
$checkout_methods_direction = in_array($checkout_methods_direction, array('row', 'column'), true) ? $checkout_methods_direction : 'row';
?>
<div class="woocommerce-shipping-totals shipping <?= !is_cart() ? 'checkout-woocommerce-shipping-totals' : '' ?>">
	<?php if (is_cart()) { ?>
		<div class="cart-side-table--title">روش ارسال</div>
	<?php } else { ?>
		<div class="cart-side-table--title">
			<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
				<path d="M12.5017 14.1797H13.5017C14.6017 14.1797 15.5017 13.2797 15.5017 12.1797V2.17969H6.50171C5.00171 2.17969 3.69172 3.00968 3.01172 4.22968" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M2.5 17.1797C2.5 18.8397 3.84 20.1797 5.5 20.1797H6.5C6.5 19.0797 7.4 18.1797 8.5 18.1797C9.6 18.1797 10.5 19.0797 10.5 20.1797H14.5C14.5 19.0797 15.4 18.1797 16.5 18.1797C17.6 18.1797 18.5 19.0797 18.5 20.1797H19.5C21.16 20.1797 22.5 18.8397 22.5 17.1797V14.1797H19.5C18.95 14.1797 18.5 13.7297 18.5 13.1797V10.1797C18.5 9.62969 18.95 9.17969 19.5 9.17969H20.79L19.08 6.1897C18.72 5.5697 18.06 5.17969 17.34 5.17969H15.5V12.1797C15.5 13.2797 14.6 14.1797 13.5 14.1797H12.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M8.5 22.1797C9.60457 22.1797 10.5 21.2843 10.5 20.1797C10.5 19.0751 9.60457 18.1797 8.5 18.1797C7.39543 18.1797 6.5 19.0751 6.5 20.1797C6.5 21.2843 7.39543 22.1797 8.5 22.1797Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M16.5 22.1797C17.6046 22.1797 18.5 21.2843 18.5 20.1797C18.5 19.0751 17.6046 18.1797 16.5 18.1797C15.3954 18.1797 14.5 19.0751 14.5 20.1797C14.5 21.2843 15.3954 22.1797 16.5 22.1797Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M22.5 12.1797V14.1797H19.5C18.95 14.1797 18.5 13.7297 18.5 13.1797V10.1797C18.5 9.62969 18.95 9.17969 19.5 9.17969H20.79L22.5 12.1797Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M2.5 8.17969H8.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M2.5 11.1797H6.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M2.5 14.1797H4.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			</svg>
			<div>
				نحوه ارسال
				<span>روش ارسال مورد نظرتان را انتخاب کنید</span>
			</div>
		</div>
	<?php } ?>

	<div class="cart-side-table--value" data-title="<?php echo esc_attr($package_name); ?>">
		<?php if (! empty($available_methods) && is_array($available_methods)) : ?>
			<?php if (is_cart()) { ?>
				<ul id="shipping_method" class="woocommerce-shipping-methods">
					<?php foreach ($available_methods as $method) : ?>
						<li>
							<?php
							if (1 < count($available_methods)) {
								printf('<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr(sanitize_title($method->id)), esc_attr($method->id), checked($method->id, $chosen_method, false)); // WPCS: XSS ok.
							} else {
								printf('<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr(sanitize_title($method->id)), esc_attr($method->id)); // WPCS: XSS ok.
							}
							printf('<label for="shipping_method_%1$s_%2$s">%3$s</label>', $index, esc_attr(sanitize_title($method->id)), wc_cart_totals_shipping_method_label($method)); // WPCS: XSS ok.
							do_action('woocommerce_after_shipping_rate', $method, $index);
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php } else { ?>
				<ul id="shipping_method" class="woocommerce-shipping-methods ishop-checkout-methods ishop-checkout-methods--<?php echo esc_attr($checkout_methods_direction); ?>">
					<?php foreach ($available_methods as $method) : ?>
						<li>
							<?php
							if (1 < count($available_methods)) {
								printf('<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr(sanitize_title($method->id)), esc_attr($method->id), checked($method->id, $chosen_method, false)); // WPCS: XSS ok.
							} else {
								printf('<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr(sanitize_title($method->id)), esc_attr($method->id)); // WPCS: XSS ok.
							}
							printf('<label for="shipping_method_%1$s_%2$s"><span class="checkout-shipping-method-icon"></span>%3$s</label>', $index, esc_attr(sanitize_title($method->id)), wc_cart_totals_shipping_method_label($method)); // WPCS: XSS ok.
							do_action('woocommerce_after_shipping_rate', $method, $index);
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php } ?>
			<?php if (is_cart()) : ?>
				<p class="woocommerce-shipping-destination">
					<?php
					if ($formatted_destination) {
						// Translators: $s shipping destination.
						printf(esc_html__('Shipping to %s.', 'woocommerce') . ' ', '<strong>' . esc_html($formatted_destination) . '</strong>');
						$calculator_text = esc_html__('Change address', 'woocommerce');
					} else {
						echo wp_kses_post(apply_filters('woocommerce_shipping_estimate_html', __('Shipping options will be updated during checkout.', 'woocommerce')));
					}
					?>
				</p>
			<?php endif; ?>
		<?php
		elseif (! $has_calculated_shipping || ! $formatted_destination) :
			if (is_cart() && 'no' === get_option('woocommerce_enable_shipping_calc')) {
				echo wp_kses_post(apply_filters('woocommerce_shipping_not_enabled_on_cart_html', __('Shipping costs are calculated during checkout.', 'woocommerce')));
			} else {
				echo wp_kses_post(apply_filters('woocommerce_shipping_may_be_available_html', __('Enter your address to view shipping options.', 'woocommerce')));
			}
		elseif (! is_cart()) :
			echo wp_kses_post(apply_filters('woocommerce_no_shipping_available_html', __('There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce')));
		else :
			echo wp_kses_post(
				/**
				 * Provides a means of overriding the default 'no shipping available' HTML string.
				 *
				 * @since 3.0.0
				 *
				 * @param string $html                  HTML message.
				 * @param string $formatted_destination The formatted shipping destination.
				 */
				apply_filters(
					'woocommerce_cart_no_shipping_available_html',
					// Translators: $s shipping destination.
					sprintf(esc_html__('No shipping options were found for %s.', 'woocommerce') . ' ', '<strong>' . esc_html($formatted_destination) . '</strong>'),
					$formatted_destination
				)
			);
			$calculator_text = esc_html__('Enter a different address', 'woocommerce');
		endif;
		?>

		<?php if ($show_package_details) : ?>
			<?php echo '<p class="woocommerce-shipping-contents"><small>' . esc_html($package_details) . '</small></p>'; ?>
		<?php endif; ?>

		<?php if ($show_shipping_calculator) : ?>
			<?php woocommerce_shipping_calculator($calculator_text); ?>
		<?php endif; ?>
	</div>
</div>
