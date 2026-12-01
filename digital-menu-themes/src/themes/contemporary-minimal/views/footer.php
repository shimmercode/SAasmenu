<?php
/**
 * Contemporary Minimal — footer. Context: $menu.
 */
$restaurant = $menu['restaurant'];
?>
<footer class="cm-footer">
  <div class="cm-footer__inner">
    <p class="cm-footer__name"><?php echo e($restaurant['name']); ?></p>
    <div class="cm-footer__meta">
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
    <div class="cm-footer__socials">
      <?php foreach ($restaurant['socialLinks'] as $link): ?>
      <a class="cm-footer__social" href="<?php echo url($link['url']); ?>" target="_blank" rel="noopener noreferrer">
        <?php echo e($link['label']); ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p class="cm-footer__note">منوی دیجیتال — تازه، ساده، خوش‌طعم</p>
  </div>
</footer>
