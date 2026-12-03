<?php
/**
 * Contemporary Minimal V2 — oversized titles + full-bleed images + grid rows.
 * Context: $menu, $themeDir.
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
      <h2 class="cm-category__title"><?php echo e($category['name']); ?></h2>
      <div class="cm-category__rule" aria-hidden="true"></div>
      <?php if (!empty($category['image'])): ?>
      <figure class="cm-category__image">
        <img src="<?php echo e($category['image']['src']); ?>"
             alt="<?php echo e(isset($category['image']['alt']) && $category['image']['alt'] !== '' ? $category['image']['alt'] : $category['name']); ?>"
             width="<?php echo e(isset($category['image']['width']) ? $category['image']['width'] : 1400); ?>"
             height="<?php echo e(isset($category['image']['height']) ? $category['image']['height'] : 613); ?>"
             loading="lazy">
      </figure>
      <?php endif; ?>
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
