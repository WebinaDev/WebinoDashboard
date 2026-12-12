<?php
/**
 * iShop MCP settings.
 *
 * Stored in a dedicated option (`ishop_mcp_settings`), deliberately NOT inside the
 * Redux `ishop_option` row: the AI can edit theme options through MCP, Redux
 * import/reset and the demo importer rewrite `ishop_option`, and none of those may
 * ever be able to change the rules that govern the AI itself.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Settings {

    const OPTION = 'ishop_mcp_settings';

    private static $cache = null;

    public static function defaults() {
        return array(
            'allowed_post_types'         => array('post', 'page', 'product'),
            'allowed_taxonomies'          => array('category', 'post_tag', 'product_cat', 'product_tag', 'product_brand'),
            'options_access'              => 'read_write',
            'full_mode_enabled'           => false,
            'full_key_max_days'           => 7,
            'allow_code_fields_in_full'   => false,
            'normal_publish_policy'       => 'allow',
            'bulk_approval_threshold'     => 10,
            'rate_limit_per_minute'       => 60,
            'destructive_budget_per_hour' => 20,
            'ip_allowlist'                => '',
            'allowed_origins'             => '',
            'log_retention_days'          => 90,
            'request_expiry_days'         => 7,
            'email_admin_on_request'      => false,
        );
    }

    public static function all() {
        if (null === self::$cache) {
            $stored = get_option(self::OPTION, array());
            if (!is_array($stored)) {
                $stored = array();
            }
            self::$cache = array_merge(self::defaults(), $stored);
        }

        return self::$cache;
    }

    public static function get($key) {
        $all = self::all();

        return array_key_exists($key, $all) ? $all[$key] : null;
    }

    /**
     * Master on/off switch: the "ishop_mcp_activity" switch in the hub (AI section),
     * off by default. Its id starts with "ishop_mcp", so MCP tools can never read or
     * change it (see ishop_MCP_Policy::classify_option).
     */
    public static function is_enabled() {
        return ishop_theme_util::get_bool_option('ishop_mcp_activity');
    }

    public static function hub_url() {
        return admin_url('admin.php?page=ishopoptions');
    }

    /**
     * Post types that can never be exposed (private customer data, internals).
     */
    public static function post_type_denylist() {
        return array(
            'attachment', 'revision', 'nav_menu_item', 'custom_css', 'customize_changeset', 'oembed_cache',
            'user_request', 'wp_block', 'wp_template', 'wp_template_part', 'wp_global_styles', 'wp_navigation',
            'wp_font_family', 'wp_font_face', 'shop_order', 'shop_order_refund', 'shop_order_placehold',
            'shop_coupon', 'shop_subscription', 'product_variation', 'ishop_support_ticket', 'scheduled-action',
        );
    }

    public static function taxonomy_denylist() {
        return array('nav_menu', 'link_category', 'post_format', 'product_type', 'product_visibility', 'wp_theme', 'wp_template_part_area', 'wp_pattern_category');
    }

    /** Post types an admin may enable for MCP. */
    public static function selectable_post_types() {
        $out  = array();
        $deny = self::post_type_denylist();
        foreach (get_post_types(array('show_ui' => true), 'objects') as $name => $pto) {
            if (in_array($name, $deny, true)) {
                continue;
            }
            $out[$name] = $pto->labels->name;
        }

        return $out;
    }

    /** Taxonomies an admin may enable for MCP. */
    public static function selectable_taxonomies() {
        $out  = array();
        $deny = self::taxonomy_denylist();
        foreach (get_taxonomies(array('show_ui' => true), 'objects') as $name => $tax) {
            if (in_array($name, $deny, true)) {
                continue;
            }
            $out[$name] = $tax->labels->name;
        }

        return $out;
    }

    public static function sanitize(array $input) {
        $d   = self::defaults();
        $out = array();

        $out['full_mode_enabled']         = !empty($input['full_mode_enabled']);
        $out['allow_code_fields_in_full'] = !empty($input['allow_code_fields_in_full']);
        $out['email_admin_on_request']    = !empty($input['email_admin_on_request']);

        $types = isset($input['allowed_post_types']) && is_array($input['allowed_post_types']) ? $input['allowed_post_types'] : array();
        $deny  = self::post_type_denylist();
        $out['allowed_post_types'] = array_values(array_unique(array_filter(array_map('sanitize_key', $types), function ($t) use ($deny) {
            return '' !== $t && !in_array($t, $deny, true);
        })));

        $taxes    = isset($input['allowed_taxonomies']) && is_array($input['allowed_taxonomies']) ? $input['allowed_taxonomies'] : array();
        $tax_deny = self::taxonomy_denylist();
        $out['allowed_taxonomies'] = array_values(array_unique(array_filter(array_map('sanitize_key', $taxes), function ($t) use ($tax_deny) {
            return '' !== $t && !in_array($t, $tax_deny, true);
        })));

        $access = isset($input['options_access']) ? sanitize_key($input['options_access']) : $d['options_access'];
        $out['options_access'] = in_array($access, array('read_write', 'read', 'off'), true) ? $access : $d['options_access'];

        $policy = isset($input['normal_publish_policy']) ? sanitize_key($input['normal_publish_policy']) : $d['normal_publish_policy'];
        $out['normal_publish_policy'] = in_array($policy, array('allow', 'approval'), true) ? $policy : $d['normal_publish_policy'];

        $ints = array(
            'full_key_max_days'           => array(1, 90),
            'bulk_approval_threshold'     => array(1, 100),
            'rate_limit_per_minute'       => array(5, 600),
            'destructive_budget_per_hour' => array(1, 500),
            'log_retention_days'          => array(7, 730),
            'request_expiry_days'         => array(1, 60),
        );
        foreach ($ints as $key => $range) {
            $val       = isset($input[$key]) ? (int) $input[$key] : (int) $d[$key];
            $out[$key] = max($range[0], min($range[1], $val));
        }

        $out['ip_allowlist']    = self::sanitize_lines(isset($input['ip_allowlist']) ? $input['ip_allowlist'] : '', 'ip');
        $out['allowed_origins'] = self::sanitize_lines(isset($input['allowed_origins']) ? $input['allowed_origins'] : '', 'origin');

        return $out;
    }

    private static function sanitize_lines($text, $kind) {
        $lines = preg_split('/[\r\n,]+/', (string) $text);
        $clean = array();
        foreach ($lines as $line) {
            $line = trim(sanitize_text_field($line));
            if ('' === $line) {
                continue;
            }
            if ('ip' === $kind && !preg_match('#^[0-9a-fA-F:.]+(/\d{1,3})?$#', $line)) {
                continue;
            }
            if ('origin' === $kind) {
                $line = untrailingslashit(strtolower($line));
                if ('*' !== $line && !preg_match('#^https?://[a-z0-9.\-]+(:\d+)?$#', $line)) {
                    continue;
                }
            }
            $clean[] = $line;
        }

        return implode("\n", array_unique($clean));
    }

    public static function save(array $input) {
        $clean = self::sanitize($input);
        update_option(self::OPTION, $clean, true);
        self::$cache = null;

        return $clean;
    }
}
