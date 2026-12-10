<div class="page-wrap">
    <header class="page-intro">
        <div><p class="eyebrow">{{ $eyebrow ?? 'PLANEX · DOSSIER' }}</p><h1>{{ $heading }}</h1><p class="page-subtitle">{{ $subtitle ?? 'Consultez les informations enregistrées.' }}</p></div>
        <div class="button-row"><a class="button button-secondary" href="{{ route($resource . '.index') }}">Retour à la liste</a><a class="button button-primary" href="{{ route($resource . '.edit', $item) }}">Modifier</a></div>
    </header>
    <section class="panel" aria-labelledby="details-heading">
        <div class="panel-heading"><div><h2 id="details-heading">Détails</h2><p>Informations de ce dossier.</p></div></div>
        <dl class="detail-grid">
            @foreach ($fields as $field)
                @php $value = data_get($item, $field['field']); @endphp
                <div class="detail-item"><dt>{{ $field['label'] }}</dt><dd>
                    @if (($field['format'] ?? '') === 'date')
                        {{ $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '—' }}
                    @elseif (($field['format'] ?? '') === 'time')
                        {{ $value ? substr((string) $value, 0, 5) : '—' }}
                    @elseif (($field['format'] ?? '') === 'status')
                        {{ match ((string) $value) { 'active' => 'Actif', 'inactive' => 'Inactif', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'en_attente' => 'En attente', 'termine' => 'Terminé', default => $value ?: '—' } }}
                    @else
                        {{ filled($value) ? $value : '—' }}
                    @endif
                </dd></div>
            @endforeach
        </dl>
    </section>
</div>
