<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes;

class ishop_collection_product extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_collection_product';
    }

    public function get_title() {
        return __('کالکشن محصولات', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-collection';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('محتوای کالکشن محصولات', 'plugin-name'),
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان بخش', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'default' => __('', 'plugin-name'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'show_more_text',
            [
                'label' => __('متن مشاهده همه', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'default' => __('مشاهده همه', 'plugin-name'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'show_more_url',
            [
                'label' => __('لینک مشاهده همه', 'plugin-name'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://example.com/all-products', 'plugin-name'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // Query Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('تنظیمات کوئری', 'plugin-name'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('تعداد نمایش محصول', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 100,
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => __('مرتب سازی بر اساس', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'date'          => __('تاریخ', 'plugin-name'),
                    'modified'      => __('تاریخ ویرایش', 'plugin-name'),
                    'title'         => __('عنوان', 'plugin-name'),
                    'name'          => __('نام (slug)', 'plugin-name'),
                    'rand'          => __('رندوم', 'plugin-name'),
                    'comment_count' => __('تعداد نظرات', 'plugin-name'),
                    'sale'          => __('فروش', 'ishop'),
                    'price'         => __('قیمت', 'ishop'),
                    'popularity'    => __('محبوبیت', 'ishop'),
                    'rating'        => __('امتیاز', 'ishop'),
                    'menu_order'    => __('ترتیب منو', 'ishop'),
                    'id'            => __('شناسه پست', 'plugin-name'),
                ],
                'default' => 'date',
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('ترتیب', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'DESC' => __('نزولی', 'plugin-name'),
                    'ASC'  => __('صعودی', 'plugin-name'),
                ],
                'default' => 'DESC',
            ]
        );

        $this->add_control(
            'offset',
            [
                'label' => __('تعداد رد شدن', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'description' => __('تعداد پست‌هایی که باید رد شوند', 'plugin-name'),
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
            'product_category',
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
            ]
        );

        $this->add_control(
            'exclude_product_category',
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
            ]
        );

        $this->add_control(
            'product_tag',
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
            ]
        );

        $this->add_control(
            'exclude_product_tag',
            [
                'label' => __('مستثنی کردن برچسب ها', 'text-domain'),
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
                    'subscription' => __('اشتراکی', 'plugin-name'),
                ],
                'multiple' => true,
                'label_block' => true,
                'default' => [],
            ]
        );

        $this->add_control(
            'product_status',
            [
                'label' => __('وضعیت موجودی', 'plugin-name'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    'instock'    => __('موجود', 'plugin-name'),
                    'outofstock' => __('ناموجود', 'plugin-name'),
                    'onbackorder' => __('پیش‌سفارش', 'plugin-name'),
                ],
                'multiple' => true,
                'label_block' => true,
            ]
        );

        // Product Status Filters
        $this->add_control(
            'featured_only',
            [
                'label' => __('فقط محصولات ویژه', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیر فعال', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'onsale_only',
            [
                'label' => __('فقط محصولات تخفیف دار', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیر فعال', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'outofstock_at_end',
            [
                'label' => __('نمایش محصولات ناموجود در انتها', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیر فعال', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'virtual_only',
            [
                'label' => __('فقط محصولات مجازی', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیر فعال', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'downloadable_only',
            [
                'label' => __('فقط محصولات قابل دانلود', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیر فعال', 'plugin-name'),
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
                'step' => 1000,
            ]
        );

        $this->add_control(
            'max_price',
            [
                'label' => __('حداکثر قیمت', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1000,
            ]
        );

        $this->add_control(
            'min_stock',
            [
                'label' => __('حداقل موجودی', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
            ]
        );

        $this->add_control(
            'max_stock',
            [
                'label' => __('حداکثر موجودی', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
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

        $this->add_control(
            'min_reviews',
            [
                'label' => __('حداقل تعداد نظرات', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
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
                    'last_year' => __('سال گذشته', 'plugin-name'),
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

        // Specific Selection Section
        $this->start_controls_section(
            'section_specific_selection',
            [
                'label' => __('انتخاب خاص', 'plugin-name'),
            ]
        );

        $this->add_control(
            'specific_posts',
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
            ]
        );

        $this->add_control(
            'exclude_posts',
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
            ]
        );

        $this->add_control(
            'author',
            [
                'label' => __('نویسنده', 'plugin-name'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'author',
                    'display' => 'detailed',
                ],
            ]
        );

        $this->end_controls_section();

        // Custom Fields Section
        $this->start_controls_section(
            'section_custom_fields',
            [
                'label' => __('فیلدهای سفارشی', 'plugin-name'),
            ]
        );

        $this->add_control(
            'meta_key',
            [
                'label' => __('کلید متا', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_value',
            [
                'label' => __('مقدار متا', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_compare',
            [
                'label' => __('نوع مقایسه', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '='     => __('برابر با', 'plugin-name'),
                    '!='    => __('برابر نیست با', 'plugin-name'),
                    '>'     => __('بزرگتر از', 'plugin-name'),
                    '>='    => __('بزرگتر مساوی', 'plugin-name'),
                    '<'     => __('کوچکتر از', 'plugin-name'),
                    '<='    => __('کوچکتر مساوی', 'plugin-name'),
                    'LIKE'  => __('شامل', 'plugin-name'),
                    'NOT LIKE' => __('شامل نیست', 'plugin-name'),
                    'IN'    => __('در لیست', 'plugin-name'),
                    'NOT IN' => __('در لیست نیست', 'plugin-name'),
                    'EXISTS' => __('وجود دارد', 'plugin-name'),
                    'NOT EXISTS' => __('وجود ندارد', 'plugin-name'),
                ],
                'default' => '=',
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

        // Banner Section
        $this->start_controls_section(
            'section_banner',
            [
                'label' => __('تنظیمات بنر', 'plugin-name'),
            ]
        );

        $this->add_control(
            'show_banner',
            [
                'label' => __('نمایش بنر', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیرفعال', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'yes',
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
                'condition' => [
                    'show_banner' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'banner_link',
            [
                'label' => __('لینک بنر', 'plugin-name'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://example.com/all-products', 'plugin-name'),
                'label_block' => true,
                'condition' => [
                    'show_banner' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'banner_position',
            [
                'label' => __('محل نمایش بنر', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'left' => __('راست', 'plugin-name'),
                    'right' => __('چپ', 'plugin-name'),
                ],
                'default' => 'left',
                'condition' => [
                    'show_banner' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'slides_space',
            [
                'label' => __('فاصله بین اسلایدها', 'plugin-name'),
                'type' => Controls_Manager::NUMBER,
                'default' => 15,
                'min' => 0,
                'max' => 100,
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label' => __('محل نمایش فلش‌ها', 'ishop'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'yes' => __('کنار کارت‌ها', 'ishop'),
                    'header' => __('در سربرگ بخش', 'ishop'),
                    '' => __('مخفی', 'ishop'),
                ],
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_dots',
            [
                'label' => __('نمایش نقاط', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'plugin-name'),
                'label_off' => __('غیرفعال', 'plugin-name'),
                'default' => 'no',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Helper function to extract term IDs from query control values
     * Handles both numeric IDs and string formats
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
                // Handle format like "product_cat:123" or just "123"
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
                // Handle format like "product:123" or just "123"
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
                case 'last_year':
                    $date_query['after'] = '2 years ago';
                    $date_query['before'] = '1 year ago';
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

        // Base query args
        $args = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 6,
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
        ];

        // Handle offset
        if (!empty($settings['offset']) && absint($settings['offset']) > 0) {
            $args['offset'] = absint($settings['offset']);
        }

        // Order by handling
        $orderby = !empty($settings['orderby']) ? $settings['orderby'] : 'date';
        switch ($orderby) {
            case 'sale':
            case 'popularity':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'price':
                $args['meta_key'] = '_price';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'rating':
                $args['meta_key'] = '_wc_average_rating';
                $args['orderby'] = 'meta_value_num';
                break;
            default:
                $args['orderby'] = $orderby;
                break;
        }

        // Build Tax Query
        $tax_query = [];

        // Product Categories - FIXED
        $category_ids = $this->extract_term_ids($settings['product_category']);
        if (!empty($category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $category_ids,
                'operator' => 'IN',
            ];
        }

        // Exclude Product Categories - FIXED
        $exclude_category_ids = $this->extract_term_ids($settings['exclude_product_category']);
        if (!empty($exclude_category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $exclude_category_ids,
                'operator' => 'NOT IN',
            ];
        }

        // Product Tags - FIXED
        $tag_ids = $this->extract_term_ids($settings['product_tag']);
        if (!empty($tag_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_tag',
                'field' => 'term_id',
                'terms' => $tag_ids,
                'operator' => 'IN',
            ];
        }

        // Exclude Product Tags - FIXED
        $exclude_tag_ids = $this->extract_term_ids($settings['exclude_product_tag']);
        if (!empty($exclude_tag_ids)) {
            $tax_query[] = [
                'taxonomy' => 'product_tag',
                'field' => 'term_id',
                'terms' => $exclude_tag_ids,
                'operator' => 'NOT IN',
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

        // Hide out of stock products (global WooCommerce setting)
        $hide_out_of_stock = get_option('woocommerce_hide_out_of_stock_items', 'no');
        if ('yes' === $hide_out_of_stock) {
            $visibility_terms = wc_get_product_visibility_term_ids();
            if (!empty($visibility_terms['outofstock'])) {
                $tax_query[] = [
                    'taxonomy' => 'product_visibility',
                    'field' => 'term_taxonomy_id',
                    'terms' => [$visibility_terms['outofstock']],
                    'operator' => 'NOT IN',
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

        // Stock Status - FIXED (this is meta, not taxonomy)
        if (!empty($settings['product_status']) && is_array($settings['product_status'])) {
            $stock_statuses = array_filter($settings['product_status']);
            if (!empty($stock_statuses)) {
                $meta_query[] = [
                    'key' => '_stock_status',
                    'value' => $stock_statuses,
                    'compare' => 'IN',
                ];
            }
        }

        // On Sale Products - FIXED
        if ($settings['onsale_only'] === 'yes') {
            $meta_query[] = [
                'relation' => 'OR',
                [
                    'key' => '_sale_price',
                    'value' => 0,
                    'compare' => '>',
                    'type' => 'NUMERIC',
                ],
                [
                    'key' => '_min_variation_sale_price',
                    'value' => 0,
                    'compare' => '>',
                    'type' => 'NUMERIC',
                ],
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

        // Stock Quantity
        if (!empty($settings['min_stock']) || !empty($settings['max_stock'])) {
            if (!empty($settings['min_stock'])) {
                $meta_query[] = [
                    'key' => '_stock',
                    'value' => absint($settings['min_stock']),
                    'type' => 'NUMERIC',
                    'compare' => '>=',
                ];
            }

            if (!empty($settings['max_stock'])) {
                $meta_query[] = [
                    'key' => '_stock',
                    'value' => absint($settings['max_stock']),
                    'type' => 'NUMERIC',
                    'compare' => '<=',
                ];
            }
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

        // Reviews filter
        if (!empty($settings['min_reviews'])) {
            $meta_query[] = [
                'key' => '_wc_review_count',
                'value' => absint($settings['min_reviews']),
                'type' => 'NUMERIC',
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

        // Custom meta field
        if (!empty($settings['meta_key'])) {
            $custom_meta = [
                'key' => sanitize_text_field($settings['meta_key']),
                'compare' => !empty($settings['meta_compare']) ? $settings['meta_compare'] : '=',
            ];

            if (!in_array($settings['meta_compare'], ['EXISTS', 'NOT EXISTS']) && !empty($settings['meta_value'])) {
                $custom_meta['value'] = sanitize_text_field($settings['meta_value']);
            }

            $meta_query[] = $custom_meta;
        }

        // Out of Stock Handling - FIXED
        if ($settings['outofstock_at_end'] === 'yes') {
            $args['meta_key'] = '_stock_status';
            $args['orderby'] = [
                'meta_value' => 'ASC', // instock comes before outofstock
                $args['orderby'] => $args['order'],
            ];
            unset($args['order']);
        }

        // Apply meta query if exists
        if (!empty($meta_query)) {
            $args['meta_query'] = $meta_query;
            if (count($meta_query) > 1) {
                $args['meta_query']['relation'] = 'AND';
            }
        }

        // Date Query
        $date_query = $this->build_date_query($settings);
        if (!empty($date_query)) {
            $args['date_query'] = $date_query;
        }

        // Specific Products - FIXED
        $specific_post_ids = $this->extract_post_ids($settings['specific_posts']);
        if (!empty($specific_post_ids)) {
            $args['post__in'] = $specific_post_ids;
            $args['orderby'] = 'post__in';
        }

        // Exclude Products - FIXED
        $exclude_post_ids = $this->extract_post_ids($settings['exclude_posts']);
        if (!empty($exclude_post_ids)) {
            $args['post__not_in'] = $exclude_post_ids;
        }

        // Author filter - FIXED
        $author_ids = $this->extract_post_ids($settings['author']);
        if (!empty($author_ids)) {
            $args['author__in'] = $author_ids;
        }

        // Get Mobile Setting
        $mobile_post_per_view = !empty($settings['mobile_post_per_view']) ? (float)$settings['mobile_post_per_view'] : 2;

        $uniqid_slider = uniqid('slider_');

        $query = ishop_cached_query($args);

        if ($query->have_posts()) {
            $show_banner = $settings['show_banner'] === 'yes';
            $banner_position = $settings['banner_position'];

            $container_class = $show_banner ?
                ($banner_position == 'left' ? 'baby-collection' : 'classic-collection') :
                'no-banner-collection';

            // The former switch saved 'yes' when enabled and an empty value when disabled.
            $arrow_placement = ['yes' => 'beside', 'header' => 'header'][$settings['show_arrows'] ?? 'yes'] ?? '';
            $side_arrow = $banner_position === 'left' ? ['prev' => 'left'] : ['next' => 'right'];

?>
            <div class="<?php echo esc_attr($container_class . ' ishop-collection-slider ' . $uniqid_slider); ?>">

                <?php if ($banner_position == 'top' && $show_banner): ?>
                    <div class="banner-top">
                        <a href="<?php echo esc_url($settings['banner_link']['url'] ?? '#'); ?>">
                            <img src="<?php echo (!empty($settings['banner_image']['url'])) ? esc_url($settings['banner_image']['url']) : esc_url(theme_assets . '/img/empty-images/cat-no-thumb.png'); ?>" title="<?php echo esc_attr($settings['section_title']); ?>" alt="<?php echo esc_attr($settings['section_title']); ?>">
                        </a>
                    </div>
                <?php endif; ?>

                <div class="container">
                    <div class="head-section">
                        <div class="head-section__right">
                            <i class="icon-squer-star"></i>
                            <span><?php echo esc_html($settings['section_title']); ?></span>
                        </div>
                        <?php if ($arrow_placement === 'header') : ?>
                            <div class="ishop-slider-arrows ishop-slider-arrows--header">
                                <?php foreach (['prev' => 'right', 'next' => 'left'] as $direction => $side) : ?>
                                    <button type="button"
                                        class="ishop-slider-arrow ishop-slider-arrow--header ishop-slider-arrow--<?php echo esc_attr($side); ?> swiper-<?php echo esc_attr($direction); ?>"
                                        aria-label="<?php echo $direction === 'prev' ? esc_attr__('اسلاید قبلی', 'ishop') : esc_attr__('اسلاید بعدی', 'ishop'); ?>">
                                        <i class="icon-arr-<?php echo esc_attr($side); ?>" aria-hidden="true"></i>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($settings['show_more_url']['url'] ?? '#'); ?>" class="head-section__more">
                            <?php echo esc_html($settings['show_more_text']); ?>
                            <i class="icon-arr-left-foot"></i>
                        </a>
                    </div>
                </div>

                <div class="container ishop-slider-track <?php echo esc_attr($show_banner ? 'con-inner-' . ($banner_position == 'left' ? 'baby' : 'classic') : 'con-inner-no-banner'); ?>">

                    <?php if ($arrow_placement === 'beside') : ?>
                        <div class="ishop-slider-arrows ishop-slider-arrows--beside">
                            <?php foreach ($side_arrow as $direction => $side) : ?>
                                <button type="button"
                                    class="ishop-slider-arrow ishop-slider-arrow--<?php echo esc_attr($side); ?> swiper-<?php echo esc_attr($direction); ?>"
                                    aria-label="<?php echo $direction === 'prev' ? esc_attr__('اسلاید قبلی', 'ishop') : esc_attr__('اسلاید بعدی', 'ishop'); ?>">
                                    <i class="icon-arr-<?php echo esc_attr($side); ?>" aria-hidden="true"></i>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="<?php echo esc_attr($container_class); ?>__collections">

                        <?php if ($show_banner && $banner_position == 'left'): ?>
                            <div class="<?php echo esc_attr($container_class); ?>__baner">
                                <a href="<?php echo esc_url($settings['banner_link']['url'] ?? '#'); ?>">
                                    <img src="<?php echo (!empty($settings['banner_image']['url'])) ? esc_url($settings['banner_image']['url']) : esc_url(theme_assets . '/img/empty-images/cat-no-thumb.png'); ?>" title="<?php echo esc_attr($settings['section_title']); ?>" alt="<?php echo esc_attr($settings['section_title']); ?>">
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="swiper-container" dir="rtl">
                            <div class="swiper-wrapper">
                                <?php while ($query->have_posts()) : $query->the_post(); ?>
                                    <div class="swiper-slide">
                                        <?php
                                        set_query_var('product_id', get_the_ID());
                                        set_query_var('slide_count', (float)$settings['post_per_view']);
                                        get_template_part('template-parts/content/content', 'product', ['is_collection_slider' => true]);
                                        ?>
                                    </div>
                                <?php endwhile; ?>
                            </div>

                            <?php if ($settings['show_dots'] === 'yes'): ?>
                                <div class="swiper-pagination"></div>
                            <?php endif; ?>
                        </div>

                        <?php if ($show_banner && $banner_position == 'right'): ?>
                            <div class="<?php echo esc_attr($container_class); ?>__baner">
                                <a href="<?php echo esc_url($settings['banner_link']['url'] ?? '#'); ?>">
                                    <img src="<?php echo (!empty($settings['banner_image']['url'])) ? esc_url($settings['banner_image']['url']) : esc_url(theme_assets . '/img/empty-images/cat-no-thumb.png'); ?>" title="<?php echo esc_attr($settings['section_title']); ?>" alt="<?php echo esc_attr($settings['section_title']); ?>">
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <?php if ($banner_position == 'bottom' && $show_banner): ?>
                    <div class="banner-bottom">
                        <a href="<?php echo esc_url($settings['banner_link']['url'] ?? '#'); ?>">
                            <img src="<?php echo (!empty($settings['banner_image']['url'])) ? esc_url($settings['banner_image']['url']) : esc_url(theme_assets . '/img/empty-images/cat-no-thumb.png'); ?>" title="<?php echo esc_attr($settings['section_title']); ?>" alt="<?php echo esc_attr($settings['section_title']); ?>">
                        </a>
                    </div>
                <?php endif; ?>

            </div>

            <script>
                (function($) {
                    $(document).ready(function() {
                        const swiperConfig = {
                            slidesPerView: <?php echo (float)$settings['post_per_view']; ?>,
                            spaceBetween: <?php echo absint($settings['slides_space']); ?>,
                            loop: <?php echo $settings['loop'] === 'yes' ? 'true' : 'false'; ?>,
                            speed: <?php echo absint($settings['speed']); ?>,
                            <?php if ($settings['autoplay'] === 'yes'): ?>
                                autoplay: {
                                    delay: <?php echo absint($settings['autoplay_delay']); ?>,
                                    disableOnInteraction: <?php echo $settings['autoplay_disable_on_interaction'] === 'yes' ? 'true' : 'false'; ?>,
                                },
                            <?php endif; ?>
                            <?php if ($arrow_placement) : ?>
                                a11y: {
                                    prevSlideMessage: <?php echo wp_json_encode(__('اسلاید قبلی', 'ishop'), JSON_HEX_TAG); ?>,
                                    nextSlideMessage: <?php echo wp_json_encode(__('اسلاید بعدی', 'ishop'), JSON_HEX_TAG); ?>
                                },
                                navigation: {
                                    <?php if ($arrow_placement === 'header' || isset($side_arrow['prev'])) : ?>
                                        prevEl: '.<?php echo esc_js($uniqid_slider); ?> .ishop-slider-arrows .swiper-prev',
                                    <?php else : ?>
                                        prevEl: null,
                                    <?php endif; ?>
                                    <?php if ($arrow_placement === 'header' || isset($side_arrow['next'])) : ?>
                                        nextEl: '.<?php echo esc_js($uniqid_slider); ?> .ishop-slider-arrows .swiper-next',
                                    <?php else : ?>
                                        nextEl: null,
                                    <?php endif; ?>
                                },
                            <?php endif; ?>
                            <?php if ($settings['show_dots'] === 'yes'): ?>
                                pagination: {
                                    el: '.<?php echo esc_js($uniqid_slider); ?> .swiper-pagination',
                                    clickable: true,
                                },
                            <?php endif; ?>
                            breakpoints: {
                                1500: {
                                    slidesPerView: <?php echo (float)$settings['post_per_view']; ?>,
                                    spaceBetween: <?php echo absint($settings['slides_space']); ?>,
                                },
                                1200: {
                                    slidesPerView: Math.min(3, <?php echo (float)$settings['post_per_view']; ?>),
                                    spaceBetween: 10,
                                },
                                993: {
                                    slidesPerView: Math.min(2.5, <?php echo (float)$settings['post_per_view']; ?>),
                                    spaceBetween: 8,
                                },
                                992: {
                                    slidesPerView: Math.min(2.5, <?php echo (float)$settings['post_per_view']; ?>),
                                    spaceBetween: 10,
                                },
                                768: {
                                    slidesPerView: Math.min(2.3, <?php echo (float)$settings['post_per_view']; ?>),
                                    spaceBetween: 10,
                                },
                                576: {
                                    slidesPerView: <?php echo $mobile_post_per_view; ?>,
                                    spaceBetween: 10,
                                },
                                300: {
                                    slidesPerView: <?php echo $mobile_post_per_view; ?>,
                                    spaceBetween: 10,
                                }
                            }
                        };

                        new Swiper('.<?php echo esc_js($uniqid_slider); ?> .swiper-container', swiperConfig);
                    });
                })(jQuery);
            </script>
<?php
        }

        wp_reset_postdata();
    }

    protected function _content_template() {
    }
}
