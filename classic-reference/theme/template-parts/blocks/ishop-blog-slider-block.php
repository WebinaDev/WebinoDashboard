<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog_slider_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_slider_block';
    }

    public function get_title() {
        return __('اسلایدر وبلاگ', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-slider';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'desktop_slider',
            [
                'label' => __('اسلایدر دسکتاپ', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'desktop_image',
                        'label' => __('تصویر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name' => 'desktop_url',
                        'label' => __('لینک', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'plugin-name'),
                        'show_external' => true,
                        'default' => [
                            'url' => '',
                            'is_external' => false,
                            'nofollow' => false,
                        ],
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ desktop_url.url }}}',
            ]
        );

        $this->add_control(
            'mobile_slider',
            [
                'label' => __('اسلایدر موبایل', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'mobile_image',
                        'label' => __('تصویر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name' => 'mobile_url',
                        'label' => __('لینک', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'plugin-name'),
                        'show_external' => true,
                        'default' => [
                            'url' => '',
                            'is_external' => false,
                            'nofollow' => false,
                        ],
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ mobile_url.url }}}',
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

        if (!empty($settings['desktop_slider'])) { ?>
            <div class="container d-lg-block d-none">
                <div class="blog__slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ($settings['desktop_slider'] as $item) {
                            ?>
                                <div class="swiper-slide">
                                    <div class="blog__slider-pic">
                                        <a href="<?= esc_url($item['desktop_url']['url']) ?>" target="<?= $item['desktop_url']['is_external'] ? '_blank' : '_self' ?>" rel="<?= $item['desktop_url']['nofollow'] ? 'nofollow' : '' ?>">
                                            <img src="<?= esc_url($item['desktop_image']['url']) ?>">
                                        </a>
                                        <div class="blog__slider-blur">
                                            <img src="<?= esc_url($item['desktop_image']['url']) ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }


        if (!empty($settings['mobile_slider'])) { ?>
            <div class="container d-block d-lg-none">
                <div class="blog__slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ($settings['mobile_slider'] as $item) {
                            ?>
                                <div class="swiper-slide">
                                    <div class="blog__slider-pic">
                                        <a href="<?= esc_url($item['mobile_url']['url']) ?>" target="<?= $item['mobile_url']['is_external'] ? '_blank' : '_self' ?>" rel="<?= $item['mobile_url']['nofollow'] ? 'nofollow' : '' ?>">
                                            <img src="<?= esc_url($item['mobile_image']['url']) ?>">
                                        </a>
                                        <div class="blog__slider-blur">
                                            <img src="<?= esc_url($item['mobile_image']['url']) ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
        <script>
            (function($) {
                new Swiper('.blog__slider .swiper-container', {
                    slidesPerView: 1,
                    spaceBetween: 36,
                    centeredSlides: true,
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
                });
            })(jQuery);
        </script>
<?php
    }

    protected function _content_template() {
    }
}
