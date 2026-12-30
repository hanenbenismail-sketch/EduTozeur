<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class FormateurController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::with('user')
            ->latest()
            ->paginate(10);

        return view('back.formateur.index', compact('formateurs'));
    }

    public function create()
    {
        return view('back.formateur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:formateurs,name',
            'speciality' => 'required|string|max:255',
            'bio' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('formateurs', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $imagePath) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'formateur',
                    'is_active' => true,
                ]);

                Formateur::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'speciality' => $validated['speciality'],
                    'bio' => $validated['bio'],
                    'image' => $imagePath,
                ]);
            });
        } catch (\Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('dashboard.formateurs.index')
            ->with('success', 'Formateur et compte crÃ©Ã©s avec succÃ¨s.');
    }

    public function show(string $id)
    {
        $formateur = Formateur::with(['user', 'formations'])
            ->findOrFail($id);

        return view('back.formateur.show', compact('formateur'));
    }

    public function edit(string $id)
    {
        $formateur = Formateur::findOrFail($id);

        return view('back.formateur.edit', compact('formateur'));
    }

    public function update(Request $request, string $id)
    {
        $formateur = Formateur::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:formateurs,name,' . $formateur->id,
            'speciality' => 'required|string|max:255',
            'bio' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldImage = $formateur->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('formateurs', 'public');

            $validated['image'] = $newImage;
        }

        try {
            DB::transaction(function () use ($formateur, $validated) {
                $formateur->update($validated);

                if ($formateur->user) {
                    $formateur->user->update([
                        'name' => $validated['name'],
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('dashboard.formateurs.index')
            ->with('success', 'Formateur modifiÃ© avec succÃ¨s.');
    }

    public function destroy(string $id)
    {
        $formateur = Formateur::with('user')->findOrFail($id);

        $imagePath = $formateur->image;

        DB::transaction(function () use ($formateur) {
            if ($formateur->user) {
                $formateur->user->delete();
            }

            $formateur->delete();
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('dashboard.formateurs.index')
            ->with('success', 'Formateur et son compte supprimÃ©s avec succÃ¨s.');
    }
}
