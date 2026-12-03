# گزارش ممیزی داده واقعی SaaS و ایزوله‌سازی Tenant (SaaS Data & ThemeRenderer Audit)

**روش بررسی:**
1. بررسی استاتیک کد `saas-platform/app/Services/ThemeRenderer.php` (به دلیل نبود باینری `php` در محیط، اجرای زنده PHP **NOT EXECUTED / BLOCKED** است).
2. اجرای شبیه‌سازی جاوااسکریپت (`Node.js vm`) با تزریق مستقیم `window.__MENU_DATA__` برای بررسی سناریوهای: داده واقعی Tenant A، داده بدون توضیح، داده بدون تصویر (`image: null`)، داده خالی (`categories: []`)، حمله XSS در نام محصول و جداسازی کامل بین Tenant A و Tenant B.

---

## ۱. وضعیت اجرای سمت سرور (`ThemeRenderer.php`)

- **اجرای زنده PHP:** **NOT EXECUTED (محیط فاقد `php` است)**
- **یافته‌های بررسی کد `ThemeRenderer.php`:**
  - `window.__MENU_DATA__` اکنون پیش از `</head>` تزریق می‌شود تا قبل از اجرای `products.js` و اسکریپت قالب در دسترس باشد.
  - رمزگذاری JSON با `JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` ایمن‌سازی شده است.
  - مسیر قالب‌ها (`saas-platform/resources/themes/theme-{01..13}/index.html`) و دارایی‌ها (`saas-platform/public/themes-assets/`) همگام‌سازی شده‌اند.
  - **ایراد باقی‌مانده در رندر تصویر محصول بدون عکس در `ThemeRenderer`:** اگر در دیتابیس `image_path` یک محصول `null` یا خالی باشد، خروجی `ThemeRenderer` مقدار `null` می‌فرستد و قالب‌های `04` تا `13` کادر تصویر را خالی رها می‌کنند (فاقد Placeholder گرافیکی).

---

## ۲. جدول نتایج تست تزریق داده در لایه قالب (`Node vm` — ۳۹/۳۹ اجرای بدون Crash)

| قالب | نام رستوران و دسته‌ها | قیمت و توضیحات | محصول بدون توضیح | داده خالی (`categories: []`) | محصول بدون تصویر (`image: null`) | جلوگیری از XSS | عدم نشت بین ۲ Tenant | نمایش وضعیت ناموجود روی کارت |
|---|---|---|---|---|---|---|---|---|
| `theme-01` | PASS | PASS | PASS | PASS | **PASS** (Placeholder دارد) | PASS | PASS | **PASS** |
| `theme-02` | PASS | PASS | PASS | PASS | **PASS** (متن «بدون تصویر» دارد) | PASS | PASS | **PASS** |
| `theme-03` | PASS | PASS | PASS | PASS | **PASS** (متن «بدون تصویر» دارد) | PASS | PASS | **WARN** (روی کارت نمایش نمی‌دهد) |
| `theme-04` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-05` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-06` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-07` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-08` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-09` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-10` | PASS | PASS | PASS | PASS | **FAIL** (باکس تصویر مخفی می‌شود و تراز ردیف به‌هم می‌ریزد) | PASS | PASS | **WARN** |
| `theme-11` | PASS | PASS | PASS | PASS | **FAIL** (دایره تصویر حذف می‌شود و ردیف با هم فرق می‌کند) | PASS | PASS | **WARN** |
| `theme-12` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |
| `theme-13` | PASS | PASS | PASS | PASS | **FAIL** (باکس خالی بدون Placeholder) | PASS | PASS | **WARN** |

### نکته مهم درباره مودال `theme-10` و `theme-01`–`13`
- در `theme-10` هنگام کلیک روی محصول، فیلد `ingredients` در مودال رندر نمی‌شود (فقط نام، قیمت و توضیح).
- در تمامی قالب‌های `theme-03` تا `theme-13` وضعیت `is_available === false` (`ناموجود`) روی کارت نشان داده نمی‌شود (تنها در `theme-01` و `theme-02` وجود دارد).
- برای محصولات بدون تصویر (`image: null`) در `theme-04` تا `theme-13` باید یک SVG Placeholder هماهنگ با رنگ هر قالب اضافه شود تا فرم بصری کارت‌ها در دیتای واقعی خراب نشود.
