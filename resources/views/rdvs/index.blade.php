@extends('layouts.app')
@section('title', 'Agenda')
@section('content')
    @php
        $todayCount = $rdvs->filter(fn ($rdv) => $rdv->date?->isToday())->count();
        $pendingCount = $rdvs->where('statut', 'en_attente')->count();
        $days = $rdvs->groupBy(fn ($rdv) => $rdv->date?->format('Y-m-d') ?? 'sans-date');
    @endphp
    <div class="page-wrap">
        <header class="page-intro">
            <div><p class="eyebrow">01 · VOTRE FIL DE JOURNÉE</p><h1>Agenda</h1><p class="page-subtitle">Les rendez-vous prennent leur place sur le fil du temps. Chaque journée reste lisible d’un coup d’œil.</p></div>
            <a class="button button-primary" href="{{ route('rdvs.create') }}">Planifier un rendez-vous</a>
        </header>
        <section class="agenda-overview" aria-label="Résumé de l’agenda">
            <div><strong>{{ $todayCount }}</strong><p>rendez-vous aujourd’hui</p></div>
            <div><strong>{{ $pendingCount }}</strong><p>en attente de confirmation</p></div>
            <div><strong>{{ $rdvs->count() }}</strong><p>au total dans la liste</p></div>
        </section>
        @if ($rdvs->isEmpty())
            <div class="empty-state"><strong>Votre agenda est encore ouvert.</strong><span>Planifiez le premier rendez-vous pour commencer à composer la journée.</span></div>
        @else
            <div class="agenda-layout">
                @foreach ($days as $date => $appointments)
                    <section class="agenda-day" aria-labelledby="day-{{ $loop->index }}">
                        <div class="agenda-day-title"><h2 id="day-{{ $loop->index }}">{{ $date === 'sans-date' ? 'Date à préciser' : \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }}</h2><span>{{ $appointments->count() }} rendez-vous</span></div>
                        <ol class="agenda-list">
                            @foreach ($appointments as $rdv)
                                @php
                                    $status = match ($rdv->statut) { 'confirme' => ['Confirmé', 'badge-green'], 'annule' => ['Annulé', 'badge-red'], 'termine' => ['Terminé', 'badge-neutral'], default => ['En attente', 'badge-amber'] };
                                @endphp
                                <li class="agenda-entry">
                                    <time class="agenda-time" datetime="{{ $rdv->date?->format('Y-m-d') }}T{{ substr((string) $rdv->heure_debut, 0, 5) }}">{{ substr((string) $rdv->heure_debut, 0, 5) }}–{{ substr((string) $rdv->heure_fin, 0, 5) }}</time>
                                    <span class="agenda-dot" aria-hidden="true"></span>
                                    <div class="agenda-entry-main"><strong>{{ $rdv->client?->nom ?? 'Client sans nom' }}</strong><span>{{ $rdv->cabinet?->nom ?? 'Cabinet non renseigné' }}@if ($rdv->agentAi?->nom) · {{ $rdv->agentAi->nom }}@endif</span></div>
                                    <div class="agenda-entry-actions"><span class="badge {{ $status[1] }}">{{ $status[0] }}</span><a class="button button-secondary button-small" href="{{ route('rdvs.show', $rdv) }}">Détails</a></div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection
