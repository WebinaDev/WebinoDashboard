<?php
/**
 * MCP tools: site overview and content model discovery.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Site {

    public static function register() {
        ishop_MCP_Tools::register(array(
            'name'        => 'get_site_info',
            'title'       => 'Site info and my permissions',
            'description' => 'Overview of the site (name, URL, language, versions, currency) and of what this MCP key may do: access mode, user, allowed post types/taxonomies, theme options access, limits and pending approval requests. Call this first.',
            'schema'      => ishop_MCP_Tools::object_schema(array()),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'get_site_info'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'list_post_types',
            'title'       => 'List content types and taxonomies',
            'description' => 'Lists the post types this key may manage (with supported features, statuses and counts) and the allowed taxonomies (with term counts).',
            'schema'      => ishop_MCP_Tools::object_schema(array()),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'list_post_types'),
        ));
    }

    public static function get_site_info($args, ishop_MCP_Call $call) {
        global $wp_version;

        $user = wp_get_current_user();
        $key  = $call->key();
        $mode = $call->mode();

        $data = array(
            'site'   => array(
                'name'        => wp_strip_all_tags(get_bloginfo('name')),
                'description' => wp_strip_all_tags(get_bloginfo('description')),
                'url'         => home_url('/'),
                'language'    => get_locale(),
                'timezone'    => wp_timezone_string(),
                'wordpress'   => $wp_version,
                'woocommerce' => defined('WC_VERSION') ? WC_VERSION : null,
                'theme'       => 'iShop ' . (defined('ishop_version') ? ishop_version : ''),
                'front_page'  => array(
                    'show_on_front'  => get_option('show_on_front'),
                    'page_on_front'  => (int) get_option('page_on_front'),
                    'page_for_posts' => (int) get_option('page_for_posts'),
                ),
            ),
            'access' => array(
                'mode'             => $mode,
                'mode_label'       => ishop_MCP_Policy::mode_label($mode),
                'key_name'         => $key && isset($key->name) ? $key->name : '',
                'key_expires_at'   => $key && !empty($key->expires_at) ? $key->expires_at . ' UTC' : null,
                'user'             => array(
                    'id'           => (int) $user->ID,
                    'display_name' => $user->display_name,
                    'roles'        => array_values((array) $user->roles),
                ),
                'theme_options'    => current_user_can('manage_options') ? ishop_MCP_Settings::get('options_access') : 'off',
                'needs_approval'   => 'normal' === $mode ? array('trash/delete', 'unpublish', 'live slug change', 'critical pages', 'secret & code options', 'bulk edits over ' . (int) ishop_MCP_Settings::get('bulk_approval_threshold') . ' items') : array(),
                'publish_policy'   => 'normal' === $mode ? ishop_MCP_Settings::get('normal_publish_policy') : null,
            ),
            'scope'  => array(
                'post_types' => ishop_MCP_Policy::allowed_post_types($key),
                'taxonomies' => ishop_MCP_Policy::allowed_taxonomies(),
            ),
            'limits' => array(
                'tool_calls_per_minute'       => (int) ishop_MCP_Settings::get('rate_limit_per_minute'),
                'bulk_approval_threshold'     => (int) ishop_MCP_Settings::get('bulk_approval_threshold'),
                'destructive_budget_per_hour' => 'full' === $mode ? (int) ishop_MCP_Settings::get('destructive_budget_per_hour') : null,
                'destructive_budget_left'     => 'full' === $mode ? ishop_MCP_Policy::budget_left($call->key_id()) : null,
            ),
            'pending_requests' => ishop_MCP_Store::count_pending_requests($call->key_id()),
            'critical_pages'   => ishop_MCP_Policy::critical_page_ids(),
        );

        if (function_exists('get_woocommerce_currency')) {
            $data['site']['currency']        = get_woocommerce_currency();
            $data['site']['currency_symbol'] = html_entity_decode(get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8');
            $data['site']['prices_include_tax'] = wc_prices_include_tax();
        }

        return $call->ok($data, 'اطلاعات سایت');
    }

    public static function list_post_types($args, ishop_MCP_Call $call) {
        $types = array();
        foreach (ishop_MCP_Policy::allowed_post_types($call->key()) as $type) {
            $pto = get_post_type_object($type);
            if (!$pto || !current_user_can($pto->cap->edit_posts)) {
                continue;
            }
            $counts = (array) wp_count_posts($type);
            $taxes  = array_values(array_intersect(get_object_taxonomies($type), ishop_MCP_Policy::allowed_taxonomies()));

            $types[] = array(
                'name'         => $type,
                'label'        => $pto->labels->name,
                'singular'     => $pto->labels->singular_name,
                'hierarchical' => (bool) $pto->hierarchical,
                'public'       => (bool) $pto->public,
                'supports'     => array_keys(get_all_post_type_supports($type)),
                'taxonomies'   => $taxes,
                'counts'       => array(
                    'publish' => isset($counts['publish']) ? (int) $counts['publish'] : 0,
                    'draft'   => isset($counts['draft']) ? (int) $counts['draft'] : 0,
                    'pending' => isset($counts['pending']) ? (int) $counts['pending'] : 0,
                    'private' => isset($counts['private']) ? (int) $counts['private'] : 0,
                    'future'  => isset($counts['future']) ? (int) $counts['future'] : 0,
                    'trash'   => isset($counts['trash']) ? (int) $counts['trash'] : 0,
                ),
                'can_publish'  => current_user_can($pto->cap->publish_posts),
                'managed_by'   => 'product' === $type && function_exists('wc_get_product') ? 'Use the product tools (list_products, update_product...) for prices, stock and SKU.' : null,
            );
        }

        $taxonomies = array();
        foreach (ishop_MCP_Policy::allowed_taxonomies() as $tax) {
            $obj = get_taxonomy($tax);
            if (!$obj) {
                continue;
            }
            $count = wp_count_terms(array('taxonomy' => $tax, 'hide_empty' => false));
            $taxonomies[] = array(
                'name'         => $tax,
                'label'        => $obj->labels->name,
                'hierarchical' => (bool) $obj->hierarchical,
                'post_types'   => array_values((array) $obj->object_type),
                'term_count'   => is_wp_error($count) ? 0 : (int) $count,
                'can_manage'   => current_user_can($obj->cap->manage_terms),
            );
        }

        return $call->ok(array('post_types' => $types, 'taxonomies' => $taxonomies), 'فهرست انواع محتوا');
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Site', 'register'));
