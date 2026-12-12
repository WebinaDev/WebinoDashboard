<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_blog_rating_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_rating_single_block';
    }

    public function get_title() {
        return __('امتیاز و اشتراک‌گذاری', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-rating';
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
            'name' => 'rate_bg',
            'selector' => '{{WRAPPER}} .single-blog__rate-part',
        ]);

        $this->add_responsive_control('rate_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .single-blog__rate-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'rate_title_typo',
            'selector' => '{{WRAPPER}} .single-blog__rate-title',
        ]);

        $this->add_control('rate_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__rate-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('star_color', [
            'label' => __('رنگ ستاره‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__rate-star .icon-star' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/rating');
    }
}
