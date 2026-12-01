<?php
/**
 * Contemporary Minimal — typographic product component (text-first, no image).
 * Context: $product, $currency, $showPrices, $orderingEnabled.
 */
$available = !empty($product['isAvailable']);
?>
<div class="cm-item__main">
  <h3 class="cm-item__name"><?php echo e($product['name']); ?></h3>
  <?php if (!empty($product['description'])): ?>
  <p class="cm-item__description"><?php echo e($product['description']); ?></p>
  <?php endif; ?>
</div>
<?php if ($showPrices): ?>
<div class="cm-item__price"><?php echo e(format_price($product['price'], $currency)); ?></div>
<?php endif; ?>
<div class="cm-item__actions">
  <button type="button" class="cm-item__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
  <?php if ($orderingEnabled && $available): ?>
  <button type="button" class="cm-item__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن به سبد</button>
  <?php endif; ?>
</div>
