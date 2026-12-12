<?php

/**
 * Login Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.9.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

?>

<?php
if (ishop_theme_util::get_theme_option('digits_activation') == 0) {
    $login_icon_image = ishop_theme_util::get_theme_option('login_icon_image');
?>
    <div class="authentication-wrapper">
        <div class="authentication-container">
            <div class="authentication-main">

                <div class="authentication-main-card authentication-main-phone">
                    <div class="authentication-main-head">
                        <div class="authentication-main-head-title">
                            <?php

                            ?>
                            <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                            <span>ورود و عضویت</span>
                        </div>
                    </div>
                    <div class="authentication-main-phone-form">
                        <div class="authentication-main-form-group">
                            <label for="">شماره موبایل <span>خود را وارد کنید</span></label>
                            <div class="authentication-main-form-group-input">
                                <input type="text" name="authentication-phone" id="authentication-phone" inputmode="numeric" maxlength="11" placeholder="09121234567" value="09" dir="ltr">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="21" viewBox="0 0 17 21" fill="none">
                                    <rect x="0.21875" y="0.625" width="16" height="19.875" rx="4" fill="<?php echo ishop_global_first_color ?>" />
                                    <circle cx="8.21875" cy="14.9375" r="1.8125" fill="white" />
                                    <rect x="5.46875" y="4.125" width="5.5" height="1.625" rx="0.8125" fill="white" />
                                </svg>
                            </div>
                        </div>
                        <?php
                        if (ishop_theme_util::get_theme_option('otp_debuging_activity') == 1) {
                        ?>
                            <p class="authentication-main-phone-form--demo-notif">شمـا در حالت پیش نمایش <?= (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ") ?> قرار داریـد و بـرای ورود بــه پنـل پـس از زدن شماره موبایل با کد تایید <span>12345</span> وارد پنل کاربری شوید</p>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="authentication-main-phone-form-submit">
                        <button class="authentication-main-phone-form-submit--send" id="authentication__send-otp">
                            <span>ادامه</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <?php if (ishop_theme_util::get_theme_option('google_login_activation') == 1) { ?>
                        <div class="authentication-main-phone-form-divider">
                            <span>یا</span>
                        </div>
                        <div class="authentication-main-phone-form-social">
                            <button type="button" class="authentication-main-phone-form-social--google" id="authentication__google-login">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.8055 10.0415H21V10H12V14H17.6515C16.827 16.3285 14.6115 18 12 18C8.6865 18 6 15.3135 6 12C6 8.6865 8.6865 6 12 6C13.5295 6 14.921 6.577 15.9805 7.5195L18.809 4.691C17.023 3.0265 14.634 2 12 2C6.4775 2 2 6.4775 2 12C2 17.5225 6.4775 22 12 22C17.5225 22 22 17.5225 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#FFC107"/>
                                    <path d="M3.15234 7.3455L6.43784 9.755C7.32684 7.554 9.47984 6 11.9993 6C13.5288 6 14.9203 6.577 15.9798 7.5195L18.8083 4.691C17.0223 3.0265 14.6333 2 11.9993 2C8.15834 2 4.82734 4.1685 3.15234 7.3455Z" fill="#FF3D00"/>
                                    <path d="M12.0002 22C14.5832 22 16.9302 21.0115 18.7047 19.404L15.6097 16.785C14.5719 17.5742 13.3039 18.001 12.0002 18C9.39916 18 7.19066 16.3415 6.35866 14.027L3.09766 16.5395C4.75266 19.778 8.11366 22 12.0002 22Z" fill="#4CAF50"/>
                                    <path d="M21.8055 10.0415H21V10H12V14H17.6515C17.2571 15.1082 16.5467 16.0766 15.608 16.7855L15.6095 16.7845L18.7045 19.4035C18.4855 19.6025 22 17 22 12C22 11.3295 21.931 10.675 21.8055 10.0415Z" fill="#1976D2"/>
                                </svg>
                                <span>ورود با گوگل</span>
                            </button>
                        </div>
                    <?php } ?>
                </div>

                <div class="authentication-main-card authentication-main-otp" style="display: none;">
                    <div class="authentication-main-head">
                        <div class="authentication-main-head-title">
                            <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                            <span>کد تایید را وارد نمایید</span>
                        </div>
                        <div class="authentication-main-head-navigation" id="authentication-navigation-otp">
                            <button type="button">
                                <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.2227 4.38867L14.5222 8.68825L10.2227 12.9878" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M4.40234 8.6875L14.4006 8.6875" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="authentication-main-otp-form">
                        <div class="authentication-main-form-group--otp">
                            <div class="authentication-main-form-group--otp-head">
                                <p>کد تایید به <span>09121234567</span> ارسال شد</p>
                                <div class="authentication-main-form-group--otp-head--timer">تا‌ ارسال‌ مجدد‌ <span>02:00</span></div>
                                <button class="authentication-main-form-group--otp-head--resend" style="display: none;">
                                    <span>ارسال مجدد</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M10.9501 4.09755C10.3338 3.91339 9.6538 3.79297 8.90297 3.79297C5.51005 3.79297 2.76172 6.5413 2.76172 9.93422C2.76172 13.3342 5.51005 16.0826 8.90297 16.0826C12.2959 16.0826 15.0442 13.3342 15.0442 9.9413C15.0442 8.68047 14.6617 7.50464 14.0101 6.52714" stroke="#F04055" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M11.8283 4.26768L9.78125 1.91602" stroke="#F04055" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M11.8285 4.26758L9.44141 6.01008" stroke="#F04055" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="authentication-main-form-group--otp-input">
                                <input type="text" name="authentication__otp-1" id="authentication__otp-1" class="authentication__otp" maxlength="1" placeholder="" inputmode="numeric">
                                <input type="text" name="authentication__otp-2" id="authentication__otp-2" class="authentication__otp" maxlength="1" placeholder="" inputmode="numeric">
                                <input type="text" name="authentication__otp-3" id="authentication__otp-3" class="authentication__otp" maxlength="1" placeholder="" inputmode="numeric">
                                <input type="text" name="authentication__otp-4" id="authentication__otp-4" class="authentication__otp" maxlength="1" placeholder="" inputmode="numeric">
                                <input type="text" name="authentication__otp-5" id="authentication__otp-5" class="authentication__otp" maxlength="1" placeholder="" inputmode="numeric">
                            </div>
                        </div>
                        <?php
                        if (ishop_theme_util::get_theme_option('otp_debuging_activity') == 1) {
                        ?>
                            <p class="authentication-main-phone-form--demo-notif" style="margin-top: 20px;">شمـا در حالت پیش نمایش <?= (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ") ?> قرار داریـد و بـرای ورود بــه پنـل پـس از زدن شماره موبایل با کد تایید <span>12345</span> وارد پنل کاربری شوید</p>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="authentication-main-otp-form-submit">
                        <?php if (ishop_theme_util::get_theme_option('login_password_activation') == 1) { ?>
                            <button class="authentication-main-otp-form-submit--change-method">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                    <path d="M9 22.9492H15C20 22.9492 22 20.9492 22 15.9492V9.94922C22 4.94922 20 2.94922 15 2.94922H9C4 2.94922 2 4.94922 2 9.94922V15.9492C2 20.9492 4 22.9492 9 22.9492Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.2812 14.5598C15.1512 15.6898 13.5312 16.0398 12.1012 15.5898L9.51117 18.1698C9.33117 18.3598 8.96117 18.4798 8.69117 18.4398L7.49117 18.2798C7.09117 18.2298 6.73117 17.8498 6.67117 17.4598L6.51117 16.2598C6.47117 15.9998 6.60117 15.6298 6.78117 15.4398L9.36117 12.8598C8.92117 11.4298 9.26117 9.80984 10.3912 8.67984C12.0112 7.05984 14.6512 7.05984 16.2812 8.67984C17.9012 10.2898 17.9012 12.9298 16.2812 14.5598Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10.4516 17.2291L9.60156 16.3691" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.3929 11.6484H13.4019" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>ورود با پسورد</span>
                            </button>
                        <?php } ?>
                        <button class="authentication-main-otp-form-submit--send" id="authentication__verify-otp">
                            <span>ادامه</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>

                <?php
                $register_require_complete_activity = ishop_theme_util::get_theme_option('register_require_complete_activity');
                if ($register_require_complete_activity == 1) {
                    // Get configuration
                    $show_fullname = ishop_theme_util::get_theme_option('register_default_fullname_activity');
                    $show_email = ishop_theme_util::get_theme_option('register_default_email_activity');
                    $show_password = ishop_theme_util::get_theme_option('register_default_password_activity');
                    $custom_fields = ishop_theme_util::get_theme_option('register_custom_fields');

                    // Check if should auto-show (from Google login or URL parameter)
                    $auto_show = isset($_GET['show_complete_form']) ? 'style="display: block;"' : 'style="display: none;"';
                ?>
                    <div class="authentication-main-card authentication-main-details" <?php echo $auto_show; ?>>
                        <div class="authentication-main-head authentication-main-head--details">
                            <div class="authentication-main-head-title">
                                <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                                <span>تکمیل ثبت‌ نام</span>
                            </div>
                        </div>
                        <div class="authentication-main-details-form">

                            <?php if ($show_fullname == 1): ?>
                            <div class="authentication-main-form-group">
                                <label for="authentication-register-fullname">
                                    <span>نام‌ و‌ نام‌خانوادگی خود‌ را‌ وارد کنید</span>
                                </label>
                                <div class="authentication-main-form-group-input">
                                    <input type="text" name="authentication-register-fullname" id="authentication-register-fullname" required>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                                        <path d="M8.0013 7.60612C9.84225 7.60612 11.3346 6.11374 11.3346 4.27279C11.3346 2.43184 9.84225 0.939453 8.0013 0.939453C6.16035 0.939453 4.66797 2.43184 4.66797 4.27279C4.66797 6.11374 6.16035 7.60612 8.0013 7.60612Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13.7268 15.2135C13.7268 12.6335 11.1601 10.5469 8.0001 10.5469C4.8401 10.5469 2.27344 12.6335 2.27344 15.2135" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($show_email == 1): ?>
                            <div class="authentication-main-form-group">
                                <label for="authentication-register-email">
                                    <span>ایمیل خود‌ را‌ وارد کنید</span>
                                </label>
                                <div class="authentication-main-form-group-input">
                                    <input type="email" name="authentication-register-email" id="authentication-register-email" required>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M12.543 14.5671H5.45964C3.33464 14.5671 1.91797 13.5046 1.91797 11.0254V6.06706C1.91797 3.58789 3.33464 2.52539 5.45964 2.52539H12.543C14.668 2.52539 16.0846 3.58789 16.0846 6.06706V11.0254C16.0846 13.5046 14.668 14.5671 12.543 14.5671Z" stroke="#D6DDEC" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.5404 6.42188L10.3233 8.19271C9.59369 8.77354 8.39661 8.77354 7.66703 8.19271L5.45703 6.42188" stroke="#D6DDEC" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($show_password == 1): ?>
                            <div class="authentication-main-form-group">
                                <label for="authentication-register-password">
                                    <span>پسورد مورد نظرتان‌ را‌ وارد کنید</span>
                                </label>
                                <div class="authentication-main-form-group-input authentication-password-toggle">
                                    <input type="password" name="authentication-register-password" id="authentication-register-password" required>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M11.6303 9.04755C11.6303 10.4501 10.4969 11.5834 9.09443 11.5834C7.69193 11.5834 6.55859 10.4501 6.55859 9.04755C6.55859 7.64505 7.69193 6.51172 9.09443 6.51172C10.4969 6.51172 11.6303 7.64505 11.6303 9.04755Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9.10682 14.9046C11.6072 14.9046 13.9377 13.4312 15.5597 10.8812C16.1972 9.88247 16.1972 8.20372 15.5597 7.20497C13.9377 4.65497 11.6072 3.18164 9.10682 3.18164C6.60641 3.18164 4.27599 4.65497 2.65391 7.20497C2.01641 8.20372 2.01641 9.88247 2.65391 10.8812C4.27599 13.4312 6.60641 14.9046 9.10682 14.9046Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                            <div class="authentication-main-form-group--password-system">
                                <div class="authentication-password-system_actions">
                                    <div class="authentication-password-system_actions-top">
                                        <div class="authentication-password-system_actions-top-title">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="27" height="28" viewBox="0 0 27 28" fill="none">
                                                <path d="M14.9063 14.1074C15.6829 14.1074 16.3125 13.4778 16.3125 12.7012C16.3125 11.9245 15.6829 11.2949 14.9063 11.2949C14.1296 11.2949 13.5 11.9245 13.5 12.7012C13.5 13.4778 14.1296 14.1074 14.9063 14.1074Z" fill="#021959" />
                                                <path d="M18.2138 2.85742H8.78625C4.69125 2.85742 2.25 5.29867 2.25 9.39367V18.8099C2.25 22.9162 4.69125 25.3574 8.78625 25.3574H18.2025C22.2975 25.3574 24.7388 22.9162 24.7388 18.8212V9.39367C24.75 5.29867 22.3088 2.85742 18.2138 2.85742ZM17.8763 15.7612C16.7175 16.9087 15.0638 17.2687 13.6012 16.8074L12.4087 17.9887C12.3075 18.0899 12.1275 18.0899 12.015 17.9887L10.9237 16.8974C10.7662 16.7399 10.4963 16.7399 10.3275 16.8974C10.1588 17.0549 10.17 17.3249 10.3275 17.4937L11.4187 18.5849C11.5312 18.6974 11.5312 18.8774 11.4187 18.9787L10.9575 19.4399C10.7662 19.6424 10.395 19.7662 10.125 19.7324L8.89875 19.5637C8.49375 19.5074 8.1225 19.1249 8.055 18.7199L7.88625 17.4937C7.84125 17.2237 7.97625 16.8524 8.15625 16.6612L10.8 14.0174C10.35 12.5549 10.6987 10.9012 11.8575 9.74242C13.5112 8.08867 16.2113 8.08867 17.8763 9.74242C19.5413 11.3962 19.5413 14.0962 17.8763 15.7612Z" fill="#021959" />
                                            </svg>
                                            <span>امنـــــیت<br>پســـورد</span>
                                        </div>
                                        <div class="authentication-password-system_actions-top-label">
                                            <span>آسان</span>
                                        </div>
                                    </div>
                                    <div class="authentication-password-system_actions-bars">
                                        <div class="authentication-password-system_actions-bar">
                                            <span class="authentication-password-system_actions-thumb"></span>
                                        </div>
                                    </div>
                                    <button class="authentication-password-system_actions-generate">
                                        ساخت‌ پسورد ‌قوی
                                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="14" viewBox="0 0 19 14" fill="none">
                                            <path d="M14.6719 2.42188V12.1719" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M10.9219 2.42188V12.1719" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M7.17188 2.42188V12.1719" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M3.42188 2.42188V12.1719" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="authentication-password-system_actions-rules">
                                    <div class="authentication-password-system_actions-rules--item">
                                        <span>شامل‌حروف‌کوچک</span>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="authentication-password-system_actions-rules--item">
                                        <span>شامل‌حروف‌بزرگ</span>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="authentication-password-system_actions-rules--item">
                                        <span>حداقل‌ده‌کاراکتر</span>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="authentication-password-system_actions-rules--item">
                                        <span>شامل‌عدد</span>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="authentication-password-system_actions-rules--item">
                                        <span>شامل‌کاراکتر‌خاص</span>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                                <path d="M8.52344 13.2455L13.4759 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.4759 13.2455L8.52344 8.29297" stroke="#C5CAD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php
                            // Debug: Show what we're getting from Redux
                            // echo '<pre style="background: #f5f5f5; padding: 10px; direction: ltr; text-align: left;">Custom Fields Data: ';
                            // print_r($custom_fields);
                            // echo '</pre>';

                            // Transform Redux repeater data from grouped format to row format
                            if (!empty($custom_fields) && is_array($custom_fields) && isset($custom_fields['redux_repeater_data'])) {
                                $repeater_data = $custom_fields['redux_repeater_data'];
                                $transformed_fields = array();
                                $item_count = count($repeater_data);

                                for ($i = 0; $i < $item_count; $i++) {
                                    $row = array();
                                    foreach ($custom_fields as $key => $values) {
                                        if ($key !== 'redux_repeater_data' && is_array($values) && isset($values[$i])) {
                                            $row[$key] = $values[$i];
                                        }
                                    }
                                    if (!empty($row)) {
                                        $transformed_fields[] = $row;
                                    }
                                }
                                $custom_fields = $transformed_fields;
                            }

                            // Render custom fields
                            if (!empty($custom_fields) && is_array($custom_fields)) {
                                foreach ($custom_fields as $field) {
                                    $field_id = isset($field['field_id']) ? sanitize_key($field['field_id']) : '';
                                    $field_label = isset($field['field_label']) ? esc_html($field['field_label']) : '';
                                    $field_type = isset($field['field_type']) ? $field['field_type'] : 'text';
                                    $field_placeholder = isset($field['field_placeholder']) ? esc_attr($field['field_placeholder']) : '';
                                    $field_required = isset($field['field_required']) ? $field['field_required'] : 0;
                                    $field_icon = isset($field['field_icon_svg']) ? $field['field_icon_svg'] : '';
                                    $select_options = isset($field['select_options']) ? $field['select_options'] : '';

                                    if (empty($field_id)) continue;

                                    $required_attr = $field_required == 1 ? 'required' : '';
                                    $input_id = 'authentication-custom-' . $field_id;
                                    $input_name = 'custom_field_' . $field_id;
                            ?>
                                    <div class="authentication-main-form-group">
                                        <label for="<?php echo $input_id; ?>">
                                            <span><?php echo $field_label; ?><?php if ($field_required == 1) echo ' *'; ?></span>
                                        </label>
                                        <div class="authentication-main-form-group-input">
                                            <?php if ($field_type === 'textarea'): ?>
                                                <textarea
                                                    name="<?php echo $input_name; ?>"
                                                    id="<?php echo $input_id; ?>"
                                                    placeholder="<?php echo $field_placeholder; ?>"
                                                    <?php echo $required_attr; ?>
                                                ></textarea>
                                            <?php elseif ($field_type === 'select'): ?>
                                                <select
                                                    name="<?php echo $input_name; ?>"
                                                    id="<?php echo $input_id; ?>"
                                                    <?php echo $required_attr; ?>
                                                >
                                                    <option value="">انتخاب کنید</option>
                                                    <?php
                                                    if (!empty($select_options)) {
                                                        $options = explode("\n", $select_options);
                                                        foreach ($options as $option) {
                                                            $option = trim($option);
                                                            if (empty($option)) continue;

                                                            $parts = explode('|', $option, 2);
                                                            $value = trim($parts[0]);
                                                            $label = isset($parts[1]) ? trim($parts[1]) : $value;

                                                            echo '<option value="' . esc_attr($value) . '">' . esc_html($label) . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            <?php else: ?>
                                                <input
                                                    type="<?php echo esc_attr($field_type); ?>"
                                                    name="<?php echo $input_name; ?>"
                                                    id="<?php echo $input_id; ?>"
                                                    placeholder="<?php echo $field_placeholder; ?>"
                                                    <?php echo $required_attr; ?>
                                                >
                                            <?php endif; ?>

                                            <?php if (!empty($field_icon)): ?>
                                                <?php echo $field_icon; // SVG icon ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>

                        </div>
                        <div class="authentication-main-details-form-submit">
                            <a href="<?= site_url . 'my-account/' ?>" class="authentication-main-details-form-submit--moveon" data-ishop-fallback-url="<?= esc_url(site_url . 'my-account/') ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                    <path d="M5.07395 12.016H7.64895V18.016C7.64895 19.416 8.40728 19.6993 9.33228 18.6493L15.6406 11.4826C16.4156 10.6076 16.0906 9.88263 14.9156 9.88263H12.3406V3.88263C12.3406 2.48263 11.5823 2.1993 10.6573 3.2493L4.34895 10.416C3.58228 11.2993 3.90728 12.016 5.07395 12.016Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>رد کن ، بعدا وارد میکنم</span>
                            </a>
                            <button class="authentication-main-details-form-submit--send" id="authentication__verify-information">
                                <span>ثبت</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                    <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php
                }
                ?>

                <?php if (ishop_theme_util::get_theme_option('login_password_activation') == 1) { ?>
                    <div class="authentication-main-card authentication-main-login" style="display: none;">
                        <div class="authentication-main-head authentication-main-head--details">
                            <div class="authentication-main-head-title">
                                <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                                <span>رمز عبور را وارد نمایید</span>
                            </div>
                            <div class="authentication-main-head-navigation" id="authentication-navigation-login">
                                <button type="button">
                                    <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.2227 4.38867L14.5222 8.68825L10.2227 12.9878" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M4.40234 8.6875L14.4006 8.6875" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="authentication-main-login-form">
                            <div class="authentication-main-form-group">
                                <label for="">پسورد<span> خود را وارد نمایید</span></label>
                                <div class="authentication-main-form-group-input authentication-password-toggle">
                                    <input type="password" name="authentication-password" id="authentication-password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M11.6303 9.04755C11.6303 10.4501 10.4969 11.5834 9.09443 11.5834C7.69193 11.5834 6.55859 10.4501 6.55859 9.04755C6.55859 7.64505 7.69193 6.51172 9.09443 6.51172C10.4969 6.51172 11.6303 7.64505 11.6303 9.04755Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9.10682 14.9046C11.6072 14.9046 13.9377 13.4312 15.5597 10.8812C16.1972 9.88247 16.1972 8.20372 15.5597 7.20497C13.9377 4.65497 11.6072 3.18164 9.10682 3.18164C6.60641 3.18164 4.27599 4.65497 2.65391 7.20497C2.01641 8.20372 2.01641 9.88247 2.65391 10.8812C4.27599 13.4312 6.60641 14.9046 9.10682 14.9046Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <button class="authentication-main-form-group--reset-password--button">
                                    <span>فراموشی رمز عبور</span>
                                    <svg width="9" height="10" viewBox="0 0 9 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.60986 7.64139L3.25542 5.28694C2.97736 5.00889 2.97736 4.55389 3.25542 4.27583L5.60986 1.92139" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="authentication-main-login-form-submit">
                            <button class="authentication-main-login-form-submit--change-method">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 22.9482H15C20 22.9482 22 20.9482 22 15.9482V9.94824C22 4.94824 20 2.94824 15 2.94824H9C4 2.94824 2 4.94824 2 9.94824V15.9482C2 20.9482 4 22.9482 9 22.9482Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.2792 14.5584C15.1492 15.6884 13.5292 16.0384 12.0992 15.5884L9.50922 18.1684C9.32922 18.3584 8.95922 18.4784 8.68922 18.4384L7.48922 18.2784C7.08922 18.2284 6.72922 17.8484 6.66922 17.4584L6.50922 16.2584C6.46922 15.9984 6.59922 15.6284 6.77922 15.4384L9.35922 12.8584C8.91922 11.4284 9.25922 9.80838 10.3892 8.67838C12.0092 7.05838 14.6492 7.05838 16.2792 8.67838C17.8992 10.2884 17.8992 12.9284 16.2792 14.5584Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10.4496 17.2282L9.59961 16.3682" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.3949 11.6484H13.4039" stroke="#021959" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>ورود با رمز یکبارمصرف</span>
                            </button>
                            <button class="authentication-main-login-form-submit--send" id="authentication__login">
                                <span>ورود</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                    <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php } ?>

                <?php if (ishop_theme_util::get_theme_option('login_password_activation') == 1) { ?>
                    <div class="authentication-main-card authentication-main-forget-password" style="display: none;">
                        <div class="authentication-main-head authentication-main-head--details">
                            <div class="authentication-main-head-title">
                                <img src="<?= ($login_icon_image) ? $login_icon_image['url'] : theme_assets . '/img/auth-logo.svg' ?>" alt="ورود و عضویت">
                                <span>تغییر رمز عبور</span>
                            </div>
                            <div class="authentication-main-head-navigation" id="authentication-navigation-forget-password">
                                <button type="button">
                                    <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.2227 4.38867L14.5222 8.68825L10.2227 12.9878" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M4.40234 8.6875L14.4006 8.6875" stroke="#F14559" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="authentication-main-forget-password-form">
                            <div class="authentication-main-form-group">
                                <label for=""><span>برای تغییر رمز عبور </span>شماره موبایل یا ایمیل <span>را وارد کنید</span></label>
                                <div class="authentication-main-form-group-input">
                                    <input type="text" name="authentication-email-phone" id="authentication-email-phone">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M11.6303 9.04755C11.6303 10.4501 10.4969 11.5834 9.09443 11.5834C7.69193 11.5834 6.55859 10.4501 6.55859 9.04755C6.55859 7.64505 7.69193 6.51172 9.09443 6.51172C10.4969 6.51172 11.6303 7.64505 11.6303 9.04755Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9.10682 14.9046C11.6072 14.9046 13.9377 13.4312 15.5597 10.8812C16.1972 9.88247 16.1972 8.20372 15.5597 7.20497C13.9377 4.65497 11.6072 3.18164 9.10682 3.18164C6.60641 3.18164 4.27599 4.65497 2.65391 7.20497C2.01641 8.20372 2.01641 9.88247 2.65391 10.8812C4.27599 13.4312 6.60641 14.9046 9.10682 14.9046Z" stroke="#D6DDEC" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="authentication-main-forget-password-form-submit">
                            <button class="authentication-main-forget-password-form-submit--send" id="authentication__forget">
                                <span>ارسال لینک</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                    <path d="M9.3608 12.6214L5.37635 8.63696C4.9058 8.16641 4.9058 7.39641 5.37635 6.92585L9.3608 2.94141" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php } ?>
                <?php
                $login_redirect = isset($_GET['authredirect'])
                    ? ishop_validate_auth_redirect($_GET['authredirect'], '')
                    : '';
                ?>
                <input type="hidden" name="login-redirect" id="login-redirect" value="<?php echo esc_attr($login_redirect); ?>">
            </div>
        </div>
        <div class="authentication-footer">
            <p>ورود و عضویت شما به معنای پذیرش شرایط و <?= (ishop_theme_util::get_theme_option('login_rules_link') != '') ? '<a href="' . ishop_theme_util::get_theme_option('login_rules_link') . '">قوانین</a>' : 'قوانین' ?> است.</p>
        </div>
        <?php
        if (ishop_theme_util::get_theme_option('login_ishop_gaurd_activation') == 1) {
        ?>
            <div class="authentication-ishopgaurd">
                <img src="<?= theme_assets ?>/img/ishopguard.png">
            </div>
        <?php
        }
        ?>
    </div>
<?php
} else {
    do_action('woocommerce_before_customer_login_form'); ?>

    <div class="woocommerce-authentication-wrapper">

        <div class="woocommerce-authentication-wrapper--card">

            <h2><?php esc_html_e('Login', 'woocommerce'); ?></h2>

            <form class="woocommerce-form woocommerce-form-login login" method="post" novalidate>

                <?php do_action('woocommerce_login_form_start'); ?>

                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                    <label for="username"><?php esc_html_e('Username or email address', 'woocommerce'); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e('Required', 'woocommerce'); ?></span></label>
                    <input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine 
                                                                                                                                                                                                                                                                                                ?>
                </p>
                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                    <label for="password"><?php esc_html_e('Password', 'woocommerce'); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e('Required', 'woocommerce'); ?></span></label>
                    <input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
                </p>

                <?php do_action('woocommerce_login_form'); ?>

                <p class="form-row form-row-remember">
                    <span>
                        <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
                        <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme" for="rememberme">
                            <span><?php esc_html_e('Remember me', 'woocommerce'); ?></span>
                        </label>
                    </span>
                    <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
                    <button type="submit" class="woocommerce-button button woocommerce-form-login__submit<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="login" value="<?php esc_attr_e('Log in', 'woocommerce'); ?>"><?php esc_html_e('Log in', 'woocommerce'); ?></button>
                </p>
                <p class="woocommerce-LostPassword lost_password">
                    <a href="<?php echo esc_url(wp_lostpassword_url()); ?>"><?php esc_html_e('Lost your password?', 'woocommerce'); ?></a>
                </p>

                <?php do_action('woocommerce_login_form_end'); ?>

            </form>
        </div>

        <?php if ('yes' === get_option('woocommerce_enable_myaccount_registration')) : ?>

            <div class="woocommerce-authentication-wrapper--card">

                <h2><?php esc_html_e('Register', 'woocommerce'); ?></h2>

                <form method="post" class="woocommerce-form woocommerce-form-register register" <?php do_action('woocommerce_register_form_tag'); ?>>

                    <?php do_action('woocommerce_register_form_start'); ?>

                    <?php if ('no' === get_option('woocommerce_registration_generate_username')) : ?>

                        <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="reg_username"><?php esc_html_e('Username', 'woocommerce'); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e('Required', 'woocommerce'); ?></span></label>
                            <input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine 
                                                                                                                                                                                                                                                                                                            ?>
                        </p>

                    <?php endif; ?>

                    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                        <label for="reg_email"><?php esc_html_e('Email address', 'woocommerce'); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e('Required', 'woocommerce'); ?></span></label>
                        <input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo (! empty($_POST['email'])) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine 
                                                                                                                                                                                                                                                                                            ?>
                    </p>

                    <?php if ('no' === get_option('woocommerce_registration_generate_password')) : ?>

                        <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="reg_password"><?php esc_html_e('Password', 'woocommerce'); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e('Required', 'woocommerce'); ?></span></label>
                            <input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
                        </p>

                    <?php else : ?>

                        <p class="woocommerce-auth-register-note"><?php esc_html_e('لینک تنظیم رمز عبور برای ایمیل شما ارسال خواهد شد.', 'woocommerce'); ?></p>

                    <?php endif; ?>

                    <?php do_action('woocommerce_register_form'); ?>

                    <p class="woocommerce-form-row form-row">
                        <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
                        <button type="submit" class="woocommerce-form-register__submit woocommerce-Button woocommerce-button button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?> woocommerce-form-register__submit" name="register" value="<?php esc_attr_e('Register', 'woocommerce'); ?>"><?php esc_html_e('Register', 'woocommerce'); ?></button>
                    </p>

                    <?php do_action('woocommerce_register_form_end'); ?>

                </form>

            </div>

        <?php endif; ?>

    </div>

<?php do_action('woocommerce_after_customer_login_form');
}
