# Indian Utility Tools

Laravel project for Indian Utility Tools.

## Requirements
- PHP version required by `composer.json` (PHP 8.3 or newer)
- Composer
- A database supported by Laravel (SQLite is configured in `.env.example`)

## Setup
1. Extract this ZIP.
2. Open a terminal in the `indian-utility-tools` directory.
3. Install PHP dependencies:
   ```bash
   composer install
   ```
4. Create your local environment file:
   ```bash
   cp .env.example .env
   ```
   On Windows CMD use:
   ```bat
   copy .env.example .env
   ```
5. Generate the application key:
   ```bash
   php artisan key:generate
   ```
6. Create the SQLite database file if it does not exist:
   - Windows: create an empty `database/database.sqlite` file.
   - macOS/Linux: `touch database/database.sqlite`
7. Run migrations:
   ```bash
   php artisan migrate
   ```
8. Start the development server:
   ```bash
   php artisan serve
   ```
9. Visit `http://127.0.0.1:8000`.

## Included working pages
- Homepage and All Tools directory
- Calculator category
- Age Calculator
- EMI Calculator
- GST Calculator
- Percentage Calculator
- Salary Calculator
- Discount Calculator

## Reusable Blade components
- `<x-breadcrumb :items="[...]"/>`
- `<x-page-heading category="..." title="..." description="..."/>`

## Notes
- The ZIP intentionally excludes `.env`, `.git`, `vendor`, `node_modules`, generated caches and logs.
- Run `composer install` after extraction to install dependencies.
- Existing project assets and source files are retained.
- Some homepage/category links describe planned tools and pages that are not yet implemented; they are not represented as completed tools.
