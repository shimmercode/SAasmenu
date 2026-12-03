<?php
/**
 * Admin Panel Entry Point
 */
require __DIR__ . '/../../bootstrap/app.php';

// Check if user is admin
if (!\App\Core\Auth\AuthService::isSuperAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

// Serve admin HTML
echo file_get_contents(BASE_PATH . '/resources/views/admin.html');
