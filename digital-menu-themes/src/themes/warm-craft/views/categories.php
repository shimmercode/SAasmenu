<?php
/**
 * Warm Craft V2 — scalloped dividers + varied-span grid with price stamps.
 * Context: $menu, $themeDir.
 */
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$showUnavailable = !empty($menu['settings']['showUnavailableProducts']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
$scallop = '<svg class="wc-scallop" viewBox="0 0 1200 20" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q 25 0 50 20 T 100 20 T 150 20 T 200 20 T 250 20 T 300 20 T 350 20 T 400 20 T 450 20 T 500 20 T 550 20 T 600 20 T 650 20 T 700 20 T 750 20 T 800 20 T 850 20 T 900 20 T 950 20 T 1000 20 T 1050 20 T 1100 20 T 1150 20 T 1200 20" fill="none" stroke="#a84a24" stroke-width="2"/></svg>';
?>
<div class="wc-categories">
  <?php foreach ($menu['categories'] as $categoryIndex => $category): ?>
    <?php if (empty($category['isVisible'])) { continue; } ?>
    <?php echo $scallop; ?>
    <section class="wc-category" data-category-id="<?php echo attr($category['id']); ?>" aria-label="<?php echo attr($category['name']); ?>" data-reveal>
      <div class="wc-category__heading">
        <span class="wc-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
        <h2 class="wc-category__title"><?php echo e($category['name']); ?></h2>
        <?php if (!empty($category['description'])): ?>
        <p class="wc-category__description"><?php echo e($category['description']); ?></p>
        <?php endif; ?>
      </div>
      <?php if (empty($category['products'])): ?>
        <p class="wc-category__empty">در حال حاضر موردی در این دسته نیست.</p>
      <?php else: ?>
        <div class="wc-products">
        <?php foreach ($category['products'] as $productIndex => $product): ?>
          <?php if (empty($product['isAvailable']) && !$showUnavailable) { continue; } ?>
          <?php include $themeDir . '/views/product.php'; ?>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>
