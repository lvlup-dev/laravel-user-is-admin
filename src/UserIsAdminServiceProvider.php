<?php

namespace LvlupDev\UserIsAdmin;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use LvlupDev\UserIsAdmin\Http\Middleware\EnsureUserIsAdmin;

class UserIsAdminServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        $router = $this->app->make(Router::class);
        $router->aliasMiddleware('admin', EnsureUserIsAdmin::class);
    }

    public function register(): void
    {
        //
    }
}
