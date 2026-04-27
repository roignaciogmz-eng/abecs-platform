<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Quiz; // ✅ AJOUT
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function activities()
    {
        return view('activities');
    }

    public function formations()
    {
        $formations = Formation::latest()->get();

        $user = Auth::user();

        $userFormations = $user 
            ? $user->formations()->pluck('formations.id')->toArray()
            : [];

        return view('formations', compact('formations', 'userFormations'));
    }

    /**
     * 🎮 PAGE JEUX (DYNAMIQUE)
     */
    public function jeux()
    {
        $quizzes = Quiz::latest()->get(); // 🔥 IMPORTANT

        return view('jeux', compact('quizzes'));
    }
}