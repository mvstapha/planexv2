@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="page-wrap">
        <section class="public-hero">
            <div class="hero-copy">
                <span class="hero-stamp">L’agenda du cabinet, en clair</span>
                <h1>La journée trouve son rythme.</h1>
                <p>Planex rassemble rendez-vous, clients et équipe dans un espace pensé pour le quotidien du cabinet.</p>
                <div class="button-row">
                    <a class="button button-primary" href="{{ auth()->check() ? route('rdvs.index') : route('contact') }}">{{ auth()->check() ? 'Ouvrir mon agenda' : 'Parler de Planex' }}</a>
                    <a class="button button-secondary" href="{{ route('about') }}">Découvrir l’approche</a>
                </div>
            </div>
            <aside class="week-card" aria-label="Exemple illustratif d’une journée">
                <div>
                    <div class="week-card-head"><span>LE FIL DU JOUR</span><strong>Une journée type</strong></div>
                    <div class="week-days">
                        <div class="week-day"><time>09:00</time><span>Premier rendez-vous</span><b aria-hidden="true"></b></div>
                        <div class="week-day"><time>10:30</time><span>Temps de consultation</span><b aria-hidden="true"></b></div>
                        <div class="week-day"><time>13:30</time><span>Suivi client</span><b aria-hidden="true"></b></div>
                        <div class="week-day"><time>16:00</time><span>Fin de journée</span><b aria-hidden="true"></b></div>
                    </div>
                </div>
                <p class="week-caption">Une illustration — aucun rendez-vous réel n’est affiché ici.</p>
            </aside>
        </section>

        <section aria-labelledby="home-tools-title">
            <div class="section-heading">
                <div><p class="eyebrow">UN ESPACE, LES BONS REPÈRES</p><h2 id="home-tools-title">Moins de détours dans la journée.</h2></div>
                <p>Les pages suivent le travail réel de l’équipe : planifier, retrouver, organiser.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-number">01 / Agenda</span><h3>Voir le jour d’un coup d’œil</h3><p>Retrouvez les rendez-vous et leur suivi dans une vue claire.</p></article>
                <article class="feature-card"><span class="feature-number">02 / Clients</span><h3>Garder le contexte proche</h3><p>Accédez aux fiches utiles depuis l’espace de travail du cabinet.</p></article>
                <article class="feature-card"><span class="feature-number">03 / Équipe</span><h3>Des accès adaptés au rôle</h3><p>Administrez les membres et les cabinets selon les droits de l’équipe.</p></article>
            </div>
        </section>

        <div class="inline-note">L’accès aux dossiers et au planning est réservé aux membres autorisés. <a class="text-link" href="{{ route('login') }}">Connexion de l’équipe</a></div>
    </div>
@endsection
