<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_blog_card_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_card_single_block';
    }

    public function get_title() {
        return __('کارت نویسنده و اطلاعات مقاله', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-card';
    }

    public function get_categories() {
        return ['ishopsingle'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'card_bg',
            'selector' => '{{WRAPPER}} .article-single',
        ]);

        $this->add_responsive_control('card_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .article-single' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'label' => __('تایپوگرافی نام نویسنده', 'ishop'),
            'selector' => '{{WRAPPER}} .article-single__author-name',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'author_bio_typo',
            'label' => __('تایپوگرافی بیوگرافی نویسنده', 'ishop'),
            'selector' => '{{WRAPPER}} .article-single__author-bio',
        ]);

        $this->add_control('meta_color', [
            'label' => __('رنگ متادیتا', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .article-single__item span, {{WRAPPER}} .article-single__item em' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/sidebar-card');
    }
}
