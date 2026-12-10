<?php

namespace App\Http\Controllers;

use App\Models\Cabinet;
use App\Models\TypeUser;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $cabinets = Cabinet::orderBy('nom')->get();
        $typeUsers = TypeUser::orderBy('nom')->get();

        return view('users.create', compact('cabinets', 'typeUsers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabinet_id' => 'required|integer|exists:cabinet,id',
            'nom' => 'required|string|max:150',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'type_user_id' => 'required|integer|exists:type_user,id',
        ]);

        $user = User::create($validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $cabinets = Cabinet::orderBy('nom')->get();
        $typeUsers = TypeUser::orderBy('nom')->get();

        return view('users.edit', compact('user', 'cabinets', 'typeUsers'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'cabinet_id' => 'required|integer|exists:cabinet,id',
            'nom' => 'required|string|max:150',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'type_user_id' => 'required|integer|exists:type_user,id',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
