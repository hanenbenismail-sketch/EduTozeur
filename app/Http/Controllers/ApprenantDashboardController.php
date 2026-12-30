<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ApprenantDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $inscriptions = $user->inscriptions()
            ->with('formation')
            ->latest()
            ->get();

        $totalInscriptions = $inscriptions->count();

        $inscriptionsEnAttente = $inscriptions
            ->where('status', 'en_attente')
            ->count();

        $inscriptionsAcceptees = $inscriptions
            ->where('status', 'acceptee')
            ->count();

        $inscriptionsRefusees = $inscriptions
            ->where('status', 'refusee')
            ->count();

        return view('apprenant.dashboard', compact(
            'inscriptions',
            'totalInscriptions',
            'inscriptionsEnAttente',
            'inscriptionsAcceptees',
            'inscriptionsRefusees'
        ));
    }
}
