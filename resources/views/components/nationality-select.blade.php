@props([
    'name' => 'nationality',
    'id' => null,
    'label' => 'Nationalité',
    'required' => false,
    'value' => null,
    'placeholder' => 'Sélectionner une nationalité',
    'class' => '',
    'floating' => true
])

@php
    $nationalities = [
        'Sénégalaise' => 'Sénégalaise',
        'Française' => 'Française',
        'Espagnole' => 'Espagnole',
        'Italienne' => 'Italienne',
        'Américaine' => 'Américaine',
        'Canadienne' => 'Canadienne',
        'Allemande' => 'Allemande',
        'Britannique' => 'Britannique',
        'Belge' => 'Belge',
        'Suisse' => 'Suisse',
        'Marocaine' => 'Marocaine',
        'Ivoirienne' => 'Ivoirienne',
        'Malienne' => 'Malienne',
        'Burkinabé' => 'Burkinabé',
        'Guinéenne' => 'Guinéenne',
        'Mauritanienne' => 'Mauritanienne',
        'Gambienne' => 'Gambienne',
        'Bissau-guinéenne' => 'Bissau-guinéenne',
        'Cap-verdienne' => 'Cap-verdienne',
        'Algérienne' => 'Algérienne',
        'Tunisienne' => 'Tunisienne',
        'Libyenne' => 'Libyenne',
        'Égyptienne' => 'Égyptienne',
        'Nigériane' => 'Nigériane',
        'Ghanéenne' => 'Ghanéenne',
        'Togolaise' => 'Togolaise',
        'Béninoise' => 'Béninoise',
        'Nigérienne' => 'Nigérienne',
        'Tchadienne' => 'Tchadienne',
        'Camerounaise' => 'Camerounaise',
        'Centrafricaine' => 'Centrafricaine',
        'Gabonaise' => 'Gabonaise',
        'Congolaise' => 'Congolaise',
        'Sud-africaine' => 'Sud-africaine',
        'Kényane' => 'Kényane',
        'Éthiopienne' => 'Éthiopienne',
        'Autre' => 'Autre'
    ];

    $fieldId = $id ?? $name;
    $isRequired = $required ? 'required' : '';
    $hasError = $errors->has($name) ? 'is-invalid' : '';
@endphp

@if($floating)
    <div class="form-floating form-floating-outline">
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="form-select nationality-select {{ $class }} {{ $hasError }}"
            {{ $isRequired }}
            data-placeholder="{{ $placeholder }}"
        >
            <option value="">{{ $placeholder }}</option>
            @foreach($nationalities as $key => $nationality)
                <option value="{{ $nationality }}" {{ $value == $nationality ? 'selected' : '' }}>
                    {{ $nationality }}
                </option>
            @endforeach
        </select>
        <label for="{{ $fieldId }}">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@else
    <div class="mb-3">
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="form-select nationality-select {{ $class }} {{ $hasError }}"
            {{ $isRequired }}
            data-placeholder="{{ $placeholder }}"
        >
            <option value="">{{ $placeholder }}</option>
            @foreach($nationalities as $key => $nationality)
                <option value="{{ $nationality }}" {{ $value == $nationality ? 'selected' : '' }}>
                    {{ $nationality }}
                </option>
            @endforeach
        </select>
        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for nationality selects with Materio template compatibility
    $('.nationality-select').select2({
        placeholder: function() {
            return $(this).data('placeholder');
        },
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Aucune nationalité trouvée";
            },
            searching: function() {
                return "Recherche en cours...";
            }
        }
    });
});
</script>
@endpush
