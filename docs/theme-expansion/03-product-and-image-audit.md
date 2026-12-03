# ممیزی کامل محصولات، تطابق تصاویر و بهینه‌سازی WebP

این گزارش ممیزی کامل تصاویر در `theme-preview/images/`، فایل `theme-preview/data/products.js`، و تمامی `theme-01.html` تا `theme-16.html` را مستند می‌کند. مانیفست ماشینی کل تصاویر در `docs/theme-expansion/image-manifest.json` ذخیره شده است.

---

## ۱. دامنه و آمار ممیزی تصاویر

- **تعداد کل تصاویر یکتای ارجاع‌شده در ۱۶ قالب و `data/products.js`**: **۱۱۱ تصویر `.webp`**
- **نسبت فرمت WebP در مراجع فعال**: **۱۱۱ / ۱۱۱ (`100%`)**
- **حجم کل ۱۱۱ تصویر WebP**: **۸.۳۵ مگابایت** (میانگین **۷۷.۰ کیلوبایت** به ازای هر تصویر)
- **تصاویر شکسته‌یابی‌شده / ۴۰۴**: **۰ مورد** (`133/133` درخواست HTTP با کد `200 OK`)
- **تصاویر تکراری (Hash یکسان)**: **۰ مورد** در فایل‌های WebP
- **حداقل ابعاد تصویر در کل مراجع فعال**: `500×333` (`fresh-orange-juice-glass.webp` — بدون هیچ thumbnail زیر `360px` عرض یا `330px` ارتفاع)
- **بزرگ‌ترین فایل**: `hero-khaneh-irani.webp` با ابعاد `1280×698` و حجم `275.6 KB`

---

## ۲. اصلاحات تطابق غذا با عکس و حذف تصاویر نامناسب/واترمارک‌دار

1. **حذف کامل تصاویر کم‌رزولوشن قدیمی از مراجع فعال**:
   - `saffron-tea-persian-glass-cup-3.jpg` (`180×180`) از `data/products.js` و قالب‌ها حذف و با `saffron-tea-persian-glass-cup-4.webp` و `-5.webp` (`900×900` / `900×1200`) جایگزین شد.
   - `chocolate-chip-cookies-stack-warm-baked-1.png` (`300×200`) با `chocolate-chip-cookies-stack-warm-baked-3.webp` (`900×600`) جایگزین شد.
   - `black-burger-dark-bun-sesame-overhead-1` و `pancake-stack-...-1` و `fresh-juice-...-1` به نسخه‌های باکیفیت‌تر ارتقا یافتند.
2. **تطابق دقیق محصول با عکس واقعی**:
   - `waffles` در `data/products.js` و `theme-13` از عکس پنکیک به عکس واقعی وافل بلژیکی (`belgian-waffle-berries.webp`) اصلاح شد.
   - `cappuccino` با عکس واقعی لاته آرت (`cappuccino-art-cafe.webp`) به‌روز شد.
   - `orange-juice` (`fresh-orange-juice-glass.webp`), `pomegranate-juice` (`fresh-pomegranate-juice-glass.webp`) و `lemonade` (`fresh-mint-lemonade-glass.webp`) هر یک تصویر اختصاصی و واقعی دریافت کردند.
   - برای قالب ۱۱، تصاویر دقیق `avocado-soup-overhead.webp`, `green-risotto-overhead.webp`, `beef-carpaccio-plate.webp`, `grilled-octopus-plate.webp`, `grilled-steak-fine-dining-dark-moody-foo-2.webp`, `chicken-steak-grilled-plate-vegetables-1.webp`, `spaghetti-bolognese-meat-sauce-overhead--1.webp` متصل شدند.
   - در تصویربرداری ایرانی، عکس اشتباه بستنی/فالوده تفکیک شد: بستنی زعفرانی به `bastani-sonnati-saffron.webp` و فالوده به `faloodeh-shirazi-persian.webp` متصل گردید.
3. **پالایش واترمارک**:
   - تمامی دانلودهای دارای واترمارک یا برچسب متنی در پوشه `image-search/` (از جمله نتایج Dreamstime، Persian Mama، Family Spice، Cooking With Samira و cookingandcooking.com) در بررسی بصری رد شدند و وارد `theme-preview/images/` و مانیفست نهایی نشدند.

---

## ۳. تولید و گردآوری تصاویر اصیل ایرانی

- **تصاویر تولیدشده اختصاصی (تبدیل‌شده به WebP بهینه)**:
  - سه تصویر Hero تمام‌عرض (`1280px`): `hero-khaneh-irani.webp`, `hero-eyvan-firoozeh.webp`, `hero-sofrehkhaneh-asil.webp`
  - شش تصویر خوراک اصیل در ظروف مسی/فیروزه‌ای (`900px`): `kashke-bademjan-persian.webp`, `mirza-ghasemi-persian.webp`, `dizi-abgoosht-persian.webp`, `baghali-polo-mahicheh.webp`, `sabzi-polo-mahi.webp`, `tahchin-morgh-persian.webp`
- **تصاویر جستجو و تایید بصری‌شده غذاهای ایرانی (`900px` WebP)**:
  `ash-reshteh-persian.webp`, `gheymeh-persian-stew.webp`, `salad-shirazi-persian.webp`, `kabab-barg-persian.webp`, `kabab-bakhtiari-platter.webp`, `koofteh-tabrizi-persian.webp`, `shishlik-lamb-chops.webp`, `albaloo-polo-persian.webp`, `loobia-polo-persian.webp`, `mast-o-khiar-persian.webp`, `borani-esfenaj-persian.webp`, `zeytoon-parvardeh-persian.webp`, `sabzi-khordan-persian.webp`, `halim-persian-breakfast.webp`, `sharbat-zaferan-persian.webp`, `sharbat-khakshir-persian.webp`, `faloodeh-shirazi-persian.webp`, `bastani-sonnati-saffron.webp`, `ranginak-persian-dessert.webp`, به همراه `ghormeh-sabzi`, `fesenjan`, `zereshk-polo`, `joojeh-kebab`, `koobideh`, `doogh`, `sholeh-zard`, `saffron-tea` و `baklava`.
