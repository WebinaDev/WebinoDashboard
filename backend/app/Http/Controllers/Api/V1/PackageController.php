<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ResolvesPublicTenant;
use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Packages\PackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PackageController extends Controller
{
    use ResolvesPublicTenant;

    public function __construct(protected PackageService $packages) {}

    // ---------- admin ----------

    public function adminIndex(Request $request): JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        $items = Package::query()
            ->where('tenant_id', $tid)
            ->with(['items.product', 'items.variant'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Package $p) => $this->adminPayload($p));

        return response()->json(['data' => ['items' => $items]]);
    }

    public function adminShow(Request $request, Package $package): JsonResponse
    {
        abort_if((int) $package->tenant_id !== (int) $request->user()->tenant_id, 404);

        return response()->json(['data' => $this->adminPayload($package->fresh(['items.product', 'items.variant']))]);
    }

    public function adminStore(Request $request): JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        $data = $this->validated($request, $tid);
        $items = $data['items'];
        unset($data['items']);

        $package = DB::transaction(function () use ($tid, $data, $items) {
            /** @var Package $package */
            $package = Package::query()->create(array_merge($data, ['tenant_id' => $tid]));
            $this->syncItems($package, $items);

            return $package;
        });

        return response()->json(['data' => $this->adminPayload($package->fresh(['items.product', 'items.variant']))], 201);
    }

    public function adminUpdate(Request $request, Package $package): JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        abort_if((int) $package->tenant_id !== $tid, 404);

        DB::transaction(function () use ($request, $tid, $package) {
            $locked = Package::query()->where('tenant_id', $tid)->whereKey($package->id)->lockForUpdate()->firstOrFail();
            $data = $this->validated($request, $tid, true, $locked);
            $items = $data['items'] ?? null;
            unset($data['items']);
            if ($data !== []) {
                $locked->update($data);
            }
            if ($items !== null) {
                $this->syncItems($locked, $items);
            }
        });

        return response()->json(['data' => $this->adminPayload($package->fresh(['items.product', 'items.variant']))]);
    }

    public function adminDestroy(Request $request, Package $package): JsonResponse
    {
        abort_if((int) $package->tenant_id !== (int) $request->user()->tenant_id, 404);
        $package->delete();

        return response()->json(['data' => ['ok' => true]]);
    }

    // ---------- public ----------

    public function publicIndex(Request $request): JsonResponse
    {
        $tid = $this->publicTenantId($request);
        $items = Package::query()
            ->where('tenant_id', $tid)
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('timer_ends_at')->orWhere('timer_ends_at', '>', now()))
            ->with(['items.product', 'items.variant'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Package $p) => $this->publicPayload($p))
            ->values();

        return response()->json(['data' => ['items' => $items]]);
    }

    public function publicShow(Request $request, Package $package): JsonResponse
    {
        $tid = $this->publicTenantId($request);
        abort_if((int) $package->tenant_id !== $tid || ! $package->is_active || ($package->timer_ends_at && $package->timer_ends_at->isPast()), 404);

        return response()->json(['data' => $this->publicPayload($package)]);
    }

    /**
     * Package discount a guest cart qualifies for. Every line and unit price is resolved from
     * tenant-scoped catalogue records, with current product/variant availability checked.
     */
    public function publicQuote(Request $request): JsonResponse
    {
        $tid = $this->publicTenantId($request);
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'min:1'],
            'items.*.variant_id' => ['nullable', 'integer', 'min:1'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'min:1'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);
        $lines = $this->resolvePublicCartLines($tid, $data['items']);
        $this->packages->assertCartAdditionsAvailable($tid, [], $lines);
        $package = $this->packages->discountFor($tid, $lines);
        $subtotal = array_sum(array_map(fn ($line) => (int) $line['unit_price_minor'] * (int) $line['quantity'], $lines));

        return response()->json(['data' => [
            'package_discount' => $package,
            'package_discount_minor' => (int) ($package['discount_minor'] ?? 0),
            'subtotal_minor' => $subtotal,
        ]]);
    }

    /**
     * Prepare a guest package addition without mutating server state. The client writes the
     * returned complete plan to localStorage in one operation; checkout re-resolves it again.
     */
    public function publicPrepareCart(Request $request): JsonResponse
    {
        $tenantId = $this->publicTenantId($request);
        $data = $request->validate([
            'package_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'cart_items' => ['nullable', 'array', 'max:100'],
            'cart_items.*.product_id' => ['required_with:cart_items', 'integer', 'min:1'],
            'cart_items.*.variant_id' => ['nullable', 'integer', 'min:1'],
            'cart_items.*.product_variant_id' => ['nullable', 'integer', 'min:1'],
            'cart_items.*.quantity' => ['required_with:cart_items', 'integer', 'min:1', 'max:999'],
        ]);

        return DB::transaction(function () use ($tenantId, $data) {
            $package = Package::query()
                ->where('tenant_id', $tenantId)
                ->whereKey((int) $data['package_id'])
                ->lockForUpdate()
                ->firstOrFail();
            $additions = $this->packages->cartLines($package, (int) ($data['quantity'] ?? 1));
            $existing = $this->resolvePublicCartLines($tenantId, $data['cart_items'] ?? []);
            $this->packages->assertCartAdditionsAvailable($tenantId, $existing, $additions);

            return response()->json(['data' => [
                'package_id' => (int) $package->id,
                'title' => (string) $package->title,
                'items' => $additions,
            ]]);
        });
    }

    // ---------- helpers ----------

    /**
     * Resolve untrusted guest-cart identifiers to current server-priced lines.
     *
     * @param  list<array<string, mixed>>  $items
     * @return list<array{product_id: int, product_variant_id: int|null, unit_price_minor: int, quantity: int}>
     */
    protected function resolvePublicCartLines(int $tenantId, array $items): array
    {
        if ($items === []) {
            return [];
        }

        $quantities = [];
        foreach ($items as $index => $row) {
            $productId = (int) ($row['product_id'] ?? 0);
            $variantId = (int) ($row['variant_id'] ?? $row['product_variant_id'] ?? 0);
            $quantity = max(1, (int) ($row['quantity'] ?? 1));
            $key = $productId.':'.$variantId;
            $quantities[$key] = ($quantities[$key] ?? 0) + $quantity;
            if ($productId < 1 || $quantities[$key] > 999) {
                throw ValidationException::withMessages(["items.{$index}.quantity" => 'تعداد کالای سبد از سقف مجاز بیشتر است.']);
            }
        }

        $productIds = array_values(array_unique(array_map(fn ($key) => (int) explode(':', $key)[0], array_keys($quantities))));
        $products = Product::query()
            ->where('tenant_id', $tenantId)
            ->where('status', 'publish')
            ->where('is_hidden', false)
            ->where('is_available', true)
            ->where(fn ($query) => $query->where('is_sold_out', false)->orWhereNull('is_sold_out'))
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->get()
            ->keyBy('id');
        $variants = ProductVariant::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('product_id', $productIds)
            ->orderBy('product_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('product_id');
        $types = \App\Services\Pricing\PurchaseTypeService::forTenant($tenantId);
        $type = $types->normalize(null);
        $months = $type === 'installment' ? $types->normalizeMonths($type, null) : null;

        $lines = [];
        foreach ($quantities as $key => $quantity) {
            [$productId, $variantId] = array_map('intval', explode(':', $key));
            $product = $products->get($productId);
            if (! $product) {
                throw ValidationException::withMessages(['items' => 'یکی از کالاهای سبد در این فروشگاه موجود نیست.']);
            }
            $productVariants = $variants->get($productId, collect());
            $variant = $variantId > 0 ? $productVariants->firstWhere('id', $variantId) : null;
            if ($variantId > 0 && ! $variant) {
                throw ValidationException::withMessages(['items' => 'گزینهٔ انتخاب‌شده برای یکی از کالاها معتبر نیست.']);
            }
            if ($variantId === 0 && $productVariants->isNotEmpty()) {
                // Match guest checkout: a variable product without an explicit variant uses its
                // default option, or must ask the shopper to choose one if no default exists.
                $variant = $productVariants->firstWhere('is_default', true);
                if (! $variant) {
                    throw ValidationException::withMessages(['items' => 'لطفا یکی از گزینه‌های محصول را انتخاب کنید.']);
                }
            }
            if ($variant && (($variant->stock_status ?? null) === 'outofstock'
                || ($variant->manage_stock && $variant->stock !== null && (int) $variant->stock < 1))) {
                throw ValidationException::withMessages(['items' => 'گزینهٔ انتخاب‌شده برای یکی از کالاها ناموجود است.']);
            }
            $unit = \App\Services\Shop\StoreCurrency::toStore(
                $types->unitPrice($product, $type, $months, $variant),
                $product->currency,
                $tenantId,
            );
            $lines[] = [
                'product_id' => $productId,
                'product_variant_id' => $variant?->id ? (int) $variant->id : null,
                'unit_price_minor' => $unit,
                'quantity' => $quantity,
            ];
        }

        return $lines;
    }

    /** @return array<string, mixed> */
    protected function validated(Request $request, int $tid, bool $partial = false, ?Package $existing = null): array
    {
        $required = $partial ? 'sometimes' : 'required';
        $slugRule = Rule::unique('packages', 'slug')->where(fn ($query) => $query->where('tenant_id', $tid));
        if ($existing) {
            $slugRule->ignore($existing->id);
        }
        $data = $request->validate([
            'title' => [$required, 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', $slugRule],
            'desktop_image' => ['nullable', 'string', 'max:500'],
            'mobile_image' => ['nullable', 'string', 'max:500'],
            'header_image' => ['nullable', 'string', 'max:500'],
            'discount_type' => ['nullable', 'string', Rule::in(PackageService::DISCOUNT_TYPES)],
            'discount_value' => ['nullable', 'integer', 'min:0', 'max:1000000000000'],
            'timer_ends_at' => ['nullable', 'date'],
            'cta_label' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'items' => [$partial ? 'sometimes' : 'required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('tenant_id', $tid)],
            'items.*.product_variant_id' => ['nullable', 'integer', 'min:1'],
            'items.*.qty' => ['nullable', 'integer', 'min:1', 'max:99'],
            'items.*.point_x' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.point_y' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        if (array_key_exists('discount_type', $data) && $data['discount_type'] === null) {
            $data['discount_type'] = 'none';
        }
        if (array_key_exists('discount_value', $data) && $data['discount_value'] === null) {
            $data['discount_value'] = 0;
        }
        $type = $data['discount_type'] ?? ($existing?->discount_type ?: 'none');
        $value = (int) ($data['discount_value'] ?? $existing?->discount_value ?? 0);
        if ($type === 'percentage' && $value > 100) {
            throw ValidationException::withMessages(['discount_value' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.']);
        }
        if ($type === 'none' && (! $partial || array_key_exists('discount_type', $data) || $existing?->discount_type === 'none')) {
            $data['discount_value'] = 0;
        }

        if (isset($data['items']) && is_array($data['items'])) {
            $productIds = array_values(array_unique(array_map(fn ($i) => (int) $i['product_id'], $data['items'])));
            $variantIds = array_values(array_filter(array_map(fn ($i) => (int) ($i['product_variant_id'] ?? 0), $data['items'])));
            if ($variantIds !== []) {
                $rows = ProductVariant::query()
                    ->whereIn('id', $variantIds)
                    ->whereIn('product_id', $productIds)
                    ->where('tenant_id', $tid)
                    ->get(['id', 'product_id']);
                $belongs = [];
                foreach ($rows as $v) {
                    $belongs[$v->id] = (int) $v->product_id;
                }
                foreach ($data['items'] as $index => $item) {
                    $vid = (int) ($item['product_variant_id'] ?? 0);
                    if ($vid > 0 && (($belongs[$vid] ?? 0) !== (int) $item['product_id'])) {
                        throw ValidationException::withMessages(["items.{$index}.product_variant_id" => 'این گزینه برای این محصول وجود ندارد.']);
                    }
                }
            }
        }

        return $data;
    }

    /** @param list<array<string, mixed>> $items */
    protected function syncItems(Package $package, array $items): void
    {
        PackageItem::query()->where('package_id', $package->id)->delete();
        foreach ($items as $item) {
            PackageItem::query()->create([
                'package_id' => $package->id,
                'product_id' => (int) $item['product_id'],
                'product_variant_id' => ! empty($item['product_variant_id']) ? (int) $item['product_variant_id'] : null,
                'qty' => max(1, (int) ($item['qty'] ?? 1)),
                'point_x' => array_key_exists('point_x', $item) && $item['point_x'] !== null ? (float) $item['point_x'] : null,
                'point_y' => array_key_exists('point_y', $item) && $item['point_y'] !== null ? (float) $item['point_y'] : null,
            ]);
        }
    }

    /** @return array<string, mixed> */
    protected function adminPayload(Package $package): array
    {
        return array_merge([
            'id' => $package->id,
            'title' => $package->title,
            'slug' => $package->slug,
            'desktop_image' => $package->desktop_image,
            'mobile_image' => $package->mobile_image,
            'header_image' => $package->header_image,
            'discount_type' => $package->discount_type ?: 'none',
            'discount_value' => (int) $package->discount_value,
            'timer_ends_at' => $package->timer_ends_at?->toIso8601String(),
            'cta_label' => $package->cta_label,
            'sort_order' => (int) $package->sort_order,
            'is_active' => (bool) $package->is_active,
            'raw_items' => $package->items->map(fn (PackageItem $item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,
                'qty' => (int) $item->qty,
                'point_x' => $item->point_x !== null ? (float) $item->point_x : null,
                'point_y' => $item->point_y !== null ? (float) $item->point_y : null,
                'product_name' => $item->product?->name,
                'variant_name' => $item->variant?->name,
            ])->values()->all(),
        ], $this->packages->quote($package));
    }

    /** @return array<string, mixed> */
    protected function publicPayload(Package $package): array
    {
        return array_merge([
            'id' => $package->id,
            'title' => $package->title,
            'slug' => $package->slug,
            'desktop_image' => $package->desktop_image,
            'mobile_image' => $package->mobile_image,
            'header_image' => $package->header_image,
            'discount_type' => $package->discount_type ?: 'none',
            'discount_value' => (int) $package->discount_value,
            'timer_ends_at' => $package->timer_ends_at?->toIso8601String(),
            'cta_label' => $package->cta_label,
            'sort_order' => (int) $package->sort_order,
        ], $this->packages->quote($package));
    }
}
