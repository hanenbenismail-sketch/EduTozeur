<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;

class FormateurDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Recuperer le formateur connecte
        $formateur = $user->formateur;

        if (!$formateur) {
            abort(403, 'Aucun profil formateur associe a ce compte.');
        }

        // Formations du formateur connecte uniquement
        $formations = $formateur->formations()
            ->withCount('inscriptions')
            ->latest()
            ->get();

        // Inscriptions concernant ses propres formations
        $inscriptions = Inscription::whereHas('formation', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->with(['user', 'formation'])
            ->latest()
            ->get();

        // Statistiques
        $totalFormations = $formations->count();

        $totalInscriptions = $inscriptions->count();

        $inscriptionsEnAttente = $inscriptions
            ->where('status', 'en_attente')
            ->count();

        return view('formateur.dashboard', compact(
            'formateur',
            'formations',
            'inscriptions',
            'totalFormations',
            'totalInscriptions',
            'inscriptionsEnAttente'
        ));
    }
}