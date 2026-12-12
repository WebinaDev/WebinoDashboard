<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_special_banner_product_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_special_banner_product_block';
    }

    public function get_title() {
        return __('محصولات شگفت انگیز بنری', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-amazing-banner';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوای شگفت انگیز', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('شعار بخش', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'default' => __('تا 50% تخفیف', 'plugin-name'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'banner_image',
            [
                'label' => __('تصویر بنر', 'plugin-name'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Query Settings Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('تنظیمات کوئری محصولات', 'plugin-name'),
            ]
        );

        $this->add_control(
            'query_type',
            [
                'label' => __('نوع کوئری', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'category',
                'options' => [
                    'all' => __('همه محصولات تخفیف دار', 'plugin-name'),
                    'category' => __('دسته بندی', 'plugin-name'),
                    'specific' => __('محصولات خاص', 'plugin-name'),
                ],
            ]
        );

        $this->add_control(
            'categories',
            [
                'label' => __('دسته‌بندی محصولات', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'product',
                        'taxonomy' => 'product_cat',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type' => 'category',
                ],
            ]
        );

        $this->add_control(
            'exclude_categories',
            [
                'label' => __('مستثنی کردن دسته‌بندی ها', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'product',
                        'taxonomy' => 'product_cat',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'product_tags',
            [
                'label' => __('برچسب محصولات', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'product',
                        'taxonomy' => 'product_tag',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        // Custom Taxonomies Support
        $this->add_control(
            'custom_taxonomies',
            [
                'label' => __('تاکسونومی‌های سفارشی', 'plugin-name'),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'taxonomy',
                        'label' => __('نام تاکسونومی', 'plugin-name'),
                        'type' => Controls_Manager::TEXT,
                        'description' => __('نام تاکسونومی سفارشی (مثال: pa_color, pa_size)', 'plugin-name'),
                        'label_block' => true,
                    ],
                    [
                        'name' => 'terms',
                        'label' => __('شناسه ترم‌ها', 'plugin-name'),
                        'type' => Controls_Manager::TEXT,
                        'description' => __('شناسه ترم‌ها را با کاما جدا کنید (مثال: 12,15,18)', 'plugin-name'),
                        'label_block' => true,
                    ],
                    [
                        'name' => 'operator',
                        'label' => __('عملگر', 'plugin-name'),
                        'type' => Controls_Manager::SELECT,
                        'options' => [
                            'IN' => __('شامل', 'plugin-name'),
                            'NOT IN' => __('مستثنی', 'plugin-name'),
                            'AND' => __('همه (AND)', 'plugin-name'),
                        ],
                        'default' => 'IN',
                    ],
                ],
                'title_field' => '{{{ taxonomy }}}',
                'description' => __('تاکسونومی‌های سفارشی WooCommerce مانند صفات (attributes) را اضافه کنید', 'plugin-name'),
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'products',
            [
                'label' => __('انتخاب محصول', 'plugin-name'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'post',
                    'query' => [
                        'post_type' => 'product',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'exclude_products',
            [
                'label' => __('مستثنی کردن محصولات', 'plugin-name'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'post',
                    'query' => [
                        'post_type' => 'product',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('تعداد نمایش محصول', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 50,
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => __('مرتب سازی بر اساس', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => __('تاریخ', 'plugin-name'),
                    'modified' => __('تاریخ ویرایش', 'plugin-name'),
                    'title' => __('عنوان', 'plugin-name'),
                    'name' => __('نام (slug)', 'plugin-name'),
                    'price' => __('قیمت', 'plugin-name'),
                    'popularity' => __('محبوبیت', 'plugin-name'),
                    'rating' => __('امتیاز', 'plugin-name'),
                    'sale_price' => __('قیمت تخفیف', 'plugin-name'),
                    'discount_amount' => __('مقدار تخفیف', 'plugin-name'),
                    'discount_percent' => __('درصد تخفیف', 'plugin-name'),
                    'rand' => __('رندوم', 'plugin-name'),
                    'menu_order' => __('ترتیب منو', 'plugin-name'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('ترتیب', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => __('صعودی', 'plugin-name'),
                    'DESC' => __('نزولی', 'plugin-name'),
                ],
            ]
        );

        $this->add_control(
            'offset',
            [
                'label' => __('تعداد رد شدن', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
            ]
        );

        $this->end_controls_section();

        // Product Filters Section
        $this->start_controls_section(
            'section_product_filters',
            [
                'label' => __('فیلترهای محصول', 'plugin-name'),
            ]
        );

        $this->add_control(
            'product_type',
            [
                'label' => __('نوع محصول', 'plugin-name'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    ''          => __('همه', 'plugin-name'),
                    'simple'    => __('ساده', 'plugin-name'),
                    'variable'  => __('متغیر', 'plugin-name'),
                    'grouped'   => __('گروهی', 'plugin-name'),
                    'external'  => __('خارجی', 'plugin-name'),
                    'bundle'    => __('بسته‌ای', 'plugin-name'),
                ],
                'multiple' => true,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'featured_only',
            [
                'label' => __('فقط محصولات ویژه', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'virtual_only',
            [
                'label' => __('فقط محصولات مجازی', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'downloadable_only',
            [
                'label' => __('فقط محصولات قابل دانلود', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->end_controls_section();

        // Price & Discount Section
        $this->start_controls_section(
            'section_price_discount',
            [
                'label' => __('قیمت و تخفیف', 'plugin-name'),
            ]
        );

        $this->add_control(
            'min_price',
            [
                'label' => __('حداقل قیمت', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
            ]
        );

        $this->add_control(
            'max_price',
            [
                'label' => __('حداکثر قیمت', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
            ]
        );

        $this->add_control(
            'min_discount_percent',
            [
                'label' => __('حداقل درصد تخفیف', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'description' => __('محصولاتی که حداقل این درصد تخفیف دارند', 'plugin-name'),
            ]
        );

        $this->add_control(
            'max_discount_percent',
            [
                'label' => __('حداکثر درصد تخفیف', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'description' => __('محصولاتی که حداکثر این درصد تخفیف دارند', 'plugin-name'),
            ]
        );

        $this->add_control(
            'min_stock',
            [
                'label' => __('حداقل موجودی', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
            ]
        );

        $this->add_control(
            'min_rating',
            [
                'label' => __('حداقل امتیاز', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,
                'step' => 0.1,
            ]
        );

        $this->end_controls_section();

        // Date Filters Section
        $this->start_controls_section(
            'section_date_filters',
            [
                'label' => __('فیلترهای تاریخی', 'plugin-name'),
            ]
        );

        $this->add_control(
            'date_type',
            [
                'label' => __('نوع تاریخ', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    ''          => __('بدون فیلتر', 'plugin-name'),
                    'relative'  => __('نسبی', 'plugin-name'),
                    'range'     => __('بازه زمانی', 'plugin-name'),
                ],
                'default' => '',
            ]
        );

        $this->add_control(
            'date_relative',
            [
                'label' => __('تاریخ نسبی', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'today'     => __('امروز', 'plugin-name'),
                    'yesterday' => __('دیروز', 'plugin-name'),
                    'week'      => __('این هفته', 'plugin-name'),
                    'month'     => __('این ماه', 'plugin-name'),
                    'year'      => __('امسال', 'plugin-name'),
                    'last_week' => __('هفته گذشته', 'plugin-name'),
                    'last_month' => __('ماه گذشته', 'plugin-name'),
                ],
                'condition' => [
                    'date_type' => 'relative',
                ],
            ]
        );

        $this->add_control(
            'date_from',
            [
                'label' => __('از تاریخ', 'plugin-name'),
                'type' => Controls_Manager::DATE_TIME,
                'condition' => [
                    'date_type' => 'range',
                ],
            ]
        );

        $this->add_control(
            'date_to',
            [
                'label' => __('تا تاریخ', 'plugin-name'),
                'type' => Controls_Manager::DATE_TIME,
                'condition' => [
                    'date_type' => 'range',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Helper function to extract term IDs from query control values
     */
    private function extract_term_ids($values) {
        if (empty($values) || !is_array($values)) {
            return [];
        }

        $term_ids = [];
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $term_ids[] = absint($value);
            } elseif (is_string($value)) {
                $parts = explode(':', $value);
                $id = end($parts);
                if (is_numeric($id)) {
                    $term_ids[] = absint($id);
                }
            }
        }

        return array_filter($term_ids);
    }

    /**
     * Helper function to extract post IDs from query control values
     */
    private function extract_post_ids($values) {
        if (empty($values) || !is_array($values)) {
            return [];
        }

        $post_ids = [];
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $post_ids[] = absint($value);
            } elseif (is_string($value)) {
                $parts = explode(':', $value);
                $id = end($parts);
                if (is_numeric($id)) {
                    $post_ids[] = absint($id);
                }
            }
        }

        return array_filter($post_ids);
    }

    /**
     * Helper function to build date query
     */
    private function build_date_query($settings) {
        if (empty($settings['date_type'])) {
            return [];
        }

        $date_query = [];

        if ($settings['date_type'] === 'relative' && !empty($settings['date_relative'])) {
            switch ($settings['date_relative']) {
                case 'today':
                    $date_query['after'] = 'today';
                    break;
                case 'yesterday':
                    $date_query['after'] = 'yesterday';
                    $date_query['before'] = 'today';
                    break;
                case 'week':
                    $date_query['after'] = '1 week ago';
                    break;
                case 'month':
                    $date_query['after'] = '1 month ago';
                    break;
                case 'year':
                    $date_query['after'] = '1 year ago';
                    break;
                case 'last_week':
                    $date_query['after'] = '2 weeks ago';
                    $date_query['before'] = '1 week ago';
                    break;
                case 'last_month':
                    $date_query['after'] = '2 months ago';
                    $date_query['before'] = '1 month ago';
                    break;
            }
        } elseif ($settings['date_type'] === 'range') {
            if (!empty($settings['date_from'])) {
                $date_query['after'] = $settings['date_from'];
            }
            if (!empty($settings['date_to'])) {
                $date_query['before'] = $settings['date_to'];
            }
        }

        return $date_query ? [$date_query] : [];
    }

    /**
     * Helper function to filter products by discount percentage
     */
    private function filter_products_by_discount_percent($product_ids, $min_percent = null, $max_percent = null) {
        if (empty($min_percent) && empty($max_percent)) {
            return $product_ids;
        }

        // Loads every sale product, so the result is cached with the product query cache.
        return ishop_Query_Cache::remember(
            'sale_discount_percent',
            [md5(implode(',', $product_ids)), (string) $min_percent, (string) $max_percent],
            ['product'],
            false,
            function () use ($product_ids, $min_percent, $max_percent) {
                return $this->compute_products_by_discount_percent($product_ids, $min_percent, $max_percent);
            }
        );
    }

    private function compute_products_by_discount_percent($product_ids, $min_percent, $max_percent) {
        $filtered_ids = [];

        foreach ($product_ids as $product_id) {
            $product = wc_get_product($product_id);
            if (!$product || !$product->is_on_sale()) {
                continue;
            }

            $regular_price = (float) $product->get_regular_price();
            $sale_price = (float) $product->get_sale_price();

            if ($regular_price <= 0 || $sale_price <= 0) {
                continue;
            }

            $discount_percent = (($regular_price - $sale_price) / $regular_price) * 100;

            $meets_min = empty($min_percent) || $discount_percent >= floatval($min_percent);
            $meets_max = empty($max_percent) || $discount_percent <= floatval($max_percent);

            if ($meets_min && $meets_max) {
                $filtered_ids[] = $product_id;
            }
        }

        return $filtered_ids;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Get all products on sale (using standard WooCommerce function)
        $sale_products = ishop_get_instock_sale_product_ids(); // on-sale products, out-of-stock excluded

        if (empty($sale_products)) {
            echo '<div class="product-special-banner-wrapper"><div class="container"><div class="special-no-product-found"><p>' . esc_html__('محصول تخفیف داری پیدا نشد', 'plugin-name') . '</p></div></div></div>';
            return;
        }

        // Filter by discount percentage if specified
        if (!empty($settings['min_discount_percent']) || !empty($settings['max_discount_percent'])) {
            $sale_products = $this->filter_products_by_discount_percent(
                $sale_products,
                $settings['min_discount_percent'],
                $settings['max_discount_percent']
            );

            if (empty($sale_products)) {
                echo '<div class="product-special-banner-wrapper"><div class="container"><div class="special-no-product-found"><p>' . esc_html__('محصولی با درصد تخفیف مورد نظر پیدا نشد', 'plugin-name') . '</p></div></div></div>';
                return;
            }
        }

        // Base query args
        $args = [
            'post_type' => 'product',
            'posts_per_page' => !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 6,
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
            'post_status' => 'publish',
            'post__in' => $sale_products, // Only sale products
        ];

        // Handle offset
        if (!empty($settings['offset']) && absint($settings['offset']) > 0) {
            $args['offset'] = absint($settings['offset']);
        }

        // Handle orderby
        $orderby = !empty($settings['orderby']) ? $settings['orderby'] : 'date';
        switch ($orderby) {
            case 'price':
                $args['meta_key'] = '_price';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'sale_price':
                $args['meta_key'] = '_sale_price';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'popularity':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'rating':
                $args['meta_key'] = '_wc_average_rating';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'discount_amount':
            case 'discount_percent':
                // These require custom sorting after query
                $args['orderby'] = 'post__in';
                break;
            default:
                $args['orderby'] = $orderby;
                break;
        }

        // Build Tax Query
        $tax_query = [];

        // Categories - FIXED
        $category_ids = $this->extract_term_ids($settings['categories']);
        if (!empty($category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $category_ids,
                'operator' => 'IN',
            ];
        }

        // Exclude Categories - FIXED
        $exclude_category_ids = $this->extract_term_ids($settings['exclude_categories']);
        if (!empty($exclude_category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $exclude_category_ids,
                'operator' => 'NOT IN',
            ];
        }

        // Product Tags - FIXED
        $tag_ids = $this->extract_term_ids($settings['product_tags']);
        if (!empty($tag_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_tag',
                'field' => 'term_id',
                'terms' => $tag_ids,
                'operator' => 'IN',
            ];
        }

        // Product Type
        if (!empty($settings['product_type']) && is_array($settings['product_type'])) {
            $product_types = array_filter($settings['product_type']);
            if (!empty($product_types)) {
                $tax_query[] = [
                    'taxonomy' => 'product_type',
                    'field' => 'slug',
                    'terms' => $product_types,
                    'operator' => 'IN',
                ];
            }
        }

        // Custom Taxonomies
        if (!empty($settings['custom_taxonomies']) && is_array($settings['custom_taxonomies'])) {
            foreach ($settings['custom_taxonomies'] as $custom_tax) {
                if (!empty($custom_tax['taxonomy']) && !empty($custom_tax['terms'])) {
                    // Parse term IDs from comma-separated string
                    $term_ids = array_map('absint', array_map('trim', explode(',', $custom_tax['terms'])));
                    $term_ids = array_filter($term_ids);

                    if (!empty($term_ids)) {
                        $tax_query[] = [
                            'taxonomy' => sanitize_text_field($custom_tax['taxonomy']),
                            'field' => 'term_id',
                            'terms' => $term_ids,
                            'operator' => !empty($custom_tax['operator']) ? $custom_tax['operator'] : 'IN',
                        ];
                    }
                }
            }
        }

        // Featured products
        if ($settings['featured_only'] === 'yes') {
            $visibility_terms = wc_get_product_visibility_term_ids();
            if (!empty($visibility_terms['featured'])) {
                $tax_query[] = [
                    'taxonomy' => 'product_visibility',
                    'field' => 'term_taxonomy_id',
                    'terms' => [$visibility_terms['featured']],
                    'operator' => 'IN',
                ];
            }
        }

        // Apply tax query if exists
        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
            if (count($tax_query) > 1) {
                $args['tax_query']['relation'] = 'AND';
            }
        }

        // Build Meta Query
        $meta_query = [];

        // Price filters
        if (!empty($settings['min_price']) || !empty($settings['max_price'])) {
            if (!empty($settings['min_price'])) {
                $meta_query[] = [
                    'key' => '_price',
                    'value' => floatval($settings['min_price']),
                    'type' => 'NUMERIC',
                    'compare' => '>=',
                ];
            }

            if (!empty($settings['max_price'])) {
                $meta_query[] = [
                    'key' => '_price',
                    'value' => floatval($settings['max_price']),
                    'type' => 'NUMERIC',
                    'compare' => '<=',
                ];
            }
        }

        // Stock filter
        if (!empty($settings['min_stock'])) {
            $meta_query[] = [
                'key' => '_stock',
                'value' => absint($settings['min_stock']),
                'type' => 'NUMERIC',
                'compare' => '>=',
            ];
        }

        // Rating filter
        if (!empty($settings['min_rating'])) {
            $meta_query[] = [
                'key' => '_wc_average_rating',
                'value' => floatval($settings['min_rating']),
                'type' => 'DECIMAL(3,2)',
                'compare' => '>=',
            ];
        }

        // Virtual products
        if ($settings['virtual_only'] === 'yes') {
            $meta_query[] = [
                'key' => '_virtual',
                'value' => 'yes',
                'compare' => '=',
            ];
        }

        // Downloadable products
        if ($settings['downloadable_only'] === 'yes') {
            $meta_query[] = [
                'key' => '_downloadable',
                'value' => 'yes',
                'compare' => '=',
            ];
        }

        // Apply meta query if exists
        if (!empty($meta_query)) {
            $args['meta_query'] = $meta_query;
            if (count($meta_query) > 1) {
                $args['meta_query']['relation'] = 'AND';
            }
        }

        // Handle specific products - FIXED
        if ($settings['query_type'] === 'specific' && !empty($settings['products'])) {
            $specific_product_ids = $this->extract_post_ids($settings['products']);
            if (!empty($specific_product_ids)) {
                $args['post__in'] = array_intersect($sale_products, $specific_product_ids);
            }
        }

        // Exclude specific products - FIXED
        $exclude_ids = $this->extract_post_ids($settings['exclude_products']);
        if (!empty($exclude_ids)) {
            $args['post__not_in'] = $exclude_ids;
        }

        // Date Query
        $date_query = $this->build_date_query($settings);
        if (!empty($date_query)) {
            $args['date_query'] = $date_query;
        }

        $offer_query = ishop_cached_query($args);

        $uniqid_slider = uniqid('slider_');
?>

        <div class="product-special-banner-wrapper">
            <div class="container">
                <div class="product-special-banner-inner">
                    <div class="product-special-banner-inner--title">
                        <div class="product-special-banner-inner--title-badge">
                            <?php echo esc_html($settings['section_title']); ?>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="220" height="39" viewBox="0 0 220 39" fill="none">
                            <path d="M138.916 31.5072C138.848 31.5408 138.773 31.5585 138.696 31.5574C137.907 31.5459 136.831 31.4179 136.133 31.1387C135.463 30.8587 134.867 30.4804 134.346 30.0039C134.265 29.9301 134.214 29.8299 134.198 29.7219L133.559 25.5577C133.529 25.3595 133.619 25.1624 133.79 25.0568L135.638 23.9129C135.969 23.7076 136.398 23.9441 136.401 24.3341L136.408 25.1897C136.408 25.5652 136.499 25.9133 136.683 26.2338C136.866 26.5453 137.108 26.7926 137.411 26.9757C137.699 27.1456 138.012 27.2367 138.348 27.2491C138.401 27.251 138.453 27.2589 138.503 27.2752L142.762 28.6651C143.189 28.8043 143.23 29.3917 142.827 29.5893L138.916 31.5072ZM116.568 31.5784C115.414 31.5784 114.347 31.2944 113.367 30.7265C112.387 30.1495 111.609 29.3709 111.032 28.3909C110.464 27.4108 110.18 26.3437 110.18 25.1897V20.47C110.18 20.2401 110.336 20.0399 110.56 19.9846L113.887 19.1606C114.203 19.0825 114.508 19.3211 114.508 19.6459V25.1897C114.508 25.5652 114.599 25.9133 114.782 26.2338C114.975 26.5453 115.227 26.7926 115.538 26.9757C115.859 27.1589 116.202 27.2505 116.568 27.2505H130.019C130.385 27.2505 130.724 27.1589 131.036 26.9757C131.347 26.7926 131.594 26.5453 131.778 26.2338C131.97 25.9133 132.066 25.5652 132.066 25.1897V20.4703C132.066 20.2403 132.223 20.04 132.446 19.9848L135.788 19.16C136.103 19.0822 136.408 19.3208 136.408 19.6455V25.1897C136.408 26.3437 136.119 27.4108 135.542 28.3909C134.974 29.3709 134.2 30.1495 133.22 30.7265C132.24 31.2944 131.173 31.5784 130.019 31.5784H116.568ZM119.632 19.6719C119.632 19.3958 119.856 19.1719 120.132 19.1719H126.538C126.814 19.1719 127.038 19.3958 127.038 19.6719V22.0105C127.038 22.2867 126.814 22.5105 126.538 22.5105H120.132C119.856 22.5105 119.632 22.2867 119.632 22.0105V19.6719Z" fill="#E90544" />
                            <path d="M137.696 29.5074C137.68 29.4505 137.674 29.3911 137.679 29.3321L137.806 27.7114C137.827 27.4512 138.044 27.2505 138.305 27.2505H140.171C140.359 27.2505 140.476 27.0884 140.392 26.9208C140.264 26.6368 140.159 26.3621 140.076 26.0964C140.003 25.8308 139.966 25.5286 139.966 25.1897C139.966 24.0447 140.25 22.9868 140.818 22.0159C141.395 21.0358 142.174 20.2619 143.154 19.694C144.134 19.1169 145.201 18.8284 146.355 18.8284H152.23C152.506 18.8284 152.73 19.0523 152.73 19.3284V31.0776C152.73 31.3541 152.506 31.578 152.229 31.5776L138.654 31.558C138.43 31.5577 138.234 31.4092 138.174 31.1942L137.696 29.5074ZM147.902 27.2505C148.178 27.2505 148.402 27.0267 148.402 26.7505V23.6563C148.402 23.3801 148.178 23.1563 147.902 23.1563H146.355C145.989 23.1563 145.645 23.2479 145.324 23.431C145.013 23.6142 144.761 23.8615 144.569 24.173C144.386 24.4844 144.294 24.8233 144.294 25.1897C144.294 25.5652 144.386 25.9133 144.569 26.2338C144.761 26.5453 145.013 26.7926 145.324 26.9757C145.645 27.1589 145.989 27.2505 146.355 27.2505H147.902ZM150.477 27.7505C150.477 27.4744 150.701 27.2505 150.977 27.2505H154.186L154.883 29.2019C154.921 29.3084 154.922 29.4246 154.885 29.5317L154.186 31.5784H150.977C150.701 31.5784 150.477 31.3545 150.477 31.0784V27.7505ZM145.448 13.0359C145.448 12.7597 145.672 12.5359 145.948 12.5359H148.479C148.755 12.5359 148.979 12.7597 148.979 13.0359V15.4295C148.979 15.7056 148.755 15.9295 148.479 15.9295H145.948C145.672 15.9295 145.448 15.7056 145.448 15.4295V13.0359Z" fill="#E90544" />
                            <path d="M153.477 29.5888C153.438 29.4805 153.438 29.3621 153.476 29.2538L154.186 27.2505H173.462C173.829 27.2505 174.168 27.1589 174.479 26.9757C174.8 26.7926 175.051 26.5453 175.235 26.2338C175.418 25.9133 175.509 25.5652 175.509 25.1897C175.509 24.8233 175.418 24.4844 175.235 24.173C175.051 23.8615 174.8 23.6142 174.479 23.431C174.168 23.2479 173.829 23.1563 173.462 23.1563H156.088C155.811 23.1563 155.588 22.9324 155.588 22.6563V19.1171C155.588 18.9385 155.683 18.7734 155.838 18.6841L166.984 12.2478C167.212 12.1161 167.503 12.1838 167.65 12.4026L169.292 14.8548C169.452 15.0946 169.377 15.4202 169.127 15.5652L165.118 17.8962C164.677 18.1529 164.859 18.8284 165.37 18.8284H173.462C174.616 18.8284 175.683 19.1169 176.664 19.694C177.644 20.2619 178.418 21.0358 178.985 22.0159C179.562 22.9868 179.851 24.0447 179.851 25.1897C179.851 26.3437 179.562 27.4108 178.985 28.3909C178.418 29.3709 177.644 30.1495 176.664 30.7265C175.683 31.2944 174.616 31.5784 173.462 31.5784H154.186L153.477 29.5888ZM181.884 31.5784C181.078 31.5784 180.309 31.4272 179.576 31.125C178.877 30.8331 178.256 30.4302 177.711 29.9162C177.672 29.8799 177.64 29.8371 177.615 29.7902L176.552 27.7719C176.483 27.6417 176.476 27.4878 176.531 27.3513L177.279 25.5021C177.355 25.3133 177.539 25.1897 177.742 25.1897H179.851C179.851 25.5652 179.943 25.9133 180.126 26.2338C180.309 26.5453 180.556 26.7926 180.868 26.9757C181.179 27.1589 181.518 27.2505 181.884 27.2505L182.594 29.2538C182.633 29.3621 182.633 29.4805 182.594 29.5888L181.884 31.5784ZM159.983 12.9957C159.847 12.7566 159.93 12.4523 160.168 12.3148L165.141 9.44818C165.381 9.3098 165.688 9.39302 165.825 9.63373L166.168 10.2351C166.304 10.4741 166.221 10.7784 165.983 10.9159L161.01 13.7825C160.77 13.9209 160.463 13.8377 160.326 13.597L159.983 12.9957Z" fill="#E90544" />
                            <path d="M181.884 31.5784C181.843 31.5784 181.807 31.552 181.794 31.513L181.166 29.5768C181.133 29.4758 181.133 29.3669 181.166 29.266L181.812 27.3027C181.823 27.2716 181.852 27.2505 181.884 27.2505C182.251 27.2505 182.59 27.1589 182.901 26.9757C183.222 26.7926 183.474 26.5453 183.657 26.2338C183.84 25.9133 183.932 25.5652 183.932 25.1897V20.7161C183.932 20.4399 184.155 20.2161 184.432 20.2161H187.773C188.049 20.2161 188.273 20.4399 188.273 20.7161V25.4644C188.273 25.785 188.351 26.0827 188.507 26.3575C188.672 26.6323 188.887 26.8521 189.152 27.017C189.427 27.1727 189.72 27.2505 190.032 27.2505C190.361 27.2505 190.659 27.1727 190.925 27.017C191.2 26.8521 191.415 26.6368 191.571 26.3712C191.735 26.0964 191.818 25.7942 191.818 25.4644V20.7161C191.818 20.4399 192.042 20.2161 192.318 20.2161H195.646C195.922 20.2161 196.146 20.4399 196.146 20.7161V25.4644C196.146 25.785 196.224 26.0827 196.379 26.3575C196.544 26.6323 196.764 26.8521 197.039 27.017C197.313 27.1727 197.611 27.2505 197.932 27.2505C198.252 27.2505 198.550 27.1727 198.825 27.017C199.109 26.8521 199.329 26.6323 199.484 26.3575C199.649 26.0827 199.732 25.785 199.732 25.4644V20.5106C199.732 20.281 199.888 20.0809 200.111 20.0254L203.411 19.203C203.727 19.1244 204.032 19.363 204.032 19.6881V25.4507C204.032 26.559 203.757 27.5849 203.208 28.5283C202.658 29.4625 201.916 30.2045 200.982 30.754C200.048 31.3036 199.031 31.5784 197.932 31.5784C197.226 31.5784 196.53 31.441 195.843 31.1662C195.297 30.9403 194.797 30.6622 194.343 30.3319C194.142 30.186 193.867 30.1916 193.671 30.3429C193.222 30.689 192.723 30.968 192.175 31.1799C191.497 31.4456 190.783 31.5784 190.032 31.5784C189.308 31.5784 188.589 31.4318 187.875 31.1387C187.312 30.9007 186.809 30.6115 186.366 30.2711C186.163 30.1156 185.877 30.1162 185.676 30.2732C185.204 30.6413 184.682 30.9389 184.11 31.1662C183.405 31.441 182.663 31.5784 181.884 31.5784ZM190.32 14.3136C190.32 14.0375 190.544 13.8136 190.82 13.8136H193.818C194.094 13.8136 194.318 13.5898 194.318 13.3136V11.767C194.318 11.4276 194.649 11.1868 194.972 11.2914L197.366 12.0666C197.572 12.1334 197.712 12.3255 197.712 12.5423V16.6522C197.712 16.9284 197.488 17.1522 197.212 17.1522H190.82C190.544 17.1522 190.32 16.9284 190.32 16.6522V14.3136Z" fill="#E90544" />
                            <path d="M17.8848 31.5784C16.7307 31.5784 15.6636 31.2944 14.6836 30.7265C13.7035 30.1495 12.925 29.3709 12.3479 28.3909C11.78 27.4108 11.4961 26.3437 11.4961 25.1897V20.47C11.4961 20.2401 11.6528 20.0399 11.8759 19.9846L15.2038 19.1606C15.5191 19.0825 15.8239 19.3211 15.8239 19.6459V25.1897C15.8239 25.5652 15.9155 25.9132 16.0987 26.2338C16.2911 26.5453 16.5429 26.7926 16.8544 26.9757C17.1749 27.1589 17.5184 27.2505 17.8848 27.2505H31.3354C31.7018 27.2505 32.0407 27.1589 32.3521 26.9757C32.6636 26.7926 32.9109 26.5453 33.0941 26.2338C33.2864 25.9132 33.3826 25.5652 33.3826 25.1897V20.4703C33.3826 20.2403 33.5395 20.04 33.7628 19.9848L37.1043 19.16C37.4195 19.0822 37.7242 19.3208 37.7242 19.6455V25.1897C37.7242 26.3437 37.4356 27.4108 36.8586 28.3909C36.2907 29.3709 35.5167 30.1495 34.5367 30.7265C33.5566 31.2944 32.4895 31.5784 31.3354 31.5784H17.8848ZM20.9349 19.6719C20.9349 19.3958 21.1588 19.1719 21.4349 19.1719H27.8403C28.1165 19.1719 28.3403 19.3958 28.3403 19.6719V22.0105C28.3403 22.2867 28.1165 22.5105 27.8403 22.5105H21.4349C21.1588 22.5105 20.9349 22.2867 20.9349 22.0105V19.6719Z" fill="#E90544" />
                            <path d="M40.3758 16.5531C40.3758 16.3238 40.5318 16.1239 40.7542 16.0681L44.0831 15.2333C44.3984 15.1542 44.7042 15.3923 44.7047 15.7174L44.7303 31.0775C44.7308 31.354 44.5068 31.5784 44.2303 31.5784H40.8758C40.5997 31.5784 40.3758 31.3545 40.3758 31.0784V16.5531Z" fill="#E90544" />
                            <path d="M45.8309 35.5233C45.6786 35.2943 45.7398 34.9852 45.9679 34.8316L48.0277 33.4444C48.1656 33.3515 48.2484 33.196 48.2484 33.0297V25.7667C48.2484 24.6309 48.5277 23.5822 49.0865 22.6204C49.6543 21.6495 50.4146 20.8756 51.3672 20.2985C52.3289 19.7215 53.3731 19.4192 54.4997 19.3917H59.9625C60.2386 19.3917 60.4625 19.6156 60.4625 19.8917V26.7505C60.4625 27.0267 60.6863 27.2505 60.9625 27.2505H62.1426C62.3544 27.2505 62.5432 27.3839 62.6139 27.5835L63.2059 29.2537C63.2443 29.3621 63.2442 29.4805 63.2055 29.5888L62.6143 31.2463C62.5433 31.4454 62.3547 31.5784 62.1434 31.5784H56.6209C56.3448 31.5784 56.1209 31.3545 56.1209 31.0784V24.2333C56.1209 23.9572 55.897 23.7333 55.6209 23.7333H54.6371C54.2707 23.7333 53.9272 23.8249 53.6066 24.0081C53.2952 24.1913 53.0433 24.4386 52.851 24.75C52.6678 25.0614 52.5762 25.4003 52.5762 25.7667V35.3514C52.5762 35.5179 52.4934 35.6734 52.3553 35.7663L48.3768 38.4423C48.1469 38.5969 47.835 38.5351 47.6815 38.3044L45.8309 35.5233ZM47.4515 14.6434C47.4515 14.3672 47.6754 14.1434 47.9515 14.1434H50.4825C50.7586 14.1434 50.9825 14.3672 50.9825 14.6434V17.0369C50.9825 17.3131 50.7586 17.5369 50.4825 17.5369H47.9515C47.6754 17.5369 47.4515 17.3131 47.4515 17.0369V14.6434ZM61.7814 37.0137C61.7814 37.2898 61.5576 37.5137 61.2814 37.5137H54.876C54.5999 37.5137 54.376 37.2898 54.376 37.0137V34.6751C54.376 34.3989 54.5999 34.1751 54.876 34.1751H61.2814C61.5576 34.1751 61.7814 34.3989 61.7814 34.6751V37.0137Z" fill="#E90544" />
                            <path d="M61.7999 29.5888C61.7613 29.4805 61.7612 29.3621 61.7996 29.2538L62.3916 27.5835C62.4623 27.3839 62.6511 27.2505 62.8629 27.2505H67.443C67.6562 27.2505 67.8459 27.3857 67.9156 27.5872L68.5105 29.3081C68.5481 29.4169 68.547 29.5353 68.5074 29.6433L67.9193 31.2502C67.8472 31.4473 67.6596 31.5784 67.4498 31.5784H62.8621C62.6507 31.5784 62.4622 31.4454 62.3912 31.2463L61.7999 29.5888Z" fill="#E90544" />
                            <path d="M63.7267 29.5888C63.6881 29.4805 63.688 29.3621 63.7264 29.2538L64.3184 27.5835C64.3891 27.3839 64.5779 27.2505 64.7897 27.2505H83.7124C84.0788 27.2505 84.4177 27.1589 84.7291 26.9757C85.0497 26.7926 85.3016 26.5453 85.4848 26.2338C85.668 25.9132 85.7596 25.5652 85.7596 25.1897C85.7596 24.8233 85.668 24.4844 85.4848 24.173C85.3016 23.8615 85.0497 23.6142 84.7291 23.431C84.4177 23.2479 84.0788 23.1563 83.7124 23.1563H66.3378C66.0616 23.1563 65.8378 22.9324 65.8378 22.6563V19.1171C65.8378 18.9385 65.9331 18.7734 66.0878 18.6841L77.2345 12.2478C77.4625 12.1161 77.7536 12.1838 77.9 12.4026L79.5417 14.8548C79.7022 15.0946 79.627 15.4202 79.3775 15.5652L75.3686 17.8962C74.9271 18.1529 75.1092 18.8284 75.6199 18.8284H83.7124C84.8665 18.8284 85.9336 19.1169 86.9137 19.694C87.8937 20.2619 88.6677 21.0358 89.2356 22.0159C89.8126 22.9868 90.1012 24.0447 90.1012 25.1897C90.1012 26.3437 89.8126 27.4108 89.2356 28.3909C88.6677 29.3709 87.8937 30.1495 86.9137 30.7265C85.9336 31.2944 84.8665 31.5784 83.7124 31.5784H64.7889C64.5775 31.5784 64.389 31.4454 64.318 31.2463L63.7267 29.5888ZM92.1346 31.5784C91.3285 31.5784 90.5591 31.4272 89.8264 31.125C89.1276 30.8331 88.5057 30.4302 87.9607 29.9162C87.9222 29.8799 87.8903 29.8371 87.8656 29.7902L86.8021 27.7719C86.7334 27.6417 86.7257 27.4878 86.7809 27.3513L87.5292 25.5021C87.6056 25.3133 87.7889 25.1897 87.9927 25.1897H90.1012C90.1012 25.5652 90.1928 25.9132 90.3759 26.2338C90.5591 26.5453 90.8064 26.7926 91.1179 26.9757C91.4293 27.1589 91.7682 27.2505 92.1346 27.2505L92.8446 29.2537C92.883 29.3621 92.8829 29.4805 92.8442 29.5888L92.1346 31.5784ZM70.2335 12.9957C70.0972 12.7566 70.1797 12.4523 70.4181 12.3148L75.3909 9.44818C75.631 9.3098 75.9378 9.39302 76.075 9.63373L76.4178 10.2351C76.5541 10.4741 76.4716 10.7784 76.2332 10.9159L71.2604 13.7825C71.0203 13.9209 70.7135 13.8377 70.5763 13.597L70.2335 12.9957Z" fill="#E90544" />
                            <path d="M92.1346 31.5784C92.0692 31.5784 92.0116 31.5357 91.9925 31.4733L91.4116 29.5731C91.3814 29.4743 91.3825 29.3687 91.4148 29.2706L92.0624 27.3027C92.0727 27.2716 92.1018 27.2505 92.1346 27.2505C92.5009 27.2505 92.8398 27.1589 93.1513 26.9757C93.4627 26.7926 93.71 26.5453 93.8932 26.2338C94.0764 25.9132 94.168 25.5652 94.168 25.1897V20.4706C94.168 20.2404 94.325 20.04 94.5485 19.9851L97.9038 19.1595C98.2189 19.0819 98.5233 19.3205 98.5233 19.645V25.1897C98.5233 26.3437 98.2347 27.4108 97.6577 28.3909C97.0898 29.3709 96.3158 30.1495 95.3358 30.7265C94.3557 31.2944 93.2886 31.5784 92.1346 31.5784ZM94.9373 13.2832C94.9373 13.007 95.1612 12.7832 95.4373 12.7832H97.9683C98.2445 12.7832 98.4683 13.007 98.4683 13.2832V15.6768C98.4683 15.9529 98.2445 16.1768 97.9683 16.1768H95.4373C95.1612 16.1768 94.9373 15.9529 94.9373 15.6768V13.2832Z" fill="#E90544" />
                            <path d="M101.161 16.5531C101.161 16.3238 101.317 16.1239 101.54 16.0681L104.868 15.2333C105.184 15.1542 105.49 15.3923 105.49 15.7174L105.516 31.0775C105.516 31.354 105.292 31.5784 105.016 31.5784H101.661C101.385 31.5784 101.161 31.3545 101.161 31.0784V16.5531Z" fill="#E90544" />
                            <path d="M215.748 4.54868C216.122 4.25568 216.651 4.26676 217.013 4.57518L218.504 5.84673C219.036 6.30034 218.951 7.14601 218.338 7.48351L207.802 13.2906C206.724 13.8846 205.734 12.3857 206.703 11.6274L215.748 4.54868Z" fill="#E90544" />
                            <path d="M3.8796 10.2962C3.50567 10.0026 2.97674 10.0128 2.61448 10.3207L1.6086 11.1755C1.0758 11.6283 1.16027 12.4741 1.77209 12.8125L8.86211 16.7348C9.93885 17.3304 10.9316 15.8331 9.96374 15.0732L3.8796 10.2962Z" fill="#E90544" />
                            <path d="M4.83591 19.5335C4.43558 19.5045 4.0702 19.7614 3.96198 20.1479C3.80282 20.7164 4.26126 21.2685 4.84929 21.2166C5.88417 21.1252 5.87211 19.6085 4.83591 19.5335Z" fill="#E90544" />
                            <path d="M215.554 17.4089C216.028 17.4419 216.46 17.1365 216.587 16.6783L216.748 16.0971C216.934 15.4233 216.39 14.7708 215.693 14.8343L212.007 15.1702C210.781 15.2819 210.801 17.0783 212.028 17.1637L215.554 17.4089Z" fill="#E90544" />
                            <path d="M209.921 3.83497C210.214 3.46023 210.202 2.93133 209.893 2.56992L209.316 1.8942C208.862 1.36267 208.016 1.4495 207.679 2.06227L205.052 6.84383C204.459 7.92222 205.959 8.91076 206.716 7.94081L209.921 3.83497Z" fill="#E90544" />
                            <path d="M12.4873 11.7796C12.2098 11.5932 11.8395 11.6279 11.6016 11.8627C11.2516 12.2079 11.3549 12.7965 11.8015 13.002C12.5875 13.3635 13.2055 12.2619 12.4873 11.7796Z" fill="#E90544" />
                        </svg>
                    </div>
                    <div class="product-special-banner-inner--slider">
                        <?php if ($offer_query->have_posts()) :
                            while ($offer_query->have_posts()) :
                                $offer_query->the_post();
                                $product = wc_get_product(get_the_ID());
                        ?>
                                <a href="<?php the_permalink(); ?>" class="product-special-banner-inner--slider-item">
                                    <div class="product-special-banner-inner--slider-item-image">
                                        <?php echo get_the_post_thumbnail(); ?>
                                    </div>
                                    <div class="product-special-banner-inner--slider-item-image-percentage">
                                        <?php
                                        if (function_exists('get_maximum_off_percentage')) {
                                            echo esc_html(get_maximum_off_percentage(get_the_ID()));
                                        }
                                        ?> %
                                    </div>
                                    <div class="product-special-banner-inner--slider-item-image-percentage-back">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="49" height="15" viewBox="0 0 49 15" fill="none">
                                            <path d="M18.7509 2.69041L40.7515 0.941068C44.7078 0.626497 48.0918 3.75213 48.0918 7.72083C48.0918 11.477 45.0468 14.522 41.2906 14.522H0.683853C0.683853 14.522 0.54213 12.2319 5.7243 8.41532C10.9065 4.59879 18.7509 2.69041 18.7509 2.69041Z" fill="#B80B3C" />
                                        </svg>
                                    </div>
                                    <div class="product-special-banner-inner--slider-item-popup">
                                        <div class="product-special-banner-inner--slider-item-popup-arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="58" height="35" viewBox="0 0 58 35" fill="none">
                                                <g filter="url(#filter0_d_1375_2798)">
                                                    <path d="M24.9238 15.8828C26.8483 19.2161 31.6536 19.2161 33.5781 15.8828C33.911 15.3063 34.2695 14.6854 34.6555 14.0167C40.0601 4.65574 47.5488 4.65574 47.5488 4.65574H10.9531C10.9531 4.65574 18.4419 4.65574 23.8464 14.0167C24.2325 14.6854 24.591 15.3063 24.9238 15.8828Z" fill="white" />
                                                </g>
                                                <defs>
                                                    <filter id="filter0_d_1375_2798" x="0.953125" y="0.65625" width="56.5938" height="33.7266" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                                        <feOffset dy="6" />
                                                        <feGaussianBlur stdDeviation="5" />
                                                        <feComposite in2="hardAlpha" operator="out" />
                                                        <feColorMatrix type="matrix" values="0 0 0 0 0.772917 0 0 0 0 0.84359 0 0 0 0 0.875 0 0 0 0.64 0" />
                                                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1375_2798" />
                                                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1375_2798" result="shape" />
                                                    </filter>
                                                </defs>
                                            </svg>
                                        </div>
                                        <div class="product-special-banner-inner--slider-item-popup-name">
                                            <?php the_title(); ?>
                                        </div>
                                        <div class="product-special-banner-inner--slider-item-popup-price">
                                            <?php echo $product->get_price_html(); ?>
                                        </div>
                                    </div>
                                </a>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif; ?>
                    </div>
                    <?php if (!empty($settings['banner_image']['url'])) : ?>
                        <div class="product-special-banner-inner--image">
                            <img src="<?php echo esc_url($settings['banner_image']['url']); ?>" alt="<?php echo esc_attr($settings['section_title']); ?>">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
<?php
    }

    protected function _content_template() {
    }
}
