<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_megamenu_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_megamenu_header_block';
    }

    public function get_title() {
        return __('مگامنو هدر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-megamenu';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('megamenu_title', [
            'label' => __('عنوان دکمه', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('megamenu_title'),
        ]);

        $this->add_control('menu_location', [
            'label' => __('محل منو مگامنو', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'megamenu',
            'description' => __('کلید محل منو در ثبت‌شده‌های وردپرس', 'ishop'),
        ]);

        $this->add_control('view_all_prefix', [
            'label' => __('متن «مشاهده همه»', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'مشاهده همه محصولات',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_btn', [
            'label' => __('استایل - دکمه', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'btn_bg',
            'selector' => '{{WRAPPER}} .header-category-off-content__categoty-main',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'btn_typo',
            'selector' => '{{WRAPPER}} .header-category-off-content__categoty-main-title',
        ]);

        $this->add_control('btn_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__categoty-main-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('btn_icon_color', [
            'label' => __('رنگ آیکون منو', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-category-off-content__categoty-main svg path' => 'stroke: {{VALUE}};'],
        ]);

        $this->add_responsive_control('btn_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .header-category-off-content__categoty-main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('btn_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .header-category-off-content__categoty-main' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_panel', [
            'label' => __('استایل - پنل مگامنو', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'panel_bg',
            'selector' => '{{WRAPPER}} .megaMenu .wrapper',
        ]);

        $this->add_control('parent_link_color', [
            'label' => __('رنگ دسته والد', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .megaMenu-parent-cat-col a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('child_link_color', [
            'label' => __('رنگ دسته فرزند', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .megaMenu-childs-cat-col a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('active_bg', [
            'label' => __('پس‌زمینه آیتم فعال', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .megaMenu-parent-cat-col a.mm-active' => 'background-color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $title = $s['megamenu_title'] ?? '';
        $loc = !empty($s['menu_location']) ? $s['menu_location'] : 'megamenu';
        $view_all = $s['view_all_prefix'] ?? 'مشاهده همه محصولات';

        if (!function_exists('ishop_get_recursive_menu_tree') || !function_exists('get_megamenu_item_url')) return;
        $megamenu_stuff = ishop_get_recursive_menu_tree($loc);
        if (empty($megamenu_stuff)) return;
        $keys = array_keys($megamenu_stuff);
        $first_key = reset($keys);
        ?>
        <a class="header-category-off-content__categoty-main site-header__cat-product megaMenuBtn" id="megaMenuBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17" fill="none">
                <path d="M2.74683 4.9585H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
                <path d="M2.74683 9.9165H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
                <path d="M2.74683 14.875H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
            </svg>
            <span class="header-category-off-content__categoty-main-title"><?= esc_html($title) ?></span>
        </a>
        <div class="megaMenu ishop-elementor-megaMenu">
            <div class="wrapper">
                <div class="megaMenu-parent-cat-col">
                    <ul>
                        <?php foreach ($megamenu_stuff as $parent_id => $parent_item):
                            $cat_thumbnail_id = get_term_meta($parent_item['item']->object_id, 'thumbnail_id', true);
                            $cat_thumbnail_url = wp_get_attachment_url($cat_thumbnail_id);
                            $parent_url = get_megamenu_item_url($parent_item['item']);
                        ?>
                            <li>
                                <a href="<?= esc_url($parent_url) ?>" class="<?= ($first_key === $parent_id) ? 'mm-active' : '' ?>">
                                    <span>
                                        <?= $cat_thumbnail_url ? '<img src="' . esc_url($cat_thumbnail_url) . '" alt="' . esc_attr($parent_item['item']->title) . '">' : '' ?>
                                        <?= esc_html($parent_item['item']->title) ?>
                                    </span>
                                    <i class="icon-arr-left"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="megaMenu-childs-cat-col">
                    <?php foreach ($megamenu_stuff as $parent_id => $parent_item):
                        $parent_url = get_megamenu_item_url($parent_item['item']);
                    ?>
                        <div class="megaMenu-childs-cat-col--item <?= ($first_key === $parent_id) ? 'mm-active' : '' ?>">
                            <div class="megaMenu-childs-cat-col--parent">
                                <a href="<?= esc_url($parent_url) ?>"><?= esc_html($view_all . ' ' . $parent_item['item']->title) ?></a>
                            </div>
                            <div class="megaMenu-childs-cat-col--child">
                                <?php ishop_render_desktop_megamenu_children($parent_item['children']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="megaMenuLayer"></div>
        <?php
    }
}
