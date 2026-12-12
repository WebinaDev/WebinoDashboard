<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_contact_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_contact_footer_block';
    }

    public function get_title() {
        return __('اطلاعات تماس فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-footer-contact';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    protected function _register_controls() {
        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('phone_title', [
            'label' => __('عنوان تلفن', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_call_number_title'),
        ]);
        $this->add_control('phone', [
            'label' => __('شماره تلفن', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_call_number'),
        ]);
        $this->add_control('phone_2', [
            'label' => __('شماره تلفن دوم', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_call_number_2'),
            'description' => __('در صورت خالی بودن نمایش داده نمی‌شود.', 'ishop'),
        ]);
        $this->add_control('phone_3', [
            'label' => __('شماره تلفن سوم', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_call_number_3'),
            'description' => __('در صورت خالی بودن نمایش داده نمی‌شود.', 'ishop'),
        ]);
        $this->add_control('email_title', [
            'label' => __('عنوان ایمیل', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_email_title'),
        ]);
        $this->add_control('email', [
            'label' => __('ایمیل', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('support_email'),
        ]);
        $this->add_control('address_title', [
            'label' => __('عنوان آدرس', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('footer_address_title'),
        ]);
        $this->add_control('address', [
            'label' => __('آدرس', 'ishop'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('footer_address'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__call-center-first',
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .site-footer__call-info-ttl h2',
        ]);
        $this->add_control('title_color', [
            'label' => __('رنگ عناوین', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__call-info-ttl h2, {{WRAPPER}} .site-footer__call-info-ttl span' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('value_color', [
            'label' => __('رنگ مقادیر', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__call-info span' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('icon_color', [
            'label' => __('رنگ آیکون', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__call-info i' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $phones = array_values(array_filter(array_map('trim', array(
            (string) ($s['phone'] ?? ''),
            (string) ($s['phone_2'] ?? ''),
            (string) ($s['phone_3'] ?? ''),
        )), 'strlen'));
        ?>
        <div class="site-footer__call-center-first">
            <div class="site-footer__call-info-ttl">
                <h2><?= esc_html($s['phone_title']) ?></h2>
                <span><?= esc_html($s['email_title']) ?></span>
                <span><?= esc_html($s['address_title']) ?></span>
            </div>
            <div class="site-footer__call-info">
                <div class="site-footer__phone">
                    <?php foreach ($phones as $i => $phone) : ?>
                        <?php if ($i > 0) : ?><span class="site-footer__phone-sep">-</span><?php endif; ?>
                        <a href="tel:<?= esc_attr($phone) ?>"><span><?= esc_html($phone) ?></span></a>
                    <?php endforeach; ?>
                    <i class="icon-phone"></i>
                </div>
                <a href="mailto:<?= esc_attr($s['email']) ?>" class="site-footer__email">
                    <span><?= esc_html($s['email']) ?></span>
                    <i class="icon-envelope"></i>
                </a>
                <div class="site-footer__address">
                    <span><?= esc_html($s['address']) ?></span>
                    <i class="icon-bookmark"></i>
                </div>
            </div>
        </div>
        <?php
    }
}
