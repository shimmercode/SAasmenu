<?php $pageTitle = 'دسته‌بندی‌ها'; $headerTitle = 'دسته‌بندی‌ها'; $headerSubtitle = e($store['name']); $activeNav = 'stores'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="section">
    <div class="section-header">
        <h2>دسته‌بندی‌های منو</h2>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('add-category-form').style.display='block'">+ دسته‌بندی جدید</button>
    </div>

    <?php if (empty($categories)): ?>
    <div class="empty-state">
        <div class="empty-icon">📂</div>
        <h2>هنوز دسته‌بندی ایجاد نکرده‌اید</h2>
        <p>اولین دسته‌بندی را برای منوی خود ایجاد کنید.</p>
    </div>
    <?php else: ?>
    <div class="category-list">
        <?php foreach ($categories as $category): ?>
        <div class="category-item" data-category-id="<?= $category['id'] ?>">
            <div class="category-info">
                <h3><?= e($category['name']) ?></h3>
                <?php if (!empty($category['description'])): ?>
                <p><?= e(str_truncate($category['description'], 100)) ?></p>
                <?php endif; ?>
                <div class="category-meta">
                    <span class="status-badge status-<?= $category['is_visible'] ? 'visible' : 'hidden' ?>">
                        <?= $category['is_visible'] ? 'قابل مشاهده' : 'مخفی' ?>
                    </span>
                    <span>ترتیب: <?= to_persian_digits($category['sort_order']) ?></span>
                </div>
            </div>
            <div class="category-actions">
                <a href="<?= url('/app/stores/' . $store['id'] . '/categories/' . $category['id'] . '/products') ?>" class="btn btn-outline">محصولات</a>
                <button type="button" class="btn btn-secondary" onclick="editCategory(<?= $category['id'] ?>, '<?= e($category['name']) ?>')">ویرایش</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Add Category Modal -->
<div id="add-category-form" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>دسته‌بندی جدید</h2>
            <button type="button" class="modal-close" onclick="this.closest('.modal').style.display='none'">✕</button>
        </div>
        <form method="POST" action="<?= url('/app/stores/' . $store['id'] . '/categories') ?>">
            <?= csrf_field($csrf_token) ?>
            <div class="form-group">
                <label for="cat-name">نام دسته‌بندی</label>
                <input type="text" id="cat-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="cat-description">توضیحات</label>
                <textarea id="cat-description" name="description" rows="3"></textarea>
            </div>
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_visible" value="1" checked>
                    قابل مشاهده
                </label>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">ایجاد</button>
                <button type="button" class="btn btn-secondary" onclick="this.closest('.modal').style.display='none'">انصراف</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(id, name) {
    // In production, this would open an edit modal
    alert('ویرایش دسته‌بندی: ' + name);
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
