<?php
/**
 * Shared helpers for the content tools (posts, terms, products).
 */

defined('ABSPATH') || exit;

class ishop_MCP_Content {

    const MAX_CONTENT_BYTES = 204800;

    /** Load a post the key may touch, or return a finished error result. */
    public static function load_post($id, ishop_MCP_Call $call, $cap = 'edit_post') {
        $post = get_post((int) $id);
        if (!$post) {
            return $call->error(sprintf('Post #%d not found.', (int) $id), 'not_found');
        }
        if (!ishop_MCP_Policy::post_type_allowed($post->post_type, $call->key())) {
            return $call->error(sprintf('Post type "%s" is not managed through MCP on this site.', $post->post_type), 'post_type_not_allowed');
        }
        if ($cap && !current_user_can($cap, $post->ID)) {
            return $call->error(sprintf('Your WordPress user is not allowed to do this with post #%d.', $post->ID), 'forbidden');
        }

        return $post;
    }

    public static function is_elementor($post_id) {
        return 'builder' === get_post_meta($post_id, '_elementor_edit_mode', true);
    }

    /** Normal mode always runs content through kses, even for administrators. */
    public static function sanitize_html($html, ishop_MCP_Call $call) {
        $html = (string) $html;
        if ('full' === $call->mode() && current_user_can('unfiltered_html')) {
            return $html;
        }

        // kses keeps the inner text of removed tags; drop script/style blocks entirely.
        $html = preg_replace('@<(script|style)\b[^>]*>.*?</\1\s*>@is', '', $html);

        return wp_kses_post($html);
    }

    public static function sanitize_title_text($title) {
        return trim(wp_strip_all_tags((string) $title));
    }

    public static function plain_excerpt($post, $length = 200) {
        $text = '' !== $post->post_excerpt ? $post->post_excerpt : $post->post_content;
        $text = wp_strip_all_tags(strip_shortcodes((string) $text));
        $text = trim(preg_replace('/\s+/u', ' ', $text));

        return wp_html_excerpt($text, $length, '…');
    }

    /** @return array taxonomy => [{id, name, slug}] limited to allowed taxonomies */
    public static function post_terms($post_id, $type) {
        $out = array();
        foreach (get_object_taxonomies($type) as $tax) {
            if (!ishop_MCP_Policy::taxonomy_allowed($tax)) {
                continue;
            }
            $terms = get_the_terms($post_id, $tax);
            $out[$tax] = array();
            if ($terms && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $out[$tax][] = array('id' => (int) $term->term_id, 'name' => $term->name, 'slug' => $term->slug);
                }
            }
        }

        return $out;
    }

    public static function post_term_ids($post_id, $tax) {
        $ids = wp_get_object_terms($post_id, $tax, array('fields' => 'ids'));

        return is_wp_error($ids) ? array() : array_map('intval', $ids);
    }

    public static function featured_image($post_id) {
        $thumb = (int) get_post_thumbnail_id($post_id);

        return $thumb ? array('id' => $thumb, 'url' => (string) wp_get_attachment_image_url($thumb, 'full')) : null;
    }

    /** Public (non-protected) meta, scalar values only, size-capped. */
    public static function public_meta($post_id) {
        $out = array();
        foreach ((array) get_post_meta($post_id) as $key => $values) {
            if (is_protected_meta($key, 'post') || count($out) >= 50) {
                continue;
            }
            $value = isset($values[0]) ? maybe_unserialize($values[0]) : '';
            if (!is_scalar($value)) {
                continue;
            }
            $out[$key] = is_string($value) ? wp_html_excerpt($value, 1000, '…') : $value;
        }

        return $out;
    }

    public static function format_post($post, $full = false) {
        $author = get_userdata((int) $post->post_author);
        $data   = array(
            'id'        => (int) $post->ID,
            'type'      => $post->post_type,
            'status'    => $post->post_status,
            'title'     => $post->post_title,
            'slug'      => urldecode($post->post_name),
            'link'      => 'publish' === $post->post_status ? get_permalink($post) : get_preview_post_link($post),
            'date'      => $post->post_date,
            'modified'  => $post->post_modified,
            'author'    => array('id' => (int) $post->post_author, 'name' => $author ? $author->display_name : ''),
            'parent'    => (int) $post->post_parent,
            'elementor' => self::is_elementor($post->ID),
        );

        if (!$full) {
            $data['excerpt'] = self::plain_excerpt($post);

            return $data;
        }

        $content   = (string) $post->post_content;
        $truncated = strlen($content) > self::MAX_CONTENT_BYTES;
        if ($truncated) {
            $content = mb_strcut($content, 0, self::MAX_CONTENT_BYTES, 'UTF-8');
        }

        $data['content']           = $content;
        $data['content_truncated'] = $truncated;
        $data['excerpt']           = $post->post_excerpt;
        $data['menu_order']        = (int) $post->menu_order;
        $data['comment_status']    = $post->comment_status;
        $data['has_password']      = '' !== $post->post_password;
        $data['template']          = (string) get_page_template_slug($post);
        $data['featured_image']    = self::featured_image($post->ID);
        $data['terms']             = self::post_terms($post->ID, $post->post_type);
        $data['meta']              = self::public_meta($post->ID);
        $data['is_critical_page']  = ishop_MCP_Policy::is_critical_post($post->ID);
        $data['edit_link']         = admin_url('post.php?post=' . (int) $post->ID . '&action=edit');

        $warnings = array();
        if ($data['elementor']) {
            $warnings[] = 'Built with Elementor: the visible page comes from Elementor data, not post_content. Changing content here will not change what visitors see.';
        }
        if ($data['is_critical_page']) {
            $warnings[] = 'Critical store page (home/blog/shop/cart/checkout/account/terms/privacy): changes need admin approval in normal mode.';
        }
        if ($warnings) {
            $data['warnings'] = $warnings;
        }

        return $data;
    }

    /**
     * Resolve term IDs / names / slugs. With $dry, missing terms are only reported.
     *
     * @return array|WP_Error ['ids' => int[], 'created' => string[]]
     */
    public static function resolve_terms($taxonomy, array $values, $create = true, $dry = false) {
        $tax = get_taxonomy($taxonomy);
        if (!$tax || !ishop_MCP_Policy::taxonomy_allowed($taxonomy)) {
            return new WP_Error('taxonomy_not_allowed', sprintf('Taxonomy "%s" is not managed through MCP on this site.', $taxonomy));
        }

        $ids     = array();
        $created = array();
        foreach ($values as $value) {
            if (is_int($value) || (is_string($value) && ctype_digit($value))) {
                $term = get_term((int) $value, $taxonomy);
                if (!$term || is_wp_error($term)) {
                    return new WP_Error('term_not_found', sprintf('Term #%d does not exist in "%s".', (int) $value, $taxonomy));
                }
                $ids[] = (int) $term->term_id;
                continue;
            }

            $name = trim(wp_strip_all_tags((string) $value));
            if ('' === $name) {
                continue;
            }
            $term = get_term_by('name', $name, $taxonomy);
            if (!$term) {
                $term = get_term_by('slug', sanitize_title($name), $taxonomy);
            }
            if ($term) {
                $ids[] = (int) $term->term_id;
                continue;
            }

            if (!$create || !current_user_can($tax->cap->edit_terms)) {
                return new WP_Error('term_not_found', sprintf('Term "%s" does not exist in "%s" and cannot be created.', $name, $taxonomy));
            }
            $created[] = $name;
            if ($dry) {
                continue;
            }
            $inserted = wp_insert_term($name, $taxonomy);
            if (is_wp_error($inserted)) {
                return $inserted;
            }
            $ids[] = (int) $inserted['term_id'];
        }

        return array('ids' => array_values(array_unique($ids)), 'created' => $created);
    }

    /**
     * Validate a {taxonomy: [terms]} map for a post type.
     *
     * @return array|WP_Error taxonomy => ['ids' => [], 'created' => []]
     */
    public static function prepare_terms(array $terms, $post_type, $dry = true) {
        $out = array();
        foreach ($terms as $taxonomy => $values) {
            $taxonomy = sanitize_key($taxonomy);
            if (!is_object_in_taxonomy($post_type, $taxonomy)) {
                return new WP_Error('taxonomy_mismatch', sprintf('Taxonomy "%s" is not used by post type "%s".', $taxonomy, $post_type));
            }
            $tax = get_taxonomy($taxonomy);
            if (!$tax || !current_user_can($tax->cap->assign_terms)) {
                return new WP_Error('forbidden', sprintf('Your user cannot assign terms of "%s".', $taxonomy));
            }
            $resolved = self::resolve_terms($taxonomy, is_array($values) ? $values : array($values), true, $dry);
            if (is_wp_error($resolved)) {
                return $resolved;
            }
            $out[$taxonomy] = $resolved;
        }

        return $out;
    }

    /**
     * Validate a meta map. Protected keys (starting with "_") are never writable.
     * Normal mode may only change keys that are registered or already present.
     *
     * @return true|WP_Error
     */
    public static function validate_meta(array $meta, $post_id, $post_type, ishop_MCP_Call $call) {
        $registered = array_merge(get_registered_meta_keys('post', ''), get_registered_meta_keys('post', $post_type));
        $allow_list = (array) apply_filters('ishop_mcp_writable_meta_keys', array(), $post_type);

        foreach ($meta as $key => $value) {
            $key = (string) $key;
            if ('' === $key || strlen($key) > 191 || is_protected_meta($key, 'post')) {
                return new WP_Error('protected_meta', sprintf('Meta key "%s" is protected and cannot be changed through MCP.', $key));
            }
            if (null !== $value && !is_scalar($value)) {
                return new WP_Error('invalid_meta', sprintf('Meta "%s" must be a string, number, boolean or null (null deletes it).', $key));
            }
            if ('full' === $call->mode()) {
                continue;
            }
            $exists = $post_id && metadata_exists('post', $post_id, $key);
            if (!$exists && !isset($registered[$key]) && !in_array($key, $allow_list, true)) {
                return new WP_Error('meta_not_allowed', sprintf('Creating new meta key "%s" needs a full-access key.', $key));
            }
        }

        return true;
    }

    public static function apply_meta($post_id, array $meta) {
        foreach ($meta as $key => $value) {
            if (null === $value) {
                delete_post_meta($post_id, $key);
            } else {
                update_post_meta($post_id, $key, wp_slash(is_string($value) ? wp_kses_post($value) : $value));
            }
        }
    }

    public static function meta_snapshot($post_id, array $keys) {
        $out = array();
        foreach ($keys as $key) {
            $out[$key] = metadata_exists('post', $post_id, $key) ? get_post_meta($post_id, $key, true) : null;
        }

        return $out;
    }

    public static function short($value, $len = 300) {
        if (is_array($value)) {
            $value = wp_json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        $value = (string) $value;

        return mb_strlen($value) > $len ? mb_substr($value, 0, $len) . '…' : $value;
    }

    /** Persian approval-preview line for a field diff. */
    public static function diff_lines(array $before, array $after, array $labels = array()) {
        $lines = array();
        foreach ($after as $field => $new) {
            $old   = array_key_exists($field, $before) ? $before[$field] : null;
            $label = isset($labels[$field]) ? $labels[$field] : $field;
            if (in_array($field, array('post_content', 'content', 'description'), true)) {
                $lines[] = sprintf('%s: %d → %d کاراکتر', $label, mb_strlen((string) $old), mb_strlen((string) $new));
                continue;
            }
            if (in_array($field, array('post_name', 'slug'), true)) {
                $old = urldecode((string) $old);
                $new = urldecode((string) $new);
            }
            $lines[] = sprintf('%s: «%s» → «%s»', $label, self::short($old, 120), self::short($new, 120));
        }

        return $lines;
    }

    /** Diff for dry-run output (long strings shortened). */
    public static function diff_output(array $before, array $after) {
        $out = array();
        foreach ($after as $field => $new) {
            $old         = array_key_exists($field, $before) ? $before[$field] : null;
            $out[$field] = array(
                'from' => is_string($old) ? self::short($old, 1500) : $old,
                'to'   => is_string($new) ? self::short($new, 1500) : $new,
            );
        }

        return $out;
    }

    /** Compare stored state with the current state (loose for numbers vs numeric strings). */
    public static function same($a, $b) {
        if (is_array($a) || is_array($b)) {
            $a = (array) $a;
            $b = (array) $b;
            if (count($a) !== count($b)) {
                return false;
            }
            foreach ($a as $k => $v) {
                if (!array_key_exists($k, $b) || !self::same($v, $b[$k])) {
                    return false;
                }
            }

            return true;
        }
        if (null === $a || null === $b) {
            return (null === $a || '' === $a) && (null === $b || '' === $b);
        }
        if (is_numeric($a) && is_numeric($b)) {
            return (float) $a === (float) $b;
        }
        if (is_bool($a) || is_bool($b)) {
            return (bool) $a === (bool) $b;
        }

        return (string) $a === (string) $b;
    }
}
