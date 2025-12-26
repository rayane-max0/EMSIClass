<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
     public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function show(Request $request)
    {
        $role = Role::find($request->id);
        return view('roles.show', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        return redirect('/roles')->with('successMsg','Role mis à jour.');
    }

    public function destroy(Request $request, $id)
    {
        $role = Role::find($id);
        $role->delete();
        return redirect('/roles')->with('successMsg','Role supprimé.');
    }
}
