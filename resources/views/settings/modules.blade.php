@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration des Modules')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            <i class="bx bx-grid-alt me-2"></i>{{ __('Configuration des Modules SIGESC') }}
          </h5>
          <small class="text-muted">{{ __('Activation et paramétrage des services consulaires') }}</small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Retour aux Paramètres') }}
          </a>
        </div>
      </div>
    </div>

    <!-- Navigation Settings -->
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.index') }}">
          <i class="bx bx-cog me-1"></i>{{ __('Général') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="{{ route('settings.modules') }}">
          <i class="bx bx-grid-alt me-1"></i>{{ __('Modules') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.workflows') }}">
          <i class="bx bx-git-branch me-1"></i>{{ __('Workflows') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.documents') }}">
          <i class="bx bx-file me-1"></i>{{ __('Documents') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.permissions') }}">
          <i class="bx bx-shield me-1"></i>{{ __('Permissions') }}
        </a>
      </li>
    </ul>

    <form id="modulesForm" method="POST" action="{{ route('settings.modules.update') }}">
      @csrf

      <!-- Modules Existants -->
      <div class="row mb-4">
        <div class="col-12">
          <h6 class="text-primary mb-3">
            <i class="bx bx-check-circle me-2"></i>{{ __('Modules Opérationnels') }}
          </h6>
        </div>

        @foreach(['consular_cards', 'civil_status', 'visas', 'legalization'] as $moduleKey)
        @php $module = $modules[$moduleKey] @endphp
        <div class="col-lg-6 col-md-12 mb-4">
          <div class="card h-100 {{ $module['enabled'] ? 'border-success' : 'border-secondary' }}">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="mb-0">
                <i class="bx {{ $moduleKey == 'consular_cards' ? 'bx-id-card' : ($moduleKey == 'civil_status' ? 'bx-user-check' : ($moduleKey == 'visas' ? 'bx-passport' : 'bx-file-blank')) }} me-2"></i>
                {{ $module['name'] }}
              </h6>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="module_{{ $moduleKey }}_enabled" 
                       id="module_{{ $moduleKey }}_enabled" value="1" {{ $module['enabled'] ? 'checked' : '' }}>
                <label class="form-check-label" for="module_{{ $moduleKey }}_enabled">
                  {{ $module['enabled'] ? __('Activé') : __('Désactivé') }}
                </label>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label">{{ __('Numérotation Automatique') }}</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="{{ $moduleKey }}_auto_numbering" 
                           id="{{ $moduleKey }}_auto_numbering" value="1" {{ $module['auto_numbering'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="{{ $moduleKey }}_auto_numbering">
                      {{ __('Générer automatiquement les numéros') }}
                    </label>
                  </div>
                </div>

                @if($moduleKey == 'consular_cards')
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="consular_cards_validity_years">{{ __('Validité (années)') }}</label>
                  <input type="number" class="form-control" id="consular_cards_validity_years" 
                         name="consular_cards_validity_years" value="{{ $module['validity_years'] }}" min="1" max="20">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="consular_cards_renewal_period">{{ __('Période de Renouvellement (jours)') }}</label>
                  <input type="number" class="form-control" id="consular_cards_renewal_period" 
                         name="consular_cards_renewal_period" value="{{ $module['renewal_period_days'] }}" min="30" max="365">
                </div>
                @endif

                @if($moduleKey == 'civil_status')
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="civil_status_require_witnesses" 
                           id="civil_status_require_witnesses" value="1" {{ $module['require_witnesses'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="civil_status_require_witnesses">
                      {{ __('Témoins Obligatoires') }}
                    </label>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="civil_status_multilingual" 
                           id="civil_status_multilingual" value="1" {{ $module['multilingual_certificates'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="civil_status_multilingual">
                      {{ __('Certificats Multilingues') }}
                    </label>
                  </div>
                </div>
                @endif

                @if($moduleKey == 'visas')
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="visas_interview_required" 
                           id="visas_interview_required" value="1" {{ $module['interview_required'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="visas_interview_required">
                      {{ __('Entretien Obligatoire') }}
                    </label>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="visas_processing_days">{{ __('Délai de Traitement (jours)') }}</label>
                  <input type="number" class="form-control" id="visas_processing_days" 
                         name="visas_processing_days" value="{{ $module['processing_days'] }}" min="1" max="90">
                </div>
                @endif

                @if($moduleKey == 'legalization')
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="legalization_urgency_multiplier">{{ __('Multiplicateur Urgence') }}</label>
                  <input type="number" step="0.1" class="form-control" id="legalization_urgency_multiplier" 
                         name="legalization_urgency_multiplier" value="{{ $module['urgency_fee_multiplier'] }}" min="1.0" max="5.0">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="legalization_processing_days">{{ __('Délai de Traitement (jours)') }}</label>
                  <input type="number" class="form-control" id="legalization_processing_days" 
                         name="legalization_processing_days" value="{{ $module['processing_days'] }}" min="1" max="60">
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Nouveaux Modules -->
      <div class="row mb-4">
        <div class="col-12">
          <h6 class="text-warning mb-3">
            <i class="bx bx-plus-circle me-2"></i>{{ __('Nouveaux Modules SIGESC') }}
          </h6>
        </div>

        @foreach(['certificates', 'social_affairs'] as $moduleKey)
        @php $module = $modules[$moduleKey] @endphp
        <div class="col-lg-6 col-md-12 mb-4">
          <div class="card h-100 {{ $module['enabled'] ? 'border-warning' : 'border-light' }}">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="mb-0">
                <i class="bx {{ $moduleKey == 'certificates' ? 'bx-certification' : 'bx-heart' }} me-2"></i>
                {{ $module['name'] }}
                <span class="badge bg-warning ms-2">{{ __('Nouveau') }}</span>
              </h6>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="module_{{ $moduleKey }}_enabled" 
                       id="module_{{ $moduleKey }}_enabled" value="1" {{ $module['enabled'] ? 'checked' : '' }}>
                <label class="form-check-label" for="module_{{ $moduleKey }}_enabled">
                  {{ $module['enabled'] ? __('Activé') : __('Désactivé') }}
                </label>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label">{{ __('Numérotation Automatique') }}</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="{{ $moduleKey }}_auto_numbering" 
                           id="{{ $moduleKey }}_auto_numbering" value="1" {{ $module['auto_numbering'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="{{ $moduleKey }}_auto_numbering">
                      {{ __('Générer automatiquement les numéros') }}
                    </label>
                  </div>
                </div>

                @if($moduleKey == 'certificates')
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="certificates_electronic_signature" 
                           id="certificates_electronic_signature" value="1" {{ $module['electronic_signature'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="certificates_electronic_signature">
                      {{ __('Signature Électronique') }}
                    </label>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="certificates_validity_months">{{ __('Validité (mois)') }}</label>
                  <input type="number" class="form-control" id="certificates_validity_months" 
                         name="certificates_validity_months" value="{{ $module['validity_months'] }}" min="1" max="24">
                </div>
                @endif

                @if($moduleKey == 'social_affairs')
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="social_affairs_emergency_contact" 
                           id="social_affairs_emergency_contact" value="1" {{ $module['emergency_contact_required'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="social_affairs_emergency_contact">
                      {{ __('Contact d\'Urgence Obligatoire') }}
                    </label>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="social_affairs_auto_assign" 
                           id="social_affairs_auto_assign" value="1" {{ $module['auto_assign_agent'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="social_affairs_auto_assign">
                      {{ __('Assignation Automatique') }}
                    </label>
                  </div>
                </div>
                <div class="col-12 mb-3">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="social_affairs_priority" 
                           id="social_affairs_priority" value="1" {{ $module['priority_processing'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="social_affairs_priority">
                      {{ __('Traitement Prioritaire') }}
                    </label>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Actions -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">{{ __('Enregistrer la Configuration') }}</h6>
                  <small class="text-muted">{{ __('Les modifications seront appliquées immédiatement') }}</small>
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-warning" onclick="resetToDefaults()">
                    <i class="bx bx-refresh me-1"></i>{{ __('Réinitialiser') }}
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>{{ __('Enregistrer') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du formulaire
    const form = document.getElementById('modulesForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            // Ajouter les checkboxes non cochées avec la valeur 0
            const checkboxes = form.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                if (!checkbox.checked) {
                    formData.append(checkbox.name, '0');
                }
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: '{{ __("OK") }}'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: '{{ __("Erreur") }}',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: '{{ __("OK") }}'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: '{{ __("Erreur") }}',
                    text: '{{ __("Une erreur est survenue lors de la sauvegarde") }}',
                    icon: 'error',
                    confirmButtonText: '{{ __("OK") }}'
                });
            });
        });
    }

    // Gestion des switches de modules
    const moduleToggles = document.querySelectorAll('input[id^="module_"][id$="_enabled"]');
    moduleToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const label = this.nextElementSibling;
            label.textContent = this.checked ? '{{ __("Activé") }}' : '{{ __("Désactivé") }}';
            
            // Mettre à jour la couleur de la carte
            const card = this.closest('.card');
            if (this.checked) {
                card.classList.remove('border-secondary', 'border-light');
                card.classList.add('border-success');
            } else {
                card.classList.remove('border-success', 'border-warning');
                card.classList.add('border-secondary');
            }
        });
    });
});

function resetToDefaults() {
    Swal.fire({
        title: '{{ __("Réinitialiser les Paramètres") }}',
        text: '{{ __("Êtes-vous sûr de vouloir réinitialiser tous les paramètres par défaut ?") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("Oui, réinitialiser") }}',
        cancelButtonText: '{{ __("Annuler") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Réinitialiser les valeurs par défaut
            document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                const defaultValue = checkbox.dataset.default === '1';
                checkbox.checked = defaultValue;
                
                const label = checkbox.nextElementSibling;
                if (label && label.classList.contains('form-check-label')) {
                    label.textContent = defaultValue ? '{{ __("Activé") }}' : '{{ __("Désactivé") }}';
                }
            });
            
            document.querySelectorAll('input[type="number"]').forEach(input => {
                if (input.dataset.default) {
                    input.value = input.dataset.default;
                }
            });
            
            Swal.fire({
                title: '{{ __("Réinitialisé") }}',
                text: '{{ __("Les paramètres ont été réinitialisés. N\'oubliez pas de sauvegarder.") }}',
                icon: 'success',
                confirmButtonText: '{{ __("OK") }}'
            });
        }
    });
}
</script>
@endsection
