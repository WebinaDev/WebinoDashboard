<?php

/**
 * Description tab
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/tabs/description.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.0.0
 */

defined('ABSPATH') || exit;

global $post;

$heading = apply_filters('woocommerce_product_description_heading', __('نقد و بررسی', 'woocommerce'));

?>

<div class="product-introduction">
	<?php if ($heading) : ?>
		<h2 class="product-introduction__title"><?php echo esc_html($heading); ?></h2>
	<?php endif; ?>

	<?php
	$description_limit_activity = ishop_theme_util::get_theme_option('single_product_description_limit_activity');
	if ($description_limit_activity == 1) {
		$description_limit_height = (int) ishop_theme_util::get_theme_option('single_product_description_limit_height');
		if ($description_limit_height <= 0) {
			$description_limit_height = 400;
		}
	?>
		<div class="product-introduction__content" style="max-height: <?= $description_limit_height ?>px;" data-limit-height="<?= $description_limit_height ?>">
			<?php the_content(); ?>
		</div>
		<div class="product-introduction__toggle">
			<div class="product-introduction__toggle-button">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
					<path d="M10.7201 1.31641H5.35122C3.01917 1.31641 1.62891 2.70667 1.62891 5.03872V10.4011C1.62891 12.7396 3.01917 14.1299 5.35122 14.1299H10.7136C13.0457 14.1299 14.436 12.7396 14.436 10.4076V5.03872C14.4424 2.70667 13.0521 1.31641 10.7201 1.31641ZM10.6368 7.19138L8.37519 9.45295C8.27909 9.54905 8.15736 9.5939 8.03564 9.5939C7.91391 9.5939 7.79218 9.54905 7.69608 9.45295L5.4345 7.19138C5.24871 7.00558 5.24871 6.69806 5.4345 6.51226C5.6203 6.32647 5.92782 6.32647 6.11362 6.51226L8.03564 8.43428L9.95765 6.51226C10.1434 6.32647 10.451 6.32647 10.6368 6.51226C10.8226 6.69806 10.8226 6.99918 10.6368 7.19138Z" fill="#E80645" />
				</svg>
				<span>مشاهده‌بیشتر</span>
			</div>
		</div>
	<?php
	} else {
		the_content();
	}
	?>

	<?php
	$product_tags = wp_get_post_terms(get_the_ID(), 'product_tag');
	if ($product_tags) {
	?>
		<span class="product-introduction__tag">
			<span class="product-introduction__tag-title">تگ‌ها</span>
			<span class="product-introduction__tag-slider">
				<div class="swiper2 tagSwiper">
					<div class="swiper-wrapper">
						<?php
						foreach ($product_tags as $tag) {
							echo '<div class="swiper-slide tagSwiper-slider"><a href="' . esc_url(get_tag_link($tag->term_id)) . '" class="product-introduction__tag-slider-text">' . esc_html($tag->name) . '</a></div>';
						}
						?>
					</div>
					<div class="swiper-pagination"></div>
				</div>
			</span>
		</span>
	<?php
	}
	?>

</div>