# ممیزی کیفیت و منابع تصاویر ۳ قالب توسعه‌یافته (`theme-05`, `theme-07`, `theme-12`)

**تاریخ ممیزی:** ۱۲ آذر ۱۴۰۵ (2026-12-03)  
**وضعیت:** تأیید‌شده — ۱۰۰٪ تصویر واقعی `.webp` بدون واترمارک، بدون آیکون/ایموجی جایگزین عکس غذا

---

## ۱. استانداردهای پذیرش تصویر
1. **عدم وجود واترمارک یا لوگو:** تصاویر حاوی واترمارک سایت‌های استوک (مانند Dreamstime, iStock, Shutterstock, Getty) یا بنر وبلاگ‌ها (`ninjamachinerecipes.com`, `NatashasKitchen.com`, `mushroomsalus.com` با متن روی تصویر) در بازبینی بصری با `read_file` شناسایی و کنار گذاشته شدند.
2. **فرمت و بهینه‌سازی:** تمام ۳۰ تصویر جدید اضافه‌شده در این فاز با `ImageMagick convert` به فرمت `WebP` با حذف متادیتا (`-strip`)، چرخش خودکار (`-auto-orient`)، کیفیت `84` و حداکثر عرض `1280px` (برای Heroها) و `900px` (برای کارت غذاها) تبدیل شدند.
3. **چک یکتایی (Zero Duplicate Hashes):** در پایان تبدیل، هش MD5 تمام تصاویر جدید یکتا بود.

---

## ۲. فهرست ۳۰ تصویر جدید اضافه‌شده به `theme-preview/images/`

| ردیف | نام فایل `.webp` | قالب هدف | ابعاد حداکثری | حجم (بایت) | وضعیت بازبینی بصری |
|---:|---|---|---|---:|---|
| 1 | `hero-night-grill-flames.webp` | `theme-05` Hero | ≤1280×960 | ۲۵٬۱۳۲ | تأیید شده (استیک روی آتش ذغال) |
| 2 | `tomahawk-steak-smoke.webp` | `theme-05` | ≤900×900 | ۴۹٬۴۲۴ | تأیید شده (تاماهاوک با دود) |
| 3 | `bbq-beef-ribs-board.webp` | `theme-05` | ≤900×900 | ۴۵٬۰۴۴ | تأیید شده (دنده BBQ روی تخته) |
| 4 | `double-smash-burger-dark.webp` | `theme-05` | ≤900×900 | ۱۶٬۴۵۴ | تأیید شده (دبل اسمَش تیره) |
| 5 | `crispy-onion-smash-burger.webp` | `theme-05` | ≤900×900 | ۱۸٬۶۵۰ | تأیید شده (برگر پیاز سوخاری) |
| 6 | `burger-onion-rings-feast.webp` | `theme-05` | ≤900×900 | ۷۷٬۵۶۶ | تأیید شده (برگر و حلقه‌های پیاز) |
| 7 | `grilled-salmon-asparagus.webp` | `theme-05/12` | ≤900×900 | ۶۱٬۳۸۰ | تأیید شده (سالمون و مارچوبه) |
| 8 | `garlic-butter-shrimp-dark.webp` | `theme-05/12` | ≤900×900 | ۴۴٬۰۳۲ | تأیید شده (میگو گریل بشقاب تیره) |
| 9 | `fettuccine-alfredo-dark.webp` | `theme-05` | ≤900×900 | ۴۶٬۳۷۰ | تأیید شده (فتوچینی آلفردو) |
| 10 | `crispy-mozzarella-sticks.webp` | `theme-05` | ≤900×900 | ۵۴٬۲۴۸ | تأیید شده (موزارلا استیک) |
| 11 | `rosemary-potato-wedges.webp` | `theme-05/07` | ≤900×900 | ۷۵٬۵۰۶ | تأیید شده (ودج سیب‌زمینی رزماری) |
| 12 | `chocolate-lava-cake-dark.webp` | `theme-05` | ≤900×900 | ۵۴٬۴۰۲ | تأیید شده (لاوا کیک شکلاتی) |
| 13 | `hero-rangin-world-table.webp` | `theme-07` Hero | ≤1280×960 | ۴۱٬۴۷۶ | تأیید شده (میز مهمانی بین‌المللی) |
| 14 | `neapolitan-margherita-pizza.webp` | `theme-07` | ≤900×900 | ۸۱٬۲۷۴ | تأیید شده (مارگریتا ناپلی) |
| 15 | `italian-beef-lasagna.webp` | `theme-07` | ≤900×900 | ۲۰٬۹۵۰ | تأیید شده (لازانیا ایتالیایی) |
| 16 | `penne-arrabbiata-basil.webp` | `theme-07` | ≤900×900 | ۷۷٬۷۶۸ | تأیید شده (پنه آرابیاتا) |
| 17 | `greek-feta-olive-salad.webp` | `theme-07/12` | ≤900×900 | ۵۷٬۱۵۰ | تأیید شده (سالاد یونانی) |
| 18 | `hummus-pita-mezze.webp` | `theme-07/12` | ≤900×900 | ۶۳٬۳۳۴ | تأیید شده (حمص و پیتا) |
| 19 | `falafel-tahini-pita.webp` | `theme-07` | ≤900×900 | ۱۱۳٬۳۷۲ | تأیید شده (فلافل و پیتا) |
| 20 | `pad-thai-shrimp-lime.webp` | `theme-07/12` | ≤900×900 | ۴۲٬۶۲۲ | تأیید شده (نودل پد تای) |
| 21 | `salmon-sushi-platter.webp` | `theme-07` | ≤900×900 | ۴۱٬۹۲۸ | تأیید شده (سوشی سالمون) |
| 22 | `teriyaki-chicken-bowl.webp` | `theme-07/12` | ≤900×900 | ۲۳٬۷۳۰ | تأیید شده (کاسه مرغ تریاکی) |
| 23 | `french-macarons-plate.webp` | `theme-07` | ≤900×900 | ۲۴٬۸۸۰ | تأیید شده (ماکارون فرانسوی) |
| 24 | `hero-modern-blue-bowls.webp` | `theme-12` Hero | ≤1280×960 | ۱۱۹٬۳۷۸ | تأیید شده (کاسه‌های فیتنس روشن) |
| 25 | `chicken-quinoa-protein-bowl.webp` | `theme-12` | ≤900×900 | ۹۱٬۵۱۲ | تأیید شده (کاسه کینوا و مرغ) |
| 26 | `salmon-poke-avocado-bowl.webp` | `theme-12/07` | ≤900×900 | ۲۲٬۴۰۸ | تأیید شده (کاسه پوکه سالمون) |
| 27 | `grilled-chicken-fitness-wrap.webp` | `theme-12` | ≤900×900 | ۳۰٬۴۴۰ | تأیید شده (رپ مرغ سالم) |
| 28 | `chia-berry-yogurt-bowl.webp` | `theme-12` | ≤900×900 | ۱۸۳٬۴۹۸ | تأیید شده (ماست یونانی و چیا) |
| 29 | `date-almond-energy-balls.webp` | `theme-12` | ≤900×900 | ۳۶٬۲۱۰ | تأیید شده (توپک انرژی خرما و بادام) |
| 30 | `green-spinach-protein-smoothie.webp` | `theme-12` | ≤900×900 | ۱۷٬۲۷۴ | تأیید شده (اسموتی سبز اسفناج) |

*(این ۳۰ تصویر به ۱۱۳ تصویر پاک قبلی اضافه شده و به‌صورت یکپارچه در کل ۳ منو استفاده شده‌اند؛ تصاویر قدیمی موجود مثل `grilled-steak-fine-dining-dark-moody-foo-2.webp`, `black-burger-dark-bun-sesame-overhead-1.webp`, `avocado-toast-egg-poached-sourdough-plat-1.webp`, `caesar-salad-overhead-photography-white--1.webp` و ... نیز در کنار این تصاویر استفاده شده‌اند تا تنوع تصویری بالا حفظ شود.)*
