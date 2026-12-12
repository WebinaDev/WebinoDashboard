<?php

/**
 * iShop MCP — lets AI clients (Claude, Cursor, VS Code, ChatGPT...) manage the
 * site through the Model Context Protocol, with per-key access modes, an admin
 * approval queue for destructive actions, an activity log and undo.
 *
 * Endpoint: /wp-json/ishop/v1/mcp   Admin: ابزارهای آی شاپ → هوش مصنوعی (MCP)
 */

defined('ABSPATH') || exit;

define('ISHOP_MCP_DB_VERSION', '1.0.0');
define('ISHOP_MCP_NS', 'ishop/v1');
define('ISHOP_MCP_ROUTE', '/mcp');

require_once get_template_directory() . '/inc/core/mcp/class-mcp-settings.php';
require_once get_template_directory() . '/inc/core/mcp/class-mcp-store.php';
require_once get_template_directory() . '/inc/core/mcp/class-mcp-auth.php';
require_once get_template_directory() . '/inc/core/mcp/class-mcp-policy.php';
require_once get_template_directory() . '/inc/core/mcp/class-mcp-tools.php';
require_once get_template_directory() . '/inc/core/mcp/class-mcp-server.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-content.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-site.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-posts.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-terms.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-products.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-options.php';
require_once get_template_directory() . '/inc/core/mcp/tools/class-mcp-tools-activity.php';
require_once get_template_directory() . '/inc/core/mcp/admin/class-mcp-admin.php';

/** Theme license gate (same flag as the iShop tools menu and the hub). */
function ishop_mcp_license_ok() {
    return isset($GLOBALS['zrn1egmii9lf1t045rsapi4jg6lh0w']) && true === $GLOBALS['zrn1egmii9lf1t045rsapi4jg6lh0w'];
}

/** MCP endpoint is live: switched on in the hub, licensed, and storage installed. */
function ishop_mcp_is_active() {
    return ishop_MCP_Settings::is_enabled() && ishop_mcp_license_ok() && ishop_MCP_Store::ready();
}

function ishop_mcp_endpoint_url() {
    return rest_url(ISHOP_MCP_NS . ISHOP_MCP_ROUTE);
}

function ishop_mcp_mask_secret($value) {
    $value = (string) $value;
    if ('' === $value) {
        return '';
    }
    $len = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);

    return $len >= 10 ? '••••' . (function_exists('mb_substr') ? mb_substr($value, -4) : substr($value, -4)) : '••••';
}

/** Persian (Jalali) date for a stored GMT datetime. */
function ishop_mcp_date($gmt, $format = 'Y/m/d H:i') {
    if (empty($gmt)) {
        return '—';
    }
    $ts = strtotime($gmt . ' UTC');
    if (!$ts) {
        return '—';
    }
    if (function_exists('ishop_jdate')) {
        $tz = wp_timezone_string();
        if (!in_array($tz, timezone_identifiers_list(), true)) {
            $tz = 'Asia/Tehran';
        }
        $prev = date_default_timezone_get();
        $out  = ishop_jdate($format, $ts, '', $tz, 'fa');
        date_default_timezone_set($prev);

        return $out;
    }

    return wp_date($format, $ts);
}

function ishop_mcp_notify_new_request($request_id) {
    if (!ishop_MCP_Settings::get('email_admin_on_request')) {
        return;
    }
    $req = ishop_MCP_Store::get_request($request_id);
    if (!$req) {
        return;
    }
    $subject = sprintf('[%s] درخواست تأیید جدید از هوش مصنوعی (#%d)', wp_strip_all_tags(get_bloginfo('name')), $request_id);
    $body    = "یک عملیات حساس توسط هوش مصنوعی (MCP) درخواست شده و منتظر تأیید شماست:\n\n"
        . wp_strip_all_tags((string) $req->preview) . "\n\n"
        . 'بررسی و تأیید: ' . admin_url('admin.php?page=ishop-mcp&tab=approvals');
    wp_mail(get_option('admin_email'), $subject, $body);
}

/* -------------------------------------------------------------------- hooks */

add_action('after_setup_theme', array('ishop_MCP_Store', 'install'), 5);

ishop_MCP_Auth::init();
ishop_MCP_Server::init();
ishop_MCP_Admin::init();

function ishop_mcp_daily_cleanup() {
    if (!ishop_MCP_Store::ready()) {
        return;
    }
    ishop_MCP_Store::expire_requests();
    ishop_MCP_Store::purge_log((int) ishop_MCP_Settings::get('log_retention_days'));
    ishop_MCP_Store::purge_requests((int) ishop_MCP_Settings::get('log_retention_days'));
    ishop_MCP_Store::delete_test_keys();
}
add_action('ishop_mcp_daily_cleanup', 'ishop_mcp_daily_cleanup');

function ishop_mcp_schedule_cleanup() {
    if (!wp_next_scheduled('ishop_mcp_daily_cleanup')) {
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'ishop_mcp_daily_cleanup');
    }
}
add_action('init', 'ishop_mcp_schedule_cleanup');

function ishop_mcp_unschedule_cleanup() {
    wp_clear_scheduled_hook('ishop_mcp_daily_cleanup');
}
add_action('switch_theme', 'ishop_mcp_unschedule_cleanup');
