@extends('layouts.app')
@section('title', 'Détail du rendez-vous')
@section('content')
    @php
        $status = match ($rdv->statut) { 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé', default => 'En attente' };
    @endphp
    @include('partials.resource-show', [
        'resource' => 'rdvs', 'item' => $rdv,
        'heading' => $rdv->client?->nom ?? 'Rendez-vous', 'eyebrow' => '01 · VOTRE FIL DE JOURNÉE',
        'subtitle' => $status . ' · ' . ($rdv->date?->format('d/m/Y') ?? 'Date à préciser'),
        'fields' => [
            ['label' => 'Client', 'field' => 'client.nom'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Profil IA', 'field' => 'agentAi.nom'],
            ['label' => 'Date', 'field' => 'date', 'format' => 'date'],
            ['label' => 'Début', 'field' => 'heure_debut', 'format' => 'time'],
            ['label' => 'Fin', 'field' => 'heure_fin', 'format' => 'time'],
            ['label' => 'Statut', 'field' => 'statut', 'format' => 'status'],
            ['label' => 'Créé par', 'field' => 'user.nom'],
        ],
    ])
@endsection
