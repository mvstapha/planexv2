<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = strtolower((string) $request->user()?->typeUser?->nom);
        $allowedRoles = array_map(static fn (string $value): string => strtolower(trim($value)), $roles);

        if (! $role || ! in_array($role, $allowedRoles, true)) {
            abort(403, 'You are not allowed to access this area.');
        }

        return $next($request);
    }
}
