@extends('layouts.app')
@section('title', 'Modifier le cabinet')
@section('content')
    @php
        $fields = [
            ['name' => 'nom', 'label' => 'Nom du cabinet', 'required' => true, 'maxlength' => 150],
            ['name' => 'specialite', 'label' => 'Spécialité', 'maxlength' => 100],
            ['name' => 'telephone', 'label' => 'Téléphone', 'type' => 'tel', 'maxlength' => 20],
            ['name' => 'adresse', 'label' => 'Adresse', 'type' => 'textarea', 'maxlength' => 255, 'wide' => true],
        ];
    @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">04 · LIEUX DE TRAVAIL</p><h1>Modifier le cabinet</h1><p class="page-subtitle">{{ $cabinet->nom }}</p></div></header>
        @include('partials.resource-form', ['action' => route('cabinets.update', $cabinet), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $cabinet, 'cancelUrl' => route('cabinets.show', $cabinet), 'fields' => $fields, 'formHeading' => 'Informations du cabinet', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
