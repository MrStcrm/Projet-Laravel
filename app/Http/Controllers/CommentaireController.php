<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    //
     public function index()
    {
        $commentaires = Commentaire::latest()->get();
        return view('commentaires.index', compact('commentaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'contenu' => 'required|string',
        ]);

        Commentaire::create($request->all());

        return redirect()->back()->with('success', 'Commentaire envoyé avec succès !');
    }
}
