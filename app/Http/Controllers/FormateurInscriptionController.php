<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FormateurInscriptionController extends Controller
{
    // Afficher les inscriptions du formateur connecte
    public function index()
    {
        $formateur = Auth::user()->formateur;

        if (!$formateur) {
            abort(403, 'Aucun profil formateur associe a ce compte.');
        }

        $inscriptions = Inscription::whereHas('formation', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->with(['user', 'formation'])
            ->latest()
            ->paginate(10);

        return view('formateur.inscriptions.index', compact('inscriptions'));
    }

    // Accepter ou refuser une inscription
    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['acceptee', 'refusee'])],
        ]);

        $formateur = Auth::user()->formateur;

        if (!$formateur) {
            abort(403, 'Aucun profil formateur associe a ce compte.');
        }

        // Verifier que l'inscription concerne une formation du formateur
        $inscription = Inscription::whereHas('formation', function ($query) use ($formateur) {
                $query->where('formateur_id', $formateur->id);
            })
            ->findOrFail($id);

        // Seules les inscriptions en attente peuvent etre traitees
        if ($inscription->status !== 'en_attente') {
            return redirect()
                ->route('formateur.inscriptions.index')
                ->with('error', 'Cette inscription a deja ete traitee.');
        }

        $inscription->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('formateur.inscriptions.index')
            ->with('success', 'Le statut de l inscription a ete mis a jour.');
    }
}
