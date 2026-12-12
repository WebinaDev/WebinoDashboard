<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_pay_ways_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_pay_ways_footer_block';
    }

    public function get_title() {
        return __('روش‌های پرداخت فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-pay-ways';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    private function defaults_from_theme_option() {
        $opt = ishop_theme_util::get_theme_option('footer_pay_ways');
        $titles = is_array($opt) && !empty($opt['footer_pay_ways_title']) ? $opt['footer_pay_ways_title'] : [];
        $links  = is_array($opt) && !empty($opt['footer_pay_ways_link']) ? $opt['footer_pay_ways_link'] : [];
        $imgs   = is_array($opt) && !empty($opt['footer_pay_ways_image']) ? $opt['footer_pay_ways_image'] : [];
        $items = [];
        $count = count($titles);
        for ($i = 0; $i < $count; $i++) {
            if (empty($titles[$i])) continue;
            $items[] = [
                'title' => $titles[$i],
                'link' => ['url' => $links[$i] ?? '#'],
                'image' => ['url' => $imgs[$i]['url'] ?? ''],
            ];
        }
        return $items;
    }

    protected function _register_controls() {
        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('use_theme_defaults', [
            'label' => __('استفاده از تنظیمات قالب', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('prefix_text', [
            'label' => __('متن قبل عنوان (مثال: امکان خرید به صورت)', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'امکان خرید به صورت',
        ]);

        $repeater = new Repeater();
        $repeater->add_control('title', [
            'label' => __('عنوان', 'ishop'),
            'type'  => Controls_Manager::TEXT,
        ]);
        $repeater->add_control('link', [
            'label' => __('لینک', 'ishop'),
            'type'  => Controls_Manager::URL,
        ]);
        $repeater->add_control('image', [
            'label' => __('تصویر', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
        ]);

        $this->add_control('pay_ways', [
            'condition' => ['use_theme_defaults!' => 'yes'],
            'label' => __('روش‌های پرداخت', 'ishop'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => $this->defaults_from_theme_option(),
            'title_field' => '{{{ title }}}',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'item_bg',
            'selector' => '{{WRAPPER}} .footer-content__installment-purchase-check',
        ]);
        $this->add_responsive_control('item_padding', [
            'label' => __('فاصله داخلی آیتم', 'ishop'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .footer-content__installment-purchase-check' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_responsive_control('item_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .footer-content__installment-purchase-check' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'item_border',
            'selector' => '{{WRAPPER}} .footer-content__installment-purchase-check',
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .footer-content__installment-purchase-check-title',
        ]);
        $this->add_control('prefix_color', [
            'label' => __('رنگ متن قبل', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-content__installment-purchase-check-text' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .footer-content__installment-purchase-check-title' => 'color: {{VALUE}};'],
        ]);
        $this->add_responsive_control('image_size', [
            'label' => __('سایز تصویر', 'ishop'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 20, 'max' => 200]],
            'selectors' => ['{{WRAPPER}} .footer-content__installment-purchase-check img' => 'height: {{SIZE}}{{UNIT}}; width: auto;'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $s['pay_ways'] = $this->defaults_from_theme_option();
        }
        $items = !empty($s['pay_ways']) ? $s['pay_ways'] : [];
        if (empty($items)) return;
        $prefix = $s['prefix_text'] ?? '';
        ?>
        <span class="footer-content__installment-purchase">
            <?php foreach ($items as $it):
                $title = $it['title'] ?? '';
                if (!$title) continue;
                $link = !empty($it['link']['url']) ? $it['link']['url'] : '#';
                $img = !empty($it['image']['url']) ? $it['image']['url'] : '';
            ?>
                <a href="<?= esc_url($link) ?>" class="footer-content__installment-purchase-check">
                    <span class="footer-content__installment-purchase-check-text-content">
                        <span class="footer-content__installment-purchase-check-text"><?= esc_html($prefix) ?></span>
                        <span class="footer-content__installment-purchase-check-title"><?= esc_html($title) ?></span>
                    </span>
                    <?php if ($img): ?>
                        <img src="<?= esc_url($img) ?>" alt="<?= esc_attr($title) ?>">
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </span>
        <?php
    }
}
