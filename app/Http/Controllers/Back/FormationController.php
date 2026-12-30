<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Formateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    // Afficher la liste des formations
    public function index()
    {
        $formations = Formation::with('formateur')
            ->latest()
            ->paginate(10);

        return view('back.formation.index', compact('formations'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $formateurs = Formateur::orderBy('name')->get();

        return view('back.formation.create', compact('formateurs'));
    }

    // Enregistrer une nouvelle formation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'formateur_id' => 'nullable|exists:formateurs,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('formations', 'public');
        }

        Formation::create($validated);

        return redirect()
            ->route('dashboard.formations.index')
            ->with('success', 'Formation ajoutÃ©e avec succÃ¨s.');
    }

    // Afficher les dÃ©tails d'une formation
    public function show(string $id)
    {
        $formation = Formation::with('formateur')->findOrFail($id);

        return view('back.formation.show', compact('formation'));
    }

    // Afficher le formulaire de modification
    public function edit(string $id)
    {
        $formation = Formation::findOrFail($id);
        $formateurs = Formateur::orderBy('name')->get();

        return view('back.formation.edit', compact(
            'formation',
            'formateurs'
        ));
    }

    // Mettre Ã  jour une formation
    public function update(Request $request, string $id)
    {
        $formation = Formation::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'formateur_id' => 'nullable|exists:formateurs,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($formation->image) {
                Storage::disk('public')->delete($formation->image);
            }

            $validated['image'] = $request->file('image')
                ->store('formations', 'public');
        }

        $formation->update($validated);

        return redirect()
            ->route('dashboard.formations.index')
            ->with('success', 'Formation modifiÃ©e avec succÃ¨s.');
    }

    // Supprimer une formation
    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);

        if ($formation->image) {
            Storage::disk('public')->delete($formation->image);
        }

        $formation->delete();

        return redirect()
            ->route('dashboard.formations.index')
            ->with('success', 'Formation supprimÃ©e avec succÃ¨s.');
    }
}
