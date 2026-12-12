<?php

/**
 * Single Product title
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/title.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see        https://docs.woocommerce.com/document/template-structure/
 * @package    WooCommerce/Templates
 * @version    1.6.4
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$product = wc_get_product(get_the_ID());
?>

<div class="product-title">
	<?php
	// Default static labels
	$fixed_labels = [
		'check_purchase' => 'قابل خرید بصورت چک',
		'installment_purchase' => 'قابل خرید بصورت اقساطی',
		'credit_purchase' => 'قابل خرید بصورت اعتباری',
		'original_product' => 'کالای اصل',
		'non_original_product' => 'کالای غیراصل',
		'has_warranty' => 'دارای گارانتی'
	];

	// Store colors for global labels
	$label_colors = [];

	// Get global labels from theme options
	$global_labels = ishop_theme_util::get_theme_option('global_product_labels');
	if (!empty($global_labels) && is_array($global_labels)) {
		// Redux repeater returns data with separate arrays for each field
		if (isset($global_labels['label_key']) && is_array($global_labels['label_key'])) {
			foreach ($global_labels['label_key'] as $index => $label_key) {
				if (!empty($label_key) && !empty($global_labels['label_text'][$index])) {
					$key = sanitize_key($label_key);
					$fixed_labels[$key] = $global_labels['label_text'][$index];
					// Store the color for this global label
					if (!empty($global_labels['label_color'][$index])) {
						$label_colors[$key] = $global_labels['label_color'][$index];
					}
				}
			}
		}
	}

	$custom_labels = $product->get_meta('_custom_labels', true) ?: [];

	echo '<div class="product-title__main-labels">';

	foreach ($fixed_labels as $key => $label) {
		$value = $product->get_meta('_' . $key);
		if ($value === 'yes') {
			// Check if this label has a custom color (indicates it's a global label)
			$inline_style = '';
			$extra_class = '';
			if (isset($label_colors[$key])) {
				$inline_style = ' style="background-color: ' . esc_attr($label_colors[$key]) . ';"';
				$extra_class = ' global_label';
			}
			echo '<span class="product-title__main-labels-items ' . esc_attr($key) . $extra_class . '"' . $inline_style . '>' . esc_html($label) . '</span>';
		}
	}

	foreach ($custom_labels as $custom_label) {
		$inline_style = 'background-color: ' . esc_attr($custom_label['color']) . ';';
		echo '<span class="product-title__main-labels-items custom-label" style="' . $inline_style . '">'
			. esc_html($custom_label['text']) . '</span>';
	}

	echo '</div>';
	?>
	<h1 class="product-title__main-title"><a><?= the_title() ?></a></h1>
	<span class="product-title__model"><?= get_post_meta(get_the_ID(), '_ishop_english_name', true) ?></span>
</div>