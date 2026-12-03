<?php
use App\Core\Http\Router;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\RestaurantController;
use App\Controllers\AdminController;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\AdminMiddleware;

$router = new Router();

// Public routes
$router->get('/', function() {
    return \App\Core\Http\Response::json([
        'name' => 'Digital Menu SaaS API',
        'version' => '1.0.0',
        'status' => 'healthy',
    ]);
});

$router->post('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/register', [AuthController::class, 'register']);

// Protected routes
$router->group(['middleware' => [AuthMiddleware::class]], function($router) {
    $router->get('/auth/me', [AuthController::class, 'me']);
    $router->post('/auth/logout', [AuthController::class, 'logout']);
    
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
});

// Admin routes
$router->group(['middleware' => [AdminMiddleware::class]], function($router) {
    $router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
    $router->get('/admin/tenants', [AdminController::class, 'tenants']);
});

return $router;
