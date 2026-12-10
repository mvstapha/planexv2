<?php

namespace App\Http\Controllers;

use App\Models\AgentAi;
use App\Models\Cabinet;
use App\Models\Client;
use App\Models\Rdv;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RdvController extends Controller
{
    public function index(Request $request)
    {
        $rdvs = $this->rdvsFor($request)
            ->with(['client', 'cabinet', 'agentAi', 'user'])
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        return view('rdvs.index', compact('rdvs'));
    }

    public function create(Request $request)
    {
        [$cabinetId, $cabinets] = $this->cabinetContext($request);
        $clients = Client::where('cabinet_id', $cabinetId)->orderBy('nom')->get();
        $agentsAi = AgentAi::where('cabinet_id', $cabinetId)->orderBy('nom')->get();

        return view('rdvs.create', compact('cabinets', 'clients', 'agentsAi'));
    }

    public function store(Request $request)
    {
        $cabinetId = $this->isAdmin($request)
            ? (int) $request->validate([
                'cabinet_id' => ['required', 'integer', Rule::exists('cabinet', 'id')],
            ])['cabinet_id']
            : (int) $request->user()->cabinet_id;
        $validated = $this->validateRdv($request, $cabinetId);
        $validated['cabinet_id'] = $cabinetId;
        $validated['user_id'] = $this->isAdmin($request)
            ? ($validated['user_id'] ?? null)
            : $request->user()->id;

        Rdv::create($validated);

        return redirect()->route('rdvs.index')->with('success', 'Appointment created successfully.');
    }

    public function show(Request $request, Rdv $rdv)
    {
        $rdv = $this->rdvsFor($request)->with(['client', 'cabinet', 'agentAi', 'user'])->findOrFail($rdv->id);

        return view('rdvs.show', compact('rdv'));
    }


    public function edit(Request $request, Rdv $rdv)
    {
        $rdv = $this->rdvsFor($request)->findOrFail($rdv->id);
        [$cabinetId, $cabinets] = $this->cabinetContext($request, $rdv->cabinet_id);
        $clients = Client::where('cabinet_id', $cabinetId)->orderBy('nom')->get();
        $agentsAi = AgentAi::where('cabinet_id', $cabinetId)->orderBy('nom')->get();

        return view('rdvs.edit', compact('rdv', 'cabinets', 'clients', 'agentsAi'));
    }

    public function update(Request $request, Rdv $rdv)
    {
        $rdv = $this->rdvsFor($request)->findOrFail($rdv->id);
        [$cabinetId] = $this->cabinetContext($request, $rdv->cabinet_id);
        $validated = $this->validateRdv($request, $cabinetId);
        $validated['cabinet_id'] = $cabinetId;
        $validated['user_id'] = $this->isAdmin($request)
            ? ($validated['user_id'] ?? $rdv->user_id)
            : $request->user()->id;

        $rdv->update($validated);

        return redirect()->route('rdvs.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Request $request, Rdv $rdv)
    {
        $this->rdvsFor($request)->findOrFail($rdv->id)->delete();

        return redirect()->route('rdvs.index')->with('success', 'Appointment deleted successfully.');
    }

    private function validateRdv(Request $request, int $cabinetId): array
    {
        return $request->validate([
            'client_id' => [
                'required', 'integer',
                Rule::exists('clients', 'id')->where('cabinet_id', $cabinetId),
            ],
            'agent_ai_id' => [
                'nullable', 'integer',
                Rule::exists('agent_ai', 'id')->where('cabinet_id', $cabinetId),
            ],
            'date' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'statut' => ['sometimes', Rule::in(['en_attente', 'confirme', 'annule', 'termine'])],
            'user_id' => [
                $this->isAdmin($request) ? 'nullable' : 'prohibited',
                'integer',
                Rule::exists('users', 'id')->where('cabinet_id', $cabinetId),
            ],
        ]);
    }

    private function rdvsFor(Request $request)
    {
        $query = Rdv::query();

        if (! $this->isAdmin($request)) {
            $query->where('cabinet_id', $request->user()->cabinet_id);
        }

        return $query;
    }

    private function cabinetContext(Request $request, ?int $currentCabinetId = null): array
    {
        if (! $this->isAdmin($request)) {
            return [$request->user()->cabinet_id, collect()];
        }

        $cabinetId = $currentCabinetId
            ?? ($request->filled('cabinet_id') ? $request->integer('cabinet_id') : null);
        $cabinets = Cabinet::orderBy('nom')->get();

        return [$cabinetId, $cabinets];
    }

    private function isAdmin(Request $request): bool
    {
        return strtolower((string) $request->user()?->typeUser?->nom) === 'admin';
    }
}
