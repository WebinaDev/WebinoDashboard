<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_social_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_social_footer_block';
    }

    public function get_title() {
        return __('شبکه‌های اجتماعی فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-social';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    private function platforms() {
        return [
            'telegram' => ['icon' => 'icon-telegram', 'label' => 'تلگرام', 'key' => 'social_media_telegram'],
            'whatsapp' => ['icon' => 'icon-whatsapp', 'label' => 'واتس اپ', 'key' => 'social_media_whatsapp'],
            'instagram'=> ['icon' => 'icon-instagram', 'label' => 'اینستاگرام', 'key' => 'social_media_instagram'],
            'twitter'  => ['icon' => 'icon-twitter', 'label' => 'توییتر', 'key' => 'social_media_twitter'],
            'facebook' => ['icon' => 'icon-facebook', 'label' => 'فیسبوک', 'key' => 'social_media_facebook'],
            'igap'     => ['icon' => 'icon-igap', 'label' => 'آیگپ', 'key' => 'social_media_igap'],
            'rubika'   => ['icon' => 'icon-rubika', 'label' => 'روبیکا', 'key' => 'social_media_rubika'],
            'sorosh'   => ['icon' => 'icon-sorosh', 'label' => 'سروش', 'key' => 'social_media_sorosh'],
            'bale'     => ['icon' => 'icon-bale', 'label' => 'بله', 'key' => 'social_media_bale'],
            'eita'     => ['icon' => 'icon-eita', 'label' => 'ایتا', 'key' => 'social_media_eita'],
        ];
    }

    protected function _register_controls() {
        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('show_label', [
            'label' => __('نمایش متن کنار آیکون', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        foreach ($this->platforms() as $k => $info) {
            $this->add_control("social_$k", [
                'label' => $info['label'],
                'type' => Controls_Manager::URL,
                'default' => ['url' => ishop_theme_util::get_theme_option($info['key'])],
            ]);
        }

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_control('icon_color', [
            'label' => __('رنگ آیکون', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__socials a i' => 'color: {{VALUE}};'],
        ]);
        $this->add_responsive_control('icon_size', [
            'label' => __('سایز آیکون', 'ishop'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 10, 'max' => 60]],
            'selectors' => ['{{WRAPPER}} .site-footer__socials a i' => 'font-size: {{SIZE}}{{UNIT}};'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'label_typo',
            'selector' => '{{WRAPPER}} .site-footer__socials a span',
        ]);
        $this->add_control('label_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__socials a span' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $show_label = ($s['show_label'] ?? 'yes') === 'yes';
        ?>
        <div class="site-footer__socials">
            <ul>
                <?php foreach ($this->platforms() as $k => $info):
                    $url = !empty($s["social_$k"]['url']) ? $s["social_$k"]['url'] : '';
                    if (!$url) continue;
                ?>
                    <li>
                        <a href="<?= esc_url($url) ?>" title="<?= esc_attr($info['label']) ?>" target="_blank" rel="nofollow">
                            <i class="<?= esc_attr($info['icon']) ?>"></i>
                            <?php if ($show_label): ?><span><?= esc_html($info['label']) ?></span><?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
}
