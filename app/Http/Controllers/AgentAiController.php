<?php

namespace App\Http\Controllers;

use App\Models\AgentAi;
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
        return view('agent_ais.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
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
        return view('agent_ais.edit', compact('agentAi'));
    }

    
    public function update(Request $request, AgentAi $agentAi)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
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
