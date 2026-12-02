<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e($csrf_token ?? '') ?>">
    <title><?= e($pageTitle ?? 'منوی دیجیتال') ?></title>
    <link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>">
    <style>
        :root {
            --font-primary: "Yekan Bakh", "Vazirmatn", system-ui, -apple-system, sans-serif;
            --color-primary: #4F46E5;
            --color-primary-dark: #4338CA;
            --color-bg: #F9FAFB;
            --color-surface: #FFFFFF;
            --color-border: #E5E7EB;
            --color-text: #111827;
            --color-text-muted: #6B7280;
            --color-success: #10B981;
            --color-danger: #EF4444;
            --color-warning: #F59E0B;
            --sidebar-width: 260px;
            --header-height: 64px;
        }
    </style>
</head>
<body class="dashboard">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="sidebar-logo">📋</span>
            <span class="sidebar-title">منوی دیجیتال</span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('/app/dashboard') ?>" class="nav-item <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-icon">🏠</span>
                <span class="nav-label">داشبورد</span>
            </a>
            <a href="<?= url('/app/stores') ?>" class="nav-item <?= ($activeNav ?? '') === 'stores' ? 'active' : '' ?>">
                <span class="nav-icon">🏪</span>
                <span class="nav-label">فروشگاه‌ها</span>
            </a>
            <a href="<?= url('/app/themes') ?>" class="nav-item <?= ($activeNav ?? '') === 'themes' ? 'active' : '' ?>">
                <span class="nav-icon">🎨</span>
                <span class="nav-label">قالب‌ها</span>
            </a>
            <a href="<?= url('/app/qr') ?>" class="nav-item <?= ($activeNav ?? '') === 'qr' ? 'active' : '' ?>">
                <span class="nav-icon">📱</span>
                <span class="nav-label">QR کد</span>
            </a>
        </nav>
        <div class="sidebar-user">
            <div class="user-avatar"><?= mb_substr($currentUser['name'] ?? 'U', 0, 1) ?></div>
            <div class="user-info">
                <div class="user-name"><?= e($currentUser['name'] ?? '') ?></div>
                <div class="user-email"><?= e($currentUser['email'] ?? '') ?></div>
            </div>
            <a href="<?= url('/app/logout') ?>" class="user-logout" title="خروج">🚪</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="header-title">
                <h1><?= e($headerTitle ?? '') ?></h1>
                <?php if (!empty($headerSubtitle)): ?>
                <p class="header-subtitle"><?= e($headerSubtitle) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($headerActions)): ?>
            <div class="header-actions">
                <?= $headerActions ?>
            </div>
            <?php endif; ?>
        </header>

        <div class="content-body">
            <?php if ($flash = get_flash()): ?>
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
            <?php endif; ?>
