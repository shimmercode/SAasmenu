<?php
/**
 * Contemporary Minimal — price display.
 * Context: $product, $currency.
 */
?>
<span class="cm-item__price">
  <?php echo e(format_price($product['price'], $currency)); ?>
  <?php if (!empty($product['compareAtPrice'])): ?>
  <span class="cm-item__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
  <?php endif; ?>
</span>
