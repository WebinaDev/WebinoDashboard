<?php
if (!defined('ABSPATH')) exit();
?>

<!doctype html>
<html lang="fa_IR" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="only light">
    <title>صفحه یا محتوای مورد نظر پیدا نشد | <?php echo get_bloginfo('name'); ?></title>
    <?php
    wp_head();

    $ishop_404_background = ishop_theme_util::get_theme_option('main_404_background');
    $ishop_404_css = '';
    if (is_array($ishop_404_background)) {
        foreach (array('background-color', 'background-repeat', 'background-attachment', 'background-position', 'background-size') as $ishop_404_prop) {
            if (!empty($ishop_404_background[$ishop_404_prop])) {
                $ishop_404_css .= $ishop_404_prop . ':' . $ishop_404_background[$ishop_404_prop] . ';';
            }
        }
        if (!empty($ishop_404_background['background-image'])) {
            $ishop_404_css .= "background-image:url('" . esc_url($ishop_404_background['background-image']) . "');";
        }
    }
    if ($ishop_404_css !== '') {
        echo '<style id="ishop-404-background">.notfound{' . wp_strip_all_tags($ishop_404_css) . '}</style>';
    }
    ?>
</head>

<body class="bg-blue">

    <div class="notfound">
        <div class="container">
            <div class="notfound__content">
                <div class="notfound__left">
                    <div class="notfound__left-svg">
                        <em id="time404">10</em>
                        <svg width="60px" height="60px">
                            <circle cx="30px" cy="30px" r="28px" fill="transparent" class="circle-inset"></circle>
                            <circle cx="30px" cy="30px" r="28px" fill="transparent" class="circle-base" stroke-linecap="round"></circle>
                        </svg>
                    </div>
                    <span>ثانیه دیگر میرویم به صفحه اصلی ...</span>
                </div>
                <i class="icon-404"></i>
                <span class="notfound__content-txt">متاسفانه صفحه مورد نظر یافت نشد</span>
                <div class="notfound__content-form">
                    <form method="get" id="searchform" action="<?= site_url ?>">
                        <input type="hidden" name="post_type" value="product">
                        <button type="submit">
                            <i class="icon-search"></i>
                            <i class="icon-arr-left-foot"></i>
                        </button>
                        <input type="text" name="s" placeholder="مجدد جستجو نمایید ...">
                    </form>
                </div>
                <div class="notfound__content-footer">
                    <div class="notfound__content-footer-r">
                        <a href="<?= site_url ?>" class="notfound__content-footer-go-home">
                            <span>بازگشت به صفحه اصلی</span>
                            <i class="icon-arrow-notfound"></i>
                        </a>
                    </div>
                    <div class="notfound__content-footer-l">
                        <?php if (ishop_theme_util::get_theme_option('ishop_copyright_activity') == 1) { ?>
                            <a href="<?php echo ishop_theme_util::get_theme_option('ishop_copyright_link') ?>" title="<?php echo ishop_theme_util::get_theme_option('ishop_copyright_text') ?>" class="notfound__content-footer-ivahid">
                                <i class="icon-heart-fill"></i>
                                <span><?php echo ishop_theme_util::get_theme_option('ishop_copyright_text') ?></span>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function($) {
            setTimeout(function() {
                window.location.href = '<?= site_url ?>';
            }, 10000);

            var timeleft = 10;
            document.getElementById("time404").innerText = timeleft;

            var Timer = setInterval(function() {
                timeleft -= 1;
                document.getElementById("time404").innerText = timeleft;

                if (timeleft <= 0) {
                    clearInterval(Timer);
                }
            }, 1000);
        })(jQuery);
    </script>

    <?php wp_footer(); ?>

</body>

</html>