<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_about_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_about_footer_block';
    }

    public function get_title() {
        return __('درباره ما فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-footer-about';
    }

    public function get_categories() {
        return ['ishopfooter'];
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
            'label' => __('لوگو', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
            'default' => ['url' => $default_logo_url],
        ]);
        $this->add_control('description', [
            'label' => __('متن درباره ما', 'ishop'),
            'type'  => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('footer_about_us'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('logo_height', [
            'label' => __('ارتفاع لوگو', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 20, 'max' => 300]],
            'selectors' => ['{{WRAPPER}} .site-footer__about-ttl img' => 'height: {{SIZE}}{{UNIT}}; width: auto;'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'desc_typo',
            'selector' => '{{WRAPPER}} .site-footer__about-desc p',
        ]);
        $this->add_control('desc_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__about-desc p' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__about',
        ]);
        $this->add_responsive_control('box_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .site-footer__about' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $theme_logo = ishop_theme_util::get_theme_option('website_logo');
            $s['logo'] = is_array($theme_logo) ? $theme_logo : [];
        }
        $logo = !empty($s['logo']['url']) ? $s['logo']['url'] : '';
        ?>
        <div class="site-footer__about">
            <div class="site-footer__about-ttl">
                <?php if ($logo): ?><img src="<?= esc_url($logo) ?>" alt="<?= esc_attr(site_title) ?>"><?php endif; ?>
            </div>
            <div class="site-footer__about-desc">
                <p><?= wp_kses_post($s['description']) ?></p>
            </div>
        </div>
        <?php
    }
}
