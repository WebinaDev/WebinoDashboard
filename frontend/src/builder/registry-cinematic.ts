/* Cinematic storefront widgets (renderers: render/cinematic-widgets.tsx). */
import { uid } from "./ids"
import type { WidgetDef } from "./types"

export const CINEMATIC_WIDGETS: WidgetDef[] = [
  {
    type: "marquee",
    label: "نوار متحرک (مارکی)",
    category: "content",
    fields: [
      { kind: "repeater", key: "items", label: "عبارت‌ها", fields: [
        { key: "text", label: "متن", kind: "text" },
        { key: "href", label: "پیوند (اختیاری)", kind: "url" },
      ] },
      { kind: "select", key: "separator", label: "جداکننده", options: [
        { value: "star", label: "ستاره" }, { value: "dot", label: "نقطه" }, { value: "heart", label: "قلب" }, { value: "slash", label: "اسلش" }, { value: "none", label: "بدون" },
      ] },
      { kind: "select", key: "tone", label: "زمینه", options: [
        { value: "dark", label: "تیره" }, { value: "accent", label: "رنگ اصلی" }, { value: "blush", label: "صورتی روشن" }, { value: "clear", label: "شفاف" },
      ] },
      { kind: "select", key: "size", label: "اندازه متن", options: [
        { value: "s", label: "کوچک" }, { value: "m", label: "متوسط" }, { value: "l", label: "بزرگ (تیتر سینمایی)" },
      ] },
      { kind: "select", key: "direction", label: "جهت حرکت", options: [
        { value: "start", label: "به چپ" }, { value: "end", label: "به راست" },
      ] },
      { kind: "number", key: "duration", label: "مدت یک دور (ثانیه)", min: 8, max: 120 },
      { kind: "switch", key: "outline", label: "متن توخالی" },
      { kind: "switch", key: "pauseOnHover", label: "توقف با ماوس" },
    ],
    create: () => ({
      id: uid("w"),
      type: "marquee",
      props: {
        items: [{ text: "کیفیت در کنار راحتی", href: "" }, { text: "طراحی اختصاصی", href: "" }, { text: "ارسال به سراسر ایران", href: "" }],
        separator: "star", tone: "dark", size: "m", direction: "start", duration: 30, outline: false, pauseOnHover: true,
      },
    }),
  },
  {
    type: "size-guide",
    label: "راهنمای سایز (پنجره)",
    category: "commerce",
    fields: [
      { kind: "text", key: "triggerLabel", label: "متن دکمه" },
      { kind: "text", key: "title", label: "عنوان پنجره" },
      { kind: "textarea", key: "intro", label: "توضیح کوتاه" },
      { kind: "media", key: "image", label: "تصویر راهنما", accept: "image" },
      { kind: "text", key: "imageAlt", label: "متن جایگزین تصویر" },
      { kind: "text", key: "columns", label: "عنوان ستون‌ها (با | جدا کنید، تا ۴ ستون)" },
      { kind: "repeater", key: "rows", label: "ردیف‌های جدول", fields: [
        { key: "c1", label: "ستون ۱", kind: "text" },
        { key: "c2", label: "ستون ۲", kind: "text" },
        { key: "c3", label: "ستون ۳", kind: "text" },
        { key: "c4", label: "ستون ۴", kind: "text" },
      ] },
      { kind: "textarea", key: "note", label: "یادداشت زیر جدول" },
    ],
    create: () => ({
      id: uid("w"),
      type: "size-guide",
      props: {
        triggerLabel: "راهنمای سایز", title: "راهنمای انتخاب اندازه", intro: "", image: "", imageAlt: "",
        columns: "اندازه|دور سینه (سانتی‌متر)|قد لباس (سانتی‌متر)|سرشانه + آستین",
        rows: [], note: "اندازه‌ها به سانتی‌متر و بر اساس خود لباس است.",
      },
    }),
  },
]
