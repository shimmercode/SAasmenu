<?php $pageTitle = 'فروشگاه‌ها'; $headerTitle = 'فروشگاه‌های شما'; $activeNav = 'stores'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php if (empty($stores)): ?>
<div class="empty-state">
    <div class="empty-icon">🏪</div>
    <h2>هنوز فروشگاهی ایجاد نکرده‌اید</h2>
    <p>برای شروع، اولین فروشگاه خود را ایجاد کنید.</p>
    <a href="<?= url('/app/stores/create') ?>" class="btn btn-primary">ایجاد فروشگاه</a>
</div>
<?php else: ?>
<div class="section">
    <div class="section-header">
        <h2>لیست فروشگاه‌ها</h2>
        <a href="<?= url('/app/stores/create') ?>" class="btn btn-primary">+ فروشگاه جدید</a>
    </div>
    <div class="store-list">
        <?php foreach ($stores as $store): ?>
        <div class="store-card">
            <div class="store-info">
                <h3><?= e($store['name']) ?></h3>
                <p class="store-slug">/menu/<?= e($store['slug']) ?></p>
                <div class="store-meta">
                    <span class="status-badge status-<?= $store['is_published'] ? 'published' : 'draft' ?>">
                        <?= $store['is_published'] ? 'منتشر شده' : 'پیش‌نویس' ?>
                    </span>
                </div>
            </div>
            <div class="store-actions">
                <a href="<?= url('/app/stores/' . $store['id'] . '/categories') ?>" class="btn btn-outline">دسته‌بندی‌ها</a>
                <a href="<?= url('/app/stores/' . $store['id'] . '/edit') ?>" class="btn btn-secondary">ویرایش</a>
                <?php if ($store['is_published']): ?>
                <a href="<?= url('/menu/' . $store['slug']) ?>" class="btn btn-outline" target="_blank">مشاهده منو</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
