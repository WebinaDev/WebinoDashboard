<?php

if (!defined('ABSPATH')) exit();

/**
 * Template Name: Login page
 */

get_header();
?>

<script>
    window.location.replace('<?= site_url ?>my-account');
</script>

<?php
get_footer();
