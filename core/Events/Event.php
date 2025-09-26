<?php
declare(strict_types=1);

namespace App\Core\Events;

/**
 * Base Event Class
 * 
 * Base class for all events in the application.
 */
abstract class Event
{
    public readonly float $timestamp;
    public bool $propagationStopped = false;

    public function __construct()
    {
        $this->timestamp = microtime(true);
    }

    /**
     * Stop event propagation
     */
    public function stopPropagation(): void
    {
        $this->propagationStopped = true;
    }

    /**
     * Check if propagation is stopped
     */
    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    /**
     * Get event name (defaults to class name)
     */
    public function getName(): string
    {
        return static::class;
    }
}
