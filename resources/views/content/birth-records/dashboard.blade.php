@extends('layouts/contentLayoutMaster')

@section('title', 'Dashboard Actes de Naissance - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/birth-records-dashboard.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- Year Filter -->
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h4 class="mb-1">Dashboard Actes de Naissance Historiques</h4>
            <p class="text-muted mb-0">Statistiques et analyse des actes de naissance digitalisés</p>
          </div>
          <div class="col-md-4">
            <select id="yearFilter" class="form-select">
              <option value="">Toutes les années</option>
              @for($year = date('Y'); $year >= 1960; $year--)
                <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
              @endfor
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Actes</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="total-records">{{ $stats['total'] ?? 0 }}</h4>
              <small class="text-success" id="total-growth">(+{{ $stats['growth'] ?? 0 }}%)</small>
            </div>
            <small class="text-muted">Depuis le début</small>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="mdi mdi-file-document-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>En Attente</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="pending-records">{{ $stats['pending'] ?? 0 }}</h4>
              <small class="text-warning" id="pending-percent">({{ $stats['pending_percent'] ?? 0 }}%)</small>
            </div>
            <small class="text-muted">À valider</small>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="mdi mdi-clock-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Validés</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="validated-records">{{ $stats['validated'] ?? 0 }}</h4>
              <small class="text-success" id="validated-percent">({{ $stats['validated_percent'] ?? 0 }}%)</small>
            </div>
            <small class="text-muted">Officiels</small>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="mdi mdi-check-circle-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Ce Mois</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="monthly-records">{{ $stats['this_month'] ?? 0 }}</h4>
              <small class="text-info" id="monthly-change">({{ $stats['monthly_change'] ?? 0 }}%)</small>
            </div>
            <small class="text-muted">{{ date('M Y') }}</small>
          </div>
          <span class="badge bg-label-info rounded p-2">
            <i class="mdi mdi-calendar-month mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
  <!-- Monthly Evolution Chart -->
  <div class="col-xl-8 col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">Évolution Mensuelle</h5>
          <small class="text-muted">Nombre d'actes créés par mois</small>
        </div>
        <div class="dropdown">
          <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="mdi mdi-calendar me-1"></i>
            <span id="chart-period">12 derniers mois</span>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-period="6">6 derniers mois</a></li>
            <li><a class="dropdown-item" href="#" data-period="12">12 derniers mois</a></li>
            <li><a class="dropdown-item" href="#" data-period="24">24 derniers mois</a></li>
          </ul>
        </div>
      </div>
      <div class="card-body">
        <div id="monthlyEvolutionChart"></div>
      </div>
    </div>
  </div>

  <!-- Status Distribution -->
  <div class="col-xl-4 col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Répartition par Statut</h5>
        <small class="text-muted">Distribution des statuts</small>
      </div>
      <div class="card-body">
        <div id="statusDistributionChart"></div>
        <div class="mt-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success">Validés</span>
            <span class="fw-medium" id="validated-count">{{ $stats['validated'] ?? 0 }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-warning">En Attente</span>
            <span class="fw-medium" id="pending-count">{{ $stats['pending'] ?? 0 }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-secondary">Brouillons</span>
            <span class="fw-medium" id="draft-count">{{ $stats['draft'] ?? 0 }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="badge bg-danger">Rejetés</span>
            <span class="fw-medium" id="rejected-count">{{ $stats['rejected'] ?? 0 }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Additional Charts Row -->
<div class="row g-4 mb-4">
  <!-- Gender Distribution -->
  <div class="col-xl-6 col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Répartition par Sexe</h5>
        <small class="text-muted">Distribution par genre</small>
      </div>
      <div class="card-body">
        <div id="genderDistributionChart"></div>
      </div>
    </div>
  </div>

  <!-- Centers Performance -->
  <div class="col-xl-6 col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Performance par Centre</h5>
        <small class="text-muted">Top 5 centres les plus actifs</small>
      </div>
      <div class="card-body">
        <div id="centersPerformanceChart"></div>
      </div>
    </div>
  </div>
</div>

<!-- Data Tables Row -->
<div class="row g-4 mb-4">
  <!-- Recent Records -->
  <div class="col-xl-8 col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Actes Récents</h5>
        <a href="{{ route('birth-records.index') }}" class="btn btn-sm btn-outline-primary">
          <i class="mdi mdi-eye me-1"></i>
          Voir Tout
        </a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover" id="recentRecordsTable">
            <thead>
              <tr>
                <th>Référence</th>
                <th>Enfant</th>
                <th>Date Naissance</th>
                <th>Statut</th>
                <th>Créé le</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentRecords ?? [] as $record)
              <tr>
                <td>
                  <span class="fw-medium">{{ $record->registre_reference }}</span>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                      <span class="avatar-initial rounded-circle bg-label-{{ $record->sexe === 'masculin' ? 'primary' : 'pink' }}">
                        {{ substr($record->prenom_enfant, 0, 1) }}
                      </span>
                    </div>
                    <div>
                      <span class="fw-medium">{{ $record->prenom_enfant }} {{ $record->nom_enfant }}</span>
                      <small class="text-muted d-block">{{ ucfirst($record->sexe) }}</small>
                    </div>
                  </div>
                </td>
                <td>{{ $record->date_naissance->format('d/m/Y') }}</td>
                <td>
                  @if($record->statut === 'valide')
                    <span class="badge bg-success">Validé</span>
                  @elseif($record->statut === 'en_attente')
                    <span class="badge bg-warning">En Attente</span>
                  @elseif($record->statut === 'rejete')
                    <span class="badge bg-danger">Rejeté</span>
                  @else
                    <span class="badge bg-secondary">Brouillon</span>
                  @endif
                </td>
                <td>{{ $record->created_at->format('d/m/Y') }}</td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('birth-records.show', $record) }}">
                        <i class="mdi mdi-eye-outline me-2"></i>Voir
                      </a>
                      <a class="dropdown-item" href="{{ route('birth-records.edit', $record) }}">
                        <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                      </a>
                      @if($record->statut === 'valide')
                      <a class="dropdown-item" href="{{ route('birth-records.pdf', $record) }}" target="_blank">
                        <i class="mdi mdi-file-pdf-box me-2"></i>PDF
                      </a>
                      @endif
                    </div>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Stats & Actions -->
  <div class="col-xl-4 col-12">
    <!-- Quick Actions -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title mb-0">Actions Rapides</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <a href="{{ route('birth-records.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>
            Nouvel Acte
          </a>
          <button type="button" class="btn btn-outline-info" id="importOcrBtn">
            <i class="mdi mdi-file-upload-outline me-1"></i>
            Import OCR
          </button>
          <button type="button" class="btn btn-outline-success" id="exportDataBtn">
            <i class="mdi mdi-download me-1"></i>
            Exporter Données
          </button>
          <button type="button" class="btn btn-outline-warning" id="validatePendingBtn">
            <i class="mdi mdi-check-all me-1"></i>
            Valider En Attente
          </button>
        </div>
      </div>
    </div>

    <!-- Performance Metrics -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Métriques de Performance</h5>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-success">
                <i class="mdi mdi-speedometer"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Taux de Validation</h6>
              <small class="text-muted">Actes validés/total</small>
            </div>
          </div>
          <span class="badge bg-success" id="validation-rate">{{ number_format($stats['validation_rate'] ?? 0, 1) }}%</span>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-info">
                <i class="mdi mdi-clock-fast"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Temps Moyen</h6>
              <small class="text-muted">Création → Validation</small>
            </div>
          </div>
          <span class="badge bg-info" id="avg-processing-time">{{ $stats['avg_processing_days'] ?? 0 }}j</span>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-warning">
                <i class="mdi mdi-account-multiple"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Agents Actifs</h6>
              <small class="text-muted">Ce mois</small>
            </div>
          </div>
          <span class="badge bg-warning" id="active-agents">{{ $stats['active_agents'] ?? 0 }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-primary">
                <i class="mdi mdi-eye-check"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Qualité OCR</h6>
              <small class="text-muted">Confiance moyenne</small>
            </div>
          </div>
          <span class="badge bg-primary" id="ocr-quality">{{ number_format($stats['avg_ocr_confidence'] ?? 0, 1) }}%</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Import OCR Modal -->
<div class="modal fade" id="importOcrModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Import OCR en Masse</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="importOcrForm" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="ocrFiles" class="form-label">Documents PDF à traiter</label>
            <input class="form-control" type="file" id="ocrFiles" multiple accept=".pdf" />
            <div class="form-text">Sélectionnez plusieurs fichiers PDF pour traitement OCR automatique</div>
          </div>
          <div class="mb-3">
            <label for="confidenceThreshold" class="form-label">Seuil de Confiance Minimum</label>
            <input type="range" class="form-range" id="confidenceThreshold" min="50" max="95" value="75" />
            <div class="d-flex justify-content-between">
              <small>50%</small>
              <small id="confidenceValue">75%</small>
              <small>95%</small>
            </div>
          </div>
          <div class="alert alert-info" role="alert">
            <h6 class="alert-heading">Information</h6>
            <p class="mb-0">Les documents avec une confiance inférieure au seuil seront marqués pour révision manuelle.</p>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="startOcrProcessing">
          <i class="mdi mdi-play me-1"></i>
          Démarrer le Traitement
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Export Data Modal -->
<div class="modal fade" id="exportDataModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Exporter les Données</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="exportDataForm">
          <div class="mb-3">
            <label class="form-label">Format d'Export</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="exportFormat" id="exportCsv" value="csv" checked>
              <label class="form-check-label" for="exportCsv">CSV (Excel)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="exportFormat" id="exportPdf" value="pdf">
              <label class="form-check-label" for="exportPdf">PDF (Rapport)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="exportFormat" id="exportJson" value="json">
              <label class="form-check-label" for="exportJson">JSON (API)</label>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Filtres</label>
            <select class="form-select mb-2" id="exportStatus">
              <option value="">Tous les statuts</option>
              <option value="valide">Validés uniquement</option>
              <option value="en_attente">En attente uniquement</option>
              <option value="brouillon">Brouillons uniquement</option>
            </select>
            <select class="form-select" id="exportYear">
              <option value="">Toutes les années</option>
              @for($year = date('Y'); $year >= 1960; $year--)
                <option value="{{ $year }}">{{ $year }}</option>
              @endfor
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-success" id="startExport">
          <i class="mdi mdi-download me-1"></i>
          Exporter
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
