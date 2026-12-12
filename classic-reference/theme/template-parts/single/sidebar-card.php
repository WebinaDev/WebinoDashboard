<?php

/**
 * Single post sidebar author and meta card.
 * Shared by the fallback single template and the blog-card Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$post_id = get_the_ID();
$author_id = (int) get_post_field('post_author', $post_id);
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio = trim((string) get_the_author_meta('description', $author_id));
$show_author = ishop_theme_util::get_bool_option('single_sidebar_activity')
    && ishop_theme_util::get_bool_option('single_sidebar_author_activity');

// Read raw GMT timestamps directly (bypasses other Jalali plugins' display filters).
$modified_timestamp = get_post_timestamp($post_id, 'modified');
$published_timestamp = get_post_timestamp($post_id, 'date');
$display_timestamp = $modified_timestamp ?: $published_timestamp;
?>
<section class="article-single">
    <div class="article-single__caption">
        <?php if ($show_author) : ?>
            <div class="article-single__author">
                <div class="article-single__author-content">
                    <span class="article-single__author-label">درباره نویسنده</span>
                    <h2 class="article-single__author-name"><?php echo esc_html($author_name); ?></h2>
                    <?php if ($author_bio !== '') : ?>
                        <div class="article-single__author-bio">
                            <?php echo wp_kses_post(wpautop($author_bio)); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="article-single__top article-single__meta">
            <div class="article-single__item">
                <span>دیدگاه کاربران:</span>
                <em><?php echo esc_html(get_comments_number($post_id)); ?></em>
            </div>
            <div class="article-single__item">
                <span>تاریخ:</span>
                <?php if (!empty($display_timestamp)) : ?>
                    <em><?php echo esc_html(ishop_jdate('d F Y', $display_timestamp)); ?></em>
                <?php endif; ?>
            </div>
            <div class="article-single__item">
                <span>زمان مطالعه:</span>
                <em>
                    <i><?php echo esc_html(get_reading_time($post_id)); ?></i>
                    دقیقه
                </em>
            </div>
        </div>
    </div>
</section>
