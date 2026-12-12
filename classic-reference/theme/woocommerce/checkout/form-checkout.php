<?php

/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if (! defined('ABSPATH')) {
    exit;
}
?>

<div class="container">
    <div class="purchasing-process-wrapper">
        <div class="purchasing-process--goback">
            <a href="<?php echo (wc_get_page_id('cart') > 0) ? esc_url(apply_filters('woocommerce_return_to_cart_redirect', wc_get_page_permalink('cart'))) : esc_url(home_url()); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                    <path d="M15.2109 6.57422L21.2809 12.6442L15.2109 18.7142" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4.28125 12.6445H21.1112" stroke="#F03A50" stroke-width="3.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div>بازگشت‌به‌سبدخرید</div>
                <span>شما‌در‌تسویه‌حساب‌هستید</span>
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
            <div class="purchasing-process--navigation-item purchasing-process--navigation-item--current">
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
        <div class="purchasing-process--navigation-item purchasing-process--navigation-item--current">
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

<?php

// If checkout registration is disabled and not logged in, the user cannot checkout.
if (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in()) {
    $login_url = ishop_get_auth_url(ishop_get_current_auth_redirect(wc_get_checkout_url()));
?>
    <div class="container">
        <div class="checkout-login-required-wapper">
            <p><?php echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce'))); ?> (در حال انتقال خودکار به صفحه ورود ...)</p>
            <a href="<?php echo esc_url($login_url); ?>">ورود و عضویت</a>

            <script>
                setTimeout(function() {
                    window.location.href = <?php echo wp_json_encode($login_url); ?>;
                }, 2000);
            </script>
        </div>
    </div>
<?php
    return;
}
?>

<div class="container">
    <div class="checkout-top-title">تکمیل‌سفارش</div>

    <div class="checkout-top-section">
        <?php do_action('woocommerce_before_checkout_form', $checkout); ?>
    </div>
</div>

<div class="container">
    <form name="checkout" method="post" class="checkout woocommerce-checkout checkout-main-wrapper" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__('Checkout', 'woocommerce'); ?>">

        <div class="purchase-wrapper">
            <div class="purchase-main">

                <?php if ($checkout->get_checkout_fields()) : ?>

                    <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                    <div class="checkout-main-form" id="customer_details">
                        <div class="checkout-main-form-fields <?= (ishop_theme_util::get_theme_option('checkout_map_activity') == 1) ? 'checkout-main-form-fields--has-map' : '' ?>">
                            <div class="checkout-main-form--billing">
                                <?php do_action('woocommerce_checkout_billing'); ?>
                            </div>

                            <div class="checkout-main-form--shipping">
                                <?php do_action('woocommerce_checkout_shipping'); ?>
                            </div>
                        </div>
                        <?php
                        if (ishop_theme_util::get_theme_option('checkout_map_activity') == 1) {
                            $checkout_map_services_search_enabled = (
                                ishop_theme_util::get_theme_option('checkout_map_type') === 'neshan'
                                && trim((string) ishop_theme_util::get_theme_option('checkout_map_services_api_key')) !== ''
                            );
                        ?>
                            <div class="checkout-main-form-map">
                                <div class="checkout-map--spacer"></div>
                                <div id="checkout-map">
                                    <div class="checkout-map-close">
                                        <button type="button" id="map-goto-close" style="display: none;">
                                            <svg width="32" height="31" viewBox="0 0 32 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.2734 19.5488L19.883 11.9393" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M19.883 19.549L12.2734 11.9395" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="checkout-map-controls">
                                        <button type="button" class="checkout-map-get-current-location" style="display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                <path d="M8.35938 12.6875C10.9482 12.6875 13.0469 10.5888 13.0469 8C13.0469 5.41117 10.9482 3.3125 8.35938 3.3125C5.77054 3.3125 3.67188 5.41117 3.67188 8C3.67188 10.5888 5.77054 12.6875 8.35938 12.6875Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M8.35938 9.875C9.39491 9.875 10.2344 9.03553 10.2344 8C10.2344 6.96447 9.39491 6.125 8.35938 6.125C7.32384 6.125 6.48438 6.96447 6.48438 8C6.48438 9.03553 7.32384 9.875 8.35938 9.875Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M8.36328 2.99805V1.74805" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M3.35938 8H2.10938" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M8.36328 13V14.25" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.3555 8H14.6055" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                        <button type="button" class="checkout-map-controls--in">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                <path d="M4.07812 7.66992H11.5781" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M7.82812 11.4199V3.91992" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M4.07812 7.66992H11.5781" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                        <button type="button" class="checkout-map-controls--out">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                <path d="M4.07812 8.16992H11.5781" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                        <button type="button" class="checkout-map-set" id="map-set-this-location" style="display: none;">
                                            <span>ثبت‌لوکیشن‌و‌ادامه‌خرید</span>
                                            <svg width="35" height="36" viewBox="0 0 35 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="0.328125" y="0.972656" width="34.25" height="34.0565" rx="10" fill="#FDE36B" />
                                                <path d="M15.4519 12.1895L10.1406 17.5007L15.4519 22.812" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M25.0153 17.5H10.2891" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="checkout-map-fullscreen">
                                        <button id="map-goto-fullscreen" type="button">بزرگنمایی</button>
                                    </div>
                                    <?php if ($checkout_map_services_search_enabled) : ?>
                                        <div class="checkout-map-search">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                <path d="M8 13.9453C11.2792 13.9453 13.9375 11.287 13.9375 8.00781C13.9375 4.72862 11.2792 2.07031 8 2.07031C4.72081 2.07031 2.0625 4.72862 2.0625 8.00781C2.0625 11.287 4.72081 13.9453 8 13.9453Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M14.5625 14.5703L13.3125 13.3203" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <input
                                                type="search"
                                                class="checkout-map-search-input"
                                                placeholder="جستجوی آدرس"
                                                autocomplete="off"
                                                aria-autocomplete="list"
                                                aria-controls="checkout-map-search-results"
                                                aria-expanded="false"
                                            >
                                            <div id="checkout-map-search-results" class="checkout-map-search-results" role="listbox" hidden></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="shipping-geo-location" id="shipping-geo-location" value="" required>
                            </div>
                        <?php
                        }
                        ?>
                    </div>

                    <?php
                    $checkout_sections_direction = ishop_theme_util::get_theme_option('checkout_sections_direction');
                    $checkout_sections_direction = in_array($checkout_sections_direction, array('row', 'column'), true) ? $checkout_sections_direction : 'row';
                    ?>
                    <div class="checkout-main-options checkout-main-options--layout-<?php echo esc_attr($checkout_sections_direction); ?>">
                        <div class="checkout-main-options--shipping">
                            <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>

                                <?php do_action('woocommerce_review_order_before_shipping'); ?>

                                <?php wc_cart_totals_shipping_html(); ?>

                                <?php do_action('woocommerce_review_order_after_shipping'); ?>

                            <?php endif; ?>
                        </div>
                        <div id="payment" class="checkout-main-options--payment">
                            <div class="cart-side-table--title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                                    <path d="M2.5 12.7891H19.5" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M19.5 10.4605V17.6105C19.47 20.4605 18.69 21.1805 15.72 21.1805H6.28003C3.26003 21.1805 2.5 20.4305 2.5 17.4505V10.4605C2.5 7.76047 3.13 6.89047 5.5 6.75047C5.74 6.74047 6.00003 6.73047 6.28003 6.73047H15.72C18.74 6.73047 19.5 7.48047 19.5 10.4605Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M22.5 6.90969V13.8997C22.5 16.5997 21.87 17.4697 19.5 17.6097V10.4597C19.5 7.47969 18.74 6.72969 15.72 6.72969H6.28003C6.00003 6.72969 5.74 6.73969 5.5 6.74969C5.53 3.89969 6.31003 3.17969 9.28003 3.17969H18.72C21.74 3.17969 22.5 3.92969 22.5 6.90969Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5.75 17.9902H7.46997" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9.60938 17.9902H13.0494" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div>
                                    روش‌پرداخت
                                    <span>روش پرداخت مورد نظرتان را انتخاب کنید</span>
                                </div>
                            </div>

                            <?php $available_gateways = WC()->payment_gateways->get_available_payment_gateways(); ?>

                            <?php if (WC()->cart && WC()->cart->needs_payment()) : ?>
                                <?php
                                $checkout_methods_direction = ishop_theme_util::get_theme_option('checkout_methods_direction');
                                $checkout_methods_direction = in_array($checkout_methods_direction, array('row', 'column'), true) ? $checkout_methods_direction : 'row';
                                ?>
                                <ul class="wc_payment_methods payment_methods methods ishop-checkout-methods ishop-checkout-methods--<?php echo esc_attr($checkout_methods_direction); ?>">
                                    <?php
                                    if (! empty($available_gateways)) {
                                        foreach ($available_gateways as $gateway) {
                                            wc_get_template('checkout/payment-method.php', array('gateway' => $gateway));
                                        }
                                    } else {
                                        echo '<li>';
                                        wc_print_notice(apply_filters('woocommerce_no_available_payment_methods_message', WC()->customer->get_billing_country() ? esc_html__('Sorry, it seems that there are no available payment methods. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce') : esc_html__('Please fill in your details above to see available payment methods.', 'woocommerce')), 'notice'); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment
                                        echo '</li>';
                                    }
                                    ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php
                    if (ishop_theme_util::get_theme_option('shipping_time_activity') == 1) {

                        $enable_holidays = ishop_theme_util::get_theme_option('shipping_time_holidays_activity');
                        $use_accurate   = ishop_theme_util::get_theme_option('shipping_time_accurate_activity');

                        function get_cart_preparation_delay_days() {
                            $max_days = 0;
                            if (class_exists('WC_Cart')) {
                                foreach (WC()->cart->get_cart() as $cart_item) {
                                    $product = $cart_item['data'];
                                    $ship   = (int) $product->get_meta('_ishop_shipping_time');
                                    $total  = $ship;
                                    if ($total > $max_days) {
                                        $max_days = $total;
                                    }
                                }
                            }
                            return $max_days;
                        }

                        $start_delay = $use_accurate ? get_cart_preparation_delay_days() : 0;

                        $now        = time();
                        $day_names  = array(
                            '6' => 'شنبه',
                            '0' => 'یکشنبه',
                            '1' => 'دوشنبه',
                            '2' => 'سه‌شنبه',
                            '3' => 'چهارشنبه',
                            '4' => 'پنجشنبه',
                            '5' => 'جمعه',
                        );
                        $delivery_dates = array();
                        $count          = 0;
                        $i              = $start_delay;

                        while ($count < 6) {
                            $ts = $now + ($i * DAY_IN_SECONDS);
                            $dow = date('w', $ts);

                            if (! $enable_holidays && $dow === '5') {
                                $i++;
                                continue;
                            }

                            $jalali_date = ishop_jdate('Y.n.j', $ts);
                            $date_id     = ishop_jdate('Ynj',   $ts);

                            $delivery_dates[] = array(
                                'date'     => $jalali_date,
                                'day_name' => $day_names[$dow],
                                'id'       => $date_id,
                                'today'    => $jalali_date === ishop_jdate('Y.n.j', $now),
                            );

                            $count++;
                            $i++;
                        }

                        $max_delivery_date = end($delivery_dates)['date'];
                    ?>

                        <?php
                        $shipping_time_methods_attr = (ishop_theme_util::get_theme_option('shipping_time_method_specific_activity') == 1)
                            ? wp_json_encode(array_values((array) (ishop_theme_util::get_theme_option('shipping_time_methods') ?: array())))
                            : 'all';
                        ?>
                        <div class="checkout-main-delivery-time" data-shipping-methods="<?php echo esc_attr($shipping_time_methods_attr); ?>" data-current-hour="<?php echo (int) current_time('G'); ?>">
                            <div class="checkout-main-delivery-time--head">
                                <div class="checkout-main-delivery-time--head-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
                                        <path d="M20.5794 11.4889C20.5794 16.5489 16.4728 20.6556 11.4128 20.6556C6.35276 20.6556 2.24609 16.5489 2.24609 11.4889C2.24609 6.42893 6.35276 2.32227 11.4128 2.32227C16.4728 2.32227 20.5794 6.42893 20.5794 11.4889Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14.8142 14.4039L11.9726 12.708C11.4776 12.4147 11.0742 11.7089 11.0742 11.1314V7.37305" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>زمان ارسال</span>
                                </div>
                                <div class="checkout-main-delivery-time--head-info">
                                    <div class="checkout-main-delivery-time--head-info--selected">زمان‌ارسال <span id="selected-delivery-text">انتخاب‌نشده‌</span></div>
                                    <div class="checkout-main-delivery-time--head-info--divider"></div>
                                    <div class="checkout-main-delivery-time--head-info--max">حداکثر‌زمان‌ارسال <span><?php echo esc_html($max_delivery_date); ?></span></div>
                                </div>
                            </div>
                            <div class="checkout-main-delivery-time--body">
                                <div class="checkout-main-delivery-time--body-date">
                                    <?php
                                    // Today is disabled when every enabled slot has already started.
                                    $today_has_slot = false;
                                    foreach (ishop_delivery_time_slot_values() as $slot_value) {
                                        if ((int) $slot_value > (int) current_time('G')) {
                                            $today_has_slot = true;
                                            break;
                                        }
                                    }
                                    foreach ($delivery_dates as $date):
                                    ?>
                                        <div class="checkout-main-delivery-time--body-date-item">
                                            <input type="radio" name="delivery_date" id="delivery-date-<?php echo esc_attr($date['id']); ?>" value="<?php echo esc_attr($date['date']); ?>"<?php echo $date['today'] ? ' data-today="1"' : ''; ?><?php echo ($date['today'] && !$today_has_slot) ? ' disabled' : ''; ?> required>
                                            <label for="delivery-date-<?php echo esc_attr($date['id']); ?>">
                                                <div><?php echo esc_html($date['day_name']); ?></div>
                                                <span><?php echo esc_html($date['date']); ?></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="checkout-main-delivery-time--body-time">
                                    <?php
                                    $slots_master  = ishop_delivery_time_slots();
                                    $slots_enabled = ishop_delivery_time_slots_enabled();
                                    foreach ($slots_enabled as $slot_id):
                                        $slot = $slots_master[$slot_id];
                                    ?>
                                        <div class="checkout-main-delivery-time--body-time-item">
                                            <input type="radio" name="delivery_time" id="delivery-time-<?php echo esc_attr($slot_id); ?>" value="<?php echo esc_attr($slot['value']); ?>" data-start-hour="<?php echo (int) $slot['value']; ?>" required>
                                            <label for="delivery-time-<?php echo esc_attr($slot_id); ?>">
                                                <div><?php echo esc_html($slot['label']); ?></div>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                    <?php
                    }
                    ?>

                    <?php do_action('woocommerce_checkout_after_customer_details'); ?>

                <?php endif; ?>

            </div>
            <div class="purchase-sidebar">

                <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

                <h3 id="order_review_heading" class="checkout-side-title">مجموع کل سبد خرید</h3>

                <?php do_action('woocommerce_checkout_before_order_review'); ?>

                <div id="order_review" class="woocommerce-checkout-review-order">
                    <?php do_action('woocommerce_checkout_order_review'); ?>
                </div>

                <?php do_action('woocommerce_checkout_after_order_review'); ?>

            </div>
        </div>

    </form>
</div>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
