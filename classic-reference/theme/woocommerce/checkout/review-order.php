<?php

/**
 * Review order table
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/review-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 5.2.0
 */

defined('ABSPATH') || exit;
?>
<div class="shop_table woocommerce-checkout-review-order-table checkout-side-table">
	<div class="checkout-side-table--cart-items">
		<?php
		do_action('woocommerce_review_order_before_cart_contents');

		foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
			$_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);

			if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
		?>
				<div class="checkout-side-table--cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
					<div class="product-name">
						<?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key)) . '&nbsp;'; ?>
						<?php echo apply_filters('woocommerce_checkout_cart_item_quantity', ' <strong class="product-quantity">' . sprintf('&times;&nbsp;%s', $cart_item['quantity']) . '</strong>', $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
						?>
						<?php echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
						?>
					</div>
					<div class="product-total">
						<?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
						?>
					</div>
				</div>
		<?php
			}
		}

		do_action('woocommerce_review_order_after_cart_contents');
		?>
	</div>

	<div class="cart-subtotal">
		<div class="checkout-side-table--title"><?php esc_html_e('Subtotal', 'woocommerce'); ?></div>
		<div class="checkout-side-table--value"><?php wc_cart_totals_subtotal_html(); ?></div>
	</div>

	<?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
		<div class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
			<div class="checkout-side-table--title"><?php wc_cart_totals_coupon_label($coupon); ?></div>
			<div class="checkout-side-table--value"><?php wc_cart_totals_coupon_html($coupon); ?></div>
		</div>
	<?php endforeach; ?>


	<?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) :

		$packages = WC()->shipping()->get_packages();

		foreach ($packages as $i => $package) {
			$chosen_method_id = WC()->session->get("chosen_shipping_methods")[$i] ?? null;

			if (! $chosen_method_id) {
				continue;
			}

			$rates = $package['rates'];

			if (isset($rates[$chosen_method_id])) {
				$rate = $rates[$chosen_method_id];

				$label = $rate->get_label();
				$cost  = $rate->get_cost();
				$taxes = $rate->get_taxes();
				$total_tax = array_sum($taxes);
				$total_cost = $cost + $total_tax;
	?>
				<div class="cart-shipping-mini">
					<div class="checkout-side-table--title"><?php echo esc_html($label) ?></div>
					<div class="checkout-side-table--value"><?php echo wc_price($total_cost) ?></div>
				</div>
	<?php
			}
		}

	endif; ?>


	<?php foreach (WC()->cart->get_fees() as $fee) : ?>
		<div class="fee<?php echo ishop_is_package_fee($fee) ? ' package-discount-fee' : ''; ?>">
			<div class="checkout-side-table--title"><?php echo esc_html($fee->name); ?></div>
			<div class="checkout-side-table--value"><?php wc_cart_totals_fee_html($fee); ?></div>
		</div>
	<?php endforeach; ?>

	<?php if (wc_tax_enabled() && ! WC()->cart->display_prices_including_tax()) : ?>
		<?php if ('itemized' === get_option('woocommerce_tax_total_display')) : ?>
			<?php foreach (WC()->cart->get_tax_totals() as $code => $tax) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited 
			?>
				<div class="tax-rate tax-rate-<?php echo esc_attr(sanitize_title($code)); ?>">
					<div class="checkout-side-table--title"><?php echo esc_html($tax->label); ?></div>
					<div class="checkout-side-table--value"><?php echo wp_kses_post($tax->formatted_amount); ?></div>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<div class="tax-total">
				<div class="checkout-side-table--title"><?php echo esc_html(WC()->countries->tax_or_vat()); ?></div>
				<div class="checkout-side-table--value"><?php wc_cart_totals_taxes_total_html(); ?></div>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<?php do_action('woocommerce_review_order_before_order_total'); ?>

	<div class="order-total">
		<div class="checkout-side-table--title"><?php esc_html_e('Total', 'woocommerce'); ?></div>
		<div class="checkout-side-table--value"><?php wc_cart_totals_order_total_html(); ?></div>
	</div>

	<?php do_action('woocommerce_review_order_after_order_total'); ?>

	<div class="order-points">
		<div class="cart-side-table--title">
			<svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
				<path d="M20.1654 11.7409C20.1654 16.8039 16.0618 20.9076 10.9987 20.9076C5.93562 20.9076 1.83203 16.8039 1.83203 11.7409C1.83203 6.67781 5.93562 2.57422 10.9987 2.57422C16.0618 2.57422 20.1654 6.67781 20.1654 11.7409Z" fill="#FFDF4E" />
				<path d="M7.70488 20.2966C7.0202 20.0328 6.37519 19.6891 5.78125 19.2769L18.5014 6.46875C18.9209 7.06461 19.2712 7.71272 19.5407 8.4014L7.70488 20.2966Z" fill="#FFF077" />
				<path d="M17.1671 4.95758L4.25216 17.9446C3.77645 17.4273 3.35945 16.8552 3.01172 16.2388L15.4438 3.7207C16.0663 4.06621 16.6443 4.48209 17.1671 4.95758Z" fill="#FFF077" />
				<path d="M16.1871 16.9254C13.3228 19.7898 8.68056 19.7898 5.81622 16.9254C2.95188 14.0611 2.95188 9.41884 5.81622 6.5545C8.68056 3.69017 13.3228 3.69017 16.1871 6.5545C19.0515 9.41884 19.0515 14.0611 16.1871 16.9254Z" fill="#FFCB05" />
				<path d="M5.81641 16.9256C8.68075 19.7899 13.323 19.7899 16.1873 16.9256C19.0517 14.0612 19.0517 9.41903 16.1873 6.55469L5.81641 16.9256Z" fill="#FCA400" />
				<path d="M12.4582 13.145L11.9356 13.6591C11.9014 13.6933 11.8842 13.7362 11.8928 13.7876L12.0127 14.5072C12.0299 14.6272 11.9099 14.7129 11.8071 14.6614L11.156 14.3187C11.1132 14.2931 11.0618 14.2931 11.0275 14.3187L10.3764 14.6614C10.2736 14.7129 10.1537 14.6272 10.1708 14.5072L10.2908 13.7876C10.2993 13.7448 10.2822 13.6933 10.2479 13.6591L9.72534 13.145C9.63967 13.0594 9.69107 12.9223 9.80244 12.9052L10.5306 12.8024C10.5735 12.7938 10.6163 12.7681 10.642 12.7253L10.9676 12.0657C11.019 11.9628 11.1732 11.9628 11.2246 12.0657L11.5501 12.7253C11.5672 12.7681 11.6101 12.7938 11.6615 12.8024L12.3811 12.9052C12.4924 12.9223 12.5439 13.068 12.4582 13.145ZM15.5424 10.2837L14.7542 9.49555C14.6257 9.36705 14.4115 9.37562 14.2916 9.51269C13.5119 10.4122 12.3554 10.9691 11.0789 10.9691C9.80244 10.9691 8.66304 10.4122 7.88344 9.52982C7.76351 9.39275 7.54932 9.38418 7.42082 9.51269L6.64123 10.2923C6.52129 10.4122 6.51272 10.6007 6.63266 10.7292C7.20665 11.3546 7.9177 11.86 8.70586 12.2027V15.4153C8.70586 15.8694 9.07426 16.2377 9.5283 16.2377H12.6552C13.1093 16.2377 13.4777 15.8694 13.4777 15.4153V12.2027C14.2744 11.86 14.9769 11.3546 15.5509 10.7292C15.6708 10.5921 15.6623 10.4037 15.5424 10.2837Z" fill="#FFF077" />
				<path d="M11.0957 9.51337C11.7467 9.51337 12.2694 8.99078 12.2694 8.33969C12.2694 7.6886 11.7467 7.16602 11.0957 7.16602C10.4446 7.16602 9.92198 7.69717 9.92198 8.33969C9.91341 8.99078 10.4446 9.51337 11.0957 9.51337Z" fill="#FFF077" />
			</svg>
			<div><span><?= ishop_get_cart_coins() ?></span>امتیاز</div>
		</div>
		<div class="cart-side-table--value">امتیازی‌که‌با‌خرید‌دریافت‌میکنید</div>
	</div>

</div>