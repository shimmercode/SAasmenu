<?php
/**
 * Admin Panel Entry Point
 */
require __DIR__ . '/../../bootstrap/app.php';

use App\Core\Auth\AuthService;

if (!AuthService::check()) {
    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    http_response_code(401);
    if (str_contains($accept, 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Authentication required', 'status' => 401]);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>ورود ادمین</title></head><body style="font-family:Tahoma,sans-serif;text-align:center;padding:48px"><h1>نیاز به ورود</h1><p>برای دسترسی به پنل مدیریت، ابتدا با حساب سوپرادمین وارد شوید.</p><a href="/login">ورود به حساب</a></body></html>';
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
        echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8"><title>عدم دسترسی</title></head><body style="font-family:Tahoma,sans-serif;text-align:center;padding:48px"><h1>دسترسی غیرمجاز (403)</h1><p>این بخش فقط برای سوپرادمین پلتفرم در دسترس است.</p><a href="/dashboard">بازگشت به داشبورد</a></body></html>';
    }
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo render_vite_html(BASE_PATH . '/resources/views/admin.html', 'resources/js/admin/main.ts');
