<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class ishop_contact_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_contact_block';
    }

    public function get_title() {
        return __('تماس با ما', 'text-domain');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-contact';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('اطلاعات تماس', 'text-domain'),
            ]
        );

        $this->add_control(
            'logo_url',
            [
                'label' => __('لوگو', 'text-domain'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'contact_us_address',
            [
                'label' => __('آدرس دفتر مرکزی', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'contact_us_secondary_address',
            [
                'label' => __('آدرس فروشگاه', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'contact_us_email',
            [
                'label' => __('آدرس ایمیل', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'contact_us_phone_numbers',
            [
                'label' => __('شماره تماس', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'contact_us_work_times',
            [
                'label' => __('ساعات کاری', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('', 'text-domain'),
            ]
        );

        $contact_repeater = new \Elementor\Repeater();

        $contact_repeater->add_control(
            'custom_label',
            [
                'label' => __('عنوان', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $contact_repeater->add_control(
            'custom_value',
            [
                'label' => __('مقدار', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $contact_repeater->add_control(
            'custom_icon',
            [
                'label' => __('آیکون', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'label_block' => true,
                'default' => 'icon-bookmark',
                'description' => __('توجه: تصویر آیکون‌ها لزوماً با نام آن‌ها مطابقت ندارد.', 'text-domain'),
                'options' => [
                    'icon-bookmark' => 'icon-bookmark',
                    'icon-envelope' => 'icon-envelope',
                    'icon-phone' => 'icon-phone',
                    'icon-calender' => 'icon-calender',
                ],
            ]
        );

        $this->add_control(
            'contact_us_custom_fields',
            [
                'label' => __('فیلدهای دلخواه', 'text-domain'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $contact_repeater->get_controls(),
                'title_field' => '{{{ custom_label }}}',
                'default' => [],
            ]
        );

        $this->add_control(
            'map_iframe',
            [
                'label' => __('آی فریم نقشه', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '',
                'description' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'social_telegram',
            [
                'label' => __('لینک تلگرام', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_whatsapp',
            [
                'label' => __('لینک واتساپ', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_twitter',
            [
                'label' => __('لینک توییتر', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_facebook',
            [
                'label' => __('لینک فیسبوک', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_instagram',
            [
                'label' => __('لینک اینستاگرام', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_igap',
            [
                'label' => __('لینک آیگپ', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_rubika',
            [
                'label' => __('لینک روبیکا', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_sorosh',
            [
                'label' => __('لینک سروش', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_bale',
            [
                'label' => __('لینک بله', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_eita',
            [
                'label' => __('لینک ایتا', 'text-domain'),
                'type' => \Elementor\Controls_Manager::URL,
            ]
        );


        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
?>
        <div class="contact-us">

            <div class="row p26">
                <div class="col-xl-8 col-lg-12  order-md-0 order-lg-0">
                    <div class="contact-us__infos">
                        <img src="<?= esc_url($settings['logo_url']['url']); ?>" alt="<?= get_bloginfo('name'); ?>">
                        <div class="contact-us__infos-all">
                            <?php if (! empty($settings['contact_us_address'])) : ?>
                                <div class="contact-us__address">
                                    <div class="contact-us__address-r">دفتر مرکزی</div>
                                    <div class="contact-us__address-l">
                                        <span><?= esc_html($settings['contact_us_address']); ?></span>
                                        <i class="icon-bookmark"></i>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($settings['contact_us_secondary_address'])) : ?>
                                <div class="contact-us__address">
                                    <div class="contact-us__address-r">فروشگاه</div>
                                    <div class="contact-us__address-l">
                                        <span><?= esc_html($settings['contact_us_secondary_address']); ?></span>
                                        <i class="icon-bookmark"></i>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($settings['contact_us_email'])) : ?>
                                <div class="contact-us__email">
                                    <div class="contact-us__email-r">ایمیل</div>
                                    <div class="contact-us__email-l">
                                        <span><?= esc_html($settings['contact_us_email']); ?></span>
                                        <i class="icon-envelope"></i>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($settings['contact_us_phone_numbers'])) : ?>
                                <div class="contact-us__call">
                                    <div class="contact-us__call-r">شماره های تماس</div>
                                    <div class="contact-us__call-l">
                                        <span><?= esc_html($settings['contact_us_phone_numbers']); ?></span>
                                        <i class="icon-phone"></i>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($settings['contact_us_work_times'])) : ?>
                                <div class="contact-us__worksdays">
                                    <div class="contact-us__worksdays-r">ساعت پاسخگویی</div>
                                    <div class="contact-us__worksdays-l">
                                        <span><?= esc_html($settings['contact_us_work_times']); ?></span>
                                        <i class="icon-calender"></i>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($settings['contact_us_custom_fields'])) : ?>
                                <?php foreach ($settings['contact_us_custom_fields'] as $field) : ?>
                                    <?php if (! empty($field['custom_label']) || ! empty($field['custom_value'])) : ?>
                                        <div class="contact-us__address">
                                            <div class="contact-us__address-r"><?= esc_html($field['custom_label']); ?></div>
                                            <div class="contact-us__address-l">
                                                <span><?= esc_html($field['custom_value']); ?></span>
                                                <i class="<?= esc_attr(! empty($field['custom_icon']) ? $field['custom_icon'] : 'icon-bookmark'); ?>"></i>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div class="contact-us__socials">
                            <ul>
                                <?php if (! empty($settings['social_telegram']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_telegram']['url']); ?>">
                                            <i class="icon-telegram"></i><span>تلگرام</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_whatsapp']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_whatsapp']['url']); ?>">
                                            <i class="icon-whatsapp"></i><span>واتس اپ</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_twitter']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_twitter']['url']); ?>">
                                            <i class="icon-twitter"></i><span>توییتر</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_facebook']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_facebook']['url']); ?>">
                                            <i class="icon-facebook"></i><span>فیسبوک</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_instagram']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_instagram']['url']); ?>">
                                            <i class="icon-instagram"></i><span>اینستاگرام</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_rubika']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_rubika']['url']); ?>">
                                            <i class="icon-rubika"></i><span>روبیکا</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_sorosh']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_sorosh']['url']); ?>">
                                            <i class="icon-sorosh"></i><span>سروش</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_bale']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_bale']['url']); ?>">
                                            <i class="icon-bale"></i><span>بله</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (! empty($settings['social_eita']['url'])) : ?>
                                    <li>
                                        <a href="<?= esc_url($settings['social_eita']['url']); ?>">
                                            <i class="icon-eita"></i><span>ایتا</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-lg-12 order-md-2 order-lg-1">
                    <?= $settings['map_iframe'] ?>
                </div>

                <div class="col-xl-8 col-lg-24 order-md-1 order-lg-2">
                    <div class="contact-us__form" id="cnt_form">
                        <form>
                            <div class="contact-us__input">
                                <input id="cnt_name" type="text" placeholder="نام و نام خانوادگی">
                            </div>
                            <div class="contact-us__input">
                                <input id="cnt_email" type="email" placeholder="ایمیل (اختیاری)">
                            </div>
                            <div class="contact-us__input">
                                <input id="cnt_phone" type="text" placeholder="شماره تماس">
                            </div>
                            <div class="contact-us__input">
                                <input id="cnt_subject" type="text" placeholder="موضوع (اختیاری)">
                            </div>
                            <div class="contact-us__textarea">
                                <textarea id="cnt_description" placeholder="توضیحات"></textarea>
                            </div>
                            <button type="button" id="cnt_submit">
                                ثبت و ارسال
                                <i class="icon-arrow-left"></i>
                            </button>
                        </form>

                        <div id="cnt_result" class="text-center">
                            <h4 class="text-success mb-3">
                                <span id="cnt_result_name"></span> عزیز، با تشکر
                            </h4>
                            <h5 class="mb-1">درخواست شما با موفقیت ارسال شد</h5>
                            <p class="text-center">به زودی با شما تماس خواهیم گرفت</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
