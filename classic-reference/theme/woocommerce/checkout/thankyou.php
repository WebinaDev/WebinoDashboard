<?php

/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined('ABSPATH') || exit;
?>

<div class="container">
	<div class="purchasing-process-wrapper">
		<div class="purchasing-process--goback">
			<a href="<?php echo (is_user_logged_in()) ? esc_url(wc_get_page_permalink('myaccount')) : esc_url(home_url()); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
					<path d="M15.2109 6.57422L21.2809 12.6442L15.2109 18.7142" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M4.28125 12.6445H21.1112" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<div><?php echo (is_user_logged_in()) ? 'بریم به پنل کاربری' : 'بازگشت‌به‌صفحه‌اصلی'; ?></div>
				<span>شما‌در‌تکمیل‌سفارش‌هستید</span>
			</a>
		</div>
		<div class="purchasing-process--navigation">
			<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
				<div class="purchasing-process--navigation-item-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
						<path d="M7.30078 12.6445L8.42578 13.7695L10.8633 11.5195" stroke="#021959" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M6.69156 2.14453L3.97656 4.86703" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M11.4766 2.14453L14.1916 4.86703" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M1.58594 6.53125C1.58594 5.14375 2.32844 5.03125 3.25094 5.03125H14.9209C15.8434 5.03125 16.5859 5.14375 16.5859 6.53125C16.5859 8.14375 15.8434 8.03125 14.9209 8.03125H3.25094C2.32844 8.03125 1.58594 8.14375 1.58594 6.53125Z" stroke="#021959" stroke-width="1.2" />
						<path d="M2.71094 8.14453L3.76844 14.6245C4.00844 16.0795 4.58594 17.1445 6.73094 17.1445H11.2534C13.5859 17.1445 13.9309 16.1245 14.2009 14.7145L15.4609 8.14453" stroke="#021959" stroke-width="1.2" stroke-linecap="round" />
					</svg>
				</div>
				<div class="purchasing-process--navigation-item-title">سبدخرید</div>
			</div>
			<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
				<div class="purchasing-process--navigation-item-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
						<path d="M9.00016 10.0726C10.2925 10.0726 11.3402 9.02492 11.3402 7.73258C11.3402 6.44023 10.2925 5.39258 9.00016 5.39258C7.70781 5.39258 6.66016 6.44023 6.66016 7.73258C6.66016 9.02492 7.70781 10.0726 9.00016 10.0726Z" stroke="#021959" stroke-width="1.5" />
						<path d="M2.71332 6.3675C4.19082 -0.127498 13.8133 -0.119998 15.2833 6.375C16.1458 10.185 13.7758 13.41 11.6983 15.405C10.1908 16.86 7.80582 16.86 6.29082 15.405C4.22082 13.41 1.85082 10.1775 2.71332 6.3675Z" stroke="#021959" stroke-width="1.5" />
					</svg>
				</div>
				<div class="purchasing-process--navigation-item-title">اطلاعات</div>
			</div>
			<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
				<div class="purchasing-process--navigation-item-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
						<path d="M1.64453 7.02344H16.6445" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M4.64453 13.0234H6.14453" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M8.01953 13.0234H11.0195" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M4.97453 3.27344H13.307C15.977 3.27344 16.6445 3.93344 16.6445 6.56594V12.7234C16.6445 15.3559 15.977 16.0159 13.3145 16.0159H4.97453C2.31203 16.0234 1.64453 15.3634 1.64453 12.7309V6.56594C1.64453 3.93344 2.31203 3.27344 4.97453 3.27344Z" stroke="#021959" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</div>
				<div class="purchasing-process--navigation-item-title">پرداخت</div>
			</div>
			<div class="purchasing-process--navigation-item purchasing-process--navigation-item--completed">
				<div class="purchasing-process--navigation-item-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
						<path d="M13.5664 16.0195H6.06641C3.81641 16.0195 2.31641 14.8945 2.31641 12.2695V7.01953C2.31641 4.39453 3.81641 3.26953 6.06641 3.26953H13.5664C15.8164 3.26953 17.3164 4.39453 17.3164 7.01953V12.2695C17.3164 14.8945 15.8164 16.0195 13.5664 16.0195Z" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M5.31641 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M7.56641 6.64453V9.64453" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M7.56641 11.8945V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M12.0664 6.64453V7.39453" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M9.81641 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M12.0664 9.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M14.3164 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</div>
				<div class="purchasing-process--navigation-item-title">تکمیل</div>
			</div>
		</div>
		<div class="purchasing-process--point-info">
			<div class="purchasing-process--point-info-detail">
				<div class="purchasing-process--point-info-number"><span><?= ishop_get_order_coins($order->get_id()) ?></span>امتیاز</div>
				<div class="purchasing-process--point-info-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
						<path d="M23.8346 13.2493C23.8346 19.233 18.9849 24.0827 13.0013 24.0827C7.01766 24.0827 2.16797 19.233 2.16797 13.2493C2.16797 7.26571 7.01766 2.41602 13.0013 2.41602C18.9849 2.41602 23.8346 7.26571 23.8346 13.2493Z" fill="#FFDF4E" />
						<path d="M9.10541 23.3616C8.29625 23.0497 7.53396 22.6436 6.83203 22.1565L21.865 7.01953C22.3607 7.72373 22.7747 8.48967 23.0932 9.30357L9.10541 23.3616Z" fill="#FFF077" />
						<path d="M20.2876 5.23325L5.02457 20.5815C4.46237 19.9702 3.96955 19.2941 3.55859 18.5656L18.2511 3.77148C18.9868 4.17981 19.6698 4.6713 20.2876 5.23325Z" fill="#FFF077" />
						<path d="M19.1273 19.3773C15.7423 22.7625 10.256 22.7625 6.87088 19.3773C3.48575 15.9923 3.48575 10.506 6.87088 7.12088C10.256 3.73575 15.7423 3.73575 19.1273 7.12088C22.5125 10.506 22.5125 15.9923 19.1273 19.3773Z" fill="#FFCB05" />
						<path d="M6.87109 19.3777C10.2562 22.7627 15.7425 22.7627 19.1276 19.3777C22.5128 15.9925 22.5128 10.5062 19.1276 7.12109L6.87109 19.3777Z" fill="#FCA400" />
						<path d="M14.7205 14.9111L14.1029 15.5186C14.0624 15.5591 14.0421 15.6098 14.0523 15.6705L14.194 16.5209C14.2143 16.6628 14.0725 16.764 13.951 16.7032L13.1816 16.2982C13.1309 16.2679 13.0702 16.2679 13.0297 16.2982L12.2602 16.7032C12.1387 16.764 11.997 16.6628 12.0172 16.5209L12.159 15.6705C12.1691 15.6199 12.1488 15.5591 12.1083 15.5186L11.4907 14.9111C11.3895 14.8099 11.4502 14.6479 11.5819 14.6277L12.4424 14.5062C12.4931 14.4961 12.5437 14.4657 12.5741 14.4151L12.9588 13.6355C13.0196 13.514 13.2018 13.514 13.2625 13.6355L13.6473 14.4151C13.6675 14.4657 13.7182 14.4961 13.7789 14.5062L14.6294 14.6277C14.761 14.6479 14.8218 14.8201 14.7205 14.9111ZM18.3654 11.5295L17.4339 10.5981C17.2821 10.4462 17.0289 10.4563 16.8872 10.6183C15.9658 11.6814 14.599 12.3395 13.0904 12.3395C11.5819 12.3395 10.2353 11.6814 9.31396 10.6386C9.17221 10.4766 8.91909 10.4665 8.76722 10.6183L7.84588 11.5397C7.70414 11.6814 7.69401 11.9042 7.83576 12.056C8.51411 12.7951 9.35444 13.3925 10.2859 13.7975V17.5942C10.2859 18.1308 10.7213 18.5661 11.2579 18.5661H14.9534C15.49 18.5661 15.9253 18.1308 15.9253 17.5942V13.7975C16.867 13.3925 17.6971 12.7951 18.3755 12.056C18.5172 11.894 18.5071 11.6713 18.3654 11.5295Z" fill="#FFF077" />
						<path d="M13.1098 10.6179C13.8793 10.6179 14.4969 10.0003 14.4969 9.23082C14.4969 8.46135 13.8793 7.84375 13.1098 7.84375C12.3404 7.84375 11.7228 8.47148 11.7228 9.23082C11.7127 10.0003 12.3404 10.6179 13.1098 10.6179Z" fill="#FFF077" />
					</svg>
				</div>
			</div>
			<div class="purchasing-process--point-info-text">با‌خریددریافت‌کردید</div>
		</div>
	</div>
	<div class="purchasing-process--navigation purchasing-process--navigation--mobile">
		<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
			<div class="purchasing-process--navigation-item-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
					<path d="M7.30078 12.6445L8.42578 13.7695L10.8633 11.5195" stroke="#021959" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M6.69156 2.14453L3.97656 4.86703" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M11.4766 2.14453L14.1916 4.86703" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M1.58594 6.53125C1.58594 5.14375 2.32844 5.03125 3.25094 5.03125H14.9209C15.8434 5.03125 16.5859 5.14375 16.5859 6.53125C16.5859 8.14375 15.8434 8.03125 14.9209 8.03125H3.25094C2.32844 8.03125 1.58594 8.14375 1.58594 6.53125Z" stroke="#021959" stroke-width="1.2" />
					<path d="M2.71094 8.14453L3.76844 14.6245C4.00844 16.0795 4.58594 17.1445 6.73094 17.1445H11.2534C13.5859 17.1445 13.9309 16.1245 14.2009 14.7145L15.4609 8.14453" stroke="#021959" stroke-width="1.2" stroke-linecap="round" />
				</svg>
			</div>
			<div class="purchasing-process--navigation-item-title">سبدخرید</div>
		</div>
		<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
			<div class="purchasing-process--navigation-item-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
					<path d="M9.00016 10.0726C10.2925 10.0726 11.3402 9.02492 11.3402 7.73258C11.3402 6.44023 10.2925 5.39258 9.00016 5.39258C7.70781 5.39258 6.66016 6.44023 6.66016 7.73258C6.66016 9.02492 7.70781 10.0726 9.00016 10.0726Z" stroke="#021959" stroke-width="1.5" />
					<path d="M2.71332 6.3675C4.19082 -0.127498 13.8133 -0.119998 15.2833 6.375C16.1458 10.185 13.7758 13.41 11.6983 15.405C10.1908 16.86 7.80582 16.86 6.29082 15.405C4.22082 13.41 1.85082 10.1775 2.71332 6.3675Z" stroke="#021959" stroke-width="1.5" />
				</svg>
			</div>
			<div class="purchasing-process--navigation-item-title">اطلاعات</div>
		</div>
		<div class="purchasing-process--navigation-item purchasing-process--navigation-item--previous">
			<div class="purchasing-process--navigation-item-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
					<path d="M1.64453 7.02344H16.6445" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M4.64453 13.0234H6.14453" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M8.01953 13.0234H11.0195" stroke="#021959" stroke-width="1.25" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M4.97453 3.27344H13.307C15.977 3.27344 16.6445 3.93344 16.6445 6.56594V12.7234C16.6445 15.3559 15.977 16.0159 13.3145 16.0159H4.97453C2.31203 16.0234 1.64453 15.3634 1.64453 12.7309V6.56594C1.64453 3.93344 2.31203 3.27344 4.97453 3.27344Z" stroke="#021959" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</div>
			<div class="purchasing-process--navigation-item-title">پرداخت</div>
		</div>
		<div class="purchasing-process--navigation-item purchasing-process--navigation-item--completed">
			<div class="purchasing-process--navigation-item-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
					<path d="M13.5664 16.0195H6.06641C3.81641 16.0195 2.31641 14.8945 2.31641 12.2695V7.01953C2.31641 4.39453 3.81641 3.26953 6.06641 3.26953H13.5664C15.8164 3.26953 17.3164 4.39453 17.3164 7.01953V12.2695C17.3164 14.8945 15.8164 16.0195 13.5664 16.0195Z" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M5.31641 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M7.56641 6.64453V9.64453" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M7.56641 11.8945V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M12.0664 6.64453V7.39453" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M9.81641 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M12.0664 9.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M14.3164 6.64453V12.6445" stroke="#021959" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</div>
			<div class="purchasing-process--navigation-item-title">تکمیل</div>
		</div>
	</div>
</div>

<div class="container">
	<div class="woocommerce-order">

		<?php
		if ($order) :

			do_action('woocommerce_before_thankyou', $order->get_id());
		?>

			<?php if ($order->has_status('failed')) : ?>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce'); ?></p>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
					<a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="button pay"><?php esc_html_e('Pay', 'woocommerce'); ?></a>
					<?php if (is_user_logged_in()) : ?>
						<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="button pay"><?php esc_html_e('My account', 'woocommerce'); ?></a>
					<?php endif; ?>
				</p>

			<?php else : ?>

				<?php wc_get_template('checkout/order-received.php', array('order' => $order)); ?>

				<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">

					<li class="woocommerce-order-overview__order order">
						<?php esc_html_e('Order number:', 'woocommerce'); ?>
						<strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
								?></strong>
					</li>

					<li class="woocommerce-order-overview__date date">
						<?php esc_html_e('Date:', 'woocommerce'); ?>
						<strong><?php echo wc_format_datetime($order->get_date_created(), 'Y . m . d'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
								?></strong>
					</li>

					<?php if (is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email()) : ?>
						<li class="woocommerce-order-overview__email email">
							<?php esc_html_e('Email:', 'woocommerce'); ?>
							<strong><?php echo $order->get_billing_email(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
									?></strong>
						</li>
					<?php endif; ?>

					<li class="woocommerce-order-overview__total total">
						<?php esc_html_e('Total:', 'woocommerce'); ?>
						<strong><?php echo wc_price($order->get_total()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?></strong>
					</li>

					<?php if ($order->get_payment_method_title()) : ?>
						<li class="woocommerce-order-overview__payment-method method">
							<?php esc_html_e('Payment method:', 'woocommerce'); ?>
							<strong><?php echo wp_kses_post($order->get_payment_method_title()); ?></strong>
						</li>
					<?php endif; ?>

				</ul>

				<?php
				if (ishop_theme_util::get_theme_option('thankyou_cupon_activity') == 1) {
					$thankyou_cupon_code = ishop_theme_util::get_theme_option('thankyou_cupon_code');
					$thankyou_cupon_percent = ishop_theme_util::get_theme_option('thankyou_cupon_percent');
					$thankyou_cupon_description = ishop_theme_util::get_theme_option('thankyou_cupon_description');
					if ($thankyou_cupon_code != '') {
				?>
						<div class="thankyou-cupon-section">
							<div class="thankyou-cupon-wrapper">
								<div class="thankyou-cupon-inner">
									<div class="thankyou-cupon-inner--detail">
										<div class="thankyou-cupon-inner--detail-title">
											<span><?= $thankyou_cupon_percent ?></span>
											<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
												<rect width="20.9248" height="20.9248" rx="9" transform="matrix(0 1 1 0 0.898438 0.5625)" fill="black" />
												<path d="M7.35156 15.5781L15.7891 7.14062" stroke="#FFCB05" stroke-width="3" stroke-linecap="round" />
												<circle cx="1.89" cy="1.89" r="1.89" transform="matrix(0 1 1 0 6.14453 5.25)" fill="#FFCB05" />
												<circle cx="1.89062" cy="1.89062" r="1.89062" transform="matrix(0 1 1 0 13.4609 13.6875)" fill="#FFCB05" />
											</svg>
										</div>
										<div class="thankyou-cupon-inner--detail-description">
											<?= $thankyou_cupon_description ?>
										</div>
									</div>
									<div class="thankyou-cupon-inner--action">
										<div class="thankyou-cupon-inner--action-code"><?= $thankyou_cupon_code ?></div>
										<button class="thankyou-cupon-inner--action-button" type="button" data-copy-context="<?= $thankyou_cupon_code ?>">
											کپی کد
											<svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
												<path d="M9.33464 7.56537V10.0154C9.33464 12.057 8.51797 12.8737 6.4763 12.8737H4.0263C1.98464 12.8737 1.16797 12.057 1.16797 10.0154V7.56537C1.16797 5.5237 1.98464 4.70703 4.0263 4.70703H6.4763C8.51797 4.70703 9.33464 5.5237 9.33464 7.56537Z" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
												<path d="M12.8346 4.06537V6.51537C12.8346 8.55703 12.018 9.3737 9.9763 9.3737H9.33464V7.56537C9.33464 5.5237 8.51797 4.70703 6.4763 4.70703H4.66797V4.06537C4.66797 2.0237 5.48464 1.20703 7.5263 1.20703H9.9763C12.018 1.20703 12.8346 2.0237 12.8346 4.06537Z" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
										</button>
									</div>
								</div>
								<div class="thankyou-cupon-wrapper-dashed">
									<svg width="366" height="178" viewBox="0 0 366 178" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect x="365.273" y="0.5" width="176.5" height="363.928" rx="38.5" transform="rotate(90 365.273 0.5)" stroke="url(#paint0_linear_924_9661)" stroke-dasharray="6 6" />
										<defs>
											<linearGradient id="paint0_linear_924_9661" x1="365.773" y1="182.464" x2="543.273" y2="182.464" gradientUnits="userSpaceOnUse">
												<stop offset="0.27" stop-color="white" />
												<stop offset="1" stop-color="#FFCB05" stop-opacity="0.4" />
											</linearGradient>
										</defs>
									</svg>
								</div>
							</div>
						</div>
				<?php
					}
				}
				?>

			<?php endif; ?>

			<?php
			// do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id());
			?>
			<?php do_action('woocommerce_thankyou', $order->get_id()); ?>

		<?php else : ?>

			<?php wc_get_template('checkout/order-received.php', array('order' => false)); ?>

		<?php endif; ?>

	</div>
</div>