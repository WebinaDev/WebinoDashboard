<?php

defined('ABSPATH') || exit;

class ishop_product_rating_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_rating_single_block';
    }

    public function get_title() {
        return __('امتیاز محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'rating';
    }

    public function render_ishop_product_section() {
        woocommerce_template_single_rating();
    }
}
