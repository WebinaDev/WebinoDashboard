<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_copyright_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_copyright_footer_block';
    }

    public function get_title() {
        return __('کپی‌رایت فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-copyright';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('copyright_text', [
            'label' => __('متن کپی‌رایت', 'ishop'),
            'type'  => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('footer_copyright_text'),
        ]);
        $this->add_control('copyright_year', [
            'label' => __('سال', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('footer_copyright_year'),
        ]);
        $this->add_control('show_backtop', [
            'label' => __('نمایش دکمه بازگشت به بالا', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);
        $this->add_control('backtop_text', [
            'label' => __('متن دکمه برگشت', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'برگشت به بالا',
            'condition' => ['show_backtop' => 'yes'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'text_typo',
            'selector' => '{{WRAPPER}} .footer-content__material-and-moral-rights-text',
        ]);
        $this->add_control('text_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-content__material-and-moral-rights-text, {{WRAPPER}} .footer-content__material-and-moral-rights-year' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('btn_color', [
            'label' => __('رنگ دکمه برگشت', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-back-to-up__content-title' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $show_backtop = ($s['show_backtop'] ?? 'yes') === 'yes';
        ?>
        <?php if ($show_backtop): ?>
            <div class="footer-back-to-up">
                <div class="footer-back-to-up__line"></div>
                <button class="footer-back-to-up__button goTopBtn">
                    <span class="footer-back-to-up__content">
                        <span class="footer-back-to-up__content-title"><?= esc_html($s['backtop_text']) ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M12.1206 9.27912L8.31728 5.47579C7.86812 5.02662 7.13312 5.02662 6.68395 5.47579L2.88062 9.27912" stroke="#4D5E8A" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </button>
            </div>
        <?php endif; ?>
        <span class="footer-content__material-and-moral-rights">
            <span class="footer-content__material-and-moral-rights-text"><?= wp_kses_post($s['copyright_text']) ?></span>
            <span class="footer-content__material-and-moral-rights-year"><?= esc_html($s['copyright_year']) ?></span>
        </span>
        <?php
    }
}
