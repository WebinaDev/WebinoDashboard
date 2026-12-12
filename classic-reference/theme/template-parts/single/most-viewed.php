<?php

/**
 * Single post sidebar "most viewed articles".
 * Gated by the `single_sidebar_mostviewed_activity` theme option.
 * Shared by the fallback single template and the mostviewed Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$single_sidebar_mostviewed_activity = ishop_theme_util::get_theme_option('single_sidebar_mostviewed_activity');
if ($single_sidebar_mostviewed_activity != 1) {
    return;
}
?>
<div class="single-blog__most-visited">
    <h2 class="single-blog__most-visited-ttl">پربازدید ترین مقالات</h2>
    <?php
    $popular_args = array(
        'post_type'      => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby'   => 'meta_value_num',
        'meta_key'  => 'post_views_count',
    );
    $popular_query = ishop_cached_query($popular_args);
    if ($popular_query->have_posts()) {
        while ($popular_query->have_posts()) {
            $popular_query->the_post(); ?>
            <div class="single-blog__most-visited-content">
                <figure>
                    <a href="<?= the_permalink() ?>" title="<?= the_title() ?>">
                        <?php
                        $thumbnail_id = get_post_thumbnail_id();
                        echo wp_get_attachment_image($thumbnail_id, 'full');
                        ?>
                    </a>
                </figure>
                <h2>
                    <a href="<?= the_permalink() ?>">
                        <?= the_title() ?>
                    </a>
                </h2>
                <?= the_excerpt() ?>
                <div class="single-blog__most-visited-tools">
                    <div class="single-blog__most-visited-top">
                        <div class="single-blog__most-visited-user">
                            <i class="icon-user"></i>
                            <span><?= get_the_author_meta('display_name') ?></span>
                        </div>
                        <div class="single-blog__most-visited-comment">
                            <i class="icon-comment"></i>
                            <span>
                                <em><?= get_comments_number(get_the_ID()) ?></em>
                                دیدگاه
                            </span>
                        </div>
                    </div>
                    <div class="single-blog__most-visited-bottom">
                        <div class="single-blog__most-visited-date">
                            <i class="icon-calender"></i>
                            <?php
                            // Raw GMT timestamp, immune to other Jalali plugins' filters
                            $modified_timestamp = get_post_timestamp(get_the_ID(), 'modified');
                            ?>
                            <span><?= ishop_jdate('d F Y', $modified_timestamp) ?></span>
                        </div>
                        <div class="single-blog__most-visited-time">
                            <i class="icon-clock"></i>
                            <span>
                                <em><?= get_reading_time(get_the_ID()) ?></em>
                                دقیقه
                            </span>
                        </div>
                    </div>
                </div>
            </div>
    <?php }
        wp_reset_postdata();
    } ?>
</div>
