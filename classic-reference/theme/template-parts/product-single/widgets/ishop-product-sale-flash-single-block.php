<?php

defined('ABSPATH') || exit;

class ishop_product_sale_flash_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_sale_flash_single_block';
    }

    public function get_title() {
        return __('نشان حراج محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'sale-flash';
    }

    public function render_ishop_product_section() {
        woocommerce_show_product_sale_flash();
    }
}
