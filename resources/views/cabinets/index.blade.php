@extends('layouts.app')
@section('title', 'Cabinets')
@section('content')
    @include('partials.resource-index', [
        'resource' => 'cabinets', 'items' => $cabinets,
        'heading' => 'Cabinets', 'eyebrow' => '04 · LIEUX DE TRAVAIL',
        'subtitle' => 'Les informations de chaque établissement et les coordonnées à garder sous la main.',
        'countLabel' => 'cabinet(s) enregistré(s)', 'createLabel' => 'Ajouter un cabinet',
        'columns' => [
            ['label' => 'Nom', 'field' => 'nom'],
            ['label' => 'Spécialité', 'field' => 'specialite'],
            ['label' => 'Téléphone', 'field' => 'telephone'],
            ['label' => 'Adresse', 'field' => 'adresse'],
        ],
    ])
@endsection
