<?php

if (!defined('ABSPATH')) exit();

/**
 * Template Name: Blog
 */


get_header();
?>

<main>
    <section class="blog">
        <?php

        the_content();

        ?>
    </section>
</main>


<?php
get_footer();
