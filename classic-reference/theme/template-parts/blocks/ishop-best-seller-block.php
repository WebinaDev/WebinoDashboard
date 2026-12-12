<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_best_seller_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_best_seller_block';
    }

    public function get_title() {
        return __('پرفروشترین محصولات', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-best-seller';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __('محتوای اسلایدر محصولات', 'plugin-name'),
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان بخش', 'plugin-name'),
                'type' => Controls_Manager::TEXT,
                'default' => __('پرفروش‌ترین‌ها', 'plugin-name'),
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

        $this->add_control(
            'query_type',
            [
                'label' => __('نوع محصول', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'default' => 'best_sellers',
                'options' => [
                    'best_sellers' => __('پرفروش‌ترین‌ها', 'plugin-name'),
                    'specific' => __('محصولات خاص', 'plugin-name'),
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
            'hide_out_of_stock',
            [
                'label' => __('مخفی کردن محصولات ناموجود', 'plugin-name'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('بله', 'plugin-name'),
                'label_off' => __('خیر', 'plugin-name'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $uniqid_slider = uniqid('slider_');
        $query_type = $settings['query_type'];
        $hide_out_of_stock = $settings['hide_out_of_stock'] === 'yes';

        // Build query arguments based on query type
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 9,
            'post_status' => 'publish',
        );

        // If specific products are selected
        if ($query_type === 'specific' && !empty($settings['products'])) {
            $args['post__in'] = $settings['products'];
            $args['orderby'] = 'post__in';
        } else {
            // Default to best sellers
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
        }

        // If hide out of stock is enabled, add meta query
        if ($hide_out_of_stock) {
            $args['meta_query'] = array(
                array(
                    'key' => '_stock_status',
                    'value' => 'instock',
                    'compare' => '='
                )
            );
        }

        $query = ishop_cached_query($args);
?>
        <div class="best-sellers-products-index">
            <div class="container">
                <div class="head-section">
                    <div class="head-section__right">
                        <i class="icon-pro"></i>
                        <span><?php echo esc_html($settings['section_title']); ?></span>
                    </div>
                    <?php if (!empty($settings['show_more_url']['url'])) : ?>
                        <a href="<?php echo esc_url($settings['show_more_url']['url']); ?>" title="مشاهده همه محصولات" class="head-section__more">
                            <span>مشاهده‌همه‌<br>محصــــــــولات</span>
                            <i class="icon-arr-left-foot"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="best-sellers-products-items">
                    <?php
                    if ($query->have_posts()) {

                        $counter = 1;

                        while ($query->have_posts()) {
                            $query->the_post();
                    ?>
                            <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="best-sellers-products-item">
                                <?php if ($counter == 1) { ?>
                                    <img src="<?= theme_assets ?>/img/real-fire.png" alt="پرفروشترین محصول" class="best-sellers-products-item--fire">
                                <?php } ?>
                                <div class="best-sellers-products-item-detail">
                                    <div class="best-sellers-products-item-detail--number"><?= $counter ?></div>
                                    <span class="best-sellers-products-item-detail--seperator"></span>
                                    <div class="best-sellers-products-item-detail--title">
                                        <span><?php the_title(); ?></span>
                                    </div>
                                </div>
                                <div class="best-sellers-products-item-image">
                                    <?php echo get_the_post_thumbnail(get_the_ID(), 'medium'); ?>
                                </div>
                            </a>
                    <?php
                            $counter++;
                        }
                        wp_reset_postdata();
                    }
                    ?>
                </div>

            </div>
        </div>
<?php
    }



    protected function _content_template() {
    }
}
