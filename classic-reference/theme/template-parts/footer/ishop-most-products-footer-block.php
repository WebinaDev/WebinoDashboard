<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

class ishop_most_products_footer_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_most_products_footer_block';
    }

    public function get_title() {
        return __('پرفروش‌ها و بازدید اخیر فوتر', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-most-products';
    }

    public function get_categories() {
        return ['ishopfooter'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_content', ['label' => __('محتوا', 'ishop')]);

        $this->add_control('show_most_sale', [
            'label' => __('نمایش پرفروش‌ها', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => ishop_theme_util::get_theme_option('footer_mostsale_activation') == 1 ? 'yes' : '',
        ]);
        $this->add_control('show_recent_viewed', [
            'label' => __('نمایش بازدیدهای اخیر', 'ishop'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);
        $this->add_control('most_sale_title', [
            'label' => __('عنوان پرفروش‌ها', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'پرفروش ترین محصولات',
        ]);
        $this->add_control('recent_title', [
            'label' => __('عنوان بازدید اخیر', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'آخرین محصولاتی که بازدید کردید',
        ]);
        $this->add_control('per_page', [
            'label' => __('تعداد محصولات پرفروش', 'ishop'),
            'type' => Controls_Manager::NUMBER,
            'default' => 6,
            'min' => 1,
            'max' => 30,
        ]);
        $this->add_control('view_more_text', [
            'label' => __('متن لینک «مشاهده محصولات»', 'ishop'),
            'type' => Controls_Manager::TEXT,
            'default' => 'مشاهده محصولات',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .site-footer__latests',
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .site-footer__foot-title h2',
        ]);
        $this->add_control('title_color', [
            'label' => __('رنگ عنوان', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__foot-title h2' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('link_color', [
            'label' => __('رنگ لینک محصول', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__latests ul li a' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('price_color', [
            'label' => __('رنگ قیمت', 'ishop'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .site-footer__latests-price span, {{WRAPPER}} .site-footer__latests-price em' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $show_most = ($s['show_most_sale'] ?? '') === 'yes';
        $show_recent = ($s['show_recent_viewed'] ?? 'yes') === 'yes';
        $per_page = intval($s['per_page'] ?? 6);
        if (!$show_most && !$show_recent) return;
        ?>
        <div class="site-footer__latests">
            <div class="site-footer__foot-title">
                <div class="site-footer__top-lates-nav">
                    <div class="swiper-prev">
                        <i class="icon-arr-right-foot"></i>
                    </div>
                </div>
                <div class="swiper-container footerTitleSwiper" dir="rtl">
                    <div class="swiper-wrapper">
                        <?php if ($show_most): ?>
                            <div class="swiper-slide">
                                <h2><?= esc_html($s['most_sale_title']) ?></h2>
                            </div>
                        <?php endif; ?>
                        <?php if ($show_recent): ?>
                            <div class="swiper-slide">
                                <h2><?= esc_html($s['recent_title']) ?></h2>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="site-footer__top-lates-nav">
                    <div class="swiper-next">
                        <i class="icon-arr-left-foot"></i>
                    </div>
                </div>
            </div>
            <div class="site-footer__latests-inset">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php if ($show_most): ?>
                            <div class="swiper-slide">
                                <ul>
                                    <?php echo ishop_render_footer_top_sold($per_page); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <?php if ($show_recent): ?>
                            <div class="swiper-slide" id="seen_footer_col">
                                <ul>
                                    <li class="seen-footer-result">
                                        <span>در حال بارگیری ...</span>
                                        <a href="<?= esc_url(get_permalink(wc_get_page_id('shop'))) ?>"><?= esc_html($s['view_more_text']) ?></a>
                                    </li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
