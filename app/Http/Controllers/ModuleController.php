<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Filiere;
use App\Models\User;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::all();
        return view('modules.index', compact('modules'));
    }

    public function create()
    {
        $filieres = Filiere::all();
        $teachers = User::where('role_id', 2)->get();
        return view('modules.create', compact('filieres','teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $module = new Module();
        $module->name = $request->name;
        $module->filiere_id = $request->filiere_id;
        $module->teacher_id = $request->teacher_id;
        $module->save();

        return redirect()->route('modules.index')->with('successMsg','Module ajouté avec succès.');
    }

    public function show($id)
    {
        $module = Module::with(['filiere', 'teacher'])->findOrFail($id);
        return view('modules.show', compact('module'));
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);
        $filieres = Filiere::all();
        $teachers = User::where('role_id', 2)->get();
        return view('modules.edit', compact('module', 'filieres', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::find($id);
        $module->name = $request->input('name');
        $module->filiere_id = $request->input('filiere_id');
        $module->teacher_id = $request->input('teacher_id');
        $module->save();

        return redirect()->route('modules.index')->with('successMsg','Module mis à jour.');
    }

    public function destroy($id)
    {
        $module = Module::find($id);
        $module->delete();
        return redirect()->route('modules.index')->with('successMsg','Module supprimé.');
    }
}
