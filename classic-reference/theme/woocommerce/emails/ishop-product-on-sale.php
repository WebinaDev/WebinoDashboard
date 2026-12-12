<?php

/**
 * "Product on sale" customer email (HTML).
 *
 * Rendered by WC_Email_Ishop_Product_On_Sale.
 * Available vars: $email_heading, $additional_content, $product, $product_name,
 * $product_link, $sale_price, $regular_price, $customer_name, $sent_to_admin,
 * $plain_text, $email
 *
 * @package ishop
 */

if (! defined('ABSPATH')) {
	exit;
}

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action('woocommerce_email_header', $email_heading, $email); ?>

<?php if ($customer_name) { ?>
	<p>سلام <?php echo esc_html($customer_name); ?>،</p>
<?php } else { ?>
	<p>سلام،</p>
<?php } ?>

<p>محصول <strong><?php echo esc_html($product_name); ?></strong> که برای آن درخواست اطلاع‌رسانی تخفیف ثبت کرده بودید، هم‌اکنون تخفیف خورده است.</p>

<?php if ($sale_price) { ?>
	<p>
		قیمت با تخفیف: <strong><?php echo esc_html($sale_price); ?></strong>
		<?php if ($regular_price) { ?>
			<br>
			<span style="color:#888;">قیمت پیشین: <del><?php echo esc_html($regular_price); ?></del></span>
		<?php } ?>
	</p>
<?php } ?>

<p>
	<a href="<?php echo esc_url($product_link); ?>" style="display:inline-block;padding:12px 28px;border-radius:8px;background:#3b82f6;color:#ffffff;text-decoration:none;font-weight:bold;">مشاهده و خرید محصول</a>
</p>

<p style="font-size:13px;color:#777;">توجه: این تخفیف ممکن است محدود باشد.</p>

<?php
/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ($additional_content) {
	echo wp_kses_post(wpautop(wptexturize($additional_content)));
}

/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action('woocommerce_email_footer', $email);
