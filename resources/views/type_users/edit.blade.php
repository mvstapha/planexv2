@extends('layouts.app')
@section('title', 'Modifier le rôle')
@section('content')
    @php $fields = [['name' => 'nom', 'label' => 'Nom du rôle', 'required' => true, 'maxlength' => 50]]; @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">06 · ACCÈS DE L’ÉQUIPE</p><h1>Modifier le rôle</h1><p class="page-subtitle">{{ $typeUser->nom }}</p></div></header>
        @include('partials.resource-form', ['action' => route('type_users.update', $typeUser), 'httpMethod' => 'PUT', 'isEditing' => true, 'item' => $typeUser, 'cancelUrl' => route('type_users.show', $typeUser), 'fields' => $fields, 'formHeading' => 'Intitulé', 'submitLabel' => 'Enregistrer les changements'])
    </div>
@endsection
