<?php
/**
 * Contemporary Minimal — single typographic list item.
 * Context: $product, $productIndex, $currency, $showPrices, $orderingEnabled.
 */
$available = !empty($product['isAvailable']);
?>
<article class="cm-item<?php echo $available ? '' : ' cm-item--unavailable'; ?>">
  <div class="cm-item__main">
    <h3 class="cm-item__name"><?php echo e($product['name']); ?></h3>
    <?php if (!empty($product['isNew'])): ?>
    <span class="cm-item__badge">جدید</span>
    <?php endif; ?>
    <?php if (!$available): ?>
    <span class="cm-item__unavailable-label">ناموجود</span>
    <?php endif; ?>
    <?php if (!empty($product['description'])): ?>
    <p class="cm-item__description"><?php echo e($product['description']); ?></p>
    <?php endif; ?>
  </div>
  <?php if ($showPrices): ?>
  <div class="cm-item__price">
    <?php echo e(format_price($product['price'], $currency)); ?>
    <?php if (!empty($product['compareAtPrice'])): ?>
    <span class="cm-item__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
    <?php endif; ?>
  </div>
  <?php endif; ?>
  <div class="cm-item__actions">
    <button type="button" class="cm-item__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
    <?php if ($orderingEnabled && $available): ?>
    <button type="button" class="cm-item__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن به سبد</button>
    <?php endif; ?>
  </div>
</article>
