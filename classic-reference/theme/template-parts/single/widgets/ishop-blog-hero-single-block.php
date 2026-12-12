<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_blog_hero_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_hero_single_block';
    }

    public function get_title() {
        return __('عنوان و تصویر شاخص', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-hero';
    }

    public function get_categories() {
        return ['ishopsingle'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'h1_typo',
            'selector' => '{{WRAPPER}} .single-blog__excerpt h1',
        ]);

        $this->add_control('h1_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__excerpt h1' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'excerpt_typo',
            'selector' => '{{WRAPPER}} .single-blog__excerpt p',
        ]);

        $this->add_control('excerpt_color', [
            'label' => __('رنگ خلاصه', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__excerpt p' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('thumb_radius', [
            'label' => __('گردی گوشه تصویر', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => ['px' => ['min' => 0, 'max' => 80]],
            'selectors' => ['{{WRAPPER}} .single-blog__thumbnail img' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/hero');
    }
}
