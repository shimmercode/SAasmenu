<?php
/**
 * Dark Luxury V2 — full-bleed hero. Context: $menu, $config.
 */
$restaurant = $menu['restaurant'];
$settings = $menu['settings'];
$showCover = !empty($config['showCover']);
$showDescription = !empty($config['showDescription']);
?>
<header class="dl-hero">
  <?php if ($showCover && !empty($restaurant['coverImage'])): ?>
  <figure class="dl-hero__image">
    <img src="<?php echo e($restaurant['coverImage']['src']); ?>"
         alt="<?php echo e(isset($restaurant['coverImage']['alt']) && $restaurant['coverImage']['alt'] !== '' ? $restaurant['coverImage']['alt'] : $restaurant['name']); ?>"
         width="<?php echo e(isset($restaurant['coverImage']['width']) ? $restaurant['coverImage']['width'] : 1600); ?>"
         height="<?php echo e(isset($restaurant['coverImage']['height']) ? $restaurant['coverImage']['height'] : 900); ?>"
         fetchpriority="high">
  </figure>
  <?php endif; ?>
  <div class="dl-hero__bar">
    <a class="dl-hero__brand" href="#" aria-label="<?php echo attr($restaurant['name']); ?>"><?php echo e($restaurant['name']); ?></a>
    <?php if (!empty($settings['orderingEnabled'])): ?>
    <button type="button" class="dl-hero__cart" data-cart-toggle aria-expanded="false" aria-controls="dl-cart">
      <span data-icon="shopping-bag" data-icon-size="16" aria-hidden="true"></span>
      <span>سبد خرید</span>
      <span class="dl-hero__cart-count" data-cart-count hidden>۰</span>
    </button>
    <?php endif; ?>
  </div>
  <div class="dl-hero__text">
    <div class="dl-hero__rule" aria-hidden="true"></div>
    <p class="dl-hero__kicker">منوی دیجیتال</p>
    <h1 class="dl-hero__title"><?php echo e($restaurant['name']); ?></h1>
    <?php if ($showDescription && !empty($restaurant['description'])): ?>
    <p class="dl-hero__description"><?php echo e($restaurant['description']); ?></p>
    <?php endif; ?>
    <div class="dl-hero__meta">
      <?php if (!empty($restaurant['address'])): ?>
      <span class="dl-hero__meta-item">
        <span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['address']); ?></span>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['phone'])): ?>
      <span class="dl-hero__meta-item">
        <span data-icon="phone" data-icon-size="16" aria-hidden="true"></span>
        <bdi dir="ltr"><?php echo e($restaurant['phone']); ?></bdi>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['openingHours'])): ?>
      <span class="dl-hero__meta-item">
        <span data-icon="clock" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['openingHours'][0]['day']); ?>: <?php echo e($restaurant['openingHours'][0]['open']); ?> – <?php echo e($restaurant['openingHours'][0]['close']); ?></span>
      </span>
      <?php endif; ?>
    </div>
  </div>
</header>
