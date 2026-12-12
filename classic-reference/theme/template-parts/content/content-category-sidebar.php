<?php
$term_obj = get_query_var('category_obj');
$term_link = get_category_link($term_obj->term_id) ;
?>
<a class="sideCat" href="<?php echo $term_link; ?>">
    <div class="right">
        <h2 class="title fs-14"><?php echo $term_obj->name ?></h2>
    </div>
    <svg class="icon"><use xlink:href="<?php echo sprite_url?>#chevron"></use></svg>
</a>
