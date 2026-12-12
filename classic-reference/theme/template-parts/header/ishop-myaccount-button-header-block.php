<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class ishop_myaccount_button_header_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_myaccount_button_header_block';
    }

    public function get_title() {
        return __('دکمه حساب کاربری', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-account';
    }

    public function get_categories() {
        return ['ishopheader'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('use_theme_defaults', [
            'label' => __('استفاده از تنظیمات قالب', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('login_text', [
            'label' => __('متن ورود', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'ورود',
        ]);

        $this->add_control('signup_text', [
            'label' => __('متن عضویت', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'و عضویت',
        ]);

        $this->add_control('include_mini_profile_trigger', [
            'label' => __('نمایش مینی‌پروفایل بازشو', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'description' => __('در حالت لاگین، پنل بازشوی پروفایل داخل همین ویجت رندر می‌شود', 'ishop'),
        ]);

        $default_icon = ishop_theme_util::get_theme_option('mini_account_icon_image');
        $default_icon_url = is_array($default_icon) && !empty($default_icon['url']) ? $default_icon['url'] : theme_assets . '/img/user-default-icon.svg';

        $this->add_control('profile_icon', [
            'label' => __('تصویر پروفایل پیش‌فرض', 'ishop'),
            'type'  => Controls_Manager::MEDIA,
            'default' => ['url' => $default_icon_url],
            'condition' => ['include_mini_profile_trigger' => 'yes', 'use_theme_defaults!' => 'yes'],
        ]);

        $this->add_control('exclude_endpoints', [
            'label' => __('حذف اندپوینت‌ها (با کاما جدا)', 'ishop'),
            'type'  => Controls_Manager::TEXT,
            'default' => 'customer-logout,edit-account,favorites',
            'condition' => ['include_mini_profile_trigger' => 'yes'],
        ]);

        $this->add_control('show_favorites', [
            'label' => __('نمایش علاقمندی‌ها', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'condition' => ['include_mini_profile_trigger' => 'yes'],
        ]);

        $this->add_control('show_notifications', [
            'label' => __('نمایش اعلان‌ها', 'ishop'),
            'type'  => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
            'condition' => ['include_mini_profile_trigger' => 'yes'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل - باکس', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'login_bg',
            'selector' => '{{WRAPPER}} .header-top-content__login-wrapper',
        ]);

        $this->add_responsive_control('login_padding', [
            'label' => __('فاصله داخلی', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .header-top-content__login-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('login_radius', [
            'label' => __('گردی گوشه', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__login-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'login_typo',
            'selector' => '{{WRAPPER}} .header-top-content__login-text, {{WRAPPER}} .header-top-content__sign-up-text',
        ]);

        $this->add_control('login_color', [
            'label' => __('رنگ متن', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .header-top-content__login-text' => 'color: {{VALUE}};',
                '{{WRAPPER}} .header-top-content__sign-up-text' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('icon_color', [
            'label' => __('رنگ آیکون', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .auth-icon path' => 'stroke: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style_panel', [
            'label' => __('استایل - پنل مینی‌پروفایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => ['include_mini_profile_trigger' => 'yes'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'panel_bg',
            'selector' => '{{WRAPPER}} .header-top-content__mini-profile-wrapper',
        ]);

        $this->add_responsive_control('panel_padding', [
            'label' => __('فاصله داخلی پنل', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('panel_radius', [
            'label' => __('گردی گوشه پنل', 'ishop'),
            'type'  => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'panel_border',
            'selector' => '{{WRAPPER}} .header-top-content__mini-profile-wrapper',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'name_typo',
            'selector' => '{{WRAPPER}} .header-top-content__mini-profile-detail p',
        ]);

        $this->add_control('name_color', [
            'label' => __('رنگ نام کاربر', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-detail p' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('phone_color', [
            'label' => __('رنگ شماره موبایل', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-detail span' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('nav_link_color', [
            'label' => __('رنگ لینک منو', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-nav a' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('panel_icon_color', [
            'label' => __('رنگ آیکون‌ها', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .header-top-content__mini-profile-head svg path' => 'stroke: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if (($s['use_theme_defaults'] ?? '') === 'yes') {
            $theme_icon = ishop_theme_util::get_theme_option('mini_account_icon_image');
            $s['profile_icon'] = is_array($theme_icon) ? $theme_icon : [];
        }
        $login_text = $s['login_text'] ?? 'ورود';
        $signup_text = $s['signup_text'] ?? 'و عضویت';
        $include_trigger = ($s['include_mini_profile_trigger'] ?? 'yes') === 'yes';

        if (is_user_logged_in()) {
            $login_url = site_url . 'my-account';
        } else {
            $custom_act = ishop_theme_util::get_theme_option('login_custom_url_activation');
            $custom_url = ishop_theme_util::get_theme_option('login_custom_url');
            $login_url = ($custom_act == 1 && !empty($custom_url)) ? $custom_url : site_url . 'my-account';
        }
        $show_panel = is_user_logged_in() && $include_trigger;
        $trigger_id = $show_panel ? 'id="header-top-content__mini-profile--handle"' : '';
        ?>
        <div class="header-top-content__login-realtive">
            <a href="<?= esc_url($login_url) ?>" <?= $trigger_id ?>>
                <div class="header-top-content__login-wrapper">
                    <span class="header-top-content__login">
                        <span class="header-top-content__sign-up-login-text">
                            <?php if (is_user_logged_in()): ?>
                                <span class="header-top-content__login-text"><?= esc_html(userDisplayName(get_current_user_id())) ?></span>
                            <?php else: ?>
                                <span class="header-top-content__login-text"><?= esc_html($login_text) ?></span>
                                <span class="header-top-content__sign-up-text"><?= esc_html($signup_text) ?></span>
                            <?php endif; ?>
                        </span>
                        <svg class="auth-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
                            <path d="M8.96611 9.54044C6.93565 9.54044 5.28964 7.89443 5.28964 5.86397C5.28964 3.83351 6.93565 2.1875 8.96611 2.1875C10.9966 2.1875 12.6426 3.83351 12.6426 5.86397C12.6426 7.89443 10.9966 9.54044 8.96611 9.54044Z" stroke="#021959" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M2.65122 17.9312C2.65122 15.0857 5.4821 12.7842 8.96739 12.7842C12.4527 12.7842 15.2836 15.0857 15.2836 17.9312" stroke="#021959" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <div class="header-top-content__login-wrapper-shadow"></div>
                </div>
            </a>
            <?php if ($show_panel):
                $icon_url = !empty($s['profile_icon']['url']) ? $s['profile_icon']['url'] : theme_assets . '/img/user-default-icon.svg';
                $show_fav = ($s['show_favorites'] ?? 'yes') === 'yes';
                $show_notif = ($s['show_notifications'] ?? 'yes') === 'yes';
                $exclude = array_map('trim', explode(',', $s['exclude_endpoints'] ?? 'customer-logout,edit-account,favorites'));
                $admin_messages = ishop_get_public_notifications();
                $uid = get_current_user_id();
            ?>
                <div class="header-top-content__mini-profile-wrapper" style="display: none;">
                    <div class="header-top-content__mini-profile-head">
                        <?php if ($show_fav): ?>
                            <a href="<?= esc_url(site_url . 'my-account/favorites') ?>" class="header-top-content__mini-profile-head--wishlist">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                    <path d="M8.68156 13.8731C8.4549 13.9531 8.08156 13.9531 7.8549 13.8731C5.92156 13.2131 1.60156 10.4597 1.60156 5.79307C1.60156 3.73307 3.26156 2.06641 5.30823 2.06641C6.52156 2.06641 7.5949 2.65307 8.26823 3.55974C8.94156 2.65307 10.0216 2.06641 11.2282 2.06641C13.2749 2.06641 14.9349 3.73307 14.9349 5.79307C14.9349 10.4597 10.6149 13.2131 8.68156 13.8731Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <?php $favs = function_exists('getAllFavorites') ? getAllFavorites() : []; if ($favs && count($favs)): ?>
                                    <span><?= count($favs) ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                        <img src="<?= esc_url($icon_url) ?>" alt="">
                        <?php if ($show_notif): ?>
                            <a href="<?= esc_url(site_url . 'my-account/notifications') ?>" class="header-top-content__mini-profile-head--notification">
                                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                    <path d="M15.8536 10.2373V13.9423H2.68359V10.2373C2.68359 6.62227 5.60859 3.69727 9.22359 3.69727H9.31359C12.9286 3.69727 15.8536 6.62227 15.8536 10.2373Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12.0062 13.9434C11.9087 15.3759 10.7162 16.5009 9.26874 16.5009C7.82125 16.5009 6.62875 15.3759 6.53125 13.9434H12.0062Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span><?= (function_exists('isNotifSeen') && !isNotifSeen($uid) && $admin_messages != false) ? count($admin_messages) : '0' ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="header-top-content__mini-profile-detail">
                        <p><?= esc_html(userDisplayName($uid)) ?></p>
                        <span><?= esc_html(get_user_meta($uid, 'cell_phone', true)) ?></span>
                    </div>
                    <div class="header-top-content__mini-profile-nav">
                        <ul>
                            <?php
                            $account_menu_items = wc_get_account_menu_items();
                            foreach ($account_menu_items as $endpoint => $label):
                                if (in_array($endpoint, $exclude, true)) continue;
                                $url = wc_get_account_endpoint_url($endpoint);
                            ?>
                                <li>
                                    <a href="<?= esc_url($url) ?>">
                                        <div>
                                            <?= ($endpoint == 'notifications' && function_exists('isNotifSeen') && !isNotifSeen($uid) && $admin_messages != false) ? '<span>' . count($admin_messages) . '</span>' : '' ?>
                                            <?= esc_html($label) ?>
                                        </div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9" fill="none">
                                            <path d="M6.41547 7.4693L3.97047 5.0243C3.68172 4.73555 3.68172 4.26305 3.97047 3.9743L6.41547 1.5293" stroke="#A7B5CB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="header-top-content__mini-profile-logout">
                        <a href="<?= esc_url(wc_get_account_endpoint_url('customer-logout')) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                <path d="M15.3477 12.6827L17.481 10.5494L15.3477 8.41602" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.94531 10.5508H17.4203" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.612 17.1673C6.92864 17.1673 3.94531 14.6673 3.94531 10.5006C3.94531 6.33398 6.92864 3.83398 10.612 3.83398" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="header-top-content__mini-profile-overlay" style="display: none;"></div>
            <?php endif; ?>
        </div>
        <?php
    }
}
