<?php

defined('ABSPATH') || exit;

class ishop_product_gallery_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_gallery_single_block';
    }

    public function get_title() {
        return __('گالری محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'gallery';
    }

    protected function get_ishop_wrapper_profile() {
        return 'gallery';
    }

    public function render_ishop_product_section() {
        woocommerce_show_product_images();
    }
}
