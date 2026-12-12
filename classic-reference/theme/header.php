<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fa" dir="rtl">

<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0">
    <meta name="color-scheme" content="only light">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <?php
    echo '<meta name="generator" content="Ishop - ' . esc_attr(ishop_version) . '">';
    ?>

    <?php wp_site_icon(); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <?php
    remove_action('wp_head', 'wp_site_icon', 99);
    wp_head();
    ?>

    <?= ishop_theme_util::get_theme_option('options_advance_head'); ?>

</head>

<?php
$header_class = 'header-main';
if (is_product()) {
    $header_class .= ' header-product';
}

if (is_product_taxonomy() || is_product_category() || is_product_tag() || is_shop()) {
    $header_class .= ' header-shop';
}

if (isMobile()) {
    $header_class .= ' header-mobile';
}

global $woocommerce;
?>

<body <?php body_class(); ?>>
    <?php if (!isMobile()) { ?>
        <header class="<?= $header_class ?>">
            <?php ishop_render_top_banner(); ?>
            <div class="header-top-content">
                <div class="container header-top-content-inner">
                    <span class="header-top-content__logo-search-box">
                        <?php
                        $logo_url = ishop_theme_util::get_theme_option('website_logo')['url'];
                        ?>
                        <a href="<?= site_url ?>" class="header-top-content__logo">
                            <img src="<?= $logo_url ?>" alt="<?= site_title ?>" fetchpriority="high">
                        </a>
                        <div class="ajax-search-overlay" style="display: none;"></div>
                        <form id="searchform" class="header-top-content__search-box header-search" method="get" action="<?= site_url ?>">
                            <input name="s" autocomplete="off" type="text" placeholder="<?= ishop_theme_util::get_theme_option('header_search_placeholder') ?>">
                            <input type="hidden" name="post_type" value="product">
                            <button>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M8.625 16.125C12.56 16.125 15.75 12.935 15.75 9C15.75 5.06497 12.56 1.875 8.625 1.875C4.68997 1.875 1.5 5.06497 1.5 9C1.5 12.935 4.68997 16.125 8.625 16.125Z" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.5 16.5L15 15" stroke="#B0BED2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <?php
                            $ajax_search_activation = ishop_theme_util::get_theme_option('ajax_search_activation');
                            if ($ajax_search_activation == 1) {
                            ?>
                                <div class="search-form__ajax-search-wrapper disable">
                                    <div class="ajax-search__suggestion">
                                        <?php
                                        // $ajax_search_suggestion_type = ishop_theme_util::get_theme_option('ajax_search_suggestion_type');
                                        // edit here after automatic suggestion
                                        $ajax_search_default_suggestion = ishop_theme_util::get_theme_option('ajax_search_default_suggestion');
                                        if ($ajax_search_default_suggestion != false) {
                                        ?>
                                            <div class="ajax-search__suggestion-popular">
                                                <div class="ajax-search__suggestion-title">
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
                                                        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                                                            <g transform="scale(5.33333,5.33333)" fill="none">
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-0.77,-0.42 -1.49,-0.89 -2.17,-1.42c-0.65,-0.49 -1.26,-1.02 -1.82,-1.59c-0.97,-2.05 -1.52,-4.37 -1.52,-6.83c0,-6.84 4.08,-11.07 8.4,-15.55c2.15,-2.23 4.34,-4.5 5.84,-7.13c0.13,0.3 0.28,0.59 0.42,0.88c0.14,0.28 0.29,0.55 0.44,0.82c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.1"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-0.77,-0.42 -1.49,-0.89 -2.17,-1.42c-1.6,-2.37 -2.54,-5.28 -2.54,-8.42c0,-6.52 3.97,-10.64 8.17,-15c2.06,-2.13 4.16,-4.3 5.69,-6.8c0.14,0.28 0.29,0.55 0.44,0.82c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.2"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-2.41,-2.47 -3.91,-5.97 -3.91,-9.84c0,-6.2 3.86,-10.2 7.95,-14.44c1.98,-2.06 4,-4.15 5.55,-6.54c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.3"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-3.49,-2.21 -5.84,-6.33 -5.84,-11.03c0,-5.87 3.75,-9.77 7.73,-13.89c1.91,-1.99 3.86,-4.01 5.41,-6.31c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.4"></path>
                                                                <path d="M13,34c0,6.333 4.667,12 11,12c9,0 18,-6 18,-16c0,-10.952 -13,-23 -13,-23c-2,12 -16,16.143 -16,27z" fill="url(&quot;#color-1&quot;)"></path>
                                                                <path d="M38,34c0,3.29 -0.97,6.21 -2.66,8.52c-0.35,0.26 -0.71,0.49 -1.08,0.7c-0.41,0.25 -0.82,0.47 -1.24,0.68c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c0.08,-0.12 0.16,-0.25 0.24,-0.38c0.08,-0.14 0.16,-0.28 0.23,-0.42c1.23,2.15 2.72,4.11 4.19,6.04c3.51,4.62 6.82,8.98 6.82,15.32z" fill="#FF8E0B" opacity="0.05"></path>
                                                                <path d="M37.6,34c0,3.66 -1.23,6.85 -3.34,9.22c-0.41,0.25 -0.82,0.47 -1.24,0.68c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c0.08,-0.12 0.16,-0.25 0.24,-0.38c1.22,2.08 2.67,3.99 4.1,5.87c3.47,4.56 6.74,8.86 6.74,15.07z" fill="#FF8E0B" opacity="0.1"></path>
                                                                <path d="M37.2,34c0,4.06 -1.57,7.54 -4.18,9.9c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c1.21,2.03 2.62,3.89 4.02,5.73c3.43,4.51 6.66,8.76 6.66,14.83z" fill="#FF8E0B" opacity="0.2"></path>
                                                                <path d="M36.8,34c0,4.54 -2.02,8.32 -5.29,10.57c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c1.2,1.97 2.58,3.79 3.94,5.58c3.39,4.45 6.58,8.65 6.58,14.59z" fill="#FF8E0B" opacity="0.3"></path>
                                                                <path d="M36.4,34c0,5.16 -2.69,9.3 -6.87,11.24c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c1.17,1.93 2.52,3.7 3.86,5.46c3.34,4.4 6.5,8.55 6.5,14.35z" fill="#FF8E0B" opacity="0.4"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-11,0 -18,-9 -18,-18c0,-14 16,-26 16,-26c0,15 14,20 14,32z" fill="url(&quot;#color-2&quot;)"></path>
                                                                <path d="M21.521,3.022c0.313,7.504 4.048,12.418 7.665,17.176c3.247,4.271 6.314,8.305 6.314,13.802c0,6.771 -4.729,11.5 -11.5,11.5c-10.954,0 -17.5,-8.898 -17.5,-17.5c0,-11.818 11.838,-22.358 15.021,-24.978M22,2c0,0 -16,12 -16,26c0,9 7,18 18,18c7,0 12,-5 12,-12c0,-12 -14,-17 -14,-32z" fill="url(&quot;#color-3&quot;)"></path>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                    جستجوهای پر طرفدار
                                                </div>
                                                <div class="ajaxSearchSuggestion swiper-container">
                                                    <div class="swiper-wrapper">
                                                        <?php
                                                        foreach ($ajax_search_default_suggestion['suggestion_text'] as $item) {
                                                            if ($item != '') {
                                                        ?>
                                                                <div class="swiper-slide">
                                                                    <a href="<?= site_url . '?post_type=product&s=' . $item ?>"><?= $item ?></a>
                                                                </div>
                                                        <?php
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <div class="ajax-search__suggestion-recent">
                                            <div class="ajax-search__suggestion-title">آخرین جستجوهای شما</div>
                                            موردی وجود ندارد
                                        </div>
                                        <?php
                                        $ajax_search_banner = ishop_theme_util::get_theme_option('ajax_search_banner')['url'];
                                        if ($ajax_search_banner != '') {
                                        ?>
                                            <div class="ajax-search__suggestion-baner">
                                                <a href="<?= ishop_theme_util::get_theme_option('ajax_search_banner_link') ?>">
                                                    <img src="<?= $ajax_search_banner ?>">
                                                </a>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="ajax-search__result" style="display: none;">
                                        <div class="ajax-search__result-items">
                                        </div>
                                        <div class="ajax-search__result-all">
                                            <a href="#">مشاهده همه نتایج <i class="icon-arr-left-foot"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </form>
                    </span>
                    <span class="header-top-content__login-shopping-cart">
                        <?php
                        if (is_user_logged_in()) {
                            $login_url = site_url . 'my-account';
                        } else {
                            if (ishop_theme_util::get_theme_option('login_custom_url_activation') == 1) {
                                $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                if ($login_url && $login_url != '') {
                                    $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                } else {
                                    $login_url = site_url . 'my-account';
                                }
                            } else {
                                $login_url = site_url . 'my-account';
                            }
                        }
                        ?>
                        <div class="header-top-content__login-realtive">
                            <a href="<?= $login_url ?>" <?= is_user_logged_in() ? 'id="header-top-content__mini-profile--handle"' : '' ?>>
                                <div class="header-top-content__login-wrapper">
                                    <span class="header-top-content__login">
                                        <span class="header-top-content__sign-up-login-text">
                                            <?= is_user_logged_in() ? '<span class="header-top-content__login-text">' . userDisplayName(get_current_user_id()) . '</span>' : '<span class="header-top-content__login-text">ورود</span><span class="header-top-content__sign-up-text">و عضویت</span>' ?>
                                        </span>
                                        <svg class="auth-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
                                            <path d="M8.96611 9.54044C6.93565 9.54044 5.28964 7.89443 5.28964 5.86397C5.28964 3.83351 6.93565 2.1875 8.96611 2.1875C10.9966 2.1875 12.6426 3.83351 12.6426 5.86397C12.6426 7.89443 10.9966 9.54044 8.96611 9.54044Z" stroke="#021959" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M2.65122 17.9312C2.65122 15.0857 5.4821 12.7842 8.96739 12.7842C12.4527 12.7842 15.2836 15.0857 15.2836 17.9312" stroke="#021959" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <div class="header-top-content__login-wrapper-shadow"></div>
                                </div>
                            </a>
                            <?php
                            if (is_user_logged_in()) {
                            ?>
                                <div class="header-top-content__mini-profile-wrapper" style="display: none;">
                                    <div class="header-top-content__mini-profile-head">

                                        <a href="<?= site_url ?>my-account/favorites" class="header-top-content__mini-profile-head--wishlist">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                                <path d="M8.68156 13.8731C8.4549 13.9531 8.08156 13.9531 7.8549 13.8731C5.92156 13.2131 1.60156 10.4597 1.60156 5.79307C1.60156 3.73307 3.26156 2.06641 5.30823 2.06641C6.52156 2.06641 7.5949 2.65307 8.26823 3.55974C8.94156 2.65307 10.0216 2.06641 11.2282 2.06641C13.2749 2.06641 14.9349 3.73307 14.9349 5.79307C14.9349 10.4597 10.6149 13.2131 8.68156 13.8731Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <?php $getAllFavorites = getAllFavorites(); ?>
                                            <?php if ($getAllFavorites && count($getAllFavorites) !== 0) { ?>
                                                <span><?= count($getAllFavorites) ?></span>
                                            <?php } ?>
                                        </a>
                                        <?php
                                        $mini_account_icon_image = ishop_theme_util::get_theme_option('mini_account_icon_image');
                                        ?>
                                        <img src="<?= ($mini_account_icon_image) ? $mini_account_icon_image['url'] : theme_assets . '/img/user-default-icon.svg' ?>" alt="">
                                        <?php
                                        $admin_messages = ishop_get_public_notifications();
                                        ?>
                                        <a href="<?= site_url ?>my-account/notifications" class="header-top-content__mini-profile-head--notification">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M15.8536 10.2373V13.9423H2.68359V10.2373C2.68359 6.62227 5.60859 3.69727 9.22359 3.69727H9.31359C12.9286 3.69727 15.8536 6.62227 15.8536 10.2373Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12.0062 13.9434C11.9087 15.3759 10.7162 16.5009 9.26874 16.5009C7.82125 16.5009 6.62875 15.3759 6.53125 13.9434H12.0062Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <span><?= (!isNotifSeen(get_current_user_id()) && $admin_messages != false) ? count($admin_messages) : '0' ?></span>
                                        </a>
                                    </div>
                                    <div class="header-top-content__mini-profile-detail">
                                        <p><?= userDisplayName(get_current_user_id()) ?></p>
                                        <span><?= get_user_meta(get_current_user_id(), 'cell_phone', true) ?></span>
                                    </div>
                                    <div class="header-top-content__mini-profile-nav">
                                        <ul>
                                            <?php
                                            $account_menu_items = wc_get_account_menu_items();
                                            foreach ($account_menu_items as $endpoint => $label) {
                                                if ($endpoint == 'customer-logout' || $endpoint == 'edit-account' || $endpoint == 'favorites') {
                                                    continue;
                                                }
                                                $url = wc_get_account_endpoint_url($endpoint);
                                            ?>
                                                <li>
                                                    <a href="<?= esc_url($url) ?>">
                                                        <div>
                                                            <?= ($endpoint == 'notifications' && (!isNotifSeen(get_current_user_id()) && $admin_messages != false)) ? '<span>' . count($admin_messages) . '</span>' : '' ?>
                                                            <?= esc_html($label) ?>
                                                        </div>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="9" viewBox="0 0 10 9" fill="none">
                                                            <path d="M6.41547 7.4693L3.97047 5.0243C3.68172 4.73555 3.68172 4.26305 3.97047 3.9743L6.41547 1.5293" stroke="#A7B5CB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </a>
                                                </li>
                                            <?php
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                    <div class="header-top-content__mini-profile-logout">
                                        <a href="<?= wc_get_account_endpoint_url('customer-logout') ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                                <path d="M15.3477 12.6827L17.481 10.5494L15.3477 8.41602" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M8.94531 10.5508H17.4203" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M10.612 17.1673C6.92864 17.1673 3.94531 14.6673 3.94531 10.5006C3.94531 6.33398 6.92864 3.83398 10.612 3.83398" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="header-top-content__mini-profile-overlay" style="display: none;"></div>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="header-top-content__cart-realtive">
                            <a href="<?= wc_get_cart_url() ?>" id="header-top-content__mini-cart--handle">
                                <span class="header-top-content__shopping-cart">
                                    <span class="header-top-content__shopping-cart-title">سبد‌خرید</span>
                                    <span class="header-top-content__shopping-cart-logo">
                                        <?= $woocommerce->cart->cart_contents_count == 0 ? '<span class="header-top-content__shopping-cart-logo-empty">(:</span>' : '<span class="header-top-content__shopping-cart-logo-count">' . $woocommerce->cart->cart_contents_count . '</span>' ?>
                                    </span>
                                </span>
                            </a>
                            <div class="header-top-content__mini-cart-wrapper woocommerce" style="display: none;">
                                <?php woocommerce_mini_cart(); ?>
                            </div>
                            <div class="header-top-content__mini-cart-overlay" style="display: none;"></div>
                        </div>
                    </span>
                </div>
            </div>
            <div class="container">
                <div class="header-category-off-content">
                    <span class="header-category-off-content__categoty">
                        <?php
                        $megamenu_activation = ishop_theme_util::get_theme_option('megamenu_activation');
                        if ($megamenu_activation == 1) {
                            $megamenu_title = ishop_theme_util::get_theme_option('megamenu_title');
                        ?>
                            <a class="header-category-off-content__categoty-main site-header__cat-product megaMenuBtn" id="megaMenuBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17" fill="none">
                                    <path d="M2.74683 4.9585H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
                                    <path d="M2.74683 9.9165H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
                                    <path d="M2.74683 14.875H17.1968" stroke="#F1223A" stroke-width="2.5" stroke-linecap="round" />
                                </svg>
                                <span class="header-category-off-content__categoty-main-title"><?= $megamenu_title ?></span>
                            </a>

                            <?php
                            $megamenu_activation = ishop_theme_util::get_theme_option('megamenu_activation');
                            if ($megamenu_activation == 1) { ?>
                                <div class="megaMenu">
                                    <div class="wrapper">
                                        <?php
                                        $megamenu_stuff = ishop_get_recursive_menu_tree('megamenu');
                                        $keys = array_keys($megamenu_stuff);
                                        $first_key = reset($keys);
                                        ?>
                                        <div class="megaMenu-parent-cat-col">
                                            <ul>
                                                <?php
                                                foreach ($megamenu_stuff as $parent_id => $parent_item) {
                                                    $cat_thumbnail_id = get_term_meta($parent_item['item']->object_id, 'thumbnail_id', true);
                                                    $cat_thumbnail_url = wp_get_attachment_url($cat_thumbnail_id);
                                                    $parent_url = get_megamenu_item_url($parent_item['item']);
                                                ?>
                                                    <li><a href="<?= $parent_url ?>" class="<?= ($first_key === $parent_id) ? 'mm-active' : ''; ?>"><span><?= $cat_thumbnail_url ? '<img src="' . $cat_thumbnail_url . '" alt="' . $parent_item['item']->title . '">' : '' ?><?= $parent_item['item']->title ?></span><i class="icon-arr-left"></i></a></li>
                                                <?php
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                        <div class="megaMenu-childs-cat-col">
                                            <?php
                                            foreach ($megamenu_stuff as $parent_id => $parent_item) {
                                                $parent_url = get_megamenu_item_url($parent_item['item']);
                                            ?>
                                                <div class="megaMenu-childs-cat-col--item <?= ($first_key === $parent_id) ? 'mm-active' : ''; ?>">
                                                    <div class="megaMenu-childs-cat-col--parent">
                                                        <a href="<?= $parent_url ?>">مشاهده همه محصولات <?= $parent_item['item']->title ?></a>
                                                    </div>
                                                    <div class="megaMenu-childs-cat-col--child">
                                                        <?php ishop_render_desktop_megamenu_children($parent_item['children']); ?>

                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>

                                    </div>
                                </div>
                                <div class="megaMenuLayer"></div>
                        <?php }
                        }
                        ?>
                        <nav class="site-header__menu">
                            <?php
                            if (has_nav_menu('mainmenu')) {
                                echo wp_nav_menu(
                                    array(
                                        'theme_location' => 'mainmenu',
                                        'depth' => 0,
                                        'container'      => false,
                                        'walker'         => new Custom_Walker_Nav_Menu(),
                                    )
                                );
                            }
                            ?>
                        </nav>
                    </span>
                    <span class="header-category-off-content__off">
                        <?php
                        if (ishop_theme_util::get_theme_option('header_offers_date') != '') {
                            $date = ishop_theme_util::get_theme_option('header_offers_date');
                            $timestamp = strtotime($date);
                            $current_time = time();
                            if ($timestamp > $current_time) {
                        ?>
                                <div class="header-category-off-content__sep"></div>
                                <span class="header-category-off-content__off-timer-title">
                                    <span class="header-category-off-content__off-timer-title-title">
                                        <span class="header-category-off-content__off-timer-title-title-black-friday"><?= ishop_theme_util::get_theme_option('header_offers_text') ?></span>
                                        <span class="header-category-off-content__off-timer-title-title-remaining-time">فرصت باقی مانده</span>
                                    </span>
                                    <span class="header-category-off-content__off-timer-title-timer" id="header-offers-timer" data-date="<?= ishop_theme_util::get_theme_option('header_offers_date') ?>">
                                        <span class="header-category-off-content__off-timer-title-timer-numebrs" id="seconds">
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                        </span>
                                        <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                                        <span class="header-category-off-content__off-timer-title-timer-numebrs" id="minutes">
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                        </span>
                                        <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                                        <span class="header-category-off-content__off-timer-title-timer-numebrs" id="hours">
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                        </span>
                                        <span class="header-category-off-content__off-timer-title-timer-two-points">:</span>
                                        <span class="header-category-off-content__off-timer-title-timer-numebrs" id="days">
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                            <span class="header-category-off-content__off-timer-title-timer-numebr">0</span>
                                        </span>
                                    </span>
                                </span>
                            <?php
                            }
                        }
                        $header_offers_activation = ishop_theme_util::get_theme_option('header_offers_activation');
                        if ($header_offers_activation == 1) {
                            $header_offers_link = ishop_theme_util::get_theme_option('header_offers_link');
                            $header_offers_link_text_title = ishop_theme_util::get_theme_option('header_offers_link_text_title');
                            $header_offers_link_text_subtitle = ishop_theme_util::get_theme_option('header_offers_link_text_subtitle');
                            ?>
                            <div class="header-category-off-content__sep"></div>
                            <a href="<?= $header_offers_link ?>" class="header-category-off-content__off-amazing">
                                <span class="header-category-off-content__off-amazing-title"><?= $header_offers_link_text_title ?></span>
                                <span class="header-category-off-content__off-amazing-title-logo">
                                    <span class="header-category-off-content__off-amazing-subtitle"><?= $header_offers_link_text_subtitle ?></span>
                                    <span class="header-category-off-content__off-amazing-logo"><img src="<?= theme_assets ?>/img/discount-circle.svg" alt=""></span>
                                </span>
                            </a>
                        <?php
                        }
                        ?>
                    </span>
                </div>
            </div>
        </header>
    <?php } else { ?>
        <div class="mobile-ajax-search-overlay" style="display: none;"></div>
        <header class="<?= $header_class ?>">
            <?php ishop_render_top_banner(); ?>
            <div class="mobile-header-container container">
                <div class="mobile-header-top">
                    <div class="mobile-header-top-menu">
                        <a class="mobile-header-top-menu-button" href="javascript:void(0)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="21" viewBox="0 0 16 21" fill="none">
                                <path d="M2 6.29785H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                                <path d="M2 10.7979H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                                <path d="M2 15.2979H14" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <div class="mobile-header-top-menu-button-text">
                                <span>منــــــــــــو</span>
                                <div>دستــرسی</div>
                            </div>
                        </a>
                    </div>
                    <div class="mobile-header-top-logo">
                        <?php
                        $mobile_logo = ishop_theme_util::get_theme_option('website_mobile_logo');
                        $desktop_logo = ishop_theme_util::get_theme_option('website_logo');
                        $logo_url = is_array($mobile_logo) && !empty($mobile_logo['url'])
                            ? $mobile_logo['url']
                            : (is_array($desktop_logo) && !empty($desktop_logo['url']) ? $desktop_logo['url'] : '');
                        ?>
                        <a href="<?= site_url ?>">
                            <img src="<?= esc_url($logo_url) ?>" alt="<?= esc_attr(site_title) ?>" fetchpriority="high">
                        </a>
                    </div>
                    <div class="mobile-header-top-offer">
                        <?php
                        $header_offers_activation = ishop_theme_util::get_theme_option('header_offers_activation');
                        if ($header_offers_activation == 1) {
                            $header_offers_link = ishop_theme_util::get_theme_option('header_offers_link');
                            $header_offers_link_text_title = ishop_theme_util::get_theme_option('header_offers_link_text_title');
                            $header_offers_link_text_subtitle = ishop_theme_util::get_theme_option('header_offers_link_text_subtitle');
                        ?>
                            <a href="<?= $header_offers_link ?>" class="header-category-off-content__off-amazing">
                                <span class="header-category-off-content__off-amazing-title header-category-off-content__off-amazing-title--mobile"><?= $header_offers_link_text_title ?></span>
                                <span class="header-category-off-content__off-amazing-title-logo">
                                    <span class="header-category-off-content__off-amazing-subtitle"><?= $header_offers_link_text_subtitle ?></span>
                                    <span class="header-category-off-content__off-amazing-logo"><img src="<?= theme_assets ?>/img/discount-circle.svg" alt=""></span>
                                </span>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="mobile-header-bottom">
                    <div class="mobile-header-bottom-search">
                        <form class="mobile-header-bottom-search-form" method="get" action="<?= site_url ?>">
                            <button type="submit">
                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_1_2)">
                                        <path d="M4.57277 8.56587C6.78467 8.56587 8.57775 6.77278 8.57775 4.56089C8.57775 2.34899 6.78467 0.555891 4.57277 0.555891C2.36087 0.555891 0.567771 2.34899 0.567771 4.56089C0.567771 6.77278 2.36087 8.56587 4.57277 8.56587Z" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9.456 9.44411L7.69951 7.68764" stroke="#B0BED2" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_2">
                                            <rect width="10" height="10" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                            <input id="mobile-search-input" name="s" autocomplete="off" type="text" placeholder="<?= ishop_theme_util::get_theme_option('header_search_placeholder') ?>">
                            <input type="hidden" name="post_type" value="product">
                            <?php if (ishop_theme_util::get_theme_option('search_by_voice_activation') == 1) { ?>
                                <button type="button" id="voice-retrieve-btn">
                                    <svg width="8" height="10" viewBox="0 0 8 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_2_16)">
                                            <path id="voice-retrieve-btn-status" d="M4 6.84109C4.61826 6.84031 5.21097 6.59437 5.64815 6.15719C6.08532 5.72001 6.33127 5.1273 6.33205 4.50904V2.54521C6.33205 1.92671 6.08635 1.33354 5.64901 0.8962C5.21166 0.458856 4.6185 0.213158 4 0.213158C3.3815 0.213158 2.78833 0.458856 2.35099 0.8962C1.91365 1.33354 1.66795 1.92671 1.66795 2.54521V4.50904C1.66873 5.1273 1.91468 5.72001 2.35185 6.15719C2.78903 6.59437 3.38174 6.84031 4 6.84109ZM2.40439 2.54521C2.40439 2.12203 2.57249 1.71618 2.87173 1.41694C3.17097 1.1177 3.57682 0.949596 4 0.949596C4.42318 0.949596 4.82903 1.1177 5.12827 1.41694C5.4275 1.71618 5.59561 2.12203 5.59561 2.54521V4.50904C5.59561 4.93223 5.4275 5.33808 5.12827 5.63731C4.82903 5.93655 4.42318 6.10466 4 6.10466C3.57682 6.10466 3.17097 5.93655 2.87173 5.63731C2.57249 5.33808 2.40439 4.93223 2.40439 4.50904V2.54521ZM4.36822 8.29531V9.05041H5.96383C6.06149 9.05041 6.15515 9.0892 6.2242 9.15825C6.29326 9.22731 6.33205 9.32097 6.33205 9.41862C6.33205 9.51628 6.29326 9.60994 6.2242 9.67899C6.15515 9.74805 6.06149 9.78684 5.96383 9.78684H2.03617C1.93851 9.78684 1.84485 9.74805 1.7758 9.67899C1.70674 9.60994 1.66795 9.51628 1.66795 9.41862C1.66795 9.32097 1.70674 9.22731 1.7758 9.15825C1.84485 9.0892 1.93851 9.05041 2.03617 9.05041H3.63178V8.29531C2.6914 8.20277 1.81896 7.76406 1.18387 7.06438C0.548785 6.3647 0.196376 5.45397 0.195074 4.50904C0.195074 4.41138 0.233868 4.31773 0.302923 4.24867C0.371977 4.17962 0.465635 4.14082 0.563293 4.14082C0.66095 4.14082 0.754608 4.17962 0.823663 4.24867C0.892717 4.31773 0.931511 4.41138 0.931511 4.50904C0.931511 5.32286 1.2548 6.10334 1.83025 6.67879C2.4057 7.25424 3.18619 7.57753 4 7.57753C4.81381 7.57753 5.5943 7.25424 6.16975 6.67879C6.7452 6.10334 7.06849 5.32286 7.06849 4.50904C7.06849 4.41138 7.10728 4.31773 7.17634 4.24867C7.24539 4.17962 7.33905 4.14082 7.43671 4.14082C7.53436 4.14082 7.62802 4.17962 7.69708 4.24867C7.76613 4.31773 7.80493 4.41138 7.80493 4.50904C7.80362 5.45397 7.45121 6.3647 6.81613 7.06438C6.18104 7.76406 5.3086 8.20277 4.36822 8.29531Z" fill="#B0BED2" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_2_16">
                                                <rect width="8" height="10" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                            <?php } ?>
                            <?php
                            $mobile_ajax_search_activation = ishop_theme_util::get_theme_option('mobile_ajax_search_activation');
                            if ($mobile_ajax_search_activation == 1) {
                            ?>
                                <div class="mobile-search-form__ajax-search-wrapper disable">
                                    <div class="mobile-ajax-search__suggestion">
                                        <?php
                                        $ajax_search_default_suggestion = ishop_theme_util::get_theme_option('ajax_search_default_suggestion');
                                        if ($ajax_search_default_suggestion != false) {
                                        ?>
                                            <div class="mobile-ajax-search__suggestion-popular">
                                                <div class="mobile-ajax-search__suggestion-title">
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
                                                        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                                                            <g transform="scale(5.33333,5.33333)" fill="none">
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-0.77,-0.42 -1.49,-0.89 -2.17,-1.42c-0.65,-0.49 -1.26,-1.02 -1.82,-1.59c-0.97,-2.05 -1.52,-4.37 -1.52,-6.83c0,-6.84 4.08,-11.07 8.4,-15.55c2.15,-2.23 4.34,-4.5 5.84,-7.13c0.13,0.3 0.28,0.59 0.42,0.88c0.14,0.28 0.29,0.55 0.44,0.82c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.1"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-0.77,-0.42 -1.49,-0.89 -2.17,-1.42c-1.6,-2.37 -2.54,-5.28 -2.54,-8.42c0,-6.52 3.97,-10.64 8.17,-15c2.06,-2.13 4.16,-4.3 5.69,-6.8c0.14,0.28 0.29,0.55 0.44,0.82c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.2"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-0.96,-0.32 -1.87,-0.72 -2.73,-1.19c-2.41,-2.47 -3.91,-5.97 -3.91,-9.84c0,-6.2 3.86,-10.2 7.95,-14.44c1.98,-2.06 4,-4.15 5.55,-6.54c0.14,0.26 0.28,0.52 0.44,0.78c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.3"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-2.15,0 -4.14,-0.34 -5.96,-0.97c-3.49,-2.21 -5.84,-6.33 -5.84,-11.03c0,-5.87 3.75,-9.77 7.73,-13.89c1.91,-1.99 3.86,-4.01 5.41,-6.31c4.14,7.08 10.66,12.01 10.66,20.2z" fill="#FF8E0B" opacity="0.4"></path>
                                                                <path d="M13,34c0,6.333 4.667,12 11,12c9,0 18,-6 18,-16c0,-10.952 -13,-23 -13,-23c-2,12 -16,16.143 -16,27z" fill="url(&quot;#color-1&quot;)"></path>
                                                                <path d="M38,34c0,3.29 -0.97,6.21 -2.66,8.52c-0.35,0.26 -0.71,0.49 -1.08,0.7c-0.41,0.25 -0.82,0.47 -1.24,0.68c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c0.08,-0.12 0.16,-0.25 0.24,-0.38c0.08,-0.14 0.16,-0.28 0.23,-0.42c1.23,2.15 2.72,4.11 4.19,6.04c3.51,4.62 6.82,8.98 6.82,15.32z" fill="#FF8E0B" opacity="0.05"></path>
                                                                <path d="M37.6,34c0,3.66 -1.23,6.85 -3.34,9.22c-0.41,0.25 -0.82,0.47 -1.24,0.68c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c0.08,-0.12 0.16,-0.25 0.24,-0.38c1.22,2.08 2.67,3.99 4.10,5.87c3.47,4.56 6.74,8.86 6.74,15.07z" fill="#FF8E0B" opacity="0.1"></path>
                                                                <path d="M37.2,34c0,4.06 -1.57,7.54 -4.18,9.9c-0.49,0.25 -1,0.47 -1.51,0.67c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c0.08,-0.13 0.17,-0.26 0.24,-0.39c1.21,2.03 2.62,3.89 4.02,5.73c3.43,4.51 6.66,8.76 6.66,14.83z" fill="#FF8E0B" opacity="0.2"></path>
                                                                <path d="M36.8,34c0,4.54 -2.02,8.32 -5.29,10.57c-0.64,0.26 -1.3,0.48 -1.98,0.67c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c0.08,-0.12 0.16,-0.24 0.24,-0.36c1.2,1.97 2.58,3.79 3.94,5.58c3.39,4.45 6.58,8.65 6.58,14.59z" fill="#FF8E0B" opacity="0.3"></path>
                                                                <path d="M36.4,34c0,5.16 -2.69,9.3 -6.87,11.24c0,0 -0.01,-0.01 -0.01,0c-1.78,0.5 -3.65,0.76 -5.52,0.76c-6.33,0 -11,-5.67 -11,-12c0,-8.37 8.32,-12.75 13.04,-19.81c1.17,1.93 2.52,3.70 3.86,5.46c3.34,4.4 6.5,8.55 6.5,14.35z" fill="#FF8E0B" opacity="0.4"></path>
                                                                <path d="M36,34c0,7 -5,12 -12,12c-11,0 -18,-9 -18,-18c0,-14 16,-26 16,-26c0,15 14,20 14,32z" fill="url(&quot;#color-2&quot;)"></path>
                                                                <path d="M21.521,3.022c0.313,7.504 4.048,12.418 7.665,17.176c3.247,4.271 6.314,8.305 6.314,13.802c0,6.771 -4.729,11.5 -11.5,11.5c-10.954,0 -17.5,-8.898 -17.5,-17.5c0,-11.818 11.838,-22.358 15.021,-24.978M22,2c0,0 -16,12 -16,26c0,9 7,18 18,18c7,0 12,-5 12,-12c0,-12 -14,-17 -14,-32z" fill="url(&quot;#color-3&quot;)"></path>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                    جستجوهای پر طرفدار
                                                </div>
                                                <div class="mobileAjaxSearchSuggestion swiper-container">
                                                    <div class="swiper-wrapper">
                                                        <?php
                                                        foreach ($ajax_search_default_suggestion['suggestion_text'] as $item) {
                                                            if ($item != '') {
                                                        ?>
                                                                <div class="swiper-slide">
                                                                    <a href="<?= site_url . '?post_type=product&s=' . $item ?>"><?= $item ?></a>
                                                                </div>
                                                        <?php
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <div class="mobile-ajax-search__suggestion-recent">
                                            <div class="mobile-ajax-search__suggestion-title">آخرین جستجوهای شما</div>
                                            موردی وجود ندارد
                                        </div>
                                        <?php
                                        $ajax_search_banner = ishop_theme_util::get_theme_option('ajax_search_banner')['url'];
                                        if ($ajax_search_banner != '') {
                                        ?>
                                            <div class="ajax-search__suggestion-baner">
                                                <a href="<?= ishop_theme_util::get_theme_option('ajax_search_banner_link') ?>">
                                                    <img src="<?= $ajax_search_banner ?>">
                                                </a>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="mobile-ajax-search__result" style="display: none;">
                                        <div class="mobile-ajax-search__result-items">
                                        </div>
                                        <div class="mobile-ajax-search__result-all">
                                            <a href="#">مشاهده همه نتایج <i class="icon-arr-left-foot"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </form>
                    </div>
                    <div class="mobile-header-bottom-links">
                        <?php
                        if (is_user_logged_in()) {
                            $login_url = site_url . 'my-account';
                        } else {
                            if (ishop_theme_util::get_theme_option('login_custom_url_activation') == 1) {
                                $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                if ($login_url && $login_url != '') {
                                    $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                } else {
                                    $login_url = site_url . 'my-account';
                                }
                            } else {
                                $login_url = site_url . 'my-account';
                            }
                        }
                        ?>
                        <a class="mobile-header-bottom-link mobile-header-bottom-link--account" href="<?= $login_url ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                <path d="M7.07296 6.17538C5.65163 6.17538 4.49943 5.02317 4.49943 3.60185C4.49943 2.18053 5.65163 1.02832 7.07296 1.02832C8.49428 1.02832 9.64648 2.18053 9.64648 3.60185C9.64648 5.02317 8.49428 6.17538 7.07296 6.17538Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2.6515 12.0492C2.6515 10.0573 4.63311 8.44629 7.07282 8.44629C9.51252 8.44629 11.4941 10.0573 11.4941 12.0492" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="mobile-header-bottom-link-text">
                                <span>حساب</span>
                                <span>کاربری</span>
                            </div>
                        </a>
                        <span class="mobile-header-bottom-link-seperator"></span>
                        <a class="mobile-header-bottom-link" href="<?= wc_get_cart_url() ?>">
                            <div class="mobile-header-bottom-link-count">
                                <span><?= $woocommerce->cart->cart_contents_count == 0 ? '(:' : $woocommerce->cart->cart_contents_count ?></span>
                            </div>
                            <div class="mobile-header-bottom-link-text">
                                <span>سبـد</span>
                                <span>خرید</span>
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
                                <path d="M1.5 1.29785L10.625 10.4229M10.625 1.29785L1.5 10.4229" stroke="#021959" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <span>بستن منو</span>
                        </div>
                        <div class="mobile-side-menu-head-navigation">
                            <?php
                            if (is_user_logged_in()) {
                                $login_url = site_url . 'my-account';
                            } else {
                                if (ishop_theme_util::get_theme_option('login_custom_url_activation') == 1) {
                                    $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                    if ($login_url && $login_url != '') {
                                        $login_url = ishop_theme_util::get_theme_option('login_custom_url');
                                    } else {
                                        $login_url = site_url . 'my-account';
                                    }
                                } else {
                                    $login_url = site_url . 'my-account';
                                }
                            }
                            ?>
                            <div class="mobile-side-menu-head-navigation-item mobile-side-menu-head-navigation-item--account">
                                <a href="<?= $login_url ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                                        <path d="M8.07812 7.5C9.80401 7.5 11.2031 6.10089 11.2031 4.375C11.2031 2.64911 9.80401 1.25 8.07812 1.25C6.35224 1.25 4.95312 2.64911 4.95312 4.375C4.95312 6.10089 6.35224 7.5 8.07812 7.5Z" stroke="#021959" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13.4465 13.75C13.4465 11.3313 11.0402 9.375 8.07773 9.375C5.11523 9.375 2.70898 11.3313 2.70898 13.75" stroke="#021959" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <?php
                                    if (is_user_logged_in()) {
                                    ?>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
                                                <path d="M4.37305 0.160156C2.07006 0.160156 0.203125 2.02709 0.203125 4.33008C0.203125 6.63306 2.07006 8.5 4.37305 8.5C6.67603 8.5 8.54297 6.63306 8.54297 4.33008C8.54297 2.02709 6.67603 0.160156 4.37305 0.160156Z" fill="#3DFFA2" />
                                                <path d="M4.37305 0.160156C2.07006 0.160156 0.203125 2.02709 0.203125 4.33008C0.203125 6.63306 2.07006 8.5 4.37305 8.5C6.67603 8.5 8.54297 6.63306 8.54297 4.33008C8.54297 2.02709 6.67603 0.160156 4.37305 0.160156Z" stroke="white" />
                                                <path d="M2.48438 4.43136L3.92885 5.87584L6.38672 3.41699" stroke="#021959" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    <?php
                                    }
                                    ?>
                                </a>
                            </div>
                            <div class="mobile-side-menu-head-navigation-item mobile-side-menu-head-navigation-item--cart">
                                <a href="<?= wc_get_cart_url() ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                        <path d="M1.25 1.25H2.3375C3.0125 1.25 3.54375 1.83125 3.4875 2.5L2.96875 8.72499C2.88125 9.74374 3.6875 10.6187 4.7125 10.6187H11.3688C12.2688 10.6187 13.0563 9.88125 13.125 8.9875L13.4625 4.3C13.5375 3.2625 12.75 2.41875 11.7062 2.41875H3.6375" stroke="#021959" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M10.1562 13.75C10.5877 13.75 10.9375 13.4002 10.9375 12.9688C10.9375 12.5373 10.5877 12.1875 10.1562 12.1875C9.72478 12.1875 9.375 12.5373 9.375 12.9688C9.375 13.4002 9.72478 13.75 10.1562 13.75Z" stroke="#021959" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.15625 13.75C5.58772 13.75 5.9375 13.4002 5.9375 12.9688C5.9375 12.5373 5.58772 12.1875 5.15625 12.1875C4.72478 12.1875 4.375 12.5373 4.375 12.9688C4.375 13.4002 4.72478 13.75 5.15625 13.75Z" stroke="#021959" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.625 5H13.125" stroke="#021959" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span><?= $woocommerce->cart->cart_contents_count ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="mobile-side-menu-body">
                        <?php
                        if (!function_exists('render_mobile_dropdown_items')) {
                        function render_mobile_dropdown_items($items) {
                            foreach ($items as $dropdown_item) {
                                // Detect structure type: array or WP_Post
                                if (is_array($dropdown_item)) {
                                    $item = isset($dropdown_item['item']) ? $dropdown_item['item'] : null;
                                    $children = isset($dropdown_item['children']) ? $dropdown_item['children'] : [];
                                } else {
                                    // Fallback in case it's a WP_Post directly
                                    $item = $dropdown_item;
                                    $children = [];
                                }

                                if (!$item instanceof WP_Post) continue;

                                $has_children = !empty($children);
                        ?>
                                <div class="mobile-dropdown-item <?= $has_children ? 'has-children' : '' ?>">
                                    <div class="mobile-dropdown-trigger">
                                        <a href="<?= esc_url(get_megamenu_item_url($item)) ?>">
                                            <?= esc_html($item->title) ?>
                                        </a>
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
                        $mobile_dropdown_menu = get_menu_items_by_location('mobiledropdownmenu');
                        if ($mobile_dropdown_menu && !empty($mobile_dropdown_menu)) {
                            ?>
                            <div class="mobile-side-menu-body-dropdown">
                                <div class="mobile-dropdown-menu">
                                    <?php render_mobile_dropdown_items($mobile_dropdown_menu); ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if (has_nav_menu('mainmenumobile')) : ?>
                            <div class="mobile-side-menu-body-navigation">
                                <?php
                                echo wp_nav_menu(
                                    array(
                                        'theme_location' => 'mainmenumobile',
                                        'container'      => false,
                                        'depth'          => 1,
                                        'fallback_cb'    => false,
                                    )
                                );
                                ?>
                            </div>
                        <?php endif; ?>
                        <?php
                        $popularcat_stuff = get_menu_items_by_location('mobilepopularcatmenu');
                        if ($popularcat_stuff && !empty($popularcat_stuff)) {
                        ?>
                            <div class="mobile-side-menu-body-popularcat">
                                <div class="swiper side-menu-popularcat-slider">
                                    <div class="swiper-wrapper">
                                        <?php
                                        foreach ($popularcat_stuff as $popularcat_stuff_key => $popularcat_stuff_value) {
                                            $cat_thumbnail_id = get_term_meta($popularcat_stuff_value['item']->object_id, 'thumbnail_id', true);
                                            $cat_thumbnail_url = wp_get_attachment_url($cat_thumbnail_id);
                                        ?>

                                            <div class="swiper-slide">
                                                <a href="<?= get_megamenu_item_url($popularcat_stuff_value['item']) ?>" class="side-menu-popularcat-slider-item">
                                                    <img src="<?= $cat_thumbnail_url ?>" alt="<?= $popularcat_stuff_value['item']->title ?>">
                                                    <span><?= $popularcat_stuff_value['item']->title ?></span>
                                                </a>
                                            </div>

                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }

                        $mobile_category_stuff = get_menu_items_by_location('mobilecategorymenu');
                        if ($mobile_category_stuff && !empty($mobile_category_stuff)) {
                            $keys = array_keys($mobile_category_stuff);
                            $first_key = reset($keys);
                            $mobile_category_menu_height = ishop_get_mobilecategorymenu_height();
                        ?>
                            <div class="mobile-side-menu-body-categories" style="--ishop-mobile-category-menu-height: <?= esc_attr($mobile_category_menu_height); ?>px;">
                                <div class="mobile-side-menu-body-categories-inner">
                                    <div class="mobile-side-menu-body-categories-inner-parent">
                                        <?php
                                        foreach ($mobile_category_stuff as $mobile_category_key => $mobile_category_value) {
                                            $cat_thumbnail_id = get_term_meta($mobile_category_value['item']->object_id, 'thumbnail_id', true);
                                            $cat_thumbnail_url = wp_get_attachment_url($cat_thumbnail_id);
                                        ?>
                                            <div class="mobile-side-menu-body-categories-inner-parent-item <?= ($first_key === $mobile_category_key) ? 'mobile-side-menu-body-categories-inner-parent-item--active' : ''; ?>" data-mobile-menu-cat="<?= $mobile_category_key ?>">
                                                <img src="<?= $cat_thumbnail_url ?>" alt="<?= $mobile_category_value['item']->title ?>">
                                                <span><?= $mobile_category_value['item']->title ?></span>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    foreach ($mobile_category_stuff as $mobile_category_key => $mobile_category_value) {
                                    ?>
                                        <div class="mobile-side-menu-body-categories-inner-children <?= ($first_key === $mobile_category_key) ? 'mobile-side-menu-body-categories-inner-children--active' : ''; ?>" data-mobile-menu-cat="<?= $mobile_category_key ?>">
                                            <div class="mobile-side-menu-body-categories-inner-children-total">
                                                <a href="<?= get_megamenu_item_url($mobile_category_value['item']) ?>">مشاهده همه محصولات <?= $mobile_category_value['item']->title ?></a>
                                            </div>
                                            <?php
                                            if ($mobile_category_value['children']) {
                                            ?>
                                                <div class="mobile-side-menu-body-categories-inner-children-items">
                                                    <?php
                                                    foreach ($mobile_category_value['children'] as $mobile_category_child_key => $mobile_category_child_value) {
                                                    ?>
                                                        <div class="mobile-side-menu-body-categories-inner-children-item"><a href="<?= get_megamenu_item_url($mobile_category_child_value['item']) ?>"><?= $mobile_category_child_value['item']->title ?></a></div>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }

                        $mobile_brand_stuff = get_menu_items_by_location('mobilepopularbrandmenu');
                        if ($mobile_brand_stuff && !empty($mobile_brand_stuff)) {
                        ?>
                            <div class="mobile-side-menu-body-brands">
                                <div class="swiper side-menu-brand-slider">
                                    <div class="swiper-wrapper">
                                        <?php
                                        foreach ($mobile_brand_stuff as $mobile_brand_stuff_key => $mobile_brand_stuff_value) {
                                            $brand_thumbnail_url = get_term_meta($mobile_brand_stuff_value['item']->object_id, 'cover', true);
                                        ?>
                                            <div class="swiper-slide">
                                                <a href="<?= get_megamenu_item_url($mobile_brand_stuff_value['item']) ?>" class="side-menu-brand-slider-item">
                                                    <img src="<?= $brand_thumbnail_url ?>" alt="<?= $mobile_brand_stuff_value['item']->title ?>">
                                                </a>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </header>
    <?php } ?>
