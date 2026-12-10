@extends('layouts.app')
@section('title', $cabinet->nom . ' · Cabinet')
@section('content')
    @include('partials.resource-show', [
        'resource' => 'cabinets', 'item' => $cabinet, 'heading' => $cabinet->nom,
        'eyebrow' => '04 · LIEUX DE TRAVAIL', 'subtitle' => 'Coordonnées et spécialité de l’établissement.',
        'fields' => [
            ['label' => 'Spécialité', 'field' => 'specialite'],
            ['label' => 'Téléphone', 'field' => 'telephone'],
            ['label' => 'Adresse', 'field' => 'adresse'],
            ['label' => 'Ajouté le', 'field' => 'created_at', 'format' => 'date'],
        ],
    ])
@endsection
