<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;

class OpportunityController extends Controller
{
    // 📋 LISTE
    public function index()
    {
        $opportunities = Opportunity::latest()->get();
        return view('opportunities', compact('opportunities'));
    }

    // 🔎 DÉTAIL
    public function show($id)
    {
        $opportunity = Opportunity::findOrFail($id);
        return view('opportunities.show', compact('opportunity'));
    }
}