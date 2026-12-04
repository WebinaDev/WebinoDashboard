<?php

namespace App\Services\Builder;

use App\Support\BuilderWidgetAliases;

/**
 * Known page-builder widget types, derived from the frontend registries.
 * Used to validate imported documents before they are written.
 */
class BuilderWidgetRegistry
{
    /** @var list<string> */
    public const TYPES = [
        'academy-hero', 'academy-stats', 'accordion', 'account', 'account-button', 'account-dashboard',
        'add-to-cart-box', 'amazing-header', 'amazing-offers', 'announcement-bar', 'archive-count',
        'archive-description', 'archive-filters', 'archive-sort', 'archive-subcategories', 'archive-title',
        'audio-playlist', 'badges', 'banner-grid', 'best-sellers', 'blog-carousel', 'blog-posts', 'blog-slider',
        'blog-teasers', 'blog-toc', 'book-banner', 'brand-row', 'brand-slider', 'breadcrumbs', 'button',
        'cafe-category-strip', 'cafe-gallery', 'cafe-hero', 'cafe-hours', 'cafe-menu-board',
        'cafe-reserve-cta', 'cafe-story', 'cafe-table-booking', 'callout', 'cart-button', 'cart-coupon',
        'cart-lines', 'cart-totals', 'category-grid', 'category-list', 'category-tiles', 'checkout',
        'classic-compare', 'classic-not-found', 'classic-order-track', 'classic-wishlist',
        'collection-products', 'comparison-table', 'component', 'contact-info', 'container', 'copyright',
        'countdown', 'counter', 'course-grid', 'cta-banner', 'curriculum-timeline', 'customer-guide',
        'deal-bar', 'divider', 'enroll-cta', 'faq-categorized', 'feed', 'filter-panel', 'flip-box',
        'footer-links', 'form', 'free-shipping-bar', 'heading', 'hero-slider', 'hotspot', 'html', 'icon',
        'icon-box', 'icon-cards', 'icon-list', 'image', 'image-box', 'image-carousel', 'image-gallery',
        'installment-info', 'instructor-grid', 'linked-products', 'login-cta', 'logo-cloud', 'loop-filter',
        'loop-grid', 'map', 'marquee', 'media-archive', 'media-cards', 'mega-menu', 'menu', 'menu-cart', 'most-viewed',
        'nav-dropdown', 'nav-menu', 'newsletter', 'occasion-cards', 'occasion-grid', 'package-block',
        'package-side', 'phone-link', 'poem-archive', 'poem-carousel', 'poem-detail', 'poem-list',
        'poem-search', 'poem-single', 'poet-about', 'poet-profile', 'poetry-figure', 'poetry-footer',
        'poetry-hero', 'poetry-nav', 'poetry-page-hero', 'poetry-product', 'poetry-shop',
        'poetry-site-footer', 'popup', 'post-content', 'post-cover', 'post-meta', 'post-title',
        'price-filter', 'pricing-table', 'product-attributes', 'product-card', 'product-carousel',
        'product-description', 'product-detail', 'product-faq', 'product-gallery', 'product-grid',
        'product-price', 'product-questions', 'product-rating', 'product-reviews', 'product-stock',
        'product-title', 'promo-banner', 'promo-trio', 'purchase-summary', 'quote-block', 'recently-viewed',
        'related-products', 'resume.about', 'resume.certifications', 'resume.contact_cta', 'resume.contacts',
        'resume.courses', 'resume.download_pdf', 'resume.education', 'resume.experience', 'resume.hero',
        'resume.honors', 'resume.lang_switch', 'resume.languages', 'resume.page_doodle',
        'resume.page_fluent', 'resume.page_journal', 'resume.page_os', 'resume.page_story',
        'resume.page_tide', 'resume.page_vitality', 'resume.portfolio', 'resume.publications',
        'resume.skills', 'resume.stats', 'resume.testimonials', 'resume.volunteering', 'search-box',
        'section-heading', 'share-buttons', 'shop-showcase', 'site-logo', 'social-icons', 'spacer',
        'special-banners', 'state-box', 'steps', 'store-footer', 'store-header', 'story-highlights',
        'story-strip', 'tabs', 'taste-box', 'testimonials', 'text', 'toc', 'trust-badges', 'trust-seals',
        'video', 'video-gallery', 'wishlist-button',
    ];

    public static function isKnown(string $type): bool
    {
        return in_array($type, self::TYPES, true) || isset(BuilderWidgetAliases::MAP[$type]);
    }

    /** @return list<string> */
    public static function types(): array
    {
        return self::TYPES;
    }
}
