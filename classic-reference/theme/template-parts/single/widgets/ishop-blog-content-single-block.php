<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_blog_content_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_content_single_block';
    }

    public function get_title() {
        return __('محتوای مقاله', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-content';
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
            'name' => 'body_typo',
            'selector' => '{{WRAPPER}} .content',
        ]);

        $this->add_control('body_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .content' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('heading_color', [
            'label' => __('رنگ سرتیترها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .content h2, {{WRAPPER}} .content h3, {{WRAPPER}} .content h4' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('link_color', [
            'label' => __('رنگ لینک‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .content a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('faq_q_color', [
            'label' => __('رنگ سوال پرسش‌های متداول', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__faq li > span' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/content');
    }
}
