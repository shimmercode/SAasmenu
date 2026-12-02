<?php
/**
 * Environment Diagnostics for Digital Menu SaaS
 * UPLOAD THIS FILE TEMPORARILY — DELETE AFTER TESTING
 *
 * Access via: https://yourdomain.com/diagnostics.php
 * Login: admin / CHANGE_ME_NOW
 */

// Security: Basic auth check (CHANGE THIS PASSWORD!)
$required_password = 'CHANGE_ME_NOW';
if (!isset($_SERVER['PHP_AUTH_USER']) ||
    $_SERVER['PHP_AUTH_USER'] !== 'admin' ||
    $_SERVER['PHP_AUTH_PW'] !== $required_password) {
    header('WWW-Authenticate: Basic realm="Diagnostics"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Authentication required. Use admin / CHANGE_ME_NOW';
    exit;
}

header('Content-Type: text/html; charset=utf-8');
$results = array();

// ─── PHP VERSION ───
$phpVersion = phpversion();
$results[] = array(
    'name' => 'PHP Version',
    'ok' => version_compare($phpVersion, '7.4.0', '>='),
    'critical' => true,
    'value' => $phpVersion,
    'required' => '7.4.0 or higher',
);

// ─── REQUIRED EXTENSIONS ───
$criticalExts = array(
    'pdo_mysql' => 'PDO MySQL (database)',
    'gd' => 'GD Library (images + QR)',
    'fileinfo' => 'Fileinfo (MIME detection)',
    'mbstring' => 'Mbstring (Unicode)',
    'json' => 'JSON (data encoding)',
    'session' => 'Session (authentication)',
);

foreach ($criticalExts as $ext => $desc) {
    $results[] = array(
        'name' => "Extension: $ext",
        'ok' => extension_loaded($ext),
        'critical' => true,
        'value' => extension_loaded($ext) ? 'Loaded' : 'Not loaded',
        'required' => $desc,
    );
}

// ─── OPTIONAL EXTENSIONS ───
$optionalExts = array(
    'openssl' => 'OpenSSL (HTTPS)',
    'curl' => 'cURL (external requests)',
);

foreach ($optionalExts as $ext => $desc) {
    $results[] = array(
        'name' => "Extension: $ext",
        'ok' => extension_loaded($ext),
        'critical' => false,
        'value' => extension_loaded($ext) ? 'Loaded' : 'Not loaded',
        'required' => $desc . ' (optional)',
    );
}

// ─── PHP SETTINGS ───
$results[] = array('name' => 'upload_max_filesize', 'ok' => true, 'critical' => false, 'value' => ini_get('upload_max_filesize'), 'required' => '>= 10M recommended');
$results[] = array('name' => 'post_max_size', 'ok' => true, 'critical' => false, 'value' => ini_get('post_max_size'), 'required' => '>= 12M recommended');
$results[] = array('name' => 'memory_limit', 'ok' => true, 'critical' => false, 'value' => ini_get('memory_limit'), 'required' => '>= 128M recommended');
$results[] = array('name' => 'max_execution_time', 'ok' => true, 'critical' => false, 'value' => ini_get('max_execution_time') . 's', 'required' => '>= 30s');

// ─── WRITABLE DIRECTORIES ───
$storagePath = __DIR__ . '/storage';
$dirs = array('cache', 'logs', 'sessions', 'uploads');

foreach ($dirs as $dir) {
    $fullPath = $storagePath . '/' . $dir;
    $exists = is_dir($fullPath);
    $writable = $exists && is_writable($fullPath);
    $results[] = array(
        'name' => "Directory: storage/$dir",
        'ok' => $writable,
        'critical' => true,
        'value' => $writable ? 'Writable' : ($exists ? 'Not writable' : 'Missing'),
        'required' => 'Must exist and be writable (755)',
    );
}

// ─── HTTPS ───
$isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443;
$results[] = array(
    'name' => 'HTTPS',
    'ok' => $isSecure,
    'critical' => false,
    'value' => $isSecure ? 'Active' : 'Not detected',
    'required' => 'Required for production (recommended for staging)',
);

// ─── APACHE ───
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    $rewrite = in_array('mod_rewrite', $modules);
    $results[] = array(
        'name' => 'Apache mod_rewrite',
        'ok' => $rewrite,
        'critical' => true,
        'value' => $rewrite ? 'Enabled' : 'Not enabled',
        'required' => 'Required for URL routing',
    );
}

// ─── Count results ───
$passCount = 0;
$failCount = 0;
$warnCount = 0;
foreach ($results as $r) {
    if ($r['ok']) { $passCount++; }
    elseif ($r['critical']) { $failCount++; }
    else { $warnCount++; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Environment Diagnostics — Digital Menu SaaS</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; color: #111; }
        h1 { color: #1E1B4B; margin-bottom: 0.5rem; }
        .section { margin: 1.5rem 0; }
        .pass { color: #065F46; }
        .fail { color: #991B1B; font-weight: 700; }
        .warn { color: #92400E; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.5rem 0.75rem; text-align: left; border-bottom: 1px solid #E5E7EB; }
        th { background: #F9FAFB; font-size: 0.875rem; }
        .warning { background: #FFFBEB; padding: 1rem; border-left: 4px solid #F59E0B; margin: 1rem 0; }
        .danger { background: #FEF2F2; padding: 1rem; border-left: 4px solid #EF4444; margin: 1rem 0; }
    </style>
</head>
<body>
    <h1>Environment Diagnostics</h1>
    <p>Digital Menu SaaS — Server compatibility check</p>

    <div class="warning">
        <strong>⚠️ DELETE THIS FILE</strong> after testing. Do not leave diagnostics.php on the server.
    </div>

    <?php if ($failCount > 0): ?>
    <div class="danger">
        <strong>❌ <?= $failCount ?> CRITICAL FAILURE(S)</strong> — Application will not function correctly until resolved.
    </div>
    <?php endif; ?>

    <div class="section">
        <p><strong>Passed:</strong> <?= $passCount ?> | <strong class="fail">Failed:</strong> <?= $failCount ?> | <strong class="warn">Warnings:</strong> <?= $warnCount ?></p>
    </div>

    <table>
        <thead>
            <tr><th>Check</th><th>Status</th><th>Value</th><th>Requirement</th></tr>
        </thead>
        <tbody>
            <?php foreach ($results as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td class="<?= $r['ok'] ? 'pass' : ($r['critical'] ? 'fail' : 'warn') ?>">
                    <?= $r['ok'] ? '✅ Pass' : ($r['critical'] ? '❌ FAIL' : '⚠️ Warning') ?>
                </td>
                <td><?= htmlspecialchars($r['value']) ?></td>
                <td><?= htmlspecialchars($r['required']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section">
        <h2>Server Info</h2>
        <table>
            <tr><td>PHP</td><td><?= htmlspecialchars($phpVersion) ?></td></tr>
            <tr><td>Server</td><td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') ?></td></tr>
            <tr><td>Document Root</td><td><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') ?></td></tr>
            <tr><td>Script</td><td><?= htmlspecialchars(__FILE__) ?></td></tr>
        </table>
    </div>
</body>
</html>
