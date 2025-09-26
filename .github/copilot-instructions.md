# GitHub Copilot Instructions

This repository contains a custom PHP MVC framework. When working with this codebase:

## Core Principles
- Always use strict typing: `declare(strict_types=1);`
- Follow PSR-4 autoloading standards
- Use modern PHP 8.1+ features (typed properties, constructor promotion, match expressions)
- Implement security-first practices (CSRF, XSS prevention, prepared statements)

## Framework Structure
- **Controllers**: Extend `App\Core\BaseController`, use `render()` and `json()` methods
- **Models**: Extend `App\Models\BaseModel`, define `$table`, `$fillable`, `$hidden` properties
- **Database**: Use `Database::fetchOne()`, `Database::execute()` with prepared statements
- **Validation**: Use `App\Core\Validation\Validator` for form validation
- **Caching**: Use `App\Core\Cache\FileCache` for performance optimization
- **Events**: Use `App\Core\Events\EventDispatcher` for decoupled communication

## Security Requirements
- CSRF protection: `$this->validateCsrf()` in controllers
- XSS prevention: `htmlspecialchars()` for all output
- SQL injection prevention: Always use prepared statements
- Input validation: Validate all user input with Validator class

## Code Patterns
- RESTful controllers: index, create, store, show, edit, update, destroy
- Database transactions for multi-table operations
- Error handling with try-catch blocks
- Console commands extending `Command` class

## File Organization
- Controllers: `app/Controllers/`
- Models: `app/Models/`
- Views: `app/Views/`
- Middleware: `app/Middleware/`
- Commands: `app/Commands/`
- Core: `core/`
- Config: `config/`
- Migrations: `database/migrations/`

Please suggest code that follows these conventions and uses the existing framework components.
