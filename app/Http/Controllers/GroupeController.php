<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Groupe;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::all();
        return view('groupes.index', compact('groupes'));
    }

    public function create()
    {
        $filieres = Filiere::all();
        return view('groupes.create', compact('filieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $groupe = new Groupe();
        $groupe->name = $request->name;
        $groupe->filiere_id = $request->filiere_id;
        $groupe->save();

        return redirect()->route('groupes.index')->with('successMsg','Groupe ajouté avec succès.');
    }

    public function show($id)
    {
        $groupe = Groupe::with(['filiere', 'modules'])->findOrFail($id);
        return view('groupes.show', compact('groupe'));
    }

    public function edit($id)
    {
        $groupe = Groupe::findOrFail($id);
        $filieres = Filiere::all();
        return view('groupes.edit', compact('groupe', 'filieres'));
    }

    public function update(Request $request, $id)
    {
        $groupe = Groupe::find($id);
        $groupe->name = $request->input('name');
        $groupe->filiere_id = $request->input('filiere_id');
        $groupe->save();

        return redirect()->route('groupes.index')->with('successMsg','Groupe mis à jour.');
    }

    public function destroy($id)
    {
        $groupe = Groupe::find($id);
        $groupe->delete();
        return redirect()->route('groupes.index')->with('successMsg','Groupe supprimé.');
    }
}
