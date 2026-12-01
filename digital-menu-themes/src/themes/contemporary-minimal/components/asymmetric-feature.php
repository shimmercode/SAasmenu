<?php
/**
 * Contemporary Minimal — asymmetric featured block.
 * Context: $product, $currency, $showPrices, $orderingEnabled.
 */
$available = !empty($product['isAvailable']);
?>
<article class="cm-featured__item">
  <?php if (!empty($product['image'])): ?>
  <figure class="cm-featured__media">
    <img src="<?php echo e($product['image']['src']); ?>" alt="<?php echo e($product['name']); ?>" loading="lazy">
  </figure>
  <?php endif; ?>
  <div class="cm-featured__body">
    <span class="cm-featured__kicker">ویژه</span>
    <h3 class="cm-featured__name"><?php echo e($product['name']); ?></h3>
    <?php if (!empty($product['description'])): ?>
    <p class="cm-featured__description"><?php echo e($product['description']); ?></p>
    <?php endif; ?>
    <div class="cm-featured__footer">
      <?php if ($showPrices): ?>
      <span class="cm-featured__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
      <?php endif; ?>
      <button type="button" class="cm-item__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
      <?php if ($orderingEnabled && $available): ?>
      <button type="button" class="cm-item__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
      <?php endif; ?>
    </div>
  </div>
</article>
