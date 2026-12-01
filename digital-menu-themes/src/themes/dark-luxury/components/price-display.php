<?php
/**
 * Dark Luxury — price display (quiet serif price + optional compare price).
 * Context: $product, $currency.
 */
?>
<span class="dl-dish__price">
  <?php echo e(format_price($product['price'], $currency)); ?>
  <?php if (!empty($product['compareAtPrice'])): ?>
  <span class="dl-dish__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
  <?php endif; ?>
</span>
