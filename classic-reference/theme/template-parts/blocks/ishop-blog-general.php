<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog_general extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_general';
    }

    public function get_title() {
        return 'کلیات وبلاگ';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-general';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'plugin-domain'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title1',
            [
                'label' => __('عنوان بخش اول', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('جدیدترین مطالب وبلاگ', 'plugin-domain'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'posts_per_page1',
            [
                'label' => __('تعداد پست ها برای بخش اول', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
            ]
        );

        $this->add_control(
            'order1',
            [
                'label' => __('ترتیب', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => __('صعودی', 'plugin-domain'),
                    'DESC' => __('نزولی', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'orderby1',
            [
                'label' => __('مرتب سازی براساس', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => __('تاریخ', 'plugin-domain'),
                    'title' => __('عنوان', 'plugin-domain'),
                    'rand' => __('تصادفی', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'section_title2',
            [
                'label' => __('عنوان بخش دوم', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('پرطرفدارترین مطالب وبلاگ', 'plugin-domain'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'posts_per_page2',
            [
                'label' => __('تعداد پست ها برای بخش دوم', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
            ]
        );

        $this->add_control(
            'order2',
            [
                'label' => __('ترتیب', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => __('صعودی', 'plugin-domain'),
                    'DESC' => __('نزولی', 'plugin-domain'),
                ],
            ]
        );

        $this->add_control(
            'orderby2',
            [
                'label' => __('مرتب سازی براساس', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => __('تاریخ', 'plugin-domain'),
                    'title' => __('عنوان', 'plugin-domain'),
                    'rand' => __('تصادفی', 'plugin-domain'),
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

?>
        <div class="container">
            <div class="blog__articles">
                <div class="row p20">
                    <div class="col-xl-9 col-lg-12">
                        <h2 class="blog__edu-ttls"><?php echo $settings['section_title1']; ?></h2>
                        <div class="blog__edu-articles">
                            <?php
                            $new_args = array(
                                'post_type'      => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => $settings['posts_per_page1'],
                                'order' => $settings['order1'],
                                'orderby' => $settings['orderby1'],
                            );
                            $new_query = ishop_cached_query($new_args);
                            if ($new_query->have_posts()) {
                                while ($new_query->have_posts()) {
                                    $new_query->the_post(); ?>
                                    <div class="blog__edu-article-item">
                                        <figure>
                                            <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                                <?php
                                                $thumbnail_id = get_post_thumbnail_id();
                                                echo wp_get_attachment_image($thumbnail_id);
                                                ?>
                                            </a>
                                        </figure>
                                        <div class="blog__edu-article-caption">
                                            <h2>
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h2>
                                            <?php the_excerpt(); ?>
                                            <div class="blog__edu-article-foot">
                                                <div class="blog__edu-article-time">
                                                    <i class="icon-clock"></i>
                                                    <span><?php echo get_reading_time(get_the_ID()); ?></span>
                                                    <em>دقیقه مطالعه</em>
                                                </div>
                                                <div class="blog__edu-article-foot-l">
                                                    <div class="blog__edu-article-foot-comment">
                                                        <?php echo get_comments_number(get_the_ID()); ?>
                                                        <i class="icon-comment"></i>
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

                    <div class="col-xl-9 col-lg-12">
                        <h2 class="blog__edu-ttls"><?php echo $settings['section_title2']; ?></h2>
                        <div class="blog__edu-articles">
                            <?php
                            $new_args = array(
                                'post_type'      => 'post',
                                'post_status' => 'publish',
                                'posts_per_page' => $settings['posts_per_page2'],
                                'order' => $settings['order2'],
                                'orderby' => $settings['orderby2'],
                            );
                            $new_query = ishop_cached_query($new_args);
                            if ($new_query->have_posts()) {
                                while ($new_query->have_posts()) {
                                    $new_query->the_post(); ?>
                                    <div class="blog__edu-article-item">
                                        <figure>
                                            <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                                <?php
                                                $thumbnail_id = get_post_thumbnail_id();
                                                echo wp_get_attachment_image($thumbnail_id);
                                                ?>
                                            </a>
                                        </figure>
                                        <div class="blog__edu-article-caption">
                                            <h2>
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h2>
                                            <?php the_excerpt(); ?>
                                            <div class="blog__edu-article-foot">
                                                <div class="blog__edu-article-time">
                                                    <i class="icon-clock"></i>
                                                    <span><?php echo get_reading_time(get_the_ID()); ?></span>
                                                    <em>دقیقه مطالعه</em>
                                                </div>
                                                <div class="blog__edu-article-foot-l">
                                                    <div class="blog__edu-article-foot-comment">
                                                        <?php echo get_comments_number(get_the_ID()); ?>
                                                        <i class="icon-comment"></i>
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

                    <div class="col-xl-6 col-lg-24">
                        <div class="blog__latest-comments">
                            <h2 class="blog__latest-comments-ttl">آخرین دیدگاه کاربران</h2>
                            <div class="blog__latest-comments-content">
                                <div class="swiper-container">
                                    <div class="swiper-wrapper">
                                        <?php $recent_comments = get_comments(array(
                                            'number'      => 6,
                                            'status'      => 'approve',
                                            'post_status' => 'publish'
                                        ));

                                        if ($recent_comments) {
                                            foreach ((array) $recent_comments as $comment) { ?>
                                                <div class="swiper-slide">
                                                    <div class="blog__latest-comment-item">
                                                        <em><?php echo $comment->comment_author; ?> :</em>
                                                        <p><?php echo $comment->comment_content; ?></p>
                                                        <span><?php echo get_the_title($comment->comment_post_ID); ?></span>
                                                    </div>
                                                </div>
                                        <?php }
                                        } ?>
                                    </div>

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
