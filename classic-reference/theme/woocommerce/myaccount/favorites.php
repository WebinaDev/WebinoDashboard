<?php

/**
 * My Orders - Deprecated
 *
 * @deprecated 2.6.0 this template file is no longer used. My Account shortcode uses orders.php.
 * @package WooCommerce/Templates
 */

defined('ABSPATH') || exit;

$favorites = getAllFavorites();

?>

<div class="panel-card panel-favorites">
    <div class="panel-card__header">
        <i class="icon-heart"></i>
        <span class="panel-card__title">علاقه مندی ها</span>
        <form class="panel-favorites__search" action="" onsubmit="return false;" role="search">
            <i class="icon-search" aria-hidden="true"></i>
            <label class="screen-reader-text" for="ishop-favorites-search">جستجو در علاقه‌مندی‌ها</label>
            <input id="ishop-favorites-search" type="search" placeholder="جستجو در علاقه‌مندی‌ها">
        </form>
        <div class="panel-card__actions">
            <button type="button" class="panel-btn panel-btn--danger favoriteDelete" aria-label="حذف همه علاقه‌مندی‌ها">
                <i class="icon-trash" aria-hidden="true"></i>
                <span>پاک کردن همه</span>
            </button>
        </div>
    </div>

    <?php if ($favorites && count($favorites) !== 0) {
        $currency_symbol = get_woocommerce_currency_symbol();
    ?>
        <div class="panel-favorites__grid">
            <?php foreach ($favorites as $index => $item) {
                $product_id = $item->product_id;
                $product = wc_get_product($product_id);
                if ($product) {
            ?>
                    <div class="panel-favorite-card">
                        <button type="button"
                                class="panel-favorite-card__remove favoriteBtn"
                                data-id="<?= esc_attr($product_id) ?>"
                                title="حذف از علاقه‌مندی‌ها"
                                aria-label="حذف <?= esc_attr(get_the_title($product_id)) ?> از علاقه‌مندی‌ها">
                            <i class="icon-trash" aria-hidden="true"></i>
                        </button>
                        <figure class="panel-favorite-card__image">
                            <a href="<?= get_the_permalink($product_id) ?>" title="<?= get_the_title($product_id) ?>">
                                <?php
                                $thumbnail_id = get_post_thumbnail_id($product_id);
                                echo wp_get_attachment_image($thumbnail_id, 'thumbnail', false, array('width' => '90'));
                                ?>
                            </a>
                        </figure>
                        <h2 class="panel-favorite-card__title">
                            <a href="<?= get_the_permalink($product_id) ?>" title="<?= get_the_title($product_id) ?>">
                                <?= get_the_title($product_id) ?>
                            </a>
                        </h2>
                        <div class="panel-favorite-card__footer">
                            <div class="panel-favorite-card__price">
                                <ins><?= number_format((float)$product->get_price(), 0) ?></ins>
                                <span><?= $currency_symbol ?></span>
                            </div>
                            <a href="<?= get_the_permalink($product_id) ?>" title="<?= get_the_title($product_id) ?>" class="panel-btn panel-btn--ghost panel-favorite-card__basket">
                                <i class="icon-basket22"></i>
                            </a>
                        </div>
                    </div>
            <?php
                }
            } ?>
        </div>
    <?php } else { ?>
        <div class="panel-empty"><i class="icon-heart"></i><span>هنوز محصولی را به لیست علاقه مندی ها اضافه نکرده اید</span></div>
    <?php } ?>

</div>
