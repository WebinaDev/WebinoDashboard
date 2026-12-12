<?php

/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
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

defined('ABSPATH') || exit;

/*
 * @hooked wc_empty_cart_message - 10
 */
do_action('woocommerce_cart_is_empty');

global $woocommerce;
$future_cart_enabled = ishop_future_cart_is_enabled();
$future_cart_items = $future_cart_enabled ? WC_Future_Cart::get_future_cart_items() : array();
?>
<div class="container">
    <div class="purchasing-process-wrapper">
        <div class="purchasing-process--goback">
            <a href="<?php echo (wc_get_page_id('shop') > 0) ? esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))) : esc_url(home_url()); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                    <path d="M15.2109 6.57422L21.2809 12.6442L15.2109 18.7142" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4.28125 12.6445H21.1112" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div>بازگشت‌به‌فروشگاه</div>
                <span>شما‌در‌سبد‌خرید‌هستید</span>
            </a>
        </div>
        <div class="purchasing-process--navigation">
            <div class="purchasing-process--navigation-item purchasing-process--navigation-item--current">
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
            <div class="purchasing-process--navigation-item">
                <div class="purchasing-process--navigation-item-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M9.00016 10.0726C10.2925 10.0726 11.3402 9.02492 11.3402 7.73258C11.3402 6.44023 10.2925 5.39258 9.00016 5.39258C7.70781 5.39258 6.66016 6.44023 6.66016 7.73258C6.66016 9.02492 7.70781 10.0726 9.00016 10.0726Z" stroke="#021959" stroke-width="1.5" />
                        <path d="M2.71332 6.3675C4.19082 -0.127498 13.8133 -0.119998 15.2833 6.375C16.1458 10.185 13.7758 13.41 11.6983 15.405C10.1908 16.86 7.80582 16.86 6.29082 15.405C4.22082 13.41 1.85082 10.1775 2.71332 6.3675Z" stroke="#021959" stroke-width="1.5" />
                    </svg>
                </div>
                <div class="purchasing-process--navigation-item-title">اطلاعات</div>
            </div>
            <div class="purchasing-process--navigation-item">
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
            <div class="purchasing-process--navigation-item">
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
        <div class="purchasing-process--free-shipping">
            <?php
            if (ishop_theme_util::get_theme_option('purchase_free_shipping_activity') == 1) {
            ?>
                <div>ارسال ‌رایگان‌ برای‌ سفارشات</div>
                <p>با‌حداقل‌خرید <span><?= ishop_theme_util::get_theme_option('purchase_free_shipping_price') ?></span> <?= ishop_theme_util::get_theme_option('purchase_free_shipping_symbol') ?></p>
                <div class="purchasing-process--free-shipping-bar">
                    <div class="purchasing-process--free-shipping-thumb"></div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <div class="purchasing-process--navigation purchasing-process--navigation--mobile">
        <div class="purchasing-process--navigation-item purchasing-process--navigation-item--current">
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
        <div class="purchasing-process--navigation-item">
            <div class="purchasing-process--navigation-item-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <path d="M9.00016 10.0726C10.2925 10.0726 11.3402 9.02492 11.3402 7.73258C11.3402 6.44023 10.2925 5.39258 9.00016 5.39258C7.70781 5.39258 6.66016 6.44023 6.66016 7.73258C6.66016 9.02492 7.70781 10.0726 9.00016 10.0726Z" stroke="#021959" stroke-width="1.5" />
                    <path d="M2.71332 6.3675C4.19082 -0.127498 13.8133 -0.119998 15.2833 6.375C16.1458 10.185 13.7758 13.41 11.6983 15.405C10.1908 16.86 7.80582 16.86 6.29082 15.405C4.22082 13.41 1.85082 10.1775 2.71332 6.3675Z" stroke="#021959" stroke-width="1.5" />
                </svg>
            </div>
            <div class="purchasing-process--navigation-item-title">اطلاعات</div>
        </div>
        <div class="purchasing-process--navigation-item">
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
        <div class="purchasing-process--navigation-item">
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
    <div class="cart-title-wrapper">
        <div class="cart-title-main">
            <div class="cart-title-count"><?= ($woocommerce->cart->cart_contents_count != 0) ? $woocommerce->cart->cart_contents_count : '0' ?></div>
            <div class="cart-title-text">سبد خرید</div>
        </div>
        <?php if ($future_cart_enabled) { ?>
            /
            <a href="<?= esc_url(get_future_cart_link()) ?>">سبدخرید‌آینده <span>(<?= (!empty($future_cart_items)) ? count($future_cart_items) : '0' ?>)</span></a>
        <?php } ?>
    </div>

    <?php
    // Offer box (and its timer) is dropped when disabled or its end date has passed — same end-of-day rule as the cart timer JS.
    $header_offers_date = trim(explode('+', (string) ishop_theme_util::get_theme_option('header_offers_date'))[0]);
    $header_offers_end = ($header_offers_date === '') ? false : (is_numeric($header_offers_date) ? (int) $header_offers_date + DAY_IN_SECONDS : strtotime($header_offers_date . ' 23:59:59'));
    $cart_offer_active = ishop_theme_util::get_theme_option('header_offers_activation') == 1;
    $show_cart_offer = $cart_offer_active && !($header_offers_end !== false && $header_offers_end <= time());
    $show_cart_sidebar = !is_user_logged_in() || $show_cart_offer;
    // The offer box is still rendered (hidden) while active, so theme.js can show it when the header timer has a later date.
    ?>
    <div class="purchase-wrapper<?= $show_cart_sidebar ? '' : ' purchase-wrapper--full' ?>">
        <div class="purchase-main">
            <div class="empty-cart-wrapper">
                <div class="empty-cart-image">
                    <svg xmlns="http://www.w3.org/2000/svg" width="103" height="119" viewBox="0 0 103 119" fill="none">
                        <path d="M97.9702 44.7979C100.25 25.3833 86.1854 7.86456 66.737 5.89416L47.9847 3.99428C29.5008 2.12159 12.7744 15.0171 9.88316 33.3692L6.91627 52.2016C3.77885 72.1165 18.0713 90.5576 38.1392 92.4876L57.6496 94.3641C76.6055 96.1872 93.5405 82.5202 95.7614 63.6068L97.9702 44.7979Z" fill="url(#paint0_linear_924_11902)" />
                        <path d="M97.9702 44.7979C100.25 25.3833 86.1854 7.86456 66.737 5.89416L47.9847 3.99428C29.5008 2.12159 12.7744 15.0171 9.88316 33.3692L6.91627 52.2016C3.77885 72.1165 18.0713 90.5576 38.1392 92.4876L57.6496 94.3641C76.6055 96.1872 93.5405 82.5202 95.7614 63.6068L97.9702 44.7979Z" fill="black" fill-opacity="0.14" />
                        <path d="M85.8393 43.0323C87.8146 23.9351 73.8195 6.89919 54.7022 5.12966L46.2548 4.34775C27.8862 2.64753 11.43 15.6978 8.90082 33.9707L6.28981 52.8344C3.60014 72.2664 17.6333 90.0277 37.1605 91.9061L46.2582 92.7813C65.1284 94.5965 81.9282 80.846 83.8786 61.9892L85.8393 43.0323Z" fill="url(#paint1_linear_924_11902)" stroke="url(#paint2_linear_924_11902)" />
                        <path d="M38.7273 35.7337C39.4293 31.6109 36.78 28.0303 32.9122 27.7648C28.8334 27.4973 24.9458 31.0167 24.2106 35.3686C23.5809 39.7214 26.0525 43.0709 29.9204 43.3365C34.1046 43.605 37.9756 40.2001 38.7273 35.7337Z" fill="white" />
                        <path d="M57.2308 44.6104C61.1816 44.3032 64.664 40.6653 65.0497 36.5395C65.452 32.2993 62.0647 28.7118 58.2028 29.1345C54.2355 29.5563 50.8585 33.1952 50.4727 37.3209C50.0539 41.6757 53.0692 44.9156 57.2308 44.6104Z" fill="white" />
                        <path d="M23.6565 60.0522C23.7425 59.3708 24.0667 58.7418 24.5718 58.2764L25.5837 57.3442C34.7062 48.9399 49.1976 50.7681 55.9469 61.1748L56.6955 62.3291C57.0692 62.9053 57.2271 63.5952 57.1411 64.2766C56.816 66.8536 53.5336 67.7456 51.9489 65.6876L49.7484 62.83C45.2815 57.0293 36.9445 55.9775 31.1769 60.4871L28.3356 62.7086C26.2893 64.3085 23.3314 62.6292 23.6565 60.0522Z" fill="white" />
                        <ellipse cx="51.4729" cy="115.713" rx="34.5003" ry="2.78692" fill="#EBEEF3" />
                        <defs>
                            <linearGradient id="paint0_linear_924_11902" x1="93.713" y1="6.46958" x2="36.4909" y2="104.881" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#F4243C" />
                                <stop offset="0.831735" stop-color="#E21931" />
                                <stop offset="1" stop-color="#D11127" />
                            </linearGradient>
                            <linearGradient id="paint1_linear_924_11902" x1="81.4371" y1="4.62664" x2="19.5435" y2="96.8192" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#F4243C" />
                                <stop offset="0.831735" stop-color="#EF2139" />
                                <stop offset="1" stop-color="#D11127" />
                            </linearGradient>
                            <linearGradient id="paint2_linear_924_11902" x1="81.8581" y1="-10.0131" x2="49.0902" y2="30.6026" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white" stop-opacity="0.4" />
                                <stop offset="1" stop-color="white" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="empty-cart-title">سبد خرید‌ شما‌ خالـیست</div>
                <p class="empty-cart-description">می‌توانید برای مشاهده محصولات بیشتر به صـفحات زیر بروید</p>
                <div class="empty-cart-links">
                    <a href="<?php echo (wc_get_page_id('shop') > 0) ? esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))) : esc_url(home_url()); ?>">
                        <span>مشاهده همه محصولات</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" viewBox="0 0 10 11" fill="none">
                            <path d="M6.25026 8.79922L3.53359 6.08255C3.21276 5.76172 3.21276 5.23672 3.53359 4.91589L6.25026 2.19922" stroke="<?php echo ishop_global_first_color ?>" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    <?php
                    if (ishop_theme_util::get_theme_option('header_offers_activation') == 1) {
                    ?>
                        <a href="<?= (ishop_theme_util::get_theme_option('header_offers_link') != "") ? ishop_theme_util::get_theme_option('header_offers_link') : "#"; ?>">
                            <span>محصولات شگفت‌انگیز</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" viewBox="0 0 10 11" fill="none">
                                <path d="M6.25026 8.79922L3.53359 6.08255C3.21276 5.76172 3.21276 5.23672 3.53359 4.91589L6.25026 2.19922" stroke="<?php echo ishop_global_first_color ?>" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php if (!is_user_logged_in() || $cart_offer_active) { ?>
        <div class="purchase-sidebar"<?= $show_cart_sidebar ? '' : ' style="display: none;"' ?>>
            <?php
            if (!is_user_logged_in()) {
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
                <div class="cart-side-login">
                    <a href="<?= $login_url ?>">
                        <div class="cart-side-login-title">
                            <svg width="25" height="27" viewBox="0 0 25 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.7442 10.0136V16.8536C21.7442 17.9736 21.1442 19.0136 20.1742 19.5836L14.2342 23.0136C13.2642 23.5736 12.0642 23.5736 11.0842 23.0136L5.14422 19.5836C4.17422 19.0236 3.57422 17.9836 3.57422 16.8536V10.0136C3.57422 8.89363 4.17422 7.85359 5.14422 7.28359L11.0842 3.85359C12.0542 3.29359 13.2542 3.29359 14.2342 3.85359L20.1742 7.28359C21.1442 7.85359 21.7442 8.88363 21.7442 10.0136Z" fill="#F03A50" stroke="#F03A50" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.6659 12.4334C13.9528 12.4334 14.9959 11.3902 14.9959 10.1034C14.9959 8.81657 13.9528 7.77344 12.6659 7.77344C11.3791 7.77344 10.3359 8.81657 10.3359 10.1034C10.3359 11.3902 11.3791 12.4334 12.6659 12.4334Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.6641 18.0939C16.6641 16.2939 14.8741 14.834 12.6641 14.834C10.4541 14.834 8.66406 16.2939 8.66406 18.0939" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>ورود‌به‌حساب‌کاربری</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none">
                            <path d="M8.12182 11.289L4.59016 7.75732C4.17307 7.34024 4.17307 6.65774 4.59016 6.24065L8.12182 2.70898" stroke="#F03A50" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    <p>جهـت ‌مشـاهده‌ محـصولاتی‌ که ‌پــیش‌تــر‌ به‌ سبــد‌ خریـــد‌ خـود‌ اضافه کرده‌اید وارد شوید.</p>
                </div>
            <?php
            }
            ?>
            <?php
            if ($cart_offer_active) {

            ?>
                <div class="cart-side-offer"<?= $show_cart_offer ? '' : ' style="display: none;"' ?>>
                    <div class="cart-side-offer-title">
                        <span><?= ishop_theme_util::get_theme_option('header_offers_text') ?></span>
                        <a href="<?= (ishop_theme_util::get_theme_option('header_offers_link') != "") ? ishop_theme_util::get_theme_option('header_offers_link') : "#"; ?>">
                            مشاهده‌محصولات
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
                                <path d="M5.91271 7.38938L3.73938 5.21604C3.48271 4.95938 3.48271 4.53938 3.73938 4.28271L5.91271 2.10938" stroke="<?php echo ishop_global_first_color ?>" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                    <div class="cart-side-offer-timer" data-date="<?= ishop_theme_util::get_theme_option('header_offers_date') ?>">
                        <span class="cart-side-offer-timer--second1">0</span>
                        <span class="cart-side-offer-timer--second0">0</span>
                        <span class="cart-side-offer-timer--seperator">:</span>
                        <span class="cart-side-offer-timer--minute1">0</span>
                        <span class="cart-side-offer-timer--minute0">0</span>
                        <span class="cart-side-offer-timer--seperator">:</span>
                        <span class="cart-side-offer-timer--hour1">0</span>
                        <span class="cart-side-offer-timer--hour0">0</span>
                        <span class="cart-side-offer-timer--seperator">:</span>
                        <span class="cart-side-offer-timer--day1">0</span>
                        <span class="cart-side-offer-timer--day0">0</span>
                    </div>
                </div>
            <?php
            }
            ?>

        </div>
        <?php } ?>
    </div>
</div>
