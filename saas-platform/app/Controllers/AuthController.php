<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\User;

class AuthController {
    
    public function login(Request $request): Response {
        $email = $request->input('email');
        $password = $request->input('password');
        
        if (!$email || !$password) {
            return Response::error('Email and password are required', 400);
        }
        
        $user = AuthService::attempt($email, $password);
        
        if (!$user) {
            return Response::error('Invalid credentials', 401);
        }
        
        return Response::success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id,
            ],
        ], 'Login successful');
    }
    
    public function register(Request $request): Response {
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        $passwordConfirmation = $request->input('password_confirmation');
        
        if (!$name || !$email || !$password) {
            return Response::error('Name, email and password are required', 400);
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
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ], 'Registration successful');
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
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id,
            ],
        ]);
    }
}
