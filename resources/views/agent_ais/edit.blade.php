@extends('layouts.app')
@section('title', 'Modifier un agent IA')
@section('content')
    @php
        $fields = [
            ['name' => 'cabinet_id', 'label' => 'Cabinet', 'type' => 'select', 'options' => $cabinets, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true, 'empty_label' => 'Aucun cabinet disponible'],
            ['name' => 'nom', 'label' => 'Nom du profil', 'required' => true, 'maxlength' => 100],
            ['name' => 'voix', 'label' => 'Voix', 'maxlength' => 100],
            ['name' => 'langue', 'label' => 'Langue', 'maxlength' => 50],
            ['name' => 'ton', 'label' => 'Ton de réponse', 'maxlength' => 100],
            ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => [['value' => 'active', 'label' => 'Actif'], ['value' => 'inactive', 'label' => 'Inactif']], 'option_value' => 'value', 'option_label' => 'label'],
        ];
    @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">03 · ASSISTANTS DU CABINET</p><h1>Modifier le profil IA</h1><p class="page-subtitle">{{ $agentAi->nom }}</p></div></header>
        @include('partials.resource-form', ['action' => route('agent_ais.update', $agentAi), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $agentAi, 'cancelUrl' => route('agent_ais.show', $agentAi), 'fields' => $fields, 'formHeading' => 'Réglages du profil', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
