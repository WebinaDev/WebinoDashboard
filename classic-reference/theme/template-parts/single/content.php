<?php

/**
 * Single post main content body (the_content + FAQ + conclusion).
 * Shared by the fallback single template and the content Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$post_id = get_the_ID();
$faq = get_post_meta($post_id, '_faqs', false);
?>
<div class="content">

    <?= the_content() ?>

    <!--faq-->
    <?php if (isset($faq[0])) { ?>
        <div class="single-blog__faq ">
            <ul>
                <?php foreach ($faq[0] as $index => $item) { ?>
                    <li class="<?= $index == 0 ? 'active' : '' ?>">
                        <span><?= $item['question'] ?></span>
                        <div class="single-blog__faq-slide-items single-blog__faq-slide-items--service" <?= $index == 0 ? 'style="display: block"' : '' ?>>
                            <?= $item['answer'] ?>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php $article_result = get_post_meta($post_id, '_result', true); ?>
    <?php if ($article_result) { ?>
        <h2>نتیجه گیری مقاله</h2>
        <?= $article_result ?>
    <?php } ?>

</div>
