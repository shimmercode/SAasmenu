<?php
/**
 * Warm Craft — brand mark. Context: $menu, $config.
 */
$restaurant = $menu['restaurant'];
$logoMode = isset($config['logoMode']) ? (string) $config['logoMode'] : 'both';
$showMark = $logoMode === 'mark' || $logoMode === 'both';
$showWordmark = $logoMode === 'wordmark' || $logoMode === 'both';
$initial = mb_substr($restaurant['name'], 0, 1, 'UTF-8');
?>
<a class="wc-brand" href="#" aria-label="<?php echo attr($restaurant['name']); ?>">
  <?php if ($showMark): ?>
    <?php if (!empty($restaurant['logo'])): ?>
    <img class="wc-brand__logo" src="<?php echo e($restaurant['logo']['src']); ?>" alt="" width="36" height="36">
    <?php else: ?>
    <span class="wc-brand__mark" aria-hidden="true"><?php echo e($initial); ?></span>
    <?php endif; ?>
  <?php endif; ?>
  <?php if ($showWordmark): ?>
  <span class="wc-brand__name"><?php echo e($restaurant['name']); ?></span>
  <?php endif; ?>
</a>
