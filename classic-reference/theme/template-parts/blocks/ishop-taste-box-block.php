<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_taste_box_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_taste_box_block';
    }

    public function get_title() {
        return __('باکس سلیقه', 'elementor-custom-widget');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-taste';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        // Widget settings controls
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('تنظیمات', 'elementor-custom-widget'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Number of default categories to show
        $this->add_control(
            'default_categories_count',
            [
                'label' => __('تعداد دسته‌بندی‌های پیش‌فرض', 'elementor-custom-widget'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 10,
            ]
        );

        $this->add_control(
            'category_source',
            [
                'label' => __('منبع دسته‌بندی‌ها', 'ishop'),
                'type' => Controls_Manager::SELECT,
                'default' => 'automatic',
                'options' => [
                    'automatic' => __('خودکار بر اساس سلیقه کاربر', 'ishop'),
                    'manual' => __('انتخاب دستی', 'ishop'),
                ],
            ]
        );

        $this->add_control(
            'manual_categories',
            [
                'label' => __('دسته‌بندی‌های دستی', 'ishop'),
                'type' => 'query',
                'options' => [],
                'multiple' => true,
                'label_block' => true,
                'autocomplete' => [
                    'object' => 'tax',
                    'query' => [
                        'post_type' => 'product',
                        'taxonomy' => 'product_cat',
                    ],
                    'display' => 'detailed',
                ],
                'condition' => [
                    'category_source' => 'manual',
                ],
            ]
        );

        $this->add_control(
            'header_title',
            [
                'label' => __('عنوان سربرگ', 'ishop'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => __('باکس سلیقه', 'ishop'),
                'description' => __('خالی بگذارید تا نشان فعلی باکس سلیقه نمایش داده شود.', 'ishop'),
            ]
        );

        $this->add_control(
            'header_subtitle',
            [
                'label' => __('زیرعنوان سربرگ', 'ishop'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => "براساس بازدیدهای قبلی شما دسته‌بندی‌های\nزیر و محصولات برای شما نمایش داده شده است",
            ]
        );

        $this->add_control(
            'header_image',
            [
                'label' => __('تصویر سربرگ', 'ishop'),
                'type' => Controls_Manager::MEDIA,
                'default' => [],
                'description' => __('در صورت انتخاب، جایگزین نشان فعلی باکس سلیقه می‌شود.', 'ishop'),
            ]
        );

        $this->add_control(
            'show_more_text',
            [
                'label' => __('متن مشاهده جدید', 'ishop'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
                'placeholder' => __('مشاهده جدید', 'ishop'),
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $count = max(1, min(10, intval($settings['default_categories_count'] ?? 4)));
        $category_source = ($settings['category_source'] ?? 'automatic') === 'manual' ? 'manual' : 'automatic';
        $manual_categories = [];
        foreach ((array) ($settings['manual_categories'] ?? []) as $category) {
            if (is_array($category) && isset($category['id'])) {
                $category = $category['id'];
            } elseif (is_object($category) && isset($category->term_id)) {
                $category = $category->term_id;
            }
            $category = absint($category);
            if ($category && !in_array($category, $manual_categories, true)) {
                $manual_categories[] = $category;
            }
        }
        $manual_categories = array_slice($manual_categories, 0, $count);
        $header_title = trim((string) ($settings['header_title'] ?? ''));
        $header_subtitle = (string) ($settings['header_subtitle'] ?? '');
        $show_more_text = trim((string) ($settings['show_more_text'] ?? ''));
        $header_image = isset($settings['header_image']) && is_array($settings['header_image'])
            ? $settings['header_image']
            : [];

        // Personalization is resolved client-side via AJAX (admin-ajax.php) so it
        // survives the theme's full-page cache for guests. The markup printed here
        // is the default-category SSR fallback (no-JS / first paint / crawlers).

        // Loading overlay CSS — printed once per request even with multiple widgets.
        static $assets_printed = false;
?>
        <?php if (!$assets_printed) : $assets_printed = true; ?>
            <style>
                .taste-box-body.is-loading {
                    position: relative;
                    min-height: 180px;
                }

                .taste-box-body.is-loading>*:not(.taste-box-loading) {
                    opacity: .25;
                    filter: blur(1px);
                    pointer-events: none;
                }

                .taste-box-loading {
                    position: absolute;
                    inset: 0;
                    z-index: 5;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: rgba(255, 255, 255, .55);
                    backdrop-filter: blur(2px);
                    -webkit-backdrop-filter: blur(2px);
                    border-radius: inherit;
                }

                .taste-box-loading-inner {
                    position: relative;
                    overflow: visible;
                    display: inline-flex;
                    align-items: center;
                    padding: 14px 34px;
                    border-radius: 14px;
                    background: #fff;
                    box-shadow: 0 8px 30px rgba(2, 25, 89, .12);
                    font-weight: 700;
                    color: #021959;
                    direction: rtl;
                }

                .taste-box-loading-title {
                    font-size: 15px;
                    white-space: nowrap;
                }

                .taste-box-loading-sparkles {
                    position: absolute;
                    inset: -14px;
                    pointer-events: none;
                }

                .taste-box-loading-sparkles svg {
                    position: absolute;
                    opacity: 0;
                    transform: scale(0);
                    color: #E80645;
                    animation: ishopTasteSparkle 1.6s ease-in-out infinite;
                }

                .taste-box-loading-sparkles svg:nth-child(1) {
                    width: 22px;
                    height: 22px;
                    top: -4px;
                    left: 10px;
                    color: #E80645;
                    animation-delay: 0s;
                    animation-duration: 1.4s;
                }

                .taste-box-loading-sparkles svg:nth-child(2) {
                    width: 13px;
                    height: 13px;
                    top: 16px;
                    right: 4px;
                    color: #FFC107;
                    animation-delay: .5s;
                    animation-duration: 1.9s;
                }

                .taste-box-loading-sparkles svg:nth-child(3) {
                    width: 17px;
                    height: 17px;
                    bottom: -6px;
                    left: 36px;
                    color: #021959;
                    animation-delay: .9s;
                    animation-duration: 1.6s;
                }

                .taste-box-loading-sparkles svg:nth-child(4) {
                    width: 10px;
                    height: 10px;
                    top: -10px;
                    right: 40px;
                    color: #E80645;
                    animation-delay: 1.2s;
                    animation-duration: 1.5s;
                }

                .taste-box-loading-sparkles svg:nth-child(5) {
                    width: 15px;
                    height: 15px;
                    bottom: 4px;
                    right: -8px;
                    color: #FFC107;
                    animation-delay: .3s;
                    animation-duration: 2s;
                }

                @keyframes ishopTasteSparkle {
                    0% {
                        transform: scale(0) rotate(0deg);
                        opacity: 0;
                    }

                    30% {
                        transform: scale(1.2) rotate(45deg);
                        opacity: 1;
                    }

                    55% {
                        transform: scale(.55) rotate(110deg);
                        opacity: .7;
                    }

                    100% {
                        transform: scale(0) rotate(200deg);
                        opacity: 0;
                    }
                }
            </style>
        <?php endif; ?>
        <div class="taste-box-wrapper">
            <div class="container">
                <div class="taste-box-head">
                    <div class="taste-box-head-title">
                        <div class="taste-box-head-title-icon">
                            <?php if (!empty($header_image['id'])) : ?>
                                <?php echo wp_get_attachment_image(absint($header_image['id']), 'full', false, ['alt' => $header_title]); ?>
                            <?php elseif (!empty($header_image['url'])) : ?>
                                <img src="<?php echo esc_url($header_image['url']); ?>" alt="<?php echo esc_attr($header_title); ?>">
                            <?php elseif ('' !== $header_title) : ?>
                                <span class="taste-box-head-title-custom"><?php echo esc_html($header_title); ?></span>
                            <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="42" viewBox="0 0 100 42" fill="none">
                                <path d="M27.7026 16.4727C27.0513 16.4727 26.4261 16.3529 25.8271 16.1133C25.2911 15.8922 24.815 15.5961 24.3989 15.225C24.302 15.1387 24.228 15.0302 24.1758 14.9114L23.4368 13.2305C23.3086 12.9389 23.327 12.6037 23.4864 12.3278L23.9311 11.558C24.1394 11.1973 24.5494 11.0036 24.9604 11.0716L25.2039 11.1119C25.6866 11.1919 26.0114 11.6341 26.2434 12.0648C26.2505 12.0779 26.2577 12.091 26.2651 12.104C26.4149 12.3586 26.617 12.5607 26.8716 12.7104C27.1261 12.8602 27.4032 12.9351 27.7026 12.9351L28.2128 14.3743C28.2896 14.5911 28.2894 14.8277 28.2121 15.0444L27.7026 16.4727ZM24.8009 6.53646C25.4313 6.38085 26.0405 6.85798 26.0405 7.50732V11.4639C26.0405 12.3698 25.8159 13.2083 25.3667 13.9795C24.9175 14.7432 24.311 15.3496 23.5474 15.7988C22.7837 16.248 21.9489 16.4727 21.043 16.4727C20.444 16.4727 19.8563 16.3566 19.2798 16.1245C19.0022 16.0092 18.742 15.8773 18.4992 15.729C18.0616 15.4617 17.4906 15.4645 17.0543 15.7339C16.8174 15.8802 16.5634 16.0104 16.2925 16.1245C15.7235 16.3566 15.1357 16.4727 14.5293 16.4727H13.7661C13.2138 16.4727 12.7661 16.0249 12.7661 15.4727V13.9351C12.7661 13.3828 13.2138 12.9351 13.7661 12.9351H14.5293C14.7988 12.9351 15.0496 12.8677 15.2817 12.7329C15.5138 12.5907 15.6973 12.4035 15.832 12.1714C15.9743 11.9393 16.0454 11.6847 16.0454 11.4077V8.18506C16.0454 7.63277 16.4931 7.18506 17.0454 7.18506H18.583C19.1353 7.18506 19.583 7.63277 19.583 8.18506V11.4751C19.583 11.7371 19.6466 11.9805 19.7739 12.2051C19.9087 12.4297 20.0884 12.6094 20.313 12.7441C20.5376 12.8714 20.7809 12.9351 21.043 12.9351C21.305 12.9351 21.5483 12.8714 21.7729 12.7441C21.9976 12.6094 22.1735 12.4297 22.3008 12.2051C22.4281 11.9805 22.4917 11.7371 22.4917 11.4751V7.88962C22.4917 7.42964 22.8055 7.02899 23.2521 6.91876L24.8009 6.53646ZM13.002 17.6631C13.002 18.6064 12.7699 19.4787 12.3057 20.2798C11.8415 21.0809 11.2088 21.7135 10.4077 22.1777C9.61409 22.6494 8.74561 22.8853 7.80225 22.8853H5.51123C4.56787 22.8853 3.69564 22.6494 2.89453 22.1777C2.09342 21.7135 1.45703 21.0809 0.985352 20.2798C0.521159 19.4787 0.289062 18.6064 0.289062 17.6631V12.4486C0.289062 11.9889 0.602476 11.5884 1.0487 11.4779L2.5863 11.0972C3.2169 10.941 3.82666 11.4182 3.82666 12.0679V17.6631C3.82666 17.9701 3.90153 18.2508 4.05127 18.5054C4.2085 18.7674 4.41439 18.9733 4.66895 19.123C4.93099 19.2728 5.21175 19.3477 5.51123 19.3477H7.80225C8.10173 19.3477 8.37874 19.2728 8.6333 19.123C8.88786 18.9733 9.09001 18.7674 9.23975 18.5054C9.38949 18.2508 9.46436 17.9701 9.46436 17.6631V8.18506C9.46436 7.63277 9.91207 7.18506 10.4644 7.18506H12.002C12.5542 7.18506 13.002 7.63277 13.002 8.18506V17.6631Z" fill="#021959" />
                                <path d="M27.1932 15.0444C27.1159 14.8277 27.1157 14.5911 27.1925 14.3743L27.7026 12.9351H43.459C43.7585 12.9351 44.0355 12.8602 44.29 12.7104C44.5521 12.5607 44.758 12.3586 44.9077 12.104C45.0575 11.842 45.1323 11.5575 45.1323 11.2505C45.1323 10.951 45.0575 10.674 44.9077 10.4194C44.758 10.1649 44.5521 9.96273 44.29 9.81299C44.0355 9.66325 43.7585 9.58838 43.459 9.58838H29.8481C29.2959 9.58838 28.8481 9.14066 28.8481 8.58838V6.6281C28.8481 6.27085 29.0387 5.94074 29.3481 5.7621L37.6847 0.948418C38.1407 0.685109 38.7228 0.820544 39.0157 1.25812L39.6993 2.27926C40.0204 2.75887 39.87 3.40995 39.371 3.70006L38.5348 4.18629C37.6517 4.69974 38.0159 6.05078 39.0374 6.05078H43.459C44.4023 6.05078 45.2746 6.28662 46.0757 6.7583C46.8768 7.22249 47.5094 7.85514 47.9736 8.65625C48.4453 9.44987 48.6812 10.3146 48.6812 11.2505C48.6812 12.1938 48.4453 13.0661 47.9736 13.8672C47.5094 14.6683 46.8768 15.3047 46.0757 15.7764C45.2746 16.2406 44.4023 16.4727 43.459 16.4727H27.7026L27.1932 15.0444Z" fill="#021959" />
                                <path d="M56.2964 15.8086C56.1544 16.2068 55.7757 16.4823 55.3564 16.428C54.6789 16.3402 54.0411 16.123 53.4429 15.7764C52.6493 15.3047 52.0166 14.6683 51.5449 13.8672C51.0807 13.0661 50.8486 12.1938 50.8486 11.2505V2.0574C50.8486 1.59909 51.1602 1.19945 51.6046 1.08763L53.131 0.703603C53.7625 0.54472 54.375 1.02219 54.375 1.67338V11.2505C54.375 11.5575 54.4499 11.842 54.5996 12.104C54.7568 12.3586 54.9627 12.5607 55.2173 12.7104C55.2686 12.7398 55.3207 12.7663 55.3735 12.7899C55.7602 12.9627 56.1541 13.2018 56.2956 13.601L56.5697 14.3743C56.6465 14.5911 56.6463 14.8277 56.569 15.0444L56.2964 15.8086Z" fill="#021959" />
                                <path d="M56.0708 16.4727C56.0174 16.4727 55.9703 16.4378 55.9547 16.3867L55.5347 15.013C55.4743 14.8155 55.4766 14.6042 55.5411 14.408L56.0118 12.9777C56.0202 12.9523 56.044 12.9351 56.0708 12.9351C56.3703 12.9351 56.6473 12.8602 56.9019 12.7104C57.1564 12.5607 57.3586 12.3586 57.5083 12.104C57.658 11.842 57.7329 11.5575 57.7329 11.2505V7.85652C57.7329 7.39627 58.0471 6.99546 58.494 6.88549L60.054 6.50162C60.6843 6.34655 61.293 6.82362 61.293 7.47266V11.2505C61.293 12.1938 61.0571 13.0661 60.5854 13.8672C60.1213 14.6683 59.4886 15.3047 58.6875 15.7764C57.8864 16.2406 57.0142 16.4727 56.0708 16.4727ZM55.1499 19.7749C55.1499 19.2226 55.5976 18.7749 56.1499 18.7749H57.0361C57.5884 18.7749 58.0361 19.2226 58.0361 19.7749V20.5488C58.0361 21.1011 57.5884 21.5488 57.0361 21.5488H56.1499C55.5976 21.5488 55.1499 21.1011 55.1499 20.5488V19.7749Z" fill="#021959" />
                                <path d="M4.44043 37.4497C3.69173 37.4497 2.99919 37.2663 2.36279 36.8994C1.7264 36.5251 1.22103 36.0197 0.84668 35.3833C0.472331 34.7469 0.285156 34.0506 0.285156 33.2944C0.285156 32.5532 0.472331 31.8644 0.84668 31.228C1.22852 30.5916 1.73763 30.0863 2.37402 29.7119C3.01042 29.3301 3.69922 29.1392 4.44043 29.1392H7.5957C8.14799 29.1392 8.5957 29.5869 8.5957 30.1392V33.2944C8.5957 34.0506 8.40853 34.7469 8.03418 35.3833C7.66732 36.0197 7.16569 36.5251 6.5293 36.8994C5.8929 37.2663 5.19661 37.4497 4.44043 37.4497ZM4.44043 36.0234C4.93457 36.0234 5.39128 35.9036 5.81055 35.6641C6.22982 35.417 6.55924 35.0838 6.79883 34.6646C7.0459 34.2453 7.16943 33.7886 7.16943 33.2944V31.5654C7.16943 31.0131 6.72172 30.5654 6.16943 30.5654H4.44043C3.95378 30.5654 3.50081 30.689 3.08154 30.936C2.66227 31.1831 2.3291 31.5163 2.08203 31.9355C1.83496 32.3473 1.71143 32.8003 1.71143 33.2944C1.71143 33.7886 1.83496 34.2453 2.08203 34.6646C2.3291 35.0838 2.65853 35.417 3.07031 35.6641C3.48958 35.9036 3.94629 36.0234 4.44043 36.0234ZM11.4404 37.427C11.3785 37.4421 11.3149 37.45 11.2512 37.4487C10.5693 37.4343 9.93872 37.2662 9.35938 36.9443C8.80434 36.6252 8.34253 36.2064 7.97394 35.6879C7.91573 35.6061 7.87386 35.514 7.84569 35.4175L7.6742 34.8305C7.62316 34.6558 7.62078 34.4705 7.6673 34.2945L7.80296 33.7814C7.83544 33.6585 7.92325 33.5577 8.04053 33.5087C8.30984 33.3961 8.60888 33.5962 8.67207 33.8812C8.73223 34.1524 8.83405 34.4098 8.97754 34.6533C9.22461 35.0726 9.55778 35.4058 9.97705 35.6528C10.3518 35.8737 11.0941 35.9958 11.6003 36.0193C11.7114 36.0244 11.8208 36.051 11.9188 36.1038C12.4613 36.3959 12.358 37.2031 11.7594 37.3492L11.4404 37.427Z" fill="#021959" />
                                <path d="M10.9632 37.3118C10.4645 36.9515 10.6335 36.17 11.2366 36.0481L11.287 36.0379C11.3345 36.0283 11.3828 36.0234 11.4313 36.0234H13.6002C13.7468 36.0234 13.8135 35.8532 13.7056 35.7539C13.5184 35.5817 13.3275 35.2673 13.1328 34.8105C12.9382 34.3464 12.8408 33.841 12.8408 33.2944C12.8408 32.5382 13.028 31.842 13.4023 31.2056C13.7767 30.5692 14.2821 30.0675 14.9185 29.7007C15.5549 29.3263 16.2474 29.1392 16.9961 29.1392H20.1626C20.7149 29.1392 21.1626 29.5869 21.1626 30.1392V36.4493C21.1626 37.0017 20.7146 37.4495 20.1622 37.4493L11.3762 37.4454C11.2279 37.4454 11.0834 37.3986 10.9632 37.3118ZM18.7251 36.0234C19.2774 36.0234 19.7251 35.5757 19.7251 35.0234V31.5654C19.7251 31.0131 19.2774 30.5654 18.7251 30.5654H16.9961C16.5094 30.5654 16.0565 30.689 15.6372 30.936C15.2254 31.1756 14.896 31.505 14.6489 31.9243C14.4093 32.3436 14.2896 32.8003 14.2896 33.2944C14.2896 33.7886 14.4093 34.2453 14.6489 34.6646C14.896 35.0838 15.2254 35.417 15.6372 35.6641C16.0565 35.9036 16.5094 36.0234 16.9961 36.0234H18.7251ZM20.1631 36.7366C20.1631 36.3427 20.4824 36.0234 20.8762 36.0234H22.4316L22.5661 36.4145C22.639 36.6268 22.6385 36.8574 22.5645 37.0693L22.4316 37.4497H20.8762C20.4824 37.4497 20.1631 37.1304 20.1631 36.7366ZM15.5923 25.916C15.5923 25.5501 15.8889 25.2534 16.2549 25.2534H19.2759C19.6418 25.2534 19.9385 25.5501 19.9385 25.916C19.9385 26.282 19.6418 26.5786 19.2759 26.5786H16.2549C15.8889 26.5786 15.5923 26.282 15.5923 25.916Z" fill="#021959" />
                                <path d="M22.2988 37.0693C22.2248 36.8574 22.2242 36.6268 22.2972 36.4145L22.4316 36.0234H25.5058C25.8164 36.0234 26.0924 36.2214 26.192 36.5156L26.1945 36.523C26.245 36.6723 26.2438 36.8342 26.1911 36.9827C26.0918 37.2626 25.8269 37.4497 25.5298 37.4497H22.4316L22.2988 37.0693Z" fill="#021959" />
                                <path d="M24.7093 36.9742C24.6569 36.8239 24.6567 36.6595 24.7085 36.509C24.808 36.2195 25.0809 36.0234 25.387 36.0234H28.4691L28.6051 36.4251C28.6771 36.6378 28.6754 36.8685 28.6003 37.0801L28.4691 37.4497H25.379C25.0774 37.4497 24.8088 37.259 24.7093 36.9742Z" fill="#021959" />
                                <path d="M28.3363 37.0693C28.2623 36.8574 28.2617 36.6268 28.3347 36.4145L28.4691 36.0234H32.0629L32.1988 36.4251C32.2708 36.6378 32.2691 36.8685 32.194 37.0801L32.0629 37.4497H28.4691L28.3363 37.0693Z" fill="#021959" />
                                <path d="M32.0629 37.4497C32.0429 37.4497 32.0252 37.4366 32.0195 37.4174L31.8782 36.9491C31.8376 36.8143 31.8383 36.6703 31.8803 36.5359L32.0337 36.0449C32.0377 36.0321 32.0495 36.0234 32.0629 36.0234C32.557 36.0234 33.01 35.9036 33.4218 35.6641C33.841 35.417 34.1705 35.0838 34.4101 34.6646C34.6571 34.2453 34.7807 33.7886 34.7807 33.2944V30.481C34.7807 30.1543 35.0027 29.8693 35.3196 29.7895C35.77 29.676 36.2069 30.0165 36.2069 30.481V33.2944C36.2069 33.7886 36.3267 34.2453 36.5663 34.6646C36.8134 35.0838 37.1465 35.417 37.5658 35.6641C37.9851 35.9036 38.4418 36.0234 38.9359 36.0234L39.0704 36.4145C39.1433 36.6268 39.1428 36.8574 39.0688 37.0693L38.9359 37.4497C38.2247 37.4497 37.5621 37.2812 36.9481 36.9443C36.808 36.8647 36.6742 36.7791 36.5469 36.6876C35.958 36.264 35.0179 36.2642 34.4274 36.6855C34.2971 36.7785 34.1603 36.8647 34.017 36.9443C33.418 37.2812 32.7667 37.4497 32.0629 37.4497ZM34.4437 40.4258C34.4437 40.7917 34.1471 41.0884 33.7812 41.0884H30.7602C30.3942 41.0884 30.0976 40.7917 30.0976 40.4258C30.0976 40.0598 30.3942 39.7632 30.7602 39.7632H33.7812C34.1471 39.7632 34.4437 40.0598 34.4437 40.4258Z" fill="#021959" />
                                <path d="M38.9359 37.4497C38.9093 37.4497 38.886 37.4321 38.8787 37.4065L38.7452 36.9393C38.7084 36.8106 38.7091 36.674 38.7472 36.5457L38.8927 36.0557C38.8983 36.0366 38.916 36.0234 38.9359 36.0234C39.4301 36.0234 39.883 35.9036 40.2948 35.6641C40.7141 35.417 41.0435 35.0838 41.2831 34.6646C41.5302 34.2453 41.6537 33.7886 41.6537 33.2944V24.5875C41.6537 24.2476 41.8883 23.9527 42.2195 23.8763C42.677 23.7707 43.1137 24.1181 43.1137 24.5875V33.2944C43.1137 34.0506 42.9265 34.7469 42.5521 35.3833C42.1778 36.0197 41.6687 36.5251 41.0248 36.8994C40.3884 37.2663 39.6921 37.4497 38.9359 37.4497ZM45.9863 36.9742C45.8868 37.259 45.6172 37.456 45.3177 37.4201C44.8021 37.3583 44.3145 37.1997 43.8549 36.9443C43.2927 36.6281 42.8295 36.2064 42.4652 35.6791C42.4175 35.6101 42.3814 35.534 42.3546 35.4546L42.1241 34.7698C42.0522 34.5562 42.0546 34.3245 42.1308 34.1124L42.1807 33.9737C42.2997 33.6429 42.5836 33.3988 42.9285 33.3309L43.1137 33.2944C43.1137 33.7886 43.2335 34.2453 43.473 34.6646C43.7201 35.0838 44.0495 35.417 44.4613 35.6641C44.7274 35.8189 45.0107 35.9237 45.3112 35.9785C45.6124 36.0334 45.8876 36.2195 45.9871 36.509C46.0389 36.6595 46.0387 36.8239 45.9863 36.9742Z" fill="#021959" />
                                <path d="M45.8314 37.4497C45.8049 37.4497 45.7815 37.4321 45.7742 37.4065L45.6407 36.9393C45.6039 36.8106 45.6046 36.674 45.6427 36.5457L45.7882 36.0557C45.7938 36.0366 45.8115 36.0234 45.8314 36.0234C46.3256 36.0234 46.7823 35.9036 47.2016 35.6641C47.6208 35.417 47.954 35.0838 48.2011 34.6646C48.4481 34.2453 48.5717 33.7886 48.5717 33.2944V30.9922C48.5717 30.6014 48.8884 30.2847 49.2792 30.2847C49.6699 30.2847 49.9867 30.6014 49.9867 30.9922V33.9458C49.9867 34.3201 50.0803 34.6683 50.2675 34.9902C50.4547 35.3047 50.7055 35.5555 51.0199 35.7427C51.3419 35.9299 51.6863 36.0234 52.0531 36.0234C52.435 36.0234 52.7831 35.9299 53.0976 35.7427C53.4195 35.5555 53.6703 35.3047 53.85 34.9902C54.0372 34.6683 54.1308 34.3201 54.1308 33.9458V30.9978C54.1308 30.6039 54.45 30.2847 54.8439 30.2847C55.2377 30.2847 55.557 30.6039 55.557 30.9978V33.9458C55.557 34.3201 55.6506 34.6683 55.8378 34.9902C56.025 35.3047 56.2758 35.5555 56.5902 35.7427C56.9122 35.9299 57.2603 36.0234 57.6347 36.0234C58.0165 36.0234 58.3646 35.9299 58.6791 35.7427C59.001 35.5555 59.2519 35.3047 59.4315 34.9902C59.6187 34.6683 59.7123 34.3201 59.7123 33.9458V30.5864C59.7123 30.2577 59.937 29.9715 60.2563 29.8936C60.7055 29.7839 61.1386 30.1241 61.1386 30.5864V33.9346C61.1386 34.571 60.9813 35.1587 60.6669 35.6978C60.3599 36.2368 59.9369 36.6636 59.3979 36.978C58.8588 37.2925 58.2711 37.4497 57.6347 37.4497C57.148 37.4497 56.6426 37.3075 56.1186 37.0229C56.0072 36.96 55.9002 36.8951 55.7975 36.8284C55.261 36.4794 54.4873 36.5288 53.9532 36.8814C53.8519 36.9483 53.7463 37.0105 53.6366 37.0679C53.15 37.3224 52.6221 37.4497 52.0531 37.4497C51.6937 37.4497 51.3194 37.3674 50.9301 37.2026C50.5408 37.0379 50.1851 36.832 49.8632 36.585C49.4512 36.2592 48.7874 36.2562 48.3734 36.5795C48.1578 36.7479 47.9244 36.8957 47.6732 37.0229C47.1042 37.3075 46.4903 37.4497 45.8314 37.4497Z" fill="#021959" />
                                <path d="M76.375 31.875L84.9763 37.031" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M75.2617 16.3672L85.01 22.2107" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M77.4883 8.63281L91.9676 17.3123" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M90.2812 8.61328L98.2167 13.3701" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M98.1875 13.75L84.9763 22.2629" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M98.1875 28.5195L84.9763 37.0325" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M84.9766 37.0312L84.9766 22.2632" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                                <path d="M98.1875 28.1875L98.1875 13.4194" stroke="<?php echo ishop_global_first_color ?>" stroke-width="3" stroke-linecap="round" />
                            </svg>
                            <?php endif; ?>
                        </div>
                        <div class="taste-box-head-title-seperator"></div>
                        <div class="taste-box-head-title-subtitle">
                            <?php echo nl2br(esc_html($header_subtitle)); ?>
                        </div>
                    </div>
                    <?php
                    // Drop shadow follows the theme main color (feColorMatrix can't be styled from CSS).
                    $more_color = sanitize_hex_color(ishop_global_first_color ? ishop_global_first_color : '') ?: '#f04055';
                    $more_rgb = ishop_hexToRgb($more_color);
                    $more_filter = 'ishop_tb_more_' . $this->get_id();
                    ?>
                    <a href="javascript:void(0)" class="taste-box-head-showmore">
                        <span><?php echo '' !== $show_more_text ? nl2br(esc_html($show_more_text)) : 'مشاهده‌<br>جـــدیــد'; ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                            <g filter="url(#<?php echo esc_attr($more_filter); ?>)">
                                <path d="M6 13.3047C6 8.88641 9.58172 5.30469 14 5.30469H27.25C31.6683 5.30469 35.25 8.88641 35.25 13.3047V26.3047C35.25 30.723 31.6683 34.3047 27.25 34.3047H14C9.58172 34.3047 6 30.723 6 26.3047V13.3047Z" fill="<?php echo esc_attr($more_color); ?>" />
                            </g>
                            <path d="M25.328 19.5358H25.3389" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M20.496 19.5358H20.5068" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M15.66 19.5358H15.6709" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            <defs>
                                <filter id="<?php echo esc_attr($more_filter); ?>" x="0" y="0.304688" width="47.25" height="47" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                    <feOffset dx="3" dy="4" />
                                    <feGaussianBlur stdDeviation="4.5" />
                                    <feComposite in2="hardAlpha" operator="out" />
                                    <feColorMatrix type="matrix" values="0 0 0 0 <?php echo round($more_rgb['r'] / 255, 6); ?> 0 0 0 0 <?php echo round($more_rgb['g'] / 255, 6); ?> 0 0 0 0 <?php echo round($more_rgb['b'] / 255, 6); ?> 0 0 0 0.21 0" />
                                    <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1429_2762" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1429_2762" result="shape" />
                                </filter>
                            </defs>
                        </svg>
                    </a>
                </div>
                <div class="taste-box-body" data-taste-box data-count="<?php echo esc_attr($count); ?>" data-source="<?php echo esc_attr($category_source); ?>" data-categories="<?php echo esc_attr(wp_json_encode($manual_categories)); ?>">
                    <?php
                    echo 'manual' === $category_source
                        ? (!empty($manual_categories) ? ishop_taste_box_render_items($manual_categories, $count, 3) : '')
                        : ishop_taste_box_render_items([], $count, 3);
                    ?>
                </div>
            </div>
        </div>
        <script>
            (function() {
                if (typeof window.__ishopTasteBoxInit === 'function') {
                    window.__ishopTasteBoxInit();
                    return;
                }

                var AJAX_URL = '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';

                function getCookie(name) {
                    var nameEQ = name + '=';
                    var ca = document.cookie.split(';');
                    for (var i = 0; i < ca.length; i++) {
                        var c = ca[i].trim();
                        if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length));
                    }
                    return null;
                }

                function visitedCategories() {
                    try {
                        var v = JSON.parse(getCookie('user_visited_categories') || '[]');
                        return Array.isArray(v) ? v : [];
                    } catch (e) {
                        return [];
                    }
                }

                function configuredCategories(body) {
                    try {
                        var categories = JSON.parse(body.getAttribute('data-categories') || '[]');
                        return Array.isArray(categories) ? categories : [];
                    } catch (e) {
                        return [];
                    }
                }

                var SPARKLE_SVG = '<svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12 0c.6 5.4 1.4 6.6 6.8 7.2C13.4 7.8 12.6 9 12 14.4 11.4 9 10.6 7.8 5.2 7.2 10.6 6.6 11.4 5.4 12 0z"/></svg>';

                function buildOverlay() {
                    var ov = document.createElement('div');
                    ov.className = 'taste-box-loading';
                    ov.innerHTML =
                        '<div class="taste-box-loading-inner">' +
                        '<span class="taste-box-loading-sparkles">' + SPARKLE_SVG + SPARKLE_SVG + SPARKLE_SVG + SPARKLE_SVG + SPARKLE_SVG + '</span>' +
                        '<span class="taste-box-loading-title">در حال شخصی سازی لیست شما ...</span>' +
                        '</div>';
                    return ov;
                }

                function loadItems(body, mode) {
                    var cats = mode === 'manual_refresh' ? configuredCategories(body) : visitedCategories();
                    // mode 'taste' with no history → keep the server-rendered defaults
                    if (mode === 'taste' && !cats.length) return;

                    var fd = new FormData();
                    fd.append('action', 'ishop_taste_box');
                    fd.append('mode', mode);
                    fd.append('count', body.getAttribute('data-count') || 4);
                    cats.forEach(function(c) {
                        fd.append('categories[]', c);
                    });

                    body.classList.add('is-loading');
                    body.appendChild(buildOverlay());
                    fetch(AJAX_URL, {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin'
                        })
                        .then(function(r) {
                            return r.text();
                        })
                        .then(function(html) {
                            if (html.trim()) body.innerHTML = html;
                        })
                        .catch(function() {})
                        .finally(function() {
                            body.classList.remove('is-loading');
                            var ov = body.querySelector('.taste-box-loading');
                            if (ov) ov.remove();
                        });
                }

                function init() {
                    document.querySelectorAll('.taste-box-wrapper').forEach(function(wrap) {
                        var body = wrap.querySelector('.taste-box-body[data-taste-box]');
                        if (!body || body.getAttribute('data-taste-initialized') === 'yes') return;
                        body.setAttribute('data-taste-initialized', 'yes');
                        var source = body.getAttribute('data-source') || 'automatic';
                        if (source === 'automatic') loadItems(body, 'taste');
                        var more = wrap.querySelector('.taste-box-head-showmore');
                        if (more) more.addEventListener('click', function(e) {
                            e.preventDefault();
                            loadItems(body, source === 'manual' ? 'manual_refresh' : 'new');
                        });
                    });
                }

                window.__ishopTasteBoxInit = init;

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', init);
                } else {
                    init();
                }
            })();
        </script>
<?php
    }

    protected function _content_template() {
    }
}
