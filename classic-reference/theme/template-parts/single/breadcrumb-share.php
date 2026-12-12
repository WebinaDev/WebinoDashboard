<?php

/**
 * Single post breadcrumb + top share row.
 * Shared by the fallback single template and the breadcrumb Elementor widget.
 */
if (!defined('ABSPATH')) exit;
?>
<div class="d-flex align-items-center justify-content-between mb-3">
    <!--breadcrumb-->
    <div class="breadcrumb">
        <div class="breadcrumb__breadcrum">
            <?php the_breadcrumb() ?>
        </div>
    </div>
    <div class="single-blog__fav-share">
        <div class="single-blog__share">
            <span> اشتراک گذاری</span>
            <i class="icon-share"></i>
        </div>

        <div class="single-blog__rate-social">
            <ul>
                <li>
                    <a href="https://telegram.me/share/url?url=<?= the_permalink() ?>" target="_blank">
                        <i class="icon-telegram"></i>
                    </a>
                </li>
                <li>
                    <a href="https://api.whatsapp.com/send?text=<?= the_permalink() ?>" target="_blank">
                        <i class="icon-whatsapp"></i>
                    </a>
                </li>
                <li>
                    <a href="https://twitter.com/intent/tweet?url=<?= the_permalink() ?>" target="_blank">
                        <i class="icon-twitter"></i>
                    </a>
                </li>
                <li>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= the_permalink() ?>" target="_blank">
                        <i class="icon-facebook"></i>
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>
