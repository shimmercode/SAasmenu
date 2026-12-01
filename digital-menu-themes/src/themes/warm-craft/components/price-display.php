<?php
/**
 * Warm Craft — price display.
 * Context: $product, $currency.
 */
?>
<span class="wc-product__price">
  <?php echo e(format_price($product['price'], $currency)); ?>
  <?php if (!empty($product['compareAtPrice'])): ?>
  <span class="wc-product__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
  <?php endif; ?>
</span>
