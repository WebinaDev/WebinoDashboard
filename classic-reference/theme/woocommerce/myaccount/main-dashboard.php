<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
$user_id = get_current_user_id();
$userObj = get_userdata($user_id);

// HPOS compatible way to get customer orders
$customer_orders = wc_get_orders(array(
    'customer_id' => $user_id,
    'limit'       => -1,
    'orderby'     => 'date',
    'order'       => 'DESC',
    'return'      => 'objects',
));

// Helper function to render order
function render_order_item($order_item) {
    // Validate order object
    if (!$order_item || !is_a($order_item, 'WC_Order')) {
        return false;
    }

    // Define order status
    $orderStatus = '';
    $orderStatusClass = 'panel-badge--warning';
    $order_status = $order_item->get_status();
    switch ($order_status) {
        case 'processing':
            $orderStatus = 'در حال بررسی';
            $orderStatusClass = 'panel-badge--info';
            break;
        case 'completed':
            $orderStatus = 'تکمیل شده';
            $orderStatusClass = 'panel-badge--success';
            break;
        case 'cancelled':
            $orderStatus = 'لغو شده';
            $orderStatusClass = 'panel-badge--error';
            break;
        case 'refunded':
            $orderStatus = 'مسترد شده';
            $orderStatusClass = 'panel-badge--error';
            break;
        case 'failed':
            $orderStatus = 'ناموفق';
            $orderStatusClass = 'panel-badge--error';
            break;
        case 'pending':
            $orderStatus = 'در انتظار پرداخت';
            $orderStatusClass = 'panel-badge--warning';
            break;
        case 'on-hold':
            $orderStatus = 'در انتظار';
            $orderStatusClass = 'panel-badge--warning';
            break;
        default:
            $orderStatus = 'در حال بررسی';
            $orderStatusClass = 'panel-badge--info';
            break;
    }

    // Get currency
    $currency = $order_item->get_currency();
    $currency_symbol = get_woocommerce_currency_symbol();

    $order_products = $order_item->get_items();

    // Filter out invalid products
    $valid_products = array();
    $has_deleted_products = false;
    foreach ($order_products as $product) {
        $product_id = $product->get_product_id();
        $product_obj = wc_get_product($product_id);

        // Only include valid products
        if ($product_obj && $product_id && get_post_status($product_id) !== false) {
            $valid_products[] = $product;
        } else {
            $has_deleted_products = true;
        }
    }

    // If no valid products, we'll show a placeholder message
    // Don't skip the order entirely

    // Get order date
    $date_created = $order_item->get_date_created();
    $order_date = $date_created ? $date_created->date_i18n('Y-m-d H:i:s') : '';

?>
    <div class="panel-order-mini">
        <div class="panel-order-mini__products">
            <?php
            if (!empty($valid_products)) {
                foreach ($valid_products as $product) {
                    $product_id = $product->get_product_id();
                    $product_title = get_the_title($product_id);
                    $product_permalink = get_the_permalink($product_id);

                    // Validate product data
                    if (!$product_title || !$product_permalink) {
                        continue;
                    }
            ?>
                    <div class="panel-order-mini__product">
                        <figure>
                            <a href="<?= esc_url($product_permalink) ?>" target="_blank">
                                <?php
                                $thumbnail_id = get_post_thumbnail_id($product_id);
                                if ($thumbnail_id) {
                                    echo wp_get_attachment_image($thumbnail_id, 'thumbnail', false, array('width' => '90'));
                                } else {
                                    echo wc_placeholder_img('thumbnail');
                                }
                                ?>
                            </a>
                        </figure>
                        <a class="panel-order-mini__product-title" href="<?= esc_url($product_permalink) ?>" target="_blank"><?= esc_html($product_title) ?></a>
                    </div>
                <?php
                }
            } else {
                // Show placeholder for deleted products
                ?>
                <div class="panel-order-mini__product panel-order-mini__product--deleted">
                    <figure>
                        <?php echo wc_placeholder_img('thumbnail'); ?>
                    </figure>
                    <span>محصول حذف شده</span>
                </div>
            <?php } ?>
        </div>
        <div class="panel-order-mini__footer">
            <span class="panel-order-mini__date"><?= esc_html($order_date) ?></span>
            <div class="panel-order-mini__payment">
                <div class="panel-order-mini__price">
                    <ins><?= number_format((float)$order_item->get_total(), 0) ?></ins>
                    <span><?= $currency_symbol ?></span>
                </div>
                <em class="panel-badge <?= $orderStatusClass ?>">
                    <?= esc_html($orderStatus) ?>
                </em>
            </div>
        </div>
    </div>
<?php
    return true;
}

?>

<div class="panel-dashboard">

    <?php
    // Check if registration is incomplete
    $register_complete_status = get_user_meta($user_id, 'ishop_register_complete', true);
    $register_require_complete_activity = ishop_theme_util::get_theme_option('register_require_complete_activity');

    if ($register_require_complete_activity == 1 && $register_complete_status !== 'completed') {
        $banner_title = ishop_theme_util::get_theme_option('register_complete_banner_title');
        $banner_message = ishop_theme_util::get_theme_option('register_complete_banner_message');
        $button_text = ishop_theme_util::get_theme_option('register_complete_button_text');
        $enforcement = ishop_theme_util::get_theme_option('register_complete_enforcement');

        $is_urgent = ($enforcement === 'block_panel' || $enforcement === 'block_both') ? 'panel-banner--urgent' : '';
    ?>
        <div class="panel-banner <?php echo $is_urgent; ?>">
            <div class="panel-banner__icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                    <path d="M24 44C35.0457 44 44 35.0457 44 24C44 12.9543 35.0457 4 24 4C12.9543 4 4 12.9543 4 24C4 35.0457 12.9543 44 24 44Z" stroke="#F03A50" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M24 16V26" stroke="#F03A50" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M24 32H24.02" stroke="#F03A50" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="panel-banner__content">
                <h3><?php echo esc_html($banner_title); ?></h3>
                <p><?php echo esc_html($banner_message); ?></p>
                <?php if ($enforcement === 'block_checkout' || $enforcement === 'block_both'): ?>
                    <p class="panel-banner__warning"><strong>توجه:</strong> برای تکمیل خرید، ابتدا باید اطلاعات خود را تکمیل کنید.</p>
                <?php endif; ?>
            </div>
            <div class="panel-banner__action">
                <a href="<?php echo wc_get_page_permalink('myaccount'); ?>?show_complete_form=1" class="panel-btn panel-btn--primary" id="show-complete-registration-form">
                    <?php echo esc_html($button_text); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M12.5 5L7.5 10L12.5 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>
    <?php
    }

    // Show complete registration form if parameter is present and registration is incomplete
    if (isset($_GET['show_complete_form']) && $_GET['show_complete_form'] == '1' && $register_complete_status !== 'completed') {
        // Get configuration
        $show_fullname = ishop_theme_util::get_theme_option('register_default_fullname_activity');
        $show_email = ishop_theme_util::get_theme_option('register_default_email_activity');
        $show_password = ishop_theme_util::get_theme_option('register_default_password_activity');
        $custom_fields = ishop_theme_util::get_theme_option('register_custom_fields');
        $login_icon_image = ishop_theme_util::get_theme_option('login_icon_image');
    ?>
        <div class="authentication-wrapper">
            <div class="authentication-main-card authentication-main-details" style="display: block; margin-bottom: 30px;">
                <div class="authentication-main-head authentication-main-head--details">
                    <div class="authentication-main-head-title">
                        <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                        <span>تکمیل ثبت‌ نام</span>
                    </div>
                </div>
                <div class="authentication-main-details-form">

                    <?php if ($show_fullname == 1): ?>
                        <div class="authentication-main-form-group">
                            <label for="authentication-register-fullname">
                                <span>نام‌ و‌ نام‌خانوادگی خود‌ را‌ وارد کنید</span>
                            </label>
                            <div class="authentication-main-form-group-input">
                                <input type="text" name="authentication-register-fullname" id="authentication-register-fullname" required>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                                    <path d="M8.0013 7.60612C9.84225 7.60612 11.3346 6.11374 11.3346 4.27279C11.3346 2.43184 9.84225 0.939453 8.0013 0.939453C6.16035 0.939453 4.66797 2.43184 4.66797 4.27279C4.66797 6.11374 6.16035 7.60612 8.0013 7.60612Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.7268 15.2135C13.7268 12.6335 11.1601 10.5469 8.0001 10.5469C4.8401 10.5469 2.27344 12.6335 2.27344 15.2135" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($show_email == 1): ?>
                        <div class="authentication-main-form-group">
                            <label for="authentication-register-email">
                                <span>ایمیل خود‌ را‌ وارد کنید</span>
                            </label>
                            <div class="authentication-main-form-group-input">
                                <input type="email" name="authentication-register-email" id="authentication-register-email" required>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M12.543 14.5671H5.45964C3.33464 14.5671 1.91797 13.5046 1.91797 11.0254V6.06706C1.91797 3.58789 3.33464 2.52539 5.45964 2.52539H12.543C14.668 2.52539 16.0846 3.58789 16.0846 6.06706V11.0254C16.0846 13.5046 14.668 14.5671 12.543 14.5671Z" stroke="#D6DDEC" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12.5404 6.42188L10.3233 8.19271C9.59369 8.77354 8.39661 8.77354 7.66703 8.19271L5.45703 6.42188" stroke="#D6DDEC" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($show_password == 1): ?>
                        <div class="authentication-main-form-group">
                            <label for="authentication-register-password">
                                <span>پسورد مورد نظرتان‌ را‌ وارد کنید</span>
                            </label>
                            <div class="authentication-main-form-group-input authentication-password-toggle">
                                <input type="password" name="authentication-register-password" id="authentication-register-password" required>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M11.6303 9.04755C11.6303 10.4501 10.4969 11.5834 9.09443 11.5834C7.69193 11.5834 6.55859 10.4501 6.55859 9.04755C6.55859 7.64505 7.69193 6.51172 9.09443 6.51172C10.4969 6.51172 11.6303 7.64505 11.6303 9.04755Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9.10682 14.9046C11.6072 14.9046 13.9377 13.4312 15.5597 10.8812C16.1972 9.88247 16.1972 8.20372 15.5597 7.20497C13.9377 4.65497 11.6072 3.18164 9.10682 3.18164C6.60641 3.18164 4.27599 4.65497 2.65391 7.20497C2.01641 8.20372 2.01641 9.88247 2.65391 10.8812C4.27599 13.4312 6.60641 14.9046 9.10682 14.9046Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Transform Redux repeater data from grouped format to row format
                    if (!empty($custom_fields) && is_array($custom_fields) && isset($custom_fields['redux_repeater_data'])) {
                        $repeater_data = $custom_fields['redux_repeater_data'];
                        $transformed_fields = array();
                        $item_count = count($repeater_data);

                        for ($i = 0; $i < $item_count; $i++) {
                            $row = array();
                            foreach ($custom_fields as $key => $values) {
                                if ($key !== 'redux_repeater_data' && is_array($values) && isset($values[$i])) {
                                    $row[$key] = $values[$i];
                                }
                            }
                            if (!empty($row)) {
                                $transformed_fields[] = $row;
                            }
                        }
                        $custom_fields = $transformed_fields;
                    }

                    // Render custom fields
                    if (!empty($custom_fields) && is_array($custom_fields)) {
                        foreach ($custom_fields as $field) {
                            $field_id = isset($field['field_id']) ? sanitize_key($field['field_id']) : '';
                            $field_label = isset($field['field_label']) ? esc_html($field['field_label']) : '';
                            $field_type = isset($field['field_type']) ? $field['field_type'] : 'text';
                            $field_placeholder = isset($field['field_placeholder']) ? esc_attr($field['field_placeholder']) : '';
                            $field_required = isset($field['field_required']) ? $field['field_required'] : 0;
                            $field_icon = isset($field['field_icon_svg']) ? $field['field_icon_svg'] : '';
                            $select_options = isset($field['select_options']) ? $field['select_options'] : '';

                            if (empty($field_id)) continue;

                            $required_attr = $field_required == 1 ? 'required' : '';
                            $input_id = 'authentication-custom-' . $field_id;
                            $input_name = 'custom_field_' . $field_id;
                    ?>
                            <div class="authentication-main-form-group">
                                <label for="<?php echo $input_id; ?>">
                                    <span><?php echo $field_label; ?><?php if ($field_required == 1) echo ' *'; ?></span>
                                </label>
                                <div class="authentication-main-form-group-input">
                                    <?php if ($field_type === 'textarea'): ?>
                                        <textarea
                                            name="<?php echo $input_name; ?>"
                                            id="<?php echo $input_id; ?>"
                                            placeholder="<?php echo $field_placeholder; ?>"
                                            <?php echo $required_attr; ?>></textarea>
                                    <?php elseif ($field_type === 'select'): ?>
                                        <select
                                            name="<?php echo $input_name; ?>"
                                            id="<?php echo $input_id; ?>"
                                            <?php echo $required_attr; ?>>
                                            <option value="">انتخاب کنید</option>
                                            <?php
                                            if (!empty($select_options)) {
                                                $options = explode("\n", $select_options);
                                                foreach ($options as $option) {
                                                    $option = trim($option);
                                                    if (empty($option)) continue;

                                                    $parts = explode('|', $option, 2);
                                                    $value = trim($parts[0]);
                                                    $label = isset($parts[1]) ? trim($parts[1]) : $value;

                                                    echo '<option value="' . esc_attr($value) . '">' . esc_html($label) . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    <?php else: ?>
                                        <input
                                            type="<?php echo esc_attr($field_type); ?>"
                                            name="<?php echo $input_name; ?>"
                                            id="<?php echo $input_id; ?>"
                                            placeholder="<?php echo $field_placeholder; ?>"
                                            <?php echo $required_attr; ?>>
                                    <?php endif; ?>

                                    <?php if (!empty($field_icon)): ?>
                                        <?php echo $field_icon; // SVG icon
                                        ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                </div>
                <div class="authentication-main-details-form-submit">
                    <button class="authentication-main-details-form-submit--send" id="authentication__verify-information" style="width: 100%; justify-content: center;">
                        <span>ثبت اطلاعات</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                            <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>

            <input type="hidden" id="ajax_url" value="<?php echo admin_url('admin-ajax.php'); ?>">
            <input type="hidden" id="login_redirect" value="">
        </div>
    <?php
    }
    ?>

    <?php
    $dashboard_personal_fields = array_intersect_key(
        ishop_get_enabled_myaccount_fields('personal'),
        array('job' => true, 'mellicode' => true)
    );
    $dashboard_refund_fields = ishop_get_enabled_myaccount_fields('refund');
    ?>
    <div class="panel-card">
        <div class="panel-card__header">
            <i class="icon-user"></i>
            <span class="panel-card__title">اطلاعات کاربری</span>
        </div>
        <div class="panel-dashboard__info">
            <div class="panel-stat">
                <span class="panel-stat__label">نام و نام خانوادگی</span>
                <em class="panel-stat__value"><?= esc_html($userObj->first_name . ' ' . $userObj->last_name) ?></em>
            </div>
            <div class="panel-stat">
                <span class="panel-stat__label">شماره همراه</span>
                <a class="panel-stat__value" href="tel:<?= esc_attr(get_user_meta($user_id, 'cell_phone', true)) ?>"><?= esc_html(get_user_meta($user_id, 'cell_phone', true)) ?></a>
            </div>
            <div class="panel-stat">
                <span class="panel-stat__label">پست الکترونیک</span>
                <a class="panel-stat__value" href="mailto:<?= esc_attr($userObj->user_email) ?>"><?= esc_html($userObj->user_email) ?></a>
            </div>
            <?php foreach ($dashboard_personal_fields as $field) : ?>
                <div class="panel-stat">
                    <span class="panel-stat__label"><?php echo esc_html($field['label']); ?></span>
                    <em class="panel-stat__value"><?php echo esc_html(get_user_meta($user_id, $field['meta_key'], true)); ?></em>
                </div>
            <?php endforeach; ?>
            <?php if (!empty($dashboard_refund_fields)) : ?>
                <div class="panel-stat">
                    <span class="panel-stat__label">روش باز گرداندن وجه</span>
                    <em class="panel-stat__value">واریز به حساب بانکی</em>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel-dashboard__orders">
        <div class="panel-card">
            <div class="panel-card__header">
                <i class="icon-basket-panel"></i>
                <span class="panel-card__title">آخرین سفارش های من</span>
            </div>

            <?php
            if (count($customer_orders) != 0) {
                $displayed_count = 0;
                foreach ($customer_orders as $order) {
                    if ($displayed_count >= 3) break;

                    if (render_order_item($order)) {
                        $displayed_count++;
                    }
                }

                if ($displayed_count === 0) {
                    echo '<div class="panel-empty"><i class="icon-basket-panel"></i><span>هنوز سفارشی ثبت نکرده اید</span></div>';
                }
            } else { ?>
                <div class="panel-empty"><i class="icon-basket-panel"></i><span>هنوز سفارشی ثبت نکرده اید</span></div>
            <?php } ?>
        </div>

        <div class="panel-card">
            <div class="panel-card__header">
                <i class="icon-star"></i>
                <span class="panel-card__title">پر تکرار ترین سفارش های من</span>
            </div>

            <?php
            if (count($customer_orders) != 0) {
                $displayed_count = 0;
                foreach ($customer_orders as $order) {
                    if ($displayed_count >= 3) break;

                    if (render_order_item($order)) {
                        $displayed_count++;
                    }
                }

                if ($displayed_count === 0) {
                    echo '<div class="panel-empty"><i class="icon-basket-panel"></i><span>هنوز سفارشی ثبت نکرده اید</span></div>';
                }
            } else { ?>
                <div class="panel-empty"><i class="icon-basket-panel"></i><span>هنوز سفارشی ثبت نکرده اید</span></div>
            <?php } ?>
        </div>
    </div>
</div>

<?php

/**
 * My Account dashboard.
 *
 * @since 2.6.0
 */
do_action('woocommerce_account_dashboard');

/**
 * Deprecated woocommerce_before_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action('woocommerce_before_my_account');

/**
 * Deprecated woocommerce_after_my_account action.
 *
 * @deprecated 2.6.0
 */
do_action('woocommerce_after_my_account');
