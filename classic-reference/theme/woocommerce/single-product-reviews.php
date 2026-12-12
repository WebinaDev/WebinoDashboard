<?php

/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined('ABSPATH') || exit;

global $product;

if (!comments_open()) {
	return;
}

?>
<div class="product-reviews__wrapper">
	<h2 class="product-reviews__title">امتیاز و دیدگاه کاربران</h2>

	<div class="product-reviews__container">
		<div class="product-reviews__sidebar">
			<?php
			$ishop_get_product_comment_stats = ishop_get_product_comment_stats(get_the_ID());
			?>
			<div class="product-reviews__sidebar-info">
				<div class="product-reviews__sidebar-info--cover">
					<div class="product-reviews__sidebar-info-average">
						<span class="product-reviews__sidebar-info-average--number"><?= $ishop_get_product_comment_stats['average_rating'] ?></span>
						<span class="product-reviews__sidebar-info-average--stars">
							<?php
							if ($ishop_get_product_comment_stats['average_rating'] > 0) {
								for ($i = 1; $i <= 5; $i++) {
									if ($ishop_get_product_comment_stats['average_rating'] >= $i) {
							?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
											<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#DB9521" />
										</svg>
									<?php
									} else {
									?>
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
											<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
										</svg>
								<?php
									}
								}
							} else {
								?>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
									<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
								</svg>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
									<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
								</svg>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
									<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
								</svg>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
									<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
								</svg>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
									<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
								</svg>
							<?php
							}
							?>
						</span>
						<span class="product-reviews__sidebar-info-average--count">
							تعداد امتیازها <span><?= $ishop_get_product_comment_stats['all_comments'] ?></span>
						</span>
					</div>
					<div class="product-reviews__sidebar-info-ratings">
						<div class="product-reviews__sidebar-info-ratings--item product-reviews__sidebar-info-ratings--item--green">
							<div class="product-reviews__sidebar-info-ratings--item-head">
								<div>
									<svg xmlns="http://www.w3.org/2000/svg" width="8" height="9" viewBox="0 0 8 9" fill="none">
										<path d="M6.73438 1.6543L1.35305 7.03562" stroke="#00A049" stroke-width="2" stroke-linecap="round" />
										<ellipse cx="1.58466" cy="2.13446" rx="1.49481" ry="1.49481" fill="#00A049" />
										<ellipse cx="6.44012" cy="6.42938" rx="1.49481" ry="1.49481" fill="#00A049" />
									</svg>
									<span><?= $ishop_get_product_comment_stats['rating_4_5_percent'] ?></span>
									مثبت
								</div>
								<span><?= $ishop_get_product_comment_stats['rating_4_5'] ?> نفر</span>
							</div>
							<div class="product-reviews__sidebar-info-ratings--item-bar">
								<div class="product-reviews__sidebar-info-ratings--item-bar-thumb" style="width: <?= $ishop_get_product_comment_stats['rating_4_5_percent'] ?>%; background-color:#00A049"></div>
							</div>
						</div>
						<div class="product-reviews__sidebar-info-ratings--item product-reviews__sidebar-info-ratings--item--orange">
							<div class="product-reviews__sidebar-info-ratings--item-head">
								<div>
									<svg xmlns="http://www.w3.org/2000/svg" width="8" height="9" viewBox="0 0 8 9" fill="none">
										<path d="M6.73438 1.6543L1.35305 7.03562" stroke="#A2A73A" stroke-width="2" stroke-linecap="round" />
										<ellipse cx="1.58466" cy="2.13446" rx="1.49481" ry="1.49481" fill="#A2A73A" />
										<ellipse cx="6.44012" cy="6.42938" rx="1.49481" ry="1.49481" fill="#A2A73A" />
									</svg>
									<span><?= $ishop_get_product_comment_stats['rating_3_percent'] ?></span>
									بی طرف
								</div>
								<span><?= $ishop_get_product_comment_stats['rating_3'] ?> نفر</span>
							</div>
							<div class="product-reviews__sidebar-info-ratings--item-bar">
								<div class="product-reviews__sidebar-info-ratings--item-bar-thumb" style="width: <?= $ishop_get_product_comment_stats['rating_3_percent'] ?>%; background-color:#A2A73A"></div>
							</div>
						</div>
						<div class="product-reviews__sidebar-info-ratings--item product-reviews__sidebar-info-ratings--item--red">
							<div class="product-reviews__sidebar-info-ratings--item-head">
								<div>
									<svg xmlns="http://www.w3.org/2000/svg" width="8" height="9" viewBox="0 0 8 9" fill="none">
										<path d="M6.73438 1.6543L1.35305 7.03562" stroke="#EC9C1B" stroke-width="2" stroke-linecap="round" />
										<ellipse cx="1.58466" cy="2.13446" rx="1.49481" ry="1.49481" fill="#EC9C1B" />
										<ellipse cx="6.44012" cy="6.42938" rx="1.49481" ry="1.49481" fill="#EC9C1B" />
									</svg>
									<span><?= $ishop_get_product_comment_stats['rating_1_2_percent'] ?></span>
									منفی
								</div>
								<span><?= $ishop_get_product_comment_stats['rating_1_2'] ?> نفر</span>
							</div>
							<div class="product-reviews__sidebar-info-ratings--item-bar">
								<div class="product-reviews__sidebar-info-ratings--item-bar-thumb" style="width: <?= $ishop_get_product_comment_stats['rating_1_2_percent'] ?>%; background-color:#EC9C1B"></div>
							</div>
						</div>
					</div>
					<div class="product-reviews__sidebar-info-counters">
						<div class="product-reviews__sidebar-info-counter--item">
							<div class="product-reviews__sidebar-info-counter--item-number">
								<?= $ishop_get_product_comment_stats['all_comments'] ?>
							</div>
							<div class="product-reviews__sidebar-info-counter--item-title">
								دیــــدگاه<br>
								کــــل کالا
							</div>
						</div>
						<div class="product-reviews__sidebar-info-counter--seperator"></div>
						<div class="product-reviews__sidebar-info-counter--item">
							<div class="product-reviews__sidebar-info-counter--item-number">
								<?= $ishop_get_product_comment_stats['bought_comments'] ?>
							</div>
							<div class="product-reviews__sidebar-info-counter--item-title">
								دیــــدگاه<br>
								خریداران
							</div>
						</div>
						<div class="product-reviews__sidebar-info-counter--seperator"></div>
						<div class="product-reviews__sidebar-info-counter--item">
							<div class="product-reviews__sidebar-info-counter--item-number">
								<?= $ishop_get_product_comment_stats['not_bought_comments'] ?>
							</div>
							<div class="product-reviews__sidebar-info-counter--item-title">
								دیــــدگاه<br>
								کاربـــــران
							</div>
						</div>
					</div>
				</div>
				<div class="product-reviews__sidebar-info--bg-shadow">
					<svg xmlns="http://www.w3.org/2000/svg" width="295" height="520" viewBox="0 0 295 520" fill="none">
						<g opacity="0.4" filter="url(#filter0_f_536_4776)">
							<path d="M105.013 44.7078C109.325 24.1607 132.866 14.2838 150.548 25.6033L220.872 70.6232C228.539 75.531 233.562 83.6541 234.528 92.7053L274.375 466.018C276.384 484.836 260.679 500.79 241.831 499.079L47.5703 481.436C29.6959 479.812 17.237 462.962 20.9233 445.397L105.013 44.7078Z" fill="#E3E7F2" />
						</g>
						<defs>
							<filter id="filter0_f_536_4776" x="0.273438" y="0.845703" width="294.273" height="518.359" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
								<feFlood flood-opacity="0" result="BackgroundImageFix" />
								<feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
								<feGaussianBlur stdDeviation="10" result="effect1_foregroundBlur_536_4776" />
							</filter>
						</defs>
					</svg>
				</div>
			</div>

			<div class="remodal product-review-form-wrapper" data-remodal-id="product-review-form">
				<div class="single__modal_product-review-form">
					<?php
					if (get_option('comment_registration') !== "1" || (get_option('comment_registration') == "1" && is_user_logged_in())) {
						if (get_option('woocommerce_review_rating_verification_required') == "yes" && is_user_logged_in() && has_bought_item(get_the_ID())) {
					?>
							<div class="single__modal_review--head">
								<div class="single__modal_review--head-back">
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
										<path d="M10.1211 4.55664L14.2743 8.7098L10.1211 12.863" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M4.67578 8.71094L14.1606 8.71094" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</div>
								<div class="single__modal_review--head-info">
									<div>ثبت‌ امتیاز‌ و‌ دیدگاه</div>
									<p><?php the_title() ?></p>
								</div>
								<div class="single__modal_review--head-image">
									<?= get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
								</div>
							</div>
							<?php
							$order_with_product = get_user_specific_product_in_last_order(get_current_user_id(), get_the_ID());
							?>
							<div class="single__modal_review--rating-section">
								<div class="single__modal_review--bought-item">
									<div class="single__modal_review--bought-item-image">
										<?= get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
									</div>
									<div class="single__modal_review--bought-item-title"><?php the_title() ?></div>
									<div class="single__modal_review--bought-item-attributes">
										<?php
										if (isset($order_with_product['variation_attributes']) && is_array($order_with_product['variation_attributes'])) {
											foreach ($order_with_product['variation_attributes'] as $key => $order_variation_item) {
												$attr_term = get_attribute_term_by_slug($order_variation_item, $key);
												if (!$attr_term) {
													continue;
												}
										?>
												<span><?= $attr_term->name ?></span>
										<?php
											}
										}
										?>
										<span><?= ishop_jdate('d F Y', strtotime($order_with_product['order_date'])) ?></span>
										<input type="hidden" name="review-order-data" value="<?php echo htmlspecialchars(json_encode($order_with_product), ENT_QUOTES, 'UTF-8'); ?>">
									</div>
								</div>
								<div class="single__modal_review--rating">
									<div class="single__modal_review--rating-title">
										به این کـــالا چه امتـــــــیازی میدهید
									</div>
									<div class="single__modal_review--rating-options-wrapper">
										<div class="single__modal_review--rating-options">
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-5" value="5">
												<label for="rating-options-5">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													5
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-4" value="4">
												<label for="rating-options-4">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													4
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-3" value="3">
												<label for="rating-options-3">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													3
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-2" value="2">
												<label for="rating-options-2">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													2
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-1" value="1">
												<label for="rating-options-1">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													1
												</label>
											</div>
										</div>
									</div>
								</div>
								<div class="single__modal_review--submit-rating">
									<button type="button" disabled id="single__modal_review--submit-rating">ادامه</button>
								</div>
							</div>
							<div class="single__modal_review--main-section" style="display: none;">
								<div class="single__modal_review--bought-item-mini">
									<div class="single__modal_review--bought-item-mini-image">
										<?= get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
									</div>
									<div class="single__modal_review--bought-item-mini-info">
										<div class="single__modal_review--bought-item-mini-title"><?php the_title() ?></div>
										<div class="single__modal_review--bought-item-mini-attributes">
											<?php
											if (isset($order_with_product['variation_attributes']) && is_array($order_with_product['variation_attributes'])) {
												foreach ($order_with_product['variation_attributes'] as $key => $order_variation_item) {
													$attr_term = get_attribute_term_by_slug($order_variation_item, $key);
													if (!$attr_term) {
														continue;
													}
											?>
													<span><?= $attr_term->name ?></span>
											<?php
												}
											}
											?>
											<span><?= ishop_jdate('d F Y', strtotime($order_with_product['order_date'])) ?></span>
										</div>
									</div>
								</div>
								<div class="single__modal_review--submitted-rating">
									<span>امتیاز ثبت شده</span>
									<div class="single__modal_review--submitted-rating-items">
										<div class="single__modal_review--submitted-rating-item single__modal_review--submitted-rating-item--active">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>1</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>2</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>3</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>4</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>5</div>
										</div>
									</div>
								</div>
								<div class="single__modal_review--field-title">
									<input type="text" name="review-title" placeholder="عنوان دیدگاه را اینجا وارد نمایید">
								</div>
								<div class="single__modal_review--field-review">
									<div class="single__modal_review--field-review-type">
										<div class="single__modal_review--field-review-type-item">
											<input type="radio" name="review-type" id="knower" value="knower" checked>
											<label for="knower">ارسال با نام</label>
										</div>
										<div class="single__modal_review--field-review-type-item">
											<input type="radio" name="review-type" id="anonymous" value="anonymous">
											<label for="anonymous">ارسال ناشناس</label>
										</div>
									</div>
									<div class="single__modal_review--field-review-content">
										<div class="single__modal_review--field-review-content-type">
											<div class="single__modal_review--field-review-content-type-anonymous" style="display: none;">
												<img src="<?= theme_assets ?>/img/comment-icon.png" alt="">
												<span><?= ishop_theme_util::get_theme_option('ishop_user_defualt_title') ?></span>
											</div>
											<div class="single__modal_review--field-review-content-type-knower">
												<img src="<?= theme_assets ?>/img/comment-icon.png" alt="">
												<span><?= (get_user_meta(get_current_user_id(), 'billing_first_name', true) != false) ? get_user_meta(get_current_user_id(), 'billing_first_name', true) : 'نام شما' ?></span>
											</div>
										</div>
										<div class="single__modal_review--field-review-content-shape">
											<svg width="87" height="34" viewBox="0 0 87 34" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.835938 0.328516C19.5013 0.327637 86.1797 0.328516 86.1797 0.328516V33.2918V33.2918C86.1797 27.7892 81.719 23.3285 76.2164 23.3285H75.6457C75.6457 23.3285 72.7955 23.3285 49.1116 23.3285C25.4277 23.3285 34.459 0.328127 0.835938 0.328516Z" fill="white" />
											</svg>
										</div>
										<textarea name="review-content" placeholder="نظر خود را در مورد محصول بنویسید"></textarea>
										<div class="single__modal_review--field-review-content-notice">پیشنهاد می‌کنیم دیدگاهت رو کامل‌تر کنی</div>
									</div>
								</div>
								<?php
								$single_product_review_suggestion_activation = ishop_theme_util::get_theme_option('single_product_review_suggestion_activation');
								if ($single_product_review_suggestion_activation == 1) {
									$single_product_review_suggestions = ishop_theme_util::get_theme_option('single_product_review_suggestions');
									$single_product_review_suggestions_clean = is_array($single_product_review_suggestions) ? array_values(array_filter($single_product_review_suggestions, static fn($v) => trim($v) !== '')) : [];
									if (!empty($single_product_review_suggestions_clean)) {
								?>
										<div class="single__modal_review--ai-note">
											<p><?= $single_product_review_suggestions_clean[array_rand($single_product_review_suggestions_clean)] ?></p>
											<div class="single__modal_review--ai-note-title">
												<span>پیشنهادات</span>
												<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
													<path d="M2.88344 16.3235C3.54052 16.9806 4.60135 16.9806 5.25844 16.3235L15.5501 6.03188C16.2072 5.37479 16.2072 4.31396 15.5501 3.65688C14.893 2.99979 13.8322 2.99979 13.1751 3.65688L2.88344 13.9485C2.22635 14.6056 2.22635 15.6665 2.88344 16.3235Z" stroke="#AB7823" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M14.3711 7.21094L11.9961 4.83594" stroke="#AB7823" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M6.84375 2.02607L8.03125 1.67773L7.68292 2.86523L8.03125 4.05273L6.84375 3.7044L5.65625 4.05273L6.00458 2.86523L5.65625 1.67773L6.84375 2.02607Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M3.67578 6.77607L4.86328 6.42773L4.51495 7.61523L4.86328 8.80273L3.67578 8.4544L2.48828 8.80273L2.83661 7.61523L2.48828 6.42773L3.67578 6.77607Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M15.5508 10.7331L16.7383 10.3848L16.3899 11.5723L16.7383 12.7598L15.5508 12.4114L14.3633 12.7598L14.7116 11.5723L14.3633 10.3848L15.5508 10.7331Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
												</svg>
											</div>
										</div>
									<?php
									}
								}

								$product_review_image_upload_activity = ishop_theme_util::get_theme_option('product_review_image_upload_activity');
								if ($product_review_image_upload_activity == 1) {
									?>
									<div class="single__modal_review--uploads-wrapper">
										<div class="single__modal_review--uploads-main-button">
											<input type="file" id="upload-file" accept="image/jpeg,image/jpg,image/png,image/gif">
											<label for="upload-file">
												<span>افزودن عکس یا ویدیو</span>
												<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
													<path d="M7.83464 9.08919C8.75511 9.08919 9.5013 8.343 9.5013 7.42253C9.5013 6.50205 8.75511 5.75586 7.83464 5.75586C6.91416 5.75586 6.16797 6.50205 6.16797 7.42253C6.16797 8.343 6.91416 9.08919 7.83464 9.08919Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M11.1706 2.42188H7.83724C3.67057 2.42188 2.00391 4.08854 2.00391 8.25521V13.2552C2.00391 17.4219 3.67057 19.0885 7.83724 19.0885H12.8372C17.0039 19.0885 18.6706 17.4219 18.6706 13.2552V9.08854" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M13.4609 4.92188H18.0443" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
													<path d="M15.7539 7.21419V2.63086" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
													<path d="M2.5625 16.5477L6.67083 13.7893C7.32917 13.3477 8.27917 13.3977 8.87083 13.906L9.14583 14.1477C9.79583 14.706 10.8458 14.706 11.4958 14.1477L14.9625 11.1727C15.6125 10.6143 16.6625 10.6143 17.3125 11.1727L18.6708 12.3393" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
												</svg>
											</label>
										</div>
										<div class="single__modal_review--uploads-preview" style="display: none;">
											<div class="single__modal_review--uploads-more-button">
												<input type="file" id="more-file" accept="image/jpeg,image/jpg,image/png,image/gif">
												<label for="more-file">
													<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
														<path d="M7.04557 7.52474C7.82798 7.52474 8.46224 6.89048 8.46224 6.10807C8.46224 5.32567 7.82798 4.69141 7.04557 4.69141C6.26317 4.69141 5.62891 5.32567 5.62891 6.10807C5.62891 6.89048 6.26317 7.52474 7.04557 7.52474Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M9.88151 1.85742H7.04818C3.50651 1.85742 2.08984 3.27409 2.08984 6.81575V11.0658C2.08984 14.6074 3.50651 16.0241 7.04818 16.0241H11.2982C14.8398 16.0241 16.2565 14.6074 16.2565 11.0658V7.52409" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.8281 3.98242H15.724" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
														<path d="M13.7773 5.93099V2.03516" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
														<path d="M2.5625 13.8641L6.05458 11.5196C6.61417 11.1441 7.42167 11.1866 7.92458 11.6187L8.15833 11.8241C8.71083 12.2987 9.60333 12.2987 10.1558 11.8241L13.1025 9.29539C13.655 8.82081 14.5475 8.82081 15.1 9.29539L16.2546 10.2871" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
													<span>انتخاب</span>
												</label>
											</div>

										</div>
									</div>
								<?php
								}
								?>

								<?php
								$product_review_voice_upload_activity = ishop_theme_util::get_theme_option('product_review_voice_upload_activity');
								if ($product_review_voice_upload_activity == 1) {
								?>
									<div class="single__modal_review--voice-wrapper">
										<p>برای‌ ضبط‌ نظرتان دکمه زیر را بگیرید‌ و‌ نگه‌ دارید</p>
										<div class="single__modal_review--voice-wave" id="single__modal_review--voice-wave--wavesurfer"></div>
									</div>
								<?php
								}
								?>


								<div class="single__modal_review--submit-main">
									<?php
									if ($product_review_voice_upload_activity == 1) {
									?>
										<div class="single__modal_review--voice-button">
											<button type="button" id="single__modal_review--voice-button">
												<div class="single__modal_review--voice-button--stop">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M3.68359 9.73784V7.06784C3.68359 3.75284 6.03109 2.39534 8.90359 4.05284L11.2211 5.38784L13.5386 6.72284C16.4111 8.38034 16.4111 11.0953 13.5386 12.7528L11.2211 14.0878L8.90359 15.4228C6.03109 17.0803 3.68359 15.7228 3.68359 12.4078V9.73784Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</div>
												<div class="single__modal_review--voice-button--recording" style="display: none;">
													<svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
														<path d="M12.6836 15.5C14.8936 15.5 16.6836 13.71 16.6836 11.5V6C16.6836 3.79 14.8936 2 12.6836 2C10.4736 2 8.68359 3.79 8.68359 6V11.5C8.68359 13.71 10.4736 15.5 12.6836 15.5Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M5.03516 9.65039V11.3504C5.03516 15.5704 8.46516 19.0004 12.6852 19.0004C16.9052 19.0004 20.3352 15.5704 20.3352 11.3504V9.65039" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.293 6.42914C12.193 6.09914 13.173 6.09914 14.073 6.42914" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.8828 8.55031C12.4128 8.41031 12.9628 8.41031 13.4928 8.55031" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M12.6836 19V22" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</div>
											</button>
											<input type="hidden" id="single__modal_review--voice-file">
										</div>
									<?php
									}
									?>
									<div class="single__modal_review--submit-main--submit">
										<button type="button" id="single__modal_review--submit-main">ادامه و ثبت دیدگاه</button>
									</div>
								</div>
							</div>
							<div class="single__modal_review--proscons-section" style="display: none;">
								<div class="single__modal_review--pros">
									<div class="single__modal_review--proscons-title">
										<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1.83594 5.95448L5.8451 9.96365L13.8776 1.94531" stroke="#17C76F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>نکات مثبت محصول</span>
									</div>
									<div class="single__modal_review--pros-main" id="pros-container">
									</div>
									<div class="single__modal_review--pros-add" id="add-pros">
										<svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1 5.67578H9" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
											<path d="M5 9.67578V1.67578" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>افزودن بیشتر</span>
									</div>
								</div>
								<div class="single__modal_review--cons">
									<div class="single__modal_review--proscons-title">
										<svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M11.4414 10.7227L2.27343 1.55469" stroke="white" stroke-width="3" stroke-linecap="round" />
											<path d="M11.4414 10.7227L2.27343 1.55469" stroke="#FF5858" stroke-width="3" stroke-linecap="round" />
											<path d="M2.26953 10.7227L11.4375 1.55469" stroke="white" stroke-width="3" stroke-linecap="round" />
											<path d="M2.26953 10.7227L11.4375 1.55469" stroke="#FF5858" stroke-width="3" stroke-linecap="round" />
										</svg>
										<span>نکات منفی محصول</span>
									</div>
									<div class="single__modal_review--cons-main" id="cons-container">
									</div>
									<div class="single__modal_review--cons-add" id="add-cons">
										<svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1 5.67578H9" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
											<path d="M5 9.67578V1.67578" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>افزودن بیشتر</span>
									</div>
								</div>
								<div class="single__modal_review--submit-proscons">
									<input type="hidden" name="product-review-id" value="<?= get_the_ID() ?>">
									<button type="button" id="single__modal_review--submit-proscons">ثبت نهایی</button>
								</div>
							</div>
							<div class="single__modal_review--submitted-section" style="display: none;">
								<div class="single__modal_review--submitted-image">
									<img src="<?= theme_assets ?>/img/comment-submitted.png" alt="">
								</div>
								<div class="single__modal_review--submitted-title">
									<p><span><?= (get_user_meta(get_current_user_id(), 'billing_first_name', true) != false) ? get_user_meta(get_current_user_id(), 'billing_first_name', true) : 'کاربر' ?></span> عزیز <br>از مشارکتتان ممنونیم</p>
								</div>
								<div class="single__modal_review--submitted-description">
									<p>دیدگاه شما با موفقیت ثبت و پس از تایید ، منتشر و نمایش داده خواهد شد و با نوشتن این دیــدگاه کمک بزرگی به دیگران در انتخاب محصـــــول کردید.</p>
								</div>
								<div class="single__modal_review--submitted-exit">
									<button type="button">بازگشت</button>
								</div>
							</div>
						<?php
						} elseif (get_option('woocommerce_review_rating_verification_required') == "no") {
						?>
							<div class="single__modal_review--head">
								<div class="single__modal_review--head-back">
									<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
										<path d="M10.1211 4.55664L14.2743 8.7098L10.1211 12.863" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
										<path d="M4.67578 8.71094L14.1606 8.71094" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</div>
								<div class="single__modal_review--head-info">
									<div>ثبت‌ امتیاز‌ و‌ دیدگاه</div>
									<p><?php the_title() ?></p>
								</div>
								<div class="single__modal_review--head-image">
									<?= get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
								</div>
							</div>
							<div class="single__modal_review--rating-section">
								<div class="single__modal_review--bought-item">
									<div class="single__modal_review--bought-item-image">
										<?= get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
									</div>
									<div class="single__modal_review--bought-item-title"><?php the_title() ?></div>
								</div>
								<div class="single__modal_review--rating">
									<div class="single__modal_review--rating-title">
										به این کـــالا چه امتـــــــیازی میدهید
									</div>
									<div class="single__modal_review--rating-options-wrapper">
										<div class="single__modal_review--rating-options">
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-5" value="5">
												<label for="rating-options-5">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													5
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-4" value="4">
												<label for="rating-options-4">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													4
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-3" value="3">
												<label for="rating-options-3">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													3
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-2" value="2">
												<label for="rating-options-2">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													2
												</label>
											</div>
											<div class="single__modal_review--rating-options-item">
												<input type="radio" name="product-rating" id="rating-options-1" value="1">
												<label for="rating-options-1">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M8.31499 1.31325L6.72335 4.51788C6.50887 4.96107 5.93317 5.38154 5.44777 5.47245L2.56926 5.94974C0.729275 6.25656 0.300322 7.59751 1.62105 8.93846L3.86741 11.1999C4.23993 11.5749 4.4544 12.3135 4.33023 12.8477L3.6868 15.6432C3.17883 17.8478 4.35281 18.7114 6.2831 17.5523L8.981 15.9386C9.4664 15.6432 10.2792 15.6432 10.7645 15.9386L13.4624 17.5523C15.3927 18.7001 16.5667 17.8478 16.0587 15.6432L15.4153 12.8477C15.3137 12.3022 15.5282 11.5635 15.9007 11.1885L18.1471 8.92709C19.4678 7.59751 19.0389 6.25656 17.1989 5.93837L14.3204 5.46109C13.835 5.38154 13.2593 4.94971 13.0448 4.50652L11.4531 1.30188C10.5839 -0.425434 9.18419 -0.425434 8.31499 1.31325Z" fill="#DB9521" />
													</svg>
													1
												</label>
											</div>
										</div>
									</div>
								</div>
								<div class="single__modal_review--submit-rating">
									<button type="button" disabled id="single__modal_review--submit-rating">ادامه</button>
								</div>
							</div>
							<div class="single__modal_review--main-section" style="display: none;">
								<div class="single__modal_review--submitted-rating">
									<span>امتیاز ثبت شده</span>
									<div class="single__modal_review--submitted-rating-items">
										<div class="single__modal_review--submitted-rating-item single__modal_review--submitted-rating-item--active">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>1</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>2</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>3</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>4</div>
										</div>
										<div class="single__modal_review--submitted-rating-item">
											<svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
												<path d="M4.73425 0.940482L3.77808 2.86564C3.64923 3.13189 3.30338 3.38448 3.01178 3.43909L1.28254 3.72582C0.177182 3.91014 -0.0805092 4.71571 0.712908 5.52127L2.0624 6.8798C2.28618 7.10509 2.41503 7.54883 2.34043 7.86969L1.95389 9.54909C1.64873 10.8735 2.35399 11.3923 3.5136 10.696L5.13435 9.72658C5.42594 9.54909 5.9142 9.54909 6.2058 9.72658L7.82654 10.696C8.98615 11.3855 9.69141 10.8735 9.38625 9.54909L8.99971 7.86969C8.93868 7.542 9.06753 7.09826 9.29131 6.87298L10.6408 5.51444C11.4342 4.71571 11.1765 3.91014 10.0712 3.71899L8.34192 3.43227C8.05033 3.38448 7.70448 3.12506 7.57563 2.85881L6.61946 0.933655C6.0973 -0.10402 5.25641 -0.10402 4.73425 0.940482Z" fill="#DB9521" />
											</svg>
											<div>5</div>
										</div>
									</div>
								</div>
								<div class="single__modal_review--field-title">
									<input type="text" name="review-title" placeholder="عنوان دیدگاه را اینجا وارد نمایید">
								</div>
								<div class="single__modal_review--field-review">
									<div class="single__modal_review--field-review-type">
										<div class="single__modal_review--field-review-type-item">
											<input type="radio" name="review-type" id="knower" value="knower" checked>
											<label for="knower">ارسال با نام</label>
										</div>
										<div class="single__modal_review--field-review-type-item">
											<input type="radio" name="review-type" id="anonymous" value="anonymous">
											<label for="anonymous">ارسال ناشناس</label>
										</div>
									</div>
									<div class="single__modal_review--field-review-content">
										<div class="single__modal_review--field-review-content-type">
											<div class="single__modal_review--field-review-content-type-anonymous" style="display: none;">
												<img src="<?= theme_assets ?>/img/comment-icon.png" alt="">
												<span><?= ishop_theme_util::get_theme_option('ishop_user_defualt_title') ?></span>
											</div>
											<div class="single__modal_review--field-review-content-type-knower">
												<img src="<?= theme_assets ?>/img/comment-icon.png" alt="">
												<span><?= (get_user_meta(get_current_user_id(), 'billing_first_name', true) != false) ? get_user_meta(get_current_user_id(), 'billing_first_name', true) : 'نام شما' ?></span>
											</div>
										</div>
										<div class="single__modal_review--field-review-content-shape">
											<svg width="87" height="34" viewBox="0 0 87 34" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.835938 0.328516C19.5013 0.327637 86.1797 0.328516 86.1797 0.328516V33.2918V33.2918C86.1797 27.7892 81.719 23.3285 76.2164 23.3285H75.6457C75.6457 23.3285 72.7955 23.3285 49.1116 23.3285C25.4277 23.3285 34.459 0.328127 0.835938 0.328516Z" fill="white" />
											</svg>
										</div>
										<textarea name="review-content" placeholder="نظر خود را در مورد محصول بنویسید"></textarea>
										<div class="single__modal_review--field-review-content-notice">پیشنهاد می‌کنیم دیدگاهت رو کامل‌تر کنی</div>
									</div>
								</div>
								<?php
								$single_product_review_suggestion_activation = ishop_theme_util::get_theme_option('single_product_review_suggestion_activation');
								if ($single_product_review_suggestion_activation == 1) {
									$single_product_review_suggestions = ishop_theme_util::get_theme_option('single_product_review_suggestions');
									$single_product_review_suggestions_clean = is_array($single_product_review_suggestions) ? array_values(array_filter($single_product_review_suggestions, static fn($v) => trim($v) !== '')) : [];
									if (!empty($single_product_review_suggestions_clean)) {
								?>
										<div class="single__modal_review--ai-note">
											<p><?= $single_product_review_suggestions_clean[array_rand($single_product_review_suggestions_clean)] ?></p>
											<div class="single__modal_review--ai-note-title">
												<span>پیشنهادات</span>
												<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
													<path d="M2.88344 16.3235C3.54052 16.9806 4.60135 16.9806 5.25844 16.3235L15.5501 6.03188C16.2072 5.37479 16.2072 4.31396 15.5501 3.65688C14.893 2.99979 13.8322 2.99979 13.1751 3.65688L2.88344 13.9485C2.22635 14.6056 2.22635 15.6665 2.88344 16.3235Z" stroke="#AB7823" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M14.3711 7.21094L11.9961 4.83594" stroke="#AB7823" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M6.84375 2.02607L8.03125 1.67773L7.68292 2.86523L8.03125 4.05273L6.84375 3.7044L5.65625 4.05273L6.00458 2.86523L5.65625 1.67773L6.84375 2.02607Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M3.67578 6.77607L4.86328 6.42773L4.51495 7.61523L4.86328 8.80273L3.67578 8.4544L2.48828 8.80273L2.83661 7.61523L2.48828 6.42773L3.67578 6.77607Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M15.5508 10.7331L16.7383 10.3848L16.3899 11.5723L16.7383 12.7598L15.5508 12.4114L14.3633 12.7598L14.7116 11.5723L14.3633 10.3848L15.5508 10.7331Z" stroke="#AB7823" stroke-linecap="round" stroke-linejoin="round" />
												</svg>
											</div>
										</div>
									<?php
									}
								}

								$product_review_image_upload_activity = ishop_theme_util::get_theme_option('product_review_image_upload_activity');
								if ($product_review_image_upload_activity == 1) {
									?>
									<div class="single__modal_review--uploads-wrapper">
										<div class="single__modal_review--uploads-main-button">
											<input type="file" id="upload-file" accept="image/jpeg,image/jpg,image/png,image/gif">
											<label for="upload-file">
												<span>افزودن عکس یا ویدیو</span>
												<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
													<path d="M7.83464 9.08919C8.75511 9.08919 9.5013 8.343 9.5013 7.42253C9.5013 6.50205 8.75511 5.75586 7.83464 5.75586C6.91416 5.75586 6.16797 6.50205 6.16797 7.42253C6.16797 8.343 6.91416 9.08919 7.83464 9.08919Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M11.1706 2.42188H7.83724C3.67057 2.42188 2.00391 4.08854 2.00391 8.25521V13.2552C2.00391 17.4219 3.67057 19.0885 7.83724 19.0885H12.8372C17.0039 19.0885 18.6706 17.4219 18.6706 13.2552V9.08854" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													<path d="M13.4609 4.92188H18.0443" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
													<path d="M15.7539 7.21419V2.63086" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
													<path d="M2.5625 16.5477L6.67083 13.7893C7.32917 13.3477 8.27917 13.3977 8.87083 13.906L9.14583 14.1477C9.79583 14.706 10.8458 14.706 11.4958 14.1477L14.9625 11.1727C15.6125 10.6143 16.6625 10.6143 17.3125 11.1727L18.6708 12.3393" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
												</svg>
											</label>
										</div>
										<div class="single__modal_review--uploads-preview" style="display: none;">
											<div class="single__modal_review--uploads-more-button">
												<input type="file" id="more-file" accept="image/jpeg,image/jpg,image/png,image/gif">
												<label for="more-file">
													<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
														<path d="M7.04557 7.52474C7.82798 7.52474 8.46224 6.89048 8.46224 6.10807C8.46224 5.32567 7.82798 4.69141 7.04557 4.69141C6.26317 4.69141 5.62891 5.32567 5.62891 6.10807C5.62891 6.89048 6.26317 7.52474 7.04557 7.52474Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M9.88151 1.85742H7.04818C3.50651 1.85742 2.08984 3.27409 2.08984 6.81575V11.0658C2.08984 14.6074 3.50651 16.0241 7.04818 16.0241H11.2982C14.8398 16.0241 16.2565 14.6074 16.2565 11.0658V7.52409" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.8281 3.98242H15.724" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
														<path d="M13.7773 5.93099V2.03516" stroke="#021959" stroke-width="1.3" stroke-linecap="round" />
														<path d="M2.5625 13.8641L6.05458 11.5196C6.61417 11.1441 7.42167 11.1866 7.92458 11.6187L8.15833 11.8241C8.71083 12.2987 9.60333 12.2987 10.1558 11.8241L13.1025 9.29539C13.655 8.82081 14.5475 8.82081 15.1 9.29539L16.2546 10.2871" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
													<span>انتخاب</span>
												</label>
											</div>

										</div>
									</div>
								<?php
								}
								?>

								<?php
								$product_review_voice_upload_activity = ishop_theme_util::get_theme_option('product_review_voice_upload_activity');
								if ($product_review_voice_upload_activity == 1) {
								?>
									<div class="single__modal_review--voice-wrapper">
										<p>برای‌ ضبط‌ نظرتان دکمه زیر را بگیرید‌ و‌ نگه‌ دارید</p>
										<div class="single__modal_review--voice-wave" id="single__modal_review--voice-wave--wavesurfer"></div>
									</div>
								<?php
								}
								?>


								<div class="single__modal_review--submit-main">
									<?php
									if ($product_review_voice_upload_activity == 1) {
									?>
										<div class="single__modal_review--voice-button">
											<button type="button" id="single__modal_review--voice-button">
												<div class="single__modal_review--voice-button--stop">
													<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
														<path d="M3.68359 9.73784V7.06784C3.68359 3.75284 6.03109 2.39534 8.90359 4.05284L11.2211 5.38784L13.5386 6.72284C16.4111 8.38034 16.4111 11.0953 13.5386 12.7528L11.2211 14.0878L8.90359 15.4228C6.03109 17.0803 3.68359 15.7228 3.68359 12.4078V9.73784Z" stroke="#021959" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</div>
												<div class="single__modal_review--voice-button--recording" style="display: none;">
													<svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
														<path d="M12.6836 15.5C14.8936 15.5 16.6836 13.71 16.6836 11.5V6C16.6836 3.79 14.8936 2 12.6836 2C10.4736 2 8.68359 3.79 8.68359 6V11.5C8.68359 13.71 10.4736 15.5 12.6836 15.5Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M5.03516 9.65039V11.3504C5.03516 15.5704 8.46516 19.0004 12.6852 19.0004C16.9052 19.0004 20.3352 15.5704 20.3352 11.3504V9.65039" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.293 6.42914C12.193 6.09914 13.173 6.09914 14.073 6.42914" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M11.8828 8.55031C12.4128 8.41031 12.9628 8.41031 13.4928 8.55031" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M12.6836 19V22" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</div>
											</button>
											<input type="hidden" id="single__modal_review--voice-file">
										</div>
									<?php
									}
									?>
									<div class="single__modal_review--submit-main--submit">
										<button type="button" id="single__modal_review--submit-main">ادامه و ثبت دیدگاه</button>
									</div>
								</div>
							</div>
							<div class="single__modal_review--proscons-section" style="display: none;">
								<div class="single__modal_review--pros">
									<div class="single__modal_review--proscons-title">
										<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1.83594 5.95448L5.8451 9.96365L13.8776 1.94531" stroke="#17C76F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>نکات مثبت محصول</span>
									</div>
									<div class="single__modal_review--pros-main" id="pros-container">
									</div>
									<div class="single__modal_review--pros-add" id="add-pros">
										<svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1 5.67578H9" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
											<path d="M5 9.67578V1.67578" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>افزودن بیشتر</span>
									</div>
								</div>
								<div class="single__modal_review--cons">
									<div class="single__modal_review--proscons-title">
										<svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M11.4414 10.7227L2.27343 1.55469" stroke="white" stroke-width="3" stroke-linecap="round" />
											<path d="M11.4414 10.7227L2.27343 1.55469" stroke="#FF5858" stroke-width="3" stroke-linecap="round" />
											<path d="M2.26953 10.7227L11.4375 1.55469" stroke="white" stroke-width="3" stroke-linecap="round" />
											<path d="M2.26953 10.7227L11.4375 1.55469" stroke="#FF5858" stroke-width="3" stroke-linecap="round" />
										</svg>
										<span>نکات منفی محصول</span>
									</div>
									<div class="single__modal_review--cons-main" id="cons-container">
									</div>
									<div class="single__modal_review--cons-add" id="add-cons">
										<svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M1 5.67578H9" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
											<path d="M5 9.67578V1.67578" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>افزودن بیشتر</span>
									</div>
								</div>
								<div class="single__modal_review--submit-proscons">
									<input type="hidden" name="product-review-id" value="<?= get_the_ID() ?>">
									<button type="button" id="single__modal_review--submit-proscons">ثبت نهایی</button>
								</div>
							</div>
							<div class="single__modal_review--submitted-section" style="display: none;">
								<div class="single__modal_review--submitted-image">
									<img src="<?= theme_assets ?>/img/comment-submitted.png" alt="">
								</div>
								<div class="single__modal_review--submitted-title">
									<p><span><?= (get_user_meta(get_current_user_id(), 'billing_first_name', true) != false) ? get_user_meta(get_current_user_id(), 'billing_first_name', true) : 'کاربر' ?></span> عزیز <br>از مشارکتتان ممنونیم</p>
								</div>
								<div class="single__modal_review--submitted-description">
									<p>دیدگاه شما با موفقیت ثبت و پس از تایید ، منتشر و نمایش داده خواهد شد و با نوشتن این دیــدگاه کمک بزرگی به دیگران در انتخاب محصـــــول کردید.</p>
								</div>
								<div class="single__modal_review--submitted-exit">
									<button type="button">بازگشت</button>
								</div>
							</div>
						<?php
						} else {
						?>
							<div class="single__modal_review--cta-section">
								<p>برای ثبت دیدگاه باید محصول مورد نظر را خریداری کرده باشید</p>
								<button type="button" id="single__modal_review--cta--buy">خرید محصول</button>
							</div>
						<?php
						}
					} else {
						if (ishop_theme_util::get_theme_option('login_custom_url_activation') == 1) {
							$login_url = ishop_theme_util::get_theme_option('login_custom_url');
							if ($login_url && $login_url != '') {
								$login_url = ishop_theme_util::get_theme_option('login_custom_url');
							} else {
								$login_url = site_url . 'my-account';
							}
						} else {
							$login_url = site_url . 'my-account';
						}
						?>
						<div class="single__modal_review--cta-section">
							<p>برای ثبت دیدگاه باید وارد حساب کاربری خود شوید</p>
							<a href="<?= $login_url ?>">ورود به حساب کاربری</a>
						</div>
					<?php
					}
					?>
				</div>
			</div>

			<div class="product-reviews__sidebar-add-comment">
				<div class="product-reviews__sidebar-add-comment--button" data-remodal-target="product-review-form">
					<div class="product-reviews__sidebar-add-comment--button-text">
						ثبـــــت‌دیدگاه
						<span><?= (is_user_logged_in() && has_bought_item(get_the_ID())) ? 'به‌عنوان ‌خریدار‌این‌ محصول' : 'به‌عنوان کاربر' ?></span>
					</div>
					<div class="product-reviews__sidebar-add-comment--button-icon">
						<svg width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="5.5" y="0.71582" width="23" height="23" stroke="url(#paint0_linear_536_4765)" stroke-opacity="0.4" />
							<path d="M21.8875 3.10717L13.2629 11.7318C12.9346 12.0601 12.6062 12.7059 12.5405 13.1765L12.0699 16.4709C11.8948 17.6639 12.7376 18.4957 13.9306 18.3315L17.225 17.8609C17.6847 17.7952 18.3304 17.4669 18.6697 17.1385L27.2943 8.51396C28.7828 7.02545 29.4833 5.29615 27.2943 3.10717C25.1053 0.918187 23.376 1.61866 21.8875 3.10717Z" stroke="#122763" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M17.2031 1.71582L1.8418 1.71582" stroke="#122763" stroke-width="2" stroke-linecap="round" />
							<path d="M13.375 5.68457L1.84375 5.68457" stroke="#122763" stroke-width="2" stroke-linecap="round" />
							<path d="M9.52344 9.80957L1.84277 9.80957" stroke="#122763" stroke-width="2" stroke-linecap="round" />
							<path d="M7.75 13.9658H1.84375" stroke="#122763" stroke-width="2" stroke-linecap="round" />
							<path d="M7.75 18.0283H1.84375" stroke="#122763" stroke-width="2" stroke-linecap="round" />
							<defs>
								<linearGradient id="paint0_linear_536_4765" x1="17" y1="0.21582" x2="17" y2="24.2158" gradientUnits="userSpaceOnUse">
									<stop stop-color="#DFE4EB" />
									<stop offset="1" stop-color="white" />
								</linearGradient>
							</defs>
						</svg>
					</div>
				</div>
				<p>شمـا هـم دربـاره ایـن کــالا دیــدگاه ثبــت کنید، بــا ثبــت‌دیـدگاه بر روی کالاهای خریداری شده ۵ امتیاز دریافت کنید.</p>
			</div>
		</div>
		<div class="product-reviews__content">
			<?php
			$comment_args = array(
				'post_id'    => get_the_ID(),
				'status'     => 'approve',
				'type'       => 'review',
				'orderby'    => 'comment_date',
				'order'      => 'DESC',
				'number'     => 6,
			);

			$comments = get_comments($comment_args);

			$count_args = $comment_args;
			unset($count_args['number']);
			$count_args['count'] = true;
			$total_comments = (int) get_comments($count_args);

			if (!empty($comments)) {
			?>
				<div class="product-reviews__content-head">
					<div class="product-reviews__content-head-title">مرتب‌ سازی‌ بر‌اساس</div>
					<div class="product-reviews__content-head-sort">
						<input type="hidden" name="comments-product-id" value="<?= get_the_ID() ?>">
						<input type="hidden" name="comments-page-number" value="1">
						<div class="product-reviews__content-head-sort-item">
							<input type="radio" name="comments-order" id="comments-order--newest" value="newest" checked>
							<label for="comments-order--newest">جدیدترین</label>
						</div>
						<div class="product-reviews__content-head-sort-item">
							<input type="radio" name="comments-order" id="comments-order--buyers-only" value="buyers-only">
							<label for="comments-order--buyers-only">فقط‌ خریداران‌</label>
						</div>
						<div class="product-reviews__content-head-sort-item">
							<input type="radio" name="comments-order" id="comments-order--most-liked" value="most-liked">
							<label for="comments-order--most-liked">مفیدترین</label>
						</div>
						<div class="product-reviews__content-head-sort-item">
							<input type="radio" name="comments-order" id="comments-order--image-included" value="image-included">
							<label for="comments-order--image-included">دارای‌ عکس</label>
						</div>
						<div class="product-reviews__content-head-sort-item">
							<input type="radio" name="comments-order" id="comments-order--voice-included" value="voice-included">
							<label for="comments-order--voice-included">دارای‌ صوت</label>
						</div>
					</div>
				</div>
				<?php
				$ishop_ai_review_summary = get_post_meta(get_the_ID(), 'ishop_ai_review_summary', true);
				if ($ishop_ai_review_summary != '' && $ishop_ai_review_summary != false) {
				?>
					<div class="product-reviews__content-comments-ai" id="ai_review">
						<div class="product-reviews__content-comments-ai-title">
							<img src="<?= theme_assets ?>/img/aisign.gif" alt="">
							<div class="product-reviews__content-comments-ai-title-texts">
								<div class="product-reviews__content-comments-ai-title-texts--head">خلاصه دیدگاه‌های خریدران</div>
								<div class="product-reviews__content-comments-ai-title-texts--subhead">تولید شده با هوش مصنوعی</div>
							</div>
						</div>
						<div class="product-reviews__content-comments-ai-content">
							<p><?= $ishop_ai_review_summary ?></p>
						</div>
					</div>
				<?php
				}
				?>

				<div class="product-reviews__content-comments">
					<?php
					foreach ($comments as $comment) {
						$comment_like = get_comment_meta($comment->comment_ID, '_like_count', true);
						$comment_dislike = get_comment_meta($comment->comment_ID, '_dislike_count', true);
						$comment_rating = get_comment_meta($comment->comment_ID, 'rating', true);
						$order_data = get_comment_meta($comment->comment_ID, 'order_data', true);
						$comment_title = get_comment_meta($comment->comment_ID, 'title', true);
						$comment_pros = unserialize(get_comment_meta($comment->comment_ID, 'pros', true));
						$comment_cons = unserialize(get_comment_meta($comment->comment_ID, 'cons', true));
						$voice_file = get_comment_meta($comment->comment_ID, 'voice_file', true);
						$uploads = unserialize(get_comment_meta($comment->comment_ID, 'uploads', true));
					?>
						<div class="product-reviews__content-item">
							<div class="product-reviews__content-item-head">
								<div class="product-reviews__content-item-head-info">
									<div class="product-reviews__content-item-head-info-name"><?= $comment->comment_author ?><?= ($order_data != false) ? '<span>خریدار</span>' : '' ?></div>
									<div class="product-reviews__content-item-head-info-detail">
										<?php
										if ($comment_rating && $comment_rating != false) {
										?>
											<div class="product-reviews__content-item-head-info-detail--rating">
												<?php
												for ($i = 1; $i <= 5; $i++) {
													if ((int)$comment_rating >= $i) {
												?>
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
															<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#DB9521" />
														</svg>
													<?php
													} else {
													?>
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
															<path d="M7.0522 1.24679L5.72495 3.91909C5.5461 4.28866 5.06602 4.63929 4.66126 4.7151L2.26091 5.1131C0.726565 5.36896 0.368866 6.48715 1.4702 7.60535L3.34342 9.49112C3.65405 9.80384 3.8329 10.4198 3.72936 10.8652L3.19281 13.1963C2.76922 15.0347 3.74818 15.7549 5.35783 14.7883L7.60757 13.4427C8.01234 13.1963 8.69008 13.1963 9.09485 13.4427L11.3446 14.7883C12.9542 15.7454 13.9332 15.0347 13.5096 13.1963L12.9731 10.8652C12.8883 10.4103 13.0672 9.79436 13.3778 9.48165L15.251 7.59587C16.3524 6.48715 15.9947 5.36896 14.4603 5.10362L12.06 4.70562C11.6552 4.63929 11.1752 4.27919 10.9963 3.90962L9.66905 1.23731C8.94424 -0.203076 7.77701 -0.203076 7.0522 1.24679Z" fill="#D6DDE7" />
														</svg>
												<?php
													}
												}
												?>
											</div>
										<?php
										}
										?>
										<?php
										if ($order_data != false && isset($order_data['variation_attributes'])) {
											foreach ($order_data['variation_attributes'] as $key => $order_variation_item) {
												$attr_term = get_attribute_term_by_slug($order_variation_item, $key);
												if (!$attr_term) {
													continue;
												}
										?>
												<div class="product-reviews__content-item-head-info-detail--color">
													<?= $attr_term->name ?>
												</div>
										<?php
											}
										}
										?>
										<div class="product-reviews__content-item-head-info-detail--date"><?= ishop_jdate('Y . n . d', strtotime($comment->comment_date)) ?></div>
									</div>
								</div>
								<div class="product-reviews__content-item-head-actions">
									<div class="product-reviews__content-item-head-actions--helpfull">
										<div class="product-reviews__content-item-head-actions--like<?= 1 === ishop_get_current_content_vote('review', $comment->comment_ID) ? ' is-active' : '' ?>" data-comment-id="<?= $comment->comment_ID ?>" aria-pressed="<?= 1 === ishop_get_current_content_vote('review', $comment->comment_ID) ? 'true' : 'false' ?>">
											<span class="like-count"><?= $comment_like ? $comment_like : '0' ?></span>
											<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
												<path d="M5.22448 12.5527L7.29114 14.1527C7.55781 14.4194 8.15781 14.5527 8.55781 14.5527H11.0911C11.8911 14.5527 12.7578 13.9527 12.9578 13.1527L14.5578 8.28607C14.8911 7.35274 14.2911 6.55273 13.2911 6.55273H10.6245C10.2245 6.55273 9.89114 6.2194 9.95781 5.75273L10.2911 3.6194C10.4245 3.0194 10.0245 2.35273 9.42448 2.15273C8.89114 1.95273 8.22448 2.2194 7.95781 2.6194L5.22448 6.68607" stroke="#021959" stroke-width="1.3" stroke-miterlimit="10" />
												<path d="M1.82389 12.5536V6.02031C1.82389 5.08698 2.22389 4.75365 3.15723 4.75365H3.82389C4.75723 4.75365 5.15723 5.08698 5.15723 6.02031V12.5536C5.15723 13.487 4.75723 13.8203 3.82389 13.8203H3.15723C2.22389 13.8203 1.82389 13.487 1.82389 12.5536Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
										</div>
										<div class="product-reviews__content-item-head-actions--dislike<?= -1 === ishop_get_current_content_vote('review', $comment->comment_ID) ? ' is-active' : '' ?>" data-comment-id="<?= $comment->comment_ID ?>" aria-pressed="<?= -1 === ishop_get_current_content_vote('review', $comment->comment_ID) ? 'true' : 'false' ?>">
											<span class="dislike-count"><?= $comment_dislike ? $comment_dislike : '0' ?></span>
											<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
												<path d="M11.0382 4.08789L8.97155 2.48789C8.70489 2.22122 8.10489 2.08789 7.70489 2.08789H5.17155C4.37155 2.08789 3.50489 2.68789 3.30489 3.48789L1.70489 8.35456C1.37155 9.28789 1.97155 10.0879 2.97155 10.0879H5.63822C6.03822 10.0879 6.37155 10.4212 6.30489 10.8879L5.97155 13.0212C5.83822 13.6212 6.23822 14.2879 6.83822 14.4879C7.37155 14.6879 8.03822 14.4212 8.30489 14.0212L11.0382 9.95456" stroke="#021959" stroke-width="1.3" stroke-miterlimit="10" />
												<path d="M14.4388 4.08698V10.6203C14.4388 11.5536 14.0388 11.887 13.1055 11.887H12.4388C11.5055 11.887 11.1055 11.5536 11.1055 10.6203V4.08698C11.1055 3.15365 11.5055 2.82031 12.4388 2.82031H13.1055C14.0388 2.82031 14.4388 3.15365 14.4388 4.08698Z" stroke="#021959" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
										</div>
									</div>
									<div class="product-reviews__content-item-head-actions--options">
										<svg xmlns="http://www.w3.org/2000/svg" width="4" height="16" viewBox="0 0 4 16" fill="none">
											<rect x="0.135742" y="0.320312" width="3.49" height="3.48987" rx="1.74493" fill="#021959" />
											<rect x="0.135742" y="5.95898" width="3.49" height="3.48987" rx="1.74493" fill="#021959" />
											<rect x="0.135742" y="11.5957" width="3.49" height="3.48987" rx="1.74493" fill="#021959" />
										</svg>
										<div class="product-reviews__content-item-head-actions--options-report" data-comment-id="<?= $comment->comment_ID ?>" style="display: none;">
											<span>گزارش این دیدگاه</span>
											<svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
												<path d="M4.7207 2.0918V20.4251" stroke="#F03F54" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
												<path d="M4.7207 3.92383H14.9874C17.4624 3.92383 18.0124 5.29883 16.2707 7.04049L15.1707 8.1405C14.4374 8.87383 14.4374 10.0655 15.1707 10.7072L16.2707 11.8072C18.0124 13.5488 17.3707 14.9238 14.9874 14.9238H4.7207" stroke="#F03F54" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
											</svg>
										</div>
									</div>
								</div>
							</div>
							<div class="product-reviews__content-item-body">
								<div class="product-reviews__content-item-body--title"><?= $comment_title ?></div>
								<div class="product-reviews__content-item-body--description"><?= wpautop($comment->comment_content) ?></div>
								<div class="product-reviews__content-item-body--footer">
									<div class="product-reviews__content-item-body--footer-cons-pros">
										<ul>
											<?php
											if ($comment_pros && !empty($comment_pros)) {
												foreach ($comment_pros as $comment_pros_item) {
											?>
													<li>
														<svg xmlns="http://www.w3.org/2000/svg" width="8" height="6" viewBox="0 0 8 6" fill="none">
															<path d="M1.2168 2.96553L2.83489 4.48379L6.0768 1.44727" stroke="#17C76F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
														</svg>
														<span><?= $comment_pros_item ?></span>
													</li>
												<?php
												}
											}

											if ($comment_cons && !empty($comment_cons)) {
												foreach ($comment_cons as $comment_cons_item) {
												?>
													<li>
														<svg xmlns="http://www.w3.org/2000/svg" width="7" height="7" viewBox="0 0 7 7" fill="none">
															<path d="M5.80566 5.88678L1.64154 1.72266" stroke="white" stroke-width="2" stroke-linecap="round" />
															<path d="M5.80566 5.88678L1.64154 1.72266" stroke="#FF5858" stroke-width="2" stroke-linecap="round" />
															<path d="M1.64062 5.88678L5.80475 1.72266" stroke="white" stroke-width="2" stroke-linecap="round" />
															<path d="M1.64062 5.88678L5.80475 1.72266" stroke="#FF5858" stroke-width="2" stroke-linecap="round" />
														</svg>
														<span><?= $comment_cons_item ?></span>
													</li>
											<?php
												}
											}
											?>
										</ul>
									</div>
									<div class="product-reviews__content-item-body--footer-media">
										<?php
										if ($voice_file) {
										?>
											<div class="product-reviews__content-item-body--footer-media-audio">
												<div class="product-reviews__content-item-body--footer-media-audio--bars"></div>
												<div class="product-reviews__content-item-body--footer-media-audio--button">
													<svg xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
														<path d="M3 9.40971V6.73971C3 3.42471 5.3475 2.06721 8.22 3.72471L10.5375 5.05971L12.855 6.39471C15.7275 8.05221 15.7275 10.7672 12.855 12.4247L10.5375 13.7597L8.22 15.0947C5.3475 16.7522 3 15.3947 3 12.0797V9.40971Z" fill="#C3C9DA" stroke="#C3C9DA" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</div>
											</div>
										<?php
										}
										?>
										<?php
										if ($uploads && !empty($uploads) && ishop_theme_util::get_theme_option('product_review_image_activity') == 1) {
										?>
											<div class="product-reviews__content-item-body--footer-media-gallery">
												<?php
												foreach ($uploads as $upload) {
												?>
													<img src="<?= $upload ?>" alt="" class="lightbox-image">
												<?php
												}
												?>
											</div>
										<?php
										}
										?>
									</div>
								</div>
							</div>
							<?php ishop_render_review_admin_replies($comment->comment_ID); ?>
						</div>
					<?php
					}
					?>
				</div>
				<div class="product-reviews__load-more" <?= ($total_comments <= 6) ? 'style="display: none;"' : '' ?>>
					<button type="button" id="product-reviews-load-more">نمایش دیدگاه‌های بیشتر</button>
				</div>
			<?php
			} else {
			?>
				<div class="product-reviews__content-empty-commnet">
					<div class="product-reviews__content-add-comment--button" data-remodal-target="product-review-form">
						<div class="product-reviews__content-add-comment--button-text">
							ثبـــــت‌دیدگاه
							<span><?= (is_user_logged_in() && has_bought_item(get_the_ID())) ? 'به‌عنوان ‌خریدار‌این‌ محصول' : 'به‌عنوان کاربر' ?></span>
						</div>
						<div class="product-reviews__content-add-comment--button-icon">
							<svg width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect x="5.5" y="0.71582" width="23" height="23" stroke="url(#paint0_linear_536_4765)" stroke-opacity="0.4" />
								<path d="M21.8875 3.10717L13.2629 11.7318C12.9346 12.0601 12.6062 12.7059 12.5405 13.1765L12.0699 16.4709C11.8948 17.6639 12.7376 18.4957 13.9306 18.3315L17.225 17.8609C17.6847 17.7952 18.3304 17.4669 18.6697 17.1385L27.2943 8.51396C28.7828 7.02545 29.4833 5.29615 27.2943 3.10717C25.1053 0.918187 23.376 1.61866 21.8875 3.10717Z" stroke="#122763" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M17.2031 1.71582L1.8418 1.71582" stroke="#122763" stroke-width="2" stroke-linecap="round" />
								<path d="M13.375 5.68457L1.84375 5.68457" stroke="#122763" stroke-width="2" stroke-linecap="round" />
								<path d="M9.52344 9.80957L1.84277 9.80957" stroke="#122763" stroke-width="2" stroke-linecap="round" />
								<path d="M7.75 13.9658H1.84375" stroke="#122763" stroke-width="2" stroke-linecap="round" />
								<path d="M7.75 18.0283H1.84375" stroke="#122763" stroke-width="2" stroke-linecap="round" />
								<defs>
									<linearGradient id="paint0_linear_536_4765" x1="17" y1="0.21582" x2="17" y2="24.2158" gradientUnits="userSpaceOnUse">
										<stop stop-color="#DFE4EB" />
										<stop offset="1" stop-color="white" />
									</linearGradient>
								</defs>
							</svg>
						</div>
					</div>
					<div class="product-reviews__content-empty-commnet--title">شما هم می‌توانید در مورد این کالا نظر دهید.</div>
					<p class="product-reviews__content-empty-commnet--description">اگر این محصول را قبلا خریده باشید، دیدگاه شما به عنوان خریدار ثبت خواهد شد. همچنین در صورت تمایل می‌توانید به صورت ناشناس نیز دیدگاه خود را ثبت کنید.</p>
				</div>
			<?php
			}
			?>
		</div>
	</div>

</div>