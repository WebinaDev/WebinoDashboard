<?php

/**
 * Orders
 *
 * Shows orders on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/orders.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.5.0
 */

defined('ABSPATH') || exit;

$user_id = get_current_user_id();

$customer_orders = wc_get_orders(array(
    'customer_id' => $user_id,
    'limit'       => -1,
    'orderby'     => 'date',
    'order'       => 'DESC',
    'return'      => 'objects',
));
?>

<?php if (isset($_GET['id']) && !empty($_GET['id'])) {
    $order_id = absint($_GET['id']);

    // Validate order exists and belongs to current user
    $order_item = wc_get_order($order_id);

    if (!$order_item || !is_a($order_item, 'WC_Order') || $order_item->get_user_id() != $user_id) {
        echo '<div class="panel-card"><div class="panel-empty"><i class="icon-basket-panel"></i><span>سفارش یافت نشد یا شما دسترسی به آن ندارید</span></div></div>';
    } else {
        $order_products = $order_item->get_items();

        $orderStatus = 'در حال بررسی';
        $statusBadgeClass = 'panel-badge--info';
        switch ($order_item->get_status()) {
            case 'completed':
                $orderStatus = 'تکمیل شده';
                $statusBadgeClass = 'panel-badge--success';
                break;
            case 'cancelled':
                $orderStatus = 'لغو شده';
                $statusBadgeClass = 'panel-badge--error';
                break;
            case 'refunded':
                $orderStatus = 'مسترد شده';
                $statusBadgeClass = 'panel-badge--error';
                break;
            case 'failed':
                $orderStatus = 'ناموفق';
                $statusBadgeClass = 'panel-badge--error';
                break;
            case 'pending':
                $orderStatus = 'در حال بررسی';
                $statusBadgeClass = 'panel-badge--warning';
                break;
            case 'processing':
                $orderStatus = 'در حال پردازش';
                $statusBadgeClass = 'panel-badge--info';
                break;
            case 'on-hold':
                $orderStatus = 'در انتظار';
                $statusBadgeClass = 'panel-badge--warning';
                break;
        }
?>

        <div class="panel-card panel-orders">
            <div class="panel-card__header">
                <i class="icon-basket-panel"></i>
                <span class="panel-card__title">جزئیات سفارش شماره <?= esc_html($order_id) ?></span>
                <?php if (ishop_theme_util::get_theme_option('invoice_system_activity') == 1) { ?>
                    <div class="panel-card__actions">
                        <?php
                        $url = add_query_arg(array('view_invoice' => $order_id), wc_get_endpoint_url('view-order', $order_id, wc_get_page_permalink('myaccount')));
                        echo '<a href="' . esc_url($url) . '" class="panel-btn panel-btn--outline" target="_blank">نمایش فاکتور</a>';
                        ?>
                    </div>
                <?php } ?>
            </div>

            <div class="panel-stats-grid">
                <div class="panel-stat">
                    <span class="panel-stat__label">مبلغ کل سفارش</span>
                    <em class="panel-stat__value">
                        <?= number_format((float)$order_item->get_total(), 0) ?>
                        <?= get_woocommerce_currency_symbol() ?>
                    </em>
                </div>

                <div class="panel-stat">
                    <span class="panel-stat__label">تاریخ ثبت سفارش</span>
                    <em class="panel-stat__value">
                        <?php
                        $date_created = $order_item->get_date_created();
                        if ($date_created) {
                            $date_created_timestamp = $date_created->getTimestamp();
                            echo ishop_jdate('d F Y | H:i', $date_created_timestamp);
                        }
                        ?>
                    </em>
                </div>

                <div class="panel-stat">
                    <span class="panel-stat__label">وضعیت سفارش</span>
                    <em class="panel-stat__value"><span class="panel-badge <?= esc_attr($statusBadgeClass) ?>"><?= esc_html($orderStatus) ?></span></em>
                </div>

                <div class="panel-stat">
                    <span class="panel-stat__label">تعداد محصولات</span>
                    <em class="panel-stat__value"><?= count($order_products) ?></em>
                </div>
            </div>

            <div class="panel-orders__view-order">
                <?php do_action('woocommerce_view_order', $order_id); ?>
            </div>
        </div>

    <?php }
} else { ?>

    <div class="panel-card panel-orders">
        <div class="panel-card__header">
            <i class="icon-basket-panel"></i>
            <span class="panel-card__title">سفارش های من</span>
            <div class="panel-card__actions">
                <span class="panel-badge panel-badge--muted"><?= count($customer_orders) ?> سفارش</span>
            </div>
        </div>

        <?php if (count($customer_orders) != 0) {
            foreach ($customer_orders as $order_item) {
                // Validate order object (already WC_Order from wc_get_orders)
                if (!$order_item || !is_a($order_item, 'WC_Order')) {
                    continue;
                }

                $order_id = $order_item->get_id();

                // Define order status
                $orderStatus = 'در حال بررسی';
                $statusBadgeClass = 'panel-badge--info';
                $order_status = $order_item->get_status();

                switch ($order_status) {
                    case 'completed':
                        $orderStatus = 'تکمیل شده';
                        $statusBadgeClass = 'panel-badge--success';
                        break;
                    case 'cancelled':
                        $orderStatus = 'لغو شده';
                        $statusBadgeClass = 'panel-badge--error';
                        break;
                    case 'refunded':
                        $orderStatus = 'مسترد شده';
                        $statusBadgeClass = 'panel-badge--error';
                        break;
                    case 'failed':
                        $orderStatus = 'ناموفق';
                        $statusBadgeClass = 'panel-badge--error';
                        break;
                    case 'pending':
                        $orderStatus = 'در حال بررسی';
                        $statusBadgeClass = 'panel-badge--warning';
                        break;
                    case 'processing':
                        $orderStatus = 'در حال پردازش';
                        $statusBadgeClass = 'panel-badge--info';
                        break;
                    case 'on-hold':
                        $orderStatus = 'در انتظار';
                        $statusBadgeClass = 'panel-badge--warning';
                        break;
                }

                // Get currency
                $currency = $order_item->get_currency();
                $currency_symbol = get_woocommerce_currency_symbol();

                $order_products = $order_item->get_items();

                // Filter valid products only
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

                // Don't skip orders with no valid products
                // We'll show a placeholder message instead

                // Get order date
                $date_created = $order_item->get_date_created();
                $order_date = $date_created ? $date_created->date_i18n('Y-m-d H:i:s') : '';
                $shipping_tracking = function_exists('ishop_get_order_shipping_tracking')
                    ? ishop_get_order_shipping_tracking($order_item)
                    : false;
        ?>
                <?php $ishop_products_region_id = 'ishop-order-products-' . absint($order_id); ?>
                <div class="panel-order-card">
                    <div class="panel-order-card__meta">
                        <ul>
                            <li>
                                <span>کد سفارش :</span>
                                <em><?= esc_html($order_id) ?></em>
                            </li>
                            <li>
                                <span>تاریخ سفارش :</span>
                                <em class="panel-order-card__date"><?= esc_html($order_date) ?></em>
                            </li>
                            <li>
                                <span>مبلغ کل پرداخت :</span>
                                <div class="panel-order-card__price">
                                    <ins><?= number_format((float)$order_item->get_total(), 0) ?></ins>
                                    <b><?= $currency_symbol ?></b>
                                </div>
                            </li>
                            <li>
                                <span>وضعیت :</span>
                                <em class="panel-badge <?= esc_attr($statusBadgeClass) ?>"><?= esc_html($orderStatus) ?></em>
                            </li>
                            <?php if ($shipping_tracking) { ?>
                                <li class="panel-order-card__tracking">
                                    <span>رهگیری مرسوله:</span>
                                    <em>
                                        <?= esc_html($shipping_tracking['carrier_label']) ?>
                                        <b dir="ltr"><?= esc_html($shipping_tracking['tracking_code']) ?></b>
                                        <?php if (!empty($shipping_tracking['tracking_url'])) { ?>
                                            <a href="<?= esc_url($shipping_tracking['tracking_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="پیگیری مرسوله سفارش <?= esc_attr($order_id) ?>">پیگیری</a>
                                        <?php } ?>
                                    </em>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="panel-order-card__actions">
                            <a class="panel-btn panel-btn--outline" href="<?= esc_url(site_url()) ?>/my-account/orders?id=<?= esc_attr($order_id) ?>">مشاهده جزئیات</a>
                            <button type="button"
                                    class="panel-btn panel-btn--ghost panel-order-card__toggle"
                                    title="مشاهده جزئیات"
                                    aria-label="مشاهده جزئیات سفارش <?= esc_attr($order_id) ?>"
                                    aria-expanded="false"
                                    aria-controls="<?= esc_attr($ishop_products_region_id) ?>">
                                <i class="icon-ar-b1" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-order-card__products" id="<?= esc_attr($ishop_products_region_id) ?>" aria-hidden="true">
                        <?php
                        if (!empty($valid_products)) {
                            foreach ($valid_products as $product) {
                                $product_id = $product->get_product_id();
                                $product_obj = wc_get_product($product_id);

                                if (!$product_obj) {
                                    continue;
                                }

                                $product_title = get_the_title($product_id);
                                $product_permalink = get_the_permalink($product_id);

                                // Skip if no valid title or permalink
                                if (!$product_title || !$product_permalink) {
                                    continue;
                                }
                        ?>
                                <div class="panel-order-card__product">
                                    <figure>
                                        <a href="<?= esc_url($product_permalink) ?>" target="_blank" rel="noopener noreferrer">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id($product_id);
                                            if ($thumbnail_id) {
                                                echo wp_get_attachment_image($thumbnail_id);
                                            } else {
                                                echo wc_placeholder_img();
                                            }
                                            ?>
                                        </a>
                                    </figure>
                                    <div class="panel-order-card__product-title">
                                        <span><?= esc_html($product_title) ?></span>
                                    </div>

                                    <div class="panel-order-card__product-price">
                                        <ins><?= number_format((float)$product_obj->get_price(), 0) ?></ins>
                                        <em><?= $currency_symbol ?></em>
                                    </div>
                                </div>
                            <?php
                            }
                        } else {
                            // Show placeholder for deleted products
                            ?>
                            <div class="panel-order-card__product panel-order-card__product--deleted">
                                <figure>
                                    <?php echo wc_placeholder_img(); ?>
                                </figure>
                                <div class="panel-order-card__product-title">
                                    <span>محصول حذف شده</span>
                                </div>
                                <div class="panel-order-card__product-price">
                                    <ins>-</ins>
                                    <em><?= $currency_symbol ?></em>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php }
        } else { ?>
            <div class="panel-empty"><i class="icon-basket-panel"></i><span>هنوز سفارشی ثبت نکرده اید</span></div>
        <?php
        } ?>

    </div>
<?php } ?>
