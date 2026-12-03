<?php
/**
 * Warm Craft V2 — single tactile product with price stamp.
 * Context: $product, $productIndex, $currency, $showPrices, $orderingEnabled.
 */
$available = !empty($product['isAvailable']);
$wide = $productIndex === 0;
?>
<article class="wc-product<?php echo $wide ? ' wc-product--wide' : ''; ?><?php echo $available ? '' : ' wc-product--unavailable'; ?>">
  <?php if (!empty($product['image'])): ?>
  <figure class="wc-product__media">
    <img src="<?php echo e($product['image']['src']); ?>"
         alt="<?php echo e(isset($product['image']['alt']) && $product['image']['alt'] !== '' ? $product['image']['alt'] : $product['name']); ?>"
         width="<?php echo e(isset($product['image']['width']) ? $product['image']['width'] : 600); ?>"
         height="<?php echo e(isset($product['image']['height']) ? $product['image']['height'] : 450); ?>"
         loading="lazy">
  </figure>
  <?php endif; ?>
  <?php if ($showPrices): ?>
  <span class="wc-product__stamp" aria-hidden="true"><?php echo e(format_price($product['price'], $currency)); ?></span>
  <?php endif; ?>
  <div class="wc-product__body">
    <h3 class="wc-product__name"><?php echo e($product['name']); ?></h3>
    <?php if (!empty($product['isNew'])): ?>
    <span class="wc-product__badge">تازه</span>
    <?php endif; ?>
    <?php if (!$available): ?>
    <span class="wc-product__unavailable-label">تمام شده</span>
    <?php endif; ?>
    <?php if (!empty($product['description'])): ?>
    <p class="wc-product__description"><?php echo e($product['description']); ?></p>
    <?php endif; ?>
    <div class="wc-product__footer">
      <?php if ($showPrices): ?>
      <span class="wc-product__price">
        <?php echo e(format_price($product['price'], $currency)); ?>
        <?php if (!empty($product['compareAtPrice'])): ?>
        <span class="wc-product__compare"><?php echo e(format_price($product['compareAtPrice'], $currency)); ?></span>
        <?php endif; ?>
      </span>
      <?php endif; ?>
      <div class="wc-product__actions">
        <button type="button" class="wc-product__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
        <?php if ($orderingEnabled && $available): ?>
        <button type="button" class="wc-product__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</article>
