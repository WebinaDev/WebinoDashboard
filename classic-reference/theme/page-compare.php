<?php

if (!defined('ABSPATH')) exit();

/**
 * Template Name: ishop compare
 */

get_header();

$product_ids = $_GET['compare'] ? sanitize_text_field($_GET['compare']) : '';
$product_ids = $product_ids ? explode(',', $product_ids) : [];
$product_ids = array_unique($product_ids);
$existing_products = [];
foreach ($product_ids as $product_id) {
    $product = wc_get_product($product_id);
    if ($product) {
        $existing_products[] = $product_id;
    }
}
$product_ids = $existing_products;
$attribute_categories = get_option('attribute_categories');
?>

<main>

    <div class="container">
        <div class="compare-products_wrapper">
            <div class="compare-products_content">
                <?php
                if ($product_ids && count($product_ids) > 0) {
                ?>
                    <div class="compare-products_content--head">
                        <div class="compare-products_content--head-empty"></div>
                        <?php
                        if (!empty($product_ids) && count($product_ids) > 0) {
                            foreach ($product_ids as $product_id) {
                                $product = wc_get_product($product_id);
                        ?>
                                <div class="compare-products_content--head-item">
                                    <div class="compare-products_content--head-item-image">
                                        <?php echo $product->get_image(); ?>
                                    </div>
                                    <div class="compare-products_content--head-item-title">
                                        <?php echo $product->get_name(); ?>
                                    </div>
                                    <div class="compare-products_content--head-item-price">
                                        <div class="compare-products_content--head-item-price--rating">
                                            <?php $average_rating = wc_format_decimal($product->get_average_rating(), 1); ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                <path d="M10.4278 1.74395L11.897 4.70193C12.0949 5.11102 12.6263 5.49912 13.0744 5.58304L15.7313 6.02359C17.4297 6.3068 17.8257 7.54454 16.6066 8.78228L14.5331 10.8696C14.1893 11.2158 13.9913 11.8976 14.1059 12.3906L14.6998 14.971C15.1687 17.0059 14.0851 17.8031 12.3033 16.7332L9.81309 15.2437C9.36505 14.971 8.61485 14.971 8.16681 15.2437L5.67656 16.7332C3.89483 17.7926 2.81121 17.0059 3.28009 14.971L3.874 12.3906C3.96777 11.8871 3.7698 11.2053 3.42596 10.8592L1.35249 8.77179C0.133408 7.54454 0.529348 6.3068 2.22772 6.0131L4.88468 5.57255C5.33272 5.49912 5.86411 5.10053 6.06208 4.69145L7.53123 1.73346C8.33352 0.139084 9.62554 0.139085 10.4278 1.74395Z" fill="#DB9521" />
                                            </svg>
                                            <span><?= $average_rating ?></span>
                                        </div>
                                        <?php echo $product->get_price_html(); ?>
                                    </div>
                                    <div class="compare-products_content--head-item-actions">
                                        <button class="compare-products_content--head-item-actions--remove" type="button" data-compare-id="<?= $product_id ?>">حذف</button>
                                        <a href="<?= get_the_permalink($product_id) ?>" class="compare-products_content--head-item-actions--addtocart" type="button">افزودن به سبد خرید</a>
                                    </div>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="compare-products_content--attributes">
                        <?php
                        if (!empty($attribute_categories) && $attribute_categories != false) {
                            $categorized_attributes = [];
                            $all_attributes = [];

                            foreach ($product_ids as $product_id) {
                                $product = wc_get_product($product_id);
                                $product_attributes = $product->get_attributes();
                                $all_uncategorized = true;

                                foreach ($attribute_categories as $category) {
                                    foreach ($category['attributes'] as $slug) {
                                        foreach ($product_attributes as $key => $attribute) {
                                            $expected_slug = 'pa_' . strtolower(urlencode($slug));

                                            if ($key === $expected_slug) {

                                                if ($attribute->is_taxonomy()) {
                                                    $attribute_name = get_attribute_name_by_slug_or_id($attribute->get_id());

                                                    if ($attribute->get_options()) {
                                                        $options = $attribute->get_options();
                                                        $values = [];
                                                        foreach ($options as $option) {
                                                            $values[] = get_term($option)->name;
                                                        }

                                                        $value = implode(', ',  $values);
                                                    } else {
                                                        $value = '-';
                                                    }
                                                } else {
                                                    $att_data = $attribute->get_data();
                                                    $attribute_name = $att_data['name'];

                                                    if ($att_data['options']) {
                                                        $options = $att_data['options'];
                                                        $values = [];
                                                        foreach ($options as $option) {
                                                            $values[] = $option;
                                                        }

                                                        $value = implode(', ',  $values);
                                                    } else {
                                                        $value = '-';
                                                    }
                                                }

                                                $categorized_attributes[$category['name']][$attribute_name][$product_id] = $value;
                                                unset($product_attributes[$key]);
                                                $all_uncategorized = false;
                                            }
                                        }
                                    }
                                }

                                foreach ($product_attributes as $key => $attribute) {

                                    if ($attribute->is_taxonomy()) {
                                        $attribute_name = get_attribute_name_by_slug_or_id($attribute->get_id());

                                        if ($attribute->get_options()) {
                                            $options = $attribute->get_options();
                                            $values = [];
                                            foreach ($options as $option) {
                                                $values[] = get_term($option)->name;
                                            }

                                            $value = implode(', ',  $values);
                                        } else {
                                            $value = '-';
                                        }
                                    } else {
                                        $att_data = $attribute->get_data();
                                        $attribute_name = $att_data['name'];

                                        if ($att_data['options']) {
                                            $options = $att_data['options'];
                                            $values = [];
                                            foreach ($options as $option) {
                                                $values[] = $option;
                                            }

                                            $value = implode(', ',  $values);
                                        } else {
                                            $value = '-';
                                        }
                                    }

                                    $categorized_attributes['دیگر ویژگی ها'][$attribute_name][$product_id] = $value;
                                }
                            }

                            foreach ($categorized_attributes as $category_name => $attributes) {
                                foreach ($attributes as $attribute_name => $products) {
                                    foreach ($product_ids as $product_id) {
                                        if (!isset($categorized_attributes[$category_name][$attribute_name][$product_id])) {
                                            $categorized_attributes[$category_name][$attribute_name][$product_id] = '-';
                                        }
                                    }
                                }
                            }

                            foreach ($categorized_attributes as $category_name => $attributes) {
                        ?>
                                <div class="compare-products_content--attributes-group">
                                    <div class="compare-products_content--attributes-group-title">
                                        <span><?= $category_name ?></span>
                                    </div>
                                    <?php foreach ($attributes as $attribute_name => $attribute_values) : ?>

                                        <div class="compare-products_content--attributes-group-items">
                                            <div class="compare-products_content--attributes-group-items-name">
                                                <?php echo esc_html($attribute_name); ?>
                                            </div>
                                            <div class="compare-products_content--attributes-group-items-value">
                                                <?php foreach ($product_ids as $index) : ?>
                                                    <div class="compare-products_content--attributes-group-items-value--single">
                                                        <?php echo esc_html($attribute_values[$index]); ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                    <?php endforeach; ?>
                                </div>
                            <?php
                            }
                        } else {
                            $all_attributes = [];

                            foreach ($product_ids as $product_id) {
                                $product = wc_get_product($product_id);

                                $attributes = $product->get_attributes();

                                foreach ($attributes as $attribute_key => $attribute) {

                                    if ($attribute->is_taxonomy()) {
                                        $attribute_name = get_attribute_name_by_slug_or_id($attribute->get_id());

                                        if ($attribute->get_options()) {
                                            $options = $attribute->get_options();
                                            $values = [];
                                            foreach ($options as $option) {
                                                $values[] = get_term($option)->name;
                                            }

                                            $value = implode(', ',  $values);
                                        } else {
                                            $value = '-';
                                        }
                                    } else {
                                        $att_data = $attribute->get_data();
                                        $attribute_name = $att_data['name'];

                                        if ($att_data['options']) {
                                            $options = $att_data['options'];
                                            $values = [];
                                            foreach ($options as $option) {
                                                $values[] = $option;
                                            }

                                            $value = implode(', ',  $values);
                                        } else {
                                            $value = '-';
                                        }
                                    }

                                    $all_attributes[$attribute_name][$product_id] = $value ?: '-';
                                }
                            }

                            foreach ($all_attributes as $attribute_name => $products) {
                                foreach ($product_ids as $product_id) {

                                    if (!isset($products[$product_id])) {
                                        $all_attributes[$attribute_name][$product_id] = '-';
                                    }
                                }
                            }

                            ?>
                            <div class="compare-products_content--attributes-group">
                                <div class="compare-products_content--attributes-group-title">
                                    <span>مشخصات فنی</span>
                                </div>
                                <?php foreach ($all_attributes as $attribute_name => $attribute_values) : ?>

                                    <div class="compare-products_content--attributes-group-items">
                                        <div class="compare-products_content--attributes-group-items-name">
                                            <?php echo esc_html($attribute_name); ?>
                                        </div>
                                        <div class="compare-products_content--attributes-group-items-value">
                                            <?php foreach ($product_ids as $index) : ?>
                                                <div class="compare-products_content--attributes-group-items-value--single">
                                                    <?php echo esc_html($attribute_values[$index]); ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                <?php endforeach; ?>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <?php
                    if (!empty($product_ids) && count($product_ids) > 0) {
                        $category_id = wp_get_post_terms($product_ids[0], 'product_cat', ['fields' => 'ids']);
                        if (!empty($category_id)) {
                            echo '<input type="hidden" id="compare-add-new-c" value="' . $category_id[0] . '">';
                        }
                    }
                    ?>
                <?php
                }
                ?>
            </div>

            <div class="compare-products_new">
                <a data-remodal-target="compare-add-new" class="compare-products_new-button">انتخاب کالا</a>
                <div class="remodal compare-add-new-wrapper" data-remodal-id="compare-add-new">
                    <button data-remodal-action="close" class="remodal-close"></button>
                    <div class="compare__modal_add-new">
                        <div class="compare__modal_add-new--title">انتخاب کالا برای مقایسه</div>
                        <div class="compare__modal_add-new--search">
                            <input type="text" id="compare-add-new-s" placeholder="نام محصول را وارد نمایید ...">
                            <button type="button">
                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.875 16.4316C12.81 16.4316 16 13.2417 16 9.30664C16 5.37161 12.81 2.18164 8.875 2.18164C4.93997 2.18164 1.75 5.37161 1.75 9.30664C1.75 13.2417 4.93997 16.4316 8.875 16.4316Z" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.75 16.8066L15.25 15.3066" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                        <div class="compare__modal_add-new--loading" style="display: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
                                <path d="M9.11254 16.7068H12.9095C15.1877 16.7068 16.7065 15.188 16.7065 12.9098V9.11279C16.7065 7.06241 15.4155 5.54362 13.5171 5.3158C13.3652 5.3158 13.1373 5.3158 12.9095 5.3158H5.31555C5.08773 5.3158 4.93584 5.31578 4.70803 5.39172C2.73359 5.61954 1.51855 7.06241 1.51855 9.11279C1.51855 9.34061 1.51855 9.64437 1.51855 9.87219" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.5175 5.3158C13.3656 5.3158 13.1378 5.3158 12.91 5.3158H5.31602C5.0882 5.3158 4.93632 5.31578 4.7085 5.39172C4.78444 5.1639 4.93632 5.01203 5.16414 4.78421L7.59421 2.2782C8.65737 1.21505 10.328 1.21505 11.3912 2.2782L12.7581 3.64511C13.2138 4.10075 13.4416 4.70828 13.5175 5.3158Z" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.7067 9.49249H14.4285C13.5931 9.49249 12.9097 10.176 12.9097 11.0113C12.9097 11.8466 13.5931 12.5301 14.4285 12.5301H16.7067" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4.40566 16.2512C5.7498 16.2512 6.83574 15.1652 6.83574 13.8211C6.83574 12.4769 5.7498 11.391 4.40566 11.391C3.06153 11.391 1.97559 12.4769 1.97559 13.8211C1.97559 15.1652 3.06153 16.2512 4.40566 16.2512Z" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1.51855 16.7068L2.27795 15.9474" stroke="#A5AFD0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="compare__modal_add-new--result">
                            <?php
                            if (!empty($product_ids) && count($product_ids) > 0) {
                                $category_id = wp_get_post_terms($product_ids[0], 'product_cat', ['fields' => 'ids']);
                                if (!empty($category_id)) {
                                    echo '<input type="hidden" id="compare-add-new-s" value="' . $category_id[0] . '">';
                                }
                            }
                            $compare_products_arg = array(
                                'post_type' => 'product',
                                'posts_per_page' => 9,
                                'orderby' => 'title',
                                'order' => 'ASC',
                                'post_status' => 'publish',
                                'post__not_in' => $product_ids,
                            );

                            if (!empty($category_id)) {
                                $compare_products_arg['tax_query'] = [
                                    [
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'term_id',
                                        'terms'    => $category_id[0],
                                    ],
                                ];
                            }

                            $compare_products = new WP_Query($compare_products_arg);

                            if ($compare_products->have_posts()) {
                                while ($compare_products->have_posts()) {
                                    $compare_products->the_post();
                                    $product = wc_get_product(get_the_ID());

                            ?>
                                    <div class="compare__modal_add-new--result-item">
                                        <div class="compare__modal_add-new--result-item-image">
                                            <?php echo $product->get_image(); ?>
                                        </div>
                                        <div class="compare__modal_add-new--result-item-rating">
                                            <?php $average_rating = wc_format_decimal($product->get_average_rating(), 1); ?>
                                            <span><?= $average_rating ?></span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                                                <path d="M6.42999 0.902122L7.37035 2.79545C7.49706 3.05729 7.83719 3.3057 8.12397 3.35941L9.82461 3.6414C10.9117 3.82267 11.1651 4.61492 10.3848 5.40716L9.05766 6.74323C8.83757 6.96479 8.71086 7.40119 8.78422 7.71674L9.16436 9.36837C9.46448 10.6709 8.77088 11.1811 7.63045 10.4963L6.03651 9.54293C5.74973 9.36837 5.26955 9.36837 4.98277 9.54293L3.38883 10.4963C2.2484 11.1744 1.5548 10.6709 1.85491 9.36837L2.23506 7.71674C2.29508 7.39448 2.16837 6.95807 1.94828 6.73651L0.62111 5.40044C-0.159187 4.61492 0.0942432 3.82267 1.18132 3.63469L2.88197 3.3527C3.16875 3.3057 3.50888 3.05058 3.63559 2.78873L4.57595 0.895408C5.08948 -0.125107 5.91646 -0.125107 6.42999 0.902122Z" fill="#DB9521" />
                                            </svg>
                                        </div>
                                        <div class="compare__modal_add-new--result-item-title">
                                            <?php echo $product->get_name(); ?>
                                        </div>
                                        <div class="compare__modal_add-new--result-item-bottom">
                                            <div class="compare__modal_add-new--result-item-bottom-actions">
                                                <button type="button" class="compare__modal_add-new--result-item-actions--add" data-compare-id="<?= get_the_ID() ?>">افزودن به مقایسه</button>
                                            </div>
                                            <div class="compare__modal_add-new--result-item-bottom-price">
                                                <?php echo $product->get_price_html(); ?>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<?php
get_footer();
?>