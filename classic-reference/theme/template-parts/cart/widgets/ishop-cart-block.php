<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_cart_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_cart_block';
    }

    public function get_title() {
        return __('سبد خرید', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-cart';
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
            'name' => 'cart_typo',
            'selector' => '{{WRAPPER}} .purchase-wrapper',
        ]);

        $this->add_control('cart_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cart-title-wrapper' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cart_checkout_bg', [
            'label' => __('رنگ دکمه ادامه خرید', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .checkout-button' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('cart_future_color', [
            'label' => __('رنگ دکمه خرید بعدی', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .product-next-cart' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cart_totals_color', [
            'label' => __('رنگ مبالغ', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .cart-side-table--value' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cart_points_color', [
            'label' => __('رنگ امتیاز', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .order-points' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('cart_main_padding', [
            'label' => __('فاصله داخلی محتوا', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .purchase-main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('cart_sidebar_padding', [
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
        echo do_shortcode('[woocommerce_cart]');
    }
}
