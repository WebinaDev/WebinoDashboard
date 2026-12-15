<?php

namespace App\Services\Packages;

use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Shop\StoreCurrency;
use Illuminate\Validation\ValidationException;

/**
 * Package pricing shared by the admin panel, the public package endpoint and every
 * place that quotes a cart total.
 *
 * Money rules follow the reference theme: the item total uses the storefront price
 * (sale window / discount_percent honoured through Product::storefrontPriceMinor), the
 * regular total is the sum of list prices, and the package discount is one of
 * `none` (no discount), `percentage` (% off the item total), `fixed` (amount off) or
 * `total` (the amount IS the final package price).
 */
class PackageService
{
    public const DISCOUNT_TYPES = ['none', 'percentage', 'fixed', 'total'];

    /**
     * Full quote for one package in the store's display currency.
     *
     * @return array{
     *     items: list<array<string, mixed>>,
     *     regular_total_minor: int,
     *     items_total_minor: int,
     *     discount_minor: int,
     *     final_total_minor: int,
     *     discount_percent: int,
     *     is_available: bool
     * }
     */
    public function quote(Package $package): array
    {
        $package->loadMissing('items');
        $tid = (int) $package->tenant_id;
        $productIds = $package->items->pluck('product_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        $products = Product::query()
            ->where('tenant_id', $tid)
            ->whereIn('id', $productIds)
            ->with(['variants' => fn ($query) => $query->where('tenant_id', $tid)->orderBy('id')])
            ->get()
            ->keyBy('id');

        $rows = [];
        $regularTotal = 0;
        $itemsTotal = 0;
        $available = true;
        $stockRequirements = [];
        foreach ($package->items as $item) {
            $product = $products->get((int) $item->product_id);
            if (! $product) {
                $available = false;
                continue;
            }
            $qty = max(1, (int) $item->qty);
            /** @var ProductVariant|null $variant */
            $variant = $this->quoteVariant($item, $product, $qty);
            $productHasVariants = $product->variants->isNotEmpty();
            $itemAvailable = $this->productCanBePurchased($product);
            if ($productHasVariants) {
                $itemAvailable = $itemAvailable
                    && $variant !== null
                    && $this->variantCanBePurchased($variant, $qty);
            }
            if (! $variant || ! $variant->manage_stock) {
                $itemAvailable = $itemAvailable && $this->productStockCanBePurchased($product, $qty);
            }
            $stockOwner = $variant && $variant->manage_stock ? $variant : $product;
            $stockKey = ($stockOwner instanceof ProductVariant ? 'variant:' : 'product:').$stockOwner->id;
            if (! isset($stockRequirements[$stockKey])) {
                $stockRequirements[$stockKey] = [
                    'quantity' => 0,
                    'stock' => $stockOwner->stock,
                    'manage_stock' => (bool) $stockOwner->manage_stock,
                    'stock_status' => $stockOwner->stock_status,
                    'row_indexes' => [],
                ];
            }
            $stockRequirements[$stockKey]['quantity'] += $qty;
            $stockRequirements[$stockKey]['row_indexes'][] = count($rows);
            $available = $available && $itemAvailable;
            $regular = StoreCurrency::toStore($product->regularPriceMinor($variant), $product->currency, $tid);
            $price = StoreCurrency::toStore($product->storefrontPriceMinor($variant), $product->currency, $tid);
            $regularTotal += $regular * $qty;
            $itemsTotal += $price * $qty;

            $rows[] = [
                'id' => $item->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'qty' => $qty,
                'name' => $product->name,
                'variant_name' => $variant?->name,
                'slug' => $product->slug,
                'image_url' => $variant?->image_url ?: ($product->image_url ?? null),
                'regular_price_minor' => $regular,
                'price_minor' => $price,
                'regular_line_total_minor' => $regular * $qty,
                'line_total_minor' => $price * $qty,
                'on_sale' => $regular > $price,
                'is_available' => $itemAvailable,
                'point_x' => $item->point_x !== null ? (float) $item->point_x : null,
                'point_y' => $item->point_y !== null ? (float) $item->point_y : null,
            ];
        }

        foreach ($stockRequirements as $requirement) {
            $stockUnavailable = ($requirement['stock_status'] ?? null) === 'outofstock'
                || ($requirement['manage_stock'] && $requirement['stock'] !== null
                    && (int) $requirement['stock'] < (int) $requirement['quantity']);
            if (! $stockUnavailable) {
                continue;
            }
            $available = false;
            foreach ($requirement['row_indexes'] as $rowIndex) {
                $rows[$rowIndex]['is_available'] = false;
            }
        }

        $available = $available && $rows !== [] && count($rows) === $package->items->count();
        $discount = $this->discountForBase($package, $itemsTotal);
        $final = max(0, $itemsTotal - $discount);
        $percent = $regularTotal > 0 ? (int) round((1 - $final / $regularTotal) * 100) : 0;

        return [
            'items' => $rows,
            'regular_total_minor' => $regularTotal,
            'items_total_minor' => $itemsTotal,
            'discount_minor' => $discount,
            'final_total_minor' => $final,
            'discount_percent' => max(0, min(100, $percent)),
            'is_available' => $available,
        ];
    }

    /**
     * Resolve the merchant's package definition to concrete, currently purchasable cart lines.
     * Product-only items choose the default in-stock variant, falling back to the first in-stock
     * merchant-sorted option; the returned variant id is always explicit when the product varies.
     * No price or product data is accepted from the browser.
     *
     * @return list<array{id: int, product_id: int, product_variant_id: int|null, qty: int, quantity: int, name: string, variant_name: string|null, slug: string|null, image_url: string|null, regular_price_minor: int, price_minor: int, regular_line_total_minor: int, line_total_minor: int}>
     */
    public function cartLines(Package $package, int $packageQuantity = 1): array
    {
        if (! $package->is_active || ($package->timer_ends_at && $package->timer_ends_at->isPast())) {
            throw ValidationException::withMessages(['package' => 'این پکیج فعال نیست یا مهلت آن به پایان رسیده است.']);
        }
        if ($packageQuantity < 1 || $packageQuantity > 99) {
            throw ValidationException::withMessages(['quantity' => 'تعداد پکیج باید بین ۱ تا ۹۹ باشد.']);
        }

        $tenantId = (int) $package->tenant_id;
        $items = PackageItem::query()->where('package_id', $package->id)->orderBy('id')->lockForUpdate()->get();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['package' => 'این پکیج کالایی برای افزودن ندارد.']);
        }
        $productIds = $items->pluck('product_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        $products = Product::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
        $variants = ProductVariant::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('product_id', $productIds)
            ->orderBy('product_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->groupBy('product_id');

        $lines = [];
        foreach ($items as $item) {
            $product = $products->get((int) $item->product_id);
            if (! $product || ! $this->productCanBePurchased($product)) {
                throw ValidationException::withMessages(['package' => 'یکی از کالاهای این پکیج دیگر برای فروش در دسترس نیست.']);
            }

            $itemQuantity = (int) $item->qty;
            if ($itemQuantity < 1 || $itemQuantity > 99) {
                throw ValidationException::withMessages(['package' => 'تعداد یکی از کالاهای پکیج از سقف مجاز بیشتر است.']);
            }
            $quantity = $itemQuantity * $packageQuantity;
            $productVariants = $variants->get((int) $product->id, collect());
            $variant = null;
            $variantId = (int) ($item->product_variant_id ?? 0);
            if ($variantId > 0) {
                $variant = $productVariants->firstWhere('id', $variantId);
                if (! $variant) {
                    throw ValidationException::withMessages(['package' => 'گزینهٔ انتخاب‌شده برای یکی از کالاهای پکیج دیگر معتبر نیست.']);
                }
            } elseif ($productVariants->isNotEmpty()) {
                $available = $productVariants->filter(fn (ProductVariant $candidate) => $this->variantCanBePurchased($candidate, $quantity))->values();
                $variant = $available->firstWhere('is_default', true) ?? $available->first();
                if (! $variant) {
                    throw ValidationException::withMessages(['package' => 'هیچ گزینهٔ موجودی برای یکی از کالاهای پکیج باقی نمانده است.']);
                }
            }

            if ($variant && ! $this->variantCanBePurchased($variant, $quantity)) {
                throw ValidationException::withMessages(['package' => 'گزینهٔ یکی از کالاهای این پکیج ناموجود است.']);
            }
            if ((! $variant || ! $variant->manage_stock) && ! $this->productStockCanBePurchased($product, $quantity)) {
                throw ValidationException::withMessages(['package' => 'یکی از کالاهای این پکیج ناموجود است.']);
            }
            $key = (int) $product->id.':'.(int) ($variant?->id ?? 0);
            $regular = StoreCurrency::toStore($product->regularPriceMinor($variant), $product->currency, $tenantId);
            $price = StoreCurrency::toStore($product->storefrontPriceMinor($variant), $product->currency, $tenantId);

            if (isset($lines[$key])) {
                $quantity += $lines[$key]['quantity'];
            }
            if ($quantity > 999) {
                throw ValidationException::withMessages(['quantity' => 'تعداد یکی از کالاهای پکیج از سقف ۹۹۹ بیشتر است.']);
            }
            $lines[$key] = [
                'id' => (int) ($lines[$key]['id'] ?? $item->id),
                'product_id' => (int) $product->id,
                'product_variant_id' => $variant?->id ? (int) $variant->id : null,
                'qty' => $quantity,
                'quantity' => $quantity,
                'name' => (string) $product->name,
                'variant_name' => $variant?->name,
                'slug' => $product->slug,
                'image_url' => $variant?->image_url ?: ($product->image_url ?? null),
                'regular_price_minor' => $regular,
                'price_minor' => $price,
                'regular_line_total_minor' => $regular * $quantity,
                'line_total_minor' => $price * $quantity,
            ];
        }

        return array_values($lines);
    }

    /**
     * Check a package addition against current cart quantities under row locks. Existing lines
     * are identifiers and quantities only; price, status and inventory are resolved here.
     *
     * @param  list<array{product_id?: int|string|null, product_variant_id?: int|string|null, quantity?: int|string|null}>  $existingLines
     * @param  list<array{product_id?: int|string|null, product_variant_id?: int|string|null, quantity?: int|string|null}>  $additions
     */
    public function assertCartAdditionsAvailable(int $tenantId, array $existingLines, array $additions): void
    {
        if ($additions === []) {
            throw ValidationException::withMessages(['package' => 'پکیج کالایی برای افزودن ندارد.']);
        }

        $additionProductIds = [];
        $additionQuantities = [];
        foreach ($additions as $index => $line) {
            $productId = (int) ($line['product_id'] ?? 0);
            $variantId = (int) ($line['product_variant_id'] ?? 0);
            $quantity = (int) ($line['quantity'] ?? $line['qty'] ?? 0);
            if ($productId < 1 || $quantity < 1 || $quantity > 999) {
                throw ValidationException::withMessages(["items.{$index}" => 'مشخصات یا تعداد کالای پکیج معتبر نیست.']);
            }
            $additionProductIds[$productId] = $productId;
            $key = $productId.':'.$variantId;
            $additionQuantities[$key] = ($additionQuantities[$key] ?? 0) + $quantity;
            if ($additionQuantities[$key] > 999) {
                throw ValidationException::withMessages(['quantity' => 'تعداد هر کالا در سبد نمی‌تواند از ۹۹۹ بیشتر شود.']);
            }
        }

        $products = Product::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('id', array_values($additionProductIds))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
        $variants = ProductVariant::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('product_id', array_values($additionProductIds))
            ->orderBy('product_id')
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($additionProductIds as $productId) {
            $product = $products->get($productId);
            if (! $product || ! $this->productCanBePurchased($product)) {
                throw ValidationException::withMessages(['package' => 'یکی از کالاهای این پکیج دیگر برای فروش در دسترس نیست.']);
            }
        }

        $targetProductIds = array_fill_keys(array_values($additionProductIds), true);
        $cartQuantities = [];
        $allLines = array_merge($existingLines, $additions);
        foreach ($allLines as $line) {
            $productId = (int) ($line['product_id'] ?? 0);
            if (! isset($targetProductIds[$productId])) {
                continue;
            }
            $variantId = (int) ($line['product_variant_id'] ?? 0);
            $quantity = (int) ($line['quantity'] ?? $line['qty'] ?? 0);
            if ($quantity < 0) {
                throw ValidationException::withMessages(['items' => 'تعداد کالای سبد معتبر نیست.']);
            }
            $variant = $variantId > 0 ? $variants->get($variantId) : null;
            if ($variantId > 0 && (! $variant || (int) $variant->product_id !== $productId)) {
                throw ValidationException::withMessages(['items' => 'یکی از گزینه‌های موجود در سبد برای این کالا معتبر نیست.']);
            }
            $key = $productId.':'.$variantId;
            $cartQuantities[$key] = ($cartQuantities[$key] ?? 0) + $quantity;
            if ($cartQuantities[$key] > 999) {
                throw ValidationException::withMessages(['quantity' => 'تعداد هر کالا در سبد نمی‌تواند از ۹۹۹ بیشتر شود.']);
            }
        }

        $variantStock = [];
        $productStock = [];
        foreach ($cartQuantities as $key => $quantity) {
            [$productId, $variantId] = array_map('intval', explode(':', $key));
            $product = $products->get($productId);
            $variant = $variantId > 0 ? $variants->get($variantId) : null;
            if ($variantId > 0 && ! $variant) {
                throw ValidationException::withMessages(['items' => 'یکی از گزینه‌های موجود در سبد دیگر در دسترس نیست.']);
            }
            if ($variant && ($variant->stock_status ?? null) === 'outofstock') {
                throw ValidationException::withMessages(['stock' => 'یکی از گزینه‌های پکیج ناموجود است.']);
            }
            if ($variant && $variant->manage_stock) {
                $variantStock[$variantId] = $quantity;
            } else {
                if (($product->stock_status ?? null) === 'outofstock') {
                    throw ValidationException::withMessages(['stock' => 'یکی از کالاهای پکیج ناموجود است.']);
                }
                $productStock[$productId] = ($productStock[$productId] ?? 0) + $quantity;
            }
        }

        foreach ($variantStock as $variantId => $quantity) {
            $variant = $variants->get($variantId);
            if ($variant?->stock !== null && $quantity > (int) $variant->stock) {
                throw ValidationException::withMessages(['stock' => 'موجودی یکی از گزینه‌های پکیج کافی نیست.']);
            }
        }
        foreach ($productStock as $productId => $quantity) {
            $product = $products->get($productId);
            if ($product?->manage_stock && $product->stock !== null && $quantity > (int) $product->stock) {
                throw ValidationException::withMessages(['stock' => 'موجودی یکی از کالاهای پکیج کافی نیست.']);
            }
        }
    }

    /** Discount for a package given the base price it applies to. */
    public function discountForBase(Package $package, int $baseMinor): int
    {
        if ($package->timer_ends_at && $package->timer_ends_at->isPast()) {
            return 0;
        }

        return $this->discountAmount($package, $baseMinor);
    }

    /** Calculate a package discount after the caller has checked the timer. */
    private function discountAmount(Package $package, int $baseMinor): int
    {
        if ($baseMinor <= 0) {
            return 0;
        }
        $value = max(0, (int) $package->discount_value);

        return match ((string) ($package->discount_type ?: 'none')) {
            'percentage' => (int) floor($baseMinor * min(100, $value) / 100),
            'fixed' => min($baseMinor, $value),
            'total' => $value > 0 ? max(0, $baseMinor - $value) : 0,
            default => 0,
        };
    }

    /**
     * Best package discount the given cart lines qualify for, or null.
     *
     * A package applies when the cart holds every required item (product + variant)
     * in at least the required quantity. Complete sets scale linearly; when several
     * packages match, the largest discount wins (same policy as auto-apply coupons)
     * so the same items are never discounted twice.
     *
     * @param  list<array{product_id?: int|string|null, product_variant_id?: int|string|null, unit_price_minor?: int|string|null, quantity?: int|string|null}>  $lines
     * @return array{package_id: int, title: string, discount_minor: int, sets: int, label: string}|null
     */
    public function discountFor(int $tenantId, array $lines): ?array
    {
        if ($tenantId <= 0 || $lines === []) {
            return null;
        }
        $packages = Package::query()
            ->where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->with('items')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        if ($packages->isEmpty()) {
            return null;
        }

        $exact = [];          // "pid:vid" => quantity
        $byProduct = [];      // pid => quantity across all variants
        $unitExact = [];      // "pid:vid" => server-quoted unit price
        $productVariants = []; // pid => vid => [quantity, unit_price_minor]
        foreach ($lines as $line) {
            $pid = (int) ($line['product_id'] ?? 0);
            if ($pid <= 0) {
                continue;
            }
            $vid = (int) ($line['product_variant_id'] ?? 0);
            $qty = max(0, (int) ($line['quantity'] ?? 0));
            if ($qty <= 0) {
                continue;
            }
            $unit = max(0, (int) ($line['unit_price_minor'] ?? 0));
            $key = $pid.':'.$vid;
            $exact[$key] = ($exact[$key] ?? 0) + $qty;
            $byProduct[$pid] = ($byProduct[$pid] ?? 0) + $qty;
            $unitExact[$key] = max($unitExact[$key] ?? 0, $unit);
            $productVariants[$pid][$vid]['quantity'] = ($productVariants[$pid][$vid]['quantity'] ?? 0) + $qty;
            $productVariants[$pid][$vid]['unit_price_minor'] = max($productVariants[$pid][$vid]['unit_price_minor'] ?? 0, $unit);
        }
        if ($exact === []) {
            return null;
        }

        $best = null;
        foreach ($packages as $package) {
            if ($package->items->isEmpty() || ($package->timer_ends_at && $package->timer_ends_at->isPast())) {
                continue;
            }
            // Aggregate requirements per product so a wildcard item and a pinned
            // variant item cannot both consume the same cart quantity.
            $required = [];
            foreach ($package->items as $item) {
                $pid = (int) $item->product_id;
                $vid = (int) ($item->product_variant_id ?? 0);
                $qty = max(1, (int) $item->qty);
                if ($vid > 0) {
                    $required[$pid]['variants'][$vid] = ($required[$pid]['variants'][$vid] ?? 0) + $qty;
                } else {
                    // A package item without a variant accepts any variant line of the product.
                    $required[$pid]['any'] = ($required[$pid]['any'] ?? 0) + $qty;
                }
            }

            $sets = PHP_INT_MAX;
            $exactBasePerSet = 0;
            $wildcards = [];
            foreach ($required as $pid => $need) {
                $variantNeeds = $need['variants'] ?? [];
                $anyNeed = (int) ($need['any'] ?? 0);
                $productNeed = $anyNeed + array_sum($variantNeeds);
                if ($productNeed < 1) {
                    $sets = 0;
                    break;
                }
                $sets = min($sets, intdiv((int) ($byProduct[$pid] ?? 0), $productNeed));
                foreach ($variantNeeds as $vid => $quantity) {
                    $key = $pid.':'.$vid;
                    $available = (int) ($exact[$key] ?? 0);
                    if ($available < $quantity) {
                        $sets = 0;
                        break 2;
                    }
                    $sets = min($sets, intdiv($available, $quantity));
                    $exactBasePerSet += (int) $quantity * (int) ($unitExact[$key] ?? 0);
                }
                if ($anyNeed > 0) {
                    $wildcards[] = ['product_id' => (int) $pid, 'quantity' => $anyNeed, 'variants' => $variantNeeds];
                }
            }
            if ($sets === PHP_INT_MAX || $sets < 1) {
                continue;
            }

            if ($wildcards === []) {
                $discount = $this->discountAmount($package, $exactBasePerSet) * $sets;
            } else {
                // Build each completed set from the highest-priced eligible variant
                // units first. All prices come from the cart's server-calculated lines;
                // exact-variant requirements are reserved before wildcard quantities.
                $pickers = [];
                $matchable = true;
                foreach ($wildcards as $wildcard) {
                    $pid = $wildcard['product_id'];
                    $lots = [];
                    $wildcardAvailable = 0;
                    foreach ($productVariants[$pid] ?? [] as $vid => $variant) {
                        $reserved = (int) ($wildcard['variants'][$vid] ?? 0) * $sets;
                        $quantity = max(0, (int) $variant['quantity'] - $reserved);
                        if ($quantity < 1) {
                            continue;
                        }
                        $wildcardAvailable += $quantity;
                        $lots[] = ['quantity' => $quantity, 'unit_price_minor' => (int) $variant['unit_price_minor']];
                    }
                    if ($wildcardAvailable < $wildcard['quantity'] * $sets) {
                        $matchable = false;
                        break;
                    }
                    usort($lots, fn ($a, $b) => $b['unit_price_minor'] <=> $a['unit_price_minor']);
                    $pickers[] = [
                        'quantity' => $wildcard['quantity'],
                        'lots' => $lots,
                        'lot_index' => 0,
                        'lot_remaining' => (int) ($lots[0]['quantity'] ?? 0),
                    ];
                }
                if (! $matchable) {
                    continue;
                }
                $discount = 0;
                for ($set = 0; $set < $sets; $set++) {
                    $base = $exactBasePerSet;
                    foreach ($pickers as &$picker) {
                        $needed = $picker['quantity'];
                        while ($needed > 0 && isset($picker['lots'][$picker['lot_index']])) {
                            if ($picker['lot_remaining'] < 1) {
                                $picker['lot_index']++;
                                $picker['lot_remaining'] = (int) ($picker['lots'][$picker['lot_index']]['quantity'] ?? 0);
                                continue;
                            }
                            $taken = min($needed, $picker['lot_remaining']);
                            $base += $taken * $picker['lots'][$picker['lot_index']]['unit_price_minor'];
                            $needed -= $taken;
                            $picker['lot_remaining'] -= $taken;
                        }
                    }
                    unset($picker);
                    $discount += $this->discountAmount($package, $base);
                }
            }
            if ($discount <= 0) {
                continue;
            }
            if ($best === null || $discount > $best['discount_minor']) {
                $best = [
                    'package_id' => (int) $package->id,
                    'title' => (string) $package->title,
                    'discount_minor' => $discount,
                    'sets' => $sets,
                    'label' => 'تخفیف پکیج «'.(string) $package->title.'»',
                ];
            }
        }

        return $best;
    }

    private function quoteVariant(PackageItem $item, Product $product, int $quantity = 1): ?ProductVariant
    {
        $variantId = (int) ($item->product_variant_id ?? 0);
        if ($variantId > 0) {
            $variant = $item->variant;

            // Pinned variants remain visible at their real price, even when unavailable; the
            // storefront can explain that the package cannot currently be added.
            return $variant && (int) $variant->product_id === (int) $product->id
                && (int) $variant->tenant_id === (int) $product->tenant_id
                ? $variant
                : null;
        }

        $variants = $product->variants;
        if ($variants->isEmpty()) {
            return null;
        }
        $available = $variants->filter(fn (ProductVariant $candidate) => $this->variantCanBePurchased($candidate, $quantity))->values();

        // Never price a product-only package against an unavailable fallback variant.
        return $available->firstWhere('is_default', true) ?? $available->first();
    }

    private function productCanBePurchased(Product $product): bool
    {
        return $product->status === 'publish'
            && ! $product->is_hidden
            && $product->is_available
            && ! $product->is_sold_out;
    }

    private function variantCanBePurchased(ProductVariant $variant, int $quantity = 1): bool
    {
        return ($variant->stock_status ?? null) !== 'outofstock'
            && (! $variant->manage_stock || $variant->stock === null || (int) $variant->stock >= $quantity);
    }

    private function productStockCanBePurchased(Product $product, int $quantity): bool
    {
        return ($product->stock_status ?? null) !== 'outofstock'
            && (! $product->manage_stock || $product->stock === null || (int) $product->stock >= $quantity);
    }
}
