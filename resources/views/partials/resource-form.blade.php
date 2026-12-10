<form class="panel" method="POST" action="{{ $action }}">
    @csrf
    @if (($httpMethod ?? 'POST') !== 'POST')
        @method($httpMethod)
    @endif
    @foreach (($hiddenFields ?? []) as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    <div class="panel-heading">
        <div><h2>{{ $formHeading ?? 'Informations' }}</h2><p>Les champs obligatoires sont signalés.</p></div>
        <span class="badge badge-neutral">{{ $isEditing ?? false ? 'Modification' : 'Nouveau dossier' }}</span>
    </div>
    <div class="form-grid">
        @foreach ($fields as $field)
            @php
                $fieldName = $field['name'];
                $fieldType = $field['type'] ?? 'text';
                $fieldValue = $fieldType === 'password' ? '' : old($fieldName, $field['value'] ?? data_get($item ?? null, $fieldName, ''));
                if ($fieldValue instanceof \DateTimeInterface) {
                    $fieldValue = $fieldValue->format($fieldType === 'date' ? 'Y-m-d' : ($fieldType === 'time' ? 'H:i' : 'Y-m-d'));
                } elseif ($fieldType === 'date' && filled($fieldValue)) {
                    $fieldValue = \Illuminate\Support\Carbon::parse($fieldValue)->format('Y-m-d');
                } elseif ($fieldType === 'time' && filled($fieldValue)) {
                    $fieldValue = substr((string) $fieldValue, 0, 5);
                }
                $fieldId = str_replace(['.', '[', ']'], '-', $fieldName);
            @endphp
            <div class="field {{ ($field['wide'] ?? false) ? 'field-wide' : '' }}">
                <label for="{{ $fieldId }}">{{ $field['label'] }} @if ($field['required'] ?? false)<span class="required-mark" aria-hidden="true">*</span><span class="sr-only">(obligatoire)</span>@endif</label>
                @if ($fieldType === 'select')
                    <select class="select" id="{{ $fieldId }}" name="{{ $fieldName }}" @required($field['required'] ?? false) @disabled(count($field['options'] ?? []) === 0 && ($field['required'] ?? false))>
                        <option value="">{{ count($field['options'] ?? []) === 0 ? ($field['empty_label'] ?? 'Aucun choix disponible') : ($field['placeholder'] ?? 'Choisir…') }}</option>
                        @foreach (($field['options'] ?? []) as $option)
                            @php
                                $optionValue = data_get($option, $field['option_value'] ?? 'id', $option);
                                $optionLabel = data_get($option, $field['option_label'] ?? 'nom', $optionValue);
                            @endphp
                            <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                @elseif ($fieldType === 'textarea')
                    <textarea class="textarea" id="{{ $fieldId }}" name="{{ $fieldName }}" rows="{{ $field['rows'] ?? 4 }}" @required($field['required'] ?? false)>{{ $fieldValue }}</textarea>
                @else
                    <input class="input" id="{{ $fieldId }}" name="{{ $fieldName }}" type="{{ $fieldType }}" value="{{ $fieldValue }}" @required($field['required'] ?? false) @if (isset($field['min'])) min="{{ $field['min'] }}" @endif @if (isset($field['max'])) max="{{ $field['max'] }}" @endif @if (isset($field['maxlength'])) maxlength="{{ $field['maxlength'] }}" @endif @if (isset($field['step'])) step="{{ $field['step'] }}" @endif autocomplete="{{ $field['autocomplete'] ?? 'off' }}">
                @endif
                @if (!empty($field['help']))<p class="field-help">{{ $field['help'] }}</p>@endif
                @error($fieldName)<p class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
    <div class="form-actions">
        <a class="button button-secondary" href="{{ $cancelUrl }}">Annuler</a>
        <button class="button button-primary" type="submit">{{ $submitLabel ?? 'Enregistrer' }}</button>
    </div>
</form>
