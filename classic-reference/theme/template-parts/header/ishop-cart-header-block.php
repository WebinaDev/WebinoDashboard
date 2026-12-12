<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_cart_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_cart_header_block';
    }

    public function get_title() {
        return __('سبد خرید', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-cart';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('cart_title', [
            'label' => __('عنوان سبد', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'سبد‌خرید',
        ]);

        $this->add_control('empty_text', [
            'label' => __('متن خالی', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => '(:',
        ]);

        $this->add_control('show_minicart', [
            'label' => __('نمایش مینی‌سبد بازشو', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'label_on' => 'بله',
            'label_off' => 'خیر',
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_box', [
            'label' => __('استایل - باکس', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'cart_bg',
            'selector' => '{{WRAPPER}} .header-top-content__shopping-cart',
        ]);

        $this->add_responsive_control('cart_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .header-top-content__shopping-cart' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('cart_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__shopping-cart' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_text', [
            'label' => __('استایل - متن', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'cart_typo',
            'selector' => '{{WRAPPER}} .header-top-content__shopping-cart-title',
        ]);

        $this->add_control('cart_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__shopping-cart-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cart_count_color', [
            'label' => __('رنگ شمارنده', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__shopping-cart-logo-count, {{WRAPPER}} .header-top-content__shopping-cart-logo-empty' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        global $woocommerce;
        $settings = $this->get_settings_for_display();
        $title = !empty($settings['cart_title']) ? $settings['cart_title'] : 'سبد‌خرید';
        $empty = !empty($settings['empty_text']) ? $settings['empty_text'] : '(:';
        $show_mini = ($settings['show_minicart'] ?? 'yes') === 'yes';
        $count = $woocommerce && $woocommerce->cart ? $woocommerce->cart->cart_contents_count : 0;
        ?>
        <div class="header-top-content__cart-realtive">
            <a href="<?= esc_url(wc_get_cart_url()) ?>" id="header-top-content__mini-cart--handle">
                <span class="header-top-content__shopping-cart">
                    <span class="header-top-content__shopping-cart-title"><?= esc_html($title) ?></span>
                    <span class="header-top-content__shopping-cart-logo">
                        <?= $count == 0
                            ? '<span class="header-top-content__shopping-cart-logo-empty">' . esc_html($empty) . '</span>'
                            : '<span class="header-top-content__shopping-cart-logo-count">' . intval($count) . '</span>' ?>
                    </span>
                </span>
            </a>
            <?php if ($show_mini) : ?>
                <div class="header-top-content__mini-cart-wrapper woocommerce" style="display: none;">
                    <?php woocommerce_mini_cart(); ?>
                </div>
                <div class="header-top-content__mini-cart-overlay" style="display: none;"></div>
            <?php endif; ?>
        </div>
        <?php
    }
}
