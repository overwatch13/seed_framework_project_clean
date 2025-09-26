# Quick Setup Guide

This is a quick reference for setting up your PHP MVC project from this scaffold.

## 1. Initial Setup

```bash
# 1. Copy scaffold to your project directory
cp -r php-mvc-scaffold your-project-name
cd your-project-name

# 2. Create environment file
cp .env.example .env
```

## 2. Update Project Configuration

**Edit .env file:**
- Set your database credentials
- Update APP_NAME and APP_URL
- Generate secure keys for ENCRYPTION_KEY and JWT_SECRET

**Update namespaces (find and replace):**
- Replace `App\` with `YourProject\` in all PHP files
- Update namespace in these directories:
  - `core/*.php`
  - `app/**/*.php`
  - `config/*.php`
  - `public/index.php`

## 3. Database Setup

```sql
-- Create your database
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 4. File Permissions

```bash
# Set proper permissions
chmod 755 public/uploads logs
chmod 644 .env
```

## 5. Test Installation

Navigate to your project URL in a browser. You should see the welcome page.

## Next Steps

- Create your controllers in `app/Controllers/`
- Create your models in `app/Models/`
- Create your views in `app/Views/`
- Add routes in `public/index.php`
- Start building your application!

## Need Help?

- Check the full README.md for detailed documentation
- Review the example HomeController and User model
- Look at the existing view templates for guidance
