<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Tenant;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreTheme;
use App\Models\Theme;
use App\Models\Plan;
use App\Models\MediaFile;
use App\Models\QrCode;
use App\Models\Domain;
use App\Services\ThemeCatalogService;
use App\Services\ThemeRenderer;

class TenantController {

    public function dashboard(): Response {
        $user = AuthService::user();
        if (!$user) {
            return Response::unauthorized('Authentication required');
        }

        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::success([
                'has_tenant' => false,
                'user' => [
                    'id' => (int)$user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'categories_count' => 0,
                'products_count' => 0,
                'media_count' => 0,
                'qr_count' => 0,
                'restaurant' => null,
                'tenant' => null,
                'subscription' => null,
                'plan' => null,
                'active_theme' => null,
                'menu_url' => null,
            ]);
        }

        $tenant = Tenant::find($tenantId);
        $restaurant = $tenant ? $tenant->restaurant() : null;
        $subscription = $tenant ? $tenant->subscription() : null;
        $plan = $subscription ? Plan::find($subscription->plan_id) : null;
        $storeTheme = StoreTheme::forTenant($tenantId);
        $themeModel = $storeTheme ? Theme::find($storeTheme->theme_id) : null;
        $themeInfo = $themeModel ? (new ThemeCatalogService())->findBySlug((string)$themeModel->slug, false) : null;
        $domains = Domain::where('tenant_id', $tenantId);

        $categoriesCount = Category::count('tenant_id = :tid', ['tid' => $tenantId]);
        $productsCount = Product::count('tenant_id = :tid', ['tid' => $tenantId]);
        $mediaCount = MediaFile::count('tenant_id = :tid', ['tid' => $tenantId]);
        $qrCount = QrCode::count('tenant_id = :tid', ['tid' => $tenantId]);

        $recentProducts = array_slice(Product::whereTenant($tenantId), 0, 5);

        return Response::success([
            'has_tenant' => true,
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $tenantId,
            ],
            'tenant' => $tenant ? $tenant->toArray() : null,
            'restaurant' => $restaurant ? $restaurant->toArray() : null,
            'subscription' => $subscription ? $subscription->toArray() : null,
            'plan' => $plan ? $plan->toArray() : null,
            'active_theme' => $themeInfo ?: ($themeModel ? $themeModel->toArray() : null),
            'domains' => array_map(fn($d) => $d->toArray(), $domains),
            'menu_url' => $tenant ? tenant_menu_url($tenant) : null,
            'categories_count' => $categoriesCount,
            'products_count' => $productsCount,
            'media_count' => $mediaCount,
            'qr_count' => $qrCount,
            'categories' => $categoriesCount,
            'products' => $productsCount,
            'recent_products' => array_map(fn($p) => $p->toArray(), $recentProducts),
        ]);
    }

    public function themes(): Response {
        $tenantId = AuthService::check() ? AuthService::tenantId() : null;
        $catalog = new ThemeCatalogService();
        $all = $catalog->listAll(true);
        $activeThemes = array_values(array_filter($all, fn($t) => !empty($t['is_active']) && !empty($t['is_installed'])));

        $selectedSlug = null;
        $selectedThemeId = null;
        if ($tenantId) {
            $storeTheme = StoreTheme::forTenant($tenantId);
            if ($storeTheme) {
                $t = Theme::find($storeTheme->theme_id);
                if ($t) {
                    $selectedSlug = (string)$t->slug;
                    $selectedThemeId = (int)$t->id;
                }
            }
        }

        return Response::success([
            'themes' => $activeThemes,
            'selected_theme_id' => $selectedThemeId,
            'selected_slug' => $selectedSlug,
        ]);
    }

    public function publicDemoRender(string $slug): Response {
        $safeSlug = basename($slug);
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $safeSlug)) {
            return Response::html($this->renderDemoNotice('شناسه قالب نامعتبر است.'), 404);
        }

        $catalog = new ThemeCatalogService();
        $item = $catalog->findBySlug($safeSlug, false);
        if (!$item || empty($item['is_installed'])) {
            return Response::html($this->renderDemoNotice('فایل این قالب روی سرور یافت نشد.'), 404);
        }
        if (empty($item['is_active'])) {
            return Response::html($this->renderDemoNotice('این قالب در حال حاضر توسط مدیریت غیرفعال شده است.'), 404);
        }

        $renderer = new ThemeRenderer();
        return Response::html($renderer->renderPreview($safeSlug, null));
    }

    private function renderDemoNotice(string $message): string {
        $safe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        return '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>پیش‌نمایش قالب</title></head>'
            . '<body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0f172a;color:#f8fafc;font-family:Tahoma,sans-serif;padding:24px;text-align:center">'
            . '<div style="max-width:440px;background:#1e293b;border:1px solid #334155;border-radius:16px;padding:28px">'
            . '<h1 style="margin:0 0 10px;font-size:20px">دموی قالب در دسترس نیست</h1>'
            . '<p style="margin:0 0 18px;color:#cbd5e1;font-size:14px">' . $safe . '</p>'
            . '<a href="/themes" style="display:inline-block;padding:10px 20px;background:#4f46e5;color:#fff;border-radius:8px;text-decoration:none;font-size:13px">بازگشت به گالری قالب‌ها</a>'
            . '</div></body></html>';
    }

    public function previewTheme(string $slug): Response {
        $tenantId = AuthService::tenantId();
        $tenant = $tenantId ? Tenant::find($tenantId) : null;
        $renderer = new ThemeRenderer();
        return Response::html($renderer->renderPreview($slug, $tenant));
    }

    public function plans(): Response {
        $plans = Plan::where('is_active', 1);
        return Response::success([
            'plans' => array_map(fn($p) => $p->toArray(), $plans),
        ]);
    }
}
