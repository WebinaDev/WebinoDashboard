<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_term_description_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_term_description_archive_block';
    }

    public function get_title() {
        return __('توضیحات دسته (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-term-desc';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'wrap_bg',
            'selector' => '{{WRAPPER}} .archive-content__wrapper',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .archive-content__wrapper-head-title',
        ]);

        $this->add_control('title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-content__wrapper-head-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'body_typo',
            'selector' => '{{WRAPPER}} .archive-content__wrapper-body',
        ]);

        $this->add_control('body_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-content__wrapper-body' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/archive/term-description');
    }
}
