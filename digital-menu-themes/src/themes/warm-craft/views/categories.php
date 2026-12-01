<?php
/**
 * Warm Craft — categories + tactile product groupings. Context: $menu, $themeDir.
 */
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$showUnavailable = !empty($menu['settings']['showUnavailableProducts']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<div class="wc-categories">
  <?php foreach ($menu['categories'] as $categoryIndex => $category): ?>
    <?php if (empty($category['isVisible'])) { continue; } ?>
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
