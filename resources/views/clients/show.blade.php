@extends('layouts.app')
@section('title', $client->nom . ' · Client')
@section('content')
    @include('partials.resource-show', [
        'resource' => 'clients', 'item' => $client, 'heading' => $client->nom,
        'eyebrow' => '02 · CARNET DU CABINET', 'subtitle' => 'Fiche client et rattachement au cabinet.',
        'fields' => [
            ['label' => 'Téléphone', 'field' => 'telephone'],
            ['label' => 'Date de naissance', 'field' => 'date_naissance', 'format' => 'date'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Ajouté le', 'field' => 'created_at', 'format' => 'date'],
        ],
    ])
@endsection
