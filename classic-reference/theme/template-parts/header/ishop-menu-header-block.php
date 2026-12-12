<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_menu_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_menu_header_block';
    }

    public function get_title() {
        return __('منو اصلی هدر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-menu';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    private function get_menu_locations() {
        $locations = get_registered_nav_menus();
        $out = ['' => __('— انتخاب —', 'ishop')];
        foreach ($locations as $key => $label) {
            $out[$key] = $label;
        }
        return $out;
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('menu_location', [
            'label' => __('محل منو', 'ishop'),
            'type'  => Controls_Manager::SELECT,
            'options' => $this->get_menu_locations(),
            'default' => 'mainmenu',
        ]);

        $this->add_control('menu_depth', [
            'label' => __('عمق منو', 'ishop'),
            'type'  => Controls_Manager::NUMBER,
            'default' => 4,
            'min' => 1,
            'max' => 5,
            'condition' => [
                'use_custom_walker!' => 'yes',
            ],
        ]);

        $this->add_control('use_custom_walker', [
            'label' => __('استفاده از واکر سفارشی', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_box', [
            'label' => __('استایل - باکس', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'menu_bg',
            'selector' => '{{WRAPPER}} .site-header__menu',
        ]);

        $this->add_responsive_control('menu_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .site-header__menu' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('menu_item_gap', [
            'label' => __('فاصله بین آیتم‌ها', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 0, 'max' => 80]],
            'selectors' => ['{{WRAPPER}} .site-header__menu ul > li' => 'margin-inline-end: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_text', [
            'label' => __('استایل - متن', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'menu_typo',
            'selector' => '{{WRAPPER}} .site-header__menu a',
        ]);

        $this->add_control('menu_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-header__menu a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('menu_hover_color', [
            'label' => __('رنگ متن هاور', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-header__menu a:hover' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $loc = !empty($s['menu_location']) ? $s['menu_location'] : 'mainmenu';
        $depth = !empty($s['menu_depth']) ? intval($s['menu_depth']) : 2;
        if (!has_nav_menu($loc)) return;
        $args = [
            'theme_location' => $loc,
            'depth' => $depth,
            'container' => false,
        ];
        if (($s['use_custom_walker'] ?? 'yes') === 'yes' && class_exists('Custom_Walker_Nav_Menu')) {
            $args['depth'] = 0;
            $args['walker'] = new Custom_Walker_Nav_Menu();
        }
        ?>
        <nav class="site-header__menu">
            <?php echo wp_nav_menu($args); ?>
        </nav>
        <?php
    }
}
