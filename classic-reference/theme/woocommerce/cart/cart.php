<?php

/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.8.0
 */

defined('ABSPATH') || exit;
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

<?php do_action('woocommerce_before_cart'); ?>

<div class="container">
    <div class="purchase-wrapper">
        <div class="purchase-main">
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

            <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                <?php do_action('woocommerce_before_cart_table'); ?>

                <div class="shop_table shop_table_responsive cart woocommerce-cart-form__contents cart-main-table<?= $future_cart_enabled ? '' : ' cart-main-table--future-cart-disabled' ?>" cellspacing="0">

                    <?php do_action('woocommerce_before_cart_contents'); ?>

                    <?php
                    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                        $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                        $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
                        /**
                         * Filter the product name.
                         *
                         * @since 2.1.0
                         * @param string $product_name Name of the product in the cart.
                         * @param array $cart_item The product in the cart.
                         * @param string $cart_item_key Key for the product in the cart.
                         */
                        $product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

                        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                    ?>
                            <div class="woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                                <div class="product-thumbnail">
                                    <?php
                                    /**
                                     * Filter the product thumbnail displayed in the WooCommerce cart.
                                     *
                                     * This filter allows developers to customize the HTML output of the product
                                     * thumbnail. It passes the product image along with cart item data
                                     * for potential modifications before being displayed in the cart.
                                     *
                                     * @param string $thumbnail     The HTML for the product image.
                                     * @param array  $cart_item     The cart item data.
                                     * @param string $cart_item_key Unique key for the cart item.
                                     *
                                     * @since 2.1.0
                                     */
                                    $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);

                                    if (! $product_permalink) {
                                        echo $thumbnail; // PHPCS: XSS ok.
                                    } else {
                                        printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail); // PHPCS: XSS ok.
                                    }
                                    ?>
                                </div>

                                <div class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
                                    <?php
                                    if (! $product_permalink) {
                                        echo wp_kses_post($product_name . '&nbsp;');
                                    } else {
                                        /**
                                         * This filter is documented above.
                                         *
                                         * @since 2.1.0
                                         */
                                        echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                                    }

                                    do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);

                                    // Meta data.
                                    echo wc_get_formatted_cart_item_data($cart_item); // PHPCS: XSS ok.

                                    // Backorder notification.
                                    if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                                        echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
                                    }
                                    ?>
                                </div>

                                <div class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
                                    <?php
                                    if ($_product->is_sold_individually()) {
                                        $min_quantity = 1;
                                        $max_quantity = 1;
                                    } else {
                                        $min_quantity = 0;
                                        $max_quantity = $_product->get_max_purchase_quantity();
                                    }

                                    $product_quantity = woocommerce_quantity_input(
                                        array(
                                            'input_name'   => "cart[{$cart_item_key}][qty]",
                                            'input_value'  => $cart_item['quantity'],
                                            'max_value'    => $max_quantity,
                                            'min_value'    => $min_quantity,
                                            'product_name' => $product_name,
                                        ),
                                        $_product,
                                        false
                                    );

                                    echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // PHPCS: XSS ok.
                                    ?>
                                </div>

                                <div class="product-price" data-title="<?php esc_attr_e('Price', 'woocommerce'); ?>">
                                    <?php
                                    echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // PHPCS: XSS ok.
                                    ?>
                                </div>

                                <?php if ($future_cart_enabled) { ?>
                                <div class="product-next-cart" data-title="سبد خرید آینده">
                                    <button class="add-to-future-cart" type="button" data-product-id="<?= $product_id ?>" data-variation-id="<?= $cart_item['variation_id'] ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                            <path d="M12 19.9609C14.2091 19.9609 16 18.1701 16 15.9609C16 13.7518 14.2091 11.9609 12 11.9609C9.79086 11.9609 8 13.7518 8 15.9609C8 18.1701 9.79086 19.9609 12 19.9609Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M12.25 14.7109V15.6409C12.25 15.9909 12.07 16.3209 11.76 16.5009L11 16.9609" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M9.0008 22.9609H15.0008C19.0208 22.9609 19.7408 21.3509 19.9508 19.3909L20.7008 13.3909C20.9708 10.9509 20.2708 8.96094 16.0008 8.96094H8.0008C3.7308 8.96094 3.0308 10.9509 3.3008 13.3909L4.0508 19.3909C4.2608 21.3509 4.9808 22.9609 9.0008 22.9609Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7.5 8.63046V7.66046C7.5 5.41046 9.31 3.20046 11.56 2.99046C14.24 2.73046 16.5 4.84046 16.5 7.47046V8.85046" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div>
                                            <span>انتــــقال‌به</span>
                                            <span>‌‌خرید‌‌آینده</span>
                                        </div>
                                    </button>
                                </div>
                                <?php } ?>

                                <div class="product-remove">
                                    <?php
                                    echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        'woocommerce_cart_item_remove_link',
                                        sprintf(
                                            '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                                            /* translators: %s is the product name */
                                            esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
                                            esc_attr($product_id),
                                            esc_attr($_product->get_sku())
                                        ),
                                        $cart_item_key
                                    );
                                    ?>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                    <?php do_action('woocommerce_cart_contents'); ?>

                    <div class="cart-main-actions">

                        <?php if (wc_coupons_enabled()) { ?>
                            <div class="coupon">
                                <label for="coupon_code" class="screen-reader-text"><?php esc_html_e('Coupon:', 'woocommerce'); ?></label> <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="کد تخفیف را وارد نمایید" /> <button disabled type="submit" class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="apply_coupon" value="اعمال کد تخفیف">اعمال کد تخفیف</button>
                                <?php do_action('woocommerce_cart_coupon'); ?>
                            </div>
                        <?php } ?>

                        <div class="cart-main-actions-manage">
                            <?php if ($future_cart_enabled) { ?>
                                <a href="javascript:void(0)" class="cart-main-actions-manage--next-cart add-all-to-future-cart">انتقال‌همه‌به‌سبد‌خرید‌آینده</a>
                                <div class="cart-main-actions-manage--divider">|</div>
                            <?php } ?>
                            <a href="javascript:void(0)" class="cart-main-actions-manage--empty-cart">حذف‌همه‌محصولات‌سبد‌خرید</a>
                            <button type="submit" class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>
                        </div>

                        <?php do_action('woocommerce_cart_actions'); ?>

                        <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                    </div>

                    <?php do_action('woocommerce_after_cart_contents'); ?>
                </div>
                <?php do_action('woocommerce_after_cart_table'); ?>
            </form>

        </div>
        <div class="purchase-sidebar">

            <?php do_action('woocommerce_before_cart_collaterals'); ?>

            <div class="cart-collaterals">
                <?php
                /**
                 * Cart collaterals hook.
                 *
                 * @hooked woocommerce_cross_sell_display
                 * @hooked woocommerce_cart_totals - 10
                 */
                remove_action('woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');
                do_action('woocommerce_cart_collaterals');
                ?>
            </div>
        </div>
    </div>
</div>

<?php do_action('woocommerce_after_cart'); ?>
