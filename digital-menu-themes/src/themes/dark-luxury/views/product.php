<?php
/**
 * Dark Luxury — single editorial dish row.
 * Context: $product, $productIndex, $currency, $showPrices, $orderingEnabled, $themeDir.
 */
$available = !empty($product['isAvailable']);
?>
<article class="dl-dish<?php echo $available ? '' : ' dl-dish--unavailable'; ?>">
  <span class="dl-dish__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($productIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
  <div class="dl-dish__main">
    <h3 class="dl-dish__name"><?php echo e($product['name']); ?></h3>
    <?php if (!empty($product['isNew'])): ?>
    <span class="dl-dish__badge">جدید</span>
    <?php endif; ?>
    <?php if (!$available): ?>
    <span class="dl-dish__unavailable-label">ناموجود</span>
    <?php endif; ?>
    <?php if (!empty($product['description'])): ?>
    <p class="dl-dish__description"><?php echo e($product['description']); ?></p>
    <?php endif; ?>
  </div>
  <span class="dl-dish__leader" aria-hidden="true"></span>
  <?php if ($showPrices): ?>
  <div class="dl-dish__price">
    <?php echo e(format_price($product['price'], $currency)); ?>
    <?php if (!empty($product['compareAtPrice'])): ?>
    <span class="dl-dish__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
    <?php endif; ?>
  </div>
  <?php endif; ?>
  <div class="dl-dish__actions">
    <button type="button" class="dl-dish__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
    <?php if ($orderingEnabled && $available): ?>
    <button type="button" class="dl-dish__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن به سبد</button>
    <?php endif; ?>
  </div>
</article>
