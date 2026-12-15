"use client"

import { useEffect, useState } from "react"
import { useTranslations } from "next-intl"

import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Switch } from "@/components/ui/switch"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import { api } from "@/lib/api"
import { SettingsSaveBar, useDraftSettings } from "@/views/settings/use-tenant-settings"

export function ShopDownloadsSettingsPanel() {
  const t = useTranslations("settings_hub")
  const { loading, draft, setDraft, persist, pending, saved, error } = useDraftSettings<{
    delivery_method?: string
    x_accel_prefix?: string
    require_login?: boolean
    count_downloads?: boolean
  }>("shop", "downloads")

  if (loading || !draft) return <p className="text-muted-foreground text-sm">{t("loading")}</p>

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_downloads.title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_downloads.delivery")}</Label>
            <Select
              value={draft.delivery_method ?? "force"}
              onValueChange={(v) => setDraft({ ...draft, delivery_method: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="force">{t("shop_downloads.force")}</SelectItem>
                <SelectItem value="redirect">{t("shop_downloads.redirect")}</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_downloads.x_accel")}</Label>
            <Input
              dir="ltr"
              value={draft.x_accel_prefix ?? ""}
              onChange={(e) => setDraft({ ...draft, x_accel_prefix: e.target.value })}
            />
          </div>
          <div className="flex max-w-lg items-center justify-between gap-3">
            <Label>{t("shop_downloads.require_login")}</Label>
            <Switch
              checked={Boolean(draft.require_login)}
              onCheckedChange={(v) => setDraft({ ...draft, require_login: v })}
            />
          </div>
          <div className="flex max-w-lg items-center justify-between gap-3">
            <Label>{t("shop_downloads.count")}</Label>
            <Switch
              checked={Boolean(draft.count_downloads)}
              onCheckedChange={(v) => setDraft({ ...draft, count_downloads: v })}
            />
          </div>
        </CardContent>
      </Card>
      <SettingsSaveBar onSave={() => void persist()} pending={pending} saved={saved} error={error} />
    </div>
  )
}

export function ShopReviewsSettingsPanel() {
  const t = useTranslations("settings_hub")
  const { loading, draft, setDraft, persist, pending, saved, error } = useDraftSettings<{
    enabled?: boolean
    verified_buyer_only?: boolean
    require_approval?: boolean
    show_average?: boolean
  }>("shop", "reviews")
  const [pendingReviews, setPendingReviews] = useState<
    { id: number; rating: number; body?: string; product?: { name: string } }[]
  >([])

  useEffect(() => {
    type PendingReview = { id: number; rating: number; body?: string; product?: { name: string } }
    api<PendingReview[] | { data: PendingReview[] }>("/api/v1/product-reviews?status=pending")
      .then((res) => setPendingReviews(Array.isArray(res) ? res : Array.isArray(res?.data) ? res.data : []))
      .catch(() => setPendingReviews([]))
  }, [saved])

  async function moderate(id: number, status: string) {
    await api(`/api/v1/product-reviews/${id}`, { method: "PATCH", json: { status } })
    setPendingReviews((prev) => prev.filter((r) => r.id !== id))
  }

  type PendingQuestion = { id: number; body: string; product?: { name: string } | null }
  const [questions, setQuestions] = useState<PendingQuestion[]>([])
  const [answers, setAnswers] = useState<Record<number, string>>({})
  useEffect(() => {
    api<{ data: PendingQuestion[] }>("/api/v1/product-questions?status=pending")
      .then((res) => setQuestions(Array.isArray(res?.data) ? res.data : []))
      .catch(() => setQuestions([]))
  }, [saved])

  async function moderateQuestion(id: number, json: { answer?: string; status?: string }) {
    await api(`/api/v1/product-questions/${id}`, { method: "PATCH", json })
    setQuestions((prev) => prev.filter((q) => q.id !== id))
  }

  if (loading || !draft) return <p className="text-muted-foreground text-sm">{t("loading")}</p>

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_reviews.title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          {(
            [
              ["enabled", "enabled"],
              ["verified_buyer_only", "verified"],
              ["require_approval", "approval"],
              ["show_average", "average"],
            ] as const
          ).map(([key, label]) => (
            <div key={key} className="flex max-w-lg items-center justify-between gap-3">
              <Label>{t(`shop_reviews.${label}`)}</Label>
              <Switch
                checked={Boolean(draft[key])}
                onCheckedChange={(v) => setDraft({ ...draft, [key]: v })}
              />
            </div>
          ))}
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_reviews.moderation")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          {pendingReviews.length === 0 ? (
            <p className="text-muted-foreground text-sm">{t("shop_reviews.empty")}</p>
          ) : (
            pendingReviews.map((r) => (
              <div key={r.id} className="flex flex-wrap items-center justify-between gap-2 border-b pb-2">
                <div>
                  <p className="text-sm font-medium">
                    {r.product?.name ?? `#${r.id}`} — {r.rating}/5
                  </p>
                  <p className="text-muted-foreground text-xs">{r.body}</p>
                </div>
                <div className="flex gap-2">
                  <Button size="sm" onClick={() => void moderate(r.id, "approved")}>
                    {t("shop_reviews.approve")}
                  </Button>
                  <Button size="sm" variant="outline" onClick={() => void moderate(r.id, "spam")}>
                    {t("shop_reviews.reject")}
                  </Button>
                </div>
              </div>
            ))
          )}
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_reviews.questions_title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          {questions.length === 0 ? (
            <p className="text-muted-foreground text-sm">{t("shop_reviews.questions_empty")}</p>
          ) : (
            questions.map((q) => (
              <div key={q.id} className="grid gap-2 border-b pb-3">
                <p className="text-sm font-medium">{q.product?.name ?? `#${q.id}`}</p>
                <p className="text-muted-foreground text-xs">{q.body}</p>
                <Input
                  value={answers[q.id] ?? ""}
                  placeholder={t("shop_reviews.answer_placeholder")}
                  onChange={(event) => setAnswers((prev) => ({ ...prev, [q.id]: event.target.value }))}
                />
                <div className="flex gap-2">
                  <Button size="sm" disabled={!(answers[q.id] ?? "").trim()} onClick={() => void moderateQuestion(q.id, { answer: answers[q.id] })}>
                    {t("shop_reviews.answer")}
                  </Button>
                  <Button size="sm" variant="outline" onClick={() => void moderateQuestion(q.id, { status: "spam" })}>
                    {t("shop_reviews.spam")}
                  </Button>
                </div>
              </div>
            ))
          )}
        </CardContent>
      </Card>
      <SettingsSaveBar onSave={() => void persist()} pending={pending} saved={saved} error={error} />
    </div>
  )
}

export function ShopMapsSettingsPanel() {
  const t = useTranslations("settings_hub")
  const { loading, draft, setDraft, persist, pending, saved, error } = useDraftSettings<{
    billing_map_enabled?: boolean
    provider?: string
    api_key?: string
    service_api_key?: string
    map_type?: string
  }>("shop", "maps")

  if (loading || !draft) return <p className="text-muted-foreground text-sm">{t("loading")}</p>

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_maps.title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          <p className="text-muted-foreground text-sm">{t("shop_maps.hint")}</p>
          <div className="flex max-w-lg items-center justify-between gap-3">
            <Label>{t("shop_maps.billing_enabled")}</Label>
            <Switch
              checked={Boolean(draft.billing_map_enabled)}
              onCheckedChange={(v) => setDraft({ ...draft, billing_map_enabled: v })}
            />
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_maps.provider")}</Label>
            <Select
              value={draft.provider ?? "neshan"}
              onValueChange={(v) => setDraft({ ...draft, provider: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="neshan">Neshan</SelectItem>
                <SelectItem value="mapbox">Mapbox</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_maps.api_key")}</Label>
            <Input
              dir="ltr"
              type="password"
              value={draft.api_key ?? ""}
              onChange={(e) => setDraft({ ...draft, api_key: e.target.value })}
            />
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_maps.service_key")}</Label>
            <Input
              dir="ltr"
              type="password"
              value={draft.service_api_key ?? ""}
              onChange={(e) => setDraft({ ...draft, service_api_key: e.target.value })}
            />
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_maps.map_type")}</Label>
            <Select
              value={draft.map_type ?? "mapboxgl"}
              onValueChange={(v) => setDraft({ ...draft, map_type: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="mapboxgl">mapboxgl</SelectItem>
                <SelectItem value="leaflet">leaflet</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </CardContent>
      </Card>
      <SettingsSaveBar onSave={() => void persist()} pending={pending} saved={saved} error={error} />
    </div>
  )
}

type Reward = {
  id?: number
  uid?: string
  title: string
  points_cost: number
  discount_type: string
  discount_amount: number
  min_cart_minor?: number | null
  validity_days?: number | null
  is_active?: boolean
}

/** The shipped tier ladder, shown until the tenant saves its own. Matches LoyaltyTiers::defaults(). */
const DEFAULT_TIERS = [
  { key: "bronze", label_fa: "برنزی", label_en: "Bronze", min_points: 0, accrual_percent: 0 },
  { key: "silver", label_fa: "نقره‌ای", label_en: "Silver", min_points: 5000, accrual_percent: 10 },
  { key: "gold", label_fa: "طلایی", label_en: "Gold", min_points: 20000, accrual_percent: 20 },
]

export function ShopLoyaltySettingsPanel() {
  const t = useTranslations("settings_hub")
  const tLoyalty = useTranslations("marketing_hub.loyalty")
  const { loading, draft, setDraft, persist, pending, saved, error } = useDraftSettings<{
    enabled?: boolean
    point_price_minor?: number
    max_points_per_product?: number
    welcome_points?: number
    referral_points?: number
    daily_points?: number
    point_value_minor?: number
    max_redeem_percent?: number
    tiers?: { key: string; label_fa: string; label_en: string; min_points: number; accrual_percent: number }[]
  }>("shop", "loyalty")
  const [rewards, setRewards] = useState<Reward[]>([])
  const [rewardsMsg, setRewardsMsg] = useState<string | null>(null)

  useEffect(() => {
    api<Reward[]>("/api/v1/loyalty/rewards")
      .then((rows) => setRewards(Array.isArray(rows) ? rows : []))
      .catch(() => setRewards([]))
  }, [])

  async function saveRewards() {
    setRewardsMsg(null)
    const rows = await api<Reward[]>("/api/v1/loyalty/rewards", {
      method: "PUT",
      json: { rewards },
    })
    setRewards(Array.isArray(rows) ? rows : [])
    setRewardsMsg(t("saved"))
  }

  if (loading || !draft) return <p className="text-muted-foreground text-sm">{t("loading")}</p>

  return (
    <div className="space-y-4">
      <Card id="loyalty-points">
        <CardHeader>
          <CardTitle className="text-base">{t("shop_loyalty.title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="flex max-w-lg items-center justify-between gap-3">
            <Label>{t("shop_loyalty.enabled")}</Label>
            <Switch
              checked={Boolean(draft.enabled)}
              onCheckedChange={(v) => setDraft({ ...draft, enabled: v })}
            />
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{t("shop_loyalty.point_price")}</Label>
            <Input
              type="number"
              value={Number(draft.point_price_minor ?? 1000)}
              onChange={(e) => setDraft({ ...draft, point_price_minor: Number(e.target.value) })}
            />
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{t("shop_loyalty.max_points")}</Label>
            <Input
              type="number"
              value={Number(draft.max_points_per_product ?? 150)}
              onChange={(e) => setDraft({ ...draft, max_points_per_product: Number(e.target.value) })}
            />
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{tLoyalty("welcome_points")}</Label>
            <Input
              type="number"
              min={0}
              value={Number(draft.welcome_points ?? 0)}
              onChange={(e) => setDraft({ ...draft, welcome_points: Number(e.target.value) })}
            />
            <p className="text-muted-foreground text-xs">{tLoyalty("hint")}</p>
          </div>
          <div id="loyalty-referral" className="grid max-w-xs scroll-mt-24 gap-2">
            <Label>{tLoyalty("referral_points")}</Label>
            <Input
              type="number"
              min={0}
              value={Number(draft.referral_points ?? 0)}
              onChange={(e) => setDraft({ ...draft, referral_points: Number(e.target.value) })}
            />
            <p className="text-muted-foreground text-xs">{tLoyalty("hint")}</p>
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{tLoyalty("point_value")}</Label>
            <Input
              type="number"
              min={0}
              value={Number(draft.point_value_minor ?? 100)}
              onChange={(e) => setDraft({ ...draft, point_value_minor: Number(e.target.value) })}
            />
            <p className="text-muted-foreground text-xs">{tLoyalty("point_value_hint")}</p>
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{tLoyalty("max_redeem_percent")}</Label>
            <Input
              type="number"
              min={0}
              max={100}
              value={Number(draft.max_redeem_percent ?? 50)}
              onChange={(e) => setDraft({ ...draft, max_redeem_percent: Number(e.target.value) })}
            />
            <p className="text-muted-foreground text-xs">{tLoyalty("max_redeem_hint")}</p>
          </div>
          <div className="space-y-2">
            <Label>{tLoyalty("tiers")}</Label>
            {(draft.tiers && draft.tiers.length > 0 ? draft.tiers : DEFAULT_TIERS).map((tier, index) => (
              <div key={tier.key} className="grid max-w-lg grid-cols-3 gap-2 rounded border p-2">
                <div className="space-y-1">
                  <Label className="text-xs">{tLoyalty("tier_name")}</Label>
                  <Input
                    value={tier.label_fa}
                    onChange={(e) => {
                      const rows = [...(draft.tiers ?? DEFAULT_TIERS)]
                      rows[index] = { ...tier, label_fa: e.target.value }
                      setDraft({ ...draft, tiers: rows })
                    }}
                  />
                </div>
                <div className="space-y-1">
                  <Label className="text-xs">{tLoyalty("tier_min_points")}</Label>
                  <Input
                    type="number"
                    min={0}
                    value={tier.min_points}
                    onChange={(e) => {
                      const rows = [...(draft.tiers ?? DEFAULT_TIERS)]
                      rows[index] = { ...tier, min_points: Number(e.target.value) }
                      setDraft({ ...draft, tiers: rows })
                    }}
                  />
                </div>
                <div className="space-y-1">
                  <Label className="text-xs">{tLoyalty("tier_accrual")}</Label>
                  <Input
                    type="number"
                    min={0}
                    max={100}
                    value={tier.accrual_percent}
                    onChange={(e) => {
                      const rows = [...(draft.tiers ?? DEFAULT_TIERS)]
                      rows[index] = { ...tier, accrual_percent: Number(e.target.value) }
                      setDraft({ ...draft, tiers: rows })
                    }}
                  />
                </div>
              </div>
            ))}
            <p className="text-muted-foreground text-xs">{tLoyalty("tiers_hint")}</p>
          </div>
          <div className="grid max-w-xs gap-2">
            <Label>{tLoyalty("daily_points")}</Label>
            <Input
              type="number"
              min={0}
              value={Number(draft.daily_points ?? 0)}
              onChange={(e) => setDraft({ ...draft, daily_points: Number(e.target.value) })}
            />
            <p className="text-muted-foreground text-xs">{tLoyalty("hint")}</p>
          </div>
        </CardContent>
      </Card>
      <Card id="loyalty-rewards" className="scroll-mt-24">
        <CardHeader>
          <CardTitle className="text-base">{t("shop_loyalty.rewards")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          {rewards.map((r, i) => (
            <div key={r.id ?? r.uid ?? i} className="space-y-2 rounded border p-3">
              <Input
                value={r.title}
                onChange={(e) => {
                  const next = [...rewards]
                  next[i] = { ...r, title: e.target.value }
                  setRewards(next)
                }}
                placeholder={t("shop_loyalty.reward_title")}
              />
              <div className="grid gap-2 sm:grid-cols-3">
                <Input
                  type="number"
                  value={r.points_cost}
                  onChange={(e) => {
                    const next = [...rewards]
                    next[i] = { ...r, points_cost: Number(e.target.value) }
                    setRewards(next)
                  }}
                />
                <Select
                  value={r.discount_type}
                  onValueChange={(v) => {
                    const next = [...rewards]
                    next[i] = { ...r, discount_type: v }
                    setRewards(next)
                  }}
                >
                  <SelectTrigger>
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="percent">{t("shop_loyalty.percent")}</SelectItem>
                    <SelectItem value="fixed">{t("shop_loyalty.fixed")}</SelectItem>
                  </SelectContent>
                </Select>
                <Input
                  type="number"
                  value={r.discount_amount}
                  onChange={(e) => {
                    const next = [...rewards]
                    next[i] = { ...r, discount_amount: Number(e.target.value) }
                    setRewards(next)
                  }}
                />
              </div>
              <Button
                size="sm"
                variant="destructive"
                onClick={() => setRewards(rewards.filter((_, j) => j !== i))}
              >
                {t("shop_loyalty.delete_reward")}
              </Button>
            </div>
          ))}
          <div className="flex flex-wrap gap-2">
            <Button
              type="button"
              variant="outline"
              onClick={() =>
                setRewards([
                  ...rewards,
                  {
                    title: "",
                    points_cost: 100,
                    discount_type: "percent",
                    discount_amount: 10,
                    is_active: true,
                  },
                ])
              }
            >
              {t("shop_loyalty.add_reward")}
            </Button>
            <Button type="button" onClick={() => void saveRewards()}>
              {t("shop_loyalty.save_rewards")}
            </Button>
            {rewardsMsg ? <p className="text-sm text-green-600">{rewardsMsg}</p> : null}
          </div>
        </CardContent>
      </Card>
      <SettingsSaveBar onSave={() => void persist()} pending={pending} saved={saved} error={error} />
    </div>
  )
}

export function ShopArchiveSettingsPanel() {
  const t = useTranslations("settings_hub")
  const { loading, draft, setDraft, persist, pending, saved, error } = useDraftSettings<{
    sidebar_enabled?: boolean
    category_slider?: boolean
    category_slider_mode?: string
    filter_placement?: string
    filter_price?: boolean
    filter_in_stock?: boolean
    filter_on_sale?: boolean
    filter_color?: boolean
    filters_open_default?: boolean
    filter_attribute_slugs?: string[] | null
    filter_options_limit?: number
    products_per_page?: number
    product_columns?: number
    default_sort?: string
  }>("shop", "archive")

  if (loading || !draft) return <p className="text-muted-foreground text-sm">{t("loading")}</p>

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader>
          <CardTitle className="text-base">{t("shop_archive.title")}</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          {(
            [
              ["sidebar_enabled", "sidebar"],
              ["category_slider", "slider"],
              ["filter_price", "filter_price"],
              ["filter_in_stock", "filter_stock"],
              ["filter_on_sale", "filter_sale"],
              ["filter_color", "filter_color"],
              ["filters_open_default", "filters_open"],
            ] as const
          ).map(([key, label]) => (
            <div key={key} className="flex max-w-lg items-center justify-between gap-3">
              <Label>{t(`shop_archive.${label}`)}</Label>
              <Switch
                checked={Boolean(draft[key])}
                onCheckedChange={(v) => setDraft({ ...draft, [key]: v })}
              />
            </div>
          ))}
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_archive.slider_mode")}</Label>
            <Select
              value={draft.category_slider_mode ?? "image_title"}
              onValueChange={(v) => setDraft({ ...draft, category_slider_mode: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="image_title">{t("shop_archive.mode_both")}</SelectItem>
                <SelectItem value="image">{t("shop_archive.mode_image")}</SelectItem>
                <SelectItem value="title">{t("shop_archive.mode_title")}</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_archive.placement")}</Label>
            <Select
              value={draft.filter_placement ?? "sidebar"}
              onValueChange={(v) => setDraft({ ...draft, filter_placement: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="sidebar">{t("shop_archive.place_sidebar")}</SelectItem>
                <SelectItem value="header">{t("shop_archive.place_header")}</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="grid max-w-md gap-3 sm:grid-cols-2">
            <div className="grid gap-2">
              <Label>{t("shop_archive.per_page")}</Label>
              <Input
                type="number"
                value={Number(draft.products_per_page ?? 12)}
                onChange={(e) => setDraft({ ...draft, products_per_page: Number(e.target.value) })}
              />
            </div>
            <div className="grid gap-2">
              <Label>{t("shop_archive.columns")}</Label>
              <Input
                type="number"
                value={Number(draft.product_columns ?? 3)}
                onChange={(e) => setDraft({ ...draft, product_columns: Number(e.target.value) })}
              />
            </div>
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_archive.sort")}</Label>
            <Select
              value={draft.default_sort ?? "newest"}
              onValueChange={(v) => setDraft({ ...draft, default_sort: v })}
            >
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="newest">{t("shop_archive.sort_newest")}</SelectItem>
                <SelectItem value="price_asc">{t("shop_archive.sort_price_asc")}</SelectItem>
                <SelectItem value="price_desc">{t("shop_archive.sort_price_desc")}</SelectItem>
                <SelectItem value="popular">{t("shop_archive.sort_popular")}</SelectItem>
              </SelectContent>
            </Select>
          </div>
          <div className="grid max-w-lg gap-2">
            <Label>{t("shop_archive.filter_attrs")}</Label>
            <Input
              dir="ltr"
              placeholder={t("shop_archive.filter_attrs_placeholder")}
              value={Array.isArray(draft.filter_attribute_slugs) ? draft.filter_attribute_slugs.join(", ") : ""}
              onChange={(e) => {
                const raw = e.target.value.trim()
                if (!raw) {
                  setDraft({ ...draft, filter_attribute_slugs: null })
                  return
                }
                const slugs = raw.split(/[\s,]+/).map((s) => s.trim()).filter(Boolean)
                setDraft({ ...draft, filter_attribute_slugs: slugs })
              }}
            />
            <p className="text-muted-foreground text-xs">{t("shop_archive.filter_attrs_help")}</p>
          </div>
          <div className="grid max-w-md gap-2">
            <Label>{t("shop_archive.options_limit")}</Label>
            <Input
              type="number"
              min={3}
              max={30}
              value={Number(draft.filter_options_limit ?? 5)}
              onChange={(e) => setDraft({ ...draft, filter_options_limit: Number(e.target.value) || 5 })}
            />
          </div>
        </CardContent>
      </Card>
      <SettingsSaveBar onSave={() => void persist()} pending={pending} saved={saved} error={error} />
    </div>
  )
}
