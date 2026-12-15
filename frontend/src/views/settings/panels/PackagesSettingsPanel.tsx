"use client"

import { useCallback, useEffect, useState, useTransition } from "react"
import { useTranslations } from "next-intl"
import { toast } from "sonner"

import { BuilderPrice } from "@/builder/money"
import { MediaPickerField } from "@/components/content/MediaPickerField"
import { ProductPickerField, type ProductPickerProduct } from "@/components/content/ProductPickerField"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Switch } from "@/components/ui/switch"
import { api } from "@/lib/api"

type DiscountType = "none" | "percentage" | "fixed" | "total"
type PackageItem = {
  id?: number
  product_id: number
  product_variant_id?: number | null
  qty: number
  point_x?: number | null
  point_y?: number | null
  product_name?: string | null
  variant_name?: string | null
}
type PackageRecord = {
  id: number
  title: string
  slug?: string | null
  desktop_image?: string | null
  mobile_image?: string | null
  header_image?: string | null
  discount_type: DiscountType
  discount_value: number
  timer_ends_at?: string | null
  cta_label?: string | null
  sort_order: number
  is_active: boolean
  raw_items: PackageItem[]
  regular_total_minor: number
  items_total_minor: number
  discount_minor: number
  final_total_minor: number
  discount_percent: number
}
type ItemDraft = {
  key: string
  productId: number | null
  productName: string
  variantId: number | null
  variantName: string
  qty: string
  pointX: string
  pointY: string
}
type PackageDraft = {
  title: string
  slug: string
  desktop_image: string
  mobile_image: string
  header_image: string
  discount_type: DiscountType
  discount_value: string
  timer_ends_at: string
  cta_label: string
  sort_order: string
  is_active: boolean
  items: ItemDraft[]
}

function emptyItem(): ItemDraft {
  return { key: `new-${Date.now()}-${Math.random()}`, productId: null, productName: "", variantId: null, variantName: "", qty: "1", pointX: "", pointY: "" }
}

function emptyDraft(): PackageDraft {
  return {
    title: "",
    slug: "",
    desktop_image: "",
    mobile_image: "",
    header_image: "",
    discount_type: "none",
    discount_value: "0",
    timer_ends_at: "",
    cta_label: "",
    sort_order: "0",
    is_active: true,
    items: [emptyItem()],
  }
}

function obj(value: unknown): Record<string, unknown> | null {
  return value && typeof value === "object" && !Array.isArray(value) ? (value as Record<string, unknown>) : null
}

function unwrapObject(value: unknown): Record<string, unknown> {
  const outer = obj(value) ?? {}
  return obj(outer.data) ?? outer
}

function packageRows(value: unknown): PackageRecord[] {
  const payload = unwrapObject(value)
  const rows = Array.isArray(payload.items) ? payload.items : Array.isArray(value) ? value : []
  return rows.filter((row): row is PackageRecord => {
    const item = obj(row)
    return !!item && Number(item.id) > 0 && Array.isArray(item.raw_items)
  })
}

function localDateTime(value?: string | null): string {
  if (!value) return ""
  const date = new Date(value)
  if (!Number.isFinite(date.getTime())) return ""
  const local = new Date(date.getTime() - date.getTimezoneOffset() * 60_000)
  return local.toISOString().slice(0, 16)
}

function digits(value: string): number {
  const ascii = String(value).replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d))).replace(/[٠-٩]/g, (d) => String("٠١٢٣٤٥٦٧٨٩".indexOf(d)))
  return Number(ascii.replace(/[^\d]/g, "")) || 0
}

function nullableCoordinate(value: string): number | null {
  if (!value.trim()) return null
  const ascii = value.replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d))).replace(/[٠-٩]/g, (d) => String("٠١٢٣٤٥٦٧٨٩".indexOf(d))).replace(/[،٬]/g, ".")
  const parsed = Number(ascii)
  return Number.isFinite(parsed) && parsed >= 0 && parsed <= 100 ? parsed : null
}

function toDraft(row: PackageRecord): PackageDraft {
  const rawItems = Array.isArray(row.raw_items) ? row.raw_items : []
  return {
    title: row.title ?? "",
    slug: row.slug ?? "",
    desktop_image: row.desktop_image ?? "",
    mobile_image: row.mobile_image ?? "",
    header_image: row.header_image ?? "",
    discount_type: row.discount_type ?? "none",
    discount_value: String(row.discount_value ?? 0),
    timer_ends_at: localDateTime(row.timer_ends_at),
    cta_label: row.cta_label ?? "",
    sort_order: String(row.sort_order ?? 0),
    is_active: Boolean(row.is_active),
    items: rawItems.map((item, index) => ({
      key: `saved-${row.id}-${index}`,
      productId: Number(item.product_id) || null,
      productName: String(item.product_name ?? ""),
      variantId: item.product_variant_id == null ? null : Number(item.product_variant_id) || null,
      variantName: String(item.variant_name ?? ""),
      qty: String(Math.max(1, Number(item.qty) || 1)),
      pointX: item.point_x == null ? "" : String(item.point_x),
      pointY: item.point_y == null ? "" : String(item.point_y),
    })),
  }
}

function pickProduct(product: ProductPickerProduct | null, variantId: number | null): Pick<ItemDraft, "productId" | "productName" | "variantId" | "variantName"> {
  const variant = product?.variants.find((entry) => entry.id === variantId)
  return {
    productId: product?.id ?? null,
    productName: product?.name ?? "",
    variantId,
    variantName: variant?.name ?? "",
  }
}

export function PackagesSettingsPanel() {
  const t = useTranslations("settings_hub")
  const [packages, setPackages] = useState<PackageRecord[] | null>(null)
  const [isPending, startTransition] = useTransition()
  const [editingId, setEditingId] = useState<number | null>(null)
  const [draft, setDraft] = useState<PackageDraft>(emptyDraft)
  const [busy, setBusy] = useState(false)
  const [error, setError] = useState<string | null>(null)

  const load = useCallback(async () => {
    try {
      const response = await api<unknown>("/api/v1/shop/packages")
      const rows = packageRows(response)
      startTransition(() => {
        setPackages(rows)
        setError(null)
      })
    } catch (e) {
      const message = e instanceof Error ? e.message : String(e)
      startTransition(() => {
        setError(message)
        setPackages([])
      })
    }
  }, [])

  useEffect(() => {
    void load()
  }, [load])

  function startNew() {
    setEditingId(null)
    setDraft(emptyDraft())
    setError(null)
  }

  function edit(row: PackageRecord) {
    setEditingId(row.id)
    setDraft(toDraft(row))
    setError(null)
  }

  function patchItem(key: string, patch: Partial<ItemDraft>) {
    setDraft((current) => ({ ...current, items: current.items.map((item) => (item.key === key ? { ...item, ...patch } : item)) }))
  }

  async function save() {
    setError(null)
    const items = draft.items
      .filter((item) => item.productId)
      .map((item) => ({
        product_id: item.productId,
        product_variant_id: item.variantId || null,
        qty: Math.max(1, Math.min(99, digits(item.qty) || 1)),
        point_x: nullableCoordinate(item.pointX),
        point_y: nullableCoordinate(item.pointY),
      }))
    if (!draft.title.trim() || items.length === 0) {
      setError(t("shop_packages.required_fields"))
      return
    }
    const timer = draft.timer_ends_at ? new Date(draft.timer_ends_at).toISOString() : null
    const payload = {
      title: draft.title.trim(),
      slug: draft.slug.trim() || null,
      desktop_image: draft.desktop_image || null,
      mobile_image: draft.mobile_image || null,
      header_image: draft.header_image || null,
      discount_type: draft.discount_type,
      discount_value: draft.discount_type === "none" ? 0 : digits(draft.discount_value),
      timer_ends_at: timer,
      cta_label: draft.cta_label.trim() || null,
      sort_order: digits(draft.sort_order),
      is_active: draft.is_active,
      items,
    }

    setBusy(true)
    try {
      await api(editingId ? `/api/v1/shop/packages/${editingId}` : "/api/v1/shop/packages", {
        method: editingId ? "PATCH" : "POST",
        json: payload,
      })
      toast.success(t("shop_packages.saved"))
      setEditingId(null)
      setDraft(emptyDraft())
      await load()
    } catch (e) {
      const message = e instanceof Error ? e.message : String(e)
      setError(message)
      toast.error(message)
    } finally {
      setBusy(false)
    }
  }

  async function remove(row: PackageRecord) {
    if (!window.confirm(t("shop_packages.delete_confirm", { title: row.title }))) return
    try {
      await api(`/api/v1/shop/packages/${row.id}`, { method: "DELETE" })
      toast.success(t("shop_packages.deleted"))
      await load()
      if (editingId === row.id) startNew()
    } catch (e) {
      toast.error(e instanceof Error ? e.message : String(e))
    }
  }

  const discountLabel = draft.discount_type === "percentage"
    ? t("shop_packages.discount_percent")
    : draft.discount_type === "total"
      ? t("shop_packages.package_price")
      : t("shop_packages.discount_amount")

  return (
    <div className="grid gap-4">
      <Card>
        <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-3">
          <div>
            <CardTitle className="text-base">{t("shop_packages.title")}</CardTitle>
            <CardDescription>{t("shop_packages.description")}</CardDescription>
          </div>
          <Button size="sm" variant="outline" onClick={startNew}>{t("shop_packages.new")}</Button>
        </CardHeader>
        <CardContent className="space-y-3">
          {packages === null || isPending ? <p className="text-sm text-muted-foreground">{t("loading")}</p> : null}
          {error && packages?.length === 0 ? <p role="alert" className="text-sm text-destructive">{error}</p> : null}
          {packages?.length === 0 && !error ? <p className="text-sm text-muted-foreground">{t("shop_packages.empty")}</p> : null}
          {packages && packages.length > 0 ? (
            <div className="overflow-x-auto">
              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b text-start text-muted-foreground">
                    <th className="p-2 text-start">{t("shop_packages.package_title")}</th>
                    <th className="p-2 text-start">{t("shop_packages.items")}</th>
                    <th className="p-2 text-start">{t("shop_packages.price")}</th>
                    <th className="p-2 text-start">{t("shop_packages.status")}</th>
                    <th className="p-2" />
                  </tr>
                </thead>
                <tbody>
                  {packages.map((row) => (
                    <tr key={row.id} className="border-b last:border-0">
                      <td className="p-2">
                        <strong>{row.title}</strong>
                        {row.slug ? <div className="text-xs text-muted-foreground" dir="ltr">{row.slug}</div> : null}
                      </td>
                      <td className="p-2">{row.raw_items.length}</td>
                      <td className="p-2"><BuilderPrice amount={row.final_total_minor} original={row.regular_total_minor > row.final_total_minor ? row.regular_total_minor : undefined} /></td>
                      <td className="p-2">{row.is_active ? t("shop_packages.active") : t("shop_packages.inactive")}</td>
                      <td className="p-2">
                        <div className="flex justify-end gap-1">
                          <Button size="sm" variant="outline" onClick={() => edit(row)}>{t("shop_packages.edit")}</Button>
                          <Button size="sm" variant="ghost" onClick={() => void remove(row)}>{t("shop_packages.delete")}</Button>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          ) : null}
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle className="text-base">{editingId ? t("shop_packages.edit") : t("shop_packages.new")}</CardTitle>
          <CardDescription>{t("shop_packages.form_hint")}</CardDescription>
        </CardHeader>
        <CardContent className="grid gap-4">
          <div className="grid gap-3 md:grid-cols-2">
            <div className="grid gap-1">
              <Label htmlFor="package-title">{t("shop_packages.package_title")}</Label>
              <Input id="package-title" value={draft.title} onChange={(event) => setDraft({ ...draft, title: event.target.value })} />
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-slug">{t("shop_packages.slug")}</Label>
              <Input id="package-slug" dir="ltr" value={draft.slug} onChange={(event) => setDraft({ ...draft, slug: event.target.value })} />
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-discount-type">{t("shop_packages.discount_type")}</Label>
              <select
                id="package-discount-type"
                className="h-9 rounded-md border bg-background px-3 text-sm"
                value={draft.discount_type}
                onChange={(event) => setDraft({ ...draft, discount_type: event.target.value as DiscountType })}
              >
                <option value="none">{t("shop_packages.discount_none")}</option>
                <option value="percentage">{t("shop_packages.discount_percent_option")}</option>
                <option value="fixed">{t("shop_packages.discount_fixed")}</option>
                <option value="total">{t("shop_packages.discount_total")}</option>
              </select>
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-discount-value">{discountLabel}</Label>
              <Input
                id="package-discount-value"
                dir="ltr"
                inputMode="numeric"
                value={draft.discount_type === "none" ? "0" : draft.discount_value}
                disabled={draft.discount_type === "none"}
                onChange={(event) => setDraft({ ...draft, discount_value: event.target.value })}
              />
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-timer">{t("shop_packages.timer")}</Label>
              <Input id="package-timer" type="datetime-local" dir="ltr" value={draft.timer_ends_at} onChange={(event) => setDraft({ ...draft, timer_ends_at: event.target.value })} />
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-cta">{t("shop_packages.cta")}</Label>
              <Input id="package-cta" value={draft.cta_label} onChange={(event) => setDraft({ ...draft, cta_label: event.target.value })} />
            </div>
            <div className="grid gap-1">
              <Label htmlFor="package-sort">{t("shop_packages.sort")}</Label>
              <Input id="package-sort" dir="ltr" inputMode="numeric" value={draft.sort_order} onChange={(event) => setDraft({ ...draft, sort_order: event.target.value })} />
            </div>
            <label className="flex items-center gap-2 self-end text-sm">
              <Switch checked={draft.is_active} onCheckedChange={(is_active) => setDraft({ ...draft, is_active })} />
              {t("shop_packages.active")}
            </label>
          </div>

          <div className="grid gap-4 rounded-lg border p-3 md:grid-cols-3">
            <MediaPickerField
              label={t("shop_packages.desktop_image")}
              imageUrl={draft.desktop_image}
              onPick={(item) => setDraft({ ...draft, desktop_image: item.url })}
              onClear={() => setDraft({ ...draft, desktop_image: "" })}
            />
            <MediaPickerField
              label={t("shop_packages.mobile_image")}
              imageUrl={draft.mobile_image}
              onPick={(item) => setDraft({ ...draft, mobile_image: item.url })}
              onClear={() => setDraft({ ...draft, mobile_image: "" })}
            />
            <MediaPickerField
              label={t("shop_packages.header_image")}
              imageUrl={draft.header_image}
              onPick={(item) => setDraft({ ...draft, header_image: item.url })}
              onClear={() => setDraft({ ...draft, header_image: "" })}
            />
          </div>

          <section className="grid gap-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h3 className="font-medium">{t("shop_packages.items")}</h3>
                <p className="text-xs text-muted-foreground">{t("shop_packages.items_hint")}</p>
              </div>
              <Button type="button" size="sm" variant="outline" onClick={() => setDraft({ ...draft, items: [...draft.items, emptyItem()] })}>
                {t("shop_packages.add_item")}
              </Button>
            </div>
            <div className="grid gap-3">
              {draft.items.map((item, index) => (
                <div key={item.key} className="grid gap-3 rounded-lg border p-3">
                  <div className="flex items-center justify-between gap-2">
                    <strong className="text-sm">{t("shop_packages.item_number", { number: index + 1 })}</strong>
                    <Button type="button" size="sm" variant="ghost" disabled={draft.items.length <= 1} onClick={() => setDraft({ ...draft, items: draft.items.filter((row) => row.key !== item.key) })}>
                      {t("shop_packages.remove_item")}
                    </Button>
                  </div>
                  <ProductPickerField
                    label={t("shop_packages.product")}
                    productId={item.productId}
                    productName={item.productName}
                    variantId={item.variantId}
                    variantName={item.variantName}
                    onChange={(product, variantId) => patchItem(item.key, pickProduct(product, variantId))}
                  />
                  <div className="grid gap-3 sm:grid-cols-3">
                    <div className="grid gap-1">
                      <Label htmlFor={`package-qty-${item.key}`}>{t("shop_packages.quantity")}</Label>
                      <Input id={`package-qty-${item.key}`} dir="ltr" inputMode="numeric" value={item.qty} onChange={(event) => patchItem(item.key, { qty: event.target.value })} />
                    </div>
                    <div className="grid gap-1">
                      <Label htmlFor={`package-x-${item.key}`}>{t("shop_packages.hotspot_x")}</Label>
                      <Input id={`package-x-${item.key}`} dir="ltr" type="number" min="0" max="100" step="0.1" value={item.pointX} onChange={(event) => patchItem(item.key, { pointX: event.target.value })} />
                    </div>
                    <div className="grid gap-1">
                      <Label htmlFor={`package-y-${item.key}`}>{t("shop_packages.hotspot_y")}</Label>
                      <Input id={`package-y-${item.key}`} dir="ltr" type="number" min="0" max="100" step="0.1" value={item.pointY} onChange={(event) => patchItem(item.key, { pointY: event.target.value })} />
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </section>

          {error && packages?.length !== 0 ? <p role="alert" className="text-sm text-destructive">{error}</p> : null}
          <div className="flex flex-wrap gap-2 border-t pt-3">
            <Button disabled={busy || !draft.title.trim() || !draft.items.some((item) => item.productId)} onClick={() => void save()}>
              {busy ? t("loading") : t("shop_packages.save")}
            </Button>
            {editingId !== null ? <Button variant="outline" disabled={busy} onClick={startNew}>{t("shop_packages.cancel")}</Button> : null}
          </div>
        </CardContent>
      </Card>
    </div>
  )
}
