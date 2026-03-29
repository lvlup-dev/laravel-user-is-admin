# Laravel User Is Admin

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lvlup-dev/laravel-user-is-admin.svg?style=flat-square)](https://packagist.org/packages/lvlup-dev/laravel-user-is-admin)
[![MIT Licensed](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

Add a boolean `is_admin` column on your `users` table and protect routes with a single `admin` middleware. No roles, no permissions table—just enough for a simple “is this user an administrator?” check.

## Quick example

```php
// routes/web.php
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboardController::class);
});
```

Unauthenticated users get Laravel’s usual `AuthenticationException`; authenticated non-admins get `403` (`AccessDeniedHttpException`).

## Installation

You can install the package via composer:

```bash
composer require lvlup-dev/laravel-user-is-admin
```

Run migrations (the package registers its migration automatically):

```bash
php artisan migrate
```

Note : The service provider registers the middleware alias `admin` for `LvlupDev\UserIsAdmin\Http\Middleware\EnsureUserIsAdmin`.

## Protecting Routes

You can use the `admin` middleware to protect your routes. Unauthenticated users will trigger Laravel’s usual `AuthenticationException`, while authenticated non-admins will get a 403 (`AccessDeniedHttpException`).

```php
// routes/web.php
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboardController::class);
});
```

## Granting Admin Rights

This package does **not** ship a custom `User` model - you keep yours. To grant admin privileges, simply update the `is_admin` column.

```php
$user->is_admin = true;
$user->save();
```

Or via a mass update:

```php
User::query()->whereKey($id)->update(['is_admin' => true]);
```

## Alternatives

**`laravel-user-is-admin` is intentionally minimal:** one column, one middleware, no UI and no concept of roles or fine-grained permissions.

If you need roles, permissions, teams, Blade directives, Gates, and a full permission layer, use **[Spatie Laravel Permission](https://spatie.be/docs/laravel-permission/v7/introduction)** instead—it is the standard choice for richer authorization in Laravel apps.

Read [this blog post (in French)](https://www.lvlup.fr/blog/package-laravel-user-is-admin) on why we prefer this pragmatic approach for MVPs.


## Credits

**laravel-user-is-admin** is built and maintained by [LVLUP](https://www.lvlup.fr). We help businesses drive operational efficiency through strategic consulting, tailored software development, and advanced AI Agent integrations. Check out our website for more tutorials and resources.

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
