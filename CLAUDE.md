# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Pharmist** - A Pharmaceutical Management Information System built with CodeIgniter 4. This application manages pharmacy operations including inventory management, prescription processing, patient records, sales tracking, and compliance monitoring.

**Developed by:** Dakoii Systems
**Website:** www.dakoiims.com
**Email:** info@dakoiims.com

**Framework Version**: CodeIgniter 4.x
**PHP Version**: 8.1 or higher required
**Database**: pharmist_db (MySQLi)
**Database Credentials**:
- Host: localhost
- Database: pharmist_db
- Username: root
- Password: (empty)

**Frontend Stack**:
- Bootstrap 5.3.2
- DataTables.js with Bootstrap 5 theme
- Select2.js with Bootstrap 5 theme
- SweetAlert2
- Bootstrap Icons
- jQuery 3.7.1

**Important**: The front controller (index.php) has been moved from `public/` to the root directory for clean URLs without `/public/` segment.

## Essential Commands

### Development Server
```bash
php spark serve
```
Starts the built-in development server (typically on http://localhost:8080)

### Database Operations
```bash
php spark migrate                    # Run all migrations
php spark migrate:rollback           # Rollback the last migration batch
php spark migrate:refresh            # Rollback all migrations and re-run them
php spark db:seed SeederName         # Run a specific seeder
```

### Code Generation
```bash
php spark make:controller ControllerName
php spark make:model ModelName
php spark make:migration MigrationName
php spark make:seeder SeederName
php spark make:filter FilterName
```

### Testing
```bash
composer test                        # Run all tests (alias for phpunit)
vendor/bin/phpunit                   # Run all tests (Windows)
./phpunit                            # Run all tests (macOS/Linux - requires symlink)
vendor/bin/phpunit tests/unit        # Run specific test directory
vendor/bin/phpunit --filter testMethodName  # Run specific test
```

### Dependency Management
```bash
composer install                     # Install dependencies
composer update                      # Update dependencies
php builds release                   # Switch to stable release version
php builds development               # Switch to development version
```

## Architecture

### Directory Structure

```
index.php            # Front controller (moved from public/ for clean URLs)
.htaccess            # URL rewriting rules
app/
├── Config/          # Configuration files (Database, App, Routes, etc.)
├── Controllers/     # HTTP request handlers (BaseController, Home)
├── Models/          # Data models and database interaction
├── Views/
│   ├── templates/   # Reusable templates (public_template.php)
│   ├── landing.php  # Landing page
│   └── errors/      # Error pages
├── Database/
│   ├── Migrations/  # Database schema migrations
│   └── Seeds/       # Database seeders
├── Filters/         # Request/response filters (middleware)
├── Helpers/         # Custom helper functions
├── Libraries/       # Custom libraries
└── Language/        # Language files for internationalization

public/
├── uploads/
│   └── assets/
│       └── images/  # Logo and favicon location
└── (old index.php)  # Original entry point (no longer used)

tests/               # PHPUnit tests
vendor/              # Composer dependencies (CodeIgniter framework)
writable/            # Writable directories (cache, logs, sessions, uploads)
```

### Request Flow

1. **Entry Point**: All requests go through `index.php` (root directory)
2. **.htaccess**: Rewrites URLs to remove `index.php` from visible URLs
3. **Routing**: Defined in `app/Config/Routes.php`
4. **Controller**: Routes map to controller methods
5. **Model**: Controllers interact with models for data
6. **View**: Controllers load views to render responses
7. **Filters**: Can intercept requests/responses (defined in `app/Config/Filters.php`)

### Template System

**Public Template** (`app/Views/templates/public_template.php`):
- Bootstrap 5 responsive layout
- Includes all frontend libraries (DataTables, Select2, SweetAlert2)
- Pre-configured navigation and footer
- Built-in spinner overlay for loading states
- Helper JavaScript functions for common operations

**Using the Template**:
```php
// In your view file
<?= $this->extend('templates/public_template') ?>
<?= $this->section('content') ?>
    <!-- Your content here -->
<?= $this->endSection() ?>
```

**Available JavaScript Helpers**:
- `showSpinner()` / `hideSpinner()` - Loading indicator
- `showSuccess(message, title)` - Success alert
- `showError(message, title)` - Error alert
- `showWarning(message, title)` - Warning alert
- `showInfo(message, title)` - Info alert
- `confirmAction(message, callback, title)` - Confirmation dialog

### Configuration

- **Environment**: Copy `env` to `.env` and configure for your environment
- **Database**: Configure in `.env` or `app/Config/Database.php`
  - Default group uses MySQLi (configured via .env)
  - Test group uses SQLite3 in-memory database
  - When ENVIRONMENT === 'testing', automatically switches to test database
- **Base URL**: Set in `.env` as `app.baseURL` or in `app/Config/App.php`
- **Autoloading**: PSR-4 autoloading configured in `composer.json`
  - `App\` → `app/`
  - `Config\` → `app/Config/`

### Base Controller

All controllers should extend `App\Controllers\BaseController` which provides:
- Common properties and methods shared across controllers
- Helper loading
- Request/response access
- Security features

### Database

- **Connection**: Configured in `app/Config/Database.php`
- **Migrations**: Located in `app/Database/Migrations/`
- **Seeds**: Located in `app/Database/Seeds/`
- **Models**: Should extend `CodeIgniter\Model` for built-in features
- **Query Builder**: Available through `$this->db` in models

### Testing

- **Framework**: PHPUnit 10.5.16+
- **Configuration**: `phpunit.xml.dist` (copy to `phpunit.xml` for customization)
- **Test Database**: Automatically uses SQLite3 in-memory database
- **Base Classes**: Extend `CodeIgniter\Test\CIUnitTestCase`
- **Coverage**: Reports generated in `build/logs/`
- **Database Tests**: Use migrations and seeders from test setUp() methods

### Spark CLI

The `spark` file is CodeIgniter's command-line tool. It provides:
- Database management (migrate, seed)
- Code generation (make:*)
- Cache management
- Route listing
- Custom command creation

### Pharmist-Specific Architecture

**Current Implementation**:
- Landing page with pharmaceutical theme
- Public template with all required frontend libraries
- Clean URL structure (no `/public/` or `index.php` in URLs)
- Logo/favicon support at `public/uploads/assets/images/`

**Planned Modules** (to be implemented):
1. Authentication & Authorization
2. Inventory Management (medicines, stock levels, expiry tracking)
3. Prescription Management
4. Patient Records
5. Sales & Point of Sale
6. Supplier Management
7. Reports & Analytics
8. User Management
9. Compliance & Audit Logs

### Deployment Considerations

- **Modified Setup**: Front controller is in root, not `public/` directory
- Web server document root should point to project root (not `public/`)
- Never expose sensitive config files (`.env`, `app/Config/Database.php`)
- Set CI_ENVIRONMENT in `.env` (development, testing, production)
- Configure database credentials in `.env`
- Ensure `writable/` directory has proper permissions
- Upload logo and favicon to `public/uploads/assets/images/`
- Create `pharmist_db` database before first run
