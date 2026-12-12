<?php

/**
 * My Account → باشگاه مشتریان (Customer Club).
 *
 * Shows the user's coin balance, redeemable rewards, the coupons they have
 * already collected, and the coin transaction history. Redeeming a reward calls
 * the `ishop_club_redeem` AJAX handler (inc/ajax.php), which creates a
 * WooCommerce coupon and records a `spend` ledger row.
 *
 * Interactions live in assets/js/theme.js (nonce localized as
 * ishopPanel.nonces.clubRedeem); styles live in theme.css (`.panel-club__*`).
 */

defined('ABSPATH') || exit;

if (!function_exists('ishop_club_is_active') || !ishop_club_is_active()) {
    return;
}

$user_id      = get_current_user_id();
$balance      = ishop_club_get_balance($user_id);
$rewards      = ishop_club_get_rewards(true);
$coupons      = ishop_club_get_user_coupons($user_id);
$history      = ishop_club_get_transactions($user_id, 30);

$fallback_svg = '<svg viewBox="0 0 24 24" width="42" height="42" fill="#FFCB05"><path d="M12 2l2.39 4.84 5.34.78-3.86 3.77.91 5.32L12 14.98 6.22 17l.91-5.32L3.27 7.91l5.34-.78L12 2z"/></svg>';

$status_labels = array(
    'valid'   => 'معتبر',
    'used'    => 'استفاده‌شده',
    'expired' => 'منقضی‌شده',
    'revoked' => 'لغو‌شده',
);
?>

<div class="panel-club">

    <div class="panel-club__balance">
        <div class="panel-club__balance-icon">
            <svg viewBox="0 0 24 24" width="38" height="38" fill="#FFDF4E"><circle cx="12" cy="12" r="10"/><path d="M12 6l1.6 3.24 3.57.52-2.58 2.52.61 3.56L12 14.67 8.8 16.36l.61-3.56L6.83 9.76l3.57-.52L12 6z" fill="#FCA400"/></svg>
        </div>
        <div class="panel-club__balance-meta">
            <span class="panel-club__balance-label">امتیاز شما</span>
            <span class="panel-club__balance-number" id="ishop-club-balance"><?php echo esc_html(number_format($balance)); ?></span>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-card__header">
            <i class="icon-star"></i>
            <span class="panel-card__title">جوایز قابل دریافت</span>
            <span class="panel-card__subtitle">با امتیازهای خود یکی از جوایز زیر را دریافت کنید؛ یک کد تخفیف برای شما ساخته می‌شود.</span>
        </div>

        <?php if (empty($rewards)) : ?>
            <div class="panel-empty"><i class="icon-star"></i><span>در حال حاضر جایزه‌ای تعریف نشده است.</span></div>
        <?php else : ?>
            <div class="panel-club__rewards">
                <?php foreach ($rewards as $reward) :
                    $cost       = (int) (isset($reward['reward_coin_cost']) ? $reward['reward_coin_cost'] : 0);
                    $img        = (isset($reward['reward_image']) && is_array($reward['reward_image']) && !empty($reward['reward_image']['url'])) ? $reward['reward_image']['url'] : '';
                    $title      = isset($reward['reward_title']) ? $reward['reward_title'] : '';
                    $affordable = $cost > 0 && $balance >= $cost;
                ?>
                    <div class="panel-reward-card">
                        <figure class="panel-reward-card__img">
                            <?php if ($img) : ?>
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>">
                            <?php else : ?>
                                <?php echo $fallback_svg; ?>
                            <?php endif; ?>
                        </figure>
                        <div class="panel-reward-card__body">
                            <h3 class="panel-reward-card__title"><?php echo esc_html($title); ?></h3>
                            <div class="panel-reward-card__cost"><span><?php echo esc_html(number_format($cost)); ?></span> امتیاز</div>
                            <button type="button"
                                    class="panel-btn panel-btn--primary panel-btn--block panel-club__reward-btn"
                                    data-reward="<?php echo esc_attr($reward['reward_id']); ?>"
                                    <?php disabled(!$affordable); ?>>
                                <?php echo $affordable ? 'دریافت جایزه' : 'امتیاز کافی نیست'; ?>
                            </button>
                            <div class="panel-reward-card__result" aria-live="polite"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="panel-card">
        <div class="panel-card__header">
            <i class="icon-star"></i>
            <span class="panel-card__title">کدهای تخفیف من</span>
            <span class="panel-card__subtitle">کدهای تخفیفی که با امتیاز خود دریافت کرده‌اید.</span>
        </div>

        <div class="panel-club__coupons" id="ishop-club-coupons">
            <?php if (empty($coupons)) : ?>
                <div class="panel-empty" id="ishop-club-coupons-empty"><i class="icon-star"></i><span>هنوز کد تخفیفی دریافت نکرده‌اید.</span></div>
            <?php else : ?>
                <?php foreach ($coupons as $c) :
                    $date = '';
                    if (!empty($c->created_at)) {
                        $ts   = strtotime($c->created_at);
                        $date = function_exists('jdate') ? jdate('Y/m/d', $ts) : date('Y/m/d', $ts);
                    }
                    $status = isset($status_labels[$c->status]) ? $c->status : 'valid';
                ?>
                    <div class="panel-club__coupon">
                        <button type="button" class="panel-club__coupon-code" title="برای کپی کلیک کنید" aria-label="کپی کد تخفیف <?php echo esc_attr($c->code); ?>"><?php echo esc_html($c->code); ?></button>
                        <div class="panel-club__coupon-meta">
                            <span class="panel-club__coupon-title"><?php echo esc_html($c->title); ?></span>
                            <span class="panel-club__coupon-date"><?php echo esc_html($date); ?></span>
                        </div>
                        <span class="panel-badge is-<?php echo esc_attr($status); ?>"><?php echo esc_html($status_labels[$status]); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-card__header">
            <i class="icon-squer"></i>
            <span class="panel-card__title">تاریخچه امتیازها</span>
        </div>

        <?php if (empty($history)) : ?>
            <div class="panel-empty"><i class="icon-squer"></i><span>هنوز تراکنشی ثبت نشده است.</span></div>
        <?php else : ?>
            <div class="panel-list panel-club__history">
                <?php foreach ($history as $t) :
                    $is_plus = (int) $t->amount >= 0;
                    $date    = '';
                    if (!empty($t->created_at)) {
                        $ts   = strtotime($t->created_at);
                        $date = function_exists('jdate') ? jdate('Y/m/d', $ts) : date('Y/m/d', $ts);
                    }
                ?>
                    <div class="panel-list__row">
                        <span class="panel-club__history-desc"><?php echo esc_html($t->description ? $t->description : $t->type); ?></span>
                        <span class="panel-club__history-date"><?php echo esc_html($date); ?></span>
                        <span class="panel-club__history-amount <?php echo $is_plus ? 'is-plus' : 'is-minus'; ?>">
                            <?php echo ($is_plus ? '+' : '') . esc_html(number_format((int) $t->amount)); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>
