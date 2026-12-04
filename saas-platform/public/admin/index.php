<?php
/**
 * Admin Panel Entry Point
 */
require __DIR__ . '/../../bootstrap/app.php';

use App\Core\Auth\AuthService;

if (!AuthService::check()) {
    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    if (str_contains($accept, 'application/json')) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Authentication required', 'status' => 401]);
    } else {
        header('Location: /login', true, 302);
    }
    exit;
}

if (!AuthService::isSuperAdmin()) {
    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    http_response_code(403);
    if (str_contains($accept, 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Super admin access required', 'status' => 403]);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>عدم دسترسی</title></head><body style="font-family:Tahoma,sans-serif;text-align:center;padding:56px;background:#f8fafc;color:#0f172a"><h1>دسترسی غیرمجاز (403)</h1><p>این بخش فقط برای سوپرادمین پلتفرم در دسترس است.</p><a href="/dashboard" style="display:inline-block;margin-top:16px;padding:10px 20px;background:#4f46e5;color:#fff;border-radius:8px;text-decoration:none">بازگشت به داشبورد</a></body></html>';
    }
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo render_vite_html(BASE_PATH . '/resources/views/admin.html', 'resources/js/admin/main.ts');
