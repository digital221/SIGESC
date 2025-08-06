@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration des Workflows')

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
            <i class="bx bx-git-branch me-2"></i>{{ __('Configuration des Workflows') }}
          </h5>
          <small class="text-muted">{{ __('Paramétrage des processus métier et transitions d\'état') }}</small>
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
        <a class="nav-link" href="{{ route('settings.modules') }}">
          <i class="bx bx-grid-alt me-1"></i>{{ __('Modules') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="{{ route('settings.workflows') }}">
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

    <form id="workflowsForm" method="POST" action="{{ route('settings.workflows.update') }}">
      @csrf

      @foreach($workflows as $workflowKey => $workflow)
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx {{ $workflowKey == 'consular_cards' ? 'bx-id-card' : ($workflowKey == 'visas' ? 'bx-passport' : 'bx-file-blank') }} me-2"></i>
            {{ __('Workflow') }} {{ $workflow['name'] }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="text-muted mb-3">{{ __('Étapes du Processus') }}</h6>
              <div class="workflow-steps d-flex flex-wrap gap-2 mb-3">
                @foreach($workflow['steps'] as $index => $step)
                <div class="step-item d-flex align-items-center">
                  <span class="badge bg-primary step-badge">{{ $index + 1 }}</span>
                  <span class="step-name ms-2">{{ __(ucfirst(str_replace('_', ' ', $step))) }}</span>
                  @if($index < count($workflow['steps']) - 1)
                  <i class="bx bx-right-arrow-alt ms-2 text-muted"></i>
                  @endif
                </div>
                @endforeach
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="workflow_{{ $workflowKey }}_auto_transitions" 
                       id="workflow_{{ $workflowKey }}_auto_transitions" 
                       value="1" {{ $workflow['auto_transitions'] ? 'checked' : '' }}>
                <label class="form-check-label" for="workflow_{{ $workflowKey }}_auto_transitions">
                  {{ __('Transitions Automatiques') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Passer automatiquement à l\'étape suivante quand possible') }}</small>
            </div>

            <div class="col-md-4 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="workflow_{{ $workflowKey }}_notifications" 
                       id="workflow_{{ $workflowKey }}_notifications" 
                       value="1" {{ $workflow['notification_enabled'] ? 'checked' : '' }}>
                <label class="form-check-label" for="workflow_{{ $workflowKey }}_notifications">
                  {{ __('Notifications Activées') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Envoyer des notifications à chaque changement d\'état') }}</small>
            </div>

            @if($workflowKey == 'consular_cards')
            <div class="col-md-4 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="workflow_cards_approval_required" 
                       id="workflow_cards_approval_required" 
                       value="1" {{ $workflow['approval_required'] ? 'checked' : '' }}>
                <label class="form-check-label" for="workflow_cards_approval_required">
                  {{ __('Approbation Obligatoire') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Nécessite une approbation avant impression') }}</small>
            </div>
            @endif

            @if($workflowKey == 'visas')
            <div class="col-md-4 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="workflow_visas_interview_required" 
                       id="workflow_visas_interview_required" 
                       value="1" {{ $workflow['interview_required'] ? 'checked' : '' }}>
                <label class="form-check-label" for="workflow_visas_interview_required">
                  {{ __('Entretien Obligatoire') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Planifier un entretien avant approbation') }}</small>
            </div>
            @endif

            @if($workflowKey == 'legalization')
            <div class="col-md-4 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="workflow_legalization_translation_required" 
                       id="workflow_legalization_translation_required" 
                       value="1" {{ $workflow['translation_required'] ? 'checked' : '' }}>
                <label class="form-check-label" for="workflow_legalization_translation_required">
                  {{ __('Traduction Obligatoire') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Étape de traduction systématique') }}</small>
            </div>
            @endif
          </div>

          <!-- Configuration Avancée -->
          <div class="row">
            <div class="col-12">
              <div class="accordion" id="accordion{{ ucfirst($workflowKey) }}">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading{{ ucfirst($workflowKey) }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#collapse{{ ucfirst($workflowKey) }}" aria-expanded="false" 
                            aria-controls="collapse{{ ucfirst($workflowKey) }}">
                      <i class="bx bx-cog me-2"></i>{{ __('Configuration Avancée') }}
                    </button>
                  </h2>
                  <div id="collapse{{ ucfirst($workflowKey) }}" class="accordion-collapse collapse" 
                       aria-labelledby="heading{{ ucfirst($workflowKey) }}" data-bs-parent="#accordion{{ ucfirst($workflowKey) }}">
                    <div class="accordion-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <label class="form-label">{{ __('Délai d\'Alerte (heures)') }}</label>
                          <input type="number" class="form-control" 
                                 name="workflow_{{ $workflowKey }}_alert_delay" 
                                 value="{{ old('workflow_' . $workflowKey . '_alert_delay', '24') }}" 
                                 min="1" max="168">
                          <small class="text-muted">{{ __('Alerte si aucune action après ce délai') }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label">{{ __('Escalade Automatique (heures)') }}</label>
                          <input type="number" class="form-control" 
                                 name="workflow_{{ $workflowKey }}_escalation_delay" 
                                 value="{{ old('workflow_' . $workflowKey . '_escalation_delay', '72') }}" 
                                 min="1" max="336">
                          <small class="text-muted">{{ __('Escalader au superviseur après ce délai') }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" 
                                   name="workflow_{{ $workflowKey }}_weekend_processing" 
                                   id="workflow_{{ $workflowKey }}_weekend_processing" value="1">
                            <label class="form-check-label" for="workflow_{{ $workflowKey }}_weekend_processing">
                              {{ __('Traitement Week-end') }}
                            </label>
                          </div>
                          <small class="text-muted">{{ __('Inclure les week-ends dans les délais') }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" 
                                   name="workflow_{{ $workflowKey }}_priority_queue" 
                                   id="workflow_{{ $workflowKey }}_priority_queue" value="1">
                            <label class="form-check-label" for="workflow_{{ $workflowKey }}_priority_queue">
                              {{ __('File de Priorité') }}
                            </label>
                          </div>
                          <small class="text-muted">{{ __('Traiter les demandes urgentes en priorité') }}</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach

      <!-- Paramètres Globaux -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-world me-2"></i>{{ __('Paramètres Globaux des Workflows') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Fuseau Horaire') }}</label>
              <select class="form-select select2" name="workflow_global_timezone">
                <option value="Europe/Paris" selected>Europe/Paris (UTC+1)</option>
                <option value="America/New_York">America/New_York (UTC-5)</option>
                <option value="Europe/Madrid">Europe/Madrid (UTC+1)</option>
                <option value="Europe/London">Europe/London (UTC+0)</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Heures Ouvrables Début') }}</label>
              <input type="time" class="form-control" name="workflow_global_start_time" value="08:00">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Heures Ouvrables Fin') }}</label>
              <input type="time" class="form-control" name="workflow_global_end_time" value="17:00">
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="workflow_global_email_notifications" 
                       id="workflow_global_email_notifications" value="1" checked>
                <label class="form-check-label" for="workflow_global_email_notifications">
                  {{ __('Notifications Email Globales') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Activer les notifications email pour tous les workflows') }}</small>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="workflow_global_audit_log" 
                       id="workflow_global_audit_log" value="1" checked>
                <label class="form-check-label" for="workflow_global_audit_log">
                  {{ __('Journal d\'Audit') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Enregistrer toutes les transitions dans le journal') }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">{{ __('Enregistrer la Configuration') }}</h6>
                  <small class="text-muted">{{ __('Les modifications seront appliquées à tous les nouveaux processus') }}</small>
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-info" onclick="previewWorkflows()">
                    <i class="bx bx-show me-1"></i>{{ __('Aperçu') }}
                  </button>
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
    // Initialiser Select2
    if (document.querySelector('.select2')) {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    }

    // Gestion du formulaire
    const form = document.getElementById('workflowsForm');
    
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
});

function previewWorkflows() {
    Swal.fire({
        title: '{{ __("Aperçu des Workflows") }}',
        html: `
            <div class="text-start">
                <h6>{{ __("Configuration Actuelle") }}</h6>
                <ul class="list-unstyled">
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Cartes Consulaires") }}: 7 étapes</li>
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Visas") }}: 7 étapes</li>
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Légalisation") }}: 9 étapes</li>
                </ul>
                <hr>
                <h6>{{ __("Notifications") }}</h6>
                <p class="text-muted small">{{ __("Les notifications seront envoyées à chaque transition selon la configuration.") }}</p>
            </div>
        `,
        icon: 'info',
        confirmButtonText: '{{ __("Fermer") }}'
    });
}

function resetToDefaults() {
    Swal.fire({
        title: '{{ __("Réinitialiser les Workflows") }}',
        text: '{{ __("Êtes-vous sûr de vouloir réinitialiser tous les workflows par défaut ?") }}',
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
                checkbox.checked = checkbox.dataset.default === '1';
            });
            
            document.querySelectorAll('input[type="number"]').forEach(input => {
                if (input.dataset.default) {
                    input.value = input.dataset.default;
                }
            });
            
            document.querySelectorAll('input[type="time"]').forEach(input => {
                if (input.name === 'workflow_global_start_time') input.value = '08:00';
                if (input.name === 'workflow_global_end_time') input.value = '17:00';
            });
            
            Swal.fire({
                title: '{{ __("Réinitialisé") }}',
                text: '{{ __("Les workflows ont été réinitialisés. N\'oubliez pas de sauvegarder.") }}',
                icon: 'success',
                confirmButtonText: '{{ __("OK") }}'
            });
        }
    });
}
</script>

<style>
.workflow-steps {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
}

.step-item {
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
    margin-bottom: 0.5rem;
}

.step-badge {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
}

.step-name {
    font-weight: 500;
    color: #495057;
}

@media (max-width: 768px) {
    .workflow-steps {
        flex-direction: column;
    }
    
    .step-item {
        width: 100%;
    }
}
</style>
@endsection
