<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\User;

class AuthController {

    public function login(Request $request): Response {
        $email = strtolower(trim((string)$request->input('email', '')));
        $password = (string)$request->input('password', '');

        if ($email === '' || $password === '') {
            return Response::error('Email and password are required', 400);
        }

        $user = AuthService::attempt($email, $password);

        if (!$user) {
            return Response::error('Invalid credentials', 401);
        }

        return Response::success([
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id !== null ? (int)$user->tenant_id : null,
            ],
        ], 'Login successful');
    }

    public function register(Request $request): Response {
        $name = trim((string)$request->input('name', ''));
        $email = strtolower(trim((string)$request->input('email', '')));
        $password = (string)$request->input('password', '');
        $passwordConfirmation = (string)$request->input('password_confirmation', '');

        if ($name === '' || $email === '' || $password === '') {
            return Response::error('Name, email and password are required', 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return Response::error('Invalid email address', 400);
        }

        if ($password !== $passwordConfirmation) {
            return Response::error('Password confirmation does not match', 400);
        }

        if (strlen($password) < 8) {
            return Response::error('Password must be at least 8 characters', 400);
        }

        $existing = User::findByEmail($email);
        if ($existing) {
            return Response::error('Email already registered', 409);
        }

        $user = AuthService::register([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        AuthService::login($user);

        return Response::success([
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id !== null ? (int)$user->tenant_id : null,
            ],
        ], 'Registration successful');
    }

    public function changePassword(Request $request): Response {
        $user = AuthService::user();
        if (!$user) {
            return Response::unauthorized('Not authenticated');
        }

        $currentPassword = (string)$request->input('current_password', '');
        $newPassword = (string)$request->input('new_password', '');
        $confirmPassword = $request->input('new_password_confirmation');

        if ($currentPassword === '' || $newPassword === '') {
            return Response::error('Current and new password are required', 400);
        }

        if (!$user->verifyPassword($currentPassword)) {
            return Response::error('Current password is incorrect', 400);
        }

        if (strlen($newPassword) < 8) {
            return Response::error('New password must be at least 8 characters', 400);
        }

        if ($confirmPassword !== null && $newPassword !== (string)$confirmPassword) {
            return Response::error('Password confirmation does not match', 400);
        }

        $user->password = User::hashPassword($newPassword);
        $user->save();
        AuthService::login($user);

        return Response::success(null, 'Password updated successfully');
    }

    public function logout(): Response {
        AuthService::logout();
        return Response::success(null, 'Logged out successfully');
    }

    public function me(): Response {
        $user = AuthService::user();
        if (!$user) {
            return Response::unauthorized('Not authenticated');
        }

        return Response::success([
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id !== null ? (int)$user->tenant_id : null,
            ],
        ]);
    }
}
