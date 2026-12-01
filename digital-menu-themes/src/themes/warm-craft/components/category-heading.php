<?php
/**
 * Warm Craft — category heading (organic badge + title).
 * Context: $category, $categoryIndex.
 */
?>
<div class="wc-category__heading">
  <span class="wc-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
  <h2 class="wc-category__title"><?php echo e($category['name']); ?></h2>
  <?php if (!empty($category['description'])): ?>
  <p class="wc-category__description"><?php echo e($category['description']); ?></p>
  <?php endif; ?>
</div>
