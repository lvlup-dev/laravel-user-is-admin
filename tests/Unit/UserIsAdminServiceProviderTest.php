<?php

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use LvlupDev\UserIsAdmin\Http\Middleware\EnsureUserIsAdmin;
use LvlupDev\UserIsAdmin\UserIsAdminServiceProvider;

it('enregistre le service provider', function () {
    $serviceProvider = new UserIsAdminServiceProvider(app());

    expect($serviceProvider)->toBeInstanceOf(ServiceProvider::class);
});

it('enregistre l’alias de middleware admin', function () {
    $this->app->register(UserIsAdminServiceProvider::class);

    /** @var Router $router */
    $router = $this->app->make(Router::class);

    $middleware = $router->getMiddleware()['admin'] ?? null;

    expect($middleware)->toBe(EnsureUserIsAdmin::class);
});
