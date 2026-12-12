<?php

defined('ABSPATH') || exit;

class ishop_product_services_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_services_single_block';
    }

    public function get_title() {
        return __('خدمات محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'services';
    }

    protected function get_ishop_wrapper_profile() {
        return 'services';
    }

    public function render_ishop_product_section() {
        ishop_get_single_services();
    }
}
