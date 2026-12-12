<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_blog_breadcrumb_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_breadcrumb_single_block';
    }

    public function get_title() {
        return __('مسیر راهنما و اشتراک‌گذاری', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-breadcrumb';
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
            'name' => 'crumb_typo',
            'selector' => '{{WRAPPER}} .breadcrumb__breadcrum',
        ]);

        $this->add_control('crumb_color', [
            'label' => __('رنگ مسیر راهنما', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .breadcrumb__breadcrum' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('share_label_color', [
            'label' => __('رنگ برچسب اشتراک‌گذاری', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__share' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('share_icon_color', [
            'label' => __('رنگ آیکن‌های شبکه‌اجتماعی', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .single-blog__rate-social ul li a' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('crumb_margin', [
            'label' => __('فاصله بیرونی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => ['{{WRAPPER}} .d-flex' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/single/breadcrumb-share');
    }
}
