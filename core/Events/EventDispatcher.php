<?php
declare(strict_types=1);

namespace App\Core\Events;

/**
 * Event Dispatcher
 * 
 * Simple event system for decoupled communication.
 */
class EventDispatcher
{
    private static array $listeners = [];
    private static ?EventDispatcher $instance = null;

    /**
     * Register an event listener
     */
    public static function listen(string $event, callable $listener, int $priority = 0): void
    {
        if (!isset(self::$listeners[$event])) {
            self::$listeners[$event] = [];
        }
        
        self::$listeners[$event][] = [
            'callback' => $listener,
            'priority' => $priority
        ];
        
        // Sort by priority (higher priority first)
        usort(self::$listeners[$event], fn($a, $b) => $b['priority'] <=> $a['priority']);
    }

    /**
     * Dispatch an event
     */
    public static function dispatch(string $event, array $payload = []): array
    {
        if (!isset(self::$listeners[$event])) {
            return [];
        }
        
        $results = [];
        
        foreach (self::$listeners[$event] as $listener) {
            try {
                $result = call_user_func($listener['callback'], $payload);
                if ($result !== null) {
                    $results[] = $result;
                }
            } catch (\Throwable $e) {
                error_log("Event listener error for '{$event}': " . $e->getMessage());
            }
        }
        
        return $results;
    }

    /**
     * Check if an event has listeners
     */
    public static function hasListeners(string $event): bool
    {
        return isset(self::$listeners[$event]) && !empty(self::$listeners[$event]);
    }

    /**
     * Remove all listeners for an event
     */
    public static function forget(string $event): void
    {
        unset(self::$listeners[$event]);
    }

    /**
     * Remove all listeners
     */
    public static function flush(): void
    {
        self::$listeners = [];
    }

    /**
     * Get all registered events
     */
    public static function getEvents(): array
    {
        return array_keys(self::$listeners);
    }

    /**
     * Get listener count for an event
     */
    public static function getListenerCount(string $event): int
    {
        return count(self::$listeners[$event] ?? []);
    }

    /**
     * Singleton instance
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }
}
