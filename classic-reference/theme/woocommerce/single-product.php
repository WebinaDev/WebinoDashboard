<?php
/**
 * The template for displaying single products.
 *
 * @package WooCommerce\Templates
 * @version 1.6.4
 */

defined('ABSPATH') || exit;

get_header('shop');

while (have_posts()) :
    the_post();

    $password_protected = post_password_required();
    $elementor_rendered = false;

    if (!$password_protected && class_exists('IShop_Product_Single_Renderer')) {
        $elementor_rendered = IShop_Product_Single_Renderer::render_elementor_location_once();
    }

    if ($elementor_rendered) {
        continue;
    }
    ?>

    <?php woocommerce_breadcrumb(); ?>

    <div class="single-product">
        <div class="container">
            <?php
            remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
            do_action('woocommerce_before_main_content');

            wc_get_template_part('content', 'single-product');

            do_action('woocommerce_after_main_content');
            ?>
        </div>
    </div>

    <?php
endwhile;

remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
do_action('woocommerce_sidebar');

get_footer('shop');
