<?php
/**
 * Contemporary Minimal — header + intro. Context: $menu, $config.
 */
$restaurant = $menu['restaurant'];
$settings = $menu['settings'];
$showCover = !empty($config['showCover']);
$showDescription = !empty($config['showDescription']);
?>
<header class="cm-header">
  <div class="cm-header__inner">
    <?php include $themeDir . '/components/brand-mark.php'; ?>
    <div class="cm-header__actions">
      <?php if (!empty($settings['orderingEnabled'])): ?>
      <button type="button" class="cm-cart-toggle" data-cart-toggle aria-expanded="false" aria-controls="cm-cart">
        <span data-icon="shopping-bag" data-icon-size="18" aria-hidden="true"></span>
        <span>سبد خرید</span>
        <span class="cm-cart-toggle__count" data-cart-count hidden>۰</span>
      </button>
      <?php endif; ?>
    </div>
  </div>
</header>

<section class="cm-intro" aria-label="<?php echo e($restaurant['name']); ?>">
  <div class="cm-intro__text">
    <p class="cm-intro__eyebrow">منوی دیجیتال</p>
    <h1 class="cm-intro__title"><?php echo e($restaurant['name']); ?></h1>
    <?php if ($showDescription && !empty($restaurant['description'])): ?>
    <p class="cm-intro__description"><?php echo e($restaurant['description']); ?></p>
    <?php endif; ?>
    <div class="cm-intro__meta">
      <?php if (!empty($restaurant['address'])): ?>
      <span class="cm-intro__meta-item">
        <span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['address']); ?></span>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['phone'])): ?>
      <span class="cm-intro__meta-item">
        <span data-icon="phone" data-icon-size="16" aria-hidden="true"></span>
        <bdi dir="ltr"><?php echo e($restaurant['phone']); ?></bdi>
      </span>
      <?php endif; ?>
      <?php if (!empty($restaurant['openingHours'])): ?>
      <span class="cm-intro__meta-item">
        <span data-icon="clock" data-icon-size="16" aria-hidden="true"></span>
        <span><?php echo e($restaurant['openingHours'][0]['day']); ?>: <?php echo e($restaurant['openingHours'][0]['open']); ?> – <?php echo e($restaurant['openingHours'][0]['close']); ?></span>
      </span>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($showCover && !empty($restaurant['coverImage'])): ?>
  <figure class="cm-intro__cover">
    <img src="<?php echo e($restaurant['coverImage']['src']); ?>"
         alt="<?php echo e(isset($restaurant['coverImage']['alt']) && $restaurant['coverImage']['alt'] !== '' ? $restaurant['coverImage']['alt'] : $restaurant['name']); ?>"
         width="<?php echo e(isset($restaurant['coverImage']['width']) ? $restaurant['coverImage']['width'] : 1000); ?>"
         height="<?php echo e(isset($restaurant['coverImage']['height']) ? $restaurant['coverImage']['height'] : 750); ?>"
         fetchpriority="high">
  </figure>
  <?php endif; ?>
</section>
