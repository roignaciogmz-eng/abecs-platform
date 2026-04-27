<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     // Autoriser login/register
    if ($request->is('admin/login') || $request->is('admin/register')) {
        return $next($request);
    }

    // Pas connecté
    if (!Auth::check()) {
        return redirect('/admin/login');
    }

    // Si user normal → frontend
    if (Auth::user()->role !== 'admin') {
        return redirect('/');
    }
        return $next($request);
    }
}
