<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_thankyou_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_thankyou_block';
    }

    public function get_title() {
        return __('تشکر / تکمیل سفارش', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-thankyou';
    }

    public function get_categories() {
        return ['ishopcart'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('thankyou_steps_color', [
            'label' => __('رنگ مراحل خرید', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .purchasing-process--navigation-item-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('thankyou_points_color', [
            'label' => __('رنگ امتیاز دریافتی', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .purchasing-process--point-info' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'thankyou_overview_typo',
            'selector' => '{{WRAPPER}} .woocommerce-order-overview',
        ]);

        $this->add_control('thankyou_overview_color', [
            'label' => __('رنگ جزئیات سفارش', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .woocommerce-order-overview' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('thankyou_cupon_title_color', [
            'label' => __('رنگ درصد کد هدیه', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .thankyou-cupon-inner--detail-title, {{WRAPPER}} .thankyou-cupon-inner--action-code' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('thankyou_cupon_button_bg', [
            'label' => __('رنگ دکمه کپی کد', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .thankyou-cupon-inner--action-button' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('thankyou_order_padding', [
            'label' => __('فاصله داخلی بخش سفارش', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .woocommerce-order' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        if (!class_exists('WooCommerce')) {
            return;
        }

        // Thankyou is the Checkout page's "order-received" endpoint; WooCommerce's
        // [woocommerce_checkout] shortcode swaps to thankyou.php only on that endpoint.
        // Render it ONLY there, so this widget never emits a second <form class="checkout">
        // (duplicate #order_review / #payment ids) that would break WooCommerce checkout
        // JS when the Checkout and Thankyou widgets sit on the same page.
        if (function_exists('is_order_received_page') && is_order_received_page()) {
            echo do_shortcode('[woocommerce_checkout]');
            return;
        }

        // No live order outside the order-received endpoint (e.g. the Elementor editor):
        // show a hint instead of a blank widget.
        if (
            class_exists('\Elementor\Plugin') &&
            (\Elementor\Plugin::instance()->editor->is_edit_mode() || \Elementor\Plugin::instance()->preview->is_preview_mode())
        ) {
            echo '<div class="elementor-alert elementor-alert-info">'
                . esc_html__('این ویجت فقط در صفحه «دریافت سفارش» (پس از تکمیل خرید) نمایش داده می‌شود.', 'ishop')
                . '</div>';
        }
    }
}
