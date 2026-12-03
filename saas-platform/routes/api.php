<?php

use App\Core\Http\Router;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\AdminMiddleware;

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

// Public routes
$router->get('/', function() {
    return \App\Core\Http\Response::json([
        'name' => 'Digital Menu SaaS API',
        'version' => '1.0.0',
        'status' => 'healthy',
    ]);
});

// Public menu route (tenant-specific)
$router->get('/menu', function() {
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $subdomain = explode('.', $host)[0] ?? '';
    
    if (!$subdomain) {
        return \App\Core\Http\Response::error('Invalid subdomain', 400);
    }
    
    $tenant = \App\Models\Tenant::where('subdomain', $subdomain)[0] ?? null;
    if (!$tenant) {
        return \App\Core\Http\Response::error('Tenant not found', 404);
    }
    
    $renderer = new \App\Services\ThemeRenderer();
    $html = $renderer->render($tenant);
    
    return \App\Core\Http\Response::html($html);
});

// Public onboarding (registration)
$router->post('/auth/register', [OnboardingController::class, 'register']);

// Auth routes
$router->post('/auth/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
$router->group(['middleware' => [AuthMiddleware::class]], function($router) {
    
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

// Payment callback (public)
$router->get('/payment/callback', [PaymentController::class, 'callback']);
$router->post('/payment/callback', [PaymentController::class, 'callback']);

// Admin routes
$router->group(['middleware' => [AdminMiddleware::class]], function($router) {
    $router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
    $router->get('/admin/tenants', [AdminController::class, 'tenants']);
    $router->get('/admin/tenants/{id}', [AdminController::class, 'tenantDetail']);
    $router->post('/admin/tenants/{id}/suspend', [AdminController::class, 'suspendTenant']);
    $router->post('/admin/tenants/{id}/activate', [AdminController::class, 'activateTenant']);
    $router->get('/admin/plans', [AdminController::class, 'plans']);
    $router->post('/admin/plans', [AdminController::class, 'createPlan']);
    $router->put('/admin/plans/{id}', [AdminController::class, 'updatePlan']);
    $router->get('/admin/themes', [AdminController::class, 'themes']);
    $router->post('/admin/themes', [AdminController::class, 'createTheme']);
    $router->get('/admin/payments', [AdminController::class, 'allPayments']);
    $router->get('/admin/stats', [AdminController::class, 'stats']);
});

return $router;
