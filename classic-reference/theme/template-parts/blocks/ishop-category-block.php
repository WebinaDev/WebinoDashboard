<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;

class ishop_category_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_category_block';
    }

    public function get_title() {
        return __('دسته بندی محصولات', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-category';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان بخش', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('دسته بندی محصولات', 'plugin-name'),
            ]
        );

        $this->add_control(
            'show_all_url',
            [
                'label' => __('لینک مشاهده همه', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'plugin-name'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        // Add repeater for group slides
        $repeater = new Repeater();

        $repeater->add_control(
            'group_title',
            [
                'label' => __('عنوان گروه', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('عنوان گروه', 'plugin-name'),
                'label_block' => true,
            ]
        );

        // Get product categories
        // Options are only needed by the editor UI; Elementor also builds controls on the front end.
        $product_categories = !ishop_is_elementor_editor() ? [] : get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        $categories_options = [];
        if (!empty($product_categories) && !is_wp_error($product_categories)) {
            foreach ($product_categories as $category) {
                $categories_options[$category->term_id] = $category->name;
            }
        }

        // Add layout options
        $repeater->add_control(
            'layout_type',
            [
                'label' => __('نوع چیدمان', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'one_big',
                'options' => [
                    'one_big' => __('یک آیتم بزرگ', 'plugin-name'),
                    'two_row' => __('دو آیتم در دو ردیف', 'plugin-name'),
                    'four_items' => __('چهار آیتم در دو ستون و ردیف', 'plugin-name'),
                ],
            ]
        );

        // For one big item layout
        $repeater->add_control(
            'big_item_category',
            [
                'label' => __('دسته بندی', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'one_big',
                ],
            ]
        );

        // For two row layout
        $repeater->add_control(
            'row1_category',
            [
                'label' => __('دسته بندی ردیف اول', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'two_row',
                ],
            ]
        );

        $repeater->add_control(
            'row2_category',
            [
                'label' => __('دسته بندی ردیف دوم', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'two_row',
                ],
            ]
        );

        // For four items layout
        $repeater->add_control(
            'item1_category',
            [
                'label' => __('دسته بندی آیتم 1', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'four_items',
                ],
            ]
        );

        $repeater->add_control(
            'item2_category',
            [
                'label' => __('دسته بندی آیتم 2', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'four_items',
                ],
            ]
        );

        $repeater->add_control(
            'item3_category',
            [
                'label' => __('دسته بندی آیتم 3', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'four_items',
                ],
            ]
        );

        $repeater->add_control(
            'item4_category',
            [
                'label' => __('دسته بندی آیتم 4', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $categories_options,
                'label_block' => true,
                'condition' => [
                    'layout_type' => 'four_items',
                ],
            ]
        );

        $repeater->add_control(
            'display_mode',
            [
                'label' => __('حالت نمایش', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'both',
                'options' => [
                    'image_only' => __('فقط تصویر', 'plugin-name'),
                    'title_only' => __('فقط عنوان', 'plugin-name'),
                    'both' => __('تصویر و عنوان', 'plugin-name'),
                ],
            ]
        );

        $repeater->add_control(
            'custom_images',
            [
                'label' => __('استفاده از تصاویر سفارشی', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('بله', 'plugin-name'),
                'label_off' => __('خیر', 'plugin-name'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $repeater->add_control(
            'default_image',
            [
                'label' => __('تصویر پیش فرض', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'custom_images' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'default_cover_image',
            [
                'label' => __('تصویر پس زمینه پیش فرض', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'custom_images' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'group_slides',
            [
                'label' => __('گروه‌های اسلاید', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'group_title' => __('گروه 1', 'plugin-name'),
                        'layout_type' => 'one_big',
                        'display_mode' => 'both',
                    ],
                ],
                'title_field' => '{{{ group_title }}}',
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __('حلقه', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __('پخش خودکار', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => __('تاخیر پخش خودکار (میلی ثانیه)', 'text-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4000,
            ]
        );

        $this->add_control(
            'autoplay_disable_on_interaction',
            [
                'label' => __('توقف در تعامل', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'speed',
            [
                'label' => __('سرعت (میلی ثانیه)', 'text-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $group_slides = $settings['group_slides'];
        $section_title = $settings['section_title'];
        $show_all_url = $settings['show_all_url'];

        $uniqid_slider = uniqid('slider_');
?>
        <div class="cat-index <?php echo $uniqid_slider ?>">
            <div class="container">
                <div class="head-section">
                    <div class="head-section__right">
                        <i class="icon-squer"></i>
                        <span><?php echo esc_html($section_title); ?></span>
                    </div>
                    <?php if (!empty($show_all_url['url'])) : ?>
                        <a href="<?php echo esc_url($show_all_url['url']); ?>" target="<?php echo $show_all_url['is_external'] ? '_blank' : '_self'; ?>" rel="<?php echo $show_all_url['nofollow'] ? 'nofollow' : ''; ?>" class="head-section__more">
                            مشاهده همه
                            <i class="icon-arr-left-foot"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="container con-inner">
                <div class="swiper-container" dir="rtl">
                    <div class="swiper-wrapper">
                        <?php
                        foreach ($group_slides as $group) {
                            $this->render_group_slide($group);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function($) {
                new Swiper('.<?php echo $uniqid_slider ?> .swiper-container', {
                    slidesPerView: 6,
                    spaceBetween: 17,
                    freeMode: false,
                    loop: <?php echo $settings['loop'] === 'yes' ? 'true' : 'false'; ?>,
                    <?php
                    if ($settings['autoplay'] == 'yes') {
                    ?>
                        autoplay: {
                            delay: <?php echo $settings['autoplay_delay']; ?>,
                            disableOnInteraction: <?php echo $settings['autoplay_disable_on_interaction'] === 'yes' ? 'true' : 'false'; ?>,
                        },
                    <?php
                    }
                    ?>
                    speed: <?php echo $settings['speed']; ?>,
                    breakpoints: {
                        1500: {
                            slidesPerView: 6,
                            spaceBetween: 17,
                        },
                        1200: {
                            slidesPerView: 5,
                            spaceBetween: 17,
                        },
                        992: {
                            slidesPerView: 4,
                            spaceBetween: 16,
                            freeMode: true,
                        },
                        768: {
                            slidesPerView: 3.2,
                            spaceBetween: 10,
                            freeMode: true,
                        },
                        576: {
                            slidesPerView: 2.6,
                            spaceBetween: 5,
                            freeMode: true,
                        },
                        500: {
                            slidesPerView: 2.4,
                            spaceBetween: 5,
                            freeMode: true,
                        },
                        300: {
                            slidesPerView: 2.3,
                            spaceBetween: 12,
                            freeMode: true,
                        }
                    }
                });
            })(jQuery);
        </script>

        <style>
            /* Grid Layout */
            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                display: grid;
                grid-template-columns: repeat(9, 1fr);
                gap: 17px;
                width: 100%;
            }

            /* One Big Item Layout */
            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big {
                width: 100%;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big .cat-index__item {
                width: 100%;
                height: 209px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
                border-radius: 20px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big figure {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 3;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big figure img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big .icon {
                position: relative;
                z-index: 4;
                max-width: 100px;
                max-height: 100px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big span {
                position: relative;
                z-index: 4;
                margin-top: 15px;
            }

            /* Two Row Layout */
            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row {
                display: flex;
                flex-direction: column;
                gap: 17px;
                width: 100%;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row .cat-index__item {
                width: 100%;
                height: 97px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
                border-radius: 20px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row figure {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 3;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row figure img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row .icon {
                position: relative;
                z-index: 4;
                max-width: 60px;
                max-height: 60px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row span {
                position: relative;
                z-index: 4;
            }

            /* Four Items Layout */
            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(2, 1fr);
                gap: 17px;
                width: 100%;
                height: 209px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items .cat-index__item {
                width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
                border-radius: 20px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items figure {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 3;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items figure img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items .icon {
                position: relative;
                z-index: 4;
                max-width: 50px;
                max-height: 50px;
                margin-bottom: 0;
            }

            .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items span {
                display: none;
            }

            /* Common Item Styles */
            .<?php echo $uniqid_slider . ' ' ?>.cat-index__item {
                width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                text-decoration: none;
            }

            /* Responsive Grid Layout */
            @media (max-width: 1500px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(9, 1fr);
                    gap: 17px;
                }
            }

            @media (max-width: 1400px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(7, 1fr);
                    gap: 15px;
                }
            }

            @media (max-width: 1300px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(6, 1fr);
                    gap: 15px;
                }
            }

            @media (max-width: 1200px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(6, 1fr);
                    gap: 15px;
                }
            }

            @media (max-width: 992px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(6, 1fr);
                    gap: 10px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row .cat-index__item {
                    height: 77px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items .icon {
                    max-width: 38px;
                    max-height: 38px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items {
                    height: 177px;
                    gap: 8px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-one-big .cat-index__item {
                    height: 171px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-two-row .icon {
                    max-width: 45px;
                    max-height: 45px;
                }

                .cat-index__item .icon {
                    margin-bottom: 6px;
                }
            }

            @media (max-width: 768px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(3, 1fr);
                    gap: 10px;
                }

            }

            @media (max-width: 576px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(3, 1fr);
                    gap: 10px;
                }
            }

            @media (max-width: 500px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-four-items .cat-index__item {
                    height: 80px;
                }
            }

            @media (max-width: 300px) {
                .<?php echo $uniqid_slider . ' ' ?>.group-slide.layout-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }
            }
        </style>
    <?php
    }

    // Helper method to render a group slide with the selected layout
    private function render_group_slide($group) {
        $layout_type = isset($group['layout_type']) ? $group['layout_type'] : 'one_big';
        $display_mode = isset($group['display_mode']) ? $group['display_mode'] : 'both';
        $custom_images = isset($group['custom_images']) && $group['custom_images'] === 'yes';
        $default_image = !empty($group['default_image']['url']) ? $group['default_image']['url'] : '';
        $default_cover_image = !empty($group['default_cover_image']['url']) ? $group['default_cover_image']['url'] : '';

        echo '<div class="swiper-slide">';

        switch ($layout_type) {
            case 'one_big':
                $this->render_one_big_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image);
                break;

            case 'two_row':
                $this->render_two_row_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image);
                break;

            case 'four_items':
                $this->render_four_items_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image);
                break;

            default:
                $this->render_one_big_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        echo '</div>';
    }

    // Render one big item layout
    private function render_one_big_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image) {
        $cat_id = isset($group['big_item_category']) ? $group['big_item_category'] : '';

        if (empty($cat_id)) {
            return;
        }

        echo '<div class="group-slide layout-one-big">';
        $this->render_category_item($cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        echo '</div>';
    }

    // Render two row layout
    private function render_two_row_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image) {
        $row1_cat_id = isset($group['row1_category']) ? $group['row1_category'] : '';
        $row2_cat_id = isset($group['row2_category']) ? $group['row2_category'] : '';

        if (empty($row1_cat_id) && empty($row2_cat_id)) {
            return;
        }

        echo '<div class="group-slide layout-two-row">';

        if (!empty($row1_cat_id)) {
            $this->render_category_item($row1_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        if (!empty($row2_cat_id)) {
            $this->render_category_item($row2_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        echo '</div>';
    }

    // Render four items layout
    private function render_four_items_layout($group, $display_mode, $custom_images, $default_image, $default_cover_image) {
        $item1_cat_id = isset($group['item1_category']) ? $group['item1_category'] : '';
        $item2_cat_id = isset($group['item2_category']) ? $group['item2_category'] : '';
        $item3_cat_id = isset($group['item3_category']) ? $group['item3_category'] : '';
        $item4_cat_id = isset($group['item4_category']) ? $group['item4_category'] : '';

        if (empty($item1_cat_id) && empty($item2_cat_id) && empty($item3_cat_id) && empty($item4_cat_id)) {
            return;
        }

        echo '<div class="group-slide layout-four-items">';

        if (!empty($item1_cat_id)) {
            $this->render_category_item($item1_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        if (!empty($item2_cat_id)) {
            $this->render_category_item($item2_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        if (!empty($item3_cat_id)) {
            $this->render_category_item($item3_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        if (!empty($item4_cat_id)) {
            $this->render_category_item($item4_cat_id, $display_mode, $custom_images, $default_image, $default_cover_image);
        }

        echo '</div>';
    }

    // Helper method to render individual category item
    private function render_category_item($cat_id, $display_mode, $custom_images, $default_image, $default_cover_image) {
        $category = get_term($cat_id, 'product_cat');

        if (is_wp_error($category) || !$category) {
            return;
        }

        $cat_link = get_term_link($category);
        $cat_name = $category->name;

        // Get category image
        $thumbnail_id = get_term_meta($cat_id, 'thumbnail_id', true);
        $image_url = '';
        if ($thumbnail_id) {
            $image_url = wp_get_attachment_url($thumbnail_id);
        }

        // Get cover image from meta if available
        $cover_image_id = get_term_meta($cat_id, 'cover_image_id', true);
        $cover_image_url = '';
        if ($cover_image_id) {
            $cover_image_url = wp_get_attachment_url($cover_image_id);
        }

        // Use default images if custom images are enabled and category images are missing
        if ($custom_images) {
            if ($default_image) {
                $image_url = $default_image;
            }
            if (empty($cover_image_url)) {
                $cover_image_url = $default_cover_image;
            }
        }
    ?>
        <a class="cat-index__item" href="<?php echo esc_url($cat_link); ?>">
            <?php if ($display_mode === 'both' || $display_mode === 'image_only') : ?>
                <?php if (!empty($cover_image_url)) : ?>
                    <figure>
                        <img src="<?php echo esc_url($cover_image_url); ?>" alt="<?php echo esc_attr($cat_name); ?>">
                    </figure>
                <?php endif; ?>

                <?php if (!empty($image_url)) : ?>
                    <img src="<?php echo esc_url($image_url); ?>" class="icon" alt="<?php echo esc_attr($cat_name); ?>">
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($display_mode === 'both' || $display_mode === 'title_only') : ?>
                <span><?php echo esc_html($cat_name); ?></span>
            <?php endif; ?>
        </a>
<?php
    }

    protected function content_template() {
        // Live preview template can be added here if needed
    }
}
