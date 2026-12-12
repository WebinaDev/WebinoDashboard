<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_about_block extends \Elementor\Widget_Base {
    public function get_name() {
        return 'ishop_about_block';
    }

    public function get_title() {
        return 'درباره ما';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-about';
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

        $this->add_control(
            'aboutusdesc1',
            [
                'label' => 'توضیحات اول',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
            ]
        );

        $this->add_control(
            'aboutusdesc2',
            [
                'label' => 'توضیحات دوم',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
            ]
        );

        $this->add_control(
            'aboutusmembers',
            [
                'label' => 'اعضای تیم',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'aboutusmembername',
                        'label' => 'نام عضو',
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'aboutusmemberjob',
                        'label' => 'سمت',
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'aboutusmemberimg',
                        'label' => 'تصویر',
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => '',
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'aboutushonors',
            [
                'label' => 'افتخارات',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'aboutushonorstitle',
                        'label' => 'عنوان افتخار',
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'aboutushonorsyear',
                        'label' => 'سال',
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'aboutushonorsorg',
                        'label' => 'نام سازمان',
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'aboutushonorsimg',
                        'label' => 'تصویر',
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => '',
                        ],
                    ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
?>
        <div class="about-us">
            <?php if (!empty($settings['aboutushonors'])) { ?>
                <div class="about-us__awards">
                    <h2>افتخارات</h2>
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['aboutushonors'] as $honor) {
                                $honor_img = isset($honor['aboutushonorsimg']['url']) ? esc_url($honor['aboutushonorsimg']['url']) : '';
                            ?>
                                <div class="swiper-slide">
                                    <div class="about-us__award-item">
                                        <figure>
                                            <?php if ($honor_img) { ?>
                                                <img src="<?= $honor_img ?>" alt="<?= esc_attr($honor['aboutushonorstitle']) ?>">
                                            <?php } ?>
                                        </figure>
                                        <div class="about-us__award-caption">
                                            <h3><?= esc_html($honor['aboutushonorstitle']) ?></h3>
                                            <div class="about-us__award-foot">
                                                <span><?= esc_html($honor['aboutushonorsorg']) ?></span>
                                                <em>
                                                    سال
                                                    ‌ <b><?= esc_html($honor['aboutushonorsyear']) ?></b>
                                                </em>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <p>
                <?= wp_kses_post($settings['aboutusdesc1']) ?>
            </p>

            <?php if (!empty($settings['aboutusmembers'])) { ?>
                <div class="about-us__our-teams">
                    <h2>اعضای تیم</h2>
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php foreach ($settings['aboutusmembers'] as $member) {
                                $member_img = isset($member['aboutusmemberimg']['url']) ? esc_url($member['aboutusmemberimg']['url']) : '';
                            ?>
                                <div class="swiper-slide">
                                    <div class="about-us__our-team-img">
                                        <?php if ($member_img) { ?>
                                            <img src="<?= $member_img ?>" alt="<?= esc_attr($member['aboutusmembername']) ?>">
                                        <?php } ?>
                                        <div class="about-us__our-team-bio">
                                            <h2><?= esc_html($member['aboutusmembername']) ?></h2>
                                            <span><?= esc_html($member['aboutusmemberjob']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <?php if (!empty($settings['aboutusdesc2'])) { ?>
                <h2>خدمات</h2>
                <p>
                    <?= wp_kses_post($settings['aboutusdesc2']) ?>
                </p>
            <?php } ?>
        </div>
<?php
    }
}
