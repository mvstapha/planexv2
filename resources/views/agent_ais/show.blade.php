@extends('layouts.app')
@section('title', $agentAi->nom . ' · Agent IA')
@section('content')
    @include('partials.resource-show', [
        'resource' => 'agent_ais', 'item' => $agentAi, 'heading' => $agentAi->nom,
        'eyebrow' => '03 · ASSISTANTS DU CABINET', 'subtitle' => 'Profil de voix rattaché à un cabinet.',
        'fields' => [
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Voix', 'field' => 'voix'],
            ['label' => 'Langue', 'field' => 'langue'],
            ['label' => 'Ton', 'field' => 'ton'],
            ['label' => 'Statut', 'field' => 'statut', 'format' => 'status'],
        ],
    ])
@endsection
