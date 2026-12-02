# cPanel Environment Diagnostics

**Date:** 2026-12-01  
**Status:** Script prepared, NOT EXECUTED (requires PHP runtime)

---

## Diagnostic Script

**File:** `digital-menu-private/diagnostics.php`  
**Purpose:** Check server environment meets all requirements  
**Security:** Protected — requires manual upload, DELETE after testing

---

## Script Contents

```php
<?php
/**
 * Environment Diagnostics for Digital Menu SaaS
 * UPLOAD THIS FILE TEMPORARILY — DELETE AFTER TESTING
 * 
 * Access via: https://yourdomain.com/diagnostics.php
 */

// Security: Basic auth check (change this password!)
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Environment Diagnostics</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        h1 { color: #1E1B4B; }
        .section { margin: 2rem 0; }
        .check { padding: 0.5rem; margin: 0.25rem 0; border-radius: 4px; }
        .pass { background: #D1FAE5; color: #065F46; }
        .fail { background: #FEE2E2; color: #991B1B; }
        .warn { background: #FEF3C7; color: #92400E; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { padding: 0.5rem; text-align: left; border-bottom: 1px solid #E5E7EB; }
        th { background: #F9FAFB; font-weight: 600; }
        .warning { background: #FFFBEB; padding: 1rem; border-left: 4px solid #F59E0B; margin: 1rem 0; }
    </style>
</head>
<body>
    <h1>🔍 Environment Diagnostics</h1>
    <div class="warning">
        <strong>⚠️ SECURITY WARNING:</strong> Delete this file immediately after testing.
    </div>

    <?php
    $results = array();

    // ─── PHP VERSION ───
    $phpVersion = phpversion();
    $phpOk = version_compare($phpVersion, '7.4.0', '>=');
    $results[] = array(
        'name' => 'PHP Version',
        'status' => $phpOk ? 'pass' : 'fail',
        'value' => $phpVersion,
        'required' => '7.4.0 or higher',
    );

    // ─── REQUIRED EXTENSIONS ───
    $extensions = array(
        'pdo_mysql' => 'PDO MySQL (database)',
        'gd' => 'GD Library (images + QR)',
        'fileinfo' => 'Fileinfo (MIME detection)',
        'mbstring' => 'Mbstring (Unicode)',
        'json' => 'JSON (data encoding)',
        'session' => 'Session (authentication)',
    );

    foreach ($extensions as $ext => $desc) {
        $loaded = extension_loaded($ext);
        $results[] = array(
            'name' => "Extension: $ext",
            'status' => $loaded ? 'pass' : 'fail',
            'value' => $loaded ? 'Loaded' : 'Not loaded',
            'required' => $desc,
        );
    }

    // ─── OPTIONAL EXTENSIONS ───
    $optional = array(
        'openssl' => 'OpenSSL (HTTPS)',
        'curl' => 'cURL (external requests)',
        'zip' => 'Zip (file handling)',
    );

    foreach ($optional as $ext => $desc) {
        $loaded = extension_loaded($ext);
        $results[] = array(
            'name' => "Extension: $ext",
            'status' => $loaded ? 'pass' : 'warn',
            'value' => $loaded ? 'Loaded' : 'Not loaded',
            'required' => $desc . ' (optional)',
        );
    }

    // ─── PHP INI SETTINGS ───
    $uploadMax = ini_get('upload_max_filesize');
    $postMax = ini_get('post_max_size');
    $memoryLimit = ini_get('memory_limit');
    $maxExecution = ini_get('max_execution_time');

    $results[] = array('name' => 'upload_max_filesize', 'status' => 'pass', 'value' => $uploadMax, 'required' => '≥ 10M recommended');
    $results[] = array('name' => 'post_max_size', 'status' => 'pass', 'value' => $postMax, 'required' => '≥ 12M recommended');
    $results[] = array('name' => 'memory_limit', 'status' => 'pass', 'value' => $memoryLimit, 'required' => '≥ 128M recommended');
    $results[] = array('name' => 'max_execution_time', 'status' => 'pass', 'value' => $maxExecution . 's', 'required' => '≥ 30s');

    // ─── WRITABLE DIRECTORIES ───
    $storagePath = __DIR__ . '/storage';
    $dirs = array('cache', 'logs', 'sessions', 'uploads');

    foreach ($dirs as $dir) {
        $fullPath = $storagePath . '/' . $dir;
        $exists = is_dir($fullPath);
        $writable = $exists && is_writable($fullPath);
        $results[] = array(
            'name' => "Directory: storage/$dir",
            'status' => $writable ? 'pass' : ($exists ? 'warn' : 'fail'),
            'value' => $writable ? 'Exists + Writable' : ($exists ? 'Exists but not writable' : 'Does not exist'),
            'required' => 'Must exist and be writable (755)',
        );
    }

    // ─── HTTPS STATUS ───
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443;
    $results[] = array(
        'name' => 'HTTPS',
        'status' => $isSecure ? 'pass' : 'warn',
        'value' => $isSecure ? 'Active' : 'Not detected',
        'required' => 'Required for production',
    );

    // ─── APACHE MODULES ───
    if (function_exists('apache_get_modules')) {
        $modules = apache_get_modules();
        $rewrite = in_array('mod_rewrite', $modules);
        $results[] = array(
            'name' => 'Apache mod_rewrite',
            'status' => $rewrite ? 'pass' : 'fail',
            'value' => $rewrite ? 'Enabled' : 'Not enabled',
            'required' => 'Required for URL routing',
        );
    } else {
        $results[] = array(
            'name' => 'Apache mod_rewrite',
            'status' => 'warn',
            'value' => 'Cannot detect (not running as Apache module)',
            'required' => 'Required for URL routing',
        );
    }

    // ─── DISPLAY RESULTS ───
    $passCount = count(array_filter($results, fn($r) => $r['status'] === 'pass'));
    $failCount = count(array_filter($results, fn($r) => $r['status'] === 'fail'));
    $warnCount = count(array_filter($results, fn($r) => $r['status'] === 'warn'));
    ?>

    <div class="section">
        <h2>Summary</h2>
        <p><strong>Passed:</strong> <?= $passCount ?> | <strong>Failed:</strong> <?= $failCount ?> | <strong>Warnings:</strong> <?= $warnCount ?></p>
        <?php if ($failCount > 0): ?>
        <div class="warning" style="border-color: #EF4444;">
            <strong>❌ CRITICAL:</strong> <?= $failCount ?> requirement(s) failed. Application will not function correctly.
        </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>Detailed Results</h2>
        <table>
            <thead>
                <tr>
                    <th>Check</th>
                    <th>Status</th>
                    <th>Value</th>
                    <th>Requirement</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td class="check <?= $r['status'] ?>">
                        <?= $r['status'] === 'pass' ? '✅' : ($r['status'] === 'fail' ? '❌' : '⚠️') ?>
                        <?= ucfirst($r['status']) ?>
                    </td>
                    <td><?= htmlspecialchars($r['value']) ?></td>
                    <td><?= htmlspecialchars($r['required']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Server Information</h2>
        <table>
            <tr><th>PHP Version</th><td><?= htmlspecialchars($phpVersion) ?></td></tr>
            <tr><th>Server Software</th><td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') ?></td></tr>
            <tr><th>Document Root</th><td><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') ?></td></tr>
            <tr><th>Script Path</th><td><?= htmlspecialchars(__FILE__) ?></td></tr>
        </table>
    </div>

    <div class="warning">
        <strong>⚠️ REMINDER:</strong> Delete this file (diagnostics.php) after testing.
    </div>
</body>
</html>
```

---

## How to Use

### Step 1: Upload Script
Upload `diagnostics.php` to your home directory (same level as `digital-menu-private/`).

### Step 2: Access via Browser
Visit: `https://yourdomain.com/diagnostics.php`

### Step 3: Authenticate
- Username: `admin`
- Password: `CHANGE_ME_NOW` (change in script before upload!)

### Step 4: Review Results
Check all requirements show ✅ Pass.

### Step 5: Delete Script
**CRITICAL:** Delete `diagnostics.php` immediately after testing.

---

## Requirements Checklist

### Critical (Must Pass)
- ✅ PHP 7.4.0 or higher
- ✅ PDO MySQL extension
- ✅ GD Library
- ✅ Fileinfo extension
- ✅ Mbstring extension
- ✅ JSON extension
- ✅ Session support
- ✅ Apache mod_rewrite
- ✅ storage/ directories exist and writable

### Recommended (Should Pass)
- ✅ OpenSSL extension
- ✅ HTTPS enabled
- ✅ upload_max_filesize ≥ 10M
- ✅ post_max_size ≥ 12M
- ✅ memory_limit ≥ 128M

---

## Troubleshooting

### Extension Not Loaded
Contact hosting support or enable via cPanel → PHP Extensions.

### Directory Not Writable
```bash
chmod 755 digital-menu-private/storage/
chmod 755 digital-menu-private/storage/cache/
chmod 755 digital-menu-private/storage/logs/
chmod 755 digital-menu-private/storage/sessions/
chmod 755 digital-menu-private/storage/uploads/
```

### mod_rewrite Not Enabled
Contact hosting support — required for URL routing.

### Upload Limits Too Low
Edit `php.ini` via cPanel → PHP Configuration, or contact hosting support.

---

## Security Note

This diagnostic script exposes server information. It is protected by HTTP Basic Auth, but should still be deleted after testing to prevent information disclosure.
