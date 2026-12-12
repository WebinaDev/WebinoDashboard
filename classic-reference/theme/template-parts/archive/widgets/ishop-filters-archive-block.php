<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_filters_archive_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_filters_archive_block';
    }

    public function get_title() {
        return __('فیلترها (آرشیو)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-filters';
    }

    public function get_categories() {
        return ['ishoparchive'];
    }

    private function has_price_filter() {
        return $this->get_settings_for_display('show_price') === 'yes'
            && ishop_theme_util::get_theme_option('shop_sidebar_activity') == 1;
    }

    public function get_script_depends() {
        return $this->has_price_filter() ? ['ishop-theme', 'ishop-nouislider'] : ['ishop-theme'];
    }

    public function get_style_depends() {
        return $this->has_price_filter() ? ['ishop-theme', 'ishop-nouislider'] : ['ishop-theme'];
    }

    private function opt_switch($key) {
        return ishop_theme_util::get_theme_option($key) == 1 ? 'yes' : '';
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('نمایش فیلترها', 'ishop')]);

        $this->add_control('show_price', [
            'label' => __('فیلتر قیمت', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => $this->opt_switch('shop_sidebar_price_filters'),
        ]);

        $this->add_control('show_color', [
            'label' => __('فیلتر رنگ', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => $this->opt_switch('shop_sidebar_color_picker_filters'),
        ]);

        $this->add_control('show_instock', [
            'label' => __('فیلتر موجودی', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => $this->opt_switch('shop_sidebar_instock_filters'),
        ]);

        $this->add_control('show_inoffer', [
            'label' => __('فیلتر تخفیف‌دار', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => $this->opt_switch('shop_sidebar_inoffer_filters'),
        ]);

        $this->add_control('show_samedaydelivery', [
            'label' => __('فیلتر ارسال روز', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => $this->opt_switch('shop_sidebar_samedaydelivery_filters'),
        ]);

        $this->add_control('taxonomy_note', [
            'type' => Controls_Manager::RAW_HTML,
            'raw'  => __('فیلترهای دسته‌بندی/برند از تنظیمات قالب کنترل می‌شوند.', 'ishop'),
            'content_classes' => 'elementor-descriptor',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'side_bg',
            'selector' => '{{WRAPPER}} .archive-content__side',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'filter_title_typo',
            'selector' => '{{WRAPPER}} .ishop-archive-filter-head-title',
        ]);

        $this->add_control('filter_title_color', [
            'label' => __('رنگ عنوان فیلتر', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .ishop-archive-filter-head-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('filter_label_color', [
            'label' => __('رنگ متن گزینه‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .ishop-archive-filter-body--select-label-text' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'filter_wrapper_border',
            'selector' => '{{WRAPPER}} .ishop-archive-filter-wrapper',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        set_query_var('ishop_filter_overrides', array(
            'price_filters'           => ($s['show_price'] === 'yes') ? 1 : 0,
            'color_picker_filters'    => ($s['show_color'] === 'yes') ? 1 : 0,
            'instock_filters'         => ($s['show_instock'] === 'yes') ? 1 : 0,
            'inoffer_filters'         => ($s['show_inoffer'] === 'yes') ? 1 : 0,
            'samedaydelivery_filters' => ($s['show_samedaydelivery'] === 'yes') ? 1 : 0,
        ));

        get_template_part('template-parts/archive/shop', 'sidebar');

        set_query_var('ishop_filter_overrides', '');
    }
}
