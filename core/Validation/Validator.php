<?php
declare(strict_types=1);

namespace App\Core\Validation;

use App\Core\Database;

/**
 * Validator Class
 * 
 * Provides form validation functionality with database integration.
 */
class Validator
{
    private array $data = [];
    private array $rules = [];
    private array $errors = [];
    private array $customMessages = [];

    public function __construct(array $data, array $rules, array $customMessages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->customMessages = $customMessages;
    }

    /**
     * Validate the data against rules
     */
    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $fieldRules) {
            $value = $this->data[$field] ?? null;
            $rules = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;

            foreach ($rules as $rule) {
                $this->validateRule($field, $value, $rule);
            }
        }

        return empty($this->errors);
    }

    /**
     * Get validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error for a field
     */
    public function getFirstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Validate a single rule
     */
    private function validateRule(string $field, $value, string $rule): void
    {
        $parts = explode(':', $rule, 2);
        $ruleName = $parts[0];
        $parameter = $parts[1] ?? null;

        $method = 'validate' . ucfirst($ruleName);
        if (!method_exists($this, $method)) {
            throw new \InvalidArgumentException("Validation rule '{$ruleName}' does not exist");
        }

        if (!$this->$method($value, $parameter)) {
            $this->addError($field, $ruleName, $parameter);
        }
    }

    /**
     * Add validation error
     */
    private function addError(string $field, string $rule, ?string $parameter = null): void
    {
        $key = "{$field}.{$rule}";
        $message = $this->customMessages[$key] ?? $this->getDefaultMessage($field, $rule, $parameter);
        
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        
        $this->errors[$field][] = $message;
    }

    /**
     * Get default error message
     */
    private function getDefaultMessage(string $field, string $rule, ?string $parameter): string
    {
        $fieldName = ucfirst(str_replace('_', ' ', $field));
        
        return match($rule) {
            'required' => "{$fieldName} is required",
            'email' => "{$fieldName} must be a valid email address",
            'min' => "{$fieldName} must be at least {$parameter} characters",
            'max' => "{$fieldName} must not exceed {$parameter} characters",
            'numeric' => "{$fieldName} must be a number",
            'integer' => "{$fieldName} must be an integer",
            'url' => "{$fieldName} must be a valid URL",
            'confirmed' => "{$fieldName} confirmation does not match",
            'unique' => "{$fieldName} already exists",
            'regex' => "{$fieldName} format is invalid",
            default => "{$fieldName} is invalid"
        };
    }

    // Validation rules

    private function validateRequired($value): bool
    {
        return !empty($value) || $value === '0' || $value === 0;
    }

    private function validateEmail($value): bool
    {
        return empty($value) || filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    private function validateMin($value, string $parameter): bool
    {
        $length = is_string($value) ? strlen($value) : (int)$value;
        return $length >= (int)$parameter;
    }

    private function validateMax($value, string $parameter): bool
    {
        $length = is_string($value) ? strlen($value) : (int)$value;
        return $length <= (int)$parameter;
    }

    private function validateNumeric($value): bool
    {
        return empty($value) || is_numeric($value);
    }

    private function validateInteger($value): bool
    {
        return empty($value) || filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    private function validateUrl($value): bool
    {
        return empty($value) || filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    private function validateConfirmed($value): bool
    {
        if (empty($value)) return true;
        
        $confirmationField = $this->findConfirmationField();
        if (empty($confirmationField)) {
            return false; // No confirmation field found
        }
        
        return $value === ($this->data[$confirmationField] ?? null);
    }

    private function validateUnique($value, string $parameter): bool
    {
        if (empty($value)) return true;
        
        // Format: table or table:column or table:column,except_id
        $parts = explode(',', $parameter);
        $tableColumn = explode(':', $parts[0]);
        $table = $tableColumn[0];
        $column = $tableColumn[1] ?? 'email'; // Default to email column
        $exceptId = isset($parts[1]) ? (int) $parts[1] : null;
        
        try {
            $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = :value";
            $params = ['value' => $value];
            
            if ($exceptId) {
                $sql .= " AND id != :except_id";
                $params['except_id'] = $exceptId;
            }
            
            $result = Database::fetchOne($sql, $params);
            return ($result['count'] ?? 0) === 0;
            
        } catch (\Exception $e) {
            // Log error and fail validation for safety
            error_log("Validation unique check failed: " . $e->getMessage());
            return false;
        }
    }

    private function validateRegex($value, string $pattern): bool
    {
        return empty($value) || preg_match($pattern, $value) === 1;
    }

    private function findConfirmationField(): string
    {
        // Look for a confirmation field (e.g., password_confirmation for password field)
        foreach (array_keys($this->data) as $field) {
            if (str_ends_with($field, '_confirmation')) {
                return $field;
            }
        }
        
        // Alternative: look for common confirmation patterns
        $commonPatterns = [
            'password' => 'password_confirmation',
            'email' => 'email_confirmation'
        ];
        
        foreach ($commonPatterns as $original => $confirmation) {
            if (isset($this->data[$confirmation])) {
                return $confirmation;
            }
        }
        
        return '';
    }

    /**
     * Static factory method
     */
    public static function make(array $data, array $rules, array $messages = []): self
    {
        return new self($data, $rules, $messages);
    }
}
