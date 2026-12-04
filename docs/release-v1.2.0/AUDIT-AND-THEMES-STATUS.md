# گزارش ممیزی اولیه، وضعیت ۱۶ قالب و اتصال ThemeRenderer — نسخه v1.2.0

**تاریخ:** ۱۴۰۵/۰۹/۱۳ (2026-12-03)  
**شاخه:** `arena/e8817c78-saasmenu`

---

## ۱. ممیزی اولیه و علت‌های غیرفعال‌شدن یا قطع‌بودن قالب‌ها

1. **جدایی دیتابیس از دیسک پیش از v1.1/v1.2:**
   - جدول `themes` در دیتابیس تنها زمانی ۱۶ قالب را داشت که هر دو مایگریشن `007_create_themes_table.sql` و `016_register_expanded_themes.sql` اجرا شده باشند؛ در غیر این صورت قالب‌های ثبت‌نشده در `/admin/themes` نمایش داده نمی‌شدند یا در وضعیت ثبت‌نشده می‌ماندند.
2. **باگ مقدار بولی در `Theme::active()`:**
   - در `app/Models/Theme.php` متد `Theme::active()` از `static::where('is_active', true)` استفاده می‌کرد که در برخی درایورهای PDO / MySQL Strict ممکن است با ستون `TINYINT(1)` ناهماهنگ باشد؛ در v1.2.0 به `static::where('is_active', 1)` اصلاح شد.
3. **باگ از کار افتادن منوی رستوران‌های فعلی هنگام غیرفعال‌کردن قالب:**
   - پیش از v1.2.0، متد `ThemeRenderer::render(Tenant $tenant)` با شرط `if (!$theme || !$theme->is_active)` منوی عمومی رستوران‌هایی را که از قبل یک قالب را فعال کرده بودند، پس از غیرفعال‌شدن قالب توسط مدیر از کار می‌انداخت.
   - در v1.2.0 این رفتار اصلاح شد: غیرفعال‌کردن یک قالب در `/admin/themes` (`is_active = 0`) فوراً قالب را از گالری عمومی (`/themes`, `/api/themes`)، دموی عمومی (`/demo/{slug}/render`) و انتخاب‌های جدید (`POST /api/onboarding/theme`) حذف می‌کند، اما رستوران‌هایی که قبلاً آن را در `store_themes` ثبت کرده‌اند تا زمانی که فایل قالب روی دیسک وجود دارد همچنان منوی خود را بدون خطا دریافت می‌کنند.
4. **دسترسی نیازمند ورود برای گالری و دموها:**
   - در نسخه قبل، `GET /api/themes` پشت `AuthMiddleware` بود و هیچ روت عمومی برای گالری `/themes` و دموهای `/demo/{slug}` وجود نداشت. در v1.2.0 مسیر `GET /api/themes` عمومی شد و مسیرهای `/themes`، `/demo/{slug}` و `/demo/{slug}/render` برای بازدیدکنندگان ناشناس بدون نیاز به Login باز شدند.

---

## ۲. فهرست وضعیت واقعی هر ۱۶ قالب (`theme-01` تا `theme-16`)

تمام ۱۶ قالب در مسیر `saas-platform/resources/themes/{slug}/index.html` قرار دارند و دارایی‌های مشترک آن‌ها در `saas-platform/public/themes-assets/` نگهداری می‌شود:

| شناسه (Slug) | نام نمایشی در کاتالوگ | فایل ورودی | تصویر Preview | نحوه اتصال به ThemeRenderer | وضعیت دیتابیس (پس از 007+016 یا Sync) | رندر مستقل (`/demo/{slug}/render`) | انتخاب توسط رستوران |
|---|---|---|---|---|---|---|---|
| `theme-01` | رستوران سرآشپز — سرمه‌ای و طلایی | `resources/themes/theme-01/index.html` | `/themes-assets/previews/theme-01.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-02` | شیرینی‌سرای نبات — پوستر قنادی | `resources/themes/theme-02/index.html` | `/themes-assets/previews/theme-02.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-03` | رستوران مسیر سبز — ستون مارپیچ | `resources/themes/theme-03/index.html` | `/themes-assets/previews/theme-03.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-04` | کافه نعنا — دو رنگ قهوه و کرم | `resources/themes/theme-04/index.html` | `/themes-assets/previews/theme-04.jpg` | پل `products.js` از `__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-05` | گریل و کافه شبانه — استیک و لانژ | `resources/themes/theme-05/index.html` | `/themes-assets/previews/theme-05.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-06` | کافه خامه — نئومورفیک و کارت ویژه | `resources/themes/theme-06/index.html` | `/themes-assets/previews/theme-06.jpg` | مستقیم + `products.js` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-07` | رنگین‌نوار — کافه و رستوران بین‌المللی | `resources/themes/theme-07/index.html` | `/themes-assets/previews/theme-07.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-08` | رستوران زیتون سبز — تب‌های عمودی | `resources/themes/theme-08/index.html` | `/themes-assets/previews/theme-08.jpg` | مستقیم + `products.js` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-09` | رستوران ادیتوریال ونیز — دایره‌های متصل | `resources/themes/theme-09/index.html` | `/themes-assets/previews/theme-09.jpg` | مستقیم + `products.js` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-10` | کافه ماتنادانگ — پوستر پنج‌ستونه | `resources/themes/theme-10/index.html` | `/themes-assets/previews/theme-10.jpg` | پل `products.js` از `__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-11` | لاروش (Lumière) — آشپزخانه فرنگی | `resources/themes/theme-11/index.html` | `/themes-assets/previews/theme-11.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-12` | مدرن بلو — گریل‌خانه و تغذیه ورزشی | `resources/themes/theme-12/index.html` | `/themes-assets/previews/theme-12.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-13` | کافه موج کاکائو — Coffee Split | `resources/themes/theme-13/index.html` | `/themes-assets/previews/theme-13.jpg` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-14` | خانه ایرانی — معماری ارسی و گچ‌بری گرم | `resources/themes/theme-14/index.html` | `/themes-assets/images/hero-khaneh-irani.webp` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-15` | ایوان فیروزه‌ای — شبستان لاجوردی و حوض | `resources/themes/theme-15/index.html` | `/themes-assets/images/hero-eyvan-firoozeh.webp` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |
| `theme-16` | سفره‌خانه اصیل — ترمه، چوب گردو و سماور | `resources/themes/theme-16/index.html` | `/themes-assets/images/hero-sofrehkhaneh-asil.webp` | مستقیم `window.__MENU_DATA__` | فعال (`is_active=1`) | **بله (200 HTML)** | **بله** |

---

## ۳. مسیرهای جدید و تغییرکرده در v1.2.0

- **Backend / Router (`saas-platform/routes/api.php`):**
  - `GET /` — منوی مستاجر در زیردامنه/دامنه اختصاصی، یا لندینگ عمومی SaaS (`app.html`) در دامنه اصلی
  - `GET /themes` — صفحه عمومی گالری قالب‌ها (بدون نیاز به ورود)
  - `GET /demo/{slug}` — پوسته نمایش دمو (تغییر نمای موبایل/تبلت/دسکتاپ + CTA انتخاب قالب) بدون نیاز به ورود
  - `GET /demo/{slug}/render` — خروجی مستقیم و ایزوله `ThemeRenderer::renderPreview($slug, null)` (بدون ورود و بدون داده مشتریان واقعی)
  - `GET /onboarding` — ویزارد ۴ مرحله‌ای راه‌اندازی و ثبت قالب انتخابی پس از ثبت‌نام/ورود
  - `GET /panel/themes` — انتخاب قالب درون پنل مدیریت رستوران
  - `GET /api/themes` — انتقال از روت نیازمند ورود به روت عمومی (فقط قالب‌های فعال و نصب‌شده بدون افشای هیچ داده خصوصی)
- **Frontend (`saas-platform/resources/js/app/*`):**
  - `components/PublicHeader.vue` و `components/PublicFooter.vue`
  - `pages/Home.vue` (لندینگ کامل با موکاپ زنده موبایل، ویترین قالب‌ها، امکانات واقعی، ۵ گام، تعرفه‌ها از `/api/plans` و FAQ)
  - `pages/PublicThemes.vue` (گالری عمومی با جستجو، فیلتر دسته‌بندی پویا، مرتب‌سازی و انتخاب قالب)
  - `pages/DemoView.vue` (دموی زنده هر قالب با تعویض سایز نمایش و حفظ انتخاب قالب)
  - `pages/Onboarding.vue` + بروزرسانی `Register.vue`, `Login.vue`, `Dashboard.vue`, `AppShell.vue`, `router.ts`
  - `utils/themeIntent.ts` (حفظ شناسه قالب انتخابی در URL و Storage تا تکمیل ثبت‌نام/ورود و ذخیره در دیتابیس)
  - `App.vue` (بارگذاری فونت محلی `Yekan Bakh` از `/themes-assets/fonts/YekanBakhFaNum.woff` در کنار `Vazirmatn`)

---

## ۴. گزارش اتصال واقعی `ThemeRenderer`

- در دموهای عمومی (`/demo/{slug}/render`)، متد `ThemeRenderer::renderPreview($slug, null)` همان متد `renderTheme()` و فایل واقعی `resources/themes/{slug}/index.html` را با داده‌های ایزوله نمونه (نام رستوران نمونه، ۳ دسته‌بندی، ۵ محصول با قیمت، تصویر و ماکروها) اجرا می‌کند.
- در منوی عمومی مستاجران (`GET /` روی زیردامنه یا `GET /menu?store=...`)، متد `ThemeRenderer::render($tenant)` دقیقاً همین موتور را با رکورد واقعی `restaurants`, `categories`, `products` و `store_themes` مستاجر اجرا می‌کند.
- در تست خودکار، هر ۱۶ قالب یکی‌یکی برای مستاجر A انتخاب و رندر شدند و تایید شد خروجی HTML هر ۱۶ قالب منحصر‌به‌فرد است و پس از تغییر قالب، خروجی عمومی منو واقعاً تغییر می‌کند.
