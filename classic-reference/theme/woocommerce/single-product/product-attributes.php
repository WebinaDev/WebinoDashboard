<?php

/**
 * Product attributes
 *
 * Used by list_attributes() in the products class.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-attributes.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined('ABSPATH') || exit;

if (!$product_attributes) {
	return;
}

$attribute_categories = get_option('attribute_categories');

if (!empty($attribute_categories) && $attribute_categories != false) {

	$categorized_attributes = [];
	$all_uncategorized = true;

	foreach ($attribute_categories as $category) {
		foreach ($category['attributes'] as $slug) {
			foreach ($product_attributes as $key => $attribute) {
				if ($key == 'attribute_pa_' . $slug || $key == 'attribute_pa_' . strtolower(urlencode($slug))) {
					$categorized_attributes[$category['name']][$key] = $attribute;
					unset($product_attributes[$key]);
					$all_uncategorized = false;
				}
			}
		}
	}

	if (!empty($product_attributes)) {
		$categorized_attributes['دیگر ویژگی ها'] = $product_attributes;
	}

?>
	<ul class="product-specifications__general-specifications">
		<?php
		foreach ($categorized_attributes as $category => $attributes) {
			if ($all_uncategorized == false) {
		?>
				<span class="product-specifications__general-specifications-title">
					<span class="product-specifications__general-specifications-title-text"><?= $category ?></span>
					<span class="product-specifications__general-specifications-title-line"></span>
				</span>
			<?php
			}
			foreach ($attributes as $att_key => $attribute) {
			?>
				<li class="product-specifications__detailed-specifications woocommerce-product-attributes-item--<?php echo esc_attr($att_key); ?>">
					<span class="product-specifications__detailed-specifications-title"><?php echo wp_kses_post($attribute['label']); ?></span>
					<em class="product-specifications__detailed-specifications-text"><?php echo wp_kses_post($attribute['value']); ?></em>
				</li>
		<?php
			}
		}
		?>
	</ul>
<?php
} else {
?>
	<ul class="product-specifications__general-specifications">
		<?php
		foreach ($product_attributes as $product_attribute_key => $product_attribute) {
		?>
			<li class="product-specifications__detailed-specifications woocommerce-product-attributes-item--<?php echo esc_attr($product_attribute_key); ?>">
				<span class="product-specifications__detailed-specifications-title"><?php echo wp_kses_post($product_attribute['label']); ?></span>
				<em class="product-specifications__detailed-specifications-text"><?php echo wp_kses_post($product_attribute['value']); ?></em>
			</li>
		<?php
		}
		?>
	</ul>
<?php
}
?>