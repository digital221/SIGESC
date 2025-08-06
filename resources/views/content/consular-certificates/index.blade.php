@extends('layouts/contentNavbarLayout')

@section('title', 'Certificats Consulaires - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="row gy-6">
  <!-- Header avec statistiques -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-certificate-outline me-2 text-primary"></i>
            Certificats Consulaires
          </h4>
          <p class="text-muted mb-0">Gestion des demandes de certificats consulaires</p>
        </div>
        <div class="d-flex gap-3">
          <a href="{{ route('consular-certificates.dashboard') }}" class="btn btn-outline-info">
            <i class="mdi mdi-chart-line me-1"></i>Dashboard
          </a>
          @can('consular-certificates.create')
          <a href="{{ route('consular-certificates.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>Nouvelle demande
          </a>
          @endcan
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques rapides -->
  <div class="col-12">
    <div class="row gy-4">
      <div class="col-xl-3 col-md-6">
        <div class="card border-left-primary">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-primary rounded">
                  <i class="mdi mdi-certificate-outline mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 text-muted">Total</p>
                <h4 class="mb-0">{{ $stats['total'] ?? 0 }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card border-left-warning">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-warning rounded">
                  <i class="mdi mdi-clock-outline mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 text-muted">En cours</p>
                <h4 class="mb-0">{{ $stats['pending'] ?? 0 }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card border-left-success">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-success rounded">
                  <i class="mdi mdi-check-circle-outline mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 text-muted">Émis</p>
                <h4 class="mb-0">{{ $stats['issued'] ?? 0 }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card border-left-info">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <div class="avatar-initial bg-label-info rounded">
                  <i class="mdi mdi-currency-eur mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 text-muted">Revenus</p>
                <h4 class="mb-0">{{ number_format($stats['revenue'] ?? 0, 0, ',', ' ') }}€</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <form method="GET" action="{{ route('consular-certificates.index') }}" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input type="text" name="search" class="form-control" placeholder="Nom, numéro..." value="{{ request('search') }}">
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select">
              <option value="">Tous</option>
              <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
              <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
              <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>En examen</option>
              <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
              <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Émis</option>
              <option value="collected" {{ request('status') == 'collected' ? 'selected' : '' }}>Collecté</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Type</label>
            <select name="certificate_type" class="form-select">
              <option value="">Tous</option>
              <option value="life" {{ request('certificate_type') == 'life' ? 'selected' : '' }}>Vie</option>
              <option value="residence" {{ request('certificate_type') == 'residence' ? 'selected' : '' }}>Résidence</option>
              <option value="celibacy" {{ request('certificate_type') == 'celibacy' ? 'selected' : '' }}>Célibat</option>
              <option value="nationality" {{ request('certificate_type') == 'nationality' ? 'selected' : '' }}>Nationalité</option>
              <option value="custom" {{ request('certificate_type') == 'custom' ? 'selected' : '' }}>Coutume</option>
              <option value="non_registration" {{ request('certificate_type') == 'non_registration' ? 'selected' : '' }}>Non-inscription</option>
              <option value="signature" {{ request('certificate_type') == 'signature' ? 'selected' : '' }}>Signature</option>
              <option value="medical" {{ request('certificate_type') == 'medical' ? 'selected' : '' }}>Médical</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Période</label>
            <select name="period" class="form-select">
              <option value="">Toutes</option>
              <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
              <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Cette semaine</option>
              <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Ce mois</option>
            </select>
          </div>
          <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="mdi mdi-magnify me-1"></i>Filtrer
            </button>
            <a href="{{ route('consular-certificates.index') }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-refresh me-1"></i>Reset
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Liste des certificats -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Liste des demandes ({{ $certificates->total() }})</h5>
        <div class="d-flex gap-2">
          <button class="btn btn-outline-success btn-sm" onclick="exportData('excel')">
            <i class="mdi mdi-file-excel me-1"></i>Excel
          </button>
          <button class="btn btn-outline-danger btn-sm" onclick="exportData('pdf')">
            <i class="mdi mdi-file-pdf me-1"></i>PDF
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Numéro</th>
                <th>Demandeur</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Date création</th>
                <th>Frais</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($certificates as $certificate)
              <tr>
                <td>
                  <strong class="text-primary">{{ $certificate->certificate_number }}</strong>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                      <div class="avatar-initial bg-label-primary rounded-circle">
                        {{ substr($certificate->applicant_first_name, 0, 1) }}{{ substr($certificate->applicant_last_name, 0, 1) }}
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $certificate->applicant_first_name }} {{ $certificate->applicant_last_name }}</h6>
                      <small class="text-muted">{{ $certificate->applicant_email }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge bg-label-info">{{ $certificate->certificate_type_display }}</span>
                </td>
                <td>
                  <span class="badge bg-label-{{ $certificate->status_color }}">
                    {{ $certificate->status_display }}
                  </span>
                </td>
                <td>
                  <span class="text-muted">{{ $certificate->created_at->format('d/m/Y H:i') }}</span>
                </td>
                <td>
                  <strong>{{ number_format($certificate->total_fees, 0, ',', ' ') }}€</strong>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                      Actions
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('consular-certificates.show', $certificate) }}">
                        <i class="mdi mdi-eye me-2"></i>Voir détails
                      </a>
                      @can('consular-certificates.edit')
                      @if(in_array($certificate->status, ['draft', 'submitted']))
                      <a class="dropdown-item" href="{{ route('consular-certificates.edit', $certificate) }}">
                        <i class="mdi mdi-pencil me-2"></i>Modifier
                      </a>
                      @endif
                      @endcan
                      
                      @can('consular-certificates.review')
                      @if($certificate->status == 'submitted')
                      <div class="dropdown-divider"></div>
                      <button class="dropdown-item text-info" onclick="reviewCertificate({{ $certificate->id }})">
                        <i class="mdi mdi-eye-check me-2"></i>Examiner
                      </button>
                      @endif
                      @endcan
                      
                      @can('consular-certificates.approve')
                      @if($certificate->status == 'under_review')
                      <button class="dropdown-item text-success" onclick="approveCertificate({{ $certificate->id }})">
                        <i class="mdi mdi-check me-2"></i>Approuver
                      </button>
                      <button class="dropdown-item text-danger" onclick="rejectCertificate({{ $certificate->id }})">
                        <i class="mdi mdi-close me-2"></i>Rejeter
                      </button>
                      @endif
                      @endcan
                      
                      @can('consular-certificates.issue')
                      @if($certificate->status == 'approved')
                      <button class="dropdown-item text-primary" onclick="issueCertificate({{ $certificate->id }})">
                        <i class="mdi mdi-certificate me-2"></i>Émettre
                      </button>
                      @endif
                      @endcan
                      
                      @can('consular-certificates.collect')
                      @if($certificate->status == 'issued')
                      <button class="dropdown-item text-warning" onclick="collectCertificate({{ $certificate->id }})">
                        <i class="mdi mdi-hand-back-right me-2"></i>Marquer collecté
                      </button>
                      @endif
                      @endcan
                    </div>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <div class="empty-state">
                    <i class="mdi mdi-certificate-outline mdi-48px text-muted mb-3"></i>
                    <h6 class="text-muted">Aucun certificat trouvé</h6>
                    <p class="text-muted mb-3">Commencez par créer une nouvelle demande de certificat</p>
                    @can('consular-certificates.create')
                    <a href="{{ route('consular-certificates.create') }}" class="btn btn-primary">
                      <i class="mdi mdi-plus me-1"></i>Nouvelle demande
                    </a>
                    @endcan
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        @if($certificates->hasPages())
        <div class="d-flex justify-content-center mt-4">
          {{ $certificates->appends(request()->query())->links() }}
        </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Modals pour actions AJAX -->
@include('content.consular-certificates.partials.modals')

@endsection

@section('page-script')
<script>
// Actions AJAX pour workflow
function reviewCertificate(id) {
  if (confirm('Voulez-vous examiner cette demande de certificat ?')) {
    fetch(`/consular-certificates/${id}/review`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function approveCertificate(id) {
  if (confirm('Voulez-vous approuver cette demande de certificat ?')) {
    fetch(`/consular-certificates/${id}/approve`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function rejectCertificate(id) {
  const reason = prompt('Motif du rejet (optionnel):');
  if (reason !== null) {
    fetch(`/consular-certificates/${id}/reject`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function issueCertificate(id) {
  if (confirm('Voulez-vous émettre ce certificat ?')) {
    fetch(`/consular-certificates/${id}/issue`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function collectCertificate(id) {
  if (confirm('Marquer ce certificat comme collecté ?')) {
    fetch(`/consular-certificates/${id}/collect`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

// Export functions
function exportData(format) {
  const params = new URLSearchParams(window.location.search);
  params.set('export', format);
  window.open(`${window.location.pathname}?${params.toString()}`, '_blank');
}

// Initialize DataTables
$(document).ready(function() {
  $('.table').DataTable({
    responsive: true,
    pageLength: 25,
    order: [[4, 'desc']], // Trier par date de création
    language: {
      url: '{{ route('datatables.fr') }}'
    }
  });
});
</script>
@endsection
