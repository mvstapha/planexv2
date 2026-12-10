@extends('layouts.app')
@section('title', $typeUser->nom . ' · Rôle')
@section('content')
    @include('partials.resource-show', [
        'resource' => 'type_users', 'item' => $typeUser, 'heading' => $typeUser->nom,
        'eyebrow' => '06 · ACCÈS DE L’ÉQUIPE', 'subtitle' => 'Intitulé de rôle enregistré dans le système.',
        'fields' => [
            ['label' => 'Nom du rôle', 'field' => 'nom'],
            ['label' => 'Ajouté le', 'field' => 'created_at', 'format' => 'date'],
        ],
    ])
@endsection
