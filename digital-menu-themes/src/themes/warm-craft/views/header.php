<?php
/**
 * Warm Craft — header + intro. Context: $menu, $config.
 */
$restaurant = $menu['restaurant'];
$settings = $menu['settings'];
$showCover = !empty($config['showCover']);
$showDescription = !empty($config['showDescription']);
?>
<header class="wc-header">
  <div class="wc-header__inner">
    <?php include $themeDir . '/components/brand-mark.php'; ?>
    <div class="wc-header__actions">
      <?php if (!empty($settings['orderingEnabled'])): ?>
      <button type="button" class="wc-cart-toggle" data-cart-toggle aria-expanded="false" aria-controls="wc-cart">
        <span data-icon="shopping-bag" data-icon-size="18" aria-hidden="true"></span>
        <span>سبد خرید</span>
        <span class="wc-cart-toggle__count" data-cart-count hidden>۰</span>
      </button>
      <?php endif; ?>
    </div>
  </div>
</header>

<section class="wc-intro" aria-label="<?php echo e($restaurant['name']); ?>">
  <div class="wc-intro__text">
    <p class="wc-intro__eyebrow">
      <span data-icon="wheat" data-icon-size="16" aria-hidden="true"></span>
      <span>پخت تازه، هر روز</span>
    </p>
    <h1 class="wc-intro__title"><?php echo e($restaurant['name']); ?></h1>
    <?php if ($showDescription && !empty($restaurant['description'])): ?>
    <p class="wc-intro__description"><?php echo e($restaurant['description']); ?></p>
    <?php endif; ?>
    <div class="wc-intro__meta">
      <?php if (!empty($restaurant['address'])): ?>
      <span class="wc-intro__meta-item">
        <span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['address']); ?></span>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['phone'])): ?>
      <span class="wc-intro__meta-item">
        <span data-icon="phone" data-icon-size="16" aria-hidden="true"></span>
        <bdi dir="ltr"><?php echo e($restaurant['phone']); ?></bdi>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['openingHours'])): ?>
      <span class="wc-intro__meta-item">
        <span data-icon="clock" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['openingHours'][0]['day']); ?>: <?php echo e($restaurant['openingHours'][0]['open']); ?> – <?php echo e($restaurant['openingHours'][0]['close']); ?></span>
      </span>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($showCover && !empty($restaurant['coverImage'])): ?>
  <figure class="wc-intro__cover">
    <img src="<?php echo e($restaurant['coverImage']['src']); ?>"
         alt="<?php echo e(isset($restaurant['coverImage']['alt']) && $restaurant['coverImage']['alt'] !== '' ? $restaurant['coverImage']['alt'] : $restaurant['name']); ?>"
         width="<?php echo e(isset($restaurant['coverImage']['width']) ? $restaurant['coverImage']['width'] : 800); ?>"
         height="<?php echo e(isset($restaurant['coverImage']['height']) ? $restaurant['coverImage']['height'] : 1000); ?>"
         fetchpriority="high">
  </figure>
  <?php endif; ?>
</section>
