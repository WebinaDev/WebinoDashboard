<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_amazing_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_amazing_header_block';
    }

    public function get_title() {
        return __('پیشنهاد شگفت‌انگیز هدر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-amazing-header';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('offer_date', [
            'label' => __('تاریخ پایان شمارنده', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'description' => __('فرمت قابل‌فهم برای strtotime، مثلا 2026-12-31 23:59:59', 'ishop'),
            'default' => ishop_theme_util::get_theme_option('header_offers_date'),
        ]);

        $this->add_control('offer_text', [
            'label' => __('عنوان آفر (بالای شمارنده)', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_offers_text'),
        ]);

        $this->add_control('remaining_text', [
            'label' => __('متن «فرصت باقی مانده»', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'فرصت باقی مانده',
        ]);

        $this->add_control('show_link', [
            'label' => __('نمایش لینک شگفت‌انگیز', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('header_offers_activation') == 1 ? 'yes' : '',
        ]);

        $this->add_control('offer_link', [
            'label' => __('لینک', 'ishop'),
            'type'  => Controls_Manager::URL,
            'default' => ['url' => ishop_theme_util::get_theme_option('header_offers_link')],
            'condition' => ['show_link' => 'yes'],
        ]);

        $this->add_control('offer_link_title', [
            'label' => __('عنوان لینک', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_offers_link_text_title'),
            'condition' => ['show_link' => 'yes'],
        ]);

        $this->add_control('offer_link_subtitle', [
            'label' => __('زیرعنوان لینک', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_offers_link_text_subtitle'),
            'condition' => ['show_link' => 'yes'],
        ]);

        $this->add_control('offer_icon', [
            'label' => __('آیکون لینک', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
            'default' => ['url' => theme_assets . '/img/discount-circle.svg'],
            'condition' => ['show_link' => 'yes'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_timer', [
            'label' => __('استایل - تایمر', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'timer_typo',
            'selector' => '{{WRAPPER}} .header-category-off-content__off-timer-title-timer-numebr',
        ]);

        $this->add_control('timer_color', [
            'label' => __('رنگ شمارنده', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__off-timer-title-timer-numebr' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'timer_num_bg',
            'selector' => '{{WRAPPER}} .header-category-off-content__off-timer-title-timer-numebr',
        ]);

        $this->add_control('timer_title_color', [
            'label' => __('رنگ عنوان آفر', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__off-timer-title-title-black-friday' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_link', [
            'label' => __('استایل - لینک', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => ['show_link' => 'yes'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'link_title_typo',
            'selector' => '{{WRAPPER}} .header-category-off-content__off-amazing-title',
        ]);

        $this->add_control('link_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__off-amazing-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('link_subtitle_color', [
            'label' => __('رنگ زیرعنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__off-amazing-subtitle' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('icon_size', [
            'label' => __('سایز آیکون', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 16, 'max' => 120]],
            'selectors' => ['{{WRAPPER}} .header-category-off-content__off-amazing-logo img' => 'width: {{SIZE}}{{UNIT}}; height: auto;'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $date = !empty($s['offer_date']) ? $s['offer_date'] : '';
        $offer_text = $s['offer_text'] ?? '';
        $remain = $s['remaining_text'] ?? 'فرصت باقی مانده';
        $show_link = ($s['show_link'] ?? '') === 'yes';
        $link = !empty($s['offer_link']['url']) ? $s['offer_link']['url'] : '#';
        $link_title = $s['offer_link_title'] ?? '';
        $link_subtitle = $s['offer_link_subtitle'] ?? '';
        $icon = !empty($s['offer_icon']['url']) ? $s['offer_icon']['url'] : theme_assets . '/img/discount-circle.svg';

        $show_timer = false;
        if (!empty($date)) {
            $ts = strtotime($date);
            if ($ts && $ts > time()) $show_timer = true;
        }
        ?>
        <?php if ($show_timer): ?>
            <div class="header-category-off-content__sep"></div>
            <span class="header-category-off-content__off-timer-title">
                <span class="header-category-off-content__off-timer-title-title">
                    <span class="header-category-off-content__off-timer-title-title-black-friday"><?= esc_html($offer_text) ?></span>
                    <span class="header-category-off-content__off-timer-title-title-remaining-time"><?= esc_html($remain) ?></span>
                </span>
                <span class="header-category-off-content__off-timer-title-timer" id="header-offers-timer" data-date="<?= esc_attr($date) ?>">
                    <span class="header-category-off-content__off-timer-title-timer-numebrs" id="seconds">
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                    </span>
                    <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                    <span class="header-category-off-content__off-timer-title-timer-numebrs" id="minutes">
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                    </span>
                    <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                    <span class="header-category-off-content__off-timer-title-timer-numebrs" id="hours">
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                    </span>
                    <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                    <span class="header-category-off-content__off-timer-title-timer-numebrs" id="days">
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                        <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                    </span>
                </span>
            </span>
        <?php endif; ?>
        <?php if ($show_link): ?>
            <div class="header-category-off-content__sep"></div>
            <a href="<?= esc_url($link) ?>" class="header-category-off-content__off-amazing">
                <span class="header-category-off-content__off-amazing-title"><?= esc_html($link_title) ?></span>
                <span class="header-category-off-content__off-amazing-title-logo">
                    <span class="header-category-off-content__off-amazing-subtitle"><?= esc_html($link_subtitle) ?></span>
                    <span class="header-category-off-content__off-amazing-logo"><img src="<?= esc_url($icon) ?>" alt=""></span>
                </span>
            </a>
        <?php endif; ?>
        <?php
    }
}
