@extends('layouts.app')
@section('title', 'Rôles')
@section('content')
    @include('partials.resource-index', [
        'resource' => 'type_users', 'items' => $typeUsers,
        'heading' => 'Rôles', 'eyebrow' => '06 · ACCÈS DE L’ÉQUIPE',
        'subtitle' => 'Les intitulés de rôle utilisés pour organiser les accès au cabinet.',
        'countLabel' => 'rôle(s) défini(s)', 'createLabel' => 'Créer un rôle',
        'columns' => [['label' => 'Nom du rôle', 'field' => 'nom']],
    ])
@endsection
