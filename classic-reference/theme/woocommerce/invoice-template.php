<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Warehouse type doesn't need order_id, skip these checks for warehouse
if (!isset($type) || $type !== 'warehouse') {
    if (!isset($order_id)) {
        exit;
    }

    $order = wc_get_order($order_id);
    if (!$order) {
        exit;
    }
}

use Picqer\Barcode\BarcodeGeneratorPNG;


$main_invoice_color = ishop_theme_util::get_theme_option('first_color');

// Get shop details dynamically
$store_name = ishop_theme_util::get_theme_option('invoice_shop_name');
$store_address = ishop_theme_util::get_theme_option('invoice_shop_address');
$store_postcode = ishop_theme_util::get_theme_option('invoice_shop_zipcode');
$store_phone = ishop_theme_util::get_theme_option('invoice_shop_phone');
$store_email = ishop_theme_util::get_theme_option('invoice_shop_email');

// Get customer billing state title (only for non-warehouse types)
if (isset($order)) {
    $billing_country = $order->get_billing_country();
    $billing_state_code = $order->get_billing_state();
    $billing_state_title = isset(WC()->countries->get_states($billing_country)[$billing_state_code])
        ? WC()->countries->get_states($billing_country)[$billing_state_code]
        : $billing_state_code;

    // Get customer shipping fee
    $shipping_total = $order->get_shipping_total();
    $shipping_method = $order->get_shipping_method();

    // Get customer national ID (melli code) from user meta
    $user_id = $order->get_user_id();
    $billing_mellicode = '';
    if ($user_id) {
        $billing_mellicode = get_user_meta($user_id, 'mellicode', true);
    }

    $order_status = $order->get_status();
}

$get_template_directory_uri = get_template_directory_uri();

$status_labels = array(
    'pending'    => 'در انتظار پرداخت',
    'processing' => 'در حال پردازش',
    'on-hold'    => 'در انتظار',
    'completed'  => 'تکمیل شده',
    'cancelled'  => 'لغو شده',
    'refunded'   => 'بازپرداخت شده',
    'failed'     => 'ناموفق'
);

// Common font declarations for all invoice types
$common_fonts = '
    @font-face {
        font-family: yekanbakh;
        font-style: normal;
        font-weight: 900;
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 07 Heavy.eot\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 07 Heavy.ttf\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 07 Heavy.woff\');
    }

    @font-face {
        font-family: yekanbakh;
        font-style: normal;
        font-weight: 700;
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 06 Bold.eot\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 06 Bold.ttf\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 06 Bold.woff\');
    }

    @font-face {
        font-family: yekanbakh;
        font-style: normal;
        font-weight: 500;
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 05 Medium.eot\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 05 Medium.ttf\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 05 Medium.woff\');
    }

    @font-face {
        font-family: yekanbakh;
        font-style: normal;
        font-weight: 400;
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 04 Regular.eot\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 04 Regular.ttf\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 04 Regular.woff\');
    }

    @font-face {
        font-family: yekanbakh;
        font-style: normal;
        font-weight: 300;
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 03 Light.eot\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 03 Light.ttf\');
        src: url(\'' . $get_template_directory_uri . '/assets/fonts/FaNum/Yekan Bakh FaNum 03 Light.woff\');
    }
';

// Unified style variables for consistent, friendly design
$unified_styles = '
    /* Unified CSS Variables */
    :root {
        --border-color: #e5e7eb;
        --border-radius: 12px;
        --border-radius-sm: 8px;
        --bg-light: #f9fafb;
        --bg-lighter: #f3f4f6;
        --text-dark: #374151;
        --text-medium: #6b7280;
        --accent-color: ' . $main_invoice_color . ';
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        direction: rtl;
        font-family: yekanbakh;
        padding: 15px;
        background-color: #fff;
        color: var(--text-dark);
        line-height: 1.6;
    }

    /* Unified Typography */
    h1, h2, .main-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    h3, .section-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        padding-bottom: 6px;
        border-bottom: 2px solid var(--border-color);
    }

    p, .body-text {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-medium);
        margin: 5px 0;
    }

    .small-text {
        font-size: 13px;
        font-weight: 400;
    }

    /* Unified Print Button */
    .print-btn, .print-button {
        display: inline-block;
        margin: 20px auto;
        padding: 12px 24px;
        background-color: var(--accent-color);
        color: #fff;
        border-radius: var(--border-radius);
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
        box-shadow: var(--shadow-sm);
    }

    .print-btn:hover, .print-button:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    @media print {
        .print-btn, .print-button {
            display: none;
        }
    }
';

switch ($type) {
    case 'invoice':
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <title>فاکتور سفارش</title>
            <style>
                <?php echo $common_fonts; ?><?php echo $unified_styles; ?>.invoice-box {
                    max-width: 1500px;
                    border: 1px solid var(--border-color);
                    border-radius: var(--border-radius);
                    padding: 20px;
                    background-color: #fff;
                    box-shadow: var(--shadow-sm);
                }

                .invoice-box table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .invoice-box table td {
                    padding: 12px;
                    vertical-align: top;
                }

                .invoice-box table th {
                    padding: 12px;
                    text-align: center;
                    background-color: var(--bg-light);
                    border: 1px solid var(--border-color);
                    font-size: 14px;
                    font-weight: 600;
                    border-radius: var(--border-radius-sm);
                }

                .invoice-box table tr td {
                    border: 1px solid var(--border-color);
                    text-align: right;
                    font-size: 14px;
                    font-weight: 500;
                }

                .invoice-header {
                    margin-bottom: 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding-bottom: 15px;
                    border-bottom: 2px solid var(--border-color);
                }

                .invoice-header div {
                    display: flex;
                    flex-direction: column;
                }

                .invoice-header h2 {
                    font-size: 22px;
                    font-weight: 700;
                    color: var(--text-dark);
                }

                .invoice-header p {
                    font-size: 14px;
                    font-weight: 500;
                    color: var(--text-medium);
                }

                .bold {
                    font-weight: 700;
                }

                .barcode {
                    text-align: left;
                    padding-left: 10px;
                    align-items: center;
                    gap: 15px;
                }

                .invoice-details {
                    margin-bottom: 20px;
                }

                .invoice-details table {
                    border-collapse: collapse;
                    width: 100%;
                    border-radius: var(--border-radius);
                    overflow: hidden;
                }

                .invoice-details table td,
                .invoice-details table th {
                    padding: 12px;
                    border: 1px solid var(--border-color);
                }

                .description {
                    text-align: right;
                }

                .description th {
                    background-color: var(--bg-lighter);
                    font-size: 14px;
                    font-weight: 600;
                }

                .total-section {
                    text-align: right;
                    margin-top: 20px;
                }

                .total-section td {
                    text-align: left;
                    padding-left: 20px;
                    border: none;
                }

                .footer {
                    text-align: center;
                    margin-top: 25px;
                    padding-top: 20px;
                    border-top: 2px solid var(--border-color);
                }

                .footer p {
                    font-size: 14px;
                    font-weight: 500;
                    color: var(--text-medium);
                }

                .invoice-barcode {
                    width: 120px;
                    height: auto;
                }
            </style>
        </head>

        <body>
            <div class="invoice-box">
                <div class="invoice-header">
                    <div>
                        <h2>فاکتور</h2>
                        <p>شماره سفارش: <?php echo $order->get_order_number(); ?></p>
                        <p>تاریخ ثبت سفارش: <?php echo ishop_jdate('d F Y H:i', strtotime($order->get_date_created())); ?></p>
                        <?php
                        if (ishop_theme_util::get_theme_option('invoice_order_sstatus_activity') == 1) {
                        ?>
                            <p>وضعیت سفارش: <?php echo isset($status_labels[$order_status]) ? $status_labels[$order_status] : $order_status; ?></p>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="barcode">
                        <?php
                        $logo_url = ishop_theme_util::get_theme_option('invoice_logo')['url'];
                        if (!empty($logo_url)) {
                            echo '<img src="' . esc_url($logo_url) . '" Style="height: 45px; width: auto;">';
                        }
                        ?>
                        <?php if (ishop_theme_util::get_theme_option('invoice_barcode_activity') == 1) { ?>
                            <?php
                            $generator = new BarcodeGeneratorPNG();
                            $barcode = $generator->getBarcode($order->get_order_number(), $generator::TYPE_CODE_128);
                            $barcodeBase64 = base64_encode($barcode);
                            ?>
                            <img class="invoice-barcode" src="data:image/png;base64,<?= $barcodeBase64; ?>" alt="Barcode">
                        <?php } ?>
                    </div>
                </div>

                <div class="invoice-details">
                    <table>
                        <tr>
                            <?php
                            $invoice_detail_direction = ishop_theme_util::get_theme_option('invoice_detail_direction');
                            if ($invoice_detail_direction == 'rts') {
                            ?>
                                <th>گیرنده</th>
                                <th>فروشنده</th>
                            <?php
                            } else {
                            ?>
                                <th>فروشنده</th>
                                <th>گیرنده</th>
                            <?php
                            }
                            ?>
                        </tr>
                        <tr>
                            <?php
                            if ($invoice_detail_direction == 'rts') {
                            ?>
                                <td>
                                    خریدار: <?php echo $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(); ?><br>
                                    <?php if (!empty($billing_mellicode)) : ?>
                                        کد ملی: <?php echo $billing_mellicode; ?><br>
                                    <?php endif; ?>
                                    استان: <?php echo $billing_state_title; ?>، شهر: <?php echo $order->get_billing_city(); ?>، کد پستی: <?php echo $order->get_billing_postcode(); ?><br>
                                    آدرس: <?php echo $order->get_billing_address_1(); ?><br>
                                    تلفن: <?php echo $order->get_billing_phone(); ?>
                                </td>
                                <td>
                                    فروشنده: <?= $store_name ?><br>
                                    آدرس: <?= $store_address ?><br>
                                    کد پستی: <?= $store_postcode ?><br>
                                    تلفن: <?= $store_phone ?><br>
                                    ایمیل: <?= $store_email ?>
                                </td>
                            <?php
                            } else {
                            ?>
                                <td>
                                    فروشنده: <?= $store_name ?><br>
                                    آدرس: <?= $store_address ?><br>
                                    کد پستی: <?= $store_postcode ?><br>
                                    تلفن: <?= $store_phone ?><br>
                                    ایمیل: <?= $store_email ?>
                                </td>
                                <td>
                                    خریدار: <?php echo $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(); ?><br>
                                    <?php if (!empty($billing_mellicode)) : ?>
                                        کد ملی: <?php echo $billing_mellicode; ?><br>
                                    <?php endif; ?>
                                    استان: <?php echo $billing_state_title; ?>، شهر: <?php echo $order->get_billing_city(); ?>، کد پستی: <?php echo $order->get_billing_postcode(); ?><br>
                                    آدرس: <?php echo $order->get_billing_address_1(); ?><br>
                                    تلفن: <?php echo $order->get_billing_phone(); ?>
                                </td>
                            <?php
                            }
                            ?>
                        </tr>
                    </table>
                </div>

                <div class="invoice-details">
                    <table>
                        <thead>
                            <tr>
                                <th>ردیف</th>
                                <?php
                                if (ishop_theme_util::get_theme_option('invoice_product_image_activity') == 1) {
                                ?>
                                    <th>تصویر</th>
                                <?php
                                }
                                ?>
                                <?php
                                if (ishop_theme_util::get_theme_option('invoice_product_sku_activity') == 1) {
                                ?>
                                    <th>کد کالا</th>
                                <?php
                                }
                                ?>
                                <th>شرح کالا یا خدمات</th>
                                <th>تعداد</th>
                                <th>مبلغ واحد</th>
                                <th>مبلغ کل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $item_count = 1;
                            foreach ($order->get_items() as $item_id => $item) {
                                $product = $item->get_product();
                                $product_code = $product->get_sku();
                                $product_name = $item->get_name();
                                $quantity = $item->get_quantity();
                                $product_price = $order->get_item_total($item, false);
                                $product_total = $product_price * $quantity;

                                // Get variation attributes if product is a variation
                                $variation_details = '';
                                if ($product && $product->is_type('variation')) {
                                    $attributes = $product->get_variation_attributes();
                                    if (!empty($attributes)) {
                                        $variation_details = '<br><small style="color: #666;">';
                                        $attr_strings = array();
                                        foreach ($attributes as $attr_name => $attr_value) {
                                            $taxonomy = rawurldecode(str_replace('attribute_', '', $attr_name));
                                            if (taxonomy_exists($taxonomy)) {
                                                $term = get_term_by('slug', $attr_value, $taxonomy);
                                                $attr_label = wc_attribute_label($taxonomy);
                                                $attr_strings[] = $attr_label . ': ' . ($term ? $term->name : rawurldecode($attr_value));
                                            } else {
                                                $attr_strings[] = wc_attribute_label($taxonomy) . ': ' . rawurldecode($attr_value);
                                            }
                                        }
                                        $variation_details .= implode(' | ', $attr_strings);
                                        $variation_details .= '</small>';
                                    }
                                }
                            ?>
                                <tr>
                                    <td><?php echo $item_count; ?></td>
                                    <?php
                                    if (ishop_theme_util::get_theme_option('invoice_product_image_activity') == 1) {
                                        // Get correct image for variations
                                        $thumbnail_id = 0;
                                        if ($product && $product->is_type('variation')) {
                                            // Try to get variation image first
                                            $thumbnail_id = $product->get_image_id();
                                            // If variation doesn't have its own image, get parent image
                                            if (!$thumbnail_id) {
                                                $parent_product = wc_get_product($product->get_parent_id());
                                                if ($parent_product) {
                                                    $thumbnail_id = $parent_product->get_image_id();
                                                }
                                            }
                                        } else {
                                            $thumbnail_id = $product->get_image_id();
                                        }
                                        $thumbnail_url = wp_get_attachment_url($thumbnail_id);
                                    ?>
                                        <td><img style="width: 80px; height: 80px; object-fit: cover;" src="<?php echo $thumbnail_url ?>" alt="<?php echo esc_attr($product_name); ?>"></td>
                                    <?php
                                    }
                                    ?>
                                    <?php
                                    if (ishop_theme_util::get_theme_option('invoice_product_sku_activity') == 1) {
                                    ?>
                                        <td><?php echo $product_code ? $product_code : '-'; ?></td>
                                    <?php
                                    }
                                    ?>
                                    <td><?php echo $product_name . $variation_details; ?></td>
                                    <td><?php echo $quantity; ?></td>
                                    <td><?php echo wc_price($product_price); ?></td>
                                    <td><?php echo wc_price($product_total); ?></td>
                                </tr>
                            <?php
                                $item_count++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="total-section">
                    <table>
                        <tr>
                            <td><strong>جمع کل: </strong></td>
                            <td><?php echo wc_price($order->get_total()); ?></td>
                        </tr>
                        <tr>
                            <td><strong>حمل و نقل: </strong></td>
                            <td><?php echo $shipping_method . ' (' . wc_price($shipping_total) . ')'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>روش پرداخت: </strong></td>
                            <td><?php echo $order->get_payment_method_title(); ?></td>
                        </tr>
                        <tr>
                            <td><strong>قیمت نهایی: </strong></td>
                            <td><?php echo wc_price($order->get_total()); ?></td>
                        </tr>
                    </table>
                </div>

                <div class="footer">
                    <p><?php echo ishop_theme_util::get_theme_option('invoice_thankyou_content_invoice'); ?></p>
                    <?php
                    $parsed_url = parse_url(get_bloginfo('url'));
                    $domain = $parsed_url['host'];
                    ?>
                    <p><?php echo $domain; ?></p>
                    <a href="javascript:window.print()" class="print-btn">چاپ فاکتور</a>
                </div>
            </div>
        </body>

        </html>
    <?php
        break;
    case 'label':
    ?>
        <!DOCTYPE html>
        <html lang="fa">

        <head>
            <meta charset="UTF-8">
            <title>برچسب پستی</title>
            <style>
                <?php echo $common_fonts; ?><?php echo $unified_styles; ?>.postal-label-container {
                    max-width: 1100px;
                    margin: auto;
                    border: 1px solid var(--border-color);
                    border-radius: var(--border-radius);
                    padding: 0;
                    position: relative;
                    background-color: #fff;
                    box-shadow: var(--shadow-sm);
                    overflow: hidden;
                }

                .postal-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 15px 20px;
                    border-bottom: 2px solid var(--border-color);
                    background-color: var(--bg-light);
                }

                .postal-header-right {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                }

                .postal-title {
                    font-size: 20px;
                    font-weight: 700;
                    margin: 0;
                    color: var(--text-dark);
                }

                .order-number {
                    font-size: 13px;
                    font-weight: 500;
                    margin-top: 3px;
                    color: var(--text-medium);
                }

                .postal-content {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    grid-template-rows: auto auto;
                }

                .sender-section {
                    grid-column: 2;
                    grid-row: 1;
                    padding: 15px;
                    border-right: 1px solid var(--border-color);
                    border-bottom: 1px solid var(--border-color);
                }

                .receiver-section {
                    grid-column: 1;
                    grid-row: 2;
                    padding: 15px;
                    border-left: 1px solid var(--border-color);
                }

                .postman-label-placeholder {
                    grid-column: 2;
                    grid-row: 2;
                    padding: 15px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    background-color: var(--bg-lighter);
                    border: 2px dashed var(--border-color);
                    margin: 12px;
                    border-radius: var(--border-radius);
                }

                .postman-label-text {
                    font-size: 12px;
                    font-weight: 600;
                    color: var(--text-medium);
                    text-align: center;
                    margin-bottom: 8px;
                }

                .postman-label-icon {
                    font-size: 32px;
                    color: var(--border-color);
                }

                .section-title {
                    font-size: 16px;
                    font-weight: 600;
                    margin-bottom: 10px;
                    padding-bottom: 6px;
                    border-bottom: 2px solid var(--border-color);
                    color: var(--text-dark);
                }

                .address-info {
                    line-height: 1.6;
                    font-size: 13px;
                    font-weight: 500;
                }

                .address-info p {
                    margin: 6px 0;
                }

                .address-info strong {
                    font-weight: 700;
                    color: var(--text-dark);
                }

                .barcode-section {
                    margin-top: 12px;
                    text-align: center;
                    padding-top: 12px;
                    border-top: 1px solid var(--border-color);
                }

                .barcode-section img {
                    max-width: 150px;
                    height: auto;
                }

                .product-list-section {
                    grid-column: 1;
                    grid-row: 1;
                    padding: 15px;
                    border-bottom: 1px solid var(--border-color);
                    overflow-y: auto;
                }

                .product-item {
                    display: flex;
                    gap: 10px;
                    padding: 8px;
                    border-bottom: 1px solid var(--border-color);
                    align-items: center;
                    transition: background-color 0.2s;
                }

                .product-item:last-child {
                    border-bottom: none;
                }

                .product-image {
                    width: 45px;
                    height: 45px;
                    object-fit: cover;
                    border-radius: var(--border-radius-sm);
                    border: 1px solid var(--border-color);
                }

                .product-details {
                    flex: 1;
                    font-size: 12px;
                }

                .product-name {
                    font-weight: 600;
                    color: var(--text-dark);
                    margin-bottom: 3px;
                }

                .product-meta {
                    color: var(--text-medium);
                    font-size: 11px;
                }

                .product-quantity {
                    font-weight: 700;
                    color: var(--text-dark);
                    font-size: 13px;
                    min-width: 30px;
                    text-align: center;
                    background-color: var(--bg-lighter);
                    padding: 6px 10px;
                    border-radius: var(--border-radius-sm);
                }

                .print-button-wrapper {
                    text-align: center;
                    margin-top: 20px;
                }

                @media print {
                    @page {
                        size: A5 landscape;
                        margin: 8mm;
                    }

                    body {
                        padding: 0;
                        margin: 0;
                    }

                    .print-button-wrapper {
                        display: none;
                    }

                    .postal-label-container {
                        border: 1px solid var(--border-color);
                        max-width: 100%;
                        width: 100%;
                        height: auto;
                        page-break-after: avoid;
                        page-break-inside: avoid;
                    }

                    .postal-header {
                        padding: 8px 12px;
                    }

                    .postal-title {
                        font-size: 16px;
                    }

                    .order-number {
                        font-size: 11px;
                    }

                    .postal-header-right img {
                        max-height: 40px !important;
                    }

                    .barcode-section img {
                        max-width: 130px !important;
                    }

                    .postal-content {
                        page-break-inside: avoid;
                    }

                    .sender-section,
                    .receiver-section {
                        padding: 10px;
                    }

                    .product-list-section {
                        padding: 10px;
                    }

                    .section-title {
                        font-size: 13px;
                        margin-bottom: 6px;
                        padding-bottom: 4px;
                    }

                    .address-info {
                        font-size: 10px;
                        line-height: 1.4;
                    }

                    .address-info p {
                        margin: 3px 0;
                    }

                    .product-item {
                        padding: 4px;
                        gap: 6px;
                    }

                    .product-image {
                        width: 35px;
                        height: 35px;
                    }

                    .product-details {
                        font-size: 9px;
                    }

                    .product-meta {
                        font-size: 8px;
                    }

                    .product-quantity {
                        font-size: 11px;
                        padding: 3px 6px;
                    }

                    .postman-label-placeholder {
                        padding: 8px;
                        margin: 8px;
                    }

                    .postman-label-text {
                        font-size: 10px;
                        margin-bottom: 5px;
                    }

                    .postman-label-icon {
                        font-size: 28px;
                    }
                }
            </style>
        </head>

        <body>
            <div class="postal-label-container">

                <div class="postal-header">
                    <div class="postal-header-right">
                        <?php
                        $logo_url = ishop_theme_util::get_theme_option('label_logo')['url'];
                        if (!empty($logo_url)) {
                            echo '<img src="' . esc_url($logo_url) . '" style="height: 50px; width: auto;">';
                        }
                        ?>
                        <div>
                            <h2 class="postal-title">برچسب پستی</h2>
                            <p class="order-number">شماره سفارش: <?php echo $order->get_order_number(); ?></p>
                        </div>
                    </div>
                    <?php if (ishop_theme_util::get_theme_option('label_barcode_activity') == 1) { ?>
                        <div class="barcode-section" style="border: none; padding: 0; margin: 0;">
                            <?php
                            $generator = new BarcodeGeneratorPNG();
                            $barcode = $generator->getBarcode($order->get_order_number(), $generator::TYPE_CODE_128);
                            $barcodeBase64 = base64_encode($barcode);
                            ?>
                            <img src="data:image/png;base64,<?= $barcodeBase64; ?>" alt="Barcode" style="max-width: 180px;">
                        </div>
                    <?php } ?>
                </div>

                <div class="postal-content">

                    <?php
                    $label_detail_direction = ishop_theme_util::get_theme_option('label_detail_direction');
                    if ($label_detail_direction == 'str') {
                    ?>
                        <style>
                            .sender-section {
                                grid-column: 1;
                                grid-row: 2;
                            }

                            .receiver-section {
                                grid-column: 2;
                                grid-row: 1;
                                border-right: 1px solid var(--border-color);
                                border-left: none;
                            }

                            .postman-label-placeholder {
                                grid-column: 2;
                                grid-row: 2;
                            }

                            .product-list-section {
                                grid-column: 1;
                                grid-row: 1;
                            }
                        </style>
                    <?php
                    }
                    ?>

                    <div class="product-list-section"></div>

                    <div class="sender-section">
                        <div class="section-title">فرستنده</div>
                        <div class="address-info">
                            <p><strong>نام:</strong> <?= $store_name ?></p>
                            <p><strong>آدرس:</strong> <?= $store_address ?></p>
                            <p><strong>کد پستی:</strong> <?= $store_postcode ?></p>
                            <p><strong>تلفن:</strong> <?= $store_phone ?></p>
                            <?php if ($store_email) : ?>
                                <p><strong>ایمیل:</strong> <?= $store_email ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="receiver-section">
                        <div class="section-title">گیرنده</div>
                        <div class="address-info">
                            <p><strong>نام:</strong> <?php echo $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(); ?></p>
                            <?php if (!empty($billing_mellicode)) : ?>
                                <p><strong>کد ملی:</strong> <?php echo $billing_mellicode; ?></p>
                            <?php endif; ?>
                            <p><strong>استان:</strong> <?php echo $billing_state_title; ?></p>
                            <p><strong>شهر:</strong> <?php echo $order->get_billing_city(); ?></p>
                            <p><strong>کد پستی:</strong> <?php echo $order->get_billing_postcode(); ?></p>
                            <p><strong>آدرس:</strong> <?php echo $order->get_billing_address_1(); ?></p>
                            <p><strong>تلفن:</strong> <?php echo $order->get_billing_phone(); ?></p>
                        </div>
                        <div class="address-info" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                            <p><strong>روش ارسال:</strong> <?php echo $shipping_method; ?></p>
                            <p><strong>مبلغ کل سفارش:</strong> <?php echo wc_price($order->get_total()); ?></p>
                        </div>
                    </div>

                    <div class="postman-label-placeholder">
                        <div class="postman-label-text">محل چسباندن برچسب پستی</div>
                        <div class="postman-label-text" style="margin-top: 10px; font-size: 12px;">
                            مامور پست برچسب رسمی را در این قسمت نصب می‌کند
                        </div>
                    </div>

                </div>
            </div>

            <div class="print-button-wrapper">
                <a href="javascript:window.print()" class="print-btn">چاپ برچسب پستی</a>
            </div>
        </body>

        </html>

    <?php
        break;
    case 'receipt':
    ?>
        <!DOCTYPE html>
        <html lang="fa">

        <head>
            <meta charset="UTF-8">
            <title>رسید سفارش</title>
            <style>
                <?php echo $common_fonts; ?><?php echo $unified_styles; ?>.container {
                    background-color: white;
                    border: 1px solid var(--border-color);
                    border-radius: var(--border-radius);
                    padding: 25px;
                    width: 400px;
                    margin: 0 auto;
                    box-shadow: var(--shadow-sm);
                }

                .header {
                    text-align: center;
                    padding-bottom: 15px;
                    border-bottom: 2px solid var(--border-color);
                    margin-bottom: 20px;
                }

                .header img {
                    width: 100px;
                    margin-bottom: 12px;
                }

                .header h1 {
                    font-size: 20px;
                    font-weight: 700;
                    margin: 8px 0;
                    color: var(--text-dark);
                }

                .invoice-details,
                .customer-details,
                .item-details,
                .summary {
                    margin-bottom: 20px;
                }

                .invoice-details p,
                .customer-details p,
                .summary p {
                    margin: 6px 0;
                    font-size: 14px;
                    font-weight: 500;
                    color: var(--text-medium);
                }

                .item-details table {
                    width: 100%;
                    border-collapse: collapse;
                    border-radius: var(--border-radius);
                    overflow: hidden;
                }

                .item-details th,
                .item-details td {
                    border: 1px solid var(--border-color);
                    padding: 12px;
                    font-size: 14px;
                }

                .item-details th {
                    background-color: var(--bg-light);
                    font-weight: 600;
                    color: var(--text-dark);
                }

                .item-details td {
                    text-align: center;
                    color: var(--text-medium);
                }

                .footer {
                    text-align: center;
                    margin-top: 25px;
                    padding-top: 20px;
                    border-top: 2px solid var(--border-color);
                    font-size: 14px;
                    color: var(--text-medium);
                }
            </style>
        </head>

        <body>

            <?php
            // Get order details
            $order_date = $order->get_date_created()->date('Y/m/d');
            $order_number = $order->get_order_number();
            $billing_name = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
            $billing_address = $order->get_billing_address_1();
            $billing_city = $order->get_billing_city();
            $billing_postcode = $order->get_billing_postcode();
            $billing_phone = $order->get_billing_phone();
            $items = $order->get_items();
            $total_amount = $order->get_total();
            $shipping_method = $order->get_shipping_method();
            $payment_method = $order->get_payment_method_title();
            ?>
            <div class="container">
                <div class="header">
                    <?php
                    $logo_url = ishop_theme_util::get_theme_option('receipt_logo')['url'];
                    if (!empty($logo_url)) {
                        echo '<img src="' . esc_url($logo_url) . '" Style="height: 45px; width: auto;">';
                    }
                    ?>
                    <?php if (ishop_theme_util::get_theme_option('receipt_barcode_activity') == 1) { ?>
                        <div class="barcode">
                            <?php
                            $generator = new BarcodeGeneratorPNG();
                            $barcode = $generator->getBarcode($order->get_order_number(), $generator::TYPE_CODE_128);
                            $barcodeBase64 = base64_encode($barcode);
                            ?>
                            <img src="data:image/png;base64,<?= $barcodeBase64; ?>" alt="Barcode">
                        </div>
                    <?php } ?>
                    <h1><?php echo get_bloginfo('name'); ?></h1>
                    <p>شماره فاکتور: <?php echo $order_number; ?> - تاریخ: <?php echo $order_date; ?></p>
                </div>

                <div class="customer-details">
                    <p><strong>خریدار:</strong> <?php echo $billing_name; ?></p>
                    <?php if (!empty($billing_mellicode)) : ?>
                        <p><strong>کد ملی:</strong> <?php echo $billing_mellicode; ?></p>
                    <?php endif; ?>
                    <p><strong>نشانی:</strong> <?php echo $billing_address . ', ' . $billing_city; ?></p>
                    <p><strong>کد پستی:</strong> <?php echo $billing_postcode; ?></p>
                    <p><strong>تلفن:</strong> <?php echo $billing_phone; ?></p>
                </div>

                <div class="item-details">
                    <table>
                        <thead>
                            <tr>
                                <th>عنوان</th>
                                <th>تعداد</th>
                                <th>مبلغ واحد</th>
                                <th>مبلغ کل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item_id => $item) :
                                $product = $item->get_product();
                                $product_name = $item->get_name();
                                $product_quantity = $item->get_quantity();
                                $product_total = $item->get_total();
                                $product_unit_price = $product_total / $product_quantity;

                                // Get variation attributes if product is a variation
                                $variation_details = '';
                                if ($product && $product->is_type('variation')) {
                                    $attributes = $product->get_variation_attributes();
                                    if (!empty($attributes)) {
                                        $variation_details = '<br><small style="color: #666; font-size: 11px;">';
                                        $attr_strings = array();
                                        foreach ($attributes as $attr_name => $attr_value) {
                                            $taxonomy = rawurldecode(str_replace('attribute_', '', $attr_name));
                                            if (taxonomy_exists($taxonomy)) {
                                                $term = get_term_by('slug', $attr_value, $taxonomy);
                                                $attr_label = wc_attribute_label($taxonomy);
                                                $attr_strings[] = $attr_label . ': ' . ($term ? $term->name : rawurldecode($attr_value));
                                            } else {
                                                $attr_strings[] = wc_attribute_label($taxonomy) . ': ' . rawurldecode($attr_value);
                                            }
                                        }
                                        $variation_details .= implode(' | ', $attr_strings);
                                        $variation_details .= '</small>';
                                    }
                                }
                            ?>
                                <tr>
                                    <td><?php echo $product_name . $variation_details; ?></td>
                                    <td><?php echo $product_quantity; ?></td>
                                    <td><?php echo wc_price($product_unit_price); ?></td>
                                    <td><?php echo wc_price($product_total); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3"><strong>جمع:</strong></td>
                                <td><?php echo wc_price($total_amount); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="summary">
                    <p><strong>حمل و نقل:</strong> <?php echo $shipping_method; ?></p>
                    <p><strong>روش پرداخت:</strong> <?php echo $payment_method; ?></p>
                    <p><strong>قیمت نهایی:</strong> <?php echo wc_price($total_amount); ?></p>
                </div>

                <div class="footer">
                    <p><?php echo ishop_theme_util::get_theme_option('invoice_thankyou_content_receipt'); ?></p>
                    <?php
                    $parsed_url = parse_url(get_bloginfo('url'));
                    $domain = $parsed_url['host'];
                    ?>
                    <p><?php echo $domain; ?></p>
                </div>

                <a href="javascript:window.print()" class="print-button">پرینت رسید</a>
            </div>

        </body>

        </html>
    <?php
        break;
    case 'warehouse':
        // Check if warehouse data is available
        if (!isset($aggregated_products) || empty($aggregated_products)) {
            exit;
        }
    ?>
        <!DOCTYPE html>
        <html lang="fa">

        <head>
            <meta charset="UTF-8">
            <title>لیست تجمیعی انبار</title>
            <style>
                <?php echo $common_fonts; ?><?php echo $unified_styles; ?>.invoice-box {
                    max-width: 1500px;
                    border: 1px solid #9f9f9f;
                    border-radius: 10px;
                    padding: 15px;
                }

                .invoice-box table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .invoice-box table td {
                    padding: 10px;
                    vertical-align: top;
                }

                .invoice-box table th {
                    padding: 10px;
                    text-align: center;
                    background-color: #f7f7f7;
                    border: 1px solid #bbb;
                    font-size: 14px;
                }

                .invoice-box table tr td {
                    border: 1px solid #bbb;
                    text-align: right;
                    font-size: 13px;
                    font-weight: 600;
                }

                .invoice-header {
                    margin-bottom: 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    height: min-content;
                    width: 100%;
                }

                .invoice-header div {
                    display: flex;
                    flex-direction: column;
                }

                .invoice-header h2 {
                    font-size: 20px;
                    font-weight: 900;
                    color: #f59e0b;
                }

                .invoice-header p {
                    font-size: 13px;
                    font-weight: 500;
                }

                .bold {
                    font-weight: bold;
                }

                .barcode {
                    text-align: left;
                    padding-left: 10px;
                    align-items: center;
                    gap: 15px;
                }

                .invoice-details {
                    margin-bottom: 15px;
                }

                .invoice-details table {
                    border-collapse: collapse;
                    width: 100%;
                }

                .invoice-details table td,
                .invoice-details table th {
                    padding: 8px;
                    border: 1px solid #bbb;
                }

                .description {
                    text-align: right;
                }

                .description th {
                    background-color: #f4f4f4;
                    font-size: 14px;
                }

                .footer {
                    text-align: center;
                    margin-top: 20px;
                }

                .footer p {
                    font-size: 13px;
                    font-weight: 500;
                }

                .print-btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    background-color: <?= $main_invoice_color ?>;
                    color: #fff;
                    border-radius: 5px;
                    cursor: pointer;
                    text-decoration: none;
                }

                .print-btn:hover {
                    background-color: <?= $main_invoice_color ?>;
                }

                .orders-info {
                    background: #fef3c7;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 15px;
                    border: 1px solid #f59e0b;
                }

                .orders-info h3 {
                    font-size: 16px;
                    font-weight: 700;
                    margin-bottom: 10px;
                    color: #92400e;
                }

                .orders-info p {
                    font-size: 13px;
                    font-weight: 500;
                    line-height: 1.8;
                }

                @media print {
                    .print-btn {
                        display: none;
                    }
                }
            </style>
        </head>

        <body>
            <div class="invoice-box">
                <!-- Header -->
                <div class="invoice-header">
                    <div>
                        <h2>لیست تجمیعی انبار</h2>
                        <p>تاریخ: <?php echo ishop_jdate('d F Y H:i'); ?></p>
                        <p>تعداد سفارشات: <?php echo $total_orders; ?> سفارش</p>
                    </div>
                    <div class="barcode">
                        <?php
                        $logo_url = ishop_theme_util::get_theme_option('invoice_logo')['url'];
                        if (!empty($logo_url)) {
                            echo '<img src="' . esc_url($logo_url) . '" style="height: 45px; width: auto;">';
                        }
                        ?>
                    </div>
                </div>

                <!-- Orders Information -->
                <div class="orders-info">
                    <h3>📦 شماره سفارشات</h3>
                    <p><?php echo implode(' - ', $order_numbers); ?></p>
                </div>

                <!-- Seller Information -->
                <div class="invoice-details">
                    <table>
                        <tr>
                            <th>فروشنده</th>
                        </tr>
                        <tr>
                            <td>
                                فروشنده: <?= $store_name ?><br>
                                <?php
                                $store_address = ishop_theme_util::get_theme_option('invoice_shop_address');
                                $store_postcode = ishop_theme_util::get_theme_option('invoice_shop_zipcode');
                                $store_phone = ishop_theme_util::get_theme_option('invoice_shop_phone');
                                ?>
                                آدرس: <?= $store_address ?><br>
                                کد پستی: <?= $store_postcode ?><br>
                                تلفن: <?= $store_phone ?>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Products Table -->
                <div class="invoice-details">
                    <table>
                        <thead>
                            <tr>
                                <th width="50">ردیف</th>
                                <th>نام محصول</th>
                                <th width="100">تعداد کل</th>
                                <th width="150">یادداشت</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $row_num = 1;
                            foreach ($aggregated_products as $product) :
                            ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $row_num; ?></td>
                                    <td><?php echo esc_html($product['name']); ?></td>
                                    <td style="text-align: center; font-weight: 700; color: #f59e0b;">
                                        <?php echo $product['quantity']; ?> عدد
                                    </td>
                                    <td style="background-color: #f9fafb;"></td>
                                </tr>
                            <?php
                                $row_num++;
                            endforeach;
                            ?>
                            <tr style="background-color: #fef3c7;">
                                <td colspan="2" style="text-align: left; font-weight: 700;">
                                    مجموع تعداد محصولات:
                                </td>
                                <td style="text-align: center; font-weight: 700; color: #f59e0b;">
                                    <?php
                                    $total_quantity = 0;
                                    foreach ($aggregated_products as $product) {
                                        $total_quantity += $product['quantity'];
                                    }
                                    echo $total_quantity . ' عدد';
                                    ?>
                                </td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="footer">
                    <p>این لیست برای استفاده انبار و آماده‌سازی محصولات تهیه شده است.</p>
                    <p>تمامی محصولات باید با دقت بررسی و بسته‌بندی شوند.</p>
                </div>

                <!-- Print Button -->
                <div style="text-align: center;">
                    <a href="javascript:window.print()" class="print-btn">چاپ لیست تجمیعی</a>
                </div>
            </div>
        </body>

        </html>
<?php
        break;
    default:
        break;
}

?>