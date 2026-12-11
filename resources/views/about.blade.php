@extends('layouts.app')

@section('title', 'À propos')

@section('content')
    <div class="page-wrap">
        <header class="page-intro">
            <div><p class="eyebrow">À PROPOS DE PLANEX</p><h1>Un outil à la mesure du cabinet.</h1><p class="page-subtitle">Planex donne une place lisible aux rendez-vous, aux clients et aux personnes qui font tourner le cabinet.</p></div>
            <a class="button button-primary" href="{{ route('contact') }}">Nous contacter</a>
        </header>

        <div class="story-grid">
            <section class="story-panel">
                <p class="eyebrow">NOTRE INTENTION</p>
                <h2>Rendre l’organisation plus simple à suivre.</h2>
                <p>Une journée de cabinet est faite de rendez-vous qui s’enchaînent, de dossiers à retrouver et de relais entre collègues. Planex réunit ces repères dans un même espace, avec des pages dédiées à l’agenda, aux clients et à l’administration de l’équipe.</p>
                <p>Chaque membre retrouve les outils associés à son rôle. Les informations du cabinet restent accessibles aux personnes autorisées.</p>
            </section>
            <aside class="story-panel">
                <p class="eyebrow">TROIS REPÈRES</p>
                <ul class="principle-list">
                    <li><b>01</b><span>Une vue de la journée qui reste facile à lire.</span></li>
                    <li><b>02</b><span>Des fiches et des rendez-vous reliés au même espace.</span></li>
                    <li><b>03</b><span>Des accès organisés selon les responsabilités.</span></li>
                </ul>
            </aside>
        </div>

        <section class="panel">
            <div class="panel-heading"><div><p class="eyebrow">DANS L’APPLICATION</p><h2>Du planning à la gestion du cabinet.</h2></div></div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-number">01</span><h3>Rendez-vous</h3><p>Créer, modifier et consulter les rendez-vous de l’équipe.</p></article>
                <article class="feature-card"><span class="feature-number">02</span><h3>Dossiers clients</h3><p>Retrouver les informations nécessaires au suivi du cabinet.</p></article>
                <article class="feature-card"><span class="feature-number">03</span><h3>Administration</h3><p>Gérer les cabinets, les membres et les rôles selon les autorisations.</p></article>
            </div>
        </section>
    </div>
@endsection
