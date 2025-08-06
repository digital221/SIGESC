@extends('layouts/contentLayoutMaster')

@section('title', 'Détails Électeur - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Gestion Élections / Électeurs /</span> {{ $voter->first_name }} {{ $voter->last_name }}
</h4>

<div class="row">
  <!-- Informations principales -->
  <div class="col-xl-4 col-lg-5 col-md-5">
    <div class="card mb-4">
      <div class="card-body">
        <div class="user-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <div class="avatar avatar-xl mb-3">
              <div class="avatar-initial bg-label-primary rounded-circle fs-2">
                {{ strtoupper(substr($voter->first_name, 0, 1) . substr($voter->last_name, 0, 1)) }}
              </div>
            </div>
            <div class="user-info text-center">
              <h4 class="mb-2">{{ $voter->first_name }} {{ $voter->last_name }}</h4>
              <span class="badge bg-label-secondary">{{ $voter->voter_id }}</span>
            </div>
          </div>
        </div>
        
        <div class="d-flex justify-content-around flex-wrap mt-4 pt-3 pb-4 border-bottom">
          <div class="d-flex align-items-start me-4 mt-3 gap-2">
            <span class="badge bg-label-primary p-2 rounded">
              <i class="mdi mdi-check mdi-20px"></i>
            </span>
            <div>
              <p class="mb-0 fw-semibold">Statut</p>
              @switch($voter->status)
                @case('active')
                  <span class="badge bg-label-success">Actif</span>
                  @break
                @case('pending')
                  <span class="badge bg-label-warning">En attente</span>
                  @break
                @case('suspended')
                  <span class="badge bg-label-secondary">Suspendu</span>
                  @break
                @case('rejected')
                  <span class="badge bg-label-danger">Rejeté</span>
                  @break
              @endswitch
            </div>
          </div>
          
          <div class="d-flex align-items-start mt-3 gap-2">
            <span class="badge bg-label-primary p-2 rounded">
              <i class="mdi mdi-calendar mdi-20px"></i>
            </span>
            <div>
              <p class="mb-0 fw-semibold">Inscrit le</p>
              <span>{{ $voter->created_at->format('d/m/Y') }}</span>
            </div>
          </div>
        </div>
        
        <p class="mt-4 small text-uppercase text-muted">Détails</p>
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-2">
              <span class="fw-semibold me-1">Email:</span>
              <span>{{ $voter->email }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-semibold me-1">Téléphone:</span>
              <span>{{ $voter->phone ?: 'Non renseigné' }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-semibold me-1">Nationalité:</span>
              <span>{{ $voter->nationality }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-semibold me-1">Date de naissance:</span>
              <span>{{ \Carbon\Carbon::parse($voter->date_of_birth)->format('d/m/Y') }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-semibold me-1">Lieu de naissance:</span>
              <span>{{ $voter->place_of_birth }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Actions rapides -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          @can('edit_voters')
          <a href="{{ route('elections.voters.edit', $voter) }}" class="btn btn-primary">
            <i class="mdi mdi-pencil-outline me-1"></i>
            Modifier
          </a>
          @endcan
          
          @if($voter->status === 'pending')
            @can('manage_voters')
            <button type="button" class="btn btn-success" onclick="approveVoter({{ $voter->id }})">
              <i class="mdi mdi-check-circle-outline me-1"></i>
              Approuver
            </button>
            <button type="button" class="btn btn-warning" onclick="rejectVoter({{ $voter->id }})">
              <i class="mdi mdi-cancel me-1"></i>
              Rejeter
            </button>
            @endcan
          @endif
          
          @if($voter->status === 'active')
            @can('manage_voters')
            <button type="button" class="btn btn-warning" onclick="suspendVoter({{ $voter->id }})">
              <i class="mdi mdi-pause-circle-outline me-1"></i>
              Suspendre
            </button>
            @endcan
          @endif
          
          @if($voter->status === 'suspended')
            @can('manage_voters')
            <button type="button" class="btn btn-success" onclick="activateVoter({{ $voter->id }})">
              <i class="mdi mdi-play-circle-outline me-1"></i>
              Réactiver
            </button>
            @endcan
          @endif
          
          @can('delete_voters')
          <button type="button" class="btn btn-outline-danger" onclick="deleteVoter({{ $voter->id }})">
            <i class="mdi mdi-delete-outline me-1"></i>
            Supprimer
          </button>
          @endcan
        </div>
      </div>
    </div>
  </div>

  <!-- Informations détaillées -->
  <div class="col-xl-8 col-lg-7 col-md-7">
    <!-- Adresse -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Adresse de résidence</h5>
        <i class="mdi mdi-map-marker mdi-24px text-muted"></i>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-12">
            <p class="mb-2"><strong>Adresse complète :</strong></p>
            <p class="text-muted">{{ $voter->address }}</p>
          </div>
          <div class="col-md-6">
            <p class="mb-1"><strong>Ville :</strong> {{ $voter->city }}</p>
          </div>
          <div class="col-md-6">
            <p class="mb-1"><strong>Pays :</strong> {{ $voter->country }}</p>
          </div>
          @if($voter->postal_code)
          <div class="col-md-6">
            <p class="mb-1"><strong>Code postal :</strong> {{ $voter->postal_code }}</p>
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Bureau de vote -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Affectation électorale</h5>
        <i class="mdi mdi-vote mdi-24px text-muted"></i>
      </div>
      <div class="card-body">
        @if($voter->votingStation)
        <div class="d-flex align-items-center mb-3">
          <div class="avatar avatar-sm me-3">
            <div class="avatar-initial bg-label-info rounded">
              <i class="mdi mdi-office-building mdi-20px"></i>
            </div>
          </div>
          <div>
            <h6 class="mb-0">{{ $voter->votingStation->name }}</h6>
            <small class="text-muted">{{ $voter->votingStation->address }}</small>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <p class="mb-1"><strong>Capacité :</strong> {{ $voter->votingStation->capacity }} électeurs</p>
          </div>
          <div class="col-md-6">
            <p class="mb-1"><strong>Statut :</strong> 
              <span class="badge bg-label-{{ $voter->votingStation->status === 'active' ? 'success' : 'warning' }}">
                {{ ucfirst($voter->votingStation->status) }}
              </span>
            </p>
          </div>
        </div>
        @else
        <div class="alert alert-warning">
          <i class="mdi mdi-alert-outline me-2"></i>
          Cet électeur n'est pas encore assigné à un bureau de vote.
        </div>
        @endif

        @if($voter->consularCard)
        <hr>
        <div class="d-flex align-items-center">
          <div class="avatar avatar-sm me-3">
            <div class="avatar-initial bg-label-primary rounded">
              <i class="mdi mdi-card-account-details mdi-20px"></i>
            </div>
          </div>
          <div>
            <h6 class="mb-0">Carte consulaire liée</h6>
            <small class="text-muted">{{ $voter->consularCard->card_number }}</small>
          </div>
        </div>
        @endif
      </div>
    </div>

    <!-- Documents -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Documents justificatifs</h5>
        <i class="mdi mdi-file-document mdi-24px text-muted"></i>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="border rounded p-3 mb-3">
              <div class="d-flex align-items-center mb-2">
                <i class="mdi mdi-card-account-details mdi-24px text-primary me-2"></i>
                <h6 class="mb-0">Pièce d'identité</h6>
              </div>
              @if($voter->identity_document_path)
              <a href="{{ Storage::url($voter->identity_document_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="mdi mdi-eye-outline me-1"></i>
                Voir le document
              </a>
              @else
              <span class="text-muted">Non fourni</span>
              @endif
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="border rounded p-3 mb-3">
              <div class="d-flex align-items-center mb-2">
                <i class="mdi mdi-home-account mdi-24px text-info me-2"></i>
                <h6 class="mb-0">Justificatif de domicile</h6>
              </div>
              @if($voter->proof_of_residence_path)
              <a href="{{ Storage::url($voter->proof_of_residence_path) }}" target="_blank" class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-eye-outline me-1"></i>
                Voir le document
              </a>
              @else
              <span class="text-muted">Non fourni</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Historique et notes -->
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Historique et notes</h5>
        <i class="mdi mdi-history mdi-24px text-muted"></i>
      </div>
      <div class="card-body">
        @if($voter->notes)
        <div class="alert alert-info">
          <strong>Notes :</strong><br>
          {{ $voter->notes }}
        </div>
        @endif

        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-point timeline-point-primary">
              <i class="mdi mdi-plus"></i>
            </div>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="timeline-title">Inscription</h6>
                <small class="text-muted">{{ $voter->created_at->format('d/m/Y H:i') }}</small>
              </div>
              <p class="mb-0">Électeur inscrit par {{ $voter->registeredBy->name ?? 'Système' }}</p>
            </div>
          </div>

          @if($voter->approved_at)
          <div class="timeline-item">
            <div class="timeline-point timeline-point-success">
              <i class="mdi mdi-check"></i>
            </div>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="timeline-title">Approbation</h6>
                <small class="text-muted">{{ \Carbon\Carbon::parse($voter->approved_at)->format('d/m/Y H:i') }}</small>
              </div>
              <p class="mb-0">Électeur approuvé par {{ $voter->approvedBy->name ?? 'Système' }}</p>
            </div>
          </div>
          @endif

          @if($voter->rejected_at)
          <div class="timeline-item">
            <div class="timeline-point timeline-point-danger">
              <i class="mdi mdi-cancel"></i>
            </div>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="timeline-title">Rejet</h6>
                <small class="text-muted">{{ \Carbon\Carbon::parse($voter->rejected_at)->format('d/m/Y H:i') }}</small>
              </div>
              <p class="mb-0">Électeur rejeté par {{ $voter->rejectedBy->name ?? 'Système' }}</p>
              @if($voter->rejection_reason)
              <p class="text-muted mb-0"><strong>Motif :</strong> {{ $voter->rejection_reason }}</p>
              @endif
            </div>
          </div>
          @endif

          @if($voter->suspended_at)
          <div class="timeline-item">
            <div class="timeline-point timeline-point-warning">
              <i class="mdi mdi-pause"></i>
            </div>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="timeline-title">Suspension</h6>
                <small class="text-muted">{{ \Carbon\Carbon::parse($voter->suspended_at)->format('d/m/Y H:i') }}</small>
              </div>
              <p class="mb-0">Électeur suspendu par {{ $voter->suspendedBy->name ?? 'Système' }}</p>
              @if($voter->suspension_reason)
              <p class="text-muted mb-0"><strong>Motif :</strong> {{ $voter->suspension_reason }}</p>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
// Fonctions d'actions (réutilisées depuis l'index)
function approveVoter(voterId) {
  Swal.fire({
    title: 'Approuver cet électeur ?',
    text: "L'électeur sera activé et pourra participer aux élections",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, approuver',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-success me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/approve`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Approuvé !',
              text: response.message,
              icon: 'success'
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de l\'approbation',
            icon: 'error'
          });
        }
      });
    }
  });
}

function rejectVoter(voterId) {
  Swal.fire({
    title: 'Rejeter cet électeur',
    input: 'textarea',
    inputLabel: 'Motif du rejet',
    inputPlaceholder: 'Expliquez pourquoi cette inscription est rejetée...',
    inputAttributes: {
      'aria-label': 'Motif du rejet'
    },
    showCancelButton: true,
    confirmButtonText: 'Rejeter',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-danger me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    inputValidator: (value) => {
      if (!value) {
        return 'Vous devez indiquer un motif de rejet'
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/reject`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          rejection_reason: result.value
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Rejeté !',
              text: response.message,
              icon: 'success'
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors du rejet',
            icon: 'error'
          });
        }
      });
    }
  });
}

function suspendVoter(voterId) {
  Swal.fire({
    title: 'Suspendre cet électeur',
    input: 'textarea',
    inputLabel: 'Motif de la suspension',
    inputPlaceholder: 'Expliquez pourquoi cet électeur est suspendu...',
    inputAttributes: {
      'aria-label': 'Motif de la suspension'
    },
    showCancelButton: true,
    confirmButtonText: 'Suspendre',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-warning me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false,
    inputValidator: (value) => {
      if (!value) {
        return 'Vous devez indiquer un motif de suspension'
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/suspend`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          suspension_reason: result.value
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Suspendu !',
              text: response.message,
              icon: 'success'
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de la suspension',
            icon: 'error'
          });
        }
      });
    }
  });
}

function activateVoter(voterId) {
  Swal.fire({
    title: 'Réactiver cet électeur ?',
    text: "L'électeur pourra à nouveau participer aux élections",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, réactiver',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-success me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}/activate`,
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Réactivé !',
              text: response.message,
              icon: 'success'
            }).then(() => {
              location.reload();
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de la réactivation',
            icon: 'error'
          });
        }
      });
    }
  });
}

function deleteVoter(voterId) {
  Swal.fire({
    title: 'Supprimer cet électeur ?',
    text: "Cette action est irréversible !",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      confirmButton: 'btn btn-danger me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: `/elections/voters/${voterId}`,
        type: 'DELETE',
        data: {
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: 'Supprimé !',
              text: response.message,
              icon: 'success'
            }).then(() => {
              window.location.href = '{{ route("elections.voters.index") }}';
            });
          }
        },
        error: function(xhr) {
          Swal.fire({
            title: 'Erreur',
            text: xhr.responseJSON?.message || 'Erreur lors de la suppression',
            icon: 'error'
          });
        }
      });
    }
  });
}
</script>
@endsection
