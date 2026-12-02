<?php $pageTitle = 'قالب‌ها'; $headerTitle = 'قالب‌های منو'; $headerSubtitle = 'قالب نمایش منوی خود را انتخاب کنید'; $activeNav = 'themes'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php if (!empty($stores)): ?>
<div class="section" style="margin-bottom: 1.5rem;">
    <div style="padding: 1rem 1.5rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <label for="store-select" style="font-weight: 600; white-space: nowrap;">انتخاب فروشگاه:</label>
        <select id="store-select" style="padding: 0.5rem 0.875rem; border: 1px solid var(--color-border); border-radius: 0.5rem; font-family: inherit; font-size: 0.9375rem; min-width: 200px;">
            <?php foreach ($stores as $s): ?>
            <option value="<?= e($s['id']) ?>" data-theme="<?= e($s['selected_theme_id'] ?? '') ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<?php endif; ?>

<div class="themes-grid">
    <?php if (empty($themes)): ?>
    <div class="empty-state">
        <div class="empty-icon">🎨</div>
        <h2>قالبی موجود نیست</h2>
        <p>قالب‌ها هنوز بارگذاری نشده‌اند.</p>
    </div>
    <?php else: ?>
    <?php foreach ($themes as $theme): ?>
    <div class="theme-card <?= ($theme['id'] === ($selectedTheme ?? '')) ? 'active' : '' ?>">
        <div class="theme-preview">
            <?php if (!empty($theme['preview_image'])): ?>
            <img src="<?= e($theme['preview_image']) ?>" alt="<?= e($theme['name']) ?>">
            <?php else: ?>
            <div class="theme-placeholder">🎨</div>
            <?php endif; ?>
        </div>
        <div class="theme-info">
            <h3><?= e($theme['name']) ?></h3>
            <p class="theme-description"><?= e(str_truncate($theme['description'] ?? '', 80)) ?></p>
            <div class="theme-meta">
                <span class="theme-style"><?= e($theme['style'] ?? 'مدرن') ?></span>
                <?php if ($theme['id'] === ($selectedTheme ?? '')): ?>
                <span class="status-badge status-published">فعال</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="theme-actions">
            <?php if ($theme['id'] === ($selectedTheme ?? '')): ?>
            <button class="btn btn-secondary" disabled>قالب فعال</button>
            <?php else: ?>
            <form method="POST" action="<?= url('/app/themes/select') ?>" class="theme-select-form">
                <?= csrf_field($csrf_token) ?>
                <input type="hidden" name="theme_id" value="<?= e($theme['id']) ?>">
                <input type="hidden" name="store_id" value="<?= e($stores[0]['id'] ?? '') ?>" class="theme-store-id">
                <button type="submit" class="btn btn-primary">انتخاب این قالب</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
.themes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}
.theme-card {
    background: #fff;
    border: 2px solid var(--color-border);
    border-radius: 0.75rem;
    overflow: hidden;
    transition: all 0.2s;
}
.theme-card:hover {
    border-color: var(--color-primary);
    box-shadow: 0 4px 12px rgba(79,70,229,0.1);
}
.theme-card.active {
    border-color: var(--color-primary);
    background: #EEF2FF;
}
.theme-preview {
    aspect-ratio: 16/10;
    background: #F3F4F6;
    overflow: hidden;
    display: grid;
    place-items: center;
}
.theme-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.theme-placeholder {
    font-size: 3rem;
    opacity: 0.3;
}
.theme-info {
    padding: 1rem;
}
.theme-info h3 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 0.375rem;
}
.theme-description {
    font-size: 0.8125rem;
    color: var(--color-text-muted);
    margin-bottom: 0.75rem;
    line-height: 1.5;
}
.theme-meta {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}
.theme-style {
    font-size: 0.75rem;
    background: #F3F4F6;
    color: var(--color-text);
    padding: 0.1875rem 0.625rem;
    border-radius: 999px;
}
.theme-actions {
    padding: 0 1rem 1rem;
}
.theme-actions form {
    margin: 0;
}
.theme-actions .btn {
    width: 100%;
}
</style>

<script>
(function() {
    var selector = document.getElementById('store-select');
    if (selector) {
        selector.addEventListener('change', function() {
            var storeId = this.value;
            var fields = document.querySelectorAll('.theme-store-id');
            for (var i = 0; i < fields.length; i++) {
                fields[i].value = storeId;
            }
        });
    }
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
