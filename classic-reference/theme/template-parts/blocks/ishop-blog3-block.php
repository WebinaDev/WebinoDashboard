<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog3_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog3_block';
    }

    public function get_title() {
        return 'بلاگ 3';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog3';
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
            'posts_per_page',
            [
                'label' => __('تعداد نمایش پست', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 20,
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
                    'meta_value_num' => __('مقدار متا (عدد)', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'meta_key_for_orderby',
            [
                'label' => __('کلید متا برای مرتب‌سازی', 'plugin-domain'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => __('post_views_count', 'plugin-domain'),
                'description' => __('برای مرتب‌سازی بر اساس بازدید از post_views_count استفاده کنید', 'plugin-domain'),
                'condition' => [
                    'orderby' => 'meta_value_num',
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

        $this->add_control(
            'min_views',
            [
                'label' => __('حداقل تعداد بازدید', 'plugin-domain'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'description' => __('فقط پست‌هایی که حداقل این تعداد بازدید دارند', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'min_comments',
            [
                'label' => __('حداقل تعداد نظرات', 'plugin-domain'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'description' => __('فقط پست‌هایی که حداقل این تعداد نظر دارند', 'plugin-domain'),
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

    protected function render() {
        $settings = $this->get_settings_for_display();
        $section_title = $settings['section_title'];

        // Build query arguments
        $args = [
            'post_type' => 'post',
            'post_status' => !empty($settings['post_status']) ? $settings['post_status'] : ['publish'],
            'posts_per_page' => !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 4,
            'orderby' => !empty($settings['orderby']) ? $settings['orderby'] : 'date',
            'order' => !empty($settings['order']) ? $settings['order'] : 'DESC',
        ];

        // Handle offset
        if (!empty($settings['offset']) && absint($settings['offset']) > 0) {
            $args['offset'] = absint($settings['offset']);
        }

        // Handle meta key for orderby
        if ($settings['orderby'] === 'meta_value_num' && !empty($settings['meta_key_for_orderby'])) {
            $args['meta_key'] = sanitize_text_field($settings['meta_key_for_orderby']);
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

        // Minimum views filter
        if (!empty($settings['min_views']) && absint($settings['min_views']) > 0) {
            $meta_query[] = [
                'key' => 'post_views_count',
                'value' => absint($settings['min_views']),
                'type' => 'NUMERIC',
                'compare' => '>=',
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

        // Minimum comments filter
        if (!empty($settings['min_comments']) && absint($settings['min_comments']) > 0) {
            $args['comment_count'] = [
                'value' => absint($settings['min_comments']),
                'compare' => '>=',
            ];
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

        $popular_query = ishop_cached_query($args);

?>
        <div class="container">
            <div class="blog__popular">
                <div class="head-section head-section--blog">
                    <div class="head-section__right head-section__right--blog">
                        <span><?php echo esc_html($section_title); ?></span>
                    </div>
                </div>
                <div class="row p24">
                    <?php
                    if ($popular_query->have_posts()) {
                        while ($popular_query->have_posts()) {
                            $popular_query->the_post(); ?>
                            <div class="col-xl-12 col-lg-24 col-md-24  ">
                                <div class="blog__popular-item">
                                    <figure>
                                        <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr(get_the_title()); ?>">
                                            <?php
                                            $thumbnail_id = get_post_thumbnail_id();
                                            echo wp_get_attachment_image($thumbnail_id, 'full');
                                            ?>
                                        </a>
                                    </figure>
                                    <div class="blog__popular-caption">
                                        <h2>
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <?php the_excerpt(); ?>
                                        <div class="blog__popular-foot">
                                            <div class="blog__popular-foot-time">
                                                <?php if (function_exists('get_reading_time')) { ?>
                                                    <i class="icon-clock"></i>
                                                    <em><?php echo esc_html(get_reading_time(get_the_ID())); ?></em>
                                                    <span>دقیقه مطالعه</span>
                                                <?php } ?>
                                            </div>
                                            <div class="blog__popular-foot-tools">
                                                <div class="blog__popular-foot-comment">
                                                    <i class="icon-comment"></i>
                                                    <span><?php echo absint(get_comments_number(get_the_ID())); ?></span>
                                                </div>
                                                <div class="blog__popular-foot-view">
                                                    <i class="icon-view"></i>
                                                    <span><?php echo absint(get_post_meta(get_the_ID(), 'post_views_count', true)); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php }
                        wp_reset_postdata();
                    } ?>
                </div>
            </div>
        </div>
<?php
    }

    protected function _content_template() {
    }
}
