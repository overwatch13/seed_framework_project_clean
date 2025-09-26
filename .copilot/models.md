# Model Instructions for GitHub Copilot

When creating or modifying models in this PHP MVC framework:

## Template Structure
```php
<?php
declare(strict_types=1);

namespace App\Models;

class YourModel extends BaseModel
{
    protected string $table = 'your_table';
    protected string $primaryKey = 'id';
    protected array $fillable = ['column1', 'column2'];
    protected array $hidden = ['password', 'token'];
    protected array $casts = [
        'created_at' => 'datetime',
        'is_active' => 'boolean'
    ];
}
```

## Available Methods (inherited from BaseModel)
- `find(int $id)` - Find by primary key
- `all()` - Get all records
- `where(string $column, $value)` - Filter records
- `create(array $data)` - Create new record
- `update(int $id, array $data)` - Update existing record
- `delete(int $id)` - Delete record
- `paginate(int $page, int $perPage)` - Paginated results

## Custom Methods Pattern
```php
public function findByEmail(string $email): ?array
{
    $sql = "SELECT * FROM {$this->table} WHERE email = :email";
    $result = Database::fetchOne($sql, ['email' => $email]);
    
    return $result ? $this->castAttributes($result) : null;
}

public function getActive(): array
{
    $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY created_at DESC";
    $results = Database::fetchAll($sql);
    
    return array_map([$this, 'castAttributes'], $results);
}
```

## Relationships (manual implementation)
```php
public function posts(): array
{
    $sql = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC";
    return Database::fetchAll($sql, ['user_id' => $this->id]);
}

public function belongsTo(string $foreignKey, string $relatedTable, string $relatedKey = 'id'): ?array
{
    $sql = "SELECT * FROM {$relatedTable} WHERE {$relatedKey} = :{$foreignKey}";
    return Database::fetchOne($sql, [$foreignKey => $this->data[$foreignKey] ?? null]);
}
```
