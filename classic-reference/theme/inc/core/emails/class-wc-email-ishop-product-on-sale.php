<?php

/**
 * "Product on sale" customer email.
 *
 * Fired by inc/core/sale-notification.php when a product a customer subscribed
 * to enters a sale. Fully manageable under WooCommerce → Settings → Emails.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('WC_Email')) {
    return;
}

if (!class_exists('WC_Email_Ishop_Product_On_Sale')) {

    class WC_Email_Ishop_Product_On_Sale extends WC_Email {

        public function __construct() {
            $this->id             = 'product_on_sale';
            $this->title          = 'اعلان تخفیف خوردن محصول';
            $this->description    = 'این ایمیل زمانی ارسال می‌شود که محصولی که کاربر درخواست اعلان تخفیف کرده بود، تخفیف بخورد.';
            $this->customer_email = true;

            $this->template_html  = 'emails/ishop-product-on-sale.php';
            $this->template_plain = 'emails/plain/ishop-product-on-sale.php';
            $this->template_base  = get_stylesheet_directory() . '/woocommerce/';

            $this->placeholders = array(
                '{product_name}'   => '',
                '{product_link}'   => '',
                '{sale_price}'     => '',
                '{regular_price}'  => '',
                '{customer_name}'  => '',
            );

            parent::__construct();
        }

        public function get_default_subject() {
            return '{product_name} تخفیف خورد!';
        }

        public function get_default_heading() {
            return '{product_name} اکنون با تخفیف';
        }

        public function get_default_additional_content() {
            return 'این تخفیف ممکن است محدود باشد؛ برای مشاهده محصول روی لینک بالا کلیک کنید.';
        }

        /**
         * @param int    $user_id    Subscriber user ID.
         * @param string $user_email Recipient address.
         * @param int    $product_id Product that entered a sale.
         * @return bool
         */
        public function trigger($user_id, $user_email, $product_id) {
            $product = wc_get_product($product_id);

            if (!$product || empty($user_email)) {
                return false;
            }

            $this->setup_locale();

            $user            = get_userdata($user_id);
            $this->recipient = $user_email;
            $this->object    = $product;

            $sale_price    = $product->get_sale_price();
            $regular_price = $product->get_regular_price();

            $this->placeholders['{product_name}']  = $product->get_name();
            $this->placeholders['{product_link}']  = get_permalink($product_id);
            $this->placeholders['{sale_price}']    = ($sale_price !== '' && $sale_price !== null)
                ? ishop_notif_plain_price($sale_price)
                : ishop_notif_plain_price($product->get_price());
            $this->placeholders['{regular_price}'] = ishop_notif_plain_price($regular_price);
            $this->placeholders['{customer_name}'] = $user ? $user->display_name : '';

            $sent = false;

            if ($this->is_enabled() && $this->get_recipient()) {
                $sent = $this->send(
                    $this->get_recipient(),
                    $this->get_subject(),
                    $this->get_content(),
                    $this->get_headers(),
                    $this->get_attachments()
                );
            }

            $this->restore_locale();

            return (bool) $sent;
        }

        public function get_content_html() {
            return wc_get_template_html(
                $this->template_html,
                $this->get_template_args(),
                '',
                $this->template_base
            );
        }

        public function get_content_plain() {
            return wc_get_template_html(
                $this->template_plain,
                $this->get_template_args(true),
                '',
                $this->template_base
            );
        }

        /**
         * Arguments shared by the HTML and plain templates.
         *
         * @param bool $plain_text Whether the plain-text variant is rendering.
         * @return array
         */
        protected function get_template_args($plain_text = false) {
            return array(
                'email_heading'      => $this->get_heading(),
                'additional_content' => $this->get_additional_content(),
                'product'            => $this->object,
                'product_name'       => $this->placeholders['{product_name}'],
                'product_link'       => $this->placeholders['{product_link}'],
                'sale_price'         => $this->placeholders['{sale_price}'],
                'regular_price'      => $this->placeholders['{regular_price}'],
                'customer_name'      => $this->placeholders['{customer_name}'],
                'sent_to_admin'      => false,
                'plain_text'         => $plain_text,
                'email'              => $this,
            );
        }
    }
}
