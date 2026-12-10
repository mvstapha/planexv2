@extends('layouts.app')
@section('title', $user->nom . ' · Équipe')
@section('content')
    @include('partials.resource-show', [
        'resource' => 'users', 'item' => $user, 'heading' => $user->nom,
        'eyebrow' => '05 · PERSONNES & ACCÈS', 'subtitle' => 'Compte et rattachement de ce membre.',
        'fields' => [
            ['label' => 'E-mail', 'field' => 'email'],
            ['label' => 'Cabinet', 'field' => 'cabinet.nom'],
            ['label' => 'Rôle', 'field' => 'typeUser.nom'],
            ['label' => 'Ajouté le', 'field' => 'created_at', 'format' => 'date'],
        ],
    ])
@endsection
