@extends('layouts.app')
@section('title', 'Nouveau cabinet')
@section('content')
    @php
        $fields = [
            ['name' => 'nom', 'label' => 'Nom du cabinet', 'required' => true, 'maxlength' => 150],
            ['name' => 'specialite', 'label' => 'Spécialité', 'maxlength' => 100],
            ['name' => 'telephone', 'label' => 'Téléphone', 'type' => 'tel', 'maxlength' => 20],
            ['name' => 'adresse', 'label' => 'Adresse', 'type' => 'textarea', 'maxlength' => 255, 'wide' => true],
        ];
    @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">04 · LIEUX DE TRAVAIL</p><h1>Ajouter un cabinet</h1><p class="page-subtitle">Créez une fiche de référence pour rattacher clients, équipe et rendez-vous au bon lieu.</p></div></header>
        @include('partials.resource-form', ['action' => route('cabinets.store'), 'cancelUrl' => route('cabinets.index'), 'fields' => $fields, 'formHeading' => 'Informations du cabinet', 'submitLabel' => 'Enregistrer le cabinet'])
    </div>
@endsection
