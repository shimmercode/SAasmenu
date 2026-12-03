<?php
/**
 * Contemporary Minimal V2 — vertical numbered index. Context: $menu.
 */
$visibleCategories = array();
foreach ($menu['categories'] as $category) {
    if (!empty($category['isVisible'])) {
        $visibleCategories[] = $category;
    }
}
if (empty($visibleCategories)) {
    return;
}
?>
<nav class="cm-index" aria-label="دسته‌بندی‌ها">
  <?php foreach ($visibleCategories as $index => $category): ?>
  <button type="button"
          class="cm-index__item<?php echo $index === 0 ? ' is-active' : ''; ?>"
          data-category-link="<?php echo attr($category['id']); ?>"
          aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>">
    <span class="cm-index__num" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT))); ?></span>
    <span><?php echo e($category['name']); ?></span>
  </button>
  <?php endforeach; ?>
</nav>
