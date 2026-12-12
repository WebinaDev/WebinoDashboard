<?php
/**
 * iShop MCP authentication.
 *
 * Keys look like `ishop_mcp_<48 hex>`. Only a SHA-256 hash is stored; the 8 hex
 * characters after the prefix are kept in clear for lookup. Keys carry 192 bits
 * of randomness, so a fast hash is sufficient and does not depend on WP salts
 * (which security plugins sometimes rotate).
 *
 * The REST permission_callback is the source of truth. The determine_current_user
 * / rest_authentication_errors hooks only exist so third-party "REST for logged-in
 * users only" guards see the key's user on the MCP route.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Auth {

    const PREFIX          = 'ishop_mcp_';
    const RAW_PATTERN     = '/^ishop_mcp_([a-f0-9]{48})$/';
    const MAX_FAILURES    = 10;
    const FAILURE_WINDOW  = 600;

    /** @var array|null ['key' => object, 'via' => 'header'|'url', 'mode' => string] */
    private static $current = null;

    /** @var array raw key => validated row|WP_Error (per-request memo) */
    private static $memo = array();

    public static function init() {
        add_filter('determine_current_user', array(__CLASS__, 'determine_current_user'), 25);
        add_filter('rest_authentication_errors', array(__CLASS__, 'rest_authentication_early'), 1);
    }

    /* ------------------------------------------------------------- key material */

    /** @return array{raw: string, prefix: string, hash: string} */
    public static function generate() {
        $hex = bin2hex(random_bytes(24));
        $raw = self::PREFIX . $hex;

        return array(
            'raw'    => $raw,
            'prefix' => substr($hex, 0, 8),
            'hash'   => self::hash($raw),
        );
    }

    public static function hash($raw) {
        return hash('sha256', (string) $raw);
    }

    public static function display_prefix($row) {
        return self::PREFIX . $row->key_prefix . '…';
    }

    /* ---------------------------------------------------------- request parsing */

    /** Is the current HTTP request aimed at the MCP endpoint (any variant)? */
    public static function is_mcp_request() {
        $route_re = '#^/' . preg_quote(ISHOP_MCP_NS . ISHOP_MCP_ROUTE, '#') . '(?:/u/[^/?]+)?/?$#';

        if (isset($_GET['rest_route'])) {
            $route = '/' . ltrim((string) wp_unslash($_GET['rest_route']), '/');
            if (preg_match($route_re, $route)) {
                return true;
            }
        }

        if (empty($_SERVER['REQUEST_URI'])) {
            return false;
        }

        $path   = (string) wp_parse_url((string) wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH);
        $prefix = '/' . trim(rest_get_url_prefix(), '/');
        $pos    = strpos($path, $prefix . '/');
        if (false === $pos) {
            return false;
        }

        return (bool) preg_match($route_re, substr($path, $pos + strlen($prefix)));
    }

    private static function header_value($name) {
        $server_key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if (!empty($_SERVER[$server_key])) {
            return trim((string) wp_unslash($_SERVER[$server_key]));
        }
        if ('authorization' === strtolower($name)) {
            if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
                return trim((string) wp_unslash($_SERVER['REDIRECT_HTTP_AUTHORIZATION']));
            }
            if (function_exists('getallheaders')) {
                foreach ((array) getallheaders() as $k => $v) {
                    if ('authorization' === strtolower($k)) {
                        return trim((string) $v);
                    }
                }
            }
        }

        return '';
    }

    /**
     * Find the raw key in the request: Authorization Bearer → X-Ishop-Mcp-Key → URL.
     *
     * @return array{0: string, 1: string} [raw, via]
     */
    public static function extract_raw_key($request = null) {
        $auth = self::header_value('Authorization');
        if ($auth && preg_match('/^Bearer\s+(\S+)$/i', $auth, $m)) {
            return array($m[1], 'header');
        }

        $custom = self::header_value('X-Ishop-Mcp-Key');
        if ($custom) {
            return array($custom, 'header');
        }

        if ($request instanceof WP_REST_Request && $request->get_param('key')) {
            return array((string) $request->get_param('key'), 'url');
        }

        $source = isset($_GET['rest_route']) ? (string) wp_unslash($_GET['rest_route']) : (isset($_SERVER['REQUEST_URI']) ? (string) wp_unslash($_SERVER['REQUEST_URI']) : '');
        if ($source && preg_match('#/' . preg_quote(ISHOP_MCP_NS . ISHOP_MCP_ROUTE, '#') . '/u/(ishop_mcp_[a-f0-9]{48})#', $source, $m)) {
            return array($m[1], 'url');
        }

        return array('', '');
    }

    /* -------------------------------------------------------------- validation */

    /**
     * Resolve and validate a raw key.
     *
     * @return object|WP_Error key row
     */
    public static function resolve($raw, $via) {
        $memo_key = $via . '|' . $raw;
        if (isset(self::$memo[$memo_key])) {
            return self::$memo[$memo_key];
        }

        $result = self::resolve_uncached($raw, $via);
        self::$memo[$memo_key] = $result;

        return $result;
    }

    private static function resolve_uncached($raw, $via) {
        if (!ishop_MCP_Store::ready()) {
            return self::error('ishop_mcp_not_ready', 'MCP storage is not installed yet.', 503);
        }
        if (!preg_match(self::RAW_PATTERN, (string) $raw, $m)) {
            return self::error('ishop_mcp_invalid_key', 'Invalid MCP key format.', 401);
        }

        $row = ishop_MCP_Store::get_key_by_prefix(substr($m[1], 0, 8));
        if (!$row || !hash_equals((string) $row->key_hash, self::hash($raw))) {
            return self::error('ishop_mcp_invalid_key', 'Invalid MCP key.', 401);
        }
        if (!empty($row->revoked_at)) {
            return self::error('ishop_mcp_key_revoked', 'This MCP key has been revoked.', 401);
        }
        if (!empty($row->expires_at) && strtotime($row->expires_at . ' UTC') < time()) {
            return self::error('ishop_mcp_key_expired', 'This MCP key has expired.', 401);
        }
        if ('url' === $via && empty($row->allow_url)) {
            return self::error('ishop_mcp_url_key_disabled', 'This key may only be sent in a request header.', 401);
        }
        if ('url' === $via && 'full' === $row->mode) {
            return self::error('ishop_mcp_url_key_full', 'Full-access keys can never be used in a URL.', 401);
        }

        $user = get_userdata((int) $row->user_id);
        if (!$user || !user_can($user, 'edit_posts')) {
            return self::error('ishop_mcp_user_invalid', 'The user bound to this key no longer exists or lacks permissions.', 401);
        }

        if ('full' === $row->mode) {
            if (!ishop_MCP_Settings::get('full_mode_enabled')) {
                return self::error('ishop_mcp_full_disabled', 'Full-access mode is disabled by the site administrator.', 403);
            }
            if (!user_can($user, 'manage_options') || empty($row->expires_at)) {
                return self::error('ishop_mcp_full_invalid', 'This full-access key is not valid.', 403);
            }
        }

        return $row;
    }

    private static function error($code, $message, $status) {
        return new WP_Error($code, $message, array('status' => $status));
    }

    /** Effective mode: URL keys are capped at `normal`. */
    public static function effective_mode($row, $via) {
        $mode = in_array($row->mode, array('read', 'normal', 'full'), true) ? $row->mode : 'read';
        if ('url' === $via && 'full' === $mode) {
            $mode = 'normal';
        }

        return $mode;
    }

    /* --------------------------------------------------------- network guards */

    public static function client_ip() {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) wp_unslash($_SERVER['REMOTE_ADDR']) : '';

        /**
         * Sites behind a trusted reverse proxy/CDN may resolve the real client IP here.
         */
        $ip = (string) apply_filters('ishop_mcp_client_ip', $ip);

        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
    }

    public static function ip_allowed($ip) {
        $list = trim((string) ishop_MCP_Settings::get('ip_allowlist'));
        if ('' === $list) {
            return true;
        }
        foreach (preg_split('/\R/', $list) as $rule) {
            $rule = trim($rule);
            if ('' !== $rule && self::ip_matches($ip, $rule)) {
                return true;
            }
        }

        return false;
    }

    private static function ip_matches($ip, $rule) {
        if (false === strpos($rule, '/')) {
            return $ip === $rule;
        }
        list($subnet, $bits) = explode('/', $rule, 2);
        $ip_bin  = @inet_pton($ip);
        $net_bin = @inet_pton($subnet);
        if (false === $ip_bin || false === $net_bin || strlen($ip_bin) !== strlen($net_bin)) {
            return false;
        }
        $bits = (int) $bits;
        $max  = strlen($ip_bin) * 8;
        if ($bits < 0 || $bits > $max) {
            return false;
        }
        $bytes = intdiv($bits, 8);
        $rem   = $bits % 8;
        if (substr($ip_bin, 0, $bytes) !== substr($net_bin, 0, $bytes)) {
            return false;
        }
        if (0 === $rem) {
            return true;
        }
        $mask = chr((0xFF << (8 - $rem)) & 0xFF);

        return ($ip_bin[$bytes] & $mask) === ($net_bin[$bytes] & $mask);
    }

    /** DNS-rebinding / browser protection: an Origin header must be the site itself or allow-listed. */
    public static function origin_allowed() {
        $origin = self::header_value('Origin');
        if ('' === $origin || 'null' === strtolower($origin)) {
            return '' === $origin;
        }
        $origin = untrailingslashit(strtolower($origin));

        $home  = wp_parse_url(home_url());
        $site  = strtolower($home['scheme'] . '://' . $home['host'] . (isset($home['port']) ? ':' . $home['port'] : ''));
        if ($origin === $site) {
            return true;
        }

        $list = trim((string) ishop_MCP_Settings::get('allowed_origins'));
        foreach (preg_split('/\R/', $list) as $allowed) {
            $allowed = trim($allowed);
            if ('*' === $allowed || ('' !== $allowed && $allowed === $origin)) {
                return true;
            }
        }

        return false;
    }

    private static function failure_key($ip) {
        return 'ishop_mcp_fail_' . md5((string) $ip);
    }

    public static function too_many_failures($ip) {
        return (int) get_transient(self::failure_key($ip)) >= self::MAX_FAILURES;
    }

    public static function record_failure($ip) {
        $key = self::failure_key($ip);
        set_transient($key, (int) get_transient($key) + 1, self::FAILURE_WINDOW);
    }

    /* ------------------------------------------------------------------- hooks */

    public static function determine_current_user($user_id) {
        if (!ishop_mcp_is_active() || !self::is_mcp_request()) {
            return $user_id;
        }
        list($raw, $via) = self::extract_raw_key();
        if ('' === $raw) {
            return $user_id;
        }
        $row = self::resolve($raw, $via);

        return is_wp_error($row) ? $user_id : (int) $row->user_id;
    }

    public static function rest_authentication_early($result) {
        if (!ishop_mcp_is_active() || !self::is_mcp_request()) {
            return $result;
        }
        list($raw, $via) = self::extract_raw_key();
        if ('' !== $raw) {
            $row = self::resolve($raw, $via);
            if (!is_wp_error($row)) {
                wp_set_current_user((int) $row->user_id);
            }
        }

        return $result;
    }

    /**
     * REST permission_callback for the MCP routes. Never trusts cookies.
     *
     * @return true|WP_Error
     */
    public static function permission_callback($request) {
        self::$current = null;

        if (!ishop_mcp_is_active()) {
            return self::error('ishop_mcp_disabled', 'MCP is disabled on this site.', 404);
        }

        $ip = self::client_ip();
        if (!self::ip_allowed($ip)) {
            return self::error('ishop_mcp_ip_blocked', 'Your IP address is not allowed to use MCP on this site.', 403);
        }
        if (!self::origin_allowed()) {
            return self::error('ishop_mcp_origin_blocked', 'Request origin is not allowed.', 403);
        }
        if (self::too_many_failures($ip)) {
            return self::error('ishop_mcp_locked', 'Too many failed authentication attempts. Try again later.', 429);
        }

        list($raw, $via) = self::extract_raw_key($request);
        if ('' === $raw) {
            self::record_failure($ip);

            return self::error('ishop_mcp_no_key', 'Missing MCP key. Send "Authorization: Bearer <key>".', 401);
        }

        $row = self::resolve($raw, $via);
        if (is_wp_error($row)) {
            self::record_failure($ip);

            return $row;
        }

        wp_set_current_user((int) $row->user_id);
        self::$current = array(
            'key'  => $row,
            'via'  => $via,
            'mode' => self::effective_mode($row, $via),
            'ip'   => $ip,
        );
        ishop_MCP_Store::touch_key($row->id, $ip);

        return true;
    }

    /** @return array|null */
    public static function current() {
        return self::$current;
    }

    /** Used by the approval runner to impersonate the requesting key. */
    public static function set_current($ctx) {
        self::$current = $ctx;
    }
}
