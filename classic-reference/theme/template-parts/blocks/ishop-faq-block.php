<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_faq_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_faq_block';
    }

    public function get_title() {
        return __('سوالات متداول', 'text-domain');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-faq';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('محتوا', 'text-domain'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('عنوان بخش', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('پرتکرار ترین پرسش ها', 'text-domain'),
            ]
        );

        $this->add_control(
            'placeholder',
            [
                'label' => __('متن نگهدارنده جستجو', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('جستجو پرسش ها...', 'text-domain'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'question',
            [
                'label' => __('سوال', 'text-domain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'answer',
            [
                'label' => __('جواب', 'text-domain'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => __('', 'text-domain'),
            ]
        );

        $this->add_control(
            'faqs',
            [
                'label' => __('سوالات', 'text-domain'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ question }}}',
                'default' => [],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = 'faq-widget-' . $this->get_id();
        $faqs_count = count($settings['faqs']);
?>
        <script>
            jQuery(document).ready(function($) {
                function initFAQWidget(widgetId) {
                    const widget = document.getElementById(widgetId);
                    if (!widget) return;

                    // Initialize first item as active
                    const $firstItem = $(widget).find('.faq__faq ul li').first();
                    if ($firstItem.length && !$firstItem.hasClass('active')) {
                        $firstItem.addClass('active');
                    }

                    // Handle FAQ item clicks
                    $(widget).find('.faq__faq ul li span').on('click', function(e) {
                        e.preventDefault();

                        const $li = $(this).closest('li');
                        const $slideItems = $li.find('.faq__faq-slide-items');

                        // If clicking on currently active item, close it
                        if ($li.hasClass('active')) {
                            $li.removeClass('active');
                        } else {
                            // Close all active items first
                            $(widget).find('.faq__faq ul li.active').removeClass('active');

                            // Open clicked item
                            $li.addClass('active');
                        }
                    });

                    // Handle search functionality
                    $(widget).find('.faq-search-form').on('submit', function(e) {
                        e.preventDefault();

                        const $form = $(this);
                        const keyword = $form.find('input[name="keyword"]').val().toLowerCase().trim();
                        const $faqItems = $(widget).find('.faq__faq ul li:not(.no-results-message)');
                        let found = false;

                        // Remove previous no-results message
                        $(widget).find('.no-results-message').remove();

                        // Close all active items
                        $(widget).find('.faq__faq ul li.active').removeClass('active');

                        // Search through FAQ items
                        $faqItems.each(function() {
                            const $item = $(this);
                            const question = $item.find('span').text().toLowerCase();
                            const answer = $item.find('.faq__faq-slide-items').text().toLowerCase();

                            if (question.includes(keyword) || answer.includes(keyword)) {
                                $item.show();
                                found = true;
                            } else {
                                $item.hide();
                            }
                        });

                        // Handle no results found
                        if (!found) {
                            const noResultsHTML = `
                            <li class="no-results-message">
                                <h4 class="text-center">نتیجه ای پیدا نشد!</h4>
                                <div class="text-center">
                                    <div class="d-inline-block">
                                        <a class="reset-search mt-3" href="#">مشاهده همه سوالات</a>
                                    </div>
                                </div>
                            </li>
                        `;

                            $(widget).find('.faq__faq ul').append(noResultsHTML);

                            // Handle reset search click
                            $(widget).find('.reset-search').on('click', function(e) {
                                e.preventDefault();
                                $(this).closest('.no-results-message').remove();
                                $form.find('input[name="keyword"]').val('');
                                $faqItems.show();

                                // Activate first item again
                                $firstItem.addClass('active');
                            });
                        } else {
                            // Activate first visible item
                            const $firstVisible = $faqItems.filter(':visible').first();
                            if ($firstVisible.length) {
                                $firstVisible.addClass('active');
                            }
                        }
                    });
                }

                initFAQWidget('<?php echo $widget_id; ?>');
            });
        </script>

        <style>
            .faq__faq ul li {
                border-bottom: 1px solid #eee;
                margin-bottom: 10px;
            }

            .faq__faq ul li span {
                cursor: pointer;
                display: block;
                padding: 5px 0;
                font-weight: 700;
                transition: color 0.3s ease;
            }

            .faq__faq ul li span:hover {
                color: #f04055;
            }

            .faq__faq-slide-items {
                max-height: 0;
                overflow: hidden;
                opacity: 0;
                padding: 0 15px;
                transition: max-height 0.4s ease, opacity 0.4s ease, padding 0.4s ease;
                background: rgba(0, 0, 0, 0.02);
                border-radius: 6px;
            }

            .faq__faq ul li.active .faq__faq-slide-items {
                max-height: 500px;
                opacity: 1;
                padding: 20px 15px;
            }

            .no-results-message {
                animation: fadeIn 0.4s ease-out;
                display: flex;
                flex-direction: column;
                gap: 20px;
                padding: 30px 0;
            }

            .no-results-message a.reset-search {
                background: #f04055;
                color: #fff;
                border-radius: 6px;
                padding: 8px 15px;
                text-decoration: none;
                transition: background 0.3s ease;
            }

            .no-results-message a.reset-search:hover {
                background: #d63447;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Optional: Add arrow indicator */
            /* .faq__faq ul li span::after {
                content: '+';
                float: right;
                font-size: 20px;
                font-weight: bold;
                transition: transform 0.3s ease;
            }

            .faq__faq ul li.active span::after {
                content: '−';
                transform: rotate(180deg);
            } */
        </style>

        <div id="<?php echo $widget_id; ?>" class="faq-widget">
            <section class="faq">
                <div class="container">
                    <div class="faq__title">
                        <div class="faq__title-right">
                            <div class="faq__title-right-text"><?php echo esc_html($settings['title']); ?></div>
                            <form class="faq-search-form" action="" method="get">
                                <button><i class="icon-search"></i></button>
                                <input type="text" name="keyword" placeholder="<?php echo esc_attr($settings['placeholder']); ?>">
                            </form>
                        </div>
                        <div class="faq__title-left">
                            <span><?php echo $faqs_count; ?></span>
                            <em><?php echo __('پرسش', 'text-domain'); ?></em>
                        </div>
                    </div>

                    <div class="faq__faq">
                        <ul>
                            <?php foreach ($settings['faqs'] as $index => $faq) : ?>
                                <li <?php if ($index === 0) echo 'class="active"'; ?>>
                                    <span><?php echo esc_html($faq['question']); ?></span>
                                    <div class="faq__faq-slide-items">
                                        <?php echo wp_kses_post($faq['answer']); ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
<?php
    }
}
?>