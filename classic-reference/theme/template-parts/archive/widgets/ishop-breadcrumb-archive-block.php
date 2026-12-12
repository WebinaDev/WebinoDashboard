<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_breadcrumb_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_breadcrumb_archive_block';
    }

    public function get_title() {
        return __('مسیر راهنما (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-breadcrumb';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'bc_typo',
            'selector' => '{{WRAPPER}} .breadcrumb',
        ]);

        $this->add_control('bc_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .breadcrumb' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('bc_link_color', [
            'label' => __('رنگ لینک', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .breadcrumb a' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('bc_align', [
            'label' => __('چینش', 'ishop'),
            'type'  => Controls_Manager::CHOOSE,
            'options' => [
                'right'  => ['title' => __('راست', 'ishop'), 'icon' => 'eicon-text-align-right'],
                'center' => ['title' => __('وسط', 'ishop'), 'icon' => 'eicon-text-align-center'],
                'left'   => ['title' => __('چپ', 'ishop'), 'icon' => 'eicon-text-align-left'],
            ],
            'selectors' => ['{{WRAPPER}} .breadcrumb' => 'text-align: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        if (!class_exists('WooCommerce')) {
            return;
        }
        woocommerce_breadcrumb();
    }
}
