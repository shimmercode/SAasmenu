<?php
/**
 * Warm Craft V2 — warm pills with stamp-style active state. Context: $menu.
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
<nav class="wc-nav" aria-label="دسته‌بندی‌ها">
  <ul class="wc-nav__list">
    <?php foreach ($visibleCategories as $index => $category): ?>
    <li>
      <button type="button"
              class="wc-nav__link<?php echo $index === 0 ? ' is-active' : ''; ?>"
              data-category-link="<?php echo attr($category['id']); ?>"
              aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>">
        <?php echo e($category['name']); ?>
      </button>
    </li>
    <?php endforeach; ?>
  </ul>
</nav>
