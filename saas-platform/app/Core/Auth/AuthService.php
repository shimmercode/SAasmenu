<?php
namespace App\Core\Auth;

use App\Models\User;
use App\Models\Tenant;

class AuthService {
    
    public static function attempt(string $email, string $password): ?User {
        $user = User::findByEmail($email);
        if (!$user) return null;
        if (!$user->verifyPassword($password)) return null;
        if (!$user->is_active) return null;
        
        self::login($user);
        return $user;
    }
    
    public static function login(User $user): void {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['tenant_id'] = $user->tenant_id;
        $_SESSION['role'] = $user->role;
        $_SESSION['logged_in'] = true;
    }
    
    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain']);
        }
        session_destroy();
    }
    
    public static function user(): ?User {
        if (!self::check()) return null;
        return User::find($_SESSION['user_id']);
    }
    
    public static function check(): bool {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public static function id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function tenantId(): ?int {
        return $_SESSION['tenant_id'] ?? null;
    }
    
    public static function isAdmin(): bool {
        return in_array($_SESSION['role'] ?? '', ['super-admin', 'admin']);
    }
    
    public static function isSuperAdmin(): bool {
        return ($_SESSION['role'] ?? '') === 'super-admin';
    }
    
    public static function register(array $data): User {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => User::hashPassword($data['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);
    }
    
    public static function generateCsrfToken(): string {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function verifyCsrfToken(string $token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
