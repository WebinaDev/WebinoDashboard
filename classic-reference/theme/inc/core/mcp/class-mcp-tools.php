<?php
/**
 * iShop MCP tool registry and the shared call pipeline:
 *   availability → input schema → handler (handler calls $call->gate() for policy)
 *   → dry-run / approval queue / execute → activity log.
 */

defined('ABSPATH') || exit;

/**
 * Per-call context handed to every tool handler.
 */
class ishop_MCP_Call {

    public $def;
    public $args;
    public $ctx;
    public $dry_run = false;

    public $classes     = array();
    public $top_class   = 'read';
    public $units       = 0;
    public $status      = 'ok';
    public $summary     = '';
    public $object_type = '';
    public $object_id   = 0;
    public $before      = null;
    public $after       = null;
    public $revertible  = false;
    public $would_queue = false;
    public $request_id  = 0;

    public function __construct(array $def, array $args, array $ctx) {
        $this->def     = $def;
        $this->args    = $args;
        $this->ctx     = $ctx;
        $this->dry_run = !empty($args['dry_run']);
    }

    public function mode() {
        return isset($this->ctx['mode']) ? $this->ctx['mode'] : 'read';
    }

    public function key() {
        return isset($this->ctx['key']) ? $this->ctx['key'] : null;
    }

    public function key_id() {
        $key = $this->key();

        return $key ? (int) $key->id : 0;
    }

    public function approved() {
        return !empty($this->ctx['approved']);
    }

    /**
     * Apply policy for this call.
     *
     * @param string[] $classes  action classes involved
     * @param int      $units    items affected (budget accounting)
     * @param string   $preview  human readable (Persian) description for the approval queue
     * @param string[] $reasons  why approval is needed (Persian)
     * @return true|array true to proceed, or a finished tool result (denied / queued)
     */
    public function gate(array $classes, $units = 1, $preview = '', array $reasons = array()) {
        $verdict         = ishop_MCP_Policy::decide($classes, $this->mode(), $this->approved());
        $this->classes   = $verdict['classes'];
        $this->top_class = $verdict['top'];
        $this->units     = max(0, (int) $units);

        if (ishop_MCP_Policy::DENY === $verdict['decision']) {
            $labels = array();
            foreach ($verdict['classes'] as $class) {
                if (ishop_MCP_Policy::DENY === ishop_MCP_Policy::decide_class($class, $this->mode(), $this->approved())) {
                    $labels[] = $class;
                }
            }
            $this->status = 'denied';

            return $this->error(
                sprintf('Not allowed for a "%s" key: %s. This action needs a higher access mode or is blocked for safety.', $this->mode(), implode(', ', $labels)),
                'denied'
            );
        }

        if (ishop_MCP_Policy::QUEUE === $verdict['decision']) {
            if ($this->dry_run) {
                $this->would_queue = true;

                return true;
            }

            if (!$reasons) {
                foreach ($verdict['classes'] as $class) {
                    if (ishop_MCP_Policy::QUEUE === ishop_MCP_Policy::decide_class($class, $this->mode())) {
                        $reasons[] = ishop_MCP_Policy::class_label($class);
                    }
                }
            }

            $days = (int) ishop_MCP_Settings::get('request_expiry_days');
            $rid  = ishop_MCP_Store::insert_request(array(
                'key_id'     => $this->key_id(),
                'user_id'    => get_current_user_id(),
                'tool'       => $this->def['name'],
                'args'       => wp_json_encode($this->args, JSON_UNESCAPED_UNICODE),
                'preview'    => (string) $preview,
                'reasons'    => wp_json_encode(array_values(array_unique($reasons)), JSON_UNESCAPED_UNICODE),
                'status'     => 'pending',
                'expires_at' => gmdate('Y-m-d H:i:s', time() + DAY_IN_SECONDS * $days),
            ));

            if (!$rid) {
                return $this->error('Could not store the approval request.', 'internal');
            }

            $this->status     = 'queued';
            $this->request_id = $rid;
            if ('' === $this->summary) {
                $this->summary = wp_html_excerpt(wp_strip_all_tags((string) $preview), 200, '…');
            }
            ishop_mcp_notify_new_request($rid);

            return array(
                'is_error' => false,
                'status'   => 'queued',
                'data'     => array(
                    'status'     => 'pending_approval',
                    'request_id' => $rid,
                    'reasons'    => array_values(array_unique($reasons)),
                    'message'    => 'This action was NOT executed. It is waiting for the site administrator\'s approval. Check later with get_request_status; do not retry it.',
                ),
            );
        }

        if (!$this->dry_run && !$this->approved() && 'full' === $this->mode() && ishop_MCP_Policy::is_budgeted($this->top_class) && $this->units > 0) {
            $left = ishop_MCP_Policy::budget_left($this->key_id());
            if ($this->units > $left) {
                $this->status = 'denied';

                return $this->error(
                    sprintf('Hourly safety budget for destructive actions exceeded (%d left, %d requested). Wait or ask the admin to raise the limit.', $left, $this->units),
                    'budget_exceeded'
                );
            }
        }

        return true;
    }

    /** Record the object touched and its state (for the activity log and undo). */
    public function record($object_type, $object_id, $before, $after, $revertible = true) {
        $this->object_type = (string) $object_type;
        $this->object_id   = (int) $object_id;
        $this->before      = $before;
        $this->after       = $after;
        $this->revertible  = (bool) $revertible;

        return $this;
    }

    public function ok($data, $summary = '') {
        if ('' !== $summary) {
            $this->summary = $summary;
        }

        return array('is_error' => false, 'status' => 'ok', 'data' => $data);
    }

    /** Result for a dry run (nothing changed). */
    public function dry($data, $summary = '') {
        $this->status = 'dry_run';
        if ('' !== $summary) {
            $this->summary = $summary;
        }
        $data = array_merge(
            array(
                'dry_run'                 => true,
                'changed'                 => false,
                'would_require_approval'  => $this->would_queue,
            ),
            (array) $data
        );

        return array('is_error' => false, 'status' => 'dry_run', 'data' => $data);
    }

    public function error($message, $code = 'error', array $extra = array()) {
        if ('ok' === $this->status) {
            $this->status = 'denied' === $code ? 'denied' : 'error';
        }

        return array(
            'is_error' => true,
            'status'   => $this->status,
            'data'     => array_merge(array('error' => $code, 'message' => $message), $extra),
        );
    }
}

class ishop_MCP_Tools {

    private static $tools  = array();
    private static $booted = false;

    public static function register(array $def) {
        $def = array_merge(array(
            'title'       => '',
            'description' => '',
            'schema'      => array(),
            'min_mode'    => 'read',
            'cap'         => 'edit_posts',
            'available'   => null,
            'annotations' => array(),
        ), $def);

        self::$tools[$def['name']] = $def;
    }

    public static function boot() {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        /** Tool modules register themselves here. */
        do_action('ishop_mcp_register_tools');
    }

    public static function get($name) {
        self::boot();

        return isset(self::$tools[$name]) ? self::$tools[$name] : null;
    }

    public static function all() {
        self::boot();

        return self::$tools;
    }

    /** Can this tool be used with the current key/user right now? */
    public static function is_available(array $def, array $ctx) {
        if (!ishop_MCP_Policy::mode_allows(isset($ctx['mode']) ? $ctx['mode'] : 'read', $def['min_mode'])) {
            return false;
        }
        if (is_callable($def['cap'])) {
            if (!call_user_func($def['cap'], $ctx)) {
                return false;
            }
        } elseif ($def['cap'] && !current_user_can($def['cap'])) {
            return false;
        }
        if (is_callable($def['available']) && !call_user_func($def['available'], $ctx)) {
            return false;
        }

        return true;
    }

    public static function available_for(array $ctx) {
        $out = array();
        foreach (self::all() as $name => $def) {
            if (self::is_available($def, $ctx)) {
                $out[$name] = $def;
            }
        }

        return $out;
    }

    /** MCP `tools/list` entry. */
    public static function to_mcp(array $def) {
        $read_only   = 'read' === $def['min_mode'];
        $annotations = array_merge(array(
            'title'           => $def['title'],
            'readOnlyHint'    => $read_only,
            'destructiveHint' => false,
            'idempotentHint'  => $read_only,
            'openWorldHint'   => false,
        ), $def['annotations']);

        return array(
            'name'        => $def['name'],
            'title'       => $def['title'],
            'description' => $def['description'],
            'inputSchema' => self::json_schema($def['schema']),
            'annotations' => $annotations,
        );
    }

    /** Make sure empty `properties` maps encode as JSON objects, not arrays. */
    public static function json_schema($schema) {
        if (!is_array($schema)) {
            return $schema;
        }
        foreach ($schema as $k => $v) {
            if (('properties' === $k || 'patternProperties' === $k) && is_array($v)) {
                $props = array();
                foreach ($v as $pk => $pv) {
                    $props[$pk] = self::json_schema($pv);
                }
                $schema[$k] = $props ? $props : new stdClass();
            } elseif (is_array($v) && !in_array($k, array('required', 'enum', 'type'), true)) {
                $schema[$k] = self::json_schema($v);
            }
        }

        return $schema;
    }

    /* ---------------------------------------------------------- schema helpers */

    public static function object_schema(array $props, array $required = array()) {
        $schema = array(
            'type'                 => 'object',
            'properties'           => $props,
            'additionalProperties' => false,
        );
        if ($required) {
            $schema['required'] = $required;
        }

        return $schema;
    }

    public static function dry_run_prop() {
        return array(
            'type'        => 'boolean',
            'description' => 'Preview the change without applying it. Recommended before any write.',
            'default'     => false,
        );
    }

    public static function paging_props($max = 50, $default = 20) {
        return array(
            'page'     => array('type' => 'integer', 'minimum' => 1, 'default' => 1),
            'per_page' => array('type' => 'integer', 'minimum' => 1, 'maximum' => $max, 'default' => $default),
        );
    }

    /* ------------------------------------------------------------- the pipeline */

    /**
     * Execute a tool call.
     *
     * @return array{is_error: bool, status: string, data: array}
     */
    public static function call($name, array $args, array $ctx) {
        $def = self::get($name);
        if (!$def) {
            return array('is_error' => true, 'status' => 'error', 'data' => array('error' => 'unknown_tool', 'message' => 'Unknown tool: ' . $name));
        }

        $call  = new ishop_MCP_Call($def, $args, $ctx);
        $start = microtime(true);

        if (!self::is_available($def, $ctx)) {
            $call->status = 'denied';
            $result       = $call->error('This tool is not available for this key (access mode, user capability or site settings).', 'denied');
            self::log($call, $result, $start);

            return $result;
        }

        $schema = $def['schema'] ? $def['schema'] : self::object_schema(array());
        $valid  = rest_validate_value_from_schema($args, $schema, 'arguments');
        if (is_wp_error($valid)) {
            $result = $call->error('Invalid arguments: ' . $valid->get_error_message(), 'invalid_arguments');
            self::log($call, $result, $start);

            return $result;
        }
        $args = rest_sanitize_value_from_schema($args, $schema, 'arguments');
        if (is_wp_error($args)) {
            $result = $call->error('Invalid arguments: ' . $args->get_error_message(), 'invalid_arguments');
            self::log($call, $result, $start);

            return $result;
        }
        $call->args    = $args;
        $call->dry_run = !empty($args['dry_run']);

        $level = ob_get_level();
        ob_start();
        try {
            $result = call_user_func($def['handler'], $args, $call);
            if (!is_array($result) || !isset($result['data'])) {
                $result = $call->error('Tool returned no result.', 'internal');
            }
        } catch (Throwable $e) {
            $call->status = 'error';
            $result       = $call->error('The operation failed: ' . wp_strip_all_tags($e->getMessage()), 'exception');
        }
        while (ob_get_level() > $level) {
            ob_end_clean();
        }

        self::log($call, $result, $start);

        return $result;
    }

    private static function log(ishop_MCP_Call $call, array $result, $start) {
        $status = $call->status;
        if ('ok' === $status && !empty($result['is_error'])) {
            $status = 'error';
        }

        switch ($status) {
            case 'queued':
                $kind = 'queued';
                break;
            case 'denied':
                $kind = 'denied';
                break;
            case 'error':
                $kind = 'error';
                break;
            case 'dry_run':
                $kind = 'read';
                break;
            default:
                if ('read' === $call->top_class) {
                    $kind = 'read';
                } elseif (ishop_MCP_Policy::is_budgeted($call->top_class)) {
                    $kind = 'destructive';
                } else {
                    $kind = 'write';
                }
        }

        $before = null;
        $after  = null;
        $revertible = 0;
        if ('ok' === $status && in_array($kind, array('write', 'destructive'), true)) {
            $before = null === $call->before ? null : wp_json_encode($call->before, JSON_UNESCAPED_UNICODE);
            $after  = null === $call->after ? null : wp_json_encode($call->after, JSON_UNESCAPED_UNICODE);
            $revertible = $call->revertible ? 1 : 0;
            $limit = 4 * MB_IN_BYTES;
            if ((null !== $before && strlen($before) > $limit) || (null !== $after && strlen($after) > $limit)) {
                $before     = null;
                $after      = null;
                $revertible = 0;
            }
        }

        $summary = $call->summary;
        if ('' === $summary) {
            $summary = !empty($result['is_error']) && isset($result['data']['message']) ? $result['data']['message'] : $call->def['name'];
        }

        $args_json = wp_json_encode(self::redact($call->args), JSON_UNESCAPED_UNICODE);
        if (strlen((string) $args_json) > 65535) {
            $args_json = substr($args_json, 0, 65500) . '…[truncated]';
        }

        $ctx = $call->ctx;
        ishop_MCP_Store::insert_log(array(
            'key_id'       => $call->key_id(),
            'user_id'      => get_current_user_id(),
            'actor_id'     => isset($ctx['actor_id']) ? (int) $ctx['actor_id'] : 0,
            'request_id'   => isset($ctx['request_id']) ? (int) $ctx['request_id'] : (int) $call->request_id,
            'tool'         => substr($call->def['name'], 0, 64),
            'kind'         => $kind,
            'status'       => $status,
            'units'        => 'destructive' === $kind ? max(1, (int) $call->units) : (int) $call->units,
            'object_type'  => substr($call->object_type, 0, 32),
            'object_id'    => (int) $call->object_id,
            'summary'      => wp_html_excerpt((string) $summary, 250, '…'),
            'args'         => $args_json,
            'before_state' => $before,
            'after_state'  => $after,
            'revertible'   => $revertible,
            'error'        => !empty($result['is_error']) && isset($result['data']['message']) ? wp_html_excerpt((string) $result['data']['message'], 490, '…') : '',
            'ip'           => isset($ctx['ip']) ? (string) $ctx['ip'] : '',
            'duration_ms'  => (int) round((microtime(true) - $start) * 1000),
        ));
    }

    /** Mask secret-looking values and shorten huge strings before logging arguments. */
    public static function redact($value, $key = '') {
        if ('' !== $key && is_string($key) && preg_match(ishop_MCP_Policy::SECRET_PATTERN, $key) && !is_array($value)) {
            return ishop_mcp_mask_secret($value);
        }
        if (is_array($value)) {
            $out = array();
            foreach ($value as $k => $v) {
                $out[$k] = self::redact($v, is_string($k) ? $k : '');
            }

            return $out;
        }
        if (is_string($value) && strlen($value) > 5000) {
            return substr($value, 0, 5000) . '…[' . strlen($value) . ' bytes]';
        }

        return $value;
    }

    /**
     * Run an approved request as the key that asked for it.
     *
     * @return array tool result
     */
    public static function run_approved($request, $admin_id) {
        $key  = ishop_MCP_Store::get_key($request->key_id);
        $args = json_decode((string) $request->args, true);
        if (!is_array($args)) {
            $args = array();
        }
        unset($args['dry_run']);

        $user = get_userdata((int) $request->user_id);
        if (!$user) {
            return array('is_error' => true, 'status' => 'error', 'data' => array('error' => 'user_missing', 'message' => 'The requesting user no longer exists.'));
        }

        $mode = $key ? ($key->mode === 'full' ? 'full' : ($key->mode === 'normal' ? 'normal' : 'read')) : 'normal';
        if (!$key) {
            $key = (object) array('id' => (int) $request->key_id, 'post_types' => null, 'mode' => 'normal');
        }

        $prev_user = get_current_user_id();
        $prev_ctx  = ishop_MCP_Auth::current();

        $ctx = array(
            'key'        => $key,
            'via'        => 'approval',
            'mode'       => $mode,
            'ip'         => ishop_MCP_Auth::client_ip(),
            'approved'   => true,
            'request_id' => (int) $request->id,
            'actor_id'   => (int) $admin_id,
        );

        wp_set_current_user((int) $request->user_id);
        ishop_MCP_Auth::set_current($ctx);

        try {
            $result = self::call($request->tool, $args, $ctx);
        } finally {
            wp_set_current_user($prev_user);
            ishop_MCP_Auth::set_current($prev_ctx);
        }

        return $result;
    }
}
