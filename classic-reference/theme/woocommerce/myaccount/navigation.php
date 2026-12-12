<?php

/**
 * My Account navigation
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/navigation.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 9.3.0
 */

if (!defined('ABSPATH')) {
    exit;
}
$userObj = wp_get_current_user();
$admin_messages = ishop_get_public_notifications();

// Keep logout last and derive the current destination for the compact mobile nav.
$ishop_menu_items = wc_get_account_menu_items();
if (isset($ishop_menu_items['customer-logout'])) {
    $ishop_logout_label = $ishop_menu_items['customer-logout'];
    unset($ishop_menu_items['customer-logout']);
    $ishop_menu_items['customer-logout'] = $ishop_logout_label;
}

$ishop_menu_icons = array(
    'dashboard'       => 'icon-squer',
    'orders'          => 'icon-basket-panel',
    'favorites'       => 'icon-heart',
    'edit-address'    => 'icon-bookmark',
    'edit-account'    => 'icon-user',
    'notifications'   => 'icon-bell',
    'club'            => 'icon-star',
    'downloads'       => 'icon-download',
    'payment-methods' => 'icon-bookmark',
    'support-tickets' => 'icon-comment',
    'customer-logout' => 'icon-power',
);

$ishop_active_endpoint = 'dashboard';
$ishop_active_label    = isset($ishop_menu_items['dashboard']) ? $ishop_menu_items['dashboard'] : __('Dashboard', 'woocommerce');
$ishop_active_icon     = $ishop_menu_icons['dashboard'];
$ishop_menu_classes    = array();
$ishop_is_view_ticket  = function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('view-ticket');

foreach ($ishop_menu_items as $endpoint => $label) {
    $classes = wc_get_account_menu_item_classes($endpoint);
    if ($ishop_is_view_ticket && 'support-tickets' === $endpoint && false === strpos($classes, 'is-active')) {
        $classes .= ' is-active';
    }
    $ishop_menu_classes[$endpoint] = $classes;

    if (false !== strpos($classes, 'is-active')) {
        $ishop_active_endpoint = $endpoint;
        $ishop_active_label    = $label;
        $ishop_active_icon     = isset($ishop_menu_icons[$endpoint]) ? $ishop_menu_icons[$endpoint] : 'icon-squer';
    }
}
?>

<aside class="user-panel__sidebar">
    <div class="panel-sidebar">
        <div class="panel-sidebar__user">
            <?php if (!isNotifSeen(get_current_user_id())) {
                if ($admin_messages && count($admin_messages) !== 0 && $admin_messages != false) { ?>
                    <a class="panel-sidebar__bell" href="<?= esc_url(wc_get_account_endpoint_url('notifications')) ?>" aria-label="<?= esc_attr__('Notifications', 'woocommerce') ?>">
                        <i class="icon-bell" aria-hidden="true"></i>
                        <em aria-hidden="true"><?= ($admin_messages != false) ? esc_html(count($admin_messages)) : '0' ?></em>
                    </a>
            <?php }
            } ?>

            <?php
            $mini_account_icon_image = ishop_theme_util::get_theme_option('mini_account_icon_image');
            $mini_account_icon_url = is_array($mini_account_icon_image) && !empty($mini_account_icon_image['url'])
                ? $mini_account_icon_image['url']
                : theme_assets . '/img/user-default-icon.svg';
            ?>
            <figure class="panel-sidebar__avatar">
                <img src="<?= esc_url($mini_account_icon_url) ?>" width="64" height="64" alt="<?= esc_attr(userDisplayName($userObj->ID)) ?>">
            </figure>
            <span class="panel-sidebar__name"><?= esc_html(userDisplayName($userObj->ID)) ?></span>
            <?php $ishop_user_phone = get_user_meta($userObj->ID, 'cell_phone', true); ?>
            <?php if ($ishop_user_phone) { ?>
                <a class="panel-sidebar__phone" href="tel:<?= esc_attr($ishop_user_phone) ?>"><?= esc_html($ishop_user_phone) ?></a>
            <?php } ?>
            <div class="panel-sidebar__code">
                <span>کد کاربر</span>
                <em><?= esc_html(get_current_user_id()) ?></em>
            </div>
            <?php if ($userObj->user_email && $userObj->user_email !== '') { ?>
                <a class="panel-sidebar__email" href="mailto:<?= esc_attr($userObj->user_email) ?>"><?= esc_html($userObj->user_email) ?></a>
            <?php } ?>
        </div>

        <button type="button"
                class="panel-sidebar__nav-toggle"
                aria-expanded="false"
                aria-controls="ishop-account-navigation">
            <span class="panel-sidebar__nav-toggle-current">
                <i class="<?= esc_attr($ishop_active_icon) ?>" aria-hidden="true"></i>
                <span><?= esc_html($ishop_active_label) ?></span>
            </span>
            <span class="panel-sidebar__nav-toggle-action">
                <span>نمایش منو</span>
                <i class="icon-ar-b1" aria-hidden="true"></i>
            </span>
        </button>

        <nav class="panel-sidebar__nav" id="ishop-account-navigation" aria-label="<?= esc_attr__('Account pages', 'woocommerce') ?>">
        <ul class="panel-sidebar__menu">
            <?php foreach ($ishop_menu_items as $endpoint => $label) : ?>
                <?php
                $link = esc_url(wc_get_account_endpoint_url($endpoint));
                $icon = isset($ishop_menu_icons[$endpoint]) ? $ishop_menu_icons[$endpoint] : '';
                ?>
                <li class="panel-sidebar__menu-item <?= ($endpoint === 'customer-logout') ? 'panel-sidebar__menu-item--logout ' : '' ?><?= esc_attr($ishop_menu_classes[$endpoint]); ?>">
                    <a href="<?= $link ?>"<?= ($endpoint === $ishop_active_endpoint) ? ' aria-current="page"' : '' ?>>
                        <?php if ($icon) { ?><i class="<?= esc_attr($icon) ?>" aria-hidden="true"></i><?php } ?>
                        <span><?= esc_html($label); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </nav>
    </div>
</aside>
