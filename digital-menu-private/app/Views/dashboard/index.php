<?php $pageTitle = 'داشبورد'; $headerTitle = 'داشبورد'; $headerSubtitle = 'نمای کلی فروشگاه شما'; $activeNav = 'dashboard'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="dashboard-overview">
    <?php if (empty($stores)): ?>
    <div class="empty-state">
        <div class="empty-icon">🏪</div>
        <h2>هنوز فروشگاهی ایجاد نکرده‌اید</h2>
        <p>برای شروع، اولین فروشگاه خود را ایجاد کنید.</p>
        <a href="<?= url('/app/stores/create') ?>" class="btn btn-primary">ایجاد فروشگاه</a>
    </div>
    <?php else: ?>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🏪</div>
            <div class="stat-info">
                <div class="stat-value"><?= count($stores) ?></div>
                <div class="stat-label">فروشگاه</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📂</div>
            <div class="stat-info">
                <div class="stat-value">-</div>
                <div class="stat-label">دسته‌بندی</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🍽️</div>
            <div class="stat-info">
                <div class="stat-value">-</div>
                <div class="stat-label">محصول</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎨</div>
            <div class="stat-info">
                <div class="stat-value"><?= e($stores[0]['selected_theme_id'] ?? 'انتخاب نشده') ?></div>
                <div class="stat-label">قالب فعال</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <h2>فروشگاه‌های شما</h2>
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
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
