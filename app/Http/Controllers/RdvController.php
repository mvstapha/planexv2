<?php

namespace App\Http\Controllers;

use App\Models\Rdv;
use Illuminate\Http\Request;

class RdvController extends Controller
{

    public function index()
    {
        $rdvs = Rdv::all();
        return view('rdvs.index', compact('rdvs'));
    }

    public function create()
    {
        return view('rdvs.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'user_id' => 'required|exists:users,id',
        ]);

        $rdv = Rdv::create($validated);

        return redirect()->route('rdvs.index')->with('success', 'Rdv created successfully.');
    }

    public function show(Rdv $rdv)
    {
        return view('rdvs.show', compact('rdv'));
    }


    public function edit(Rdv $rdv)
    {
        return view('rdvs.edit', compact('rdv'));
    }

    public function update(Request $request, Rdv $rdv)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'user_id' => 'required|exists:users,id',
        ]);

        $rdv->update($validated);

        return redirect()->route('rdvs.index')->with('success', 'Rdv updated successfully.');
    }

    public function destroy(Rdv $rdv)
    {
        $rdv->delete();
        return redirect()->route('rdvs.index')->with('success', 'Rdv deleted successfully.');
    }
}
