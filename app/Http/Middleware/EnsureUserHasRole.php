<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    private const ALLOWED_ROLES = [
        'admin',
        'ssg_officer',
        'adviser',
        'student',
    ];

    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            abort(401, 'You must be logged in.');
        }

        if ($user->account_status !== 'active') {
            abort(403, 'Your account is inactive. Please contact the administrator.');
        }

        if (!in_array($user->role, self::ALLOWED_ROLES, true)) {
            abort(403, 'Your account has an invalid role.');
        }

        if (!in_array($user->role, $roles, true)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
