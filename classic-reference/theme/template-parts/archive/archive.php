<main>
    <section class="archive-content">
        <div class="container">
            <!--breadcrumb-->
            <div class="archive-content__title">
                <div class="breadcrumb">
                    <div class="breadcrumb__breadcrum">
                        <?= the_breadcrumb() ?>
                    </div>
                </div>

                <div class="archive-content__product-count">
                    <em><?= $GLOBALS['wp_query']->found_posts ?></em>
                    <span>نتیجه</span>
                </div>
            </div>
            <div class="container" id="archive_container">
                <div class="row p32">
                    <div class="col-xl-24 col-lg-16 col-md-14">
                        <div class="archive-content__content">
                            <div class="row p32 mb-archive-post" id="msk_product_archive">
                                <?php if (have_posts()) {
                                    while (have_posts()) {
                                        the_post();
                                        set_query_var('product_id', get_the_ID());
                                        set_query_var('extra_class', 'post--archive'); ?>
                                        <div class="single-blog__relate-post single-blog__relate-post--new">
                                            <figure>
                                                <a href="<?= the_permalink() ?>" title="<?= the_title() ?>">
                                                    <?php
                                                    $thumbnail_id = get_post_thumbnail_id();
                                                    echo wp_get_attachment_image($thumbnail_id, 'full');
                                                    ?>
                                                </a>
                                            </figure>
                                            <div class="single-blog__relate-caption">
                                                <h2>
                                                    <a href="<?= the_permalink() ?>" title="<?= the_title() ?>"><?= the_title() ?></a>
                                                </h2>
                                                <?= the_excerpt() ?>
                                                <div class="single-blog__relate-foot">
                                                    <div class="single-blog__relate-foot-r">
                                                        <i class="icon-clock"></i>
                                                        <em>6</em>
                                                        <span>دقیقه مطالعه</span>
                                                    </div>
                                                    <div class="single-blog__relate-foot-l">
                                                        <span>
                                                            <?= get_comments_number(get_the_ID()) ?>
                                                            <i class="icon-comment"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                            </div>

                            <?php
                            // Pagination
                            global $wp_query;
                            if ($wp_query->max_num_pages > 1) {
                                $pagination_args = array(
                                    'total'     => $wp_query->max_num_pages,
                                    'current'   => max(1, get_query_var('paged'), get_query_var('page')),
                                    'type'      => 'array',
                                    'prev_text' => '<i class="icon-arr-right"></i>',
                                    'next_text' => '<i class="icon-arr-left"></i>',
                                );

                                if (is_search() && 'post' === get_query_var('post_type')) {
                                    $pagination_args['add_args'] = array(
                                        's'         => get_search_query(false),
                                        'post_type' => 'post',
                                    );
                                }

                                $page_links = paginate_links($pagination_args);

                                if ($page_links) {
                                    echo '<div class="pagination pagination--archive">';
                                    echo '<ul>';
                                    foreach ($page_links as $link) {
                                        // Add 'active' class for current page to match theme CSS
                                        $li_class = strpos($link, 'current') !== false ? ' class="active"' : '';
                                        echo '<li' . $li_class . '>' . $link . '</li>';
                                    }
                                    echo '</ul>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                </div>

            </div>


        </div>
    </section>
</main>
