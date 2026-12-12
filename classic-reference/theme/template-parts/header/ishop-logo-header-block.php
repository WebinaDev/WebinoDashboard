<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class ishop_logo_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_logo_header_block';
    }

    public function get_title() {
        return __('لوگو', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-logo';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $default_logo = ishop_theme_util::get_theme_option('website_logo');
        $default_logo_url = is_array($default_logo) && !empty($default_logo['url']) ? $default_logo['url'] : '';

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('use_theme_defaults', [
            'label' => __('استفاده از تنظیمات قالب', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('logo', [
            'condition' => ['use_theme_defaults!' => 'yes'],
            'label' => __('انتخاب لوگو', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
            'default' => ['url' => $default_logo_url],
            'dynamic' => ['active' => true],
        ]);

        $this->add_control('logo_link', [
            'label' => __('لینک', 'ishop'),
            'type'  => Controls_Manager::URL,
            'default' => ['url' => site_url, 'is_external' => false, 'nofollow' => false],
            'placeholder' => site_url,
        ]);

        $this->add_control('logo_alt', [
            'label' => __('متن جایگزین', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => get_bloginfo('name'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_box', [
            'label' => __('استایل - باکس', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('logo_height', [
            'label' => __('ارتفاع تصویر', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px', '%', 'em', 'rem', 'vh'],
            'range' => ['px' => ['min' => 10, 'max' => 300]],
            'default' => ['unit' => 'px', 'size' => 54],
            'selectors' => ['{{WRAPPER}} .header-top-content__logo img' => 'height: {{SIZE}}{{UNIT}}; width: auto;'],
        ]);

        $this->add_responsive_control('logo_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__logo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('logo_margin', [
            'label' => __('فاصله بیرونی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__logo' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'logo_border',
            'selector' => '{{WRAPPER}} .header-top-content__logo img',
        ]);

        $this->add_responsive_control('logo_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__logo img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (($settings['use_theme_defaults'] ?? '') === 'yes') {
            $theme_logo = ishop_theme_util::get_theme_option('website_logo');
            $settings['logo'] = is_array($theme_logo) ? $theme_logo : [];
        }
        $logo_url = !empty($settings['logo']['url']) ? $settings['logo']['url'] : '';
        $link_url = !empty($settings['logo_link']['url']) ? $settings['logo_link']['url'] : site_url;
        $alt      = !empty($settings['logo_alt']) ? $settings['logo_alt'] : get_bloginfo('name');
        if (!$logo_url) return;
        ?>
        <a href="<?= esc_url($link_url) ?>" class="header-top-content__logo">
            <img src="<?= esc_url($logo_url) ?>" alt="<?= esc_attr($alt) ?>" fetchpriority="high">
        </a>
        <?php
    }
}
