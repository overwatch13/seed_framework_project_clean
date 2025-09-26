<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Post Model
 * 
 * Example model for user posts.
 */
class Post extends BaseModel
{
    protected string $table = 'posts';
    protected array $fillable = ['title', 'content', 'user_id', 'status'];
    protected array $hidden = [];
    protected array $casts = [
        'id' => 'int',
        'user_id' => 'int',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];
    
    // Enable soft deletes
    protected bool $softDeletes = true;
    
    /**
     * Post belongs to user
     */
    public function user(): array
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get published posts
     */
    public function getPublished(): array
    {
        return $this->where('status', 'published');
    }
    
    /**
     * Get posts by user
     */
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId);
    }
}
