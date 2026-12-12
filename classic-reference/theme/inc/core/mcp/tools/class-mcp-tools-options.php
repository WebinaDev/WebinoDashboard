<?php
/**
 * MCP tools: iShop theme options (the Redux `ishop_option` row).
 *
 * Redux validation and its "saved" hooks do not run for programmatic writes, so
 * every value is validated here against the Redux field definition, then
 * `redux/options/ishop_option/saved` is fired so dependent features (page-cache
 * .htaccess rules, CSS cache) refresh exactly like a save from the panel.
 * The PHP guard and club filters on `pre_update_option_ishop_option` still run.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Options {

    const OPT      = 'ishop_option';
    const MAX_KEYS = 50;

    private static $map = null;

    public static function available($ctx = array()) {
        return class_exists('Redux') && 'off' !== ishop_MCP_Settings::get('options_access');
    }

    public static function writable($ctx = array()) {
        return class_exists('Redux') && 'read_write' === ishop_MCP_Settings::get('options_access');
    }

    public static function register() {
        ishop_MCP_Tools::register(array(
            'name'        => 'list_option_sections',
            'title'       => 'List theme option sections',
            'description' => 'Sections of the iShop theme options panel ("iShop Hub"), with field counts. Use get_options_schema on a section to see its fields.',
            'schema'      => ishop_MCP_Tools::object_schema(array()),
            'min_mode'    => 'read',
            'cap'         => 'manage_options',
            'available'   => array(__CLASS__, 'available'),
            'handler'     => array(__CLASS__, 'list_sections'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'search_options',
            'title'       => 'Search theme options',
            'description' => 'Find theme options by keyword (Persian or English) in their id, title or help text. Returns matches with section, type and current value.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'query' => array('type' => 'string', 'minLength' => 2),
                'limit' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 50, 'default' => 20),
            ), array('query')),
            'min_mode'    => 'read',
            'cap'         => 'manage_options',
            'available'   => array(__CLASS__, 'available'),
            'handler'     => array(__CLASS__, 'search_options'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'get_options_schema',
            'title'       => 'Theme option fields of a section',
            'description' => 'Field definitions of one theme-options section: id, type, title, help, allowed values, min/max, default, dependencies and whether this key may write it ("yes", "approval" or "no").',
            'schema'      => ishop_MCP_Tools::object_schema(array('section' => array('type' => 'string')), array('section')),
            'min_mode'    => 'read',
            'cap'         => 'manage_options',
            'available'   => array(__CLASS__, 'available'),
            'handler'     => array(__CLASS__, 'get_schema'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'get_options',
            'title'       => 'Read theme options',
            'description' => 'Current values (defaults applied) of the given option ids or of a whole section. Secrets are masked.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'keys'    => array('type' => 'array', 'items' => array('type' => 'string'), 'maxItems' => 100),
                'section' => array('type' => 'string'),
            )),
            'min_mode'    => 'read',
            'cap'         => 'manage_options',
            'available'   => array(__CLASS__, 'available'),
            'handler'     => array(__CLASS__, 'get_options'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'update_options',
            'title'       => 'Update theme options',
            'description' => 'Change up to 50 theme options at once ({"option_id": value}). Values are validated against the field type (switch "1"/"0", select keys, colors, numbers in range, media by attachment id, repeater as a list of row objects, sorter as {group: [keys]}). Secret and custom-code options need admin approval in normal mode. Use dry_run first.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'values'  => array('type' => 'object', 'minProperties' => 1, 'additionalProperties' => true),
                'dry_run' => ishop_MCP_Tools::dry_run_prop(),
            ), array('values')),
            'min_mode'    => 'normal',
            'cap'         => 'manage_options',
            'available'   => array(__CLASS__, 'writable'),
            'handler'     => array(__CLASS__, 'update_options'),
            'revert'      => array(__CLASS__, 'revert_update_options'),
        ));
    }

    /* ---------------------------------------------------------- field map */

    public static function map() {
        if (null !== self::$map) {
            return self::$map;
        }
        $fields   = isset(Redux::$fields[self::OPT]) ? (array) Redux::$fields[self::OPT] : array();
        $sections = isset(Redux::$sections[self::OPT]) ? (array) Redux::$sections[self::OPT] : array();

        $map = array('sections' => array(), 'fields' => array());
        foreach ($sections as $sid => $section) {
            $map['sections'][$sid] = array(
                'id'     => $sid,
                'title'  => self::plain(isset($section['title']) ? $section['title'] : $sid),
                'hidden' => !empty($section['hidden']),
                'fields' => array(),
            );
        }
        foreach ($fields as $id => $field) {
            if (!isset($field['id']) || !isset($field['type'])) {
                continue;
            }
            $sid     = isset($field['section_id']) ? $field['section_id'] : '';
            $section = isset($sections[$sid]) ? $sections[$sid] : array();
            $section['id'] = $sid;

            $field['_class']   = ishop_MCP_Policy::classify_option($id, $field, $section);
            $field['_section'] = $sid;
            $map['fields'][$id] = $field;
            if (isset($map['sections'][$sid]) && 'blocked' !== $field['_class']) {
                $map['sections'][$sid]['fields'][] = $id;
            }
        }

        self::$map = $map;

        return $map;
    }

    private static function plain($text) {
        return trim(html_entity_decode(wp_strip_all_tags((string) $text), ENT_QUOTES, 'UTF-8'));
    }

    private static function stored() {
        $opts = get_option(self::OPT, array());

        return is_array($opts) ? $opts : array();
    }

    /** Allowed values for select-like fields, or null when free/unknown. */
    private static function field_options(array $f) {
        if (!empty($f['options']) && is_array($f['options']) && 'sorter' !== $f['type']) {
            $out = array();
            foreach ($f['options'] as $k => $label) {
                if (is_array($label)) {
                    $label = isset($label['alt']) ? $label['alt'] : (isset($label['title']) ? $label['title'] : $k);
                }
                $out[(string) $k] = self::plain($label);
            }

            return $out;
        }
        if (empty($f['data'])) {
            return null;
        }

        $args = isset($f['args']) && is_array($f['args']) ? $f['args'] : array();
        $out  = array();
        switch ($f['data']) {
            case 'page':
            case 'pages':
                foreach (get_pages(array('number' => 500)) as $p) {
                    $out[(string) $p->ID] = $p->post_title;
                }
                break;
            case 'category':
            case 'categories':
                foreach (get_categories(array('hide_empty' => false, 'number' => 500)) as $t) {
                    $out[(string) $t->term_id] = $t->name;
                }
                break;
            case 'term':
            case 'terms':
                $terms = get_terms(array_merge(array('hide_empty' => false, 'number' => 500), $args));
                if (!is_wp_error($terms)) {
                    foreach ($terms as $t) {
                        $out[(string) $t->term_id] = $t->name;
                    }
                }
                break;
            case 'taxonomy':
            case 'taxonomies':
                foreach (get_taxonomies($args, 'objects') as $name => $t) {
                    $out[$name] = $t->labels->name;
                }
                break;
            case 'post_type':
            case 'post_types':
                foreach (get_post_types(array_merge(array('public' => true), $args), 'objects') as $name => $t) {
                    $out[$name] = $t->labels->name;
                }
                break;
            case 'menu':
            case 'menus':
                foreach (wp_get_nav_menus() as $m) {
                    $out[(string) $m->term_id] = $m->name;
                }
                break;
            case 'role':
            case 'roles':
                $out = wp_roles()->get_names();
                break;
            default:
                return null;
        }

        return $out;
    }

    /** Value as the AI sees it: defaults applied, repeaters as rows, sorter as key lists, secrets masked. */
    private static function present(array $f, array $opts) {
        $id  = $f['id'];
        $raw = array_key_exists($id, $opts) ? $opts[$id] : (isset($f['default']) ? $f['default'] : null);

        if ('secret' === $f['_class']) {
            return array('is_set' => '' !== (string) (is_array($raw) ? implode('', $raw) : $raw), 'masked' => ishop_mcp_mask_secret(is_array($raw) ? implode(',', $raw) : $raw));
        }
        if ('repeater' === $f['type']) {
            return self::repeater_rows($f, $opts);
        }
        if ('sorter' === $f['type'] && is_array($raw)) {
            $out = array();
            foreach ($raw as $group => $items) {
                $out[$group] = array_values(array_diff(array_keys((array) $items), array('placebo')));
            }

            return $out;
        }

        return $raw;
    }

    private static function repeater_rows(array $f, array $opts) {
        $grouped = !empty($f['group_values']);
        $store   = $grouped ? (isset($opts[$f['id']]) && is_array($opts[$f['id']]) ? $opts[$f['id']] : array()) : $opts;
        $meta    = $grouped ? (isset($store['redux_repeater_data']) ? (array) $store['redux_repeater_data'] : array()) : (isset($opts[$f['id']]['redux_repeater_data']) ? (array) $opts[$f['id']]['redux_repeater_data'] : array());
        $rows    = array();
        $count   = count($meta);
        $subs    = isset($f['fields']) ? (array) $f['fields'] : array();

        for ($i = 0; $i < $count; $i++) {
            $row = array();
            foreach ($subs as $sub) {
                if (empty($sub['id'])) {
                    continue;
                }
                $vals = isset($store[$sub['id']]) && is_array($store[$sub['id']]) ? $store[$sub['id']] : array();
                $row[$sub['id']] = array_key_exists($i, $vals) ? $vals[$i] : (isset($sub['default']) ? $sub['default'] : '');
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private static function field_schema(array $f, $mode) {
        $out = array(
            'id'       => $f['id'],
            'type'     => $f['type'],
            'title'    => self::plain(isset($f['title']) ? $f['title'] : ''),
            'help'     => wp_html_excerpt(self::plain(trim((isset($f['subtitle']) ? $f['subtitle'] : '') . ' ' . (isset($f['desc']) ? $f['desc'] : ''))), 300, '…'),
            'class'    => $f['_class'],
            'writable' => ishop_MCP_Policy::option_writability($f['_class'], $mode),
        );
        if ('secret' !== $f['_class'] && isset($f['default'])) {
            $out['default'] = $f['default'];
        }
        $options = self::field_options($f);
        if (null !== $options) {
            $out['options'] = $options ? $options : new stdClass();
        }
        if (!empty($f['multi'])) {
            $out['multi'] = true;
        }
        foreach (array('min', 'max', 'step', 'limit') as $k) {
            if (isset($f[$k])) {
                $out[$k] = $f[$k];
            }
        }
        if (!empty($f['required'])) {
            $out['depends_on'] = $f['required'];
        }
        if ('sorter' === $f['type'] && !empty($f['options'])) {
            $groups = array();
            foreach ((array) $f['options'] as $group => $items) {
                $groups[$group] = array_map(array(__CLASS__, 'plain'), (array) $items);
            }
            $out['groups'] = $groups;
            $out['format'] = '{"group": ["item_key", ...]} — every item exactly once';
        }
        if ('repeater' === $f['type']) {
            $out['row_fields'] = array();
            foreach ((array) (isset($f['fields']) ? $f['fields'] : array()) as $sub) {
                if (empty($sub['id']) || empty($sub['type'])) {
                    continue;
                }
                $sub_out = array('id' => $sub['id'], 'type' => $sub['type'], 'title' => self::plain(isset($sub['title']) ? $sub['title'] : ''));
                $sub_opts = self::field_options($sub);
                if (null !== $sub_opts) {
                    $sub_out['options'] = $sub_opts ? $sub_opts : new stdClass();
                }
                $out['row_fields'][] = $sub_out;
            }
            $out['format'] = 'list of row objects {row_field_id: value}; the whole list is replaced';
        }
        if ('media' === $f['type']) {
            $out['format'] = 'attachment id (integer) or {"id": 123}; empty string clears';
        }
        if (in_array($f['type'], array('typography', 'background'), true)) {
            $base = isset($f['default']) && is_array($f['default']) ? $f['default'] : array();
            $out['keys'] = array_keys($base);
        }

        return $out;
    }

    /* ---------------------------------------------------------- read tools */

    public static function list_sections($args, ishop_MCP_Call $call) {
        $map = self::map();
        $out = array();
        foreach ($map['sections'] as $section) {
            if ($section['hidden'] || !$section['fields']) {
                continue;
            }
            $out[] = array('id' => $section['id'], 'title' => $section['title'], 'fields' => count($section['fields']));
        }

        return $call->ok(array('sections' => $out), 'فهرست بخش‌های تنظیمات قالب');
    }

    public static function search_options($args, ishop_MCP_Call $call) {
        $map   = self::map();
        $opts  = self::stored();
        $query = mb_strtolower(trim($args['query']));
        $limit = isset($args['limit']) ? (int) $args['limit'] : 20;
        $hits  = array();

        foreach ($map['fields'] as $id => $f) {
            if ('blocked' === $f['_class']) {
                continue;
            }
            $hay = mb_strtolower($id . ' ' . self::plain(isset($f['title']) ? $f['title'] : '') . ' ' . self::plain(isset($f['subtitle']) ? $f['subtitle'] : '') . ' ' . self::plain(isset($f['desc']) ? $f['desc'] : ''));
            if (false === mb_strpos($hay, $query)) {
                continue;
            }
            $section = isset($map['sections'][$f['_section']]) ? $map['sections'][$f['_section']] : array('id' => $f['_section'], 'title' => '');
            $hits[]  = array(
                'id'       => $id,
                'type'     => $f['type'],
                'title'    => self::plain(isset($f['title']) ? $f['title'] : ''),
                'section'  => array('id' => $section['id'], 'title' => $section['title']),
                'class'    => $f['_class'],
                'writable' => ishop_MCP_Policy::option_writability($f['_class'], $call->mode()),
                'value'    => self::present($f, $opts),
            );
            if (count($hits) >= $limit) {
                break;
            }
        }

        return $call->ok(array('matches' => $hits, 'count' => count($hits)), sprintf('جستجوی تنظیمات «%s»', $args['query']));
    }

    public static function get_schema($args, ishop_MCP_Call $call) {
        $map = self::map();
        $sid = (string) $args['section'];
        if (!isset($map['sections'][$sid]) || $map['sections'][$sid]['hidden']) {
            return $call->error('Unknown section. Call list_option_sections.', 'unknown_section');
        }
        $fields = array();
        foreach ($map['sections'][$sid]['fields'] as $id) {
            $fields[] = self::field_schema($map['fields'][$id], $call->mode());
        }

        return $call->ok(array('section' => array('id' => $sid, 'title' => $map['sections'][$sid]['title']), 'fields' => $fields), sprintf('ساختار بخش %s', $map['sections'][$sid]['title']));
    }

    public static function get_options($args, ishop_MCP_Call $call) {
        $map  = self::map();
        $opts = self::stored();
        $ids  = array();

        if (!empty($args['section'])) {
            if (!isset($map['sections'][$args['section']]) || $map['sections'][$args['section']]['hidden']) {
                return $call->error('Unknown section. Call list_option_sections.', 'unknown_section');
            }
            $ids = $map['sections'][$args['section']]['fields'];
        }
        if (!empty($args['keys'])) {
            $ids = array_merge($ids, $args['keys']);
        }
        if (!$ids) {
            return $call->error('Send "keys" and/or "section".', 'invalid_arguments');
        }

        $values  = array();
        $unknown = array();
        foreach (array_unique($ids) as $id) {
            if (!isset($map['fields'][$id]) || 'blocked' === $map['fields'][$id]['_class']) {
                $unknown[] = $id;
                continue;
            }
            $values[$id] = self::present($map['fields'][$id], $opts);
        }

        $data = array('values' => $values ? $values : new stdClass());
        if ($unknown) {
            $data['unknown_or_blocked'] = $unknown;
        }

        return $call->ok($data, 'خواندن تنظیمات قالب');
    }

    /* ---------------------------------------------------------- validation */

    /**
     * Normalize one value for a field.
     *
     * @return array|WP_Error option_key => stored value (non-grouped repeaters write several keys)
     */
    private static function normalize(array $f, $value, array $opts, ishop_MCP_Call $call) {
        $id   = $f['id'];
        $type = $f['type'];

        if ('repeater' === $type) {
            return self::normalize_repeater($f, $value, $opts, $call);
        }

        $v = self::normalize_scalar_field($f, $value, array_key_exists($id, $opts) ? $opts[$id] : (isset($f['default']) ? $f['default'] : null), $call);

        return is_wp_error($v) ? $v : array($id => $v);
    }

    private static function normalize_scalar_field(array $f, $value, $current, ishop_MCP_Call $call) {
        $id    = $f['id'];
        $type  = $f['type'];
        $class = isset($f['_class']) ? $f['_class'] : 'normal';

        if ('code' === $class) {
            if (!is_string($value)) {
                return new WP_Error('invalid_value', sprintf('%s must be a string of code.', $id));
            }

            return $value;
        }
        if ('secret' === $class) {
            if (is_array($value)) {
                return array_map('sanitize_text_field', array_map('strval', $value));
            }

            return trim(sanitize_text_field((string) $value));
        }

        switch ($type) {
            case 'switch':
            case 'checkbox':
                if (is_bool($value)) {
                    return $value ? '1' : '0';
                }
                $s = strtolower(trim((string) $value));
                if (in_array($s, array('1', 'true', 'on', 'yes'), true)) {
                    return '1';
                }
                if (in_array($s, array('0', 'false', 'off', 'no', ''), true)) {
                    return '0';
                }

                return new WP_Error('invalid_value', sprintf('%s is a switch: send "1" or "0".', $id));

            case 'select':
            case 'radio':
            case 'button_set':
            case 'image_select':
            case 'select_image':
                $options = self::field_options($f);
                $multi   = !empty($f['multi']);
                $values  = $multi ? (array) $value : array($value);
                $clean   = array();
                foreach ($values as $item) {
                    if (!is_scalar($item)) {
                        return new WP_Error('invalid_value', sprintf('%s: values must be option keys.', $id));
                    }
                    $item = (string) $item;
                    if (null !== $options && !array_key_exists($item, $options) && !('' === $item && !$multi)) {
                        $label_match = array_search($item, $options, true);
                        if (false === $label_match) {
                            return new WP_Error('invalid_value', sprintf('%s: "%s" is not an allowed value. Allowed: %s', $id, $item, implode(', ', array_slice(array_keys($options), 0, 40))));
                        }
                        $item = (string) $label_match;
                    }
                    $clean[] = null === $options ? sanitize_text_field($item) : $item;
                }

                return $multi ? array_values(array_unique($clean)) : $clean[0];

            case 'slider':
            case 'spinner':
                if (!is_numeric($value)) {
                    return new WP_Error('invalid_value', sprintf('%s must be a number.', $id));
                }
                $num = 0 + $value;
                if (isset($f['min']) && $num < $f['min']) {
                    return new WP_Error('invalid_value', sprintf('%s must be ≥ %s.', $id, $f['min']));
                }
                if (isset($f['max']) && $num > $f['max']) {
                    return new WP_Error('invalid_value', sprintf('%s must be ≤ %s.', $id, $f['max']));
                }

                return (string) $num;

            case 'color':
            case 'color_rgba':
                $c = trim((string) $value);
                if ('' === $c || 'transparent' === $c || preg_match('/^#([0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $c) || preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/i', $c)) {
                    return $c;
                }

                return new WP_Error('invalid_value', sprintf('%s must be a hex color like #1e88e5 or rgba(...).', $id));

            case 'media':
                return self::normalize_media($id, $value, $call);

            case 'text':
            case 'date':
                if (is_array($value)) {
                    return new WP_Error('invalid_value', sprintf('%s must be text.', $id));
                }

                return wp_kses_post(trim((string) $value));

            case 'textarea':
            case 'editor':
                if (is_array($value)) {
                    return new WP_Error('invalid_value', sprintf('%s must be text.', $id));
                }

                return wp_kses_post((string) $value);

            case 'multi_text':
                $list = array();
                foreach ((array) $value as $item) {
                    if (!is_scalar($item)) {
                        return new WP_Error('invalid_value', sprintf('%s must be a list of strings.', $id));
                    }
                    $item = sanitize_text_field((string) $item);
                    if ('' !== $item) {
                        $list[] = $item;
                    }
                }

                return $list;

            case 'sorter':
                return self::normalize_sorter($f, $value);

            case 'typography':
            case 'background':
            case 'dimensions':
            case 'spacing':
            case 'border':
            case 'link_color':
                return self::normalize_shape($f, $value, $current, false);

            default:
                if ('full' !== $call->mode()) {
                    return new WP_Error('unsupported_type', sprintf('%s has field type "%s", which only a full-access key may change.', $id, $type));
                }

                return self::normalize_shape($f, $value, $current, true);
        }
    }

    private static function normalize_media($id, $value, ishop_MCP_Call $call) {
        $empty = array('url' => '', 'id' => '', 'height' => '', 'width' => '', 'thumbnail' => '');
        if ('' === $value || null === $value || 0 === $value || '0' === $value) {
            return $empty;
        }
        $att_id = 0;
        if (is_numeric($value)) {
            $att_id = (int) $value;
        } elseif (is_array($value) && !empty($value['id'])) {
            $att_id = (int) $value['id'];
        } elseif (is_array($value) && !empty($value['url'])) {
            $att_id = (int) attachment_url_to_postid((string) $value['url']);
            if (!$att_id) {
                if ('full' !== $call->mode() || !wp_http_validate_url((string) $value['url'])) {
                    return new WP_Error('invalid_value', sprintf('%s: the image must be in the media library (send its attachment id).', $id));
                }

                return array_merge($empty, array('url' => esc_url_raw((string) $value['url'])));
            }
        }
        if (!$att_id || 'attachment' !== get_post_type($att_id)) {
            return new WP_Error('invalid_value', sprintf('%s: attachment not found.', $id));
        }
        $meta = wp_get_attachment_metadata($att_id);

        return array(
            'url'       => (string) wp_get_attachment_url($att_id),
            'id'        => (string) $att_id,
            'height'    => isset($meta['height']) ? (string) $meta['height'] : '',
            'width'     => isset($meta['width']) ? (string) $meta['width'] : '',
            'thumbnail' => (string) wp_get_attachment_image_url($att_id, 'thumbnail'),
        );
    }

    private static function normalize_sorter(array $f, $value) {
        if (!is_array($value)) {
            return new WP_Error('invalid_value', sprintf('%s must be {"group": ["item", ...]}.', $f['id']));
        }
        $groups = isset($f['options']) && is_array($f['options']) ? $f['options'] : array();
        $labels = array();
        foreach ($groups as $items) {
            foreach ((array) $items as $k => $label) {
                if ('placebo' !== $k) {
                    $labels[$k] = $label;
                }
            }
        }

        $out  = array();
        $seen = array();
        foreach ($groups as $group => $unused) {
            $out[$group] = array('placebo' => 'placebo');
        }
        foreach ($value as $group => $items) {
            if (!array_key_exists($group, $groups)) {
                return new WP_Error('invalid_value', sprintf('%s: unknown group "%s". Groups: %s', $f['id'], $group, implode(', ', array_keys($groups))));
            }
            $keys = array();
            foreach ((array) $items as $k => $v) {
                $keys[] = is_int($k) ? (string) $v : (string) $k;
            }
            foreach ($keys as $key) {
                if ('placebo' === $key) {
                    continue;
                }
                if (!isset($labels[$key]) || isset($seen[$key])) {
                    return new WP_Error('invalid_value', sprintf('%s: item "%s" is unknown or repeated.', $f['id'], $key));
                }
                $seen[$key]          = true;
                $out[$group][$key]   = $labels[$key];
            }
        }
        $missing = array_diff(array_keys($labels), array_keys($seen));
        if ($missing) {
            return new WP_Error('invalid_value', sprintf('%s: every item must appear exactly once; missing: %s', $f['id'], implode(', ', $missing)));
        }

        return $out;
    }

    /** Composite values: same keys as the current/default value, scalar leaves sanitized. */
    private static function normalize_shape(array $f, $value, $current, $loose) {
        $base = is_array($current) ? $current : (isset($f['default']) && is_array($f['default']) ? $f['default'] : null);
        if (!is_array($value)) {
            if ($loose && !is_array($base) && is_scalar($value)) {
                return sanitize_text_field((string) $value);
            }

            return new WP_Error('invalid_value', sprintf('%s must be an object.', $f['id']));
        }
        if (null !== $base && !$loose) {
            $unknown = array_diff(array_keys($value), array_keys($base));
            if ($unknown) {
                return new WP_Error('invalid_value', sprintf('%s: unknown keys %s. Allowed: %s', $f['id'], implode(', ', $unknown), implode(', ', array_keys($base))));
            }
        }
        $out = is_array($base) ? $base : array();
        foreach ($value as $k => $v) {
            if (is_array($v)) {
                if (!$loose) {
                    return new WP_Error('invalid_value', sprintf('%s.%s must be a plain value.', $f['id'], $k));
                }
                $v = map_deep($v, 'sanitize_text_field');
            } elseif (is_bool($v) || is_int($v) || is_float($v)) {
                $v = (string) $v;
            } else {
                $v = sanitize_text_field((string) $v);
            }
            $out[$k] = $v;
        }

        return $out;
    }

    private static function normalize_repeater(array $f, $rows, array $opts, ishop_MCP_Call $call) {
        if (!is_array($rows) || (array() !== $rows && array_keys($rows) !== range(0, count($rows) - 1))) {
            return new WP_Error('invalid_value', sprintf('%s must be a list of row objects.', $f['id']));
        }
        $limit = isset($f['limit']) ? (int) $f['limit'] : 100;
        if (count($rows) > $limit) {
            return new WP_Error('invalid_value', sprintf('%s accepts at most %d rows.', $f['id'], $limit));
        }

        $subs = array();
        foreach ((array) (isset($f['fields']) ? $f['fields'] : array()) as $sub) {
            if (!empty($sub['id']) && !empty($sub['type'])) {
                $sub['_class'] = ishop_MCP_Policy::classify_option($sub['id'], $sub);
                if ('blocked' === $sub['_class']) {
                    continue;
                }
                $subs[$sub['id']] = $sub;
            }
        }

        $meta    = array();
        $columns = array();
        foreach ($subs as $sid => $sub) {
            $columns[$sid] = array();
        }

        foreach ($rows as $i => $row) {
            if (!is_array($row)) {
                return new WP_Error('invalid_value', sprintf('%s: row %d must be an object.', $f['id'], $i + 1));
            }
            $unknown = array_diff(array_keys($row), array_keys($subs));
            if ($unknown) {
                return new WP_Error('invalid_value', sprintf('%s row %d: unknown fields %s. Fields: %s', $f['id'], $i + 1, implode(', ', $unknown), implode(', ', array_keys($subs))));
            }
            $meta[] = array('title' => '');
            foreach ($subs as $sid => $sub) {
                if (array_key_exists($sid, $row)) {
                    $v = self::normalize_scalar_field($sub, $row[$sid], null, $call);
                    if (is_wp_error($v)) {
                        return new WP_Error('invalid_value', sprintf('%s row %d: %s', $f['id'], $i + 1, $v->get_error_message()));
                    }
                } else {
                    $v = isset($sub['default']) ? $sub['default'] : '';
                }
                $columns[$sid][] = $v;
            }
        }

        if (!empty($f['group_values'])) {
            return array($f['id'] => array_merge(array('redux_repeater_data' => $meta), $columns));
        }

        $out = array($f['id'] => array('redux_repeater_data' => $meta));
        foreach ($columns as $sid => $vals) {
            $out[$sid] = $vals;
        }

        return $out;
    }

    /* --------------------------------------------------------------- write */

    private static function display_value(array $f, $value) {
        if ('secret' === $f['_class']) {
            return ishop_mcp_mask_secret(is_array($value) ? implode(',', $value) : $value);
        }

        return $value;
    }

    public static function update_options($args, ishop_MCP_Call $call) {
        $map    = self::map();
        $opts   = self::stored();
        $values = (array) $args['values'];

        if (count($values) > self::MAX_KEYS) {
            return $call->error(sprintf('At most %d options per call.', self::MAX_KEYS), 'too_many');
        }

        $changes  = array();
        $before   = array();
        $owner    = array();
        $classes  = array('write');
        $reasons  = array();
        $errors   = array();

        foreach ($values as $id => $value) {
            $id = (string) $id;
            if (!isset($map['fields'][$id])) {
                $errors[] = sprintf('Unknown option "%s" (use search_options / get_options_schema).', $id);
                continue;
            }
            $f = $map['fields'][$id];
            if ('blocked' === $f['_class']) {
                $errors[] = sprintf('Option "%s" can never be changed through MCP.', $id);
                continue;
            }
            $writes = self::normalize($f, $value, $opts, $call);
            if (is_wp_error($writes)) {
                $errors[] = $writes->get_error_message();
                continue;
            }
            $changed = false;
            foreach ($writes as $key => $new) {
                $old = array_key_exists($key, $opts) ? $opts[$key] : null;
                if (!ishop_MCP_Content::same($old, $new)) {
                    $changes[$key] = $new;
                    $before[$key]  = $old;
                    $owner[$key]   = $id;
                    $changed       = true;
                }
            }
            if ($changed) {
                $classes[] = ishop_MCP_Policy::option_action_class($f['_class']);
                if ('secret' === $f['_class']) {
                    $reasons[] = 'تغییر اطلاعات محرمانه (' . $id . ')';
                } elseif ('code' === $f['_class']) {
                    $reasons[] = 'تغییر کد سفارشی (' . $id . ')';
                }
            }
        }

        if ($errors) {
            return $call->error(implode("\n", $errors), 'invalid_values', array('errors' => $errors));
        }
        if (!$changes) {
            return $call->ok(array('changed' => false, 'message' => 'Nothing to change: the values are identical.'), 'بدون تغییر');
        }

        $lines = array();
        foreach ($changes as $key => $new) {
            $f       = $map['fields'][$owner[$key]];
            $title   = self::plain(isset($f['title']) ? $f['title'] : $key);
            if ('code' === $f['_class']) {
                $lines[] = sprintf("%s (%s) — کد جدید:\n%s", $title, $key, (string) $new);
            } else {
                $lines[] = sprintf('%s (%s): «%s» → «%s»', $title, $key, ishop_MCP_Content::short(self::display_value($f, $before[$key]), 150), ishop_MCP_Content::short(self::display_value($f, $new), 150));
            }
        }
        $gate = $call->gate($classes, count($changes), "تغییر تنظیمات قالب:\n" . implode("\n", $lines), $reasons);
        if (true !== $gate) {
            return $gate;
        }

        if ($call->dry_run) {
            $diff = array();
            foreach ($changes as $key => $new) {
                $f          = $map['fields'][$owner[$key]];
                $diff[$key] = array('from' => self::display_value($f, $before[$key]), 'to' => self::display_value($f, $new));
            }

            return $call->dry(array('diff' => $diff), 'پیش‌نمایش تغییر تنظیمات قالب');
        }

        $new_opts = array_merge($opts, $changes);
        update_option(self::OPT, $new_opts);
        $stored = self::stored();
        self::fire_saved($stored, $before);

        $after = array();
        foreach (array_keys($changes) as $key) {
            $after[$key] = array_key_exists($key, $stored) ? $stored[$key] : null;
        }

        $call->record('option', 0, array('values' => $before), array('values' => $after), true);

        $result = array();
        foreach ($after as $key => $val) {
            $result[$key] = self::display_value($map['fields'][$owner[$key]], $val);
        }

        return $call->ok(array('changed' => array_keys($changes), 'values' => $result), sprintf('تغییر %d تنظیم قالب: %s', count($changes), implode('، ', array_keys($changes))));
    }

    /** Replay the Redux "saved" action so dependent features refresh. */
    private static function fire_saved(array $options, array $changed) {
        $level = ob_get_level();
        ob_start();
        try {
            do_action('redux/options/' . self::OPT . '/saved', $options, $changed);
        } catch (Throwable $e) {
            // A listener failing must not undo the saved options.
        }
        while (ob_get_level() > $level) {
            ob_end_clean();
        }
    }

    public static function revert_update_options($before, $after, $force) {
        if (!current_user_can('manage_options')) {
            return new WP_Error('forbidden', 'Not allowed to change theme options.');
        }
        $old  = isset($before['values']) ? (array) $before['values'] : array();
        $new  = isset($after['values']) ? (array) $after['values'] : array();
        $opts = self::stored();

        if (!$force) {
            foreach ($new as $key => $value) {
                $cur = array_key_exists($key, $opts) ? $opts[$key] : null;
                if (!ishop_MCP_Content::same($cur, $value)) {
                    return new WP_Error('conflict', sprintf('Option "%s" was changed again after this action.', $key));
                }
            }
        }

        $changed = array();
        foreach ($old as $key => $value) {
            if (in_array($key, ishop_MCP_Policy::BLOCKED_OPTION_IDS, true)) {
                continue;
            }
            $changed[$key] = array_key_exists($key, $opts) ? $opts[$key] : null;
            if (null === $value) {
                unset($opts[$key]);
            } else {
                $opts[$key] = $value;
            }
        }
        update_option(self::OPT, $opts);
        self::fire_saved(self::stored(), $changed);

        return sprintf('%d option(s) restored.', count($changed));
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Options', 'register'));
