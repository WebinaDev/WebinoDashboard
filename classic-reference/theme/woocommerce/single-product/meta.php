<?php

/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

if (!defined('ABSPATH')) {
	exit;
}

global $product;

$product_id = get_the_ID();
$attributes_custom = $product->get_attributes();

?>
<span class="product-main-content__details-grid">

	<?php
	$single_product_display_rating_activity = ishop_theme_util::get_theme_option('single_product_display_rating_activity');
	if ($single_product_display_rating_activity) {
	?>
		<span class="product-main-content__details-score">
			<span class="product-main-content__details-score-text">
				<?php
				$rating_count = $product->get_rating_count();
				$average_rating = wc_format_decimal($product->get_average_rating(), 1);
				?>
				<span class="product-main-content__details-score-main-text">امتیاز <?= $rating_count ?> خریدار</span>
				<span class="product-main-content__details-score-point">
					<span class="product-main-content__details-score-point-text"><?= $average_rating ?></span>
					<span class="product-main-content__details-score-point-svg">
						<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
							<path d="M7.43716 1.90143L8.39049 3.80809C8.52049 4.07351 8.86716 4.32809 9.15966 4.37684L10.8876 4.66393C11.9926 4.84809 12.2526 5.64976 11.4563 6.44059L10.113 7.78393C9.88549 8.01143 9.76091 8.45018 9.83132 8.76434L10.2159 10.4273C10.5192 11.7435 9.82049 12.2527 8.65591 11.5648L7.03632 10.606C6.74382 10.4327 6.26174 10.4327 5.96382 10.606L4.34424 11.5648C3.18507 12.2527 2.48091 11.7381 2.78424 10.4273L3.16882 8.76434C3.23924 8.45018 3.11466 8.01143 2.88716 7.78393L1.54382 6.44059C0.752989 5.64976 1.00757 4.84809 2.11257 4.66393L3.84049 4.37684C4.12757 4.32809 4.47424 4.07351 4.60424 3.80809L5.55757 1.90143C6.07757 0.866842 6.92257 0.866842 7.43716 1.90143Z" fill="#DB9521" />
						</svg>
					</span>
				</span>
			</span>
			<a href="#reviews" class="product-main-content__details-score-arrow">
				<svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
					<path d="M5.1 10.1503L1.3336 6.38387C0.888799 5.93906 0.888799 5.2112 1.3336 4.7664L5.1 1" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</a>
		</span>
	<?php
	}

	$has_brand = false;
	$product_brands = get_the_terms($product_id, 'product_brand');
	if (!empty($product_brands) && !is_wp_error($product_brands)) {
		$has_brand = true;
		$product_brand = $product_brands[0];
	?>
		<a href="<?= get_term_link($product_brand) ?>" class="product-main-content__detail-part">
			<span class="product-main-content__detail-part-tag">برند</span>
			<span class="product-main-content__detail-part-explanation"><?= $product_brand->name ?></span>
		</a>
	<?php
	}

	$att_max_limit = absint(ishop_theme_util::get_theme_option('top_featured_attributes_count'));
	$att_max_limit = min(20, max(1, $att_max_limit ?: 4));

	$featured_taxonomies = !empty(ishop_theme_util::get_theme_option('top_featured_attributes')) ? ishop_theme_util::get_theme_option('top_featured_attributes') : array();

	$attributes_to_display = array();

	if (!empty($featured_taxonomies)) {
		foreach ($attributes_custom as $attribute) {
			if ($attribute->is_taxonomy() && in_array($attribute->get_name(), $featured_taxonomies)) {
				$attributes_to_display[] = $attribute;
			}
		}
	}

	if (empty($attributes_to_display)) {
		$attributes_to_display = $attributes_custom;
	}

	$att_counter = 0;
	foreach ($attributes_to_display as $attribute) {
		$name = wc_attribute_label($attribute->get_name());

		if ($attribute->is_taxonomy()) {
			$terms = wc_get_product_terms($product_id, $attribute->get_name(), array('fields' => 'names'));
			$values = implode(', ', $terms);
		} else {
			$values = implode(', ', $attribute->get_options());
		}
	?>
		<span class="product-main-content__detail-part">
			<span class="product-main-content__detail-part-tag"><?= $name ?></span>
			<span class="product-main-content__detail-part-explanation"><?= $values ?></span>
		</span>
	<?php
		$att_counter++;
		if ($att_counter >= $att_max_limit) {
			break;
		}
	}
	?>
</span>

<span class="product-main-content__detail-product-feature-header">
	<a href="#additional_information" class="product-main-content__detail-product-feature-header-title">مشاهده ویژگی‌های محصول</a>
	<span class="product-main-content__detail-product-feature-header-line"></span>
	<a href="#additional_information" class="product-main-content__detail-product-feature-header-svg">
		<svg xmlns="http://www.w3.org/2000/svg" width="12" height="3" viewBox="0 0 12 3" fill="none">
			<path d="M12 1.5C12 2.32843 11.3284 3 10.5 3C9.67157 3 9 2.32843 9 1.5C9 0.671573 9.67157 0 10.5 0C11.3284 0 12 0.671573 12 1.5Z" fill="#BFC5D5" />
			<path d="M7.5 1.5C7.5 2.32843 6.82843 3 6 3C5.17157 3 4.5 2.32843 4.5 1.5C4.5 0.671573 5.17157 0 6 0C6.82843 0 7.5 0.671573 7.5 1.5Z" fill="#BFC5D5" />
			<path d="M3 1.5C3 2.32843 2.32843 3 1.5 3C0.671573 3 0 2.32843 0 1.5C0 0.671573 0.671573 0 1.5 0C2.32843 0 3 0.671573 3 1.5Z" fill="#BFC5D5" />
		</svg>
	</a>
</span>
