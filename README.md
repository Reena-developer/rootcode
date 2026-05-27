<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Todo CRUD with Laravel 13, DataTables & Javascript Validation

This project is a small Todo application built on Laravel 13. It uses:

- **Yajra DataTables** for the interactive todos table.
- **Repository + Service** pattern to keep business logic clean.
- **Laravel FormRequest** for server-side validation.
- **[proengsoft/laravel-jsvalidation](https://github.com/proengsoft/laravel-jsvalidation)** for client-side Javascript validation that mirrors Laravel rules.

### Requirements

- PHP 8.3+
- Node.js 18+ and npm
- A database supported by Laravel (e.g. SQLite/MySQL)

### Installation & Setup

```bash
composer install
cp .env.example .env   # or create your own
php artisan key:generate

# Configure DB in .env, then:
php artisan migrate

npm install
npm run build          # or: npm run dev
```

### Laravel Javascript Validation integration

This project already requires `proengsoft/laravel-jsvalidation` in `composer.json`  
([project page](https://github.com/proengsoft/laravel-jsvalidation)).

1. **Publish the package assets** (needed for the browser JS file):

```bash
php artisan vendor:publish --provider="Proengsoft\JsValidation\JsValidationServiceProvider" --tag=public
```

2. **FormRequest used for both server & client validation**

- `App\Http\Requests\TodoRequest` contains the validation rules for creating/updating todos.
- It is type-hinted in `App\Http\Controllers\TodoController` for **server-side** validation.
- The same rules are reused on the **client side** via `laravel-jsvalidation`.

3. **View wiring**

- Layout: `resources/views/layouts/todo.blade.php`
  - Includes Bootstrap 5, jQuery, DataTables, Buttons, and `vendor/jsvalidation/js/jsvalidation.js`.
- Todos page: `resources/views/todos/index.blade.php`
  - Extends `layouts.todo`.
  - The create/edit modal contains a real `<form id="todo-form">`.
  - At the bottom of the view:

    ```php
    {!! JsValidator::formRequest('App\Http\Requests\TodoRequest', '#todo-form') !!}
    ```

  - This generates the Javascript rules so the browser validates the todo form before it is submitted via fetch.

### Running the app locally

```bash
php artisan serve
```

Then open `http://127.0.0.1:8000` in your browser, log in/register via the default Laravel auth scaffolding, and navigate to `Todos` from the navbar.

You should see:

- A DataTable listing your todos.
- A **New Todo** button opening a modal.
- Client-side validation errors rendered immediately in the modal (title required, etc.).
- Server-side validation enforced again in `TodoRequest` for all create/update requests.

### Notes for committing to Git

- Ensure you do **not** commit `vendor/`, `node_modules/`, or environment files like `.env`.
- Typical initial commit commands:

```bash
git init
git add .
git commit -m "Add todo CRUD with JS validation"
```

You can now push this repository to your preferred Git hosting provider.
