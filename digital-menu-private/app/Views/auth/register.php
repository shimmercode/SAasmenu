<?php $pageTitle = 'ثبت‌نام'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت‌نام — منوی دیجیتال</title>
    <link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>">
    <style>
        :root {
            --font-primary: "Yekan Bakh", "Vazirmatn", system-ui, sans-serif;
            --color-primary: #4F46E5;
        }
        body.auth-page {
            font-family: var(--font-primary);
            background: #1E1B4B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
        }
        .auth-card {
            background: #fff;
            border-radius: 1rem;
            padding: 2.5rem;
            width: min(400px, 92vw);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .auth-brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-brand h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1E1B4B;
        }
        .auth-brand p {
            color: #6B7280;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .auth-form .form-group {
            margin-bottom: 1rem;
        }
        .auth-form label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.375rem;
        }
        .auth-form input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid #E5E7EB;
            border-radius: 0.5rem;
            font-family: inherit;
            font-size: 0.9375rem;
        }
        .auth-form input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .auth-form .btn-submit {
            width: 100%;
            padding: 0.75rem;
            background: var(--color-primary);
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        .auth-form .btn-submit:hover {
            background: #4338CA;
        }
        .auth-links {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.875rem;
            color: #6B7280;
        }
        .auth-links a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
        }
        .auth-error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .errors-list {
            background: #FEE2E2;
            color: #991B1B;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .errors-list ul { margin: 0.5rem 1rem 0; }
        .errors-list li { margin-bottom: 0.25rem; }
    </style>
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <h1>📋 منوی دیجیتال</h1>
            <p>حساب کاربری جدید ایجاد کنید</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="errors-list">
            <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('/app/register') ?>" class="auth-form">
            <?= csrf_field($csrf_token ?? '') ?>
            <div class="form-group">
                <label for="name">نام</label>
                <input type="text" id="name" name="name" required autofocus value="<?= e($old['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">ایمیل</label>
                <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirm">تکرار رمز عبور</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
            <button type="submit" class="btn-submit">ثبت‌نام</button>
        </form>

        <div class="auth-links">
            قبلاً ثبت‌نام کرده‌اید؟ <a href="<?= url('/app/login') ?>">وارد شوید</a>
        </div>
    </div>
</body>
</html>
