<?php
/**
 * Theme: template-10-korean-grid
 * Korean Café Menu Poster — 5-column numbered grid
 * PHP 7.4 compatible
 */

$restaurant = $menu['restaurant'];
$categories = $menu['categories'];
$settings = $menu['settings'];
$direction = $restaurant['direction'] ?: 'rtl';
$lang = str_replace('_', '-', $restaurant['locale'] ?: 'fa-IR');

// Parse social media JSON
$socialMedia = array();
if (!empty($restaurant['social_media']) && is_valid_json($restaurant['social_media'])) {
    $socialMedia = json_decode($restaurant['social_media'], true);
}

// Business hours
$businessHours = array();
if (!empty($restaurant['business_hours']) && is_valid_json($restaurant['business_hours'])) {
    $businessHours = json_decode($restaurant['business_hours'], true);
}
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($restaurant['name']) ?></title>
    <link rel="stylesheet" href="<?= $assets['cssUrl']($theme) ?>">
    <style>
        :root {
            --font-primary: "Yekan Bakh", "Vazirmatn", system-ui, sans-serif;
            --bg-color: #F5EDE0;
            --text-color: #1A1410;
            --text-muted: #6A5A4A;
            --accent-color: #E8D8B8;
            --leaf-color: #8A7A5A;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: var(--font-primary);
            background: var(--bg-color);
            color: var(--text-color);
            direction: rtl;
            line-height: 1.6;
            padding: 1rem;
        }
        .menu-poster {
            max-width: 900px;
            margin: 0 auto;
            background: var(--bg-color);
        }
        .poster-header {
            text-align: center;
            padding: 2rem 0 1.5rem;
            position: relative;
        }
        .poster-title {
            font-size: clamp(2rem, 6vw, 3rem);
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
        .poster-subtitle {
            font-size: 0.875rem;
            letter-spacing: 0.2em;
            color: var(--text-muted);
            font-weight: 500;
        }
        .leaf-decoration {
            position: absolute;
            top: 1rem;
            left: 1rem;
            font-size: 2rem;
            opacity: 0.6;
        }
        .section {
            margin: 2rem 0;
        }
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--leaf-color);
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
        }
        .time-label {
            background: var(--accent-color);
            padding: 0.25rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .grid-5 {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
        }
        .grid-item {
            display: flex;
            flex-direction: column;
            text-align: center;
        }
        .item-number {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }
        .item-name {
            font-size: 0.9375rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            min-height: 2.5em;
        }
        .item-description {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-style: italic;
            margin-bottom: 0.5rem;
            min-height: 2.5em;
        }
        .item-image {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            background: var(--accent-color);
        }
        .item-price {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-color);
        }
        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin: 2rem 0;
            color: var(--leaf-color);
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--leaf-color);
            opacity: 0.4;
        }
        .footer {
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
            border-top: 2px solid var(--leaf-color);
        }
        .footer-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .footer-contact {
            font-size: 0.8125rem;
            color: var(--text-muted);
        }
        @media (max-width: 768px) {
            .grid-5 { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 480px) {
            .grid-5 { grid-template-columns: repeat(2, 1fr); }
            .poster-title { font-size: 1.75rem; }
        }
    </style>
</head>
<body>
    <div class="menu-poster">
        <header class="poster-header">
            <div class="leaf-decoration">🌿</div>
            <h1 class="poster-title"><?= e($restaurant['name']) ?></h1>
            <p class="poster-subtitle">• منوی دیجیتال •</p>
        </header>

        <?php foreach ($categories as $index => $category):
            $products = $category['products'] ?? array();
            if (empty($products)) continue;
        ?>
        <section class="section">
            <div class="section-header">
                <h2 class="section-title"><?= e($category['name']) ?></h2>
                <?php if ($index === 0 && !empty($businessHours)): ?>
                <span class="time-label"><?= e($businessHours[0]['day'] ?? '') ?> <?= e($businessHours[0]['open'] ?? '') ?> – <?= e($businessHours[0]['close'] ?? '') ?></span>
                <?php endif; ?>
            </div>
            <div class="grid-5">
                <?php foreach (array_slice($products, 0, 5) as $itemIndex => $product): ?>
                <div class="grid-item">
                    <div class="item-number"><?= to_persian_digits(str_pad($itemIndex + 1, 2, '0', STR_PAD_LEFT)) ?></div>
                    <div class="item-name"><?= e($product['name']) ?></div>
                    <?php if (!empty($product['description'])): ?>
                    <div class="item-description"><?= e(str_truncate($product['description'], 50)) ?></div>
                    <?php else: ?>
                    <div class="item-description" style="min-height: 2.5em;"></div>
                    <?php endif; ?>
                    <?php if (!empty($product['image_path'])): ?>
                    <img class="item-image" src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                    <?php else: ?>
                    <div class="item-image" style="display: flex; align-items: center; justify-content: center; color: var(--text-muted);">📷</div>
                    <?php endif; ?>
                    <?php if ($settings['showPrices']): ?>
                    <div class="item-price"><?= format_price($product['price'], $restaurant['currency_symbol'], $restaurant['numeral_system'] ?? 'persian') ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php if ($index < count($categories) - 1): ?>
        <div class="divider">🌿</div>
        <?php endif; ?>
        <?php endforeach; ?>

        <footer class="footer">
            <?php if (!empty($restaurant['address'])): ?>
            <p class="footer-contact"><?= e($restaurant['address']) ?></p>
            <?php endif; ?>
            <?php if (!empty($restaurant['phone'])): ?>
            <p class="footer-contact" dir="ltr"><?= e($restaurant['phone']) ?></p>
            <?php endif; ?>
        </footer>
    </div>
</body>
</html>
