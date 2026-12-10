@extends('layouts.app')
@section('title', 'Modifier le client')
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
        <header class="page-intro"><div><p class="eyebrow">02 · CARNET DU CABINET</p><h1>Modifier la fiche</h1><p class="page-subtitle">{{ $client->nom }}</p></div></header>
        @include('partials.resource-form', ['action' => route('clients.update', $client), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $client, 'cancelUrl' => route('clients.show', $client), 'fields' => $fields, 'formHeading' => 'Coordonnées du client', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
