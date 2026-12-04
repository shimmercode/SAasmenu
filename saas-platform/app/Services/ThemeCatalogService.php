<?php
/**
 * Theme Catalog Discovery Service
 * Discovers all real themes present on disk under resources/themes/
 * and merges them with database metadata and tenant usage counts.
 */

namespace App\Services;

use App\Models\Theme;

class ThemeCatalogService {

    private const THEME_META = [
        'theme-01' => [
            'name' => 'رستوران سرآشپز — سرمه‌ای و طلایی',
            'category' => 'رستوران ایرانی',
            'style' => 'کارت‌های بشقابی دایره‌ای و نوار دسته‌بندی سرمه‌ای',
            'description' => 'هویت آسیایی و ایرانی مدرن با پالت سرمه‌ای و طلایی و نمایش واضح دسته‌ها و غذاها',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-01.jpg',
        ],
        'theme-02' => [
            'name' => 'شیرینی‌سرای نبات — پوستر قنادی',
            'category' => 'کافه و شیرینی',
            'style' => 'پوستر کرم‌رنگ با ردیف‌های متناوب و فوتر قهوه‌ای',
            'description' => 'طراحی پوستر شیرینی‌فروشی و کافه با رنگ‌های گرم کرم و قهوه‌ای',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-02.jpg',
        ],
        'theme-03' => [
            'name' => 'رستوران مسیر سبز — ستون مارپیچ',
            'category' => 'رستوران و گریل',
            'style' => 'ستون مرکزی کرم مارپیچ با بشقاب‌های دایره‌ای متناوب',
            'description' => 'طراحی زیگزاگی سبز با چیدمان دوطرفه پویا برای رستوران‌ها',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-03.jpg',
        ],
        'theme-04' => [
            'name' => 'کافه نعنا — دو رنگ قهوه و کرم',
            'category' => 'کافه',
            'style' => 'پس‌زمینه نعنایی، دسته‌بندی کپسولی و جزئیات دورنگ کرم‌قهوه‌ای',
            'description' => 'کافه مدرن گرم با دسته‌بندی کپسولی و جزئیات خوانا',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-04.jpg',
        ],
        'theme-05' => [
            'name' => 'گریل و کافه شبانه — استیک و لانژ',
            'category' => 'فست‌فود و گریل',
            'style' => 'تم ذغالی و مس سوخته با هیروی آتش زنده و برش‌های امضای سرآشپز',
            'description' => 'رستوران استیک، برگر زغالی و لانژ شبانه با تم ذغالی و مس',
            'version' => '3.0.0',
            'preview' => '/themes-assets/previews/theme-05.jpg',
        ],
        'theme-06' => [
            'name' => 'کافه خامه — نئومورفیک و کارت ویژه',
            'category' => 'کافه و صبحانه',
            'style' => 'کارت ویژه برجسته با نقطه‌های صفحه‌بندی و سایه‌های نرم نئومورفیک',
            'description' => 'طراحی نرم و مدرن نئومورفیک مناسب کافه و صبحانه‌سرا',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-06.jpg',
        ],
        'theme-07' => [
            'name' => 'رنگین‌نوار — کافه و رستوران بین‌المللی',
            'category' => 'مدرن و خلاقانه',
            'style' => 'چیدمان مجله‌ای عاجی گرم با کدگذاری رنگی ۴ فرهنگ آشپزی جهان',
            'description' => 'کافه و رستوران بین‌المللی با نواربندی فرهنگی و بوم عاجی گرم',
            'version' => '3.0.0',
            'preview' => '/themes-assets/previews/theme-07.jpg',
        ],
        'theme-08' => [
            'name' => 'رستوران زیتون سبز — تب‌های عمودی',
            'category' => 'رستوران ایرانی',
            'style' => 'نوار دسته‌بندی عمودی در حاشیه، هدر زیتونی و کارت‌های خاکی‌سبز',
            'description' => 'رستوران سبز حرفه‌ای با تب‌های عمودی چرخیده و خوانایی بالا',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-08.jpg',
        ],
        'theme-09' => [
            'name' => 'رستوران ادیتوریال ونیز — دایره‌های متصل',
            'category' => 'لوکس و مجلسی',
            'style' => 'بوم سرمه‌ای تیره با بشقاب‌های دایره‌ای متناوب و خطوط طلایی',
            'description' => 'تایم‌لاین تاریک ادیتوریال برای رستوران‌های مجلسی و فاین‌داینینگ',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-09.jpg',
        ],
        'theme-10' => [
            'name' => 'کافه ماتنادانگ — پوستر پنج‌ستونه',
            'category' => 'کافه و شیرینی',
            'style' => 'ستون‌های شماره‌دار ۰۱ تا ۰۵ با عکس در پایین و نوار پیشنهاد ویژه',
            'description' => 'منوی کره‌ای منظم پنج‌ستونه با تمرکز بر نوشیدنی و شیرینی',
            'version' => '2.0.0',
            'preview' => '/themes-assets/previews/theme-10.jpg',
        ],
        'theme-11' => [
            'name' => 'لاروش (Lumière) — آشپزخانه فرنگی',
            'category' => 'لوکس و مجلسی',
            'style' => 'پوستر ادیتوریال بی‌کادر با ردیف‌های زیگزاگ بشقاب و حلقه قلم‌زده',
            'description' => 'پوستر ادیتوریال فرنگی لاروش با هویت روشن و مجله‌ای',
            'version' => '2.1.0',
            'preview' => '/themes-assets/previews/theme-11.jpg',
        ],
        'theme-12' => [
            'name' => 'مدرن بلو — گریل‌خانه و تغذیه ورزشی',
            'category' => 'رستوران و گریل',
            'style' => 'پالت سرمه‌ای نفتی و سبز طبیعی با نمایش شفاف ماکروها و کالری',
            'description' => 'گریل‌خانه مدرن بلو و تغذیه ورزشی با نمایش شفاف ماکروها',
            'version' => '3.0.0',
            'preview' => '/themes-assets/previews/theme-12.jpg',
        ],
        'theme-13' => [
            'name' => 'کافه موج کاکائو — Coffee Split',
            'category' => 'کافه و شیرینی',
            'style' => 'پوستر تمام‌قد کرم و کاکائویی با موج S-curve پیوسته',
            'description' => 'پوستر موج‌دار دوپنل کاکائو و کرم ویژه کافی‌شاپ‌ها',
            'version' => '2.1.0',
            'preview' => '/themes-assets/previews/theme-13.jpg',
        ],
        'theme-14' => [
            'name' => 'خانه ایرانی — معماری ارسی و گچ‌بری گرم',
            'category' => 'رستوران سنتی ایرانی',
            'style' => 'قاب طاق جناقی ارسی، نوار پیشکش سرآشپز و کارت‌های طاق‌دار',
            'description' => 'معماری ارسی، کاغذ گچی گرم و مطبخ سنتی ایران',
            'version' => '1.0.0',
            'preview' => '/themes-assets/images/hero-khaneh-irani.webp',
        ],
        'theme-15' => [
            'name' => 'ایوان فیروزه‌ای — شبستان لاجوردی و حوض',
            'category' => 'رستوران سنتی ایرانی',
            'style' => 'نوار کاشی هندسی، قوس دوپله عمارت و شربت‌خانه شیشه‌ای حوض',
            'description' => 'عمارت شبانه لاجوردی با کاشی فیروزه و شربت‌خانه حوض',
            'version' => '1.0.0',
            'preview' => '/themes-assets/images/hero-eyvan-firoozeh.webp',
        ],
        'theme-16' => [
            'name' => 'سفره‌خانه اصیل — ترمه، چوب گردو و سماور',
            'category' => 'رستوران سنتی ایرانی',
            'style' => 'سفره‌نامه دوقسمتی کاغذ گرم و چوب گردو با مدالیون‌های مسی',
            'description' => 'سفره‌نامه چوب گردو و ترمه یزدی با مجمعه مسی و سماورخانه',
            'version' => '1.0.0',
            'preview' => '/themes-assets/images/hero-sofrehkhaneh-asil.webp',
        ],
    ];

    public function listAll(bool $syncMissingToDb = false): array {
        $db = \App::getInstance()->make('db');

        // Load DB themes indexed by slug
        $dbThemes = [];
        foreach (Theme::all() as $t) {
            $dbThemes[(string)$t->slug] = $t;
        }

        // Load usage counts per theme_id
        $usageMap = [];
        try {
            $rows = $db->fetchAll("SELECT theme_id, COUNT(*) as cnt FROM store_themes WHERE is_active = 1 GROUP BY theme_id");
            foreach ($rows as $r) {
                $usageMap[(int)$r->theme_id] = (int)$r->cnt;
            }
        } catch (\Throwable $e) {
            // Non-fatal
        }

        // Discover real themes on disk under resources/themes/*/index.html
        $diskSlugs = [];
        $themesDir = BASE_PATH . '/resources/themes';
        if (is_dir($themesDir)) {
            $entries = scandir($themesDir) ?: [];
            sort($entries);
            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                if (preg_match('/^[a-zA-Z0-9_-]+$/', $entry) && is_file($themesDir . '/' . $entry . '/index.html')) {
                    $diskSlugs[$entry] = true;
                }
            }
        }

        $allSlugs = array_values(array_unique(array_merge(array_keys($diskSlugs), array_keys($dbThemes))));
        sort($allSlugs);

        $items = [];
        foreach ($allSlugs as $slug) {
            $meta = self::THEME_META[$slug] ?? [];
            $dbRow = $dbThemes[$slug] ?? null;
            $hasFiles = isset($diskSlugs[$slug]);

            if (!$dbRow && $hasFiles && $syncMissingToDb) {
                try {
                    $dbRow = Theme::create([
                        'slug' => $slug,
                        'name' => $meta['name'] ?? $slug,
                        'description' => $meta['description'] ?? null,
                        'version' => $meta['version'] ?? '1.0.0',
                        'preview_image' => $meta['preview'] ?? null,
                        'is_active' => 1,
                        'is_premium' => 0,
                    ]);
                } catch (\Throwable $e) {
                    $dbRow = Theme::findBySlug($slug);
                }
            }

            $previewImg = $dbRow && !empty($dbRow->preview_image)
                ? (string)$dbRow->preview_image
                : ($meta['preview'] ?? null);

            // Ensure preview asset file exists if relative to public/
            if ($previewImg && str_starts_with($previewImg, '/')) {
                if (!is_file(PUBLIC_PATH . $previewImg)) {
                    $previewImg = $meta['preview'] ?? null;
                    if ($previewImg && !is_file(PUBLIC_PATH . $previewImg)) {
                        $previewImg = null;
                    }
                }
            }

            $id = $dbRow ? (int)$dbRow->id : null;
            $isActive = $dbRow ? (bool)(int)$dbRow->is_active : $hasFiles;
            $rendererCompatible = $hasFiles && $this->checkRendererCompatibility($themesDir . '/' . $slug . '/index.html');

            $items[] = [
                'id' => $id,
                'slug' => $slug,
                'name' => $dbRow && !empty($dbRow->name) ? (string)$dbRow->name : ($meta['name'] ?? $slug),
                'category' => $meta['category'] ?? 'عمومی',
                'style' => $meta['style'] ?? ($meta['description'] ?? ''),
                'description' => $dbRow && !empty($dbRow->description) ? (string)$dbRow->description : ($meta['description'] ?? ''),
                'version' => $dbRow && !empty($dbRow->version) ? (string)$dbRow->version : ($meta['version'] ?? '1.0.0'),
                'preview_image' => $previewImg,
                'is_active' => $isActive,
                'is_installed' => $hasFiles,
                'in_database' => $dbRow !== null,
                'is_premium' => $dbRow ? (bool)(int)$dbRow->is_premium : false,
                'usage_count' => $id !== null ? ($usageMap[$id] ?? 0) : 0,
                'file_path' => $hasFiles ? "resources/themes/{$slug}/index.html" : null,
                'renderer_compatible' => $rendererCompatible,
                'demo_url' => "/demo/{$slug}",
                'demo_render_url' => "/demo/{$slug}/render",
                'preview_url' => "/demo/{$slug}/render",
                'tenant_preview_url' => "/api/themes/{$slug}/preview",
                'admin_preview_url' => "/api/admin/themes/{$slug}/preview",
            ];
        }

        return $items;
    }

    public function findBySlug(string $slug, bool $syncMissingToDb = true): ?array {
        foreach ($this->listAll($syncMissingToDb) as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return null;
    }

    private function checkRendererCompatibility(string $filePath): bool {
        if (!is_file($filePath)) {
            return false;
        }
        $content = (string)file_get_contents($filePath, false, null, 0, 65536);
        return str_contains($content, '__MENU_DATA__') || str_contains($content, '/themes-assets/data/products.js');
    }
}
