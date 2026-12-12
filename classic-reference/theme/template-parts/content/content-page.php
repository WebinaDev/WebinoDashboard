<?php
$is_front_page = is_front_page();
$is_woocommerce_page = function_exists('is_woocommerce')
    && (is_woocommerce() || is_cart() || is_checkout() || is_account_page());

if ($is_woocommerce_page && !$is_front_page) {
    the_content();
    return;
}

$content_class = $is_front_page ? 'pageContainer' : 'container pageContainer';

if (is_page() && !get_page_template_slug() && !post_password_required() && !$is_woocommerce_page) {
    $elementor_document = class_exists(\Elementor\Plugin::class)
        ? \Elementor\Plugin::$instance->documents->get_doc_for_frontend(get_the_ID())
        : false;

    $is_woocommerce_content = function_exists('wc_get_page_id')
        && (is_page(wc_get_page_id('terms')) || is_wc_endpoint_url()
            || has_block('woocommerce/cart') || has_block('woocommerce/checkout'));

    if (!$is_woocommerce_content && !($elementor_document && $elementor_document->is_built_with_elementor())) {
        $content_class .= ' ishop-page-content';
    }
}
?>
<main>
    <div class="<?php echo esc_attr($content_class); ?>">
        <?php the_content(); ?>
    </div>
</main>
