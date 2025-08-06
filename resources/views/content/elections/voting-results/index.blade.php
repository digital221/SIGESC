@extends('layouts/contentNavbarLayout')

@section('title', 'Résultats de Vote - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- En-tête avec statistiques -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-box me-2"></i>Résultats de Vote
          </h5>
          <p class="text-muted mb-0">Gestion et validation des résultats électoraux</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createResultModal">
            <i class="mdi mdi-plus me-1"></i>Nouveau Résultat
          </button>
          <button type="button" class="btn btn-info" onclick="openComparisonModal()">
            <i class="mdi mdi-compare me-1"></i>Comparer
          </button>
          <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-export me-1"></i>Exporter
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('voting_results.export.excel') }}">
                <i class="mdi mdi-file-excel me-2"></i>Excel
              </a></li>
              <li><a class="dropdown-item" href="{{ route('voting_results.export.pdf') }}">
                <i class="mdi mdi-file-pdf me-2"></i>PDF
              </a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Cartes statistiques -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Bureaux Traités</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="processedStations">{{ $stats['processed'] ?? 0 }}</h4>
              <p class="text-success mb-0">({{ $stats['processed_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Sur {{ $stats['total_stations'] ?? 0 }} bureaux</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="mdi mdi-ballot mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Résultats Validés</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="validatedResults">{{ $stats['validated'] ?? 0 }}</h4>
              <p class="text-success mb-0">(+{{ $stats['validated_today'] ?? 0 }})</p>
            </div>
            <small class="mb-0">Validés aujourd'hui</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="mdi mdi-check-circle mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">En Attente</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="pendingResults">{{ $stats['pending'] ?? 0 }}</h4>
              <p class="text-warning mb-0">({{ $stats['pending_percentage'] ?? 0 }}%)</p>
            </div>
            <small class="mb-0">Nécessitent validation</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-warning">
              <i class="mdi mdi-clock-outline mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-heading">Anomalies</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2" id="anomalies">{{ $stats['anomalies'] ?? 0 }}</h4>
              <p class="text-danger mb-0">({{ $stats['critical_anomalies'] ?? 0 }})</p>
            </div>
            <small class="mb-0">Critiques détectées</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-danger">
              <i class="mdi mdi-alert-circle mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques -->
  <div class="col-lg-8 col-12 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Taux de Participation par Bureau</h5>
      </div>
      <div class="card-body">
        <div id="participationChart"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 col-12 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Répartition Globale</h5>
      </div>
      <div class="card-body">
        <div id="votesDistributionChart"></div>
      </div>
    </div>
  </div>

  <!-- Filtres -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input type="text" class="form-control" id="searchInput" placeholder="Bureau, référence...">
          </div>
          <div class="col-md-2">
            <label class="form-label">Élection</label>
            <select class="form-select" id="electionFilter">
              <option value="">Toutes</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statusFilter">
              <option value="">Tous</option>
              <option value="draft">Brouillon</option>
              <option value="submitted">Soumis</option>
              <option value="validated">Validé</option>
              <option value="rejected">Rejeté</option>
              <option value="published">Publié</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Bureau</label>
            <select class="form-select" id="stationFilter">
              <option value="">Tous</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-primary" id="applyFilters">
                <i class="mdi mdi-filter me-1"></i>Filtrer
              </button>
              <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                <i class="mdi mdi-refresh me-1"></i>Reset
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Table des résultats -->
  <div class="col-12">
    <div class="card">
      <div class="card-datatable table-responsive">
        <table class="datatables-results table border-top" id="resultsTable">
          <thead>
            <tr>
              <th>Bureau de Vote</th>
              <th>Élection</th>
              <th>Participation</th>
              <th>Votes</th>
              <th>Statut</th>
              <th>Anomalies</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Création -->
<div class="modal fade" id="createResultModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-plus me-2"></i>Nouveau Résultat
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="createResultForm">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Élection <span class="text-danger">*</span></label>
              <select class="form-select" name="election_id" required>
                <option value="">Sélectionner</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Bureau <span class="text-danger">*</span></label>
              <select class="form-select" name="voting_station_id" required>
                <option value="">Sélectionner</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Inscrits <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="registered_voters" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Votants <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="total_voters" required min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Participation (%)</label>
              <input type="number" class="form-control" name="participation_rate" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Votes Valides</label>
              <input type="number" class="form-control" name="valid_votes" min="0" value="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Votes Nuls</label>
              <input type="number" class="form-control" name="null_votes" min="0" value="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Votes Blancs</label>
              <input type="number" class="form-control" name="blank_votes" min="0" value="0">
            </div>
            <div class="col-12">
              <label class="form-label">Observations</label>
              <textarea class="form-control" name="observations" rows="3"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save me-1"></i>Enregistrer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // DataTable
  const resultsTable = $('#resultsTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '{{ route("voting_results.index") }}',
      data: function(d) {
        d.search = $('#searchInput').val();
        d.election = $('#electionFilter').val();
        d.status = $('#statusFilter').val();
        d.station = $('#stationFilter').val();
      }
    },
    columns: [
      { data: 'voting_station', name: 'voting_station', orderable: false },
      { data: 'election', name: 'election', orderable: false },
      { data: 'participation', name: 'participation_rate' },
      { data: 'votes', name: 'votes', orderable: false },
      { data: 'status', name: 'status' },
      { data: 'anomalies', name: 'anomalies', orderable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    responsive: true
  });

  // Filtres
  $('#applyFilters').on('click', function() {
    resultsTable.ajax.reload();
  });

  $('#resetFilters').on('click', function() {
    $('#searchInput, #electionFilter, #statusFilter, #stationFilter').val('');
    resultsTable.ajax.reload();
  });

  // Calculs automatiques
  $('input[name="registered_voters"], input[name="total_voters"]').on('input', function() {
    const registered = parseInt($('input[name="registered_voters"]').val()) || 0;
    const voters = parseInt($('input[name="total_voters"]').val()) || 0;
    
    if (registered > 0) {
      const rate = (voters / registered) * 100;
      $('input[name="participation_rate"]').val(rate.toFixed(2));
    }
  });

  // Soumission formulaire
  $('#createResultForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("voting_results.store") }}', $(this).serialize())
      .done(function(response) {
        if (response.success) {
          $('#createResultModal').modal('hide');
          toastr.success('Résultat créé avec succès');
          resultsTable.ajax.reload();
          $('#createResultForm')[0].reset();
        }
      })
      .fail(function(xhr) {
        const errors = xhr.responseJSON?.errors;
        if (errors) {
          Object.keys(errors).forEach(key => {
            toastr.error(errors[key][0]);
          });
        }
      });
  });

  // Graphiques
  initializeCharts();
});

function initializeCharts() {
  // Graphique participation
  const participationOptions = {
    series: [{
      name: 'Participation (%)',
      data: [65, 72, 58, 81, 69, 77, 63, 84, 71, 66]
    }],
    chart: {
      type: 'bar',
      height: 300,
      toolbar: { show: false }
    },
    colors: ['#696cff'],
    xaxis: {
      categories: ['Bureau 1', 'Bureau 2', 'Bureau 3', 'Bureau 4', 'Bureau 5', 'Bureau 6', 'Bureau 7', 'Bureau 8', 'Bureau 9', 'Bureau 10']
    },
    yaxis: {
      max: 100
    }
  };

  new ApexCharts(document.querySelector("#participationChart"), participationOptions).render();

  // Graphique répartition
  const distributionOptions = {
    series: [85, 10, 5],
    chart: {
      type: 'donut',
      height: 250
    },
    labels: ['Valides', 'Nuls', 'Blancs'],
    colors: ['#28a745', '#ffc107', '#6c757d']
  };

  new ApexCharts(document.querySelector("#votesDistributionChart"), distributionOptions).render();
}

// Actions
function validateResult(id) {
  $.post(`/voting-results/${id}/validate`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.success('Résultat validé');
        $('#resultsTable').DataTable().ajax.reload();
      }
    });
}

function rejectResult(id) {
  $.post(`/voting-results/${id}/reject`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.warning('Résultat rejeté');
        $('#resultsTable').DataTable().ajax.reload();
      }
    });
}

function publishResult(id) {
  $.post(`/voting-results/${id}/publish`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.success('Résultat publié');
        $('#resultsTable').DataTable().ajax.reload();
      }
    });
}
</script>
@endsection
