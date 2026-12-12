<?php

/**
 * My Account
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.0
 */

defined('ABSPATH') || exit;
$admin_messages = ishop_get_public_notifications();
?>

<main>
    <section class="user-panel">
        <div class="container">
            <div class="user-panel__layout">
                <?php do_action('woocommerce_account_navigation'); ?>

                <div class="user-panel__content woocommerce-MyAccount-content">

                    <?php
                    global $wp_query;
                    if (!isset($wp_query->query_vars['notifications'])) {
                        if (!isNotifSeen(get_current_user_id())) {
                            if ($admin_messages && count($admin_messages) !== 0 && $admin_messages != false && $admin_messages[0] != '') {
                    ?>
                                <section class="user-panel__alerts">
                                    <?php foreach ($admin_messages as $message) { ?>
                                        <div class="panel-alert panel-alert--warning"><i class="icon-bell"></i><?= $message ?></div>
                                    <?php } ?>
                                </section>
                                <?php updateUserNotifs(get_current_user_id()); ?>
                    <?php
                            }
                        }
                    }
                    ?>

                    <?php
                    /**
                     * My Account content.
                     *
                     * @since 2.6.0
                     */
                    do_action('woocommerce_account_content');
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>
