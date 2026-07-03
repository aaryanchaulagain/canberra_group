<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true)) {
            abort(403, 'Unauthorized access to admin area.');
        }

        return $next($request);
    }
}
