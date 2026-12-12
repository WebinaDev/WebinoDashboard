<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_trust_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_trust_footer_block';
    }

    public function get_title() {
        return __('نماد اعتماد + اجتماعی فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-trust';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    private function social_defaults() {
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

        $this->add_control('trust_title', [
            'label' => __('عنوان نماد اعتماد', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'چگونه به مــــــا اعتماد کنید',
        ]);
        $this->add_control('trust_hint', [
            'label' => __('متن راهنما', 'ishop'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => ishop_theme_util::get_theme_option('footer_how_to_trust'),
        ]);
        $this->add_control('trust_symbol_1', [
            'label' => __('نماد اعتماد ۱ (کد)', 'ishop'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('trust_symbol_1'),
        ]);
        $this->add_control('trust_symbol_2', [
            'label' => __('نماد اعتماد ۲ (کد)', 'ishop'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('trust_symbol_2'),
        ]);
        $this->add_control('trust_symbol_3', [
            'label' => __('نماد اعتماد ۳ (کد)', 'ishop'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => ishop_theme_util::get_theme_option('trust_symbol_3'),
        ]);
        $this->add_control('social_title', [
            'label' => __('عنوان شبکه‌های اجتماعی', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'ما در شبکه های اجتماعی',
        ]);

        foreach ($this->social_defaults() as $k => $info) {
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
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__namad',
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .site-footer__namad h2',
        ]);
        $this->add_control('title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__namad h2' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('social_color', [
            'label' => __('رنگ آیکون اجتماعی', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__socials a i' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('social_text_color', [
            'label' => __('رنگ متن اجتماعی', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__socials a span' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <div class="site-footer__namad">
            <a class="site-footer__namad-title footer-hint-box">
                <h2><?= esc_html($s['trust_title']) ?></h2>
                <i class="icon-question-circle"></i>
                <div class="hint-box">
                    <?= wp_kses_post($s['trust_hint']) ?>
                </div>
            </a>
            <div class="site-footer__namad-img">
                <?= $s['trust_symbol_1'] ?>
                <?= $s['trust_symbol_2'] ?>
                <?= $s['trust_symbol_3'] ?>
            </div>
            <div class="site-footer__scoial-part">
                <h2><?= esc_html($s['social_title']) ?></h2>
                <div class="site-footer__socials">
                    <ul>
                        <?php foreach ($this->social_defaults() as $k => $info):
                            $url = !empty($s["social_$k"]['url']) ? $s["social_$k"]['url'] : '';
                            if (!$url) continue;
                        ?>
                            <li>
                                <a href="<?= esc_url($url) ?>" title="<?= esc_attr($info['label']) ?>" target="_blank" rel="nofollow">
                                    <i class="<?= esc_attr($info['icon']) ?>"></i>
                                    <span><?= esc_html($info['label']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }
}
