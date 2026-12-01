<?php
/**
 * Contemporary Minimal — categories + typographic lists. Context: $menu, $themeDir.
 */
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$showUnavailable = !empty($menu['settings']['showUnavailableProducts']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<div class="cm-categories">
  <?php foreach ($menu['categories'] as $categoryIndex => $category): ?>
    <?php if (empty($category['isVisible'])) { continue; } ?>
    <section class="cm-category" data-category-id="<?php echo attr($category['id']); ?>" aria-label="<?php echo attr($category['name']); ?>" data-reveal>
      <div class="cm-category__heading">
        <span class="cm-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
        <h2 class="cm-category__title"><?php echo e($category['name']); ?></h2>
      </div>
      <?php if (!empty($category['description'])): ?>
      <p class="cm-category__description"><?php echo e($category['description']); ?></p>
      <?php endif; ?>
      <?php if (empty($category['products'])): ?>
        <p class="cm-category__empty">در حال حاضر موردی در این دسته نیست.</p>
      <?php else: ?>
        <?php foreach ($category['products'] as $productIndex => $product): ?>
          <?php if (empty($product['isAvailable']) && !$showUnavailable) { continue; } ?>
          <?php include $themeDir . '/views/product.php'; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>
