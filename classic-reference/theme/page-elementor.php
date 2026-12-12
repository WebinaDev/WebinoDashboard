<?php

if (!defined('ABSPATH')) exit();

/**
 * Template Name: Ishop Elementor
 */

get_header();

if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('page')) {
    echo '<main>';
    elementor_theme_do_location('page');
    echo '</main>';
} else {
    while (have_posts()) : the_post();
        get_template_part('template-parts/content/content', 'page');
    endwhile;
}

get_footer();
