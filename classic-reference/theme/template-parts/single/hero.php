<?php

/**
 * Single post hero (title + excerpt + featured image).
 * Shared by the fallback single template and the hero Elementor widget.
 */
if (!defined('ABSPATH')) exit;
?>
<div class="single-blog__left-excerpt">
    <div class="row p18">
        <div class="col-xl-13">
            <div class="single-blog__excerpt">
                <h1><?= the_title() ?></h1>
                <?= the_excerpt() ?>
            </div>
        </div>
        <div class="col-xl-11">
            <figure class="single-blog__thumbnail">
                <?php
                $thumbnail_id = get_post_thumbnail_id();
                echo wp_get_attachment_image($thumbnail_id, 'full');
                ?>
            </figure>
        </div>
    </div>
</div>
