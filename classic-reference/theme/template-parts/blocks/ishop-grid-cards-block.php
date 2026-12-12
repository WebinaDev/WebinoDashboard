<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;

class ishop_grid_cards_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_grid_cards_block';
    }

    public function get_title() {
        return __('گرید کارت‌ها', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-grid-cards';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'ishop'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('عنوان بخش', 'ishop'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('عنوان بخش', 'ishop'),
            ]
        );

        // Repeater for grid items
        $repeater = new Repeater();

        $repeater->add_control(
            'item_title',
            [
                'label' => __('عنوان', 'ishop'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('عنوان کارت', 'ishop'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'item_image',
            [
                'label' => __('تصویر', 'ishop'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'item_link_enable',
            [
                'label' => __('فعالسازی لینک', 'ishop'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('بله', 'ishop'),
                'label_off' => __('خیر', 'ishop'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $repeater->add_control(
            'item_link',
            [
                'label' => __('لینک', 'ishop'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'ishop'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'item_link_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'grid_items',
            [
                'label' => __('آیتم‌های گرید', 'ishop'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'item_title' => __('کارت 1', 'ishop'),
                    ],
                    [
                        'item_title' => __('کارت 2', 'ishop'),
                    ],
                    [
                        'item_title' => __('کارت 3', 'ishop'),
                    ],
                    [
                        'item_title' => __('کارت 4', 'ishop'),
                    ],
                ],
                'title_field' => '{{{ item_title }}}',
            ]
        );

        $this->add_control(
            'desktop_columns',
            [
                'label' => __('تعداد ستون در دسکتاپ', 'ishop'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'auto',
                'options' => [
                    'auto' => __('خودکار', 'ishop'),
                    '2' => __('2 ستون', 'ishop'),
                    '3' => __('3 ستون', 'ishop'),
                    '4' => __('4 ستون', 'ishop'),
                    '5' => __('5 ستون', 'ishop'),
                    '6' => __('6 ستون', 'ishop'),
                ],
            ]
        );

        $this->add_control(
            'mobile_columns',
            [
                'label' => __('تعداد ستون در موبایل', 'ishop'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => __('2 ستون', 'ishop'),
                    '3' => __('3 ستون', 'ishop'),
                    '4' => __('4 ستون', 'ishop'),
                ],
            ]
        );

        $this->add_control(
            'gap_size',
            [
                'label' => __('فاصله بین کارت‌ها (پیکسل)', 'ishop'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 12,
                'min' => 0,
                'max' => 50,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $grid_items = $settings['grid_items'];
        $section_title = $settings['section_title'];
        $desktop_columns = $settings['desktop_columns'];
        $mobile_columns = $settings['mobile_columns'];
        $gap_size = $settings['gap_size'];

        $uniqid_grid = uniqid('grid_cards_');
?>
        <div class="ishop-grid-cards-block <?php echo $uniqid_grid ?>">
            <?php if (!empty($section_title)) : ?>
                <div class="container">
                    <div class="head-section">
                        <div class="head-section__right">
                            <i class="icon-squer"></i>
                            <span><?php echo esc_html($section_title); ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="container">
                <div class="grid-cards-wrapper">
                    <?php foreach ($grid_items as $item) :
                        $item_title = $item['item_title'];
                        $item_image = $item['item_image'];
                        $item_link_enable = $item['item_link_enable'];
                        $item_link = $item['item_link'];

                        $image_url = '';
                        if (!empty($item_image['url'])) {
                            $image_url = $item_image['url'];
                        }

                        $has_link = ($item_link_enable === 'yes' && !empty($item_link['url']));
                        $target = $has_link && $item_link['is_external'] ? '_blank' : '_self';
                        $nofollow = $has_link && $item_link['nofollow'] ? 'nofollow' : '';
                    ?>
                        <?php if ($has_link) : ?>
                            <a href="<?php echo esc_url($item_link['url']); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($nofollow); ?>" class="grid-card-item">
                                <?php if (!empty($image_url)) : ?>
                                    <figure class="grid-card-item__image">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($item_title); ?>">
                                    </figure>
                                <?php endif; ?>
                                <span class="grid-card-item__title"><?php echo esc_html($item_title); ?></span>
                            </a>
                        <?php else : ?>
                            <div class="grid-card-item grid-card-item--no-link">
                                <?php if (!empty($image_url)) : ?>
                                    <figure class="grid-card-item__image">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($item_title); ?>">
                                    </figure>
                                <?php endif; ?>
                                <span class="grid-card-item__title"><?php echo esc_html($item_title); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <style>
            .<?php echo $uniqid_grid; ?> .grid-cards-wrapper {
                display: grid;
                gap: <?php echo $gap_size; ?>px;
                <?php if ($desktop_columns === 'auto') : ?>
                    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                <?php else : ?>
                    grid-template-columns: repeat(<?php echo $desktop_columns; ?>, 1fr);
                <?php endif; ?>
            }

            @media (max-width: 768px) {
                .<?php echo $uniqid_grid; ?> .grid-cards-wrapper {
                    grid-template-columns: repeat(<?php echo $mobile_columns; ?>, 1fr);
                }
            }
        </style>
    <?php
    }

    protected function content_template() {
        // Live preview template can be added here if needed
    }
}
