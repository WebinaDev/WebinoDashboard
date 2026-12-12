<?php

/**
 * Order Downloads.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/order/order-downloads.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.3.0
 */

if (! defined('ABSPATH')) {
	exit;
}

$ishop_render_download_column = static function ($column_id, $download) {
	if (has_action('woocommerce_account_downloads_column_' . $column_id)) {
		do_action('woocommerce_account_downloads_column_' . $column_id, $download);
		return;
	}

	switch ($column_id) {
		case 'download-product':
			if ($download['product_url']) {
				echo '<a href="' . esc_url($download['product_url']) . '">' . esc_html($download['product_name']) . '</a>';
			} else {
				echo esc_html($download['product_name']);
			}
			break;
		case 'download-file':
			echo '<a href="' . esc_url($download['download_url']) . '" class="woocommerce-MyAccount-downloads-file button alt">' . esc_html($download['download_name']) . '</a>';
			break;
		case 'download-remaining':
			echo is_numeric($download['downloads_remaining']) ? esc_html($download['downloads_remaining']) : '&infin;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			break;
		case 'download-expires':
			if (! empty($download['access_expires'])) {
				echo '<time datetime="' . esc_attr(date('Y-m-d', strtotime($download['access_expires']))) . '" title="' . esc_attr(strtotime($download['access_expires'])) . '">' . esc_html(date_i18n(get_option('date_format'), strtotime($download['access_expires']))) . '</time>';
			} else {
				esc_html_e('Never', 'woocommerce');
			}
			break;
	}
};
?>
<?php if (is_account_page()) : ?>
	<div class="panel-downloads__list">
		<?php foreach ($downloads as $download) : ?>
			<article class="panel-download-card">
				<dl class="panel-download-card__details">
					<?php foreach (wc_get_account_downloads_columns() as $column_id => $column_name) : ?>
						<div class="panel-download-card__detail panel-download-card__detail--<?php echo esc_attr($column_id); ?>">
							<dt><?php echo esc_html($column_name); ?></dt>
							<dd><?php $ishop_render_download_column($column_id, $download); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</article>
		<?php endforeach; ?>
	</div>
<?php else : ?>
	<div class="container">
		<section class="woocommerce-order-downloads">
			<div class="panel__my-orders">
				<div class="panel__my-orders-title">
					<div class="panel__my-orders-title-right"><i class="icon-basket-panel"></i><span>دانلود</span></div>
					<div class="panel__my-orders-count"><span><?php echo $downloads ? esc_html(count($downloads)) : '0'; ?></span><em>فایل آماده دانلود</em></div>
				</div>
				<?php foreach ($downloads as $download) : ?>
					<div class="panel__dashboard-product-infos">
						<div class="panel__dashboard-product-infos-title">
							<ul>
								<?php foreach (wc_get_account_downloads_columns() as $column_id => $column_name) : ?>
									<li>
										<span><?php echo esc_html($column_name); ?></span>
										<?php if (has_action('woocommerce_account_downloads_column_' . $column_id)) : ?><em><?php endif; ?>
										<?php $ishop_render_download_column($column_id, $download); ?>
										<?php if (has_action('woocommerce_account_downloads_column_' . $column_id)) : ?></em><?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	</div>
<?php endif; ?>
