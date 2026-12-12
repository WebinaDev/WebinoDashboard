<?php
/**
 * Shared rendering for WooCommerce single-product templates and Elementor widgets.
 */

defined('ABSPATH') || exit;

final class IShop_Product_Single_Renderer {

    /**
     * Sections and hook regions already rendered during this request.
     *
     * @var array<string,bool>
     */
    private static $rendered = array();

    /**
     * Product view counters already incremented during this request.
     *
     * @var array<int,bool>
     */
    private static $counted_views = array();

    /**
     * Whether the Elementor single location has already been attempted.
     *
     * @var bool
     */
    private static $elementor_location_attempted = false;

    /**
     * Hook regions currently being dispatched.
     *
     * @var array<string,bool>
     */
    private static $dispatching_hooks = array();

    /**
     * Resolve the product used by a frontend request or Elementor preview.
     *
     * @return WC_Product|false
     */
    public static function current_product() {
        if (!function_exists('wc_get_product')) {
            return false;
        }

        global $product;

        if ($product instanceof WC_Product) {
            return $product;
        }

        $candidate_ids = array(
            get_queried_object_id(),
            get_the_ID(),
        );

        foreach (array('preview_id', 'editor_post_id') as $request_key) {
            if (!empty($_REQUEST[$request_key])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $candidate_ids[] = absint($_REQUEST[$request_key]); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            }
        }

        foreach (array_unique(array_filter(array_map('absint', $candidate_ids))) as $product_id) {
            if ('product' !== get_post_type($product_id)) {
                continue;
            }

            $resolved_product = wc_get_product($product_id);
            if ($resolved_product instanceof WC_Product) {
                $product = $resolved_product;
                return $resolved_product;
            }
        }

        return false;
    }

    /**
     * Whether the current request is an Elementor editor or preview render.
     */
    public static function is_elementor_render() {
        if (!class_exists('\Elementor\Plugin')) {
            return false;
        }

        try {
            $plugin = \Elementor\Plugin::instance();
            if ($plugin->editor && $plugin->editor->is_edit_mode()) {
                return true;
            }
            if ($plugin->preview && $plugin->preview->is_preview_mode()) {
                return true;
            }
        } catch (Throwable $exception) {
            return false;
        }

        return false;
    }

    /**
     * Print an editor-only notice without leaking it into the storefront.
     */
    public static function editor_notice($message = '') {
        if (!self::is_elementor_render()) {
            return;
        }

        if ('' === $message) {
            $message = __('برای پیش‌نمایش این ابزارک، یک محصول را در تنظیمات پیش‌نمایش المنتور انتخاب کنید.', 'ishop');
        }

        echo '<div class="ishop-product-widget-notice">' . esc_html($message) . '</div>';
    }

    /**
     * Run a renderer with a valid WooCommerce product and post context.
     *
     * @param callable $callback Renderer callback.
     * @return mixed
     */
    private static function with_product_context($callback) {
        $resolved_product = self::current_product();
        if (!$resolved_product) {
            return null;
        }

        global $product, $post;

        $previous_product = $product;
        $previous_post    = $post;
        $product_post     = get_post($resolved_product->get_id());

        $product = $resolved_product;
        if ($product_post instanceof WP_Post) {
            $post = $product_post;
            setup_postdata($post);
        }

        try {
            return call_user_func($callback, $resolved_product);
        } finally {
            $product = $previous_product;
            $post    = $previous_post;

            if ($previous_post instanceof WP_Post) {
                setup_postdata($previous_post);
            }
        }
    }

    /**
     * Detect the theme's existing server-side mobile branch safely.
     */
    private static function is_mobile() {
        return (
            function_exists('isMobile') &&
            !empty($_SERVER['HTTP_USER_AGENT']) &&
            (bool) isMobile()
        );
    }

    /**
     * Return the nested legacy wrapper layers for a section.
     *
     * @param string $profile Wrapper profile.
     * @return array<int,array<string,mixed>>
     */
    public static function wrapper_profile($profile) {
        $content = array('class' => 'ishop-product-wrapper-content');
        $area    = array('class' => 'product-main-content-area');
        $main    = array('class' => 'product-main-content');
        $details = array('class' => 'product-main-content__details');
        $cart    = array('class' => 'ishop-product-wrapper-addtocart');

        switch ($profile) {
            case 'gallery':
                return array($content, $area, $main);

            case 'details':
                return array($content, $area, $main, $details);

            case 'services':
            case 'post-summary':
                return self::is_mobile()
                    ? array($content)
                    : array($content, $area);

            case 'purchase':
                return self::is_mobile()
                    ? array($content, $area, $cart)
                    : array($content, $cart);

            default:
                return array();
        }
    }

    /**
     * Open and close a stack of nested wrappers in a balanced order.
     *
     * @param array<int,array<string,mixed>> $layers Wrapper definitions.
     * @param callable                       $callback Inner renderer.
     */
    public static function with_wrapper_stack($layers, $callback) {
        $opened = 0;

        try {
            foreach ($layers as $layer) {
                $class      = isset($layer['class']) ? (string) $layer['class'] : '';
                $attributes = isset($layer['attributes']) && is_array($layer['attributes'])
                    ? $layer['attributes']
                    : array();

                echo '<div';
                if ('' !== $class) {
                    echo ' class="' . esc_attr($class) . '"';
                }

                foreach ($attributes as $attribute_name => $attribute_value) {
                    $attribute_name = sanitize_key($attribute_name);
                    if ('' === $attribute_name || null === $attribute_value || false === $attribute_value) {
                        continue;
                    }
                    echo ' ' . esc_attr($attribute_name) . '="' . esc_attr((string) $attribute_value) . '"';
                }

                echo '>';
                ++$opened;
            }

            call_user_func($callback);
        } finally {
            while ($opened > 0) {
                echo '</div>';
                --$opened;
            }
        }
    }

    /**
     * Build a request-unique section key for the current product.
     */
    private static function section_key($section) {
        $product = self::current_product();
        $product_id = $product instanceof WC_Product ? $product->get_id() : 0;

        return $product_id . ':' . sanitize_key($section);
    }

    /**
     * Whether a section has already been claimed.
     */
    private static function is_rendered($section) {
        return !empty(self::$rendered[self::section_key($section)]);
    }

    /**
     * Claim a section for this request.
     */
    private static function claim($section) {
        $key = self::section_key($section);
        if (!empty(self::$rendered[$key])) {
            return false;
        }

        self::$rendered[$key] = true;
        return true;
    }

    /**
     * Render one public widget section with its legacy wrappers.
     *
     * @param string   $section Section key.
     * @param string   $profile Wrapper profile.
     * @param callable $callback WooCommerce callback.
     */
    public static function render_section($section, $profile, $callback) {
        if (!self::current_product()) {
            self::editor_notice();
            return;
        }

        if (!self::claim($section)) {
            self::editor_notice(__('این بخش محصول در همین پیش‌نمایش قبلاً رندر شده است.', 'ishop'));
            return;
        }

        self::with_product_context(
            function ($product) use ($section, $profile, $callback) {
                self::generate_structured_data_once($product);

                printf(
                    '<div class="ishop-product-section ishop-product-section--%1$s" data-ishop-product-section="%2$s">',
                    esc_attr(sanitize_html_class($section)),
                    esc_attr($section)
                );

                try {
                    self::with_wrapper_stack(
                        self::wrapper_profile($profile),
                        $callback
                    );
                } finally {
                    echo '</div>';
                }
            }
        );
    }

    /**
     * Capture one section for the compatibility overview or fallback renderer.
     *
     * @param string   $section Section key.
     * @param callable $callback Renderer.
     * @return string
     */
    private static function capture_section($section, $callback) {
        if (!self::claim($section)) {
            return '';
        }

        return (string) self::with_product_context(
            function () use ($callback) {
                ob_start();
                try {
                    call_user_func($callback);
                    return (string) ob_get_clean();
                } catch (Throwable $exception) {
                    ob_end_clean();
                    throw $exception;
                }
            }
        );
    }

    /**
     * Whether related products belong above the title for this product.
     */
    public static function related_is_above($product = false) {
        if (!$product) {
            $product = self::current_product();
        }

        return (
            $product instanceof WC_Product &&
            function_exists('ishop_is_product_completely_out_of_stock') &&
            class_exists('ishop_theme_util') &&
            ishop_theme_util::get_bool_option('out_of_stock_related_above_title_activity') &&
            ishop_is_product_completely_out_of_stock($product)
        );
    }

    /**
     * Render related products with the existing top-position query flag.
     */
    private static function output_top_related() {
        $previous_value = get_query_var('ishop_related_at_top', null);
        set_query_var('ishop_related_at_top', true);

        try {
            woocommerce_output_related_products();
        } finally {
            set_query_var('ishop_related_at_top', $previous_value);
        }
    }

    /**
     * Render the out-of-stock related-products widget.
     */
    public static function render_top_related() {
        $product = self::current_product();
        if (!$product) {
            self::editor_notice();
            return;
        }

        if (!self::related_is_above($product)) {
            return;
        }

        self::render_section('related', 'none', array(__CLASS__, 'output_top_related_public'));
    }

    /**
     * Public callable used by the balanced section renderer.
     */
    public static function output_top_related_public() {
        self::output_top_related();
    }

    /**
     * Capture related products above the compatibility title.
     */
    private static function capture_top_related() {
        if (!self::related_is_above()) {
            return '';
        }

        return self::capture_section('related', array(__CLASS__, 'output_top_related_public'));
    }

    /**
     * Normalize a Redux option into an array without undefined offsets.
     */
    private static function option_array($option_name) {
        if (!class_exists('ishop_theme_util')) {
            return array();
        }

        $value = ishop_theme_util::get_theme_option($option_name);
        if (is_array($value)) {
            return $value;
        }

        return (null === $value || '' === $value) ? array() : array($value);
    }

    /**
     * Resolve a service image value into a URL.
     */
    private static function service_image_url($image) {
        if (is_array($image)) {
            if (!empty($image['url'])) {
                return (string) $image['url'];
            }
            if (!empty($image['id'])) {
                $attachment_url = wp_get_attachment_image_url(absint($image['id']), 'full');
                return $attachment_url ? $attachment_url : '';
            }
            return '';
        }

        if (is_numeric($image)) {
            $attachment_url = wp_get_attachment_image_url(absint($image), 'full');
            return $attachment_url ? $attachment_url : '';
        }

        return is_scalar($image) ? (string) $image : '';
    }

    /**
     * Render product services from the existing theme options.
     */
    public static function render_services_markup() {
        $images    = self::option_array('single_product_services_image');
        $titles    = self::option_array('single_product_services_title');
        $subtitles = self::option_array('single_product_services_subtitle');
        $keys      = array_values(
            array_unique(
                array_merge(array_keys($titles), array_keys($subtitles), array_keys($images)),
                SORT_REGULAR
            )
        );
        $items = array();

        foreach ($keys as $key) {
            $title = isset($titles[$key]) && is_scalar($titles[$key]) ? trim((string) $titles[$key]) : '';
            $subtitle = isset($subtitles[$key]) && is_scalar($subtitles[$key])
                ? trim((string) $subtitles[$key])
                : '';
            $image_url = isset($images[$key]) ? self::service_image_url($images[$key]) : '';

            if ('' === $title && '' === $subtitle && '' === $image_url) {
                continue;
            }

            $items[] = array(
                'title'     => $title,
                'subtitle'  => $subtitle,
                'image_url' => $image_url,
            );
        }

        if (empty($items)) {
            return;
        }
        ?>
        <div class="product-send-express">
            <?php foreach ($items as $index => $item) : ?>
                <span class="product-send-express-content">
                    <span class="product-send-express-title">
                        <span class="product-send-express-title-send-fast"><?php echo esc_html($item['title']); ?></span>
                        <span class="product-send-express-title-express"><?php echo esc_html($item['subtitle']); ?></span>
                    </span>
                    <span class="product-send-express-svg">
                        <?php if ('' !== $item['image_url']) : ?>
                            <img src="<?php echo esc_url($item['image_url']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                        <?php endif; ?>
                    </span>
                </span>
                <?php if ($index < count($items) - 1) : ?>
                    <span class="product-send-express-border"></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
    }

    /**
     * Return a stable identity for a WordPress callback.
     */
    private static function callback_identity($callback) {
        if (is_string($callback)) {
            return strtolower($callback);
        }

        if (is_array($callback) && 2 === count($callback)) {
            $owner = is_object($callback[0]) ? get_class($callback[0]) : (string) $callback[0];
            return strtolower($owner . '::' . (string) $callback[1]);
        }

        if ($callback instanceof Closure) {
            return 'closure:' . spl_object_hash($callback);
        }

        if (is_object($callback) && method_exists($callback, '__invoke')) {
            return strtolower(get_class($callback) . '::__invoke');
        }

        return '';
    }

    /**
     * Known callbacks owned by dedicated widgets or the shared renderer.
     */
    private static function excluded_hook_callbacks($hook) {
        $callbacks = array(
            'woocommerce_before_single_product_summary' => array(
                'woocommerce_show_product_sale_flash',
                'woocommerce_show_product_images',
            ),
            'woocommerce_single_product_summary' => array(
                'woocommerce_template_single_title',
                'woocommerce_template_single_rating',
                'woocommerce_template_single_price',
                'woocommerce_template_single_excerpt',
                'woocommerce_template_single_add_to_cart',
                'woocommerce_template_single_meta',
                'woocommerce_template_single_sharing',
                'ishop_get_single_services',
                'ishop_out_of_stock_related_above_title',
                'wc_structured_data::generate_product_data',
                strtolower(__CLASS__ . '::generate_structured_data_once'),
            ),
            'woocommerce_after_single_product_summary' => array(
                'woocommerce_output_product_data_tabs',
                'woocommerce_upsell_display',
                'woocommerce_output_related_products',
            ),
        );

        return isset($callbacks[$hook]) ? $callbacks[$hook] : array();
    }

    /**
     * Execute only callbacks not owned by dedicated product widgets.
     *
     * This deliberately does not call the complete WooCommerce hook.
     */
    public static function dispatch_remaining_hook_callbacks($hook) {
        global $wp_filter, $wp_current_filter, $wp_actions;

        if (
            !empty(self::$dispatching_hooks[$hook]) ||
            !isset($wp_filter[$hook]) ||
            !($wp_filter[$hook] instanceof WP_Hook) ||
            empty($wp_filter[$hook]->callbacks)
        ) {
            return;
        }

        $excluded = self::excluded_hook_callbacks($hook);
        $callbacks = $wp_filter[$hook]->callbacks;

        if (!isset($wp_actions[$hook])) {
            $wp_actions[$hook] = 0;
        }
        ++$wp_actions[$hook];
        $wp_current_filter[] = $hook;
        self::$dispatching_hooks[$hook] = true;

        try {
            foreach ($callbacks as $priority => $priority_callbacks) {
                foreach ($priority_callbacks as $callback_data) {
                    if (empty($callback_data['function'])) {
                        continue;
                    }

                    $callback = $callback_data['function'];
                    $identity = self::callback_identity($callback);
                    if (
                        '' === $identity ||
                        in_array($identity, $excluded, true) ||
                        !is_callable($callback)
                    ) {
                        continue;
                    }

                    $callback_key = 'extension:' . $hook . ':' . $priority . ':' . $identity;
                    if (!self::claim($callback_key)) {
                        continue;
                    }

                    call_user_func($callback);
                }
            }
        } finally {
            unset(self::$dispatching_hooks[$hook]);
            array_pop($wp_current_filter);
        }
    }

    /**
     * Render a selectable extension hook region.
     */
    public static function render_hook_region($hook) {
        $allowed_hooks = array(
            'woocommerce_before_single_product_summary',
            'woocommerce_single_product_summary',
            'woocommerce_after_single_product_summary',
        );

        if (!in_array($hook, $allowed_hooks, true)) {
            return;
        }

        $profile = 'woocommerce_after_single_product_summary' === $hook
            ? 'post-summary'
            : 'none';

        self::render_section(
            'hook-' . $hook,
            $profile,
            function () use ($hook) {
                self::dispatch_remaining_hook_callbacks($hook);
            }
        );
    }

    /**
     * Capture remaining callbacks for the compatibility/fallback renderers.
     */
    private static function capture_hook_region($hook) {
        return self::capture_section(
            'hook-' . $hook,
            function () use ($hook) {
                self::dispatch_remaining_hook_callbacks($hook);
            }
        );
    }

    /**
     * Render the saved-template overview or the complete theme fallback.
     *
     * @param bool $include_post_summary Include tabs, upsells and related.
     */
    public static function render_overview($include_post_summary = false) {
        $product = self::current_product();
        if (!$product) {
            self::editor_notice();
            return;
        }

        self::generate_structured_data_once($product);

        $before_extensions = self::capture_hook_region('woocommerce_before_single_product_summary');
        $top_related       = self::capture_top_related();
        $title             = self::capture_section('title', 'woocommerce_template_single_title');
        $gallery           = self::capture_section('gallery', 'woocommerce_show_product_images');
        $meta              = self::capture_section('meta', 'woocommerce_template_single_meta');
        $excerpt           = self::capture_section('excerpt', 'woocommerce_template_single_excerpt');
        $services          = self::capture_section('services', 'ishop_get_single_services');
        $purchase          = self::capture_section('add-to-cart', 'woocommerce_template_single_add_to_cart');
        $summary_extensions = self::capture_hook_region('woocommerce_single_product_summary');

        $tabs = '';
        $upsells = '';
        $related = '';
        $after_extensions = '';

        if ($include_post_summary) {
            $tabs = self::capture_section('tabs', 'woocommerce_output_product_data_tabs');
            $upsells = self::capture_section('upsells', 'woocommerce_upsell_display');
            $related = self::capture_section('related', 'woocommerce_output_related_products');
            $after_extensions = self::capture_hook_region('woocommerce_after_single_product_summary');
        }

        $has_output = false;
        foreach (
            array(
                $before_extensions,
                $top_related,
                $title,
                $gallery,
                $meta,
                $excerpt,
                $services,
                $purchase,
                $summary_extensions,
                $tabs,
                $upsells,
                $related,
                $after_extensions,
            ) as $section_output
        ) {
            if ('' !== trim($section_output)) {
                $has_output = true;
                break;
            }
        }

        if (!$has_output) {
            self::editor_notice(__('بخش‌های این نمای محصول قبلاً رندر شده‌اند.', 'ishop'));
            return;
        }

        echo $before_extensions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $top_related; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

        $content_layer = array(
            'class' => 'ishop-product-wrapper-content ishop-product-overview-layout',
            'attributes' => array(
                'data-ishop-product-root' => 'overview',
            ),
        );
        $area_layer = array('class' => 'product-main-content-area ishop-product-overview-primary');
        $main_layer = array('class' => 'product-main-content ishop-product-overview-main');
        $details_layer = array('class' => 'product-main-content__details ishop-product-overview-details');
        $purchase_layer = array('class' => 'ishop-product-wrapper-addtocart ishop-product-overview-purchase');

        self::with_wrapper_stack(
            array($content_layer),
            function () use (
                $area_layer,
                $main_layer,
                $details_layer,
                $purchase_layer,
                $gallery,
                $meta,
                $excerpt,
                $services,
                $purchase,
                $summary_extensions,
                $tabs,
                $upsells,
                $related,
                $after_extensions
            ) {
                self::with_wrapper_stack(
                    array($area_layer),
                    function () use (
                        $main_layer,
                        $details_layer,
                        $purchase_layer,
                        $gallery,
                        $meta,
                        $excerpt,
                        $purchase,
                        $services,
                        $summary_extensions,
                        $tabs,
                        $upsells,
                        $related,
                        $after_extensions
                    ) {
                        self::with_wrapper_stack(
                            array($main_layer),
                            function () use ($details_layer, $gallery, $meta, $excerpt) {
                                echo $gallery; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                self::with_wrapper_stack(
                                    array($details_layer),
                                    function () use ($meta, $excerpt) {
                                        echo $meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        echo $excerpt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    }
                                );
                            }
                        );

                        if (self::is_mobile()) {
                            self::with_wrapper_stack(
                                array($purchase_layer),
                                function () use ($purchase) {
                                    echo $purchase; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                }
                            );
                        } else {
                            echo $services; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo $summary_extensions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo $tabs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo $upsells; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo $related; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo $after_extensions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                    }
                );

                if (self::is_mobile()) {
                    echo $services; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    echo $summary_extensions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    echo $tabs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    echo $upsells; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    echo $related; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    echo $after_extensions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                }

                if (!self::is_mobile()) {
                    self::with_wrapper_stack(
                        array($purchase_layer),
                        function () use ($purchase) {
                            echo $purchase; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                    );
                }
            }
        );
    }

    /**
     * Render the full non-Elementor product fallback.
     */
    public static function render_fallback() {
        self::render_overview(true);
    }

    /**
     * Render the assigned Elementor `single` location once.
     *
     * Elementor's location API returns false without printing when no matching
     * template exists. Streaming its output avoids retaining an entire product
     * page (reviews, FAQs and galleries included) in a second in-memory copy.
     */
    public static function render_elementor_location_once() {
        if (self::$elementor_location_attempted || !function_exists('elementor_theme_do_location')) {
            return false;
        }

        self::$elementor_location_attempted = true;
        try {
            return (bool) elementor_theme_do_location('single');
        } catch (Throwable $exception) {
            error_log('iShop single-product Elementor fallback: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Generate WooCommerce Product structured data exactly once.
     *
     * @param WC_Product|null $product Product object.
     */
    public static function generate_structured_data_once($product = null) {
        if (!$product instanceof WC_Product) {
            $product = self::current_product();
        }
        if (!$product instanceof WC_Product || !function_exists('WC')) {
            return;
        }

        $key = $product->get_id() . ':structured-data';
        if (!empty(self::$rendered[$key])) {
            return;
        }

        $woocommerce = WC();
        if (
            !$woocommerce ||
            empty($woocommerce->structured_data) ||
            !is_callable(array($woocommerce->structured_data, 'generate_product_data'))
        ) {
            return;
        }

        self::$rendered[$key] = true;
        $woocommerce->structured_data->generate_product_data($product);
    }

    /**
     * Replace WooCommerce's direct summary callback with the once-only proxy.
     */
    public static function prepare_structured_data() {
        if (!is_singular('product') || !function_exists('WC')) {
            return;
        }

        $woocommerce = WC();
        if (!$woocommerce || empty($woocommerce->structured_data)) {
            return;
        }

        remove_action(
            'woocommerce_single_product_summary',
            array($woocommerce->structured_data, 'generate_product_data'),
            60
        );
        add_action(
            'woocommerce_single_product_summary',
            array(__CLASS__, 'generate_structured_data_once'),
            60,
            1
        );

        $product = self::current_product();
        if ($product && !post_password_required($product->get_id())) {
            self::generate_structured_data_once($product);
        }
    }

    /**
     * Increment the product view counter once for a genuine frontend page view.
     */
    public static function track_product_view() {
        $request_method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : '';

        if (
            'GET' !== $request_method ||
            is_admin() ||
            (function_exists('wp_doing_ajax') && wp_doing_ajax()) ||
            (function_exists('wp_doing_cron') && wp_doing_cron()) ||
            (defined('REST_REQUEST') && REST_REQUEST) ||
            !is_singular('product') ||
            is_preview() ||
            is_feed() ||
            is_embed()
        ) {
            return;
        }

        foreach (array('elementor-preview', 'elementor_library') as $request_key) {
            if (isset($_REQUEST[$request_key])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                return;
            }
        }

        if (self::is_elementor_render()) {
            return;
        }

        $product = self::current_product();
        if (!$product || post_password_required($product->get_id())) {
            return;
        }

        $product_id = $product->get_id();
        if (!empty(self::$counted_views[$product_id])) {
            return;
        }

        self::$counted_views[$product_id] = true;
        $count = (int) get_post_meta($product_id, 'product_views_count', true);
        update_post_meta($product_id, 'product_views_count', $count + 1);
    }

    /**
     * Emit the legacy product ID field once for existing frontend scripts.
     */
    public static function render_context_field() {
        if (self::is_rendered('product-context-field')) {
            return;
        }

        $product = self::current_product();
        if (!$product || !self::claim('product-context-field')) {
            return;
        }

        printf(
            '<input type="hidden" id="product_id" value="%d">',
            absint($product->get_id())
        );
    }
}

if (!function_exists('ishop_get_single_services')) {
    /**
     * Backward-compatible public callback for the product services section.
     */
    function ishop_get_single_services() {
        IShop_Product_Single_Renderer::render_services_markup();
    }
}

add_action('wp', array('IShop_Product_Single_Renderer', 'track_product_view'), 20);
add_action('wp', array('IShop_Product_Single_Renderer', 'prepare_structured_data'), 30);
add_action(
    'woocommerce_before_single_product',
    array('IShop_Product_Single_Renderer', 'render_context_field'),
    1
);
