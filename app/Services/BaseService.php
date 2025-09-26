<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Events\EventDispatcher;

/**
 * Base Service Class
 * 
 * Provides common functionality for all service classes.
 * Services handle business logic and coordinate between controllers and models.
 */
abstract class BaseService
{
    protected Database $db;
    protected EventDispatcher $events;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->events = new EventDispatcher();
    }
    
    /**
     * Begin database transaction
     */
    protected function beginTransaction(): void
    {
        Database::getConnection()->beginTransaction();
    }
    
    /**
     * Commit database transaction
     */
    protected function commit(): void
    {
        Database::getConnection()->commit();
    }
    
    /**
     * Rollback database transaction
     */
    protected function rollback(): void
    {
        Database::getConnection()->rollBack();
    }
    
    /**
     * Execute code within a database transaction
     */
    protected function transaction(callable $callback): mixed
    {
        $this->beginTransaction();
        
        try {
            $result = $callback();
            $this->commit();
            return $result;
        } catch (\Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
    
    /**
     * Dispatch an event
     */
    protected function dispatch(string $eventName, array $data = []): void
    {
        EventDispatcher::dispatch($eventName, $data);
    }
}
