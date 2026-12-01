<?php
/**
 * Dark Luxury — editorial product component (featured variant with image).
 * Context: $product, $currency, $showPrices, $orderingEnabled.
 * NOTE: standard rows use views/product.php; this component is the featured variant.
 */
$available = !empty($product['isAvailable']);
?>
<div class="dl-featured__body">
  <span class="dl-featured__kicker">ویژه</span>
  <h3 class="dl-featured__name"><?php echo e($product['name']); ?></h3>
  <?php if (!empty($product['description'])): ?>
  <p class="dl-featured__description"><?php echo e($product['description']); ?></p>
  <?php endif; ?>
  <div class="dl-featured__footer">
    <?php if ($showPrices): ?>
    <span class="dl-featured__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
    <?php endif; ?>
    <button type="button" class="dl-dish__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
    <?php if ($orderingEnabled && $available): ?>
    <button type="button" class="dl-dish__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
    <?php endif; ?>
  </div>
</div>
