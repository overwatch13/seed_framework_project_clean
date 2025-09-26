<?php
declare(strict_types=1);

namespace App\Commands;

/**
 * Base Command Class
 * 
 * All CLI commands should extend this class.
 */
abstract class Command
{
    protected string $name = '';
    protected string $description = '';
    protected array $arguments = [];
    protected array $options = [];

    /**
     * Execute the command
     */
    abstract public function handle(array $args = []): int;

    /**
     * Get command name
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Get command description
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Output to console
     */
    protected function output(string $message, string $color = null): void
    {
        $colors = [
            'red' => "\033[31m",
            'green' => "\033[32m",
            'yellow' => "\033[33m",
            'blue' => "\033[34m",
            'magenta' => "\033[35m",
            'cyan' => "\033[36m",
            'white' => "\033[37m",
        ];

        $reset = "\033[0m";

        if ($color && isset($colors[$color])) {
            echo $colors[$color] . $message . $reset . PHP_EOL;
        } else {
            echo $message . PHP_EOL;
        }
    }

    /**
     * Output success message
     */
    protected function success(string $message): void
    {
        $this->output("✓ $message", 'green');
    }

    /**
     * Output error message
     */
    protected function error(string $message): void
    {
        $this->output("✗ $message", 'red');
    }

    /**
     * Output warning message
     */
    protected function warning(string $message): void
    {
        $this->output("⚠ $message", 'yellow');
    }

    /**
     * Output info message
     */
    protected function info(string $message): void
    {
        $this->output("ℹ $message", 'blue');
    }

    /**
     * Ask for user input
     */
    protected function ask(string $question, string $default = null): string
    {
        $prompt = $default ? "$question [$default]: " : "$question: ";
        echo $prompt;
        
        $input = trim(fgets(STDIN));
        return $input ?: ($default ?? '');
    }

    /**
     * Ask for confirmation
     */
    protected function confirm(string $question, bool $default = false): bool
    {
        $defaultText = $default ? 'Y/n' : 'y/N';
        $response = strtolower($this->ask("$question ($defaultText)"));
        
        if (empty($response)) {
            return $default;
        }
        
        return in_array($response, ['y', 'yes', '1', 'true']);
    }
}
