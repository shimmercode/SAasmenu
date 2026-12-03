<?php
/**
 * Dark Luxury V2 — image-band category intros + typographic dish rows.
 * Context: $menu, $themeDir.
 */
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$showUnavailable = !empty($menu['settings']['showUnavailableProducts']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<div class="dl-categories">
  <?php foreach ($menu['categories'] as $categoryIndex => $category): ?>
    <?php if (empty($category['isVisible'])) { continue; } ?>
    <section class="dl-category" data-category-id="<?php echo attr($category['id']); ?>" aria-label="<?php echo attr($category['name']); ?>">
      <?php if (!empty($category['image'])): ?>
      <div class="dl-category__band" data-reveal>
        <img src="<?php echo e($category['image']['src']); ?>"
             alt="<?php echo e(isset($category['image']['alt']) && $category['image']['alt'] !== '' ? $category['image']['alt'] : $category['name']); ?>"
             width="<?php echo e(isset($category['image']['width']) ? $category['image']['width'] : 1600); ?>"
             height="<?php echo e(isset($category['image']['height']) ? $category['image']['height'] : 600); ?>"
             loading="lazy">
        <div class="dl-category__band-text">
          <span class="dl-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
          <h2 class="dl-category__title"><?php echo e($category['name']); ?></h2>
        </div>
      </div>
      <?php else: ?>
      <div class="dl-category__heading">
        <span class="dl-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
        <h2 class="dl-category__title"><?php echo e($category['name']); ?></h2>
      </div>
      <?php endif; ?>
      <?php if (empty($category['products'])): ?>
        <p class="dl-category__empty">در حال حاضر موردی در این دسته نیست.</p>
      <?php else: ?>
        <div class="dl-category__dishes">
        <?php foreach ($category['products'] as $productIndex => $product): ?>
          <?php if (empty($product['isAvailable']) && !$showUnavailable) { continue; } ?>
          <?php include $themeDir . '/views/product.php'; ?>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>
