<?php
/**
 * Dark Luxury V2 — quiet centered text navigation with numerals. Context: $menu.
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
<nav class="dl-nav" aria-label="دسته‌بندی‌ها">
  <ul class="dl-nav__list">
    <?php foreach ($visibleCategories as $index => $category): ?>
    <li>
      <button type="button"
              class="dl-nav__link<?php echo $index === 0 ? ' is-active' : ''; ?>"
              data-category-link="<?php echo attr($category['id']); ?>"
              aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>">
        <span class="dl-nav__num" aria-hidden="true"><?php echo e(to_persian_digits(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT))); ?></span><?php echo e($category['name']); ?>
      </button>
    </li>
    <?php endforeach; ?>
  </ul>
</nav>
