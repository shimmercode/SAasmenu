<?php $pageTitle = 'محصولات'; $headerTitle = 'محصولات'; $headerSubtitle = e($store['name']) . ' — ' . e($category['name']); $activeNav = 'stores'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="section">
    <div class="section-header">
        <h2>محصولات «<?= e($category['name']) ?>»</h2>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('add-product-form').style.display='flex'">+ محصول جدید</button>
    </div>

    <?php if (empty($products)): ?>
    <div class="empty-state">
        <div class="empty-icon">🍽️</div>
        <h2>هنوز محصولی ثبت نشده</h2>
        <p>اولین محصول این دسته‌بندی را اضافه کنید.</p>
    </div>
    <?php else: ?>
    <div style="overflow-x: auto;">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid var(--color-border);">
                <th style="padding: 0.75rem 1rem; text-align: right; font-size: 0.8125rem; color: var(--color-text-muted); font-weight: 600;">محصول</th>
                <th style="padding: 0.75rem 1rem; text-align: right; font-size: 0.8125rem; color: var(--color-text-muted); font-weight: 600;">قیمت</th>
                <th style="padding: 0.75rem 1rem; text-align: right; font-size: 0.8125rem; color: var(--color-text-muted); font-weight: 600;">وضعیت</th>
                <th style="padding: 0.75rem 1rem; text-align: right; font-size: 0.8125rem; color: var(--color-text-muted); font-weight: 600;">عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr style="border-bottom: 1px solid var(--color-border);">
                <td style="padding: 0.75rem 1rem;">
                    <div style="font-weight: 600; font-size: 0.9375rem;"><?= e($product['name']) ?></div>
                    <?php if (!empty($product['description'])): ?>
                    <div style="font-size: 0.8125rem; color: var(--color-text-muted);"><?= e(str_truncate($product['description'], 60)) ?></div>
                    <?php endif; ?>
                    <?php if ($product['is_featured']): ?>
                    <span style="font-size: 0.75rem; background: #FEF3C7; color: #92400E; padding: 0.125rem 0.5rem; border-radius: 999px;">ویژه</span>
                    <?php endif; ?>
                </td>
                <td style="padding: 0.75rem 1rem; font-weight: 600;"><?= e(format_price($product['price'], $store['currency_symbol'] ?? 'تومان', $store['numeral_system'] ?? 'persian')) ?></td>
                <td style="padding: 0.75rem 1rem;">
                    <span class="status-badge status-<?= $product['is_available'] ? 'published' : 'error' ?>">
                        <?= $product['is_available'] ? 'موجود' : 'ناموجود' ?>
                    </span>
                </td>
                <td style="padding: 0.75rem 1rem;">
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-secondary" style="padding: 0.25rem 0.625rem; font-size: 0.75rem;" onclick="editProduct(<?= $product['id'] ?>)">ویرایش</button>
                        <button class="btn btn-danger" style="padding: 0.25rem 0.625rem; font-size: 0.75rem;" data-confirm="آیا مطمئن هستید؟">حذف</button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<div class="section" style="margin-top: 1rem; padding: 1rem;">
    <a href="<?= url('/app/stores/' . $store['id'] . '/categories') ?>" class="btn btn-outline">← بازگشت به دسته‌بندی‌ها</a>
</div>

<!-- Add Product Modal -->
<div id="add-product-form" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>محصول جدید</h2>
            <button type="button" class="modal-close" onclick="this.closest('.modal').style.display='none'">✕</button>
        </div>
        <form method="POST" action="<?= url('/app/stores/' . $store['id'] . '/categories/' . $category['id'] . '/products') ?>" enctype="multipart/form-data">
            <?= csrf_field($csrf_token) ?>
            <div class="form-group">
                <label for="prod-name">نام محصول</label>
                <input type="text" id="prod-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="prod-description">توضیحات</label>
                <textarea id="prod-description" name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="prod-price">قیمت (<?= e($store['currency_symbol'] ?? 'تومان') ?>)</label>
                <input type="number" id="prod-price" name="price" min="0" required>
            </div>
            <div class="form-group">
                <label for="prod-image">تصویر محصول</label>
                <input type="file" id="prod-image" name="images[]" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group checkbox-group">
                <label><input type="checkbox" name="is_available" value="1" checked> موجود</label>
                <label><input type="checkbox" name="is_featured" value="1"> ویژه</label>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">ایجاد محصول</button>
                <button type="button" class="btn btn-secondary" onclick="this.closest('.modal').style.display='none'">انصراف</button>
            </div>
        </form>
    </div>
</div>

<script>
function editProduct(id) {
    alert('ویرایش محصول #' + id);
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
