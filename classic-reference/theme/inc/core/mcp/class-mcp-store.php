<?php
/**
 * iShop MCP storage: access keys, activity log and the approval queue.
 *
 * All timestamps are stored in GMT (`current_time('mysql', true)`).
 */

defined('ABSPATH') || exit;

class ishop_MCP_Store {

    const DB_VERSION_OPTION = 'ishop_mcp_db_version';

    public static function table($name) {
        global $wpdb;

        return $wpdb->prefix . 'ishop_mcp_' . $name;
    }

    public static function now() {
        return current_time('mysql', true);
    }

    public static function gmt_ago($seconds) {
        return gmdate('Y-m-d H:i:s', time() - (int) $seconds);
    }

    /** Version-gated install; only bumps the version once every table exists. */
    public static function install() {
        if (get_option(self::DB_VERSION_OPTION) === ISHOP_MCP_DB_VERSION) {
            return;
        }

        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        $keys     = self::table('keys');
        $log      = self::table('log');
        $requests = self::table('requests');

        $sql = array();

        $sql[] = "CREATE TABLE {$keys} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL DEFAULT '',
            user_id bigint(20) unsigned NOT NULL,
            mode varchar(10) NOT NULL DEFAULT 'read',
            key_prefix char(8) NOT NULL,
            key_hash char(64) NOT NULL,
            allow_url tinyint(1) NOT NULL DEFAULT 0,
            post_types text NULL,
            expires_at datetime NULL,
            last_used_at datetime NULL,
            last_ip varchar(45) NOT NULL DEFAULT '',
            use_count bigint(20) unsigned NOT NULL DEFAULT 0,
            is_test tinyint(1) NOT NULL DEFAULT 0,
            created_by bigint(20) unsigned NOT NULL DEFAULT 0,
            created_at datetime NOT NULL,
            revoked_at datetime NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY key_prefix (key_prefix),
            KEY user_id (user_id)
        ) {$charset_collate};";

        $sql[] = "CREATE TABLE {$log} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            key_id bigint(20) unsigned NOT NULL DEFAULT 0,
            user_id bigint(20) unsigned NOT NULL DEFAULT 0,
            actor_id bigint(20) unsigned NOT NULL DEFAULT 0,
            request_id bigint(20) unsigned NOT NULL DEFAULT 0,
            tool varchar(64) NOT NULL DEFAULT '',
            kind varchar(16) NOT NULL DEFAULT 'read',
            status varchar(16) NOT NULL DEFAULT 'ok',
            units int(10) unsigned NOT NULL DEFAULT 0,
            object_type varchar(32) NOT NULL DEFAULT '',
            object_id bigint(20) unsigned NOT NULL DEFAULT 0,
            summary varchar(255) NOT NULL DEFAULT '',
            args longtext NULL,
            before_state longtext NULL,
            after_state longtext NULL,
            revertible tinyint(1) NOT NULL DEFAULT 0,
            error varchar(500) NOT NULL DEFAULT '',
            ip varchar(45) NOT NULL DEFAULT '',
            duration_ms int(10) unsigned NOT NULL DEFAULT 0,
            created_at datetime NOT NULL,
            reverted_at datetime NULL,
            reverted_by bigint(20) unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (id),
            KEY key_created (key_id, created_at),
            KEY object (object_type, object_id),
            KEY created_at (created_at)
        ) {$charset_collate};";

        $sql[] = "CREATE TABLE {$requests} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            key_id bigint(20) unsigned NOT NULL DEFAULT 0,
            user_id bigint(20) unsigned NOT NULL DEFAULT 0,
            tool varchar(64) NOT NULL DEFAULT '',
            args longtext NULL,
            preview longtext NULL,
            reasons text NULL,
            status varchar(16) NOT NULL DEFAULT 'pending',
            result longtext NULL,
            created_at datetime NOT NULL,
            expires_at datetime NULL,
            decided_by bigint(20) unsigned NOT NULL DEFAULT 0,
            decided_at datetime NULL,
            PRIMARY KEY  (id),
            KEY status (status),
            KEY key_id (key_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        foreach ($sql as $statement) {
            dbDelta($statement);
        }

        foreach (array($keys, $log, $requests) as $table) {
            if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table)) !== $table) {
                return;
            }
        }

        update_option(self::DB_VERSION_OPTION, ISHOP_MCP_DB_VERSION, false);
    }

    /* ----------------------------------------------------------------- keys */

    public static function insert_key(array $data) {
        global $wpdb;
        $data['created_at'] = self::now();
        $ok = $wpdb->insert(self::table('keys'), $data);

        return $ok ? (int) $wpdb->insert_id : 0;
    }

    public static function get_key($id) {
        global $wpdb;

        return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . self::table('keys') . ' WHERE id = %d', (int) $id));
    }

    public static function get_key_by_prefix($prefix) {
        global $wpdb;

        return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . self::table('keys') . ' WHERE key_prefix = %s', (string) $prefix));
    }

    public static function list_keys() {
        global $wpdb;

        return $wpdb->get_results('SELECT * FROM ' . self::table('keys') . ' WHERE is_test = 0 ORDER BY revoked_at IS NULL DESC, id DESC');
    }

    public static function update_key($id, array $data) {
        global $wpdb;

        return false !== $wpdb->update(self::table('keys'), $data, array('id' => (int) $id));
    }

    public static function delete_key($id) {
        global $wpdb;

        return (bool) $wpdb->delete(self::table('keys'), array('id' => (int) $id));
    }

    public static function touch_key($id, $ip) {
        global $wpdb;
        $wpdb->query($wpdb->prepare(
            'UPDATE ' . self::table('keys') . ' SET last_used_at = %s, last_ip = %s, use_count = use_count + 1 WHERE id = %d',
            self::now(),
            substr((string) $ip, 0, 45),
            (int) $id
        ));
    }

    public static function count_active_keys() {
        global $wpdb;

        return (int) $wpdb->get_var($wpdb->prepare(
            'SELECT COUNT(*) FROM ' . self::table('keys') . ' WHERE is_test = 0 AND revoked_at IS NULL AND (expires_at IS NULL OR expires_at > %s)',
            self::now()
        ));
    }

    public static function delete_test_keys() {
        global $wpdb;
        $wpdb->query($wpdb->prepare('DELETE FROM ' . self::table('keys') . ' WHERE is_test = 1 AND created_at < %s', self::gmt_ago(120)));
    }

    /* ------------------------------------------------------------------ log */

    public static function insert_log(array $data) {
        global $wpdb;
        $data['created_at'] = self::now();
        $ok = $wpdb->insert(self::table('log'), $data);

        return $ok ? (int) $wpdb->insert_id : 0;
    }

    public static function get_log($id) {
        global $wpdb;

        return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . self::table('log') . ' WHERE id = %d', (int) $id));
    }

    public static function update_log($id, array $data) {
        global $wpdb;

        return false !== $wpdb->update(self::table('log'), $data, array('id' => (int) $id));
    }

    /**
     * @param array $filters key_id, tool, status, kind, object_type, object_id, from, to (GMT dates), search
     * @return array{rows: array, total: int}
     */
    public static function query_log(array $filters, $page = 1, $per_page = 50, $with_payload = false) {
        global $wpdb;
        $where = array('1=1');
        $vals  = array();

        foreach (array('key_id' => '%d', 'object_id' => '%d') as $col => $fmt) {
            if (!empty($filters[$col])) {
                $where[] = "{$col} = {$fmt}";
                $vals[]  = (int) $filters[$col];
            }
        }
        foreach (array('tool', 'status', 'kind', 'object_type') as $col) {
            if (!empty($filters[$col])) {
                $where[] = "{$col} = %s";
                $vals[]  = (string) $filters[$col];
            }
        }
        if (!empty($filters['from'])) {
            $where[] = 'created_at >= %s';
            $vals[]  = (string) $filters['from'];
        }
        if (!empty($filters['to'])) {
            $where[] = 'created_at <= %s';
            $vals[]  = (string) $filters['to'];
        }
        if (!empty($filters['search'])) {
            $where[] = 'summary LIKE %s';
            $vals[]  = '%' . $wpdb->esc_like((string) $filters['search']) . '%';
        }

        $cols     = $with_payload ? '*' : 'id, key_id, user_id, actor_id, request_id, tool, kind, status, units, object_type, object_id, summary, revertible, error, ip, duration_ms, created_at, reverted_at, reverted_by';
        $per_page = max(1, min(200, (int) $per_page));
        $offset   = (max(1, (int) $page) - 1) * $per_page;
        $sql_where = implode(' AND ', $where);
        $table     = self::table('log');

        $count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$sql_where}";
        $rows_sql  = "SELECT {$cols} FROM {$table} WHERE {$sql_where} ORDER BY id DESC LIMIT %d OFFSET %d";

        $total = (int) ($vals ? $wpdb->get_var($wpdb->prepare($count_sql, $vals)) : $wpdb->get_var($count_sql));
        $rows  = $wpdb->get_results($wpdb->prepare($rows_sql, array_merge($vals, array($per_page, $offset))));

        return array('rows' => $rows ? $rows : array(), 'total' => $total);
    }

    /** Tool calls by a key in the last N seconds (rate limit; DB-based so cache purges can't reset it). */
    public static function count_recent_calls($key_id, $seconds) {
        global $wpdb;

        return (int) $wpdb->get_var($wpdb->prepare(
            'SELECT COUNT(*) FROM ' . self::table('log') . ' WHERE key_id = %d AND created_at >= %s',
            (int) $key_id,
            self::gmt_ago($seconds)
        ));
    }

    /** Sum of destructive units executed by a key in the last N seconds (full-mode budget). */
    public static function sum_recent_destructive_units($key_id, $seconds) {
        global $wpdb;

        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COALESCE(SUM(units), 0) FROM " . self::table('log') . " WHERE key_id = %d AND kind = 'destructive' AND status = 'ok' AND created_at >= %s",
            (int) $key_id,
            self::gmt_ago($seconds)
        ));
    }

    public static function distinct_log_tools() {
        global $wpdb;

        return $wpdb->get_col('SELECT DISTINCT tool FROM ' . self::table('log') . ' ORDER BY tool ASC');
    }

    public static function purge_log($days) {
        global $wpdb;
        $wpdb->query($wpdb->prepare('DELETE FROM ' . self::table('log') . ' WHERE created_at < %s', self::gmt_ago(DAY_IN_SECONDS * (int) $days)));
    }

    /* ------------------------------------------------------------- requests */

    public static function insert_request(array $data) {
        global $wpdb;
        $data['created_at'] = self::now();
        $ok = $wpdb->insert(self::table('requests'), $data);

        return $ok ? (int) $wpdb->insert_id : 0;
    }

    public static function get_request($id) {
        global $wpdb;

        return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . self::table('requests') . ' WHERE id = %d', (int) $id));
    }

    public static function update_request($id, array $data) {
        global $wpdb;

        return false !== $wpdb->update(self::table('requests'), $data, array('id' => (int) $id));
    }

    /**
     * Atomically move a request out of `pending` so it can only be decided once.
     */
    public static function claim_request($id, $new_status, $user_id) {
        global $wpdb;
        $updated = $wpdb->query($wpdb->prepare(
            'UPDATE ' . self::table('requests') . " SET status = %s, decided_by = %d, decided_at = %s WHERE id = %d AND status = 'pending'",
            $new_status,
            (int) $user_id,
            self::now(),
            (int) $id
        ));

        return 1 === (int) $updated;
    }

    public static function list_requests($status = 'pending', $page = 1, $per_page = 30) {
        global $wpdb;
        $per_page = max(1, min(100, (int) $per_page));
        $offset   = (max(1, (int) $page) - 1) * $per_page;
        $table    = self::table('requests');

        if ('pending' === $status) {
            $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} WHERE status = 'pending' ORDER BY id ASC LIMIT %d OFFSET %d", $per_page, $offset));
            $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE status = 'pending'");
        } else {
            $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} WHERE status <> 'pending' ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset));
            $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE status <> 'pending'");
        }

        return array('rows' => $rows ? $rows : array(), 'total' => $total);
    }

    public static function count_pending_requests($key_id = 0) {
        global $wpdb;
        $table = self::table('requests');
        if ($key_id) {
            return (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE status = 'pending' AND key_id = %d", (int) $key_id));
        }

        return (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE status = 'pending'");
    }

    public static function expire_requests() {
        global $wpdb;
        $wpdb->query($wpdb->prepare(
            'UPDATE ' . self::table('requests') . " SET status = 'expired', decided_at = %s, args = NULL WHERE status = 'pending' AND expires_at IS NOT NULL AND expires_at < %s",
            self::now(),
            self::now()
        ));
    }

    public static function purge_requests($days) {
        global $wpdb;
        $wpdb->query($wpdb->prepare(
            'DELETE FROM ' . self::table('requests') . " WHERE status <> 'pending' AND created_at < %s",
            self::gmt_ago(DAY_IN_SECONDS * (int) $days)
        ));
    }

    /** Tables exist (install finished). Used to fail closed before first install. */
    public static function ready() {
        return get_option(self::DB_VERSION_OPTION) === ISHOP_MCP_DB_VERSION;
    }
}
