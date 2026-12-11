@extends('layouts.app')

@section('title', 'Tarifs')

@section('content')
    <div class="page-wrap">
        <header class="page-intro">
            <div><p class="eyebrow">TARIFICATION</p><h1>Une offre définie avec votre cabinet.</h1><p class="page-subtitle">Le projet ne fixe pas encore de prix public. Parlons de votre équipe et de votre façon de travailler pour établir une proposition claire.</p></div>
        </header>

        <section class="price-card" aria-labelledby="price-title">
            <div class="price-top">
                <div><p class="eyebrow">PLANEX POUR VOTRE ÉQUIPE</p><h2 id="price-title">Un espace de gestion du cabinet</h2></div>
                <span class="price-label">Sur devis</span>
            </div>
            <p class="price-amount">À définir <small>selon le périmètre choisi</small></p>
            <p class="page-subtitle">La proposition peut être précisée ensemble avant la mise en service : nombre de cabinets, composition de l’équipe et accompagnement souhaité.</p>
            <ul class="price-features">
                <li>Agenda des rendez-vous</li>
                <li>Gestion des clients</li>
                <li>Accès par rôle</li>
                <li>Administration des cabinets et de l’équipe</li>
            </ul>
            <div class="button-row"><a class="button button-primary" href="{{ route('contact') }}">Demander une proposition</a><a class="button button-secondary" href="{{ route('about') }}">Voir les pages Planex</a></div>
        </section>
        <p class="field-help" style="text-align:center">Aucun montant ni engagement n’est affiché tant qu’ils ne sont pas définis par l’équipe Planex.</p>
    </div>
@endsection
