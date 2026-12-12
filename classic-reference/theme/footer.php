<?php

$no_footer = false;
if (is_page_template()) {
    if (get_page_template_slug() == 'page-login.php') {
        $no_footer = true;
    }
}

if ((is_cart() || is_checkout()) && ishop_theme_util::get_theme_option('hide_footer_cart_activity') == 1) {
    $no_footer = true;
}


if (!$no_footer) {
    $logo_url = ishop_theme_util::get_theme_option('website_logo')['url'];
?>
    <footer class="site-footer">
        <div class="ishop-footer-inner">
            <div class="ishop-native-footer-grid">
                <div class="ishop-native-footer-slot ishop-native-footer-menus">
                    <div class="ishop-footer-menu-grid">
                        <?php
                        $footer_menu_locations = array('footermenu1', 'footermenu2', 'footermenu3', 'footermenu4');
                        foreach ($footer_menu_locations as $nav_location) {
                            $menu_data = get_menu_by_theme_location($nav_location);

                            if ($menu_data !== null) {
                        ?>
                                <div class="ishop-footer-menu-cell">
                                    <div class="site-footer__menu ">
                                        <h2><?php echo $menu_data['menu_name'] ?></h2>
                                        <nav>
                                            <ul>
                                                <?php
                                                foreach ($menu_data['menu_items'] as $menu_item) {
                                                ?>
                                                    <li>
                                                        <a href="<?php echo $menu_item->url ?>" title=""><?php echo $menu_item->title ?></a>
                                                    </li>
                                                <?php
                                                }
                                                ?>
                                            </ul>
                                        </nav>

                                    </div>

                                </div>
                        <?php
                            }
                        }

                        ?>

                    </div>

                </div>
                <?php
                $footer_mostsale_activation = ishop_theme_util::get_theme_option('footer_mostsale_activation');
                ?>
                <div class="ishop-native-footer-slot ishop-native-footer-products">
                    <div class="site-footer__latests">
                        <div class="site-footer__foot-title">
                            <div class="site-footer__top-lates-nav">
                                <div class="swiper-prev">
                                    <i class="icon-arr-right-foot"></i>
                                </div>
                            </div>

                            <div class="swiper-container footerTitleSwiper" dir="rtl">
                                <div class="swiper-wrapper">

                                    <?php
                                    if ($footer_mostsale_activation == 1) {
                                    ?>
                                        <div class="swiper-slide">
                                            <h2>پرفروش ترین محصولات</h2>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <div class="swiper-slide">
                                        <h2>آخرین محصولاتی که بازدید کردید</h2>
                                    </div>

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

                                    <?php
                                    if ($footer_mostsale_activation == 1) {
                                    ?>
                                        <div class="swiper-slide">
                                            <ul>
                                                <?php echo ishop_render_footer_top_sold(6); ?>
                                            </ul>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <div class="swiper-slide" id="seen_footer_col">
                                        <ul>
                                            <li class="seen-footer-result"><span>در حال بارگیری ...</span><a href="<?= get_permalink(wc_get_page_id('shop')); ?>">مشاهده محصولات</a></li>
                                        </ul>
                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>
                <div class="ishop-native-footer-slot ishop-native-footer-symbols">
                    <div class="site-footer__namad">
                        <a class="site-footer__namad-title footer-hint-box">
                            <h2>چگونه به مــــــا اعتماد کنید</h2>
                            <i class="icon-question-circle"></i>
                            <div class="hint-box">
                                <?= ishop_theme_util::get_theme_option('footer_how_to_trust') ?>
                            </div>
                        </a>
                        <div class="site-footer__namad-img">
                            <?php
                            echo ishop_theme_util::get_theme_option('trust_symbol_1');
                            echo ishop_theme_util::get_theme_option('trust_symbol_2');
                            echo ishop_theme_util::get_theme_option('trust_symbol_3');
                            ?>
                        </div>
                        <div class="site-footer__scoial-part">
                            <h2>ما در شبکه های اجتماعی</h2>
                            <div class="site-footer__socials">
                                <ul>
                                    <?php
                                    $social_telegram = ishop_theme_util::get_theme_option('social_media_telegram');
                                    if ($social_telegram != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_telegram ?>" title="تلگرام" target="_blank" rel="nofollow">
                                                <i class="icon-telegram"></i>
                                                <span>تلگرام</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_whatsapp = ishop_theme_util::get_theme_option('social_media_whatsapp');
                                    if ($social_whatsapp != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_whatsapp ?>" title="واتس اپ" target="_blank" rel="nofollow">
                                                <i class="icon-whatsapp"></i>
                                                <span>واتس اپ</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_instagram = ishop_theme_util::get_theme_option('social_media_instagram');
                                    if ($social_instagram != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_instagram ?>" class="active" title="اینستاگرام" target="_blank" rel="nofollow"><i class="icon-instagram"></i>
                                                <span>اینستاگرام</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_twitter = ishop_theme_util::get_theme_option('social_media_twitter');
                                    if ($social_twitter != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_twitter ?>" title="توییتر" target="_blank" rel="nofollow"><i class="icon-twitter"></i>
                                                <span>توییتر</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_facebook = ishop_theme_util::get_theme_option('social_media_facebook');
                                    if ($social_facebook != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_facebook ?>" title="فیسبوک" target="_blank" rel="nofollow">
                                                <i class="icon-facebook"></i>
                                                <span>فیسبوک</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_igap = ishop_theme_util::get_theme_option('social_media_igap');
                                    if ($social_igap != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_igap ?>" title="آیگپ" target="_blank" rel="nofollow">
                                                <i class="icon-igap"></i>
                                                <span>آیگپ</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_rubika = ishop_theme_util::get_theme_option('social_media_rubika');
                                    if ($social_rubika != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_rubika ?>" title="روبیکا" target="_blank" rel="nofollow">
                                                <i class="icon-rubika"></i>
                                                <span>روبیکا</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_sorosh = ishop_theme_util::get_theme_option('social_media_sorosh');
                                    if ($social_sorosh != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_sorosh ?>" title="سروش" target="_blank" rel="nofollow">
                                                <i class="icon-sorosh"></i>
                                                <span>سروش</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_bale = ishop_theme_util::get_theme_option('social_media_bale');
                                    if ($social_bale != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_bale ?>" title="بله" target="_blank" rel="nofollow">
                                                <i class="icon-bale"></i>
                                                <span>بله</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    $social_eita = ishop_theme_util::get_theme_option('social_media_eita');
                                    if ($social_eita != '') {
                                    ?>
                                        <li>
                                            <a href="<?= $social_eita ?>" title="ایتا" target="_blank" rel="nofollow">
                                                <i class="icon-eita"></i>
                                                <span>ایتا</span>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
            <div class="site-footer__call-center">
                <div class="site-footer__call-center-first">
                    <div class="site-footer__call-info-ttl">
                        <h2><?= ishop_theme_util::get_theme_option('support_call_number_title') ?></h2>
                        <span><?= ishop_theme_util::get_theme_option('support_email_title') ?></span>
                        <span><?= ishop_theme_util::get_theme_option('footer_address_title') ?></span>
                    </div>
                    <div class="site-footer__call-info">
                        <?php
                        $support_phones = array_filter(array_map('trim', array(
                            (string) ishop_theme_util::get_theme_option('support_call_number'),
                            (string) ishop_theme_util::get_theme_option('support_call_number_2'),
                            (string) ishop_theme_util::get_theme_option('support_call_number_3'),
                        )), 'strlen');
                        ?>
                        <div class="site-footer__phone">
                            <?php foreach (array_values($support_phones) as $i => $support_phone) : ?>
                                <?php if ($i > 0) : ?><span class="site-footer__phone-sep">-</span><?php endif; ?>
                                <a href="tel:<?= esc_attr($support_phone) ?>"><span><?= esc_html($support_phone) ?></span></a>
                            <?php endforeach; ?>
                            <i class="icon-phone"></i>
                        </div>
                        <a href="mailto:<?= ishop_theme_util::get_theme_option('support_email') ?>" class="site-footer__email">
                            <span><?= ishop_theme_util::get_theme_option('support_email') ?></span>
                            <i class="icon-envelope"></i>
                        </a>
                        <div class="site-footer__address">
                            <span><?= ishop_theme_util::get_theme_option('footer_address') ?></span>
                            <i class="icon-bookmark"></i>
                        </div>
                    </div>
                </div>

                <div class="site-footer__services">
                    <ul>
                        <?php
                        @$footer_services_iamge = ishop_theme_util::get_theme_option('footer_services')['service_image'];
                        @$footer_services_text = ishop_theme_util::get_theme_option('footer_services')['service_text'];
                        if ($footer_services_iamge && count($footer_services_iamge) !== 0 && $footer_services_iamge != false) {
                            for ($i = 0; $i < count($footer_services_iamge); $i++) {
                        ?>
                                <li class="first-img">
                                    <img src="<?= $footer_services_iamge[$i]['url'] ?>" alt="<?= $footer_services_text[$i] ?>" title="<?= $footer_services_text[$i] ?>">
                                    <span><?= $footer_services_text[$i] ?></span>
                                </li>
                        <?php
                            }
                        }
                        ?>
                    </ul>
                </div>

            </div>
            <div class="site-footer__about">
                <div class="site-footer__about-ttl">
                    <img src="<?= $logo_url ?>" alt="<?= site_title ?>">

                </div>
                <div class="site-footer__about-desc">
                    <p><?= ishop_theme_util::get_theme_option('footer_about_us') ?></p>
                </div>
            </div>

            <div class="footer-back-to-up">
                <div class="footer-back-to-up__line"></div>
                <button class="footer-back-to-up__button goTopBtn"><span class="footer-back-to-up__content">
                        <span class="footer-back-to-up__content-title">برگشت به بالا</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M12.1206 9.27912L8.31728 5.47579C7.86812 5.02662 7.13312 5.02662 6.68395 5.47579L2.88062 9.27912" stroke="#4D5E8A" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </button>
            </div>
            <div class="footer-content">
                <span class="footer-content__installment-purchase">
                    <?php
                    if (ishop_theme_util::get_theme_option('footer_pay_ways') && !empty(ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_title'])) {
                        foreach (ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_title'] as $key => $value) {
                            if (ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_title'][$key] != '') {
                    ?>
                                <a href="<?= ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_link'][$key] ?>" class="footer-content__installment-purchase-check">
                                    <span class="footer-content__installment-purchase-check-text-content">
                                        <span class="footer-content__installment-purchase-check-text">امکان خرید به صورت</span>
                                        <span class="footer-content__installment-purchase-check-title"><?= ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_title'][$key] ?></span>
                                    </span>
                                    <img src="<?= ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_image'][$key]['url'] ?>" alt="<?= ishop_theme_util::get_theme_option('footer_pay_ways')['footer_pay_ways_title'][$key] ?>">
                                </a>
                    <?php
                            }
                        }
                    }
                    ?>
                </span>
                <span class="footer-content__material-and-moral-rights">
                    <span class="footer-content__material-and-moral-rights-text"><?= ishop_theme_util::get_theme_option('footer_copyright_text') ?></span>
                    <span class="footer-content__material-and-moral-rights-year"><?= ishop_theme_util::get_theme_option('footer_copyright_year') ?></span>
                </span>
                <span class="footer-content__company-names-logo">
                    <?php
                    if (ishop_theme_util::get_theme_option('ishop_copyright_activity') == 1) {
                    ?>
                        <span class="footer-content__company-name">
                            <span class="footer-content__company-name-developer"><?= ishop_theme_util::get_theme_option('ishop_copyright_title_text') ?></span>
                            <a href="<?= ishop_theme_util::get_theme_option('ishop_copyright_link') ?>" target="_blank" rel="nofollow" class="footer-content__company-name-brand"><?= ishop_theme_util::get_theme_option('ishop_copyright_text') ?></a>
                        </span>
                        <?php
                        if (ishop_theme_util::get_theme_option('ishop_copyright_logo')) {
                        ?>
                            <img src="<?= ishop_theme_util::get_theme_option('ishop_copyright_logo')['url'] ?>" alt="<?= ishop_theme_util::get_theme_option('ishop_copyright_text') ?>">
                        <?php
                        }
                        ?>

                    <?php
                    }
                    ?>
                </span>
            </div>

        </div>

    </footer>
<?php } ?>

<a class="notifBar"></a>

<?php wp_footer(); ?>

<?= ishop_theme_util::get_theme_option('options_advance_footer'); ?>

</body>

</html>