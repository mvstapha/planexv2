@extends('layouts.app')
@section('title', 'Ajouter un membre')
@section('content')
    @php
        $fields = [
            ['name' => 'nom', 'label' => 'Nom complet', 'required' => true, 'maxlength' => 150],
            ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'required' => true, 'maxlength' => 255, 'autocomplete' => 'email'],
            ['name' => 'cabinet_id', 'label' => 'Cabinet', 'type' => 'select', 'options' => $cabinets, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true, 'empty_label' => 'Aucun cabinet disponible'],
            ['name' => 'type_user_id', 'label' => 'Rôle', 'type' => 'select', 'options' => $typeUsers, 'option_value' => 'id', 'option_label' => 'nom', 'required' => true, 'empty_label' => 'Aucun rôle défini'],
            ['name' => 'password', 'label' => 'Mot de passe initial', 'type' => 'password', 'required' => true, 'min' => 8, 'autocomplete' => 'new-password', 'help' => '8 caractères minimum.'],
        ];
    @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">05 · PERSONNES & ACCÈS</p><h1>Ajouter un membre</h1><p class="page-subtitle">Créez un compte et rattachez-le au cabinet et au rôle correspondants.</p></div></header>
        @include('partials.resource-form', ['action' => route('users.store'), 'cancelUrl' => route('users.index'), 'fields' => $fields, 'formHeading' => 'Accès au cabinet', 'submitLabel' => 'Créer le compte'])
    </div>
@endsection
