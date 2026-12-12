<?php

defined('ABSPATH') || exit;

class ishop_product_excerpt_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_excerpt_single_block';
    }

    public function get_title() {
        return __('توضیح کوتاه محصول', 'ishop');
    }

    protected function get_ishop_section_key() {
        return 'excerpt';
    }

    protected function get_ishop_wrapper_profile() {
        return 'details';
    }

    public function render_ishop_product_section() {
        woocommerce_template_single_excerpt();
    }
}
