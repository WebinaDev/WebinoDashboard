<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class ishop_story_slider_block extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ishop_story_slider_block';
    }

    public function get_title() {
        return __('اسلایدر استوری', 'plugin-name');
    }

    public function get_icon() {
        return 'ishop-wi ishop-wi-story';
    }

    public function get_categories() {
        return ['ishop'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __('محتوای استوری ها', 'plugin-name'),
            ]
        );

        $this->add_control(
            'story_category',
            [
                'label' => __('انتخاب استوری', 'plugin-name'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_specific_posts(),
                'multiple' => true,
                'label_block' => true,
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __('حلقه', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __('پخش خودکار', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => __('تاخیر پخش خودکار (میلی ثانیه)', 'text-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4000,
            ]
        );

        $this->add_control(
            'autoplay_disable_on_interaction',
            [
                'label' => __('توقف در تعامل', 'text-domain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('فعال', 'text-domain'),
                'label_off' => __('غیرفعال', 'text-domain'),
                'default' => 'no',
            ]
        );

        $this->add_control(
            'speed',
            [
                'label' => __('سرعت (میلی ثانیه)', 'text-domain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_ring_style',
            [
                'label' => __('رنگ حلقه استوری', 'plugin-name'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $ring_options = array();
        foreach (self::get_ring_presets() as $key => $preset) {
            $ring_options[$key] = $preset['label'];
        }

        $this->add_control(
            'ring_preset',
            [
                'label' => __('گروه رنگی', 'plugin-name'),
                'type' => Controls_Manager::SELECT,
                'options' => $ring_options,
                'default' => 'default',
            ]
        );

        $custom_defaults = array('#F09A09', '#E60567', '#EC0642');
        foreach ($custom_defaults as $index => $color) {
            $this->add_control(
                'ring_color_' . ($index + 1),
                [
                    'label' => sprintf(__('رنگ %d', 'plugin-name'), $index + 1),
                    'type' => Controls_Manager::COLOR,
                    'default' => $color,
                    'condition' => ['ring_preset' => 'custom'],
                ]
            );
        }

        $this->end_controls_section();
    }

    /**
     * Story ring color groups. "default" keeps the original ring artwork;
     * every other group supplies three gradient stops.
     */
    private static function get_ring_presets() {
        return array(
            'default' => array('label' => 'پیش‌فرض (اینستاگرامی)', 'colors' => array()),
            'ocean'   => array('label' => 'آبی اقیانوسی', 'colors' => array('#00C6FF', '#0072FF', '#6A5BFF')),
            'emerald' => array('label' => 'سبز', 'colors' => array('#A8E063', '#2ECC71', '#11998E')),
            'violet'  => array('label' => 'بنفش', 'colors' => array('#FA71CD', '#C471F5', '#8E2DE2')),
            'sunset'  => array('label' => 'غروب', 'colors' => array('#FFB347', '#FF5E62', '#FF2E63')),
            'gold'    => array('label' => 'طلایی', 'colors' => array('#F7D774', '#E3A81B', '#B8860B')),
            'dark'    => array('label' => 'تیره', 'colors' => array('#6B6B6B', '#2B2B2B', '#000000')),
            'custom'  => array('label' => 'سفارشی', 'colors' => array()),
        );
    }

    private function get_ring_colors($settings) {
        $presets = self::get_ring_presets();
        $preset = isset($settings['ring_preset']) ? $settings['ring_preset'] : 'default';

        if ($preset === 'custom') {
            $fallback = array('#F09A09', '#E60567', '#EC0642');
            $colors = array();
            for ($i = 1; $i <= 3; $i++) {
                $color = isset($settings['ring_color_' . $i]) ? trim($settings['ring_color_' . $i]) : '';
                $is_color = preg_match('/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([0-9.,%\s]+\))$/i', $color);
                $colors[] = $is_color ? $color : $fallback[$i - 1];
            }
            return $colors;
        }

        return isset($presets[$preset]) ? $presets[$preset]['colors'] : array();
    }

    /**
     * Ring artwork for the chosen group: a recolored copy of story-ring.svg
     * (assets/img/story-ring-{preset}.svg), or for "custom" the same SVG
     * recolored on the fly as a data URI.
     */
    private function get_ring_image($settings, $colors) {
        $preset = isset($settings['ring_preset']) ? $settings['ring_preset'] : 'default';

        if ($preset !== 'custom') {
            return theme_assets . '/img/story-ring-' . $preset . '.svg';
        }

        $svg = file_get_contents(get_template_directory() . '/assets/img/story-ring.svg');
        if ($svg === false) {
            return '';
        }

        list($c1, $c2, $c3) = $colors;
        $gradient = "conic-gradient(from 90deg,{$c1} 0deg,{$c1} 39.6deg,{$c2} 96.1018deg,{$c3} 167.4deg,{$c2} 253.857deg,{$c1} 322.843deg,{$c1} 360deg);";
        $svg = preg_replace('/conic-gradient\(from 90deg,[^;]*\);/', $gradient, $svg);
        $svg = preg_replace('/ data-figma-gradient-fill="[^"]*"/', '', $svg);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $selected_story_ids = !empty($settings['story_category']) ? array_map('absint', (array) $settings['story_category']) : array();

        $args = array(
            'post_type' => 'story',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'post__in' => $selected_story_ids,
        );
        $loop = ishop_cached_query($args);

        $uniqid_slider = uniqid('slider_');

        $ring_colors = $this->get_ring_colors($settings);
        $ring_class = '';
        $ring_style = '';
        if (!empty($ring_colors)) {
            $ring_class = ' story-ring--colored';
            foreach ($ring_colors as $index => $color) {
                $ring_style .= '--story-c' . ($index + 1) . ':' . $color . ';';
            }
            $ring_image = $this->get_ring_image($settings, $ring_colors);
            if ($ring_image !== '') {
                $ring_style .= "--story-ring:url('" . $ring_image . "');";
            }
            $ring_style = ' style="' . esc_attr($ring_style) . '"';
        }

        // Keep the profile carousel and viewer in sync by removing stories whose
        // configured media no longer exists (for example, a deleted attachment).
        if ($loop instanceof WP_Query && !empty($loop->posts)) {
            $loop->posts = array_values(array_filter($loop->posts, static function($story_post) {
                $story_id = (int) $story_post->ID;
                $media_type = get_post_meta($story_id, '_story_media_type', true) ?: 'image';

                if ($media_type === 'video') {
                    $video_id = absint(get_post_meta($story_id, '_story_video', true));
                    return $video_id && wp_get_attachment_url($video_id);
                }

                $images_data = get_post_meta($story_id, '_story_images_data', true);
                $image_ids = array();

                if (is_array($images_data)) {
                    foreach ($images_data as $image_data) {
                        if (!empty($image_data['id'])) {
                            $image_ids[] = absint($image_data['id']);
                        }
                    }
                }

                if (empty($image_ids)) {
                    $image_ids = array_map('absint', (array) get_post_meta($story_id, '_story_images', true));
                }

                foreach ($image_ids as $image_id) {
                    if ($image_id && wp_get_attachment_url($image_id)) {
                        return true;
                    }
                }

                return false;
            }));
            $loop->post_count = count($loop->posts);
            $loop->current_post = -1;
        }

        if (!$loop instanceof WP_Query || !$loop->post_count) {
            return;
        }

?>
        <div class="story-slider <?php echo $uniqid_slider . $ring_class ?>"<?php echo $ring_style ?>>
            <div class="container">
                <div class="row p40">
                    <div class="col-24">
                        <div class="story-section">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    <?php
                                    if ($loop->have_posts()) {
                                        while ($loop->have_posts()) {
                                            $loop->the_post();
                                            $story_badge = get_post_meta(get_the_ID(), '_story_badge', true);
                                    ?>
                                            <div class="swiper-slide">
                                                <div class="story-item" data-story-slide="<?php echo get_the_ID() ?>">
                                                    <div class="story-image-wrapper-wrapper">
                                                        <div class="story-image-wrapper">
                                                            <div class="story-image" style="background-image: url('<?php echo (has_post_thumbnail(get_the_ID())) ? get_the_post_thumbnail_url(null, 'medium') : theme_assets . '/img/empty-images/cat-no-cover.png'; ?>');">
                                                                <?php if (!empty($story_badge)) : ?>
                                                                    <span class="story-time"><?php echo $story_badge ?></span>
                                                                <?php endif; ?>
                                                                <div class="story-image-placeholder">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                                        <path d="M4.02734 11.9382V5.56315C4.02734 5.12398 4.04151 4.7344 4.09109 4.38732C4.29651 2.5244 5.17484 2.02148 7.56901 2.02148H10.4023C12.7965 2.02148 13.6748 2.5244 13.8803 4.38732C13.9298 4.7344 13.944 5.12398 13.944 5.56315V11.9382C13.944 12.3773 13.9298 12.7669 13.8803 13.114C13.6748 14.9769 12.7965 15.4798 10.4023 15.4798H7.56901C5.17484 15.4798 4.29651 14.9769 4.09109 13.114C4.04151 12.7669 4.02734 12.3773 4.02734 11.9382Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M0.898438 14.0625V3.4375" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M17.0703 13.709V3.08398" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="story-label"><?php the_title() ?></div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                        wp_reset_postdata();
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        if ($loop->have_posts()) {
            while ($loop->have_posts()) {
                $loop->the_post();
                $story_id = get_the_ID();

                // Get story media type
                $media_type = get_post_meta($story_id, '_story_media_type', true) ?: 'image';

                if ($media_type === 'image') {
                    // Get structured image data instead of just IDs
                    $images_data = get_post_meta($story_id, '_story_images_data', true) ?: array();

                    // Fallback to old format if needed
                    if (empty($images_data)) {
                        $images = get_post_meta($story_id, '_story_images', true) ?: array();
                        foreach ($images as $image_id) {
                            $images_data[] = array(
                                'id' => $image_id,
                                'enable_comments' => '0',
                                'related_product' => ''
                            );
                        }
                    }

                    $images_data = array_values(array_filter($images_data, static function($image_data) {
                        return !empty($image_data['id']) && wp_get_attachment_url(absint($image_data['id']));
                    }));

                    if (!empty($images_data)) {
                        // Preload product data
                        $product_data = array();
                        foreach ($images_data as $image_data) {
                            if (!empty($image_data['related_product'])) {
                                $product_id = $image_data['related_product'];
                                if (!isset($product_data[$product_id])) {
                                    $product = wc_get_product($product_id);
                                    if ($product) {
                                        $product_data[$product_id] = array(
                                            'title' => $product->get_name(),
                                            'permalink' => get_permalink($product_id),
                                            'image' => $product->get_image('thumbnail'),
                                        );
                                    }
                                }
                            }
                        }
        ?>
                        <div class="story-wrapper" data-story-widget="<?php echo esc_attr($uniqid_slider); ?>" data-slide-ref="<?php echo $story_id ?>" style="display: none;">
                            <div class="story-wrapper-close-story">بستن</div>
                            <div data-slide="<?php echo $story_id ?>" class="story-slide" data-products='<?php echo esc_attr(json_encode($product_data)); ?>'>
                                <span class="story-slide-bg-1"></span>
                                <span class="story-slide-bg-2"></span>
                                <span class="story-slide-bg-3"></span>
                                <div class="story-slide-items">
                                    <?php
                                    foreach ($images_data as $index => $image_data) {
                                        $image_id = $image_data['id'];
                                        $enable_comments = isset($image_data['enable_comments']) ? $image_data['enable_comments'] : '0';
                                        $related_product = isset($image_data['related_product']) ? $image_data['related_product'] : '';
                                        // Generate a unique ID for this slide that combines story ID and image index
                                        $slide_unique_id = "story_{$story_id}_image_{$index}";
                                    ?>
                                        <div class="story-slide-item" data-index="<?php echo $index; ?>" data-enable-comments="<?php echo $enable_comments; ?>" data-related-product="<?php echo $related_product; ?>" data-slide-unique-id="<?php echo $slide_unique_id; ?>">
                                            <img src="<?= theme_assets . '/img/story-loader-min.png' ?>" data-image-get="<?php echo wp_get_attachment_url($image_id) ?>" class="no-lazy" alt="" width="1920" height="1080">

                                            <?php
                                            // Get counts for this slide
                                            $comment_count = get_story_slide_comment_count($story_id, $slide_unique_id);
                                            $like_count = get_story_slide_like_count($story_id, $slide_unique_id);
                                            $user_has_liked = has_user_liked_slide($story_id, $slide_unique_id);
                                            ?>

                                            <div class="story-bottom-bar">
                                                <button class="like-button <?php echo $user_has_liked ? 'liked' : ''; ?>" data-story-id="<?php echo $story_id; ?>" data-slide-id="<?php echo $slide_unique_id; ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="<?php echo $user_has_liked ? 'red' : 'none'; ?>">
                                                        <path d="M10.268 16.4283C9.98463 16.5283 9.51797 16.5283 9.23463 16.4283C6.81797 15.6033 1.41797 12.1616 1.41797 6.32825C1.41797 3.75325 3.49297 1.66992 6.0513 1.66992C7.56797 1.66992 8.90963 2.40326 9.7513 3.53659C10.593 2.40326 11.943 1.66992 13.4513 1.66992C16.0096 1.66992 18.0846 3.75325 18.0846 6.32825C18.0846 12.1616 12.6846 15.6033 10.268 16.4283Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    <span class="like-count"><?php echo $like_count; ?></span>
                                                </button>
                                                <?php
                                                if ($enable_comments == '1') {
                                                ?>
                                                    <button class="comment-button" data-story-id="<?php echo $story_id; ?>" data-slide-id="<?php echo $slide_unique_id; ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                                            <path d="M7.08463 15.9186H6.66797C3.33464 15.9186 1.66797 15.0853 1.66797 10.9186V6.75195C1.66797 3.41862 3.33464 1.75195 6.66797 1.75195H13.3346C16.668 1.75195 18.3346 3.41862 18.3346 6.75195V10.9186C18.3346 14.252 16.668 15.9186 13.3346 15.9186H12.918C12.6596 15.9186 12.4096 16.0436 12.2513 16.252L11.0013 17.9186C10.4513 18.652 9.5513 18.652 9.0013 17.9186L7.7513 16.252C7.61797 16.0686 7.30963 15.9186 7.08463 15.9186Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                        <span class="comment-count"><?php echo $comment_count; ?></span>
                                                    </button>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <nav class="story-slide-nav">
                                    <button class="story-slide-next">بعدی</button>
                                    <button class="story-slide-prev">قبلی</button>
                                </nav>

                                <div class="story-slide-thumbs"></div>

                                <div class="story-slide-content">
                                    <!-- Related product and comments will be loaded here dynamically -->
                                </div>
                            </div>
                            <button type="button" class="story-profile-nav story-profile-nav--previous" aria-label="<?php echo esc_attr__('پروفایل استوری قبلی', 'plugin-name'); ?>">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <button type="button" class="story-profile-nav story-profile-nav--next" aria-label="<?php echo esc_attr__('پروفایل استوری بعدی', 'plugin-name'); ?>">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    <?php
                    }
                } else if ($media_type === 'video') {
                    $video_id = get_post_meta($story_id, '_story_video', true);
                    $video_data = get_post_meta($story_id, '_story_video_data', true) ?: array();

                    $enable_comments = isset($video_data['enable_comments']) ? $video_data['enable_comments'] : '0';
                    $related_product = isset($video_data['related_product']) ? $video_data['related_product'] : '';

                    // Generate a unique ID for this video story
                    $video_unique_id = "story_{$story_id}_video";
                    $video_element_id = "{$uniqid_slider}_{$video_unique_id}";

                    // Get related product data if exists
                    $product_html = '';
                    $wrapper_open  = '<div class="story-related-products">
                        <div class="story-related-products-list">
                            <div class="story-related-related-product">';
                    $wrapper_close = '        <div class="story-wrapper-close-related">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                                <g clip-path="url(#clip0_987_2706)">
                                                    <path d="M23.6797 8.375L8.47689 23.5778" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M8.47689 8.37533L23.6797 23.5781" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_987_2706">
                                                        <rect width="21.5" height="21.5" fill="white" transform="translate(31.2812 15.9766) rotate(135)" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                </div>
                            </div>
                        </div>
                    </div>';

                    $anchor = '';

                    if (! empty($related_product) && ($product = wc_get_product($related_product))) {
                        $anchor = sprintf(
                            '<a href="%s">
                                %s
                                <span class="story-related-product-title">%s</span>
                            </a>',
                            esc_url(get_permalink($related_product)),
                            $product->get_image('thumbnail'),
                            esc_html($product->get_name())
                        );
                    }

                    $product_html = $wrapper_open . $anchor . $wrapper_close;

                    if (!empty($video_id)) {
                        $video_url = wp_get_attachment_url($video_id);
                    ?>
                        <div class="story-wrapper" data-story-widget="<?php echo esc_attr($uniqid_slider); ?>" data-slide-ref="<?php echo $story_id ?>" style="display: none;">
                            <div class="story-wrapper-close-story">بستن</div>
                            <div data-slide="<?php echo $story_id ?>" class="story-slide video-story" data-slide-unique-id="<?php echo $video_unique_id; ?>">
                                <span class="story-slide-bg-1"></span>
                                <span class="story-slide-bg-2"></span>
                                <span class="story-slide-bg-3"></span>

                                <div class="story-video-container">
                                    <video
                                        id="<?php echo esc_attr($video_element_id); ?>"
                                        preload="none"
                                        data-video-src="<?php echo esc_url($video_url); ?>"
                                        data-video-type="<?php echo esc_attr(get_post_mime_type($video_id)); ?>"
                                    >
                                        مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                                    </video>

                                    <button class="video-play-pause-btn" aria-label="پخش/توقف" data-video-id="<?php echo esc_attr($video_element_id); ?>">
                                        <svg class="play-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                            <path fill="none" d="M0 0h24v24H0z" />
                                            <path d="M8 5v14l11-7z" fill="white" />
                                        </svg>
                                        <svg class="pause-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" style="display:none;">
                                            <path fill="none" d="M0 0h24v24H0z" />
                                            <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" fill="white" />
                                        </svg>
                                    </button>

                                    <!-- Custom video controls -->
                                    <div class="video-custom-controls" data-video-id="<?php echo esc_attr($video_element_id); ?>">
                                        <div class="video-track-container">
                                            <div class="video-time-display">
                                                <span class="video-duration">0:00</span><span class="video-current-time">0:00</span>
                                            </div>
                                            <div class="video-progress-bar">
                                                <div class="video-progress-fill"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    // Get counts for this video
                                    $comment_count = get_story_slide_comment_count($story_id, $video_unique_id);
                                    $like_count = get_story_slide_like_count($story_id, $video_unique_id);
                                    $user_has_liked = has_user_liked_slide($story_id, $video_unique_id);
                                    ?>

                                    <div class="story-bottom-bar">
                                        <button class="like-button <?php echo $user_has_liked ? 'liked' : ''; ?>" data-story-id="<?php echo $story_id; ?>" data-slide-id="<?php echo $video_unique_id; ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="<?php echo $user_has_liked ? 'red' : 'none'; ?>">
                                                <path d="M10.268 16.4283C9.98463 16.5283 9.51797 16.5283 9.23463 16.4283C6.81797 15.6033 1.41797 12.1616 1.41797 6.32825C1.41797 3.75325 3.49297 1.66992 6.0513 1.66992C7.56797 1.66992 8.90963 2.40326 9.7513 3.53659C10.593 2.40326 11.943 1.66992 13.4513 1.66992C16.0096 1.66992 18.0846 3.75325 18.0846 6.32825C18.0846 12.1616 12.6846 15.6033 10.268 16.4283Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <span class="like-count"><?php echo $like_count; ?></span>
                                        </button>
                                        <button class="comment-button" data-story-id="<?php echo $story_id; ?>" data-slide-id="<?php echo $video_unique_id; ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                                <path d="M7.08463 15.9186H6.66797C3.33464 15.9186 1.66797 15.0853 1.66797 10.9186V6.75195C1.66797 3.41862 3.33464 1.75195 6.66797 1.75195H13.3346C16.668 1.75195 18.3346 3.41862 18.3346 6.75195V10.9186C18.3346 14.252 16.668 15.9186 13.3346 15.9186H12.918C12.6596 15.9186 12.4096 16.0436 12.2513 16.252L11.0013 17.9186C10.4513 18.652 9.5513 18.652 9.0013 17.9186L7.7513 16.252C7.61797 16.0686 7.30963 15.9186 7.08463 15.9186Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <span class="comment-count"><?php echo $comment_count; ?></span>
                                        </button>
                                    </div>
                                </div>

                                <?php echo $product_html; ?>

                                <?php if ($enable_comments == '1') : ?>
                                    <div class="story-comments">
                                        <div class="story-comments-top-head">
                                            <span>کامنت ها</span>
                                            <button id="close-story-comments">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                                    <g clip-path="url(#clip0_987_2706)">
                                                        <path d="M23.6797 8.375L8.47689 23.5778" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M8.47689 8.37533L23.6797 23.5781" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_987_2706">
                                                            <rect width="21.5" height="21.5" fill="white" transform="translate(31.2812 15.9766) rotate(135)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="story-comments-list" data-slide-unique-id="<?php echo $video_unique_id; ?>">
                                            <!-- Comments will be loaded here via AJAX -->
                                            <div class="loading-comments">در حال بارگذاری نظرات...</div>
                                        </div>
                                        <?php if (is_user_logged_in()) : ?>
                                            <div class="comment-form-container">
                                                <div class="emoji-container">
                                                    <span class="emoji" data-emoji="🔥">🔥</span>
                                                    <span class="emoji" data-emoji="💯">💯</span>
                                                    <span class="emoji" data-emoji="❤️">❤️</span>
                                                    <span class="emoji" data-emoji="😀">😀</span>
                                                    <span class="emoji" data-emoji="😂">😂</span>
                                                    <span class="emoji" data-emoji="😍">😍</span>
                                                    <span class="emoji" data-emoji="🤩">🤩</span>
                                                    <span class="emoji" data-emoji="👍">👍</span>
                                                    <span class="emoji" data-emoji="👎">👎</span>
                                                    <span class="emoji" data-emoji="👏">👏</span>
                                                </div>
                                                <form class="story-comment-form" data-story-id="<?php echo $story_id; ?>" data-slide-unique-id="<?php echo $video_unique_id; ?>">
                                                    <input type="hidden" name="comment_name" value="<?php echo esc_attr(wp_get_current_user()->display_name); ?>">
                                                    <textarea oninput="this.style.height = '32px'; this.style.height = Math.max(this.scrollHeight, 32) + 'px';" name="comment_text" placeholder="نظر شما..." required></textarea>
                                                    <button type="submit" class="submit-comment">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                                            <path d="M12.9566 7.01151L8.90995 2.96484L4.86328 7.01151" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M8.91016 14.2981V3.07812" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="story-profile-nav story-profile-nav--previous" aria-label="<?php echo esc_attr__('پروفایل استوری قبلی', 'plugin-name'); ?>">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <button type="button" class="story-profile-nav story-profile-nav--next" aria-label="<?php echo esc_attr__('پروفایل استوری بعدی', 'plugin-name'); ?>">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                <?php
                    }
                }
                ?>
        <?php
            }
            wp_reset_postdata();
        }
        ?>

        <script>
            // Script section - replace the existing script in your story slider
            (function($) {
                const storyWidgetId = '<?php echo esc_js($uniqid_slider); ?>';
                const storyWidgetSelector = `[data-story-widget="${storyWidgetId}"]`;
                const storyEventNamespace = `.story_${storyWidgetId}`;

                // Initialize Swiper
                const swiper = new Swiper('.<?php echo $uniqid_slider ?> .swiper-container', {
                    slidesPerView: 'auto',
                    spaceBetween: 15,
                    loop: <?php echo $settings['loop'] === 'yes' ? 'true' : 'false'; ?>,
                    <?php
                    if ($settings['autoplay'] == 'yes') {
                    ?>
                        autoplay: {
                            delay: <?php echo $settings['autoplay_delay']; ?>,
                            disableOnInteraction: <?php echo $settings['autoplay_disable_on_interaction'] === 'yes' ? 'true' : 'false'; ?>,
                        },
                    <?php
                    }
                    ?>
                    speed: <?php echo $settings['speed']; ?>,
                    breakpoints: {
                        320: {
                            slidesPerView: 'auto',
                            spaceBetween: 10,
                        },
                        768: {
                            slidesPerView: 'auto',
                            spaceBetween: 10,
                        },
                        1024: {
                            slidesPerView: 'auto',
                            spaceBetween: 15,
                        }
                    }
                });

                // Object to store all active video controls
                const activeVideoControls = {};

                // Function to format time in minutes and seconds
                function formatTime(seconds) {
                    const minutes = Math.floor(seconds / 60);
                    seconds = Math.floor(seconds % 60);
                    return `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                }

                // Initialize video controls
                function initVideoControls(videoId, onEnded) {
                    if (!videoId) return;

                    const videoElement = document.getElementById(videoId);
                    if (!videoElement) return;

                    const storyWrapper = videoElement.closest('[data-story-widget]');
                    if (!storyWrapper) return;

                    const videoSourceUrl = videoElement.dataset.videoSrc;
                    if (!videoSourceUrl) return;

                    let sourceElement = videoElement.querySelector('source');
                    if (!sourceElement) {
                        sourceElement = document.createElement('source');
                        sourceElement.type = videoElement.dataset.videoType || '';
                        videoElement.appendChild(sourceElement);
                    }

                    sourceElement.src = videoSourceUrl;
                    videoElement.load();

                    const controlsContainer = storyWrapper.querySelector(`.video-custom-controls[data-video-id="${videoId}"]`);
                    if (!controlsContainer) return;

                    // First, remove any existing event listeners if the controls were previously initialized
                    if (activeVideoControls[videoId]) {
                        cleanupVideoControls(videoId, false); // false means don't pause the video
                    }

                    const playPauseBtn = storyWrapper.querySelector(`.video-play-pause-btn[data-video-id="${videoId}"]`);
                    const progressBar = controlsContainer.querySelector('.video-progress-fill');
                    const progressContainer = controlsContainer.querySelector('.video-progress-bar');
                    const currentTimeDisplay = controlsContainer.querySelector('.video-current-time');
                    const durationDisplay = controlsContainer.querySelector('.video-duration');
                    const playIcon = playPauseBtn.querySelector('.play-icon');
                    const pauseIcon = playPauseBtn.querySelector('.pause-icon');

                    // Create event handler functions that we can reference for removal later
                    const playPauseHandler = function() {
                        togglePlayPause(videoId);
                        showControls();
                    };

                    const loadedMetadataHandler = function() {
                        durationDisplay.textContent = formatTime(videoElement.duration);
                    };

                    const progressClickHandler = function(e) {
                        const rect = progressContainer.getBoundingClientRect();
                        const pos = (e.clientX - rect.left) / rect.width;
                        videoElement.currentTime = pos * videoElement.duration;
                        updateProgressBar(videoId);
                    };

                    const endedHandler = function() {
                        const controls = activeVideoControls[videoId];
                        if (!controls || controls.hasEnded) return;

                        controls.hasEnded = true;
                        controls.playIcon.style.display = 'block';
                        controls.pauseIcon.style.display = 'none';
                        stopProgressUpdate(videoId);

                        if (typeof onEnded === 'function') {
                            onEnded();
                        }
                    };

                    // Initialize control state with event handlers for later removal
                    const controls = {
                        videoElement,
                        playPauseBtn,
                        progressBar,
                        progressContainer,
                        currentTimeDisplay,
                        durationDisplay,
                        playIcon,
                        pauseIcon,
                        updateInterval: null,
                        controlsTimeout: null,
                        hasEnded: false,
                        // Store handlers for removal later
                        handlers: {
                            playPause: playPauseHandler,
                            loadedMetadata: loadedMetadataHandler,
                            progressClick: progressClickHandler,
                            ended: endedHandler
                        }
                    };

                    // Store in the active controls object
                    activeVideoControls[videoId] = controls;

                    function showControls() {
                        playPauseBtn.style.opacity = "1";
                        clearTimeout(controls.controlsTimeout);
                        controls.controlsTimeout = setTimeout(() => {
                            playPauseBtn.style.opacity = "0";
                        }, 3000);
                    }

                    showControls();

                    // Set up event listeners with our stored handlers
                    playPauseBtn.addEventListener('click', playPauseHandler);
                    videoElement.addEventListener('loadedmetadata', loadedMetadataHandler);
                    videoElement.addEventListener('ended', endedHandler);
                    progressContainer.addEventListener('click', progressClickHandler);

                    // Start playing video when opened
                    videoElement.play().then(() => {
                        // Play started successfully
                        playIcon.style.display = 'none';
                        pauseIcon.style.display = 'block';
                        startProgressUpdate(videoId);
                    }).catch(error => {
                        playIcon.style.display = 'block';
                        pauseIcon.style.display = 'none';
                    });

                    // Update the initial display
                    updateProgressBar(videoId);
                }

                // Toggle play/pause
                function togglePlayPause(videoId) {
                    const controls = activeVideoControls[videoId];
                    if (!controls) return;

                    if (controls.videoElement.paused) {
                        controls.videoElement.play().then(() => {
                            controls.playIcon.style.display = 'none';
                            controls.pauseIcon.style.display = 'block';
                            startProgressUpdate(videoId);
                        }).catch(error => {
                            console.error("Failed to play video:", error);
                        });
                    } else {
                        controls.videoElement.pause();
                        controls.playIcon.style.display = 'block';
                        controls.pauseIcon.style.display = 'none';
                        stopProgressUpdate(videoId);
                    }
                }

                // Start progress bar update
                function startProgressUpdate(videoId) {
                    const controls = activeVideoControls[videoId];
                    if (!controls) return;

                    // Clear any existing interval
                    if (controls.updateInterval) {
                        clearInterval(controls.updateInterval);
                    }

                    // Set a new update interval
                    controls.updateInterval = setInterval(() => {
                        updateProgressBar(videoId);
                    }, 100);
                }

                // Stop progress bar update
                function stopProgressUpdate(videoId) {
                    const controls = activeVideoControls[videoId];
                    if (!controls || !controls.updateInterval) return;

                    clearInterval(controls.updateInterval);
                    controls.updateInterval = null;
                }

                // Update progress bar
                function updateProgressBar(videoId) {
                    const controls = activeVideoControls[videoId];
                    if (!controls || !controls.videoElement) return;

                    const video = controls.videoElement;
                    const currentTime = video.currentTime;
                    const duration = video.duration || 0;

                    // Update time display
                    controls.currentTimeDisplay.textContent = formatTime(currentTime);

                    // Update progress bar
                    if (duration > 0) {
                        const progressPercent = (currentTime / duration) * 100;
                        controls.progressBar.style.width = `${progressPercent}%`;
                    }

                }

                // Clean up video controls when story is closed
                function cleanupVideoControls(videoId, pauseVideo = true) {
                    const controls = activeVideoControls[videoId];
                    if (!controls) return;

                    if (controls.updateInterval) {
                        clearInterval(controls.updateInterval);
                    }

                    if (controls.controlsTimeout) {
                        clearTimeout(controls.controlsTimeout);
                    }

                    // Remove all event listeners
                    if (controls.handlers) {
                        controls.playPauseBtn.removeEventListener('click', controls.handlers.playPause);
                        controls.videoElement.removeEventListener('loadedmetadata', controls.handlers.loadedMetadata);
                        controls.videoElement.removeEventListener('ended', controls.handlers.ended);
                        controls.progressContainer.removeEventListener('click', controls.handlers.progressClick);
                    }

                    if (pauseVideo && controls.videoElement) {
                        controls.videoElement.pause();
                        controls.videoElement.currentTime = 0;
                    }

                    delete activeVideoControls[videoId];
                }

                // Load comments via AJAX
                function loadComments(storyId, slideId, container) {
                    container.html('<div class="loading-comments">در حال بارگذاری نظرات...</div>');

                    $.ajax({
                        url: story_comments_obj.ajax_url,
                        type: 'GET',
                        data: {
                            action: 'get_story_comments',
                            story_id: storyId,
                            slide_id: slideId
                        },
                        success: function(response) {
                            if (response.success) {
                                container.html(response.data.html);
                            } else {
                                container.html('<div class="error-message">خطا در بارگذاری نظرات.</div>');
                            }
                        },
                        error: function() {
                            container.html('<div class="error-message">خطا در ارتباط با سرور.</div>');
                        }
                    });
                }

                class SlideStories {
                    /** @param {HTMLElement} slide */
                    constructor(slide, options = {}) {
                        this.slide = slide;

                        // Only initialize for image stories
                        if (!this.slide || this.slide.classList.contains('video-story')) {
                            return;
                        }

                        this.onNextProfile = options.onNextProfile;
                        this.onPreviousProfile = options.onPreviousProfile;
                        this.startAtEnd = options.startAtEnd === true;
                        this.active = 0;
                        this.storyContent = this.slide.querySelector('.story-slide-content');
                        this.productsData = JSON.parse(this.slide.getAttribute('data-products') || '{}');
                        this.init();
                    }

                    /** @param {Number} index */
                    activeSlide(index) {
                        this.active = index;

                        // Hide all items
                        this.items.forEach((item) => {
                            item.classList.remove('active');
                            item.querySelector('img').classList.remove('active');
                        });

                        // Show active item
                        this.items[index].classList.add('active');
                        const imageElement = this.items[index].querySelector('img');
                        imageElement.classList.add('active');

                        if (!imageElement.getAttribute('src').includes('story-loader-min.png')) {
                            // Image is already loaded
                        } else {
                            // Load the image
                            const attributeValue = imageElement.getAttribute('data-image-get');
                            const preloadImage = new Image();
                            preloadImage.src = attributeValue;

                            preloadImage.onload = () => {
                                imageElement.src = attributeValue;
                            };
                        }

                        // Update thumbnails
                        this.thumbItems.forEach((item, i) => {
                            item.classList.remove('active');
                            if (i <= index) {
                                item.classList.add('active');
                            }
                        });

                        // Load related content for this slide
                        this.loadSlideContent(index);
                    }

                    loadSlideContent(index) {
                        const slideItem = this.items[index];
                        const enableComments = slideItem.getAttribute('data-enable-comments');
                        const relatedProduct = slideItem.getAttribute('data-related-product');
                        const slideUniqueId = slideItem.getAttribute('data-slide-unique-id');

                        // Clear previous content
                        this.storyContent.innerHTML = '';

                        // Always create the wrapper
                        let anchorHtml = '';

                        if (relatedProduct && relatedProduct !== '' && this.productsData[relatedProduct]) {
                            const productData = this.productsData[relatedProduct];
                            anchorHtml = `
        <a href="${productData.permalink}">
            ${productData.image}
            <span class="story-related-product-title">${productData.title}</span>
        </a>`;
                        }

                        const productHtml = `
    <div class="story-related-products">
        <div class="story-related-products-list">
            <div class="story-related-related-product">
                ${anchorHtml}
                <div class="story-wrapper-close-related">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <g clip-path="url(#clip0_987_2706)">
                            <path d="M23.6797 8.375L8.47689 23.5778" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8.47689 8.37533L23.6797 23.5781" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_987_2706">
                                <rect width="21.5" height="21.5" fill="white" transform="translate(31.2812 15.9766) rotate(135)" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>
    </div>
`;

                        this.storyContent.insertAdjacentHTML('beforeend', productHtml);


                        // Add comments if enabled
                        if (enableComments === '1') {
                            let commentsHtml = '<div class="story-comments">';

                            commentsHtml += `
<div class="story-comments-top-head">
                                            <span>کامنت ها</span>
                                            <button id="close-story-comments">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                                    <g clip-path="url(#clip0_987_2706)">
                                                        <path d="M23.6797 8.375L8.47689 23.5778" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M8.47689 8.37533L23.6797 23.5781" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_987_2706">
                                                            <rect width="21.5" height="21.5" fill="white" transform="translate(31.2812 15.9766) rotate(135)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </button>
                                        </div>
                    <div class="story-comments-list" data-slide-unique-id="${slideUniqueId}">
                        <div class="loading-comments">در حال بارگذاری نظرات...</div>
                    </div>
                `;

                            <?php if (is_user_logged_in()) : ?>
                                commentsHtml += `
                    <div class="comment-form-container">
                    <div class="emoji-container">
                                                    <span class="emoji" data-emoji="🔥">🔥</span>
                                                    <span class="emoji" data-emoji="💯">💯</span>
                                                    <span class="emoji" data-emoji="❤️">❤️</span>
                                                    <span class="emoji" data-emoji="😀">😀</span>
                                                    <span class="emoji" data-emoji="😂">😂</span>
                                                    <span class="emoji" data-emoji="😍">😍</span>
                                                    <span class="emoji" data-emoji="🤩">🤩</span>
                                                    <span class="emoji" data-emoji="👍">👍</span>
                                                    <span class="emoji" data-emoji="👎">👎</span>
                                                    <span class="emoji" data-emoji="👏">👏</span>
                                                </div>
                        <form class="story-comment-form" data-story-id="${this.slide.getAttribute('data-slide')}" data-slide-unique-id="${slideUniqueId}">
                            <input type="hidden" name="comment_name" value="<?php echo esc_attr(wp_get_current_user()->display_name); ?>">
                            <textarea name="comment_text" placeholder="نظر شما..." required></textarea>
                            <button type="submit" class="submit-comment">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                                            <path d="M12.9566 7.01151L8.90995 2.96484L4.86328 7.01151" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M8.91016 14.2981V3.07812" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                            </button>
                        </form>
                    </div></div>
                `;
                            <?php endif; ?>

                            this.storyContent.insertAdjacentHTML('beforeend', commentsHtml);

                            // Load comments for this slide
                            loadComments(
                                this.slide.getAttribute('data-slide'),
                                slideUniqueId,
                                $(this.storyContent).find(`.story-comments-list[data-slide-unique-id="${slideUniqueId}"]`)
                            );

                        }

                        // Close related product box when clicking the close button
                        // $('.story-wrapper-close-related').off('click').on('click', function(event) {
                        //     $(this).closest('.story-related-related-product').fadeOut();
                        // });


                        refreshCounts(this.slide.getAttribute('data-slide'), slideUniqueId, this.slide);
                    }

                    next() {
                        if (this.active < this.items.length - 1) {
                            this.activeSlide(this.active + 1);
                        } else if (typeof this.onNextProfile === 'function') {
                            this.onNextProfile();
                        }
                    }

                    prev() {
                        if (this.active > 0) {
                            this.activeSlide(this.active - 1);
                        } else if (typeof this.onPreviousProfile === 'function') {
                            this.onPreviousProfile();
                        }
                    }

                    addNavigation() {
                        const nextBtn = this.slide.querySelector('.story-slide-next');
                        const prevBtn = this.slide.querySelector('.story-slide-prev');

                        // Remove any existing event listeners first
                        if (this.eventHandlers) {
                            nextBtn.removeEventListener('click', this.eventHandlers.nextClick);
                            prevBtn.removeEventListener('click', this.eventHandlers.prevClick);
                        }

                        this.eventHandlers = {
                            nextClick: this.next.bind(this),
                            prevClick: this.prev.bind(this)
                        };

                        nextBtn.addEventListener('click', this.eventHandlers.nextClick);
                        prevBtn.addEventListener('click', this.eventHandlers.prevClick);
                    }

                    addThumbItems() {
                        this.thumb.innerHTML = "";
                        this.items.forEach(() => {
                            this.thumb.innerHTML += `<span class="story-slide-thumb-item"></span>`;
                        });
                        this.thumbItems = Array.from(this.thumb.children);
                    }

                    destroy() {
                        // Only perform cleanup for image stories
                        if (!this.slide || this.slide.classList.contains('video-story')) {
                            return;
                        }

                        const nextBtn = this.slide.querySelector('.story-slide-next');
                        const prevBtn = this.slide.querySelector('.story-slide-prev');

                        if (this.eventHandlers) {
                            nextBtn.removeEventListener('click', this.eventHandlers.nextClick);
                            prevBtn.removeEventListener('click', this.eventHandlers.prevClick);
                        }

                        // Nullify properties to release memory
                        this.slide = null;
                        this.items = null;
                        this.thumb = null;
                        this.thumbItems = null;
                        this.eventHandlers = null;
                        this.storyContent = null;
                        this.productsData = null;
                        this.onNextProfile = null;
                        this.onPreviousProfile = null;
                    }

                    init() {
                        this.items = this.slide.querySelectorAll('.story-slide-items > .story-slide-item');
                        this.thumb = this.slide.querySelector('.story-slide-thumbs');
                        this.addThumbItems();
                        this.activeSlide(this.startAtEnd ? this.items.length - 1 : 0);
                        this.addNavigation();
                    }
                }

                function makeNotif(type, text) {
                    var notifBar = $('.notifBar');
                    var seperator = '<span class="notifBar__seperator"></span>';
                    var icon = '';
                    switch (type) {
                        case 'success':
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.4179L14.1054 20.1912L21.6654 12.6445" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                            break;
                        case 'success-message':
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M10.332 16.6561L14.1054 20.4295L21.6654 12.8828" stroke="#3EB580" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                            break;
                        case 'error':
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 46 46" fill="none"><path d="M19.2266 26.7891L26.769 19.2466" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M26.769 26.7886L19.2266 19.2461" stroke="#F04055" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                            break;
                        case 'warning':
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none"><path d="M16 10.8027V17.4694" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.9922 22.4707H16.0042" stroke="#DB921A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
                            break;
                        case 'info':
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                            break;
                        default:
                            icon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="url(#paint0_linear_924_11596)"/><path d="M23.0376 11.0742C23.559 6.63639 20.3441 2.63184 15.8985 2.1815L10.9026 1.67539C6.67817 1.24745 2.85531 4.19435 2.19395 8.38858L1.40943 13.3638C0.691602 17.9161 3.95853 22.132 8.54591 22.5732L13.7426 23.073C18.0753 23.4897 21.946 20.366 22.4539 16.0431L23.0376 11.0742Z" fill="black" fill-opacity="0.14"/><path d="M19.8152 10.543C20.2446 6.39146 17.2022 2.68801 13.0463 2.30333L10.4641 2.06432C6.47094 1.69471 2.89352 4.53173 2.34369 8.50409L1.64366 13.5615C1.05895 17.7859 4.10965 21.647 8.35468 22.0554L11.1111 22.3205C15.2133 22.7151 18.8654 19.7259 19.2894 15.6266L19.8152 10.543Z" fill="url(#paint1_linear_924_11596)" stroke="url(#paint2_linear_924_11596)"/><path d="M6.238 12.6596C6.24193 12.6325 6.24193 12.6325 6.238 12.6596C6.3169 12.6332 6.39187 12.6339 6.46685 12.6346L6.46292 12.6618C6.79708 12.7736 6.98665 13.0201 6.95272 13.4276C6.81057 15.2751 8.28857 16.6483 10.014 16.311C11.4068 16.0249 12.4886 14.9475 12.8545 13.4556C12.9556 13.1031 13.1948 12.8334 13.5525 12.7824C13.8603 12.7309 14.1327 12.9237 14.2355 13.251C14.2526 13.3055 14.2198 13.3596 14.2908 13.3874C14.283 13.4417 14.2712 13.5232 14.2633 13.5775C14.2555 13.6318 14.2476 13.6861 14.2398 13.7404C14.2398 13.7404 14.2398 13.7404 14.2148 13.7402C14.1623 13.93 14.1387 14.0929 14.0862 14.2827C13.7567 15.1769 13.2429 15.9605 12.5238 16.6063C11.6891 17.3598 10.7766 17.7863 9.76122 17.8855C9.76122 17.8855 9.76122 17.8855 9.75729 17.9127C9.70731 17.9122 9.65733 17.9118 9.60735 17.9113C9.55737 17.9108 9.53238 17.9106 9.48239 17.9101C9.35744 17.909 9.23248 17.9078 9.10753 17.9066C9.03255 17.9059 8.95758 17.9052 8.88261 17.9045C8.71552 17.8486 8.51167 17.8739 8.3196 17.8177C7.86048 17.7047 7.43814 17.5104 7.07756 17.2351C6.35248 16.7118 5.87981 16.0005 5.6385 15.0738C5.52248 14.6649 5.46037 14.2293 5.50216 13.7675C5.50608 13.7403 5.51001 13.7132 5.51001 13.7132C5.51787 13.6589 5.52965 13.5774 5.53751 13.5231C5.54536 13.4688 5.55715 13.3874 5.565 13.3331C5.67783 12.8991 5.90919 12.6838 6.238 12.6596Z" fill="white"/><path d="M8.99787 9.15096C9.16427 8.17373 8.53631 7.32503 7.6195 7.26208C6.6527 7.19867 5.73122 8.03289 5.55696 9.06442C5.4077 10.0962 5.99353 10.8901 6.91035 10.9531C7.90213 11.0167 8.81969 10.2096 8.99787 9.15096Z" fill="white"/><path d="M13.8579 11.018C14.7943 10.9452 15.6198 10.0829 15.7112 9.10495C15.8065 8.09987 15.0036 7.24953 14.0882 7.34973C13.1479 7.44969 12.3474 8.31223 12.256 9.29016C12.1567 10.3224 12.8714 11.0903 13.8579 11.018Z" fill="white"/><defs><linearGradient id="paint0_linear_924_11596" x1="21.9964" y1="2.28966" x2="8.49723" y2="25.5526" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#E21931"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint1_linear_924_11596" x1="19.1204" y1="1.77665" x2="4.44966" y2="23.6292" gradientUnits="userSpaceOnUse"><stop stop-color="#F4243C"/><stop offset="0.831735" stop-color="#EF2139"/><stop offset="1" stop-color="#D11127"/></linearGradient><linearGradient id="paint2_linear_924_11596" x1="19.2202" y1="-1.69344" x2="11.4532" y2="7.93377" gradientUnits="userSpaceOnUse"><stop stop-color="white" stop-opacity="0.4"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs></svg>`;
                            break;
                    }
                    notifBar.html(icon + seperator + text);
                    notifBar.addClass(type);
                    notifBar.addClass('active');
                    setTimeout(function() {
                        notifBar.removeClass('active');
                        notifBar.removeClass(type);
                    }, 6000);
                }
                $('.notifBar').click(function() {
                    $(this).removeClass('active');
                    setTimeout(function() {
                        $(this).removeClass('error');
                        $(this).removeClass('success');
                        $(this).removeClass('success-message');
                        $(this).removeClass('warning');
                        $(this).removeClass('info');
                    }, 600);
                });

                // Handle comment submission with AJAX
                $(document)
                    .off(`submit${storyEventNamespace}`, `${storyWidgetSelector} .story-comment-form`)
                    .on(`submit${storyEventNamespace}`, `${storyWidgetSelector} .story-comment-form`, function(e) {
                    e.preventDefault();
                    const form = $(this);
                    const storyId = form.data('story-id');
                    const slideUniqueId = form.data('slide-unique-id');
                    const text = form.find('textarea[name="comment_text"]').val();

                    if (!text.trim()) {
                        return;
                    }

                    // Show loading state
                    const submitBtn = form.find('button');
                    const originalText = submitBtn.text();
                    submitBtn.prop('disabled', true).css('opacity', 0.5);

                    // Send to server
                    $.ajax({
                        url: story_comments_obj.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'save_story_comment',
                            nonce: story_comments_obj.nonce,
                            story_id: storyId,
                            slide_id: slideUniqueId,
                            comment_text: text
                        },
                        success: function(response) {
                            form.find('textarea').val('');
                            submitBtn.prop('disabled', false).css('opacity', 1);

                            if (response.success) {
                                const commentsContainer = form.closest(storyWidgetSelector).find(`.story-comments-list[data-slide-unique-id="${slideUniqueId}"]`);

                                // If there's a "no comments" message, remove it
                                commentsContainer.find('.no-comments').remove();

                                // Add new comment at the top
                                commentsContainer.append(response.data.html);

                                commentsContainer.scrollTop(commentsContainer[0].scrollHeight);
                            } else {
                                makeNotif('error', response.data.message || 'خطا در ثبت نظر');
                            }
                        },
                        error: function() {
                            submitBtn.prop('disabled', false).css('opacity', 1);
                            makeNotif('error', 'خطا در ارتباط با سرور. لطفا مجددا تلاش کنید.');
                        }
                    });
                });

                class StoryProfileViewer {
                    constructor(widgetId) {
                        this.widgetId = widgetId;
                        this.wrappers = Array.from(document.querySelectorAll(`.story-wrapper[data-story-widget="${widgetId}"]`));
                        this.activeIndex = -1;
                        this.activeSlides = null;
                        this.transitioning = false;
                        this.transitionTimer = null;
                        this.transitionFrame = null;
                        this.bindWrapperEvents();
                    }

                    bindWrapperEvents() {
                        this.wrappers.forEach((wrapper) => {
                            wrapper.addEventListener('click', (event) => {
                                const target = event.target;
                                const previousButton = target.closest('.story-profile-nav--previous');
                                const nextButton = target.closest('.story-profile-nav--next');

                                if (previousButton) {
                                    event.preventDefault();
                                    event.stopPropagation();
                                    this.previousProfile();
                                    return;
                                }

                                if (nextButton) {
                                    event.preventDefault();
                                    event.stopPropagation();
                                    this.nextProfile();
                                    return;
                                }

                                const commentsClose = target.closest('.story-comments-top-head button');
                                if (commentsClose) {
                                    event.preventDefault();
                                    commentsClose.closest('.story-comments').style.display = 'none';
                                    return;
                                }

                                if (target.closest('.story-wrapper-close-story, .story-wrapper-close-related')) {
                                    event.preventDefault();
                                    this.close();
                                    return;
                                }

                                if (!target.closest('.story-slide')) {
                                    this.close();
                                }
                            });
                        });
                    }

                    openByStoryId(storyId) {
                        const index = this.wrappers.findIndex((wrapper) => wrapper.dataset.slideRef === String(storyId));
                        if (index !== -1) {
                            this.open(index);
                        }
                    }

                    open(index, direction = 'next') {
                        if (this.transitioning || !this.wrappers[index]) return;

                        this.transitioning = true;
                        const oldWrapper = this.wrappers[this.activeIndex];
                        this.cleanupActive();

                        this.activeIndex = index;
                        const wrapper = this.wrappers[index];
                        const slideElement = wrapper.querySelector('.story-slide');

                        wrapper.querySelectorAll('.story-comments').forEach((comments) => {
                            comments.style.display = 'none';
                        });

                        this.updateNavigation();

                        if (slideElement.classList.contains('video-story')) {
                            const video = wrapper.querySelector('video');
                            if (video && video.id) {
                                initVideoControls(video.id, () => this.nextProfile());
                            }

                            const slideUniqueId = slideElement.getAttribute('data-slide-unique-id');
                            const commentsList = slideElement.querySelector('.story-comments-list');
                            if (slideUniqueId && commentsList) {
                                loadComments(slideElement.getAttribute('data-slide'), slideUniqueId, $(commentsList));
                            }
                            if (slideUniqueId) {
                                refreshCounts(slideElement.getAttribute('data-slide'), slideUniqueId, slideElement);
                            }
                        } else {
                            slideElement.querySelectorAll('.story-slide-item, .story-slide-item img, .story-slide-thumb-item').forEach((item) => {
                                item.classList.remove('active');
                            });

                            this.activeSlides = new SlideStories(slideElement, {
                                startAtEnd: direction === 'previous',
                                onNextProfile: () => this.nextProfile(),
                                onPreviousProfile: () => this.previousProfile()
                            });
                        }

                        const $wrapper = $(wrapper);
                        const $newContent = $wrapper.children('.story-slide, .story-profile-nav');
                        const $newSlide = $wrapper.children('.story-slide');

                        if (oldWrapper === wrapper) {
                            $wrapper.stop(true, true).css({
                                display: 'flex',
                                opacity: 1,
                                zIndex: ''
                            });
                            this.transitioning = false;
                            return;
                        }

                        if (!oldWrapper) {
                            $wrapper.stop(true, true).removeClass('story-wrapper--content-transition').css({
                                display: 'flex',
                                opacity: 1,
                                zIndex: ''
                            });
                            $newContent.css({
                                opacity: '',
                                transform: '',
                                transition: ''
                            });
                            this.transitioning = false;
                            return;
                        }

                        const $oldWrapper = $(oldWrapper);
                        const $oldContent = $oldWrapper.children('.story-slide, .story-profile-nav');
                        const $oldSlide = $oldWrapper.children('.story-slide');
                        const enterOffset = direction === 'previous' ? '8px' : '-8px';
                        const exitOffset = direction === 'previous' ? '-8px' : '8px';

                        $oldWrapper.stop(true, true).css({
                            display: 'flex',
                            opacity: 1,
                            zIndex: 99999
                        });

                        $wrapper.stop(true, true).addClass('story-wrapper--content-transition').css({
                            display: 'flex',
                            opacity: 1,
                            zIndex: 100000
                        });

                        $newContent.css({
                            opacity: 0,
                            transition: 'opacity 160ms ease'
                        });
                        $newSlide.css({
                            transform: `translateX(${enterOffset})`,
                            transition: 'opacity 160ms ease, transform 160ms ease'
                        });
                        $oldContent.css({
                            opacity: 1,
                            transition: 'opacity 160ms ease'
                        });
                        $oldSlide.css({
                            transform: 'translateX(0)',
                            transition: 'opacity 160ms ease, transform 160ms ease'
                        });

                        // Force the starting state to paint before moving only the
                        // compact story content. The full-screen blur never animates.
                        wrapper.offsetWidth;

                        this.transitionFrame = window.requestAnimationFrame(() => {
                            $newContent.css({
                                opacity: 1
                            });
                            $newSlide.css('transform', 'translateX(0)');
                            $oldContent.css({
                                opacity: 0
                            });
                            $oldSlide.css('transform', `translateX(${exitOffset})`);
                            this.transitionFrame = null;
                        });

                        this.transitionTimer = window.setTimeout(() => {
                            $wrapper.removeClass('story-wrapper--content-transition');
                            $oldWrapper.hide().css({
                                opacity: '',
                                zIndex: ''
                            });
                            $oldContent.css({
                                opacity: '',
                                transform: '',
                                transition: ''
                            });

                            $wrapper.css({
                                opacity: '',
                                zIndex: ''
                            });
                            $newContent.css({
                                opacity: '',
                                transform: '',
                                transition: ''
                            });
                            this.transitionFrame = null;
                            this.transitionTimer = null;
                            this.transitioning = false;
                        }, 180);
                    }

                    cleanupActive() {
                        if (this.activeSlides) {
                            this.activeSlides.destroy();
                            this.activeSlides = null;
                        }

                        const wrapper = this.wrappers[this.activeIndex];
                        if (!wrapper) return;

                        const video = wrapper.querySelector('video');
                        if (video && video.id) {
                            cleanupVideoControls(video.id);
                        }

                        wrapper.querySelectorAll('.story-comments').forEach((comments) => {
                            comments.style.display = 'none';
                        });
                    }

                    nextProfile() {
                        if (this.transitioning) return;

                        if (this.activeIndex >= this.wrappers.length - 1) {
                            this.close();
                            return;
                        }

                        this.open(this.activeIndex + 1, 'next');
                    }

                    previousProfile() {
                        if (this.transitioning || this.activeIndex <= 0) return;
                        this.open(this.activeIndex - 1, 'previous');
                    }

                    updateNavigation() {
                        const activeWrapper = this.wrappers[this.activeIndex];
                        if (!activeWrapper) return;

                        const previousButton = activeWrapper.querySelector('.story-profile-nav--previous');
                        if (previousButton) {
                            const unavailable = this.activeIndex === 0;
                            previousButton.classList.toggle('is-disabled', unavailable);
                            previousButton.disabled = unavailable;
                            previousButton.setAttribute('aria-hidden', unavailable ? 'true' : 'false');
                        }
                    }

                    close() {
                        if (this.transitionTimer) {
                            window.clearTimeout(this.transitionTimer);
                            this.transitionTimer = null;
                        }

                        if (this.transitionFrame) {
                            window.cancelAnimationFrame(this.transitionFrame);
                            this.transitionFrame = null;
                        }

                        this.cleanupActive();
                        this.wrappers.forEach((wrapper) => {
                            $(wrapper)
                                .stop(true, true)
                                .removeClass('story-wrapper--content-transition')
                                .find('.story-slide, .story-profile-nav')
                                .css({
                                    opacity: '',
                                    transform: '',
                                    transition: ''
                                });
                            $(wrapper).css('z-index', '').fadeOut(140);
                        });
                        this.activeIndex = -1;
                        this.transitioning = false;
                    }
                }

                const profileViewer = new StoryProfileViewer(storyWidgetId);

                $('.<?php echo esc_js($uniqid_slider); ?> .story-item').on('click', function() {
                    profileViewer.openByStoryId($(this).attr('data-story-slide'));
                    });

                $(document)
                    .off(`click${storyEventNamespace}Emoji`, `${storyWidgetSelector} .emoji-container [data-emoji]`)
                    .on(`click${storyEventNamespace}Emoji`, `${storyWidgetSelector} .emoji-container [data-emoji]`, function() {
                        const textarea = $(this).closest('.comment-form-container').find('textarea');
                        textarea.val(textarea.val() + $(this).attr('data-emoji')).focus();
                    });
                $(document)
                    .off(`click${storyEventNamespace}Like`, `${storyWidgetSelector} .like-button`)
                    .on(`click${storyEventNamespace}Like`, `${storyWidgetSelector} .like-button`, function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const btn = $(this);
                    const storyId = btn.data('story-id');
                    const slideId = btn.data('slide-id');

                    if (!story_comments_obj.is_logged_in) {
                        makeNotif('error', 'برای لایک کردن ابتدا وارد سایت شوید.');
                        return;
                    }

                    // Prevent double-clicks
                    if (btn.hasClass('processing')) {
                        return;
                    }

                    btn.addClass('processing');

                    // Toggle like via AJAX
                    $.ajax({
                        url: story_comments_obj.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'toggle_story_like',
                            nonce: story_comments_obj.nonce,
                            story_id: storyId,
                            slide_id: slideId
                        },
                        success: function(response) {
                            btn.removeClass('processing');

                            if (response.success) {
                                const svgElement = btn.find('svg');
                                const countElement = btn.find('.like-count');

                                // Update count
                                countElement.text(response.data.count);

                                // Update visual state
                                if (response.data.liked) {
                                    btn.addClass('liked');
                                    svgElement.attr('fill', 'red');
                                } else {
                                    btn.removeClass('liked');
                                    svgElement.attr('fill', 'none');
                                }

                                // Update any other instances of this same slide
                                updateOtherLikeButtons(slideId, response.data.count, response.data.liked);
                            }
                        },
                        error: function() {
                            btn.removeClass('processing');
                            makeNotif('error', 'خطا در ارتباط با سرور. لطفا مجددا تلاش کنید.');
                        }
                    });
                    });

                // Handle comment button clicks (scrolls to comment section)
                $(document)
                    .off(`click${storyEventNamespace}Comment`, `${storyWidgetSelector} .comment-button`)
                    .on(`click${storyEventNamespace}Comment`, `${storyWidgetSelector} .comment-button`, function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const slideId = $(this).data('slide-id');
                    const commentsSection = $(this).closest(storyWidgetSelector).find(`.story-comments-list[data-slide-unique-id="${slideId}"]`).closest('.story-comments');

                    if (commentsSection.length) {
                        $(commentsSection).css("display", "flex");
                    }
                    });

                // Update all instances of the same slide like button (in case multiple are visible)
                function updateOtherLikeButtons(slideId, count, liked) {
                    $(`.like-button[data-slide-id="${slideId}"]`).each(function() {
                        const btn = $(this);
                        const svg = btn.find('svg');
                        const countElem = btn.find('.like-count');

                        // Update count
                        countElem.text(count);

                        // Update appearance
                        if (liked) {
                            btn.addClass('liked');
                            svg.attr('fill', 'red');
                        } else {
                            btn.removeClass('liked');
                            svg.attr('fill', 'none');
                        }
                    });
                }

                // Update comment counts after adding a new comment
                const originalSubmitComment = handleCommentSubmit;

                function handleCommentSubmit(e) {
                    // Call the original handler first
                    originalSubmitComment.call(this, e);

                    // Then update the count
                    const form = $(this);
                    const slideId = form.data('slide-unique-id');

                    // Update comment count across all instances
                    const commentCountElements = $(`.comment-button[data-slide-id="${slideId}"] .comment-count`);
                    if (commentCountElements.length) {
                        const currentCount = parseInt(commentCountElements.first().text()) || 0;
                        commentCountElements.text(currentCount + 1);
                    }
                }

                // Function to update counts via AJAX
                function refreshCounts(storyId, slideId, scopeElement) {
                    $.ajax({
                        url: story_comments_obj.ajax_url,
                        type: 'GET',
                        data: {
                            action: 'get_story_counts',
                            story_id: storyId,
                            slide_id: slideId
                        },
                        success: function(response) {
                            if (response.success) {
                                const countScope = scopeElement ? $(scopeElement).closest(storyWidgetSelector) : $(storyWidgetSelector);

                                // Update like count and state
                                countScope.find(`.like-button[data-slide-id="${slideId}"] .like-count`).text(response.data.like_count);

                                const likeButtons = countScope.find(`.like-button[data-slide-id="${slideId}"]`);
                                likeButtons.each(function() {
                                    const btn = $(this);
                                    const svg = btn.find('svg');

                                    if (response.data.user_has_liked) {
                                        btn.addClass('liked');
                                        svg.attr('fill', 'red');
                                    } else {
                                        btn.removeClass('liked');
                                        svg.attr('fill', 'none');
                                    }
                                });

                                // Update comment count
                                countScope.find(`.comment-button[data-slide-id="${slideId}"] .comment-count`).text(response.data.comment_count);
                            }
                        }
                    });
                }

            })(jQuery);
        </script>
<?php
    }

    protected function get_specific_posts() {
        // Options are only needed by the editor UI; Elementor also builds controls on the front end.
        if (!ishop_is_elementor_editor()) return [];

        $posts = get_posts([
            'post_type' => 'story',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ]);

        $options = [];
        if ($posts) {
            foreach ($posts as $post) {
                $options[$post->ID] = $post->post_title;
            }
        }

        return $options;
    }

    protected function _content_template() {
    }
}
