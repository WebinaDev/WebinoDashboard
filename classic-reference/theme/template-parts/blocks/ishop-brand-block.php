<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_brand_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_brand_block';
    }

    public function get_title() {
        return __('اسلایدر برند', 'elementor-custom-widget');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-brand';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوای اسلایدر برند', 'elementor-custom-widget'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان بخش', 'elementor-custom-widget'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('برند های محبوب', 'elementor-custom-widget'),
            ]
        );

        $this->add_control(
            'brand',
            [
                'label' => __('انتخاب برند ها', 'text-domain'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'cpt_tax',
                    'display' => 'detailed',
                ],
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

    private function get_brands_options() {
        $terms = get_terms(array(
            'taxonomy' => 'product_brand',
            'hide_empty' => false,
        ));

        $options = [];
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $options[$term->term_id] = $term->name;
            }
        }
        return $options;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $section_title = $settings['section_title'];
        $brands = $settings['brand'];

        $uniqid_slider = uniqid('slider_');
?>
        <div class="popular-brands <?php echo $uniqid_slider ?>">
            <div class="container">
                <div class="head-section">
                    <div class="head-section__right">
                        <i class="icon-squer"></i>
                        <span><?php echo esc_html($section_title); ?></span>
                    </div>
                </div>
            </div>
            <div class="container con-inner">
                <div class="swiper-container" dir="rtl">
                    <div class="swiper-wrapper">
                        <?php foreach ($brands as $brand) {
                            $current_term = get_term_by('term_id', $brand, 'product_brand');
                            if ($current_term) {
                        ?>
                                <div class="swiper-slide">
                                    <a href="<?php echo get_term_link($current_term->term_id); ?>" class="popular-brands-item">
                                        <div class="popular-brands-item-image" title="<?php echo esc_attr($current_term->name); ?>">
                                            <img src="<?php echo get_term_meta($current_term->term_id, 'cover', true); ?>" alt="<?php echo esc_attr($current_term->name); ?>">
                                        </div>
                                        <?php
                                        $enname = get_term_meta($current_term->term_id, 'enname', true);
                                        if ($enname != '' && $enname != false) {
                                        ?>
                                            <div class="popular-brands-item-slug"><span><?= $enname ?></span></div>
                                        <?php
                                        }
                                        ?>
                                        <div class="popular-brands-item-title"><?= $current_term->name ?><span><?= $current_term->count . ' ' . 'کالا' ?></span></div>
                                    </a>
                                </div>
                        <?php
                            }
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function($) {
                new Swiper('.<?php echo $uniqid_slider ?> .swiper-container', {
                    slidesPerView: 6,
                    spaceBetween: 22,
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
                            spaceBetween: 22,
                        },
                        1200: {
                            slidesPerView: 5,
                            spaceBetween: 20,
                        },
                        992: {
                            slidesPerView: 4.2,
                            spaceBetween: 10,
                        },
                        768: {
                            slidesPerView: 3.8,
                            spaceBetween: 10,
                        },
                        300: {
                            slidesPerView: 2,
                            spaceBetween: 10,
                        }
                    }
                });
            })(jQuery);
        </script>
<?php
    }

    protected function _content_template() {
    }
}
