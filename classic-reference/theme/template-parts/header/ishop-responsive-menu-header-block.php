<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

if (!function_exists('render_mobile_dropdown_items')) {
    function render_mobile_dropdown_items($items) {
        foreach ($items as $dropdown_item) {
            if (is_array($dropdown_item)) {
                $item = $dropdown_item['item'] ?? null;
                $children = $dropdown_item['children'] ?? [];
            } else {
                $item = $dropdown_item;
                $children = [];
            }
            if (!$item instanceof WP_Post) continue;
            $has_children = !empty($children);
            ?>
            <div class="mobile-dropdown-item <?= $has_children ? 'has-children' : '' ?>">
                <div class="mobile-dropdown-trigger">
                    <a href="<?= esc_url(get_megamenu_item_url($item)) ?>"><?= esc_html($item->title) ?></a>
                    <?php if ($has_children): ?>
                        <span class="dropdown-arrow" role="button" aria-expanded="false" aria-label="Toggle submenu">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($has_children): ?>
                    <div class="mobile-dropdown-content">
                        <?php render_mobile_dropdown_items($children); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php
        }
    }
}

class ishop_responsive_menu_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_responsive_menu_header_block';
    }

    public function get_title() {
        return __('هدر موبایل (کامل)', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-mobile-menu';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $default_logo = ishop_theme_util::get_theme_option('website_mobile_logo');
        if (!is_array($default_logo) || empty($default_logo['url'])) {
            $default_logo = ishop_theme_util::get_theme_option('website_logo');
        }
        $default_logo_url = is_array($default_logo) && !empty($default_logo['url']) ? $default_logo['url'] : '';

        $this->start_controls_section('section_content_top', ['label' => __('بالای موبایل - محتوا', 'ishop')]);

        $this->add_control('use_theme_defaults', [
            'label' => __('استفاده از تنظیمات قالب', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('menu_button_title', [
            'label' => __('عنوان دکمه منو', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'منــــــــــــو',
        ]);
        $this->add_control('menu_button_subtitle', [
            'label' => __('زیرعنوان دکمه منو', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'دستــرسی',
        ]);
        $this->add_control('logo', [
            'condition' => ['use_theme_defaults!' => 'yes'],
            'label' => __('لوگو', 'ishop'),
            'type' => Controls_Manager::MEDIA,
            'default' => ['url' => $default_logo_url],
        ]);
        $this->add_control('show_offer', [
            'label' => __('نمایش پیشنهاد ویژه', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('header_offers_activation') == 1 ? 'yes' : '',
        ]);
        $this->add_control('offer_link', [
            'label' => __('لینک پیشنهاد', 'ishop'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => ishop_theme_util::get_theme_option('header_offers_link')],
            'condition' => ['show_offer' => 'yes'],
        ]);
        $this->add_control('offer_title', [
            'label' => __('عنوان پیشنهاد', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_offers_link_text_title'),
            'condition' => ['show_offer' => 'yes'],
        ]);
        $this->add_control('offer_subtitle', [
            'label' => __('زیرعنوان پیشنهاد', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_offers_link_text_subtitle'),
            'condition' => ['show_offer' => 'yes'],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_content_bottom', ['label' => __('پایین موبایل - محتوا', 'ishop')]);

        $this->add_control('search_placeholder', [
            'label' => __('متن پیش‌فرض جستجو', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => ishop_theme_util::get_theme_option('header_search_placeholder'),
        ]);
        $this->add_control('enable_voice', [
            'label' => __('جستجوی صوتی', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('search_by_voice_activation') == 1 ? 'yes' : '',
        ]);
        $this->add_control('enable_ajax', [
            'label' => __('جستجوی آژاکس', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('mobile_ajax_search_activation') == 1 ? 'yes' : '',
        ]);
        $this->add_control('account_text_1', [
            'label' => __('متن حساب کاربری - بالا', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'حساب',
        ]);
        $this->add_control('account_text_2', [
            'label' => __('متن حساب کاربری - پایین', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'کاربری',
        ]);
        $this->add_control('cart_text_1', [
            'label' => __('متن سبد - بالا', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'سبـد',
        ]);
        $this->add_control('cart_text_2', [
            'label' => __('متن سبد - پایین', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'خرید',
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_content_side', ['label' => __('منوی کناری - محتوا', 'ishop')]);

        $this->add_control('close_text', [
            'label' => __('متن دکمه بستن', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'بستن منو',
        ]);
        $this->add_control('view_all_prefix', [
            'label' => __('متن «مشاهده همه»', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'مشاهده همه محصولات',
        ]);
        $this->add_control('dropdown_menu_location', [
            'label' => __('محل منوی کشویی', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'mobiledropdownmenu',
        ]);
        $this->add_control('main_menu_location', [
            'label' => __('محل منوی اصلی', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'mainmenumobile',
        ]);
        $this->add_control('popular_cat_location', [
            'label' => __('محل دسته‌های پرطرفدار', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'mobilepopularcatmenu',
        ]);
        $this->add_control('category_menu_location', [
            'label' => __('محل تب‌های دسته‌بندی', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'mobilecategorymenu',
        ]);
        $this->add_control('brand_menu_location', [
            'label' => __('محل برندها', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'mobilepopularbrandmenu',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_top', [
            'label' => __('استایل - بالای موبایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'top_bg',
            'selector' => '{{WRAPPER}} .mobile-header-top',
        ]);
        $this->add_responsive_control('logo_height', [
            'label' => __('ارتفاع لوگو', 'ishop'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 20, 'max' => 200]],
            'selectors' => ['{{WRAPPER}} .mobile-header-top-logo img' => 'height: {{SIZE}}{{UNIT}}; width: auto;'],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'menu_btn_typo',
            'selector' => '{{WRAPPER}} .mobile-header-top-menu-button-text',
        ]);
        $this->add_control('menu_btn_color', [
            'label' => __('رنگ متن دکمه منو', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .mobile-header-top-menu-button-text' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('menu_btn_icon_color', [
            'label' => __('رنگ آیکون دکمه منو', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .mobile-header-top-menu-button svg path' => 'stroke: {{VALUE}};'],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_style_bottom', [
            'label' => __('استایل - پایین موبایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'bottom_bg',
            'selector' => '{{WRAPPER}} .mobile-header-bottom',
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'search_bg',
            'selector' => '{{WRAPPER}} .mobile-header-bottom-search-form',
        ]);
        $this->add_responsive_control('search_radius', [
            'label' => __('گردی گوشه جستجو', 'ishop'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .mobile-header-bottom-search-form' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_control('links_text_color', [
            'label' => __('رنگ متن لینک‌ها', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .mobile-header-bottom-link-text' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_style_side', [
            'label' => __('استایل - منوی کناری', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'side_bg',
            'selector' => '{{WRAPPER}} .mobile-side-menu-wrapper',
        ]);
        $this->add_control('side_link_color', [
            'label' => __('رنگ لینک‌ها', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .mobile-side-menu-body a' => 'color: {{VALUE}};',
                '{{WRAPPER}} .mobile-dropdown-item a' => 'color: {{VALUE}};',
            ],
        ]);
        $this->add_control('side_active_color', [
            'label' => __('رنگ آیتم فعال دسته', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .mobile-side-menu-body-categories-inner-parent-item--active' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    private function get_login_url() {
        if (is_user_logged_in()) return site_url . 'my-account';
        $custom_act = ishop_theme_util::get_theme_option('login_custom_url_activation');
        $custom_url = ishop_theme_util::get_theme_option('login_custom_url');
        return ($custom_act == 1 && !empty($custom_url)) ? $custom_url : site_url . 'my-account';
    }

    protected function render() {
        global $woocommerce;
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $theme_logo = ishop_theme_util::get_theme_option('website_mobile_logo');
            if (!is_array($theme_logo) || empty($theme_logo['url'])) {
                $theme_logo = ishop_theme_util::get_theme_option('website_logo');
            }
            $s['logo'] = is_array($theme_logo) ? $theme_logo : [];
        }
        $logo_url = !empty($s['logo']['url']) ? $s['logo']['url'] : '';
        $show_offer = ($s['show_offer'] ?? '') === 'yes';
        $offer_link = !empty($s['offer_link']['url']) ? $s['offer_link']['url'] : '#';
        $login_url = $this->get_login_url();
        $cart_count = $woocommerce && $woocommerce->cart ? $woocommerce->cart->cart_contents_count : 0;
        ?>
        <div <?= \Elementor\Plugin::$instance->editor->is_edit_mode() ? 'inert' : '' ?> class="mobile-header-container container">
            <div class="mobile-header-top">
                <div class="mobile-header-top-menu">
                    <a class="mobile-header-top-menu-button" href="javascript:void(0)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="21" viewBox="0 0 16 21" fill="none">
                            <path d="M2 6.29785H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                            <path d="M2 10.7979H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                            <path d="M2 15.2979H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <div class="mobile-header-top-menu-button-text">
                            <span><?= esc_html($s['menu_button_title']) ?></span>
                            <div><?= esc_html($s['menu_button_subtitle']) ?></div>
                        </div>
                    </a>
                </div>
                <div class="mobile-header-top-logo">
                    <a href="<?= site_url ?>">
                        <img src="<?= esc_url($logo_url) ?>" alt="<?= esc_attr(site_title) ?>" fetchpriority="high">
                    </a>
                </div>
                <div class="mobile-header-top-offer">
                    <?php if ($show_offer): ?>
                        <a href="<?= esc_url($offer_link) ?>" class="header-category-off-content__off-amazing">
                            <span class="header-category-off-content__off-amazing-title header-category-off-content__off-amazing-title--mobile"><?= esc_html($s['offer_title']) ?></span>
                            <span class="header-category-off-content__off-amazing-title-logo">
                                <span class="header-category-off-content__off-amazing-subtitle"><?= esc_html($s['offer_subtitle']) ?></span>
                                <span class="header-category-off-content__off-amazing-logo"><img src="<?= theme_assets ?>/img/discount-circle.svg" alt=""></span>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mobile-header-bottom">
                <div class="mobile-header-bottom-search">
                    <form class="mobile-header-bottom-search-form" method="get" action="<?= site_url ?>">
                        <button type="submit">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.57277 8.56587C6.78467 8.56587 8.57775 6.77278 8.57775 4.56089C8.57775 2.34899 6.78467 0.555891 4.57277 0.555891C2.36087 0.555891 0.567771 2.34899 0.567771 4.56089C0.567771 6.77278 2.36087 8.56587 4.57277 8.56587Z" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.456 9.44411L7.69951 7.68764" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <input id="mobile-search-input" name="s" autocomplete="off" type="text" placeholder="<?= esc_attr($s['search_placeholder']) ?>">
                        <input type="hidden" name="post_type" value="product">
                        <?php if (($s['enable_voice'] ?? '') === 'yes'): ?>
                            <button type="button" id="voice-retrieve-btn">
                                <svg width="8" height="10" viewBox="0 0 8 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path id="voice-retrieve-btn-status" d="M4 6.84109C4.61826 6.84031 5.21097 6.59437 5.64815 6.15719C6.08532 5.72001 6.33127 5.1273 6.33205 4.50904V2.54521C6.33205 1.92671 6.08635 1.33354 5.64901 0.8962C5.21166 0.458856 4.6185 0.213158 4 0.213158C3.3815 0.213158 2.78833 0.458856 2.35099 0.8962C1.91365 1.33354 1.66795 1.92671 1.66795 2.54521V4.50904C1.66873 5.1273 1.91468 5.72001 2.35185 6.15719C2.78903 6.59437 3.38174 6.84031 4 6.84109Z" fill="#B0BED2" />
                                </svg>
                            </button>
                        <?php endif; ?>
                        <?php if (($s['enable_ajax'] ?? '') === 'yes'):
                            $default_suggestion = ishop_theme_util::get_theme_option('ajax_search_default_suggestion');
                            $banner_url = ishop_theme_util::get_theme_option('ajax_search_banner');
                            $banner_url = is_array($banner_url) ? ($banner_url['url'] ?? '') : '';
                            $banner_link = ishop_theme_util::get_theme_option('ajax_search_banner_link');
                        ?>
                            <div class="mobile-search-form__ajax-search-wrapper disable">
                                <div class="mobile-ajax-search__suggestion">
                                    <?php if ($default_suggestion): ?>
                                        <div class="mobile-ajax-search__suggestion-popular">
                                            <div class="mobile-ajax-search__suggestion-title">جستجوهای پر طرفدار</div>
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
                                            <a href="<?= esc_url($banner_link) ?>"><img src="<?= esc_url($banner_url) ?>"></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mobile-ajax-search__result" style="display: none;">
                                    <div class="mobile-ajax-search__result-items"></div>
                                    <div class="mobile-ajax-search__result-all">
                                        <a href="#">مشاهده همه نتایج <i class="icon-arr-left-foot"></i></a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="mobile-header-bottom-links">
                    <a class="mobile-header-bottom-link mobile-header-bottom-link--account" href="<?= esc_url($login_url) ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                            <path d="M7.07296 6.17538C5.65163 6.17538 4.49943 5.02317 4.49943 3.60185C4.49943 2.18053 5.65163 1.02832 7.07296 1.02832C8.49428 1.02832 9.64648 2.18053 9.64648 3.60185C9.64648 5.02317 8.49428 6.17538 7.07296 6.17538Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M2.6515 12.0492C2.6515 10.0573 4.63311 8.44629 7.07282 8.44629C9.51252 8.44629 11.4941 10.0573 11.4941 12.0492" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="mobile-header-bottom-link-text">
                            <span><?= esc_html($s['account_text_1']) ?></span>
                            <span><?= esc_html($s['account_text_2']) ?></span>
                        </div>
                    </a>
                    <span class="mobile-header-bottom-link-seperator"></span>
                    <a class="mobile-header-bottom-link" href="<?= esc_url(wc_get_cart_url()) ?>">
                        <div class="mobile-header-bottom-link-count">
                            <span><?= $cart_count == 0 ? '(:' : intval($cart_count) ?></span>
                        </div>
                        <div class="mobile-header-bottom-link-text">
                            <span><?= esc_html($s['cart_text_1']) ?></span>
                            <span><?= esc_html($s['cart_text_2']) ?></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="mega-menu-site-responsive">
            <div class="mobile-side-menu-wrapper">
                <div class="mobile-side-menu-head">
                    <div class="mobile-side-menu-head-close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M1.5 1.29785L10.625 10.4229M10.625 1.29785L1.5 10.4229" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <span><?= esc_html($s['close_text']) ?></span>
                    </div>
                    <div class="mobile-side-menu-head-navigation">
                        <div class="mobile-side-menu-head-navigation-item mobile-side-menu-head-navigation-item--account">
                            <a href="<?= esc_url($login_url) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                                    <path d="M8.07812 7.5C9.80401 7.5 11.2031 6.10089 11.2031 4.375C11.2031 2.64911 9.80401 1.25 8.07812 1.25C6.35224 1.25 4.95312 2.64911 4.95312 4.375C4.95312 6.10089 6.35224 7.5 8.07812 7.5Z" stroke="#021959" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.4465 13.75C13.4465 11.3313 11.0402 9.375 8.07773 9.375C5.11523 9.375 2.70898 11.3313 2.70898 13.75" stroke="#021959" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <?php if (is_user_logged_in()): ?>
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
                                            <path d="M4.37305 0.160156C2.07006 0.160156 0.203125 2.02709 0.203125 4.33008C0.203125 6.63306 2.07006 8.5 4.37305 8.5C6.67603 8.5 8.54297 6.63306 8.54297 4.33008C8.54297 2.02709 6.67603 0.160156 4.37305 0.160156Z" fill="#3DFFA2" />
                                            <path d="M2.48438 4.43136L3.92885 5.87584L6.38672 3.41699" stroke="#021959" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="mobile-side-menu-head-navigation-item mobile-side-menu-head-navigation-item--cart">
                            <a href="<?= esc_url(wc_get_cart_url()) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                    <path d="M1.25 1.25H2.3375C3.0125 1.25 3.54375 1.83125 3.4875 2.5L2.96875 8.72499C2.88125 9.74374 3.6875 10.6187 4.7125 10.6187H11.3688C12.2688 10.6187 13.0563 9.88125 13.125 8.9875L13.4625 4.3C13.5375 3.2625 12.75 2.41875 11.7062 2.41875H3.6375" stroke="#021959" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span><?= intval($cart_count) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mobile-side-menu-body">
                    <?php
                    if (!function_exists('get_menu_items_by_location')) return;
                    $mobile_dropdown_menu = get_menu_items_by_location($s['dropdown_menu_location']);
                    if ($mobile_dropdown_menu): ?>
                        <div class="mobile-side-menu-body-dropdown">
                            <div class="mobile-dropdown-menu">
                                <?php render_mobile_dropdown_items($mobile_dropdown_menu); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="mobile-side-menu-body-navigation">
                        <?php
                        if (has_nav_menu($s['main_menu_location'])) {
                            echo wp_nav_menu([
                                'theme_location' => $s['main_menu_location'],
                                'container' => false,
                                'depth' => 1,
                            ]);
                        }
                        ?>
                    </div>
                    <?php
                    $popularcat_stuff = get_menu_items_by_location($s['popular_cat_location']);
                    if ($popularcat_stuff): ?>
                        <div class="mobile-side-menu-body-popularcat">
                            <div class="swiper side-menu-popularcat-slider">
                                <div class="swiper-wrapper">
                                    <?php foreach ($popularcat_stuff as $val):
                                        $tid = get_term_meta($val['item']->object_id, 'thumbnail_id', true);
                                        $turl = wp_get_attachment_url($tid);
                                    ?>
                                        <div class="swiper-slide">
                                            <a href="<?= esc_url(get_megamenu_item_url($val['item'])) ?>" class="side-menu-popularcat-slider-item">
                                                <img src="<?= esc_url($turl) ?>" alt="<?= esc_attr($val['item']->title) ?>">
                                                <span><?= esc_html($val['item']->title) ?></span>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php
                    $mobile_category_stuff = get_menu_items_by_location($s['category_menu_location']);
                    if ($mobile_category_stuff):
                        $keys = array_keys($mobile_category_stuff);
                        $first_key = reset($keys);
                    ?>
                        <div class="mobile-side-menu-body-categories">
                            <div class="mobile-side-menu-body-categories-inner">
                                <div class="mobile-side-menu-body-categories-inner-parent">
                                    <?php foreach ($mobile_category_stuff as $k => $v):
                                        $tid = get_term_meta($v['item']->object_id, 'thumbnail_id', true);
                                        $turl = wp_get_attachment_url($tid);
                                    ?>
                                        <div class="mobile-side-menu-body-categories-inner-parent-item <?= ($first_key === $k) ? 'mobile-side-menu-body-categories-inner-parent-item--active' : '' ?>" data-mobile-menu-cat="<?= esc_attr($k) ?>">
                                            <img src="<?= esc_url($turl) ?>" alt="<?= esc_attr($v['item']->title) ?>">
                                            <span><?= esc_html($v['item']->title) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php foreach ($mobile_category_stuff as $k => $v): ?>
                                    <div class="mobile-side-menu-body-categories-inner-children <?= ($first_key === $k) ? 'mobile-side-menu-body-categories-inner-children--active' : '' ?>" data-mobile-menu-cat="<?= esc_attr($k) ?>">
                                        <div class="mobile-side-menu-body-categories-inner-children-total">
                                            <a href="<?= esc_url(get_megamenu_item_url($v['item'])) ?>"><?= esc_html($s['view_all_prefix'] . ' ' . $v['item']->title) ?></a>
                                        </div>
                                        <?php if (!empty($v['children'])): ?>
                                            <div class="mobile-side-menu-body-categories-inner-children-items">
                                                <?php foreach ($v['children'] as $ck => $cv): ?>
                                                    <div class="mobile-side-menu-body-categories-inner-children-item"><a href="<?= esc_url(get_megamenu_item_url($cv['item'])) ?>"><?= esc_html($cv['item']->title) ?></a></div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php
                    $mobile_brand_stuff = get_menu_items_by_location($s['brand_menu_location']);
                    if ($mobile_brand_stuff): ?>
                        <div class="mobile-side-menu-body-brands">
                            <div class="swiper side-menu-brand-slider">
                                <div class="swiper-wrapper">
                                    <?php foreach ($mobile_brand_stuff as $v):
                                        $burl = get_term_meta($v['item']->object_id, 'cover', true);
                                    ?>
                                        <div class="swiper-slide">
                                            <a href="<?= esc_url(get_megamenu_item_url($v['item'])) ?>" class="side-menu-brand-slider-item">
                                                <img src="<?= esc_url($burl) ?>" alt="<?= esc_attr($v['item']->title) ?>">
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
