<?php

namespace App\Http\Controllers;

use App\Models\AgentAi;
use App\Models\Cabinet;
use Illuminate\Http\Request;

class AgentAiController extends Controller
{
    public function index()
    {
        $agentAis = AgentAi::all();
        return view('agent_ais.index', compact('agentAis'));
    }

    public function create()
    {
        $cabinets = Cabinet::orderBy('nom')->get();

        return view('agent_ais.create', compact('cabinets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabinet_id' => 'required|integer|exists:cabinet,id',
            'nom' => 'required|string|max:100',
            'voix' => 'nullable|string|max:100',
            'langue' => 'nullable|string|max:50',
            'ton' => 'nullable|string|max:100',
            'statut' => 'nullable|in:active,inactive',
        ]);

        $agentAi = AgentAi::create($validated);

        return redirect()->route('agent_ais.index')->with('success', 'AgentAi created successfully.');
    }

    public function show(AgentAi $agentAi)
    {
        return view('agent_ais.show', compact('agentAi'));
    }

    public function edit(AgentAi $agentAi)
    {
        $cabinets = Cabinet::orderBy('nom')->get();

        return view('agent_ais.edit', compact('agentAi', 'cabinets'));
    }

    public function update(Request $request, AgentAi $agentAi)
    {
        $validated = $request->validate([
            'cabinet_id' => 'required|integer|exists:cabinet,id',
            'nom' => 'required|string|max:100',
            'voix' => 'nullable|string|max:100',
            'langue' => 'nullable|string|max:50',
            'ton' => 'nullable|string|max:100',
            'statut' => 'nullable|in:active,inactive',
        ]);

        $agentAi->update($validated);

        return redirect()->route('agent_ais.index')->with('success', 'AgentAi updated successfully.');
    }

    public function destroy(AgentAi $agentAi)
    {
        $agentAi->delete();
        return redirect()->route('agent_ais.index')->with('success', 'AgentAi deleted successfully.');
    }
}
