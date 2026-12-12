<?php
$product_id = get_query_var('product_id');
$timer = get_query_var('timer');

$product = wc_get_product($product_id);
$is_on_sale = $product && $product->is_on_sale();
$credit_purchase = $product ? $product->get_meta('_credit_purchase') : '';
$has_badges = $is_on_sale || $credit_purchase === 'yes';
?>

<div class="product-special-vertical--inner">
    <div class="product-special-vertical--detail">
        <?php if ($has_badges) { ?>
        <div class="product-special-vertical--detail-badges">
            <?php if ($is_on_sale) { ?>
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0.859375" y="0.853516" width="30.5" height="30.5" rx="10" fill="white" />
                <path d="M23.9219 8.82617L8.29654 24.4515" stroke="<?php echo ishop_global_first_color ?>" stroke-width="4" stroke-linecap="round" />
                <circle cx="22.2175" cy="23.03" r="3.03" fill="<?php echo ishop_global_first_color ?>" />
                <circle cx="9.405" cy="9.53" r="3.03" fill="<?php echo ishop_global_first_color ?>" />
            </svg>
            <?php } ?>
            <?php
            if ($credit_purchase === 'yes') {
            ?>
                <svg width="86" height="39" viewBox="0 0 86 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.875 8.85352H70.625C73.0865 8.85352 74.8801 8.85411 76.2991 8.95573C77.7086 9.05665 78.6717 9.25351 79.4817 9.60782C81.5566 10.5154 83.2131 12.1719 84.1207 14.2468C84.475 15.0568 84.6719 16.0199 84.7728 17.4294C84.8744 18.8485 84.875 20.642 84.875 23.1035C84.875 25.565 84.8744 27.3586 84.7728 28.7776C84.6719 30.1871 84.475 31.1502 84.1207 31.9603C83.2131 34.0352 81.5566 35.6916 79.4817 36.5992C78.6717 36.9535 77.7086 37.1504 76.2991 37.2513C74.8801 37.3529 73.0865 37.3535 70.625 37.3535H15.875C13.4135 37.3535 11.6199 37.3529 10.2009 37.2513C8.7914 37.1504 7.8283 36.9535 7.01826 36.5992C4.94336 35.6916 3.28689 34.0352 2.37931 31.9603C2.02499 31.1502 1.82814 30.1871 1.72721 28.7776C1.6256 27.3586 1.625 25.565 1.625 23.1035C1.625 20.642 1.6256 18.8485 1.72721 17.4294C1.82814 16.0199 2.02499 15.0568 2.37931 14.2468C3.28689 12.1719 4.94336 10.5154 7.01826 9.60782C7.8283 9.25351 8.7914 9.05665 10.2009 8.95573C11.6199 8.85411 13.4135 8.85352 15.875 8.85352Z" fill="<?php echo ishop_global_first_color ?>" stroke="white" stroke-width="2" />
                    <path d="M17.9813 7.85352H76.625V28.4997L14.75 27.5622L17.9813 7.85352Z" fill="<?php echo ishop_global_first_color ?>" />
                    <path d="M25.4257 10.1455H27.7109C27.9863 10.1455 28.2382 10.0781 28.4667 9.94336C28.7011 9.80859 28.8857 9.62402 29.0204 9.38965C29.1611 9.15527 29.2314 8.90039 29.2314 8.625C29.2314 8.34961 29.1611 8.09766 29.0204 7.86914C28.8857 7.63477 28.7011 7.4502 28.4667 7.31543C28.2382 7.18066 27.9863 7.11328 27.7109 7.11328H25.6366V4.74902H27.7109C28.414 4.74902 29.0614 4.9248 29.6532 5.27637C30.245 5.62207 30.7138 6.09082 31.0595 6.68262C31.4111 7.27441 31.5868 7.92188 31.5868 8.625C31.5868 8.90039 31.6542 9.15527 31.789 9.38965C31.9296 9.62402 32.1171 9.80859 32.3515 9.94336C32.5859 10.0781 32.8407 10.1455 33.1161 10.1455L33.5292 11.3848L33.1161 12.501C32.5888 12.501 32.0907 12.3984 31.622 12.1934C31.1532 11.9824 30.7489 11.6924 30.4091 11.3232C30.0693 11.6924 29.665 11.9824 29.1962 12.1934C28.7333 12.3984 28.2382 12.501 27.7109 12.501H25.4257V10.1455Z" fill="white" />
                    <path d="M32.6946 12.501L32.3343 11.332L32.721 10.1455H32.7561C33.0315 10.1455 33.2835 10.0781 33.512 9.94336C33.7405 9.80859 33.9222 9.62402 34.0569 9.38965C34.1917 9.15527 34.2591 8.90039 34.2591 8.625V5.51367L36.6321 4.9248V8.625C36.6321 9.32227 36.4563 9.96973 36.1048 10.5674C35.7591 11.1592 35.2874 11.6309 34.6897 11.9824C34.0979 12.3281 33.4534 12.501 32.7561 12.501H32.6946ZM35.261 16.1748H30.8577V14.3027H35.261V16.1748Z" fill="white" />
                    <path d="M36.6149 14.8828L38.2584 13.7842V5.52246L40.6315 4.9248V15.041L37.9245 16.8516L36.6149 14.8828ZM42.1344 12.501C41.6774 12.501 41.2204 12.3252 40.7633 11.9736C40.3122 11.6221 39.9401 11.1826 39.6471 10.6553C39.36 10.1221 39.2164 9.61523 39.2164 9.13477L40.6315 8.625C40.6315 8.90039 40.6989 9.15527 40.8336 9.38965C40.9684 9.61816 41.15 9.80273 41.3786 9.94336C41.6071 10.0781 41.859 10.1455 42.1344 10.1455L42.5475 11.332L42.1344 12.501Z" fill="white" />
                    <path d="M41.3525 11.332L41.7744 10.1455H45.0176L45.4395 11.3496L45.0176 12.501H41.7744L41.3525 11.332Z" fill="white" />
                    <path d="M44.2445 11.332L44.6664 10.1455H47.9095L48.3314 11.3496L47.9095 12.501H44.6664L44.2445 11.332Z" fill="white" />
                    <path d="M47.1364 11.332L47.5583 10.1455H50.8015L51.2234 11.3496L50.8015 12.501H47.5583L47.1364 11.332Z" fill="white" />
                    <path d="M50.0284 11.332L50.4503 10.1455H53.6934L54.1153 11.3496L53.6934 12.501H50.4503L50.0284 11.332Z" fill="white" />
                    <path d="M52.9204 11.332L53.3422 10.1455H56.5854L57.0073 11.3496L56.5854 12.501H53.3422L52.9204 11.332Z" fill="white" />
                    <path d="M55.8123 11.332L56.2342 10.1455H59.4773L59.8992 11.3496L59.4773 12.501H56.2342L55.8123 11.332Z" fill="white" />
                    <path d="M58.7043 11.332L59.1261 10.1455H62.3693L62.7912 11.3496L62.3693 12.501H59.1261L58.7043 11.332Z" fill="white" />
                    <path d="M61.5962 11.332L62.0181 10.1455H65.2613L65.6831 11.3496L65.2613 12.501H62.0181L61.5962 11.332Z" fill="white" />
                    <path d="M64.4882 11.332L64.91 10.1455H71.3964V8.625C71.3964 8.34961 71.329 8.09766 71.1942 7.86914C71.0595 7.63477 70.8749 7.4502 70.6405 7.31543C70.412 7.18066 70.16 7.11328 69.8847 7.11328H66.1932L66.7645 4.75781H69.8847C70.5878 4.75781 71.2352 4.93066 71.827 5.27637C72.4247 5.62207 72.8964 6.09082 73.2421 6.68262C73.5936 7.27441 73.7694 7.92188 73.7694 8.625V12.501H64.91L64.4882 11.332ZM67.538 1.03125H69.5682V2.94727H67.538V1.03125Z" fill="white" />
                    <path d="M28.5645 27.501C27.9141 27.501 27.3135 27.3398 26.7627 27.0176C26.2119 26.6895 25.7725 26.25 25.4443 25.6992C25.1221 25.1484 24.9609 24.5479 24.9609 23.8975C24.9609 23.2471 25.1221 22.6494 25.4443 22.1045C25.7725 21.5537 26.2119 21.1172 26.7627 20.7949C27.3135 20.4727 27.9141 20.3115 28.5645 20.3115H33.4863L33.3281 20.8564C33.0117 21.9463 32.8359 22.5498 32.8008 22.667H28.5645C28.3418 22.667 28.1338 22.7227 27.9404 22.834C27.7529 22.9453 27.6035 23.0947 27.4922 23.2822C27.3809 23.4697 27.3252 23.6748 27.3252 23.8975C27.3252 24.126 27.3809 24.3369 27.4922 24.5303C27.6035 24.7178 27.7529 24.8672 27.9404 24.9785C28.1338 25.0898 28.3418 25.1455 28.5645 25.1455H36.9053V27.501H28.5645Z" fill="white" />
                    <path d="M37.4945 29.8828L39.138 28.7842V20.5225L41.5111 19.9248V30.041L38.8041 31.8516L37.4945 29.8828Z" fill="white" />
                    <path d="M43.1374 17.6396L45.5017 16.9629V25.1455H46.9519L47.3738 26.332L46.9519 27.501H43.1374V17.6396Z" fill="white" />
                    <path d="M46.5655 27.501L46.1788 26.332L46.5743 25.1455H46.6007C46.8761 25.1455 47.128 25.0781 47.3565 24.9434C47.5909 24.8086 47.7755 24.624 47.9102 24.3896C48.0509 24.1553 48.1212 23.9004 48.1212 23.625V20.5137L50.4766 19.9248V23.625C50.4766 23.9004 50.544 24.1553 50.6788 24.3896C50.8136 24.624 50.9952 24.8086 51.2237 24.9434C51.4581 25.0781 51.713 25.1455 51.9884 25.1455L52.4102 26.332L51.9884 27.501C51.4669 27.501 50.9688 27.3984 50.4942 27.1934C50.0255 26.9824 49.627 26.6924 49.2989 26.3232C48.9591 26.6924 48.5548 26.9824 48.086 27.1934C47.6231 27.3984 47.128 27.501 46.6007 27.501H46.5655ZM45.9591 29.3115H47.9893V31.2275H45.9591V29.3115Z" fill="white" />
                    <path d="M51.2153 26.332L51.6371 25.1455H54.8803L55.3022 26.3496L54.8803 27.501H51.6371L51.2153 26.332Z" fill="white" />
                    <path d="M54.1072 26.332L54.5291 25.1455H57.7723L58.1941 26.3496L57.7723 27.501H54.5291L54.1072 26.332Z" fill="white" />
                    <path d="M57.3859 27.501L56.9992 26.332L57.3947 25.1455H57.4211C57.6964 25.1455 57.9484 25.0781 58.1769 24.9434C58.4113 24.8086 58.5959 24.624 58.7306 24.3896C58.8713 24.1553 58.9416 23.9004 58.9416 23.625V20.5137L61.297 19.9248V23.625C61.297 23.9004 61.3644 24.1553 61.4992 24.3896C61.6339 24.624 61.8156 24.8086 62.0441 24.9434C62.2785 25.0781 62.5334 25.1455 62.8088 25.1455L63.2306 26.332L62.8088 27.501C62.2873 27.501 61.7892 27.3984 61.3146 27.1934C60.8459 26.9824 60.4474 26.6924 60.1193 26.3232C59.7795 26.6924 59.3752 26.9824 58.9064 27.1934C58.4435 27.3984 57.9484 27.501 57.4211 27.501H57.3859ZM57.0695 16.2246H61.4728V18.0967H57.0695V16.2246Z" fill="white" />
                    <path d="M62.0357 26.332L62.4575 25.1455H63.6441V23.625C63.6441 22.9277 63.8169 22.2832 64.1626 21.6914C64.5142 21.0938 64.9859 20.6221 65.5777 20.2764C66.1753 19.9307 66.8257 19.7578 67.5288 19.7578H69.8316V22.1133H67.5288C67.2534 22.1133 67.0015 22.1807 66.773 22.3154C66.5445 22.4502 66.3628 22.6348 66.228 22.8691C66.0933 23.0977 66.0259 23.3496 66.0259 23.625V25.1455H70.0161V27.501H62.4575L62.0357 26.332Z" fill="white" />
                    <path d="M71.4052 17.6572L73.7694 17.0684L73.7782 27.501H71.4052V17.6572Z" fill="white" />
                    <path d="M14.7516 0.832031H22L18.8727 16.9895C18.3929 19.4687 16.2224 21.2593 13.6972 21.2593H10.7979L14.7516 0.832031Z" fill="white" />
                    <path d="M17.2671 27.3269C17.2671 29.5796 15.4409 31.4058 13.1882 31.4058C10.9355 31.4058 9.10938 29.5796 9.10938 27.3269C9.10938 25.0742 10.9355 23.248 13.1882 23.248C15.4409 23.248 17.2671 25.0742 17.2671 27.3269Z" fill="white" />
                </svg>
            <?php
            }
            ?>
        </div>
        <?php } ?>
        <div class="product-special-vertical--detail-title">
            <a href="<?= get_the_permalink($product_id) ?>"><?= get_the_title($product_id) ?></a>
        </div>
        <div class="product-special-vertical--detail-price">
            <?= $product->get_price_html() ?>
        </div>
        <?php if ($is_on_sale) { ?>
        <div class="product-special-vertical--detail-timer" data-product-id="<?php echo $product_id; ?>">
            <div class="product-special-vertical--detail-timer-title">فرصــت‌ بـــاقی‌مانــده‌ خریـــد‌ شـــگفت‌ انـــــگیــزت</div>
            <div class="product-special-vertical--detail-timer-wrapper" data-sale-end="<?php echo get_post_meta($product_id, '_sale_price_dates_to', true) ? get_post_meta($product_id, '_sale_price_dates_to', true) : ''; ?>">
                <span class="product-special-vertical--detail-timer--second2">0</span>
                <span class="product-special-vertical--detail-timer--second1">0</span>
                <span class="product-special-vertical--detail-timer--seperator">:</span>
                <span class="product-special-vertical--detail-timer--minute2">0</span>
                <span class="product-special-vertical--detail-timer--minute1">0</span>
                <span class="product-special-vertical--detail-timer--seperator">:</span>
                <span class="product-special-vertical--detail-timer--hour2">0</span>
                <span class="product-special-vertical--detail-timer--hour1">0</span>
                <span class="product-special-vertical--detail-timer--seperator">:</span>
                <span class="product-special-vertical--detail-timer--day2">0</span>
                <span class="product-special-vertical--detail-timer--day1">0</span>
            </div>
        </div>
        <?php } ?>

    </div>
    <div class="product-special-vertical--image">
        <a href="<?= get_the_permalink($product_id) ?>">
            <?php
            if (get_post_meta($product_id, '_installment_purchase', true) == 'yes') {
            ?>
                <div class="product-special-vertical--image-installment">
                    <div class="product-special-vertical--image-installment-image">
                        <img src="<?= ishop_theme_util::get_theme_option('product_card_partpay_image')['url'] ?>" alt="">
                    </div>
                </div>
            <?php
            }
            $thumbnail_id = get_post_thumbnail_id($product_id);
            echo wp_get_attachment_image($thumbnail_id);
            ?>
        </a>
        <?php
        if ($product->managing_stock() && $product->is_type('simple')) {
            $initial_stock = get_post_meta($product->get_id(), '_initial_stock_quantity', true);
            $current_stock = $product->get_stock_quantity();

            if (empty($initial_stock)) {
                $initial_stock = $current_stock;
            }

            $total_sold = $initial_stock - $current_stock;

            $total_quantity = $initial_stock;
            $percentage_sold = ($total_quantity > 0) ? ($total_sold / $total_quantity) * 100 : 0;

        ?>
            <div class="product-special-vertical--stock">
                <span class="product-special-vertical--stock-exist"><?= $current_stock ?></span>
                <div class="product-special-vertical--stock-proggress">
                    <div class="product-special-vertical--stock-proggress-title">
                        <span class="product-special-vertical--stock-proggress-title--exist">عددباقی‌مانده</span>
                        <span class="product-special-vertical--stock-proggress-title--soldout"><?= $total_sold ?> فروخته‌شده</span>
                    </div>
                    <div class="product-special-vertical--stock-proggress-bars">
                        <div class="product-special-vertical--stock-proggress-bars--exist" style="width: <?= $percentage_sold ?>%; min-width: 10px;"></div>
                        <div class="product-special-vertical--stock-proggress-bars--soldout" style="width: <?= 100 - $percentage_sold ?>%;"></div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>
