<?php

/**
 * "Product on sale" customer email (plain text).
 *
 * Rendered by WC_Email_Ishop_Product_On_Sale.
 *
 * @package ishop
 */

defined('ABSPATH') || exit;

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo esc_html(wp_strip_all_tags($email_heading));
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

if ($customer_name) {
	echo 'سلام ' . esc_html($customer_name) . "،\n\n";
} else {
	echo "سلام،\n\n";
}

echo 'محصول «' . esc_html($product_name) . '» که برای آن درخواست اطلاع‌رسانی تخفیف ثبت کرده بودید، هم‌اکنون تخفیف خورده است.' . "\n\n";

if ($sale_price) {
	echo 'قیمت با تخفیف: ' . esc_html($sale_price) . "\n";
	if ($regular_price) {
		echo 'قیمت پیشین: ' . esc_html($regular_price) . "\n";
	}
	echo "\n";
}

echo esc_url($product_link) . "\n\n";

echo "----------------------------------------\n\n";

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ($additional_content) {
	echo esc_html(wp_strip_all_tags(wptexturize($additional_content)));
	echo "\n\n----------------------------------------\n\n";
}

echo wp_kses_post(apply_filters('woocommerce_email_footer_text', get_option('woocommerce_email_footer_text')));
