<?php

if (! defined('ABSPATH')) exit();

get_header();

if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')) {
    elementor_theme_do_location('single');
} else {
    while (have_posts()) : the_post();
        get_template_part('template-parts/content/content', 'single');
    endwhile;
}

get_footer();
