<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use LvlupDev\UserIsAdmin\Http\Middleware\EnsureUserIsAdmin;
use LvlupDev\UserIsAdmin\Tests\Fixtures\Models\User;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('laisse passer un utilisateur administrateur', function () {
    $user = User::factory()->admin()->create();

    $middleware = new EnsureUserIsAdmin;
    $request = Request::create('/admin', 'GET');
    $request->setUserResolver(fn () => $user);

    $response = $middleware->handle($request, fn () => response('ok', 200));

    expect($response->getContent())->toBe('ok');
});

it('refuse un utilisateur non administrateur', function () {
    $user = User::factory()->create();

    $middleware = new EnsureUserIsAdmin;
    $request = Request::create('/admin', 'GET');
    $request->setUserResolver(fn () => $user->fresh());

    $middleware->handle($request, fn () => response('ok', 200));
})->throws(AccessDeniedHttpException::class);

it('refuse un invité', function () {
    $middleware = new EnsureUserIsAdmin;
    $request = Request::create('/admin', 'GET');

    $middleware->handle($request, fn () => response('ok', 200));
})->throws(AuthenticationException::class);
