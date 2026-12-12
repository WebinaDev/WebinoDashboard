<?php
/**
 * iShop MCP admin page (ابزارهای آی شاپ → هوش مصنوعی MCP): connection, keys,
 * permissions, approval queue and activity log. Plus the status card shown in
 * the theme options hub.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Admin {

    const PAGE  = 'ishop-mcp';
    const NONCE = 'ishop_mcp_admin';

    private static $hook = '';

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'menu'), 21);
        add_action('admin_enqueue_scripts', array(__CLASS__, 'assets'));

        foreach (array('save_settings', 'create_key', 'revoke_key', 'delete_key', 'decide_request', 'revert', 'test_connection') as $action) {
            add_action('wp_ajax_ishop_mcp_' . $action, array(__CLASS__, 'ajax_' . $action));
        }
    }

    public static function url($tab = 'connect', array $args = array()) {
        return add_query_arg(array_merge(array('page' => self::PAGE, 'tab' => $tab), $args), admin_url('admin.php'));
    }

    public static function menu() {
        if (!ishop_mcp_license_ok() || !ishop_MCP_Settings::is_enabled()) {
            return;
        }
        $title   = 'هوش مصنوعی MCP (آزمایشی)';
        $pending = ishop_MCP_Store::ready() ? ishop_MCP_Store::count_pending_requests() : 0;
        if ($pending > 0) {
            $title .= ' <span class="awaiting-mod">' . (int) $pending . '</span>';
        }
        self::$hook = add_submenu_page('ishop-main-menu', 'مدیریت سایت با هوش مصنوعی - MCP (آزمایشی)', $title, 'manage_options', self::PAGE, array(__CLASS__, 'render'));
    }

    public static function assets($hook) {
        if (!self::$hook || $hook !== self::$hook) {
            return;
        }
        wp_enqueue_style('ishop-mcp-admin', theme_assets . '/css/mcp-admin.css', array('ishop-tools'), ishop_version);
        wp_enqueue_script('ishop-mcp-admin', theme_assets . '/js/mcp-admin.js', array('jquery', 'ishop-tools'), ishop_version, true);
        wp_localize_script('ishop-mcp-admin', 'ishopMcp', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce(self::NONCE),
        ));
    }

    /* ================================================================== AJAX */

    private static function guard() {
        if (!check_ajax_referer(self::NONCE, 'nonce', false)) {
            wp_send_json_error(array('message' => 'نشست شما منقضی شده است؛ صفحه را دوباره بارگذاری کنید.'), 403);
        }
        if (!current_user_can('manage_options') || !ishop_mcp_license_ok()) {
            wp_send_json_error(array('message' => 'دسترسی غیرمجاز.'), 403);
        }
        if (!ishop_MCP_Settings::is_enabled()) {
            wp_send_json_error(array('message' => 'MCP خاموش است. ابتدا آن را از هاب آی‌شاپ، بخش هوش مصنوعی فعال کنید.'), 403);
        }
        if (!ishop_MCP_Store::ready()) {
            wp_send_json_error(array('message' => 'جداول MCP هنوز ساخته نشده‌اند؛ صفحه را دوباره بارگذاری کنید.'), 500);
        }
    }

    public static function ajax_save_settings() {
        self::guard();
        $input = isset($_POST['settings']) && is_array($_POST['settings']) ? wp_unslash($_POST['settings']) : array();
        $saved = ishop_MCP_Settings::save($input);
        wp_send_json_success(array('message' => 'تنظیمات ذخیره شد.', 'settings' => $saved));
    }

    public static function ajax_create_key() {
        self::guard();
        $p = wp_unslash($_POST);

        $name = isset($p['name']) ? trim(sanitize_text_field($p['name'])) : '';
        if ('' === $name || mb_strlen($name) > 100) {
            wp_send_json_error(array('message' => 'یک نام (حداکثر ۱۰۰ نویسه) برای کلید وارد کنید.'));
        }

        $user_id = isset($p['user_id']) ? (int) $p['user_id'] : get_current_user_id();
        $user    = get_userdata($user_id);
        if (!$user || !user_can($user, 'edit_posts')) {
            wp_send_json_error(array('message' => 'کاربر انتخاب‌شده معتبر نیست یا دسترسی ویرایش ندارد.'));
        }

        $mode = isset($p['mode']) ? sanitize_key($p['mode']) : 'read';
        if (!in_array($mode, array('read', 'normal', 'full'), true)) {
            $mode = 'read';
        }

        $days = isset($p['expiry_days']) ? (int) $p['expiry_days'] : 30;
        $days = max(0, min(365, $days));
        if ('full' === $mode) {
            if (!ishop_MCP_Settings::get('full_mode_enabled')) {
                wp_send_json_error(array('message' => 'حالت دسترسی کامل در تب «دسترسی‌ها» غیرفعال است.'));
            }
            if (!user_can($user, 'manage_options')) {
                wp_send_json_error(array('message' => 'کلید دسترسی کامل فقط برای کاربران مدیر کل قابل ساخت است.'));
            }
            $max  = (int) ishop_MCP_Settings::get('full_key_max_days');
            $days = $days < 1 ? $max : min($days, $max);
        }

        $allow_url = !empty($p['allow_url']) && 'full' !== $mode;

        $types = array();
        if (!empty($p['post_types']) && is_array($p['post_types'])) {
            $types = array_values(array_intersect(array_map('sanitize_key', $p['post_types']), ishop_MCP_Policy::allowed_post_types()));
        }

        $material = ishop_MCP_Auth::generate();
        $id       = ishop_MCP_Store::insert_key(array(
            'name'       => $name,
            'user_id'    => $user->ID,
            'mode'       => $mode,
            'key_prefix' => $material['prefix'],
            'key_hash'   => $material['hash'],
            'allow_url'  => $allow_url ? 1 : 0,
            'post_types' => $types ? wp_json_encode($types) : null,
            'expires_at' => $days > 0 ? gmdate('Y-m-d H:i:s', time() + DAY_IN_SECONDS * $days) : null,
            'created_by' => get_current_user_id(),
        ));
        if (!$id) {
            wp_send_json_error(array('message' => 'ساخت کلید ناموفق بود.'));
        }

        wp_send_json_success(array(
            'message'  => 'کلید ساخته شد. این کلید فقط همین یک بار نمایش داده می‌شود؛ آن را در جای امن ذخیره کنید.',
            'key'      => $material['raw'],
            'snippets' => self::snippets($material['raw'], $allow_url),
        ));
    }

    public static function snippets($raw, $allow_url) {
        $url  = ishop_mcp_endpoint_url();
        $name = 'ishop';
        $json = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

        return array(
            'claude_code'    => sprintf('claude mcp add --transport http %s "%s" --header "Authorization: Bearer %s"', $name, $url, $raw),
            'cursor'         => wp_json_encode(array('mcpServers' => array($name => array('url' => $url, 'headers' => array('Authorization' => 'Bearer ' . $raw)))), $json),
            'vscode'         => wp_json_encode(array('servers' => array($name => array('type' => 'http', 'url' => $url, 'headers' => array('Authorization' => 'Bearer ' . $raw)))), $json),
            'claude_desktop' => wp_json_encode(array('mcpServers' => array($name => array(
                'command' => 'npx',
                'args'    => array('-y', 'mcp-remote', $url, '--header', 'Authorization:${AUTH_HEADER}'),
                'env'     => array('AUTH_HEADER' => 'Bearer ' . $raw),
            ))), $json),
            'url'            => $allow_url ? rest_url(ISHOP_MCP_NS . ISHOP_MCP_ROUTE . '/u/' . $raw) : '',
        );
    }

    public static function ajax_revoke_key() {
        self::guard();
        $id  = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $key = ishop_MCP_Store::get_key($id);
        if (!$key) {
            wp_send_json_error(array('message' => 'کلید پیدا نشد.'));
        }
        ishop_MCP_Store::update_key($id, array('revoked_at' => ishop_MCP_Store::now()));
        wp_send_json_success(array('message' => 'کلید باطل شد و دیگر کار نمی‌کند.'));
    }

    public static function ajax_delete_key() {
        self::guard();
        $id  = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $key = ishop_MCP_Store::get_key($id);
        if (!$key) {
            wp_send_json_error(array('message' => 'کلید پیدا نشد.'));
        }
        $expired = !empty($key->expires_at) && strtotime($key->expires_at . ' UTC') < time();
        if (empty($key->revoked_at) && !$expired) {
            wp_send_json_error(array('message' => 'ابتدا کلید را باطل کنید.'));
        }
        ishop_MCP_Store::delete_key($id);
        wp_send_json_success(array('message' => 'کلید حذف شد. گزارش فعالیت آن حفظ می‌شود.'));
    }

    public static function ajax_decide_request() {
        self::guard();
        $id       = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $decision = isset($_POST['decision']) ? sanitize_key($_POST['decision']) : '';
        $req      = ishop_MCP_Store::get_request($id);
        if (!$req || 'pending' !== $req->status) {
            wp_send_json_error(array('message' => 'این درخواست دیگر در انتظار تأیید نیست.'));
        }
        if (!empty($req->expires_at) && strtotime($req->expires_at . ' UTC') < time()) {
            ishop_MCP_Store::update_request($id, array('status' => 'expired', 'args' => null));
            wp_send_json_error(array('message' => 'این درخواست منقضی شده است.'));
        }

        $redacted = wp_json_encode(ishop_MCP_Tools::redact(json_decode((string) $req->args, true)), JSON_UNESCAPED_UNICODE);

        if ('reject' === $decision) {
            if (!ishop_MCP_Store::claim_request($id, 'rejected', get_current_user_id())) {
                wp_send_json_error(array('message' => 'این درخواست قبلاً بررسی شده است.'));
            }
            ishop_MCP_Store::update_request($id, array('args' => $redacted, 'result' => wp_json_encode(array('message' => 'Rejected by the site administrator.'))));
            wp_send_json_success(array('message' => 'درخواست رد شد.', 'status' => 'rejected'));
        }

        if ('approve' !== $decision) {
            wp_send_json_error(array('message' => 'تصمیم نامعتبر.'));
        }
        if (!ishop_MCP_Store::claim_request($id, 'approved', get_current_user_id())) {
            wp_send_json_error(array('message' => 'این درخواست قبلاً بررسی شده است.'));
        }

        $result = ishop_MCP_Tools::run_approved($req, get_current_user_id());
        $failed = !empty($result['is_error']) || (isset($result['status']) && 'queued' === $result['status']);
        ishop_MCP_Store::update_request($id, array(
            'status' => $failed ? 'failed' : 'approved',
            'args'   => $redacted,
            'result' => wp_json_encode(isset($result['data']) ? $result['data'] : array(), JSON_UNESCAPED_UNICODE),
        ));

        if ($failed) {
            $msg = isset($result['data']['message']) ? $result['data']['message'] : 'unknown error';
            wp_send_json_error(array('message' => 'تأیید شد اما اجرا ناموفق بود: ' . $msg, 'status' => 'failed'));
        }
        wp_send_json_success(array('message' => 'تأیید و اجرا شد.', 'status' => 'approved'));
    }

    public static function ajax_revert() {
        self::guard();
        $id    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $force = !empty($_POST['force']);
        $row   = ishop_MCP_Store::get_log($id);
        if (!$row) {
            wp_send_json_error(array('message' => 'رکورد پیدا نشد.'));
        }

        $res = ishop_MCP_Tools_Activity::revert($row, $force, get_current_user_id());
        if (is_wp_error($res)) {
            wp_send_json_error(array('message' => $res->get_error_message(), 'conflict' => 'conflict' === $res->get_error_code()));
        }

        ishop_MCP_Store::insert_log(array(
            'key_id'      => (int) $row->key_id,
            'user_id'     => get_current_user_id(),
            'actor_id'    => get_current_user_id(),
            'tool'        => 'admin_revert',
            'kind'        => 'revert',
            'status'      => 'ok',
            'object_type' => $row->object_type,
            'object_id'   => (int) $row->object_id,
            'summary'     => sprintf('بازگردانی رکورد #%d توسط مدیر: %s', $row->id, $row->summary),
            'ip'          => ishop_MCP_Auth::client_ip(),
        ));

        wp_send_json_success(array('message' => 'بازگردانی انجام شد: ' . $res));
    }

    public static function ajax_test_connection() {
        self::guard();

        $material = ishop_MCP_Auth::generate();
        $key_id   = ishop_MCP_Store::insert_key(array(
            'name'       => 'connection-test',
            'user_id'    => get_current_user_id(),
            'mode'       => 'read',
            'key_prefix' => $material['prefix'],
            'key_hash'   => $material['hash'],
            'is_test'    => 1,
            'expires_at' => gmdate('Y-m-d H:i:s', time() + 120),
            'created_by' => get_current_user_id(),
        ));

        $steps = array();
        $url   = ishop_mcp_endpoint_url();
        $body  = wp_json_encode(array('jsonrpc' => '2.0', 'id' => 1, 'method' => 'initialize', 'params' => array('protocolVersion' => '2025-06-18', 'capabilities' => new stdClass(), 'clientInfo' => array('name' => 'ishop-self-test', 'version' => '1'))));
        $base  = array(
            'timeout'   => 20,
            'sslverify' => apply_filters('https_local_ssl_verify', false),
            'body'      => $body,
        );

        $headers  = array('Content-Type' => 'application/json', 'Accept' => 'application/json, text/event-stream', 'Authorization' => 'Bearer ' . $material['raw']);
        $response = wp_remote_post($url, array_merge($base, array('headers' => $headers)));
        $code     = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);
        $json     = is_wp_error($response) ? null : json_decode(wp_remote_retrieve_body($response), true);
        $ok       = 200 === $code && isset($json['result']['protocolVersion']);
        $via      = 'Authorization';

        if (is_wp_error($response)) {
            $steps[] = array('ok' => false, 'text' => 'اتصال به endpoint ممکن نشد: ' . $response->get_error_message());
        } elseif (!$ok && 401 === $code) {
            unset($headers['Authorization']);
            $headers['X-Ishop-Mcp-Key'] = $material['raw'];
            $retry = wp_remote_post($url, array_merge($base, array('headers' => $headers)));
            $rjson = is_wp_error($retry) ? null : json_decode(wp_remote_retrieve_body($retry), true);
            if (!is_wp_error($retry) && 200 === (int) wp_remote_retrieve_response_code($retry) && isset($rjson['result']['protocolVersion'])) {
                $ok      = true;
                $json    = $rjson;
                $via     = 'X-Ishop-Mcp-Key';
                $steps[] = array('ok' => false, 'warn' => true, 'text' => 'سرور هدر Authorization را حذف می‌کند. کلاینت‌ها باید از هدر X-Ishop-Mcp-Key استفاده کنند، یا این خط را به .htaccess اضافه کنید: RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]');
            } else {
                $steps[] = array('ok' => false, 'text' => sprintf('احراز هویت ناموفق بود (HTTP %d). افزونه‌های امنیتی ممکن است REST API را مسدود کرده باشند.', $code));
            }
        } elseif (!$ok) {
            $steps[] = array('ok' => false, 'text' => sprintf('پاسخ نامعتبر از endpoint (HTTP %d). ممکن است افزونه امنیتی یا کش، مسیر wp-json را مسدود کرده باشد.', $code));
        }

        if ($ok) {
            $steps[] = array('ok' => true, 'text' => sprintf('اتصال برقرار شد (پروتکل %s، هدر %s).', $json['result']['protocolVersion'], $via));
            $headers2 = 'Authorization' === $via ? array('Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $material['raw']) : array('Content-Type' => 'application/json', 'X-Ishop-Mcp-Key' => $material['raw']);
            $list     = wp_remote_post($url, array_merge($base, array('headers' => $headers2, 'body' => wp_json_encode(array('jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/list')))));
            $ljson    = is_wp_error($list) ? null : json_decode(wp_remote_retrieve_body($list), true);
            if (isset($ljson['result']['tools'])) {
                $steps[] = array('ok' => true, 'text' => sprintf('فهرست ابزارها دریافت شد (%d ابزار برای کلید فقط‌خواندنی).', count($ljson['result']['tools'])));
            } else {
                $steps[] = array('ok' => false, 'text' => 'دریافت فهرست ابزارها ناموفق بود.');
            }
        }

        if ($key_id) {
            ishop_MCP_Store::delete_key($key_id);
        }

        wp_send_json_success(array('ok' => $ok, 'steps' => $steps));
    }

    /* =============================================================== render */

    public static function render() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $tabs = array(
            'connect'     => array('اتصال', 'plug'),
            'keys'        => array('کلیدها', 'key'),
            'permissions' => array('دسترسی‌ها', 'shield'),
            'approvals'   => array('درخواست‌های تأیید', 'check-circle'),
            'activity'    => array('گزارش فعالیت', 'activity'),
        );
        $tab = isset($_GET['tab']) && isset($tabs[$_GET['tab']]) ? sanitize_key($_GET['tab']) : 'connect';
        $pending = ishop_MCP_Store::ready() ? ishop_MCP_Store::count_pending_requests() : 0;

        ishop_tools_open('ishop-mcp', array(), 'ishop-mcp');
        ishop_tools_page_header('مدیریت سایت با هوش مصنوعی (MCP)', array(
            'icon'  => 'cpu',
            'desc'  => 'به ابزارهای هوش مصنوعی اجازه دهید محتوا، محصولات و تنظیمات قالب را با کنترل کامل شما مدیریت کنند.',
            'badge' => self::badge('آزمایشی', 'warn'),
        ));
        echo ishop_tools_notice('warning', 'این قابلیت آزمایشی است. پیشنهاد می‌شود ابتدا با کلید «فقط خواندنی» یا «عادی» شروع کنید و قبل از استفاده روی سایت اصلی، از سایت نسخه پشتیبان تهیه کنید.');
        if (!ishop_MCP_Store::ready()) {
            echo ishop_tools_notice('error', 'جداول MCP ساخته نشده‌اند. صفحه را دوباره بارگذاری کنید؛ اگر خطا ماند، دسترسی پایگاه‌داده را بررسی کنید.');
        }
        ?>
        <nav class="it-tabs" aria-label="بخش‌های MCP">
            <?php foreach ($tabs as $slug => $item) : ?>
                <a href="<?php echo esc_url(self::url($slug)); ?>" class="<?php echo $slug === $tab ? 'is-active' : ''; ?>"<?php echo $slug === $tab ? ' aria-current="page"' : ''; ?>>
                    <?php echo ishop_tools_icon($item[1], 18); // phpcs:ignore ?>
                    <?php echo esc_html($item[0]); ?>
                    <?php if ('approvals' === $slug && $pending) : ?><span class="it-count it-count--primary"><?php echo (int) $pending; ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php
        switch ($tab) {
            case 'keys':
                self::tab_keys();
                break;
            case 'permissions':
                self::tab_permissions();
                break;
            case 'approvals':
                self::tab_approvals();
                break;
            case 'activity':
                self::tab_activity();
                break;
            default:
                self::tab_connect();
        }
        ishop_tools_close();
    }

    private static function badge($text, $tone = 'muted') {
        $tones = array('ok' => 'success', 'warn' => 'warning', 'danger' => 'danger', 'info' => 'info', 'muted' => 'neutral');

        return ishop_tools_badge($text, isset($tones[$tone]) ? $tones[$tone] : 'neutral');
    }

    private static function mode_badge($mode) {
        $tones = array('read' => 'info', 'normal' => 'ok', 'full' => 'danger');

        return self::badge(ishop_MCP_Policy::mode_label($mode), isset($tones[$mode]) ? $tones[$mode] : 'muted');
    }

    private static function card_head($title, $icon, $tools = '') {
        return '<div class="it-card__head"><h2 class="it-card__title">' . ishop_tools_icon($icon, 18) . esc_html($title) . '</h2>'
            . ($tools ? '<div class="it-card__tools">' . $tools . '</div>' : '') . '</div>';
    }

    private static function copy_button($label, $attrs) {
        return ishop_tools_button($label, array('variant' => 'ghost', 'size' => 'sm', 'icon' => 'copy', 'class' => 'ishop-mcp-copy', 'attrs' => $attrs));
    }

    private static function tab_connect() {
        $active  = ishop_mcp_is_active();
        $keys    = ishop_MCP_Store::ready() ? ishop_MCP_Store::count_active_keys() : 0;
        $url     = ishop_mcp_endpoint_url();
        ?>
        <div class="it-grid">
            <div class="it-card">
                <?php echo self::card_head('وضعیت', 'activity'); // phpcs:ignore ?>
                <div class="it-card__body">
                    <ul class="it-dl">
                        <li class="it-dl__row"><span class="it-dl__label"><?php echo ishop_tools_icon('server', 16); ?>سرور MCP</span><span class="it-dl__value"><?php echo $active ? self::badge('فعال', 'ok') : self::badge('غیرفعال (بررسی لایسنس/جداول)', 'danger'); // phpcs:ignore ?></span></li>
                        <li class="it-dl__row"><span class="it-dl__label"><?php echo ishop_tools_icon('shield', 16); ?>لایسنس قالب</span><span class="it-dl__value"><?php echo ishop_mcp_license_ok() ? self::badge('معتبر', 'ok') : self::badge('نامعتبر', 'danger'); // phpcs:ignore ?></span></li>
                        <li class="it-dl__row"><span class="it-dl__label"><?php echo ishop_tools_icon('key', 16); ?>کلیدهای فعال</span><span class="it-dl__value"><?php echo (int) $keys; ?></span></li>
                        <li class="it-dl__row"><span class="it-dl__label"><?php echo ishop_tools_icon('alert', 16); ?>حالت دسترسی کامل</span><span class="it-dl__value"><?php echo ishop_MCP_Settings::get('full_mode_enabled') ? self::badge('مجاز', 'danger') : self::badge('غیرمجاز', 'muted'); // phpcs:ignore ?></span></li>
                    </ul>
                </div>
                <div class="it-card__foot">
                    <span class="it-muted it-small">خاموش/روشن کردن کل سیستم از هاب آی‌شاپ انجام می‌شود.</span>
                    <?php echo ishop_tools_button('هاب آی‌شاپ، بخش هوش مصنوعی', array('variant' => 'ghost', 'size' => 'sm', 'icon' => 'settings', 'href' => ishop_MCP_Settings::hub_url())); ?>
                </div>
            </div>

            <div class="it-card">
                <?php echo self::card_head('آدرس اتصال (Endpoint)', 'link-external'); // phpcs:ignore ?>
                <div class="it-card__body">
                    <div class="ishop-mcp-copy-row">
                        <code class="ishop-mcp-code" dir="ltr"><?php echo esc_html($url); ?></code>
                        <?php echo self::copy_button('کپی', 'data-copy="' . esc_attr($url) . '"'); // phpcs:ignore ?>
                    </div>
                    <p class="it-help">انتقال: Streamable HTTP · احراز هویت: <code dir="ltr">Authorization: Bearer &lt;key&gt;</code> (یا هدر <code dir="ltr">X-Ishop-Mcp-Key</code>)</p>
                    <div class="ishop-mcp-test-result"></div>
                </div>
                <div class="it-card__foot it-card__foot--end">
                    <?php echo ishop_tools_button('آزمایش اتصال', array('variant' => 'secondary', 'icon' => 'activity', 'class' => 'ishop-mcp-test', 'attrs' => $active ? '' : 'disabled')); ?>
                </div>
            </div>
        </div>

        <div class="it-card">
            <?php echo self::card_head('راهنمای سریع', 'info'); // phpcs:ignore ?>
            <div class="it-card__body">
                <ol class="it-steps">
                    <li>در تب <a href="<?php echo esc_url(self::url('permissions')); ?>">دسترسی‌ها</a> مشخص کنید هوش مصنوعی به کدام بخش‌ها دسترسی داشته باشد.</li>
                    <li>در تب <a href="<?php echo esc_url(self::url('keys')); ?>">کلیدها</a> یک کلید بسازید. برای شروع حالت «عادی (امن)» را انتخاب کنید.</li>
                    <li>کد آماده اتصال را در کلاینت هوش مصنوعی خود (Claude Code، Claude Desktop، Cursor، VS Code و...) وارد کنید.</li>
                    <li>کارهای حساس مثل حذف، در تب <a href="<?php echo esc_url(self::url('approvals')); ?>">درخواست‌های تأیید</a> منتظر تأیید شما می‌مانند و همه کارها در <a href="<?php echo esc_url(self::url('activity')); ?>">گزارش فعالیت</a> ثبت و قابل بازگردانی است.</li>
                </ol>
                <hr class="it-divider">
                <div class="it-modes">
                    <div class="it-mode"><?php echo self::mode_badge('read'); // phpcs:ignore ?><p>فقط مشاهده محتوا، محصولات و تنظیمات. هیچ تغییری ممکن نیست.</p></div>
                    <div class="it-mode"><?php echo self::mode_badge('normal'); // phpcs:ignore ?><p>ساخت و ویرایش محتوا، محصولات و تنظیمات. حذف، خارج کردن از انتشار، تغییر صفحات حیاتی، اطلاعات محرمانه و کدهای سفارشی فقط با تأیید شما انجام می‌شود.</p></div>
                    <div class="it-mode"><?php echo self::mode_badge('full'); // phpcs:ignore ?><p>انجام مستقیم کارهای خطرناک (حذف دائمی، تغییرات گروهی بزرگ و...) با سقف ساعتی. فقط برای مدیر، با تاریخ انقضای اجباری. اجرای کد PHP هرگز ممکن نیست.</p></div>
                </div>
            </div>
        </div>
        <?php
    }

    private static function tab_keys() {
        $keys       = ishop_MCP_Store::ready() ? ishop_MCP_Store::list_keys() : array();
        $users      = get_users(array('capability' => 'edit_posts', 'number' => 300, 'orderby' => 'display_name'));
        $full_ok    = (bool) ishop_MCP_Settings::get('full_mode_enabled');
        $max_days   = (int) ishop_MCP_Settings::get('full_key_max_days');
        $post_types = ishop_MCP_Policy::allowed_post_types();
        $snippets   = array(
            'claude_code'    => array('Claude Code', ''),
            'claude_desktop' => array('Claude Desktop', 'claude_desktop_config.json — نیازمند Node.js'),
            'cursor'         => array('Cursor', '.cursor/mcp.json'),
            'vscode'         => array('VS Code', '.vscode/mcp.json'),
        );
        ?>
        <div class="it-card">
            <?php echo self::card_head('ساخت کلید جدید', 'plus'); // phpcs:ignore ?>
            <div class="it-card__body">
                <form class="ishop-mcp-create-key it-stack">
                    <div class="it-form-grid">
                        <div class="it-field">
                            <label for="mcp-key-name">نام کلید</label>
                            <input id="mcp-key-name" name="name" type="text" maxlength="100" placeholder="مثلاً: Claude روی لپ‌تاپ" required>
                        </div>
                        <div class="it-field">
                            <label for="mcp-key-user">به نام کاربر</label>
                            <select id="mcp-key-user" name="user_id">
                                <?php foreach ($users as $u) : ?>
                                    <option value="<?php echo (int) $u->ID; ?>" <?php selected($u->ID, get_current_user_id()); ?>><?php echo esc_html($u->display_name . ' (' . $u->user_login . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="it-field">
                            <label for="mcp-key-expiry">انقضا</label>
                            <select id="mcp-key-expiry" name="expiry_days">
                                <option value="1">۱ روز</option>
                                <option value="7">۷ روز</option>
                                <option value="30" selected>۳۰ روز</option>
                                <option value="90">۹۰ روز</option>
                                <option value="365">۱ سال</option>
                                <option value="0">بدون انقضا</option>
                            </select>
                        </div>
                    </div>

                    <fieldset class="it-field">
                        <legend class="it-label">سطح دسترسی</legend>
                        <div class="it-choices ishop-mcp-mode-pick">
                            <label class="it-choice"><input type="radio" name="mode" value="read"><span class="it-choice__text"><?php echo self::mode_badge('read'); // phpcs:ignore ?><small>فقط مشاهده، بدون هیچ تغییری</small></span></label>
                            <label class="it-choice"><input type="radio" name="mode" value="normal" checked><span class="it-choice__text"><?php echo self::mode_badge('normal'); // phpcs:ignore ?><small>کارهای حساس با تأیید شما</small></span></label>
                            <label class="it-choice<?php echo $full_ok ? '' : ' is-disabled'; ?>"><input type="radio" name="mode" value="full" <?php disabled(!$full_ok); ?>><span class="it-choice__text"><?php echo self::mode_badge('full'); // phpcs:ignore ?><small><?php echo $full_ok ? esc_html(sprintf('حداکثر اعتبار %d روز', $max_days)) : 'ابتدا در تب دسترسی‌ها مجاز کنید'; ?></small></span></label>
                        </div>
                    </fieldset>

                    <?php if ($post_types) : ?>
                        <fieldset class="it-field">
                            <legend class="it-label">محدود به این انواع محتوا (اختیاری؛ خالی = همه موارد مجاز)</legend>
                            <div class="it-choices">
                                <?php foreach ($post_types as $type) : $pto = get_post_type_object($type); ?>
                                    <label class="it-choice"><input type="checkbox" name="post_types[]" value="<?php echo esc_attr($type); ?>"><span class="it-choice__text"><?php echo esc_html($pto ? $pto->labels->name : $type); ?></span></label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endif; ?>

                    <div>
                        <label class="it-switch ishop-mcp-url-opt"><input type="checkbox" name="allow_url" value="1"><span>اجازه استفاده از کلید داخل آدرس (برای کلاینت‌های تحت وب مثل claude.ai و ChatGPT که امکان ارسال هدر ندارند)</span></label>
                        <p class="it-help">کلیدِ داخل آدرس ممکن است در لاگ‌های سرور و تاریخچه ذخیره شود؛ فقط برای سطح «فقط خواندنی» یا «عادی» مجاز است.</p>
                    </div>

                    <div>
                        <?php echo ishop_tools_button('ساخت کلید', array('variant' => 'primary', 'type' => 'submit', 'icon' => 'key')); ?>
                    </div>
                </form>

                <div class="ishop-mcp-new-key it-stack" hidden>
                    <?php echo ishop_tools_notice('warning', 'این کلید فقط همین یک بار نمایش داده می‌شود. آن را کپی و در جای امن نگه دارید.'); ?>
                    <div class="ishop-mcp-copy-row"><code class="ishop-mcp-code" dir="ltr" data-field="key"></code><?php echo self::copy_button('کپی کلید', 'data-from="key"'); // phpcs:ignore ?></div>
                    <?php foreach ($snippets as $field => $snippet) : ?>
                        <div class="ishop-mcp-snippet">
                            <div class="ishop-mcp-snippet__head">
                                <h4 class="it-section__title"><?php echo esc_html($snippet[0]); ?><?php if ($snippet[1]) : ?> <small class="it-muted it-ltr"><?php echo esc_html($snippet[1]); ?></small><?php endif; ?></h4>
                                <?php echo self::copy_button('کپی', 'data-from="' . esc_attr($field) . '"'); // phpcs:ignore ?>
                            </div>
                            <pre class="it-pre" dir="ltr" data-field="<?php echo esc_attr($field); ?>"></pre>
                        </div>
                    <?php endforeach; ?>
                    <div class="ishop-mcp-url-block ishop-mcp-snippet" hidden>
                        <div class="ishop-mcp-snippet__head">
                            <h4 class="it-section__title">آدرس با کلید <small class="it-muted">(claude.ai / ChatGPT، بخش Custom connector)</small></h4>
                            <?php echo self::copy_button('کپی', 'data-from="url"'); // phpcs:ignore ?>
                        </div>
                        <div class="ishop-mcp-copy-row"><code class="ishop-mcp-code" dir="ltr" data-field="url"></code></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="it-card">
            <?php echo self::card_head('کلیدها', 'key', '<span class="it-muted it-small">' . count($keys) . ' کلید</span>'); // phpcs:ignore ?>
            <?php if (!$keys) : ?>
                <?php echo ishop_tools_empty('هنوز کلیدی ساخته نشده است.', 'key'); // phpcs:ignore ?>
            <?php else : ?>
                <div class="it-table-wrap">
                    <table class="it-table ishop-mcp-table">
                        <thead><tr><th>نام</th><th>کاربر</th><th>سطح</th><th>شناسه</th><th>انقضا</th><th>آخرین استفاده</th><th class="it-col-center">تعداد</th><th>وضعیت</th><th class="it-col-actions"></th></tr></thead>
                        <tbody>
                        <?php foreach ($keys as $key) :
                            $user    = get_userdata((int) $key->user_id);
                            $expired = !empty($key->expires_at) && strtotime($key->expires_at . ' UTC') < time();
                            $status  = !empty($key->revoked_at) ? self::badge('باطل‌شده', 'danger') : ($expired ? self::badge('منقضی', 'muted') : self::badge('فعال', 'ok'));
                            ?>
                            <tr data-id="<?php echo (int) $key->id; ?>"<?php echo (!empty($key->revoked_at) || $expired) ? ' class="is-muted"' : ''; ?>>
                                <td><span class="it-inline"><span class="it-cell-title"><?php echo esc_html($key->name); ?></span><?php echo $key->allow_url ? self::badge('URL', 'warn') : ''; // phpcs:ignore ?></span></td>
                                <td><?php echo esc_html($user ? $user->display_name : '#' . $key->user_id); ?></td>
                                <td><?php echo self::mode_badge($key->mode); // phpcs:ignore ?></td>
                                <td><code dir="ltr"><?php echo esc_html(ishop_MCP_Auth::display_prefix($key)); ?></code></td>
                                <td><span class="it-nowrap"><?php echo esc_html($key->expires_at ? ishop_mcp_date($key->expires_at) : 'بدون انقضا'); ?></span></td>
                                <td><span class="it-nowrap"><?php echo esc_html(ishop_mcp_date($key->last_used_at)); ?></span><?php echo $key->last_ip ? '<span class="it-cell-sub it-ltr">' . esc_html($key->last_ip) . '</span>' : ''; ?></td>
                                <td class="it-col-center"><span class="it-count"><?php echo (int) $key->use_count; ?></span></td>
                                <td><?php echo $status; // phpcs:ignore ?></td>
                                <td class="it-col-actions">
                                    <?php if (empty($key->revoked_at) && !$expired) : ?>
                                        <?php echo ishop_tools_button('ابطال', array('variant' => 'danger', 'size' => 'sm', 'icon' => 'x-circle', 'class' => 'ishop-mcp-key-action', 'attrs' => 'data-action="revoke_key" data-confirm="کلید «' . esc_attr($key->name) . '» باطل شود؟ کلاینت‌های متصل با این کلید فوراً قطع می‌شوند."')); ?>
                                    <?php else : ?>
                                        <?php echo ishop_tools_button('حذف', array('variant' => 'danger', 'size' => 'sm', 'icon' => 'trash', 'class' => 'ishop-mcp-key-action', 'attrs' => 'data-action="delete_key" data-confirm="کلید «' . esc_attr($key->name) . '» حذف شود؟"')); ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private static function tab_permissions() {
        $s          = ishop_MCP_Settings::all();
        $types      = ishop_MCP_Settings::selectable_post_types();
        $taxonomies = ishop_MCP_Settings::selectable_taxonomies();
        ?>
        <form class="ishop-mcp-settings">
            <div class="it-card">
                <?php echo self::card_head('عمومی', 'settings'); // phpcs:ignore ?>
                <div class="it-card__body it-stack">
                    <?php echo ishop_tools_notice('info', 'روشن/خاموش کردن کل سیستم MCP از <a href="' . esc_url(ishop_MCP_Settings::hub_url()) . '">هاب آی‌شاپ، بخش هوش مصنوعی</a> انجام می‌شود. با خاموش کردن، همه کلیدها فوراً از کار می‌افتند و آدرس MCP از دسترس خارج می‌شود.', true); // phpcs:ignore ?>

                    <fieldset class="it-field">
                        <legend class="it-label">انواع محتوای قابل مدیریت</legend>
                        <div class="it-choices">
                            <?php foreach ($types as $name => $label) : ?>
                                <label class="it-choice"><input type="checkbox" name="settings[allowed_post_types][]" value="<?php echo esc_attr($name); ?>" <?php checked(in_array($name, $s['allowed_post_types'], true)); ?>><span class="it-choice__text"><strong><?php echo esc_html($label); ?></strong><small class="it-ltr"><?php echo esc_html($name); ?></small></span></label>
                            <?php endforeach; ?>
                        </div>
                        <p class="it-help">سفارش‌ها، کوپن‌ها، تیکت‌ها و رسانه‌ها هرگز از طریق MCP در دسترس نیستند.</p>
                    </fieldset>

                    <fieldset class="it-field">
                        <legend class="it-label">طبقه‌بندی‌های قابل مدیریت</legend>
                        <div class="it-choices">
                            <?php foreach ($taxonomies as $name => $label) : ?>
                                <label class="it-choice"><input type="checkbox" name="settings[allowed_taxonomies][]" value="<?php echo esc_attr($name); ?>" <?php checked(in_array($name, $s['allowed_taxonomies'], true)); ?>><span class="it-choice__text"><strong><?php echo esc_html($label); ?></strong><small class="it-ltr"><?php echo esc_html($name); ?></small></span></label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="it-form-grid">
                        <div class="it-field">
                            <label for="mcp-options-access">تنظیمات قالب (هاب آی‌شاپ)</label>
                            <select id="mcp-options-access" name="settings[options_access]">
                                <option value="read_write" <?php selected($s['options_access'], 'read_write'); ?>>خواندن و تغییر</option>
                                <option value="read" <?php selected($s['options_access'], 'read'); ?>>فقط خواندن</option>
                                <option value="off" <?php selected($s['options_access'], 'off'); ?>>بدون دسترسی</option>
                            </select>
                        </div>
                    </div>
                    <p class="it-help" style="margin-top:0;">اطلاعات محرمانه (کلیدهای API، رمزها، درگاه‌ها) همیشه پوشانده می‌شوند و تغییرشان در حالت عادی نیازمند تأیید است. کد PHP سفارشی هرگز قابل تغییر نیست.</p>
                </div>
            </div>

            <div class="it-card">
                <?php echo self::card_head('قوانین حالت عادی (امن)', 'shield'); // phpcs:ignore ?>
                <div class="it-card__body it-stack">
                    <div class="it-form-grid">
                        <div class="it-field">
                            <label for="mcp-publish-policy">انتشار محتوا</label>
                            <select id="mcp-publish-policy" name="settings[normal_publish_policy]">
                                <option value="allow" <?php selected($s['normal_publish_policy'], 'allow'); ?>>مجاز</option>
                                <option value="approval" <?php selected($s['normal_publish_policy'], 'approval'); ?>>نیازمند تأیید</option>
                            </select>
                        </div>
                        <div class="it-field">
                            <label for="mcp-bulk-threshold">ویرایش گروهی بیش از (مورد) نیازمند تأیید</label>
                            <input id="mcp-bulk-threshold" type="number" name="settings[bulk_approval_threshold]" min="1" max="100" value="<?php echo (int) $s['bulk_approval_threshold']; ?>">
                        </div>
                        <div class="it-field">
                            <label for="mcp-request-expiry">انقضای درخواست‌های تأیید (روز)</label>
                            <input id="mcp-request-expiry" type="number" name="settings[request_expiry_days]" min="1" max="60" value="<?php echo (int) $s['request_expiry_days']; ?>">
                        </div>
                    </div>
                    <label class="it-switch"><input type="checkbox" name="settings[email_admin_on_request]" value="1" <?php checked($s['email_admin_on_request']); ?>><span>ارسال ایمیل به مدیر برای هر درخواست تأیید جدید</span></label>
                </div>
            </div>

            <div class="it-card it-card--danger">
                <?php echo self::card_head('حالت دسترسی کامل (خطرناک)', 'alert'); // phpcs:ignore ?>
                <div class="it-card__body it-stack">
                    <p style="margin:0;">کلیدهای «دسترسی کامل» کارهای خطرناک مثل حذف دائمی و تغییرات گروهی بزرگ را بدون تأیید انجام می‌دهند. فقط زمانی فعال کنید که دقیقاً می‌دانید چه می‌کنید.</p>
                    <label class="it-switch"><input type="checkbox" name="settings[full_mode_enabled]" value="1" <?php checked($s['full_mode_enabled']); ?>><span class="it-strong">اجازه ساخت و استفاده از کلیدهای دسترسی کامل</span></label>
                    <div class="it-form-grid">
                        <div class="it-field">
                            <label for="mcp-full-days">حداکثر اعتبار کلید کامل (روز)</label>
                            <input id="mcp-full-days" type="number" name="settings[full_key_max_days]" min="1" max="90" value="<?php echo (int) $s['full_key_max_days']; ?>">
                        </div>
                        <div class="it-field">
                            <label for="mcp-budget">سقف عملیات حساس در هر ساعت</label>
                            <input id="mcp-budget" type="number" name="settings[destructive_budget_per_hour]" min="1" max="500" value="<?php echo (int) $s['destructive_budget_per_hour']; ?>">
                        </div>
                    </div>
                    <label class="it-switch"><input type="checkbox" name="settings[allow_code_fields_in_full]" value="1" <?php checked($s['allow_code_fields_in_full']); ?>><span>اجازه تغییر مستقیم کدهای سفارشی (CSS/JS/HTML هدر و فوتر) با کلید کامل</span></label>
                </div>
            </div>

            <div class="it-card">
                <?php echo self::card_head('امنیت شبکه و نگهداری', 'server'); // phpcs:ignore ?>
                <div class="it-card__body">
                    <div class="it-form-grid">
                        <div class="it-field">
                            <label for="mcp-rate">حداکثر فراخوانی ابزار در دقیقه (هر کلید)</label>
                            <input id="mcp-rate" type="number" name="settings[rate_limit_per_minute]" min="5" max="600" value="<?php echo (int) $s['rate_limit_per_minute']; ?>">
                        </div>
                        <div class="it-field">
                            <label for="mcp-retention">نگهداری گزارش‌ها (روز)</label>
                            <input id="mcp-retention" type="number" name="settings[log_retention_days]" min="7" max="730" value="<?php echo (int) $s['log_retention_days']; ?>">
                        </div>
                        <div class="it-field">
                            <label for="mcp-ips">IPهای مجاز (هر خط یک IP یا CIDR؛ خالی = همه)</label>
                            <textarea id="mcp-ips" name="settings[ip_allowlist]" rows="3" dir="ltr"><?php echo esc_textarea($s['ip_allowlist']); ?></textarea>
                        </div>
                        <div class="it-field">
                            <label for="mcp-origins">Originهای مجاز مرورگر (هر خط یکی؛ مثلاً http://localhost:6274)</label>
                            <textarea id="mcp-origins" name="settings[allowed_origins]" rows="3" dir="ltr"><?php echo esc_textarea($s['allowed_origins']); ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="it-card__foot it-card__foot--end">
                    <?php echo ishop_tools_button('ذخیره تنظیمات', array('variant' => 'primary', 'type' => 'submit', 'icon' => 'save')); ?>
                </div>
            </div>
        </form>
        <?php
    }

    private static function key_label($key_id) {
        static $cache = array();
        if (!isset($cache[$key_id])) {
            $key             = ishop_MCP_Store::get_key($key_id);
            $cache[$key_id]  = $key ? $key->name : '#' . (int) $key_id;
        }

        return $cache[$key_id];
    }

    private static function pretty_json($json, $limit = 20000) {
        if (null === $json || '' === $json) {
            return '';
        }
        $data = json_decode((string) $json, true);
        if (null === $data) {
            return mb_substr((string) $json, 0, $limit);
        }
        $out = wp_json_encode(ishop_MCP_Tools::redact($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return mb_strlen($out) > $limit ? mb_substr($out, 0, $limit) . "\n…" : $out;
    }

    private static function tab_approvals() {
        $view = isset($_GET['view']) && 'history' === $_GET['view'] ? 'history' : 'pending';
        $page = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
        $data = ishop_MCP_Store::ready() ? ishop_MCP_Store::list_requests($view, $page, 30) : array('rows' => array(), 'total' => 0);
        $labels = array('pending' => array('در انتظار', 'warn'), 'approved' => array('تأیید و اجرا شد', 'ok'), 'rejected' => array('رد شد', 'muted'), 'expired' => array('منقضی', 'muted'), 'failed' => array('اجرا ناموفق', 'danger'));
        $subnav = '<nav class="it-subnav">'
            . '<a href="' . esc_url(self::url('approvals')) . '" class="' . ('pending' === $view ? 'is-active' : '') . '">در انتظار تأیید</a>'
            . '<a href="' . esc_url(self::url('approvals', array('view' => 'history'))) . '" class="' . ('history' === $view ? 'is-active' : '') . '">تاریخچه</a>'
            . '</nav>';
        ?>
        <div class="it-card">
            <?php echo self::card_head('pending' === $view ? 'درخواست‌های در انتظار تأیید' : 'تاریخچه درخواست‌ها', 'check-circle', $subnav); // phpcs:ignore ?>
            <?php if (!$data['rows']) : ?>
                <?php echo ishop_tools_empty('pending' === $view ? 'درخواستی در انتظار تأیید نیست.' : 'تاریخچه‌ای وجود ندارد.', 'check-circle'); // phpcs:ignore ?>
            <?php else : ?>
                <div class="it-card__body it-stack">
                    <?php foreach ($data['rows'] as $req) :
                        $user    = get_userdata((int) $req->user_id);
                        $reasons = json_decode((string) $req->reasons, true);
                        $label   = isset($labels[$req->status]) ? $labels[$req->status] : array($req->status, 'muted');
                        $view_id = 'it-view-mcp-request-' . (int) $req->id;
                        ?>
                        <div class="ishop-mcp-request" data-id="<?php echo (int) $req->id; ?>">
                            <div class="ishop-mcp-request__head">
                                <span class="it-inline">
                                    <span class="it-strong">#<?php echo (int) $req->id; ?></span>
                                    <code dir="ltr"><?php echo esc_html($req->tool); ?></code>
                                    <?php echo self::badge($label[0], $label[1]); // phpcs:ignore ?>
                                </span>
                                <span class="it-inline it-muted it-small">
                                    <span class="it-inline"><?php echo ishop_tools_icon('key', 14); ?><?php echo esc_html(self::key_label($req->key_id)); ?></span>
                                    <span class="it-inline"><?php echo ishop_tools_icon('user', 14); ?><?php echo esc_html($user ? $user->display_name : '—'); ?></span>
                                    <span class="it-inline"><?php echo ishop_tools_icon('calendar', 14); ?><?php echo esc_html(ishop_mcp_date($req->created_at)); ?></span>
                                    <?php if ('pending' === $req->status && $req->expires_at) : ?><span class="it-inline"><?php echo ishop_tools_icon('clock', 14); ?>انقضا: <?php echo esc_html(ishop_mcp_date($req->expires_at)); ?></span><?php endif; ?>
                                </span>
                            </div>
                            <div class="ishop-mcp-request__body">
                                <?php if (is_array($reasons) && $reasons) : ?>
                                    <?php echo ishop_tools_notice('warning', 'دلیل نیاز به تأیید: ' . implode('، ', $reasons)); // phpcs:ignore ?>
                                <?php endif; ?>
                                <pre class="it-pre it-pre--light ishop-mcp-preview"><?php echo esc_html((string) $req->preview); ?></pre>
                            </div>
                            <div class="ishop-mcp-request__foot ishop-mcp-actions-bar">
                                <?php echo ishop_tools_button('جزئیات فنی', array('variant' => 'ghost', 'size' => 'sm', 'icon' => 'eye', 'attrs' => 'data-it-view="' . esc_attr($view_id) . '" data-it-view-title="' . esc_attr('جزئیات فنی درخواست #' . (int) $req->id) . '" data-it-view-subtitle="' . esc_attr($req->tool) . '" data-it-view-icon="cpu" data-it-view-size="lg"')); ?>
                                <?php if ('pending' === $req->status) : ?>
                                    <div class="ishop-mcp-actions it-inline">
                                        <?php echo ishop_tools_button('رد کردن', array('variant' => 'ghost', 'size' => 'sm', 'icon' => 'x', 'class' => 'ishop-mcp-decide', 'attrs' => 'data-decision="reject"')); ?>
                                        <?php echo ishop_tools_button('تأیید و اجرا', array('variant' => 'primary', 'size' => 'sm', 'icon' => 'check', 'class' => 'ishop-mcp-decide', 'attrs' => 'data-decision="approve" data-confirm="درخواست #' . (int) $req->id . ' تأیید و اجرا شود؟"')); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <template id="<?php echo esc_attr($view_id); ?>">
                                <div class="it-section">
                                    <div class="it-section__head"><h3 class="it-section__title"><?php echo ishop_tools_icon('list', 18); ?>ورودی</h3></div>
                                    <pre dir="ltr" class="it-pre"><?php echo esc_html(self::pretty_json($req->args)); ?></pre>
                                </div>
                                <?php if ($req->result) : ?>
                                    <div class="it-section">
                                        <div class="it-section__head"><h3 class="it-section__title"><?php echo ishop_tools_icon('check-circle', 18); ?>نتیجه</h3></div>
                                        <pre dir="ltr" class="it-pre"><?php echo esc_html(self::pretty_json($req->result)); ?></pre>
                                    </div>
                                <?php endif; ?>
                            </template>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        self::pagination($data['total'], 30, $page, self::url('approvals', array('view' => $view)));
    }

    private static function pagination($total, $per_page, $page, $base) {
        ishop_tools_pagination($page, (int) ceil($total / $per_page), $base);
    }

    private static function tab_activity() {
        $filters = array();
        foreach (array('key_id', 'tool', 'status', 'kind') as $k) {
            if (!empty($_GET[$k])) {
                $filters[$k] = 'key_id' === $k ? (int) $_GET[$k] : sanitize_key(wp_unslash($_GET[$k]));
            }
        }
        $page   = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
        $data   = ishop_MCP_Store::ready() ? ishop_MCP_Store::query_log($filters, $page, 50, true) : array('rows' => array(), 'total' => 0);
        $keys   = ishop_MCP_Store::ready() ? ishop_MCP_Store::list_keys() : array();
        $tools  = ishop_MCP_Store::ready() ? ishop_MCP_Store::distinct_log_tools() : array();
        $status_labels = array('ok' => array('موفق', 'ok'), 'error' => array('خطا', 'danger'), 'denied' => array('رد دسترسی', 'danger'), 'queued' => array('در صف تأیید', 'warn'), 'dry_run' => array('پیش‌نمایش', 'info'));
        $kind_labels   = array('read' => 'خواندن', 'write' => 'تغییر', 'destructive' => 'حساس', 'queued' => 'صف', 'denied' => 'رد', 'error' => 'خطا', 'revert' => 'بازگردانی');
        ?>
        <div class="it-card">
            <?php echo self::card_head('فیلتر گزارش', 'filter'); // phpcs:ignore ?>
            <div class="it-card__body">
                <form method="get" class="it-filters ishop-mcp-filters">
                    <input type="hidden" name="page" value="<?php echo esc_attr(self::PAGE); ?>">
                    <input type="hidden" name="tab" value="activity">
                    <div class="it-field">
                        <label for="mcp-log-key">کلید</label>
                        <select id="mcp-log-key" name="key_id"><option value="">همه کلیدها</option>
                            <?php foreach ($keys as $key) : ?><option value="<?php echo (int) $key->id; ?>" <?php selected(isset($filters['key_id']) ? $filters['key_id'] : '', $key->id); ?>><?php echo esc_html($key->name); ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="it-field">
                        <label for="mcp-log-tool">ابزار</label>
                        <select id="mcp-log-tool" name="tool"><option value="">همه ابزارها</option>
                            <?php foreach ($tools as $tool) : ?><option value="<?php echo esc_attr($tool); ?>" <?php selected(isset($filters['tool']) ? $filters['tool'] : '', $tool); ?>><?php echo esc_html($tool); ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="it-field">
                        <label for="mcp-log-kind">نوع</label>
                        <select id="mcp-log-kind" name="kind"><option value="">همه انواع</option>
                            <?php foreach ($kind_labels as $k => $l) : ?><option value="<?php echo esc_attr($k); ?>" <?php selected(isset($filters['kind']) ? $filters['kind'] : '', $k); ?>><?php echo esc_html($l); ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="it-field">
                        <label for="mcp-log-status">وضعیت</label>
                        <select id="mcp-log-status" name="status"><option value="">همه وضعیت‌ها</option>
                            <?php foreach ($status_labels as $k => $l) : ?><option value="<?php echo esc_attr($k); ?>" <?php selected(isset($filters['status']) ? $filters['status'] : '', $k); ?>><?php echo esc_html($l[0]); ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="it-filters__submit">
                        <?php echo ishop_tools_button('فیلتر', array('variant' => 'primary', 'type' => 'submit', 'icon' => 'filter', 'class' => 'it-btn--block')); ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="it-card">
            <?php echo self::card_head('گزارش فعالیت', 'activity', '<span class="it-muted it-small">' . (int) $data['total'] . ' رکورد</span>'); // phpcs:ignore ?>
            <?php if (!$data['rows']) : ?>
                <?php echo ishop_tools_empty('رکوردی ثبت نشده است.', 'activity'); // phpcs:ignore ?>
            <?php else : ?>
                <div class="it-table-wrap">
                    <table class="it-table ishop-mcp-table ishop-mcp-log">
                        <thead><tr><th class="it-col-id">#</th><th>زمان</th><th>کلید</th><th>ابزار</th><th>شرح</th><th>نوع</th><th>وضعیت</th><th class="it-col-actions"></th></tr></thead>
                        <tbody>
                        <?php foreach ($data['rows'] as $row) :
                            $st = isset($status_labels[$row->status]) ? $status_labels[$row->status] : array($row->status, 'muted');
                            $can_revert = $row->revertible && empty($row->reverted_at) && 'ok' === $row->status;
                            $actor = $row->actor_id ? get_userdata((int) $row->actor_id) : null;
                            ?>
                            <tr data-id="<?php echo (int) $row->id; ?>" class="ishop-mcp-log-row">
                                <td class="it-col-id"><?php echo (int) $row->id; ?></td>
                                <td><span class="it-nowrap it-muted"><?php echo esc_html(ishop_mcp_date($row->created_at, 'Y/m/d H:i:s')); ?></span></td>
                                <td><?php echo $row->key_id ? esc_html(self::key_label($row->key_id)) : '—'; ?></td>
                                <td><code dir="ltr"><?php echo esc_html($row->tool); ?></code></td>
                                <td><?php echo esc_html($row->summary); ?>
                                    <?php if ($row->error && 'ok' !== $row->status) : ?><span class="it-cell-sub ishop-mcp-error"><?php echo esc_html($row->error); ?></span><?php endif; ?>
                                    <?php if ($actor) : ?><span class="it-cell-sub">تأیید/اجرا توسط: <?php echo esc_html($actor->display_name); ?></span><?php endif; ?>
                                    <?php if ($row->reverted_at) : ?><span class="it-cell-sub">بازگردانی شد: <?php echo esc_html(ishop_mcp_date($row->reverted_at)); ?></span><?php endif; ?>
                                </td>
                                <td><?php echo esc_html(isset($kind_labels[$row->kind]) ? $kind_labels[$row->kind] : $row->kind); ?></td>
                                <td><?php echo self::badge($st[0], $st[1]); // phpcs:ignore ?></td>
                                <td class="it-col-actions ishop-mcp-row-actions">
                                    <div class="it-actions">
                                        <?php echo ishop_tools_button('جزئیات', array('variant' => 'ghost', 'size' => 'sm', 'icon' => 'eye', 'class' => 'ishop-mcp-toggle')); ?>
                                        <?php if ($can_revert) : ?>
                                            <?php echo ishop_tools_button('بازگردانی', array('variant' => 'danger', 'size' => 'sm', 'icon' => 'undo', 'class' => 'ishop-mcp-revert', 'attrs' => 'data-confirm="تغییر ثبت‌شده در رکورد #' . (int) $row->id . ' بازگردانی شود؟"')); ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <tr class="ishop-mcp-details" hidden>
                                <td colspan="8">
                                    <div class="it-section">
                                        <div class="it-section__head"><h3 class="it-section__title"><?php echo ishop_tools_icon('list', 18); ?>ورودی</h3></div>
                                        <pre dir="ltr" class="it-pre"><?php echo esc_html(self::pretty_json($row->args)); ?></pre>
                                    </div>
                                    <?php if ($row->before_state || $row->after_state) : ?>
                                        <div class="it-grid" style="margin-bottom:14px;">
                                            <?php if ($row->before_state) : ?><div class="it-section" style="margin:0;"><div class="it-section__head"><h3 class="it-section__title"><?php echo ishop_tools_icon('undo', 18); ?>قبل</h3></div><pre dir="ltr" class="it-pre"><?php echo esc_html(self::pretty_json($row->before_state)); ?></pre></div><?php endif; ?>
                                            <?php if ($row->after_state) : ?><div class="it-section" style="margin:0;"><div class="it-section__head"><h3 class="it-section__title"><?php echo ishop_tools_icon('check-circle', 18); ?>بعد</h3></div><pre dir="ltr" class="it-pre"><?php echo esc_html(self::pretty_json($row->after_state)); ?></pre></div><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="it-section">
                                        <div class="it-meta-grid">
                                            <div class="it-meta"><span class="it-meta__icon"><?php echo ishop_tools_icon('server', 16); ?></span><div class="it-meta__text"><span class="it-meta__label">IP</span><span class="it-meta__value it-ltr"><?php echo esc_html($row->ip); ?></span></div></div>
                                            <div class="it-meta"><span class="it-meta__icon"><?php echo ishop_tools_icon('clock', 16); ?></span><div class="it-meta__text"><span class="it-meta__label">مدت اجرا</span><span class="it-meta__value it-ltr"><?php echo (int) $row->duration_ms; ?>ms</span></div></div>
                                            <?php if ($row->object_type) : ?><div class="it-meta"><span class="it-meta__icon"><?php echo ishop_tools_icon('package', 16); ?></span><div class="it-meta__text"><span class="it-meta__label">شیء</span><span class="it-meta__value it-ltr"><?php echo esc_html($row->object_type . '#' . $row->object_id); ?></span></div></div><?php endif; ?>
                                            <?php if ($row->request_id) : ?><div class="it-meta"><span class="it-meta__icon"><?php echo ishop_tools_icon('check-circle', 16); ?></span><div class="it-meta__text"><span class="it-meta__label">درخواست تأیید</span><span class="it-meta__value">#<?php echo (int) $row->request_id; ?></span></div></div><?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        self::pagination($data['total'], 50, $page, self::url('activity', $filters));
    }

    /* ============================================================ hub card */

    /**
     * Hub banner (هوش مصنوعی section): `content` of a title-less raw field, so Redux
     * renders it full width; markup mirrors the "ابزارهای هوش مصنوعی فروشگاه" panel.
     */
    public static function hub_card() {
        $ready   = ishop_MCP_Store::ready();
        $active  = ishop_mcp_is_active();
        $keys    = $ready ? ishop_MCP_Store::count_active_keys() : 0;
        $pending = $ready ? ishop_MCP_Store::count_pending_requests() : 0;
        ?>
        <div class="wrap ishop-mcp-hub-card">
            <h1>
                مدیریت سایت با هوش مصنوعی (MCP)
                <span style="display:inline-block;margin-right:6px;padding:2px 10px;border-radius:999px;background:#fef3c7;color:#b45309;font-size:12px;font-weight:600;vertical-align:middle">آزمایشی</span>
            </h1>

            <div class="card" style="max-width:none;border-radius:8px;background-color:#8889bb0d;border:none;">
                <p style="margin-bottom:10px;">به ابزارهای هوش مصنوعی مانند Claude، ChatGPT، Cursor و VS Code اجازه دهید محتوا، محصولات و تنظیمات قالب را با کنترل کامل شما مدیریت کنند. کارهای حساس فقط با تأیید شما انجام می‌شوند و همه تغییرات قابل بازگردانی هستند.</p>
                <?php if ($active) : ?>
                    <p style="margin-bottom:15px;">
                        وضعیت: <strong style="color:#10b981">فعال</strong>
                        &nbsp;·&nbsp; کلیدهای فعال: <strong><?php echo (int) $keys; ?></strong>
                        &nbsp;·&nbsp; در انتظار تأیید: <strong style="color:<?php echo $pending ? '#f59e0b' : 'inherit'; ?>"><?php echo (int) $pending; ?></strong>
                    </p>
                    <a class="button button-primary" href="<?php echo esc_url(self::url($pending ? 'approvals' : 'connect')); ?>">مدیریت MCP، کلیدها و درخواست‌ها</a>
                <?php else : ?>
                    <p style="margin-bottom:0;">پس از ذخیره تنظیمات، بخش «هوش مصنوعی MCP (آزمایشی)» در منوی ابزارهای آی‌شاپ فعال می‌شود و می‌توانید کلید اتصال بسازید.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

/**
 * Banner HTML for the hub card field's `content`. theme-options.php is built on every
 * request, so only render (and query counts) on the hub page itself.
 */
function ishop_mcp_hub_card_html() {
    if (!is_admin() || !isset($_GET['page']) || 'ishopoptions' !== $_GET['page']) {
        return '';
    }
    ob_start();
    ishop_MCP_Admin::hub_card();

    return ob_get_clean();
}
