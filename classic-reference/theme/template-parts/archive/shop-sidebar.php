<?php
// sidebar
$shop_sidebar_activity = ishop_theme_util::get_theme_option('shop_sidebar_activity');
$shop_sidebar_filter_type = ishop_theme_util::get_theme_option('shop_sidebar_filter_type');

// Get current category ID if on category page
$queried_object = get_queried_object();
$current_category_id = 0;
if (is_product_category() && isset($queried_object->term_id)) {
    $current_category_id = $queried_object->term_id;
}

// Get filters configuration based on filter type and current category
$filters_config = ishop_get_filters_for_category($current_category_id, $shop_sidebar_filter_type);

// Per-instance overrides from the Filters Elementor widget (visibility toggles).
$ishop_filter_overrides = get_query_var('ishop_filter_overrides');
if (is_array($ishop_filter_overrides)) {
    foreach ($ishop_filter_overrides as $ishop_override_key => $ishop_override_val) {
        if (array_key_exists($ishop_override_key, $filters_config)) {
            $filters_config[$ishop_override_key] = $ishop_override_val;
        }
    }
}

$shop_sidebar_active_filters = $filters_config['active_filters'];
$shop_sidebar_price_filters = $filters_config['price_filters'];
$shop_sidebar_color_picker_filters = $filters_config['color_picker_filters'];
$shop_sidebar_instock_filters = $filters_config['instock_filters'];
$shop_sidebar_samedaydelivery_filters = $filters_config['samedaydelivery_filters'];
$shop_sidebar_inoffer_filters = $filters_config['inoffer_filters'];
$shop_sidebar_color_palette = $shop_sidebar_color_picker_filters == 1 ? ishop_get_archive_color_palette() : array();
$shop_sidebar_has_color_palette = !empty($shop_sidebar_color_palette);
$shop_sidebar_selected_color = isset($_GET['color_picker']) ? ishop_normalize_archive_color($_GET['color_picker']) : '';

if ($shop_sidebar_activity == 1 && ($shop_sidebar_active_filters || $shop_sidebar_price_filters == 1 || $shop_sidebar_has_color_palette || $shop_sidebar_instock_filters == 1 || $shop_sidebar_samedaydelivery_filters == 1 || $shop_sidebar_inoffer_filters == 1)) {
?>
    <script type="text/javascript">
        window.queriedObject = <?= json_encode(array('term_id' => $current_category_id)); ?>;
    </script>

    <?php do_action('ishop_archive_sidebar_title_before'); ?>

    <div class="archive-content__side-title"><?php the_archive_title() ?><button id="mobile-filter-toggle-btn">فیلتر ها</button></div>

    <?php do_action('ishop_archive_sidebar_title_after'); ?>

    <div class="archive-content__side">
        <div class="mobile-filter-drag-handle"></div>

        <div class="archive-content__side-filters">
            <div class="archive-content__side-filters-ttl">
                <span class="archive-content__side-ttl-all">فیلترها</span>
                <span class="archive-content__side-dlt-all">حذف‌فیلتر‌ها</span>
            </div>
        </div>

        <?php
        $filter_queried_object = get_queried_object();

        if ($shop_sidebar_active_filters && is_array($shop_sidebar_active_filters)) {
            foreach ($shop_sidebar_active_filters as $shop_sidebar_active_filter) {
                $shop_sidebar_active_filter_obj = get_taxonomy($shop_sidebar_active_filter);

                if (!$shop_sidebar_active_filter_obj) {
                    continue;
                }

                if ($shop_sidebar_active_filter_obj->name == 'product_cat') {
                    $terms = get_terms(array(
                        'taxonomy'   => $shop_sidebar_active_filter_obj->name,
                        'hide_empty' => true,
                        'parent'     => 0,
                    ));
                } else {
                    $terms = get_terms(array(
                        'taxonomy'   => $shop_sidebar_active_filter_obj->name,
                        'hide_empty' => true,
                    ));
                }

                if (is_wp_error($terms) || empty($terms)) {
                    continue;
                }

                $is_color_filter = ishop_is_color_swatch_taxonomy($shop_sidebar_active_filter_obj->name);

                $active_terms = isset($_GET[$shop_sidebar_active_filter_obj->name]) ?
                    explode(',', sanitize_text_field($_GET[$shop_sidebar_active_filter_obj->name])) :
                    array();
        ?>
                <div class="ishop-archive-filter-wrapper">
                    <div class="ishop-archive-filter-head <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'active' ?>">
                        <div class="ishop-archive-filter-head-title">
                            <?= (strpos($shop_sidebar_active_filter_obj->labels->singular_name, 'Brand') !== false) ? "برند" : $shop_sidebar_active_filter_obj->labels->singular_name ?>
                            <span><?= count($terms) ?></span>
                        </div>
                        <div class="ishop-archive-filter-head-toggle">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                                <path d="M11.6228 5.7207L7.81948 9.52404C7.37031 9.9732 6.63531 9.9732 6.18615 9.52404L2.38281 5.7207" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="ishop-archive-filter-body" <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'style="display: none;"' ?>>
                        <div class="ishop-archive-filter-body--select ishop-scrollable-hidden">
                            <?php
                            if ($is_color_filter) {
                                foreach ($terms as $term) {
                                    $is_checked = in_array($term->term_id, $active_terms) || (isset($filter_queried_object->term_id) && $term->term_id == $filter_queried_object->term_id);
                                    $color_meta = ishop_normalize_archive_color(get_term_meta($term->term_id, 'ishop_attribute_color', true));
                                    if ($color_meta) {
                                        $rgb = ishop_hexToRgb($color_meta);
                                        $brightness = ishop_getBrightness($rgb);
                                        $borderStyle = ishop_isNearWhite($brightness);
                            ?>
                                        <input type="checkbox" name="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" id="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" <?= $is_checked ? "checked" : '' ?>>
                                        <label class="ishop-archive-filter-body--select-label" for="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>">
                                            <div class="ishop-archive-filter-body--select-label-detail">
                                                <div class="ishop-archive-filter-body--select-label-checkbox"></div>
                                                <div class="ishop-archive-filter-body--select-label-text"><?= esc_html($term->name) ?></div>
                                            </div>
                                            <div class="ishop-archive-filter-body--select-label-modifier">
                                                <div class="ishop-archive-filter-body--select-label-modifier-color">
                                                    <span style="background-color: <?= esc_attr($color_meta) ?>; <?php echo $borderStyle ? 'border: 1px solid #939393;' : '' ?>"></span>
                                                </div>
                                            </div>
                                        </label>
                                    <?php
                                    } else {
                                    ?>
                                        <input type="checkbox" name="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" id="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" <?= $is_checked ? "checked" : '' ?>>
                                        <label class="ishop-archive-filter-body--select-label" for="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>">
                                            <div class="ishop-archive-filter-body--select-label-detail">
                                                <div class="ishop-archive-filter-body--select-label-checkbox"></div>
                                                <div class="ishop-archive-filter-body--select-label-text"><?= esc_html($term->name) ?></div>
                                            </div>
                                            <div class="ishop-archive-filter-body--select-label-modifier">
                                                <div class="ishop-archive-filter-body--select-label-modifier-count"><?= $term->count ?></div>
                                            </div>
                                        </label>
                                    <?php
                                    }
                                }
                            } else {
                                foreach ($terms as $term) {
                                    if ($shop_sidebar_active_filter_obj->name == 'product_cat') {
                                        $children_terms = get_all_term_descendants($term->term_id, $shop_sidebar_active_filter_obj->name);
                                        $is_checked = in_array($term->term_id, $active_terms) || (isset($filter_queried_object->term_id) && $term->term_id == $filter_queried_object->term_id);
                                    ?>
                                        <input type="checkbox" name="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" id="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" <?= $is_checked ? "checked" : '' ?>>
                                        <label class="ishop-archive-filter-body--select-label" for="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>">
                                            <div class="ishop-archive-filter-body--select-label-detail">
                                                <div class="ishop-archive-filter-body--select-label-checkbox"></div>
                                                <div class="ishop-archive-filter-body--select-label-text"><?= esc_html($term->name) ?></div>
                                            </div>
                                            <div class="ishop-archive-filter-body--select-label-modifier">
                                                <div class="ishop-archive-filter-body--select-label-modifier-count"><?= $term->count ?></div>
                                            </div>
                                        </label>
                                        <?php
                                        if ($children_terms && !empty($children_terms)) {
                                        ?>
                                            <div class="ishop-archive-filter-body--select-children">
                                                <?php
                                                foreach ($children_terms as $children_term) {
                                                    $is_checked = in_array($children_term->term_id, $active_terms) || (isset($filter_queried_object->term_id) && $children_term->term_id == $filter_queried_object->term_id);
                                                ?>
                                                    <input type="checkbox" name="<?= $shop_sidebar_active_filter_obj->name . ':' . $children_term->term_id ?>" id="<?= $shop_sidebar_active_filter_obj->name . ':' . $children_term->term_id ?>" <?= $is_checked ? "checked" : '' ?>>
                                                    <label class="ishop-archive-filter-body--select-label" for="<?= $shop_sidebar_active_filter_obj->name . ':' . $children_term->term_id ?>">
                                                        <div class="ishop-archive-filter-body--select-label-detail">
                                                            <div class="ishop-archive-filter-body--select-label-checkbox"></div>
                                                            <div class="ishop-archive-filter-body--select-label-text"><?= esc_html($children_term->name) ?></div>
                                                        </div>
                                                        <div class="ishop-archive-filter-body--select-label-modifier">
                                                            <div class="ishop-archive-filter-body--select-label-modifier-count"><?= $children_term->count ?></div>
                                                        </div>
                                                    </label>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    <?php
                                    } else {
                                        $is_checked = in_array($term->term_id, $active_terms) || (isset($filter_queried_object->term_id) && $term->term_id == $filter_queried_object->term_id);
                                    ?>
                                        <input type="checkbox" name="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" id="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>" <?= $is_checked ? "checked" : '' ?>>
                                        <label class="ishop-archive-filter-body--select-label" for="<?= $shop_sidebar_active_filter_obj->name . ':' . $term->term_id ?>">
                                            <div class="ishop-archive-filter-body--select-label-detail">
                                                <div class="ishop-archive-filter-body--select-label-checkbox"></div>
                                                <div class="ishop-archive-filter-body--select-label-text"><?= esc_html($term->name) ?></div>
                                            </div>
                                            <div class="ishop-archive-filter-body--select-label-modifier">
                                                <div class="ishop-archive-filter-body--select-label-modifier-count"><?= $term->count ?></div>
                                            </div>
                                        </label>
                            <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            <?php
            }
        }

        if ($shop_sidebar_price_filters == 1) {
            $get_wc_min_max_price_lookup = get_wc_min_max_price_lookup();
            $price_min = isset($_GET['price_min']) ? floatval($_GET['price_min']) : $get_wc_min_max_price_lookup['min'];
            $price_max = isset($_GET['price_max']) ? floatval($_GET['price_max']) : $get_wc_min_max_price_lookup['max'];
            ?>
            <div class="ishop-archive-filter-wrapper">
                <div class="ishop-archive-filter-head <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'active' ?>">
                    <div class="ishop-archive-filter-head-title">محدوده قیمت</div>
                    <div class="ishop-archive-filter-head-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                            <path d="M11.6228 5.7207L7.81948 9.52404C7.37031 9.9732 6.63531 9.9732 6.18615 9.52404L2.38281 5.7207" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="ishop-archive-filter-body" <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'style="display: none;"' ?>>
                    <div class="ishop-archive-filter-body--price">
                        <div class="ishop-archive-filter-body--price-labels">
                            <input type="hidden" id="ishop-archive-filter-price-min" name="ishop-archive-filter-price-min" value="<?= $price_min ?>" data-floor="<?= $get_wc_min_max_price_lookup['min'] ?>">
                            <input type="hidden" id="ishop-archive-filter-price-max" name="ishop-archive-filter-price-max" value="<?= $price_max ?>" data-ceil="<?= $get_wc_min_max_price_lookup['max'] ?>">
                            <div class="ishop-archive-filter-body--price-labels--min">
                                <div class="ishop-archive-filter-body--price-labels--min-title">شروع<br>قیمت</div>
                                <div class="ishop-archive-filter-body--price-labels--min-prie"><span><?= $price_min ?></span><?= get_woocommerce_currency_symbol() ?></div>
                            </div>
                            <div class="ishop-archive-filter-body--price-labels--max">
                                <div class="ishop-archive-filter-body--price-labels--max-title">پایان<br>قیمت</div>
                                <div class="ishop-archive-filter-body--price-labels--max-prie"><span><?= $price_max ?></span><?= get_woocommerce_currency_symbol() ?></div>
                            </div>
                        </div>
                        <div class="ishop-archive-filter-body--price-slider">
                            <div id="range_slider_price"></div>
                        </div>
                        <div class="ishop-archive-filter-body--price-steps">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </div>
                        <div class="ishop-archive-filter-body--price-hint">
                            <span>ارزانترین</span>
                            <span>گرانترین</span>
                        </div>
                        <div class="ishop-archive-filter-body--price-noprice">
                            <div class="ishop-archive-filter-checkbox">
                                <div class="ishop-archive-filter-checkbox-icon"></div>
                                <div class="ishop-archive-filter-checkbox-body">
                                    <div class="ishop-archive-filter-checkbox-body-title">محصولات بدون قیمت</div>
                                    <div class="ishop-archive-filter-checkbox-body-handle">
                                        <input type="checkbox" id="ishop-archive-filter-checkbox-noprice" name="ishop-archive-filter-checkbox-noprice" <?php echo (!isset($_GET['include_no_price']) || $_GET['include_no_price'] !== '0') ? 'checked' : '' ?>>
                                        <label for="ishop-archive-filter-checkbox-noprice"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }

        if ($shop_sidebar_has_color_palette) {
        ?>
            <div class="ishop-archive-filter-wrapper">
                <div class="ishop-archive-filter-head <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'active' ?>">
                    <div class="ishop-archive-filter-head-title">رنگ</div>
                    <div class="ishop-archive-filter-head-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                            <path d="M11.6228 5.7207L7.81948 9.52404C7.37031 9.9732 6.63531 9.9732 6.18615 9.52404L2.38281 5.7207" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <div class="ishop-archive-filter-body" <?= (ishop_theme_util::get_theme_option('shop_filters_defualt_opened') == 1) ? '' : 'style="display: none;"' ?>>
                    <div class="ishop-archive-filter-body--color">
                        <div class="ishop-archive-filter-colorpicker-slider-wrapper">
                            <input
                                id="ishop-archive-filter-colorpicker-hue-slider"
                                type="range"
                                min="0"
                                max="1000"
                                value="0"
                                step="1"
                                aria-label="انتخاب نزدیک‌ترین رنگ محصول"
                                data-selected-color="<?= esc_attr($shop_sidebar_selected_color) ?>"
                                data-active="<?= $shop_sidebar_selected_color !== '' ? '1' : '0' ?>"
                                style="--ishop-archive-filter-colorpicker-selected: <?= esc_attr($shop_sidebar_selected_color !== '' ? $shop_sidebar_selected_color : '#000000') ?>">
                        </div>
                        <div class="ishop-archive-filter-colorpicker-selection" aria-live="polite">
                            <button type="button" class="ishop-archive-filter-colorpicker-clear" <?= $shop_sidebar_selected_color === '' ? 'hidden' : '' ?>>حذف رنگ</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }

        if ($shop_sidebar_instock_filters == 1) {
        ?>
            <div class="ishop-archive-filter-wrapper">
                <div class="ishop-archive-filter-checkbox">
                    <div class="ishop-archive-filter-checkbox-icon"></div>
                    <div class="ishop-archive-filter-checkbox-body">
                        <div class="ishop-archive-filter-checkbox-body-title">فقط محصولات موجود</div>
                        <div class="ishop-archive-filter-checkbox-body-handle">
                            <input type="checkbox" id="ishop-archive-filter-checkbox-instock" name="ishop-archive-filter-checkbox-instock" <?php echo (!empty($_GET['instock']) && $_GET['instock'] === '1') ? 'checked' : '' ?>>
                            <label for="ishop-archive-filter-checkbox-instock"></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }

        if ($shop_sidebar_inoffer_filters == 1) {
        ?>
            <div class="ishop-archive-filter-wrapper">
                <div class="ishop-archive-filter-checkbox">
                    <div class="ishop-archive-filter-checkbox-icon"></div>
                    <div class="ishop-archive-filter-checkbox-body">
                        <div class="ishop-archive-filter-checkbox-body-title">فقط محصولات تخفیف دار</div>
                        <div class="ishop-archive-filter-checkbox-body-handle">
                            <input type="checkbox" id="ishop-archive-filter-checkbox-inoffer" name="ishop-archive-filter-checkbox-inoffer" <?php echo (!empty($_GET['inoffer']) && $_GET['inoffer'] === '1') ? 'checked' : '' ?>>
                            <label for="ishop-archive-filter-checkbox-inoffer"></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }

        if ($shop_sidebar_samedaydelivery_filters == 1) {
        ?>
            <div class="ishop-archive-filter-wrapper">
                <div class="ishop-archive-filter-checkbox">
                    <div class="ishop-archive-filter-checkbox-icon"></div>
                    <div class="ishop-archive-filter-checkbox-body">
                        <div class="ishop-archive-filter-checkbox-body-title">ارسال روز<span>ارسال مستقیم و سریع‌تر</span></div>
                        <div class="ishop-archive-filter-checkbox-body-handle">
                            <input type="checkbox" id="ishop-archive-filter-checkbox-samedaydelivery" name="ishop-archive-filter-checkbox-samedaydelivery" <?php echo (!empty($_GET['samedaydelivery']) && $_GET['samedaydelivery'] === '1') ? 'checked' : '' ?>>
                            <label for="ishop-archive-filter-checkbox-samedaydelivery"></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <?php
    if (is_active_sidebar('product-archive-sidebar')) {
    ?>
        <div class="product-archive-widgets">
            <?php dynamic_sidebar('product-archive-sidebar'); ?>
        </div>
    <?php
    }
    ?>

    <?php do_action('ishop_archive_sidebar_wrapper_after'); ?>

    <div class="mobile-filter-backdrop"></div>
<?php
}
?>
