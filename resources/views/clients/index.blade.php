@extends('layouts.app')
@section('title', 'Clients')
@section('content')
    @include('partials.resource-index', [
        'resource' => 'clients', 'items' => $clients,
        'heading' => 'Clients', 'eyebrow' => '02 · CARNET DU CABINET',
        'subtitle' => 'Les personnes suivies par votre équipe, rassemblées dans un carnet simple à parcourir.',
        'countLabel' => 'client(s) au carnet', 'createLabel' => 'Ajouter un client',
        'columns' => [
            ['label' => 'Nom', 'field' => 'nom'],
            ['label' => 'Téléphone', 'field' => 'telephone'],
            ['label' => 'Date de naissance', 'field' => 'date_naissance', 'format' => 'date'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
        ],
    ])
@endsection
