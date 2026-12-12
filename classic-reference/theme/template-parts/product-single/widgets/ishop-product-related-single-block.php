<?php

defined('ABSPATH') || exit;

class ishop_product_related_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_related_single_block';
    }

    public function get_title() {
        return __('محصولات مشابه', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'related';
    }

    protected function get_ishop_wrapper_profile() {
        return 'post-summary';
    }

    public function render_ishop_product_section() {
        woocommerce_output_related_products();
    }
}
