<?php
/**
 * Theme Renderer Service
 */

namespace App\Services;

use App\Models\Tenant;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreTheme;
use App\Models\Theme;

class ThemeRenderer {

    public function render(Tenant $tenant): string {
        if (!$tenant->isActive()) {
            return $this->renderError('فروشگاه در حال حاضر فعال نیست');
        }

        $storeTheme = StoreTheme::forTenant((int)$tenant->id);
        if (!$storeTheme) {
            return $this->renderError('قالب فعالی انتخاب نشده است');
        }

        $theme = Theme::find($storeTheme->theme_id);
        if (!$theme) {
            return $this->renderError('قالب در دسترس نیست');
        }

        // Note: if an admin later deactivates a theme (is_active = 0), existing restaurants
        // that already activated it continue rendering cleanly as long as theme files exist on disk.
        // Only new selections are restricted to active themes.
        $themeFile = BASE_PATH . '/resources/themes/' . basename((string)$theme->slug) . '/index.html';
        if (!is_file($themeFile)) {
            return $this->renderError('فایل قالب انتخاب‌شده روی سرور موجود نیست');
        }

        $restaurant = Restaurant::where('tenant_id', $tenant->id)[0] ?? null;
        if (!$restaurant || !$restaurant->is_published) {
            return $this->renderError('منو منتشر نشده است');
        }

        $data = [
            'restaurant' => $restaurant->toArray(),
            'categories' => $this->getMenuData((int)$tenant->id),
            'theme' => $theme->toArray(),
            'settings' => json_decode($storeTheme->custom_settings ?? '{}', true) ?: [],
        ];

        return $this->renderTheme($theme->slug, $data);
    }

    public function renderPreview(string $slug, ?Tenant $tenant = null): string {
        $safeSlug = basename($slug);
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $safeSlug)) {
            return $this->renderError('شناسه قالب نامعتبر است');
        }

        $path = BASE_PATH . '/resources/themes/' . $safeSlug . '/index.html';
        if (!is_file($path)) {
            return $this->renderError('فایل قالب یافت نشد');
        }

        $themeModel = Theme::findBySlug($safeSlug);
        $catalog = (new ThemeCatalogService())->findBySlug($safeSlug, false);

        if ($tenant) {
            $restaurant = Restaurant::where('tenant_id', $tenant->id)[0] ?? null;
            $categories = $this->getMenuData((int)$tenant->id);
            if ($restaurant && !empty($categories)) {
                return $this->renderTheme($safeSlug, [
                    'restaurant' => $restaurant->toArray(),
                    'categories' => $categories,
                    'theme' => $themeModel ? $themeModel->toArray() : ['slug' => $safeSlug, 'name' => $catalog['name'] ?? $safeSlug],
                    'settings' => ['currency' => 'تومان'],
                ]);
            }
        }

        // Rich realistic preview dataset when no tenant menu is attached yet (never persisted)
        $sampleData = [
            'restaurant' => [
                'name' => 'رستوران و کافه سرآشپز',
                'name_en' => 'Sarashpaz Kitchen & Cafe',
                'description' => 'پیش‌نمایش زنده قالب ' . ($catalog['name'] ?? $safeSlug),
                'phone' => '۰۲۱-۸۸۷۷۶۶۵۵',
                'address' => 'تهران، خیابان فرشته، نبش کوچه باغ',
                'working_hours' => 'همه‌روزه از ۸ صبح تا ۲۳:۳۰',
                'instagram' => '@sarashpaz.menu',
            ],
            'theme' => $themeModel ? $themeModel->toArray() : ['slug' => $safeSlug, 'name' => $catalog['name'] ?? $safeSlug],
            'settings' => ['currency' => 'تومان'],
            'categories' => [
                [
                    'id' => 101,
                    'name' => 'غذاهای اصلی و کباب‌ها',
                    'description' => 'پخت روز با مواد اولیه تازه',
                    'image' => '/themes-assets/images/persian-koobideh-kebab-with-rice-grilled-1.webp',
                    'sort_order' => 1,
                    'products' => [
                        [
                            'id' => 1001,
                            'name' => 'چلوکباب کوبیده زعفرانی مخصوص',
                            'description' => 'دو سیخ کباب گوشت گوسفندی و گوساله به همراه برنج ایرانی زعفرانی و گوجه کبابی',
                            'price' => 385000,
                            'image' => '/themes-assets/images/persian-koobideh-kebab-with-rice-grilled-1.webp',
                            'ingredients' => ['گوشت تازه گوسفندی', 'برنج طارم', 'زعفران قائنات'],
                            'allergens' => [],
                            'nutrition' => ['calories' => 780, 'protein_g' => 42, 'carbs_g' => 68, 'fat_g' => 32],
                            'is_available' => true,
                            'is_featured' => true,
                        ],
                        [
                            'id' => 1002,
                            'name' => 'استیک دنده گریل‌شده با سس قارچ',
                            'description' => 'گوشت راسته مزه‌دارشده با رزماری، پوره سیب‌زمینی و سبزیجات کبابی',
                            'price' => 640000,
                            'image' => '/themes-assets/images/tomahawk-steak-smoke.webp',
                            'ingredients' => ['استیک راسته', 'رزماری', 'قارچ تازه'],
                            'allergens' => ['لبنیات'],
                            'nutrition' => ['calories' => 690, 'protein_g' => 54, 'carbs_g' => 24, 'fat_g' => 38],
                            'is_available' => true,
                            'is_featured' => true,
                        ],
                    ],
                ],
                [
                    'id' => 102,
                    'name' => 'کافه و نوشیدنی‌های گرم',
                    'description' => 'رست تخصصی و دم‌آوری تازه',
                    'image' => '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--1.webp',
                    'sort_order' => 2,
                    'products' => [
                        [
                            'id' => 1003,
                            'name' => 'لاته آرت اسپشیالتی',
                            'description' => 'اسپرسو دابل‌شات عربیکا با فوم مخملی شیر تازه',
                            'price' => 145000,
                            'image' => '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--1.webp',
                            'ingredients' => ['قهوه عربیکا', 'شیر تازه'],
                            'allergens' => ['لبنیات'],
                            'nutrition' => ['calories' => 160, 'protein_g' => 8, 'carbs_g' => 14, 'fat_g' => 7],
                            'is_available' => true,
                            'is_featured' => true,
                        ],
                        [
                            'id' => 1004,
                            'name' => 'شربت زعفران و گلاب سنتی',
                            'description' => 'خنک و معطر با تخم شربتی، زعفران دم‌کرده و یخ قالبی',
                            'price' => 115000,
                            'image' => '/themes-assets/images/sharbat-zaferan-persian.webp',
                            'ingredients' => ['زعفران', 'گلاب کاشان', 'تخم شربتی'],
                            'allergens' => [],
                            'nutrition' => ['calories' => 95, 'protein_g' => 1, 'carbs_g' => 22, 'fat_g' => 0],
                            'is_available' => true,
                            'is_featured' => false,
                        ],
                    ],
                ],
                [
                    'id' => 103,
                    'name' => 'پیش‌غذا و دسر',
                    'description' => 'شروع و پایان دلپذیر وعده',
                    'image' => '/themes-assets/images/tiramisu-italian-dessert-slice-cocoa-pla-1.webp',
                    'sort_order' => 3,
                    'products' => [
                        [
                            'id' => 1005,
                            'name' => 'تیرامیسو کلاسیک ایتالیایی',
                            'description' => 'بیسکویت لیدی‌فینگر آغشته به اسپرسو با کرم ماسکارپونه و پودر کاکائو',
                            'price' => 195000,
                            'image' => '/themes-assets/images/tiramisu-italian-dessert-slice-cocoa-pla-1.webp',
                            'ingredients' => ['ماسکارپونه', 'اسپرسو', 'کاکائو'],
                            'allergens' => ['گلوتن', 'لبنیات', 'تخم‌مرغ'],
                            'nutrition' => ['calories' => 340, 'protein_g' => 7, 'carbs_g' => 36, 'fat_g' => 19],
                            'is_available' => true,
                            'is_featured' => true,
                        ],
                    ],
                ],
            ],
        ];

        return $this->renderTheme($safeSlug, $sampleData);
    }

    private function getMenuData(int $tenantId): array {
        $categories = Category::whereTenant($tenantId);
        $visibleCategories = array_values(array_filter($categories, fn($c) => (bool)$c->is_visible));

        return array_map(function ($category) use ($tenantId) {
            $products = Product::whereTenant($tenantId, (int)$category->id);
            $visibleProducts = array_values(array_filter($products, function ($p) {
                return (bool)$p->is_visible;
            }));

            return [
                'id' => (int)$category->id,
                'name' => $category->name,
                'description' => $category->description,
                'image' => $category->image_path,
                'sort_order' => (int)$category->sort_order,
                'products' => array_map(function ($p) {
                    $ingredients = is_array($p->ingredients) ? $p->ingredients : json_decode((string)($p->ingredients ?? '[]'), true);
                    $allergens = is_array($p->allergens) ? $p->allergens : json_decode((string)($p->allergens ?? '[]'), true);
                    return [
                        'id' => (int)$p->id,
                        'name' => $p->name,
                        'description' => $p->description,
                        'price' => (float)$p->price,
                        'image' => $p->image_path,
                        'ingredients' => is_array($ingredients) ? $ingredients : [],
                        'allergens' => is_array($allergens) ? $allergens : [],
                        'nutrition' => $this->parseNutritionInfo($p->nutrition_info ?? null),
                        'is_available' => (bool)$p->is_available,
                        'is_featured' => (bool)$p->is_featured,
                    ];
                }, $visibleProducts),
            ];
        }, $visibleCategories);
    }

    private function parseNutritionInfo($raw): ?array {
        if ($raw === null || $raw === '') {
            return null;
        }
        $decoded = is_array($raw) ? $raw : json_decode((string)$raw, true);
        if (!is_array($decoded) || empty($decoded)) {
            return null;
        }

        $out = [];
        $numericMap = [
            'calories' => ['calories', 'kcal'],
            'protein_g' => ['protein_g', 'protein'],
            'carbs_g' => ['carbs_g', 'carbs'],
            'fat_g' => ['fat_g', 'fat'],
        ];
        $hasValidNumeric = false;
        foreach ($numericMap as $target => $aliases) {
            foreach ($aliases as $key) {
                if (array_key_exists($key, $decoded) && is_numeric($decoded[$key])) {
                    $num = (float)$decoded[$key];
                    if (is_finite($num) && $num >= 0 && $num <= 10000) {
                        $out[$target] = (int)round($num);
                        $hasValidNumeric = true;
                        break;
                    }
                }
            }
        }
        if (!$hasValidNumeric) {
            return null;
        }
        if (!empty($decoded['serving']) && is_string($decoded['serving'])) {
            $out['serving'] = mb_substr(trim($decoded['serving']), 0, 80);
        } elseif (!empty($decoded['serving_label']) && is_string($decoded['serving_label'])) {
            $out['serving'] = mb_substr(trim($decoded['serving_label']), 0, 80);
        }
        if (!empty($decoded['goal']) && is_string($decoded['goal'])) {
            $out['goal'] = mb_substr(trim($decoded['goal']), 0, 60);
        }
        return $out;
    }

    private function renderTheme(string $slug, array $data): string {
        $safeSlug = basename($slug);
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $safeSlug)) {
            return $this->renderError('شناسه قالب نامعتبر است');
        }
        $path = BASE_PATH . '/resources/themes/' . $safeSlug . '/index.html';

        if (!file_exists($path)) {
            return $this->renderError('قالب یافت نشد');
        }

        $html = file_get_contents($path);
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $bootScript = "<script>window.__MENU_DATA__={$json};</script>\n";

        if (strpos($html, '</head>') !== false) {
            return str_replace('</head>', $bootScript . '</head>', $html);
        }

        return str_replace('</body>', $bootScript . '</body>', $html);
    }

    private function renderError(string $msg): string {
        $safeMsg = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
        return "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><title>خطا</title></head><body><div style='text-align:center;padding:40px'><h1>خطا</h1><p>{$safeMsg}</p></div></body></html>";
    }
}
