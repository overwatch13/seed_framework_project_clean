<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Base Model Class
 * 
 * Provides common functionality for all models with relationships support.
 */
abstract class BaseModel
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $casts = [];
    protected array $relationships = [];
    
    // Soft deletes support
    protected bool $softDeletes = false;
    protected string $deletedAtColumn = 'deleted_at';
    
    /**
     * Find record by ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        
        if ($this->softDeletes) {
            $sql .= " AND ({$this->deletedAtColumn} IS NULL)";
        }
        
        $result = Database::fetchOne($sql, ['id' => $id]);
        
        return $result ? $this->castAttributes($result) : null;
    }
    
    /**
     * Find record by ID or throw exception
     */
    public function findOrFail(int $id): array
    {
        $result = $this->find($id);
        
        if (!$result) {
            throw new \App\Exceptions\NotFoundException("Record with ID {$id} not found in {$this->table}");
        }
        
        return $result;
    }
    
    /**
     * Get all records
     */
    public function all(string $orderBy = null, int $limit = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($this->softDeletes) {
            $sql .= " WHERE {$this->deletedAtColumn} IS NULL";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $results = Database::fetchAll($sql);
        return array_map([$this, 'castAttributes'], $results);
    }
    
    /**
     * Find records with conditions
     */
    public function where(string $column, mixed $value, string $operator = '='): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} {$operator} :value";
        
        if ($this->softDeletes) {
            $sql .= " AND ({$this->deletedAtColumn} IS NULL)";
        }
        
        $results = Database::fetchAll($sql, ['value' => $value]);
        return array_map([$this, 'castAttributes'], $results);
    }
    
    /**
     * Find first record with conditions
     */
    public function whereFirst(string $column, mixed $value, string $operator = '='): ?array
    {
        $results = $this->where($column, $value, $operator);
        return !empty($results) ? $results[0] : null;
    }
    
    /**
     * Create new record
     */
    public function create(array $data): int
    {
        // Filter only fillable fields
        $filteredData = $this->filterFillable($data);
        
        // Add timestamps if columns exist
        $this->addTimestamps($filteredData, 'create');
        
        return Database::insert($this->table, $filteredData);
    }
    
    /**
     * Update record
     */
    public function update(int $id, array $data): int
    {
        // Filter only fillable fields
        $filteredData = $this->filterFillable($data);
        
        // Add timestamps if columns exist
        $this->addTimestamps($filteredData, 'update');
        
        return Database::update(
            $this->table, 
            $filteredData, 
            "{$this->primaryKey} = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Delete record (soft delete if enabled)
     */
    public function delete(int $id): int
    {
        if ($this->softDeletes) {
            return $this->update($id, [$this->deletedAtColumn => date('Y-m-d H:i:s')]);
        }
        
        return Database::delete($this->table, "{$this->primaryKey} = :id", ['id' => $id]);
    }
    
    /**
     * Force delete record (permanent delete)
     */
    public function forceDelete(int $id): int
    {
        return Database::delete($this->table, "{$this->primaryKey} = :id", ['id' => $id]);
    }
    
    /**
     * Restore soft deleted record
     */
    public function restore(int $id): int
    {
        if (!$this->softDeletes) {
            throw new \Exception('Model does not support soft deletes');
        }
        
        return Database::update(
            $this->table,
            [$this->deletedAtColumn => null],
            "{$this->primaryKey} = :id",
            ['id' => $id]
        );
    }
    
    // =================== RELATIONSHIPS ===================
    
    /**
     * Define a one-to-one relationship
     */
    protected function hasOne(string $relatedModel, string $foreignKey = null, string $localKey = null): array
    {
        $foreignKey = $foreignKey ?? $this->getForeignKey();
        $localKey = $localKey ?? $this->primaryKey;
        
        return [
            'type' => 'hasOne',
            'model' => $relatedModel,
            'foreign_key' => $foreignKey,
            'local_key' => $localKey
        ];
    }
    
    /**
     * Define a one-to-many relationship
     */
    protected function hasMany(string $relatedModel, string $foreignKey = null, string $localKey = null): array
    {
        $foreignKey = $foreignKey ?? $this->getForeignKey();
        $localKey = $localKey ?? $this->primaryKey;
        
        return [
            'type' => 'hasMany',
            'model' => $relatedModel,
            'foreign_key' => $foreignKey,
            'local_key' => $localKey
        ];
    }
    
    /**
     * Define an inverse one-to-one or one-to-many relationship
     */
    protected function belongsTo(string $relatedModel, string $foreignKey = null, string $ownerKey = null): array
    {
        $relatedInstance = new $relatedModel();
        $relatedClassName = substr($relatedModel, strrpos($relatedModel, '\\') + 1);
        $foreignKey = $foreignKey ?? strtolower($relatedClassName) . '_id';
        $ownerKey = $ownerKey ?? $relatedInstance->primaryKey;
        
        return [
            'type' => 'belongsTo',
            'model' => $relatedModel,
            'foreign_key' => $foreignKey,
            'owner_key' => $ownerKey
        ];
    }
    
    /**
     * Define a many-to-many relationship
     */
    protected function belongsToMany(string $relatedModel, string $pivotTable = null, string $foreignPivotKey = null, string $relatedPivotKey = null): array
    {
        $relatedInstance = new $relatedModel();
        $pivotTable = $pivotTable ?? $this->getPivotTableName($relatedModel);
        $foreignPivotKey = $foreignPivotKey ?? $this->getForeignKey();
        $relatedPivotKey = $relatedPivotKey ?? $relatedInstance->getForeignKey();
        
        return [
            'type' => 'belongsToMany',
            'model' => $relatedModel,
            'pivot_table' => $pivotTable,
            'foreign_pivot_key' => $foreignPivotKey,
            'related_pivot_key' => $relatedPivotKey
        ];
    }
    
    /**
     * Load relationship data
     */
    public function with(string $relationship): array
    {
        if (!method_exists($this, $relationship)) {
            throw new \Exception("Relationship '{$relationship}' does not exist");
        }
        
        $relationConfig = $this->$relationship();
        $records = $this->all();
        
        return $this->loadRelationship($records, $relationship, $relationConfig);
    }
    
    /**
     * Load relationship for specific records
     */
    private function loadRelationship(array $records, string $relationshipName, array $config): array
    {
        if (empty($records)) {
            return $records;
        }
        
        $relatedModel = new $config['model']();
        
        switch ($config['type']) {
            case 'hasOne':
            case 'hasMany':
                return $this->loadHasRelationship($records, $relationshipName, $config, $relatedModel);
                
            case 'belongsTo':
                return $this->loadBelongsToRelationship($records, $relationshipName, $config, $relatedModel);
                
            case 'belongsToMany':
                return $this->loadBelongsToManyRelationship($records, $relationshipName, $config, $relatedModel);
                
            default:
                throw new \Exception("Unsupported relationship type: {$config['type']}");
        }
    }
    
    /**
     * Load has one/many relationship
     */
    private function loadHasRelationship(array $records, string $relationshipName, array $config, BaseModel $relatedModel): array
    {
        $localKeys = array_column($records, $config['local_key']);
        $relatedRecords = $relatedModel->whereIn($config['foreign_key'], $localKeys);
        
        // Group related records by foreign key
        $grouped = [];
        foreach ($relatedRecords as $related) {
            $foreignKeyValue = $related[$config['foreign_key']];
            if ($config['type'] === 'hasOne') {
                $grouped[$foreignKeyValue] = $related;
            } else {
                $grouped[$foreignKeyValue][] = $related;
            }
        }
        
        // Attach to parent records
        foreach ($records as &$record) {
            $localKeyValue = $record[$config['local_key']];
            if ($config['type'] === 'hasOne') {
                $record[$relationshipName] = $grouped[$localKeyValue] ?? null;
            } else {
                $record[$relationshipName] = $grouped[$localKeyValue] ?? [];
            }
        }
        
        return $records;
    }
    
    /**
     * Load belongs to relationship
     */
    private function loadBelongsToRelationship(array $records, string $relationshipName, array $config, BaseModel $relatedModel): array
    {
        $foreignKeys = array_unique(array_column($records, $config['foreign_key']));
        $relatedRecords = $relatedModel->whereIn($config['owner_key'], $foreignKeys);
        
        // Index by owner key
        $indexed = [];
        foreach ($relatedRecords as $related) {
            $indexed[$related[$config['owner_key']]] = $related;
        }
        
        // Attach to parent records
        foreach ($records as &$record) {
            $foreignKeyValue = $record[$config['foreign_key']];
            $record[$relationshipName] = $indexed[$foreignKeyValue] ?? null;
        }
        
        return $records;
    }
    
    /**
     * Load belongs to many relationship
     */
    private function loadBelongsToManyRelationship(array $records, string $relationshipName, array $config, BaseModel $relatedModel): array
    {
        $localKeys = array_column($records, $this->primaryKey);
        
        // Get pivot data
        $pivotSql = "SELECT * FROM {$config['pivot_table']} WHERE {$config['foreign_pivot_key']} IN (" . 
                   str_repeat('?,', count($localKeys) - 1) . '?)';
        $pivotRecords = Database::fetchAll($pivotSql, $localKeys);
        
        if (empty($pivotRecords)) {
            // No relationships found, set empty arrays
            foreach ($records as &$record) {
                $record[$relationshipName] = [];
            }
            return $records;
        }
        
        // Get related records
        $relatedKeys = array_unique(array_column($pivotRecords, $config['related_pivot_key']));
        $relatedRecords = $relatedModel->whereIn($relatedModel->primaryKey, $relatedKeys);
        
        // Index related records
        $indexedRelated = [];
        foreach ($relatedRecords as $related) {
            $indexedRelated[$related[$relatedModel->primaryKey]] = $related;
        }
        
        // Group by local key
        $grouped = [];
        foreach ($pivotRecords as $pivot) {
            $localKey = $pivot[$config['foreign_pivot_key']];
            $relatedKey = $pivot[$config['related_pivot_key']];
            
            if (isset($indexedRelated[$relatedKey])) {
                $grouped[$localKey][] = $indexedRelated[$relatedKey];
            }
        }
        
        // Attach to parent records
        foreach ($records as &$record) {
            $localKeyValue = $record[$this->primaryKey];
            $record[$relationshipName] = $grouped[$localKeyValue] ?? [];
        }
        
        return $records;
    }
    
    /**
     * Where in query
     */
    public function whereIn(string $column, array $values): array
    {
        if (empty($values)) {
            return [];
        }
        
        $placeholders = str_repeat('?,', count($values) - 1) . '?';
        $sql = "SELECT * FROM {$this->table} WHERE {$column} IN ({$placeholders})";
        
        if ($this->softDeletes) {
            $sql .= " AND ({$this->deletedAtColumn} IS NULL)";
        }
        
        $results = Database::fetchAll($sql, $values);
        return array_map([$this, 'castAttributes'], $results);
    }
    
    // =================== HELPER METHODS ===================
    
    /**
     * Get foreign key name for this model
     */
    protected function getForeignKey(): string
    {
        $className = $this->getClassName();
        return strtolower($className) . '_id';
    }
    
    /**
     * Get class name without namespace
     */
    private function getClassName(): string
    {
        $className = static::class;
        return substr($className, strrpos($className, '\\') + 1);
    }
    
    /**
     * Get pivot table name for many-to-many relationship
     */
    protected function getPivotTableName(string $relatedModel): string
    {
        $relatedClassName = substr($relatedModel, strrpos($relatedModel, '\\') + 1);
        $thisClassName = $this->getClassName();
        
        $tables = [strtolower($thisClassName), strtolower($relatedClassName)];
        sort($tables);
        
        return implode('_', $tables);
    }
    
    /**
     * Count records
     */
    public function count(string $where = '1=1', array $params = []): int
    {
        return Database::count($this->table, $where, $params);
    }
    
    /**
     * Get paginated results
     */
    public function paginate(int $page = 1, int $perPage = 20, string $orderBy = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $results = Database::fetchAll($sql);
        $total = $this->count();
        
        return [
            'data' => array_map([$this, 'castAttributes'], $results),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'has_previous' => $page > 1,
                'has_next' => $page < ceil($total / $perPage)
            ]
        ];
    }
    
    /**
     * Filter only fillable fields
     */
    private function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        
        return array_intersect_key($data, array_flip($this->fillable));
    }
    
    /**
     * Add timestamps to data
     */
    private function addTimestamps(array &$data, string $operation): void
    {
        $now = date('Y-m-d H:i:s');
        
        if ($operation === 'create' && $this->hasColumn('created_at')) {
            $data['created_at'] = $now;
        }
        
        if ($this->hasColumn('updated_at')) {
            $data['updated_at'] = $now;
        }
    }
    
    /**
     * Check if table has column (simplified check)
     */
    private function hasColumn(string $column): bool
    {
        // In a real application, you might want to cache this or use DESCRIBE table
        return true; // Assuming timestamp columns exist
    }
    
    /**
     * Cast attributes according to casts array
     */
    private function castAttributes(array $attributes): array
    {
        foreach ($this->casts as $key => $cast) {
            if (isset($attributes[$key])) {
                $attributes[$key] = $this->castAttribute($attributes[$key], $cast);
            }
        }
        
        // Remove hidden attributes
        return array_diff_key($attributes, array_flip($this->hidden));
    }
    
    /**
     * Cast single attribute
     */
    private function castAttribute(mixed $value, string $cast): mixed
    {
        return match($cast) {
            'int', 'integer' => (int) $value,
            'float', 'double' => (float) $value,
            'bool', 'boolean' => (bool) $value,
            'array', 'json' => json_decode($value, true),
            'date' => new \DateTime($value),
            'timestamp' => new \DateTime($value),
            default => $value
        };
    }
}
