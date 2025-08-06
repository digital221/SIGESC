@extends('layouts/contentNavbarLayout')

@section('title', 'Passeports & Cartes d\'Identité - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="py-3 mb-0">
      <span class="text-muted fw-light">SIGESC /</span> Passeports & Cartes d'Identité
    </h4>
    <div>
      <a href="{{ route('passports.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Demande
      </a>
      <a href="{{ route('passports.dashboard') }}" class="btn btn-outline-info ms-2">
        <i class="mdi mdi-chart-line me-1"></i> Dashboard
      </a>
    </div>
  </div>

  <!-- Statistiques principales -->
  <div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-passport text-primary" style="font-size: 2rem;"></i>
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
              <i class="mdi mdi-clock-outline text-warning" style="font-size: 2rem;"></i>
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
              <i class="mdi mdi-check-circle text-success" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Approuvées</span>
          <h3 class="card-title mb-2">{{ $stats['approved'] }}</h3>
          <small class="text-muted">Documents émis</small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-currency-eur text-info" style="font-size: 2rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Revenus</span>
          <h3 class="card-title mb-2">{{ number_format($stats['total_revenue'], 0, ',', ' ') }}€</h3>
          <small class="text-muted">Frais collectés</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques par type de document -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <h5 class="card-header">Répartition par Type de Document</h5>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-primary">
                    <i class="mdi mdi-passport"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['passports'] }}</h6>
                  <small class="text-muted">Passeports</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-info">
                    <i class="mdi mdi-card-account-details"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['national_ids'] }}</h6>
                  <small class="text-muted">Cartes d'identité</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-warning">
                    <i class="mdi mdi-alert-circle"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $stats['urgent'] }}</h6>
                  <small class="text-muted">Urgentes</small>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
              <div class="d-flex">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-success">
                    <i class="mdi mdi-calendar-month"></i>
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
      <form method="GET" action="{{ route('passports.index') }}">
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="search" class="form-label">Recherche</label>
            <input type="text" class="form-control" id="search" name="search" 
                   value="{{ request('search') }}" placeholder="Nom, numéro, téléphone...">
          </div>
          <div class="col-md-2 mb-3">
            <label for="status" class="form-label">Statut</label>
            <select class="form-select" id="status" name="status">
              <option value="">Tous les statuts</option>
              <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
              <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
              <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
              <option value="printed" {{ request('status') == 'printed' ? 'selected' : '' }}>Imprimé</option>
              <option value="collected" {{ request('status') == 'collected' ? 'selected' : '' }}>Récupéré</option>
              <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label for="document_type" class="form-label">Type</label>
            <select class="form-select" id="document_type" name="document_type">
              <option value="">Tous les types</option>
              <option value="passport" {{ request('document_type') == 'passport' ? 'selected' : '' }}>Passeport</option>
              <option value="national_id" {{ request('document_type') == 'national_id' ? 'selected' : '' }}>Carte d'identité</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <label for="request_type" class="form-label">Demande</label>
            <select class="form-select" id="request_type" name="request_type">
              <option value="">Tous les types</option>
              <option value="new" {{ request('request_type') == 'new' ? 'selected' : '' }}>Nouveau</option>
              <option value="renewal" {{ request('request_type') == 'renewal' ? 'selected' : '' }}>Renouvellement</option>
              <option value="replacement" {{ request('request_type') == 'replacement' ? 'selected' : '' }}>Remplacement</option>
              <option value="correction" {{ request('request_type') == 'correction' ? 'selected' : '' }}>Correction</option>
            </select>
          </div>
          <div class="col-md-3 mb-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">
              <i class="mdi mdi-magnify me-1"></i> Filtrer
            </button>
            <a href="{{ route('passports.index') }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-refresh me-1"></i> Réinitialiser
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Liste des demandes -->
  <div class="card">
    <h5 class="card-header">
      Liste des Demandes 
      <span class="badge bg-primary ms-2">{{ $passports->total() }} résultat(s)</span>
    </h5>
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Numéro</th>
            <th>Demandeur</th>
            <th>Type</th>
            <th>Demande</th>
            <th>Statut</th>
            <th>Frais</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($passports as $passport)
          <tr>
            <td>
              <strong>{{ $passport->application_number }}</strong>
              @if($passport->is_urgent)
                <span class="badge bg-warning ms-1">URGENT</span>
              @endif
            </td>
            <td>
              <div class="d-flex align-items-center">
                <div class="avatar avatar-sm me-2">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ strtoupper(substr($passport->citizen->first_name ?? 'N', 0, 1)) }}
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $passport->citizen->full_name ?? 'N/A' }}</h6>
                  <small class="text-muted">{{ $passport->citizen->phone ?? 'N/A' }}</small>
                </div>
              </div>
            </td>
            <td>
              <div class="d-flex align-items-center">
                @if($passport->document_type === 'passport')
                  <i class="mdi mdi-passport text-primary me-1"></i>
                  <span>Passeport</span>
                @else
                  <i class="mdi mdi-card-account-details text-info me-1"></i>
                  <span>Carte d'identité</span>
                @endif
              </div>
            </td>
            <td>
              <span class="badge bg-label-secondary">
                {{ ucfirst($passport->request_type) }}
              </span>
            </td>
            <td>
              <span class="badge bg-{{ $passport->status_color }}">
                {{ $passport->status_label }}
              </span>
            </td>
            <td>
              <strong>{{ number_format($passport->total_fees, 0, ',', ' ') }}€</strong>
              @if($passport->payment_status === 'paid')
                <i class="mdi mdi-check-circle text-success ms-1"></i>
              @else
                <i class="mdi mdi-clock-outline text-warning ms-1"></i>
              @endif
            </td>
            <td>
              <small class="text-muted">{{ $passport->created_at->format('d/m/Y') }}</small>
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="mdi mdi-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('passports.show', $passport) }}">
                    <i class="mdi mdi-eye-outline me-1"></i> Voir détails
                  </a>
                  @can('edit', $passport)
                    <a class="dropdown-item" href="{{ route('passports.edit', $passport) }}">
                      <i class="mdi mdi-pencil-outline me-1"></i> Modifier
                    </a>
                  @endcan
                  
                  @if($passport->status === 'submitted')
                    @can('approve', $passport)
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-success" href="javascript:void(0)" onclick="approvePassport({{ $passport->id }})">
                        <i class="mdi mdi-check me-1"></i> Approuver
                      </a>
                      <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="rejectPassport({{ $passport->id }})">
                        <i class="mdi mdi-close me-1"></i> Rejeter
                      </a>
                    @endcan
                  @endif
                  
                  @if($passport->status === 'approved')
                    @can('print', $passport)
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-info" href="javascript:void(0)" onclick="printPassport({{ $passport->id }})">
                        <i class="mdi mdi-printer me-1"></i> Marquer imprimé
                      </a>
                    @endcan
                  @endif
                  
                  @if($passport->status === 'printed')
                    @can('collect', $passport)
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-primary" href="javascript:void(0)" onclick="collectPassport({{ $passport->id }})">
                        <i class="mdi mdi-hand-extended me-1"></i> Marquer récupéré
                      </a>
                    @endcan
                  @endif
                  
                  @can('delete', $passport)
                    @if($passport->status === 'draft')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deletePassport({{ $passport->id }})">
                        <i class="mdi mdi-trash-can-outline me-1"></i> Supprimer
                      </a>
                    @endif
                  @endcan
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="mdi mdi-passport" style="font-size: 3rem; color: #ddd;"></i>
                <h6 class="mt-2 mb-1">Aucune demande trouvée</h6>
                <p class="text-muted mb-0">Aucune demande ne correspond aux critères de recherche.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    @if($passports->hasPages())
    <div class="card-footer">
      {{ $passports->appends(request()->query())->links() }}
    </div>
    @endif
  </div>
</div>

<!-- Modals pour les actions -->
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
            <label class="form-label">Notes d'approbation</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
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

<div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Marquer comme imprimé</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="printForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes d'impression</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-info">Marquer imprimé</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="collectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Marquer comme récupéré</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="collectForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes de récupération</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Marquer récupéré</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let currentPassportId = null;

function approvePassport(id) {
  currentPassportId = id;
  $('#approveModal').modal('show');
}

function rejectPassport(id) {
  currentPassportId = id;
  $('#rejectModal').modal('show');
}

function printPassport(id) {
  currentPassportId = id;
  $('#printModal').modal('show');
}

function collectPassport(id) {
  currentPassportId = id;
  $('#collectModal').modal('show');
}

function deletePassport(id) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/passports/${id}`;
    form.innerHTML = `
      @csrf
      @method('DELETE')
    `;
    document.body.appendChild(form);
    form.submit();
  }
}

// Gestion des formulaires AJAX
$('#approveForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('approve', $(this).serialize());
});

$('#rejectForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('reject', $(this).serialize());
});

$('#printForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('print', $(this).serialize());
});

$('#collectForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('collect', $(this).serialize());
});

function submitAction(action, data) {
  $.ajax({
    url: `/passports/${currentPassportId}/${action}`,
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
