<?php
$date_format = get_option('date_format');
?>
<div class="comment-sec" id="title3">
    <div class="container">
        <div class="comment-sec__sec-ttl">
            <h2>نظرات کاربران</h2>
            <div class="comment-sec__comment-count">
                <em>121</em>
                <span>دیدگاه</span>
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
                        <li>
                            <div class="comment">
                                <header>
                                    <div class="comment__name">
                                        <span>خریدار</span>
                                        <b><?= $comments[$i]->comment_author ?></b>
                                    </div>
                                    <em><?= get_comment_date($date_format, $comments[$i]->comment_ID) ?></em>
                                </header>
                                <div class="comment__txt">
                                    <p><?= $comments[$i]->comment_content ?></p>
                                </div>
                                <footer>
                                    <div class="comment__reply">
                                        پاسخ جدید
                                        <i class="icon-arr-left"></i>
                                    </div>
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
                                                    <b><?= $commentss[$j]->comment_author ?></b>
                                                </div>
                                                <em><?= get_comment_date($date_format, $commentss[$j]->comment_ID) ?></em>
                                            </header>
                                            <div class="comment__txt">
                                                <p><?= $commentss[$j]->comment_content ?></p>
                                            </div>
                                            <footer>
                                                <div class="comment__reply">
                                                    پاسخ جدید
                                                    <i class="icon-arr-left"></i>

                                                </div>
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
            } else { ?>
                <div class="noData mb-5 text-center">
                    <h3 class="title">هنوز کسی نظری ثبت نکرده</h3>
                </div>
            <?php } ?>
        </ul>
    </div>
</div>
