<?php

/**
 * Single Product tabs
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/tabs/tabs.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.8.0
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Filter tabs and allow third parties to add their own.
 *
 * Each tab is an array containing title, callback and priority.
 *
 * @see woocommerce_default_product_tabs()
 */
$product_tabs = apply_filters('woocommerce_product_tabs', array());

if (!empty($product_tabs)) :

	$keys = array_keys($product_tabs);
	$first_key = reset($keys);
?>
	<div class="single-product-content-sections_title-fixed">
		<div class="vertical-slider-container">
			<div class="single-product-content-sections_title-fixed-arrows">
				<button class="slider-btn prev-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="34" height="35" viewBox="0 0 34 35" fill="none">
						<path d="M11.9993 19.1996L17.0001 14.2129L22.0009 19.1996" stroke="#CDD6E3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
				<div class="vertical-slider-seperator"></div>
				<button class="slider-btn next-btn">
					<svg xmlns="http://www.w3.org/2000/svg" width="34" height="35" viewBox="0 0 34 35" fill="none">
						<path d="M11.9993 15.0622L17.0001 20.0488L22.0009 15.0622" stroke="#CDD6E3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
			</div>
			<div class="slider-frame">
				<div class="slider-content">
					<?php
					foreach ($product_tabs as $key => $product_tab) :
					?>
						<div class="tab-title">
							<?php echo wp_kses_post(apply_filters('woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key)); ?>
						</div>
					<?php
					endforeach;
					?>
				</div>
			</div>
		</div>
		<div class="single-product-content-sections_title-fixed__controls">
			<ul>
				<?php
				foreach ($product_tabs as $key => $product_tab) :
				?>
					<li>
						<a href="#<?php echo $key ?>">
							<?php echo wp_kses_post(apply_filters('woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key)); ?>
						</a>
					</li>
				<?php
				endforeach;
				?>
			</ul>
		</div>
	</div>

<?php

	foreach ($product_tabs as $key => $product_tab) :

		if (isset($product_tab['callback'])) {
			echo '<section id="' . $key . '" class="woocommerce-product-section product-main-content-area-sections">';
			call_user_func($product_tab['callback'], $key, $product_tab);
			echo '</section>';
		}

	endforeach;

	do_action('woocommerce_product_after_tabs');

endif;

?>