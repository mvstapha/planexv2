@extends('layouts.app')
@section('title', 'Agents IA')
@section('content')
    @include('partials.resource-index', [
        'resource' => 'agent_ais', 'items' => $agentAis,
        'heading' => 'Agents IA', 'eyebrow' => '03 · ASSISTANTS DU CABINET',
        'subtitle' => 'Consultez les profils d’assistance et les réglages de voix propres à chaque cabinet.',
        'countLabel' => 'profil(s) configuré(s)', 'createLabel' => 'Créer un profil',
        'columns' => [
            ['label' => 'Nom', 'field' => 'nom'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Langue', 'field' => 'langue'],
            ['label' => 'Voix', 'field' => 'voix'],
            ['label' => 'Statut', 'field' => 'statut', 'format' => 'status'],
        ],
    ])
@endsection
