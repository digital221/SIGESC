@extends('layouts/contentNavbarLayout')

@section('title', 'Demandes de Visas - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="py-3 mb-0">
      <span class="text-muted fw-light">SIGESC /</span> Demandes de Visas
    </h4>
    <div>
      <a href="{{ route('visas.create') }}" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Nouvelle Demande
      </a>
    </div>
  </div>

  <!-- Statistiques -->
  <div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-file text-primary" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total</span>
          <h3 class="card-title mb-2">{{ $stats['total'] }}</h3>
          <small class="text-muted">Demandes totales</small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-time text-warning" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En attente</span>
          <h3 class="card-title mb-2">{{ $stats['pending'] }}</h3>
          <small class="text-muted">À traiter</small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-check text-success" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Approuvées</span>
          <h3 class="card-title mb-2">{{ $stats['approved'] }}</h3>
          <small class="text-muted">Visas émis</small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-x text-danger" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Rejetées</span>
          <h3 class="card-title mb-2">{{ $stats['rejected'] }}</h3>
          <small class="text-muted">Demandes refusées</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques par type -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <h5 class="card-header">Répartition par Type de Visa</h5>
        <div class="card-body">
          <div class="row">
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-info">
                    <i class="bx bx-map"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['tourist'] }}</h6>
                  <small class="text-muted">Tourisme</small>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-primary">
                    <i class="bx bx-briefcase"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['business'] }}</h6>
                  <small class="text-muted">Affaires</small>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-success">
                    <i class="bx bx-group"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['family'] }}</h6>
                  <small class="text-muted">Famille</small>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-warning">
                    <i class="bx bx-book"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['student'] }}</h6>
                  <small class="text-muted">Études</small>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-dark">
                    <i class="bx bx-wrench"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['work'] }}</h6>
                  <small class="text-muted">Travail</small>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-secondary">
                    <i class="bx bx-calendar"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['this_month'] }}</h6>
                  <small class="text-muted">Ce mois</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('visas.index') }}">
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="search" class="form-label">Recherche</label>
            <input type="text" class="form-control" id="search" name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Numéro, nom, passeport...">
          </div>
          <div class="col-md-2 mb-3">
            <label for="status" class="form-label">Statut</label>
            <select class="form-select" id="status" name="status">
              <option value="">Tous les statuts</option>
              <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
              <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
              <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>En examen</option>
              <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
              <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
              <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Émis</option>
              <option value="collected" {{ request('status') == 'collected' ? 'selected' : '' }}>Récupéré</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label for="visa_type" class="form-label">Type</label>
            <select class="form-select" id="visa_type" name="visa_type">
              <option value="">Tous les types</option>
              <option value="tourist" {{ request('visa_type') == 'tourist' ? 'selected' : '' }}>Tourisme</option>
              <option value="business" {{ request('visa_type') == 'business' ? 'selected' : '' }}>Affaires</option>
              <option value="family" {{ request('visa_type') == 'family' ? 'selected' : '' }}>Famille</option>
              <option value="student" {{ request('visa_type') == 'student' ? 'selected' : '' }}>Études</option>
              <option value="work" {{ request('visa_type') == 'work' ? 'selected' : '' }}>Travail</option>
            </select>
          </div>
          <div class="col-md-3 mb-3">
            <label for="consular_post_id" class="form-label">Poste consulaire</label>
            <select class="form-select" id="consular_post_id" name="consular_post_id">
              <option value="">Tous les postes</option>
              @foreach($consularPosts as $post)
                <option value="{{ $post->id }}" {{ request('consular_post_id') == $post->id ? 'selected' : '' }}>
                  {{ $post->name }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">
              <i class="bx bx-search"></i> Filtrer
            </button>
            <a href="{{ route('visas.index') }}" class="btn btn-outline-secondary">
              <i class="bx bx-refresh"></i>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Liste des demandes -->
  <div class="card">
    <h5 class="card-header">Demandes de Visas ({{ $applications->total() }})</h5>
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Numéro</th>
            <th>Demandeur</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Date création</th>
            <th>Poste</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($applications as $application)
            <tr>
              <td>
                <strong>{{ $application->application_number }}</strong>
              </td>
              <td>
                <div class="d-flex flex-column">
                  <h6 class="mb-0">{{ $application->full_applicant_name }}</h6>
                  <small class="text-muted">{{ $application->applicant_email }}</small>
                </div>
              </td>
              <td>
                <span class="badge bg-label-info">{{ $application->visa_type_display }}</span>
              </td>
              <td>
                <span class="badge bg-label-{{ $application->status_color }}">
                  {{ $application->status_display }}
                </span>
              </td>
              <td>{{ $application->created_at->format('d/m/Y H:i') }}</td>
              <td>
                <small class="text-muted">{{ $application->consularPost->name ?? 'N/A' }}</small>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('visas.show', $application) }}">
                      <i class="bx bx-show me-1"></i> Voir
                    </a>
                    @if(in_array($application->status, ['draft', 'additional_docs_required']))
                      <a class="dropdown-item" href="{{ route('visas.edit', $application) }}">
                        <i class="bx bx-edit-alt me-1"></i> Modifier
                      </a>
                    @endif
                    @if($application->canBeReviewed())
                      <a class="dropdown-item" href="#" onclick="reviewApplication({{ $application->id }})">
                        <i class="bx bx-search me-1"></i> Examiner
                      </a>
                    @endif
                    @if($application->canBeApproved())
                      <a class="dropdown-item" href="#" onclick="approveApplication({{ $application->id }})">
                        <i class="bx bx-check me-1"></i> Approuver
                      </a>
                    @endif
                    @if($application->canBeRejected())
                      <a class="dropdown-item" href="#" onclick="rejectApplication({{ $application->id }})">
                        <i class="bx bx-x me-1"></i> Rejeter
                      </a>
                    @endif
                    @if($application->status === 'draft')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="#" onclick="deleteApplication({{ $application->id }})">
                        <i class="bx bx-trash me-1"></i> Supprimer
                      </a>
                    @endif
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4">
                <div class="d-flex flex-column align-items-center">
                  <i class="bx bx-file" style="font-size: 3rem; color: #ddd;"></i>
                  <p class="mt-2 mb-0">Aucune demande de visa trouvée</p>
                  <small class="text-muted">Créez votre première demande de visa</small>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    @if($applications->hasPages())
      <div class="card-footer">
        {{ $applications->links() }}
      </div>
    @endif
  </div>
</div>

<!-- Modals pour les actions AJAX -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Examiner la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="reviewForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes d'examen</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-warning">Mettre en examen</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Approuver la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="approveForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Motif d'approbation</label>
            <textarea class="form-control" name="reason" rows="3" placeholder="Motif optionnel..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Approuver</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Rejeter la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="rejectForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Motif de rejet <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" rows="3" placeholder="Motif obligatoire..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">Rejeter</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let currentApplicationId = null;

function reviewApplication(id) {
  currentApplicationId = id;
  $('#reviewModal').modal('show');
}

function approveApplication(id) {
  currentApplicationId = id;
  $('#approveModal').modal('show');
}

function rejectApplication(id) {
  currentApplicationId = id;
  $('#rejectModal').modal('show');
}

function deleteApplication(id) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/visas/${id}`;
    form.innerHTML = `
      @csrf
      @method('DELETE')
    `;
    document.body.appendChild(form);
    form.submit();
  }
}

// Gestion des formulaires AJAX
$('#reviewForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('review', $(this).serialize());
});

$('#approveForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('approve', $(this).serialize());
});

$('#rejectForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('reject', $(this).serialize());
});

function submitAction(action, data) {
  $.ajax({
    url: `/visas/${currentApplicationId}/${action}`,
    method: 'POST',
    data: data + '&_token={{ csrf_token() }}',
    success: function(response) {
      if (response.success) {
        location.reload();
      } else {
        alert('Erreur: ' + response.message);
      }
    },
    error: function(xhr) {
      const response = xhr.responseJSON;
      alert('Erreur: ' + (response?.message || 'Une erreur est survenue'));
    }
  });
}
</script>
@endpush
