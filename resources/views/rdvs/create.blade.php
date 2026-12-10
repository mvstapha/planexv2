@extends('layouts.app')
@section('title', 'Planifier un rendez-vous')
@section('content')
    @php $isAdmin = strtolower((string) (auth()->user()?->typeUser?->nom ?? '')) === 'admin'; @endphp
    <div class="page-wrap">
        <header class="page-intro"><div><p class="eyebrow">01 · VOTRE FIL DE JOURNÉE</p><h1>Planifier un rendez-vous</h1><p class="page-subtitle">Choisissez d’abord le cabinet, puis ses clients et ses créneaux disponibles.</p></div></header>
        @if ($isAdmin)
            @if ($cabinets->isEmpty())
                <div class="empty-state"><strong>Aucun cabinet n’est encore configuré.</strong><span>Créez d’abord un cabinet pour pouvoir y planifier des rendez-vous.</span><div class="button-row" style="justify-content:center;margin-top:14px"><a class="button button-primary" href="{{ route('cabinets.create') }}">Créer un cabinet</a></div></div>
            @else
            <section class="cabinet-picker" aria-labelledby="cabinet-step">
                <p class="eyebrow">ÉTAPE 1 · CABINET</p><h2 id="cabinet-step">Où se passe le rendez-vous&nbsp;?</h2>
                <form method="GET" action="{{ route('rdvs.create') }}">
                    <div class="field"><label for="cabinet_id">Cabinet <span class="required-mark" aria-hidden="true">*</span></label>
                        <select class="select" id="cabinet_id" name="cabinet_id" required>
                            <option value="">Choisir un cabinet…</option>
                            @foreach ($cabinets as $cabinet)<option value="{{ $cabinet->id }}" @selected((string) request('cabinet_id') === (string) $cabinet->id)>{{ $cabinet->nom }}</option>@endforeach
                        </select>
                        @error('cabinet_id')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <button class="button button-primary" type="submit">Charger ce cabinet</button>
                </form>
            </section>
            @if (request()->filled('cabinet_id'))
                <div class="inline-note">Étape 2 · Les clients et les profils ci-dessous correspondent au cabinet sélectionné.</div>
            @else
                <div class="empty-state"><strong>Le planning attend son cabinet.</strong><span>Sélectionnez un cabinet pour charger les clients et profils associés.</span></div>
            @endif
            @endif
        @endif
        @if (!$isAdmin || (!$cabinets->isEmpty() && request()->filled('cabinet_id')))
            @php
                $fields = [
                    ['name' => 'client_id', 'label' => 'Client', 'type' => 'select', 'options' => $clients, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true],
                    ['name' => 'agent_ai_id', 'label' => 'Profil IA', 'type' => 'select', 'options' => $agentsAi, 'option_value' => 'id', 'option_label' => 'nom', 'placeholder' => 'Aucun profil'],
                    ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'required' => true, 'value' => now()->format('Y-m-d')],
                    ['name' => 'heure_debut', 'label' => 'Début', 'type' => 'time', 'required' => true, 'value' => '09:00'],
                    ['name' => 'heure_fin', 'label' => 'Fin', 'type' => 'time', 'required' => true, 'value' => '09:30'],
                    ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'value' => 'en_attente', 'options' => [['value' => 'en_attente', 'label' => 'En attente'], ['value' => 'confirme', 'label' => 'Confirmé'], ['value' => 'annule', 'label' => 'Annulé'], ['value' => 'termine', 'label' => 'Terminé']], 'option_value' => 'value', 'option_label' => 'label'],
                ];
                $hiddenFields = $isAdmin ? ['cabinet_id' => request('cabinet_id')] : [];
            @endphp
            @if ($clients->isEmpty())
                <div class="empty-state"><strong>Aucun client pour ce cabinet.</strong><span>Ajoutez d’abord une fiche client, puis revenez planifier le rendez-vous.</span><div class="button-row" style="justify-content:center;margin-top:14px"><a class="button button-primary" href="{{ route('clients.create') }}">Ajouter un client</a></div></div>
            @else
                @include('partials.resource-form', ['action' => route('rdvs.store'), 'cancelUrl' => route('rdvs.index'), 'fields' => $fields, 'hiddenFields' => $hiddenFields, 'formHeading' => 'Étape 2 · Heure et suivi', 'submitLabel' => 'Ajouter à l’agenda'])
            @endif
        @endif
    </div>
@endsection
