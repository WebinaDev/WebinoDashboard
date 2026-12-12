<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_checkout_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_checkout_block';
    }

    public function get_title() {
        return __('تسویه حساب', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-checkout';
    }

    public function get_categories() {
        return ['ishopcart'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'checkout_title_typo',
            'selector' => '{{WRAPPER}} .checkout-top-title',
        ]);

        $this->add_control('checkout_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .checkout-top-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('checkout_label_color', [
            'label' => __('رنگ برچسب فیلدها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .checkout-main-form label' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('checkout_order_bg', [
            'label' => __('رنگ دکمه ثبت سفارش', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} #place_order' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('checkout_review_color', [
            'label' => __('رنگ مبالغ سفارش', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .checkout-side-table' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('checkout_points_color', [
            'label' => __('رنگ امتیاز', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .order-points' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('checkout_delivery_color', [
            'label' => __('رنگ بخش زمان ارسال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .checkout-main-delivery-time' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('checkout_main_padding', [
            'label' => __('فاصله داخلی محتوا', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .purchase-main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('checkout_sidebar_padding', [
            'label' => __('فاصله داخلی ستون کناری', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .purchase-sidebar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        if (!class_exists('WooCommerce')) {
            return;
        }
        echo do_shortcode('[woocommerce_checkout]');
    }
}
