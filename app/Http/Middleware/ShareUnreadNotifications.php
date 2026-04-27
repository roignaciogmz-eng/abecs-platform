<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShareUnreadNotifications
{
    public function handle(Request $request, Closure $next)
    {
        $unreadCount = 0;
        $notifications = collect();

        if (Auth::check()) {

            $user = Auth::user();

            // ⚡ notifications réelles
            $notifications = $user->notifications()
                ->latest()
                ->take(10)
                ->get();

            $unreadCount = $notifications
                ->whereNull('read_at')
                ->count();
        }

        // 🌍 GLOBAL VIEW SHARING
        view()->share([
            'unreadCount' => $unreadCount,
            'notifications' => $notifications,
        ]);

        return $next($request);
    }
}