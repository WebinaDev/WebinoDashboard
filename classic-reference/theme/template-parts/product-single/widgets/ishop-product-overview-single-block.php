<?php

defined('ABSPATH') || exit;

/**
 * Compatibility adapter for published Elementor templates created before the
 * product sections became independent widgets.
 */
class ishop_product_overview_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_overview_single_block';
    }

    public function get_title() {
        return __('نمای کلی محصول (سازگاری)', 'ishop');
    }

    public function show_in_panel() {
        return false;
    }

    protected function get_ishop_section_key() {
        return 'legacy-overview';
    }

    public function render_ishop_product_section() {
        // Compatibility rendering uses the shared composite renderer below.
    }

    protected function render() {
        if (!class_exists('IShop_Product_Single_Renderer')) {
            return;
        }
        IShop_Product_Single_Renderer::render_overview(false);
    }
}
