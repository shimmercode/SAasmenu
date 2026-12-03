<?php
/**
 * Public Menu Entry Point
 * Renders a restaurant's digital menu using theme views
 * PHP 7.4 compatible
 *
 * SECURITY: No authentication required. No session needed.
 * All output is escaped. Tenant isolation by slug.
 */

// Bootstrap (provides DB, helpers, autoloader)
$bootstrap = require __DIR__ . '/../../digital-menu-private/bootstrap.php';
$db = $bootstrap['db'];
$config = $bootstrap['config'];

// Get slug from query parameter (set by .htaccess rewrite)
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

// Validate slug format (only alphanumeric, hyphens, underscores)
if (empty($slug) || !preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>خطا</title></head><body><p style="text-align:center;padding:2rem;">منو یافت نشد</p></body></html>';
    exit;
}

try {
    // Resolve store by slug — only published stores
    $stmt = $db->prepare("SELECT * FROM stores WHERE slug = :slug AND is_published = 1 LIMIT 1");
    $stmt->execute(array(':slug' => $slug));
    $store = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$store) {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>خطا</title></head><body><p style="text-align:center;padding:2rem;">منو یافت نشد یا در دسترس نیست</p></body></html>';
        exit;
    }

    // Load visible categories only
    $stmt = $db->prepare("SELECT * FROM categories WHERE store_id = :store_id AND is_visible = 1 ORDER BY sort_order ASC, id ASC");
    $stmt->execute(array(':store_id' => $store['id']));
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Load products for each category
    foreach ($categories as &$category) {
        if ($store['show_unavailable']) {
            // Show all products including unavailable
            $stmt = $db->prepare("SELECT * FROM products WHERE category_id = :cat_id AND store_id = :store_id ORDER BY sort_order ASC, id ASC");
            $stmt->execute(array(':cat_id' => $category['id'], ':store_id' => $store['id']));
        } else {
            // Show only available products
            $stmt = $db->prepare("SELECT * FROM products WHERE category_id = :cat_id AND store_id = :store_id AND is_available = 1 ORDER BY sort_order ASC, id ASC");
            $stmt->execute(array(':cat_id' => $category['id'], ':store_id' => $store['id']));
        }
        $category['products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($category);

    // Load featured products (available only)
    $stmt = $db->prepare("SELECT * FROM products WHERE store_id = :store_id AND is_featured = 1 AND is_available = 1 ORDER BY sort_order ASC");
    $stmt->execute(array(':store_id' => $store['id']));
    $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Determine theme
    $themeId = !empty($store['selected_theme_id']) ? $store['selected_theme_id'] : 'template-10-korean-grid';
    $themesPath = __DIR__ . '/../../digital-menu-private/themes';
    $themeDir = $themesPath . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '', $themeId);

    // Validate theme directory exists and is safe
    if (!is_dir($themeDir)) {
        $themeDir = $themesPath . '/template-10-korean-grid';
        $themeId = 'template-10-korean-grid';
    }

    // Prepare menu data
    $menuData = array(
        'restaurant' => $store,
        'categories' => $categories,
        'featuredProducts' => $featuredProducts,
        'settings' => array(
            'showPrices' => (bool) $store['show_prices'],
            'showUnavailable' => (bool) $store['show_unavailable'],
        ),
    );

    // Load theme view
    $themeView = $themeDir . '/views/menu.php';
    if (file_exists($themeView)) {
        $menu = $menuData;
        $theme = array('id' => $themeId);
        $assets = array(
            'cssUrl' => function($t) use ($themeId) {
                return '/menu/themes/' . $themeId . '/styles/theme.css';
            },
            'jsUrl' => function($t) use ($themeId) {
                return '/menu/themes/' . $themeId . '/scripts/theme.js';
            },
        );
        include $themeView;
    } else {
        // Safe fallback rendering
        renderFallbackMenu($store, $categories);
    }

} catch (Exception $e) {
    // Never expose internal errors to public
    error_log('Public menu error: ' . $e->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>خطا</title></head><body><p style="text-align:center;padding:2rem;">خطا در بارگذاری منو</p></body></html>';
    exit;
}

/**
 * Fallback menu rendering when theme is not available.
 */
function renderFallbackMenu(array $store, array $categories)
{
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($store['name'], ENT_QUOTES, 'UTF-8') ?></title>
        <style>
            body { font-family: "Vazirmatn", system-ui, sans-serif; margin: 0; padding: 1rem; background: #fafafa; direction: rtl; }
            .header { text-align: center; padding: 2rem 0; }
            .header h1 { font-size: 1.5rem; margin-bottom: 0.5rem; }
            .category { margin: 2rem 0; max-width: 720px; margin-left: auto; margin-right: auto; }
            .category h2 { font-size: 1.25rem; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem; margin-bottom: 1rem; }
            .product { display: flex; justify-content: space-between; align-items: baseline; padding: 0.75rem 0; border-bottom: 1px solid #f3f4f6; }
            .product-name { font-weight: 600; }
            .product-desc { font-size: 0.8125rem; color: #6b7280; margin-top: 0.25rem; }
            .price { color: #4F46E5; font-weight: 700; white-space: nowrap; margin-right: 1rem; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1><?= htmlspecialchars($store['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if (!empty($store['description'])): ?>
            <p><?= htmlspecialchars($store['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
        <?php foreach ($categories as $category): ?>
        <div class="category">
            <h2><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <?php foreach ($category['products'] as $product): ?>
            <div class="product">
                <div>
                    <div class="product-name"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php if (!empty($product['description'])): ?>
                    <div class="product-desc"><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                </div>
                <?php if ($store['show_prices']): ?>
                <div class="price"><?= number_format((int)$product['price']) ?> <?= htmlspecialchars($store['currency_symbol'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </body>
    </html>
    <?php
}
