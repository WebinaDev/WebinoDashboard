<?php
/**
 * MCP tools: WooCommerce products. All writes go through the WooCommerce CRUD
 * API (setters + save()) so price lookup tables, caches, variable-product sync
 * and the theme's own price/stock hooks stay correct.
 */

defined('ABSPATH') || exit;

class ishop_MCP_Tools_Products {

    /** field => [setter, getter] */
    private static $fields = array(
        'name'               => array('set_name', 'get_name'),
        'status'             => array('set_status', 'get_status'),
        'description'        => array('set_description', 'get_description'),
        'short_description'  => array('set_short_description', 'get_short_description'),
        'sku'                => array('set_sku', 'get_sku'),
        'regular_price'      => array('set_regular_price', 'get_regular_price'),
        'sale_price'         => array('set_sale_price', 'get_sale_price'),
        'date_on_sale_from'  => array('set_date_on_sale_from', 'get_date_on_sale_from'),
        'date_on_sale_to'    => array('set_date_on_sale_to', 'get_date_on_sale_to'),
        'manage_stock'       => array('set_manage_stock', 'get_manage_stock'),
        'stock_quantity'     => array('set_stock_quantity', 'get_stock_quantity'),
        'stock_status'       => array('set_stock_status', 'get_stock_status'),
        'backorders'         => array('set_backorders', 'get_backorders'),
        'featured'           => array('set_featured', 'get_featured'),
        'catalog_visibility' => array('set_catalog_visibility', 'get_catalog_visibility'),
        'weight'             => array('set_weight', 'get_weight'),
        'image_id'           => array('set_image_id', 'get_image_id'),
        'categories'         => array('set_category_ids', 'get_category_ids'),
        'tags'               => array('set_tag_ids', 'get_tag_ids'),
    );

    private static $variation_fields = array('regular_price', 'sale_price', 'date_on_sale_from', 'date_on_sale_to', 'sku', 'manage_stock', 'stock_quantity', 'stock_status', 'backorders', 'status', 'description', 'image_id', 'weight');

    private static $labels = array(
        'name'          => 'نام',
        'status'        => 'وضعیت',
        'regular_price' => 'قیمت',
        'sale_price'    => 'قیمت فروش ویژه',
        'stock_quantity' => 'موجودی',
        'stock_status'  => 'وضعیت موجودی',
        'sku'           => 'شناسه (SKU)',
        'manage_stock'  => 'مدیریت موجودی',
        'categories'    => 'دسته‌ها',
        'tags'          => 'برچسب‌ها',
    );

    public static function available($ctx = array()) {
        return function_exists('wc_get_product') && ishop_MCP_Policy::post_type_allowed('product', isset($ctx['key']) ? $ctx['key'] : null);
    }

    /** Variation ID → parent product ID (on-sale filter). */
    public static function parent_or_self($id) {
        $parent = wp_get_post_parent_id($id);

        return $parent ? (int) $parent : (int) $id;
    }

    public static function register() {
        if (!function_exists('wc_get_product')) {
            return;
        }

        $price  = array('type' => array('string', 'number'), 'description' => 'Decimal number in store currency. Empty string removes it (sale price).');
        $change_props = array(
            'name'               => array('type' => 'string', 'maxLength' => 400),
            'status'             => array('type' => 'string', 'enum' => array('publish', 'draft', 'pending', 'private')),
            'description'        => array('type' => 'string'),
            'short_description'  => array('type' => 'string'),
            'sku'                => array('type' => 'string', 'maxLength' => 100),
            'regular_price'      => $price,
            'sale_price'         => $price,
            'date_on_sale_from'  => array('type' => 'string', 'description' => '"Y-m-d" or empty to clear.'),
            'date_on_sale_to'    => array('type' => 'string', 'description' => '"Y-m-d" or empty to clear.'),
            'manage_stock'       => array('type' => 'boolean'),
            'stock_quantity'     => array('type' => 'integer'),
            'stock_status'       => array('type' => 'string', 'enum' => array('instock', 'outofstock', 'onbackorder')),
            'backorders'         => array('type' => 'string', 'enum' => array('no', 'notify', 'yes')),
            'featured'           => array('type' => 'boolean'),
            'catalog_visibility' => array('type' => 'string', 'enum' => array('visible', 'catalog', 'search', 'hidden')),
            'weight'             => array('type' => array('string', 'number')),
            'image_id'           => array('type' => 'integer', 'minimum' => 0),
            'categories'         => array('type' => 'array', 'items' => array('type' => array('integer', 'string')), 'description' => 'product_cat IDs, names or slugs (replaces).'),
            'tags'               => array('type' => 'array', 'items' => array('type' => array('integer', 'string')), 'description' => 'product_tag IDs, names or slugs (replaces).'),
        );

        $available = array(__CLASS__, 'available');

        ishop_MCP_Tools::register(array(
            'name'        => 'list_products',
            'title'       => 'List products',
            'description' => 'Search WooCommerce products with prices, stock and categories.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array(
                'search'       => array('type' => 'string'),
                'status'       => array('type' => 'string', 'enum' => array('any', 'publish', 'draft', 'pending', 'private'), 'default' => 'any'),
                'category'     => array('type' => array('integer', 'string'), 'description' => 'product_cat ID, name or slug'),
                'stock_status' => array('type' => 'string', 'enum' => array('instock', 'outofstock', 'onbackorder')),
                'type'         => array('type' => 'string', 'enum' => array('simple', 'variable', 'grouped', 'external')),
                'sku'          => array('type' => 'string'),
                'on_sale'      => array('type' => 'boolean'),
                'featured'     => array('type' => 'boolean'),
                'orderby'      => array('type' => 'string', 'enum' => array('date', 'modified', 'title', 'id', 'menu_order'), 'default' => 'date'),
                'order'        => array('type' => 'string', 'enum' => array('asc', 'desc'), 'default' => 'desc'),
            ), ishop_MCP_Tools::paging_props(50, 20))),
            'min_mode'    => 'read',
            'cap'         => 'edit_products',
            'available'   => $available,
            'handler'     => array(__CLASS__, 'list_products'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'get_product',
            'title'       => 'Get a product',
            'description' => 'Full details of one product or variation, including variations of a variable product.',
            'schema'      => ishop_MCP_Tools::object_schema(array('id' => array('type' => 'integer', 'minimum' => 1)), array('id')),
            'min_mode'    => 'read',
            'cap'         => 'edit_products',
            'available'   => $available,
            'handler'     => array(__CLASS__, 'get_product'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'create_product',
            'title'       => 'Create a simple product',
            'description' => 'Create a SIMPLE product (variable products are not supported here). Defaults to status "draft".',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge($change_props, array('dry_run' => ishop_MCP_Tools::dry_run_prop())), array('name')),
            'min_mode'    => 'normal',
            'cap'         => 'edit_products',
            'available'   => $available,
            'handler'     => array(__CLASS__, 'create_product'),
            'revert'      => array(__CLASS__, 'revert_create_product'),
        ));

        ishop_MCP_Tools::register(array(
            'name'        => 'update_product',
            'title'       => 'Update a product or variation',
            'description' => 'Change price, sale price/dates, stock, SKU, status, texts, categories... of one product or variation. Only send fields you want to change.',
            'schema'      => ishop_MCP_Tools::object_schema(array_merge(array('id' => array('type' => 'integer', 'minimum' => 1)), $change_props, array('dry_run' => ishop_MCP_Tools::dry_run_prop())), array('id')),
            'min_mode'    => 'normal',
            'cap'         => 'edit_products',
            'available'   => $available,
            'handler'     => array(__CLASS__, 'update_product'),
            'revert'      => array(__CLASS__, 'revert_products'),
        ));

        $bulk_props = array_intersect_key($change_props, array_flip(array('regular_price', 'sale_price', 'date_on_sale_from', 'date_on_sale_to', 'manage_stock', 'stock_quantity', 'stock_status', 'status', 'sku', 'featured')));
        ishop_MCP_Tools::register(array(
            'name'        => 'bulk_update_products',
            'title'       => 'Bulk update products',
            'description' => 'Update prices/stock/status of up to 100 products or variations in one call. You compute the new values; always dry_run first. Above the site threshold this needs admin approval in normal mode.',
            'schema'      => ishop_MCP_Tools::object_schema(array(
                'items'   => array(
                    'type'     => 'array',
                    'minItems' => 1,
                    'maxItems' => 100,
                    'items'    => array(
                        'type'                 => 'object',
                        'properties'           => array(
                            'id'      => array('type' => 'integer', 'minimum' => 1),
                            'changes' => array('type' => 'object', 'properties' => $bulk_props, 'additionalProperties' => false),
                        ),
                        'required'             => array('id', 'changes'),
                        'additionalProperties' => false,
                    ),
                ),
                'dry_run' => ishop_MCP_Tools::dry_run_prop(),
            ), array('items')),
            'min_mode'    => 'normal',
            'cap'         => 'edit_products',
            'available'   => $available,
            'handler'     => array(__CLASS__, 'bulk_update_products'),
            'revert'      => array(__CLASS__, 'revert_products'),
        ));
    }

    /* -------------------------------------------------------------- helpers */

    /** @return WC_Product|array product or error result */
    private static function load($id, ishop_MCP_Call $call, $cap = 'edit_post') {
        $product = wc_get_product((int) $id);
        if (!$product) {
            return $call->error(sprintf('Product #%d not found.', (int) $id), 'not_found');
        }
        $check_id = $product->is_type('variation') ? $product->get_parent_id() : $product->get_id();
        if ($cap && !current_user_can($cap, $check_id)) {
            return $call->error(sprintf('Your user cannot edit product #%d.', (int) $id), 'forbidden');
        }
        if ('trash' === get_post_status($check_id)) {
            return $call->error('This product is in the trash. Restore it first with restore_post.', 'in_trash');
        }

        return $product;
    }

    private static function term_list($ids, $tax) {
        $out = array();
        foreach ((array) $ids as $id) {
            $term = get_term((int) $id, $tax);
            if ($term && !is_wp_error($term)) {
                $out[] = array('id' => (int) $term->term_id, 'name' => $term->name);
            }
        }

        return $out;
    }

    private static function value_of(WC_Product $product, $field) {
        $getter = self::$fields[$field][1];
        $value  = $product->$getter('edit');
        if ($value instanceof WC_DateTime) {
            return $value->date('Y-m-d');
        }
        if (in_array($field, array('categories', 'tags'), true)) {
            $value = array_map('intval', (array) $value);
            sort($value);
        }

        return $value;
    }

    public static function format(WC_Product $p, $full = false) {
        $data = array(
            'id'                => $p->get_id(),
            'name'              => $p->get_name(),
            'type'              => $p->get_type(),
            'status'            => $p->get_status(),
            'sku'               => $p->get_sku(),
            'regular_price'     => $p->get_regular_price('edit'),
            'sale_price'        => $p->get_sale_price('edit'),
            'price'             => $p->get_price('edit'),
            'on_sale'           => $p->is_on_sale('edit'),
            'date_on_sale_from' => $p->get_date_on_sale_from('edit') ? $p->get_date_on_sale_from('edit')->date('Y-m-d') : null,
            'date_on_sale_to'   => $p->get_date_on_sale_to('edit') ? $p->get_date_on_sale_to('edit')->date('Y-m-d') : null,
            'manage_stock'      => $p->get_manage_stock('edit'),
            'stock_quantity'    => $p->get_stock_quantity('edit'),
            'stock_status'      => $p->get_stock_status('edit'),
            'permalink'         => $p->get_permalink(),
        );

        if ($p->is_type('variation')) {
            $data['parent_id']  = $p->get_parent_id();
            $data['attributes'] = $p->get_variation_attributes();
        } else {
            $data['categories'] = self::term_list($p->get_category_ids('edit'), 'product_cat');
            $data['featured']   = $p->get_featured('edit');
        }

        if (!$full) {
            return $data;
        }

        $data['description']       = $p->get_description('edit');
        $data['short_description'] = $p->get_short_description('edit');
        $data['backorders']        = $p->get_backorders('edit');
        $data['weight']            = $p->get_weight('edit');
        $data['image']             = $p->get_image_id('edit') ? array('id' => (int) $p->get_image_id('edit'), 'url' => (string) wp_get_attachment_image_url($p->get_image_id('edit'), 'full')) : null;
        $data['total_sales']       = (int) $p->get_total_sales('edit');
        $data['edit_link']         = admin_url('post.php?post=' . ($p->is_type('variation') ? $p->get_parent_id() : $p->get_id()) . '&action=edit');

        if (!$p->is_type('variation')) {
            $data['catalog_visibility'] = $p->get_catalog_visibility('edit');
            $data['tags']               = self::term_list($p->get_tag_ids('edit'), 'product_tag');
            $data['elementor']          = ishop_MCP_Content::is_elementor($p->get_id());
        }

        if ($p->is_type('variable')) {
            $data['variations'] = array();
            foreach (array_slice($p->get_children(), 0, 100) as $child_id) {
                $child = wc_get_product($child_id);
                if ($child) {
                    $data['variations'][] = self::format($child, false);
                }
            }
        }

        return $data;
    }

    /**
     * Validate and normalize requested changes against the product's current state.
     *
     * @return array|WP_Error ['changes' => field => value (only real changes), 'before' => field => old, 'notes' => []]
     */
    private static function normalize(WC_Product $product, array $wanted, $is_new = false) {
        $is_variation = $product->is_type('variation');
        $notes        = array();
        $out          = array();

        if ($is_variation) {
            $bad = array_diff(array_keys($wanted), self::$variation_fields);
            if ($bad) {
                return new WP_Error('invalid_field', 'Not changeable on a variation: ' . implode(', ', $bad));
            }
            if (isset($wanted['status']) && !in_array($wanted['status'], array('publish', 'private'), true)) {
                return new WP_Error('invalid_status', 'A variation status must be "publish" (enabled) or "private" (disabled).');
            }
        }

        if (isset($wanted['status']) && 'publish' === $wanted['status'] && !$is_variation && !current_user_can('publish_products')) {
            return new WP_Error('forbidden', 'Your user cannot publish products; use status "draft" or "pending".');
        }

        foreach ($wanted as $field => $value) {
            if (!isset(self::$fields[$field])) {
                continue;
            }
            switch ($field) {
                case 'name':
                    $value = trim(wp_strip_all_tags((string) $value));
                    if ('' === $value) {
                        return new WP_Error('invalid_name', 'Name cannot be empty.');
                    }
                    break;
                case 'description':
                case 'short_description':
                    $value = wp_kses_post((string) $value);
                    break;
                case 'regular_price':
                case 'sale_price':
                case 'weight':
                    $value = trim((string) $value);
                    if ('' !== $value) {
                        $value = wc_format_decimal($value);
                        if (!is_numeric($value) || (float) $value < 0) {
                            return new WP_Error('invalid_number', sprintf('%s must be a non-negative number.', $field));
                        }
                    }
                    break;
                case 'date_on_sale_from':
                case 'date_on_sale_to':
                    $value = trim((string) $value);
                    if ('' !== $value && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        return new WP_Error('invalid_date', sprintf('%s must be "Y-m-d" (Gregorian) or empty.', $field));
                    }
                    break;
                case 'sku':
                    $value = wc_clean((string) $value);
                    if ('' !== $value) {
                        $existing = wc_get_product_id_by_sku($value);
                        if ($existing && (int) $existing !== (int) $product->get_id()) {
                            return new WP_Error('duplicate_sku', sprintf('SKU "%s" is already used by product #%d.', $value, $existing));
                        }
                    }
                    break;
                case 'stock_quantity':
                    $value = (int) $value;
                    break;
                case 'manage_stock':
                case 'featured':
                    $value = (bool) $value;
                    break;
                case 'image_id':
                    $value = (int) $value;
                    if ($value && !wp_attachment_is_image($value)) {
                        return new WP_Error('invalid_image', 'image_id must be an image attachment ID.');
                    }
                    break;
                case 'categories':
                case 'tags':
                    $tax      = 'categories' === $field ? 'product_cat' : 'product_tag';
                    $resolved = ishop_MCP_Content::resolve_terms($tax, (array) $value, false);
                    if (is_wp_error($resolved)) {
                        return $resolved;
                    }
                    $tax_obj = get_taxonomy($tax);
                    if (!current_user_can($tax_obj->cap->assign_terms)) {
                        return new WP_Error('forbidden', 'Your user cannot assign ' . $tax);
                    }
                    $value = $resolved['ids'];
                    sort($value);
                    break;
            }
            $out[$field] = $value;
        }

        if (isset($out['stock_quantity']) && !isset($out['manage_stock']) && !$product->get_manage_stock('edit')) {
            $out['manage_stock'] = true;
            $notes[]             = 'Stock management was enabled because a stock quantity was given.';
        }

        // Sale price must stay below the regular price.
        $regular = array_key_exists('regular_price', $out) ? $out['regular_price'] : $product->get_regular_price('edit');
        $sale    = array_key_exists('sale_price', $out) ? $out['sale_price'] : $product->get_sale_price('edit');
        if ('' !== (string) $sale && '' !== (string) $regular && (float) $sale >= (float) $regular) {
            return new WP_Error('invalid_sale_price', sprintf('Sale price (%s) must be lower than the regular price (%s).', $sale, $regular));
        }
        if ('' !== (string) $sale && '' === (string) $regular) {
            return new WP_Error('invalid_sale_price', 'A sale price needs a regular price.');
        }

        $changes = array();
        $before  = array();
        foreach ($out as $field => $value) {
            $old = $is_new ? null : self::value_of($product, $field);
            if ($is_new || !ishop_MCP_Content::same($old, $value)) {
                $changes[$field] = $value;
                $before[$field]  = $old;
            }
        }

        return array('changes' => $changes, 'before' => $before, 'notes' => $notes);
    }

    private static function apply(WC_Product $product, array $changes) {
        foreach ($changes as $field => $value) {
            $setter = self::$fields[$field][0];
            if (in_array($field, array('date_on_sale_from', 'date_on_sale_to'), true) && '' === $value) {
                $value = null;
            }
            $product->$setter($value);
        }
        $product->save();

        if ($product->is_type('variation') && $product->get_parent_id()) {
            WC_Product_Variable::sync($product->get_parent_id());
            wc_delete_product_transients($product->get_parent_id());
        }
    }

    private static function classes_for(WC_Product $product, array $changes, array &$reasons) {
        $classes = array('write');
        if (isset($changes['status']) && !$product->is_type('variation')) {
            $old = $product->get_status('edit');
            if ('publish' === $old && 'publish' !== $changes['status']) {
                $classes[] = 'destructive';
                $reasons[] = 'خارج کردن محصول از انتشار';
            }
            if ('publish' === $changes['status'] && 'publish' !== $old) {
                $classes[] = 'publish';
            }
        }

        return $classes;
    }

    /* ---------------------------------------------------------------- tools */

    public static function list_products($args, ishop_MCP_Call $call) {
        $page     = isset($args['page']) ? (int) $args['page'] : 1;
        $per_page = isset($args['per_page']) ? (int) $args['per_page'] : 20;
        $orderby  = isset($args['orderby']) ? $args['orderby'] : 'date';
        $status   = isset($args['status']) ? $args['status'] : 'any';

        $query = array(
            'paginate' => true,
            'limit'    => $per_page,
            'page'     => $page,
            'status'   => 'any' === $status ? array('publish', 'draft', 'pending', 'private', 'future') : $status,
            'orderby'  => 'id' === $orderby ? 'ID' : $orderby,
            'order'    => isset($args['order']) && 'asc' === $args['order'] ? 'ASC' : 'DESC',
        );
        if (!empty($args['search'])) {
            $query['s'] = $args['search'];
        }
        if (!empty($args['category'])) {
            $resolved = ishop_MCP_Content::resolve_terms('product_cat', array($args['category']), false);
            if (is_wp_error($resolved)) {
                return $call->error($resolved->get_error_message(), 'invalid_category');
            }
            $term = $resolved['ids'] ? get_term($resolved['ids'][0], 'product_cat') : null;
            if (!$term || is_wp_error($term)) {
                return $call->error('Category not found.', 'invalid_category');
            }
            $query['category'] = array($term->slug);
        }
        foreach (array('stock_status', 'type', 'sku') as $k) {
            if (!empty($args[$k])) {
                $query[$k] = $args[$k];
            }
        }
        if (isset($args['featured'])) {
            $query['featured'] = (bool) $args['featured'];
        }
        if (!empty($args['on_sale'])) {
            $ids              = wc_get_product_ids_on_sale();
            $query['include'] = $ids ? array_values(array_unique(array_map(array(__CLASS__, 'parent_or_self'), $ids))) : array(0);
        }

        $result = wc_get_products($query);
        $items  = array();
        foreach ($result->products as $product) {
            $items[] = self::format($product, false);
        }

        return $call->ok(array(
            'items'       => $items,
            'total'       => (int) $result->total,
            'total_pages' => (int) $result->max_num_pages,
            'page'        => $page,
        ), sprintf('فهرست محصولات (%d مورد)', count($items)));
    }

    public static function get_product($args, ishop_MCP_Call $call) {
        $product = self::load($args['id'], $call);
        if (is_array($product)) {
            return $product;
        }
        $call->object_type = 'product';
        $call->object_id   = $product->get_id();

        return $call->ok(self::format($product, true), sprintf('مشاهده محصول «%s»', wp_html_excerpt($product->get_name(), 80, '…')));
    }

    public static function create_product($args, ishop_MCP_Call $call) {
        if (!current_user_can('edit_products')) {
            return $call->error('Your user cannot create products.', 'forbidden');
        }
        $dry = $call->dry_run;
        unset($args['dry_run']);
        if (!isset($args['status'])) {
            $args['status'] = 'draft';
        }

        $product = new WC_Product_Simple();
        $norm    = self::normalize($product, $args, true);
        if (is_wp_error($norm)) {
            return $call->error($norm->get_error_message(), $norm->get_error_code());
        }

        $classes = array('write');
        if ('publish' === $norm['changes']['status']) {
            if (!current_user_can('publish_products')) {
                return $call->error('Your user cannot publish products; use status "draft".', 'forbidden');
            }
            $classes[] = 'publish';
        }

        $gate = $call->gate($classes, 1, sprintf('ایجاد محصول «%s» (%s)', $norm['changes']['name'], $norm['changes']['status']));
        if (true !== $gate) {
            return $gate;
        }
        if ($dry) {
            return $call->dry(array('would_create' => $norm['changes'], 'notes' => $norm['notes']));
        }

        try {
            self::apply($product, $norm['changes']);
        } catch (WC_Data_Exception $e) {
            return $call->error($e->getMessage(), 'invalid_data');
        }
        $id = $product->get_id();
        $call->record('product', $id, null, array('created' => (int) $id), true);

        return $call->ok(array('product' => self::format($product, false), 'notes' => $norm['notes']), sprintf('ایجاد محصول «%s» (#%d)', $product->get_name(), $id));
    }

    public static function update_product($args, ishop_MCP_Call $call) {
        $product = self::load($args['id'], $call);
        if (is_array($product)) {
            return $product;
        }
        $wanted = $args;
        unset($wanted['id'], $wanted['dry_run']);

        $norm = self::normalize($product, $wanted);
        if (is_wp_error($norm)) {
            return $call->error($norm->get_error_message(), $norm->get_error_code());
        }
        if (!$norm['changes']) {
            return $call->ok(array('id' => $product->get_id(), 'changed' => false, 'message' => 'Nothing to change: the values are identical.'), 'بدون تغییر');
        }

        $reasons = array();
        $classes = self::classes_for($product, $norm['changes'], $reasons);
        $preview = sprintf("ویرایش محصول «%s» (#%d):\n%s", $product->get_name(), $product->get_id(), implode("\n", ishop_MCP_Content::diff_lines($norm['before'], $norm['changes'], self::$labels)));
        $gate    = $call->gate($classes, 1, $preview, $reasons);
        if (true !== $gate) {
            return $gate;
        }
        if ($call->dry_run) {
            return $call->dry(array('id' => $product->get_id(), 'diff' => ishop_MCP_Content::diff_output($norm['before'], $norm['changes']), 'notes' => $norm['notes']));
        }

        try {
            self::apply($product, $norm['changes']);
        } catch (WC_Data_Exception $e) {
            return $call->error($e->getMessage(), 'invalid_data');
        }

        $fresh = wc_get_product($product->get_id());
        $after = array();
        foreach (array_keys($norm['changes']) as $field) {
            $after[$field] = self::value_of($fresh, $field);
        }
        $call->record('product', $product->get_id(), array('items' => array($product->get_id() => $norm['before'])), array('items' => array($product->get_id() => $after)), true);

        return $call->ok(array('product' => self::format($fresh, false), 'changed_fields' => array_keys($norm['changes']), 'notes' => $norm['notes']), sprintf('ویرایش محصول «%s» (#%d)', $fresh->get_name(), $fresh->get_id()));
    }

    public static function bulk_update_products($args, ishop_MCP_Call $call) {
        $plan    = array();
        $classes = array('write');
        $reasons = array();
        $seen    = array();

        foreach ($args['items'] as $item) {
            $id = (int) $item['id'];
            if (isset($seen[$id])) {
                return $call->error(sprintf('Product #%d appears more than once.', $id), 'duplicate_item');
            }
            $seen[$id] = true;

            $product = self::load($id, $call);
            if (is_array($product)) {
                return $product;
            }
            $norm = self::normalize($product, (array) $item['changes']);
            if (is_wp_error($norm)) {
                return $call->error(sprintf('#%d: %s', $id, $norm->get_error_message()), $norm->get_error_code());
            }
            if (!$norm['changes']) {
                continue;
            }
            $classes = array_merge($classes, self::classes_for($product, $norm['changes'], $reasons));
            $plan[]  = array('product' => $product, 'norm' => $norm);
        }

        if (!$plan) {
            return $call->ok(array('changed' => false, 'message' => 'Nothing to change: all values are identical.'), 'بدون تغییر');
        }

        $threshold = (int) ishop_MCP_Settings::get('bulk_approval_threshold');
        if (count($plan) > $threshold) {
            $classes[] = 'bulk';
            $reasons[] = sprintf('ویرایش گروهی %d محصول (بیش از %d)', count($plan), $threshold);
        }

        $lines = array();
        foreach ($plan as $row) {
            $lines[] = sprintf('#%d «%s»: %s', $row['product']->get_id(), $row['product']->get_name(), implode('، ', ishop_MCP_Content::diff_lines($row['norm']['before'], $row['norm']['changes'], self::$labels)));
        }
        $gate = $call->gate($classes, count($plan), sprintf("ویرایش گروهی %d محصول:\n%s", count($plan), implode("\n", $lines)), array_unique($reasons));
        if (true !== $gate) {
            return $gate;
        }

        if ($call->dry_run) {
            $preview = array();
            foreach ($plan as $row) {
                $preview[] = array(
                    'id'   => $row['product']->get_id(),
                    'name' => $row['product']->get_name(),
                    'diff' => ishop_MCP_Content::diff_output($row['norm']['before'], $row['norm']['changes']),
                );
            }

            return $call->dry(array('items' => $preview, 'count' => count($plan)), sprintf('پیش‌نمایش ویرایش گروهی %d محصول', count($plan)));
        }

        $before = array();
        $after  = array();
        $done   = array();
        $failed = array();
        foreach ($plan as $row) {
            $product = $row['product'];
            try {
                self::apply($product, $row['norm']['changes']);
            } catch (WC_Data_Exception $e) {
                $failed[] = array('id' => $product->get_id(), 'error' => $e->getMessage());
                continue;
            }
            $fresh = wc_get_product($product->get_id());
            $state = array();
            foreach (array_keys($row['norm']['changes']) as $field) {
                $state[$field] = self::value_of($fresh, $field);
            }
            $before[$product->get_id()] = $row['norm']['before'];
            $after[$product->get_id()]  = $state;
            $done[]                     = $product->get_id();
        }

        $call->units = max(1, count($done));
        if ($done) {
            $call->record('product', $done[0], array('items' => $before), array('items' => $after), true);
        }

        return $call->ok(array('updated' => $done, 'failed' => $failed), sprintf('ویرایش گروهی %d محصول', count($done)));
    }

    /* -------------------------------------------------------------- revert */

    public static function revert_create_product($before, $after, $force) {
        $id = isset($after['created']) ? (int) $after['created'] : 0;
        if (!$id || !get_post($id)) {
            return new WP_Error('gone', 'The created product no longer exists.');
        }
        if (!current_user_can('delete_post', $id)) {
            return new WP_Error('forbidden', 'Not allowed to trash this product.');
        }

        return wp_trash_post($id) ? sprintf('Product #%d moved to trash.', $id) : new WP_Error('failed', 'Could not trash the product.');
    }

    public static function revert_products($before, $after, $force) {
        $items_before = isset($before['items']) ? (array) $before['items'] : array();
        $items_after  = isset($after['items']) ? (array) $after['items'] : array();
        $products     = array();

        foreach ($items_before as $id => $fields) {
            $product = wc_get_product((int) $id);
            if (!$product) {
                return new WP_Error('gone', sprintf('Product #%d no longer exists.', $id));
            }
            $check_id = $product->is_type('variation') ? $product->get_parent_id() : $product->get_id();
            if (!current_user_can('edit_post', $check_id)) {
                return new WP_Error('forbidden', sprintf('Not allowed to edit product #%d.', $id));
            }
            if (!$force && isset($items_after[$id])) {
                foreach ((array) $items_after[$id] as $field => $value) {
                    if (!ishop_MCP_Content::same(self::value_of($product, $field), $value)) {
                        return new WP_Error('conflict', sprintf('Product #%d field "%s" changed again after this action.', $id, $field));
                    }
                }
            }
            $products[] = array($product, (array) $fields);
        }

        $count = 0;
        foreach ($products as $pair) {
            try {
                self::apply($pair[0], $pair[1]);
                $count++;
            } catch (WC_Data_Exception $e) {
                return new WP_Error('failed', sprintf('#%d: %s', $pair[0]->get_id(), $e->getMessage()));
            }
        }

        return sprintf('%d product(s) restored.', $count);
    }
}

add_action('ishop_mcp_register_tools', array('ishop_MCP_Tools_Products', 'register'));
