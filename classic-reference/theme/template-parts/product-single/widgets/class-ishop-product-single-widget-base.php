<?php

defined('ABSPATH') || exit;

abstract class ishop_product_single_widget_base extends \Elementor\Widget_Base {

    public function get_categories() {
        return array('ishopproductsingle');
    }

    public function get_keywords() {
        return array('ishop', 'woocommerce', 'product', 'محصول');
    }

    public function get_script_depends() {
        return array('ishop-theme');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-product';
    }

    /**
     * Section key used by the request-level duplicate guard.
     */
    abstract protected function get_ishop_section_key();

    /**
     * Legacy wrapper profile used by this widget.
     */
    protected function get_ishop_wrapper_profile() {
        return 'none';
    }

    /**
     * Call only the WooCommerce callback owned by this widget.
     */
    abstract protected function render_ishop_product_section();

    protected function render() {
        if (!class_exists('WooCommerce') || !class_exists('IShop_Product_Single_Renderer')) {
            return;
        }

        IShop_Product_Single_Renderer::render_section(
            $this->get_ishop_section_key(),
            $this->get_ishop_wrapper_profile(),
            array($this, 'render_ishop_product_section')
        );
    }
}
