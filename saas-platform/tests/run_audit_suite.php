<?php
/**
 * Comprehensive Automated Production Audit Test Suite
 * Executes against real PHP 8.3/8.4 runtime + in-memory SQLite PDO schema
 * mirroring migrations 001..017.
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

$baseDir = dirname(__DIR__);

// ---------------------------------------------------------------------------
// 1. Bootstrap application in CLI test mode with in-memory SQLite PDO
// ---------------------------------------------------------------------------
putenv('APP_ENV=testing');
putenv('APP_DEBUG=false');
putenv('APP_URL=https://menutest.example.com');
putenv('PLATFORM_DOMAIN=menutest.example.com');
putenv('ZARINPAL_SANDBOX=true');
putenv('ZARINPAL_MERCHANT_ID=');

require_once $baseDir . '/bootstrap/app.php';

use App\Core\Database;
use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Http\Middleware\TenantMiddleware;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Plan;
use App\Models\Theme;
use App\Models\Category;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Domain;
use App\Models\QrCode;
use App\Models\MediaFile;
use App\Services\MediaService;
use App\Services\Payment\PaymentService;
use App\Services\SubscriptionService;
use App\Services\ThemeRenderer;

$pdo = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$pdo->exec('PRAGMA foreign_keys = ON');

$schema = <<<'SQL'
CREATE TABLE tenants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    subdomain TEXT NOT NULL UNIQUE,
    custom_domain TEXT NULL,
    status TEXT DEFAULT 'pending',
    settings TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NULL REFERENCES tenants(id) ON DELETE SET NULL,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    email_verified_at TEXT NULL,
    password TEXT NOT NULL,
    role TEXT DEFAULT 'customer',
    is_active INTEGER DEFAULT 1,
    remember_token TEXT NULL,
    last_login_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE restaurants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL UNIQUE REFERENCES tenants(id) ON DELETE CASCADE,
    name TEXT NOT NULL,
    name_en TEXT NULL,
    description TEXT NULL,
    logo_path TEXT NULL,
    cover_path TEXT NULL,
    address TEXT NULL,
    phone TEXT NULL,
    email TEXT NULL,
    website TEXT NULL,
    instagram TEXT NULL,
    telegram TEXT NULL,
    whatsapp TEXT NULL,
    working_hours TEXT NULL,
    is_published INTEGER DEFAULT 0,
    published_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    name TEXT NOT NULL,
    description TEXT NULL,
    image_path TEXT NULL,
    sort_order INTEGER DEFAULT 0,
    is_visible INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    category_id INTEGER NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
    name TEXT NOT NULL,
    description TEXT NULL,
    price REAL NOT NULL,
    image_path TEXT NULL,
    ingredients TEXT NULL,
    allergens TEXT NULL,
    nutrition_info TEXT NULL,
    sort_order INTEGER DEFAULT 0,
    is_visible INTEGER DEFAULT 1,
    is_available INTEGER DEFAULT 1,
    is_featured INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE themes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    description TEXT NULL,
    version TEXT DEFAULT '1.0.0',
    preview_image TEXT NULL,
    is_active INTEGER DEFAULT 1,
    is_premium INTEGER DEFAULT 0,
    settings_schema TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE store_themes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL UNIQUE REFERENCES tenants(id) ON DELETE CASCADE,
    theme_id INTEGER NOT NULL REFERENCES themes(id) ON DELETE RESTRICT,
    is_active INTEGER DEFAULT 0,
    custom_settings TEXT NULL,
    activated_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE plans (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT NULL,
    price_monthly REAL NOT NULL,
    price_yearly REAL NOT NULL,
    features TEXT NOT NULL,
    limits TEXT NOT NULL,
    is_active INTEGER DEFAULT 1,
    is_popular INTEGER DEFAULT 0,
    sort_order INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE subscriptions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    plan_id INTEGER NOT NULL REFERENCES plans(id) ON DELETE RESTRICT,
    status TEXT DEFAULT 'pending',
    billing_cycle TEXT DEFAULT 'monthly',
    started_at TEXT NULL,
    expires_at TEXT NULL,
    cancelled_at TEXT NULL,
    trial_ends_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    subscription_id INTEGER NOT NULL REFERENCES subscriptions(id) ON DELETE CASCADE,
    amount REAL NOT NULL,
    currency TEXT DEFAULT 'IRR',
    status TEXT DEFAULT 'pending',
    gateway TEXT NOT NULL,
    gateway_transaction_id TEXT NULL,
    reference_id TEXT NULL,
    description TEXT NULL,
    metadata TEXT NULL,
    paid_at TEXT NULL,
    failed_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE domains (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    domain TEXT NOT NULL UNIQUE,
    type TEXT NOT NULL,
    status TEXT DEFAULT 'pending',
    ssl_status TEXT DEFAULT 'pending',
    dns_records TEXT NULL,
    verified_at TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE qr_codes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    content TEXT NOT NULL,
    format TEXT DEFAULT 'png',
    size INTEGER DEFAULT 300,
    error_correction TEXT DEFAULT 'M',
    foreground_color TEXT DEFAULT '#000000',
    background_color TEXT DEFAULT '#FFFFFF',
    logo_path TEXT NULL,
    file_path TEXT NULL,
    is_active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE media_files (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id INTEGER NOT NULL REFERENCES tenants(id) ON DELETE CASCADE,
    user_id INTEGER NULL REFERENCES users(id) ON DELETE SET NULL,
    filename TEXT NOT NULL,
    original_filename TEXT NOT NULL,
    mime_type TEXT NOT NULL,
    size INTEGER NOT NULL,
    disk TEXT DEFAULT 'local',
    path TEXT NOT NULL,
    url TEXT NULL,
    alt_text TEXT NULL,
    title TEXT NULL,
    metadata TEXT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);
SQL;
$pdo->exec($schema);

// Seed baseline platform tenant, super-admin, plans, and themes
$pdo->exec("INSERT INTO tenants (subdomain, status, settings) VALUES ('platform', 'active', '{\"is_platform\":true}')");
$superHash = password_hash('SuperSecret123!', PASSWORD_BCRYPT, ['cost' => 4]);
$stmt = $pdo->prepare("INSERT INTO users (tenant_id, name, email, password, role, is_active) VALUES (1, 'Super Admin', 'super@platform.com', ?, 'super-admin', 1)");
$stmt->execute([$superHash]);

$pdo->exec("INSERT INTO plans (name, slug, description, price_monthly, price_yearly, features, limits, is_active, sort_order) VALUES
    ('رایگان', 'free', 'Free plan', 0, 0, '[\"3 categories\"]', '{\"categories\":3,\"products\":15,\"storage_mb\":10}', 1, 1),
    ('حرفه‌ای', 'pro', 'Pro plan', 299000, 2990000, '[\"Unlimited categories\"]', '{\"categories\":-1,\"products\":100,\"storage_mb\":1000}', 1, 2)");

$pdo->exec("INSERT INTO themes (slug, name, description, version, is_active, is_premium) VALUES
    ('theme-01', 'Asian Card', 'Modern', '2.0.0', 1, 0),
    ('theme-05', 'گریل و کافه شبانه', 'Grill', '3.0.0', 1, 1),
    ('theme-14', 'خانه ایرانی', 'Iranian', '1.0.0', 1, 1)");

$db = new Database(['driver' => 'sqlite', 'pdo' => $pdo]);
app()->instance('db', $db);
$router = require $baseDir . '/routes/api.php';

// ---------------------------------------------------------------------------
// Test Runner Helpers
// ---------------------------------------------------------------------------
$passed = 0;
$failed = 0;
$failures = [];

function assertTrue(bool $cond, string $name, string $detail = ''): void {
    global $passed, $failed, $failures;
    if ($cond) {
        $passed++;
    } else {
        $failed++;
        $failures[] = $name . ($detail !== '' ? " ({$detail})" : '');
    }
}

function assertSame($expected, $actual, string $name): void {
    assertTrue($expected === $actual, $name, 'expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
}

function dispatchApi(string $method, string $uri, array $body = [], array $query = [], array $headers = []): array {
    global $router;
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => $headers['HOST'] ?? 'menutest.example.com',
        'HTTP_ACCEPT' => $headers['ACCEPT'] ?? 'application/json',
        'CONTENT_TYPE' => $headers['CONTENT_TYPE'] ?? 'application/json',
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    if (isset($headers['ORIGIN'])) {
        $server['HTTP_ORIGIN'] = $headers['ORIGIN'];
    }
    if (isset($headers['AUTHORIZATION'])) {
        $server['HTTP_AUTHORIZATION'] = $headers['AUTHORIZATION'];
    }

    $rawBody = $headers['RAW_BODY'] ?? (!empty($body) ? json_encode($body, JSON_UNESCAPED_UNICODE) : '');
    $req = new Request($query, null, null, [], [], $server, $rawBody);
    $res = $router->dispatch($req);
    $decoded = json_decode($res->getContent(), true);
    return [
        'status' => $res->getStatusCode(),
        'headers' => $res->getHeaders(),
        'raw' => $res->getContent(),
        'json' => is_array($decoded) ? $decoded : null,
    ];
}

// Reset session array cleanly in CLI
$_SESSION = [];

// ---------------------------------------------------------------------------
// TEST GROUP 1: Router, HTTP Methods, Prefix Merging, 404/405, Invalid JSON
// ---------------------------------------------------------------------------
$res = dispatchApi('GET', '/api/');
assertSame(200, $res['status'], 'API health endpoint responds 200');
assertSame('healthy', $res['json']['status'] ?? null, 'API health status is healthy');

$res = dispatchApi('DELETE', '/api/auth/login');
assertSame(405, $res['status'], 'Wrong HTTP method returns 405 Method Not Allowed');
assertTrue(str_contains($res['headers']['Allow'] ?? '', 'POST'), '405 response sets Allow header');

$res = dispatchApi('GET', '/api/nonexistent-endpoint');
assertSame(404, $res['status'], 'Unknown route returns 404');

$res = dispatchApi('POST', '/api/auth/login', [], [], ['RAW_BODY' => '{bad-json']);
assertSame(400, $res['status'], 'Malformed JSON returns 400');

// PUT x-www-form-urlencoded parsing
$reqPut = new Request([], null, null, [], [], [
    'REQUEST_METHOD' => 'PUT',
    'REQUEST_URI' => '/api/categories/1',
    'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
    'HTTP_HOST' => 'menutest.example.com',
], 'name=UpdatedForm&sort_order=5');
assertSame('UpdatedForm', $reqPut->input('name'), 'PUT form-urlencoded parses body properly');

// ---------------------------------------------------------------------------
// TEST GROUP 2: Auth Middleware Bypass Prevention & RBAC Separation
// ---------------------------------------------------------------------------
$res = dispatchApi('GET', '/api/categories');
assertSame(401, $res['status'], 'Unauthenticated GET /api/categories is blocked (401)');

$res = dispatchApi('GET', '/api/admin/tenants');
assertSame(401, $res['status'], 'Unauthenticated GET /api/admin/tenants is blocked (401)');

// Register Tenant A (even if attacker injects role=super-admin!)
$res = dispatchApi('POST', '/api/auth/register', [
    'name' => 'Owner A',
    'email' => 'OwnerA@Example.com',
    'password' => 'StrongPass123',
    'password_confirmation' => 'StrongPass123',
    'role' => 'super-admin',
]);
assertSame(200, $res['status'], 'Registration succeeds');
assertSame('customer', $res['json']['data']['user']['role'] ?? null, 'Role mass-assignment forced to customer');

// Create a tenant-level 'admin' user to verify AdminMiddleware blocks tenant admins from Super Admin endpoints
$tenantAdminTenant = Tenant::create(['subdomain' => 'tenantadmin', 'status' => 'active']);
$tenantAdminUser = User::create([
    'tenant_id' => $tenantAdminTenant->id,
    'name' => 'Tenant Admin',
    'email' => 'tadmin@example.com',
    'password' => password_hash('SecretPass123', PASSWORD_BCRYPT, ['cost' => 4]),
    'role' => 'admin',
    'is_active' => 1,
]);
AuthService::login($tenantAdminUser);
$res = dispatchApi('GET', '/api/admin/tenants');
assertSame(403, $res['status'], 'Tenant admin (role=admin) is blocked from Super Admin /api/admin/tenants (403)');
$res = dispatchApi('GET', '/api/admin/dashboard');
assertSame(403, $res['status'], 'Tenant admin is blocked from /api/admin/dashboard (403)');
AuthService::logout();

// Cross-origin Origin CSRF guard test
$userA = User::findByEmail('ownera@example.com');
AuthService::login($userA);
$res = dispatchApi('POST', '/api/onboarding/plan', ['plan_id' => 1], [], ['ORIGIN' => 'https://evil.attacker.com']);
assertSame(403, $res['status'], 'Cross-origin POST rejected by AuthMiddleware');

// Session expiry enforcement
$_SESSION['last_activity'] = time() - (125 * 60);
AuthService::resetCache();
assertSame(null, AuthService::user(), 'Expired session logs user out automatically');

// Deactivated user mid-session check
$userA->is_active = 0;
$userA->save();
$_SESSION['user_id'] = (int)$userA->id;
$_SESSION['last_activity'] = time();
AuthService::resetCache();
assertSame(null, AuthService::user(), 'Deactivated user rejected mid-session');
$userA->is_active = 1;
$userA->save();

// ---------------------------------------------------------------------------
// TEST GROUP 3: Onboarding Flow (Transactions, Upserts, Paid Gate, Publish)
// ---------------------------------------------------------------------------
$res = dispatchApi('POST', '/api/auth/login', [
    'email' => 'ownera@example.com',
    'password' => 'StrongPass123',
]);
assertSame(200, $res['status'], 'User A login succeeds');

// Change password & verify
$res = dispatchApi('PUT', '/api/auth/password', [
    'current_password' => 'StrongPass123',
    'new_password' => 'NewStrongPass456',
    'new_password_confirmation' => 'NewStrongPass456',
]);
assertSame(200, $res['status'], 'Password change succeeds');
assertTrue(User::find($userA->id)->verifyPassword('NewStrongPass456'), 'New password hash verified');

// Select Pro Plan (plan_id=2) -> paid plan must NOT activate via /onboarding/payment without payment!
$res = dispatchApi('POST', '/api/onboarding/plan', ['plan_id' => 2, 'billing_cycle' => 'monthly']);
assertSame(200, $res['status'], 'Select paid Pro plan succeeds');
assertSame(true, $res['json']['data']['requires_payment'] ?? false, 'Pro plan marks requires_payment=true');
$tenantAId = (int)$res['json']['data']['tenant_id'];

$res = dispatchApi('POST', '/api/onboarding/payment');
assertSame(402, $res['status'], 'Unpaid /onboarding/payment rejected with 402 for paid plan');

// Re-select Free Plan (plan_id=1) -> should reuse pending tenant without orphan duplicate, and allow completion!
$res = dispatchApi('POST', '/api/onboarding/plan', ['plan_id' => 1, 'billing_cycle' => 'monthly']);
assertSame(200, $res['status'], 'Switching pending plan to Free reuses tenant cleanly');
assertSame($tenantAId, (int)$res['json']['data']['tenant_id'], 'Same tenant_id reused without orphan');

$res = dispatchApi('POST', '/api/onboarding/payment');
assertSame(200, $res['status'], 'Free plan activates via /onboarding/payment');

// Setup restaurant twice (upsert test - previously crashed on UNIQUE idx_tenant_id!)
$res = dispatchApi('POST', '/api/onboarding/restaurant', ['name' => 'کافه الف', 'phone' => '02112345678']);
assertSame(200, $res['status'], 'Setup restaurant first time succeeds');
$res = dispatchApi('POST', '/api/onboarding/restaurant', ['name' => 'کافه الف جدید', 'phone' => '02187654321']);
assertSame(200, $res['status'], 'Setup restaurant second time upserts cleanly');

// Select theme twice (upsert test - previously crashed on UNIQUE idx_tenant_id!)
$res = dispatchApi('POST', '/api/onboarding/theme', ['theme_id' => 1]);
assertSame(200, $res['status'], 'Select theme first time succeeds');
$res = dispatchApi('POST', '/api/onboarding/theme', ['theme_id' => 2]);
assertSame(200, $res['status'], 'Switch theme upserts cleanly');

// Setup subdomain + publish menu (previously crashed with undefined $tenant!)
$res = dispatchApi('POST', '/api/onboarding/subdomain', ['subdomain' => 'cafe-alpha']);
assertSame(200, $res['status'], 'Setup subdomain succeeds');
assertSame('cafe-alpha', $res['json']['data']['subdomain'] ?? null, 'Subdomain stored cleanly');

// Create Category & Product for Tenant A
$res = dispatchApi('POST', '/api/categories', ['name' => 'نوشیدنی گرم', 'description' => 'اسپرسو و قهوه']);
assertSame(201, $res['status'], 'Create category succeeds');
$catAId = (int)$res['json']['data']['id'];

$res = dispatchApi('POST', '/api/products', [
    'category_id' => $catAId,
    'name' => 'اسپرسو دوبل',
    'price' => 85000,
    'ingredients' => ['عربیکا ۱۰۰٪'],
    'nutrition_info' => ['calories' => 12, 'protein_g' => 1],
]);
assertSame(201, $res['status'], 'Create product succeeds');
$prodAId = (int)$res['json']['data']['id'];

// Publish menu & generate QR
$res = dispatchApi('POST', '/api/onboarding/publish');
assertSame(200, $res['status'], 'Publish menu succeeds and generates QR');
$qrAId = (int)$res['json']['data']['qr_id'];

// Verify public view-only menu renders via subdomain Host AND via /menu?store=
$res = dispatchApi('GET', '/', [], [], ['HOST' => 'cafe-alpha.menutest.example.com:8080', 'ACCEPT' => 'text/html']);
assertSame(200, $res['status'], 'Subdomain root renders published menu with port stripped');
assertTrue(str_contains($res['raw'], 'window.__MENU_DATA__'), 'Rendered menu injects __MENU_DATA__');
assertTrue(str_contains($res['raw'], 'اسپرسو دوبل'), 'Rendered menu contains Tenant A product');
assertTrue(!str_contains($res['raw'], 'add-to-cart') && !str_contains($res['raw'], 'checkout'), 'Rendered menu remains strictly view-only');

// Verify SPA routes and Vite manifest asset resolution
$res = dispatchApi('GET', '/login', [], [], ['ACCEPT' => 'text/html']);
assertSame(200, $res['status'], 'SPA /login route serves app HTML');
assertTrue(!str_contains($res['raw'], '/build/css/app.css'), 'Vite CSS link resolved from manifest (no broken /build/css/app.css)');

// Verify TenantMiddleware rejects inactive/unknown host and resolves verified custom domain
$mw = new TenantMiddleware();
$mwRes = $mw->handle(new Request([], [], null, [], [], ['HTTP_HOST' => 'unknown.menutest.example.com:8080']), fn($r) => Response::success());
assertSame(404, $mwRes->getStatusCode(), 'TenantMiddleware returns 404 for unknown tenant host');

// Create and verify custom domain for Tenant A (DB verified simulation)
$domRes = dispatchApi('POST', '/api/domains', ['type' => 'custom', 'domain' => 'menu.cafe-alpha.ir']);
assertSame(200, $domRes['status'], 'Custom domain creation succeeds');
$customDomId = (int)$domRes['json']['data']['domain']['id'];
$pdo->exec("UPDATE domains SET status = 'verified' WHERE id = {$customDomId}");
$pdo->exec("UPDATE tenants SET custom_domain = 'menu.cafe-alpha.ir' WHERE id = {$tenantAId}");
$mwCustom = $mw->handle(new Request([], [], null, [], [], ['HTTP_HOST' => 'menu.cafe-alpha.ir:443']), fn($r) => Response::success(['tenant_id' => $r->getAttribute('tenant')->id]));
assertSame(200, $mwCustom->getStatusCode(), 'TenantMiddleware resolves verified custom domain');

// Tenant A can download its own QR code cleanly via Response::fileDownload
$qrDl = dispatchApi('GET', "/api/qr/{$qrAId}/download");
assertSame(200, $qrDl['status'], 'Owner can download own QR code');
assertSame('image/png', $qrDl['headers']['Content-Type'] ?? null, 'QR download uses allowlisted image/png Content-Type');

// ---------------------------------------------------------------------------
// TEST GROUP 4: Multi-Tenant Isolation & IDOR Protection
// ---------------------------------------------------------------------------
AuthService::logout();
$res = dispatchApi('POST', '/api/auth/register', [
    'name' => 'Owner B',
    'email' => 'ownerb@example.com',
    'password' => 'StrongPass123',
    'password_confirmation' => 'StrongPass123',
]);
assertSame(200, $res['status'], 'Owner B registered');
$res = dispatchApi('POST', '/api/onboarding/plan', ['plan_id' => 1, 'billing_cycle' => 'monthly']);
assertSame(200, $res['status'], 'Tenant B created');
$tenantBId = (int)$res['json']['data']['tenant_id'];
dispatchApi('POST', '/api/onboarding/payment');

// Tenant B attempts IDOR against Tenant A resources:
$res = dispatchApi('GET', "/api/categories/{$catAId}");
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot view Tenant A category');

$res = dispatchApi('PUT', "/api/categories/{$catAId}", ['name' => 'Hacked']);
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot update Tenant A category');

$res = dispatchApi('DELETE', "/api/categories/{$catAId}");
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot delete Tenant A category');

$res = dispatchApi('POST', '/api/products', ['category_id' => $catAId, 'name' => 'Cross-Tenant Item', 'price' => 1000]);
assertSame(400, $res['status'], 'IDOR blocked: Tenant B cannot attach product to Tenant A category');

$res = dispatchApi('GET', "/api/products/{$prodAId}");
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot view Tenant A product');

$res = dispatchApi('PUT', "/api/products/{$prodAId}", ['name' => 'Hacked Product']);
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot update Tenant A product');

$res = dispatchApi('DELETE', "/api/products/{$prodAId}");
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot delete Tenant A product');

$res = dispatchApi('GET', "/api/qr/{$qrAId}/download");
assertSame(404, $res['status'], 'IDOR blocked: Tenant B cannot download Tenant A QR code');

// Domain IDOR test
$domainA = Domain::where('tenant_id', $tenantAId)[0] ?? null;
assertTrue($domainA !== null, 'Tenant A has a domain record');
if ($domainA) {
    $res = dispatchApi('POST', "/api/domains/{$domainA->id}/verify");
    assertSame(400, $res['status'], 'IDOR blocked: Tenant B cannot verify Tenant A domain');
}

// ---------------------------------------------------------------------------
// TEST GROUP 5: Payment Security, Amount Tampering, Replay Idempotency & Paid Upgrade Gate
// ---------------------------------------------------------------------------
// Paid plan change blocked without payment
$res = dispatchApi('PUT', '/api/subscription/plan', ['plan_id' => 2]);
assertSame(402, $res['status'], 'Free upgrade to paid Pro plan blocked (402)');

// Create a pending Pro subscription for Tenant C to test PaymentService end-to-end
AuthService::logout();
dispatchApi('POST', '/api/auth/register', [
    'name' => 'Owner C',
    'email' => 'ownerc@example.com',
    'password' => 'StrongPass123',
    'password_confirmation' => 'StrongPass123',
]);
$planRes = dispatchApi('POST', '/api/onboarding/plan', ['plan_id' => 2, 'billing_cycle' => 'monthly']);
$tenantCId = (int)$planRes['json']['data']['tenant_id'];

$payCreate = dispatchApi('POST', '/api/payment/create');
assertSame(200, $payCreate['status'], 'Payment creation succeeds in sandbox/testing mode');
$txId = (string)$payCreate['json']['data']['transaction_id'];

// Attacker tries callback with tampered ?amount=1 -> backend must ignore query amount & use DB amount (299000)
$cbRes = dispatchApi('GET', '/api/payment/callback', [], [
    'transaction_id' => $txId,
    'amount' => '1',
    'sandbox_success' => '1',
]);
assertSame(200, $cbRes['status'], 'Callback succeeds with server-authoritative amount');
$paymentRow = Payment::where('gateway_transaction_id', $txId)[0] ?? null;
assertSame(299000.0, (float)$paymentRow->amount, 'Payment amount remains authoritative DB value (299000)');
assertSame('completed', $paymentRow->status, 'Payment marked completed');
assertTrue(Tenant::find($tenantCId)->hasActiveSubscription(), 'Tenant C subscription activated after verified payment');

// Replay callback idempotency test
$cbReplay = dispatchApi('GET', '/api/payment/callback', [], [
    'transaction_id' => $txId,
    'sandbox_success' => '1',
]);
assertSame(200, $cbReplay['status'], 'Duplicate callback replay handled idempotently');
assertSame(true, $cbReplay['json']['data']['already_verified'] ?? false, 'Replay flagged already_verified=true');

// Production mode without merchant_id must reject SandboxGateway
putenv('APP_ENV=production');
putenv('ZARINPAL_SANDBOX=false');
$prodConfig = require $baseDir . '/config/app.php';
app()->instance('config', $prodConfig);
$threw = false;
try {
    PaymentService::resolveGateway('/api/payment/callback');
} catch (\RuntimeException $e) {
    $threw = ($e->getCode() === 503);
}
assertTrue($threw, 'Production without merchant_id refuses SandboxGateway (503)');

// Restore testing config
putenv('APP_ENV=testing');
putenv('ZARINPAL_SANDBOX=true');
app()->instance('config', require $baseDir . '/config/app.php');

// ---------------------------------------------------------------------------
// TEST GROUP 6: Super Admin Panel (All 12 Routes)
// ---------------------------------------------------------------------------
AuthService::logout();
$res = dispatchApi('POST', '/api/auth/login', ['email' => 'super@platform.com', 'password' => 'SuperSecret123!']);
assertSame(200, $res['status'], 'Super Admin login succeeds');

assertSame(200, dispatchApi('GET', '/api/admin/dashboard')['status'], 'Admin dashboard works');
assertSame(200, dispatchApi('GET', '/api/admin/tenants')['status'], 'Admin tenants list works');
assertSame(200, dispatchApi('GET', "/api/admin/tenants/{$tenantAId}")['status'], 'Admin tenant detail works');
assertSame(400, dispatchApi('POST', '/api/admin/tenants/1/suspend')['status'], 'Admin cannot suspend platform tenant');
assertSame(200, dispatchApi('POST', "/api/admin/tenants/{$tenantAId}/suspend")['status'], 'Admin suspend tenant works');
assertSame('suspended', Tenant::find($tenantAId)->status, 'Tenant A is suspended in DB');

// Suspended tenant public menu must return 403!
$menuSuspended = dispatchApi('GET', '/menu', [], ['store' => 'cafe-alpha']);
assertSame(403, $menuSuspended['status'], 'Suspended tenant public menu blocked (403)');

assertSame(200, dispatchApi('POST', "/api/admin/tenants/{$tenantAId}/activate")['status'], 'Admin activate tenant works');
assertSame(200, dispatchApi('GET', '/api/admin/plans')['status'], 'Admin plans list works');
$newPlanRes = dispatchApi('POST', '/api/admin/plans', [
    'name' => 'VIP',
    'slug' => 'vip-plan',
    'price_monthly' => 990000,
    'price_yearly' => 9900000,
]);
assertSame(201, $newPlanRes['status'], 'Admin createPlan works');
$vipPlanId = (int)$newPlanRes['json']['data']['id'];
assertSame(200, dispatchApi('PUT', "/api/admin/plans/{$vipPlanId}", ['price_monthly' => 950000])['status'], 'Admin updatePlan works');
assertSame(200, dispatchApi('GET', '/api/admin/themes')['status'], 'Admin themes list works');
assertSame(201, dispatchApi('POST', '/api/admin/themes', ['slug' => 'theme-custom-99', 'name' => 'Custom 99'])['status'], 'Admin createTheme works');
$payListRes = dispatchApi('GET', '/api/admin/payments');
assertSame(200, $payListRes['status'], 'Admin allPayments works');
assertSame(299000.0, (float)($payListRes['json']['data']['summary']['completed_total'] ?? 0), 'Admin payment summary reflects real DB revenue');
assertSame(200, dispatchApi('GET', '/api/admin/stats')['status'], 'Admin stats works');

// ---------------------------------------------------------------------------
// TEST GROUP 7: Security Hardening (SQLi, MIME Spoof, Path Traversal, XSS, Expiry)
// ---------------------------------------------------------------------------
$sqliCaught = false;
try {
    \App\Models\Category::where('id = 1 OR 1=1--', '=', 1);
} catch (\InvalidArgumentException $e) {
    $sqliCaught = true;
}
assertTrue($sqliCaught, 'Model::where rejects SQL injection in column name');

// Category orderBy allowlist fallback
$catsSafe = Category::whereTenant($tenantAId, 'id; DROP TABLE categories--');
assertTrue(is_array($catsSafe), 'Category::whereTenant safely ignores untrusted orderBy');

// Media fake PNG spoof detection
$tmpFakePng = sys_get_temp_dir() . '/fake_img_' . uniqid() . '.png';
file_put_contents($tmpFakePng, "<?php echo 'hacked'; ?>");
$mediaSvc = new MediaService();
assertSame(null, $mediaSvc->detectRealImageMime($tmpFakePng), 'MediaService rejects PHP payload disguised as PNG');
@unlink($tmpFakePng);

// Media real 1x1 PNG detection
$tmpRealPng = sys_get_temp_dir() . '/real_img_' . uniqid() . '.png';
file_put_contents($tmpRealPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aW0cAAAAASUVORK5CYII='));
assertSame('image/png', $mediaSvc->detectRealImageMime($tmpRealPng), 'MediaService accepts genuine PNG image');
@unlink($tmpRealPng);

// XSS escaping in ThemeRenderer::renderError
$renderer = new ThemeRenderer();
$refMethod = new ReflectionMethod(ThemeRenderer::class, 'renderError');
$refMethod->setAccessible(true);
$errHtml = $refMethod->invoke($renderer, '<script>alert(1)</script>');
assertTrue(!str_contains($errHtml, '<script>alert(1)</script>'), 'ThemeRenderer::renderError escapes XSS');

// Subscription expiry cron check (MySQL & SQLite compatible)
$pdo->exec("UPDATE subscriptions SET expires_at = '2020-01-01 00:00:00' WHERE tenant_id = {$tenantCId}");
$subSvc = new SubscriptionService();
$expiredCount = $subSvc->checkExpired();
assertSame(1, $expiredCount, 'SubscriptionService::checkExpired expires past-due subscription');
assertSame('suspended', Tenant::find($tenantCId)->status, 'Expired subscription suspends tenant cleanly');

// Cleanup generated QR file during test
foreach (QrCode::where('tenant_id', $tenantAId) as $qr) {
    $qrFile = $baseDir . '/public' . $qr->file_path;
    if (is_file($qrFile)) {
        @unlink($qrFile);
    }
}

// ---------------------------------------------------------------------------
// TEST GROUP 8: v1.1.0 Theme Gallery (16 Themes), Live Preview, Tenant Dashboard,
// Unrounded Price Fidelity, Admin Users/Subscriptions & Vite Manifest CSS/JS
// ---------------------------------------------------------------------------

// 8.1 Super Admin Theme Catalog returns all 16 themes + usage counts + preview images
$adminThemesRes = dispatchApi('GET', '/api/admin/themes');
assertSame(200, $adminThemesRes['status'], 'v1.1.0 GET /api/admin/themes returns 200');
$adminThemesList = $adminThemesRes['json']['data']['themes'] ?? [];
$installedThemes = array_values(array_filter($adminThemesList, fn($t) => !empty($t['is_installed'])));
assertTrue(count($installedThemes) === 16, 'v1.1.0 Admin themes discovers all 16 themes on disk', 'got ' . count($installedThemes));
foreach (['theme-01', 'theme-04', 'theme-10', 'theme-14', 'theme-16'] as $slugCheck) {
    $found = array_values(array_filter($adminThemesList, fn($t) => ($t['slug'] ?? '') === $slugCheck));
    assertTrue(count($found) === 1, "Admin themes contains {$slugCheck}");
    assertTrue(!empty($found[0]['preview_image']), "{$slugCheck} has preview_image path");
    assertTrue(($found[0]['renderer_compatible'] ?? false) === true, "{$slugCheck} is marked ThemeRenderer compatible");
}

// 8.2 Admin theme toggle works even for disk-only theme (syncs DB row automatically)
$toggleRes = dispatchApi('POST', '/api/admin/themes/theme-16/toggle');
assertSame(200, $toggleRes['status'], 'v1.1.0 POST /api/admin/themes/theme-16/toggle succeeds');
assertSame(false, $toggleRes['json']['data']['is_active'] ?? null, 'theme-16 toggled to inactive');
$toggleBackRes = dispatchApi('POST', '/api/admin/themes/theme-16/toggle');
assertSame(200, $toggleBackRes['status'], 'v1.1.0 toggle theme-16 back succeeds');
assertSame(true, $toggleBackRes['json']['data']['is_active'] ?? null, 'theme-16 toggled back to active');

// 8.3 Admin live preview renders isolated HTML for all 16 themes without modifying disk files
foreach (range(1, 16) as $idx) {
    $slug = sprintf('theme-%02d', $idx);
    $prevRes = dispatchApi('GET', "/api/admin/themes/{$slug}/preview", [], [], ['ACCEPT' => 'text/html']);
    assertSame(200, $prevRes['status'], "Admin live preview {$slug} returns 200 HTML");
    assertTrue(str_contains($prevRes['raw'], 'window.__MENU_DATA__'), "Live preview {$slug} injects window.__MENU_DATA__");
}

// 8.4 Admin dashboard, subscriptions, payments (no secrets), users
$admDash = dispatchApi('GET', '/api/admin/dashboard');
assertSame(200, $admDash['status'], 'v1.1.0 GET /api/admin/dashboard returns 200');
assertTrue(isset($admDash['json']['data']['total_tenants']), 'Admin dashboard returns total_tenants');
assertTrue(isset($admDash['json']['data']['recent_registrations']), 'Admin dashboard returns recent_registrations');

$admSubs = dispatchApi('GET', '/api/admin/subscriptions');
assertSame(200, $admSubs['status'], 'v1.1.0 GET /api/admin/subscriptions returns 200');
assertTrue(is_array($admSubs['json']['data']['subscriptions'] ?? null), 'Admin subscriptions returns array');

$admUsers = dispatchApi('GET', '/api/admin/users');
assertSame(200, $admUsers['status'], 'v1.1.0 GET /api/admin/users returns 200');
$usersRaw = json_encode($admUsers['json']['data'] ?? []);
assertTrue(!str_contains($usersRaw, '"password"') && !str_contains($usersRaw, 'remember_token'), 'Admin users never leaks password or remember_token');

$payRaw = json_encode($payListRes['json']['data'] ?? []);
assertTrue(!str_contains($payRaw, '"metadata"') && !str_contains($payRaw, 'secret'), 'Admin payments does not expose sensitive gateway metadata');

// 8.5 Tenant dashboard, theme gallery, slug-based theme selection, and unrounded price fidelity
AuthService::logout();
dispatchApi('POST', '/api/auth/login', ['email' => 'ownera@example.com', 'password' => 'NewStrongPass456']);

$tenantDash = dispatchApi('GET', '/api/dashboard');
assertSame(200, $tenantDash['status'], 'v1.1.0 GET /api/dashboard returns 200 for tenant owner');
assertSame(true, $tenantDash['json']['data']['has_tenant'] ?? null, 'Tenant dashboard reports has_tenant=true');
assertTrue(($tenantDash['json']['data']['categories_count'] ?? 0) >= 1, 'Tenant dashboard reports real categories_count');
assertTrue(($tenantDash['json']['data']['products_count'] ?? 0) >= 1, 'Tenant dashboard reports real products_count');

$tenantThemes = dispatchApi('GET', '/api/themes');
assertSame(200, $tenantThemes['status'], 'v1.1.0 GET /api/themes returns 200');
assertTrue(count($tenantThemes['json']['data']['themes'] ?? []) === 16, 'Tenant theme gallery returns all 16 active themes');

// Select theme-15 by slug (auto-syncs DB row & sets store_themes)
$selSlugRes = dispatchApi('POST', '/api/onboarding/theme', ['slug' => 'theme-15']);
assertSame(200, $selSlugRes['status'], 'v1.1.0 POST /api/onboarding/theme works with slug=theme-15');
assertSame('theme-15', $selSlugRes['json']['data']['slug'] ?? null, 'Active theme slug updated to theme-15');

// Exact unrounded decimal price persistence (145250.5 must stay 145250.5!)
$exactProdRes = dispatchApi('POST', '/api/products', [
    'category_id' => $catAId,
    'name' => 'چلوکباب ویژه دقیق',
    'price' => 145250.5,
]);
assertSame(201, $exactProdRes['status'], 'Exact decimal price product created');
assertSame(145250.5, (float)($exactProdRes['json']['data']['price'] ?? 0), 'Exact price 145250.5 persisted without rounding');

// Tenant preview renders with Tenant A's real restaurant & items
$tPrevRes = dispatchApi('GET', '/api/themes/theme-14/preview', [], [], ['ACCEPT' => 'text/html']);
assertSame(200, $tPrevRes['status'], 'Tenant preview /api/themes/theme-14/preview returns 200');
assertTrue(str_contains($tPrevRes['raw'], 'چلوکباب ویژه دقیق'), 'Tenant preview injects real tenant product');

// 8.6 SPA Routes + Vite Manifest CSS (including Vazirmatn preload-helper CSS) + Admin RBAC
foreach (['/', '/login', '/dashboard', '/categories', '/products', '/themes', '/restaurant', '/domains', '/qr', '/media', '/subscription'] as $spaRoute) {
    $r = dispatchApi('GET', $spaRoute, [], [], ['ACCEPT' => 'text/html']);
    assertSame(200, $r['status'], "SPA route {$spaRoute} returns 200 HTML");
    assertTrue(str_contains($r['raw'], 'id="app"'), "SPA route {$spaRoute} renders #app shell");
    assertTrue(str_contains($r['raw'], '/build/js/app.js'), "SPA route {$spaRoute} resolves /build/js/app.js");
    assertTrue(str_contains($r['raw'], 'preload-helper-'), "SPA route {$spaRoute} injects shared font CSS from manifest imports");
}

// Tenant user hitting /admin/* browser route must get 403
foreach (['/admin', '/admin/dashboard', '/admin/themes', '/admin/tenants', '/admin/plans', '/admin/payments', '/admin/stats'] as $admRoute) {
    $r = dispatchApi('GET', $admRoute, [], [], ['ACCEPT' => 'text/html']);
    assertSame(403, $r['status'], "Non-super-admin on {$admRoute} gets 403");
}

// Super Admin hitting /admin/* browser routes gets 200 HTML with admin bundle + Vazirmatn CSS
AuthService::logout();
dispatchApi('POST', '/api/auth/login', ['email' => 'super@platform.com', 'password' => 'SuperSecret123!']);
foreach (['/admin', '/admin/dashboard', '/admin/themes', '/admin/tenants', '/admin/plans', '/admin/payments', '/admin/stats'] as $admRoute) {
    $r = dispatchApi('GET', $admRoute, [], [], ['ACCEPT' => 'text/html']);
    assertSame(200, $r['status'], "Super Admin on {$admRoute} gets 200 HTML");
    assertTrue(str_contains($r['raw'], 'id="admin"'), "Admin route {$admRoute} renders #admin shell");
    assertTrue(str_contains($r['raw'], '/build/js/admin.js'), "Admin route {$admRoute} resolves /build/js/admin.js");
    assertTrue(str_contains($r['raw'], 'preload-helper-'), "Admin route {$admRoute} injects Vazirmatn font CSS");
}

// ---------------------------------------------------------------------------
// TEST GROUP 9: Public SaaS Website, Unauthenticated Gallery, All 16 Live Demos,
// All-16 Theme Selection & Render Switch, and Safe Theme Deactivation Rules
// ---------------------------------------------------------------------------

// 9.1 Unauthenticated visitor accesses Landing, Public Gallery API, Plans API, and all 16 Live Demos
AuthService::logout();
$pubThemesRes = dispatchApi('GET', '/api/themes');
assertSame(200, $pubThemesRes['status'], 'Public GET /api/themes works without login');
assertTrue(count($pubThemesRes['json']['data']['themes'] ?? []) === 16, 'Public gallery returns all 16 active themes');

$pubPlansRes = dispatchApi('GET', '/api/plans');
assertSame(200, $pubPlansRes['status'], 'Public GET /api/plans works without login');
assertTrue(count($pubPlansRes['json']['data']['plans'] ?? []) >= 2, 'Public pricing returns real DB plans');

foreach (['/', '/themes', '/demo/theme-01', '/demo/theme-16', '/onboarding', '/panel/themes'] as $pubSpa) {
    $r = dispatchApi('GET', $pubSpa, [], [], ['ACCEPT' => 'text/html']);
    assertSame(200, $r['status'], "Public/SPA route {$pubSpa} responds 200");
    assertTrue(str_contains($r['raw'], 'id="app"'), "Route {$pubSpa} loads app shell");
}

// 9.2 All 16 /demo/theme-XX/render render independently via ThemeRenderer without login & without production data
foreach (range(1, 16) as $idx) {
    $slug = sprintf('theme-%02d', $idx);
    $demoRes = dispatchApi('GET', "/demo/{$slug}/render", [], [], ['ACCEPT' => 'text/html']);
    assertSame(200, $demoRes['status'], "Public demo /demo/{$slug}/render returns 200");
    assertTrue(str_contains($demoRes['raw'], 'window.__MENU_DATA__'), "Public demo {$slug} uses ThemeRenderer __MENU_DATA__");
    assertTrue(str_contains($demoRes['raw'], 'رستوران و کافه سرآشپز'), "Public demo {$slug} uses isolated sample restaurant");
    assertTrue(!str_contains($demoRes['raw'], 'چلوکباب ویژه دقیق'), "Public demo {$slug} never leaks production Tenant A products");
}

// Non-existent theme returns honest 404 (never falls back silently to another theme)
$missingDemo = dispatchApi('GET', '/demo/theme-999/render', [], [], ['ACCEPT' => 'text/html']);
assertSame(404, $missingDemo['status'], 'Missing theme /demo/theme-999/render returns 404');

// 9.3 Every single one of the 16 themes can be selected by Tenant A & actually changes public menu output
AuthService::logout();
dispatchApi('POST', '/api/auth/login', ['email' => 'ownera@example.com', 'password' => 'NewStrongPass456']);
$renderedSnapshots = [];
foreach (range(1, 16) as $idx) {
    $slug = sprintf('theme-%02d', $idx);
    $sel = dispatchApi('POST', '/api/onboarding/theme', ['slug' => $slug]);
    assertSame(200, $sel['status'], "Tenant A selects {$slug} successfully");
    $menuOut = dispatchApi('GET', '/menu', [], ['store' => 'cafe-alpha'], ['ACCEPT' => 'text/html']);
    assertSame(200, $menuOut['status'], "Public menu renders with {$slug}");
    assertTrue(str_contains($menuOut['raw'], 'چلوکباب ویژه دقیق'), "Public menu with {$slug} contains Tenant A real item");
    $renderedSnapshots[$slug] = md5($menuOut['raw']);
}
assertTrue(count(array_unique(array_values($renderedSnapshots))) === 16, 'Each of the 16 themes produces distinct rendered HTML output');

// 9.4 Deactivating theme-16 hides it from public gallery & new selection, WITHOUT breaking Tenant A's existing menu!
AuthService::logout();
dispatchApi('POST', '/api/auth/login', ['email' => 'super@platform.com', 'password' => 'SuperSecret123!']);
$deactRes = dispatchApi('POST', '/api/admin/themes/theme-16/toggle');
assertSame(200, $deactRes['status'], 'Admin deactivates theme-16');
assertSame(false, $deactRes['json']['data']['is_active'] ?? null, 'theme-16 is_active is false in DB');

// Public gallery hides deactivated theme-16
AuthService::logout();
$afterDeactThemes = dispatchApi('GET', '/api/themes');
$slugsAfter = array_column($afterDeactThemes['json']['data']['themes'] ?? [], 'slug');
assertTrue(!in_array('theme-16', $slugsAfter, true), 'Deactivated theme-16 excluded from public /api/themes');
assertSame(15, count($slugsAfter), 'Public gallery shows 15 active themes');

// Public demo for deactivated theme-16 returns 404
$deactDemo = dispatchApi('GET', '/demo/theme-16/render', [], [], ['ACCEPT' => 'text/html']);
assertSame(404, $deactDemo['status'], 'Deactivated theme-16 public demo returns 404');

// Existing Tenant A (which already had theme-16 selected) STILL renders cleanly!
$existingMenuStillOk = dispatchApi('GET', '/menu', [], ['store' => 'cafe-alpha'], ['ACCEPT' => 'text/html']);
assertSame(200, $existingMenuStillOk['status'], 'Existing tenant using deactivated theme-16 still renders 200');
assertTrue(str_contains($existingMenuStillOk['raw'], 'چلوکباب ویژه دقیق'), 'Existing tenant menu data intact after theme deactivation');

// Tenant B CANNOT newly select deactivated theme-16
dispatchApi('POST', '/api/auth/login', ['email' => 'ownerb@example.com', 'password' => 'StrongPass123']);
$tenantBSelectDeact = dispatchApi('POST', '/api/onboarding/theme', ['slug' => 'theme-16']);
assertSame(400, $tenantBSelectDeact['status'], 'Inactive theme-16 rejected for new tenant selection (400)');

// Re-activate theme-16 so default catalog has all 16 active
AuthService::logout();
dispatchApi('POST', '/api/auth/login', ['email' => 'super@platform.com', 'password' => 'SuperSecret123!']);
$reactRes = dispatchApi('POST', '/api/admin/themes/theme-16/toggle');
assertSame(200, $reactRes['status'], 'Admin re-activates theme-16');
assertSame(true, $reactRes['json']['data']['is_active'] ?? null, 'theme-16 is_active restored to true');

echo json_encode([
    'php_version' => PHP_VERSION,
    'passed' => $passed,
    'failed' => $failed,
    'failures' => $failures,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

exit($failed > 0 ? 1 : 0);
