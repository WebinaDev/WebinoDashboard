<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_banner_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_banner_block';
    }

    public function get_title() {
        return __('بنر', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-banner';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'ishop_banner_content',
            [
                'label' => __('محتوای بنر', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'ishop_banners',
            [
                'label' => __('محتوای بنر', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'ishop_banner_image',
                        'label' => __('تصویر دسکتاپ بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => '',
                        ],
                    ],
                    [
                        'name' => 'ishop_mobile_banner_image',
                        'label' => __('تصویر موبایل بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => '',
                        ],
                    ],
                    [
                        'name' => 'ishop_banner_url',
                        'label' => __('لینک بنر', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'plugin-name'),
                        'default' => [
                            'url' => '',
                        ],
                    ],
                    [
                        'name' => 'ishop_custom_class',
                        'label' => __('تعداد ستون', 'plugin-name'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            'col-xl-24 col-lg-24 col-md-24' => 'بنر کامل',
                            'col-xl-12 col-lg-12 col-md-12' => '2 بنر',
                            'col-xl-8 col-lg-8 col-md-8' => '3 بنر',
                            'col-xl-6 col-lg-6 col-md-6' => '4 بنر',
                            'col-xl-4 col-lg-4 col-md-4' => '6 بنر',
                        ],
                        'label_block' => true,
                        'default' => 'col-xl-8 col-lg-8 col-md-8',
                    ],
                ],
                'default' => [
                    [
                        'ishop_banner_image' => '',
                        'ishop_banner_url' => '',
                        'ishop_custom_class' => 'col-xl-8 col-lg-8 col-md-8',
                    ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (!empty($settings['ishop_banners'])) {
?>
            <div class="baner-index">
                <div class="container">
                    <div class="row p25">
                        <?php foreach ($settings['ishop_banners'] as $index => $banner) : ?>
                            <div class="<?= esc_attr($banner['ishop_custom_class']) ?>">
                                <div class="baner-index__pic baner-index__pic--desktop">
                                    <a href="<?= esc_url($banner['ishop_banner_url']['url']) ?>">
                                        <img src="<?= esc_url($banner['ishop_banner_image']['url']) ?>" alt="Banner <?= $index + 1 ?>">
                                    </a>
                                    <div class="baner-index__blur">
                                        <img src="<?= esc_url($banner['ishop_banner_image']['url']) ?>" alt="Banner Blur <?= $index + 1 ?>">
                                    </div>
                                </div>
                                <div class="baner-index__pic baner-index__pic--mobile">
                                    <a href="<?= esc_url($banner['ishop_banner_url']['url']) ?>">
                                        <img src="<?= esc_url($banner['ishop_mobile_banner_image']['url']) ?>" alt="Banner <?= $index + 1 ?>">
                                    </a>
                                    <div class="baner-index__blur">
                                        <img src="<?= esc_url($banner['ishop_mobile_banner_image']['url']) ?>" alt="Banner Blur <?= $index + 1 ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
<?php
        }
    }

    protected function _content_template() {
    }
}
