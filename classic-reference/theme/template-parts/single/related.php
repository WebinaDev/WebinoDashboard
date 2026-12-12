<?php

/**
 * Single post "related posts" section (same-category, cached query).
 * Shared by the fallback single template and the related Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$post_id = get_the_ID();

$categories = get_the_category();
$category_ids = array();
if ($categories) {
    foreach ($categories as $category) {
        $category_ids[] = $category->term_id;
    }
}
if (empty($category_ids)) {
    return;
}
?>
<div class="container">
    <div class="single-blog__related">
        <div class="head-section head-section--related">
            <div class="head-section__right head-section__right--related">
                <span>مطالب مرتبط</span>
            </div>
            <a href="<?= (!empty($category_ids)) ? get_term_link($category_ids[0]) : '#' ?>" class="head-section__more head-section__more--related">
                مشاهده همه
                <i class="icon-arr-left-foot"></i>
            </a>
        </div>

        <?php
        $related_args = array(
            'posts_per_page' => 4,
            'post_type' => 'post',
            'post_status' => 'publish',
            'post__not_in'    => array($post_id),
            'category__in'    => $category_ids,
        );
        $related_query = ishop_cached_query($related_args);

        if ($related_query->have_posts()) { ?>
            <div class="row p30">
                <?php while ($related_query->have_posts()) {
                    $related_query->the_post(); ?>
                    <div class="col-xl-6 col-lg-6 col-md-12">
                        <div class="single-blog__relate-post">
                            <figure>
                                <a href="<?= the_permalink() ?>" title="<?= the_title() ?>">
                                    <?php
                                    $thumbnail_id = get_post_thumbnail_id();
                                    echo wp_get_attachment_image($thumbnail_id, 'full');
                                    ?>
                                </a>
                            </figure>
                            <div class="single-blog__relate-caption">
                                <h2>
                                    <a href="<?= the_permalink() ?>"><?= the_title() ?></a>
                                </h2>
                                <?= the_excerpt() ?>
                                <div class="single-blog__relate-foot">
                                    <div class="single-blog__relate-foot-r">
                                        <i class="icon-clock"></i>
                                        <em><?= get_reading_time(get_the_ID()) ?></em>
                                        <span>دقیقه</span>
                                    </div>
                                    <div class="single-blog__relate-foot-l">
                                        <span>
                                            <?= get_comments_number(get_the_ID()) ?>
                                            <i class="icon-comment"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                wp_reset_postdata(); ?>
            </div>
        <?php } ?>
    </div>
</div>
