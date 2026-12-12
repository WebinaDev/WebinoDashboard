<?php

/**
 * "Back in stock" customer email (plain text).
 *
 * Rendered by WC_Email_Ishop_Back_In_Stock.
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

echo 'محصول «' . esc_html($product_name) . '» که برای آن درخواست اطلاع‌رسانی ثبت کرده بودید، دوباره موجود شد.' . "\n\n";

if ($product_price) {
	echo 'قیمت فعلی: ' . esc_html($product_price) . "\n\n";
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
