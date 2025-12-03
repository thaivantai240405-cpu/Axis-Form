# Copilot Instructions for AI Coding Agents

## Project Overview
This is a Laravel-based e-commerce application. The codebase includes custom PHP scripts, Blade templates, and Laravel's standard MVC structure. The workspace contains many utility scripts for admin, user, cart, and role management, as well as documentation files for workflows and features.

## Architecture & Key Components
- **Laravel MVC**: Core logic is organized into Models, Views (`resources/views`), and Controllers (`app/Http/Controllers`).
- **Custom Scripts**: Standalone PHP files in the root directory (e.g., `check-admin-login.php`, `create-admin.php`) provide CLI/admin utilities outside the main Laravel flow.
- **Blade Templates**: UI is built with Blade templates in `resources/views`.
- **Database**: Managed via Laravel migrations and custom scripts like `create-database.php`.
- **Documentation**: Markdown files (e.g., `ADMIN_DASHBOARD_LAYOUT.md`, `CART_FUNCTIONALITY_COMPLETE.md`) describe features, workflows, and fixes.

## Developer Workflows
- **Build & Serve**: Use `php artisan serve` to run the development server.
- **Database Setup**: Use Laravel migrations (`php artisan migrate`) or custom scripts for initial setup.
- **Testing**: Run tests with `php artisan test` or `vendor/bin/phpunit`. Test guides are in files like `CART_TEST_GUIDE.md`.
- **Debugging**: Custom debug scripts (e.g., `debug-login.php`) and Markdown guides (e.g., `DEBUG_FORM_RELOAD.md`) are provided for troubleshooting.
- **Role & User Management**: Scripts like `create-admin.php`, `create-manager.php`, and `list-all-roles.php` automate user/role setup.

## Project-Specific Conventions
- **Scripts in Root**: Many admin/user/cart operations are handled by root-level PHP scripts, not just via Laravel controllers.
- **Documentation-Driven**: Key workflows and fixes are documented in Markdown files. Always check for a relevant guide before making changes.
- **Batch Files**: Windows `.bat` scripts (e.g., `fix-mysql-ampps.bat`) are used for environment setup and troubleshooting.
- **Naming**: Scripts and docs use descriptive, action-oriented names (e.g., `fix-current-user.php`, `PERFORMANCE_OPTIMIZATION.md`).

## Integration Points & Dependencies
- **Cloudinary**: Integration guides and fixes are in `CLOUDINARY_SETUP.md` and related files.
- **Email**: Setup guides for Gmail/Mailtrap are in `SETUP_EMAIL_GMAIL.md` and `SETUP_EMAIL_MAILTRAP.md`.
- **External Services**: Check for Markdown guides before integrating or troubleshooting third-party services.

## Examples & Patterns
- To add a new admin, use `create-admin.php` or follow steps in `ADMIN_MANAGEMENT_GUIDE.md`.
- For cart features, see `CART_FUNCTIONALITY_COMPLETE.md` and related scripts.
- For role management, use scripts like `setup-roles.bat` and refer to `ROLE_SYSTEM_SUMMARY.md`.

## Key Files & Directories
- `resources/views/` — Blade templates
- `app/Http/Controllers/` — Laravel controllers
- Root directory — Custom PHP scripts
- Markdown docs — Feature guides, workflow instructions
- `.bat` files — Windows environment setup

## How to Be Productive Quickly
- Review relevant Markdown guides before making changes.
- Use provided scripts for admin/user/cart/role operations.
- Follow Laravel conventions for MVC, but expect custom scripts for many admin tasks.
- Use batch files for environment fixes on Windows.
- Reference documentation for integration and troubleshooting.

---
_Last updated: November 17, 2025_
