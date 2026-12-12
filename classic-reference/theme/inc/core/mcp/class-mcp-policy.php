<?php
/**
 * iShop MCP policy: what a key may do, and whether an action runs, waits for
 * admin approval, or is refused.
 *
 * Action classes (most severe wins):
 *   blocked     never allowed (e.g. the eval()'d custom PHP option)
 *   dangerous   full mode only (permanent delete, author change)
 *   destructive normal → approval queue, full → run within the hourly budget
 *   bulk        normal → approval queue, full → run within the hourly budget
 *   secret      normal → approval queue, full → run
 *   code        normal → approval queue, full → run only if allowed in settings
 *   publish     normal → run or approval (setting), full → run
 *   write       normal/full → run
 *   read        everyone
 */

defined('ABSPATH') || exit;

class ishop_MCP_Policy {

    const RUN   = 'run';
    const QUEUE = 'queue';
    const DENY  = 'deny';

    private static $mode_rank = array('read' => 1, 'normal' => 2, 'full' => 3);

    private static $severity = array(
        'read'        => 0,
        'write'       => 1,
        'publish'     => 2,
        'code'        => 3,
        'secret'      => 3,
        'bulk'        => 4,
        'destructive' => 5,
        'dangerous'   => 6,
        'blocked'     => 7,
    );

    public static function mode_allows($mode, $min_mode) {
        $have = isset(self::$mode_rank[$mode]) ? self::$mode_rank[$mode] : 0;
        $need = isset(self::$mode_rank[$min_mode]) ? self::$mode_rank[$min_mode] : 99;

        return $have >= $need;
    }

    public static function mode_label($mode) {
        $labels = array('read' => 'فقط خواندنی', 'normal' => 'عادی (امن)', 'full' => 'دسترسی کامل');

        return isset($labels[$mode]) ? $labels[$mode] : $mode;
    }

    public static function class_label($class) {
        $labels = array(
            'read'        => 'خواندن',
            'write'       => 'ویرایش',
            'publish'     => 'انتشار',
            'code'        => 'تغییر کد سفارشی',
            'secret'      => 'تغییر اطلاعات محرمانه',
            'bulk'        => 'ویرایش گروهی',
            'destructive' => 'عملیات حساس/حذف',
            'dangerous'   => 'عملیات خطرناک',
            'blocked'     => 'مسدود',
        );

        return isset($labels[$class]) ? $labels[$class] : $class;
    }

    /**
     * Decide one action class for a mode.
     *
     * @return string run|queue|deny
     */
    public static function decide_class($class, $mode, $approved = false) {
        if ('read' === $class) {
            return self::RUN;
        }
        if ('blocked' === $class || 'read' === $mode) {
            return self::DENY;
        }

        $decision = self::DENY;
        switch ($class) {
            case 'write':
                $decision = self::RUN;
                break;
            case 'publish':
                $decision = ('full' === $mode || 'allow' === ishop_MCP_Settings::get('normal_publish_policy')) ? self::RUN : self::QUEUE;
                break;
            case 'secret':
            case 'destructive':
            case 'bulk':
                $decision = 'full' === $mode ? self::RUN : self::QUEUE;
                break;
            case 'code':
                $decision = ('full' === $mode && ishop_MCP_Settings::get('allow_code_fields_in_full')) ? self::RUN : self::QUEUE;
                break;
            case 'dangerous':
                $decision = 'full' === $mode ? self::RUN : self::DENY;
                break;
        }

        if (self::QUEUE === $decision && $approved) {
            $decision = self::RUN;
        }

        return $decision;
    }

    /**
     * Combine several classes: any deny → deny, any queue → queue, else run.
     *
     * @param string[] $classes
     * @return array{decision: string, classes: string[], top: string}
     */
    public static function decide(array $classes, $mode, $approved = false) {
        $classes  = array_values(array_unique($classes ? $classes : array('read')));
        $decision = self::RUN;
        $top      = 'read';
        foreach ($classes as $class) {
            $d = self::decide_class($class, $mode, $approved);
            if (self::DENY === $d) {
                $decision = self::DENY;
            } elseif (self::QUEUE === $d && self::DENY !== $decision) {
                $decision = self::QUEUE;
            }
            if (self::severity($class) > self::severity($top)) {
                $top = $class;
            }
        }

        return array('decision' => $decision, 'classes' => $classes, 'top' => $top);
    }

    public static function severity($class) {
        return isset(self::$severity[$class]) ? self::$severity[$class] : 0;
    }

    /** Classes that consume the full-mode hourly budget. */
    public static function is_budgeted($class) {
        return in_array($class, array('destructive', 'bulk', 'dangerous'), true);
    }

    /* ---------------------------------------------------------------- scope */

    /** Post types usable by the current key (global setting ∩ key override). */
    public static function allowed_post_types($key = null) {
        $global = (array) ishop_MCP_Settings::get('allowed_post_types');
        $deny   = ishop_MCP_Settings::post_type_denylist();
        $types  = array();
        foreach ($global as $type) {
            if (post_type_exists($type) && !in_array($type, $deny, true)) {
                $types[] = $type;
            }
        }

        if ($key && !empty($key->post_types)) {
            $override = json_decode($key->post_types, true);
            if (is_array($override) && $override) {
                $types = array_values(array_intersect($types, $override));
            }
        }

        return $types;
    }

    public static function post_type_allowed($type, $key = null) {
        return in_array($type, self::allowed_post_types($key), true);
    }

    public static function allowed_taxonomies() {
        $out = array();
        foreach ((array) ishop_MCP_Settings::get('allowed_taxonomies') as $tax) {
            if (taxonomy_exists($tax) && !in_array($tax, ishop_MCP_Settings::taxonomy_denylist(), true)) {
                $out[] = $tax;
            }
        }

        return $out;
    }

    public static function taxonomy_allowed($tax) {
        return in_array($tax, self::allowed_taxonomies(), true);
    }

    /** Pages whose breakage takes the store down (front, blog, shop, cart, checkout...). */
    public static function critical_page_ids() {
        $ids = array(
            (int) get_option('page_on_front'),
            (int) get_option('page_for_posts'),
            (int) get_option('wp_page_for_privacy_policy'),
        );
        if (function_exists('wc_get_page_id')) {
            foreach (array('shop', 'cart', 'checkout', 'myaccount', 'terms') as $page) {
                $ids[] = (int) wc_get_page_id($page);
            }
        }

        return array_values(array_filter(array_unique($ids), function ($id) {
            return $id > 0;
        }));
    }

    public static function is_critical_post($post_id) {
        return in_array((int) $post_id, self::critical_page_ids(), true);
    }

    /** Remaining destructive units this hour for a key in full mode. */
    public static function budget_left($key_id) {
        $budget = (int) ishop_MCP_Settings::get('destructive_budget_per_hour');

        return max(0, $budget - ishop_MCP_Store::sum_recent_destructive_units($key_id, HOUR_IN_SECONDS));
    }

    /* ------------------------------------------------------- theme options */

    const BLOCKED_OPTION_IDS = array('options_advance_php');
    const CODE_OPTION_IDS    = array('options_advance_head', 'options_advance_footer', 'options_advance_css', 'options_advance_js');
    const NON_DATA_TYPES     = array('raw', 'info', 'divide', 'section', 'callback', 'js_button', 'import_export', 'custom_fonts');
    const SECRET_PATTERN     = '/(api_?key|secret|token|password|merchant_id|terminal_id|client_id|client_username|_username$|_api_custom_url|_api_custom_parameters)/i';

    /**
     * Classify one Redux field.
     *
     * @return string blocked|code|secret|normal
     */
    public static function classify_option($id, array $field, array $section = array()) {
        $type = isset($field['type']) ? $field['type'] : '';

        if (in_array($id, self::BLOCKED_OPTION_IDS, true)
            || in_array($type, self::NON_DATA_TYPES, true)
            || !empty($field['callback'])
            || 0 === strpos($id, 'ishop_mcp')
        ) {
            return 'blocked';
        }

        // Hidden sections (e.g. white-label when ISHOP_HIDE_WHITE_LABEL is set) are off-limits.
        if (!empty($section['hidden'])) {
            return 'blocked';
        }

        if (in_array($id, self::CODE_OPTION_IDS, true) || 'ace_editor' === $type) {
            return 'code';
        }

        if ('password' === $type || (in_array($type, array('text', 'textarea', 'multi_text'), true) && preg_match(self::SECRET_PATTERN, $id))) {
            return 'secret';
        }

        return 'normal';
    }

    /** Map an option class to a policy action class. */
    public static function option_action_class($option_class) {
        switch ($option_class) {
            case 'blocked':
                return 'blocked';
            case 'code':
                return 'code';
            case 'secret':
                return 'secret';
            default:
                return 'write';
        }
    }

    /** "yes" | "approval" | "no" for a field in a mode (used in schema output). */
    public static function option_writability($option_class, $mode) {
        if ('read_write' !== ishop_MCP_Settings::get('options_access')) {
            return 'no';
        }
        $d = self::decide_class(self::option_action_class($option_class), $mode);

        return self::RUN === $d ? 'yes' : (self::QUEUE === $d ? 'approval' : 'no');
    }
}
