<?php
/**
 * MCP tools: activity log, approval-request status and undo.
 * Also hosts the shared revert dispatcher used by the admin page.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Activity {

    public static function register() {
        ishop_MCP_Tools::register(array(
            'name'        => 'get_activity_log',
            'title'       => 'My recent actions',
            'description' => 'Recent actions performed with THIS key (newest first), with status and log ids usable by revert_change.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array(
                'tool'   => array('type' => 'string'),
                'status' => array('type' => 'string', 'enum' => array('ok', 'error', 'denied', 'queued', 'dry_run')),
            ), ishop_MCP_Tools::paging_props(50, 20))),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'get_activity_log'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'get_request_status',
            'title'       => 'Approval request status',
            'description' => 'Status of approval requests created by this key: pending, approved (executed), rejected, expired or failed, with the execution result.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'ids' => array('type' => 'array', 'items' => array('type' => 'integer', 'minimum' => 1), 'minItems' => 1, 'maxItems' => 50),
            ), array('ids')),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'get_request_status'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'revert_change',
            'title'       => 'Undo one of my changes',
            'description' => 'Undo a change made with THIS key, by its activity-log id. Refused if the data was changed again afterwards (full-access keys may pass force=true).',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'log_id' => array('type' => 'integer', 'minimum' => 1),
                'force'  => array('type' => 'boolean', 'default' => false),
            ), array('log_id')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'revert_change'),
        ));
    }

    public static function get_activity_log($args, ishop_MCP_Call $call) {
        $filters = array('key_id' => $call->key_id());
        if (!empty($args['tool'])) {
            $filters['tool'] = $args['tool'];
        }
        if (!empty($args['status'])) {
            $filters['status'] = $args['status'];
        }
        $page   = isset($args['page']) ? (int) $args['page'] : 1;
        $result = ishop_MCP_Store::query_log($filters, $page, isset($args['per_page']) ? (int) $args['per_page'] : 20);

        $items = array();
        foreach ($result['rows'] as $row) {
            $items[] = array(
                'log_id'     => (int) $row->id,
                'tool'       => $row->tool,
                'status'     => $row->status,
                'kind'       => $row->kind,
                'summary'    => $row->summary,
                'object'     => $row->object_type ? $row->object_type . '#' . $row->object_id : null,
                'revertible' => (bool) $row->revertible && empty($row->reverted_at),
                'reverted'   => !empty($row->reverted_at),
                'request_id' => (int) $row->request_id ?: null,
                'error'      => $row->error ?: null,
                'time_utc'   => $row->created_at,
            );
        }

        return $call->ok(array('items' => $items, 'total' => $result['total'], 'page' => $page), 'مشاهده گزارش فعالیت');
    }

    public static function get_request_status($args, ishop_MCP_Call $call) {
        $out = array();
        foreach (array_unique($args['ids']) as $id) {
            $req = ishop_MCP_Store::get_request($id);
            if (!$req || (int) $req->key_id !== $call->key_id()) {
                $out[] = array('id' => (int) $id, 'status' => 'not_found');
                continue;
            }
            $result = $req->result ? json_decode($req->result, true) : null;
            $out[]  = array(
                'id'         => (int) $req->id,
                'tool'       => $req->tool,
                'status'     => $req->status,
                'created'    => $req->created_at . ' UTC',
                'decided'    => $req->decided_at ? $req->decided_at . ' UTC' : null,
                'expires'    => $req->expires_at ? $req->expires_at . ' UTC' : null,
                'result'     => $result,
            );
        }

        return $call->ok(array('requests' => $out), 'بررسی وضعیت درخواست‌ها');
    }

    public static function revert_change($args, ishop_MCP_Call $call) {
        $row = ishop_MCP_Store::get_log((int) $args['log_id']);
        if (!$row || (int) $row->key_id !== $call->key_id()) {
            return $call->error('Log entry not found for this key.', 'not_found');
        }
        $force = !empty($args['force']);
        if ($force && 'full' !== $call->mode()) {
            return $call->error('force=true needs a full-access key.', 'denied');
        }

        $gate = $call->gate(array('write'), 1, sprintf('بازگردانی تغییر #%d (%s)', $row->id, $row->summary));
        if (true !== $gate) {
            return $gate;
        }

        $res = self::revert($row, $force, get_current_user_id());
        if (is_wp_error($res)) {
            return $call->error($res->get_error_message(), $res->get_error_code());
        }
        $call->object_type = $row->object_type;
        $call->object_id   = (int) $row->object_id;

        return $call->ok(array('reverted_log_id' => (int) $row->id, 'message' => $res), sprintf('بازگردانی تغییر #%d', $row->id));
    }

    /**
     * Shared revert dispatcher (MCP tool + admin page).
     *
     * @return string|WP_Error success message
     */
    public static function revert($row, $force, $actor_id) {
        if (empty($row->revertible)) {
            return new WP_Error('not_revertible', 'This action cannot be reverted.');
        }
        if (!empty($row->reverted_at)) {
            return new WP_Error('already_reverted', 'This action was already reverted.');
        }
        if ('ok' !== $row->status) {
            return new WP_Error('not_revertible', 'Only successful actions can be reverted.');
        }

        $def = ishop_MCP_Tools::get($row->tool);
        if (!$def || empty($def['revert']) || !is_callable($def['revert'])) {
            return new WP_Error('not_revertible', 'This kind of action has no undo.');
        }

        $before = null === $row->before_state ? null : json_decode($row->before_state, true);
        $after  = null === $row->after_state ? null : json_decode($row->after_state, true);

        $level = ob_get_level();
        ob_start();
        try {
            $res = call_user_func($def['revert'], $before, $after, (bool) $force, (int) $row->object_id);
        } catch (Throwable $e) {
            $res = new WP_Error('failed', 'Revert failed: ' . wp_strip_all_tags($e->getMessage()));
        }
        while (ob_get_level() > $level) {
            ob_end_clean();
        }

        if (!is_wp_error($res)) {
            ishop_MCP_Store::update_log($row->id, array('reverted_at' => ishop_MCP_Store::now(), 'reverted_by' => (int) $actor_id));
        }

        return $res;
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Activity', 'register'));
