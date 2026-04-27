<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QuizController;

use App\Models\Resource;
use App\Models\Opportunity;
use App\Models\Event;
use App\Models\Formation;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// 🏠 HOME
Route::get('/', function () {
    return view('welcome', [
        'resources' => Resource::latest()->take(3)->get(),
        'opportunities' => Opportunity::latest()->take(3)->get(),
        'events' => Event::latest()->take(3)->get(),
    ]);
})->name('home');

// 📄 PAGES
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// 📩 CONTACT
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// 🎯 ACTIVITIES
Route::get('/activities', function () {
    $events = Event::latest()->get();
    return view('activities', compact('events'));
})->name('activities');

// 📚 RESOURCES
Route::get('/resources', function () {
    $resources = Resource::latest()->get();
    return view('resources', compact('resources'));
})->name('resources');

// 🚀 OPPORTUNITIES
Route::resource('opportunities', OpportunityController::class)
    ->only(['index', 'show']);

// 🎓 FORMATIONS
Route::get('/formations', [PageController::class, 'formations'])->name('formations');

// 💰 PAIEMENT FORMATION
Route::get('/formation/{id}/pay', function ($id) {

    $formation = Formation::findOrFail($id);
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    $user->formations()->syncWithoutDetaching([$formation->id]);

    return redirect()->back()->with('success', 'Paiement réussi !');

})->middleware('auth')->name('formation.pay');

// 🎮 JEUX
Route::get('/jeux-concours', [PageController::class, 'jeux'])->name('jeux');

// 🧠 QUIZ (SLUG)
Route::get('/quiz/{slug}', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz/{slug}/submit', [QuizController::class, 'submit'])->name('quiz.submit');

// ✅ 🔥 ROUTE QUI MANQUAIT (IMPORTANT)
Route::get('/quiz/{slug}/result', [QuizController::class, 'result'])
    ->name('quiz.result');

// 🏆 LEADERBOARD
Route::get('/quiz/{slug}/leaderboard', [QuizController::class, 'leaderboard'])
    ->name('quiz.leaderboard');

// 🔐 DASHBOARD (user uniquement)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'user.only'])
    ->name('dashboard');

// 👤 PROFILE
Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile');

Route::post('/profile/update', [UserProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');

// 🔐 AUTH (BREEZE)
require __DIR__.'/auth.php';