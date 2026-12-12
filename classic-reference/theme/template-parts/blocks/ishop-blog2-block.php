<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog2_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog2_block';
    }

    public function get_title() {
        return 'بلاگ 2';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog2';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'plugin-domain'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('جدیدترین مطالب وبلاگ', 'plugin-domain'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'show_more_url',
            [
                'label' => __('لینک مشاهده بیشتر', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => esc_url(site_url('/blog')),
                ],
                'placeholder' => __('https://example.com', 'plugin-domain'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // Query Settings Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('تنظیمات کوئری', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'query_type',
            [
                'label' => __('نوع کوئری', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'all',
                'options' => [
                    'all' => __('همه پست‌ها', 'plugin-domain'),
                    'category' => __('دسته‌بندی خاص', 'plugin-domain'),
                    'specific' => __('پست‌های خاص', 'plugin-domain'),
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
                'label' => __('انتخاب پست‌های خاص', 'plugin-domain'),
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
                'label' => __('مستثنی کردن پست‌ها', 'plugin-domain'),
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
                'label' => __('مرتب سازی بر اساس', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => __('تاریخ', 'plugin-domain'),
                    'modified' => __('تاریخ ویرایش', 'plugin-domain'),
                    'title' => __('عنوان', 'plugin-domain'),
                    'name' => __('نام (slug)', 'plugin-domain'),
                    'author' => __('نویسنده', 'plugin-domain'),
                    'comment_count' => __('تعداد نظرات', 'plugin-domain'),
                    'menu_order' => __('ترتیب منو', 'plugin-domain'),
                    'rand' => __('تصادفی', 'plugin-domain'),
                    'ID' => __('شناسه پست', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('ترتیب', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC' => __('نزولی', 'plugin-domain'),
                    'ASC' => __('صعودی', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'offset',
            [
                'label' => __('تعداد رد شدن', 'plugin-domain'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'description' => __('تعداد پست‌هایی که باید رد شوند', 'plugin-domain'),
            ]
        );

        $this->end_controls_section();

        // Author & Post Status Section
        $this->start_controls_section(
            'section_author_status',
            [
                'label' => __('نویسنده و وضعیت', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'authors',
            [
                'label' => __('نویسندگان', 'plugin-domain'),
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
                'label' => __('مستثنی کردن نویسندگان', 'plugin-domain'),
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
                'label' => __('وضعیت پست', 'plugin-domain'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    'publish' => __('منتشر شده', 'plugin-domain'),
                    'private' => __('خصوصی', 'plugin-domain'),
                    'draft' => __('پیش‌نویس', 'plugin-domain'),
                    'pending' => __('در انتظار بررسی', 'plugin-domain'),
                ],
                'multiple' => true,
                'default' => ['publish'],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'has_thumbnail',
            [
                'label' => __('فقط پست‌های دارای تصویر شاخص', 'plugin-domain'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'sticky_posts',
            [
                'label' => __('پست‌های چسبان', 'plugin-domain'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => __('شامل همه', 'plugin-domain'),
                    'only' => __('فقط چسبان', 'plugin-domain'),
                    'exclude' => __('حذف چسبان', 'plugin-domain'),
                ],
                'default' => '',
            ]
        );

        $this->end_controls_section();

        // Date Filters Section
        $this->start_controls_section(
            'section_date_filters',
            [
                'label' => __('فیلترهای تاریخی', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'date_type',
            [
                'label' => __('نوع تاریخ', 'plugin-domain'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    ''          => __('بدون فیلتر', 'plugin-domain'),
                    'relative'  => __('نسبی', 'plugin-domain'),
                    'range'     => __('بازه زمانی', 'plugin-domain'),
                ],
                'default' => '',
            ]
        );

        $this->add_control(
            'date_relative',
            [
                'label' => __('تاریخ نسبی', 'plugin-domain'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'today'     => __('امروز', 'plugin-domain'),
                    'yesterday' => __('دیروز', 'plugin-domain'),
                    'week'      => __('این هفته', 'plugin-domain'),
                    'month'     => __('این ماه', 'plugin-domain'),
                    'year'      => __('امسال', 'plugin-domain'),
                    'last_week' => __('هفته گذشته', 'plugin-domain'),
                    'last_month' => __('ماه گذشته', 'plugin-domain'),
                    'last_year' => __('سال گذشته', 'plugin-domain'),
                ],
                'condition' => [
                    'date_type' => 'relative',
                ],
            ]
        );

        $this->add_control(
            'date_from',
            [
                'label' => __('از تاریخ', 'plugin-domain'),
                'type' => Controls_Manager::DATE_TIME,
                'condition' => [
                    'date_type' => 'range',
                ],
            ]
        );

        $this->add_control(
            'date_to',
            [
                'label' => __('تا تاریخ', 'plugin-domain'),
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
                'label' => __('فیلدهای سفارشی', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'meta_key',
            [
                'label' => __('کلید متا', 'plugin-domain'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_value',
            [
                'label' => __('مقدار متا', 'plugin-domain'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'meta_compare',
            [
                'label' => __('نوع مقایسه', 'plugin-domain'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '='     => __('برابر با', 'plugin-domain'),
                    '!='    => __('برابر نیست با', 'plugin-domain'),
                    '>'     => __('بزرگتر از', 'plugin-domain'),
                    '>='    => __('بزرگتر مساوی', 'plugin-domain'),
                    '<'     => __('کوچکتر از', 'plugin-domain'),
                    '<='    => __('کوچکتر مساوی', 'plugin-domain'),
                    'LIKE'  => __('شامل', 'plugin-domain'),
                    'NOT LIKE' => __('شامل نیست', 'plugin-domain'),
                    'IN'    => __('در لیست', 'plugin-domain'),
                    'NOT IN' => __('در لیست نیست', 'plugin-domain'),
                    'EXISTS' => __('وجود دارد', 'plugin-domain'),
                    'NOT EXISTS' => __('وجود ندارد', 'plugin-domain'),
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
    private function build_query_args($settings, $posts_per_page = -1, $offset = 0) {
        $args = [
            'post_type' => 'post',
            'post_status' => !empty($settings['post_status']) ? $settings['post_status'] : ['publish'],
            'posts_per_page' => $posts_per_page,
            'orderby' => !empty($settings['orderby']) ? $settings['orderby'] : 'date',
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
        ];

        // Handle offset - combine widget offset with call offset
        $total_offset = $offset;
        if (!empty($settings['offset']) && absint($settings['offset']) > 0) {
            $total_offset += absint($settings['offset']);
        }
        if ($total_offset > 0) {
            $args['offset'] = $total_offset;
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

        // Custom meta field - FIXED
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
            $args['post__not_in'] = $exclude_ids;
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
        $section_title = $settings['section_title'];
        $show_more_url = $settings['show_more_url']['url'];

?>
        <div class="container">
            <div class="blog__latest">
                <div class="head-section head-section--blog">
                    <div class="head-section__right head-section__right--blog">
                        <span><?php echo esc_html($section_title); ?></span>
                    </div>
                    <?php if ($show_more_url) { ?>
                        <a href="<?php echo esc_url($show_more_url); ?>" class="head-section__more head-section__more--blog">
                            مشاهده همه
                            <i class="icon-arr-left-foot"></i>
                        </a>
                    <?php } ?>
                </div>

                <div class="row p24">
                    <?php
                    // First query: Featured post (1 post)
                    $args1 = $this->build_query_args($settings, 1, 0);
                    $loop1 = ishop_cached_query($args1);

                    if ($loop1->have_posts()) {
                        while ($loop1->have_posts()) {
                            $loop1->the_post(); ?>
                            <a class="col-xl-12 col-lg-12 col-md-12 d-block" href="<?php the_permalink(); ?>">
                                <div class="blog__latest-big">
                                    <?php
                                    $thumbnail_id = get_post_thumbnail_id();
                                    echo wp_get_attachment_image($thumbnail_id, 'full');
                                    ?>
                                    <div class="blog__latest-big-over">
                                        <h2><?php echo esc_html(get_the_title()); ?></h2>
                                        <div class="blog__latest-big-over-foot">
                                            <div class="blog__latest-big-user">
                                                <i class="icon-user"></i>
                                                <span><?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                                            </div>
                                            <div class="blog__latest-big-date">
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
                                            <div class="blog__latest-big-comment">
                                                <i class="icon-comment"></i>
                                                <span><?php echo esc_html(get_comments_number(get_the_ID())); ?></span>
                                            </div>
                                            <div class="blog__latest-big-time">
                                                <i class="icon-clock"></i>
                                                <span>
                                                    <?php if (function_exists('get_reading_time')) { ?>
                                                        <em><?php echo esc_html(get_reading_time(get_the_ID())); ?></em>دقیقه
                                                    <?php } ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                    <?php }
                    }
                    wp_reset_postdata(); ?>


                    <?php
                    // Second query: Small posts (4 posts with offset 1)
                    $args2 = $this->build_query_args($settings, 4, 1);
                    $loop2 = ishop_cached_query($args2);

                    if ($loop2->have_posts()) {
                        while ($loop2->have_posts()) {
                            $loop2->the_post(); ?>
                            <div class="col-xl-6 col-lg-12 col-md-12 ">
                                <div class="single-blog__relate-post">
                                    <figure>
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id();
                                            echo wp_get_attachment_image($thumbnail_id, 'full');
                                            ?>
                                        </a>
                                    </figure>
                                    <div class="single-blog__relate-caption">
                                        <h2>
                                            <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a>
                                        </h2>
                                        <?php the_excerpt(); ?>
                                        <div class="single-blog__relate-foot">
                                            <div class="single-blog__relate-foot-r">
                                                <?php if (function_exists('get_reading_time')) { ?>
                                                    <i class="icon-clock"></i>
                                                    <em><?php echo esc_html(get_reading_time(get_the_ID())); ?></em>
                                                    <span>دقیقه</span>
                                                <?php } ?>
                                            </div>
                                            <div class="single-blog__relate-foot-l">
                                                <span>
                                                    <?php echo esc_html(get_comments_number(get_the_ID())); ?>
                                                    <i class="icon-comment"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php }
                    }
                    wp_reset_postdata(); ?>


                    <?php
                    // Third query: Second featured post (1 post with offset 5)
                    $args3 = $this->build_query_args($settings, 1, 5);
                    $loop3 = ishop_cached_query($args3);

                    if ($loop3->have_posts()) {
                        while ($loop3->have_posts()) {
                            $loop3->the_post(); ?>
                            <div class="col-xl-12 col-lg-12 col-md-12 ">
                                <div class="blog__latest-big">
                                    <?php
                                    $thumbnail_id = get_post_thumbnail_id();
                                    echo wp_get_attachment_image($thumbnail_id, 'full');
                                    ?>
                                    <div class="blog__latest-big-over">
                                        <h2>
                                            <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a>
                                        </h2>
                                        <div class="blog__latest-big-over-foot">
                                            <div class="blog__latest-big-user">
                                                <i class="icon-user"></i>
                                                <span><?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                                            </div>
                                            <div class="blog__latest-big-date">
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
                                            <div class="blog__latest-big-comment">
                                                <i class="icon-comment"></i>
                                                <span><?php echo esc_html(get_comments_number(get_the_ID())); ?></span>
                                            </div>
                                            <div class="blog__latest-big-time">
                                                <i class="icon-clock"></i>
                                                <span>
                                                    <?php if (function_exists('get_reading_time')) { ?>
                                                        <em><?php echo esc_html(get_reading_time(get_the_ID())); ?></em>دقیقه
                                                    <?php } ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php }
                    }
                    wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
<?php
    }

    protected function _content_template() {
    }
}
