<?php

namespace LvlupDev\UserIsAdmin\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class EnsureUserIsAdmin
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            throw new AuthenticationException;
        }

        if (! $this->userIsAdmin($user)) {
            throw new AccessDeniedHttpException;
        }

        return $next($request);
    }

    /**
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     */
    private function userIsAdmin(object $user): bool
    {
        if (! isset($user->is_admin)) {
            return false;
        }

        return (bool) $user->is_admin;
    }
}
