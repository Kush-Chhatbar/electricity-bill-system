# Copilot Instructions for AI Coding Agents

## Project Overview
This is a Laravel-based Electricity Bill System. The codebase follows standard Laravel conventions but includes some project-specific patterns and workflows. The main components are:
- **app/Models/**: Eloquent models for `User` and `Admin`.
- **app/Http/Controllers/**: Handles HTTP requests and business logic.
- **database/migrations/**: Schema definitions for users, admins, jobs, cache, and tokens.
- **resources/views/**: Blade templates for frontend rendering.
- **routes/**: Defines API, web, and console routes.

## Architecture & Data Flow
- Follows MVC (Model-View-Controller) pattern.
- Data flows from HTTP requests (controllers) to models, then to views.
- Uses Laravel's built-in authentication and session management.
- Database migrations and seeders are used for schema and initial data setup.

## Developer Workflows
- **Build/Serve**: Use `php artisan serve` to run the development server.
- **Database Migrations**: Run `php artisan migrate` to apply migrations.
- **Seeding**: Use `php artisan db:seed` for initial data.
- **Testing**: Run `vendor/bin/phpunit` for tests in `tests/`.
- **Assets**: Use `npm run dev` for frontend asset compilation (see `vite.config.js`).

## Project-Specific Patterns
- Admin and User models are separated in `app/Models/` and have dedicated migrations.
- Personal access tokens are managed via Laravel Sanctum (see `config/sanctum.php`).
- All controllers are in `app/Http/Controllers/` and should follow RESTful conventions.
- Blade templates are stored in `resources/views/`.

## Integration Points
- Uses Laravel Sanctum for API authentication.
- Frontend assets are managed with Vite (`vite.config.js`).
- External packages are managed via Composer (`composer.json`).

## Key Files & Directories
- `app/Models/Admin.php`, `app/Models/User.php`: Core data models.
- `database/migrations/`: All schema changes.
- `routes/web.php`, `routes/api.php`: Main route definitions.
- `resources/views/welcome.blade.php`: Example Blade template.
- `config/`: All configuration files.

## Example Commands
- Start server: `php artisan serve`
- Run migrations: `php artisan migrate`
- Run tests: `vendor/bin/phpunit`
- Compile assets: `npm run dev`

---
For any unclear or incomplete sections, please provide feedback to improve these instructions.