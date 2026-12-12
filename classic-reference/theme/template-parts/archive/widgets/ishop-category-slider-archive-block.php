<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class ishop_category_slider_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_category_slider_archive_block';
    }

    public function get_title() {
        return __('اسلایدر دسته‌بندی (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-cat-slider';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('display_mode', [
            'label' => __('حالت نمایش', 'ishop'),
            'type'  => Controls_Manager::SELECT,
            'options' => [
                ''      => __('پیش‌فرض (تنظیمات قالب)', 'ishop'),
                'both'  => __('تصویر و عنوان', 'ishop'),
                'image' => __('فقط تصویر', 'ishop'),
                'title' => __('فقط عنوان', 'ishop'),
            ],
            'default' => '',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_card', [
            'label' => __('استایل - کارت', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('card_image_height', [
            'label' => __('ارتفاع تصویر', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px', '%', 'rem'],
            'range' => ['px' => ['min' => 20, 'max' => 300]],
            'selectors' => ['{{WRAPPER}} .archive-category-card__image img' => 'height: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .archive-category-card',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'card_title_typo',
            'selector' => '{{WRAPPER}} .archive-category-card__title',
        ]);

        $this->add_control('card_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-category-card__title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('card_active_color', [
            'label' => __('رنگ عنوان فعال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-category-card.active .archive-category-card__title' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (!empty($s['display_mode'])) {
            set_query_var('ishop_cat_slider_display_mode', $s['display_mode']);
        }
        get_template_part('template-parts/archive/category', 'slider');
        set_query_var('ishop_cat_slider_display_mode', '');
    }
}
