<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Opportunity;
use App\Models\Event;
use App\Models\QuizAttempt;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 🔔 NOTIFICATIONS
        $notifications = $user->notifications()->take(5)->get();
        $unreadCount = $user->unreadNotifications()->count();

        return view('dashboard', [

            // 📊 STATS USER
            'formationsCount' => $user->formations()->count(),
            'quizCount' => QuizAttempt::where('email', $user->email)->count(),
            'eventsCount' => Event::count(),
            'opportunitiesCount' => Opportunity::count(),

            // 🔔 NOTIFICATIONS
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,

            // 🕒 ACTIVITÉ SIMPLE
            'recentActivities' => [
                '✔ Profil mis à jour',
                '✔ Quiz complété',
                '✔ Nouvelle formation consultée',
            ],

        ]);
    }
}