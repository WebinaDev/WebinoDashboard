<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_pagination_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_pagination_archive_block';
    }

    public function get_title() {
        return __('صفحه‌بندی (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-pagination';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'page_typo',
            'selector' => '{{WRAPPER}} .page-numbers',
        ]);

        $this->add_control('page_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .page-numbers' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('page_active_bg', [
            'label' => __('پس‌زمینه صفحه فعال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .page-numbers.current' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('page_active_color', [
            'label' => __('رنگ متن صفحه فعال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .page-numbers.current' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('page_align', [
            'label' => __('چینش', 'ishop'),
            'type'  => Controls_Manager::CHOOSE,
            'options' => [
                'right'  => ['title' => __('راست', 'ishop'), 'icon' => 'eicon-text-align-right'],
                'center' => ['title' => __('وسط', 'ishop'), 'icon' => 'eicon-text-align-center'],
                'left'   => ['title' => __('چپ', 'ishop'), 'icon' => 'eicon-text-align-left'],
            ],
            'selectors' => ['{{WRAPPER}} #archive-pagination-container' => 'text-align: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/archive/pagination');
    }
}
