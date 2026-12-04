import { applyChromeExtras } from "./registry-chrome-extras"
import { applyNavMenuFields } from "./registry-nav-menus"
import { createWidgetRegistry } from "@webina/ui/builder"

import { uid } from "./ids"
import { createSection } from "./tree"
import type { WidgetDef, WidgetNode } from "./types"
import { ICON_OPTIONS } from "./render/icon-options"
import { COMMERCE_PLUGIN } from "./registry-commerce"
import { ACADEMY_WIDGETS } from "./registry-academy"
import { CAFE_WIDGETS } from "./registry-cafe"
import { CINEMATIC_WIDGETS } from "./registry-cinematic"
import { CONTENT_WIDGETS, FORM_WIDGET, GAP_WIDGETS } from "./registry-content"
import { GLASS_TONE_FIELDS, STORE_TONE_FIELDS } from "./registry-glass"
import { BUTTON_DOODLE_FIELDS, BUTTON_DOODLE_TONE, IMAGE_BLOB_FIELDS } from "./doodle-registry"
import { POETRY_WIDGETS } from "./registry-poetry"
import { POETRY_MODULE_WIDGETS } from "./registry-poetry-module"
import { RESUME_WIDGETS } from "./registry-resume"
import { POETRY_PAGE_WIDGETS } from "./registry-poetry-pages"

function node(type: string, props: Record<string, unknown>, children?: WidgetNode["children"]): WidgetNode {
  return { id: uid("w"), type, props, children }
}

const textFields = [
  { kind: "text" as const, key: "text", label: "متن" },
  { kind: "select" as const, key: "tag", label: "سطح", options: [
    { value: "h1", label: "عنوان اصلی" },
    { value: "h2", label: "عنوان" },
    { value: "h3", label: "زیرعنوان" },
  ] },
]

/** Core widgets (layout, basic, chrome, parts) + shared landing pack from `@webina/ui/builder`. */
const CORE_WIDGETS: WidgetDef[] = [
  {
    type: "container",
    label: "کانتینر",
    category: "layout",
    fields: [],
    create: () => node("container", { label: "کانتینر" }, [createSection([12])]),
  },
  {
    type: "heading",
    label: "عنوان",
    category: "basic",
    fields: textFields,
    create: () => node("heading", { text: "عنوان تازه", tag: "h2" }),
  },
  {
    type: "text",
    label: "متن",
    category: "basic",
    fields: [{ kind: "textarea", key: "text", label: "متن" }],
    create: () => node("text", { text: "متن معرفی را اینجا بنویسید." }),
  },
  {
    type: "image",
    label: "تصویر",
    category: "basic",
    fields: [
      { kind: "media", key: "src", label: "تصویر" },
      { kind: "text", key: "alt", label: "متن جایگزین" },
      ...IMAGE_BLOB_FIELDS.map((field) => field.key === "stickers" ? field : { ...field, panel: "design" as const }),
    ],
    create: () => node("image", { src: "", alt: "", frameStyle: "default" }),
  },
  {
    type: "button",
    label: "دکمه",
    category: "basic",
    fields: [
      { kind: "text", key: "label", label: "برچسب" },
      { kind: "link", key: "href", label: "پیوند" },
      { kind: "select", key: "tone", label: "رنگ", panel: "design", options: [
        { value: "pink", label: "صورتی" },
        { value: "navy", label: "سرمه‌ای" },
        { value: "ghost", label: "خطی" },
        BUTTON_DOODLE_TONE,
      ] },
      ...BUTTON_DOODLE_FIELDS.map((field) => ({ ...field, panel: "design" as const })),
    ],
    create: () => node("button", { label: "مشاهده", href: "/shop", tone: "pink" }),
  },
  {
    type: "spacer",
    label: "فاصله",
    category: "basic",
    fields: [{ kind: "number", key: "size", label: "ارتفاع", min: 4, max: 240, panel: "design" }],
    create: () => node("spacer", { size: 32 }),
  },
  {
    type: "divider",
    label: "جداکننده",
    category: "basic",
    fields: [
      { kind: "color", key: "color", label: "رنگ خط", labelKey: "divider_color", panel: "design" },
      { kind: "slider", key: "dividerThickness", label: "ضخامت خط", labelKey: "divider_thickness", min: 1, max: 24, defaultValue: 1, unit: "px", panel: "design" },
      { kind: "slider", key: "dividerWidth", label: "عرض خط", labelKey: "divider_width", min: 1, max: 100, defaultValue: 100, unit: "%", panel: "design" },
      { kind: "select", key: "dividerLineStyle", label: "نوع خط", labelKey: "divider_line_style", panel: "design", options: [
        { value: "default", label: "پیش‌فرض", labelKey: "divider_style_default" },
        { value: "solid", label: "پیوسته", labelKey: "divider_style_solid" },
        { value: "dashed", label: "خط‌چین", labelKey: "divider_style_dashed" },
        { value: "dotted", label: "نقطه‌چین", labelKey: "divider_style_dotted" },
        { value: "double", label: "دوتایی", labelKey: "divider_style_double" },
      ] },
      { kind: "select", key: "dividerAlignment", label: "تراز", labelKey: "divider_alignment", panel: "design", options: [
        { value: "default", label: "پیش‌فرض", labelKey: "divider_style_default" },
        { value: "start", label: "ابتدا", labelKey: "divider_align_start" },
        { value: "center", label: "وسط", labelKey: "divider_align_center" },
        { value: "end", label: "انتها", labelKey: "divider_align_end" },
      ] },
    ],
    create: () => node("divider", { color: "#e6eef6" }),
  },
  {
    type: "icon",
    label: "آیکون",
    category: "basic",
    fields: [
      { kind: "select", key: "name", label: "آیکون", options: [
        { value: "spark", label: "درخشش" },
        { value: "truck", label: "ارسال" },
        { value: "shield", label: "ضمانت" },
        { value: "heart", label: "علاقه" },
        { value: "star", label: "امتیاز" },
      ] },
      { kind: "text", key: "label", label: "برچسب" },
    ],
    create: () => node("icon", { name: "spark", label: "ویژگی" }),
  },
  {
    type: "video",
    label: "ویدیو",
    category: "basic",
    fields: [{ kind: "media", key: "src", label: "ویدیو", accept: "video" }],
    create: () => node("video", { src: "" }),
  },
  {
    type: "html",
    label: "HTML",
    category: "basic",
    fields: [{ kind: "textarea", key: "html", label: "HTML" }],
    create: () => node("html", { html: "<p>بلوک سفارشی</p>" }),
  },
  {
    type: "menu",
    label: "منو",
    category: "basic",
    fields: [{ kind: "repeater", key: "links", label: "پیوندها", fields: [{ key: "label", label: "برچسب", kind: "text" }, { key: "href", label: "نشانی", kind: "url" }] }],
    create: () => node("menu", { links: "خانه|/\nفروشگاه|/shop\nحساب|/account" }),
  },
  FORM_WIDGET,
  {
    type: "popup",
    label: "پاپ‌آپ",
    category: "basic",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "textarea", key: "text", label: "متن" },
      { kind: "media", key: "image", label: "تصویر" },
      { kind: "text", key: "cta", label: "دکمه" },
      { kind: "link", key: "href", label: "پیوند" },
      { kind: "select", panel: "settings", key: "trigger", label: "تریگر", options: [
        { value: "load", label: "ورود به صفحه" },
        { value: "delay", label: "با تأخیر" },
        { value: "scroll", label: "اسکرول درصدی" },
        { value: "element", label: "رسیدن به المان" },
        { value: "click", label: "فقط با کلیک روی پیوند" },
        { value: "inactivity", label: "عدم فعالیت" },
        { value: "exit", label: "قصد خروج" },
      ]},
      { kind: "number", panel: "settings", key: "delayMs", label: "تأخیر (ms)", min: 0, max: 60000 },
      { kind: "slider", panel: "settings", key: "scrollPercent", label: "درصد اسکرول", min: 5, max: 100, step: 5, unit: "٪" },
      { kind: "text", panel: "settings", key: "elementId", label: "شناسه المان (برای «رسیدن به المان»)" },
      { kind: "number", panel: "settings", key: "inactivitySec", label: "ثانیه عدم فعالیت", min: 3, max: 600 },
      { kind: "select", panel: "settings", key: "frequency", label: "تکرار", options: [
        { value: "session", label: "یک بار در هر نشست" },
        { value: "once", label: "فقط یک بار" },
        { value: "days", label: "هر چند روز" },
        { value: "always", label: "هر بار" },
      ]},
      { kind: "number", panel: "settings", key: "frequencyDays", label: "فاصله (روز)", min: 1, max: 365 },
      { kind: "number", panel: "settings", key: "minPageViews", label: "حداقل بازدید صفحه در نشست", min: 0, max: 50 },
      { kind: "number", panel: "settings", key: "minSessions", label: "حداقل تعداد نشست", min: 0, max: 50 },
      { kind: "text", panel: "settings", key: "referrer", label: "ارجاع‌دهنده شامل" },
      { kind: "select", panel: "settings", key: "device", label: "دستگاه", options: [{ value: "all", label: "همه" }, { value: "desktop", label: "دسکتاپ" }, { value: "mobile", label: "موبایل" }] },
      { kind: "select", panel: "design", key: "layout", label: "چیدمان", options: [
        { value: "modal", label: "وسط صفحه" },
        { value: "slide-in", label: "کشویی گوشه" },
        { value: "bar-top", label: "نوار بالا" },
        { value: "bar-bottom", label: "نوار پایین" },
        { value: "fullscreen", label: "تمام‌صفحه" },
        { value: "offcanvas-start", label: "کشوی کناری (راست)" },
        { value: "offcanvas-end", label: "کشوی کناری (چپ)" },
      ]},
      { kind: "switch", panel: "settings", key: "closeButton", label: "دکمه بستن" },
      { kind: "switch", panel: "settings", key: "overlayClose", label: "بستن با کلیک بیرون" },
    ],
    create: () =>
      node("popup", {
        title: "پیشنهاد ویژه",
        text: "با عضویت از تخفیف‌ها باخبر شوید.",
        cta: "متوجه شدم",
        href: "/shop",
        trigger: "delay",
        delayMs: 2500,
        frequency: "session",
        layout: "modal",
        closeButton: true,
        overlayClose: true,
      }),
  },
  {
    type: "store-header",
    label: "سربرگ فروشگاه",
    category: "chrome",
    fields: [
      { kind: "text", key: "mark", label: "نشان" },
      { kind: "repeater", key: "links", label: "منو", fields: [{ key: "label", label: "برچسب", kind: "text" }, { key: "href", label: "نشانی", kind: "url" }] },
      { kind: "switch", key: "hideTopBar", label: "پنهان کردن نوار بالایی" },
      { kind: "switch", key: "hideCompare", label: "پنهان کردن پیوند مقایسه" },
      { kind: "switch", key: "sticky", label: "هدر چسبان (ثابت هنگام اسکرول)" },
      { kind: "switch", key: "liveSearch", label: "جستجوی زنده (نتایج فوری و پنل پیشنهاد)" },
      { kind: "text", key: "searchPlaceholder", label: "متن راهنمای جستجو" },
      { kind: "textarea", key: "searchPopular", label: "جستجوهای پرطرفدار (هر خط یکی)" },
      { kind: "text", key: "searchBestTitle", label: "عنوان پیشنهاد پرفروش‌ها" },
      { kind: "media", key: "searchBannerImage", label: "بنر پنل جستجو", accept: "image" },
      { kind: "text", key: "searchBannerTitle", label: "عنوان بنر جستجو" },
      { kind: "text", key: "searchBannerText", label: "متن بنر جستجو" },
      { kind: "link", key: "searchBannerHref", label: "پیوند بنر جستجو" },
      { kind: "switch", key: "mobileCompact", label: "هدر ساده موبایل (منو، لوگو، جستجو)" },
      { kind: "switch", key: "mobileDrawer", label: "منوی کشویی شیشه‌ای موبایل" },
      { kind: "switch", key: "mobileBar", label: "نوار دسترسی پایین موبایل" },
      { kind: "switch", key: "megaOverlay", label: "دسته‌بندی‌ها به‌صورت مگامنوی شناور (هاور)" },
      { kind: "textarea", key: "mobileBarItems", label: "آیتم‌های نوار پایین (برچسب|نشانی|آیکن؛ #menu = باز کردن منو؛ آیکن‌ها: home، grid، bag، user، search)" },
      { kind: "url", key: "instagram", label: "پیوند اینستاگرام (دعوت به دنبال کردن در منو)" },
      { kind: "text", key: "instagramLabel", label: "متن دعوت اینستاگرام" },
    ],
    create: () => node("store-header", { mark: "", links: "", hideTopBar: false, hideCompare: false, sticky: true }),
  },
  {
    type: "mega-menu",
    label: "مگامنو",
    category: "chrome",
    fields: [{ kind: "textarea", key: "columns", label: "ستون‌ها (عنوان|لینک)" }],
    create: () => node("mega-menu", { columns: "محصولات|/shop\nتخفیف|/amazing-offers" }),
  },
  {
    type: "store-footer",
    label: "پاورقی فروشگاه",
    category: "chrome",
    fields: [
      { kind: "text", key: "phone", label: "تلفن" },
      { kind: "text", key: "email", label: "ایمیل" },
      { kind: "textarea", key: "about", label: "درباره" },
      { kind: "switch", key: "hideFixedTexts", label: "حذف متن‌های ثابت (ساعت پاسخگویی، پرداخت امن، ارسال سراسری، ضمانت اصالت)" },
    ],
    create: () => node("store-footer", { phone: "", email: "", about: "", hideFixedTexts: false }),
  },
  {
    type: "banner-grid",
    label: "شبکه بنر",
    category: "basic",
    fields: [
      { kind: "repeater", key: "items", label: "بنرها", fields: [{ key: "image", label: "تصویر", kind: "media" }, { key: "href", label: "پیوند", kind: "url" }, { key: "alt", label: "متن جایگزین", kind: "text" }, { key: "mobileImage", label: "عکس موبایل", kind: "media" }] },
      { kind: "number", key: "columns", label: "ستون‌ها", min: 1, max: 4 },
      { kind: "select", key: "ratio", label: "نسبت تصویر", options: [
        { value: "16/7", label: "۱۶:۷" },
        { value: "16/9", label: "۱۶:۹" },
        { value: "4/3", label: "۴:۳" },
        { value: "1/1", label: "مربع" },
        { value: "3/4", label: "عمودی" },
      ] },
      { kind: "number", key: "radius", label: "گردی گوشه", min: 0, max: 40 },
    ],
    create: () => node("banner-grid", { items: "", columns: 2, ratio: "16/7", radius: 16 }),
  },
  {
    type: "tabs",
    label: "زبانه‌ها",
    category: "basic",
    fields: [{ kind: "repeater", key: "items", label: "زبانه‌ها", fields: [{ key: "title", label: "عنوان", kind: "text" }, { key: "body", label: "محتوا", kind: "textarea" }] }],
    create: () => node("tabs", { items: "زبانه اول|محتوای زبانه اول\nزبانه دوم|محتوای زبانه دوم" }),
  },
  {
    type: "accordion",
    label: "آکاردئون / سؤالات متداول",
    category: "basic",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "repeater", key: "items", label: "پرسش‌ها", fields: [{ key: "q", label: "پرسش", kind: "text" }, { key: "a", label: "پاسخ", kind: "textarea" }] },
      { kind: "switch", key: "firstOpen", label: "باز بودن مورد اول" },
      { kind: "switch", key: "faqSchema", label: "داده ساختاریافته FAQ (سئو)" },
    ],
    create: () => node("accordion", { title: "سؤالات متداول", items: "", firstOpen: true, faqSchema: true }),
  },
  {
    type: "icon-box",
    label: "باکس آیکن",
    category: "basic",
    fields: [
      { kind: "icon", key: "icon", label: "آیکن", options: ICON_OPTIONS },
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "textarea", key: "text", label: "متن" },
      { kind: "link", key: "href", label: "پیوند" },
      { kind: "select", key: "layout", label: "چیدمان", options: [
        { value: "top", label: "آیکن بالا" },
        { value: "side", label: "آیکن کنار" },
      ] },
    ],
    create: () => node("icon-box", { icon: "truck", title: "ارسال سریع", text: "", layout: "top" }),
  },
  {
    type: "icon-list",
    label: "فهرست آیکن‌دار",
    category: "basic",
    fields: [
      { kind: "repeater", key: "items", label: "آیتم‌ها", fields: [{ key: "icon", label: "آیکن", kind: "icon", options: ICON_OPTIONS }, { key: "text", label: "متن", kind: "text" }, { key: "href", label: "پیوند", kind: "url" }] },
      { kind: "select", key: "direction", label: "جهت", options: [
        { value: "column", label: "عمودی" },
        { value: "row", label: "افقی" },
      ] },
    ],
    create: () => node("icon-list", { items: "", direction: "column" }),
  },
  {
    type: "testimonials",
    label: "نظرات مشتریان",
    category: "basic",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "select", key: "source", label: "منبع", options: [
        { value: "module", label: "ماژول نظرات (پیشنهادی)" },
        { value: "manual", label: "ورود دستی" },
      ] },
      { kind: "number", key: "limit", label: "حداکثر تعداد", min: 1, max: 24 },
      { kind: "select", key: "layout", label: "چیدمان", options: [
        { value: "strip", label: "نوار افقی" },
        { value: "slider", label: "اسلایدر" },
        { value: "grid", label: "شبکه" },
      ] },
      { kind: "select", key: "skin", label: "پوسته", options: [
        { value: "default", label: "پیش‌فرض" },
        { value: "doodle", label: "دودل / گچی" },
      ] },
      { kind: "repeater", key: "items", label: "نظرهای دستی (فقط وقتی منبع دستی باشد)", fields: [{ key: "name", label: "نام", kind: "text" }, { key: "text", label: "متن", kind: "textarea" }, { key: "rating", label: "امتیاز ۱ تا ۵", kind: "text" }, { key: "image", label: "تصویر", kind: "media" }, { key: "role", label: "سمت", kind: "text" }] },
    ],
    create: () => node("testimonials", { title: "نظر مشتریان", source: "module", limit: 8, layout: "strip", skin: "default", items: "" }),
  },
  {
    type: "image-gallery",
    label: "گالری تصاویر",
    category: "basic",
    fields: [
      { kind: "textarea", key: "images", label: "تصویر|متن جایگزین در هر خط" },
      { kind: "number", key: "columns", label: "ستون‌ها", min: 1, max: 6 },
      { kind: "switch", key: "lightbox", label: "بزرگ‌نمایی با کلیک" },
    ],
    create: () => node("image-gallery", { images: "", columns: 3, lightbox: true }),
  },
  {
    type: "image-carousel",
    label: "کاروسل تصاویر",
    category: "basic",
    fields: [
      { kind: "textarea", key: "images", label: "تصویر|پیوند|متن جایگزین در هر خط" },
      { kind: "number", key: "autoplay", label: "پخش خودکار (ثانیه، ۰ = خاموش)", min: 0, max: 30 },
      { kind: "select", key: "ratio", label: "نسبت", options: [
        { value: "16/6", label: "پهن" },
        { value: "16/9", label: "۱۶:۹" },
        { value: "4/3", label: "۴:۳" },
        { value: "1/1", label: "مربع" },
      ] },
    ],
    create: () => node("image-carousel", { images: "", autoplay: 5, ratio: "16/6" }),
  },
  {
    type: "announcement-bar",
    label: "نوار اطلاعیه",
    category: "basic",
    fields: [
      { kind: "text", key: "text", label: "متن" },
      { kind: "link", key: "href", label: "پیوند" },
      { kind: "color", key: "background", label: "رنگ زمینه" },
      { kind: "color", key: "color", label: "رنگ متن" },
      { kind: "switch", key: "dismissible", label: "قابل بستن" },
    ],
    create: () => node("announcement-bar", { text: "", dismissible: true }),
  },
  {
    type: "map",
    label: "نقشه",
    category: "basic",
    fields: [
      { kind: "text", key: "lat", label: "عرض جغرافیایی" },
      { kind: "text", key: "lng", label: "طول جغرافیایی" },
      { kind: "number", key: "zoom", label: "بزرگ‌نمایی", min: 3, max: 18 },
      { kind: "number", key: "height", label: "ارتفاع (px)", min: 160, max: 800 },
      { kind: "text", key: "address", label: "نشانی" },
      { kind: "text", key: "radius", label: "گردی گوشه (مثل ۱۶px؛ خالی = پیش‌فرض)" },
      { kind: "select", key: "shadow", label: "سایه", options: [
        { value: "", label: "پیش‌فرض" },
        { value: "none", label: "بدون سایه" },
        { value: "s", label: "کم" },
        { value: "m", label: "متوسط" },
        { value: "l", label: "زیاد" },
      ] },
    ],
    create: () => node("map", { lat: "35.6892", lng: "51.389", zoom: 15, height: 320, address: "", radius: "", shadow: "" }),
  },
  {
    type: "counter",
    label: "شمارنده",
    category: "basic",
    fields: [{ kind: "repeater", key: "items", label: "شمارنده‌ها", fields: [{ key: "value", label: "عدد", kind: "text" }, { key: "label", label: "برچسب", kind: "text" }, { key: "suffix", label: "پسوند", kind: "text" }] }],
    create: () => node("counter", { items: "" }),
  },
  {
    type: "social-icons",
    label: "شبکه‌های اجتماعی",
    category: "basic",
    fields: [{ kind: "repeater", key: "items", label: "شبکه‌ها", fields: [{ key: "network", label: "شبکه", kind: "select", options: ["instagram", "telegram", "whatsapp", "x", "linkedin", "youtube", "aparat", "eitaa", "bale", "rubika"].map((value) => ({ value, label: value })) }, { key: "href", label: "پیوند", kind: "url" }] }],
    create: () => node("social-icons", { items: "" }),
  },
  {
    type: "share-buttons",
    label: "دکمه‌های اشتراک‌گذاری",
    category: "basic",
    fields: [{ kind: "text", key: "title", label: "عنوان" }],
    create: () => node("share-buttons", { title: "اشتراک‌گذاری" }),
  },
  {
    type: "pricing-table",
    label: "جدول قیمت",
    category: "basic",
    fields: [
      { kind: "textarea", key: "plans", label: "نام|قیمت|ویژگی‌ها با ; |پیوند|ویژه (1) در هر خط" },
      { kind: "text", key: "cta", label: "متن دکمه" },
      ...GLASS_TONE_FIELDS,
    ],
    create: () => node("pricing-table", { plans: "", cta: "انتخاب" }),
  },
  {
    type: "image-box",
    label: "باکس تصویر",
    category: "basic",
    fields: [
      { kind: "media", key: "image", label: "تصویر" },
      { kind: "text", key: "alt", label: "متن جایگزین تصویر" },
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "textarea", key: "text", label: "متن" },
      { kind: "link", key: "href", label: "پیوند" },
      { kind: "select", key: "layout", label: "چیدمان", options: [{ value: "top", label: "تصویر بالا" }, { value: "side", label: "تصویر کنار" }] },
    ],
    create: () => node("image-box", { title: "عنوان باکس", text: "توضیح کوتاه", layout: "top" }),
  },
  {
    type: "flip-box",
    label: "باکس چرخشی",
    category: "basic",
    fields: [
      { kind: "icon", key: "icon", label: "آیکن", options: ICON_OPTIONS },
      { kind: "text", key: "frontTitle", label: "عنوان رو" },
      { kind: "textarea", key: "frontText", label: "متن رو" },
      { kind: "text", key: "backTitle", label: "عنوان پشت" },
      { kind: "textarea", key: "backText", label: "متن پشت" },
      { kind: "text", key: "button", label: "متن دکمه" },
      { kind: "link", key: "href", label: "پیوند دکمه" },
      { kind: "slider", key: "height", label: "ارتفاع", min: 160, max: 480, step: 10, unit: "px" },
    ],
    create: () => node("flip-box", { icon: "gift", frontTitle: "پیشنهاد ویژه", frontText: "برای دیدن جزئیات نگه دارید", backTitle: "۲۰٪ تخفیف", backText: "فقط این هفته", button: "خرید", href: "/shop", height: 240 }),
  },
  {
    type: "toc",
    label: "فهرست مطالب خودکار",
    category: "basic",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "select", key: "levels", label: "تیترها", options: [{ value: "h2,h3", label: "H2 و H3" }, { value: "h2", label: "فقط H2" }, { value: "h2,h3,h4", label: "H2 تا H4" }] },
      { kind: "switch", key: "collapsed", label: "بسته در ابتدا" },
    ],
    create: () => node("toc", { title: "فهرست مطالب", levels: "h2,h3" }),
  },
  {
    type: "hotspot",
    label: "نقاط داغ روی تصویر",
    category: "basic",
    fields: [
      { kind: "media", key: "image", label: "تصویر" },
      { kind: "text", key: "alt", label: "متن جایگزین" },
      { kind: "repeater", key: "points", label: "نقطه‌ها", fields: [{ key: "x", label: "افقی ٪ (از راست)", kind: "text" }, { key: "y", label: "عمودی ٪", kind: "text" }, { key: "title", label: "عنوان", kind: "text" }, { key: "text", label: "توضیح", kind: "textarea" }, { key: "href", label: "پیوند", kind: "url" }] },
    ],
    create: () => node("hotspot", { points: "30|40|نقطه اول|توضیح|" }),
  },
  {
    type: "nav-dropdown",
    label: "منوی چندسطحی",
    category: "chrome",
    fields: [
      { kind: "repeater", key: "items", label: "آیتم‌ها", fields: [{ key: "label", label: "برچسب", kind: "text" }, { key: "href", label: "نشانی", kind: "url" }, { key: "level", label: "سطح", kind: "select", options: [{ value: "0", label: "۱" }, { value: "1", label: "۲ (زیرمنو)" }, { value: "2", label: "۳" }] }] },
      { kind: "select", key: "direction", label: "جهت", options: [{ value: "row", label: "افقی" }, { value: "column", label: "عمودی" }] },
      { kind: "text", key: "ariaLabel", label: "نام دسترس‌پذیر منو" },
    ],
    create: () => node("nav-dropdown", { items: "خانه|/|0\nفروشگاه|/shop|0\nپوشاک|/shop?category=clothes|1\nکفش|/shop?category=shoes|1\nتماس|/contact|0", direction: "row" }),
  },
  {
    type: "state-box",
    label: "باکس چندحالته",
    category: "basic",
    fields: [
      { kind: "repeater", key: "states", label: "حالت‌ها (پیوند #state-شناسه-شماره)", fields: [{ key: "title", label: "عنوان", kind: "text" }, { key: "text", label: "متن", kind: "textarea" }, { key: "image", label: "تصویر", kind: "media" }] },
      { kind: "switch", key: "showButtons", label: "دکمه‌های تغییر حالت" },
    ],
    create: () => node("state-box", { states: "حالت اول|متن حالت اول|\nحالت دوم|متن حالت دوم|", showButtons: true }),
  },
  {
    type: "menu-cart",
    label: "سبد کشویی",
    category: "chrome",
    fields: [{ kind: "text", key: "label", label: "برچسب" }],
    create: () => node("menu-cart", { label: "سبد خرید" }),
  },
  {
    type: "linked-products",
    label: "پیشنهاد ارتقا / مکمل",
    category: "parts",
    fields: [
      { kind: "select", key: "type", label: "نوع", options: [{ value: "upsell", label: "پیشنهاد ارتقا (Upsell)" }, { value: "cross_sell", label: "مکمل (Cross-sell)" }] },
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" },
    ],
    create: () => node("linked-products", { type: "upsell" }),
  },
  {
    type: "feed",
    label: "فید اینستاگرام",
    category: "basic",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "text", key: "handle", label: "نام کاربری (@)" },
      { kind: "url", key: "profileUrl", label: "پیوند پروفایل" },
      { kind: "number", key: "limit", label: "تعداد پست", min: 1, max: 24 },
      { kind: "number", key: "columns", label: "ستون‌ها", min: 2, max: 6 },
      { kind: "select", key: "layout", label: "چیدمان", options: [
        { value: "grid", label: "شبکه" },
        { value: "strip", label: "نوار افقی" },
      ] },
      { kind: "text", key: "ctaLabel", label: "متن دکمه وقتی فید خالی است" },
    ],
    create: () => node("feed", { title: "ما را در اینستاگرام دنبال کنید", handle: "", columns: 4, limit: 8, layout: "grid", ctaLabel: "مشاهده در اینستاگرام", items: "" }),
  },
  {
    type: "price-filter",
    label: "فیلتر قیمت",
    category: "parts",
    fields: [{ kind: "text", key: "title", label: "عنوان" }],
    create: () => node("price-filter", { title: "محدوده قیمت (تومان)" }),
  },
  {
    type: "product-title",
    label: "عنوان محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, { kind: "select", key: "tag", label: "سطح", options: [{ value: "h1", label: "H1" }, { value: "h2", label: "H2" }, { value: "h3", label: "H3" }] }],
    create: () => node("product-title", {}),
  },
  {
    type: "product-price",
    label: "قیمت محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, { kind: "select", key: "size", label: "اندازه", options: [{ value: "lg", label: "بزرگ" }, { value: "md", label: "معمولی" }] }],
    create: () => node("product-price", {}),
  },
  {
    type: "product-rating",
    label: "امتیاز محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }],
    create: () => node("product-rating", {}),
  },
  {
    type: "product-stock",
    label: "موجودی محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, { kind: "text", key: "inText", label: "متن موجود" }, { kind: "text", key: "outText", label: "متن ناموجود" }, { kind: "number", key: "lowAt", label: "هشدار موجودی کم از", min: 0, max: 100 }, ...STORE_TONE_FIELDS],
    create: () => node("product-stock", {}),
  },
  {
    type: "product-attributes",
    label: "ویژگی‌های محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, ...STORE_TONE_FIELDS],
    create: () => node("product-attributes", {}),
  },
  {
    type: "product-description",
    label: "توضیحات محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, ...STORE_TONE_FIELDS],
    create: () => node("product-description", {}),
  },
  {
    type: "product-faq",
    label: "سؤالات متداول محصول",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }],
    create: () => node("product-faq", {}),
  },
  {
    type: "related-products",
    label: "محصولات مرتبط",
    category: "parts",
    fields: [{ kind: "text", key: "slug", label: "نامک محصول (خالی = محصول همین صفحه)" }, { kind: "text", key: "title", label: "عنوان" }, { kind: "number", key: "limit", label: "تعداد", min: 1, max: 24 }, { kind: "select", key: "sort", label: "مرتب‌سازی", options: [{ value: "best_selling", label: "پرفروش" }, { value: "newest", label: "جدید" }, { value: "popular", label: "محبوب" }] }, { kind: "select", key: "layout", label: "چیدمان", options: [{ value: "slider", label: "اسلایدر" }, { value: "grid", label: "شبکه" }] }],
    create: () => node("related-products", { title: "محصولات مرتبط", limit: 8, sort: "best_selling", layout: "slider" }),
  },
  {
    type: "archive-title",
    label: "عنوان آرشیو",
    category: "parts",
    fields: [{ kind: "text", key: "fallback", label: "عنوان صفحه فروشگاه" }],
    create: () => node("archive-title", { fallback: "فروشگاه" }),
  },
  {
    type: "archive-description",
    label: "توضیح دسته",
    category: "parts",
    fields: [{ kind: "textarea", key: "items", label: "نامک دسته|متن در هر خط" }, { kind: "textarea", key: "shopText", label: "متن صفحه فروشگاه (بدون دسته)" }],
    create: () => node("archive-description", {}),
  },
  {
    type: "archive-sort",
    label: "مرتب‌سازی آرشیو",
    category: "parts",
    fields: [],
    create: () => node("archive-sort", {}),
  },
  {
    type: "archive-count",
    label: "تعداد نتایج آرشیو",
    category: "parts",
    fields: [],
    create: () => node("archive-count", {}),
  },
  {
    type: "archive-subcategories",
    label: "زیردسته‌های آرشیو",
    category: "parts",
    fields: [{ kind: "number", key: "limit", label: "تعداد", min: 1, max: 48 }],
    create: () => node("archive-subcategories", { limit: 12 }),
  },
  {
    type: "cart-totals",
    label: "جمع سبد",
    category: "parts",
    fields: [{ kind: "text", key: "title", label: "عنوان" }, { kind: "text", key: "button", label: "متن دکمه" }],
    create: () => node("cart-totals", { title: "خلاصه سبد", button: "ادامه فرایند خرید" }),
  },
  {
    type: "cart-coupon",
    label: "کد تخفیف سبد",
    category: "parts",
    fields: [{ kind: "text", key: "title", label: "عنوان" }],
    create: () => node("cart-coupon", { title: "کد تخفیف" }),
  },
  {
    type: "free-shipping-bar",
    label: "نوار ارسال رایگان",
    category: "parts",
    fields: [{ kind: "number", key: "threshold", label: "حد ارسال رایگان (۰ = تنظیمات قالب)", min: 0, max: 100000000 }, { kind: "text", key: "leftText", label: "متن باقی‌مانده" }, { kind: "text", key: "doneText", label: "متن تکمیل" }],
    create: () => node("free-shipping-bar", { threshold: 0 }),
  },
  {
    type: "site-logo",
    label: "لوگو",
    category: "parts",
    fields: [{ kind: "number", key: "height", label: "ارتفاع (px)", min: 16, max: 160 }],
    create: () => node("site-logo", { height: 40 }),
  },
  {
    type: "nav-menu",
    label: "منوی ناوبری",
    category: "parts",
    fields: [{ kind: "repeater", key: "links", label: "پیوندها", fields: [{ key: "label", label: "برچسب", kind: "text" }, { key: "href", label: "نشانی", kind: "url" }] }, { kind: "select", key: "direction", label: "جهت", options: [{ value: "row", label: "افقی" }, { value: "column", label: "عمودی" }] }],
    create: () => node("nav-menu", { links: "خانه|/\nفروشگاه|/shop\nمجله|/blog", direction: "row" }),
  },
  {
    type: "cart-button",
    label: "دکمه سبد",
    category: "parts",
    fields: [{ kind: "text", key: "label", label: "برچسب" }, { kind: "switch", key: "showLabel", label: "نمایش برچسب" }],
    create: () => node("cart-button", { label: "سبد خرید", showLabel: true }),
  },
  {
    type: "account-button",
    label: "دکمه حساب",
    category: "parts",
    fields: [{ kind: "text", key: "label", label: "برچسب" }],
    create: () => node("account-button", { label: "حساب کاربری" }),
  },
  {
    type: "wishlist-button",
    label: "دکمه علاقه‌مندی",
    category: "parts",
    fields: [],
    create: () => node("wishlist-button", {}),
  },
  {
    type: "phone-link",
    label: "تلفن",
    category: "parts",
    fields: [{ kind: "text", key: "phone", label: "تلفن (خالی = تنظیمات فوتر)" }],
    create: () => node("phone-link", {}),
  },
  {
    type: "footer-links",
    label: "ستون پیوندها",
    category: "parts",
    fields: [{ kind: "text", key: "title", label: "عنوان" }, { kind: "repeater", key: "links", label: "پیوندها", fields: [{ key: "label", label: "برچسب", kind: "text" }, { key: "href", label: "نشانی", kind: "url" }] }],
    create: () => node("footer-links", { title: "دسترسی سریع", links: "" }),
  },
  {
    type: "contact-info",
    label: "اطلاعات تماس",
    category: "parts",
    fields: [{ kind: "text", key: "phone", label: "تلفن" }, { kind: "text", key: "email", label: "ایمیل" }, { kind: "textarea", key: "address", label: "نشانی" }],
    create: () => node("contact-info", {}),
  },
  {
    type: "trust-seals",
    label: "نماد اعتماد",
    category: "parts",
    fields: [],
    create: () => node("trust-seals", {}),
  },
  {
    type: "copyright",
    label: "کپی‌رایت",
    category: "parts",
    fields: [],
    create: () => node("copyright", {}),
  },
  {
    type: "post-title",
    label: "عنوان نوشته",
    category: "parts",
    fields: [],
    create: () => node("post-title", {}),
  },
  {
    type: "post-cover",
    label: "تصویر نوشته",
    category: "parts",
    fields: [],
    create: () => node("post-cover", {}),
  },
  {
    type: "post-meta",
    label: "اطلاعات نوشته",
    category: "parts",
    fields: [],
    create: () => node("post-meta", {}),
  },
  {
    type: "post-content",
    label: "محتوای نوشته",
    category: "parts",
    fields: [],
    create: () => node("post-content", {}),
  },
  {
    type: "faq-categorized",
    label: "سوالات متداول دسته‌بندی‌شده",
    category: "content",
    fields: [
      { kind: "text", key: "title", label: "عنوان" },
      { kind: "select", key: "source", label: "منبع", options: [
        { value: "live", label: "دانشنامه پشتیبانی" },
        { value: "manual", label: "دستی" },
      ] },
      { kind: "text", key: "categories", label: "دسته‌ها (با ویرگول، برای حالت دستی)" },
      { kind: "textarea", key: "items", label: "دسته|سؤال|جواب در هر خط" },
      { kind: "text", key: "allLabel", label: "برچسب همه" },
      { kind: "text", key: "emptyText", label: "متن خالی" },
      ...GLASS_TONE_FIELDS,
    ],
    create: () => node("faq-categorized", { title: "سؤالات متداول", source: "live", categories: "", items: "", allLabel: "همه", emptyText: "هنوز پرسشی ثبت نشده است." }),
  },
  ...CONTENT_WIDGETS,
  ...GAP_WIDGETS,
  ...CINEMATIC_WIDGETS,
  ...ACADEMY_WIDGETS,
  ...CAFE_WIDGETS,
  ...POETRY_WIDGETS,
  ...POETRY_MODULE_WIDGETS,
  ...RESUME_WIDGETS,
  ...POETRY_PAGE_WIDGETS,
]

/** Registry: shared core first, then Dashboard plugins (Iranian commerce). */
const registry = createWidgetRegistry<WidgetDef>(CORE_WIDGETS, (type, plugin) => {
  if (process.env.NODE_ENV !== "production") console.warn(`[builder] widget "${type}" overridden by plugin "${plugin}"`)
})
registry.register(COMMERCE_PLUGIN)

applyChromeExtras(registry.list())
applyNavMenuFields(registry.list())
export const WIDGETS: WidgetDef[] = registry.list()

export function widgetDef(type: string): WidgetDef | undefined {
  return registry.get(type)
}

export function createWidget(type: string): WidgetNode | null {
  const def = registry.get(type)
  return def ? def.create() : null
}


export const WIDGET_CATEGORIES: { id: WidgetDef["category"]; label: string }[] = [
  { id: "layout", label: "چیدمان" },
  { id: "basic", label: "پایه" },
  { id: "content", label: "محتوا و لندینگ" },
  { id: "media", label: "رسانه" },
  { id: "commerce", label: "فروشگاه" },
  { id: "chrome", label: "قالب" },
  { id: "parts", label: "قطعات قالب" },
]
