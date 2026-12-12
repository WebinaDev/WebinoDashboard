<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_block';
    }

    public function get_title() {
        return 'بلاگ 1';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog1';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوای بلاگ', 'elementor-custom-widget'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('تعداد نمایش محتوا', 'elementor-custom-widget'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 1,
                'max' => 20,
                'description' => __('تعداد پست‌های نمایش داده شده در سایدبار (پست اصلی جداگانه نمایش داده می‌شود)', 'elementor-custom-widget'),
            ]
        );

        $this->end_controls_section();

        // Query Settings Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('تنظیمات کوئری', 'elementor-custom-widget'),
            ]
        );

        $this->add_control(
            'query_type',
            [
                'label' => __('نوع کوئری', 'elementor-custom-widget'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'all',
                'options' => [
                    'all' => __('همه پست‌ها', 'elementor-custom-widget'),
                    'category' => __('دسته‌بندی خاص', 'elementor-custom-widget'),
                    'specific' => __('پست‌های خاص', 'elementor-custom-widget'),
                ],
            ]
        );

        $this->add_control(
            'categories',
            [
                'label' => __('انتخاب دسته بندی', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'post',
                        'taxonomy' => 'category',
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
                        'post_type' => 'post',
                        'taxonomy' => 'category',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'tags',
            [
                'label' => __('برچسب‌ها', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'post',
                        'taxonomy' => 'post_tag',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'exclude_tags',
            [
                'label' => __('مستثنی کردن برچسب ها', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'post',
                        'taxonomy' => 'post_tag',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'specific_posts',
            [
                'label' => __('انتخاب پست‌های خاص', 'elementor-custom-widget'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'post',
                    'query' => [
                        'post_type' => 'post',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'exclude_posts',
            [
                'label' => __('مستثنی کردن پست‌ها', 'elementor-custom-widget'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'post',
                    'query' => [
                        'post_type' => 'post',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'query_type!' => 'specific',
                ],
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => __('مرتب سازی بر اساس', 'elementor-custom-widget'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => __('تاریخ', 'elementor-custom-widget'),
                    'modified' => __('تاریخ ویرایش', 'elementor-custom-widget'),
                    'title' => __('عنوان', 'elementor-custom-widget'),
                    'name' => __('نام (slug)', 'elementor-custom-widget'),
                    'author' => __('نویسنده', 'elementor-custom-widget'),
                    'comment_count' => __('تعداد نظرات', 'elementor-custom-widget'),
                    'menu_order' => __('ترتیب منو', 'elementor-custom-widget'),
                    'rand' => __('تصادفی', 'elementor-custom-widget'),
                    'ID' => __('شناسه پست', 'elementor-custom-widget'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('ترتیب', 'elementor-custom-widget'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC' => __('نزولی', 'elementor-custom-widget'),
                    'ASC' => __('صعودی', 'elementor-custom-widget'),
                ],
            ]
        );

        $this->add_control(
            'offset',
            [
                'label' => __('تعداد رد شدن', 'elementor-custom-widget'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'description' => __('تعداد پست‌هایی که باید رد شوند', 'elementor-custom-widget'),
            ]
        );

        $this->end_controls_section();

        // Author & Post Status Section
        $this->start_controls_section(
            'section_author_status',
            [
                'label' => __('نویسنده و وضعیت', 'elementor-custom-widget'),
            ]
        );

        $this->add_control(
            'authors',
            [
                'label' => __('نویسندگان', 'elementor-custom-widget'),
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

        $this->add_control(
            'exclude_authors',
            [
                'label' => __('مستثنی کردن نویسندگان', 'elementor-custom-widget'),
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

        $this->add_control(
            'post_status',
            [
                'label' => __('وضعیت پست', 'elementor-custom-widget'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    'publish' => __('منتشر شده', 'elementor-custom-widget'),
                    'private' => __('خصوصی', 'elementor-custom-widget'),
                    'draft' => __('پیش‌نویس', 'elementor-custom-widget'),
                    'pending' => __('در انتظار بررسی', 'elementor-custom-widget'),
                ],
                'multiple' => true,
                'default' => ['publish'],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'has_thumbnail',
            [
                'label' => __('فقط پست‌های دارای تصویر شاخص', 'elementor-custom-widget'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'sticky_posts',
            [
                'label' => __('پست‌های چسبان', 'elementor-custom-widget'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => __('شامل همه', 'elementor-custom-widget'),
                    'only' => __('فقط چسبان', 'elementor-custom-widget'),
                    'exclude' => __('حذف چسبان', 'elementor-custom-widget'),
                ],
                'default' => '',
            ]
        );

        $this->end_controls_section();

        // Date Filters Section
        $this->start_controls_section(
            'section_date_filters',
            [
                'label' => __('فیلترهای تاریخی', 'elementor-custom-widget'),
            ]
        );

        $this->add_control(
            'date_type',
            [
                'label' => __('نوع تاریخ', 'elementor-custom-widget'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    ''          => __('بدون فیلتر', 'elementor-custom-widget'),
                    'relative'  => __('نسبی', 'elementor-custom-widget'),
                    'range'     => __('بازه زمانی', 'elementor-custom-widget'),
                ],
                'default' => '',
            ]
        );

        $this->add_control(
            'date_relative',
            [
                'label' => __('تاریخ نسبی', 'elementor-custom-widget'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'today'     => __('امروز', 'elementor-custom-widget'),
                    'yesterday' => __('دیروز', 'elementor-custom-widget'),
                    'week'      => __('این هفته', 'elementor-custom-widget'),
                    'month'     => __('این ماه', 'elementor-custom-widget'),
                    'year'      => __('امسال', 'elementor-custom-widget'),
                    'last_week' => __('هفته گذشته', 'elementor-custom-widget'),
                    'last_month' => __('ماه گذشته', 'elementor-custom-widget'),
                    'last_year' => __('سال گذشته', 'elementor-custom-widget'),
                ],
                'condition' => [
                    'date_type' => 'relative',
                ],
            ]
        );

        $this->add_control(
            'date_from',
            [
                'label' => __('از تاریخ', 'elementor-custom-widget'),
                'type' => Controls_Manager::DATE_TIME,
                'condition' => [
                    'date_type' => 'range',
                ],
            ]
        );

        $this->add_control(
            'date_to',
            [
                'label' => __('تا تاریخ', 'elementor-custom-widget'),
                'type' => Controls_Manager::DATE_TIME,
                'condition' => [
                    'date_type' => 'range',
                ],
            ]
        );

        $this->end_controls_section();

        // Custom Fields Section
        $this->start_controls_section(
            'section_custom_fields',
            [
                'label' => __('فیلدهای سفارشی', 'elementor-custom-widget'),
            ]
        );

        $this->add_control(
            'meta_key',
            [
                'label' => __('کلید متا', 'elementor-custom-widget'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_value',
            [
                'label' => __('مقدار متا', 'elementor-custom-widget'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_compare',
            [
                'label' => __('نوع مقایسه', 'elementor-custom-widget'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '='     => __('برابر با', 'elementor-custom-widget'),
                    '!='    => __('برابر نیست با', 'elementor-custom-widget'),
                    '>'     => __('بزرگتر از', 'elementor-custom-widget'),
                    '>='    => __('بزرگتر مساوی', 'elementor-custom-widget'),
                    '<'     => __('کوچکتر از', 'elementor-custom-widget'),
                    '<='    => __('کوچکتر مساوی', 'elementor-custom-widget'),
                    'LIKE'  => __('شامل', 'elementor-custom-widget'),
                    'NOT LIKE' => __('شامل نیست', 'elementor-custom-widget'),
                    'IN'    => __('در لیست', 'elementor-custom-widget'),
                    'NOT IN' => __('در لیست نیست', 'elementor-custom-widget'),
                    'EXISTS' => __('وجود دارد', 'elementor-custom-widget'),
                    'NOT EXISTS' => __('وجود ندارد', 'elementor-custom-widget'),
                ],
                'default' => '=',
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

    /**
     * Helper function to build the main query arguments
     */
    private function build_query_args($settings, $posts_per_page = -1, $post_not_in = []) {
        $args = [
            'post_type' => 'post',
            'post_status' => !empty($settings['post_status']) ? $settings['post_status'] : ['publish'],
            'posts_per_page' => $posts_per_page,
            'orderby' => !empty($settings['orderby']) ? $settings['orderby'] : 'date',
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
        ];

        // Handle offset
        if (!empty($settings['offset']) && absint($settings['offset']) > 0) {
            $args['offset'] = absint($settings['offset']);
        }

        // Exclude posts
        if (!empty($post_not_in)) {
            $args['post__not_in'] = $post_not_in;
        }

        // Build Tax Query
        $tax_query = [];

        // Categories - FIXED
        $category_ids = $this->extract_term_ids($settings['categories']);
        if (!empty($category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'category',
                'field' => 'term_id',
                'terms' => $category_ids,
                'operator' => 'IN',
            ];
        }

        // Exclude Categories - FIXED
        $exclude_category_ids = $this->extract_term_ids($settings['exclude_categories']);
        if (!empty($exclude_category_ids)) {
            $tax_query[] = [
                'taxonomy' => 'category',
                'field' => 'term_id',
                'terms' => $exclude_category_ids,
                'operator' => 'NOT IN',
            ];
        }

        // Tags - FIXED
        $tag_ids = $this->extract_term_ids($settings['tags']);
        if (!empty($tag_ids)) {
            $tax_query[] = [
                'taxonomy' => 'post_tag',
                'field' => 'term_id',
                'terms' => $tag_ids,
                'operator' => 'IN',
            ];
        }

        // Exclude Tags - FIXED
        $exclude_tag_ids = $this->extract_term_ids($settings['exclude_tags']);
        if (!empty($exclude_tag_ids)) {
            $tax_query[] = [
                'taxonomy' => 'post_tag',
                'field' => 'term_id',
                'terms' => $exclude_tag_ids,
                'operator' => 'NOT IN',
            ];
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

        // Has thumbnail
        if ($settings['has_thumbnail'] === 'yes') {
            $meta_query[] = [
                'key' => '_thumbnail_id',
                'compare' => 'EXISTS',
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

        // Apply meta query if exists
        if (!empty($meta_query)) {
            $args['meta_query'] = $meta_query;
            if (count($meta_query) > 1) {
                $args['meta_query']['relation'] = 'AND';
            }
        }

        // Handle specific posts - FIXED
        if ($settings['query_type'] === 'specific' && !empty($settings['specific_posts'])) {
            $specific_post_ids = $this->extract_post_ids($settings['specific_posts']);
            if (!empty($specific_post_ids)) {
                $args['post__in'] = $specific_post_ids;
                $args['orderby'] = 'post__in';
            }
        }

        // Exclude specific posts - FIXED
        $exclude_ids = $this->extract_post_ids($settings['exclude_posts']);
        if (!empty($exclude_ids)) {
            if (!empty($args['post__not_in'])) {
                $args['post__not_in'] = array_merge($args['post__not_in'], $exclude_ids);
            } else {
                $args['post__not_in'] = $exclude_ids;
            }
        }

        // Author filters - FIXED
        $author_ids = $this->extract_post_ids($settings['authors']);
        if (!empty($author_ids)) {
            $args['author__in'] = $author_ids;
        }

        $exclude_author_ids = $this->extract_post_ids($settings['exclude_authors']);
        if (!empty($exclude_author_ids)) {
            $args['author__not_in'] = $exclude_author_ids;
        }

        // Sticky posts handling
        if ($settings['sticky_posts'] === 'only') {
            $sticky = get_option('sticky_posts');
            $args['post__in'] = !empty($sticky) ? $sticky : [0]; // Use 0 if no sticky posts
        } elseif ($settings['sticky_posts'] === 'exclude') {
            $sticky = get_option('sticky_posts');
            if (!empty($sticky)) {
                if (!empty($args['post__not_in'])) {
                    $args['post__not_in'] = array_merge($args['post__not_in'], $sticky);
                } else {
                    $args['post__not_in'] = $sticky;
                }
            }
        }

        // Date Query
        $date_query = $this->build_date_query($settings);
        if (!empty($date_query)) {
            $args['date_query'] = $date_query;
        }

        return $args;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $posts_per_page = !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 3;

        // Build query arguments for the featured post (first post)
        $args1 = $this->build_query_args($settings, 1);
        $loop1 = ishop_cached_query($args1);
        $post_not_in = [];

?>
        <div class="index-blog">
            <div class="container">
                <div class="head-section">
                    <div class="head-section__right">
                        <i class="icon-squer-star"></i>
                        <span><?php esc_html_e('وبلاگ', 'elementor-custom-widget'); ?> </span>
                    </div>
                    <a href="<?php echo esc_url(site_url('/blog')); ?>" title="<?php esc_attr_e('مشاهده همه', 'elementor-custom-widget'); ?>" class="head-section__more">
                        <?php esc_html_e('مشاهده همه', 'elementor-custom-widget'); ?>
                        <i class="icon-arr-left-foot"></i>
                    </a>
                </div>
                <div class="row p14">
                    <div class="col-xl-13 col-lg-13">
                        <?php
                        if ($loop1->have_posts()) :
                            while ($loop1->have_posts()) :
                                $loop1->the_post();
                                $post_not_in[] = get_the_ID();
                        ?>
                                <div class="index-blog__pics d-block">
                                    <a href="<?php the_permalink(); ?>">
                                        <div class="row">
                                            <div class="col-xl-24">
                                                <?php
                                                $thumbnail_id = get_post_thumbnail_id();
                                                echo wp_get_attachment_image($thumbnail_id, 'full');
                                                ?>
                                            </div>
                                        </div>
                                        <div class="index-blog__pics-over">
                                            <h2><?php the_title(); ?></h2>
                                            <div class="index-blog__over-tools">
                                                <div class="index-blog__over-user">
                                                    <i class="icon-user"></i>
                                                    <span><?php the_author(); ?></span>
                                                </div>
                                                <div class="index-blog__over-calender">
                                                    <i class="icon-calender"></i>
                                                    <?php
                                                    // Raw GMT timestamp, immune to other Jalali plugins' filters
                                                    $modified_timestamp = get_post_timestamp(get_the_ID(), 'modified');
                                                    ?>
                                                    <span><?php
                                                            if (function_exists('ishop_jdate')) {
                                                                echo esc_html(ishop_jdate('d F Y', $modified_timestamp));
                                                            } else {
                                                                echo esc_html(get_the_modified_date());
                                                            }
                                                            ?></span>
                                                </div>
                                                <div class="index-blog__over-comment">
                                                    <i class="icon-comment"></i>
                                                    <span><?php echo absint(get_comments_number()); ?></span>
                                                </div>
                                                <div class="index-blog__over-time">
                                                    <i class="icon-clock"></i>
                                                    <span><?php
                                                            if (function_exists('get_reading_time')) {
                                                                echo esc_html(get_reading_time(get_the_ID()));
                                                            }
                                                            ?></span>
                                                    <em><?php esc_html_e('دقیقه', 'elementor-custom-widget'); ?></em>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                    <?php
                    // Build query arguments for sidebar posts (excluding the featured post)
                    $args2 = $this->build_query_args($settings, $posts_per_page, $post_not_in);
                    $loop2 = ishop_cached_query($args2);
                    ?>
                    <div class="col-xl-11 col-lg-11">
                        <div class="index-blog__blogs">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    <?php
                                    if ($loop2->have_posts()) :
                                        while ($loop2->have_posts()) :
                                            $loop2->the_post();
                                    ?>
                                            <div class="swiper-slide">
                                                <div class="index-blog__items">
                                                    <div class="row p14">
                                                        <div class="col-xl-7 col-md-7 col-xs-7 col-10">
                                                            <a class="index-blog__blog-img" href="<?php the_permalink(); ?>">
                                                                <?php
                                                                $thumbnail_id = get_post_thumbnail_id();
                                                                echo wp_get_attachment_image($thumbnail_id, 'full');
                                                                ?>
                                                                <div class="index-blog__blog-time">
                                                                    <i class="icon-clock"></i>
                                                                    <span><?php
                                                                            if (function_exists('get_reading_time')) {
                                                                                echo esc_html(get_reading_time(get_the_ID()));
                                                                            }
                                                                            ?></span>
                                                                    <em><?php esc_html_e('دقیقه', 'elementor-custom-widget'); ?></em>
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="col-xl-17 col-md-17 col-xs-17 col-14 mb-blog">
                                                            <div class="index-blog__blog-desc">
                                                                <h2>
                                                                    <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr(get_the_title()); ?>">
                                                                        <?php the_title(); ?>
                                                                    </a>
                                                                </h2>
                                                                <?php the_excerpt(); ?>
                                                                <div class="index-blog__blog-foot">
                                                                    <div class="index-blog__blog-foot-r">
                                                                        <div class="index-blog__blog-user">
                                                                            <i class="icon-user"></i>
                                                                            <span><?php the_author(); ?></span>
                                                                        </div>
                                                                        <div class="index-blog__blog-calender">
                                                                            <i class="icon-calender"></i>
                                                                            <?php
                                                                            // Raw GMT timestamp, immune to other Jalali plugins' filters
                                                                            $modified_timestamp = get_post_timestamp(get_the_ID(), 'modified');
                                                                            ?>
                                                                            <span><?php
                                                                                    if (function_exists('ishop_jdate')) {
                                                                                        echo esc_html(ishop_jdate('d F Y', $modified_timestamp));
                                                                                    } else {
                                                                                        echo esc_html(get_the_modified_date());
                                                                                    }
                                                                                    ?></span>
                                                                        </div>
                                                                        <div class="index-blog__blog-comment">
                                                                            <i class="icon-comment"></i>
                                                                            <span><?php echo absint(get_comments_number()); ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr(get_the_title()); ?>" class="index-blog__blog-more">
                                                                        <?php esc_html_e('مطالعه کن', 'elementor-custom-widget'); ?>
                                                                        <i class="icon-arr-left"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        endwhile;
                                        wp_reset_postdata();
                                    endif;
                                    ?>
                                </div>
                            </div>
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
