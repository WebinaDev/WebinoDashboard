<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_special_slider_product_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_special_slider_product_block';
    }

    public function get_title() {
        return __('محصولات شگفت انگیز اسلایدری', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-amazing-slider';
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
                'label' => __('لینک مشاهده همه', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'default' => __('#', 'plugin-name'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'banner_image',
            [
                'label' => __('تصویر شگفت انگیز', 'plugin-name'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('رنگ پس زمینه', 'plugin-name'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff00',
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

        // Slider Settings Section
        $this->start_controls_section(
            'section_slider_settings',
            [
                'label' => __('تنظیمات اسلایدر', 'plugin-name'),
            ]
        );

        $this->add_control(
            'post_per_view',
            [
                'label' => __('تعداد نمایش در دسکتاپ', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => __('یک اسلاید', 'plugin-name'),
                    '2' => __('دو اسلاید', 'plugin-name'),
                    '3' => __('سه اسلاید', 'plugin-name'),
                    '4' => __('چهار اسلاید', 'ishop'),
                    '5' => __('پنج اسلاید', 'ishop'),
                    '6' => __('شش اسلاید', 'ishop'),
                ],
                'default' => '4',
            ]
        );

        $this->add_control(
            'mobile_post_per_view',
            [
                'label' => __('تعداد نمایش در موبایل', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0.5,
                'max' => 3,
                'step' => 0.1,
                'default' => 2,
                'description' => __('می‌توانید از اعداد اعشاری استفاده کنید (مثال: 1.5 یا 2.2)', 'plugin-name'),
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __('حلقه', 'text-domain'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __('پخش خودکار', 'text-domain'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => __('تاخیر پخش خودکار (میلی ثانیه)', 'text-domain'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4000,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'autoplay_disable_on_interaction',
            [
                'label' => __('توقف در تعامل', 'text-domain'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'speed',
            [
                'label' => __('سرعت (میلی ثانیه)', 'text-domain'),
                'type' => Controls_Manager::NUMBER,
                'default' => 600,
                'min' => 100,
                'max' => 3000,
                'step' => 100,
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

        // Get all products on sale (using standard WooCommerce function)
        $sale_products = ishop_get_instock_sale_product_ids(); // on-sale products, out-of-stock excluded

        if (empty($sale_products)) {
            echo '<div class="product-special-slider-wrapper"><div class="container"><div class="special-no-product-found"><p>' . esc_html__('محصول تخفیف داری پیدا نشد', 'plugin-name') . '</p></div></div></div>';
            return;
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

        // Get Mobile Setting
        $mobile_post_per_view = !empty($settings['mobile_post_per_view']) ? (float)$settings['mobile_post_per_view'] : 2;

        // Filter by minimum discount percentage (post-query filtering)
        $min_discount_percent = !empty($settings['min_discount_percent']) ? absint($settings['min_discount_percent']) : 0;

        $offer_query = ishop_cached_query($args);

        $uniqid_slider = uniqid('slider_');
?>

        <div class="product-special-slider-wrapper <?php echo esc_attr($uniqid_slider); ?>">
            <div class="container">
                <div class="product-special-slider-inner">
                    <div class="product-special-slider-slider swiper-container">
                        <div class="swiper-wrapper">
                            <?php if ($offer_query->have_posts()) : ?>
                                <?php if (!empty($settings['banner_image']['url'])) : ?>
                                    <div class="swiper-slide">
                                        <div class="product-special-slider-inner--image">
                                            <img src="<?php echo esc_url($settings['banner_image']['url']); ?>" alt="<?php echo esc_attr__('بنر شگفت انگیز', 'plugin-name'); ?>">
                                            <?php if (!empty($settings['section_title'])) : ?>
                                                <a href="<?php echo esc_url($settings['section_title']); ?>">
                                                    <?php esc_html_e('مشاهده همه', 'plugin-name'); ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="8" viewBox="0 0 6 8" fill="none">
                                                        <path d="M4.21656 6.24917L2.15882 4.19143C1.91581 3.94841 1.91581 3.55075 2.15882 3.30774L4.21656 1.25" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php
                                while ($offer_query->have_posts()) :
                                    $offer_query->the_post();

                                    // Filter by discount percentage if needed
                                    if ($min_discount_percent > 0) {
                                        $product = wc_get_product(get_the_ID());
                                        if ($product) {
                                            $regular_price = (float) $product->get_regular_price();
                                            $sale_price = (float) $product->get_sale_price();

                                            if ($regular_price > 0 && $sale_price > 0) {
                                                $discount_percent = (($regular_price - $sale_price) / $regular_price) * 100;
                                                if ($discount_percent < $min_discount_percent) {
                                                    continue;
                                                }
                                            }
                                        }
                                    }

                                    set_query_var('product_id', get_the_ID());
                                    set_query_var('slide_count', (float)$settings['post_per_view']);
                                ?>
                                    <div class="swiper-slide">
                                        <?php get_template_part('template-parts/content/content', 'product'); ?>
                                    </div>
                                <?php
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            <?php else : ?>
                                <div class="special-no-product-found">
                                    <p><?php esc_html_e('محصولی یافت نشد', 'plugin-name'); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .<?php echo esc_attr($uniqid_slider) . ' '; ?>.product-special-slider-inner {
                background-color: <?php echo !empty($settings['background_color']) ? esc_attr($settings['background_color']) : '#ffffff00'; ?>;
                border-radius: 35px;
            }

            .<?php echo esc_attr($uniqid_slider) . ' '; ?>.swiper-wrapper {
                align-items: center;
            }

            @media (max-width: 991px) {
                .<?php echo esc_attr($uniqid_slider) . ' '; ?>.product-special-slider-inner {
                    background-color: <?php echo !empty($settings['background_color']) ? esc_attr($settings['background_color']) : '#ffffff00'; ?>;
                    border-radius: 25px;
                }
            }
        </style>

        <script>
            (function($) {
                $(document).ready(function() {
                    new Swiper('.<?php echo esc_js($uniqid_slider); ?> .swiper-container', {
                        slidesPerView: <?php echo (float)$settings['post_per_view']; ?>,
                        spaceBetween: 16,
                        loop: <?php echo $settings['loop'] === 'yes' ? 'true' : 'false'; ?>,
                        <?php if ($settings['autoplay'] === 'yes') : ?>
                            autoplay: {
                                delay: <?php echo absint($settings['autoplay_delay']); ?>,
                                disableOnInteraction: <?php echo $settings['autoplay_disable_on_interaction'] === 'yes' ? 'true' : 'false'; ?>,
                            },
                        <?php endif; ?>
                        speed: <?php echo absint($settings['speed']); ?>,
                        breakpoints: {
                            1500: {
                                slidesPerView: <?php echo (float)$settings['post_per_view']; ?>,
                                spaceBetween: 16,
                            },
                            1200: {
                                slidesPerView: 4,
                                spaceBetween: 12,
                            },
                            992: {
                                slidesPerView: 3.6,
                                spaceBetween: 10,
                            },
                            768: {
                                slidesPerView: 3.2,
                                spaceBetween: 10,
                            },
                            576: {
                                slidesPerView: 1.8,
                                spaceBetween: 5,
                            },
                            500: {
                                slidesPerView: <?php echo $mobile_post_per_view; ?>,
                                spaceBetween: 5,
                            },
                            300: {
                                slidesPerView: <?php echo $mobile_post_per_view; ?>,
                                spaceBetween: 12,
                            }
                        }
                    });
                });
            })(jQuery);
        </script>
<?php
    }

    protected function _content_template() {
    }
}
