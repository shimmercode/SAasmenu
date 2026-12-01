<?php
/**
 * Gallery — PHP wrapper for future hosting (review tool, not production SaaS).
 * Lists registered themes with live prototype links.
 */
require_once __DIR__ . '/../php/helpers.php';
require_once __DIR__ . '/../php/ThemeManifest.php';
require_once __DIR__ . '/../php/ThemeRegistry.php';

$themesRoot = realpath(__DIR__ . '/../src/themes');
$registry = new ThemeRegistry($themesRoot ? $themesRoot : __DIR__ . '/../src/themes');
$themes = $registry->activeThemes();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>گالری قالب‌ها</title>
</head>
<body>
  <main>
    <h1>گالری قالب‌ها</h1>
    <ul>
      <?php foreach ($themes as $theme): ?>
      <li>
        <h2><?php echo e($theme->name()); ?></h2>
        <p><?php echo e($theme->description()); ?></p>
        <a href="/prototypes/<?php echo e($theme->id()); ?>/">مشاهده پیش‌نمایش زنده</a>
      </li>
      <?php endforeach; ?>
    </ul>
  </main>
</body>
</html>
