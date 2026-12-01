<?php
/**
 * Dark Luxury — category heading (oversized serif numeral + title).
 * Context: $category, $categoryIndex.
 */
?>
<div class="dl-category__heading">
  <span class="dl-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
  <h2 class="dl-category__title"><?php echo e($category['name']); ?></h2>
  <?php if (!empty($category['description'])): ?>
  <p class="dl-category__description"><?php echo e($category['description']); ?></p>
  <?php endif; ?>
</div>
