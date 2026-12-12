<?php
// archive-product.php - Fixed version
global $wp;

// Shared, memoized archive context (single product query for the whole page).
// See ishop_build_archive_query() / ishop_archive_context() in inc/core/archive.php.
$ctx                   = ishop_archive_context();
$query                 = $ctx['query'];
$queried_object        = $ctx['queried_object'];
$param_sort            = $ctx['params']['sort'];
$param_order           = $ctx['params']['order'];
$param_page            = $ctx['params']['paged'];
$param_search          = $ctx['params']['search'];
$shop_sidebar_activity = ishop_theme_util::get_theme_option('shop_sidebar_activity');

?>

<main>
    <!--breadcrumb-->
    <?php if (class_exists('WooCommerce') && is_woocommerce()) { ?>
        <?= woocommerce_breadcrumb() ?>
    <?php } ?>

    <!--category slider-->
    <?php get_template_part('template-parts/archive/category', 'slider'); ?>

    <section class="archive-content">
        <input type="hidden" name="searched-query" value="<?= $param_search ?>">
        <?php
        // IMPROVED LOGIC: Check if current taxonomy is included in active filters
        // This works for ANY taxonomy: product_cat, product_brand, product_tag, or any custom taxonomy
        $shop_sidebar_filter_type = ishop_theme_util::get_theme_option('shop_sidebar_filter_type');
        $current_category_id = 0;
        $need_hidden_taxonomy = false;

        if (is_tax() && isset($queried_object->term_id)) {
            // For product_cat, use the special function
            if ($queried_object->taxonomy === 'product_cat') {
                $current_category_id = $queried_object->term_id;
                $filters_config = ishop_get_filters_for_category($current_category_id, $shop_sidebar_filter_type);
                $shop_sidebar_active_filters = $filters_config['active_filters'];
            } else {
                // For other taxonomies, get global filters
                $shop_sidebar_active_filters = ishop_theme_util::get_theme_option('shop_sidebar_active_filters');
            }

            // Check if current taxonomy is not in active filters OR sidebar is disabled
            // This applies to ALL taxonomies: product_cat, product_brand, product_tag, etc.
            if (
                $shop_sidebar_activity == 0 ||
                !$shop_sidebar_active_filters ||
                !is_array($shop_sidebar_active_filters) ||
                !in_array($queried_object->taxonomy, $shop_sidebar_active_filters)
            ) {
                $need_hidden_taxonomy = true;
            }
        }

        if ($need_hidden_taxonomy) {
        ?>
            <input type="hidden" name="taxonomy-preserved-selector" id="taxonomy-preserved-selector"
                value="<?= $queried_object->taxonomy . ':' . $queried_object->term_id ?>"
                data-taxonomy="<?= $queried_object->taxonomy ?>"
                data-term-id="<?= $queried_object->term_id ?>">
        <?php
        }
        ?>

        <div class="container">
            <div id="archive_container">
                <div class="row p32">
                    <?php
                    if ($shop_sidebar_activity == 1) {
                    ?>
                        <div class="col-xl-6 col-lg-8 col-md-10">
                            <?php get_template_part('template-parts/archive/shop', 'sidebar') ?>
                        </div>
                    <?php
                    }
                    ?>

                    <div class="<?= ($shop_sidebar_activity == 1) ? 'col-xl-18 col-lg-16 col-md-24' : 'col-xl-24 col-lg-24 col-md-24' ?>">
                        <div class="archive-content__content">
                            <div class="archive-content__content-title">
                                <?php get_template_part('template-parts/archive/sort'); ?>
                            </div>
                            <?php get_template_part('template-parts/archive/product-grid'); ?>

                            <?php get_template_part('template-parts/archive/pagination'); ?>

                        </div>
                    </div>

                </div>
                <?php get_template_part('template-parts/archive/term-description'); ?>

            </div>


        </div>
    </section>
</main>
