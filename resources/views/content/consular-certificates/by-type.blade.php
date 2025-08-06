@extends('layouts/contentNavbarLayout')

@section('title', 'Certificats ' . ucfirst($type) . ' - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection

@section('content')
<div class="row gy-6">
  <!-- En-tête avec informations du type -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-certificate-outline me-2 text-primary"></i>
            Certificats {{ $type_display }}
          </h4>
          <p class="text-muted mb-0">{{ $type_description }}</p>
        </div>
        <div class="d-flex gap-3">
          <a href="{{ route('consular-certificates.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>Tous les certificats
          </a>
          <a href="{{ route('consular-certificates.dashboard') }}" class="btn btn-outline-info">
            <i class="mdi mdi-chart-line me-1"></i>Dashboard
          </a>
          @can('consular-certificates.create')
          <a href="{{ route('consular-certificates.create') }}?type={{ $type }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>Nouveau {{ strtolower($type_display) }}
          </a>
          @endcan
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques spécifiques au type -->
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
                <p class="mb-0 text-muted">Total {{ $type_display }}</p>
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
                  <i class="mdi mdi-clock-time-four-outline mdi-24px"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 text-muted">Délai moyen</p>
                <h4 class="mb-0">{{ $stats['avg_processing_time'] ?? 0 }}j</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Informations spécifiques au type de certificat -->
  <div class="col-12">
    <div class="row gy-4">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations sur les {{ $type_display }}
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Description</label>
                  <p class="mb-0">{{ $type_description }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Frais de base</label>
                  <p class="mb-0">
                    <strong class="text-primary">{{ $type_base_fee }}€</strong>
                  </p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Délai normal</label>
                  <p class="mb-0">{{ $type_processing_time }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Validité</label>
                  <p class="mb-0">{{ $type_validity }}</p>
                </div>
              </div>
            </div>
            
            @if(isset($type_requirements) && count($type_requirements) > 0)
            <div class="mt-4">
              <label class="form-label text-muted">Documents requis</label>
              <ul class="list-unstyled">
                @foreach($type_requirements as $requirement)
                <li class="mb-2">
                  <i class="mdi mdi-check-circle text-success me-2"></i>
                  {{ $requirement }}
                </li>
                @endforeach
              </ul>
            </div>
            @endif
          </div>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-chart-pie me-2"></i>
              Répartition par statut
            </h5>
          </div>
          <div class="card-body">
            <div id="statusChart"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <form method="GET" action="{{ route('consular-certificates.by-type', $type) }}" class="row g-3">
          <div class="col-md-4">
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
            <label class="form-label">Urgence</label>
            <select name="urgency" class="form-select">
              <option value="">Toutes</option>
              <option value="normal" {{ request('urgency') == 'normal' ? 'selected' : '' }}>Normal</option>
              <option value="urgent" {{ request('urgency') == 'urgent' ? 'selected' : '' }}>Urgent</option>
              <option value="express" {{ request('urgency') == 'express' ? 'selected' : '' }}>Express</option>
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
          <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="mdi mdi-magnify me-1"></i>Filtrer
            </button>
            <a href="{{ route('consular-certificates.by-type', $type) }}" class="btn btn-outline-secondary">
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
        <h5 class="mb-0">Liste des {{ $type_display }} ({{ $certificates->total() }})</h5>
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
          <table class="table table-hover" id="certificatesTable">
            <thead>
              <tr>
                <th>Numéro</th>
                <th>Demandeur</th>
                <th>Statut</th>
                <th>Urgence</th>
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
                  <span class="badge bg-label-{{ $certificate->status_color }}">
                    {{ $certificate->status_display }}
                  </span>
                </td>
                <td>
                  <span class="badge bg-label-{{ $certificate->urgency == 'express' ? 'danger' : ($certificate->urgency == 'urgent' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($certificate->urgency ?? 'normal') }}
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
                    <h6 class="text-muted">Aucun {{ strtolower($type_display) }} trouvé</h6>
                    <p class="text-muted mb-3">Commencez par créer un nouveau {{ strtolower($type_display) }}</p>
                    @can('consular-certificates.create')
                    <a href="{{ route('consular-certificates.create') }}?type={{ $type }}" class="btn btn-primary">
                      <i class="mdi mdi-plus me-1"></i>Nouveau {{ strtolower($type_display) }}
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
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

<script>
// Graphique de répartition par statut
document.addEventListener('DOMContentLoaded', function() {
  const statusChartOptions = {
    series: @json($status_chart_data['series'] ?? []),
    chart: {
      type: 'donut',
      height: 300
    },
    labels: @json($status_chart_data['labels'] ?? []),
    colors: ['#696cff', '#ffab00', '#71dd37', '#ff6b6b', '#8592ff'],
    legend: {
      position: 'bottom',
      fontSize: '13px'
    },
    dataLabels: {
      enabled: true,
      formatter: function (val) {
        return Math.round(val) + '%';
      }
    },
    plotOptions: {
      pie: {
        donut: {
          size: '70%',
          labels: {
            show: true,
            total: {
              show: true,
              label: 'Total',
              formatter: function (w) {
                return w.globals.seriesTotals.reduce((a, b) => {
                  return a + b;
                }, 0);
              }
            }
          }
        }
      }
    }
  };
  
  const statusChart = new ApexCharts(document.querySelector("#statusChart"), statusChartOptions);
  statusChart.render();

  // Initialize DataTable
  $('#certificatesTable').DataTable({
    responsive: true,
    pageLength: 25,
    order: [[4, 'desc']], // Trier par date de création
    language: {
      url: '{{ route('datatables.fr') }}'
    }
  });
});

// Actions AJAX pour workflow (mêmes fonctions que dans index.blade.php)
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
</script>
@endsection
