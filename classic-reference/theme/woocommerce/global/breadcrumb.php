<?php

/**
 * Shop breadcrumb
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/global/breadcrumb.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     2.3.0
 * @see         woocommerce_breadcrumb()
 */

if (!defined('ABSPATH')) {
	exit;
}

global $post;
if ($post) {
	$product_id = $post->ID;
}

if (is_product()) {
?>
	<div class="product-head-link-wrapper">
		<div class="container">
			<div class="product-head-link">
				<?php
				$faq_count = function_exists('ishop_get_product_faq_count') ? ishop_get_product_faq_count($product_id) : 0;
				$sku = get_post_meta($product_id, '_sku', true);
				$ishop_ai_review_summary = get_post_meta(get_the_ID(), 'ishop_ai_review_summary', true);

				if ($ishop_ai_review_summary == '' || $ishop_ai_review_summary == false) {
				?>
					<style>
						@media (max-width: 768px) {
							.product-head-link-wrapper .woocommerce-breadcrumb {
								width: 100% !important;
								overflow-x: scroll;
								white-space: nowrap;
							}

							.product-head-link__left {
								width: 0% !important;
							}
						}
					</style>
				<?php
				}

				if (!empty($breadcrumb)) {
					echo $wrap_before;
				?>
					<span class="product-head-link__right" <?= ($ishop_ai_review_summary == '' || $ishop_ai_review_summary == false) ? 'style="width: 100%;"' : '' ?>>
						<?php
						foreach ($breadcrumb as $key => $crumb) {

							echo $before;

							if (!empty($crumb[1]) && sizeof($breadcrumb) !== $key + 1) {
								echo '<a href="' . esc_url($crumb[1]) . '"><span class="product-head-link__site-name"> ' . esc_html($crumb[0]) . ' </span></a>';
							} else {
								echo '<span class="product-head-link__site-name"> ' . esc_html($crumb[0]) . ' </span>';
							}

							echo $after;

							if (sizeof($breadcrumb) !== $key + 1) {
								echo $delimiter;
							}
						}
						?>
					</span>
				<?php
					echo $wrap_after;
				}
				?>
				<span class="product-head-link__left">
					<span class="product-head-link__product-code"><?= $sku ?></span>
					<a href="#product_faq" class="product-head-link__question">پرسش <span><?= $faq_count ?></span></a>
					<a href="#reviews" class="product-head-link__viewpoint">دیدگاه <span><?= get_comments_number($product_id) ?></span></a>
					<?php
					if ($ishop_ai_review_summary != '' && $ishop_ai_review_summary != false) {
					?>
						<a href="#ai_review" class="product-head-link__ai">
							خلاصه‌دیدگاه‌ها خریداران<span>تولید‌شده با هوش‌مصنوعی</span>
							<img src="<?= theme_assets ?>/img/aisign.gif" alt="">
						</a>
					<?php
					}
					?>
				</span>
			</div>
		</div>
	</div>
<?php
} elseif (is_product_taxonomy() || is_product_category() || is_product_tag() || is_shop()) {
?>
	<div class="product-head-link-wrapper">
		<div class="container">
			<div class="product-head-link">
				<?php
				if (!empty($breadcrumb)) {
					echo $wrap_before;
				?>
					<span class="product-head-link__right">
						<?php
						foreach ($breadcrumb as $key => $crumb) {

							echo $before;

							if (!empty($crumb[1]) && sizeof($breadcrumb) !== $key + 1) {
								echo '<a href="' . esc_url($crumb[1]) . '"><span class="product-head-link__site-name">' . esc_html($crumb[0]) . '</span></a>';
							} else {
								echo '<span class="product-head-link__site-name">' . esc_html($crumb[0]) . '</span>';
							}

							echo $after;

							if (sizeof($breadcrumb) !== $key + 1) {
								echo $delimiter;
							}
						}
						?>
					</span>
				<?php
					echo $wrap_after;
				}
				?>
				<span class="product-head-link__left">
					<span class="product-head-link__product-count product-head-link__product-count--blured" id="archive-product-count">0 کالا</span>
				</span>
			</div>
		</div>
	</div>
<?php
} else {
	echo '<div class="single-blog__title single-blog__title--product">';

	if (!empty($breadcrumb)) {

		echo '<div class="breadcrumb"><div class="breadcrumb__breadcrum">';

		echo $wrap_before;

		foreach ($breadcrumb as $key => $crumb) {

			echo $before;

			if (!empty($crumb[1]) && sizeof($breadcrumb) !== $key + 1) {
				echo '<a href="' . esc_url($crumb[1]) . '">' . esc_html($crumb[0]) . '</a>';
			} else {
				echo esc_html($crumb[0]);
			}

			echo $after;



			if (sizeof($breadcrumb) !== $key + 1) {
				echo $delimiter;
			}
		}

		echo $wrap_after;

		echo '</div></div>';
	}

	echo '</div>';
}
