@extends('layouts.app')
@section('title', 'Modifier un membre')
@section('content')
    @php
        $fields = [
            ['name' => 'nom', 'label' => 'Nom complet', 'required' => true, 'maxlength' => 150],
            ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'required' => true, 'maxlength' => 255, 'autocomplete' => 'email'],
            ['name' => 'cabinet_id', 'label' => 'Cabinet', 'type' => 'select', 'options' => $cabinets, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true, 'empty_label' => 'Aucun cabinet disponible'],
            ['name' => 'type_user_id', 'label' => 'Rôle', 'type' => 'select', 'options' => $typeUsers, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true, 'empty_label' => 'Aucun rôle défini'],
            ['name' => 'password', 'label' => 'Nouveau mot de passe', 'type' => 'password', 'min' => 8, 'autocomplete' => 'new-password', 'help' => 'Laissez vide pour conserver le mot de passe actuel.'],
        ];
    @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">05 · PERSONNES & ACCÈS</p><h1>Modifier un membre</h1><p class="page-subtitle">{{ $user->nom }} · {{ $user->email }}</p></div></header>
        @include('partials.resource-form', ['action' => route('users.update', $user), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $user, 'cancelUrl' => route('users.show', $user), 'fields' => $fields, 'formHeading' => 'Compte et rattachement', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
