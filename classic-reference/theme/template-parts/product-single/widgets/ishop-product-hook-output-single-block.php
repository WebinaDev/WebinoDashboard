<?php

defined('ABSPATH') || exit;

use Elementor\Controls_Manager;

class ishop_product_hook_output_single_block extends ishop_product_single_widget_base {

    public function get_name() {
        return 'ishop_product_hook_output_single_block';
    }

    public function get_title() {
        return __('خروجی افزونه‌های محصول', 'ishop');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'hook_section',
            array(
                'label' => __('ناحیه هوک', 'ishop'),
            )
        );

        $this->add_control(
            'hook_name',
            array(
                'label'   => __('هوک ووکامرس', 'ishop'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'woocommerce_single_product_summary',
                'options' => array(
                    'woocommerce_before_single_product_summary' => __('قبل از خلاصه محصول', 'ishop'),
                    'woocommerce_single_product_summary'        => __('خلاصه محصول', 'ishop'),
                    'woocommerce_after_single_product_summary'  => __('بعد از خلاصه محصول', 'ishop'),
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function get_ishop_section_key() {
        return 'hook-output';
    }

    public function render_ishop_product_section() {
        // Rendering is handled by render() so the selected hook remains filtered.
    }

    protected function render() {
        if (!class_exists('IShop_Product_Single_Renderer')) {
            return;
        }

        $settings = $this->get_settings_for_display();
        $hook = !empty($settings['hook_name'])
            ? (string) $settings['hook_name']
            : 'woocommerce_single_product_summary';

        IShop_Product_Single_Renderer::render_hook_region($hook);
    }
}
