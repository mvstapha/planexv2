@extends('layouts.app')
@section('title', 'Équipe')
@section('content')
    @include('partials.resource-index', [
        'resource' => 'users', 'items' => $users,
        'heading' => 'Équipe', 'eyebrow' => '05 · PERSONNES & ACCÈS',
        'subtitle' => 'Les comptes, rôles et cabinets associés aux membres de l’équipe.',
        'countLabel' => 'compte(s) d’équipe', 'createLabel' => 'Ajouter un membre',
        'columns' => [
            ['label' => 'Nom', 'field' => 'nom'],
            ['label' => 'Adresse e-mail', 'field' => 'email'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Rôle', 'field' => 'typeUser.nom'],
        ],
    ])
@endsection
