<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!ishop_future_cart_is_enabled()) {
    wp_safe_redirect(wc_get_cart_url());
    exit;
}

global $woocommerce;
$future_cart_items = WC_Future_Cart::get_future_cart_items();

get_header();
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
                <div class="purchasing-process--navigation-item-title">سبد آینده</div>
            </div>
            <div class="purchasing-process--navigation-item">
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
        </div>
        <div class="purchasing-process--free-shipping"></div>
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
            <div class="purchasing-process--navigation-item-title">سبد آینده</div>
        </div>
        <div class="purchasing-process--navigation-item">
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
    </div>
</div>

<div class="container">
    <div class="cart-title-wrapper">
        <div class="cart-title-main">
            <div class="cart-title-count"><?= (!empty($future_cart_items)) ? count($future_cart_items) : '0' ?></div>
            <div class="cart-title-text">سبدخرید‌آینده</div>
        </div>
        /
        <a href="<?php echo (wc_get_page_id('cart') > 0) ? esc_url(apply_filters('woocommerce_return_to_cart_redirect', wc_get_page_permalink('cart'))) : esc_url(home_url()); ?>">سبد خرید<span>(<?= ($woocommerce->cart->cart_contents_count != 0) ? $woocommerce->cart->cart_contents_count : '0' ?>)</span></a>
    </div>

    <div class="purchase-wrapper">
        <div class="purchase-main">
            <?php
            if (!empty($future_cart_items)) {
                foreach ($future_cart_items as $future_cart_item) {

                    // echo '<pre>';
                    // var_dump($future_cart_item);
                    // echo '</pre>';

                    $product_id = $future_cart_item['product_id'];
                    $product_variation_id = $future_cart_item['variation_id'];
                    if ($product_variation_id != '0') {
                        $variation = wc_get_product($product_variation_id);
                    }
                    $product = wc_get_product($product_id);
                    if ($product) {
            ?>
                        <div class="cart-main-table">
                            <div class="woocommerce-cart-form__cart-item woocommerce-cart-form__cart-item--future">
                                <div class="product-thumbnail">
                                    <?php
                                    echo $product->get_image();
                                    ?>
                                </div>

                                <div class="product-name">
                                    <a href="<?php echo get_the_permalink($product_id) ?>"><?php echo get_the_title($product_id); ?></a>

                                    <?php
                                    if ($variation) {

                                        if ($variation && $variation->is_type('variation')) {
                                            $attributes = $variation->get_attributes();
                                            $item_data = [];

                                            foreach ($attributes as $attribute_name => $attribute_value) {
                                                $taxonomy = str_replace('attribute_', '', $attribute_name);

                                                if (taxonomy_exists($taxonomy)) {
                                                    $term = get_term_by('slug', $attribute_value, $taxonomy);
                                                    $label = wc_attribute_label($taxonomy);
                                                    $value = $term ? $term->name : $attribute_value;
                                                } else {
                                                    $label = wc_attribute_label($taxonomy);
                                                    $value = $attribute_value;
                                                }

                                                $item_data[] = [
                                                    'key'     => $label,
                                                    'value'   => $attribute_value,
                                                    'display' => $value,
                                                ];
                                            }

                                    ?>
                                            <ul class="variation">
                                                <?php foreach ($item_data as $data) : ?>
                                                    <li class="<?php echo sanitize_html_class('variation-' . $data['key']); ?>">
                                                        <?php echo esc_html($data['key']); ?>:
                                                        <span><?php echo esc_html($data['display']); ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>

                                <div class="product-price">
                                    <?php
                                    if ($variation) {
                                        echo $variation->get_price_html();
                                    } else {
                                        echo $product->get_price_html();
                                    }
                                    ?>
                                </div>

                                <div class="product-next-cart" data-title="سبد خرید">
                                    <button class="add-to-current-cart" type="button" data-product-id="<?= $product_id ?>" data-product-variation-id="<?= $future_cart_item['variation_id'] ?>" data-future-cart-id="<?= $future_cart_item['id'] ?>">
                                        افزودن به سبد
                                    </button>
                                </div>

                                <div class="product-remove">
                                    <a href="javascript:void(0)" class="remove future-cart-remove" data-product-id="<?= $product_id ?>" data-product-variation-id="<?= $future_cart_item['variation_id'] ?>" data-future-cart-id="<?= $future_cart_item['id'] ?>">×</a>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                <?php
                }
                ?>
                <div class="cart-main-actions-manage cart-main-actions-manage--future">
                    <a href="javascript:void(0)" class="cart-main-actions-manage--next-cart empty-future-cart">حذف‌همه‌محصولات‌از‌سبد‌خریدآینده</a>
                    <div class="cart-main-actions-manage--divider">|</div>
                    <button type="button" class="add-all-to-cart">انتقال‌همه‌به‌سبد‌خرید‌</button>
                </div>
            <?php
            } else {
            ?>
                <div class="empty-cart-wrapper">
                    <div class="empty-cart-image">
                        <svg width="164" height="132" viewBox="0 0 164 132" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M49.6732 74.1447C40.5595 75.1589 32.3257 68.5742 31.3114 59.4605C30.2972 50.3468 36.8819 42.1129 45.9957 41.0987C55.1094 40.0845 63.3432 46.6692 64.3574 55.7829C65.3717 64.8967 58.787 73.1305 49.6732 74.1447ZM46.5763 46.3165C40.3498 47.0094 35.8363 52.6533 36.5292 58.8798C37.2222 65.1064 42.866 69.6199 49.0926 68.9269C55.3191 68.234 59.8326 62.5902 59.1397 56.3636C58.4467 50.137 52.8029 45.6236 46.5763 46.3165Z" fill="#EBEEF3" />
                            <path d="M45.0349 64.0979C44.1653 64.1946 43.2453 63.8392 42.6693 63.0933C41.7994 61.9224 42.004 60.2797 43.175 59.4098L45.6406 57.5155C45.8995 57.3106 46.0077 57.0168 45.9767 56.7385L45.6167 53.5035C45.458 52.0773 46.509 50.763 47.9352 50.6043C49.3614 50.4456 50.6719 51.4619 50.8306 52.8881L51.1906 56.1231C51.4268 58.245 50.5034 60.3903 48.8145 61.6699L46.3141 63.5681C45.9625 63.889 45.4871 64.0475 45.0349 64.0979Z" fill="#EBEEF3" />
                            <path d="M61.2682 83.4205L40.3971 85.7432C24.3263 87.5317 20.5024 80.3858 18.9281 73.2008L14.0004 52.6548C13.1997 48.9406 12.4605 43.5643 15.6639 39.1228C18.4075 35.2958 23.4047 33.0494 30.9183 32.2132L58.7465 29.1163C66.2949 28.2762 71.6676 29.4039 75.1467 32.5031C79.2134 36.1356 79.7091 41.539 79.7368 45.2688L79.4545 66.4651C79.4983 73.8203 77.339 81.6321 61.2682 83.4205ZM31.499 37.431C25.6202 38.0852 21.7129 39.6822 19.9161 42.2064C18.4206 44.2745 18.1854 47.2236 19.1176 51.4866L24.0453 72.0327C25.256 77.5325 27.2976 81.9538 39.8203 80.5602L60.6914 78.2375C73.2141 76.8439 74.2375 72.1167 74.2134 66.5201L74.4957 45.3238C74.4757 41.0297 73.5978 38.2044 71.6804 36.4809C69.3687 34.3787 65.2059 33.6799 59.3272 34.3341L31.499 37.431Z" fill="#EBEEF3" />
                            <path d="M61.0202 33.7223C59.594 33.8811 58.2797 32.83 58.121 31.4038L57.5868 26.6034C57.1803 22.951 55.2201 19.5771 52.232 17.4093C49.2053 15.2105 45.4947 14.4614 41.8113 15.2234C35.6158 16.5116 30.832 23.5237 31.5753 30.2025L31.9508 33.5766C32.1095 35.0028 31.0584 36.3172 29.6322 36.4759C28.206 36.6346 26.8917 35.5835 26.733 34.1573L26.3536 30.7484C25.3123 21.3911 31.9006 11.9243 40.7437 10.0598C45.9073 8.99217 51.0983 10.0696 55.3157 13.1571C59.4905 16.1789 62.2317 20.8745 62.8046 26.0228L63.3388 30.8231C63.4975 32.2493 62.4464 33.5636 61.0202 33.7223Z" fill="#EBEEF3" />
                            <path d="M158.97 57.7979C161.25 38.3833 147.185 20.8646 127.737 18.8942L108.985 16.9943C90.5008 15.1216 73.7744 28.0171 70.8832 46.3692L67.9163 65.2016C64.7788 85.1165 79.0713 103.558 99.1392 105.488L118.65 107.364C137.605 109.187 154.54 95.5202 156.761 76.6068L158.97 57.7979Z" fill="url(#paint0_linear_1299_2723)" />
                            <path d="M158.97 57.7979C161.25 38.3833 147.185 20.8646 127.737 18.8942L108.985 16.9943C90.5008 15.1216 73.7744 28.0171 70.8832 46.3692L67.9163 65.2016C64.7788 85.1165 79.0713 103.558 99.1392 105.488L118.65 107.364C137.605 109.187 154.54 95.5202 156.761 76.6068L158.97 57.7979Z" fill="black" fill-opacity="0.14" />
                            <path d="M146.839 56.0323C148.815 36.9351 134.82 19.8992 115.702 18.1297L107.255 17.3478C88.8862 15.6475 72.43 28.6978 69.9008 46.9707L67.2898 65.8344C64.6001 85.2664 78.6333 103.028 98.1605 104.906L107.258 105.781C126.128 107.596 142.928 93.846 144.879 74.9892L146.839 56.0323Z" fill="url(#paint1_linear_1299_2723)" stroke="url(#paint2_linear_1299_2723)" />
                            <path d="M99.7273 48.7337C100.429 44.6109 97.78 41.0303 93.9122 40.7648C89.8334 40.4973 85.9458 44.0167 85.2106 48.3686C84.5809 52.7214 87.0525 56.0709 90.9204 56.3365C95.1046 56.605 98.9756 53.2001 99.7273 48.7337Z" fill="white" />
                            <path d="M118.231 57.6104C122.182 57.3032 125.664 53.6653 126.05 49.5395C126.452 45.2993 123.065 41.7118 119.203 42.1345C115.235 42.5563 111.858 46.1952 111.473 50.3209C111.054 54.6757 114.069 57.9156 118.231 57.6104Z" fill="white" />
                            <path d="M84.6565 73.0522C84.7425 72.3708 85.0667 71.7418 85.5718 71.2764L86.5837 70.3442C95.7062 61.9399 110.198 63.7681 116.947 74.1748L117.696 75.3291C118.069 75.9053 118.227 76.5952 118.141 77.2766C117.816 79.8536 114.534 80.7456 112.949 78.6876L110.748 75.83C106.281 70.0293 97.9445 68.9775 92.1769 73.4871L89.3356 75.7086C87.2893 77.3085 84.3314 75.6292 84.6565 73.0522Z" fill="white" />
                            <ellipse cx="112.473" cy="128.713" rx="34.5003" ry="2.78692" fill="#EBEEF3" />
                            <defs>
                                <linearGradient id="paint0_linear_1299_2723" x1="154.713" y1="19.4696" x2="97.4909" y2="117.881" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F4243C" />
                                    <stop offset="0.831735" stop-color="#E21931" />
                                    <stop offset="1" stop-color="#D11127" />
                                </linearGradient>
                                <linearGradient id="paint1_linear_1299_2723" x1="142.437" y1="17.6266" x2="80.5435" y2="109.819" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F4243C" />
                                    <stop offset="0.831735" stop-color="#EF2139" />
                                    <stop offset="1" stop-color="#D11127" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_1299_2723" x1="142.858" y1="2.98688" x2="110.09" y2="43.6026" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="white" stop-opacity="0.4" />
                                    <stop offset="1" stop-color="white" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="empty-cart-title">سبد خرید‌ آینده شما‌ خالـیست</div>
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
            <?php
            }
            ?>
        </div>
        <div class="purchase-sidebar">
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
            <div class="cart-side-point">
                <div class="cart-side-point-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="29" height="29" viewBox="0 0 29 29" fill="none">
                        <path d="M26.3216 14.5339C26.3216 20.9777 21.0988 26.2005 14.655 26.2005C8.21103 26.2005 2.98828 20.9777 2.98828 14.5339C2.98828 8.08994 8.21103 2.86719 14.655 2.86719C21.0988 2.86719 26.3216 8.08994 26.3216 14.5339Z" fill="#FFDF4E" />
                        <path d="M10.46 25.4234C9.58857 25.0875 8.76764 24.6501 8.01172 24.1256L24.201 7.82422C24.7349 8.58258 25.1807 9.40745 25.5237 10.284L10.46 25.4234Z" fill="#FFF077" />
                        <path d="M22.5042 5.90038L6.06703 22.4293C5.46158 21.771 4.93085 21.0428 4.48828 20.2583L20.311 4.32617C21.1032 4.76591 21.8389 5.29521 22.5042 5.90038Z" fill="#FFF077" />
                        <path d="M21.2576 21.1326C17.6122 24.7782 11.7039 24.7782 8.05836 21.1326C4.41284 17.4872 4.41284 11.5789 8.05836 7.93336C11.7039 4.28784 17.6122 4.28784 21.2576 7.93336C24.9032 11.5789 24.9032 17.4872 21.2576 21.1326Z" fill="#FFCB05" />
                        <path d="M8.05469 21.133C11.7002 24.7784 17.6085 24.7784 21.254 21.133C24.8996 17.4874 24.8996 11.5791 21.254 7.93359L8.05469 21.133Z" fill="#FCA400" />
                        <path d="M16.5079 16.3215L15.8428 16.9758C15.7992 17.0193 15.7774 17.0739 15.7883 17.1392L15.9409 18.0552C15.9627 18.2079 15.8101 18.317 15.6792 18.2515L14.8506 17.8153C14.796 17.7826 14.7306 17.7826 14.687 17.8153L13.8584 18.2515C13.7275 18.317 13.5749 18.2079 13.5967 18.0552L13.7493 17.1392C13.7602 17.0848 13.7384 17.0193 13.6948 16.9758L13.0297 16.3215C12.9207 16.2124 12.9861 16.0381 13.1278 16.0163L14.0546 15.8854C14.1091 15.8745 14.1637 15.8418 14.1964 15.7873L14.6107 14.9477C14.6761 14.8169 14.8724 14.8169 14.9378 14.9477L15.3521 15.7873C15.3739 15.8418 15.4284 15.8745 15.4939 15.8854L16.4098 16.0163C16.5515 16.0381 16.617 16.2235 16.5079 16.3215ZM20.4332 12.6798L19.43 11.6767C19.2665 11.5131 18.9938 11.524 18.8412 11.6985C17.849 12.8434 16.3771 13.5521 14.7524 13.5521C13.1278 13.5521 11.6777 12.8434 10.6855 11.7203C10.5328 11.5459 10.2602 11.5349 10.0967 11.6985L9.10446 12.6907C8.95181 12.8434 8.94091 13.0832 9.09355 13.2468C9.82409 14.0427 10.7291 14.686 11.7322 15.1222V19.2109C11.7322 19.7888 12.201 20.2577 12.7789 20.2577H16.7587C17.3366 20.2577 17.8054 19.7888 17.8054 19.2109V15.1222C18.8195 14.686 19.7134 14.0427 20.4441 13.2468C20.5967 13.0723 20.5858 12.8325 20.4332 12.6798Z" fill="#FFF077" />
                        <path d="M14.7751 11.6985C15.6038 11.6985 16.2689 11.0334 16.2689 10.2047C16.2689 9.37605 15.6038 8.71094 14.7751 8.71094C13.9465 8.71094 13.2814 9.38695 13.2814 10.2047C13.2705 11.0334 13.9465 11.6985 14.7751 11.6985Z" fill="#FFF077" />
                    </svg>
                    <div class="cart-side-point-title-count"><span>55</span>امتیاز</div>
                    <div class="cart-side-point-title-text">امتیازی‌که‌با‌خرید‌دریافت‌میکنید</div>
                </div>
                <p>بــرای‌دریافت امتــیاز می تـوانید حســاب کاربـــری بسازید.</p>
            </div>
            <?php
            if (ishop_theme_util::get_theme_option('header_offers_activation') == 1) {

            ?>
                <div class="cart-side-offer">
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
    </div>
</div>

<?php
get_footer();
?>
