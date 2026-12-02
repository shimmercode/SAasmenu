<?php
/**
 * T04 — Tan Cafe App menu view.
 * Loads data from fixtures/<slug>.json (shared data contract).
 * PHP 7.4 compatible.
 * 
 * Variables available:
 *   $menu     — array with restaurant, categories, products
 *   $theme    — ThemeManifest instance
 *   $assets   — AssetManager instance
 *   $themeDir — string path to theme directory
 */

$venue = $menu['restaurant'];
$assetsCss = $assets->url($theme, 'styles/theme.css');
$assetsJs = $assets->url($theme, 'scripts/theme.js');

// Determine fixture URL for JS fetch
$fixtureSlug = $theme->getId(); // e.g., 't04-tan-cafe-app'
// Map theme to fixture: atelier-coffee or blackstone-grill
$fixtureMap = [
    't04-tan-cafe-app' => 'atelier-coffee'
];
$fixtureName = $fixtureMap[$fixtureSlug] ?? 'atelier-coffee';
$fixtureUrl = '/themes/' . $fixtureSlug . '/fixtures/' . $fixtureName . '.json';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($venue['name_fa'] ?? $venue['name']) ?></title>
<link rel="stylesheet" href="<?= $assetsCss ?>">
</head>
<body>
<main id="t04-root" data-fixture="<?= htmlspecialchars($fixtureUrl) ?>"></main>
<script>
// Pass fixture URL to theme JS
window.__T04_FIXTURE_URL = '<?= $fixtureUrl ?>';
window.__T04_VENUE = <?= json_encode($venue, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= $assetsJs ?>"></script>
</body>
</html>
