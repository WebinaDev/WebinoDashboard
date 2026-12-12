<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_deleloper_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_deleloper_footer_block';
    }

    public function get_title() {
        return __('اعتبار توسعه‌دهنده', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-developer';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    protected function _register_controls() {
        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('use_theme_defaults', [
            'label' => __('استفاده از تنظیمات قالب', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('enable', [
            'label' => __('فعال', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('ishop_copyright_activity') == 1 ? 'yes' : '',
        ]);
        $this->add_control('title_text', [
            'label' => __('متن قبل', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('ishop_copyright_title_text'),
            'condition' => ['enable' => 'yes'],
        ]);
        $this->add_control('brand_link', [
            'label' => __('لینک برند', 'ishop'),
            'type'  => Controls_Manager::URL,
            'default' => ['url' => ishop_theme_util::get_theme_option('ishop_copyright_link')],
            'condition' => ['enable' => 'yes'],
        ]);
        $this->add_control('brand_text', [
            'label' => __('متن برند', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('ishop_copyright_text'),
            'condition' => ['enable' => 'yes'],
        ]);

        $default_logo = ishop_theme_util::get_theme_option('ishop_copyright_logo');
        $default_logo_url = is_array($default_logo) && !empty($default_logo['url']) ? $default_logo['url'] : '';
        $this->add_control('brand_logo', [
            'condition' => ['use_theme_defaults!' => 'yes'],
            'label' => __('لوگو برند', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
            'default' => ['url' => $default_logo_url],
            'condition' => ['enable' => 'yes'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'typo',
            'selector' => '{{WRAPPER}} .footer-content__company-name span, {{WRAPPER}} .footer-content__company-name a',
        ]);
        $this->add_control('text_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-content__company-name-developer' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('brand_color', [
            'label' => __('رنگ برند', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-content__company-name-brand' => 'color: {{VALUE}};'],
        ]);
        $this->add_responsive_control('logo_height', [
            'label' => __('ارتفاع لوگو', 'ishop'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 10, 'max' => 100]],
            'selectors' => ['{{WRAPPER}} .footer-content__company-names-logo img' => 'height: {{SIZE}}{{UNIT}}; width: auto;'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $theme_logo = ishop_theme_util::get_theme_option('ishop_copyright_logo');
            $s['brand_logo'] = is_array($theme_logo) ? $theme_logo : [];
        }
        if (($s['enable'] ?? '') !== 'yes') return;
        $brand_link = !empty($s['brand_link']['url']) ? $s['brand_link']['url'] : '#';
        $logo = !empty($s['brand_logo']['url']) ? $s['brand_logo']['url'] : '';
        ?>
        <span class="footer-content__company-names-logo">
            <span class="footer-content__company-name">
                <span class="footer-content__company-name-developer"><?= esc_html($s['title_text']) ?></span>
                <a href="<?= esc_url($brand_link) ?>" target="_blank" rel="nofollow" class="footer-content__company-name-brand"><?= esc_html($s['brand_text']) ?></a>
            </span>
            <?php if ($logo): ?>
                <img src="<?= esc_url($logo) ?>" alt="<?= esc_attr($s['brand_text']) ?>">
            <?php endif; ?>
        </span>
        <?php
    }
}
