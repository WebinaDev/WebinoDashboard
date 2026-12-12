<?php
/**
 * MCP tools: taxonomy terms (categories, tags, product categories, brands...).
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Terms {

    public static function register() {
        $tax_prop = array('type' => 'string', 'description' => 'Taxonomy name, e.g. category, post_tag, product_cat, product_tag, product_brand.');

        ishop_MCP_Tools::register(array(
            'name'        => 'list_terms',
            'title'       => 'List terms',
            'description' => 'List or search terms of an allowed taxonomy.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array(
                'taxonomy'   => $tax_prop,
                'search'     => array('type' => 'string'),
                'parent'     => array('type' => 'integer', 'minimum' => 0),
                'hide_empty' => array('type' => 'boolean', 'default' => false),
                'orderby'    => array('type' => 'string', 'enum' => array('name', 'count', 'id', 'slug'), 'default' => 'name'),
            ), ishop_MCP_Tools::paging_props(100, 50)), array('taxonomy')),
            'min_mode'    => 'read',
            'handler'     => array(__CLASS__, 'list_terms'),
        ));

        $term_fields = array(
            'name'        => array('type' => 'string', 'maxLength' => 200),
            'slug'        => array('type' => 'string', 'maxLength' => 200),
            'description' => array('type' => 'string'),
            'parent'      => array('type' => 'integer', 'minimum' => 0),
        );

        ishop_MCP_Tools::register(array(
            'name'        => 'create_term',
            'title'       => 'Create a term',
            'description' => 'Create a category/tag/term in an allowed taxonomy.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array('taxonomy' => $tax_prop), $term_fields, array('dry_run' => ishop_MCP_Tools::dry_run_prop())), array('taxonomy', 'name')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'create_term'),
            'revert'      => array(__CLASS__, 'revert_create_term'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'update_term',
            'title'       => 'Update a term',
            'description' => 'Rename a term or change its slug, description or parent. Changing a slug changes public URLs and needs approval in normal mode.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array('id' => array('type' => 'integer', 'minimum' => 1), 'taxonomy' => $tax_prop), $term_fields, array('dry_run' => ishop_MCP_Tools::dry_run_prop())), array('id', 'taxonomy')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'update_term'),
            'revert'      => array(__CLASS__, 'revert_update_term'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'delete_term',
            'title'       => 'Delete a term',
            'description' => 'Delete a term (items keep existing, they just lose this term). Queued for admin approval in normal mode.',
            'schema'      => ishop_MCP_Tools::object_schema(array('id' => array('type' => 'integer', 'minimum' => 1), 'taxonomy' => $tax_prop, 'dry_run' => ishop_MCP_Tools::dry_run_prop()), array('id', 'taxonomy')),
            'min_mode'    => 'normal',
            'annotations' => array('destructiveHint' => true),
            'handler'     => array(__CLASS__, 'delete_term'),
            'revert'      => array(__CLASS__, 'revert_delete_term'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'set_post_terms',
            'title'       => 'Set terms of an item',
            'description' => 'Assign terms of one taxonomy to a post/page/product. mode "append" adds, "replace" overwrites.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'post_id'  => array('type' => 'integer', 'minimum' => 1),
                'taxonomy' => $tax_prop,
                'terms'    => array('type' => 'array', 'items' => array('type' => array('integer', 'string')), 'maxItems' => 100),
                'mode'     => array('type' => 'string', 'enum' => array('append', 'replace'), 'default' => 'append'),
                'dry_run'  => ishop_MCP_Tools::dry_run_prop(),
            ), array('post_id', 'taxonomy', 'terms')),
            'min_mode'    => 'normal',
            'handler'     => array(__CLASS__, 'set_post_terms'),
            'revert'      => array(__CLASS__, 'revert_set_post_terms'),
        ));
    }

    /** @return WP_Taxonomy|array taxonomy object or error result */
    private static function taxonomy($name, ishop_MCP_Call $call, $cap = '') {
        $name = sanitize_key($name);
        $tax  = get_taxonomy($name);
        if (!$tax || !ishop_MCP_Policy::taxonomy_allowed($name)) {
            return $call->error(sprintf('Taxonomy "%s" is not managed through MCP. Call list_post_types.', $name), 'taxonomy_not_allowed');
        }
        if ($cap && !current_user_can($tax->cap->$cap)) {
            return $call->error('Your user is not allowed to do this with this taxonomy.', 'forbidden');
        }

        return $tax;
    }

    private static function format_term($term) {
        return array(
            'id'          => (int) $term->term_id,
            'name'        => $term->name,
            'slug'        => urldecode($term->slug),
            'taxonomy'    => $term->taxonomy,
            'parent'      => (int) $term->parent,
            'count'       => (int) $term->count,
            'description' => wp_html_excerpt(wp_strip_all_tags($term->description), 300, '…'),
            'link'        => get_term_link($term),
        );
    }

    private static function protected_term($term) {
        $defaults = array((int) get_option('default_category'), (int) get_option('default_product_cat'));

        return in_array((int) $term->term_id, $defaults, true);
    }

    public static function list_terms($args, ishop_MCP_Call $call) {
        $tax = self::taxonomy($args['taxonomy'], $call);
        if (is_array($tax)) {
            return $tax;
        }
        $per_page = isset($args['per_page']) ? (int) $args['per_page'] : 50;
        $page     = isset($args['page']) ? (int) $args['page'] : 1;
        $query    = array(
            'taxonomy'   => $tax->name,
            'hide_empty' => !empty($args['hide_empty']),
            'number'     => $per_page,
            'offset'     => ($page - 1) * $per_page,
            'orderby'    => isset($args['orderby']) && 'id' === $args['orderby'] ? 'term_id' : (isset($args['orderby']) ? $args['orderby'] : 'name'),
        );
        if (!empty($args['search'])) {
            $query['search'] = $args['search'];
        }
        if (isset($args['parent'])) {
            $query['parent'] = (int) $args['parent'];
        }
        $terms = get_terms($query);
        if (is_wp_error($terms)) {
            return $call->error($terms->get_error_message(), 'query_failed');
        }
        $count_query = $query;
        unset($count_query['number'], $count_query['offset']);
        $total = wp_count_terms($count_query);

        return $call->ok(array(
            'items' => array_map(array(__CLASS__, 'format_term'), $terms),
            'total' => is_wp_error($total) ? count($terms) : (int) $total,
            'page'  => $page,
        ), sprintf('فهرست %s', $tax->name));
    }

    public static function create_term($args, ishop_MCP_Call $call) {
        $tax = self::taxonomy($args['taxonomy'], $call, 'edit_terms');
        if (is_array($tax)) {
            return $tax;
        }
        $name = trim(wp_strip_all_tags($args['name']));
        if ('' === $name) {
            return $call->error('Name is required.', 'invalid_arguments');
        }
        $extra = array();
        if (!empty($args['slug'])) {
            $extra['slug'] = sanitize_title($args['slug']);
        }
        if (isset($args['description'])) {
            $extra['description'] = wp_kses_post($args['description']);
        }
        if (!empty($args['parent'])) {
            if (!$tax->hierarchical || !term_exists((int) $args['parent'], $tax->name)) {
                return $call->error('Parent must be an existing term of this hierarchical taxonomy.', 'invalid_parent');
            }
            $extra['parent'] = (int) $args['parent'];
        }
        if (term_exists($name, $tax->name, isset($extra['parent']) ? $extra['parent'] : 0)) {
            return $call->error('A term with this name already exists here.', 'exists');
        }

        $gate = $call->gate(array('write'), 1, sprintf('ایجاد «%s» در %s', $name, $tax->labels->name));
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('would_create' => array_merge(array('name' => $name, 'taxonomy' => $tax->name), $extra)));
        }

        $res = wp_insert_term($name, $tax->name, $extra);
        if (is_wp_error($res)) {
            return $call->error($res->get_error_message(), 'insert_failed');
        }
        $term = get_term($res['term_id'], $tax->name);
        $call->record('term', $term->term_id, null, array('created' => (int) $term->term_id, 'taxonomy' => $tax->name), true);

        return $call->ok(array('term' => self::format_term($term)), sprintf('ایجاد «%s» در %s', $name, $tax->name));
    }

    private static function term_state($term) {
        return array(
            'name'        => $term->name,
            'slug'        => urldecode($term->slug),
            'description' => $term->description,
            'parent'      => (int) $term->parent,
        );
    }

    public static function update_term($args, ishop_MCP_Call $call) {
        $tax = self::taxonomy($args['taxonomy'], $call);
        if (is_array($tax)) {
            return $tax;
        }
        $term = get_term((int) $args['id'], $tax->name);
        if (!$term || is_wp_error($term)) {
            return $call->error('Term not found.', 'not_found');
        }
        if (!current_user_can('edit_term', $term->term_id)) {
            return $call->error('Your user cannot edit this term.', 'forbidden');
        }

        $wanted = array();
        if (isset($args['name'])) {
            $wanted['name'] = trim(wp_strip_all_tags($args['name']));
        }
        if (isset($args['slug'])) {
            $wanted['slug'] = sanitize_title($args['slug']);
        }
        if (isset($args['description'])) {
            $wanted['description'] = wp_kses_post($args['description']);
        }
        if (isset($args['parent'])) {
            $parent = (int) $args['parent'];
            if ($parent && (!$tax->hierarchical || !term_exists($parent, $tax->name) || $parent === (int) $term->term_id)) {
                return $call->error('Invalid parent.', 'invalid_parent');
            }
            $wanted['parent'] = $parent;
        }

        $current = self::term_state($term);
        $changes = array();
        foreach ($wanted as $k => $v) {
            if (!ishop_MCP_Content::same($current[$k], $v)) {
                $changes[$k] = $v;
            }
        }
        if (!$changes) {
            return $call->ok(array('changed' => false, 'message' => 'Nothing to change.'), 'بدون تغییر');
        }

        $classes = array('write');
        $reasons = array();
        if (isset($changes['slug'])) {
            $classes[] = 'destructive';
            $reasons[] = 'تغییر نامک (آدرس) دسته';
        }
        $before = array_intersect_key($current, $changes);
        $gate   = $call->gate($classes, 1, sprintf("ویرایش «%s» (%s #%d):\n%s", $term->name, $tax->name, $term->term_id, implode("\n", ishop_MCP_Content::diff_lines($before, $changes))), $reasons);
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('diff' => ishop_MCP_Content::diff_output($before, $changes)));
        }

        $res = wp_update_term($term->term_id, $tax->name, $changes);
        if (is_wp_error($res)) {
            return $call->error($res->get_error_message(), 'update_failed');
        }
        $fresh = get_term($term->term_id, $tax->name);
        $call->record('term', $term->term_id, array('taxonomy' => $tax->name, 'fields' => $before), array('taxonomy' => $tax->name, 'fields' => array_intersect_key(self::term_state($fresh), $changes)), true);

        return $call->ok(array('term' => self::format_term($fresh)), sprintf('ویرایش «%s»', $fresh->name));
    }

    public static function delete_term($args, ishop_MCP_Call $call) {
        $tax = self::taxonomy($args['taxonomy'], $call);
        if (is_array($tax)) {
            return $tax;
        }
        $term = get_term((int) $args['id'], $tax->name);
        if (!$term || is_wp_error($term)) {
            return $call->error('Term not found.', 'not_found');
        }
        if (!current_user_can('delete_term', $term->term_id)) {
            return $call->error('Your user cannot delete this term.', 'forbidden');
        }
        if (self::protected_term($term)) {
            return $call->error('This is the default term of its taxonomy and cannot be deleted.', 'protected_term');
        }

        $gate = $call->gate(array('destructive'), 1, sprintf('حذف «%s» از %s (#%d، %d مورد متصل)', $term->name, $tax->labels->name, $term->term_id, $term->count));
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('would_delete' => self::format_term($term)));
        }

        $objects = get_objects_in_term($term->term_id, $tax->name);
        $state   = array_merge(self::term_state($term), array(
            'id'       => (int) $term->term_id,
            'taxonomy' => $tax->name,
            'objects'  => is_wp_error($objects) ? array() : array_slice(array_map('intval', $objects), 0, 5000),
        ));

        $res = wp_delete_term($term->term_id, $tax->name);
        if (!$res || is_wp_error($res)) {
            return $call->error('Delete failed.', 'delete_failed');
        }
        $call->record('term', $term->term_id, $state, array('deleted' => true), true);

        return $call->ok(array('deleted' => (int) $term->term_id), sprintf('حذف «%s» از %s', $term->name, $tax->name));
    }

    public static function set_post_terms($args, ishop_MCP_Call $call) {
        $post = ishop_MCP_Content::load_post($args['post_id'], $call, 'edit_post');
        if (is_array($post)) {
            return $post;
        }
        $taxonomy = sanitize_key($args['taxonomy']);
        $prepared = ishop_MCP_Content::prepare_terms(array($taxonomy => $args['terms']), $post->post_type, true);
        if (is_wp_error($prepared)) {
            return $call->error($prepared->get_error_message(), $prepared->get_error_code());
        }

        $append  = !isset($args['mode']) || 'append' === $args['mode'];
        $old_ids = ishop_MCP_Content::post_term_ids($post->ID, $taxonomy);
        $new_ids = $append ? array_values(array_unique(array_merge($old_ids, $prepared[$taxonomy]['ids']))) : $prepared[$taxonomy]['ids'];
        sort($old_ids);
        sort($new_ids);
        if ($old_ids === $new_ids && !$prepared[$taxonomy]['created']) {
            return $call->ok(array('changed' => false, 'message' => 'Nothing to change.'), 'بدون تغییر');
        }

        $classes = array('write');
        if (ishop_MCP_Policy::is_critical_post($post->ID)) {
            $classes[] = 'destructive';
        }
        $gate = $call->gate($classes, 1, sprintf('تغییر %s برای «%s» (#%d)', $taxonomy, $post->post_title, $post->ID));
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('from' => $old_ids, 'to' => $new_ids, 'new_terms' => $prepared[$taxonomy]['created']));
        }

        $prepared = ishop_MCP_Content::prepare_terms(array($taxonomy => $args['terms']), $post->post_type, false);
        if (is_wp_error($prepared)) {
            return $call->error($prepared->get_error_message(), $prepared->get_error_code());
        }
        $res = wp_set_object_terms($post->ID, $prepared[$taxonomy]['ids'], $taxonomy, $append);
        if (is_wp_error($res)) {
            return $call->error($res->get_error_message(), 'update_failed');
        }
        $after = ishop_MCP_Content::post_term_ids($post->ID, $taxonomy);
        $call->record('post', $post->ID, array('terms' => array($taxonomy => $old_ids)), array('terms' => array($taxonomy => $after)), true);

        return $call->ok(array('post_id' => (int) $post->ID, 'taxonomy' => $taxonomy, 'terms' => ishop_MCP_Content::post_terms($post->ID, $post->post_type)[$taxonomy]), sprintf('تغییر %s برای «%s»', $taxonomy, wp_html_excerpt($post->post_title, 60, '…')));
    }

    /* -------------------------------------------------------------- revert */

    public static function revert_create_term($before, $after, $force) {
        $id  = isset($after['created']) ? (int) $after['created'] : 0;
        $tax = isset($after['taxonomy']) ? $after['taxonomy'] : '';
        $term = get_term($id, $tax);
        if (!$term || is_wp_error($term)) {
            return new WP_Error('gone', 'The created term no longer exists.');
        }
        if (!$force && $term->count > 0) {
            return new WP_Error('conflict', 'The term is now used by items; revert refused.');
        }
        if (!current_user_can('delete_term', $id)) {
            return new WP_Error('forbidden', 'Not allowed to delete this term.');
        }
        $res = wp_delete_term($id, $tax);

        return ($res && !is_wp_error($res)) ? 'Term deleted.' : new WP_Error('failed', 'Could not delete the term.');
    }

    public static function revert_update_term($before, $after, $force, $object_id) {
        $tax  = isset($before['taxonomy']) ? $before['taxonomy'] : '';
        $term = get_term((int) $object_id, $tax);
        if (!$term || is_wp_error($term)) {
            return new WP_Error('gone', 'The term no longer exists.');
        }
        if (!current_user_can('edit_term', $term->term_id)) {
            return new WP_Error('forbidden', 'Not allowed to edit this term.');
        }
        if (!$force) {
            $now = self::term_state($term);
            foreach ((array) $after['fields'] as $k => $v) {
                if (!ishop_MCP_Content::same($now[$k], $v)) {
                    return new WP_Error('conflict', sprintf('"%s" was changed again after this action.', $k));
                }
            }
        }
        $res = wp_update_term($term->term_id, $tax, (array) $before['fields']);

        return is_wp_error($res) ? $res : 'Term restored.';
    }

    public static function revert_delete_term($before, $after, $force) {
        $tax = isset($before['taxonomy']) ? $before['taxonomy'] : '';
        $taxonomy = get_taxonomy($tax);
        if (!$taxonomy || !current_user_can($taxonomy->cap->edit_terms)) {
            return new WP_Error('forbidden', 'Not allowed to recreate this term.');
        }
        $parent = (int) $before['parent'];
        if ($parent && !term_exists($parent, $tax)) {
            $parent = 0;
        }
        $res = wp_insert_term($before['name'], $tax, array('slug' => $before['slug'], 'description' => $before['description'], 'parent' => $parent));
        if (is_wp_error($res)) {
            return $res;
        }
        $new_id = (int) $res['term_id'];
        foreach ((array) $before['objects'] as $object_id) {
            wp_add_object_terms((int) $object_id, $new_id, $tax);
        }

        return sprintf('Term recreated as #%d and re-assigned to %d item(s).', $new_id, count((array) $before['objects']));
    }

    public static function revert_set_post_terms($before, $after, $force, $object_id) {
        $post_id = (int) $object_id;
        if (!current_user_can('edit_post', $post_id)) {
            return new WP_Error('forbidden', 'Not allowed to edit this item.');
        }
        foreach ((array) $before['terms'] as $tax => $ids) {
            if (!$force) {
                $cur  = ishop_MCP_Content::post_term_ids($post_id, $tax);
                $want = array_map('intval', (array) $after['terms'][$tax]);
                sort($cur);
                sort($want);
                if ($cur !== $want) {
                    return new WP_Error('conflict', 'Terms changed again after this action.');
                }
            }
            wp_set_object_terms($post_id, array_map('intval', (array) $ids), $tax);
        }

        return 'Terms restored.';
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Terms', 'register'));
