<?php
/**
 * Contemporary Minimal — category heading (index numeral + title).
 * Context: $category, $categoryIndex.
 */
?>
<div class="cm-category__heading">
  <span class="cm-category__index" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($categoryIndex + 1), 2, '0', STR_PAD_LEFT))); ?></span>
  <h2 class="cm-category__title"><?php echo e($category['name']); ?></h2>
</div>
<?php if (!empty($category['description'])): ?>
<p class="cm-category__description"><?php echo e($category['description']); ?></p>
<?php endif; ?>
