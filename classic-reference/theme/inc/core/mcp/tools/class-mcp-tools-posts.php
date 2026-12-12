<?php
/**
 * MCP tools: posts, pages and custom post types.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Posts {

    const LIVE_STATUSES = array('publish', 'future', 'private');

    private static $labels = array(
        'post_title'     => 'عنوان',
        'post_content'   => 'محتوا',
        'post_excerpt'   => 'چکیده',
        'post_status'    => 'وضعیت',
        'post_name'      => 'نامک (URL)',
        'post_parent'    => 'والد',
        'menu_order'     => 'ترتیب',
        'post_date'      => 'تاریخ',
        'comment_status' => 'دیدگاه‌ها',
        'post_author'    => 'نویسنده',
        'page_template'  => 'قالب برگه',
        'thumbnail_id'   => 'تصویر شاخص',
    );

    public static function register() {
        $status_enum = array('publish', 'draft', 'pending', 'private', 'future');
        $terms_prop  = array(
            'type'                 => 'object',
            'description'          => 'Map of taxonomy => list of term IDs, names or slugs (replaces the terms of each given taxonomy). Unknown names are created when allowed.',
            'additionalProperties' => array('type' => 'array', 'items' => array('type' => array('integer', 'string'))),
        );
        $meta_prop = array(
            'type'                 => 'object',
            'description'          => 'Custom fields (key => scalar value, null deletes). Keys starting with "_" are protected.',
            'additionalProperties' => array('type' => array('string', 'number', 'boolean', 'null')),
        );
        $fields = array(
            'title'             => array('type' => 'string', 'maxLength' => 400),
            'content'           => array('type' => 'string', 'description' => 'HTML or block markup.'),
            'excerpt'           => array('type' => 'string'),
            'slug'              => array('type' => 'string', 'maxLength' => 200),
            'parent'            => array('type' => 'integer', 'minimum' => 0),
            'menu_order'        => array('type' => 'integer'),
            'date'              => array('type' => 'string', 'description' => 'Local site time, "Y-m-d H:i:s". Required in the future for status "future".'),
            'template'          => array('type' => 'string', 'description' => 'Page template file, or "default".'),
            'featured_image_id' => array('type' => 'integer', 'minimum' => 0, 'description' => 'Attachment ID; 0 removes the featured image.'),
            'comment_status'    => array('type' => 'string', 'enum' => array('open', 'closed')),
            'terms'             => $terms_prop,
            'meta'              => $meta_prop,
        );

        ishop_MCP_Tools::register(array(
            'name'        => 'list_posts',
            'title'       => 'List posts',
            'description' => 'Search and list items of one allowed post type (posts, pages, custom types). Returns compact items; use get_post for full content.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array(
                'post_type'      => array('type' => 'string'),
                'status'         => array('type' => 'string', 'enum' => array('any', 'publish', 'draft', 'pending', 'private', 'future', 'trash'), 'default' => 'any'),
                'search'         => array('type' => 'string'),
                'author'         => array('type' => 'integer', 'minimum' => 1),
                'parent'         => array('type' => 'integer', 'minimum' => 0),
                'taxonomy'       => array('type' => 'string'),
                'terms'          => array('type' => 'array', 'items' => array('type' => array('integer', 'string'))),
                'modified_after' => array('type' => 'string', 'description' => 'Only items modified after this local date ("Y-m-d" or "Y-m-d H:i:s").'),
                'orderby'        => array('type' => 'string', 'enum' => array('date', 'modified', 'title', 'menu_order', 'id'), 'default' => 'date'),
                'order'          => array('type' => 'string', 'enum' => array('asc', 'desc'), 'default' => 'desc'),
            ), ishop_MCP_Tools::paging_props(50, 20)), array('post_type')),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'list_posts'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'get_post',
            'title'       => 'Get a post',
            'description' => 'Full details of one post/page/item: raw content, excerpt, status, slug, template, featured image, terms, public custom fields, Elementor and critical-page flags.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'id' => array('type' => 'integer', 'minimum' => 1),
            ), array('id')),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'get_post'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'create_post',
            'title'       => 'Create a post',
            'description' => 'Create a post, page or custom-type item. Defaults to status "draft". Publishing may need admin approval depending on site settings. Products: prefer create_product.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(
                array(
                    'post_type' => array('type' => 'string'),
                    'status'    => array('type' => 'string', 'enum' => $status_enum, 'default' => 'draft'),
                ),
                $fields,
                array('dry_run' => ishop_MCP_Tools::dry_run_prop())
            ), array('post_type', 'title')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'create_post'),
            'revert'      => array(__CLASS__, 'revert_create_post'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'update_post',
            'title'       => 'Update a post',
            'description' => 'Change fields of an existing post/page/item. Only send fields you want to change. Unpublishing, changing the slug of published content, editing critical pages and changing the author are sensitive (approval or full mode). Use trash_post to delete.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(
                array(
                    'id'     => array('type' => 'integer', 'minimum' => 1),
                    'status' => array('type' => 'string', 'enum' => array('publish', 'draft', 'pending', 'private', 'future')),
                    'author' => array('type' => 'integer', 'minimum' => 1, 'description' => 'Full-access keys only.'),
                ),
                $fields,
                array('dry_run' => ishop_MCP_Tools::dry_run_prop())
            ), array('id')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'update_post'),
            'revert'      => array(__CLASS__, 'revert_update_post'),
        ));

        $ids_schema = array('type' => 'array', 'items' => array('type' => 'integer', 'minimum' => 1), 'minItems' => 1, 'maxItems' => 20, 'uniqueItems' => true);

        ishop_MCP_Tools::register(array(
            'name'        => 'trash_post',
            'title'       => 'Move to trash',
            'description' => 'Move up to 20 items to the trash (recoverable with restore_post). In normal mode this is queued for admin approval.',
            'schema'      => ishop_MCP_Tools::object_schema(array('ids' => $ids_schema, 'dry_run' => ishop_MCP_Tools::dry_run_prop()), array('ids')),
            'min_mode'    => 'normal',
            'annotations' => array('destructiveHint' => true),
            'handler'     => array(__CLASS__, 'trash_post'),
            'revert'      => array(__CLASS__, 'revert_trash_post'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'restore_post',
            'title'       => 'Restore from trash',
            'description' => 'Restore trashed items to the status they had before trashing.',
            'schema'      => ishop_MCP_Tools::object_schema(array('ids' => $ids_schema, 'dry_run' => ishop_MCP_Tools::dry_run_prop()), array('ids')),
            'min_mode'    => 'normal',
            'annotations' => array('idempotentHint' => true),
            'handler'     => array(__CLASS__, 'restore_post'),
            'revert'      => array(__CLASS__, 'revert_restore_post'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'delete_post_permanently',
            'title'       => 'Delete permanently',
            'description' => 'PERMANENTLY delete items that are already in the trash. Cannot be undone. Full-access keys only.',
            'schema'      => ishop_MCP_Tools::object_schema(array('ids' => $ids_schema, 'dry_run' => ishop_MCP_Tools::dry_run_prop()), array('ids')),
            'min_mode'    => 'full',
            'annotations' => array('destructiveHint' => true),
            'handler'     => array(__CLASS__, 'delete_post_permanently'),
        ));
    }

    /* ------------------------------------------------------------------ read */

    public static function list_posts($args, ishop_MCP_Call $call) {
        $type = sanitize_key($args['post_type']);
        if (!ishop_MCP_Policy::post_type_allowed($type, $call->key())) {
            return $call->error(sprintf('Post type "%s" is not managed through MCP. Call list_post_types.', $type), 'post_type_not_allowed');
        }
        $pto = get_post_type_object($type);
        if (!$pto || !current_user_can($pto->cap->edit_posts)) {
            return $call->error('Your user cannot list this post type.', 'forbidden');
        }

        $status   = isset($args['status']) ? $args['status'] : 'any';
        $page     = isset($args['page']) ? (int) $args['page'] : 1;
        $per_page = isset($args['per_page']) ? (int) $args['per_page'] : 20;
        $orderby  = isset($args['orderby']) ? $args['orderby'] : 'date';

        $query_args = array(
            'post_type'           => $type,
            'post_status'         => 'any' === $status ? array('publish', 'draft', 'pending', 'private', 'future') : $status,
            'posts_per_page'      => $per_page,
            'paged'               => $page,
            'orderby'             => 'id' === $orderby ? 'ID' : $orderby,
            'order'               => isset($args['order']) && 'asc' === $args['order'] ? 'ASC' : 'DESC',
            'ignore_sticky_posts' => true,
            'perm'                => 'readable',
        );
        if (!empty($args['search'])) {
            $query_args['s'] = $args['search'];
        }
        if (!empty($args['author'])) {
            $query_args['author'] = (int) $args['author'];
        }
        if (isset($args['parent'])) {
            $query_args['post_parent'] = (int) $args['parent'];
        }
        if (!empty($args['taxonomy']) && !empty($args['terms'])) {
            $resolved = ishop_MCP_Content::resolve_terms(sanitize_key($args['taxonomy']), $args['terms'], false);
            if (is_wp_error($resolved)) {
                return $call->error($resolved->get_error_message(), 'invalid_terms');
            }
            $query_args['tax_query'] = array(array(
                'taxonomy' => sanitize_key($args['taxonomy']),
                'field'    => 'term_id',
                'terms'    => $resolved['ids'] ? $resolved['ids'] : array(0),
            ));
        }
        if (!empty($args['modified_after'])) {
            $query_args['date_query'] = array(array('column' => 'post_modified', 'after' => $args['modified_after'], 'inclusive' => true));
        }

        $query = new WP_Query($query_args);
        $items = array();
        foreach ($query->posts as $post) {
            if (current_user_can('read_post', $post->ID)) {
                $items[] = ishop_MCP_Content::format_post($post, false);
            }
        }

        return $call->ok(array(
            'items'       => $items,
            'total'       => (int) $query->found_posts,
            'total_pages' => (int) $query->max_num_pages,
            'page'        => $page,
        ), sprintf('فهرست %s (%d مورد)', $type, count($items)));
    }

    public static function get_post($args, ishop_MCP_Call $call) {
        $post = ishop_MCP_Content::load_post($args['id'], $call, 'read_post');
        if (is_array($post)) {
            return $post;
        }
        $call->object_type = 'post';
        $call->object_id   = (int) $post->ID;

        return $call->ok(ishop_MCP_Content::format_post($post, true), sprintf('مشاهده «%s»', wp_html_excerpt($post->post_title, 80, '…')));
    }

    /* ----------------------------------------------------------------- write */

    /**
     * Turn tool arguments into core post fields (validated). Shared by create/update.
     *
     * @return array|WP_Error
     */
    private static function map_fields(array $args, $post_type, $post, ishop_MCP_Call $call) {
        $pto    = get_post_type_object($post_type);
        $fields = array();

        if (array_key_exists('title', $args)) {
            $fields['post_title'] = ishop_MCP_Content::sanitize_title_text($args['title']);
        }
        if (array_key_exists('content', $args)) {
            $fields['post_content'] = ishop_MCP_Content::sanitize_html($args['content'], $call);
        }
        if (array_key_exists('excerpt', $args)) {
            $fields['post_excerpt'] = ishop_MCP_Content::sanitize_html($args['excerpt'], $call);
        }
        if (array_key_exists('slug', $args)) {
            $slug = sanitize_title($args['slug']);
            if ('' === $slug) {
                return new WP_Error('invalid_slug', 'Slug is empty after sanitizing.');
            }
            $fields['post_name'] = $slug;
        }
        if (array_key_exists('status', $args)) {
            $fields['post_status'] = $args['status'];
        }
        if (array_key_exists('parent', $args)) {
            $parent = (int) $args['parent'];
            if ($parent) {
                $parent_post = get_post($parent);
                if (!$parent_post || $parent_post->post_type !== $post_type || !$pto->hierarchical) {
                    return new WP_Error('invalid_parent', 'Parent must be an existing item of the same hierarchical post type.');
                }
                if ($post && $parent === (int) $post->ID) {
                    return new WP_Error('invalid_parent', 'An item cannot be its own parent.');
                }
            }
            $fields['post_parent'] = $parent;
        }
        if (array_key_exists('menu_order', $args)) {
            $fields['menu_order'] = (int) $args['menu_order'];
        }
        if (array_key_exists('date', $args)) {
            $ts = strtotime((string) $args['date']);
            if (!$ts) {
                return new WP_Error('invalid_date', 'Date must look like "2025-01-31 14:00:00" (site local time).');
            }
            $fields['post_date'] = gmdate('Y-m-d H:i:s', $ts);
        }
        if (array_key_exists('comment_status', $args)) {
            $fields['comment_status'] = $args['comment_status'];
        }
        if (array_key_exists('template', $args)) {
            $template = (string) $args['template'];
            if ('' !== $template && 'default' !== $template) {
                $templates = wp_get_theme()->get_page_templates(null, $post_type);
                if (!isset($templates[$template])) {
                    return new WP_Error('invalid_template', 'Unknown template. Available: ' . implode(', ', array_keys($templates)));
                }
            }
            $fields['page_template'] = '' === $template ? 'default' : $template;
        }
        if (array_key_exists('featured_image_id', $args)) {
            $thumb = (int) $args['featured_image_id'];
            if ($thumb && (!wp_attachment_is_image($thumb))) {
                return new WP_Error('invalid_image', 'featured_image_id must be an image attachment ID.');
            }
            if ($thumb && !post_type_supports($post_type, 'thumbnail')) {
                return new WP_Error('invalid_image', 'This post type does not support featured images.');
            }
            $fields['thumbnail_id'] = $thumb;
        }
        if (array_key_exists('author', $args)) {
            $author = get_userdata((int) $args['author']);
            if (!$author || !user_can($author, $pto->cap->edit_posts)) {
                return new WP_Error('invalid_author', 'Author must be an existing user who can edit this post type.');
            }
            $fields['post_author'] = (int) $author->ID;
        }

        return $fields;
    }

    public static function create_post($args, ishop_MCP_Call $call) {
        $type = sanitize_key($args['post_type']);
        if (!ishop_MCP_Policy::post_type_allowed($type, $call->key())) {
            return $call->error(sprintf('Post type "%s" is not managed through MCP. Call list_post_types.', $type), 'post_type_not_allowed');
        }
        $pto = get_post_type_object($type);
        if (!current_user_can($pto->cap->create_posts)) {
            return $call->error('Your user cannot create items of this type.', 'forbidden');
        }
        unset($args['author']);
        if (!isset($args['status'])) {
            $args['status'] = 'draft';
        }

        $fields = self::map_fields($args, $type, null, $call);
        if (is_wp_error($fields)) {
            return $call->error($fields->get_error_message(), $fields->get_error_code());
        }
        if ('' === $fields['post_title']) {
            return $call->error('Title is required.', 'invalid_arguments');
        }

        $classes = array('write');
        if (in_array($fields['post_status'], self::LIVE_STATUSES, true)) {
            if (!current_user_can($pto->cap->publish_posts)) {
                return $call->error('Your user cannot publish this post type; use status "draft" or "pending".', 'forbidden');
            }
            $classes[] = 'publish';
        }
        if ('future' === $fields['post_status'] && (empty($fields['post_date']) || strtotime($fields['post_date']) <= current_time('timestamp'))) {
            return $call->error('Status "future" needs a date in the future.', 'invalid_date');
        }

        $terms = isset($args['terms']) ? ishop_MCP_Content::prepare_terms((array) $args['terms'], $type, true) : array();
        if (is_wp_error($terms)) {
            return $call->error($terms->get_error_message(), $terms->get_error_code());
        }
        $meta = isset($args['meta']) ? (array) $args['meta'] : array();
        if ($meta) {
            $ok = ishop_MCP_Content::validate_meta($meta, 0, $type, $call);
            if (is_wp_error($ok)) {
                return $call->error($ok->get_error_message(), $ok->get_error_code());
            }
        }

        $preview = sprintf('ایجاد %s «%s» با وضعیت %s', $pto->labels->singular_name, $fields['post_title'], $fields['post_status']);
        $gate    = $call->gate($classes, 1, $preview);
        if (true !== $gate) {
            return $gate;
        }

        if ($call->dry_run) {
            $would_create_terms = array();
            foreach ($terms as $tax => $info) {
                if ($info['created']) {
                    $would_create_terms[$tax] = $info['created'];
                }
            }

            return $call->dry(array(
                'would_create' => array(
                    'post_type' => $type,
                    'title'     => $fields['post_title'],
                    'status'    => $fields['post_status'],
                    'fields'    => array_keys($fields),
                    'new_terms' => $would_create_terms,
                    'meta_keys' => array_keys($meta),
                ),
            ), 'پیش‌نمایش ایجاد');
        }

        $thumb = isset($fields['thumbnail_id']) ? $fields['thumbnail_id'] : 0;
        unset($fields['thumbnail_id']);
        $postarr = array_merge($fields, array('post_type' => $type, 'post_author' => get_current_user_id()));
        if (isset($fields['post_date'])) {
            $postarr['post_date_gmt'] = get_gmt_from_date($fields['post_date']);
        }

        $id = wp_insert_post(wp_slash($postarr), true);
        if (is_wp_error($id)) {
            return $call->error('Could not create: ' . $id->get_error_message(), 'insert_failed');
        }

        $terms = isset($args['terms']) ? ishop_MCP_Content::prepare_terms((array) $args['terms'], $type, false) : array();
        if (!is_wp_error($terms)) {
            foreach ($terms as $tax => $info) {
                wp_set_object_terms($id, $info['ids'], $tax);
            }
        }
        if ($thumb) {
            set_post_thumbnail($id, $thumb);
        }
        if ($meta) {
            ishop_MCP_Content::apply_meta($id, $meta);
        }

        $post = get_post($id);
        $call->record('post', $id, null, array('created' => (int) $id, 'post_status' => $post->post_status), true);

        return $call->ok(array(
            'id'        => (int) $id,
            'post'      => ishop_MCP_Content::format_post($post, false),
            'edit_link' => admin_url('post.php?post=' . (int) $id . '&action=edit'),
        ), sprintf('ایجاد «%s» (#%d)', wp_html_excerpt($post->post_title, 80, '…'), $id));
    }

    /** Current values of the given (mapped) fields. */
    private static function current_values($post, array $fields) {
        $out = array();
        foreach ($fields as $field => $unused) {
            switch ($field) {
                case 'page_template':
                    $tpl         = (string) get_page_template_slug($post);
                    $out[$field] = '' === $tpl ? 'default' : $tpl;
                    break;
                case 'thumbnail_id':
                    $out[$field] = (int) get_post_thumbnail_id($post->ID);
                    break;
                case 'post_parent':
                case 'menu_order':
                case 'post_author':
                    $out[$field] = (int) $post->$field;
                    break;
                default:
                    $out[$field] = $post->$field;
            }
        }

        return $out;
    }

    public static function update_post($args, ishop_MCP_Call $call) {
        $post = ishop_MCP_Content::load_post($args['id'], $call, 'edit_post');
        if (is_array($post)) {
            return $post;
        }
        if ('trash' === $post->post_status) {
            return $call->error('This item is in the trash. Restore it first with restore_post.', 'in_trash');
        }

        $pto    = get_post_type_object($post->post_type);
        $fields = self::map_fields($args, $post->post_type, $post, $call);
        if (is_wp_error($fields)) {
            return $call->error($fields->get_error_message(), $fields->get_error_code());
        }

        $current = self::current_values($post, $fields);
        $changes = array();
        foreach ($fields as $field => $value) {
            if (!ishop_MCP_Content::same($current[$field], $value)) {
                $changes[$field] = $value;
            }
        }

        $classes = array('write');
        $reasons = array();

        if (isset($changes['post_status'])) {
            $old = $post->post_status;
            $new = $changes['post_status'];
            if ('publish' === $old && 'publish' !== $new) {
                $classes[] = 'destructive';
                $reasons[] = 'خارج کردن محتوای منتشرشده از انتشار';
            }
            if (in_array($new, self::LIVE_STATUSES, true)) {
                if (!current_user_can($pto->cap->publish_posts)) {
                    return $call->error('Your user cannot publish this post type.', 'forbidden');
                }
                $classes[] = 'publish';
            }
            if ('future' === $new) {
                $date = isset($changes['post_date']) ? $changes['post_date'] : $post->post_date;
                if (strtotime($date) <= current_time('timestamp')) {
                    return $call->error('Status "future" needs a date in the future.', 'invalid_date');
                }
            }
        }
        if (isset($changes['post_name']) && 'publish' === $post->post_status) {
            $classes[] = 'destructive';
            $reasons[] = 'تغییر نامک (آدرس) محتوای منتشرشده';
        }
        if (isset($changes['post_author'])) {
            if (!current_user_can($pto->cap->edit_others_posts)) {
                return $call->error('Your user cannot change authors.', 'forbidden');
            }
            $classes[] = 'dangerous';
        }

        // Terms (replace per taxonomy) and meta.
        $term_changes = array();
        $term_before  = array();
        if (!empty($args['terms'])) {
            $prepared = ishop_MCP_Content::prepare_terms((array) $args['terms'], $post->post_type, true);
            if (is_wp_error($prepared)) {
                return $call->error($prepared->get_error_message(), $prepared->get_error_code());
            }
            foreach ($prepared as $tax => $info) {
                $old_ids = ishop_MCP_Content::post_term_ids($post->ID, $tax);
                $new_ids = $info['ids'];
                sort($old_ids);
                sort($new_ids);
                if ($info['created'] || $old_ids !== $new_ids) {
                    $term_before[$tax]  = $old_ids;
                    $term_changes[$tax] = $info;
                }
            }
        }

        $meta_changes = array();
        if (!empty($args['meta'])) {
            $ok = ishop_MCP_Content::validate_meta((array) $args['meta'], $post->ID, $post->post_type, $call);
            if (is_wp_error($ok)) {
                return $call->error($ok->get_error_message(), $ok->get_error_code());
            }
            $meta_before = ishop_MCP_Content::meta_snapshot($post->ID, array_keys($args['meta']));
            foreach ($args['meta'] as $k => $v) {
                if (!ishop_MCP_Content::same($meta_before[$k], $v)) {
                    $meta_changes[$k] = $v;
                }
            }
        }

        if (!$changes && !$term_changes && !$meta_changes) {
            return $call->ok(array('id' => (int) $post->ID, 'changed' => false, 'message' => 'Nothing to change: the values are identical.'), 'بدون تغییر');
        }

        if (ishop_MCP_Policy::is_critical_post($post->ID)) {
            $classes[] = 'destructive';
            $reasons[] = 'ویرایش صفحه حیاتی فروشگاه';
        }

        $before = array_intersect_key($current, $changes);
        $lines  = ishop_MCP_Content::diff_lines($before, $changes, self::$labels);
        foreach ($term_changes as $tax => $info) {
            $lines[] = sprintf('دسته‌بندی %s: %s → %s', $tax, implode(',', $term_before[$tax]), implode(',', $info['ids']) . ($info['created'] ? ' + ' . implode('، ', $info['created']) : ''));
        }
        foreach ($meta_changes as $k => $v) {
            $lines[] = sprintf('فیلد %s → «%s»', $k, ishop_MCP_Content::short($v, 120));
        }
        $preview = sprintf("ویرایش «%s» (#%d، %s):\n%s", $post->post_title, $post->ID, $post->post_type, implode("\n", $lines));

        $gate = $call->gate($classes, 1, $preview, $reasons);
        if (true !== $gate) {
            return $gate;
        }

        if ($call->dry_run) {
            $diff = ishop_MCP_Content::diff_output($before, $changes);
            foreach ($term_changes as $tax => $info) {
                $diff['terms:' . $tax] = array('from' => $term_before[$tax], 'to' => $info['ids'], 'new_terms' => $info['created']);
            }
            foreach ($meta_changes as $k => $v) {
                $diff['meta:' . $k] = array('from' => isset($meta_before[$k]) ? $meta_before[$k] : null, 'to' => $v);
            }

            return $call->dry(array('id' => (int) $post->ID, 'diff' => $diff), 'پیش‌نمایش ویرایش');
        }

        // Apply core fields.
        $core = $changes;
        unset($core['thumbnail_id']);
        if ($core) {
            $postarr = array_merge(array('ID' => (int) $post->ID), $core);
            if (isset($core['post_date'])) {
                $postarr['post_date_gmt'] = get_gmt_from_date($core['post_date']);
                $postarr['edit_date']     = true;
            }
            $res = wp_update_post(wp_slash($postarr), true);
            if (is_wp_error($res)) {
                return $call->error('Update failed: ' . $res->get_error_message(), 'update_failed');
            }
        }
        if (array_key_exists('thumbnail_id', $changes)) {
            if ($changes['thumbnail_id']) {
                set_post_thumbnail($post->ID, $changes['thumbnail_id']);
            } else {
                delete_post_thumbnail($post->ID);
            }
        }

        $state_before = array('fields' => $before);
        $state_after  = array('fields' => $changes);

        if ($term_changes) {
            $prepared = ishop_MCP_Content::prepare_terms(array_intersect_key((array) $args['terms'], $term_changes), $post->post_type, false);
            if (!is_wp_error($prepared)) {
                $state_before['terms'] = $term_before;
                $state_after['terms']  = array();
                foreach ($prepared as $tax => $info) {
                    wp_set_object_terms($post->ID, $info['ids'], $tax);
                    $state_after['terms'][$tax] = $info['ids'];
                }
            }
        }
        if ($meta_changes) {
            ishop_MCP_Content::apply_meta($post->ID, $meta_changes);
            $state_before['meta'] = array_intersect_key($meta_before, $meta_changes);
            $state_after['meta']  = $meta_changes;
        }

        // Store the stored (sanitized) values, so the conflict check compares like with like.
        $fresh = get_post($post->ID);
        $state_after['fields'] = self::current_values($fresh, $changes);

        $call->record('post', $post->ID, $state_before, $state_after, true);

        $warnings = array();
        if (isset($changes['post_content']) && ishop_MCP_Content::is_elementor($post->ID)) {
            $warnings[] = 'This page is built with Elementor; the content change will not be visible to visitors. Edit it in Elementor.';
        }

        return $call->ok(array(
            'id'             => (int) $post->ID,
            'changed'        => true,
            'changed_fields' => array_merge(array_keys($changes), array_map(function ($t) {
                return 'terms:' . $t;
            }, array_keys($term_changes)), array_map(function ($m) {
                return 'meta:' . $m;
            }, array_keys($meta_changes))),
            'post'           => ishop_MCP_Content::format_post($fresh, false),
            'warnings'       => $warnings,
        ), sprintf('ویرایش «%s» (#%d)', wp_html_excerpt($fresh->post_title, 80, '…'), $post->ID));
    }

    /* --------------------------------------------------------------- trash */

    private static function load_many(array $ids, ishop_MCP_Call $call, $cap) {
        $posts = array();
        foreach ($ids as $id) {
            $post = ishop_MCP_Content::load_post($id, $call, $cap);
            if (is_array($post)) {
                return $post;
            }
            $posts[] = $post;
        }

        return $posts;
    }

    private static function titles(array $posts) {
        return implode('، ', array_map(function ($p) {
            return sprintf('«%s» (#%d، %s)', $p->post_title, $p->ID, $p->post_type);
        }, $posts));
    }

    public static function trash_post($args, ishop_MCP_Call $call) {
        $posts = self::load_many($args['ids'], $call, 'delete_post');
        if (isset($posts['is_error'])) {
            return $posts;
        }
        foreach ($posts as $p) {
            if ('trash' === $p->post_status) {
                return $call->error(sprintf('#%d is already in the trash.', $p->ID), 'already_trashed');
            }
            if (!EMPTY_TRASH_DAYS) {
                return $call->error('Trash is disabled on this site (EMPTY_TRASH_DAYS = 0); trashing would delete permanently.', 'trash_disabled');
            }
        }

        $reasons = array('انتقال به زباله‌دان');
        foreach ($posts as $p) {
            if (ishop_MCP_Policy::is_critical_post($p->ID)) {
                $reasons[] = 'شامل صفحه حیاتی فروشگاه';
                break;
            }
        }
        $gate = $call->gate(array('destructive'), count($posts), 'انتقال به زباله‌دان: ' . self::titles($posts), $reasons);
        if (true !== $gate) {
            return $gate;
        }

        if ($call->dry_run) {
            return $call->dry(array('would_trash' => array_map(function ($p) {
                return ishop_MCP_Content::format_post($p, false);
            }, $posts)), 'پیش‌نمایش حذف');
        }

        $before = array();
        $after  = array();
        $failed = array();
        foreach ($posts as $p) {
            if (wp_trash_post($p->ID)) {
                $before[] = array('id' => (int) $p->ID, 'post_status' => $p->post_status);
                $after[]  = array('id' => (int) $p->ID, 'post_status' => 'trash');
            } else {
                $failed[] = (int) $p->ID;
            }
        }

        if (!$before) {
            return $call->error('Nothing was trashed.', 'trash_failed', array('failed' => $failed));
        }

        $call->record('post', $before[0]['id'], $before, $after, true);

        return $call->ok(array(
            'trashed' => wp_list_pluck($before, 'id'),
            'failed'  => $failed,
            'message' => 'Moved to trash. Use restore_post to undo.',
        ), 'انتقال به زباله‌دان: ' . self::titles($posts));
    }

    public static function restore_post($args, ishop_MCP_Call $call) {
        $posts = self::load_many($args['ids'], $call, 'delete_post');
        if (isset($posts['is_error'])) {
            return $posts;
        }
        $classes = array('write');
        foreach ($posts as $p) {
            if ('trash' !== $p->post_status) {
                return $call->error(sprintf('#%d is not in the trash.', $p->ID), 'not_trashed');
            }
            if ('publish' === get_post_meta($p->ID, '_wp_trash_meta_status', true)) {
                $classes[] = 'publish';
            }
        }

        $gate = $call->gate($classes, count($posts), 'بازگردانی از زباله‌دان: ' . self::titles($posts));
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('would_restore' => wp_list_pluck($posts, 'ID')), 'پیش‌نمایش بازگردانی');
        }

        $result = self::untrash(wp_list_pluck($posts, 'ID'));
        if (!$result['before']) {
            return $call->error('Nothing was restored.', 'restore_failed');
        }
        $call->record('post', $result['before'][0]['id'], $result['before'], $result['after'], true);

        return $call->ok(array('restored' => $result['after']), 'بازگردانی: ' . self::titles($posts));
    }

    /** Untrash, restoring each item's previous status. */
    public static function untrash(array $ids) {
        $before = array();
        $after  = array();
        add_filter('wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10, 3);
        foreach ($ids as $id) {
            if (wp_untrash_post((int) $id)) {
                $before[] = array('id' => (int) $id, 'post_status' => 'trash');
                $after[]  = array('id' => (int) $id, 'post_status' => get_post_status($id));
            }
        }
        remove_filter('wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10);

        return array('before' => $before, 'after' => $after);
    }

    public static function delete_post_permanently($args, ishop_MCP_Call $call) {
        $posts = self::load_many($args['ids'], $call, 'delete_post');
        if (isset($posts['is_error'])) {
            return $posts;
        }
        foreach ($posts as $p) {
            if ('trash' !== $p->post_status) {
                return $call->error(sprintf('#%d is not in the trash. Move it to the trash first (trash_post).', $p->ID), 'not_trashed');
            }
        }

        $gate = $call->gate(array('dangerous'), count($posts), 'حذف دائمی: ' . self::titles($posts));
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('would_delete_permanently' => wp_list_pluck($posts, 'ID')), 'پیش‌نمایش حذف دائمی');
        }

        $deleted = array();
        $before  = array();
        foreach ($posts as $p) {
            $snapshot = array('id' => (int) $p->ID, 'type' => $p->post_type, 'title' => $p->post_title, 'content' => ishop_MCP_Content::short($p->post_content, 20000));
            if (wp_delete_post($p->ID, true)) {
                $deleted[] = (int) $p->ID;
                $before[]  = $snapshot;
            }
        }
        $call->record('post', $deleted ? $deleted[0] : 0, $before, array('deleted' => $deleted), false);

        return $call->ok(array('deleted' => $deleted), 'حذف دائمی: ' . self::titles($posts));
    }

    /* -------------------------------------------------------------- revert */

    public static function revert_create_post($before, $after, $force) {
        $id   = isset($after['created']) ? (int) $after['created'] : 0;
        $post = get_post($id);
        if (!$post) {
            return new WP_Error('gone', 'The created item no longer exists.');
        }
        if ('trash' === $post->post_status) {
            return new WP_Error('noop', 'The created item is already in the trash.');
        }
        if (!current_user_can('delete_post', $id)) {
            return new WP_Error('forbidden', 'Not allowed to trash this item.');
        }

        return wp_trash_post($id) ? sprintf('#%d moved to trash.', $id) : new WP_Error('failed', 'Could not trash the item.');
    }

    public static function revert_update_post($before, $after, $force, $object_id) {
        $post = get_post((int) $object_id);
        if (!$post) {
            return new WP_Error('gone', 'The item no longer exists.');
        }
        if (!current_user_can('edit_post', $post->ID)) {
            return new WP_Error('forbidden', 'Not allowed to edit this item.');
        }

        $fields_before = isset($before['fields']) ? (array) $before['fields'] : array();
        $fields_after  = isset($after['fields']) ? (array) $after['fields'] : array();

        if (!$force) {
            $now = self::current_values($post, $fields_after);
            foreach ($fields_after as $field => $value) {
                if (!ishop_MCP_Content::same($now[$field], $value)) {
                    return new WP_Error('conflict', sprintf('"%s" was changed again after this action; revert refused to avoid overwriting newer work.', $field));
                }
            }
            if (!empty($after['terms'])) {
                foreach ($after['terms'] as $tax => $ids) {
                    $cur = ishop_MCP_Content::post_term_ids($post->ID, $tax);
                    $ids = array_map('intval', (array) $ids);
                    sort($cur);
                    sort($ids);
                    if ($cur !== $ids) {
                        return new WP_Error('conflict', sprintf('Terms of "%s" changed again after this action.', $tax));
                    }
                }
            }
        }

        $core = $fields_before;
        unset($core['thumbnail_id']);
        if ($core) {
            $postarr = array_merge(array('ID' => (int) $post->ID), $core);
            if (isset($core['post_date'])) {
                $postarr['post_date_gmt'] = get_gmt_from_date($core['post_date']);
                $postarr['edit_date']     = true;
            }
            $res = wp_update_post(wp_slash($postarr), true);
            if (is_wp_error($res)) {
                return $res;
            }
        }
        if (array_key_exists('thumbnail_id', $fields_before)) {
            if ($fields_before['thumbnail_id']) {
                set_post_thumbnail($post->ID, (int) $fields_before['thumbnail_id']);
            } else {
                delete_post_thumbnail($post->ID);
            }
        }
        if (!empty($before['terms'])) {
            foreach ($before['terms'] as $tax => $ids) {
                wp_set_object_terms($post->ID, array_map('intval', (array) $ids), $tax);
            }
        }
        if (!empty($before['meta'])) {
            foreach ($before['meta'] as $k => $v) {
                if (null === $v) {
                    delete_post_meta($post->ID, $k);
                } else {
                    update_post_meta($post->ID, $k, wp_slash($v));
                }
            }
        }

        return sprintf('#%d restored to its previous values.', $post->ID);
    }

    public static function revert_trash_post($before, $after, $force) {
        $ids = array();
        foreach ((array) $before as $row) {
            $id = (int) $row['id'];
            if ('trash' !== get_post_status($id)) {
                if (!$force) {
                    return new WP_Error('conflict', sprintf('#%d is no longer in the trash.', $id));
                }
                continue;
            }
            if (!current_user_can('delete_post', $id)) {
                return new WP_Error('forbidden', sprintf('Not allowed to restore #%d.', $id));
            }
            $ids[] = $id;
        }
        $result = self::untrash($ids);

        return sprintf('%d item(s) restored from trash.', count($result['after']));
    }

    public static function revert_restore_post($before, $after, $force) {
        $count = 0;
        foreach ((array) $after as $row) {
            $id = (int) $row['id'];
            if (!current_user_can('delete_post', $id) || 'trash' === get_post_status($id)) {
                continue;
            }
            if (wp_trash_post($id)) {
                $count++;
            }
        }

        return sprintf('%d item(s) moved back to trash.', $count);
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Posts', 'register'));
