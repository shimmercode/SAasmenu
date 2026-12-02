<?php $pageTitle = 'ایجاد فروشگاه'; $headerTitle = 'ایجاد فروشگاه جدید'; $activeNav = 'stores'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="form-container">
    <form method="POST" action="<?= url('/app/stores') ?>" class="form">
        <?= csrf_field($csrf_token) ?>

        <div class="form-section">
            <h2>اطلاعات پایه</h2>
            <div class="form-group">
                <label for="name">نام فروشگاه <span style="color: var(--color-danger);">*</span></label>
                <input type="text" id="name" name="name" required placeholder="مثال: کافه آفتاب">
            </div>
            <div class="form-group">
                <label for="description">توضیحات</label>
                <textarea id="description" name="description" rows="4" placeholder="توضیح کوتاهی درباره فروشگاه شما"></textarea>
            </div>
        </div>

        <div class="form-section">
            <h2>اطلاعات تماس</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">تلفن</label>
                    <input type="tel" id="phone" name="phone" placeholder="۰۲۱-۱۲۳۴۵۶۷۸">
                </div>
                <div class="form-group">
                    <label for="email">ایمیل</label>
                    <input type="email" id="email" name="email" placeholder="info@example.com">
                </div>
            </div>
            <div class="form-group">
                <label for="address">آدرس</label>
                <textarea id="address" name="address" rows="3" placeholder="آدرس فروشگاه"></textarea>
            </div>
        </div>

        <div class="form-section">
            <h2>تنظیمات منو</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="currency_symbol">نماد ارز</label>
                    <input type="text" id="currency_symbol" name="currency_symbol" value="تومان" maxlength="10">
                </div>
                <div class="form-group">
                    <label for="numeral_system">سیستم اعداد</label>
                    <select id="numeral_system" name="numeral_system">
                        <option value="persian" selected>فارسی (۱۲۳)</option>
                        <option value="latin">لاتین (123)</option>
                    </select>
                </div>
            </div>
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="show_prices" value="1" checked>
                    نمایش قیمت‌ها
                </label>
                <label>
                    <input type="checkbox" name="show_unavailable" value="1">
                    نمایش محصولات ناموجود
                </label>
                <label>
                    <input type="checkbox" name="is_published" value="1">
                    انتشار منو
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">ایجاد فروشگاه</button>
            <a href="<?= url('/app/stores') ?>" class="btn btn-secondary">انصراف</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
