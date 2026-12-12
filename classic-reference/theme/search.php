<?php

if (!defined('ABSPATH')) exit();

// Post searches use the same layout and pagination as the blog archives.
if ('post' === get_query_var('post_type')) {
    get_header();
    get_template_part('template-parts/archive/archive');
    get_footer();
    return;
}

get_header();
?>

<?php
$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
?>

<input type="hidden" name="searched-query" value="<?= $search_query ?>">

<main>
    <section class="archive-content">
        <div class="container">
            <!--breadcrumb-->
            <div class="archive-content__title">
                <?php if (class_exists('WooCommerce') && is_woocommerce()) { ?>
                    <?= woocommerce_breadcrumb() ?>
                <?php } ?>

                <div class="archive-content__product-count">
                    <em><?= $GLOBALS['wp_query']->post_count ?></em>
                    <span>نتیجه</span>
                </div>
            </div>
            <div class="container" id="archive_container">
                <div class="row p32">
                    <div class="col-xl-24 col-lg-16 col-md-14">
                        <div class="archive-content__content">
                            <div class="row p32 mb-archive" id="msk_product_archive">
                                <?php if (have_posts()) {
                                    while (have_posts()) {
                                        the_post();
                                        set_query_var('product_id', get_the_ID());
                                        set_query_var('extra_class', 'post--archive'); ?>
                                        <div class="col-xl-8">
                                            <?php if ($_GET) {
                                                if ($_GET['post_type'] == 'product') {

                                                    get_template_part('template-parts/content/content', 'product');
                                                } else if ($_GET['post_type'] == 'post') { ?>

                                                    <div class="single-blog__relate-post single-blog__relate-post--new">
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
                                                                <a href="<?= the_permalink() ?>" title="<?= the_title() ?>"><?= the_title() ?></a>
                                                            </h2>
                                                            <?= the_excerpt() ?>
                                                            <div class="single-blog__relate-foot">
                                                                <div class="single-blog__relate-foot-r">
                                                                    <i class="icon-clock"></i>
                                                                    <em>6</em>
                                                                    <span>دقیقه مطالعه</span>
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

                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                <?php }
                                } ?>
                            </div>
                        </div>
                    </div>

                </div>

            </div>


        </div>
    </section>
</main>

<?php get_footer();
