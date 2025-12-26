<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Filiere;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::all();
        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $filiere = new Filiere();
        $filiere->name = $request->name;
        $filiere->save();

        return redirect()->route('filieres.index')->with('successMsg','Filière ajoutée avec succès.');
    }

    public function show($id)
    {
        $filiere = Filiere::findOrFail($id);
        return view('filieres.show', compact('filiere'));
    }

    public function edit($id)
    {
        $filiere = Filiere::findOrFail($id);
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, $id)
    {
        $filiere = Filiere::find($id);
        $filiere->name = $request->input('name');
        $filiere->save();

        return redirect()->route('filieres.index')->with('successMsg','Filière mise à jour.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role->name !== 'professeur') {
            abort(403, 'Seuls les professeurs peuvent supprimer des filières.');
        }
        
        $filiere = Filiere::find($id);
        $filiere->delete();
        return redirect()->route('filieres.index')->with('successMsg','Filière supprimée.');
    }
}
