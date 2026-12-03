<?php
/**
 * Warm Craft V2 — layered collage hero. Context: $menu, $config.
 */
$restaurant = $menu['restaurant'];
$settings = $menu['settings'];
$showCover = !empty($config['showCover']);
$showDescription = !empty($config['showDescription']);
?>
<section class="wc-hero" aria-label="<?php echo e($restaurant['name']); ?>">
  <?php if ($showCover && !empty($restaurant['coverImage'])): ?>
  <figure class="wc-hero__image">
    <img src="<?php echo e($restaurant['coverImage']['src']); ?>"
         alt="<?php echo e(isset($restaurant['coverImage']['alt']) && $restaurant['coverImage']['alt'] !== '' ? $restaurant['coverImage']['alt'] : $restaurant['name']); ?>"
         width="<?php echo e(isset($restaurant['coverImage']['width']) ? $restaurant['coverImage']['width'] : 800); ?>"
         height="<?php echo e(isset($restaurant['coverImage']['height']) ? $restaurant['coverImage']['height'] : 1000); ?>"
         fetchpriority="high">
  </figure>
  <?php endif; ?>
  <div class="wc-hero__stamp" aria-hidden="true">پخت تازه<br>هر روز</div>
  <div class="wc-hero__text">
    <h1 class="wc-hero__title"><?php echo e($restaurant['name']); ?></h1>
    <?php if ($showDescription && !empty($restaurant['description'])): ?>
    <p class="wc-hero__description"><?php echo e($restaurant['description']); ?></p>
    <?php endif; ?>
    <div class="wc-hero__meta">
      <?php if (!empty($restaurant['address'])): ?>
      <span class="wc-hero__meta-item">
        <span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['address']); ?></span>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['phone'])): ?>
      <span class="wc-hero__meta-item">
        <span data-icon="phone" data-icon-size="16" aria-hidden="true"></span>
        <bdi dir="ltr"><?php echo e($restaurant['phone']); ?></bdi>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['openingHours'])): ?>
      <span class="wc-hero__meta-item">
        <span data-icon="clock" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['openingHours'][0]['day']); ?>: <?php echo e($restaurant['openingHours'][0]['open']); ?> – <?php echo e($restaurant['openingHours'][0]['close']); ?></span>
      </span>
      <?php endif; ?>
    </div>
    <?php if (!empty($settings['orderingEnabled'])): ?>
    <button type="button" class="wc-hero__cart" data-cart-toggle aria-expanded="false" aria-controls="wc-cart">
      <span data-icon="shopping-bag" data-icon-size="16" aria-hidden="true"></span>
      <span>سبد خرید</span>
      <span class="wc-hero__cart-count" data-cart-count hidden>۰</span>
    </button>
    <?php endif; ?>
  </div>
</section>
