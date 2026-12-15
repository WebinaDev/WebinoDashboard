<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Coupons\CouponService;
use App\Services\Orders\OrderTax;
use App\Services\Pricing\PurchaseTypeService;
use App\Services\Shipping\ShippingZonesService;
use App\Services\Shipping\TapinShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(
        protected CouponService $coupons,
        protected ShippingZonesService $shipping,
        protected TapinShipmentService $tapinShipments,
    ) {}

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $checkoutMeta = $request->validate([
            'shipping_address' => ['nullable'],
            'customer_phone' => ['nullable', 'string', 'max:32'],
            'customer_note' => ['nullable', 'string', 'max:500'],
            'coupon_code' => ['nullable', 'string', 'max:64'],
            'coupon_password' => ['nullable', 'string', 'max:191'],
            'payment_method' => ['nullable', 'string', 'in:wallet,cheque'],
            'shipping_lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:shipping_lng'],
            'shipping_lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:shipping_lat'],
            'channel' => ['nullable', 'string', 'in:site,bale,telegram'],
            'shipping_instance_id' => ['nullable', 'integer', 'min:1'],
            'shipping_state_code' => ['nullable', 'string', 'max:32'],
            'shipping_postcode' => ['nullable', 'string', 'max:20'],
            'shipping_city' => ['nullable', 'string', 'max:80'],
            'shipping_province_code' => ['nullable', 'integer'],
            'shipping_city_code' => ['nullable', 'integer'],
            'shipping_minor' => ['nullable', 'integer', 'min:0'],
            'torob_clid' => ['nullable', 'string', 'max:128'],
            'customer_national_id' => ['nullable', 'string', 'max:20'],
            'shipping_district' => ['nullable', 'string', 'max:80'],
            'professional_packaging' => ['nullable', 'boolean'],
            'recipient_name' => ['nullable', 'string', 'max:255'],
            'address_line' => ['nullable', 'string', 'max:500'],
            'address_label' => ['nullable', 'string', 'max:64'],
            'shipping_plaque' => ['nullable', 'string', 'max:32'],
            'shipping_unit' => ['nullable', 'string', 'max:32'],
            'save_address' => ['nullable', 'boolean'],
            'gift_card_code' => ['nullable', 'string', 'max:40'],
            'delivery_date' => ['nullable', 'date_format:Y-m-d'],
            'delivery_slot' => ['nullable', 'string', 'max:40'],
            'terms_accepted' => ['nullable', 'boolean'],
        ]);
        // Values saved by the stepped checkout (POST /checkout/steps/{step}) fill anything not sent now.
        $savedSteps = (array) (\App\Models\Cart::query()->where([
            'tenant_id' => $request->user()->tenant_id,
            'user_id' => $request->user()->id,
        ])->value('meta')['checkout'] ?? []);
        foreach ($savedSteps as $k => $v) {
            if ($k === 'payment_method' && ! in_array($v, ['wallet', 'cheque'], true)) {
                continue;
            }
            if (! array_key_exists($k, $checkoutMeta) || $checkoutMeta[$k] === null || $checkoutMeta[$k] === '') {
                $checkoutMeta[$k] = $v;
            }
        }
        unset($checkoutMeta['mode']);
        $nationalMode = (string) (app(\App\Services\Shop\StorefrontAppearanceService::class)
            ->get((int) $request->user()->tenant_id)['commerce']['checkout_national_id'] ?? 'hidden');
        $nationalId = \App\Support\IranNationalId::normalize($checkoutMeta['customer_national_id'] ?? null);
        if ($nationalMode === 'hidden') {
            $nationalId = '';
        } elseif ($nationalId === '' && $nationalMode === 'required') {
            throw \Illuminate\Validation\ValidationException::withMessages(['customer_national_id' => __('validation.required', ['attribute' => 'کد ملی'])]);
        } elseif ($nationalId !== '' && ! \App\Support\IranNationalId::isValid($nationalId)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['customer_national_id' => 'کد ملی معتبر نیست.']);
        }
        $checkoutMeta['customer_national_id'] = $nationalId !== '' ? $nationalId : null;
        $torobClid = \App\Services\Marketplace\Adapters\TorobAdapter::sanitizeClid(
            (string) ($checkoutMeta['torob_clid'] ?? $request->cookie('torob_clid') ?? '')
        );
        if ($torobClid !== null) {
            $checkoutMeta['torob_clid'] = $torobClid;
        } else {
            unset($checkoutMeta['torob_clid']);
        }

        $user = $request->user();

        $cart = \App\Models\Cart::query()->where([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
        ])->first();

        if (! $cart) {
            return response()->json(['message' => __('api.cart_empty')], 422);
        }

        // Saved-for-later lines stay in the cart but are not bought.
        $lines = CartItem::query()->where('cart_id', $cart->id)->with(['product', 'variant'])->get()
            ->reject(fn (CartItem $l) => ! empty($l->meta['save_for_later']))->values();
        if ($lines->isEmpty()) {
            return response()->json(['message' => __('api.cart_empty')], 422);
        }

        $types = PurchaseTypeService::forTenant((int) $user->tenant_id);
        ['type' => $purchaseType, 'months' => $months] = $types->cartType($lines);

        $order = DB::transaction(function () use ($lines, $user, $cart, $checkoutMeta, $types, $purchaseType, $months) {
            $subtotal = 0;
            $linePayload = [];
            $unitPrices = [];
            app(\App\Services\Orders\OrderStock::class)->assertLinesAvailable($lines);
            // The models were loaded before the transaction. Refresh their catalogue relations
            // only after inventory rows are locked so a price edit cannot slip into a stale quote.
            foreach ($lines as $line) {
                $line->unsetRelation('product')->unsetRelation('variant')->load(['product', 'variant']);
            }
            $weightG = \App\Services\Shipping\ShipmentWeight::cartGrams($lines);
            foreach ($lines as $line) {
                $product = $line->product;
                if (! $product || $product->status !== 'publish' || $product->is_hidden || ! $product->is_available || $product->is_sold_out) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cart' => 'cart_not_for_sale',
                    ]);
                }
                if ($line->product_variant_id && ! $line->variant) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['cart' => 'cart_not_for_sale']);
                }
                $unit = \App\Services\Shop\StoreCurrency::toStore(
                    $types->unitPrice($product, $purchaseType, $months, $line->variant),
                    $product->currency,
                    (int) $user->tenant_id
                );
                $unitPrices[$line->id] = $unit;
                $subtotal += $line->quantity * $unit;
                $linePayload[] = [
                    'product_id' => $line->product_id,
                    'product_variant_id' => $line->product_variant_id,
                    'unit_price_minor' => $unit,
                    'quantity' => $line->quantity,
                ];
            }

            $discount = 0;
            $couponId = null;
            $couponCode = null;
            $coupon = null;
            $applied = null;
            if (! empty($checkoutMeta['coupon_code'])) {
                $applied = $this->coupons->apply(
                    $user->tenant_id,
                    $checkoutMeta['coupon_code'],
                    $subtotal,
                    $linePayload,
                    $user->id,
                    $checkoutMeta['channel'] ?? 'site',
                    [],
                    $checkoutMeta['coupon_password'] ?? null
                );
            } else {
                $applied = $this->coupons->bestAutoApply(
                    (int) $user->tenant_id,
                    $subtotal,
                    $linePayload,
                    $user->id,
                    $checkoutMeta['channel'] ?? 'site'
                );
            }
            if ($applied) {
                $discount = $applied['discount_minor'];
                $coupon = $applied['coupon'];
                $couponId = $coupon->id;
                $couponCode = $coupon->code;
            }
            // Premium members: percent off shop products (plans excluded), shown as its own line.
            $couponDiscount = (int) $discount;
            $member = app(\App\Services\Membership\MembershipService::class)->shopDiscount((int) $user->tenant_id, (int) $user->id, $linePayload);
            $memberMinor = min((int) ($member['discount_minor'] ?? 0), max(0, $subtotal - $couponDiscount));
            // Package («پکیج») discount — the same service the cart quote uses.
            $package = app(\App\Services\Packages\PackageService::class)->discountFor((int) $user->tenant_id, $linePayload);
            $packageMinor = min((int) ($package['discount_minor'] ?? 0), max(0, $subtotal - $couponDiscount - $memberMinor));
            if ($packageMinor <= 0) {
                $package = null;
            } elseif ($package !== null) {
                $package['discount_minor'] = $packageMinor;
            }
            $discount = $couponDiscount + $memberMinor + $packageMinor;
            $virtual = \App\Services\Membership\MembershipService::virtualOnly($lines);

            $stateCode = $checkoutMeta['shipping_state_code'] ?? null;
            $postcode = $checkoutMeta['shipping_postcode'] ?? null;
            if (is_array($checkoutMeta['shipping_address'] ?? null)) {
                $addr = $checkoutMeta['shipping_address'];
                $stateCode = $stateCode ?: ($addr['state_code'] ?? $addr['state'] ?? null);
                $postcode = $postcode ?: ($addr['postcode'] ?? null);
            }
            $city = $checkoutMeta['shipping_city'] ?? (is_array($checkoutMeta['shipping_address'] ?? null) ? ($checkoutMeta['shipping_address']['city'] ?? null) : null);

            $shippingMinor = 0;
            $shippingMeta = [];
            $rates = $virtual ? [] : $this->shipping->quote(
                (int) $user->tenant_id,
                is_string($stateCode) ? $stateCode : null,
                is_string($postcode) ? $postcode : null,
                max(0, $subtotal - $discount),
                is_string($city) ? $city : null,
                $lines
            );
            $picked = null;
            $requestedInstance = ! empty($checkoutMeta['shipping_instance_id']);
            if ($requestedInstance) {
                foreach ($rates as $rate) {
                    if ((int) $rate['instance_id'] === (int) $checkoutMeta['shipping_instance_id']) {
                        $picked = $rate;
                        break;
                    }
                }
                if ($picked === null) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'shipping_instance_id' => 'Choose a shipping method from the quoted rates.',
                    ]);
                }
            } elseif ($rates !== []) {
                $picked = $rates[0];
            } elseif (! $virtual && $this->shipping->hasConfiguredMethods((int) $user->tenant_id)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'shipping_instance_id' => 'Choose a shipping method from the quoted rates.',
                ]);
            }

            if ($picked) {
                $shippingMinor = (int) $picked['cost_minor'];
                if (($picked['method_id'] ?? '') === 'tapin') {
                    $live = $this->tapinShipments->quoteCost((int) $user->tenant_id, [
                        'province_code' => $checkoutMeta['shipping_province_code'] ?? null,
                        'city_code' => $checkoutMeta['shipping_city_code'] ?? null,
                        'weight_g' => $weightG,
                        'cart_subtotal' => max(0, $subtotal - $discount),
                        'service' => $picked['service'],
                    ]);
                    if ($live !== null) {
                        $shippingMinor = $live;
                    }
                }
                $shippingMeta = [
                    'shipping_instance_id' => $picked['instance_id'],
                    'shipping_method_id' => $picked['method_id'],
                    'shipping_title' => $picked['title'],
                    'shipping_zone_id' => $picked['zone_id'],
                    'shipping_service' => $picked['service'],
                ];
                if (! empty($picked['packaging'])) {
                    $shippingMeta['packaging'] = $picked['packaging'];
                    $shippingMeta['packaging_minor'] = (int) ($picked['packaging_minor'] ?? 0);
                }
                if (is_string($city) && $city !== '') {
                    $shippingMeta['shipping_city'] = $city;
                }
            } elseif (! $virtual && isset($checkoutMeta['shipping_minor'])) {
                $shippingMinor = (int) $checkoutMeta['shipping_minor'];
            }

            $methodId = (string) ($picked['method_id'] ?? '');
            if ($picked && $methodId === 'tapin' && $weightG <= 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'shipping_minor' => 'Product weight is required for shipping.',
                ]);
            }
            $freeRule = ! empty($applied['free_shipping'])
                || (int) ($applied['shipping_percent'] ?? 0) >= 100
                || in_array($methodId, ['free_shipping', 'local_pickup'], true)
                || ($methodId === 'tapin' && $this->tapinShipments->freeByMinimum((int) $user->tenant_id, max(0, $subtotal - $discount)));
            $clientZero = ! $picked && array_key_exists('shipping_minor', $checkoutMeta) && $shippingMinor <= 0;
            if (($picked && $shippingMinor <= 0 && ! $freeRule) || ($clientZero && ! $freeRule)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'shipping_minor' => 'Zero shipping is only allowed when a free-shipping rule applies.',
                ]);
            }

            if ($applied) {
                $shippingBefore = $shippingMinor;
                $shippingMinor = $this->coupons->shippingAfter($applied, $shippingMinor);
                if ($shippingMinor !== $shippingBefore) {
                    $shippingMeta['coupon_shipping_discount_minor'] = $shippingBefore - $shippingMinor;
                }
            }

            // WP parity: professional packaging fee (optional or mandatory), never coupon-discounted.
            $proOpt = array_key_exists('professional_packaging', $checkoutMeta)
                ? (bool) $checkoutMeta['professional_packaging']
                : (bool) (\App\Services\Shipping\ShippingZonesService::sanitizeProfessionalPackaging(
                    $this->shipping->getConfig((int) $user->tenant_id)['global']['professional_packaging'] ?? []
                )['default_selected']);
            $proPack = $virtual ? 0 : $this->shipping->professionalPackagingFee((int) $user->tenant_id, $proOpt);
            if ($proPack > 0) {
                $carton = $this->shipping->cartonReplacedByProfessional((int) $user->tenant_id, $proOpt, (int) ($shippingMeta['packaging_minor'] ?? 0));
                if ($carton > 0) {
                    $shippingMinor = max(0, $shippingMinor - $carton);
                    $shippingMeta['packaging_replaced_minor'] = $carton;
                }
                $shippingMinor += $proPack;
                $shippingMeta['professional_packaging_minor'] = $proPack;
            }
            $district = trim((string) ($checkoutMeta['shipping_district'] ?? ''));
            if ($district !== '') {
                $shippingMeta['shipping_district'] = $district;
            }
            \App\Services\Checkout\CheckoutFields::enforce(
                (int) $user->tenant_id,
                $checkoutMeta + ['customer_phone' => $user->phone, 'recipient_name' => $user->name, '_virtual' => $virtual],
                $picked,
                $shippingMeta
            );

            if ($memberMinor > 0) {
                $shippingMeta['membership_discount'] = ['percent' => $member['percent'], 'discount_minor' => $memberMinor];
            }
            if ($couponDiscount > 0) {
                $shippingMeta['coupon_discount_minor'] = $couponDiscount;
            }
            if ($packageMinor > 0 && $package !== null) {
                $shippingMeta['package_discount'] = [
                    'package_id' => $package['package_id'],
                    'title' => $package['title'],
                    'discount_minor' => $packageMinor,
                    'sets' => $package['sets'] ?? 1,
                ];
            }
            if ($virtual) {
                $shippingMeta['virtual'] = true;
            }
            if (! empty($checkoutMeta['torob_clid'])) {
                $shippingMeta['torob_clid'] = $checkoutMeta['torob_clid'];
            }
            if (! empty($checkoutMeta['customer_national_id'])) {
                $shippingMeta['customer_national_id'] = $checkoutMeta['customer_national_id'];
                if (! $user->national_id) {
                    $user->forceFill(['national_id' => $checkoutMeta['customer_national_id']])->save();
                }
            }
            if ($types->active()) {
                $shippingMeta['wfcp_purchase_type'] = $purchaseType;
                if ($months) {
                    $shippingMeta['wfcp_installment_months'] = $months;
                }
            }

            if (isset($checkoutMeta['shipping_lat'], $checkoutMeta['shipping_lng'])) {
                $shippingMeta['shipping_location'] = [
                    'lat' => round((float) $checkoutMeta['shipping_lat'], 7),
                    'lng' => round((float) $checkoutMeta['shipping_lng'], 7),
                ];
            }
            if (($checkoutMeta['payment_method'] ?? null) === 'cheque') {
                if (! app(\App\Services\Payments\PaymentGatewaySettingsService::class)->isEnabled((int) $user->tenant_id, 'cheque')) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['payment_method' => 'پرداخت با چک فعال نیست.']);
                }
                $shippingMeta['payment_method'] = 'cheque';
            }
            $shippingAddress = $checkoutMeta['shipping_address'] ?? null;
            if ($shippingAddress === null || $shippingAddress === '' || (is_array($shippingAddress) && trim(implode('', array_map('strval', $shippingAddress))) === '')) {
                $shippingAddress = \App\Services\Shop\ShopSettings::defaultCustomerAddress((int) $user->tenant_id);
            }
            if (is_array($shippingAddress)) {
                $shippingAddress = json_encode($shippingAddress, JSON_UNESCAPED_UNICODE);
            }

            $requireLogin = (bool) (\App\Services\Shop\ShopSettings::getDownloads((int) $user->tenant_id)['require_login'] ?? true);

            $tax = OrderTax::compute((int) $user->tenant_id, max(0, $subtotal - $discount), $shippingMinor);
            if ($tax['lines'] !== []) {
                $shippingMeta['tax_lines'] = $tax['lines'];
                $shippingMeta['prices_include_tax'] = $tax['added_minor'] === 0;
            }

            $order = Order::query()->create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'status' => 'pending_payment',
                'subtotal_minor' => $subtotal,
                'discount_minor' => $discount,
                'shipping_minor' => $shippingMinor,
                'tax_minor' => $tax['tax_minor'],
                'total_minor' => max(0, $subtotal - $discount + $shippingMinor + $tax['added_minor']),
                'currency' => \App\Services\Shop\StoreCurrency::code((int) $user->tenant_id),
                'shipping_address' => $shippingAddress,
                'customer_phone' => $checkoutMeta['customer_phone'] ?? null,
                'customer_note' => $checkoutMeta['customer_note'] ?? null,
                'coupon_code' => $couponCode,
                'coupon_id' => $couponId,
                'meta' => $shippingMeta !== [] ? $shippingMeta : null,
            ]);

            foreach ($lines as $line) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $line->product_id,
                    'product_variant_id' => $line->product_variant_id,
                    'product_name' => $line->variant ? trim($line->product->name.' - '.$line->variant->name) : $line->product->name,
                    'sku' => $line->variant?->sku ?: $line->product->sku,
                    'quantity' => $line->quantity,
                    'unit_price_minor' => $unitPrices[$line->id],
                    'purchase_type' => $purchaseType,
                    'meta' => $months ? ['wfcp_installment_months' => $months] : null,
                    'requires_login' => $requireLogin && (($line->product->type ?? '') === 'downloadable'),
                ]);
            }

            // Hold the stock while the customer pays; released on failure, cancel or expiry.
            app(\App\Services\Orders\OrderStock::class)->sync($order, null, (string) $order->status);
            $order->refresh();

            if ($coupon) {
                $this->coupons->hold($coupon, $order, $couponDiscount, $user->id);
            }

            $this->applyGiftCard($order, $checkoutMeta['gift_card_code'] ?? null, $user->id);

            if (($checkoutMeta['payment_method'] ?? null) === 'wallet') {
                $meta = is_array($order->meta) ? $order->meta : [];
                $meta['wallet_checkout'] = true;
                $order->meta = $meta;
                $order->payment_tender = 'wallet';
                $order->payment_provider = 'wallet';
                $order->status = 'paid';
                $order->amount_paid_minor = (int) $order->total_minor;
                $order->save();
            }

            // Keep the buyer's address book in sync so the next checkout can pick a saved card.
            $bookLine = array_filter([
                'label' => trim((string) ($checkoutMeta['address_label'] ?? '')) ?: 'آدرس ارسال',
                'name' => trim((string) (is_array($checkoutMeta['shipping_address'] ?? null)
                    ? ($checkoutMeta['shipping_address']['name'] ?? '')
                    : ($checkoutMeta['recipient_name'] ?? ''))),
                'phone' => trim((string) ($checkoutMeta['customer_phone'] ?? '')),
                'address' => trim((string) ($checkoutMeta['address_line'] ?? (is_string($checkoutMeta['shipping_address'] ?? null) ? $checkoutMeta['shipping_address'] : ''))),
                'city' => trim((string) ($checkoutMeta['shipping_city'] ?? '')),
                'province_code' => trim((string) ($checkoutMeta['shipping_state_code'] ?? '')),
                'postcode' => trim((string) ($checkoutMeta['shipping_postcode'] ?? '')),
                'plaque' => trim((string) ($checkoutMeta['shipping_plaque'] ?? '')),
                'unit' => trim((string) ($checkoutMeta['shipping_unit'] ?? '')),
                'is_default' => true,
            ], fn ($v) => $v !== '' && $v !== null);
            // Prefer structured street line when the client sends it.
            if (! empty($checkoutMeta['address_line'])) {
                $bookLine['address'] = trim((string) $checkoutMeta['address_line']);
            }
            if (! empty($checkoutMeta['recipient_name'])) {
                $bookLine['name'] = trim((string) $checkoutMeta['recipient_name']);
            }
            if (($checkoutMeta['save_address'] ?? true) && (! empty($bookLine['address']) || ! empty($bookLine['city']))) {
                $existing = is_array($user->addresses) ? $user->addresses : [];
                $normalized = [];
                foreach ($existing as $row) {
                    if (! is_array($row)) {
                        continue;
                    }
                    $row['is_default'] = false;
                    $same = trim((string) ($row['address'] ?? '')) === trim((string) ($bookLine['address'] ?? ''))
                        && trim((string) ($row['city'] ?? '')) === trim((string) ($bookLine['city'] ?? ''))
                        && trim((string) ($row['province_code'] ?? '')) === trim((string) ($bookLine['province_code'] ?? ''));
                    if ($same) {
                        $normalized[] = array_merge($row, $bookLine, ['is_default' => true]);
                    } else {
                        $normalized[] = $row;
                    }
                }
                if (! collect($normalized)->contains(fn ($r) => ! empty($r['is_default']))) {
                    array_unshift($normalized, $bookLine);
                }
                $user->forceFill(['addresses' => array_slice($normalized, 0, 10)])->save();
            }

            CartItem::query()->where('cart_id', $cart->id)->delete();

            return $order->fresh()->load('items.product');
        });

        return response()->json(['data' => $order], 201);
    }

    /**
     * Take what the gift card covers off the order total. A fully covered order is paid now.
     */
    public static function applyGiftCard(Order $order, ?string $code, ?int $userId): void
    {
        if (trim((string) $code) === '' || (int) $order->total_minor < 1) {
            return;
        }
        $service = app(\App\Services\GiftCards\GiftCardService::class);
        $preview = $service->preview((int) $order->tenant_id, $code, (int) $order->total_minor);
        $taken = $service->redeem($preview['card'], $order, $preview['applied_minor'], $userId);
        if ($taken < 1) {
            return;
        }
        $meta = is_array($order->meta) ? $order->meta : [];
        $meta['gift_card'] = [
            'id' => $preview['card']->id,
            'code' => $preview['card']->maskedCode(),
            'amount_minor' => $taken,
        ];
        $meta['total_before_gift_card_minor'] = (int) $order->total_minor;
        $order->meta = $meta;
        $order->total_minor = (int) $order->total_minor - $taken;
        $order->save();
        if ((int) $order->total_minor === 0) {
            $order->payment_provider = 'gift_card';
            $order->payment_tender = 'gift_card';
            $order->status = 'paid';
            $order->save();
        }
    }
}
