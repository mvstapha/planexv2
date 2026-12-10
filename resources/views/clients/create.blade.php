@extends('layouts.app')
@section('title', 'Nouveau client')
@section('content')
    @php
        $isAdmin = strtolower((string) (auth()->user()?->typeUser?->nom ?? '')) === 'admin';
        $fields = [];
        if ($isAdmin) {
            $fields[] = ['name' => 'cabinet_id', 'label' => 'Cabinet', 'type' => 'select', 'options' => $cabinets, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true];
        }
        $fields = array_merge($fields, [
            ['name' => 'nom', 'label' => 'Nom complet', 'required' => true, 'maxlength' => 150],
            ['name' => 'telephone', 'label' => 'Téléphone', 'type' => 'tel', 'maxlength' => 20],
            ['name' => 'date_naissance', 'label' => 'Date de naissance', 'type' => 'date', 'max' => now()->format('Y-m-d')],
        ]);
    @endphp
    <div class="page-wrap">
        <header class="page-intro"><div><p class="eyebrow">02 · CARNET DU CABINET</p><h1>Ajouter un client</h1><p class="page-subtitle">Créez une fiche courte, facile à retrouver au moment du rendez-vous.</p></div></header>
        @if (!$isAdmin)<p class="inline-note">La fiche sera rattachée au cabinet de votre compte.</p>@endif
        @include('partials.resource-form', ['action' => route('clients.store'), 'cancelUrl' => route('clients.index'), 'fields' => $fields, 'formHeading' => 'Coordonnées du client', 'submitLabel' => 'Enregistrer le client'])
    </div>
@endsection
