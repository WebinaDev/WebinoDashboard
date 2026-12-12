<?php
if (!defined('ABSPATH')) exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;

class ishop_blog_comments_single_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_comments_single_block';
    }

    public function get_title() {
        return __('دیدگاه‌ها', 'ishop');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-comments';
    }

    public function get_categories() {
        return ['ishopsingle'];
    }

    protected function _register_controls() {

        $this->start_controls_section('section_style', [
            'label' => __('استایل', 'ishop'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'cmt_title_typo',
            'selector' => '{{WRAPPER}} .comment-sec__sec-ttl',
        ]);

        $this->add_control('cmt_title_color', [
            'label' => __('رنگ عنوان بخش', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .comment-sec__sec-ttl' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cmt_name_color', [
            'label' => __('رنگ نام کاربر', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .comment__name' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cmt_text_color', [
            'label' => __('رنگ متن دیدگاه', 'ishop'),
            'type'  => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .comment__txt' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        get_template_part('template-parts/parts/comments');
    }
}
