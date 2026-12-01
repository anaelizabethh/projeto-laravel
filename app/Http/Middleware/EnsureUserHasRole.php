<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User
                && $user->role instanceof UserRole
                && in_array($user->role->value, $roles, true),
            Response::HTTP_FORBIDDEN,
            'Você não tem permissão para acessar esta página.'
        );

        return $next($request);
    }
}
