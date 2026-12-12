<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_special_product_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_special_product_block';
    }

    public function get_title() {
        return __('محصولات شگفت انگیز', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-amazing';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        // Query Settings Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('تنظیمات کوئری محصولات', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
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
            'sale_only',
            [
                'label' => __('فقط محصولات تخفیف‌دار', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('بله', 'plugin-name'),
                'label_off' => __('خیر', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'yes',
                'description' => __('با غیرفعال کردن این گزینه، محصولات بدون تخفیف نیز قابل نمایش هستند.', 'plugin-name'),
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

        // Price & Stock Section
        $this->start_controls_section(
            'section_price_stock',
            [
                'label' => __('قیمت و موجودی', 'plugin-name'),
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

        // Banner Settings Section
        $this->start_controls_section(
            'section_banner_settings',
            [
                'label' => __('تنظیمات بنرها', 'plugin-name'),
            ]
        );

        $this->add_control(
            'banner_type',
            [
                'label' => __('نوع نمایش بنر', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'category_meta',
                'options' => [
                    'category_meta' => __('از متا دسته‌بندی', 'plugin-name'),
                    'custom_items' => __('آیتم‌های سفارشی', 'plugin-name'),
                ],
            ]
        );

        // Category Meta Banner Type
        $this->add_control(
            'sidebar_categories',
            [
                'label' => __('انتخاب دسته بندی بنر', 'text-domain'),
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
                'description' => __('حداکثر 3 دسته‌بندی انتخاب کنید. تصاویر از متای "cover" دسته‌بندی خوانده می‌شود', 'plugin-name'),
                'condition' => [
                    'banner_type' => 'category_meta',
                ],
            ]
        );

        // Custom Banner Items
        $this->add_control(
            'custom_banner_items',
            [
                'label' => __('آیتم‌های بنر سفارشی', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'banner_title',
                        'label' => __('عنوان بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => __('عنوان بنر', 'plugin-name'),
                    ],
                    [
                        'name' => 'banner_image',
                        'label' => __('تصویر بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name' => 'banner_url',
                        'label' => __('لینک بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => __('https://example.com', 'plugin-name'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'default' => [
                    [
                        'banner_title' => __('بنر اول', 'plugin-name'),
                        'banner_url' => ['url' => '#'],
                    ],
                    [
                        'banner_title' => __('بنر دوم', 'plugin-name'),
                        'banner_url' => ['url' => '#'],
                    ],
                    [
                        'banner_title' => __('بنر سوم', 'plugin-name'),
                        'banner_url' => ['url' => '#'],
                    ],
                ],
                'title_field' => '{{{ banner_title }}}',
                'condition' => [
                    'banner_type' => 'custom_items',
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

    protected function render() {
        $settings = $this->get_settings_for_display();
        $sale_only = !isset($settings['sale_only']) || $settings['sale_only'] === 'yes';

        // Get all products on sale (using standard WooCommerce function)
        $sale_products = ishop_get_instock_sale_product_ids(); // on-sale products, out-of-stock excluded

        if ($sale_only && empty($sale_products)) {
            echo '<div class="collection-index"><div class="container"><div class="row"><div class="col-24"><div class="special-no-product-found"><p>' . esc_html__('محصول فعال با تخفیف پیدا نشد', 'plugin-name') . '</p></div></div></div></div></div>';
            return;
        }

        // Base query args
        $args = [
            'post_type' => 'product',
            'posts_per_page' => !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 6,
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
            'post_status' => 'publish',
        ];

        if ($sale_only) {
            $args['post__in'] = $sale_products;
        }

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
                // Custom ordering by discount amount
                $args['meta_key'] = '_sale_price';
                $args['orderby'] = 'meta_value_num';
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
        if (!$sale_only) {
            $meta_query[] = [
                'key' => '_stock_status',
                'value' => 'outofstock',
                'compare' => '!=',
            ];
        }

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
                $args['post__in'] = $sale_only
                    ? array_values(array_intersect($specific_product_ids, $sale_products))
                    : $specific_product_ids;
                $args['orderby'] = 'post__in';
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

        // Filter by minimum discount percentage (post-query filtering)
        $min_discount_percent = !empty($settings['min_discount_percent']) ? absint($settings['min_discount_percent']) : 0;

        $offer_query = ishop_cached_query($args);
?>

        <div class="collection-index">
            <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-24 pl21 col-shape">
                        <div class="offerSlider swiper-container d-xl-block d-none">
                            <div class="swiper-wrapper">
                                <?php
                                if ($offer_query->have_posts()) {
                                    while ($offer_query->have_posts()) {
                                        $offer_query->the_post();

                                        // Filter by discount percentage if needed
                                        if ($min_discount_percent > 0) {
                                            $product = wc_get_product(get_the_ID());
                                            if ($product) {
                                                $regular_price = (float) $product->get_regular_price();
                                                $sale_price = (float) $product->get_sale_price();

                                                if ($regular_price <= 0 || $sale_price <= 0) {
                                                    continue;
                                                }

                                                $discount_percent = (($regular_price - $sale_price) / $regular_price) * 100;
                                                if ($discount_percent < $min_discount_percent) {
                                                    continue;
                                                }
                                            }
                                        }

                                        set_query_var('product_id', get_the_ID());
                                        set_query_var('timer', '');
                                ?>
                                        <div class="swiper-slide">
                                            <div class="collection-index__amazing">
                                                <?php get_template_part('template-parts/home/home', 'offer-product'); ?>
                                            </div>
                                        </div>
                                    <?php }
                                    wp_reset_postdata();
                                } else { ?>
                                    <div class="special-no-product-found">
                                        <p><?php esc_html_e('محصولی یافت نشد', 'plugin-name'); ?></p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="offerSlider-mobile swiper-container d-xl-none">
                            <div class="swiper-wrapper">
                                <?php
                                if ($offer_query->have_posts()) {
                                    $offer_query->rewind_posts();
                                    while ($offer_query->have_posts()) {
                                        $offer_query->the_post();

                                        // Filter by discount percentage if needed
                                        if ($min_discount_percent > 0) {
                                            $product = wc_get_product(get_the_ID());
                                            if ($product) {
                                                $regular_price = (float) $product->get_regular_price();
                                                $sale_price = (float) $product->get_sale_price();

                                                if ($regular_price <= 0 || $sale_price <= 0) {
                                                    continue;
                                                }

                                                $discount_percent = (($regular_price - $sale_price) / $regular_price) * 100;
                                                if ($discount_percent < $min_discount_percent) {
                                                    continue;
                                                }
                                            }
                                        }

                                        set_query_var('product_id', get_the_ID());
                                        set_query_var('timer', '');
                                ?>
                                        <div class="swiper-slide">
                                            <div class="collection-index__amazing">
                                                <?php get_template_part('template-parts/home/home', 'offer-product'); ?>
                                            </div>
                                        </div>
                                    <?php }
                                    wp_reset_postdata();
                                } else { ?>
                                    <div class="special-no-product-found">
                                        <p><?php esc_html_e('محصولی یافت نشد', 'plugin-name'); ?></p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-14 col-lg-24 amazing-banner-container">
                        <div class="row p28 justify-content-center amazing-banner-align">
                            <?php $special_banner_limit = 0; ?>

                            <?php if ($settings['banner_type'] === 'category_meta') : ?>
                                <?php if (!empty($settings['sidebar_categories'])) : ?>
                                    <?php
                                    $banner_cat_ids = $this->extract_term_ids($settings['sidebar_categories']);
                                    foreach ($banner_cat_ids as $cat_id) {
                                        if ($special_banner_limit >= 3) break;

                                        $cat_obj = get_term_by('id', $cat_id, 'product_cat');
                                        if ($cat_obj) {
                                            $cover_image = get_term_meta($cat_obj->term_id, 'cover', true);
                                    ?>
                                            <a class="amazing-banner-container-item col-xl-8 col-lg-8 col-md-7 col-xs-7 mb-res d-block" href="<?php echo esc_url(get_term_link($cat_obj->term_id)); ?>">
                                                <div class="collection-index__small-pic">
                                                    <?php if ($cover_image) : ?>
                                                        <img src="<?php echo esc_url($cover_image); ?>" alt="<?php echo esc_attr($cat_obj->name); ?>" title="<?php echo esc_attr($cat_obj->name); ?>">
                                                    <?php else : ?>
                                                        <div class="collection-index__small-pic-empty">
                                                            <?php echo esc_html($cat_obj->name); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <svg width="182" height="29" viewBox="0 0 182 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1629_2811)">
                                                            <path d="M185.625 28.1788H-3.625H35.9714C49.5417 28.1788 62.7113 23.5785 73.3302 15.129L78.8134 10.766C86.1023 4.96603 96.4299 4.96603 103.719 10.766L109.203 15.129C119.821 23.5786 132.991 28.1788 146.561 28.1788H185.625Z" fill="white" />
                                                            <path d="M94.4436 21.9121L91.4552 24.9004C91.1023 25.2533 90.5248 25.2533 90.1719 24.9004L87.1836 21.9121" stroke="#B1C4CC" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1629_2811">
                                                                <rect width="182" height="29" fill="white" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </a>
                                        <?php
                                        } else {
                                        ?>
                                            <a class="col-xl-8 col-lg-8 col-md-4 col-xs-4 mb-res d-block" href="#">
                                                <div class="collection-index__small-pic">
                                                    <div class="collection-index__small-pic-empty">
                                                        <?php esc_html_e('تنظیمات بخش بدرستی وارد نشده است', 'plugin-name'); ?>
                                                    </div>
                                                </div>
                                            </a>
                                    <?php
                                        }
                                        $special_banner_limit++;
                                    } ?>
                                <?php endif; ?>

                            <?php else : // Custom banner items 
                            ?>
                                <?php if (!empty($settings['custom_banner_items'])) : ?>
                                    <?php foreach ($settings['custom_banner_items'] as $item) :
                                        if ($special_banner_limit >= 3) break;
                                    ?>
                                        <a class="amazing-banner-container-item col-xl-8 col-lg-8 col-md-7 col-xs-7 mb-res d-block"
                                            href="<?php echo esc_url($item['banner_url']['url'] ?? '#'); ?>"
                                            <?php echo !empty($item['banner_url']['is_external']) ? 'target="_blank"' : ''; ?>
                                            <?php echo !empty($item['banner_url']['nofollow']) ? 'rel="nofollow"' : ''; ?>>
                                            <div class="collection-index__small-pic">
                                                <?php if (!empty($item['banner_image']['url'])) : ?>
                                                    <img src="<?php echo esc_url($item['banner_image']['url']); ?>"
                                                        alt="<?php echo esc_attr($item['banner_title']); ?>"
                                                        title="<?php echo esc_attr($item['banner_title']); ?>">
                                                <?php else : ?>
                                                    <div class="collection-index__small-pic-empty">
                                                        <?php echo esc_html($item['banner_title']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <svg width="182" height="29" viewBox="0 0 182 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_1629_2811)">
                                                        <path d="M185.625 28.1788H-3.625H35.9714C49.5417 28.1788 62.7113 23.5785 73.3302 15.129L78.8134 10.766C86.1023 4.96603 96.4299 4.96603 103.719 10.766L109.203 15.129C119.821 23.5786 132.991 28.1788 146.561 28.1788H185.625Z" fill="white" />
                                                        <path d="M94.4436 21.9121L91.4552 24.9004C91.1023 25.2533 90.5248 25.2533 90.1719 24.9004L87.1836 21.9121" stroke="#B1C4CC" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1629_2811">
                                                            <rect width="182" height="29" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </div>
                                        </a>
                                    <?php
                                        $special_banner_limit++;
                                    endforeach; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }

    protected function _content_template() {
    }
}
