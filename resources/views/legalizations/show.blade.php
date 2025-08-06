@extends('layouts/contentNavbarLayout')

@section('title', __('Détails de la Légalisation'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête avec Actions -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            <i class="bx bx-file-blank me-2"></i>{{ __('Légalisation') }}
            <span class="badge bg-primary ms-2">{{ $legalization->application_number }}</span>
          </h5>
          <small class="text-muted">{{ __('Créée le') }} {{ $legalization->created_at->format('d/m/Y à H:i') }}</small>
        </div>
        <div class="d-flex gap-2">
          @can('legalization.edit')
          <a href="{{ route('legalizations.edit', $legalization) }}" class="btn btn-outline-primary btn-sm">
            <i class="bx bx-edit-alt me-1"></i>{{ __('Modifier') }}
          </a>
          @endcan
          <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Retour') }}
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Colonne Gauche -->
      <div class="col-lg-8">
        <!-- Statut et Workflow -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-trending-up me-2"></i>{{ __('Statut et Workflow') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">{{ __('Statut Actuel') }}</label>
                <div>
                  <span class="badge bg-{{ $legalization->status_color }} fs-6">
                    <i class="bx bx-{{ $legalization->status == 'completed' ? 'check-circle' : ($legalization->status == 'rejected' ? 'x-circle' : 'time-five') }} me-1"></i>
                    {{ $legalization->status_display }}
                  </span>
                  @if($legalization->is_urgent)
                  <span class="badge bg-danger ms-2">
                    <i class="bx bx-time me-1"></i>{{ __('URGENT') }}
                  </span>
                  @endif
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ __('Progression') }}</label>
                <div class="progress mt-1" style="height: 8px;">
                  @php
                    $progress = match($legalization->status) {
                      'draft' => 10,
                      'submitted' => 25,
                      'document_received' => 40,
                      'under_review' => 55,
                      'translation_in_progress' => 70,
                      'ready_for_legalization' => 85,
                      'legalized' => 95,
                      'ready_for_collection' => 98,
                      'completed' => 100,
                      'rejected', 'cancelled' => 0,
                      default => 0
                    };
                  @endphp
                  <div class="progress-bar bg-{{ $legalization->status_color }}" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">{{ $progress }}% {{ __('complété') }}</small>
              </div>
            </div>

            @if($legalization->is_urgent && $legalization->urgency_reason)
            <div class="alert alert-warning" role="alert">
              <h6 class="alert-heading">
                <i class="bx bx-error-circle me-2"></i>{{ __('Demande Urgente') }}
              </h6>
              <p class="mb-0">{{ $legalization->urgency_reason }}</p>
            </div>
            @endif

            <!-- Actions Workflow -->
            @if(!in_array($legalization->status, ['completed', 'cancelled', 'rejected']))
            <div class="d-flex gap-2 flex-wrap">
              @if($legalization->status == 'submitted' && auth()->user()->can('legalization.receive'))
              <button type="button" class="btn btn-sm btn-outline-info" onclick="receiveDocument({{ $legalization->id }})">
                <i class="bx bx-download me-1"></i>{{ __('Recevoir Document') }}
              </button>
              @endif

              @if($legalization->status == 'document_received' && auth()->user()->can('legalization.review'))
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="startReview({{ $legalization->id }})">
                <i class="bx bx-search-alt me-1"></i>{{ __('Commencer Examen') }}
              </button>
              @endif

              @if($legalization->status == 'ready_for_legalization' && auth()->user()->can('legalization.legalize'))
              <button type="button" class="btn btn-sm btn-outline-success" onclick="legalize({{ $legalization->id }})">
                <i class="bx bx-check-circle me-1"></i>{{ __('Légaliser') }}
              </button>
              @endif

              @if(in_array($legalization->status, ['submitted', 'document_received', 'under_review']) && auth()->user()->can('legalization.reject'))
              <button type="button" class="btn btn-sm btn-outline-danger" onclick="reject({{ $legalization->id }})">
                <i class="bx bx-x-circle me-1"></i>{{ __('Rejeter') }}
              </button>
              @endif
            </div>
            @endif
          </div>
        </div>

        <!-- Informations du Demandeur -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-user me-2"></i>{{ __('Informations du Demandeur') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Nom Complet') }}</label>
                <p class="mb-0 fw-medium">{{ $legalization->applicant_name ?: __('Non renseigné') }}</p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Email') }}</label>
                <p class="mb-0">
                  @if($legalization->applicant_email)
                  <a href="mailto:{{ $legalization->applicant_email }}" class="text-decoration-none">
                    <i class="bx bx-envelope me-1"></i>{{ $legalization->applicant_email }}
                  </a>
                  @else
                  {{ __('Non renseigné') }}
                  @endif
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Téléphone') }}</label>
                <p class="mb-0">
                  @if($legalization->applicant_phone)
                  <a href="tel:{{ $legalization->applicant_phone }}" class="text-decoration-none">
                    <i class="bx bx-phone me-1"></i>{{ $legalization->applicant_phone }}
                  </a>
                  @else
                  {{ __('Non renseigné') }}
                  @endif
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Nationalité') }}</label>
                <p class="mb-0">{{ $legalization->applicant_nationality ?: __('Non renseignée') }}</p>
              </div>
              @if($legalization->applicant_address)
              <div class="col-12">
                <label class="form-label text-muted">{{ __('Adresse') }}</label>
                <p class="mb-0">{{ $legalization->applicant_address }}</p>
              </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Détails du Document -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-file me-2"></i>{{ __('Détails du Document') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Type de Légalisation') }}</label>
                <p class="mb-0">
                  <span class="badge bg-info">
                    {{ $legalization->legalization_type_display }}
                  </span>
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Catégorie') }}</label>
                <p class="mb-0">
                  <span class="badge bg-secondary">
                    {{ $legalization->document_category_display }}
                  </span>
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Pays de Destination') }}</label>
                <p class="mb-0">{{ $legalization->destination_country ?: __('Non renseigné') }}</p>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label text-muted">{{ __('Langue du Document') }}</label>
                <p class="mb-0">{{ $legalization->document_language_display ?: __('Non renseignée') }}</p>
              </div>
              @if($legalization->document_description)
              <div class="col-12">
                <label class="form-label text-muted">{{ __('Description') }}</label>
                <p class="mb-0">{{ $legalization->document_description }}</p>
              </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Notes et Observations -->
        @if($legalization->internal_notes || $legalization->rejection_reason)
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-note me-2"></i>{{ __('Notes et Observations') }}
            </h6>
          </div>
          <div class="card-body">
            @if($legalization->internal_notes)
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('Notes Internes') }}</label>
              <div class="p-3 bg-light rounded">
                <p class="mb-0">{{ $legalization->internal_notes }}</p>
              </div>
            </div>
            @endif

            @if($legalization->rejection_reason)
            <div class="alert alert-danger" role="alert">
              <h6 class="alert-heading">
                <i class="bx bx-x-circle me-2"></i>{{ __('Motif de Rejet') }}
              </h6>
              <p class="mb-0">{{ $legalization->rejection_reason }}</p>
            </div>
            @endif
          </div>
        </div>
        @endif
      </div>

      <!-- Colonne Droite -->
      <div class="col-lg-4">
        <!-- Informations Financières -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-euro me-2"></i>{{ __('Informations Financières') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="row text-center mb-3">
              <div class="col-6">
                <div class="border-end">
                  <h4 class="mb-1 text-primary">{{ number_format($legalization->base_fee, 2) }}€</h4>
                  <small class="text-muted">{{ __('Frais de Base') }}</small>
                </div>
              </div>
              <div class="col-6">
                <h4 class="mb-1 text-warning">{{ number_format($legalization->urgency_fee, 2) }}€</h4>
                <small class="text-muted">{{ __('Frais d\'Urgence') }}</small>
              </div>
            </div>
            
            <div class="text-center mb-3">
              <h3 class="mb-1 text-success">{{ number_format($legalization->total_amount, 2) }}€</h3>
              <small class="text-muted">{{ __('Montant Total') }}</small>
            </div>

            <div class="row">
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Statut de Paiement') }}</label>
                <div>
                  @php
                    $paymentColor = match($legalization->payment_status) {
                      'paid' => 'success',
                      'pending' => 'warning',
                      'refunded' => 'info',
                      default => 'secondary'
                    };
                  @endphp
                  <span class="badge bg-{{ $paymentColor }}">
                    {{ $legalization->payment_status_display }}
                  </span>
                </div>
              </div>
              @if($legalization->payment_method)
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Méthode de Paiement') }}</label>
                <p class="mb-0">{{ $legalization->payment_method_display }}</p>
              </div>
              @endif
              @if($legalization->payment_date)
              <div class="col-12">
                <label class="form-label text-muted">{{ __('Date de Paiement') }}</label>
                <p class="mb-0">{{ $legalization->payment_date->format('d/m/Y H:i') }}</p>
              </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Dates Importantes -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-calendar me-2"></i>{{ __('Dates Importantes') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-point timeline-point-primary"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Création') }}</h6>
                    <small class="text-muted">{{ $legalization->created_at->format('d/m/Y H:i') }}</small>
                  </div>
                </div>
              </div>

              @if($legalization->submitted_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-info"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Soumission') }}</h6>
                    <small class="text-muted">{{ $legalization->submitted_at->format('d/m/Y H:i') }}</small>
                  </div>
                </div>
              </div>
              @endif

              @if($legalization->document_received_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-warning"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Document Reçu') }}</h6>
                    <small class="text-muted">{{ $legalization->document_received_at->format('d/m/Y H:i') }}</small>
                  </div>
                </div>
              </div>
              @endif

              @if($legalization->legalized_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-success"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Légalisé') }}</h6>
                    <small class="text-muted">{{ $legalization->legalized_at->format('d/m/Y H:i') }}</small>
                  </div>
                </div>
              </div>
              @endif

              @if($legalization->completed_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-success"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Finalisé') }}</h6>
                    <small class="text-muted">{{ $legalization->completed_at->format('d/m/Y H:i') }}</small>
                  </div>
                </div>
              </div>
              @endif

              @if($legalization->expected_completion_date)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-secondary"></div>
                <div class="timeline-event">
                  <div class="timeline-header mb-1">
                    <h6 class="mb-0">{{ __('Achèvement Prévu') }}</h6>
                    <small class="text-muted">{{ $legalization->expected_completion_date->format('d/m/Y') }}</small>
                  </div>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Informations Système -->
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-info-circle me-2"></i>{{ __('Informations Système') }}
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Poste Consulaire') }}</label>
                <p class="mb-0">{{ $legalization->consularPost->name ?? __('Non assigné') }}</p>
              </div>
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Département') }}</label>
                <p class="mb-0">{{ $legalization->department->name ?? __('Non assigné') }}</p>
              </div>
              @if($legalization->assignedTo)
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Assigné à') }}</label>
                <p class="mb-0">{{ $legalization->assignedTo->name }}</p>
              </div>
              @endif
              <div class="col-12 mb-2">
                <label class="form-label text-muted">{{ __('Créé par') }}</label>
                <p class="mb-0">{{ $legalization->createdBy->name ?? __('Système') }}</p>
              </div>
              <div class="col-12">
                <label class="form-label text-muted">{{ __('Dernière Modification') }}</label>
                <p class="mb-0">{{ $legalization->updated_at->format('d/m/Y H:i') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals pour Actions Workflow -->
@include('legalizations.partials.modals')
@endsection

@section('page-script')
<script>
// Fonctions pour les actions workflow
function receiveDocument(id) {
    Swal.fire({
        title: '{{ __("Recevoir le Document") }}',
        text: '{{ __("Confirmez-vous la réception du document ?") }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '{{ __("Oui, recevoir") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/receive-document`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function startReview(id) {
    Swal.fire({
        title: '{{ __("Commencer l\'Examen") }}',
        input: 'textarea',
        inputLabel: '{{ __("Notes d\'examen (optionnel)") }}',
        inputPlaceholder: '{{ __("Ajoutez vos observations...") }}',
        showCancelButton: true,
        confirmButtonText: '{{ __("Commencer") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#007bff'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/start-review`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    notes: result.value || ''
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function legalize(id) {
    Swal.fire({
        title: '{{ __("Légaliser le Document") }}',
        text: '{{ __("Confirmez-vous la légalisation de ce document ?") }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '{{ __("Oui, légaliser") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/legalize`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function reject(id) {
    Swal.fire({
        title: '{{ __("Rejeter la Demande") }}',
        input: 'textarea',
        inputLabel: '{{ __("Motif du rejet") }}',
        inputPlaceholder: '{{ __("Expliquez pourquoi cette demande est rejetée...") }}',
        inputValidator: (value) => {
            if (!value) {
                return '{{ __("Le motif du rejet est obligatoire") }}';
            }
        },
        showCancelButton: true,
        confirmButtonText: '{{ __("Rejeter") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reason: result.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}
</script>
@endsection
