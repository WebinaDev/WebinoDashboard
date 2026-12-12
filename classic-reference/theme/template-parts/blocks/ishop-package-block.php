<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_package_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_package_block';
    }

    public function get_title() {
        return __('پکیج محصولات', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-package';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __('محتوای پکیج', 'plugin-name'),
            ]
        );

        $this->add_control(
            'product_category',
            [
                'label' => __('انتخاب پکیج', 'plugin-name'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_specific_posts(),
                'multiple' => false,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'package_header_image',
            [
                'label' => __('تصویر هدر پکیج', 'plugin-name'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $header_image_url = !empty($settings['package_header_image']['url']) ? $settings['package_header_image']['url'] : '';
        $package_id = absint($settings['product_category'] ?? 0);
        $package_post = $package_id ? get_post($package_id) : null;

        if (!$package_post || 'package' !== $package_post->post_type || 'publish' !== $package_post->post_status) {
            return;
        }

        $args = array(
            'post_type' => 'package',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'p' => $package_id,
            'no_found_rows' => true,
        );
        // A selected package must be resolved live. A cached WP_Query can retain a
        // deleted package object and break Elementor's frontend render.
        $loop = new WP_Query($args);
        if ($loop->have_posts()) {
            while ($loop->have_posts()) {
                $loop->the_post();

                // Fetch and normalize the products list (supports variations + qty + legacy format).
                $package_products = ishop_normalize_package_products(get_post_meta(get_the_ID(), '_products', true));

                $products_array = array();
                foreach ($package_products as $entry) {
                    $product_id   = $entry['id'];
                    $variation_id = $entry['variation_id'];
                    $qty          = $entry['qty'];

                    if (get_post($product_id) === null) {
                        continue;
                    }
                    // Price from the chosen variation when set, otherwise the product itself.
                    $price_product = $variation_id ? wc_get_product($variation_id) : wc_get_product($product_id);
                    if (! $price_product) {
                        continue;
                    }
                    $off_price = $price_product->get_price();
                    $price     = $price_product->get_regular_price();
                    if ($price === '' || $price === null) {
                        $price = $off_price;
                    }
                    $products_array[] = array(
                        'id'            => $product_id,
                        'variation_id'  => $variation_id,
                        'qty'           => $qty,
                        'name'          => get_the_title($product_id),
                        'link'          => get_the_permalink($product_id),
                        'img'           => get_the_post_thumbnail_url($product_id),
                        'price'         => $price,
                        'off_price'     => $off_price,
                        'price_product' => $price_product,
                    );
                }

                $total_price = 0;
                $total_off_price = 0;
                foreach ($products_array as $item) {
                    $total_price += (is_numeric($item['price']) ? (float)$item['price'] : 0) * $item['qty'];
                    $total_off_price += (is_numeric($item['off_price']) ? (float)$item['off_price'] : 0) * $item['qty'];
                }

                // Apply the package-level discount; pass both sums so the per-package base
                // option (sale vs regular) matches the cart fee exactly.
                $package_discount = ishop_get_package_discount(get_the_ID(), $total_off_price, $total_price);
                $final_price = $total_off_price - $package_discount;

                $total_discount_percent = $total_price ? (1 - ($final_price / $total_price)) * 100 : 0;
?>
                <div class="products-buy">
                    <div class="container">
                        <div class="row p40">
                            <div class="col-xl-6 col-lg-24 col-md-24">
                                <div class="package-side-wrapper">
                                    <div class="package-side-head">
                                        <?php if ($header_image_url) : ?>
                                            <img src="<?= esc_url($header_image_url) ?>" alt="<?= esc_attr(get_the_title()) ?>" style="max-width: 100%; max-height: 36px; height: auto; width: auto; object-fit: contain;">
                                        <?php else : ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="42" viewBox="0 0 100 42" fill="none">
                                                <path d="M8.22433 26.37C5.8866 26.37 4.08835 25.7406 2.82957 24.4818C1.57079 23.223 0.941406 21.4248 0.941406 19.087V14.9851C0.941406 14.4328 1.38912 13.9851 1.94141 13.9851H5.64444C6.19672 13.9851 6.64444 14.4328 6.64444 14.9851V18.3164C6.64444 19.0357 6.79857 19.5751 7.10684 19.9348C7.41512 20.2688 7.9289 20.4357 8.6482 20.4357H20.7864C21.403 20.4357 21.8782 20.333 22.2122 20.1275C22.5461 19.9219 22.7131 19.6394 22.7131 19.2797C22.7131 18.9458 22.6232 18.6375 22.4434 18.3549C22.2892 18.0466 22.0323 17.7127 21.6727 17.353L13.6576 10.7868V6.31684L28.6088 0.652344L30.1116 6.20124L20.902 9.70783L25.9885 13.5381C28.1464 15.6961 29.7648 17.2503 30.8438 18.2008C31.9484 19.1256 32.8475 19.7293 33.5412 20.0119C34.2348 20.2944 35.0311 20.4357 35.9303 20.4357C36.1872 20.4357 36.3156 21.4376 36.3156 23.4414C36.3156 25.3938 36.1872 26.37 35.9303 26.37C34.4917 26.37 33.3485 26.2929 32.5007 26.1388C31.653 25.9846 30.8823 25.6892 30.1887 25.2525C29.4951 24.8158 28.7116 24.1478 27.8381 23.2487C27.3757 24.2249 26.5665 24.9956 25.4105 25.5608C24.2545 26.1002 22.8801 26.37 21.2874 26.37H8.22433Z" fill="#E80645" />
                                                <path d="M46.867 19.1641C46.867 21.3991 46.1991 23.1588 44.8632 24.4433C43.5531 25.7277 41.7805 26.37 39.5455 26.37H35.9233C35.6665 26.37 35.538 25.3938 35.538 23.4414C35.538 21.4376 35.6665 20.4357 35.9233 20.4357H39.5455C40.085 20.4357 40.5089 20.3073 40.8172 20.0504C41.1254 19.7678 41.2796 19.3825 41.2796 18.8944V13.7289C41.2796 13.1767 41.7273 12.7289 42.2796 12.7289H45.867C46.4193 12.7289 46.867 13.1767 46.867 13.7289V19.1641ZM43.555 29.8766C44.1072 29.8766 44.555 30.3243 44.555 30.8766V33.6548C44.555 34.2071 44.1072 34.6548 43.555 34.6548H34.4572C33.9049 34.6548 33.4572 34.2071 33.4572 33.6548V30.8766C33.4572 30.3243 33.9049 29.8766 34.4572 29.8766H43.555ZM40.5455 41.1234C39.9933 41.1234 39.5455 40.6756 39.5455 40.1234V37.3452C39.5455 36.7929 39.9933 36.3452 40.5455 36.3452H43.4008C43.9531 36.3452 44.4008 36.7929 44.4008 37.3452V40.1234C44.4008 40.6756 43.9531 41.1234 43.4008 41.1234H40.5455Z" fill="#E80645" />
                                                <path d="M56.3404 2.84878C56.8927 2.84878 57.3404 3.2965 57.3404 3.84878V20.4357H60.269C60.7828 20.4357 61.1938 20.2944 61.5021 20.0119C61.836 19.7293 62.003 19.3311 62.003 18.8173V3.84878C62.003 3.2965 62.4507 2.84878 63.003 2.84878H66.6675C67.2198 2.84878 67.6675 3.2965 67.6675 3.84878V19.1641C67.6675 21.4248 67.0124 23.1973 65.7023 24.4818C64.4178 25.7406 62.6581 26.37 60.4231 26.37H51.6374V3.84878C51.6374 3.2965 52.0851 2.84878 52.6374 2.84878H56.3404Z" fill="#E80645" />
                                                <path d="M79.9311 20.4357C80.0595 20.4357 80.1494 20.6156 80.2008 20.9752C80.2779 21.3349 80.3164 22.1569 80.3164 23.4414C80.3164 24.6745 80.2779 25.4708 80.2008 25.8305C80.1494 26.1901 80.0595 26.37 79.9311 26.37H78.3897C76.129 26.37 74.4079 25.7277 73.2262 24.4433C72.0701 23.1588 71.4921 21.322 71.4921 18.9329V3.84878C71.4921 3.2965 71.9398 2.84878 72.4921 2.84878H76.1951C76.7474 2.84878 77.1951 3.2965 77.1951 3.84878V18.509C77.1951 19.177 77.3236 19.6651 77.5805 19.9733C77.8374 20.2816 78.2484 20.4357 78.8136 20.4357H79.9311Z" fill="#E80645" />
                                                <path d="M89.6862 20.4357C90.3027 20.4357 90.778 20.333 91.1119 20.1275C91.4459 19.9219 91.6129 19.6394 91.6129 19.2797C91.6129 18.9458 91.523 18.6375 91.3431 18.3549C91.189 18.0466 90.9321 17.7127 90.5725 17.353L82.5574 10.7868V6.31684L97.5086 0.652344L99.0114 6.20124L89.7633 9.70783L94.8497 13.5381C95.903 14.5657 96.648 15.5805 97.0847 16.5823C97.5214 17.5842 97.7398 18.6632 97.7398 19.8192C97.7398 21.8486 97.059 23.4542 95.6975 24.6359C94.3616 25.792 92.5249 26.37 90.1871 26.37H79.9371C79.6802 26.37 79.5517 25.3938 79.5517 23.4414C79.5517 21.4376 79.6802 20.4357 79.9371 20.4357H89.6862Z" fill="#E80645" />
                                            </svg>
                                        <?php endif; ?>
                                        <div class="package-side-head-title"><?= the_title() ?></div>
                                    </div>
                                    <div class="package-side-list">
                                        <?php
                                        $package_counter = 0;
                                        ?>
                                        <?php foreach ($products_array as $index => $item) { ?>
                                            <?php $package_counter++; ?>
                                            <a href="<?= esc_url($item['link']) ?>" target="_blank" class="package-side-list-item">
                                                <img src="<?= esc_url($item['img']) ?>" alt="<?= esc_html($item['name']) ?>">
                                                <div class="package-side-list-item-title"><?= esc_html($item['name']) ?></div>
                                                <span class="package-side-list-item-number"><?= $package_counter ?></span>
                                                <span class="package-side-list-item-badge"><span><?= $package_counter ?></span></span>
                                            </a>
                                        <?php } ?>
                                    </div>
                                    <div class="package-side-footer">
                                        <div class="package-side-footer-action">
                                            <div class="package-side-footer-action-count">
                                                <span><?= $package_counter ?></span>
                                                کالا
                                            </div>
                                            <div class="package-side-footer-action-button">
                                                <button type="button" class="products-buy__cart-btn" data-package="<?php echo esc_attr(get_the_ID()); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('packages_add_to_cart')); ?>">
                                                    میخرم
                                                </button>

                                                <?php foreach ($products_array as $item) : ?>
                                                    <input type="hidden" class="prd_id" data-id="<?php echo esc_attr($item['id']); ?>" data-variation="<?php echo esc_attr($item['variation_id']); ?>" data-qty="<?php echo esc_attr($item['qty']); ?>">
                                                <?php endforeach; ?>
                                            </div>

                                        </div>
                                        <div class="package-side-footer-price">
                                            <span class="product-main-content__buy-content-price">
                                                <span class="product-main-content__buy-content-price-no-discount">
                                                    <span class="product-main-content__buy-content-price-no-discount-price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span><?= number_format((float)$total_price, 0) ?></bdi></span></span>
                                                    <span class="product-main-content__buy-content-price-discounted-percentage">
                                                        <span class="product-main-content__buy-content-price-discounted-percentage-number"><?= round($total_discount_percent) ?></span>
                                                        <span class="product-main-content__buy-content-price-discounted-percentage-svg">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                                <path d="M9.60693 2.06839L1.99155 9.68377" stroke="white" stroke-width="3" stroke-linecap="round"></path>
                                                                <circle cx="2.11538" cy="3.03848" r="2.11538" fill="white"></circle>
                                                                <circle cx="8.88443" cy="8.96155" r="2.11538" fill="white"></circle>
                                                            </svg>
                                                        </span>
                                                    </span>
                                                </span>
                                                <span class="product-main-content__buy-content-price-discounted-amount">
                                                    <span class="product-main-content__buy-content-price-discounted-amount-price">
                                                        <span class="woocommerce-Price-amount amount">
                                                            <bdi>
                                                                <span class="woocommerce-Price-currencySymbol">
                                                                    <?= get_woocommerce_currency_symbol() ?>
                                                                </span>
                                                                <?= number_format((float)$final_price, 0) ?>
                                                            </bdi>
                                                        </span>
                                                    </span>
                                                    <span class="product-main-content__buy-content-price-discounted-amount-svg"></span>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-18 col-lg-24 col-md-24">
                                <div class="products-buy__img">
                                    <?php
                                    echo '<img class="products-buy__base-img" src="' . get_post_meta(get_the_ID(), '_img', true) . '"  alt="">';
                                    ?>

                                    <?php foreach ($products_array as $index => $item) {
                                        if (get_post($item['id']) !== null) {
                                            $prd_x = get_post_meta(get_the_ID(), '_package_point_x' . ($index + 1), true);
                                            $prd_y = get_post_meta(get_the_ID(), '_package_point_y' . ($index + 1), true);
                                            $value_x = $prd_x > 50 ? $prd_x - 20 : $prd_x;
                                            $value_y = $prd_y > 50 ? $prd_y - 30 : $prd_y;
                                            $product = $item['price_product'] ?>
                                            <svg class="package-dots-handler" width="49" height="49" viewBox="0 0 49 49" fill="none" xmlns="http://www.w3.org/2000/svg" data-index="<?= $index ?>" style="left: <?= esc_attr($prd_x) ?>%; top: <?= esc_attr($prd_y) ?>%;">
                                                <path opacity="0.09" d="M47.75 24.6055C47.75 37.5842 37.2287 48.1055 24.25 48.1055C11.2713 48.1055 0.75 37.5842 0.75 24.6055C0.75 11.6268 11.2713 1.10547 24.25 1.10547C37.2287 1.10547 47.75 11.6268 47.75 24.6055Z" stroke="white" />
                                                <path opacity="0.15" d="M43.5 24.6055C43.5 35.237 34.8815 43.8555 24.25 43.8555C13.6185 43.8555 5 35.237 5 24.6055C5 13.974 13.6185 5.35547 24.25 5.35547C34.8815 5.35547 43.5 13.974 43.5 24.6055Z" stroke="white" />
                                                <path opacity="0.2" d="M39.0675 24.606C39.0675 32.7903 32.4329 39.4249 24.2486 39.4249C16.0643 39.4249 9.42969 32.7903 9.42969 24.606C9.42969 16.4218 16.0643 9.78711 24.2486 9.78711C32.4329 9.78711 39.0675 16.4218 39.0675 24.606Z" stroke="white" />
                                                <g filter="url(#filter0_d_924_15581)">
                                                    <path d="M33.25 24.6055C33.25 29.576 29.2206 33.6055 24.25 33.6055C19.2794 33.6055 15.25 29.576 15.25 24.6055C15.25 19.6349 19.2794 15.6055 24.25 15.6055C29.2206 15.6055 33.25 19.6349 33.25 24.6055Z" fill="white" />
                                                    <path d="M32.75 24.6055C32.75 29.2999 28.9444 33.1055 24.25 33.1055C19.5556 33.1055 15.75 29.2999 15.75 24.6055C15.75 19.911 19.5556 16.1055 24.25 16.1055C28.9444 16.1055 32.75 19.911 32.75 24.6055Z" stroke="white" />
                                                </g>
                                                <defs>
                                                    <filter id="filter0_d_924_15581" x="1.25" y="1.60547" width="46" height="46" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                                        <feOffset />
                                                        <feGaussianBlur stdDeviation="7" />
                                                        <feComposite in2="hardAlpha" operator="out" />
                                                        <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 1 0" />
                                                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_924_15581" />
                                                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_924_15581" result="shape" />
                                                    </filter>
                                                </defs>
                                            </svg>
                                            <div class="products-buy__pro-info" data-index="<?= $index ?>" style="z-index: 130; left: <?= esc_attr($value_x + 3) ?>%; top: <?= esc_attr($value_y - 3) ?>%; <?= $index == 0 ? 'display: flex' : '' ?>">
                                                <div class="products-buy__pro-img">
                                                    <a class="products-buy__pro-img-image" href="<?= get_the_permalink($item['id']) ?>" target="_blank">
                                                        <img src="<?= esc_url($item['img']) ?>" style="width: 35px; height: 35px;" alt="">
                                                    </a>
                                                    <a class="products-buy__pro-img-title" href="<?= get_the_permalink($item['id']) ?>" target="_blank"><?= get_the_title($item['id']) ?></a>
                                                </div>
                                                <div class="products-buy__pro-desc">
                                                    <div class="products-buy__pro-price">
                                                        <?php echo $product->get_price_html() ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<?php
            }
            wp_reset_postdata();
        }
    }

    protected function get_specific_posts() {
        // Options are only needed by the editor UI; Elementor also builds controls on the front end.
        if (!ishop_is_elementor_editor()) return [];

        $posts = get_posts([
            'post_type' => 'package',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ]);

        $options = [];
        if ($posts) {
            foreach ($posts as $post) {
                $options[$post->ID] = $post->post_title;
            }
        }

        return $options;
    }

    protected function _content_template() {
    }
}
