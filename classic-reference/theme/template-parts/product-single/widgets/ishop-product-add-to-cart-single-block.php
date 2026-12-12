<?php

defined('ABSPATH') || exit;

class ishop_product_add_to_cart_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_add_to_cart_single_block';
    }

    public function get_title() {
        return __('خرید و افزودن به سبد', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'add-to-cart';
    }

    protected function get_ishop_wrapper_profile() {
        return 'purchase';
    }

    public function render_ishop_product_section() {
        woocommerce_template_single_add_to_cart();
    }
}
