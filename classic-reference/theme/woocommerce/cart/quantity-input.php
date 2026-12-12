<?php
if (!defined('ABSPATH')) exit;

$product = $cart_item['data']; // Get product object safely
$min_value = apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product);
$max_value = apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product);
$step = apply_filters('woocommerce_quantity_input_step', 1, $product);
$input_value = $cart_item['quantity'];
?>

<div class="cart__product-item-count">
    <?php if ($product->is_sold_individually()) {
        $product_quantity = sprintf('1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key);
    } else { ?>
        <span class="plus button numBtn"><i class="icon-plus"></i></span>
        <input type="text" name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" class="qty" value="<?= $input_value ?>" max="<?= $max_value ?>" min="<?= $min_value ?>" step="<?= $step ?>" />
        <span class="min button numBtn"><i class="icon-minus"></i></span>
    <?php } ?>
</div>