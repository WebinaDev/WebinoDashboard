<?php
$id = get_query_var('post_id') ? get_query_var('post_id') : get_the_ID();
$cat = get_the_category($id)[0]->name;
?>

<a class="postItem" href="<?php the_permalink($id); ?>">
    <?php
    $thumbnail_id = get_post_thumbnail_id($id);
    echo wp_get_attachment_image($thumbnail_id);
    ?>
    <div class="titleBox">
        <div class="cat"><?php echo $cat ?></div>
        <p class="title"><?php echo get_the_title($id) ?></p>
        <button class="btn">
            ادامه مطلب
            <svg class="icon">
                <use xlink:href="<?php echo sprite_url ?>#chevron"></use>
            </svg>
        </button>
    </div>
</a>