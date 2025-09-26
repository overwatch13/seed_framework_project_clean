<?php
declare(strict_types=1);

namespace App\Core\Logging;

use App\Core\Config;

/**
 * Logger Class
 * 
 * Handles application logging with different levels.
 */
class Logger
{
    private const LEVELS = [
        'emergency' => 0,
        'alert'     => 1,
        'critical'  => 2,
        'error'     => 3,
        'warning'   => 4,
        'notice'    => 5,
        'info'      => 6,
        'debug'     => 7
    ];
    
    private static ?Logger $instance = null;
    private string $logPath;
    private int $maxLevel;
    
    private function __construct()
    {
        $config = Config::get('logging');
        $this->logPath = APP_ROOT . '/' . $config['file'];
        $this->maxLevel = self::LEVELS[$config['level']] ?? 7;
        
        // Ensure log directory exists
        $logDir = dirname($this->logPath);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
    }
    
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }
    
    public function log(string $level, string $message, array $context = []): void
    {
        if (!isset(self::LEVELS[$level])) {
            throw new \InvalidArgumentException("Invalid log level: {$level}");
        }
        
        if (self::LEVELS[$level] > $this->maxLevel) {
            return; // Don't log if level is higher than configured max
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $contextString = !empty($context) ? ' ' . json_encode($context) : '';
        $logLine = "[{$timestamp}] {$level}: {$message}{$contextString}" . PHP_EOL;
        
        file_put_contents($this->logPath, $logLine, FILE_APPEND | LOCK_EX);
    }
    
    public function emergency(string $message, array $context = []): void
    {
        $this->log('emergency', $message, $context);
    }
    
    public function alert(string $message, array $context = []): void
    {
        $this->log('alert', $message, $context);
    }
    
    public function critical(string $message, array $context = []): void
    {
        $this->log('critical', $message, $context);
    }
    
    public function error(string $message, array $context = []): void
    {
        $this->log('error', $message, $context);
    }
    
    public function warning(string $message, array $context = []): void
    {
        $this->log('warning', $message, $context);
    }
    
    public function notice(string $message, array $context = []): void
    {
        $this->log('notice', $message, $context);
    }
    
    public function info(string $message, array $context = []): void
    {
        $this->log('info', $message, $context);
    }
    
    public function debug(string $message, array $context = []): void
    {
        $this->log('debug', $message, $context);
    }
}
