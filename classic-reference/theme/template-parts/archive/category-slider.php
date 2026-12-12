<?php
/**
 * Category Slider for Shop and Archive Pages
 * Displays parent categories on shop page
 * Displays children categories on taxonomy archive pages
 */

// Check if category slider is activated in theme options
$archive_category_slider_activity = ishop_theme_util::get_theme_option('archive_category_slider_activity');

if ($archive_category_slider_activity != 1) {
    return;
}

// Get display mode (both, image, title). The category-slider Elementor widget
// may override the theme option via the ishop_cat_slider_display_mode query var.
$display_mode = get_query_var('ishop_cat_slider_display_mode');
if (!$display_mode) {
    $display_mode = ishop_theme_util::get_theme_option('archive_category_slider_display_mode') ?: 'both';
}
$show_image = ($display_mode === 'both' || $display_mode === 'image');
$show_title = ($display_mode === 'both' || $display_mode === 'title');

// Get current queried object
$queried_object = get_queried_object();
$current_term_id = 0;
$categories = array();

// Check if we're on shop page or category archive
if (is_shop()) {
    // Shop page - show parent categories (categories with no parent)
    $categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => true,
        'parent' => 0, // Only get parent categories
    ));
} elseif (is_tax('product_cat') && isset($queried_object->term_id)) {
    // Category archive - show children of current category
    $current_term_id = $queried_object->term_id;

    $categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => true,
        'parent' => $current_term_id, // Get children of current category
    ));

    // If no children, show parent categories (siblings of current category)
    if (empty($categories) || is_wp_error($categories)) {
        // Get the parent of current category
        $current_category = get_term($current_term_id, 'product_cat');

        if (!is_wp_error($current_category)) {
            $parent_id = $current_category->parent;

            // Get all categories with the same parent (siblings)
            $categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => true,
                'parent' => $parent_id, // Get siblings (same parent as current)
            ));
        }
    }
}

// Don't show if no categories found
if (empty($categories) || is_wp_error($categories)) {
    return;
}

// Keep the current category visible by rendering it before the other slides.
if ($current_term_id) {
    $active_categories = array();
    $other_categories = array();

    foreach ($categories as $category) {
        if ((int) $category->term_id === (int) $current_term_id) {
            $active_categories[] = $category;
        } else {
            $other_categories[] = $category;
        }
    }

    $categories = array_merge($active_categories, $other_categories);
}

$slider_id = 'category-slider-' . uniqid();
?>

<div class="archive-category-slider <?php echo esc_attr($slider_id); ?>">
    <div class="container">
        <div class="swiper-container" dir="rtl">
            <div class="swiper-wrapper">
                <?php foreach ($categories as $category) :
                    $cat_id = $category->term_id;
                    $cat_name = $category->name;
                    $cat_link = get_term_link($category);

                    // Check if this is the active category
                    $is_active = ((int) $cat_id === (int) $current_term_id) ? 'active' : '';

                    // Get cover image
                    $cover_image_id = get_term_meta($cat_id, 'cover_image_id', true);
                    $cover_image_url = '';
                    if ($cover_image_id) {
                        $cover_image_url = wp_get_attachment_url($cover_image_id);
                    }

                    // Fallback to thumbnail if no cover image
                    if (empty($cover_image_url)) {
                        $thumbnail_id = get_term_meta($cat_id, 'thumbnail_id', true);
                        if ($thumbnail_id) {
                            $cover_image_url = wp_get_attachment_url($thumbnail_id);
                        }
                    }
                ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url($cat_link); ?>" class="archive-category-card <?php echo esc_attr($is_active); ?> archive-category-card--<?php echo esc_attr($display_mode); ?>">
                            <?php if ($show_image && !empty($cover_image_url)) : ?>
                                <figure class="archive-category-card__image">
                                    <img src="<?php echo esc_url($cover_image_url); ?>" alt="<?php echo esc_attr($cat_name); ?>">
                                </figure>
                            <?php endif; ?>
                            <?php if ($show_title) : ?>
                                <span class="archive-category-card__title"><?php echo esc_html($cat_name); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function($) {
    'use strict';

    $(document).ready(function() {
        if ($('.<?php echo $slider_id; ?> .swiper-container').length) {
            new Swiper('.<?php echo $slider_id; ?> .swiper-container', {
                slidesPerView: 'auto',
                spaceBetween: 12,
                freeMode: true,
                breakpoints: {
                    1200: {
                        slidesPerView: 'auto',
                        spaceBetween: 12,
                    },
                    992: {
                        slidesPerView: 'auto',
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 'auto',
                        spaceBetween: 8,
                    },
                    576: {
                        slidesPerView: 'auto',
                        spaceBetween: 8,
                    }
                }
            });
        }
    });
})(jQuery);
</script>
