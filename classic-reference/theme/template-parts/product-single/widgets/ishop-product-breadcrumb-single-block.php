<?php

defined('ABSPATH') || exit;

class ishop_product_breadcrumb_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_breadcrumb_single_block';
    }

    public function get_title() {
        return __('مسیر راهنمای محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'breadcrumb';
    }

    public function render_ishop_product_section() {
        woocommerce_breadcrumb();
    }
}
