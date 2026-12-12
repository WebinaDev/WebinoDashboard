<?php
if (!defined('ABSPATH')) exit();

/**
 * Single blog post (non-Elementor fallback).
 * Each section is rendered from a shared part under template-parts/single/ so
 * the same markup also backs the blog-single Elementor widgets (single source).
 * Post view counting now happens once via ishop_increment_post_views() on `wp`.
 */
?>

<main>
    <div class="single-blog ">
        <div class="scroll-pain">
            <div class="scroll-pain__progress">
                <div class="scroll-pain__progress-bar" id="myBar" style="width: 0%;"></div>
            </div>
        </div>
        <div class="container stick_lk">
            <div class="row p25 mb-cont-s">
                <?php
                $single_sidebar_activity = ishop_theme_util::get_theme_option('single_sidebar_activity');
                if ($single_sidebar_activity == 1) {
                ?>
                    <div class="col-xl-6 col-lg-8 col-md-9 side-up">
                        <aside class="single-blog__side" id="sidebar">
                            <?php get_template_part('template-parts/single/sidebar-card'); ?>

                            <?php get_template_part('template-parts/single/toc'); ?>

                            <?php get_template_part('template-parts/single/most-viewed'); ?>

                            <?php
                            // Display Blog Single Sidebar Widgets
                            if (is_active_sidebar('blog-single-sidebar')) {
                                dynamic_sidebar('blog-single-sidebar');
                            }
                            ?>
                        </aside>
                    </div>
                <?php
                }
                ?>

                <div class="<?= ($single_sidebar_activity == 1) ? 'col-xl-18 col-lg-16 col-md-15' : 'col-xl-24 col-lg-24 col-md-24' ?>">
                    <?php get_template_part('template-parts/single/breadcrumb-share'); ?>
                    <div class="single-blog__left">
                        <?php get_template_part('template-parts/single/hero'); ?>
                        <?php get_template_part('template-parts/single/content'); ?>
                        <!--rate-->
                        <?php get_template_part('template-parts/single/rating'); ?>
                    </div>
                </div>

            </div>
        </div>


        <!--related-posts-->
        <?php get_template_part('template-parts/single/related'); ?>


        <!--comments-list-->
        <?php get_template_part('template-parts/parts/comments') ?>

    </div>
</main>
