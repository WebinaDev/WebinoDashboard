<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_services_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_services_footer_block';
    }

    public function get_title() {
        return __('خدمات فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-services';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    private function get_defaults_from_theme_option() {
        $opt = ishop_theme_util::get_theme_option('footer_services');
        $imgs = is_array($opt) && !empty($opt['service_image']) ? $opt['service_image'] : [];
        $txts = is_array($opt) && !empty($opt['service_text']) ? $opt['service_text'] : [];
        $items = [];
        $count = max(count($imgs), count($txts));
        for ($i = 0; $i < $count; $i++) {
            $items[] = [
                'service_image' => ['url' => $imgs[$i]['url'] ?? ''],
                'service_text'  => $txts[$i] ?? '',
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

        $repeater = new Repeater();
        $repeater->add_control('service_image', [
            'label' => __('تصویر', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
        ]);
        $repeater->add_control('service_text', [
            'label' => __('متن', 'ishop'),
            'type'  => Controls_Manager::TEXT,
        ]);

        $this->add_control('services', [
            'condition' => ['use_theme_defaults!' => 'yes'],
            'label' => __('خدمات', 'ishop'),
            'type'  => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => $this->get_defaults_from_theme_option(),
            'title_field' => '{{{ service_text }}}',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__services',
        ]);
        $this->add_responsive_control('image_size', [
            'label' => __('سایز تصویر', 'ishop'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 20, 'max' => 200]],
            'selectors' => ['{{WRAPPER}} .site-footer__services img' => 'width: {{SIZE}}{{UNIT}}; height: auto;'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'text_typo',
            'selector' => '{{WRAPPER}} .site-footer__services span',
        ]);
        $this->add_control('text_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__services span' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $s['services'] = $this->get_defaults_from_theme_option();
        }
        $items = !empty($s['services']) ? $s['services'] : [];
        if (empty($items)) return;
        ?>
        <div class="site-footer__services">
            <ul>
                <?php foreach ($items as $i => $it):
                    $img = $it['service_image']['url'] ?? '';
                    $txt = $it['service_text'] ?? '';
                    if (!$img && !$txt) continue;
                ?>
                    <li class="<?= $i === 0 ? 'first-img' : '' ?>">
                        <?php if ($img): ?>
                            <img src="<?= esc_url($img) ?>" alt="<?= esc_attr($txt) ?>" title="<?= esc_attr($txt) ?>">
                        <?php endif; ?>
                        <span><?= esc_html($txt) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
}
