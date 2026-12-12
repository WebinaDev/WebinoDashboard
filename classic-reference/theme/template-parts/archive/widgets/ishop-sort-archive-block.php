<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_sort_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_sort_archive_block';
    }

    public function get_title() {
        return __('مرتب‌سازی (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-sort';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('sort_title', [
            'label' => __('عنوان', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'مرتب‌سازی',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'sort_bg',
            'selector' => '{{WRAPPER}} .archive-content__sort-by',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'sort_typo',
            'selector' => '{{WRAPPER}} .archive-content__sort-by ul a',
        ]);

        $this->add_control('sort_color', [
            'label' => __('رنگ گزینه‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-content__sort-by ul a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('sort_active_color', [
            'label' => __('رنگ گزینه فعال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-content__sort-by ul a.active' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('sort_title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .archive-content__sort-by > span' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'sort_border',
            'selector' => '{{WRAPPER}} .archive-content__sort-by',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $title = !empty($s['sort_title']) ? $s['sort_title'] : 'مرتب‌سازی';
        set_query_var('ishop_sort_title', $title);
        ?>
        <div class="archive-content__content-title">
            <?php get_template_part('template-parts/archive/sort'); ?>
        </div>
        <?php
        set_query_var('ishop_sort_title', '');
    }
}
