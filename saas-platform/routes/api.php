<?php

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Http\Router;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\AdminMiddleware;
use App\Core\Auth\AuthService;
use App\Models\Tenant;
use App\Services\ThemeRenderer;

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\RestaurantController;
use App\Controllers\AdminController;
use App\Controllers\SubscriptionController;
use App\Controllers\PaymentController;
use App\Controllers\MediaController;
use App\Controllers\DomainController;
use App\Controllers\QrController;
use App\Controllers\OnboardingController;

$router = new Router();

// Root: tenant menu on subdomain/custom domain, SPA on browser, health JSON on API accept
$router->get('/', function (Request $request) {
    $tenant = Tenant::resolveByHost($request->hostWithoutPort());
    if ($tenant && $tenant->isActive()) {
        $renderer = new ThemeRenderer();
        return Response::html($renderer->render($tenant));
    }

    if ($request->wantsJson()) {
        return Response::json([
            'name' => 'Digital Menu SaaS API',
            'version' => '1.0.0',
            'status' => 'healthy',
        ]);
    }

    $html = render_vite_html(BASE_PATH . '/resources/views/app.html', 'resources/js/app/main.ts');
    return $html !== ''
        ? Response::html($html)
        : Response::json(['name' => 'Digital Menu SaaS API', 'version' => '1.0.0', 'status' => 'healthy']);
});

// Public view-only menu route (tenant-specific via subdomain or verified custom domain)
$router->get('/menu', function (Request $request) {
    $host = $request->hostWithoutPort();
    $tenant = Tenant::resolveByHost($host);

    if (!$tenant) {
        $sub = trim((string)$request->query('store', ''));
        if ($sub !== '') {
            $tenant = Tenant::findBySubdomain($sub);
        }
    }

    if (!$tenant) {
        return Response::notFound('Tenant not found');
    }

    if (!$tenant->isActive()) {
        return Response::forbidden('Store is inactive');
    }

    $renderer = new ThemeRenderer();
    return Response::html($renderer->render($tenant));
});

// Frontend Vue SPA browser routes
foreach (['/login', '/register', '/dashboard', '/categories', '/products'] as $spaRoute) {
    $router->get($spaRoute, function () {
        return Response::html(render_vite_html(BASE_PATH . '/resources/views/app.html', 'resources/js/app/main.ts'));
    });
}

// Admin Vue SPA fallback routes (Super Admin only)
$serveAdminSpa = function () {
    if (!AuthService::check()) {
        return Response::redirect('/login');
    }
    if (!AuthService::isSuperAdmin()) {
        return Response::forbidden('Super admin access required');
    }
    return Response::html(render_vite_html(BASE_PATH . '/resources/views/admin.html', 'resources/js/admin/main.ts'));
};
$router->get('/admin', $serveAdminSpa);
foreach (['/admin/tenants', '/admin/subscriptions', '/admin/plans', '/admin/payments', '/admin/themes'] as $adminSpaRoute) {
    $router->get($adminSpaRoute, $serveAdminSpa);
}

// Public payment callbacks (root + /api alias)
$router->get('/payment/callback', [PaymentController::class, 'callback']);
$router->post('/payment/callback', [PaymentController::class, 'callback']);

// JSON API routes (/api/* matching frontend baseURL: '/api')
$router->group(['prefix' => '/api'], function (Router $router) {
    $router->get('/', function () {
        return Response::json([
            'name' => 'Digital Menu SaaS API',
            'version' => '1.0.0',
            'status' => 'healthy',
        ]);
    });

    // Public auth & onboarding registration
    $router->post('/auth/register', [OnboardingController::class, 'register']);
    $router->post('/auth/login', [AuthController::class, 'login']);

    // Public payment callback
    $router->get('/payment/callback', [PaymentController::class, 'callback']);
    $router->post('/payment/callback', [PaymentController::class, 'callback']);

    // Protected tenant & user routes
    $router->group(['middleware' => [AuthMiddleware::class]], function (Router $router) {
        // Auth
        $router->get('/auth/me', [AuthController::class, 'me']);
        $router->post('/auth/logout', [AuthController::class, 'logout']);
        $router->put('/auth/password', [AuthController::class, 'changePassword']);

        // Onboarding
        $router->post('/onboarding/plan', [OnboardingController::class, 'selectPlan']);
        $router->post('/onboarding/payment', [OnboardingController::class, 'completePayment']);
        $router->post('/onboarding/restaurant', [OnboardingController::class, 'setupRestaurant']);
        $router->post('/onboarding/theme', [OnboardingController::class, 'selectTheme']);
        $router->post('/onboarding/subdomain', [OnboardingController::class, 'setupSubdomain']);
        $router->post('/onboarding/publish', [OnboardingController::class, 'publishMenu']);
        $router->get('/onboarding/status', [OnboardingController::class, 'status']);

        // Categories
        $router->get('/categories', [CategoryController::class, 'index']);
        $router->post('/categories', [CategoryController::class, 'store']);
        $router->get('/categories/{id}', [CategoryController::class, 'show']);
        $router->put('/categories/{id}', [CategoryController::class, 'update']);
        $router->delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Products
        $router->get('/products', [ProductController::class, 'index']);
        $router->post('/products', [ProductController::class, 'store']);
        $router->get('/products/{id}', [ProductController::class, 'show']);
        $router->put('/products/{id}', [ProductController::class, 'update']);
        $router->delete('/products/{id}', [ProductController::class, 'destroy']);

        // Restaurant
        $router->get('/restaurant', [RestaurantController::class, 'show']);
        $router->put('/restaurant', [RestaurantController::class, 'update']);

        // Subscription
        $router->get('/subscription', [SubscriptionController::class, 'index']);
        $router->put('/subscription/plan', [SubscriptionController::class, 'changePlan']);
        $router->post('/subscription/cancel', [SubscriptionController::class, 'cancel']);
        $router->post('/subscription/renew', [SubscriptionController::class, 'renew']);

        // Payment
        $router->post('/payment/create', [PaymentController::class, 'createPayment']);
        $router->get('/payment/history', [PaymentController::class, 'history']);

        // Media
        $router->get('/media', [MediaController::class, 'index']);
        $router->post('/media/upload', [MediaController::class, 'upload']);
        $router->delete('/media/{id}', [MediaController::class, 'delete']);

        // Domain
        $router->get('/domains', [DomainController::class, 'index']);
        $router->post('/domains', [DomainController::class, 'create']);
        $router->post('/domains/{id}/verify', [DomainController::class, 'verify']);

        // QR Code
        $router->get('/qr', [QrController::class, 'index']);
        $router->post('/qr/generate', [QrController::class, 'generate']);
        $router->get('/qr/{id}/download', [QrController::class, 'download']);
    });

    // Super Admin routes
    $router->group(['prefix' => '/admin', 'middleware' => [AuthMiddleware::class, AdminMiddleware::class]], function (Router $router) {
        $router->get('/dashboard', [AdminController::class, 'dashboard']);
        $router->get('/tenants', [AdminController::class, 'tenants']);
        $router->get('/tenants/{id}', [AdminController::class, 'tenantDetail']);
        $router->post('/tenants/{id}/suspend', [AdminController::class, 'suspendTenant']);
        $router->post('/tenants/{id}/activate', [AdminController::class, 'activateTenant']);
        $router->get('/plans', [AdminController::class, 'plans']);
        $router->post('/plans', [AdminController::class, 'createPlan']);
        $router->put('/plans/{id}', [AdminController::class, 'updatePlan']);
        $router->get('/themes', [AdminController::class, 'themes']);
        $router->post('/themes', [AdminController::class, 'createTheme']);
        $router->get('/payments', [AdminController::class, 'allPayments']);
        $router->get('/stats', [AdminController::class, 'stats']);
    });
});

return $router;
