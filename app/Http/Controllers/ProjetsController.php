<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjetsController extends Controller
{
    public function index()
    {
        $projets = Projet::all();
        return view('projets.index', compact('projets'));
    }

    public function show(Projet $projet)
    {
        return view('projets.show', compact('projet'));
    }

    public function create()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return view('projets.create');
        }
        abort(403, 'Accès interdit');
    }

    public function store(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $request->validate([
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|max:2048',
            ]);

            $data = $request->all();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projets', 'public');
            }

            Projet::create($data);

            return redirect()->route('projets.index')->with('success', 'Projet créé avec succès.');
        }
        abort(403, 'Accès interdit');
    }

    public function edit(Projet $projet)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return view('projets.edit', compact('projet'));
        }
        abort(403, 'Accès interdit');
    }

    public function update(Request $request, Projet $projet)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $request->validate([
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|max:2048',
            ]);

            $data = $request->all();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('projets', 'public');
            }

            $projet->update($data);

            return redirect()->route('projets.index')->with('success', 'Projet mis à jour avec succès.');
        }
        abort(403, 'Accès interdit');
    }

    public function destroy(Projet $projet)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $projet->delete();
            return redirect()->route('projets.index')->with('success', 'Projet supprimé avec succès.');
        }
        abort(403, 'Accès interdit');
    }
}
