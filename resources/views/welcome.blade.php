@extends('layouts.app')

@section('title', 'Bienvenue')

@section('content')
    <div class="welcome-grid">
        <section class="welcome-copy">
            <p class="eyebrow">PLANEX · L’AGENDA DU CABINET</p>
            <h1>Une journée bien tenue commence par un agenda clair.</h1>
            <p>Retrouvez les rendez-vous, les clients et le travail de l’équipe dans un espace pensé autour du rythme réel du cabinet.</p>
            @auth
                <div class="button-row"><a class="button button-primary" href="{{ route('rdvs.index') }}">Ouvrir l’agenda</a><a class="button button-secondary" href="{{ route('clients.index') }}">Voir les clients</a></div>
            @else
                <p class="inline-note">L’accès aux dossiers et au planning est réservé aux membres connectés de l’équipe.</p>
                <div class="button-row"><a class="button button-primary" href="{{ route('login') }}">Se connecter</a></div>
            @endauth
        </section>
        <aside class="welcome-preview" aria-label="Exemple d’agenda">
            <span class="preview-label">APERÇU · UNE JOURNÉE TYPE</span>
            <div class="preview-row"><time>09:00</time><span>Premier rendez-vous</span></div>
            <div class="preview-row"><time>11:30</time><span>Suivi client</span></div>
            <div class="preview-row"><time>15:00</time><span>Créneau de l’après-midi</span></div>
            <p class="preview-footnote">Exemple visuel, sans données réelles.</p>
        </aside>
    </div>
@endsection
