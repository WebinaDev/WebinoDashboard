<?php

defined('ABSPATH') || exit;

class ishop_product_out_of_stock_related_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_out_of_stock_related_single_block';
    }

    public function get_title() {
        return __('محصولات مشابه بالای عنوان', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'out-of-stock-related';
    }

    public function render_ishop_product_section() {
        ishop_out_of_stock_related_above_title();
    }

    protected function render() {
        if (!function_exists('ishop_out_of_stock_related_above_title')) {
            return;
        }
        ishop_out_of_stock_related_above_title();
    }
}
