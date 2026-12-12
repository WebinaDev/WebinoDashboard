<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ResolvesPublicTenant;
use App\Http\Controllers\Api\V1\Concerns\SerializesCatalogProduct;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuBanner;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeTerm;
use App\Models\ProductLike;
use App\Services\Modules\ModuleSettingsService;
use App\Services\Pricing\PurchaseTypeService;
use App\Services\Shop\ShopSettings;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Cafe\Entities\CafeBranch;

class PublicCatalogController extends Controller
{
    use ResolvesPublicTenant;
    use SerializesCatalogProduct;

    public function index(Request $request, ModuleSettingsService $settings): JsonResponse
    {
        $tid = $this->publicTenantId($request);
        $q = trim((string) $request->query('q', ''));
        $menuSlug = trim((string) $request->query('menu', ''));
        $branchSlug = trim((string) $request->query('branch', ''));

        $categories = Category::query()
            ->where('tenant_id', $tid)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'publish');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $productsQuery = Product::query()
            ->where('tenant_id', $tid)
            ->catalogListing($this->showOutOfStock($tid))
            // «hidden» catalog visibility (membership plans): buyable by id, not listed.
            ->where(fn ($q) => $q->whereNull('catalog_visibility')->orWhere('catalog_visibility', '!=', 'hidden'))
            ->with([
                'category',
                'brands' => fn ($q) => $q->select('brands.id', 'brands.name', 'brands.slug'),
                'variants' => fn ($q) => $q->orderBy('sort_order'),
                'media' => fn ($q) => $q->orderBy('sort_order'),
                'allergens',
                'galleryViews',
                'modifiers' => fn ($q) => $q->with(['options' => fn ($oq) => $oq->orderBy('sort_order')])->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($menuSlug !== '') {
            $menu = Menu::query()->where('tenant_id', $tid)->where('slug', $menuSlug)->where('is_active', true)->first();
            if ($menu) {
                $productsQuery->where(fn ($builder) => $builder->where('menu_id', $menu->id)->orWhereNull('menu_id'));
            }
        }

        if ($q !== '') {
            $headerSearch = $request->query('search_scope') === 'header';
            $titleOnly = $headerSearch && $request->boolean('search_title_only');
            $searchSku = $headerSearch && $request->boolean('search_sku') && ! $titleOnly;
            $productsQuery->where(function ($builder) use ($q, $tid, $headerSearch, $titleOnly, $searchSku) {
                $term = '%'.mb_strtolower($q).'%';
                if ($headerSearch) {
                    $builder->whereRaw('LOWER(name) LIKE ?', [$term]);
                } else {
                    $builder->where('name', 'like', "%{$q}%");
                }
                if (! $titleOnly) {
                    if (! $headerSearch) {
                        $builder->orWhere('description', 'like', "%{$q}%");
                    } else {
                        $builder->orWhereHas('category', fn ($category) => $category->where('tenant_id', $tid)->whereRaw('LOWER(name) LIKE ?', [$term]))
                            ->orWhereHas('brands', fn ($brand) => $brand->where('brands.tenant_id', $tid)->whereRaw('LOWER(brands.name) LIKE ?', [$term]));
                    }
                    if ($searchSku) {
                        $builder->orWhereRaw('LOWER(sku) LIKE ?', [$term]);
                    }
                }
            });
        }

        $pricing = PurchaseTypeService::forTenant($tid);
        $productsSettings = ShopSettings::getProducts($tid);
        $generalSettings = ShopSettings::getGeneral($tid);
        $archive = ShopSettings::getArchive($tid);

        if (! $request->boolean('show_unavailable') && (! empty($productsSettings['hide_out_of_stock']) || $request->boolean('in_stock') || ($request->boolean('filter_in_stock') && ! empty($archive['filter_in_stock'])))) {
            $productsQuery->where(function ($builder) {
                $builder->whereNull('stock_status')
                    ->orWhere('stock_status', '!=', 'outofstock');
            })->where(function ($builder) {
                $builder->whereNull('stock')->orWhere('stock', '>', 0)->orWhere('manage_stock', false);
            });
        }

        // `offers=1` = the «شگفت‌انگیزها» page: always limited to live discounts, regardless of archive filter toggles.
        if (($request->boolean('on_sale') && (! empty($archive['filter_on_sale']) || $request->boolean('builder'))) || $request->boolean('offers')) {
            $productsQuery->where(function ($builder) {
                $builder->where('discount_percent', '>', 0)
                    ->orWhere(fn ($sale) => $sale->whereNotNull('sale_price_minor')->saleWindowOpen());
            });
        }

        if ($request->filled('min_price') && (! empty($archive['filter_price']) || $request->boolean('builder'))) {
            $productsQuery->where('price_minor', '>=', (int) $request->query('min_price'));
        }
        if ($request->filled('max_price') && (! empty($archive['filter_price']) || $request->boolean('builder'))) {
            $productsQuery->where('price_minor', '<=', (int) $request->query('max_price'));
        }
        if ($request->boolean('same_day')) {
            // parisma «ارسال روز / ارسال مستقیم»: shipping_time 0 days or meta.same_day_shipping.
            $productsQuery->where(fn ($b) => $b->where('shipping_time', 0)->orWhere('meta->same_day_shipping', true));
        }
        if ($request->filled('category')) {
            $cat = trim((string) $request->query('category'));
            $productsQuery->whereHas('category', fn ($q) => self::whereSlugOrId($q, $cat));
        }

        if ($request->filled('brand')) {
            $brand = trim((string) $request->query('brand'));
            $productsQuery->whereHas('brands', fn ($q) => self::whereSlugOrId($q, $brand));
        }

        // Advanced archive filters (builder `archive-filters`): tag slugs and attribute terms ("attr_slug:term_slug").
        if ($request->filled('tag')) {
            $tags = array_slice(array_filter(array_map('trim', explode(',', (string) $request->query('tag')))), 0, 10);
            if ($tags) {
                $productsQuery->whereHas('tags', fn ($q) => $q->whereIn('product_tags.slug', $tags));
            }
        }
        if ($request->filled('attr')) {
            $pairs = array_slice(array_filter(array_map('trim', explode(',', (string) $request->query('attr')))), 0, 10);
            foreach ($pairs as $pair) {
                [$attrSlug, $termSlug] = array_pad(explode(':', $pair, 2), 2, '');
                if ($attrSlug === '') {
                    continue;
                }
                $termId = $termSlug === '' ? null : ProductAttributeTerm::query()
                    ->where('tenant_id', $tid)
                    ->where('slug', $termSlug)
                    ->whereHas('attribute', fn ($a) => $a->where('slug', $attrSlug))
                    ->value('id');
                if ($termSlug !== '' && ! $termId) {
                    $productsQuery->whereRaw('1 = 0');

                    continue;
                }
                $productsQuery->whereHas('attributes', function ($q) use ($attrSlug, $termId) {
                    $q->where('product_attributes.slug', $attrSlug);
                    if ($termId) {
                        $q->where(fn ($t) => $t->whereJsonContains('product_attribute_product.term_ids', (int) $termId)
                            ->orWhereJsonContains('product_attribute_product.term_ids', (string) $termId));
                    }
                });
            }
        }

        $sort = (string) $request->query('sort', $archive['default_sort'] ?? 'newest');
        $productsQuery->reorder();
        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price_minor'),
            'price_desc' => $productsQuery->orderByDesc('price_minor'),
            'popular' => $productsQuery->orderByDesc('views_count'),
            'updated' => $productsQuery->orderByDesc('updated_at')->orderByDesc('id'),
            'best_selling' => $productsQuery->orderByDesc(
                OrderItem::query()
                    ->selectRaw('COALESCE(SUM(order_items.quantity), 0)')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereColumn('order_items.product_id', 'products.id')
                    ->whereNotIn('orders.status', ['cancelled', 'canceled', 'failed', 'payment_failed', 'refunded', 'pending_payment', 'awaiting_gateway'])
            )->orderByDesc('id'),
            'menu' => $productsQuery->orderBy('sort_order')->orderBy('name'),
            // Soonest-ending sale first (timed offers lead), then biggest discount.
            'ending_soon' => $productsQuery->orderByRaw('sale_ends_at IS NULL')->orderBy('sale_ends_at')->orderByDesc('discount_percent')->orderByDesc('id'),
            default => $productsQuery->orderByDesc('id'),
        };
        if ($this->showOutOfStock($tid)) {
            $productsQuery->inStockFirst();
        }

        $facets = null;
        if ($request->boolean('facets')) {
            $facets = \Illuminate\Support\Facades\Cache::remember(\App\Observers\CatalogFacetsObserver::key($tid), 300, function () use ($tid) {
                $base = Product::query()->where('tenant_id', $tid)->storefront();
                $price = (clone $base)->selectRaw('MIN(price_minor) as min, MAX(price_minor) as max')->first();
                $rows = \Illuminate\Support\Facades\DB::table('product_attribute_product as pap')
                    ->join('products as p', 'p.id', '=', 'pap.product_id')
                    ->where('p.tenant_id', $tid)
                    ->whereIn('p.id', (clone $base)->select('id'))
                    ->get(['pap.product_attribute_id', 'pap.term_ids']);
                $counts = [];
                foreach ($rows as $r) {
                    foreach ((array) json_decode((string) $r->term_ids, true) as $termId) {
                        $counts[(int) $termId] = ($counts[(int) $termId] ?? 0) + 1;
                    }
                }
                $attrs = \App\Models\ProductAttribute::query()->where('tenant_id', $tid)
                    ->whereIn('id', $rows->pluck('product_attribute_id')->unique())
                    ->with(['terms' => fn ($q) => $q->orderBy('menu_order')->orderBy('name')])
                    ->get();

                return [
                    'price' => ['min' => (int) ($price->min ?? 0), 'max' => (int) ($price->max ?? 0)],
                    'same_day_count' => (clone $base)->where(fn ($b) => $b->where('shipping_time', 0)->orWhere('meta->same_day_shipping', true))->count(),
                    'attributes' => $attrs->map(fn ($a) => [
                        'slug' => $a->slug,
                        'name' => $a->name,
                        'type' => $a->type,
                        'terms' => $a->terms->map(fn ($t) => ['slug' => $t->slug, 'name' => $t->name, 'color' => $t->color, 'count' => $counts[$t->id] ?? 0])
                            ->filter(fn ($t) => $t['count'] > 0)->values()->all(),
                    ])->filter(fn ($a) => count($a['terms']) > 0)->values()->all(),
                ];
            });
        }

        if (is_array($facets) && array_key_exists('filter_attribute_slugs', $archive) && is_array($archive['filter_attribute_slugs'])) {
            $allow = $archive['filter_attribute_slugs'];
            $attrs = is_array($facets['attributes'] ?? null) ? $facets['attributes'] : [];
            $facets['attributes'] = array_values(array_filter(
                $attrs,
                static fn ($a) => in_array((string) ($a['slug'] ?? ''), $allow, true)
            ));
        }

        $perPage = max(1, min(96, (int) $request->query('per_page', $archive['products_per_page'] ?? 12)));
        $page = max(1, (int) $request->query('page', 1));
        $total = (clone $productsQuery)->count();
        $products = $productsQuery->skip(($page - 1) * $perPage)->take($perPage)->get()
            ->map(fn (Product $p) => $this->withPricing($this->serializeProduct($p, true), $p, $pricing));

        $banners = MenuBanner::query()
            ->where('tenant_id', $tid)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $branches = CafeBranch::query()
            ->where('tenant_id', $tid)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $menus = Menu::query()
            ->where('tenant_id', $tid)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'menu_type', 'locale', 'description']);

        $hours = $settings->get($tid, 'cafe', 'hours', ModuleSettingsService::cafeHoursDefaults());
        $engagement = $settings->get($tid, 'cafe', 'engagement', ModuleSettingsService::cafeEngagementDefaults());

        return response()->json([
            'data' => [
                'categories' => $categories,
                'brands' => Brand::query()->where('tenant_id', $tid)->orderBy('name')->get(['id', 'name', 'slug']),
                'items' => $products,
                'menus' => $menus,
                'banners' => $banners,
                'branches' => $branches,
                'hours' => $hours,
                'engagement' => $engagement,
                'currency_display' => [
                    'currency' => $generalSettings['currency'],
                    'currency_position' => $generalSettings['currency_position'],
                    'thousand_separator' => $generalSettings['thousand_separator'],
                    'decimal_separator' => $generalSettings['decimal_separator'],
                    'price_decimals' => $generalSettings['price_decimals'],
                    'currency_symbol' => $this->currencySymbol($tid),
                ],
                'archive' => $archive,
                'facets' => $facets,
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                ],
                'query' => $q !== '' ? $q : null,
                'branch' => $branchSlug !== '' ? $branchSlug : null,
            ],
        ])->header('Cache-Control', 'no-cache, must-revalidate');
    }

    /** Shop setting (default on): list out-of-stock products with a «ناموجود» badge after in-stock ones. */
    /** Dashboard currency glyph id (branding.currency_symbol normalized against the tenant currency). */
    private function currencySymbol(int $tid): string
    {
        $tenant = \App\Models\Tenant::query()->find($tid, ['id', 'default_currency', 'branding']);
        $branding = $tenant && is_array($tenant->branding) ? $tenant->branding : [];

        return SetupController::normalizeCurrencySymbol(
            (string) ($tenant?->default_currency ?? 'IRT'),
            is_string($branding['currency_symbol'] ?? null) ? $branding['currency_symbol'] : null
        );
    }

    private function showOutOfStock(int $tid): bool
    {
        $settings = ShopSettings::getProducts($tid);

        return ($settings['show_out_of_stock'] ?? true) !== false && empty($settings['hide_out_of_stock']);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $tid = $this->publicTenantId($request);

        $product = Product::query()
            ->where('tenant_id', $tid)
            ->publicKey($slug)
            ->catalogListing($this->showOutOfStock($tid))
            ->with([
                'category',
                'brands' => fn ($q) => $q->select('brands.id', 'brands.name', 'brands.slug'),
                'variants' => fn ($q) => $q->orderBy('sort_order'),
                'media' => fn ($q) => $q->orderBy('sort_order'),
                'allergens',
                'galleryViews',
                'modifiers' => fn ($q) => $q->with(['options' => fn ($oq) => $oq->orderBy('sort_order')])->orderBy('sort_order'),
                'attributes' => fn ($q) => $q->orderBy('product_attribute_product.position')->orderBy('name'),
            ])
            ->firstOrFail();

        $likesCount = ProductLike::query()->where('product_id', $product->id)->count();

        $data = $this->withPricing($this->serializeProduct($product, true), $product, PurchaseTypeService::forTenant($tid));
        $data['likes_count'] = $likesCount;
        // Classic PDP head bar (product code) and English model line, like parisma.ir.
        $data['sku'] = $product->sku ?: null;
        $data['english_name'] = $product->english_name ?: null;
        $data['attributes'] = $this->visibleAttributeRows($product);
        $data['variants'] = $this->withSwatches($tid, $data['variants'] ?? []);
        $data['return_notice'] = $this->categoryReturnNotice($product->category);
        // Same price formatting as the catalogue list (item page used to fall back to defaults).
        $general = ShopSettings::getGeneral($tid);
        $data['currency_display'] = [
            'currency' => $general['currency'] ?? null,
            'currency_position' => $general['currency_position'] ?? null,
            'thousand_separator' => $general['thousand_separator'] ?? null,
            'decimal_separator' => $general['decimal_separator'] ?? null,
            'currency_symbol' => $this->currencySymbol($tid),
            'price_decimals' => $general['price_decimals'] ?? null,
        ];

        return response()->json([
            'data' => $data,
        ])->header('Cache-Control', 'no-cache, must-revalidate');
    }

    /** Upsells / cross-sells / related products chosen in the product editor (storefront-visible only, max 12). */
    public function linked(Request $request, string $slug): JsonResponse
    {
        $tid = $this->publicTenantId($request);
        $type = (string) $request->query('type', 'upsell');
        $column = ['upsell' => 'upsell_ids', 'cross_sell' => 'cross_sell_ids', 'related' => 'related_ids'][$type] ?? null;
        abort_if($column === null, 422, 'Invalid type');

        $product = Product::query()->where('tenant_id', $tid)->publicKey($slug)->storefront()->firstOrFail();
        $ids = array_slice(array_values(array_filter(array_map('intval', (array) ($product->{$column} ?? [])))), 0, 12);
        $pricing = PurchaseTypeService::forTenant($tid);
        $rows = $ids === [] ? collect() : Product::query()
            ->where('tenant_id', $tid)
            ->whereIn('id', $ids)
            ->storefront()
            ->with(['category', 'brands' => fn ($q) => $q->select('brands.id', 'brands.name', 'brands.slug'), 'media' => fn ($q) => $q->orderBy('sort_order')])
            ->get()
            ->sortBy(fn (Product $p) => array_search($p->id, $ids, true))
            ->values()
            ->map(fn (Product $p) => $this->withPricing($this->serializeProduct($p, true), $p, $pricing));

        return response()->json(['data' => ['items' => $rows->all()]]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function withPricing(array $data, Product $product, PurchaseTypeService $pricing): array
    {
        $data['pricing'] = $pricing->productPricing($product);

        return $data;
    }

    /** Per-category return text (category meta.return_notice), inherited from the nearest ancestor that sets one. */
    private function categoryReturnNotice(?Category $category): ?string
    {
        $seen = [];
        for ($depth = 0; $category !== null && $depth < 8 && ! isset($seen[$category->id]); $depth++) {
            $seen[$category->id] = true;
            $text = is_array($category->meta) ? trim((string) ($category->meta['return_notice'] ?? '')) : '';
            if ($text !== '') {
                return mb_substr($text, 0, 1000);
            }
            $category = $category->parent_id
                ? Category::query()->where('tenant_id', $category->tenant_id)->find($category->parent_id)
                : null;
        }

        return null;
    }

    /**
     * Attach swatch info (term colour / image + attribute show_swatch_label) to each variant
     * (WP variation-swatches storefront render).
     *
     * @param  iterable<mixed>  $variants
     * @return list<mixed>
     */

    /**
     * Visible product attributes for the storefront «توضیحات تکمیلی» tab (parisma.ir product-specifications).
     *
     * @return list<array{slug: string, label: string, value: string}>
     */
    protected function visibleAttributeRows(Product $product): array
    {
        if (! $product->relationLoaded('attributes')) {
            $product->load(['attributes' => fn ($q) => $q->orderBy('product_attribute_product.position')->orderBy('name')]);
        }
        $rows = [];
        foreach ($product->attributes as $attr) {
            $visible = (bool) ($attr->pivot->is_visible ?? true);
            if (! $visible) {
                continue;
            }
            $termIds = json_decode((string) ($attr->pivot->term_ids ?? '[]'), true);
            if (! is_array($termIds) || $termIds === []) {
                continue;
            }
            $names = \App\Models\ProductAttributeTerm::query()
                ->where('product_attribute_id', $attr->id)
                ->whereIn('id', $termIds)
                ->orderBy('menu_order')
                ->orderBy('name')
                ->pluck('name')
                ->filter()
                ->values()
                ->all();
            if ($names === []) {
                continue;
            }
            $rows[] = [
                'slug' => (string) $attr->slug,
                'label' => (string) $attr->name,
                'value' => implode('، ', array_map('strval', $names)),
            ];
        }

        return $rows;
    }

    protected function withSwatches(int $tid, iterable $variants): array
    {
        $list = [];
        foreach ($variants as $v) {
            $list[] = $v instanceof Arrayable ? $v->toArray() : (array) $v;
        }
        $termIds = [];
        foreach ($list as $v) {
            foreach ((array) ($v['attribute_values'] ?? []) as $av) {
                if (! empty($av['term_id'])) {
                    $termIds[] = (int) $av['term_id'];
                }
            }
        }
        if ($termIds === []) {
            return $list;
        }
        $terms = ProductAttributeTerm::query()->where('tenant_id', $tid)->whereIn('id', array_unique($termIds))->get()->keyBy('id');
        $attrs = ProductAttribute::query()->where('tenant_id', $tid)->whereIn('id', $terms->pluck('product_attribute_id')->unique())->get()->keyBy('id');
        foreach ($list as $i => $v) {
            foreach ((array) ($v['attribute_values'] ?? []) as $av) {
                $term = $terms->get((int) ($av['term_id'] ?? 0));
                if (! $term || (! $term->color && ! $term->image_url)) {
                    continue;
                }
                $attr = $attrs->get($term->product_attribute_id);
                $list[$i]['swatch'] = [
                    'color' => $term->color ?: null,
                    'image' => $term->image_url ?: null,
                    'label' => (string) $term->name,
                    'show_label' => $attr ? (bool) $attr->show_swatch_label : true,
                ];
                break;
            }
        }

        return $list;
    }

    /**
     * Match a term by slug, or by id only when the key is all digits. Postgres rejects
     * comparing a non-numeric string against an integer column (500 on ?category=skin-care).
     */
    private static function whereSlugOrId($q, string $key)
    {
        $key = trim(rawurldecode($key));
        $q->where(function ($w) use ($key, $q) {
            $t = $q->getModel()->getTable();
            $w->where($t.'.slug', $key);
            $encoded = strtolower(rawurlencode($key));
            if ($encoded !== $key) {
                $w->orWhere($t.'.slug', $encoded);
            }
            if (ctype_digit($key) && strlen($key) < 19) {
                $w->orWhere($t.'.id', (int) $key);
            }
        });

        return $q;
    }
}
