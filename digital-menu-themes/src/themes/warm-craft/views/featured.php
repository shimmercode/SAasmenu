<?php
/**
 * Warm Craft — featured (tactile groupings). Context: $menu.
 */
$featured = isset($menu['featuredProducts']) ? $menu['featuredProducts'] : array();
if (empty($featured)) {
    return;
}
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<section class="wc-featured" aria-label="پیشنهادهای تازه">
  <div class="wc-featured__heading">
    <h2 class="wc-featured__heading-title">پیشنهادهای تازه</h2>
    <p class="wc-featured__heading-note">از تنور ما، مستقیم به سفره شما</p>
  </div>
  <?php foreach ($featured as $index => $product): ?>
  <article class="wc-featured__item" data-reveal>
    <?php if (!empty($product['image'])): ?>
    <figure class="wc-featured__media">
      <img src="<?php echo e($product['image']['src']); ?>"
           alt="<?php echo e(isset($product['image']['alt']) && $product['image']['alt'] !== '' ? $product['image']['alt'] : $product['name']); ?>"
           width="<?php echo e(isset($product['image']['width']) ? $product['image']['width'] : 800); ?>"
           height="<?php echo e(isset($product['image']['height']) ? $product['image']['height'] : 600); ?>"
           loading="lazy">
    </figure>
    <?php endif; ?>
    <div class="wc-featured__body">
      <span class="wc-featured__kicker">
        <span data-icon="sparkles" data-icon-size="14" aria-hidden="true"></span>
        <span><?php echo e(to_persian_digits(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT))); ?></span>
      </span>
      <h3 class="wc-featured__name"><?php echo e($product['name']); ?></h3>
      <?php if (!empty($product['description'])): ?>
      <p class="wc-featured__description"><?php echo e($product['description']); ?></p>
      <?php endif; ?>
      <div class="wc-featured__footer">
        <?php if ($showPrices): ?>
        <span class="wc-featured__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
        <?php endif; ?>
        <button type="button" class="wc-product__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
        <?php if ($orderingEnabled && !empty($product['isAvailable'])): ?>
        <button type="button" class="wc-product__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
</section>
