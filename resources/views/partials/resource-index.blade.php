<div class="page-wrap">
    <header class="page-intro">
        <div><p class="eyebrow">{{ $eyebrow ?? 'PLANEX · GESTION' }}</p><h1>{{ $heading }}</h1><p class="page-subtitle">{{ $subtitle }}</p></div>
        <a class="button button-primary" href="{{ route($resource . '.create') }}">{{ $createLabel ?? 'Ajouter' }}</a>
    </header>
    <div class="stat-strip"><strong>{{ $items->count() }}</strong><span>{{ $countLabel ?? 'élément(s) dans la liste' }}</span></div>
    @if ($items->isEmpty())
        <div class="empty-state"><strong>{{ $emptyTitle ?? 'La page est encore vierge.' }}</strong><span>{{ $emptyText ?? 'Ajoutez le premier élément pour commencer à organiser cet espace.' }}</span></div>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr>@foreach ($columns as $column)<th scope="col">{{ $column['label'] }}</th>@endforeach<th scope="col">Actions</th></tr></thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            @foreach ($columns as $column)
                                @php $value = data_get($item, $column['field']); @endphp
                                <td>
                                    @if (($column['format'] ?? '') === 'date')
                                        {{ $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '—' }}
                                    @elseif (($column['format'] ?? '') === 'status')
                                        @php
                                            $statusText = match ((string) $value) {
                                                'active', 'confirme' => $value === 'active' ? 'Actif' : 'Confirmé',
                                                'inactive', 'annule' => $value === 'inactive' ? 'Inactif' : 'Annulé',
                                                'en_attente' => 'En attente',
                                                'termine' => 'Terminé',
                                                default => $value ?: 'Non défini',
                                            };
                                            $statusClass = in_array((string) $value, ['active', 'confirme'], true) ? 'badge-green' : (in_array((string) $value, ['inactive', 'annule'], true) ? 'badge-red' : 'badge-amber');
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                    @else
                                        <span class="table-primary">{{ filled($value) ? $value : '—' }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td><div class="button-row">
                                <a class="button button-secondary button-small" href="{{ route($resource . '.show', $item) }}">Ouvrir</a>
                                <a class="button button-secondary button-small" href="{{ route($resource . '.edit', $item) }}">Modifier</a>
                                <form method="POST" action="{{ route($resource . '.destroy', $item) }}" onsubmit="return confirm('Supprimer cet élément ?')">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger button-small" type="submit">Supprimer</button>
                                </form>
                            </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
