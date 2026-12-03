<?php
/**
 * Dark Luxury V2 — horizontal snap rail of large 3:4 cards. Context: $menu.
 */
$featured = isset($menu['featuredProducts']) ? $menu['featuredProducts'] : array();
if (empty($featured)) {
    return;
}
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<section class="dl-featured" aria-label="پیشنهاد سرآشپز">
  <div class="dl-featured__heading">
    <h2 class="dl-featured__heading-title">پیشنهاد سرآشپز</h2>
    <span class="dl-featured__heading-line" aria-hidden="true"></span>
  </div>
  <div class="dl-featured__rail">
    <?php foreach ($featured as $product): ?>
    <article class="dl-featured__card" data-reveal>
      <?php if (!empty($product['image'])): ?>
      <figure class="dl-featured__media">
        <img src="<?php echo e($product['image']['src']); ?>"
             alt="<?php echo e(isset($product['image']['alt']) && $product['image']['alt'] !== '' ? $product['image']['alt'] : $product['name']); ?>"
             width="<?php echo e(isset($product['image']['width']) ? $product['image']['width'] : 600); ?>"
             height="<?php echo e(isset($product['image']['height']) ? $product['image']['height'] : 800); ?>"
             loading="lazy">
      </figure>
      <?php endif; ?>
      <h3 class="dl-featured__name"><?php echo e($product['name']); ?></h3>
      <?php if (!empty($product['description'])): ?>
      <p class="dl-featured__description"><?php echo e($product['description']); ?></p>
      <?php endif; ?>
      <div class="dl-featured__footer">
        <?php if ($showPrices): ?>
        <span class="dl-featured__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
        <?php endif; ?>
        <button type="button" class="dl-dish__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
        <?php if ($orderingEnabled && !empty($product['isAvailable'])): ?>
        <button type="button" class="dl-dish__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
        <?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
