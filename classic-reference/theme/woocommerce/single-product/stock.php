<?php

/**
 * Single Product stock.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/stock.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

global $product;

// Skip for parent variable products - variations will show their own stock when selected
if ($product && $product->is_type('variable')) {
	return;
}

if ($product && $product->managing_stock()) {

	if (is_product()) {
		// For variations, use parent's total sales since variations don't track sales separately
		if ($product->is_type('variation')) {
			$parent_product = wc_get_product($product->get_parent_id());
			$total_sold = $parent_product ? (int) $parent_product->get_total_sales() : 0;
		} else {
			$total_sold = (int) $product->get_total_sales();
		}

		$current_stock  = (int) $product->get_stock_quantity();
		$total_quantity = $total_sold + $current_stock;

		$percentage_sold = $total_quantity > 0
			? ($total_sold / $total_quantity) * 100
			: 0;
?>
		<span class="product-main-content__buy-content-sold-out">
			<span class="product-main-content__buy-content-sold-out-title">
				<span class="product-main-content__buy-content-sold-out-part">
					<span class="product-main-content__buy-content-sold-out-part-text">فروخته شده :</span>
					<span class="product-main-content__buy-content-sold-out-part-number"><?= esc_html($total_sold) ?></span>
				</span>
				<span class="product-main-content__buy-content-remaining-part">
					<span class="product-main-content__buy-content-remaining-part-text">باقی مانده :</span>
					<span class="product-main-content__buy-content-remaining-part-number"><?= esc_html($current_stock) ?></span>
				</span>
			</span>
			<span class="product-main-content__buy-content-sold-out-border">
				<span class="product-main-content__buy-content-sold-out-border-progress" style="width: <?= esc_attr($percentage_sold) ?>%;"></span>
			</span>
		</span>
<?php
	} else {
		$availability_text = wp_kses_post($availability);
		$pattern = '/(\d+)/';
		$replacement = '<span>$1</span>';
		$wrapped_text = preg_replace($pattern, $replacement, $availability_text, 1);

		echo $wrapped_text;
	}
}
?>