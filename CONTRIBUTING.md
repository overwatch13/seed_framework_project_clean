# Contributing to PHP MVC Framework

Thank you for considering contributing to this project! Here are some guidelines to help you get started.

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone https://github.com/your-username/php-mvc-framework.git`
3. Create a feature branch: `git checkout -b feature-name`
4. Make your changes
5. Test your changes
6. Commit your changes: `git commit -m "Add feature"`
7. Push to your fork: `git push origin feature-name`
8. Create a Pull Request

## Development Setup

1. Copy `.env.example` to `.env` and configure your database
2. Run database setup:
   ```bash
   # Using setup script
   ./install.sh  # Linux/Mac
   install.bat   # Windows
   
   # Or manually
   php migrate.php run
   php migrate.php seed
   ```

3. Install dependencies (optional):
   ```bash
   composer install
   ```

## Code Style

- Follow PSR-12 coding standards
- Use strict typing: `declare(strict_types=1);`
- Add proper PHPDoc comments
- Use meaningful variable and method names
- Keep methods focused and small

## Testing

- Add tests for new features
- Run tests before submitting: `composer test` or `phpunit`
- Ensure all tests pass

## Database Changes

- Create migrations for database changes
- Include rollback logic in down() methods
- Update seeders if needed
- Test migrations both up and down

## Pull Request Guidelines

1. **Clear Description**: Explain what changes you made and why
2. **Small Focused Changes**: Keep PRs focused on a single feature/fix
3. **Update Documentation**: Update README.md or other docs if needed
4. **Add Tests**: Include tests for new functionality
5. **Check CI**: Ensure all automated checks pass

## Reporting Issues

When reporting bugs or requesting features:

1. Check if the issue already exists
2. Provide clear reproduction steps
3. Include environment details (PHP version, OS, etc.)
4. Add relevant error messages or screenshots

## Code of Conduct

- Be respectful and constructive
- Help others learn and grow
- Focus on the code, not the person
- Welcome newcomers and different perspectives

## Questions?

If you have questions about contributing, feel free to open an issue for discussion.

Thank you for your contributions! 🚀
