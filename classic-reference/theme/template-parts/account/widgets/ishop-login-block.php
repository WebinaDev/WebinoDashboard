<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_login_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_login_block';
    }

    public function get_title() {
        return __('ورود و حساب کاربری', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-login';
    }

    public function get_categories() {
        return ['ishopaccount'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'login_typo',
            'selector' => '{{WRAPPER}} .authentication-main-card',
        ]);

        $this->add_control('login_title_color', [
            'label' => __('رنگ عنوان کارت‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .authentication-main-head-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'login_card_bg',
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .authentication-main-card',
        ]);

        $this->add_control('login_submit_bg', [
            'label' => __('رنگ دکمه‌های ادامه/ورود', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .authentication-main-phone-form-submit--send, {{WRAPPER}} .authentication-main-otp-form-submit--send, {{WRAPPER}} .authentication-main-login-form-submit--send, {{WRAPPER}} .authentication-main-forget-password-form-submit--send, {{WRAPPER}} .authentication-main-details-form-submit--send' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('login_input_color', [
            'label' => __('رنگ متن فیلدها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .authentication-main-form-group-input input' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('login_input_border', [
            'label' => __('رنگ حاشیه فیلدها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .authentication-main-form-group-input' => 'border-color: {{VALUE}};'],
        ]);

        $this->add_control('login_footer_color', [
            'label' => __('رنگ متن پاورقی', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .authentication-footer' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('login_card_padding', [
            'label' => __('فاصله داخلی کارت', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .authentication-main-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        if (!class_exists('WooCommerce')) {
            return;
        }
        echo do_shortcode('[woocommerce_my_account]');
    }
}
