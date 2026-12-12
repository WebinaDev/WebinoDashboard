<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_search_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_search_header_block';
    }

    public function get_title() {
        return __('جستجو هدر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-search';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('mode', [
            'label' => __('حالت', 'ishop'),
            'type'  => Controls_Manager::SELECT,
            'options' => [
                'desktop' => __('دسکتاپ', 'ishop'),
                'mobile'  => __('موبایل', 'ishop'),
            ],
            'default' => 'desktop',
        ]);

        $this->add_control('placeholder', [
            'label' => __('متن پیش‌فرض', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_search_placeholder'),
        ]);

        $this->add_control('enable_ajax', [
            'label' => __('فعال‌سازی جستجوی آژاکس', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('enable_voice', [
            'label' => __('فعال‌سازی جستجوی صوتی (فقط موبایل)', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('search_by_voice_activation') == 1 ? 'yes' : '',
            'condition' => ['mode' => 'mobile'],
        ]);

        $this->add_control('view_all_text', [
            'label' => __('متن «مشاهده همه نتایج»', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'مشاهده همه نتایج',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_input', [
            'label' => __('استایل - ورودی', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'input_bg',
            'selector' => '{{WRAPPER}} .header-search, {{WRAPPER}} .mobile-header-bottom-search-form',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'input_typo',
            'selector' => '{{WRAPPER}} input[type=text]',
        ]);

        $this->add_control('input_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} input[type=text]' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('placeholder_color', [
            'label' => __('رنگ پیش‌فرض', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} input[type=text]::placeholder' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('input_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => [
                '{{WRAPPER}} .header-search' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .mobile-header-bottom-search-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('input_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .header-search' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .mobile-header-bottom-search-form' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'input_border',
            'selector' => '{{WRAPPER}} .header-search, {{WRAPPER}} .mobile-header-bottom-search-form',
        ]);

        $this->add_control('icon_color', [
            'label' => __('رنگ آیکون جستجو', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} form button svg path' => 'stroke: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_panel', [
            'label' => __('استایل - پنل پیشنهادات', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => ['enable_ajax' => 'yes'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'panel_bg',
            'selector' => '{{WRAPPER}} .search-form__ajax-search-wrapper, {{WRAPPER}} .mobile-search-form__ajax-search-wrapper',
        ]);

        $this->add_control('panel_title_color', [
            'label' => __('رنگ عناوین پنل', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .ajax-search__suggestion-title, {{WRAPPER}} .mobile-ajax-search__suggestion-title' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('panel_link_color', [
            'label' => __('رنگ لینک‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .ajax-search__suggestion a, {{WRAPPER}} .mobile-ajax-search__suggestion a' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    private function render_popular_svg() {
        ?>
        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="48" viewBox="0,0,256,256">
            <defs>
                <linearGradient x1="27.5" y1="-12.054" x2="27.5" y2="56.353" gradientUnits="userSpaceOnUse" id="color-1">
                    <stop offset="0" stop-color="#ff6201"></stop>
                    <stop offset="0.689" stop-color="#fdbd19"></stop>
                    <stop offset="1" stop-color="#fce724"></stop>
                </linearGradient>
                <linearGradient x1="21" y1="27.91" x2="21" y2="67.346" gradientUnits="userSpaceOnUse" id="color-2">
                    <stop offset="0" stop-color="#f4805d" stop-opacity="0.4"></stop>
                    <stop offset="1" stop-color="#ffd8bb" stop-opacity="0.4"></stop>
                </linearGradient>
                <linearGradient x1="21" y1="42.755" x2="21" y2="6.717" gradientUnits="userSpaceOnUse" id="color-3">
                    <stop offset="0" stop-color="#fffff0" stop-opacity="0.3"></stop>
                    <stop offset="1" stop-color="#ff9a83" stop-opacity="0.4"></stop>
                </linearGradient>
            </defs>
            <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10">
                <g transform="scale(5.33333,5.33333)" fill="none">
                    <path d="M13,34c0,6.333 4.667,12 11,12c9,0 18,-6 18,-16c0,-10.952 -13,-23 -13,-23c-2,12 -16,16.143 -16,27z" fill="url(&quot;#color-1&quot;)"></path>
                    <path d="M36,34c0,7 -5,12 -12,12c-11,0 -18,-9 -18,-18c0,-14 16,-26 16,-26c0,15 14,20 14,32z" fill="url(&quot;#color-2&quot;)"></path>
                    <path d="M21.521,3.022c0.313,7.504 4.048,12.418 7.665,17.176c3.247,4.271 6.314,8.305 6.314,13.802c0,6.771 -4.729,11.5 -11.5,11.5c-10.954,0 -17.5,-8.898 -17.5,-17.5c0,-11.818 11.838,-22.358 15.021,-24.978z" fill="url(&quot;#color-3&quot;)"></path>
                </g>
            </g>
        </svg>
        <?php
    }

    private function render_desktop($s) {
        $placeholder = $s['placeholder'] ?? '';
        $editor_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();
        $ajax = !$editor_mode && ($s['enable_ajax'] ?? 'yes') === 'yes';
        $view_all = $s['view_all_text'] ?? 'مشاهده همه نتایج';
        $default_suggestion = ishop_theme_util::get_theme_option('ajax_search_default_suggestion');
        $banner_url = ishop_theme_util::get_theme_option('ajax_search_banner');
        $banner_url = is_array($banner_url) ? ($banner_url['url'] ?? '') : '';
        $banner_link = ishop_theme_util::get_theme_option('ajax_search_banner_link');
        ?>
        <?php if (!$editor_mode): ?><div class="ajax-search-overlay" style="display: none;"></div><?php endif; ?>
        <form <?= $editor_mode ? 'inert' : '' ?> id="searchform" class="header-top-content__search-box header-search" method="get" action="<?= site_url ?>">
            <input name="s" autocomplete="off" type="text" placeholder="<?= esc_attr($placeholder) ?>">
            <input type="hidden" name="post_type" value="product">
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <path d="M8.625 16.125C12.56 16.125 15.75 12.935 15.75 9C15.75 5.06497 12.56 1.875 8.625 1.875C4.68997 1.875 1.5 5.06497 1.5 9C1.5 12.935 4.68997 16.125 8.625 16.125Z" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M16.5 16.5L15 15" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <?php if ($ajax): ?>
                <div class="search-form__ajax-search-wrapper disable">
                    <div class="ajax-search__suggestion">
                        <?php if ($default_suggestion): ?>
                            <div class="ajax-search__suggestion-popular">
                                <div class="ajax-search__suggestion-title">
                                    <?php $this->render_popular_svg(); ?>
                                    جستجوهای پر طرفدار
                                </div>
                                <div class="ajaxSearchSuggestion swiper-container">
                                    <div class="swiper-wrapper">
                                        <?php foreach (($default_suggestion['suggestion_text'] ?? []) as $item): if (!$item) continue; ?>
                                            <div class="swiper-slide">
                                                <a href="<?= esc_url(site_url . '?post_type=product&s=' . $item) ?>"><?= esc_html($item) ?></a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="ajax-search__suggestion-recent">
                            <div class="ajax-search__suggestion-title">آخرین جستجوهای شما</div>
                            موردی وجود ندارد
                        </div>
                        <?php if ($banner_url): ?>
                            <div class="ajax-search__suggestion-baner">
                                <a href="<?= esc_url($banner_link) ?>">
                                    <img src="<?= esc_url($banner_url) ?>">
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="ajax-search__result" style="display: none;">
                        <div class="ajax-search__result-items"></div>
                        <div class="ajax-search__result-all">
                            <a href="#"><?= esc_html($view_all) ?> <i class="icon-arr-left-foot"></i></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </form>
        <?php
    }

    private function render_mobile($s) {
        $placeholder = $s['placeholder'] ?? '';
        $editor_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();
        $ajax = !$editor_mode && ($s['enable_ajax'] ?? 'yes') === 'yes';
        $voice = ($s['enable_voice'] ?? '') === 'yes';
        $view_all = $s['view_all_text'] ?? 'مشاهده همه نتایج';
        $default_suggestion = ishop_theme_util::get_theme_option('ajax_search_default_suggestion');
        $banner_url = ishop_theme_util::get_theme_option('ajax_search_banner');
        $banner_url = is_array($banner_url) ? ($banner_url['url'] ?? '') : '';
        $banner_link = ishop_theme_util::get_theme_option('ajax_search_banner_link');
        ?>
        <?php if (!$editor_mode): ?><div class="mobile-ajax-search-overlay" style="display: none;"></div><?php endif; ?>
        <div <?= $editor_mode ? 'inert' : '' ?> class="mobile-header-bottom-search">
            <form class="mobile-header-bottom-search-form" method="get" action="<?= site_url ?>">
                <button type="submit">
                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.57277 8.56587C6.78467 8.56587 8.57775 6.77278 8.57775 4.56089C8.57775 2.34899 6.78467 0.555891 4.57277 0.555891C2.36087 0.555891 0.567771 2.34899 0.567771 4.56089C0.567771 6.77278 2.36087 8.56587 4.57277 8.56587Z" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9.456 9.44411L7.69951 7.68764" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <input id="mobile-search-input" name="s" autocomplete="off" type="text" placeholder="<?= esc_attr($placeholder) ?>">
                <input type="hidden" name="post_type" value="product">
                <?php if ($voice): ?>
                    <button type="button" id="voice-retrieve-btn">
                        <svg width="8" height="10" viewBox="0 0 8 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path id="voice-retrieve-btn-status" d="M4 6.84109C4.61826 6.84031 5.21097 6.59437 5.64815 6.15719C6.08532 5.72001 6.33127 5.1273 6.33205 4.50904V2.54521C6.33205 1.92671 6.08635 1.33354 5.64901 0.8962C5.21166 0.458856 4.6185 0.213158 4 0.213158C3.3815 0.213158 2.78833 0.458856 2.35099 0.8962C1.91365 1.33354 1.66795 1.92671 1.66795 2.54521V4.50904C1.66873 5.1273 1.91468 5.72001 2.35185 6.15719C2.78903 6.59437 3.38174 6.84031 4 6.84109Z" fill="#B0BED2" />
                        </svg>
                    </button>
                <?php endif; ?>
                <?php if ($ajax): ?>
                    <div class="mobile-search-form__ajax-search-wrapper disable">
                        <div class="mobile-ajax-search__suggestion">
                            <?php if ($default_suggestion): ?>
                                <div class="mobile-ajax-search__suggestion-popular">
                                    <div class="mobile-ajax-search__suggestion-title">
                                        <?php $this->render_popular_svg(); ?>
                                        جستجوهای پر طرفدار
                                    </div>
                                    <div class="mobileAjaxSearchSuggestion swiper-container">
                                        <div class="swiper-wrapper">
                                            <?php foreach (($default_suggestion['suggestion_text'] ?? []) as $item): if (!$item) continue; ?>
                                                <div class="swiper-slide">
                                                    <a href="<?= esc_url(site_url . '?post_type=product&s=' . $item) ?>"><?= esc_html($item) ?></a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="mobile-ajax-search__suggestion-recent">
                                <div class="mobile-ajax-search__suggestion-title">آخرین جستجوهای شما</div>
                                موردی وجود ندارد
                            </div>
                            <?php if ($banner_url): ?>
                                <div class="ajax-search__suggestion-baner">
                                    <a href="<?= esc_url($banner_link) ?>">
                                        <img src="<?= esc_url($banner_url) ?>">
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mobile-ajax-search__result" style="display: none;">
                            <div class="mobile-ajax-search__result-items"></div>
                            <div class="mobile-ajax-search__result-all">
                                <a href="#"><?= esc_html($view_all) ?> <i class="icon-arr-left-foot"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </form>
        </div>
        <?php
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $mode = $s['mode'] ?? 'desktop';
        if ($mode === 'mobile') $this->render_mobile($s);
        else $this->render_desktop($s);
    }
}
