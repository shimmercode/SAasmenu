<?php
/**
 * Token-Protected One-Time cPanel Installer & Migration Tool
 *
 * SECURITY POLICY:
 * - Locked (HTTP 403) by default unless BOTH:
 *     1) CPANEL_INSTALL_TOKEN (>= 32 chars) is set in private `.env`
 *     2) `storage/install.lock` does NOT exist
 * - Never executes migrations on GET requests or via URL query tokens.
 * - Requires POST + timing-safe hash_equals() token verification.
 * - Automatically writes `storage/install.lock` once migrations succeed.
 * - DELETE this file from `public/` immediately after installation.
 */

require __DIR__ . '/../bootstrap/app.php';

use App\Services\Migration\MigrationRunner;

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$lockFile = STORAGE_PATH . '/install.lock';
$expectedToken = (string)(getenv('CPANEL_INSTALL_TOKEN') ?: '');

if (is_file($lockFile)) {
    http_response_code(403);
    exit('Installer is locked (storage/install.lock exists). Delete public/cpanel-install.php.');
}

if (strlen($expectedToken) < 32) {
    http_response_code(403);
    exit('Installer disabled. Set CPANEL_INSTALL_TOKEN (>= 32 chars) in private .env or use CLI migrate.php.');
}

$providedToken = (string)($_POST['token'] ?? ($_SERVER['HTTP_X_INSTALL_TOKEN'] ?? ''));
$isAuthenticated = ($providedToken !== '' && hash_equals($expectedToken, $providedToken));

$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? (string)($_POST['action'] ?? 'check') : 'login';
$output = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isAuthenticated) {
        http_response_code(403);
        $error = 'توکن نصب نامعتبر است.';
    } else {
        $config = require CONFIG_PATH . '/app.php';
        $dbCfg = $config['database'];
        $requiredExts = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'curl', 'fileinfo', 'openssl', 'ctype', 'session'];
        $extStatus = [];
        foreach ($requiredExts as $ext) {
            $extStatus[$ext] = extension_loaded($ext);
        }

        if ($action === 'check') {
            $dbOk = false;
            $dbMsg = '';
            try {
                $pdo = app('db')->getConnection();
                $dbMsg = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
                $dbOk = true;
            } catch (\Throwable $e) {
                $dbMsg = 'خطا در اتصال به دیتابیس (تنظیمات .env و مجوز کاربر را بررسی کنید).';
            }
            $output = [
                'php_version' => PHP_VERSION,
                'extensions' => $extStatus,
                'db_ok' => $dbOk,
                'db_info' => $dbMsg,
                'storage_writable' => is_writable(STORAGE_PATH . '/logs'),
                'uploads_writable' => is_dir(PUBLIC_PATH . '/uploads') ? is_writable(PUBLIC_PATH . '/uploads') : is_writable(PUBLIC_PATH),
            ];
        } elseif (in_array($action, ['status', 'dry-run', 'baseline', 'inspect', 'migrate'], true)) {
            try {
                $pdo = app('db')->getConnection();
                $runner = new MigrationRunner($pdo, BASE_PATH . '/database/migrations', $dbCfg);
                $res = $runner->run([
                    'status' => $action === 'status',
                    'dry_run' => $action === 'dry-run',
                    'baseline' => $action === 'baseline',
                    'inspect' => $action === 'inspect',
                ]);
                $output = $res;
                if ($action === 'migrate' && $res['exit_code'] === 0) {
                    @file_put_contents($lockFile, 'Locked at ' . gmdate('c') . "\n");
                }
            } catch (\Throwable $e) {
                $error = 'خطای اجرا: جزئیات را در storage/logs/error.log بررسی کنید.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>نصب امن SaaS Digital Menu (cPanel)</title>
<style>
body { font-family: Tahoma, sans-serif; background:#0f172a; color:#e2e8f0; margin:0; padding:24px; line-height:1.7; }
.card { max-width:780px; margin:0 auto; background:#1e293b; border:1px solid #334155; border-radius:12px; padding:24px; }
h1 { margin-top:0; font-size:20px; color:#38bdf8; }
label { display:block; margin-bottom:6px; font-weight:bold; }
input[type=password] { width:100%; padding:10px; border-radius:8px; border:1px solid #475569; background:#0f172a; color:#fff; box-sizing:border-box; }
.btns { display:flex; flex-wrap:wrap; gap:8px; margin-top:16px; }
button { padding:10px 16px; border:0; border-radius:8px; cursor:pointer; font-weight:bold; background:#0284c7; color:#fff; }
button.warn { background:#d97706; }
button.ok { background:#059669; }
pre { background:#020617; padding:14px; border-radius:8px; overflow:auto; direction:ltr; text-align:left; font-size:12px; }
.alert { padding:12px; border-radius:8px; margin:12px 0; background:#7f1d1d; color:#fecaca; }
</style>
</head>
<body>
<div class="card">
  <h1>نصب و اجرای ایمن Migration (مخصوص cPanel بدون SSH)</h1>
  <div class="alert">هشدار امنیتی: بلافاصله پس از پایان نصب، فایل <code>public/cpanel-install.php</code> را حذف کرده و <code>CPANEL_INSTALL_TOKEN</code> را در <code>.env</code> خالی کنید.</div>
  <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
  <form method="post">
    <label for="token">توکن نصب (CPANEL_INSTALL_TOKEN از فایل .env خصوصی):</label>
    <input type="password" id="token" name="token" value="<?= $isAuthenticated ? htmlspecialchars($providedToken, ENT_QUOTES, 'UTF-8') : '' ?>" required autocomplete="off">
    <div class="btns">
      <button type="submit" name="action" value="check">۱. بررسی پیش‌نیازها و اتصال دیتابیس</button>
      <button type="submit" name="action" value="status">۲. وضعیت Ledger</button>
      <button type="submit" name="action" value="dry-run">۳. پیش‌نمایش (Dry-Run)</button>
      <button type="submit" name="action" value="baseline" class="warn">۴. ثبت Baseline (دیتابیس قدیمی)</button>
      <button type="submit" name="action" value="migrate" class="ok">۵. اجرای Migrationها و قفل نصب‌کننده</button>
      <button type="submit" name="action" value="inspect" class="warn">بررسی خطا (--inspect)</button>
    </div>
  </form>
  <?php if ($output !== null): ?>
    <h3>نتیجه:</h3>
    <pre><?= htmlspecialchars(json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?></pre>
  <?php endif; ?>
</div>
</body>
</html>
