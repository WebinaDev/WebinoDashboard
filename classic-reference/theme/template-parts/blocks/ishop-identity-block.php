<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_identity_block extends Widget_Base {
    public function get_name() {
        return 'ishop_identity_block';
    }

    public function get_title() {
        return 'لوگو و هویت بصری';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-identity';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => 'محتوا',
            ]
        );

        // Control for Sketch Visual Image
        $this->add_control(
            'sketch_vi',
            [
                'label' => 'تصویر اسکچ',
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // Control for About Visual Identity text
        $this->add_control(
            'about_vi',
            [
                'label' => 'توضیحات هویت بصری',
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
            ]
        );

        // Repeater control for Logo Items
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'vi_item_title',
            [
                'label' => 'عنوان',
                'type' => Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $repeater->add_control(
            'vi_item_url',
            [
                'label' => 'آدرس URL',
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $repeater->add_control(
            'vi_item_image',
            [
                'label' => 'تصویر',
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'vi_images_items',
            [
                'label' => 'آیتم‌های لوگو',
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [],
                'title_field' => '{{{ vi_item_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $blog_name = get_bloginfo('name');
?>
        <div class="logo">
            <div class="logo__description">
                <div class="row 104">
                    <div class="col-xl-9 col-lg-9">
                        <figure class="logo__sketch">
                            <?php if (! empty($settings['sketch_vi']['url'])) : ?>
                                <img src="<?= esc_url($settings['sketch_vi']['url']); ?>" alt="<?= esc_attr($blog_name); ?>" title="<?= esc_attr($blog_name); ?>">
                            <?php endif; ?>
                        </figure>
                    </div>
                    <div class="col-xl-15 col-lg-15">
                        <div class="logo__desc">
                            <h2>هویت بصری <?= esc_html($blog_name); ?></h2>
                            <p><?= wp_kses_post($settings['about_vi']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo__logo-lists">
                <div class="row p70 justify-content-center">
                    <?php if (! empty($settings['vi_images_items'])) : ?>
                        <?php foreach ($settings['vi_images_items'] as $item) : ?>
                            <div class="col-xl-8 col-lg-12 col-md-12">
                                <div class="logo__logo-item">
                                    <a href="<?= esc_url($item['vi_item_url']['url']); ?>" title="<?= esc_attr($item['vi_item_title']); ?>" class="logo__logo-item-img">
                                        <img src="<?= esc_url($item['vi_item_image']['url']); ?>" alt="<?= esc_attr($item['vi_item_title']); ?>" title="<?= esc_attr($item['vi_item_title']); ?>">
                                    </a>
                                    <div class="logo__logo-item-caption">
                                        <div class="logo__logo-item-caption-ttl">
                                            <i class="icon-drop" style="color: #000a15"></i>
                                            <span><?= esc_html($item['vi_item_title']); ?></span>
                                        </div>
                                        <a href="<?= esc_url($item['vi_item_url']['url']); ?>" title="<?= esc_attr($item['vi_item_title']); ?>" class="logo__logo-item-downlaod">
                                            <i class="icon-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
<?php
    }
}
