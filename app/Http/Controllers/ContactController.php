<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // 👉 ici tu peux envoyer email plus tard

        return back()->with('success', 'Message envoyé avec succès !');
    }
}