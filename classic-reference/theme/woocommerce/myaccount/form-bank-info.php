<?php
defined('ABSPATH') || exit;

$user_id       = get_current_user_id();
$refund_fields = ishop_get_enabled_myaccount_fields('refund');

if (empty($refund_fields)) {
    return;
}
?>

<div class="panel-card panel-account__bank">
    <div class="panel-card__header">
        <i class="icon-bookmark"></i>
        <span class="panel-card__title">بازگرداندن وجه</span>
        <span class="panel-card__subtitle">فیلدهای زیر را پر کنید؛ در صورت بازگرداندن وجه به این اطلاعات نیاز است</span>
    </div>
    <form method="post" action="">
        <div class="panel-form">
            <?php foreach (array_chunk($refund_fields, 2, true) as $field_row) : ?>
                <div class="panel-form__row">
                    <?php foreach ($field_row as $field_key => $field) : ?>
                        <div class="panel-form__group">
                            <label class="panel-form__label" for="ishop-refund-<?php echo esc_attr($field_key); ?>">
                                <?php echo esc_html($field['label']); ?>
                            </label>
                            <input
                                id="ishop-refund-<?php echo esc_attr($field_key); ?>"
                                name="<?php echo esc_attr($field['input_name']); ?>"
                                type="text"
                                placeholder="<?php echo esc_attr($field['placeholder']); ?>"
                                value="<?php echo esc_attr(get_user_meta($user_id, $field['meta_key'], true)); ?>"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <?php wp_nonce_field('ishop_save_refund_info', 'ishop_refund_info_nonce'); ?>
            <button type="submit" name="ishop_refund_info_submit" class="panel-btn panel-btn--primary">ذخیره</button>
        </div>
    </form>
</div>
