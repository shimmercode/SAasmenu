<?php
/**
 * Dark Luxury — footer. Context: $menu.
 */
$restaurant = $menu['restaurant'];
?>
<footer class="dl-footer">
  <p class="dl-footer__name"><?php echo e($restaurant['name']); ?></p>
  <div class="dl-footer__meta">
    <?php if (!empty($restaurant['address'])): ?>
    <p><?php echo e($restaurant['address']); ?></p>
    <?php endif; ?>
    <?php if (!empty($restaurant['phone'])): ?>
    <p><bdi dir="ltr"><?php echo e($restaurant['phone']); ?></bdi></p>
    <?php endif; ?>
    <?php if (!empty($restaurant['openingHours'])): ?>
    <?php foreach ($restaurant['openingHours'] as $hour): ?>
    <p><?php echo e($hour['day']); ?>: <?php echo e($hour['open']); ?> – <?php echo e($hour['close']); ?></p>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <?php if (!empty($restaurant['socialLinks'])): ?>
  <div class="dl-footer__socials">
    <?php foreach ($restaurant['socialLinks'] as $link): ?>
    <a class="dl-footer__social" href="<?php echo url($link['url']); ?>" target="_blank" rel="noopener noreferrer">
      <?php echo e($link['label']); ?>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <p class="dl-footer__note">منوی دیجیتال — تجربه‌ای متفاوت از طعم</p>
</footer>
