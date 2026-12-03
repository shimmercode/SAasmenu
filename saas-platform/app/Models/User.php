<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    protected string $table = 'users';
    protected array $fillable = [
        'tenant_id', 'name', 'email', 'password', 'role', 'is_active',
    ];
    protected array $hidden = ['password', 'remember_token'];
    
    public function tenant(): ?Tenant {
        if (!$this->tenant_id) return null;
        return Tenant::find($this->tenant_id);
    }
    
    public function isAdmin(): bool {
        return in_array($this->role, ['super-admin', 'admin']);
    }
    
    public function isSuperAdmin(): bool {
        return $this->role === 'super-admin';
    }
    
    public function isCustomer(): bool {
        return $this->role === 'customer';
    }
    
    public function verifyPassword(string $password): bool {
        return password_verify($password, $this->password);
    }
    
    public static function findByEmail(string $email): ?self {
        $users = static::where('email', $email);
        return $users[0] ?? null;
    }
    
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    }
}
