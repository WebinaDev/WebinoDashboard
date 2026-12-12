<?php

/**
 * notifications
 *
 * @deprecated 1.0.0 this template file is no longer used. My Account shortcode uses orders.php.
 * @package WooCommerce/Templates
 */

defined('ABSPATH') || exit;

$admin_messages = ishop_get_public_notifications();

?>

<div class="panel-card panel-notify">
    <div class="panel-card__header">
        <i class="icon-bell"></i>
        <span class="panel-card__title">اطلاعیه ها</span>
    </div>

    <?php if ($admin_messages && count($admin_messages) !== 0 && $admin_messages != false && $admin_messages[0] != '') { ?>
        <div class="panel-notify__list">
            <?php foreach ($admin_messages as $message) { ?>
                <div class="panel-alert panel-alert--warning"><i class="icon-bell"></i><?= $message ?></div>
            <?php } ?>
        </div>
    <?php } else {
    ?>
        <div class="panel-empty"><i class="icon-bell"></i><span>اطلاعیه ای وجود ندارد</span></div>
    <?php
    } ?>

</div>
