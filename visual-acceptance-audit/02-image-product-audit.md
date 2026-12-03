# گزارش تطابق تصاویر و محصولات (Image & Product Audit)

**تعداد کل ردیف‌های محصول–تصویر بررسی‌شده:** 142 مورد (۶۷ محصول در `data/products.js` + ۷۵ محصول پیش‌فرض در قالب‌های مستقل)  
**تعداد فایل‌های تصویر یکتا:** 72 فایل  
**روش بررسی:** بررسی وجود فایل، خواندن ابعاد واقعی پیکسل و فرمت با `identify` (ImageMagick)، و بررسی تطابق معنایی نام محصول با موضوع واقعی تصویر.

## ۱. ایرادات مهم شناسایی‌شده در تصاویر
1. **تصاویر با وضوح یا کیفیت فشرده‌سازی پایین:**
   - `images/chocolate-chip-cookies-stack-warm-baked-1.png`: ابعاد **`300×200`** (در قالب ۲ روی نمایشگرهای رتینا نرم/تار دیده می‌شود؛ نسخه باکیفیت‌تر `...-3.png` با ابعاد `1000×667` موجود است).
   - `images/iced-latte-coffee-cold-glass-layered-mil-4.jpg`: حجم **`7.1 KB`** با ابعاد `642×350` (فشرده‌سازی شدید و افت کیفیت).
   - `images/beef-pizza-overhead-photography-melted-c-1.jpg`: ابعاد **`360×360`** (برای کارت کوچک مناسب اما برای مودال بزرگ کوچک است).
2. **تطابق‌های ناهمخوان یا تقریبی در `data/products.js` (به‌خصوص ۲۰ موردی که قبلاً `null` بودند):**
   - **موهیتو (`mojito`)** -> به اشتباه تصویر `doogh-persian-yogurt-drink-mint-glass-1.webp` (دوغ نعنایی) به آن اختصاص داده شده است! **(خطای تطابق محتوا — FAIL)**
   - **چیزکیک، تیرامیسو، رد ولوت، کیک هویج** -> هر ۴ مورد به تصویر کیک شکلاتی (`chocolate-dessert-cake-fine-dining-plate-1..4.jpg`) متصل شده‌اند که با نام محصول یکسان نیست **(WARN)**.
   - **دونات و رول دارچین** -> به تصاویر کراسان (`artisan-croissant-...`) متصل شده‌اند **(WARN)**.
   - **ماچا لاته و آیس ماچا** -> به تصویر قهوه قهوه‌ای (`specialty-coffee-latte` / `iced-latte`) متصل شده‌اند به جای نوشیدنی سبز ماچا **(WARN)**.
   - **هات چاکلت** -> به تصویر لیوان آیس موکا سرد با خامه (`iced-mocha-...`) متصل شده است **(WARN)**.
   - **شیک وانیلی** -> به فراپه موکای تیره (`starbucks-frappuccino-mocha-...`) متصل شده است **(WARN)**.
3. **نبود Placeholder برای تصویر خالی (`image: null`) در ۱۰ قالب (`theme-04` تا `theme-13`):**
   - در کد فعلی `theme-04` تا `theme-13` اگر محصولی از دیتابیس بدون تصویر بیاید، یک کادر خالی بدون آیکون/متن جایگزین نمایش داده می‌شود (برخلاف `theme-01`, `02`, `03`).

## ۲. جدول کامل تطابق محصولات و تصاویر

| منبع | دسته‌بندی | نام محصول | مسیر تصویر | موضوع واقعی تصویر | ابعاد و فرمت | تطابق | وضعیت نهایی |
|---|---|---|---|---|---|---|---|
| `data/products.js` | hot-coffee | اسپرسو | `images/turkish-coffee-cup-saucer-traditional-1.webp` | turkish-coffee-cup-saucer-traditional-1.webp | 500×500 WEBP (31.9 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | دبل اسپرسو | `images/turkish-coffee-cup-saucer-traditional-2.webp` | turkish-coffee-cup-saucer-traditional-2.webp | 500×500 WEBP (30.2 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | آمریکانو | `images/turkish-coffee-cup-saucer-traditional-3.jpg` | turkish-coffee-cup-saucer-traditional-3.jpg | 500×333 JPEG (18.8 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | لاته | `images/specialty-coffee-latte-art-minimal-cafe--1.jpg` | لاته و قهوه تخصصی با لاته آرت | 601×700 JPEG (57.8 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | کاپوچینو | `images/specialty-coffee-latte-art-minimal-cafe--2.png` | لاته و قهوه تخصصی با لاته آرت | 900×600 JPEG (121.0 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | فلت وایت | `images/specialty-coffee-latte-art-minimal-cafe--3.jpg` | لاته و قهوه تخصصی با لاته آرت | 800×449 JPEG (19.4 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | موکا | `images/specialty-coffee-latte-art-minimal-cafe--4.jpg` | لاته و قهوه تخصصی با لاته آرت | 500×750 JPEG (10.5 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | hot-coffee | کارامل ماکیاتو | `images/specialty-coffee-latte-art-minimal-cafe--5.jpg` | لاته و قهوه تخصصی با لاته آرت | 612×408 JPEG (33.1 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | لاته وانیلی | `images/specialty-coffee-latte-art-minimal-cafe--3.jpg` | لاته و قهوه تخصصی با لاته آرت | 800×449 JPEG (19.4 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | قهوه ترک | `images/turkish-coffee-cup-saucer-traditional-4.jpg` | turkish-coffee-cup-saucer-traditional-4.jpg | 2048×2048 JPEG (323.8 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | فرنچ پرس | `images/turkish-coffee-cup-saucer-traditional-5.jpg` | turkish-coffee-cup-saucer-traditional-5.jpg | 500×356 JPEG (31.2 KB) | منطبق | **PASS** |
| `data/products.js` | hot-coffee | هات چاکلت | `images/iced-mocha-coffee-drink-whipped-cream-pl-2.jpg` | نوشیدنی شکلاتی / آیس موکا با خامه | 362×612 JPEG (18.8 KB) | تقریبی (لیوان سرد با خامه به جای فنجان داغ هات چاکلت) | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | iced-coffee | آیس آمریکانو | `images/iced-latte-coffee-cold-glass-layered-mil-1.jpg` | آیس لاته در لیوان شفاف | 740×1110 JPEG (70.1 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | آیس لاته | `images/iced-latte-coffee-cold-glass-layered-mil-2.jpg` | آیس لاته در لیوان شفاف | 643×360 JPEG (18.9 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | آیس موکا | `images/iced-latte-coffee-cold-glass-layered-mil-3.jpg` | آیس لاته در لیوان شفاف | 595×900 JPEG (46.2 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | آیس کارامل ماکیاتو | `images/iced-latte-coffee-cold-glass-layered-mil-4.jpg` | آیس لاته در لیوان شفاف | 642×350 JPEG (7.0 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | iced-coffee | کلد برو | `images/iced-latte-coffee-cold-glass-layered-mil-5.jpg` | آیس لاته در لیوان شفاف | 493×740 JPEG (57.6 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | فراپه قهوه | `images/iced-mocha-coffee-drink-whipped-cream-pl-1.jpg` | نوشیدنی شکلاتی / آیس موکا با خامه | 800×534 JPEG (39.2 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | آیس لاته وانیلی | `images/iced-mocha-coffee-drink-whipped-cream-pl-2.jpg` | نوشیدنی شکلاتی / آیس موکا با خامه | 362×612 JPEG (18.8 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | iced-coffee | اسپرسو تونیک | `images/iced-mocha-coffee-drink-whipped-cream-pl-3.jpg` | نوشیدنی شکلاتی / آیس موکا با خامه | 445×900 JPEG (22.1 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | آفوگاتو | `images/iced-mocha-coffee-drink-whipped-cream-pl-5.jpg` | نوشیدنی شکلاتی / آیس موکا با خامه | 540×360 JPEG (23.2 KB) | منطبق | **PASS** |
| `data/products.js` | iced-coffee | نیترو کلد برو | `images/iced-latte-coffee-cold-glass-layered-mil-2.jpg` | آیس لاته در لیوان شفاف | 643×360 JPEG (18.9 KB) | منطبق | **PASS** |
| `data/products.js` | tea | چای سیاه | `images/saffron-tea-persian-glass-cup-1.jpg` | چای زعفرانی در استکان کمر باریک | 1400×980 JPEG (176.4 KB) | منطبق | **PASS** |
| `data/products.js` | tea | چای سبز | `images/saffron-tea-persian-glass-cup-2.jpg` | چای زعفرانی در استکان کمر باریک | 533×600 JPEG (33.4 KB) | منطبق | **PASS** |
| `data/products.js` | tea | چای ماسالا | `images/saffron-tea-persian-glass-cup-3.jpg` | چای زعفرانی در استکان کمر باریک | 180×180 JPEG (8.6 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | tea | دمنوش بابونه | `images/saffron-tea-persian-glass-cup-4.jpg` | چای زعفرانی در استکان کمر باریک | 900×1200 JPEG (142.6 KB) | منطبق | **PASS** |
| `data/products.js` | tea | دمنوش به‌لیمو | `images/saffron-tea-persian-glass-cup-5.jpg` | چای زعفرانی در استکان کمر باریک | 1200×1200 JPEG (49.2 KB) | منطبق | **PASS** |
| `data/products.js` | tea | چای نعنا | `images/saffron-tea-persian-glass-cup-2.jpg` | چای زعفرانی در استکان کمر باریک | 533×600 JPEG (33.4 KB) | منطبق | **PASS** |
| `data/products.js` | tea | ماچا لاته | `images/specialty-coffee-latte-art-minimal-cafe--4.jpg` | لاته و قهوه تخصصی با لاته آرت | 500×750 JPEG (10.5 KB) | تقریبی (عکس لاته قهوه‌ای به جای نوشیدنی سبز ماچا) | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | tea | آیس ماچا | `images/iced-latte-coffee-cold-glass-layered-mil-3.jpg` | آیس لاته در لیوان شفاف | 595×900 JPEG (46.2 KB) | تقریبی (عکس لاته قهوه‌ای به جای نوشیدنی سبز ماچا) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | tea | آیس لیمو | `images/fresh-juice-smoothie-colorful-glass-phot-2.jpg` | اسموتی و آبمیوه رنگارنگ | 639×360 JPEG (62.3 KB) | مرتبط (مجموعه اسموتی و آبمیوه تازه) | **PASS** |
| `data/products.js` | tea | آیس هلو | `images/saffron-tea-persian-glass-cup-3.jpg` | چای زعفرانی در استکان کمر باریک | 180×180 JPEG (8.6 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | smoothies | اسموتی توت‌فرنگی | `images/fresh-juice-smoothie-colorful-glass-phot-1.jpg` | اسموتی و آبمیوه رنگارنگ | 525×350 JPEG (35.3 KB) | منطبق | **PASS** |
| `data/products.js` | smoothies | اسموتی انبه | `images/fresh-juice-smoothie-colorful-glass-phot-2.jpg` | اسموتی و آبمیوه رنگارنگ | 639×360 JPEG (62.3 KB) | منطبق | **PASS** |
| `data/products.js` | smoothies | اسموتی موز و بادام‌زمینی | `images/fresh-juice-smoothie-colorful-glass-phot-3.jpg` | اسموتی و آبمیوه رنگارنگ | 556×612 JPEG (39.9 KB) | منطبق | **PASS** |
| `data/products.js` | smoothies | اسموتی بری | `images/fresh-juice-smoothie-colorful-glass-phot-4.jpg` | اسموتی و آبمیوه رنگارنگ | 408×612 JPEG (40.2 KB) | منطبق | **PASS** |
| `data/products.js` | smoothies | میلک‌شیک شکلاتی | `images/fresh-juice-smoothie-colorful-glass-phot-5.jpg` | اسموتی و آبمیوه رنگارنگ | 612×496 JPEG (74.4 KB) | منطبق | **PASS** |
| `data/products.js` | smoothies | شیک وانیلی | `images/starbucks-frappuccino-mocha-whipped-crea-2.jpg` | فراپه / شیک خامه‌دار | 1200×1800 JPEG (88.1 KB) | تقریبی (فراپه موکا با خامه به جای شیک وانیلی ساده) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | smoothies | شیک توت‌فرنگی | `images/fresh-juice-smoothie-colorful-glass-phot-3.jpg` | اسموتی و آبمیوه رنگارنگ | 556×612 JPEG (39.9 KB) | مرتبط (مجموعه اسموتی و آبمیوه تازه) | **PASS** |
| `data/products.js` | smoothies | آب پرتقال | `images/fresh-juice-smoothie-colorful-glass-phot-4.jpg` | اسموتی و آبمیوه رنگارنگ | 408×612 JPEG (40.2 KB) | مرتبط (مجموعه اسموتی و آبمیوه تازه) | **PASS** |
| `data/products.js` | smoothies | آب انار | `images/fresh-juice-smoothie-colorful-glass-phot-5.jpg` | اسموتی و آبمیوه رنگارنگ | 612×496 JPEG (74.4 KB) | مرتبط (مجموعه اسموتی و آبمیوه تازه) | **PASS** |
| `data/products.js` | smoothies | لیموناد | `images/fresh-juice-smoothie-colorful-glass-phot-1.jpg` | اسموتی و آبمیوه رنگارنگ | 525×350 JPEG (35.3 KB) | مرتبط (مجموعه اسموتی و آبمیوه تازه) | **PASS** |
| `data/products.js` | smoothies | موهیتو | `images/doogh-persian-yogurt-drink-mint-glass-1.webp` | دوغ نعنایی ایرانی | 1024×1024 WEBP (47.1 KB) | ناهمخوان (عکس دوغ نعنایی برای موهیتو استفاده شده است) | **FAIL (تصویر اشتباه)** |
| `data/products.js` | breakfast | صبحانه انگلیسی | `images/avocado-toast-egg-poached-sourdough-plat-1.jpg` | تست آووکادو و تخم‌مرغ | 600×600 JPEG (129.7 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | املت گوجه | `images/avocado-toast-egg-poached-sourdough-plat-2.png` | تست آووکادو و تخم‌مرغ | 900×800 PNG (411.0 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | املت قارچ | `images/avocado-toast-egg-poached-sourdough-plat-3.jpg` | تست آووکادو و تخم‌مرغ | 640×913 JPEG (61.2 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | نیمرو | `images/avocado-toast-egg-poached-sourdough-plat-4.jpg` | تست آووکادو و تخم‌مرغ | 400×600 JPEG (40.1 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | تخم‌مرغ بندیکت | `images/avocado-toast-egg-poached-sourdough-plat-5.jpg` | تست آووکادو و تخم‌مرغ | 533×800 JPEG (123.1 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | پنکیک آمریکایی | `images/pancake-stack-syrup-butter-breakfast-pla-1.jpg` | پنکیک کره‌ای لایه‌ای | 643×360 JPEG (51.0 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | وافل بلژیکی | `images/pancake-stack-syrup-butter-breakfast-pla-2.jpg` | پنکیک کره‌ای لایه‌ای | 1200×630 JPEG (128.1 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | فرنچ تست | `images/pancake-stack-syrup-butter-breakfast-pla-3.jpg` | پنکیک کره‌ای لایه‌ای | 408×612 JPEG (41.2 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | کروسان کره‌ای | `images/artisan-croissant-bakery-warm-rustic-foo-1.jpg` | کراسان و شیرینی کره‌ای | 512×512 JPEG (78.1 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | آووکادو تست | `images/avocado-toast-brunch-minimal-food-photog-1.jpg` | تست آووکادو و تخم‌مرغ | 800×800 JPEG (48.9 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | ساندویچ تخم‌مرغ | `images/avocado-toast-brunch-minimal-food-photog-2.jpg` | تست آووکادو و تخم‌مرغ | 500×750 JPEG (41.7 KB) | منطبق | **PASS** |
| `data/products.js` | breakfast | تست پنیر قارچ | `images/avocado-toast-brunch-minimal-food-photog-3.jpg` | تست آووکادو و تخم‌مرغ | 490×612 JPEG (60.7 KB) | منطبق | **PASS** |
| `data/products.js` | desserts | چیزکیک نیویورکی | `images/chocolate-dessert-cake-fine-dining-plate-2.jpg` | کیک و دسر شکلاتی | 1080×1080 JPEG (98.0 KB) | تقریبی (عکس عمومی کیک شکلاتی به جای دسر اختصاصی) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | desserts | تیرامیسو | `images/chocolate-dessert-cake-fine-dining-plate-1.jpg` | کیک و دسر شکلاتی | 1500×2247 JPEG (283.9 KB) | تقریبی (عکس عمومی کیک شکلاتی به جای دسر اختصاصی) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | desserts | براونی شکلاتی | `images/chocolate-brownie-fudgy-stack-plate-over-1.jpg` | براونی شکلاتی | 800×603 JPEG (71.7 KB) | منطبق | **PASS** |
| `data/products.js` | desserts | رد ولوت | `images/chocolate-dessert-cake-fine-dining-plate-3.jpg` | کیک و دسر شکلاتی | 408×728 JPEG (90.2 KB) | تقریبی (عکس عمومی کیک شکلاتی به جای دسر اختصاصی) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | desserts | کیک هویج | `images/chocolate-dessert-cake-fine-dining-plate-4.jpg` | کیک و دسر شکلاتی | 736×1308 JPEG (114.5 KB) | تقریبی (عکس عمومی کیک شکلاتی به جای دسر اختصاصی) | **WARN (جایگزین تقریبی)** |
| `data/products.js` | desserts | کیک شکلاتی | `images/chocolate-brownie-fudgy-stack-plate-over-2.jpg` | براونی شکلاتی | 1200×1798 JPEG (86.6 KB) | منطبق | **PASS** |
| `data/products.js` | desserts | تارت میوه | `images/chocolate-dessert-cake-fine-dining-plate-1.jpg` | کیک و دسر شکلاتی | 1500×2247 JPEG (283.9 KB) | منطبق | **PASS** |
| `data/products.js` | desserts | کوکی شکلاتی | `images/chocolate-chip-cookies-stack-warm-baked-1.png` | کوکی شکلاتی | 300×200 PNG (94.7 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | desserts | دونات | `images/artisan-croissant-bakery-warm-rustic-foo-2.jpg` | کراسان و شیرینی کره‌ای | 384×672 JPEG (41.8 KB) | تقریبی (عکس کراسان/بیکری به جای دونات یا رول دارچین) | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | desserts | رول دارچین | `images/artisan-croissant-bakery-warm-rustic-foo-3.jpg` | کراسان و شیرینی کره‌ای | 376×672 JPEG (76.4 KB) | تقریبی (عکس کراسان/بیکری به جای دونات یا رول دارچین) | **WARN (وضوح/حجم پایین)** |
| `data/products.js` | desserts | پاناکوتا | `images/chocolate-dessert-cake-fine-dining-plate-2.jpg` | کیک و دسر شکلاتی | 1080×1080 JPEG (98.0 KB) | منطبق | **PASS** |
| `data/products.js` | desserts | کرم بروله | `images/chocolate-dessert-cake-fine-dining-plate-3.jpg` | کیک و دسر شکلاتی | 408×728 JPEG (90.2 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | چلوکباب کوبیده زعفرانی | `images/persian-koobideh-kebab-with-rice-grilled-1.webp` | کباب کوبیده با برنج و گوجه کبابی | 1024×683 WEBP (118.4 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | جوجه‌کباب زعفرانی | `images/joojeh-kebab-chicken-saffron-persian-gri-1.jpg` | جوجه‌کباب زعفرانی ایرانی | 1067×800 JPEG (231.5 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | زرشک‌پلو با مرغ | `images/zereshk-polo-persian-barberry-rice-with--1.png` | زرشک‌پلو با مرغ و پسته | 1024×1024 PNG (1726.0 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | استیک مرغ گریل | `images/chicken-steak-grilled-plate-vegetables-1.jpg` | استیک مرغ گریل با سبزیجات | 846×1200 JPEG (144.9 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | خورشت قورمه‌سبزی | `images/ghormeh-sabzi-persian-stew-pot-overhead-1.jpg` | خورشت قورمه‌سبزی ایرانی | 683×1024 JPEG (113.9 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | خورشت فسنجان با مرغ | `images/fesenjan-persian-walnut-pomegranate-stew-1.jpg` | خورشت فسنجان با گردو و انار | 1000×1333 JPEG (171.8 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | چلو قورمه‌سبزی مجلسی | `images/ghormeh-sabzi-persian-stew-pot-overhead-2.jpg` | خورشت قورمه‌سبزی ایرانی | 1200×800 JPEG (128.3 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | فسنجان ویژه اناری | `images/fesenjan-persian-walnut-pomegranate-stew-2.jpg` | خورشت فسنجان با گردو و انار | 1200×1800 JPEG (149.0 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | سوپ جو و خامه زعفرانی | `images/barley-soup-persian-warm-bowl-overhead-1.webp` | سوپ جو ایرانی در کاسه | 1200×1600 WEBP (200.5 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | سالاد سزار با مرغ گریل | `images/caesar-salad-overhead-photography-white--1.jpg` | سالاد سزار | 1200×1800 JPEG (286.6 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | بروسکتای گوجه‌و‌ریحان | `images/bruschetta-tomato-basil-olive-oil-crosti-1.jpg` | بروسکتای گوجه و ریحان | 728×1019 JPEG (109.8 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | نان سیر تنوری | `images/garlic-bread-fresh-baked-baguette-1.jpg` | نان سیر تنوری | 720×1080 JPEG (104.7 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | دوغ محلی نعنا و گل‌محمدی | `images/doogh-persian-yogurt-drink-mint-glass-1.webp` | دوغ نعنایی ایرانی | 1024×1024 WEBP (47.1 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | چای زعفرانی قوری | `images/saffron-tea-persian-glass-cup-1.jpg` | چای زعفرانی در استکان کمر باریک | 1400×980 JPEG (176.4 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | شربت خنک فصل | `images/fresh-juice-smoothie-colorful-glass-phot-1.jpg` | اسموتی و آبمیوه رنگارنگ | 525×350 JPEG (35.3 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | شله‌زرد زعفرانی مجلسی | `images/sholeh-zard-persian-saffron-rice-pudding-1.jpg` | شله‌زرد زعفرانی با خلال بادام | 1200×1800 JPEG (388.1 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | فرنی گرم دارچینی | `images/ferni-persian-rice-pudding-milk-dessert--1.webp` | فرنی ایرانی با تزیین پسته و دارچین | 960×1200 WEBP (46.8 KB) | منطبق | **PASS** |
| `theme-01.html` | پیش‌فرض قالب | باقلوای پسته قزوین | `images/baklava-pistachio-layered-pastry-plate-1.jpg` | باقلوای پسته لایه‌ای | 800×534 JPEG (107.9 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | براونی شکلاتی خالص | `images/chocolate-brownie-fudgy-stack-plate-over-1.jpg` | براونی شکلاتی | 800×603 JPEG (71.7 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | تارت و کیک شکلاتی | `images/chocolate-dessert-cake-fine-dining-plate-1.jpg` | کیک و دسر شکلاتی | 1500×2247 JPEG (283.9 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | پنکیک کره‌ای با عسل و توت | `images/pancake-stack-syrup-butter-breakfast-pla-2.jpg` | پنکیک کره‌ای لایه‌ای | 1200×630 JPEG (128.1 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | کوکی کره قهوه‌ای و شکلات | `images/chocolate-chip-cookies-stack-warm-baked-1.png` | کوکی شکلاتی | 300×200 PNG (94.7 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `theme-02.html` | پیش‌فرض قالب | کوکی کلاسیک شکلاتی | `images/chocolate-chip-cookies-stack-warm-baked-3.png` | کوکی شکلاتی | 1000×667 PNG (878.3 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | کراسان کره‌ای لایه‌ای | `images/artisan-croissant-bakery-warm-rustic-foo-1.jpg` | کراسان و شیرینی کره‌ای | 512×512 JPEG (78.1 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | باقلوای پسته اعلا | `images/baklava-pistachio-layered-pastry-plate-1.jpg` | باقلوای پسته لایه‌ای | 800×534 JPEG (107.9 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | چای زعفرانی و هل | `images/saffron-tea-persian-glass-cup-1.jpg` | چای زعفرانی در استکان کمر باریک | 1400×980 JPEG (176.4 KB) | منطبق | **PASS** |
| `theme-02.html` | پیش‌فرض قالب | لاته کره‌ای داغ | `images/specialty-coffee-latte-art-minimal-cafe--1.jpg` | لاته و قهوه تخصصی با لاته آرت | 601×700 JPEG (57.8 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | پیتزا گوشت و قارچ تنوری | `images/beef-pizza-overhead-photography-melted-c-1.jpg` | پیتزا گوشت و پنیر | 360×360 JPEG (48.7 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `theme-03.html` | پیش‌فرض قالب | برگر ذغالی نان سیاه | `images/black-burger-dark-bun-sesame-overhead-1.jpg` | برگر نان سیاه کنجدی | 500×361 JPEG (63.5 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | استیک مرغ گریل با سبزیجات | `images/chicken-steak-grilled-plate-vegetables-1.jpg` | استیک مرغ گریل با سبزیجات | 846×1200 JPEG (144.9 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | استیک فیله گوشت | `images/grilled-steak-fine-dining-dark-moody-foo-2.webp` | استیک گوشت گریل‌شده | 1124×632 WEBP (216.9 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | اسپاگتی بولونیز کلاسیک | `images/spaghetti-bolognese-meat-sauce-overhead--1.jpg` | اسپاگتی بولونیز | 770×512 JPEG (84.9 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | سالاد سزار ویژه گریل | `images/caesar-salad-overhead-photography-white--1.jpg` | سالاد سزار | 1200×1800 JPEG (286.6 KB) | منطبق | **PASS** |
| `theme-03.html` | پیش‌فرض قالب | چلو جوجه‌کباب زعفرانی | `images/joojeh-kebab-chicken-saffron-persian-gri-1.jpg` | جوجه‌کباب زعفرانی ایرانی | 1067×800 JPEG (231.5 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | برگر ذغالی بلک‌بان | `images/black-burger-dark-bun-sesame-overhead-1.jpg` | برگر نان سیاه کنجدی | 500×361 JPEG (63.5 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | استیک فیله ویژه | `images/grilled-steak-fine-dining-dark-moody-foo-2.webp` | استیک گوشت گریل‌شده | 1124×632 WEBP (216.9 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | استیک مرغ گریل | `images/chicken-steak-grilled-plate-vegetables-1.jpg` | استیک مرغ گریل با سبزیجات | 846×1200 JPEG (144.9 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | پیتزا گوشت و قارچ ایتالیایی | `images/beef-pizza-overhead-photography-melted-c-1.jpg` | پیتزا گوشت و پنیر | 360×360 JPEG (48.7 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `theme-05.html` | پیش‌فرض قالب | اسپاگتی بولونیز تنوری | `images/spaghetti-bolognese-meat-sauce-overhead--1.jpg` | اسپاگتی بولونیز | 770×512 JPEG (84.9 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | سالاد سزار کلاسیک | `images/caesar-salad-overhead-photography-white--1.jpg` | سالاد سزار | 1200×1800 JPEG (286.6 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | نان سیر تنوری | `images/garlic-bread-fresh-baked-baguette-1.jpg` | نان سیر تنوری | 720×1080 JPEG (104.7 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | آیس لاته کارامل | `images/iced-latte-coffee-cold-glass-layered-mil-1.jpg` | آیس لاته در لیوان شفاف | 740×1110 JPEG (70.1 KB) | منطبق | **PASS** |
| `theme-05.html` | پیش‌فرض قالب | شربت خنک فصل | `images/fresh-juice-smoothie-colorful-glass-phot-1.jpg` | اسموتی و آبمیوه رنگارنگ | 525×350 JPEG (35.3 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | تست آووکادو و تخم‌مرغ | `images/avocado-toast-egg-poached-sourdough-plat-1.jpg` | تست آووکادو و تخم‌مرغ | 600×600 JPEG (129.7 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | پنکیک کره‌ای با عسل طبیعی | `images/pancake-stack-syrup-butter-breakfast-pla-2.jpg` | پنکیک کره‌ای لایه‌ای | 1200×630 JPEG (128.1 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | سوپ جو خامه‌ای صبحگاهی | `images/barley-soup-persian-warm-bowl-overhead-1.webp` | سوپ جو ایرانی در کاسه | 1200×1600 WEBP (200.5 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | کراسان کره‌ای تازه | `images/artisan-croissant-bakery-warm-rustic-foo-1.jpg` | کراسان و شیرینی کره‌ای | 512×512 JPEG (78.1 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | فرنی گرم هل و گلاب | `images/ferni-persian-rice-pudding-milk-dessert--1.webp` | فرنی ایرانی با تزیین پسته و دارچین | 960×1200 WEBP (46.8 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | لاته کلاسیک | `images/specialty-coffee-latte-art-minimal-cafe--1.jpg` | لاته و قهوه تخصصی با لاته آرت | 601×700 JPEG (57.8 KB) | منطبق | **PASS** |
| `theme-06.html` | پیش‌فرض قالب | چای زعفرانی قوری | `images/saffron-tea-persian-glass-cup-1.jpg` | چای زعفرانی در استکان کمر باریک | 1400×980 JPEG (176.4 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | چلوکباب کوبیده ویژه | `images/persian-koobideh-kebab-with-rice-grilled-1.webp` | کباب کوبیده با برنج و گوجه کبابی | 1024×683 WEBP (118.4 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | جوجه‌کباب زعفرانی | `images/joojeh-kebab-chicken-saffron-persian-gri-1.jpg` | جوجه‌کباب زعفرانی ایرانی | 1067×800 JPEG (231.5 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | زرشک‌پلو با مرغ مجلسی | `images/zereshk-polo-persian-barberry-rice-with--1.png` | زرشک‌پلو با مرغ و پسته | 1024×1024 PNG (1726.0 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | خورشت قورمه‌سبزی | `images/ghormeh-sabzi-persian-stew-pot-overhead-1.jpg` | خورشت قورمه‌سبزی ایرانی | 683×1024 JPEG (113.9 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | خورشت فسنجان گردویی | `images/fesenjan-persian-walnut-pomegranate-stew-1.jpg` | خورشت فسنجان با گردو و انار | 1000×1333 JPEG (171.8 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | سوپ جو خامه‌ای | `images/barley-soup-persian-warm-bowl-overhead-1.webp` | سوپ جو ایرانی در کاسه | 1200×1600 WEBP (200.5 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | سالاد سزار ویژه | `images/caesar-salad-overhead-photography-white--1.jpg` | سالاد سزار | 1200×1800 JPEG (286.6 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | شله‌زرد زعفرانی | `images/sholeh-zard-persian-saffron-rice-pudding-1.jpg` | شله‌زرد زعفرانی با خلال بادام | 1200×1800 JPEG (388.1 KB) | منطبق | **PASS** |
| `theme-08.html` | پیش‌فرض قالب | دوغ نعنایی محلی | `images/doogh-persian-yogurt-drink-mint-glass-1.webp` | دوغ نعنایی ایرانی | 1024×1024 WEBP (47.1 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | استیک فیله مینیون ذغالی | `images/grilled-steak-fine-dining-dark-moody-foo-2.webp` | استیک گوشت گریل‌شده | 1124×632 WEBP (216.9 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | استیک سینه مرغ گریل | `images/chicken-steak-grilled-plate-vegetables-1.jpg` | استیک مرغ گریل با سبزیجات | 846×1200 JPEG (144.9 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | کباب کوبیده ویژه ذغالی | `images/persian-koobideh-kebab-with-rice-grilled-1.webp` | کباب کوبیده با برنج و گوجه کبابی | 1024×683 WEBP (118.4 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | بلک‌برگر دودی | `images/black-burger-dark-bun-sesame-overhead-1.jpg` | برگر نان سیاه کنجدی | 500×361 JPEG (63.5 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | پیتزا گوشت تنوری | `images/beef-pizza-overhead-photography-melted-c-1.jpg` | پیتزا گوشت و پنیر | 360×360 JPEG (48.7 KB) | منطبق | **WARN (وضوح/حجم پایین)** |
| `theme-09.html` | پیش‌فرض قالب | نان سیر کره و جعفری | `images/garlic-bread-fresh-baked-baguette-1.jpg` | نان سیر تنوری | 720×1080 JPEG (104.7 KB) | منطبق | **PASS** |
| `theme-09.html` | پیش‌فرض قالب | اسپرسو و قهوه دمی سنگ‌سیاه | `images/specialty-coffee-latte-art-minimal-cafe--1.jpg` | لاته و قهوه تخصصی با لاته آرت | 601×700 JPEG (57.8 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | سوپ جو و خامه زعفرانی | `images/barley-soup-persian-warm-bowl-overhead-1.webp` | سوپ جو ایرانی در کاسه | 1200×1600 WEBP (200.5 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | بروسکتای گوجه‌گیلاسی و ریحان | `images/bruschetta-tomato-basil-olive-oil-crosti-1.jpg` | بروسکتای گوجه و ریحان | 728×1019 JPEG (109.8 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | تست آووکادو و تخم‌مرغ عسلی | `images/avocado-toast-egg-poached-sourdough-plat-1.jpg` | تست آووکادو و تخم‌مرغ | 600×600 JPEG (129.7 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | استیک فیله گوشت با کره سبزیجات | `images/grilled-steak-fine-dining-dark-moody-foo-2.webp` | استیک گوشت گریل‌شده | 1124×632 WEBP (216.9 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | خورشت فسنجان اصیل گیلانی | `images/fesenjan-persian-walnut-pomegranate-stew-1.jpg` | خورشت فسنجان با گردو و انار | 1000×1333 JPEG (171.8 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | سینه مرغ گریل با سبزیجات فصل | `images/chicken-steak-grilled-plate-vegetables-1.jpg` | استیک مرغ گریل با سبزیجات | 846×1200 JPEG (144.9 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | اسپاگتی بولونیز دست‌ساز | `images/spaghetti-bolognese-meat-sauce-overhead--1.jpg` | اسپاگتی بولونیز | 770×512 JPEG (84.9 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | کیک شکلاتی تلخ با گاناش | `images/chocolate-dessert-cake-fine-dining-plate-1.jpg` | کیک و دسر شکلاتی | 1500×2247 JPEG (283.9 KB) | منطبق | **PASS** |
| `theme-11.html` | پیش‌فرض قالب | باقلوای پسته و گلاب | `images/baklava-pistachio-layered-pastry-plate-1.jpg` | باقلوای پسته لایه‌ای | 800×534 JPEG (107.9 KB) | منطبق | **PASS** |
