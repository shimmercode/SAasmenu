<?php
/**
 * Dark Luxury Editorial — menu page (full HTML document).
 * Context: $menu, $theme, $config, $assets, $themeDir.
 */
$restaurant = $menu['restaurant'];
$settings = $menu['settings'];
$direction = $restaurant['direction'];
$lang = str_replace('_', '-', $restaurant['locale']);
$showCover = !empty($config['showCover']);
$showDescription = !empty($config['showDescription']);
$showFeatured = !empty($config['showFeatured']) && !empty($menu['featuredProducts']);
$showPrices = !empty($settings['showPrices']);
$orderingEnabled = !empty($settings['orderingEnabled']);
$accentColor = isset($config['accentColor']) ? (string) $config['accentColor'] : '#c9a86a';
?>
<!DOCTYPE html>
<html lang="<?php echo e($lang); ?>" dir="<?php echo e($direction); ?>"
      data-theme="dark-luxury"
      data-theme-config="<?php echo attr(json_encode($config, JSON_UNESCAPED_UNICODE)); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?php echo e($restaurant['name']); ?></title>
  <meta name="description" content="<?php echo e(isset($restaurant['description']) ? (string) $restaurant['description'] : $restaurant['name']); ?>">
  <link rel="stylesheet" href="<?php echo e($assets->cssUrl($theme)); ?>">
  <?php if (!empty($config['accentColor'])): ?>
  <style>:root{--theme-accent:<?php echo e($accentColor); ?>}</style>
  <?php endif; ?>
</head>
<body class="theme-dark-luxury">
  <div class="menu-app">
    <?php include $themeDir . '/views/header.php'; ?>

    <main class="menu-main">
      <?php include $themeDir . '/views/navigation.php'; ?>

      <?php if ($showFeatured): ?>
        <?php include $themeDir . '/views/featured.php'; ?>
      <?php endif; ?>

      <?php include $themeDir . '/views/categories.php'; ?>
    </main>

    <?php include $themeDir . '/views/footer.php'; ?>
    <?php include $themeDir . '/views/product-dialog.php'; ?>
    <?php include $themeDir . '/views/cart.php'; ?>
  </div>

  <script type="application/json" id="menu-data"><?php echo json_encode($menu, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <script src="<?php echo e($assets->jsUrl($theme)); ?>" defer></script>
</body>
</html>
