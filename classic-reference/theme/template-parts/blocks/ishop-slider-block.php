<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_slider_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_slider_block';
    }

    public function get_title() {
        return __('اسلایدر اصلی', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-slider';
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

        $uniqid_slider = uniqid('slider_');

        if (!empty($settings['desktop_slider'])) { ?>
            <div class="container d-lg-block d-none">
                <div class="index-slider <?php echo $uniqid_slider ?>">
                    <div class="swiper-container">
                        <div class="swiper-pagination"></div>
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['desktop_slider'] as $item) { ?>
                                <div class="swiper-slide">
                                    <div class="index-slider__pic">
                                        <a href="<?= esc_url($item['desktop_url']['url']) ?>" target="<?= $item['desktop_url']['is_external'] ? '_blank' : '_self' ?>" rel="<?= $item['desktop_url']['nofollow'] ? 'nofollow' : '' ?>">
                                            <img src="<?php echo $item['desktop_image']['url'] ?>" class="no-lazy" alt="">
                                        </a>
                                        <div class="index-slider__blur">
                                            <img src="<?php echo $item['desktop_image']['url'] ?>" class="no-lazy" alt="">
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <!-- Custom SVG Navigation Buttons -->
                        <div class="custom-nav-buttons">
                            <div class="custom-button-prev">
                                <svg width="83" height="285" viewBox="0 0 83 285" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.14" d="M80.0469 7.4043V284.222V251.904C80.0469 236.962 74.4721 222.559 64.4132 211.51L30.6937 174.474C13.323 155.395 13.323 126.231 30.6937 107.152L64.4132 70.116C74.4721 59.0678 80.0469 44.664 80.0469 29.7226V7.4043Z" fill="black" />
                                    <path d="M82.0469 0.404297V277.222V244.904C82.0469 229.962 76.4721 215.559 66.4132 204.51L32.6937 167.474C15.323 148.395 15.323 119.231 32.6937 100.152L66.4132 63.116C76.4721 52.0678 82.0469 37.664 82.0469 22.7226V0.404297Z" fill="white" />
                                    <path d="M55.1719 141.413L60.6052 135.98C61.2469 135.338 61.2469 134.288 60.6052 133.646L55.1719 128.213" stroke="#C3CDDC" stroke-width="4" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="custom-button-next">
                                <svg width="83" height="285" viewBox="0 0 83 285" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.14" d="M2.80469 7.5332V284.351V252.033C2.80469 237.091 8.37946 222.688 18.4383 211.639L52.1578 174.603C69.5286 155.524 69.5286 126.36 52.1578 107.281L18.4383 70.2449C8.37946 59.1967 2.80469 44.7929 2.80469 29.8515V7.5332Z" fill="black" />
                                    <path d="M0.804688 0.533203V277.351V245.033C0.804688 230.091 6.37946 215.688 16.4383 204.639L50.1578 167.603C67.5286 148.524 67.5286 119.36 50.1578 100.281L16.4383 63.2449C6.37946 52.1967 0.804688 37.7929 0.804688 22.8515V0.533203Z" fill="white" />
                                    <path d="M27.6797 141.542L22.2464 136.108C21.6047 135.467 21.6047 134.417 22.2464 133.775L27.6797 128.342" stroke="#C3CDDC" stroke-width="4" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php }

        if (!empty($settings['mobile_slider'])) { ?>
            <div class="container d-block d-lg-none">
                <div class="index-slider <?php echo $uniqid_slider ?>">
                    <div class="swiper-container">
                        <div class="swiper-pagination"></div>
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['mobile_slider'] as $item) { ?>
                                <div class="swiper-slide">
                                    <div class="index-slider__pic">
                                        <a href="<?= esc_url($item['mobile_url']['url']) ?>" target="<?= $item['mobile_url']['is_external'] ? '_blank' : '_self' ?>" rel="<?= $item['mobile_url']['nofollow'] ? 'nofollow' : '' ?>">
                                            <img src="<?php echo $item['mobile_image']['url'] ?>" class="no-lazy" alt="">
                                        </a>
                                        <div class="index-slider__blur">
                                            <img src="<?php echo $item['mobile_image']['url'] ?>" class="no-lazy" alt="">
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
        ?>
        <style>
            .<?php echo $uniqid_slider . ' ' ?>.custom-nav-buttons {
                position: absolute;
                width: 100%;
                top: 50%;
                transform: translateY(-50%);
                z-index: 10;
                display: flex;
                justify-content: space-between;
                pointer-events: none;
            }

            .<?php echo $uniqid_slider . ' ' ?>.custom-button-prev,
            .<?php echo $uniqid_slider . ' ' ?>.custom-button-next {
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                transition: background-color 0.3s ease;
                pointer-events: auto;
            }

            .<?php echo $uniqid_slider . ' ' ?>.custom-button-prev {
                margin-right: 15px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.custom-button-next {
                margin-left: 15px;
            }

            .<?php echo $uniqid_slider . ' ' ?>.swiper-pagination-bullets {
                display: block;
            }

            .<?php echo $uniqid_slider . ' ' ?>.swiper-pagination-bullet {
                opacity: 1;
            }

            .<?php echo $uniqid_slider . ' ' ?>.swiper-container {
                border-radius: 20px;
                padding-bottom: 0;
            }

            .<?php echo $uniqid_slider . ' ' ?>.custom-button-prev:hover,
            .<?php echo $uniqid_slider . ' ' ?>.custom-button-next:hover {}
        </style>
        <script>
            (function($) {
                $('.<?php echo $uniqid_slider ?> .swiper-container').each(function() {
                    var container = this;
                    var wrapper = container.closest('.<?php echo $uniqid_slider ?>');
                    var pagination = container.querySelector('.swiper-pagination');
                    var nextButton = wrapper ? wrapper.querySelector('.custom-button-next') : null;
                    var previousButton = wrapper ? wrapper.querySelector('.custom-button-prev') : null;

                    if (container.swiper && typeof container.swiper.destroy === 'function') {
                        container.swiper.destroy(true, true);
                    }

                    new Swiper(container, {
                        slidesPerView: 1,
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
                        pagination: {
                            el: pagination,
                            type: 'bullets',
                            clickable: true,
                        },
                        // Custom navigation for desktop slider
                        navigation: {
                            nextEl: nextButton,
                            prevEl: previousButton,
                        },
                    });
                });
            })(jQuery);
        </script>
<?php
    }

    protected function _content_template() {
    }
}
