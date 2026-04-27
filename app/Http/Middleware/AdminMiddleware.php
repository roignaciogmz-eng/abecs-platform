<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        dd([
    'role' => $user->role,
    'isAdmin' => $user->isAdmin(),
]);

        return $next($request);
    }
}