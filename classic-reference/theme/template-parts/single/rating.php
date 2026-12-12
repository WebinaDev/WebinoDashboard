<?php

/**
 * Single post rating (stars) + copy link + share row.
 * Shared by the fallback single template and the rating Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$post_id = get_the_ID();
$current_points_count = max(0, (int) get_post_meta($post_id, 'msk_rating_count', true));
$current_points_total = max(0, (float) get_post_meta($post_id, 'msk_rating_total', true));
$average_rating = $current_points_count > 0 ? number_format_i18n($current_points_total / $current_points_count, 1) : '0';
$user_rating = function_exists('ishop_get_current_post_rating') ? ishop_get_current_post_rating($post_id) : 0;
?>
<div class="single-blog__rate-part" data-post-id="<?php echo esc_attr($post_id); ?>" data-rating-nonce="<?php echo esc_attr(wp_create_nonce('ishop_post_rating_nonce')); ?>" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
    <div class="single-blog__rate">
        <div class="single-blog__rate-title">
            <span class="msk-points-rate"><?php echo esc_html($average_rating); ?></span>
            <em>از</em>
            <b>5</b>
            آیا این مقاله را دوست داشتید؟
        </div>
        <div class="single-blog__rate-item">
            <div class="single-blog__rate-star" data-current-rating="<?php echo esc_attr($user_rating); ?>" aria-label="<?php esc_attr_e('امتیاز به مقاله', 'ishop'); ?>">
                <?php for ($point = 5; $point >= 1; $point--) { ?>
                    <button type="button" class="ratingStar<?php echo $point <= $user_rating ? ' is-selected' : ''; ?>" data-point="<?php echo esc_attr($point); ?>" aria-label="<?php echo esc_attr(sprintf(__('%d از 5', 'ishop'), $point)); ?>" aria-pressed="<?php echo $point === $user_rating ? 'true' : 'false'; ?>"><i class="icon-star" aria-hidden="true"></i></button>
                <?php } ?>
            </div>
            <span class="msk-points-count"><?php echo esc_html($current_points_count); ?></span>
            <em>رای</em>
        </div>

    </div>
    <div class="single-blog__rate-part-left">
        <div class="single-blog__copy">
            <span class="single-blog__page-link"><?= wp_get_shortlink($post_id) ?></span>
            <div class="single-blog__copy-text">
                <span>کپی آدرس</span>
                <i class="icon-copy"></i>
            </div>
        </div>
        <div class="single-blog__rate-social">
            <ul>
                <li>
                    <a href="https://telegram.me/share/url?url=<?= the_permalink() ?>" title="">
                        <i class="icon-telegram"></i>
                    </a>
                </li>
                <li>
                    <a href="https://api.whatsapp.com/send?text=<?= the_permalink() ?>" title="">
                        <i class="icon-whatsapp"></i>
                    </a>
                </li>
                <li>
                    <a href="https://twitter.com/intent/tweet?url=<?= the_permalink() ?>" title="">
                        <i class="icon-twitter"></i>
                    </a>
                </li>
                <li>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= the_permalink() ?>" title="">
                        <i class="icon-facebook"></i>
                    </a>
                </li>
            </ul>
            <span>شبکه های اجتماعی</span>

        </div>

    </div>

</div>
