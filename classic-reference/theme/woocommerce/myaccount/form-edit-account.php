<?php

/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.5.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_edit_account_form');

$user_id = $user->ID;
$customer = new WC_Customer($user_id);
$personal_fields = ishop_get_enabled_myaccount_fields('personal');
$legal_fields    = ishop_get_enabled_myaccount_fields('legal');
$job_options     = array(
    'کارمند بخش دولتی',
    'کارمند بخش خصوصی',
    'مدیر / مدیر ارشد',
    'صاحب کسب‌وکار / کارآفرین',
    'شغل آزاد / خویش‌فرما',
    'کارگر / نیروی خدماتی',
    'متخصص فنی / تکنسین',
    'پزشک / کادر درمان',
    'مهندس',
    'معلم / مدرس / عضو هیئت علمی',
    'وکیل / مشاور حقوقی',
    'حسابدار / فعال امور مالی',
    'فعال حوزه فناوری اطلاعات',
    'فروشنده / بازاریاب',
    'هنرمند / فعال فرهنگی و رسانه‌ای',
    'ورزشکار / مربی ورزشی',
    'راننده / فعال حمل‌ونقل',
    'کشاورز / دامدار',
    'نظامی / انتظامی',
    'روحانی',
    'پژوهشگر',
    'دانش‌آموز',
    'دانشجو',
    'خانه‌دار',
    'بازنشسته',
    'جویای کار',
    'سایر',
);
?>



<?php if (get_user_meta($user_id, 'newly_registered', true) && get_user_meta($user_id, 'newly_registered', true) == 1) { ?>
    <div class="panel-alert panel-alert--error">لطفا ابتدا رمز عبور حساب خود را تعیین کنید</div>
<?php } ?>

<div class="panel-account">
    <div class="panel-card">
        <div class="panel-card__header">
            <i class="icon-user"></i>
            <span class="panel-card__title">اطلاعات شخصی کاربر</span>
        </div>

        <form class="woocommerce-EditAccountForm edit-account" action="" method="post" <?php do_action('woocommerce_edit_account_form_tag'); ?>>
            <?php do_action('woocommerce_edit_account_form_start'); ?>
            <input type="hidden" name="account_display_name" id="account_display_name" value=" " />

            <div class="panel-form">
                <div class="panel-form__row">
                    <div class="panel-form__group">
                        <label class="panel-form__label" for="account_first_name">نام</label>
                        <input type="text" placeholder="نام" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?= esc_attr($user->first_name); ?>">
                    </div>
                    <div class="panel-form__group">
                        <label class="panel-form__label" for="account_last_name">نام خانوادگی</label>
                        <input type="text" placeholder="نام خانوادگی" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?= esc_attr($user->last_name); ?>">
                    </div>
                </div>
                <div class="panel-form__row">
                    <div class="panel-form__group">
                        <label class="panel-form__label" for="account_cell_phone">تلفن همراه</label>
                        <input id="account_cell_phone" type="text" placeholder="تلفن همراه" disabled value="<?php echo esc_attr(get_user_meta($user_id, 'cell_phone', true)); ?>">
                    </div>
                    <div class="panel-form__group">
                        <label class="panel-form__label" for="account_email">ایمیل</label>
                        <input type="email" placeholder="ایمیل" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr($user->user_email); ?>">
                    </div>
                </div>

                <?php foreach (array_chunk($personal_fields, 2, true) as $field_row) : ?>
                    <div class="panel-form__row">
                        <?php foreach ($field_row as $field_key => $field) : ?>
                            <?php $field_value = (string) get_user_meta($user_id, $field['meta_key'], true); ?>
                            <div class="panel-form__group">
                                <label class="panel-form__label" for="<?php echo esc_attr($field['input_name']); ?>">
                                    <?php echo esc_html($field['label']); ?>
                                </label>
                                <?php if ('select' === $field['input_type']) : ?>
                                    <select name="<?php echo esc_attr($field['input_name']); ?>" id="<?php echo esc_attr($field['input_name']); ?>">
                                        <option value=""><?php echo esc_html($field['placeholder']); ?></option>
                                        <?php if ('' !== $field_value && !in_array($field_value, $job_options, true)) : ?>
                                            <option value="<?php echo esc_attr($field_value); ?>" selected><?php echo esc_html($field_value); ?></option>
                                        <?php endif; ?>
                                        <?php foreach ($job_options as $job_option) : ?>
                                            <option value="<?php echo esc_attr($job_option); ?>" <?php selected($field_value, $job_option); ?>><?php echo esc_html($job_option); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else : ?>
                                    <input
                                        type="<?php echo esc_attr($field['input_type']); ?>"
                                        placeholder="<?php echo esc_attr($field['placeholder']); ?>"
                                        name="<?php echo esc_attr($field['input_name']); ?>"
                                        id="<?php echo esc_attr($field['input_name']); ?>"
                                        value="<?php echo esc_attr($field_value); ?>"
                                    >
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <?php do_action('woocommerce_edit_account_form'); ?>
                <?php wp_nonce_field('save_account_details', 'save-account-details-nonce'); ?>

                <button type="submit" class="panel-btn panel-btn--primary" name="save_account_details">ذخیره</button>
                <input type="hidden" name="action" value="save_account_details" />
            </div>
        </form>
    </div>

    <?php include_once get_template_directory() . '/woocommerce/myaccount/form-bank-info.php' ?>


    <!-- change-password-->
    <div class="panel-card panel-account__password">
        <div class="panel-card__header">
            <i class="icon-user"></i>
            <span class="panel-card__title">ویرایش رمزعبور</span>
            <span class="panel-card__subtitle">رمز عبور باید شامل 6 حروف یا عدد باشد</span>
        </div>
        <div class="panel-form">
            <div class="panel-form__row panel-form__row--triple">
                <div class="panel-form__group">
                    <label class="panel-form__label" for="new_password">رمز عبور جدید</label>
                    <div class="panel-form__password">
                        <input id="new_password" type="password">
                        <button type="button" class="panel-form__password-toggle" aria-label="نمایش رمز عبور" aria-pressed="false">
                            <i class="icon-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="panel-form__group">
                    <label class="panel-form__label" for="confirm_password">تکرار رمز عبور جدید</label>
                    <div class="panel-form__password">
                        <input id="confirm_password" type="password">
                        <button type="button" class="panel-form__password-toggle" aria-label="نمایش تکرار رمز عبور" aria-pressed="false">
                            <i class="icon-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="panel-form__group panel-form__group--submit">
                    <button class="panel-btn panel-btn--primary" type="button" id="pass_change_submit">ذخیره</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($legal_fields)) : ?>
        <div class="panel-card panel-account__legal">
            <button type="button" class="panel-card__header panel-account__legal-head" aria-expanded="false" aria-controls="ishop-legal-account-fields">
                <i class="icon-user"></i>
                <span class="panel-card__title">اطلاعات حقوقی کاربر</span>
                <span class="panel-card__subtitle">در صورت نیاز، اطلاعات اختیاری خرید سازمانی را تکمیل کنید</span>
                <span class="panel-card__actions">
                    <i class="icon-ar-b1"></i>
                </span>
            </button>
            <div class="panel-account__legal-content" id="ishop-legal-account-fields" aria-hidden="true">
                <form method="post" action="">
                    <div class="panel-form">
                        <?php foreach (array_chunk($legal_fields, 2, true) as $field_row) : ?>
                            <div class="panel-form__row">
                                <?php foreach ($field_row as $field_key => $field) : ?>
                                    <div class="panel-form__group">
                                        <label class="panel-form__label" for="ishop-legal-<?php echo esc_attr($field_key); ?>">
                                            <?php echo esc_html($field['label']); ?>
                                        </label>
                                        <input
                                            id="ishop-legal-<?php echo esc_attr($field_key); ?>"
                                            name="<?php echo esc_attr($field['input_name']); ?>"
                                            type="<?php echo esc_attr($field['input_type']); ?>"
                                            placeholder="<?php echo esc_attr($field['placeholder']); ?>"
                                            value="<?php echo esc_attr(get_user_meta($user_id, $field['meta_key'], true)); ?>"
                                        >
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>

                        <?php wp_nonce_field('ishop_save_legal_info', 'ishop_legal_info_nonce'); ?>
                        <button type="submit" name="ishop_legal_info_submit" class="panel-btn panel-btn--primary">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>


<?php do_action('woocommerce_after_edit_account_form'); ?>
