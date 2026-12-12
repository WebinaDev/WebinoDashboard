<?php

/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.5.0
 */

defined('ABSPATH') || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if (!function_exists('wc_get_gallery_image_html')) {
	return;
}

global $product;

?>
<div class="product-main-content__icons">
	<?php
	$single_product_display_rating_activity = ishop_theme_util::get_theme_option('single_product_display_rating_activity');
	if ($single_product_display_rating_activity) {
		$average_rating = wc_format_decimal($product->get_average_rating(), 1);
	?>
		<span class="product-main-content__point-icon">
			<span class="product-main-content__point-icon-svg"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
					<path d="M10.7184 1.69666L12.1875 4.65465C12.3855 5.06373 12.9169 5.45183 13.3649 5.53575L16.0219 5.9763C17.7202 6.25951 18.1162 7.49725 16.8971 8.73499L14.8236 10.8224C14.4798 11.1685 14.2818 11.8503 14.3964 12.3433L14.9903 14.9237C15.4592 16.9586 14.3756 17.7558 12.5939 16.6859L10.1036 15.1964C9.65558 14.9237 8.90538 14.9237 8.45734 15.1964L5.96709 16.6859C4.18536 17.7453 3.10174 16.9586 3.57061 14.9237L4.16452 12.3433C4.2583 11.8398 4.06033 11.158 3.71649 10.8119L1.64301 8.7245C0.423936 7.49725 0.819875 6.25951 2.51825 5.96581L5.17521 5.52526C5.62325 5.45183 6.15464 5.05324 6.35261 4.64416L7.82175 1.68617C8.62405 0.0917974 9.91607 0.0917976 10.7184 1.69666Z" fill="#DB9521" />
				</svg></span>
			<span class="product-main-content__point-text"><?= $average_rating ?></span>
		</span>
	<?php
	}
	?>

	<span class="product-main-content__like-icons">
		<?php
		if (is_user_logged_in()) {
		?>
			<span class="svg-container favoriteBtn <?= isProductFavorite(get_the_ID()) ? 'active' : '' ?>" data-id="<?= get_the_ID() ?>">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M10.5422 17.3834C10.2582 17.4837 9.79039 17.4837 9.50637 17.3834C7.08389 16.5565 1.6709 13.1065 1.6709 7.25914C1.6709 4.67795 3.75089 2.5896 6.31538 2.5896C7.8357 2.5896 9.18059 3.3247 10.0243 4.46076C10.868 3.3247 12.2212 2.5896 13.7332 2.5896C16.2977 2.5896 18.3777 4.67795 18.3777 7.25914C18.3777 13.1065 12.9647 16.5565 10.5422 17.3834Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="tooltip-text"><?= isProductFavorite(get_the_ID()) ? 'حذف از علاقه مندی ها' : 'افزودن به علاقه مندی ها' ?></span>
			</span>
		<?php
		} else {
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
			<a href="<?= $login_url ?>" class="svg-container">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M10.5422 17.3834C10.2582 17.4837 9.79039 17.4837 9.50637 17.3834C7.08389 16.5565 1.6709 13.1065 1.6709 7.25914C1.6709 4.67795 3.75089 2.5896 6.31538 2.5896C7.8357 2.5896 9.18059 3.3247 10.0243 4.46076C10.868 3.3247 12.2212 2.5896 13.7332 2.5896C16.2977 2.5896 18.3777 4.67795 18.3777 7.25914C18.3777 13.1065 12.9647 16.5565 10.5422 17.3834Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="tooltip-text">جهت افزودن به علاقمندی وارد شوید</span>
			</a>
		<?php
		}
		?>

		<?php if (ishop_theme_util::get_bool_option('single_product_share_activity', true)) { ?>
		<span class="svg-container" data-remodal-target="product-share">
			<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
				<path d="M14.1675 5.20215C15.8382 6.36327 16.9909 8.20937 17.2248 10.3395" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M2.91553 10.3812C3.13272 8.25947 4.26878 6.41337 5.92275 5.2439" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M6.84131 17.54C7.8103 18.0329 8.91295 18.3086 10.0741 18.3086C11.1934 18.3086 12.2459 18.0579 13.1899 17.5985" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M10.0742 6.48017C11.3567 6.48017 12.3964 5.44047 12.3964 4.15793C12.3964 2.8754 11.3567 1.83569 10.0742 1.83569C8.79166 1.83569 7.75195 2.8754 7.75195 4.15793C7.75195 5.44047 8.79166 6.48017 10.0742 6.48017Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M4.03464 16.6881C5.31718 16.6881 6.35688 15.6484 6.35688 14.3658C6.35688 13.0833 5.31718 12.0436 4.03464 12.0436C2.7521 12.0436 1.7124 13.0833 1.7124 14.3658C1.7124 15.6484 2.7521 16.6881 4.03464 16.6881Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				<path d="M16.0136 16.6881C17.2962 16.6881 18.3359 15.6484 18.3359 14.3658C18.3359 13.0833 17.2962 12.0436 16.0136 12.0436C14.7311 12.0436 13.6914 13.0833 13.6914 14.3658C13.6914 15.6484 14.7311 16.6881 16.0136 16.6881Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			</svg>
			<span class="tooltip-text">اشتراک گذاری محصول</span>
		</span>
		<div class="remodal product-share-wrapper" data-remodal-id="product-share">
			<button data-remodal-action="close" class="remodal-close"></button>
			<div class="single__modal_share">
				<div class="single__modal_share--title">اشتراک گذاری</div>
				<div class="single__modal_share--detail">
					<div class="single__modal_share--detail-text">این کالا را با دوستان خود به اشتراک بگذارید!</div>
					<div class="single__modal_share--detail-name">
						<?php the_post_thumbnail('thumbnail') ?>
						<p><?php the_title() ?></p>
					</div>
				</div>
				<div class="single__modal_share--social">
					<a href="https://t.me/share/url?url=<?= urlencode(get_the_permalink()) ?>&text=<?= urlencode(get_the_title()) ?>" class="single__modal_share--social-item">
						<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
							<path d="M7.22375 6.31724L14.6525 3.84099C17.9862 2.72974 19.7975 4.54974 18.695 7.88349L16.2188 15.3122C14.5563 20.3085 11.8262 20.3085 10.1637 15.3122L9.42875 13.1072L7.22375 12.3722C2.2275 10.7097 2.2275 7.98849 7.22375 6.31724Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M9.59766 12.7311L12.7302 9.58984" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						تلگرام
					</a>
					<div class="single__modal_share--social-item-sep"></div>
					<a href="https://wa.me/?text=<?= urlencode(get_permalink()) ?>" class="single__modal_share--social-item">
						<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
							<path d="M6.5375 18.9371C7.85 19.7246 9.425 20.1621 11 20.1621C15.8125 20.1621 19.75 16.2246 19.75 11.4121C19.75 6.59961 15.8125 2.66211 11 2.66211C6.1875 2.66211 2.25 6.59961 2.25 11.4121C2.25 12.9871 2.6875 14.4746 3.3875 15.7871L2.69044 18.4681C2.49572 19.217 3.18892 19.8938 3.93299 19.6813L6.5375 18.9371Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M14.9375 13.9045C14.9375 14.0463 14.906 14.192 14.8389 14.3337C14.7719 14.4755 14.6851 14.6094 14.5708 14.7354C14.3775 14.948 14.1646 15.1015 13.924 15.2C13.6874 15.2984 13.4311 15.3496 13.1551 15.3496C12.7528 15.3496 12.323 15.2551 11.8695 15.0622C11.416 14.8692 10.9625 14.6094 10.513 14.2825C10.0595 13.9518 9.62966 13.5856 9.21955 13.18C8.81338 12.7705 8.44664 12.3414 8.11934 11.8925C7.79598 11.4436 7.53571 10.9947 7.34643 10.5498C7.15714 10.1009 7.0625 9.67173 7.0625 9.26223C7.0625 8.99448 7.10982 8.73855 7.20446 8.5023C7.2991 8.26211 7.44895 8.04161 7.65796 7.84473C7.91033 7.59667 8.18637 7.47461 8.47819 7.47461C8.5886 7.47461 8.69902 7.49823 8.7976 7.54548C8.90013 7.59273 8.99083 7.66361 9.06181 7.76598L9.97668 9.05355C10.0477 9.15198 10.0989 9.24255 10.1344 9.32917C10.1699 9.41186 10.1896 9.49455 10.1896 9.56936C10.1896 9.66386 10.162 9.75836 10.1068 9.84892C10.0556 9.93948 9.98063 10.034 9.88599 10.1285L9.58629 10.4395C9.54291 10.4829 9.52319 10.534 9.52319 10.597C9.52319 10.6285 9.52713 10.6561 9.53502 10.6876C9.54685 10.7191 9.55868 10.7427 9.56657 10.7664C9.63755 10.8963 9.7598 11.0656 9.93331 11.2704C10.1108 11.4751 10.3 11.6838 10.5051 11.8925C10.718 12.1012 10.9231 12.2941 11.1321 12.4713C11.3372 12.6445 11.5067 12.7627 11.6408 12.8335C11.6605 12.8414 11.6842 12.8532 11.7118 12.865C11.7433 12.8769 11.7749 12.8808 11.8104 12.8808C11.8774 12.8808 11.9287 12.8572 11.9721 12.8139L12.2718 12.5185C12.3703 12.4201 12.465 12.3453 12.5557 12.298C12.6464 12.2429 12.7371 12.2154 12.8357 12.2154C12.9106 12.2154 12.9895 12.2311 13.0762 12.2665C13.163 12.302 13.2537 12.3532 13.3522 12.4201L14.6575 13.3454C14.76 13.4163 14.831 13.499 14.8744 13.5974C14.9138 13.6959 14.9375 13.7943 14.9375 13.9045Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" />
						</svg>
						واتساپ
					</a>
					<div class="single__modal_share--social-item-sep"></div>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(get_permalink()) ?>" class="single__modal_share--social-item">
						<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
							<path d="M12.3125 9.04961V11.5871H14.5875C14.7625 11.5871 14.85 11.7621 14.85 11.9371L14.5 13.5996C14.5 13.6871 14.325 13.7746 14.2375 13.7746H12.3125V20.1621H9.6875V13.8621H8.2C8.025 13.8621 7.9375 13.7746 7.9375 13.5996V11.9371C7.9375 11.7621 8.025 11.6746 8.2 11.6746H9.6875V8.78711C9.6875 7.29961 10.825 6.16211 12.3125 6.16211H14.675C14.85 6.16211 14.9375 6.24961 14.9375 6.42461V8.52461C14.9375 8.69961 14.85 8.78711 14.675 8.78711H12.575C12.4 8.78711 12.3125 8.87461 12.3125 9.04961Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" />
							<path d="M13.1875 20.1621H7.9375C3.5625 20.1621 1.8125 18.4121 1.8125 14.0371V8.78711C1.8125 4.41211 3.5625 2.66211 7.9375 2.66211H13.1875C17.5625 2.66211 19.3125 4.41211 19.3125 8.78711V14.0371C19.3125 18.4121 17.5625 20.1621 13.1875 20.1621Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						فیسبوک
					</a>
					<div class="single__modal_share--social-item-sep"></div>
					<a href="https://eitaa.com/share/url?url=<?= rawurlencode(get_permalink()) ?>&amp;text=<?= rawurlencode(get_the_title()) ?>" class="single__modal_share--social-item" target="_blank" rel="noopener noreferrer">
						<i class="icon-eita" aria-hidden="true"></i>
						ایتا
					</a>
					<div class="single__modal_share--social-item-sep"></div>
					<a href="https://ble.ir/share/url?url=<?= rawurlencode(get_permalink()) ?>&amp;text=<?= rawurlencode(get_the_title()) ?>" class="single__modal_share--social-item" target="_blank" rel="noopener noreferrer">
						<i class="icon-bale" aria-hidden="true"></i>
						بله
					</a>
				</div>
				<div class="single__modal_share--copy">
					<button type="button" value="<?= wp_get_shortlink(get_the_ID()) ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
							<path d="M16.543 13.0309V17.2309C16.543 20.7309 15.143 22.1309 11.643 22.1309H7.44297C3.94297 22.1309 2.54297 20.7309 2.54297 17.2309V13.0309C2.54297 9.53086 3.94297 8.13086 7.44297 8.13086H11.643C15.143 8.13086 16.543 9.53086 16.543 13.0309Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M22.543 7.03086V11.2309C22.543 14.7309 21.143 16.1309 17.643 16.1309H16.543V13.0309C16.543 9.53086 15.143 8.13086 11.643 8.13086H8.54297V7.03086C8.54297 3.53086 9.94297 2.13086 13.443 2.13086H17.643C21.143 2.13086 22.543 3.53086 22.543 7.03086Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
						<span>کپی کردن لینک</span>
					</button>
				</div>
			</div>
		</div>
		<?php } ?>
		<?php
		if (!$product->is_on_sale()) {
			$sale_notif_user_id = get_current_user_id();
			$sale_notif_registered = ($sale_notif_user_id && function_exists('ishop_user_has_sale_notification'))
				? ishop_user_has_sale_notification(get_the_ID(), $sale_notif_user_id)
				: false;
		?>
			<span class="svg-container" data-remodal-target="product-sale-notif">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M10.0239 5.47583V8.25751" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" />
					<path d="M10.0408 1.76685C6.96676 1.76685 4.47746 4.25615 4.47746 7.3302V9.08441C4.47746 9.65244 4.24356 10.5045 3.95119 10.989L2.89031 12.7599C2.23875 13.8542 2.68983 15.0738 3.89272 15.4747C7.88564 16.8029 12.2043 16.8029 16.1973 15.4747C17.325 15.0988 17.8095 13.779 17.1997 12.7599L16.1388 10.989C15.8464 10.5045 15.6125 9.64409 15.6125 9.08441V7.3302C15.6042 4.27286 13.0981 1.76685 10.0408 1.76685Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" />
					<path d="M12.8055 15.8173C12.8055 17.3459 11.5525 18.5989 10.0239 18.5989C9.26371 18.5989 8.56202 18.2815 8.06082 17.7803C7.55962 17.2791 7.24219 16.5774 7.24219 15.8173" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" />
				</svg>
				<span class="tooltip-text">اطلاعیه تخفیف</span>
			</span>
			<div class="remodal product-sale-notif-wrapper" data-remodal-id="product-sale-notif">
				<button data-remodal-action="close" class="remodal-close"></button>
				<div class="single__modal_sale-notif">
					<?php
					if (!is_user_logged_in()) {
					?>
						<div class="product-main-content__non-existent" data-product-id="<?php echo get_the_ID(); ?>">
							<span class="product-main-content__non-existent-content">
								<span class="product-main-content__non-existent-content-text">این کالا فعلا بدون تخفیف است اما می‌توانیم به محض تخفیف دار شدن، به شما خبر دهیم.</span>
								<span class="product-main-content__non-existent-content-svg"><svg xmlns="http://www.w3.org/2000/svg" width="59" height="59" viewBox="0 0 59 59" fill="none">
										<path d="M20.896 35.0312C20.896 39.7513 24.7802 43.6354 29.5002 43.6354C34.2202 43.6354 38.1043 39.7513 38.1043 35.0312" stroke="<?php echo ishop_global_first_color ?>" stroke-width="4.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M21.6577 4.91666L12.7585 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M37.342 4.91666L46.2412 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M4.9165 19.2979C4.9165 14.75 7.35025 14.3812 10.374 14.3812H48.6257C51.6494 14.3812 54.0832 14.75 54.0832 19.2979C54.0832 24.5833 51.6494 24.2146 48.6257 24.2146H10.374C7.35025 24.2146 4.9165 24.5833 4.9165 19.2979Z" stroke="#E6EAF0" stroke-width="3.5" />
										<path d="M8.604 24.5833L12.0703 45.8233C12.8569 50.5925 14.7498 54.0833 21.7807 54.0833H36.6044C44.2498 54.0833 45.3807 50.74 46.2657 46.1183L50.3957 24.5833" stroke="#E6EAF0" stroke-width="3.5" stroke-linecap="round" />
									</svg></span>
							</span>
							<span class="product-main-content__non-existent-notification">
								<span class="product-main-content__non-existent-notification-text" style="filter: blur(2px);">اگر این کالا تخفیف خورد، چگونه به شما اطلاع دهیم؟</span>
								<span class="product-main-content__non-existent-notification-method" style="filter: blur(2px);">
									<span class="product-main-content__non-existent-notification-method-ishop">
										<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="sale_notif_email" id="sale_notif_email">
										<label for="sale_notif_email" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
										<span class="product-main-content__non-existent-notification-method-email-content">
											<span class="product-main-content__non-existent-notification-method-email-content-text">ارسال ایمیل به</span>
											<span class="product-main-content__non-existent-notification-method-email-content-email">ایمیل شما</span>
										</span>
									</span>
									<span class="product-main-content__non-existent-notification-method-ishop">
										<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="sale_notif_sms" id="sale_notif_sms">
										<label for="sale_notif_sms" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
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
								<a href="<?= $login_url ?>"><span class="product-main-content__non-existent-notification-send">وارد حساب کاربری شوید</span></a>
							</span>
						</div>
					<?php
					} else {
						$sale_billing_phone = get_user_meta($sale_notif_user_id, 'billing_phone', true);
						$sale_billing_email = get_user_meta($sale_notif_user_id, 'billing_email', true);
						$sale_no_contact = (($sale_billing_email == false || $sale_billing_email == '') && ($sale_billing_phone == false || $sale_billing_phone == ''));
					?>
						<div class="product-main-content__non-existent" data-product-id="<?php echo get_the_ID(); ?>">
							<span class="product-main-content__non-existent-content">
								<span class="product-main-content__non-existent-content-text">این کالا فعلا بدون تخفیف است اما می‌توانیم به محض تخفیف دار شدن، به شما خبر دهیم.</span>
								<span class="product-main-content__non-existent-content-svg"><svg xmlns="http://www.w3.org/2000/svg" width="59" height="59" viewBox="0 0 59 59" fill="none">
										<path d="M20.896 35.0312C20.896 39.7513 24.7802 43.6354 29.5002 43.6354C34.2202 43.6354 38.1043 39.7513 38.1043 35.0312" stroke="<?php echo ishop_global_first_color ?>" stroke-width="4.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M21.6577 4.91666L12.7585 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M37.342 4.91666L46.2412 13.8404" stroke="#E6EAF0" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M4.9165 19.2979C4.9165 14.75 7.35025 14.3812 10.374 14.3812H48.6257C51.6494 14.3812 54.0832 14.75 54.0832 19.2979C54.0832 24.5833 51.6494 24.2146 48.6257 24.2146H10.374C7.35025 24.2146 4.9165 24.5833 4.9165 19.2979Z" stroke="#E6EAF0" stroke-width="3.5" />
										<path d="M8.604 24.5833L12.0703 45.8233C12.8569 50.5925 14.7498 54.0833 21.7807 54.0833H36.6044C44.2498 54.0833 45.3807 50.74 46.2657 46.1183L50.3957 24.5833" stroke="#E6EAF0" stroke-width="3.5" stroke-linecap="round" />
									</svg></span>
							</span>
							<span class="product-main-content__non-existent-notification">
								<?php if ($sale_notif_registered) { ?>
									<div class="stock-notification-success">درخواست اطلاع‌رسانی تخفیف این کالا قبلا ثبت شده است. به محض تخفیف خوردن، به شما خبر می‌دهیم.</div>
								<?php } else { ?>
									<span class="product-main-content__non-existent-notification-text">اگر این کالا تخفیف خورد، چگونه به شما اطلاع دهیم؟</span>
									<span class="product-main-content__non-existent-notification-method">
										<?php
										if ($sale_billing_email != '' && $sale_billing_email != false) {
										?>
											<span class="product-main-content__non-existent-notification-method-ishop">
												<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="sale_notif_email" id="sale_notif_email">
												<label for="sale_notif_email" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
												<input type="hidden" name="sale_notif_email_value" value="<?= esc_attr($sale_billing_email) ?>">
												<span class="product-main-content__non-existent-notification-method-email-content">
													<span class="product-main-content__non-existent-notification-method-email-content-text">ارسال ایمیل به</span>
													<span class="product-main-content__non-existent-notification-method-email-content-email"><?= esc_html($sale_billing_email) ?></span>
												</span>
											</span>
										<?php
										}

										if ($sale_billing_phone != '' && $sale_billing_phone != false) {
										?>
											<span class="product-main-content__non-existent-notification-method-ishop">
												<input class="product-main-content__non-existent-notification-method-ishop-field" type="checkbox" name="sale_notif_sms" id="sale_notif_sms">
												<label for="sale_notif_sms" class="product-main-content__non-existent-notification-method-ishop-checkbox"></label>
												<input type="hidden" name="sale_notif_sms_value" value="<?= esc_attr($sale_billing_phone) ?>">
												<span class="product-main-content__non-existent-notification-method-sms-content">
													<span class="product-main-content__non-existent-notification-method-sms-content-text">ارسال پیامک به</span>
													<span class="product-main-content__non-existent-notification-method-sms-content-sms"><?= esc_html($sale_billing_phone) ?></span>
												</span>
											</span>
										<?php
										}

										if ($sale_no_contact) {
										?>
											<span class="product-main-content__non-existent-notification-empty">لطفا اقدام به تکمیل اطلاعات صورتحساب در پنل کاربری نمایید</span>
										<?php
										}
										?>
									</span>
									<?php
									if ($sale_no_contact) {
										$my_account_page_url = get_permalink(wc_get_page_id('myaccount'));
									?>
										<a href="<?= $my_account_page_url . 'edit-address/billing/' ?>"><span class="product-main-content__non-existent-notification-send">تکمیل اطلاعات</span></a>
									<?php
									} else {
									?>
										<a class="submit-sale-notif"><span class="product-main-content__non-existent-notification-send">ثبت</span></a>
									<?php
									}
									?>
								<?php } ?>
							</span>
						</div>
					<?php
					}
					?>
				</div>
			</div>
		<?php
		}
		?>
		<?php
		if (ishop_theme_util::get_theme_option('single_product_price_chart_activity') == 1 && !$product->is_type('grouped')) {
		?>
			<span class="svg-container" data-remodal-target="product-price-chart">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M7.49288 18.5217H12.5049C16.6816 18.5217 18.3523 16.851 18.3523 12.6743V7.66231C18.3523 3.48562 16.6816 1.81494 12.5049 1.81494H7.49288C3.31618 1.81494 1.64551 3.48562 1.64551 7.66231V12.6743C1.64551 16.851 3.31618 18.5217 7.49288 18.5217Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M1.64551 10.7531L6.65754 10.7364C7.28404 10.7364 7.98573 11.2125 8.21962 11.7973L9.17191 14.2031C9.38909 14.746 9.73158 14.746 9.94877 14.2031L11.8617 9.34974C12.0455 8.88195 12.388 8.86524 12.6219 9.30797L13.4906 10.9536C13.7496 11.4464 14.4178 11.8474 14.9692 11.8474H18.3606" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="tooltip-text">نمودار قیمت</span>
			</span>
			<div class="remodal product-price-chart-wrapper" data-remodal-id="product-price-chart" data-product-id="<?= get_the_ID() ?>">
				<button data-remodal-action="close" class="remodal-close"></button>
				<div class="single__modal_price-chart">
					<div class="single__modal_price-chart--title">
						<?php the_post_thumbnail('thumbnail') ?>
						<div class="single__modal_price-chart--title-text">
							<span>نمودار قیمت</span>
							<p><?= get_the_title() ?></p>
						</div>
					</div>
					<?php if ($product->is_type('variable')): ?>
						<div class="single__modal_price-chart--chart-variable">
							<div class="single__modal_price-chart--chart-variable--select">
								<select class="modern-selectbox-chart" id="chart-variation-select">
									<option value="">انتخاب متغیر</option>
									<?php foreach ($product->get_children() as $variation_id): ?>
										<?php $variation = wc_get_product($variation_id); ?>
										<option value="<?= $variation_id; ?>"><?= $variation->get_formatted_name(); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					<?php endif; ?>
					<div class="single__modal_price-chart--chart">
						<div class="single__modal_price-chart--chart-loading"></div>
					</div>
					<div class="single__modal_price-chart--chart-legends" style="display: none;">
						<div class="single__modal_price-chart--chart-legends--item">
							<div style="background-color:#16A8B3; width: 20px; height: 6px; border-radius: 10px;"></div>
							<span>قیمت بدون تخفیف</span>
						</div>
						<div class="single__modal_price-chart--chart-legends--item">
							<div style="background-color:#f04055; width: 20px; height: 6px; border-radius: 10px;"></div>
							<span>قیمت تخفیف خورده</span>
						</div>
						<div class="single__modal_price-chart--chart-legends--item">
							<div style="background: repeating-linear-gradient(90deg,#f04055,#f04055 5px,transparent 5px,transparent 8px); width: 20px; height: 6px; border-radius: 10px;"></div>
							<span>بدون تخفیف</span>
						</div>
					</div>
				</div>
			</div>
		<?php
		}
		?>
		<?php
		if (ishop_theme_util::get_theme_option('product_compare_activity') == 1 && ishop_theme_util::get_theme_option('product_compare_page') != false && !$product->is_type('grouped')) {
		?>
			<a href="<?= get_permalink(ishop_theme_util::get_theme_option('product_compare_page')) . '?compare=' . get_the_ID() ?>" class="svg-container">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M18.0936 8.91329L17.275 12.405C16.5733 15.4206 15.1866 16.6402 12.5804 16.3896C12.1627 16.3562 11.7116 16.281 11.2271 16.164L9.82375 15.8299C6.34039 15.0029 5.26281 13.2821 6.08144 9.7904L6.90007 6.29033C7.06714 5.58029 7.26762 4.96214 7.51822 4.45258C8.49557 2.43107 10.1579 1.8881 12.9479 2.54801L14.3429 2.87379C17.843 3.69243 18.9122 5.42158 18.0936 8.91329Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M12.5804 16.3896C12.0625 16.7405 11.4109 17.0328 10.6174 17.2918L9.29753 17.7262C5.98123 18.7954 4.23537 17.9016 3.15779 14.5853L2.08855 11.2857C1.01932 7.96941 1.90478 6.2152 5.22107 5.14597L6.54091 4.71159C6.8834 4.603 7.20918 4.51111 7.51825 4.45264C7.26765 4.96219 7.06717 5.58034 6.9001 6.29038L6.08147 9.79045C5.26284 13.2822 6.34043 15.003 9.82379 15.8299L11.2272 16.1641C11.7117 16.281 12.1627 16.3562 12.5804 16.3896Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M10.5586 7.31781L14.61 8.34528" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M9.74023 10.5506L12.1627 11.1687" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="tooltip-text">مقایسه محصول</span>
			</a>
		<?php
		}
		?>
		<?php
		$video_url = get_post_meta(get_the_ID(), '_ishop_product_video_url', true);
		$cover_image_url = get_post_meta(get_the_ID(), '_ishop_product_video_cover_url', true);
		if ($video_url) {
		?>
			<span class="svg-container" data-remodal-target="product-video">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M7.51827 18.6179H12.5303C16.707 18.6179 18.3777 16.9472 18.3777 12.7705V7.7585C18.3777 3.58181 16.707 1.91113 12.5303 1.91113H7.51827C3.34158 1.91113 1.6709 3.58181 1.6709 7.7585V12.7705C1.6709 16.9472 3.34158 18.6179 7.51827 18.6179Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M7.60156 10.2646V9.02827C7.60156 7.43277 8.72927 6.78956 10.1076 7.58313L11.1768 8.20128L12.246 8.81943C13.6244 9.613 13.6244 10.9161 12.246 11.7097L11.1768 12.3279L10.1076 12.946C8.72927 13.7396 7.60156 13.088 7.60156 11.5009V10.2646Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="tooltip-text">ویدئو محصول</span>
			</span>
			<div class="remodal product-video-wrapper" data-remodal-id="product-video">
				<button data-remodal-action="close" class="remodal-close"></button>
				<div class="single__modal_video">
					<div class="single__modal_video--title">ویدئو معرفی محصول</div>

					<div class="single__modal_video--container">
						<video id="product-video-player" playsinline controls <?= $cover_image_url ? 'data-poster="' . $cover_image_url . '"' : '' ?>>
							<source src="<?= $video_url ?>" type="video/mp4" />
						</video>
					</div>

				</div>
			</div>

			<script>
				jQuery(function($) {
					if (typeof window.Plyr !== 'function') {
						return;
					}

					const player = new Plyr('#product-video-player', {
						controls: ['play-large', 'volume', 'progress', 'current-time', 'mute', 'captions', 'pip', 'airplay', 'fullscreen'],
						iconUrl: <?= wp_json_encode(theme_assets . '/vendor/plyr-3.7.8/plyr.svg') ?>,
					})

					$(document).on('closing', '.product-video-wrapper', function(e) {
						player.pause();
						player.currentTime = 0;
					});
				});
			</script>
		<?php
		}
		?>
		<?php
		$title = get_post_meta(get_the_ID(), '_product_catalog_title', true);
		$url = get_post_meta(get_the_ID(), '_product_catalog_url', true);
		$default_title = 'کاتالوگ محصول';

		if ($url) {
			$display_title = !empty($title) ? $title : $default_title;
		?>
			<a href="<?= esc_url($url) ?>" class="svg-container">
				<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
					<path d="M9.89743 14.4725L6.63368 11.2175C6.49529 11.0796 6.4175 10.8923 6.4175 10.6969C6.4175 10.5015 6.49529 10.3142 6.63368 10.1763C6.92473 9.89735 7.38387 9.89735 7.67493 10.1763L9.67868 12.1888V3.36C9.67868 2.95407 10.0077 2.625 10.4137 2.625C10.8196 2.625 11.1487 2.95407 11.1487 3.36V12.1888L13.1524 10.1763C13.4435 9.89735 13.9026 9.89735 14.1937 10.1763C14.3321 10.3142 14.4099 10.5015 14.4099 10.6969C14.4099 10.8923 14.3321 11.0796 14.1937 11.2175L10.9299 14.4725C10.7952 14.6133 10.6085 14.6924 10.4137 14.6912C10.2184 14.6945 10.0309 14.6151 9.89743 14.4725Z" fill="#021959" />
					<path d="M14.9812 7.3675H16.0399C18.2416 7.41534 19.9903 9.23437 19.9512 11.4363V14.77C19.9903 16.9719 18.2416 18.7909 16.0399 18.8388L4.78743 18.7688C2.58572 18.7209 0.837112 16.9019 0.876183 14.7V11.3663C0.850363 10.3041 1.24827 9.27543 1.98208 8.50715C2.71588 7.73886 3.72526 7.29418 4.78743 7.27125H5.84618C6.25211 7.27125 6.58118 7.60032 6.58118 8.00625C6.58118 8.41218 6.25211 8.74125 5.84618 8.74125H4.78743C4.11426 8.7617 3.47727 9.05076 3.01862 9.54394C2.55997 10.0371 2.31781 10.6934 2.34618 11.3663V14.6738C2.31781 15.3466 2.55997 16.0029 3.01862 16.4961C3.47727 16.9892 4.11426 17.2783 4.78743 17.2988L16.0399 17.4213C16.7131 17.4008 17.3501 17.1117 17.8087 16.6186C18.2674 16.1254 18.5096 15.4691 18.4812 14.7963V11.4625C18.5096 10.7896 18.2674 10.1334 17.8087 9.64019C17.3501 9.14701 16.7131 8.85795 16.0399 8.8375H14.9812C14.5753 8.8375 14.2462 8.50843 14.2462 8.1025C14.2462 7.69657 14.5753 7.3675 14.9812 7.3675Z" fill="#021959" />
				</svg>
				<span class="tooltip-text"><?= esc_html($display_title) ?></span>
			</a>
		<?php
		}
		?>
	</span>
</div>

<div class="product-main-content__pictures">
	<?php
	$columns           = apply_filters('woocommerce_product_thumbnails_columns', 4);
	$post_thumbnail_id = $product->get_image_id();
	$thumbnail_layout  = ishop_theme_util::get_theme_option('single_product_gallery_thumbnails_layout');
	$thumbnail_layout  = 'carousel' === $thumbnail_layout ? 'carousel' : 'grid';
	$wrapper_classes   = apply_filters(
		'woocommerce_single_product_image_gallery_classes',
		array(
			'woocommerce-product-gallery',
			'woocommerce-product-gallery--' . ($post_thumbnail_id ? 'with-images' : 'without-images'),
			'woocommerce-product-gallery--columns-' . absint($columns),
			'images',
		)
	);

	if ('carousel' === $thumbnail_layout) {
		$wrapper_classes[] = 'ishop-product-gallery--thumbs-carousel';
	}
	?>
	<div class="<?php echo esc_attr(implode(' ', array_map('sanitize_html_class', $wrapper_classes))); ?>" data-columns="<?php echo esc_attr($columns); ?>" data-ishop-thumbnail-layout="<?php echo esc_attr($thumbnail_layout); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">
		<div class="woocommerce-product-gallery__wrapper">
			<?php
			if ($post_thumbnail_id) {
				$html = wc_get_gallery_image_html($post_thumbnail_id, true);
			} else {
				$wrapper_classname = $product->is_type('variable') && ! empty($product->get_available_variations('image')) ?
					'woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder' :
					'woocommerce-product-gallery__image--placeholder';
				$html              = sprintf('<div class="%s">', esc_attr($wrapper_classname));
				$html             .= sprintf('<img src="%s" alt="%s" class="wp-post-image" />', esc_url(wc_placeholder_img_src('woocommerce_single')), esc_html__('Awaiting product image', 'woocommerce'));
				$html             .= '</div>';
			}

			echo apply_filters('woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

			do_action('woocommerce_product_thumbnails');
			?>
		</div>
	</div>

	<span class="product-main-content__pictures-text">
		<?php
		if (ishop_theme_util::get_theme_option('betterprice_system_activity') == 1) {
		?>
			<span class="product-main-content__best-price">
				<span class="product-main-content__best-price-text" data-remodal-target="product-better-price">قیمت بهتری سراغ دارید ، اعلام کنید</span>
				<span class="product-main-content__best-price-svg">
					<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
						<path d="M9.11254 16.7068H12.9095C15.1877 16.7068 16.7065 15.188 16.7065 12.9098V9.11279C16.7065 7.06241 15.4155 5.54362 13.5171 5.3158C13.3652 5.3158 13.1373 5.3158 12.9095 5.3158H5.31555C5.08773 5.3158 4.93584 5.31578 4.70803 5.39172C2.73359 5.61954 1.51855 7.06241 1.51855 9.11279C1.51855 9.34061 1.51855 9.64437 1.51855 9.87219" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M13.5175 5.3158C13.3656 5.3158 13.1378 5.3158 12.91 5.3158H5.31602C5.0882 5.3158 4.93632 5.31578 4.7085 5.39172C4.78444 5.1639 4.93632 5.01203 5.16414 4.78421L7.59421 2.2782C8.65737 1.21505 10.328 1.21505 11.3912 2.2782L12.7581 3.64511C13.2138 4.10075 13.4416 4.70828 13.5175 5.3158Z" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M16.7067 9.49249H14.4285C13.5931 9.49249 12.9097 10.176 12.9097 11.0113C12.9097 11.8466 13.5931 12.5301 14.4285 12.5301H16.7067" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M4.40566 16.2512C5.7498 16.2512 6.83574 15.1652 6.83574 13.8211C6.83574 12.4769 5.7498 11.391 4.40566 11.391C3.06153 11.391 1.97559 12.4769 1.97559 13.8211C1.97559 15.1652 3.06153 16.2512 4.40566 16.2512Z" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M1.51855 16.7068L2.27795 15.9474" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</span>
			</span>
			<div class="remodal product-better-price-wrapper" data-remodal-id="product-better-price">
				<button data-remodal-action="close" class="remodal-close"></button>
				<div class="single__modal_better-price">
					<div class="single__modal_better-price--title">
						گزارش قیمت پایین تر
					</div>
					<form class="single__modal_better-price--form" id="bp_form">
						<label for="">لینک یا آدرس فروشگاه</label>
						<input type="text" id="better-price-link">
						<label for="">قیمت محصول</label>
						<input type="text" id="better-price-value">
						<input type="hidden" id="better-price-product_id" value="<?= get_the_ID() ?>">
						<button type="button" id="bp_submit">گزارش قیمت بهتر</button>
					</form>
				</div>
				<div class="single__modal_better-price--submitted" style="display: none;">
					<div class="single__modal_success--image">
						<img src="<?= theme_assets ?>/img/add_to_cart_animation.gif" alt="" width="70px" height="70px">
					</div>
					<div class="single__modal_success--title" style="margin-bottom: 0;">
						گزارش شما ثبت شد
					</div>
				</div>
			</div>
		<?php
		}

		if (ishop_theme_util::get_theme_option('illegalreport_system_activity') == 1) {
		?>
			<span class="product-main-content__legal">
				<span class="product-main-content__legal-text" data-remodal-target="product-illegal-report">گزارش مشخصات کالا یا موارد قانونی</span>
				<span class="product-main-content__legal-svg">
					<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
						<path d="M8.1655 1.86096C8.69721 1.4128 9.55554 1.4128 10.0721 1.86096L11.2722 2.88639C11.5001 3.07629 11.933 3.2358 12.2369 3.2358H13.5282C14.3333 3.2358 14.9942 3.89664 14.9942 4.7018V5.99309C14.9942 6.29692 15.1537 6.72229 15.3436 6.95016L16.369 8.15031C16.8172 8.68201 16.8172 9.54034 16.369 10.0569L15.3436 11.257C15.1537 11.4849 14.9942 11.9102 14.9942 12.2141V13.5054C14.9942 14.3105 14.3333 14.9714 13.5282 14.9714H12.2369C11.933 14.9714 11.5077 15.1309 11.2798 15.3208L10.0797 16.3462C9.54795 16.7944 8.68962 16.7944 8.1731 16.3462L6.97296 15.3208C6.74508 15.1309 6.31212 14.9714 6.01588 14.9714H4.68661C3.88146 14.9714 3.22062 14.3105 3.22062 13.5054V12.2065C3.22062 11.9102 3.0687 11.4773 2.87881 11.257L1.85337 10.0493C1.41281 9.52515 1.41281 8.67442 1.85337 8.15031L2.87881 6.94257C3.0687 6.71469 3.22062 6.28933 3.22062 5.99309V4.70939C3.22062 3.90424 3.88146 3.2434 4.68661 3.2434H6.00069C6.30453 3.2434 6.72989 3.08389 6.95777 2.89399L8.1655 1.86096Z" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M9.11523 6.17542V9.8442" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M9.11084 12.1533H9.11766" stroke="#A5AFD0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</span>
			</span>
			<div class="remodal product-illegal-report-wrapper" data-remodal-id="product-illegal-report">
				<button data-remodal-action="close" class="remodal-close"></button>
				<div class="single__modal_illegal-report">
					<div class="single__modal_illegal-report--title">
						گزارش مشخصات کالا یا موارد قانونی
					</div>
					<?php
					$illegal_report_reasons = [
						1 => 'نام کالا مشکل دارد',
						2 => 'تصویر کالا مشکل دارد',
						3 => 'مشخصات کالا مشکل دارد',
						4 => 'توضیحات کالا مشکل دارد',
						5 => 'کالا ناقض قوانین جمهوری اسلامی است',
						6 => 'کالا غیر اصل است',
					]
					?>
					<form class="single__modal_illegal-report--form" id="ir_form">
						<?php
						foreach ($illegal_report_reasons as $key => $value) {
						?>
							<input type="radio" name="illegal-report-reason" id="illegal-report-reason-<?= $key ?>" value="<?= $key ?>">
							<label for="illegal-report-reason-<?= $key ?>"><?= $value ?></label>
						<?php
						}
						?>
						<input type="hidden" id="illegal-report-product_id" value="<?= get_the_ID() ?>">
						<button type="button" id="ir_submit">گزارش مشکل در محصول</button>
					</form>
				</div>
				<div class="single__modal_illegal-report--submitted" style="display: none;">
					<div class="single__modal_success--image">
						<img src="<?= theme_assets ?>/img/add_to_cart_animation.gif" alt="" width="70px" height="70px">
					</div>
					<div class="single__modal_success--title" style="margin-bottom: 0;">
						گزارش شما ثبت شد
					</div>
				</div>
			</div>
		<?php
		}
		?>
	</span>
</div>
<?php
