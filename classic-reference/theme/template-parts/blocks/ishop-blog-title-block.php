<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_blog_title_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_blog_title_block';
    }

    public function get_title() {
        return 'عنوان بلاگ';
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-blog-title';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'plugin-domain'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'page_title',
            [
                'label' => __('عنوان', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('مجله خبری', 'plugin-domain'),
            ]
        );

        $this->add_control(
            'display_form',
            [
                'label' => __('نمایش فرم جستجو', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('نمایش', 'plugin-domain'),
                'label_off' => __('عدم نمایش', 'plugin-domain'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
?>
        <div class="container">
            <div class="blog__head">
                <h1><?= esc_html($settings['page_title']) ?></h1>
                <?php if ($settings['display_form'] === 'yes') : ?>
                    <div class="blog__head-left">
                        <form method="get" id="searchform" action="<?= site_url() ?>">
                            <input type="text" name="s" placeholder="جستجو وبلاگ...">
                            <input type="hidden" name="post_type" value="post">
                            <button type="submit">
                                <i class="icon-search"></i>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
<?php
    }

    protected function _content_template() {
    }
}
