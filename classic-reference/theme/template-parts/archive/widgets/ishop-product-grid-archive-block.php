<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_product_grid_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_product_grid_archive_block';
    }

    public function get_title() {
        return __('شبکه محصولات (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-product-grid';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('grid_gap', [
            'label' => __('فاصله بین محصولات', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px', 'rem'],
            'range' => ['px' => ['min' => 0, 'max' => 60]],
            'selectors' => [
                '{{WRAPPER}} #msk_product_archive' => 'gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('notfound_color', [
            'label' => __('رنگ پیام «موردی یافت نشد»', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .product-archive-notfound' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('grid_margin', [
            'label' => __('فاصله بیرونی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} #msk_product_archive' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/archive/product-grid');
    }
}
