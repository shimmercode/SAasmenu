# گزارش ممیزی فنی فونت‌ها (Font Binary & Weight Audit)

**تاریخ:** ۱۴۰۵/۰۹/۱۲ (2026-12-03)  
**روش بررسی:** خواندن مستقیم بایت‌ها و جداول SFNT (`OS/2`, `fvar`) از فایل‌های موجود در `theme-preview/fonts/` و `google_drive/` به همراه بررسی `theme-preview/fonts/fonts.css`.

## ۱. وضعیت واقعی فایل‌های فونت یکان‌بخ (`YekanBakhFaNum`)

| فایل | فرمت واقعی باینری | حجم (بایت) | متغیر (`fvar`) | وزن واقعی `OS/2` | وضعیت در `fonts.css` |
|---|---|---:|---|---|---|
| `YekanBakhFaNum.ttf` | TTF/OTF (`00010000`) | ۶۰٬۵۷۶ | خیر | `400` (Regular) | تعریف‌شده فقط برای `font-weight: 400` |
| `YekanBakhFaNum.woff` | SFNT خام با پسوند `.woff` (همان باینری TTF) | ۶۰٬۵۷۶ | خیر | `400` (Regular) | Fallback در `@font-face` وزن `400` |

### نتیجه‌گیری صریح درباره وزن‌های یکان‌بخ (`300`, `400`, `500`, `600`, `700`, `800`)

- **فقط یک وزن واقعی از یکان‌بخ در مخزن و Google Drive موجود است:** وزن **`400` (Regular)**.
- **وزن‌های `300` (Light)، `500` (Medium)، `600` (SemiBold)، `700` (Bold) و `800` (ExtraBold/Black) از فونت `Yekan Bakh` موجود نیستند.**
- در تمام ۱۳ قالب `font-synthesis: none` تنظیم شده است؛ بنابراین در تیترها و قیمت‌هایی که `font-weight: 700` دارند، مرورگر ضخیم‌سازی مصنوعی انجام نمی‌دهد و با همان وزن `400` رندر می‌کند (و تفاوت بصری واقعی بین تیتر ضخیم و متن بدنه با یکان‌بخ برقرار نمی‌شود).
- **نتیجه:** پشتیبانی از وزن‌های `300`، `500`، `600`، `700` و `800` یکان‌بخ **FAIL (ناموجود)** است و تنها وزن `400` از `YekanBakhFaNum` تایید می‌شود.

## ۲. فهرست کامل فونت‌های موجود در `theme-preview/fonts/`

| نام فایل | فرمت | حجم (بایت) | وزن `OS/2` (در صورت دسترسی) |
|---|---|---:|---|
| `Estedad-Black.woff2` | WOFF2 | 79,552 | WOFF2 فشرده |
| `Estedad-Regular.woff2` | WOFF2 | 78,408 | WOFF2 فشرده |
| `Gandom.woff2` | WOFF2 | 45,152 | WOFF2 فشرده |
| `Kalameh-Bold.woff2` | WOFF2 | 51,640 | WOFF2 فشرده |
| `Kalameh-Regular.woff2` | WOFF2 | 50,084 | WOFF2 فشرده |
| `Lalezar-Regular.woff2` | WOFF2 | 85,748 | WOFF2 فشرده |
| `Parastoo-Bold.woff2` | WOFF2 | 47,156 | WOFF2 فشرده |
| `Parastoo.woff2` | WOFF2 | 45,636 | WOFF2 فشرده |
| `Sahel-Black.woff2` | WOFF2 | 36,008 | WOFF2 فشرده |
| `Sahel-Bold.woff2` | WOFF2 | 35,996 | WOFF2 فشرده |
| `Sahel-Regular.woff2` | WOFF2 | 35,408 | WOFF2 فشرده |
| `Shabnam-Bold.woff2` | WOFF2 | 37,644 | WOFF2 فشرده |
| `Shabnam-Regular.woff2` | WOFF2 | 35,752 | WOFF2 فشرده |
| `Tanha.woff2` | WOFF2 | 37,384 | WOFF2 فشرده |
| `Vazirmatn-Black.woff2` | WOFF2 | 50,568 | WOFF2 فشرده |
| `Vazirmatn-Bold.woff2` | WOFF2 | 51,020 | WOFF2 فشرده |
| `Vazirmatn-Light.woff2` | WOFF2 | 51,180 | WOFF2 فشرده |
| `Vazirmatn-Medium.woff2` | WOFF2 | 51,128 | WOFF2 فشرده |
| `Vazirmatn-Regular.woff2` | WOFF2 | 50,684 | WOFF2 فشرده |
| `Vazirmatn-SemiBold.woff2` | WOFF2 | 51,032 | WOFF2 فشرده |
| `Vazirmatn-var.woff2` | WOFF2 | 111,152 | WOFF2 فشرده |
| `YekanBakhFaNum.ttf` | TTF | 60,576 | 400 |
| `YekanBakhFaNum.woff` | TTF | 60,576 | 400 |

## ۳. وضعیت استفاده در ۱۳ قالب و `fonts.css`
- تمام ۱۳ قالب در حال حاضر `fonts/YekanBakhFaNum.ttf` را `preload` می‌کنند و `--font-main: 'YekanBakhFaNum', 'Vazirmatn', system-ui, sans-serif` دارند.
- فایل‌های `Vazirmatn` (در وزن‌های ۳۰۰ تا ۸۰۰) صرفاً به‌عنوان fallback در `fonts.css` تعریف شده‌اند و نباید به‌عنوان وزن‌های یکان‌بخ گزارش شوند.
- همچنین `YekanBakhFaNum.woff` دارای هدر باینری TTF (`00010000`) است نه هدر واقعی `wOFF`؛ بنابراین برای محیط نهایی باید فایل‌های اصلی `WOFF2` یکان‌بخ در تمام وزن‌ها جایگزین شوند.
