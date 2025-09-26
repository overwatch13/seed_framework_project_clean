<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * User Model
 * 
 * Represents the users table with relationships.
 */
class User extends BaseModel
{
    protected string $table = 'users';
    protected array $fillable = ['name', 'email', 'password'];
    protected array $hidden = ['password', 'remember_token'];
    protected array $casts = [
        'id' => 'int',
        'created_at' => 'date',
        'updated_at' => 'date',
        'email_verified_at' => 'date'
    ];
    
    // Enable soft deletes if needed
    protected bool $softDeletes = false;
    
    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->whereFirst('email', $email);
    }
    
    /**
     * Find user by email for authentication (includes password)
     */
    public function findByEmailForAuth(string $email): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email";
        $result = Database::fetchOne($sql, ['email' => $email]);
        return $result ?: null;
    }

    /**
     * Find user by ID without casting (for views)
     */
    public function findForView(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $result = Database::fetchOne($sql, ['id' => $id]);
        return $result ?: null;
    }
    
    /**
     * Get active users
     */
    public function getActiveUsers(): array
    {
        return $this->where('status', 'active');
    }
    
    /**
     * Create user with hashed password
     */
    public function createUser(array $data): array
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $userId = $this->create($data);
        $user = $this->find($userId);
        
        if (!$user) {
            throw new \Exception('Failed to create user');
        }
        
        return $user;
    }
    
    /**
     * Update user and return updated record
     */
    public function updateUser(int $userId, array $data): array
    {
        $this->update($userId, $data);
        $user = $this->find($userId);
        
        if (!$user) {
            throw new \App\Exceptions\NotFoundException('User not found');
        }
        
        return $user;
    }
    
    /**
     * Verify user password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
    
    /**
     * Check if user has verified email
     */
    public function hasVerifiedEmail(array $user): bool
    {
        return !empty($user['email_verified_at']);
    }
    
    /**
     * Mark email as verified
     */
    public function markEmailAsVerified(int $userId): int
    {
        return $this->update($userId, [
            'email_verified_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    // =================== RELATIONSHIPS ===================
    
    /**
     * User has many posts (example relationship)
     */
    public function posts(): array
    {
        return $this->hasMany(Post::class);
    }
    
    /**
     * User has one profile (example relationship)
     */
    public function profile(): array
    {
        return $this->hasOne(UserProfile::class);
    }
    
    /**
     * User belongs to many roles (example many-to-many relationship)
     */
    public function roles(): array
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }
}
