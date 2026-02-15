<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetencesController extends Controller
{
    public function index()
    {
        $competences = Competence::all();

        return view('competences.index')->with([
            'competences' => $competences
        ]);
    }

    public function show($id)
    {
        $competence = Competence::find($id);

        if (!$competence) {
            return redirect()
                ->route('competences.index')
                ->with('error', 'Compétence non trouvée');
        }

        return view('competences.show')->with([
            'competence' => $competence
        ]);
    }

    public function create()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return view('competences.create');
        }

        abort(403, 'Accès interdit');
    }

    public function store(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $request->validate([
                'nom' => 'required|string|max:255',
                'niveau' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
            ]);

            $competence = new Competence();
            $competence->nom = $request->nom;
            $competence->niveau = $request->niveau;
            $competence->description = $request->description;

            if ($request->hasFile('image')) {
                $competence->image = $request->file('image')->store('competences', 'public');
            }

            $competence->save();

            return redirect()
                ->route('competences.index')
                ->with('success', 'Compétence ajoutée avec succès');
        }

        abort(403, 'Accès interdit');
    }

    public function edit($id)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $competence = Competence::find($id);

            if (!$competence) {
                return redirect()
                    ->route('competences.index')
                    ->with('error', 'Compétence non trouvée');
            }

            return view('competences.edit')->with([
                'competence' => $competence
            ]);
        }

        abort(403, 'Accès interdit');
    }

    public function update(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $request->validate([
                'nom' => 'required|string|max:255',
                'niveau' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
            ]);

            $competence = Competence::find($id);

            if (!$competence) {
                return redirect()
                    ->route('competences.index')
                    ->with('error', 'Compétence non trouvée');
            }

            $competence->nom = $request->nom;
            $competence->niveau = $request->niveau;
            $competence->description = $request->description;

            if ($request->hasFile('image')) {
                $competence->image = $request->file('image')->store('competences', 'public');
            }

            $competence->save();

            return redirect()
                ->route('competences.index')
                ->with('success', 'Compétence modifiée avec succès');
        }

        abort(403, 'Accès interdit');
    }

    public function destroy($id)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $competence = Competence::find($id);

            if (!$competence) {
                return redirect()
                    ->route('competences.index')
                    ->with('error', 'Compétence non trouvée');
            }

            $competence->delete();

            return redirect()
                ->route('competences.index')
                ->with('success', 'Compétence supprimée avec succès');
        }

        abort(403, 'Accès interdit');
    }
}
