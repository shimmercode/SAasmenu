<?php $pageTitle = 'QR کد'; $headerTitle = 'QR کد'; $headerSubtitle = 'دانلود کد QR منوی خود'; $activeNav = 'qr'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php if (empty($stores)): ?>
<div class="empty-state">
    <div class="empty-icon">📱</div>
    <h2>هنوز فروشگاهی ندارید</h2>
    <p>ابتدا یک فروشگاه ایجاد کنید تا بتوانید QR کد دریافت کنید.</p>
    <a href="<?= url('/app/stores/create') ?>" class="btn btn-primary">ایجاد فروشگاه</a>
</div>
<?php else: ?>
<div class="qr-grid">
    <?php foreach ($stores as $store): ?>
    <div class="qr-card">
        <div class="qr-store-name">
            <h3><?= e($store['name']) ?></h3>
            <p class="qr-slug">/menu/<?= e($store['slug']) ?></p>
        </div>
        <?php if ($store['is_published']): ?>
        <div class="qr-preview">
            <div class="qr-image">
                <img src="<?= url('/app/qr/' . $store['id'] . '/download?format=png&size=300') ?>" alt="QR Code for <?= e($store['name']) ?>">
            </div>
            <p class="qr-hint">اسکن کنید تا منو باز شود</p>
        </div>
        <div class="qr-actions">
            <a href="<?= url('/menu/' . $store['slug']) ?>" class="btn btn-outline" target="_blank">مشاهده منو</a>
            <a href="<?= url('/app/qr/' . $store['id'] . '/download?format=svg&download=1') ?>" class="btn btn-secondary">دانلود SVG</a>
            <a href="<?= url('/app/qr/' . $store['id'] . '/download?format=png&download=1') ?>" class="btn btn-primary">دانلود PNG</a>
        </div>
        <?php else: ?>
        <div class="qr-unpublished">
            <p>این فروشگاه هنوز منتشر نشده است.</p>
            <a href="<?= url('/app/stores/' . $store['id'] . '/edit') ?>" class="btn btn-secondary">ویرایش و انتشار</a>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<style>
.qr-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
}
.qr-card {
    background: #fff;
    border: 1px solid var(--color-border);
    border-radius: 0.75rem;
    overflow: hidden;
}
.qr-store-name {
    padding: 1.25rem;
    border-bottom: 1px solid var(--color-border);
}
.qr-store-name h3 {
    font-size: 1.0625rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}
.qr-slug {
    font-size: 0.8125rem;
    color: var(--color-primary);
    font-family: monospace;
    direction: ltr;
    text-align: right;
}
.qr-preview {
    padding: 2rem;
    text-align: center;
    background: #FAFAFA;
}
.qr-image {
    width: 200px;
    height: 200px;
    margin: 0 auto 1rem;
    background: #fff;
    padding: 1rem;
    border-radius: 0.5rem;
    border: 1px solid var(--color-border);
}
.qr-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.qr-hint {
    font-size: 0.8125rem;
    color: var(--color-text-muted);
}
.qr-actions {
    padding: 1rem;
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}
.qr-actions .btn {
    flex: 1;
    min-width: 100px;
    justify-content: center;
}
.qr-unpublished {
    padding: 2rem;
    text-align: center;
    background: #FFFBEB;
}
.qr-unpublished p {
    color: #92400E;
    margin-bottom: 1rem;
}
</style>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
