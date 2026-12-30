<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;

class ApprenantInscriptionController extends Controller
{
    public function store(Formation $formation)
    {
        $user = Auth::user();

        // Verifier le profil apprenant
        if (!$user->isApprenant()) {
            abort(403, 'Acces reserve aux apprenants.');
        }

        // Verifier si une inscription existe deja
        $existingInscription = Inscription::where('user_id', $user->id)
            ->where('formation_id', $formation->id)
            ->first();

        if ($existingInscription) {
            return redirect()
                ->route('apprenant.dashboard')
                ->with('error', 'Vous etes deja inscrit a cette formation.');
        }

        // Creer une nouvelle inscription
        Inscription::create([
            'user_id' => $user->id,
            'formation_id' => $formation->id,
            'status' => 'en_attente',
        ]);

        return redirect()
            ->route('apprenant.dashboard')
            ->with('success', 'Votre demande d inscription a ete envoyee avec succes.');
    }
}
