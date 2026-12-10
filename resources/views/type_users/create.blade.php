@extends('layouts.app')
@section('title', 'Nouveau rôle')
@section('content')
    @php $fields = [['name' => 'nom', 'label' => 'Nom du rôle', 'required' => true, 'maxlength' => 50]]; @endphp
    <div class="page-wrap"><header class="page-intro"><div><p class="eyebrow">06 · ACCÈS DE L’ÉQUIPE</p><h1>Créer un rôle</h1><p class="page-subtitle">Ajoutez un intitulé clair pour les membres de l’équipe.</p></div></header>
        @include('partials.resource-form', ['action' => route('type_users.store'), 'cancelUrl' => route('type_users.index'), 'fields' => $fields, 'formHeading' => 'Intitulé', 'submitLabel' => 'Créer le rôle'])
    </div>
@endsection
