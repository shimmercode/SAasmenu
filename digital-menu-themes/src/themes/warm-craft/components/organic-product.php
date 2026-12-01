<?php
/**
 * Warm Craft — organic product component (arch image frame + warm label).
 * Context: $product, $currency, $showPrices, $orderingEnabled.
 */
$available = !empty($product['isAvailable']);
?>
<div class="wc-product__body">
  <h3 class="wc-product__name"><?php echo e($product['name']); ?></h3>
  <?php if (!empty($product['description'])): ?>
  <p class="wc-product__description"><?php echo e($product['description']); ?></p>
  <?php endif; ?>
  <div class="wc-product__footer">
    <?php if ($showPrices): ?>
    <span class="wc-product__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
    <?php endif; ?>
    <div class="wc-product__actions">
      <button type="button" class="wc-product__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
      <?php if ($orderingEnabled && $available): ?>
      <button type="button" class="wc-product__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
      <?php endif; ?>
    </div>
  </div>
</div>
