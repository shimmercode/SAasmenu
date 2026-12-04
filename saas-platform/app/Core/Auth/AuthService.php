<?php
/**
 * Authentication Service
 */

namespace App\Core\Auth;

use App\Models\User;

class AuthService {
    private static ?User $currentUser = null;

    public static function attempt(string $email, string $password): ?User {
        $email = strtolower(trim($email));
        $user = User::findByEmail($email);

        if (!$user || !(bool)$user->is_active) {
            return null;
        }

        if (!$user->verifyPassword($password)) {
            return null;
        }

        try {
            $user->last_login_at = date('Y-m-d H:i:s');
            $user->save();
        } catch (\Throwable $e) {
            // Non-fatal if column missing in minimal test schema
        }

        self::login($user);
        return $user;
    }

    public static function login(User $user): void {
        self::$currentUser = $user;

        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }

        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            @session_regenerate_id(true);
        }

        $_SESSION['user_id'] = (int)$user->id;
        $_SESSION['user_role'] = (string)$user->role;
        $_SESSION['tenant_id'] = $user->tenant_id !== null ? (int)$user->tenant_id : null;
        $_SESSION['last_activity'] = time();
    }

    public static function logout(): void {
        self::$currentUser = null;
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            if (!headers_sent()) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'] ?? '/',
                    $params['domain'] ?? '',
                    (bool)($params['secure'] ?? false),
                    (bool)($params['httponly'] ?? true)
                );
            }
            @session_destroy();
        }
    }

    public static function user(): ?User {
        if (!isset($_SESSION['user_id'])) {
            self::$currentUser = null;
            return null;
        }

        $lifetimeMinutes = (int)(\config('session.lifetime', 120));
        if ($lifetimeMinutes > 0 && isset($_SESSION['last_activity'])) {
            if ((time() - (int)$_SESSION['last_activity']) > ($lifetimeMinutes * 60)) {
                self::logout();
                return null;
            }
        }

        if (self::$currentUser === null || (int)self::$currentUser->id !== (int)$_SESSION['user_id']) {
            $loaded = User::find((int)$_SESSION['user_id']);
            if (!$loaded || !(bool)$loaded->is_active) {
                self::logout();
                return null;
            }
            self::$currentUser = $loaded;
        }

        $_SESSION['last_activity'] = time();
        return self::$currentUser;
    }

    public static function resetCache(): void {
        self::$currentUser = null;
    }

    public static function check(): bool {
        return self::user() !== null;
    }

    public static function id(): ?int {
        $user = self::user();
        return $user ? (int)$user->id : null;
    }

    public static function tenantId(): ?int {
        $user = self::user();
        if (!$user || $user->tenant_id === null) {
            return null;
        }
        return (int)$user->tenant_id;
    }

    public static function isAdmin(): bool {
        $user = self::user();
        return $user && $user->isAdmin();
    }

    public static function isSuperAdmin(): bool {
        $user = self::user();
        return $user && $user->isSuperAdmin();
    }

    public static function register(array $data): User {
        return User::create([
            'tenant_id' => $data['tenant_id'] ?? null,
            'name' => trim((string)$data['name']),
            'email' => strtolower(trim((string)$data['email'])),
            'password' => User::hashPassword((string)$data['password']),
            'role' => 'customer',
            'is_active' => 1,
        ]);
    }
}
