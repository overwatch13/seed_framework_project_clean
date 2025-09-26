<?php
declare(strict_types=1);

namespace App\Models;

/**
 * UserProfile Model
 * 
 * Extended user profile information.
 */
class UserProfile extends BaseModel
{
    protected string $table = 'user_profiles';
    protected array $fillable = [
        'user_id', 'first_name', 'last_name', 'bio', 
        'phone', 'address', 'avatar', 'birth_date'
    ];
    protected array $hidden = [];
    protected array $casts = [
        'id' => 'int',
        'user_id' => 'int',
        'birth_date' => 'date',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];
    
    /**
     * Profile belongs to user
     */
    public function user(): array
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get full name
     */
    public function getFullName(array $profile): string
    {
        return trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''));
    }
    
    /**
     * Find profile by user ID
     */
    public function findByUserId(int $userId): ?array
    {
        return $this->whereFirst('user_id', $userId);
    }
}
