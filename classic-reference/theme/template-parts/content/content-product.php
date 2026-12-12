<?php
$product_id = get_query_var('product_id') ? get_query_var('product_id') : get_the_ID();
$extra_class = get_query_var('extra_class') ? get_query_var('extra_class') : '';
$adjust_post_per_view = get_query_var('slide_count') ? get_query_var('slide_count') : 4;
$adjust_post_per_view_quantity = ($adjust_post_per_view >= 5) ? 'product-card--actions-addtocart-wrapper--miniquantity' : '';
$product = wc_get_product($product_id);
?>

<?php do_action('ishop_product_card_wrapper_before'); ?>

<div class="product-card-wrapper <?= $adjust_post_per_view_quantity ?> <?= $extra_class ?>">
    <div class="product-card-inner">
        <div class="product-card--image">
            <?php do_action('ishop_product_card_image_before'); ?>
            <a href="<?= get_the_permalink($product_id) ?>">
                <?php
                if (has_post_thumbnail($product_id)) {
                    echo get_the_post_thumbnail($product_id, 'medium');
                } else {
                    echo '<img src="' . theme_assets . '/img/empty-images/Product-no-thumb.png">';
                }
                ?>
            </a>
            <?php do_action('ishop_product_card_image_after'); ?>
        </div>
        <?php do_action('ishop_product_card_title_before'); ?>
        <div class="product-card--title">
            <a href="<?= get_the_permalink($product_id) ?>"><?= get_the_title($product_id) ?></a>
        </div>
        <?php do_action('ishop_product_card_title_after'); ?>
        <div class="product-card--detail">
            <div class="product-card--detail-stock">
                <?php echo wc_get_stock_html($product); ?>
            </div>
            <div class="product-card--detail-rating">
                <?php
                $single_product_display_rating_activity = ishop_theme_util::get_theme_option('single_product_display_rating_activity');
                if ($single_product_display_rating_activity) {
                ?>
                    <span><?= wc_format_decimal($product->get_average_rating(), 1) ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="12" viewBox="0 0 11 12" fill="none">
                        <path d="M6.53155 1.27126L7.47191 3.16459C7.59862 3.42643 7.93875 3.67484 8.22553 3.72856L9.92618 4.01054C11.0133 4.19182 11.2667 4.98406 10.4864 5.7763L9.15922 7.11237C8.93913 7.33393 8.81242 7.77033 8.88578 8.08589L9.26592 9.73751C9.56604 11.04 8.87244 11.5503 7.73201 10.8654L6.13807 9.91207C5.85129 9.73751 5.37111 9.73751 5.08433 9.91207L3.49039 10.8654C2.34996 11.5436 1.65636 11.04 1.95648 9.73751L2.33662 8.08589C2.39664 7.76362 2.26993 7.32721 2.04984 7.10565L0.722673 5.76959C-0.0576241 4.98406 0.195806 4.19182 1.28289 4.00383L2.98353 3.72184C3.27031 3.67484 3.61044 3.41972 3.73715 3.15787L4.67751 1.26455C5.19104 0.244034 6.01802 0.244034 6.53155 1.27126Z" fill="#DB9521" />
                    </svg>
                <?php
                }
                ?>
            </div>
        </div>
        <?php do_action('ishop_product_card_actions_before'); ?>
        <div class="product-card--actions">
            <div class="product-card--actions-addtocart">
                <?php
                if ($product->is_in_stock() && $product->is_purchasable()) {
                    $display_product_actions = true;
                } else {
                    $display_product_actions = false;
                }
                ?>
                <?php
                $product_card_partpay_activity = ishop_theme_util::get_theme_option('product_card_partpay_activity');
                if ($display_product_actions && $adjust_post_per_view <= 4 && $product_card_partpay_activity == 1 && (empty($args['is_collection_slider']) || $adjust_post_per_view < 4)) {
                    if (get_post_meta($product_id, '_installment_purchase', true) == 'yes') {
                ?>
                        <div class="product-card--actions-installment">
                            <div class="product-card--actions-installment-image">
                                <img src="<?= ishop_theme_util::get_theme_option('product_card_partpay_image')['url'] ?>" alt="">
                            </div>
                            <div class="product-card--actions-installment-text">
                                <?= ishop_theme_util::get_theme_option('product_card_partpay_text') ?>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
                <?php
                if ($display_product_actions) {
                ?>
                    <div class="product-card--actions-addtocart-wrapper">
                        <?php
                        if ($product->is_type('simple') && ishop_theme_util::get_theme_option('post_atc_activity') == 1 && ishop_theme_util::get_theme_option('ajax_add_to_cart_activity') == 1) {

                            $args = apply_filters('woocommerce_quantity_input_args', array(
                                'input_name'  => 'quantity',
                                'input_value' => 1,
                                'max_value'   => $product->get_max_purchase_quantity(),
                                'min_value'   => $product->get_min_purchase_quantity(),
                                'step'        => 1,
                            ), $product);

                            // Check if product is already in cart
                            $in_cart = false;
                            $cart_quantity = 0;

                            if (WC()->cart) {
                                foreach (WC()->cart->get_cart() as $cart_item) {
                                    if ($cart_item['product_id'] == $product_id) {
                                        $in_cart = true;
                                        $cart_quantity = $cart_item['quantity'];
                                        break;
                                    }
                                }
                            }
                        ?>
                            <button type="button"
                                class="ishop_custom_ajax_add_to_cart product-card--actions-addtocart-ajax"
                                data-product_id="<?= esc_attr($product_id) ?>"
                                style="<?= $in_cart ? 'display: none;' : '' ?><?= ($adjust_post_per_view > 5) ? 'padding: 10px !important;' : '' ?>">
                                <?php echo ($adjust_post_per_view > 5) ? '<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none"><path d="M2.78906 2.58398H4.52907C5.60907 2.58398 6.45906 3.51398 6.36906 4.58398L5.53906 14.544C5.39906 16.174 6.68906 17.574 8.32906 17.574H18.9791C20.4191 17.574 21.6791 16.394 21.7891 14.964L22.3291 7.46399C22.4491 5.80399 21.1891 4.45398 19.5191 4.45398H6.60907" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.0391 22.584C17.7294 22.584 18.2891 22.0243 18.2891 21.334C18.2891 20.6436 17.7294 20.084 17.0391 20.084C16.3487 20.084 15.7891 20.6436 15.7891 21.334C15.7891 22.0243 16.3487 22.584 17.0391 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.03906 22.584C9.72942 22.584 10.2891 22.0243 10.2891 21.334C10.2891 20.6436 9.72942 20.084 9.03906 20.084C8.34871 20.084 7.78906 20.6436 7.78906 21.334C7.78906 22.0243 8.34871 22.584 9.03906 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.78906 8.58398H21.7891" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>' : 'افزودن به سبد' ?>
                            </button>
                            <div class="ishop_custom_quantity_wrapper product-card--actions-addtocart-quantity" <?= !$in_cart ? 'style="display: none;"' : '' ?>>
                                <button type="button" class="ishop_custom_quantity_plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M4.10742 7.96094H11.6074" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7.85742 11.7109V4.21094" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <input
                                    type="number"
                                    class="ishop_custom_quantity_input"
                                    value="<?= $in_cart ? $cart_quantity : esc_attr($args['input_value']) ?>"
                                    min="<?= esc_attr($args['min_value']) ?>"
                                    max="<?= esc_attr($args['max_value']) ?>"
                                    step="<?= esc_attr($args['step']) ?>"
                                    data-product_id="<?= esc_attr($product_id) ?>"
                                    inputmode="numeric"
                                    autocomplete="off">
                                <button type="button" class="ishop_custom_quantity_minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M4.10742 7.96094H11.6074" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        <?php
                        } else {
                        ?>
                            <a href="<?= get_the_permalink($product_id) ?>" class="product-card--actions-addtocart-link" style="<?= ($adjust_post_per_view > 5) ? 'padding: 10px !important;' : '' ?>">
                                <?php echo ($adjust_post_per_view > 5) ? '<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none"><path d="M2.78906 2.58398H4.52907C5.60907 2.58398 6.45906 3.51398 6.36906 4.58398L5.53906 14.544C5.39906 16.174 6.68906 17.574 8.32906 17.574H18.9791C20.4191 17.574 21.6791 16.394 21.7891 14.964L22.3291 7.46399C22.4491 5.80399 21.1891 4.45398 19.5191 4.45398H6.60907" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.0391 22.584C17.7294 22.584 18.2891 22.0243 18.2891 21.334C18.2891 20.6436 17.7294 20.084 17.0391 20.084C16.3487 20.084 15.7891 20.6436 15.7891 21.334C15.7891 22.0243 16.3487 22.584 17.0391 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.03906 22.584C9.72942 22.584 10.2891 22.0243 10.2891 21.334C10.2891 20.6436 9.72942 20.084 9.03906 20.084C8.34871 20.084 7.78906 20.6436 7.78906 21.334C7.78906 22.0243 8.34871 22.584 9.03906 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.78906 8.58398H21.7891" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>' : 'مشاهده محصول' ?>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                <?php
                } elseif ($product->is_type('external')) {
                ?>
                    <a href="<?= get_the_permalink($product_id) ?>" class="product-card--actions-addtocart-link" style="<?= ($adjust_post_per_view > 5) ? 'padding: 10px !important;' : '' ?>">
                        <?php echo ($adjust_post_per_view > 5) ? '<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none"><path d="M2.78906 2.58398H4.52907C5.60907 2.58398 6.45906 3.51398 6.36906 4.58398L5.53906 14.544C5.39906 16.174 6.68906 17.574 8.32906 17.574H18.9791C20.4191 17.574 21.6791 16.394 21.7891 14.964L22.3291 7.46399C22.4491 5.80399 21.1891 4.45398 19.5191 4.45398H6.60907" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.0391 22.584C17.7294 22.584 18.2891 22.0243 18.2891 21.334C18.2891 20.6436 17.7294 20.084 17.0391 20.084C16.3487 20.084 15.7891 20.6436 15.7891 21.334C15.7891 22.0243 16.3487 22.584 17.0391 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.03906 22.584C9.72942 22.584 10.2891 22.0243 10.2891 21.334C10.2891 20.6436 9.72942 20.084 9.03906 20.084C8.34871 20.084 7.78906 20.6436 7.78906 21.334C7.78906 22.0243 8.34871 22.584 9.03906 22.584Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.78906 8.58398H21.7891" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>' : 'مشاهده محصول' ?>
                    </a>
                <?php
                }
                ?>
            </div>
            <div class="product-card--actions-price">
                <?php echo $product->get_price_html(); ?>
            </div>
        </div>
        <?php do_action('ishop_product_card_actions_after'); ?>
    </div>
    <div class="product-card--wishlist">
        <?php if (is_user_logged_in()) { ?>
            <a class="post__head-r d-inline-block favoriteBtn <?= isProductFavorite($product_id) ? 'active' : '' ?>" data-id="<?= $product_id ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                    <path d="M11.5425 18.7091C11.245 18.8141 10.755 18.8141 10.4575 18.7091C7.92 17.8429 2.25 14.2291 2.25 8.10414C2.25 5.40039 4.42875 3.21289 7.115 3.21289C8.7075 3.21289 10.1162 3.98289 11 5.17289C11.8837 3.98289 13.3012 3.21289 14.885 3.21289C17.5712 3.21289 19.75 5.40039 19.75 8.10414C19.75 14.2291 14.08 17.8429 11.5425 18.7091Z" stroke="#02195C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        <?php } else { ?>
            <a class="post__head-r d-inline-block favoriteBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                    <path d="M11.5425 18.7091C11.245 18.8141 10.755 18.8141 10.4575 18.7091C7.92 17.8429 2.25 14.2291 2.25 8.10414C2.25 5.40039 4.42875 3.21289 7.115 3.21289C8.7075 3.21289 10.1162 3.98289 11 5.17289C11.8837 3.98289 13.3012 3.21289 14.885 3.21289C17.5712 3.21289 19.75 5.40039 19.75 8.10414C19.75 14.2291 14.08 17.8429 11.5425 18.7091Z" stroke="#02195C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        <?php } ?>
    </div>
    <?php

    $global_labels = ishop_theme_util::get_theme_option('global_product_labels');
    $labels_to_show = [];

    if (!empty($global_labels) && is_array($global_labels)) {
        if (isset($global_labels['label_key']) && is_array($global_labels['label_key'])) {
            foreach ($global_labels['label_key'] as $index => $label_key) {
                $show_in_card = isset($global_labels['label_in_card_activity'][$index])
                    ? $global_labels['label_in_card_activity'][$index]
                    : false;

                if ($show_in_card && !empty($label_key) && !empty($global_labels['label_text'][$index])) {
                    $key   = sanitize_key($label_key);
                    $value = get_post_meta($product_id, '_' . $key, true);

                    if ($value === 'yes') {
                        $labels_to_show[] = [
                            'text'  => $global_labels['label_text'][$index],
                            'color' => $global_labels['label_color'][$index] ?? '#4CAF50',
                            'key'   => $key,
                        ];
                    }
                }
            }
        }
    }

    if (!empty($labels_to_show)) : ?>
        <div class="product-card-labels">
            <?php foreach ($labels_to_show as $label) : ?>
                <span class="product-card-label-item global_label"
                    style="background-color: <?php echo esc_attr($label['color']); ?>;">
                    <?php echo esc_html($label['text']); ?>
                </span>
            <?php endforeach; ?>
        </div>
        <?php endif;

    if ($product->is_on_sale()) {
        $sale_end_date = null;

        if ($product->is_type('variable')) {
            $max_date = null;
            $variation_ids = $product->get_children();

            foreach ($variation_ids as $variation_id) {
                $variation = wc_get_product($variation_id);
                if ($variation && $variation->is_on_sale()) {
                    $date = $variation->get_date_on_sale_to();
                    if ($date) {
                        if (!$max_date || $date->getTimestamp() > $max_date->getTimestamp()) {
                            $max_date = $date;
                        }
                    }
                }
            }

            $sale_end_date = $max_date;
        } else {
            $sale_end_date = $product->get_date_on_sale_to();
        }

        if ($sale_end_date) {
        ?>
            <div class="product-card--sale-timer" data-time="<?php echo $sale_end_date->date('Y-m-d H:i:s'); ?>"></div>
        <?php
        }
    }

    if ($product->is_type('variable')) {
        $terms = wc_get_product_terms($product_id, 'pa_color', array('fields' => 'all'));

        if (!empty($terms)) {
        ?>
            <div class="product-card--colors">
                <?php
                foreach ($terms as $term) {
                ?>
                    <span style="background-color: <?= get_term_meta($term->term_id, 'ishop_attribute_color', true) ?>;width: 8px;height: 8px;border-radius: 50%"></span>
                <?php
                }
                ?>
            </div>
    <?php
        }
    }
    ?>

    <?php do_action('ishop_product_card_badge'); ?>
</div>

<?php do_action('ishop_product_card_wrapper_after'); ?>