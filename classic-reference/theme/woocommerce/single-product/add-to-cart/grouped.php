<?php

/**
 * Grouped product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/grouped.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.2.0
 */

defined('ABSPATH') || exit;

global $product, $post;
?>

<div class="product-main-content__buy">
	<span class="product-main-content__buy-content">
		<div class="product-main-content__buy-content-bgshadow">
		</div>
		<?php
		if (ishop_theme_util::get_theme_option('single_product_warranty_text') != '') {
		?>
			<span class="product-main-content__buy-content-insurance-name">
				<span class="product-main-content__buy-content-insurance-name-text"><?= ishop_theme_util::get_theme_option('single_product_warranty_text') ?></span>
				<span class="product-main-content__buy-content-insurance-name-svg">
					<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
						<path d="M12.0976 2.90612C14.6778 5.48662 14.6323 9.6986 11.9676 12.2271C9.50426 14.5606 5.50711 14.5606 3.03732 12.2271C0.366044 9.6986 0.32054 5.48662 2.90732 2.90612C5.44211 0.364625 9.56277 0.364625 12.0976 2.90612Z" stroke="#3EB580" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						<path d="M9.99825 10.134C8.62037 11.434 6.38457 11.434 5.01318 10.134" stroke="#3EB580" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</span>
			</span>
		<?php
		}

		if (ishop_theme_util::get_theme_option('single_product_marketing_activity') == 1) {
			$fake_status = ishop_theme_util::get_theme_option('single_product_marketing_fake_activity') ? true : false;
			$marketing_info = get_product_sales_or_views(get_the_ID(), 'week', $fake_status, (int)ishop_theme_util::get_theme_option('single_product_marketing_fake_level'));
			if ($marketing_info['type'] == 'view') {
				$marketing_message = $marketing_info['view_count'] . '+' . '  بازدید در یک هفته اخیر';
			} elseif ($marketing_info['type'] == 'sold') {
				$marketing_message = $marketing_info['sold_count'] . '+' . '  فروش در هفته اخیر';
			} else {
				$marketing_message = 'محصول محبوب از دیدگاه کاربران';
			}
		?>
			<span class="product-main-content__buy-content-sales-per-week">
				<span class="product-main-content__buy-content-sales-per-week-img"><img src="<?= theme_assets ?>/img/fire.png" alt></span>
				<span class="product-main-content__buy-content-sales-per-week-text"><?= $marketing_message ?></span>
			</span>
		<?php
		}

		do_action('woocommerce_before_add_to_cart_form');
		?>

		<form class="cart grouped_form" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>

			<?php
			$quantites_required      = false;
			$previous_post           = $post;
			$grouped_product_columns = apply_filters(
				'woocommerce_grouped_product_columns',
				array(
					'label',
					'price',
					'quantity',
				),
				$product
			);
			$show_add_to_cart_button = false;

			do_action('woocommerce_grouped_product_list_before', $grouped_product_columns, $quantites_required, $product);

			echo '<div class="product-single--grouped-list">';

			foreach ($grouped_products as $grouped_product_child) {
				$post_object        = get_post($grouped_product_child->get_id());
				$quantites_required = $quantites_required || ($grouped_product_child->is_purchasable() && ! $grouped_product_child->has_options());
				$post               = $post_object; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata($post);

				if ($grouped_product_child->is_in_stock()) {
					$show_add_to_cart_button = true;
				}

				// Output columns for each product.

				echo '<div class="product-single--grouped-list--item">';

				foreach ($grouped_product_columns as $column_id) {

					do_action('woocommerce_grouped_product_list_before_' . $column_id, $grouped_product_child);

					switch ($column_id) {
						case 'quantity':
							ob_start();

							echo '<div class="product-single--grouped-list--item--quantity">';

							if (! $grouped_product_child->is_purchasable() || $grouped_product_child->has_options() || ! $grouped_product_child->is_in_stock()) {
								woocommerce_template_loop_add_to_cart();
							} elseif ($grouped_product_child->is_sold_individually()) {
								echo '<input type="checkbox" name="' . esc_attr('quantity[' . $grouped_product_child->get_id() . ']') . '" value="1" class="wc-grouped-product-add-to-cart-checkbox" id="' . esc_attr('quantity-' . $grouped_product_child->get_id()) . '" />';
								echo '<label for="' . esc_attr('quantity-' . $grouped_product_child->get_id()) . '" class="screen-reader-text">' . esc_html__('Buy one of this item', 'woocommerce') . '</label>';
							} else {
								do_action('woocommerce_before_add_to_cart_quantity');

								woocommerce_quantity_input(
									array(
										'input_name'  => 'quantity[' . $grouped_product_child->get_id() . ']',
										'input_value' => isset($_POST['quantity'][$grouped_product_child->get_id()]) ? wc_stock_amount(wc_clean(wp_unslash($_POST['quantity'][$grouped_product_child->get_id()]))) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
										'min_value'   => apply_filters('woocommerce_quantity_input_min', 0, $grouped_product_child),
										'max_value'   => apply_filters('woocommerce_quantity_input_max', $grouped_product_child->get_max_purchase_quantity(), $grouped_product_child),
										'placeholder' => '0',
									)
								);

								do_action('woocommerce_after_add_to_cart_quantity');
							}

							echo '</div>';

							$value = ob_get_clean();
							break;
						case 'label':

							$value = '<div class="product-single--grouped-list--item--label" data-id="' . esc_attr($grouped_product_child->get_id()) . '">';
							$value .= '<label for="product-' . esc_attr($grouped_product_child->get_id()) . '">';
							$value .= $grouped_product_child->is_visible() ? '<a href="' . esc_url(apply_filters('woocommerce_grouped_product_list_link', $grouped_product_child->get_permalink(), $grouped_product_child->get_id())) . '">' . $grouped_product_child->get_name() . '</a>' : $grouped_product_child->get_name();
							$value .= '</label>';
							$value .= '</div>';
							break;
						case 'price':
							$value = '<div class="product-single--grouped-list--item--price">';
							$value .= $grouped_product_child->get_price_html() . wc_get_stock_html($grouped_product_child);
							$value .= '</div>';
							break;
						default:
							$value = '';
							break;
					}

					echo apply_filters('woocommerce_grouped_product_list_column_' . $column_id, $value, $grouped_product_child); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

					do_action('woocommerce_grouped_product_list_after_' . $column_id, $grouped_product_child);
				}

				echo '</div>';
			}
			$post = $previous_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata($post);

			echo '</div>';

			do_action('woocommerce_grouped_product_list_after', $grouped_product_columns, $quantites_required, $product);
			?>

			<input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" />

			<?php if ($quantites_required && $show_add_to_cart_button) : ?>

				<?php do_action('woocommerce_before_add_to_cart_button'); ?>

				<button type="submit" class="product-main-content__buy-content-sold-out-add-to-cart <?php echo (ishop_theme_util::get_theme_option('ajax_add_to_cart_activity') == 1) ? 'single_add_to_cart_button' : '' ?> button alt<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>"><?php echo esc_html($product->single_add_to_cart_text()); ?></button>

				<?php do_action('woocommerce_after_add_to_cart_button'); ?>

			<?php endif; ?>
		</form>

		<?php do_action('woocommerce_after_add_to_cart_form'); ?>

		<div class="remodal product-added-to-cart-notif-wrapper" data-remodal-id="product-added-to-cart-notif">
			<button data-remodal-action="close" class="remodal-close"></button>
			<div class="single__modal_add-to-cart">
				<div class="single__modal_add-to-cart--image">
					<img src="<?= theme_assets ?>/img/add_to_cart_animation.gif" alt="" width="70px" height="70px">
				</div>
				<div class="single__modal_add-to-cart--title">
					کالا به سبد خرید اضافه شد
				</div>
				<div class="single__modal_add-to-cart--items">
					<div class="single__modal_add-to-cart--item">
						<?php the_post_thumbnail('thumbnail') ?>
						<p><?php the_title() ?></p>
					</div>
				</div>
				<div class="single__modal_add-to-cart--actions">
					<a href="<?= wc_get_cart_url() ?>">برو به سبد خرید</a>
				</div>
			</div>
		</div>

	</span>
</div>