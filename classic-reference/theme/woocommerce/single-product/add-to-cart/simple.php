<?php

/**
 * Simple product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/simple.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.2.0
 */

defined('ABSPATH') || exit;

global $product;

if ($product->is_purchasable()) {

	if ($product->is_in_stock()) { ?>

		<div class="product-main-content__buy">
			<?php
			$sale_end_date = $product->get_date_on_sale_to();
			$sale_end_timestamp = $sale_end_date ? $sale_end_date->getTimestamp() : null;
			$current_timestamp = current_time('timestamp');

			if ($sale_end_timestamp && $sale_end_timestamp > $current_timestamp) {
			?>
				<span class="product-main-content__buy-offer-timer" data-sale-end-time="<?= esc_attr($sale_end_timestamp * 1000); ?>">
					<div class="product-main-content__buy-offer-timer-text"><img src="<?= theme_assets ?>/img/offer-single.svg" alt></div>
					<span class="product-main-content__buy-offer-timer-number">00:00:00:00</span>
				</span>
			<?php
			}
			?>

			<span class="product-main-content__buy-content">
				<div class="product-main-content__buy-content-bgshadow">
				</div>
				<?php if (ishop_theme_util::get_theme_option('single_product_warranty_text') != '') { ?>
					<span class="product-main-content__buy-content-insurance-name">
						<span class="product-main-content__buy-content-insurance-name-text"><?= ishop_theme_util::get_theme_option('single_product_warranty_text') ?></span>
						<span class="product-main-content__buy-content-insurance-name-svg">
							<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
								<path d="M12.0976 2.90612C14.6778 5.48662 14.6323 9.6986 11.9676 12.2271C9.50426 14.5606 5.50711 14.5606 3.03732 12.2271C0.366044 9.6986 0.32054 5.48662 2.90732 2.90612C5.44211 0.364625 9.56277 0.364625 12.0976 2.90612Z" stroke="#3EB580" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M9.99825 10.134C8.62037 11.434 6.38457 11.434 5.01318 10.134" stroke="#3EB580" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</span>
					</span>
				<?php } ?>
				<?php
				$shipping_time = get_post_meta(get_the_ID(), '_ishop_shipping_time', true);
				if ($shipping_time != '') {
				?>
					<span class="product-main-content__buy-content-ready-to-send">
						<span class="product-main-content__buy-content-ready-to-send-content">
							<span class="product-main-content__buy-content-ready-to-send-content-text"><?= ($shipping_time == '0') ? 'آماده ارسال' : 'ارسال تا ' . $shipping_time . ' روز آینده' ?></span>
						</span>
						<span class="product-main-content__buy-content-ready-to-send-svg">
							<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
								<path d="M7.50009 8.75H8.12509C8.81259 8.75 9.37509 8.1875 9.37509 7.5V1.25H3.75009C2.81259 1.25 1.99385 1.76874 1.56885 2.53124" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M1.25 10.625C1.25 11.6625 2.0875 12.5 3.125 12.5H3.75C3.75 11.8125 4.3125 11.25 5 11.25C5.6875 11.25 6.25 11.8125 6.25 12.5H8.75C8.75 11.8125 9.3125 11.25 10 11.25C10.6875 11.25 11.25 11.8125 11.25 12.5H11.875C12.9125 12.5 13.75 11.6625 13.75 10.625V8.75H11.875C11.5312 8.75 11.25 8.46875 11.25 8.125V6.25C11.25 5.90625 11.5312 5.625 11.875 5.625H12.6812L11.6125 3.75626C11.3875 3.36876 10.975 3.125 10.525 3.125H9.375V7.5C9.375 8.1875 8.8125 8.75 8.125 8.75H7.5" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M5 13.75C5.69036 13.75 6.25 13.1904 6.25 12.5C6.25 11.8096 5.69036 11.25 5 11.25C4.30964 11.25 3.75 11.8096 3.75 12.5C3.75 13.1904 4.30964 13.75 5 13.75Z" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M10 13.75C10.6904 13.75 11.25 13.1904 11.25 12.5C11.25 11.8096 10.6904 11.25 10 11.25C9.30964 11.25 8.75 11.8096 8.75 12.5C8.75 13.1904 9.30964 13.75 10 13.75Z" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M13.75 7.5V8.75H11.875C11.5312 8.75 11.25 8.46875 11.25 8.125V6.25C11.25 5.90625 11.5312 5.625 11.875 5.625H12.6812L13.75 7.5Z" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M1.25 5H5" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M1.25 6.875H3.75" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M1.25 8.75H2.5" stroke="#3EB580" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</span>
					</span>
				<?php
				}

				if (ishop_theme_util::get_theme_option('single_product_marketing_activity') == 1) {
					$fake_status = ishop_theme_util::get_theme_option('single_product_marketing_fake_activity') ? true : false;
					$marketing_info = get_product_sales_or_views(get_the_ID(), 'week', $fake_status, (int)ishop_theme_util::get_theme_option('single_product_marketing_fake_level'));
					if ($marketing_info['type'] == 'view') {
						$marketing_message = $marketing_info['view_count'] . '+' . '  بازدید در یک هفته اخیر';
					} elseif ($marketing_info['type'] == 'sold') {
						$marketing_message = $marketing_info['sold_count'] . '+' . '  فروش در هفته اخیر';
					} else {
						$marketing_message = 'محصول محبوب از دیدگاه کاربران';
					}
				?>
					<span class="product-main-content__buy-content-sales-per-week">
						<span class="product-main-content__buy-content-sales-per-week-img"><img src="<?= theme_assets ?>/img/fire.png" alt></span>
						<span class="product-main-content__buy-content-sales-per-week-text"><?= $marketing_message ?></span>
					</span>
					<?php
				}

				if (ishop_theme_util::get_theme_option('ishop_club_activation') == 1) {
					$coins = ishop_calculate_product_coins($product);
					if ($coins > 0) {
					?>
						<span class="product-main-content__buy-content-get-point">
							<span class="product-main-content__buy-content-get-point-svg">
								<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
									<path d="M16.5 9C16.5 13.1425 13.1425 16.5 9 16.5C4.85748 16.5 1.5 13.1425 1.5 9C1.5 4.85748 4.85748 1.5 9 1.5C13.1425 1.5 16.5 4.85748 16.5 9Z" fill="#FFDF4E" />
									<path d="M6.30337 16.0007C5.74318 15.7848 5.21544 15.5036 4.72949 15.1664L15.1369 4.68695C15.4801 5.17447 15.7667 5.70474 15.9872 6.26821L6.30337 16.0007Z" fill="#FFF077" />
									<path d="M14.045 3.44998L3.47829 14.0757C3.08907 13.6525 2.74789 13.1844 2.46338 12.6801L12.6351 2.43799C13.1444 2.72068 13.6173 3.06094 14.045 3.44998Z" fill="#FFF077" />
									<path d="M13.2424 13.2426C10.8989 15.5862 7.10072 15.5862 4.75717 13.2426C2.41362 10.8991 2.41362 7.10091 4.75717 4.75736C7.10072 2.41381 10.8989 2.41381 13.2424 4.75736C15.586 7.10091 15.586 10.8991 13.2424 13.2426Z" fill="#FFCB05" />
									<path d="M4.75732 13.2427C7.10087 15.5862 10.8991 15.5862 13.2426 13.2427C15.5862 10.8991 15.5862 7.10094 13.2426 4.75739L4.75732 13.2427Z" fill="#FCA400" />
									<path d="M10.1915 10.1495L9.76396 10.5701C9.73592 10.5981 9.7219 10.6332 9.72891 10.6752L9.82704 11.264C9.84106 11.3622 9.74293 11.4323 9.65882 11.3902L9.12611 11.1098C9.09106 11.0888 9.049 11.0888 9.02097 11.1098L8.48826 11.3902C8.40414 11.4323 8.30601 11.3622 8.32003 11.264L8.41816 10.6752C8.42517 10.6402 8.41115 10.5981 8.38312 10.5701L7.95555 10.1495C7.88545 10.0794 7.92751 9.96727 8.01863 9.95325L8.61442 9.86914C8.64947 9.86213 8.68452 9.8411 8.70555 9.80605L8.9719 9.26634C9.01396 9.18222 9.14013 9.18222 9.18218 9.26634L9.44854 9.80605C9.46256 9.8411 9.4976 9.86213 9.53966 9.86914L10.1284 9.95325C10.2195 9.96727 10.2616 10.0865 10.1915 10.1495ZM12.7149 7.80839L12.07 7.16353C11.9649 7.05839 11.7896 7.0654 11.6915 7.17755C11.0536 7.91353 10.1074 8.36914 9.06302 8.36914C8.01863 8.36914 7.08639 7.91353 6.44854 7.19157C6.35041 7.07942 6.17517 7.07241 6.07003 7.17755L5.43218 7.8154C5.33405 7.91353 5.32704 8.06774 5.42517 8.17288C5.8948 8.68456 6.47657 9.09811 7.12143 9.37848V12.007C7.12143 12.3785 7.42284 12.6799 7.79433 12.6799H10.3527C10.7242 12.6799 11.0256 12.3785 11.0256 12.007V9.37848C11.6775 9.09811 12.2522 8.68456 12.7219 8.17288C12.82 8.06073 12.813 7.90652 12.7149 7.80839Z" fill="#FFF077" />
									<path d="M9.07706 7.17758C9.60977 7.17758 10.0374 6.75001 10.0374 6.2173C10.0374 5.68459 9.60977 5.25702 9.07706 5.25702C8.54435 5.25702 8.11678 5.6916 8.11678 6.2173C8.10977 6.75001 8.54435 7.17758 9.07706 7.17758Z" fill="#FFF077" />
								</svg>
							</span>
							<span class="product-main-content__buy-content-get-point-content">
								<span class="product-main-content__buy-content-get-point-content-number"><?= $coins ?></span>
								<span class="product-main-content__buy-content-get-point-content-score">امتیاز</span>
								<span class="product-main-content__buy-content-get-point-content-text">با خرید محصول دریافت میکنید</span>
							</span>
						</span>
				<?php
					}
				}
				?>

				<?php do_action('woocommerce_before_add_to_cart_form'); ?>

				<form class="cart" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>

					<?php do_action('woocommerce_before_add_to_cart_button'); ?>

					<?php echo wc_get_stock_html($product); ?>

					<div class="ishop-woocommerce-add-to-cart-action-wrapper">

						<?php
						do_action('woocommerce_before_add_to_cart_quantity');

						woocommerce_quantity_input(
							array(
								'min_value'   => apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product),
								'max_value'   => apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product),
								'input_value' => isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
							)
						);

						do_action('woocommerce_after_add_to_cart_quantity');
						?>

						<?php if (ishop_theme_util::get_theme_option('float_add_to_cart_activity') == 1) { ?>
							<span class="ishop-sticky-bar-price"><?php echo $product->get_price_html(); ?></span>
						<?php } ?>

						<button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" class="product-main-content__buy-content-sold-out-add-to-cart <?php echo (ishop_theme_util::get_theme_option('ajax_add_to_cart_activity') == 1) ? 'single_add_to_cart_button' : '' ?> button alt<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>">
							<?php if (ishop_theme_util::get_theme_option('float_add_to_cart_activity') == 1) { ?>
								<span class="ishop-add-to-cart-label-default"><?php echo esc_html($product->single_add_to_cart_text()); ?></span>
								<span class="ishop-add-to-cart-label-mobile">افزودن</span>
							<?php } else { ?>
								<?php echo esc_html($product->single_add_to_cart_text()); ?>
							<?php } ?>
						</button>

					</div>

					<?php do_action('woocommerce_after_add_to_cart_button'); ?>

				</form>
				<?php do_action('woocommerce_after_add_to_cart_form'); ?>


				<?php woocommerce_template_single_price() ?>

				<div class="remodal product-added-to-cart-notif-wrapper" data-remodal-id="product-added-to-cart-notif">
					<button data-remodal-action="close" class="remodal-close"></button>
					<div class="single__modal_add-to-cart">
						<div class="single__modal_add-to-cart--image">
							<img src="<?= theme_assets ?>/img/add_to_cart_animation.gif" alt="" width="70px" height="70px">
						</div>
						<div class="single__modal_add-to-cart--title">
							کالا به سبد خرید اضافه شد
						</div>
						<div class="single__modal_add-to-cart--items">
							<div class="single__modal_add-to-cart--item">
								<?php the_post_thumbnail('thumbnail') ?>
								<p><?php the_title() ?></p>
							</div>
						</div>
						<div class="single__modal_add-to-cart--actions">
							<a href="<?= wc_get_cart_url() ?>">برو به سبد خرید</a>
						</div>
					</div>
				</div>

			</span>
		</div>

	<?php
	} else {
	?>
		<div class="product-main-content__non-existent" data-product-id="<?php echo get_the_ID(); ?>">
			<?php
			$user_status = is_user_logged_in();
			?>
			<span class="product-main-content__non-existent-content">
				<span class="product-main-content__non-existent-content-text">این کالا فعلا موجود نیست اما می‌توانیم به محض موجود شدن، به شما خبر دهیم.</span>
				<span class="product-main-content__non-existent-content-svg">
					<svg xmlns="http://www.w3.org/2000/svg" width="59" height="59" viewBox="0 0 59 59" fill="none">
						<path d="M20.896 43.6354C20.896 38.9154 24.7802 35.0312 29.5002 35.0312C34.2202 35.0312 38.1043 38.9154 38.1043 43.6354" stroke="<?php echo ishop_global_first_color ?>" stroke-width="4.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M21.6577 4.91666L12.7585 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M37.342 4.91666L46.2412 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M4.9165 19.2979C4.9165 14.75 7.35025 14.3812 10.374 14.3812H48.6257C51.6494 14.3812 54.0832 14.75 54.0832 19.2979C54.0832 24.5833 51.6494 24.2146 48.6257 24.2146H10.374C7.35025 24.2146 4.9165 24.5833 4.9165 19.2979Z" stroke="#E6EAF0" stroke-width="3.5" />
						<path d="M8.604 24.5833L12.0703 45.8233C12.8569 50.5925 14.7498 54.0833 21.7807 54.0833H36.6044C44.2498 54.0833 45.3807 50.74 46.2657 46.1183L50.3957 24.5833" stroke="#E6EAF0" stroke-width="3.5" stroke-linecap="round" />
					</svg>
				</span>
			</span>
			<?php
			if (!$user_status) {
			?>
				<span class="product-main-content__non-existent-notification">
					<span class="product-main-content__non-existent-notification-text" style="filter: blur(2px);">اگر کالا موجود شد، چطور به شما اطلاع دهیم؟</span>
					<span class="product-main-content__non-existent-notification-method" style="filter: blur(2px);">
						<span class="product-main-content__non-existent-notification-method-ishop">
							<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="stock_notif_email" id="stock_notif_email">
							<label for="stock_notif_email" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
							<span class="product-main-content__non-existent-notification-method-email-content">
								<span class="product-main-content__non-existent-notification-method-email-content-text">ارسال ایمیل به</span>
								<span class="product-main-content__non-existent-notification-method-email-content-email">ایمیل شما</span>
							</span>
						</span>
						<span class="product-main-content__non-existent-notification-method-ishop">
							<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="stock_notif_sms" id="stock_notif_sms">
							<label for="stock_notif_sms" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
							<span class="product-main-content__non-existent-notification-method-sms-content">
								<span class="product-main-content__non-existent-notification-method-sms-content-text">ارسال پیامک به</span>
								<span class="product-main-content__non-existent-notification-method-sms-content-sms">تلفن همراه شما</span>
							</span>
						</span>
					</span>
					<?php
					if (ishop_theme_util::get_theme_option('login_custom_url_activation') == 1) {
						$login_url = ishop_theme_util::get_theme_option('login_custom_url');
						if ($login_url && $login_url != '') {
							$login_url = ishop_theme_util::get_theme_option('login_custom_url');
						} else {
							$login_url = site_url . 'my-account';
						}
					} else {
						$login_url = site_url . 'my-account';
					}
					?>
					<a href="<?= $login_url ?>"><span class="product-main-content__non-existent-notification-send">ابتدا وارد حساب کاربری شوید</span></a>
				</span>
				<?php
			} else {
				if (user_has_stock_notification(get_the_ID(), get_current_user_id())) {
				?>
					<div class="stock-notification-success">درخواست اطلاع‌رسانی شما ثبت شده است. به محض موجود شدن محصول، به شما اطلاع خواهیم داد</div>
				<?php
				} else {
					$billing_phone = get_user_meta(get_current_user_id(), 'billing_phone', true);
					$billing_email = get_user_meta(get_current_user_id(), 'billing_email', true);
				?>
					<span class="product-main-content__non-existent-notification">
						<?php if (function_exists('ishop_user_has_stock_notification') && ishop_user_has_stock_notification(get_the_ID(), get_current_user_id())) { ?>
							<div class="stock-notification-success">درخواست اطلاع‌رسانی موجودی این کالا قبلا ثبت شده است. به محض موجود شدن، به شما خبر می‌دهیم.</div>
						<?php } else { ?>
						<span class="product-main-content__non-existent-notification-text">اگر کالا موجود شد، چطور به شما اطلاع دهیم؟</span>
						<span class="product-main-content__non-existent-notification-method">
							<?php
							if ($billing_email != '' && $billing_email != false) {
							?>
								<span class="product-main-content__non-existent-notification-method-ishop">
									<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="stock_notif_email" id="stock_notif_email">
									<label for="stock_notif_email" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
									<input type="hidden" name="stock_notif_email_value" value="<?= $billing_email ?>">
									<span class="product-main-content__non-existent-notification-method-email-content">
										<span class="product-main-content__non-existent-notification-method-email-content-text">ارسال ایمیل به</span>
										<span class="product-main-content__non-existent-notification-method-email-content-email"><?= $billing_email ?></span>
									</span>
								</span>
							<?php
							}

							if ($billing_phone != '' && $billing_phone != false) {
							?>
								<span class="product-main-content__non-existent-notification-method-ishop">
									<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="stock_notif_sms" id="stock_notif_sms">
									<label for="stock_notif_sms" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
									<input type="hidden" name="stock_notif_sms_value" value="<?= $billing_phone ?>">
									<span class="product-main-content__non-existent-notification-method-sms-content">
										<span class="product-main-content__non-existent-notification-method-sms-content-text">ارسال پیامک به</span>
										<span class="product-main-content__non-existent-notification-method-sms-content-sms"><?= $billing_phone ?></span>
									</span>
								</span>
							<?php
							}

							if (($billing_email == false || $billing_email == '') && ($billing_phone == false || $billing_phone == '')) {
							?>
								<span class="product-main-content__non-existent-notification-empty">لطفا اقدام به تکمیل اطلاعات صورتحساب در پنل کاربری نمایید</span>
							<?php
							}
							?>
						</span>
						<?php
						if (($billing_email == false || $billing_email == '') && ($billing_phone == false || $billing_phone == '')) {
							$my_account_page_url = get_permalink(wc_get_page_id('myaccount'));
						?>
							<a href="<?= $my_account_page_url . 'edit-address/billing/' ?>"><span class="product-main-content__non-existent-notification-send">تکمیل اطلاعات</span></a>
						<?php
						} else {
						?>
							<a class="submit-stock-notif" data-product-id="<?= get_the_ID() ?>"><span class="product-main-content__non-existent-notification-send">ثبت</span></a>
						<?php
						}
						?>
						<?php } ?>
					</span>
			<?php
				}
			}
			?>

		</div>
	<?php
	}
} else {
	?>
	<div class="product-main-content__buy">
		<span class="product-main-content__buy-content">
			<div class="product-main-content__buy-content-bgshadow">
			</div>

			<?php woocommerce_template_single_price() ?>

		</span>
	</div>
<?php
}
?>
