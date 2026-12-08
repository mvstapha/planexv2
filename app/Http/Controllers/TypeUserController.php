<?php

namespace App\Http\Controllers;

use App\Models\TypeUser;
use Illuminate\Http\Request;

class TypeUserController extends Controller
{
    public function index()
    {
        $typeUsers = TypeUser::all();
        return view('type_users.index', compact('typeUsers'));
    }

    public function create()
    {
        return view('type_users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:50|unique:type_user,nom',
        ]);

        $typeUser = TypeUser::create($validated);

        return redirect()->route('type_users.index')->with('success', 'TypeUser created successfully.');
    }

    public function show(TypeUser $typeUser)
    {
        return view('type_users.show', compact('typeUser'));
    }

    public function edit(TypeUser $typeUser)
    {
        return view('type_users.edit', compact('typeUser'));
    }

    public function update(Request $request, TypeUser $typeUser)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:50|unique:type_user,nom,'.$typeUser->id,
        ]);

        $typeUser->update($validated);

        return redirect()->route('type_users.index')->with('success', 'TypeUser updated successfully.');
    }

    public function destroy(TypeUser $typeUser)
    {
        $typeUser->delete();
        return redirect()->route('type_users.index')->with('success', 'TypeUser deleted successfully.');
    }
}
