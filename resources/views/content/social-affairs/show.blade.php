@extends('layouts/contentNavbarLayout')

@section('title', 'Détails du Cas - Affaires Sociales - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold py-3 mb-2">
        <span class="text-muted fw-light">Affaires Sociales /</span> {{ $socialCase->case_number }}
      </h4>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-{{ $socialCase->status_color }} fs-6">{{ $socialCase->status_display }}</span>
        <span class="badge bg-{{ $socialCase->priority_color }}">{{ $socialCase->priority_display }}</span>
        @if($socialCase->is_confidential)
        <span class="badge bg-warning">
          <i class="mdi mdi-lock me-1"></i>Confidentiel
        </span>
        @endif
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('social-affairs.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-arrow-left me-1"></i> Retour
      </a>
      @can('edit_social_cases')
      <a href="{{ route('social-affairs.edit', $socialCase) }}" class="btn btn-outline-primary">
        <i class="mdi mdi-pencil me-1"></i> Modifier
      </a>
      @endcan
    </div>
  </div>

  <div class="row">
    <!-- Colonne principale -->
    <div class="col-lg-8">
      <!-- Informations du citoyen -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-outline me-2"></i>
            Informations du citoyen
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="d-flex align-items-center mb-3">
                <div class="avatar avatar-lg me-3">
                  <span class="avatar-initial rounded bg-label-primary">
                    {{ strtoupper(substr($socialCase->citizen->first_name, 0, 1)) }}{{ strtoupper(substr($socialCase->citizen->last_name, 0, 1)) }}
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $socialCase->citizen->first_name }} {{ $socialCase->citizen->last_name }}</h6>
                  <small class="text-muted">{{ $socialCase->citizen->email }}</small>
                </div>
              </div>
              
              <div class="mb-2">
                <small class="text-muted">Téléphone:</small>
                <div>{{ $socialCase->citizen->phone ?? 'Non renseigné' }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-2">
                <small class="text-muted">Nationalité:</small>
                <div>{{ $socialCase->citizen->nationality ?? 'Non renseignée' }}</div>
              </div>
              
              <div class="mb-2">
                <small class="text-muted">Adresse:</small>
                <div>{{ $socialCase->citizen->address ?? 'Non renseignée' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Détails du cas -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-information-outline me-2"></i>
            Détails du cas
          </h5>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <small class="text-muted">Type d'affaire:</small>
              <div class="fw-medium">{{ $socialCase->case_type_display }}</div>
            </div>
            <div class="col-md-6">
              <small class="text-muted">Poste consulaire:</small>
              <div class="fw-medium">{{ $socialCase->consularPost->name }}</div>
            </div>
          </div>
          
          <div class="mb-3">
            <small class="text-muted">Titre:</small>
            <h6 class="fw-medium">{{ $socialCase->title }}</h6>
          </div>
          
          <div class="mb-3">
            <small class="text-muted">Description:</small>
            <div class="mt-1">{!! $socialCase->description !!}</div>
          </div>
          
          @if($socialCase->circumstances)
          <div class="mb-3">
            <small class="text-muted">Circonstances:</small>
            <div class="mt-1">{{ $socialCase->circumstances }}</div>
          </div>
          @endif
          
          @if($socialCase->amount_requested)
          <div class="mb-3">
            <small class="text-muted">Montant demandé:</small>
            <div class="fw-medium text-primary">
              {{ number_format($socialCase->amount_requested, 2) }} {{ $socialCase->currency }}
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- Évaluation -->
      @if($socialCase->evaluation_notes || $socialCase->amount_approved || $socialCase->rejection_reason)
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-clipboard-check-outline me-2"></i>
            Évaluation et décision
          </h5>
        </div>
        <div class="card-body">
          @if($socialCase->evaluation_notes)
          <div class="mb-3">
            <small class="text-muted">Notes d'évaluation:</small>
            <div class="mt-1">{{ $socialCase->evaluation_notes }}</div>
          </div>
          @endif
          
          @if($socialCase->amount_approved)
          <div class="mb-3">
            <small class="text-muted">Montant approuvé:</small>
            <div class="fw-medium text-success">
              {{ number_format($socialCase->amount_approved, 2) }} {{ $socialCase->currency }}
            </div>
          </div>
          @endif
          
          @if($socialCase->rejection_reason)
          <div class="mb-3">
            <small class="text-muted">Raison du rejet:</small>
            <div class="mt-1 text-danger">{{ $socialCase->rejection_reason }}</div>
          </div>
          @endif
          
          @if($socialCase->decision_date)
          <div class="mb-3">
            <small class="text-muted">Date de décision:</small>
            <div class="fw-medium">{{ $socialCase->decision_date->format('d/m/Y H:i') }}</div>
          </div>
          @endif
        </div>
      </div>
      @endif
    </div>

    <!-- Colonne latérale -->
    <div class="col-lg-4">
      <!-- Informations générales -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">Informations générales</h6>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <small class="text-muted">Numéro de cas:</small>
            <div class="fw-medium">{{ $socialCase->case_number }}</div>
          </div>
          
          <div class="mb-3">
            <small class="text-muted">Créé le:</small>
            <div>{{ $socialCase->created_at->format('d/m/Y H:i') }}</div>
            <small class="text-muted">{{ $socialCase->created_at->diffForHumans() }}</small>
          </div>
          
          <div class="mb-3">
            <small class="text-muted">Jours d'ouverture:</small>
            <div class="fw-medium {{ $socialCase->is_overdue ? 'text-danger' : '' }}">
              {{ $socialCase->days_open }} jour(s)
            </div>
          </div>
          
          @if($socialCase->assignedTo)
          <div class="mb-3">
            <small class="text-muted">Assigné à:</small>
            <div class="d-flex align-items-center mt-1">
              <div class="avatar avatar-sm me-2">
                <span class="avatar-initial rounded-circle bg-label-primary">
                  {{ strtoupper(substr($socialCase->assignedTo->name, 0, 1)) }}
                </span>
              </div>
              <div>
                <div class="fw-medium">{{ $socialCase->assignedTo->name }}</div>
                <small class="text-muted">{{ $socialCase->assignedTo->email }}</small>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- Actions -->
      @can('manage_social_cases')
      <div class="card">
        <div class="card-header">
          <h6 class="card-title mb-0">Actions rapides</h6>
        </div>
        <div class="card-body">
          @if($socialCase->status == 'draft')
          <button class="btn btn-primary w-100 mb-2" onclick="submitCase()">
            <i class="mdi mdi-send me-1"></i> Soumettre
          </button>
          @endif
          
          @if($socialCase->status == 'submitted')
          <button class="btn btn-info w-100 mb-2" onclick="startReview()">
            <i class="mdi mdi-clipboard-search me-1"></i> Démarrer l'examen
          </button>
          @endif
          
          @if($socialCase->status == 'under_review')
          <button class="btn btn-success w-100 mb-2" onclick="approveCase()">
            <i class="mdi mdi-check-circle me-1"></i> Approuver
          </button>
          <button class="btn btn-danger w-100 mb-2" onclick="rejectCase()">
            <i class="mdi mdi-close-circle me-1"></i> Rejeter
          </button>
          @endif
          
          @if($socialCase->status == 'in_progress')
          <button class="btn btn-success w-100 mb-2" onclick="completeCase()">
            <i class="mdi mdi-check-all me-1"></i> Finaliser
          </button>
          @endif
        </div>
      </div>
      @endcan
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
function submitCase() {
  performAction('submit', 'Soumettre le cas ?', 'Le cas sera soumis pour examen.');
}

function startReview() {
  performAction('start-review', 'Démarrer l\'examen ?', 'Vous serez assigné à ce cas.');
}

function approveCase() {
  Swal.fire({
    title: 'Approuver le cas',
    html: `
      <div class="mb-3">
        <label class="form-label">Montant approuvé (optionnel)</label>
        <input type="number" class="form-control" id="amount_approved" step="0.01" min="0">
      </div>
      <div class="mb-3">
        <label class="form-label">Notes d'évaluation (optionnel)</label>
        <textarea class="form-control" id="evaluation_notes" rows="3"></textarea>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Approuver',
    cancelButtonText: 'Annuler',
    preConfirm: () => {
      return {
        amount_approved: document.getElementById('amount_approved').value,
        evaluation_notes: document.getElementById('evaluation_notes').value
      };
    }
  }).then((result) => {
    if (result.isConfirmed) {
      performActionWithData('approve', result.value);
    }
  });
}

function rejectCase() {
  Swal.fire({
    title: 'Rejeter le cas',
    html: `
      <div class="mb-3">
        <label class="form-label">Raison du rejet *</label>
        <textarea class="form-control" id="rejection_reason" rows="4" required></textarea>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Rejeter',
    cancelButtonText: 'Annuler',
    preConfirm: () => {
      const reason = document.getElementById('rejection_reason').value;
      if (!reason.trim()) {
        Swal.showValidationMessage('La raison du rejet est obligatoire');
        return false;
      }
      return { rejection_reason: reason };
    }
  }).then((result) => {
    if (result.isConfirmed) {
      performActionWithData('reject', result.value);
    }
  });
}

function completeCase() {
  Swal.fire({
    title: 'Finaliser le cas',
    html: `
      <div class="mb-3">
        <label class="form-label">Action entreprise *</label>
        <textarea class="form-control" id="action_taken" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Notes de résolution (optionnel)</label>
        <textarea class="form-control" id="resolution_notes" rows="3"></textarea>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Finaliser',
    cancelButtonText: 'Annuler',
    preConfirm: () => {
      const actionTaken = document.getElementById('action_taken').value;
      if (!actionTaken.trim()) {
        Swal.showValidationMessage('L\'action entreprise est obligatoire');
        return false;
      }
      return {
        action_taken: actionTaken,
        resolution_notes: document.getElementById('resolution_notes').value
      };
    }
  }).then((result) => {
    if (result.isConfirmed) {
      performActionWithData('complete', result.value);
    }
  });
}

function performAction(action, title, text) {
  Swal.fire({
    title: title,
    text: text,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Confirmer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      performActionWithData(action, {});
    }
  });
}

function performActionWithData(action, data) {
  $.ajax({
    url: `/social-affairs/{{ $socialCase->id }}/${action}`,
    type: 'POST',
    data: data,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function(response) {
      Swal.fire('Succès !', response.message, 'success');
      setTimeout(() => window.location.reload(), 1500);
    },
    error: function(xhr) {
      Swal.fire('Erreur !', xhr.responseJSON?.error || 'Erreur lors de l\'action', 'error');
    }
  });
}
</script>
@endsection
