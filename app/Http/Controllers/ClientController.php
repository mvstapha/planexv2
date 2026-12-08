<?php

namespace App\Http\Controllers;

use App\Models\Cabinet;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = $this->clientsFor($request)->with('cabinet')->latest()->get();

        return view('clients.index', compact('clients'));
    }

    public function create(Request $request)
    {
        $cabinets = $this->isAdmin($request) ? Cabinet::orderBy('nom')->get() : collect();

        return view('clients.create', compact('cabinets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'date_naissance' => ['nullable', 'date', 'before_or_equal:today'],
            'cabinet_id' => $this->isAdmin($request)
                ? ['required', 'integer', Rule::exists('cabinet', 'id')]
                : ['prohibited'],
        ]);

        $validated['cabinet_id'] = $this->isAdmin($request)
            ? $validated['cabinet_id']
            : $request->user()->cabinet_id;

        Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Request $request, Client $client)
    {
        $client = $this->clientsFor($request)->with('cabinet')->findOrFail($client->id);

        return view('clients.show', compact('client'));
    }

    public function edit(Request $request, Client $client)
    {
        $client = $this->clientsFor($request)->findOrFail($client->id);
        $cabinets = $this->isAdmin($request) ? Cabinet::orderBy('nom')->get() : collect();

        return view('clients.edit', compact('client', 'cabinets'));
    }

    public function update(Request $request, Client $client)
    {
        $client = $this->clientsFor($request)->findOrFail($client->id);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'date_naissance' => ['nullable', 'date', 'before_or_equal:today'],
            'cabinet_id' => $this->isAdmin($request)
                ? ['required', 'integer', Rule::exists('cabinet', 'id')]
                : ['prohibited'],
        ]);

        $validated['cabinet_id'] = $this->isAdmin($request)
            ? $validated['cabinet_id']
            : $request->user()->cabinet_id;

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Request $request, Client $client)
    {
        $this->clientsFor($request)->findOrFail($client->id)->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }

    private function clientsFor(Request $request)
    {
        $query = Client::query();

        if (! $this->isAdmin($request)) {
            $query->where('cabinet_id', $request->user()->cabinet_id);
        }

        return $query;
    }

    private function isAdmin(Request $request): bool
    {
        return strtolower((string) $request->user()?->typeUser?->nom) === 'admin';
    }
}
