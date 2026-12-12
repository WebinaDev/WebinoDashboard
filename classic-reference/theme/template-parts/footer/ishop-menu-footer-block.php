<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_menu_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_menu_footer_block';
    }

    public function get_title() {
        return __('منوهای فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-footer-menu';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('locations', [
            'label' => __('محل‌های منو (با کاما)', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'footermenu1,footermenu2,footermenu3,footermenu4',
            'description' => __('کلید محل‌های منو با کاما جدا کنید', 'ishop'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__menu',
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .site-footer__menu h2',
        ]);
        $this->add_control('title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__menu h2' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'link_typo',
            'selector' => '{{WRAPPER}} .site-footer__menu a',
        ]);
        $this->add_control('link_color', [
            'label' => __('رنگ لینک', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__menu a' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('link_hover_color', [
            'label' => __('رنگ لینک هاور', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__menu a:hover' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $locations = array_filter(array_map('trim', explode(',', $s['locations'] ?? '')));
        if (empty($locations) || !function_exists('get_menu_by_theme_location')) return;
        ?>
        <div class="ishop-footer-menu-grid">
            <?php foreach ($locations as $loc):
                $menu_data = get_menu_by_theme_location($loc);
                if ($menu_data === null) continue;
            ?>
                <div class="ishop-footer-menu-cell">
                    <div class="site-footer__menu">
                        <h2><?= esc_html($menu_data['menu_name']) ?></h2>
                        <nav>
                            <ul>
                                <?php foreach ($menu_data['menu_items'] as $item): ?>
                                    <li><a href="<?= esc_url($item->url) ?>" title=""><?= esc_html($item->title) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
