<?php $pageTitle = 'ویرایش فروشگاه'; $headerTitle = 'ویرایش فروشگاه'; $activeNav = 'stores'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="form-container">
    <form method="POST" action="<?= url('/app/stores/' . $store['id']) ?>" class="form" enctype="multipart/form-data">
        <?= csrf_field($csrf_token) ?>

        <div class="form-section">
            <h2>اطلاعات پایه</h2>
            <div class="form-group">
                <label for="name">نام فروشگاه</label>
                <input type="text" id="name" name="name" value="<?= e($store['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="description">توضیحات</label>
                <textarea id="description" name="description" rows="4"><?= e($store['description']) ?></textarea>
            </div>
        </div>

        <div class="form-section">
            <h2>اطلاعات تماس</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">تلفن</label>
                    <input type="tel" id="phone" name="phone" value="<?= e($store['phone']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">ایمیل</label>
                    <input type="email" id="email" name="email" value="<?= e($store['email']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="address">آدرس</label>
                <textarea id="address" name="address" rows="3"><?= e($store['address']) ?></textarea>
            </div>
        </div>

        <div class="form-section">
            <h2>تنظیمات منو</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="currency_symbol">نماد ارز</label>
                    <input type="text" id="currency_symbol" name="currency_symbol" value="<?= e($store['currency_symbol']) ?>" maxlength="10">
                </div>
                <div class="form-group">
                    <label for="numeral_system">سیستم اعداد</label>
                    <select id="numeral_system" name="numeral_system">
                        <option value="persian" <?= $store['numeral_system'] === 'persian' ? 'selected' : '' ?>>فارسی</option>
                        <option value="latin" <?= $store['numeral_system'] === 'latin' ? 'selected' : '' ?>>لاتین</option>
                    </select>
                </div>
            </div>
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="show_prices" value="1" <?= $store['show_prices'] ? 'checked' : '' ?>>
                    نمایش قیمت‌ها
                </label>
                <label>
                    <input type="checkbox" name="show_unavailable" value="1" <?= $store['show_unavailable'] ? 'checked' : '' ?>>
                    نمایش محصولات ناموجود
                </label>
                <label>
                    <input type="checkbox" name="is_published" value="1" <?= $store['is_published'] ? 'checked' : '' ?>>
                    انتشار منو
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="<?= url('/app/stores') ?>" class="btn btn-secondary">انصراف</a>
            <button type="button" class="btn btn-danger" onclick="if(confirm('آیا مطمئن هستید؟')) { document.getElementById('delete-form').submit(); }">حذف فروشگاه</button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="<?= url('/app/stores/' . $store['id'] . '/delete') ?>" style="display:none;">
        <?= csrf_field($csrf_token) ?>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
