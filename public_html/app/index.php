<?php
/**
 * Dashboard Application Entry Point
 * PHP 7.4 compatible
 *
 * All dashboard requests resolve through this front controller.
 */

// Bootstrap
$bootstrap = require __DIR__ . '/../../digital-menu-private/bootstrap.php';
$config = $bootstrap['config'];
$db = $bootstrap['db'];

// Router
$router = new Router();

// Dashboard routes
$router->get('/app/login', array('AuthController', 'showLogin'));
$router->post('/app/login', array('AuthController', 'login'));
$router->get('/app/register', array('AuthController', 'showRegister'));
$router->post('/app/register', array('AuthController', 'register'));
$router->get('/app/logout', array('AuthController', 'logout'));

$router->get('/app/dashboard', array('DashboardController', 'index'));
$router->get('/app/stores', array('StoreController', 'index'));
$router->get('/app/stores/create', array('StoreController', 'create'));
$router->post('/app/stores', array('StoreController', 'store'));
$router->get('/app/stores/:id/edit', array('StoreController', 'edit'));
$router->post('/app/stores/:id', array('StoreController', 'update'));
$router->post('/app/stores/:id/delete', array('StoreController', 'delete'));

$router->get('/app/stores/:storeId/categories', array('CategoryController', 'index'));
$router->post('/app/stores/:storeId/categories', array('CategoryController', 'store'));
$router->post('/app/stores/:storeId/categories/:id', array('CategoryController', 'update'));
$router->post('/app/stores/:storeId/categories/:id/delete', array('CategoryController', 'delete'));

$router->get('/app/stores/:storeId/categories/:categoryId/products', array('ProductController', 'index'));
$router->post('/app/stores/:storeId/categories/:categoryId/products', array('ProductController', 'store'));
$router->post('/app/stores/:storeId/categories/:categoryId/products/:id', array('ProductController', 'update'));
$router->post('/app/stores/:storeId/categories/:categoryId/products/:id/delete', array('ProductController', 'delete'));

$router->get('/app/themes', array('ThemeController', 'index'));
$router->post('/app/themes/select', array('ThemeController', 'select'));

$router->get('/app/qr', array('QrController', 'index'));
$router->post('/app/qr/generate', array('QrController', 'generate'));
$router->get('/app/qr/:id/download', array('QrController', 'download'));

$router->post('/app/stores/:storeId/media', array('MediaController', 'upload'));
$router->post('/app/stores/:storeId/media/:id/delete', array('MediaController', 'delete'));

// Dispatch
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$router->dispatch($requestUri, $requestMethod);
