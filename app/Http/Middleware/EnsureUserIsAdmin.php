<?php

namespace App\Http\Middleware;

use App\Enums\RoleAllow;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->roleAllow() === RoleAllow::Admin, 403);

        return $next($request);
    }
}
