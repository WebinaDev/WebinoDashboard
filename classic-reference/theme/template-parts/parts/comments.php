<?php
$date_format = get_option('date_format');
?>
<div class="comment-sec" id="title3">
    <div class="container">
        <div class="comment-sec__sec-ttl">
            <h2>نظرات کاربران</h2>
            <div class="comment-sec__comment-count">
                <em><?= comments_number() ?></em>
            </div>
        </div>
        <ul>
            <?php
            $comments = get_comments(array(
                'post_id' => get_the_ID(),
                'status' => 'approve'
            ));
            if (count($comments) != 0) {
                for ($i = 0; $i < count($comments); $i++) { ?>
                    <?php if ($comments[$i]->comment_parent == '0') { ?>
                        <li id="comment-<?= $comments[$i]->comment_ID ?>">
                            <div class="comment">
                                <header>
                                    <div class="comment__name">
                                        <?php if (has_bought_item(get_the_ID())) { ?>
                                            <span>خریدار</span>
                                        <?php } ?>
                                        <?php
                                        $user_id = $comments[$i]->user_id;
                                        $first_name = get_user_meta($user_id, 'first_name', true);
                                        $last_name = get_user_meta($user_id, 'last_name', true);
                                        if ($first_name || $last_name) {
                                            $display_name = trim("$first_name $last_name");
                                        } else {
                                            $display_name = 'کاربر ' . bloginfo('name');
                                        }
                                        ?>
                                        <b><?= $display_name ?></b>
                                    </div>
                                    <em><?= get_comment_date($date_format, $comments[$i]->comment_ID) ?></em>
                                </header>
                                <div class="comment__txt">
                                    <p><?= $comments[$i]->comment_content ?></p>
                                </div>
                                <footer>
                                    <?php echo comment_reply_link() ?>
                                    <a class="comment__reply" href="#respond">
                                        <?php if ((is_user_logged_in() && is_product()) || is_singular('post')) { ?>
                                            پاسخ جدید
                                            <i class="icon-arr-left"></i>
                                        <?php } ?>
                                    </a>
                                    <div class="comment__survey">
                                        <button type="button" class="comment__agree" data-id="<?php echo esc_attr($comments[$i]->comment_ID); ?>" data-post-id="<?php echo esc_attr(get_the_ID()); ?>" aria-pressed="false">
                                            موافق بودم
                                            <span class="value"><?php echo esc_html(max(0, (int) get_comment_meta($comments[$i]->comment_ID, 'msk_like', true))); ?></span>
                                        </button>
                                        <button type="button" class="comment__against" data-id="<?php echo esc_attr($comments[$i]->comment_ID); ?>" data-post-id="<?php echo esc_attr(get_the_ID()); ?>" aria-pressed="false">
                                            مخالف بودم
                                            <span class="value"><?php echo esc_html(max(0, (int) get_comment_meta($comments[$i]->comment_ID, 'msk_dislike', true))); ?></span>
                                        </button>
                                    </div>
                                </footer>
                            </div>

                            <!-- showing replies -->
                            <?php
                            $argss = array(
                                'status' => 'approve',
                                'number' => '5',
                                'parent' => $comments[$i]->comment_ID
                            );
                            $commentss = get_comments($argss); ?>
                            <?php for ($j = 0; $j < count($commentss); $j++) { ?>
                                <ul>
                                    <li>
                                        <div class="comment">
                                            <header>
                                                <div class="comment__name">
                                                    <?php
                                                    $user_id = $commentss[$j]->user_id;
                                                    $first_name = get_user_meta($user_id, 'first_name', true);
                                                    $last_name = get_user_meta($user_id, 'last_name', true);
                                                    if ($first_name || $last_name) {
                                                        $display_name = trim("$first_name $last_name");
                                                    } else {
                                                        $display_name = 'کاربر ' . bloginfo('name');
                                                    }
                                                    ?>
                                                    <b><?= $display_name ?></b>
                                                </div>
                                                <em><?= get_comment_date($date_format, $commentss[$j]->comment_ID) ?></em>
                                            </header>
                                            <div class="comment__txt">
                                                <p><?= $commentss[$j]->comment_content ?></p>
                                            </div>
                                            <footer>
                                                <?php echo comment_reply_link() ?>
                                                <a class="comment__reply" href="#respond">
                                                    <?php if ((is_user_logged_in() && is_product()) || is_singular('post')) { ?>
                                                        پاسخ جدید
                                                        <i class="icon-arr-left"></i>
                                                    <?php } ?>
                                                </a>
                                                <div class="comment__survey">
                                                    <button type="button" class="comment__agree" data-id="<?php echo esc_attr($commentss[$j]->comment_ID); ?>" data-post-id="<?php echo esc_attr(get_the_ID()); ?>" aria-pressed="false">
                                                        موافق بودم
                                                        <span class="value"><?php echo esc_html(max(0, (int) get_comment_meta($commentss[$j]->comment_ID, 'msk_like', true))); ?></span>
                                                    </button>
                                                    <button type="button" class="comment__against" data-id="<?php echo esc_attr($commentss[$j]->comment_ID); ?>" data-post-id="<?php echo esc_attr(get_the_ID()); ?>" aria-pressed="false">
                                                        مخالف بودم
                                                        <span class="value"><?php echo esc_html(max(0, (int) get_comment_meta($commentss[$j]->comment_ID, 'msk_dislike', true))); ?></span>
                                                    </button>
                                                </div>
                                            </footer>
                                        </div>
                                    </li>
                                </ul>
                            <?php } ?>

                        </li>
                    <?php } ?>
            <?php }
            } ?>
        </ul>
    </div>
</div>


<!--comment-form-->
<?php if ((is_user_logged_in() && is_product()) || is_singular('post')) { ?>
    <div class="container">
        <div class="form">
            <div class="form__title">نظرات کاربران</div>
            <?php
            $comments_args = array(
                // Change the title of send button
                'label_submit' => __('ارسال نظر', 'textdomain'),
                // Change the title of the reply section
                'title_reply' => __('', 'textdomain'),
                // Remove "Text or HTML to be displayed after the set of comment fields".
                'comment_notes_after' => '',
                'class_submit' => 'btn btn-default',
                'class_form' => is_user_logged_in() ? 'loggedIn' : '',
            );
            comment_form($comments_args);
            ?>
        </div>
    </div>
<?php } ?>
