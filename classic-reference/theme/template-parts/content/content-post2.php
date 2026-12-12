<a class="postItem2" href="<?php the_permalink(); ?>">
    <?php
    $thumbnail_id = get_post_thumbnail_id();
    echo wp_get_attachment_image($thumbnail_id);
    ?>
    <div class="titleBox">
        <p class="title"><?php echo the_title() ?></p>
        <button class="btn">
            ادامه مطلب
            <svg class="icon">
                <use xlink:href="<?php echo sprite_url ?>#chevron"></use>
            </svg>
        </button>
    </div>
</a>