@extends('layouts.app')
@section('title', 'Modifier le rendez-vous')
@section('content')
    @php
        $fields = [
            ['name' => 'client_id', 'label' => 'Client', 'type' => 'select', 'options' => $clients, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true],
            ['name' => 'agent_ai_id', 'label' => 'Profil IA', 'type' => 'select', 'options' => $agentsAi, 'option_value' => 'id', 'option_label' => 'nom', 'placeholder' => 'Aucun profil'],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'required' => true],
            ['name' => 'heure_debut', 'label' => 'Début', 'type' => 'time', 'required' => true],
            ['name' => 'heure_fin', 'label' => 'Fin', 'type' => 'time', 'required' => true],
            ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => [['value' => 'en_attente', 'label' => 'En attente'], ['value' => 'confirme', 'label' => 'Confirmé'], ['value' => 'annule', 'label' => 'Annulé'], ['value' => 'termine', 'label' => 'Terminé']], 'option_value' => 'value', 'option_label' => 'label'],
        ];
    @endphp
    <div class="page-wrap">
        <header class="page-intro"><div><p class="eyebrow">01 · VOTRE FIL DE JOURNÉE</p><h1>Modifier le rendez-vous</h1><p class="page-subtitle">{{ $rdv->client?->nom }} · {{ $rdv->date?->format('d/m/Y') }}</p></div></header>
        <p class="inline-note">Cabinet&nbsp;: {{ $rdv->cabinet?->nom ?? '—' }}. Le rendez-vous reste dans ce cabinet.</p>
        @include('partials.resource-form', ['action' => route('rdvs.update', $rdv), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $rdv, 'cancelUrl' => route('rdvs.show', $rdv), 'fields' => $fields, 'formHeading' => 'Heure et suivi', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
