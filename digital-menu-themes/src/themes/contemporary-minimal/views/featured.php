<?php
/**
 * Contemporary Minimal — featured (asymmetric editorial blocks). Context: $menu.
 */
$featured = isset($menu['featuredProducts']) ? $menu['featuredProducts'] : array();
if (empty($featured)) {
    return;
}
$currency = $menu['restaurant']['currency'];
$showPrices = !empty($menu['settings']['showPrices']);
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<section class="cm-featured" aria-label="پیشنهادها">
  <h2 class="cm-featured__heading-title">پیشنهادهای امروز</h2>
  <p class="cm-featured__heading-note">انتخاب‌های تازه و محبوب این فصل</p>
  <?php foreach ($featured as $index => $product): ?>
  <article class="cm-featured__item" data-reveal>
    <?php if (!empty($product['image'])): ?>
    <figure class="cm-featured__media">
      <img src="<?php echo e($product['image']['src']); ?>"
           alt="<?php echo e(isset($product['image']['alt']) && $product['image']['alt'] !== '' ? $product['image']['alt'] : $product['name']); ?>"
           width="<?php echo e(isset($product['image']['width']) ? $product['image']['width'] : 800); ?>"
           height="<?php echo e(isset($product['image']['height']) ? $product['image']['height'] : 600); ?>"
           loading="lazy">
    </figure>
    <?php endif; ?>
    <div class="cm-featured__body">
      <span class="cm-featured__kicker"><?php echo e(to_persian_digits(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT))); ?></span>
      <h3 class="cm-featured__name"><?php echo e($product['name']); ?></h3>
      <?php if (!empty($product['description'])): ?>
      <p class="cm-featured__description"><?php echo e($product['description']); ?></p>
      <?php endif; ?>
      <div class="cm-featured__footer">
        <?php if ($showPrices): ?>
        <span class="cm-featured__price"><?php echo e(format_price($product['price'], $currency)); ?></span>
        <?php endif; ?>
        <button type="button" class="cm-item__open" data-product-open="<?php echo attr($product['id']); ?>">جزئیات</button>
        <?php if ($orderingEnabled && !empty($product['isAvailable'])): ?>
        <button type="button" class="cm-item__add" data-cart-add="<?php echo attr($product['id']); ?>">افزودن</button>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
</section>
