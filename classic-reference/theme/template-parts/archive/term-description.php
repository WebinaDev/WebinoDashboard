<?php
/**
 * Archive term (SEO) description box.
 * Shared by the fallback archive template and the term-description Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$queried_object = get_queried_object();
if (!isset($queried_object->term_id)) {
    return;
}

$term_id = $queried_object->term_id;
// Canonical description is the native WP term description; fall back to
// the legacy `desc` meta during the migration window.
$desc_content = ($queried_object->description !== '') ? $queried_object->description : get_term_meta($term_id, 'desc', true);
if ($desc_content == '') {
    return;
}
?>
<div class="archive-content__wrapper">
    <div class="archive-content__wrapper-head">
        <div class="archive-content__wrapper-head-title">
            <span><?php the_archive_title() ?></span>
        </div>
    </div>
    <div class="archive-content__wrapper-body">
        <?php
        // $desc_content resolved above (native description, or legacy `desc` fallback).
        // Preserve iframes/scripts/styles for video embeds via the shared allowlist.
        $desc_content = wpautop($desc_content);
        $desc_content = do_shortcode($desc_content);
        $allowed_html = function_exists('ishop_tax_desc_embed_allowlist')
            ? ishop_tax_desc_embed_allowlist()
            : wp_kses_allowed_html('post');
        echo wp_kses($desc_content, $allowed_html);
        ?>
    </div>
    <div class="archive-content__wrapper-toggle">
        <div class="archive-content__wrapper-toggle-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M10.7201 1.31641H5.35122C3.01917 1.31641 1.62891 2.70667 1.62891 5.03872V10.4011C1.62891 12.7396 3.01917 14.1299 5.35122 14.1299H10.7136C13.0457 14.1299 14.436 12.7396 14.436 10.4076V5.03872C14.4424 2.70667 13.0521 1.31641 10.7201 1.31641ZM10.6368 7.19138L8.37519 9.45295C8.27909 9.54905 8.15736 9.5939 8.03564 9.5939C7.91391 9.5939 7.79218 9.54905 7.69608 9.45295L5.4345 7.19138C5.24871 7.00558 5.24871 6.69806 5.4345 6.51226C5.6203 6.32647 5.92782 6.32647 6.11362 6.51226L8.03564 8.43428L9.95765 6.51226C10.1434 6.32647 10.451 6.32647 10.6368 6.51226C10.8226 6.69806 10.8226 6.99918 10.6368 7.19138Z" fill="#E80645" />
            </svg>
            <span>مشاهده‌بیشتر</span>
        </div>
        <div class="archive-content__wrapper-toggle-badge">
            <span>SEOBOX</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                <path d="M11.5759 2.16797H6.65625M9.13773 5.25285H6.65625" stroke="#CFD9E3" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M16.0981 3.79959L8.35708 11.5406C8.06237 11.8353 7.76766 12.4149 7.70872 12.8374L7.2863 15.7943C7.12913 16.865 7.88555 17.6116 8.95633 17.4643L11.9132 17.0419C12.3258 16.9829 12.9054 16.6882 13.21 16.3935L20.951 8.65248C22.287 7.31646 22.9157 5.76432 20.951 3.79959C18.9863 1.83486 17.4341 2.46358 16.0981 3.79959Z" stroke="#CFD9E3" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </div>
</div>
<?php
