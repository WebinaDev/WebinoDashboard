<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_blog_related_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_related_single_block';
    }

    public function get_title() {
        return __('مطالب مرتبط', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-related';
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
            'name' => 'rel_title_typo',
            'selector' => '{{WRAPPER}} .head-section__right--related span',
        ]);

        $this->add_control('rel_title_color', [
            'label' => __('رنگ عنوان بخش', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .head-section__right--related span' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('rel_item_title_color', [
            'label' => __('رنگ عنوان مقالات', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__relate-caption h2 a' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('rel_gap', [
            'label' => __('فاصله بین مقالات', 'ishop'),
            'type'  => Controls_Manager::SLIDER,
            'size_units' => ['px', 'rem'],
            'range' => ['px' => ['min' => 0, 'max' => 60]],
            'selectors' => ['{{WRAPPER}} .single-blog__related .row' => 'gap: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/related');
    }
}
