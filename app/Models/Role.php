<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Role Model
 * 
 * User roles for authorization.
 */
class Role extends BaseModel
{
    protected string $table = 'roles';
    protected array $fillable = ['name', 'display_name', 'description'];
    protected array $hidden = [];
    protected array $casts = [
        'id' => 'int',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];
    
    /**
     * Role belongs to many users
     */
    public function users(): array
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }
    
    /**
     * Find role by name
     */
    public function findByName(string $name): ?array
    {
        return $this->whereFirst('name', $name);
    }
    
    /**
     * Check if role exists
     */
    public function exists(string $name): bool
    {
        return $this->findByName($name) !== null;
    }
}
