<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * 🎮 Afficher le quiz
     */
    public function show($slug)
    {
        $quiz = Quiz::where('slug', $slug)
            ->with(['questions.answers'])
            ->firstOrFail();

        $questions = $quiz->questions->shuffle()->take(5);

        return view('quiz.play', compact('quiz', 'questions'));
    }

    /**
     * ✅ Soumettre le quiz
     */
    public function submit(Request $request, $slug)
    {
        // 🔒 VALIDATION
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'answers' => 'required|array',
        ]);

        $quiz = Quiz::where('slug', $slug)
            ->with('questions.answers')
            ->firstOrFail();

        // 🚫 BLOQUER DOUBLE PARTICIPATION
        $alreadyPlayed = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('email', $request->email)
            ->exists();

        if ($alreadyPlayed) {
            return redirect()->back()->with('error', 'Vous avez déjà participé à ce quiz.');
        }

        $score = 0;

        foreach ($request->answers as $questionId => $answerId) {

            $question = $quiz->questions->where('id', $questionId)->first();

            if (!$question) continue;

            $correctAnswer = $question->answers->where('is_correct', 1)->first();

            if ($correctAnswer && $answerId == $correctAnswer->id) {
                $score++;
            }
        }

        // ✅ SAUVEGARDE
        QuizAttempt::create([
            'user_id' => Auth::id(), // null si invité
            'quiz_id' => $quiz->id,
            'score' => $score,
            'total' => count($request->answers),
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 🔥 REDIRECTION PRO (FIX 405)
        return redirect()->route('quiz.result', $slug)
            ->with('score', $score)
            ->with('total', count($request->answers))
            ->with('email', $request->email);
    }

    /**
     * 🎉 Page résultat (GET sécurisé)
     */
    public function result($slug)
    {
        return view('quiz.result', [
            'score' => session('score'),
            'total' => session('total'),
        ]);
    }

    /**
     * 🏆 Leaderboard
     */
    public function leaderboard($slug)
    {
        $quiz = Quiz::where('slug', $slug)->firstOrFail();

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->orderByDesc('score')
            ->orderBy('created_at')
            ->take(10)
            ->get();

        return view('quiz.leaderboard', compact('quiz', 'attempts'));
    }
}