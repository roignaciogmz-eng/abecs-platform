<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Support\Facades\Auth;

class FormationController extends Controller
{
    public function pay($id)
    {
        $formation = Formation::findOrFail($id);

        $user = Auth::user();

        // Vérifie si déjà payé
        if (!$user->formations->contains($formation->id)) {

            $user->formations()->attach($formation->id, [
                'progress' => 0,
                'started_at' => now()
            ]);

        }

        return redirect()->route('dashboard')
            ->with('success', 'Formation débloquée avec succès');
    }
}