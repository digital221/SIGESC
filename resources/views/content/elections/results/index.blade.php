@extends('layouts/contentLayoutMaster')

@section('title', 'Résultats Électoraux - Élections SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('content')
<!-- Sélection d'Élection -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="card-title mb-0">
      <i class="mdi mdi-poll mdi-24px me-2"></i>Sélectionner une Élection
    </h5>
  </div>
  <div class="card-body">
    <div class="row align-items-end">
      <div class="col-md-6">
        <label class="form-label">Élection</label>
        <select id="electionSelect" class="form-select select2">
          <option value="">Sélectionner une élection</option>
          @foreach($elections ?? [] as $election)
            <option value="{{ $election->id }}" data-status="{{ $election->status }}">
              {{ $election->title }} - {{ $election->election_date->format('d/m/Y') }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <button type="button" class="btn btn-primary" onclick="loadResults()">
          <i class="mdi mdi-magnify me-1"></i>Charger les Résultats
        </button>
      </div>
      <div class="col-md-3">
        <div class="btn-group w-100">
          <button type="button" class="btn btn-label-success" onclick="refreshResults()" disabled id="refreshBtn">
            <i class="mdi mdi-refresh me-1"></i>Actualiser
          </button>
          <button type="button" class="btn btn-label-info dropdown-toggle" data-bs-toggle="dropdown" disabled id="exportBtn">
            <i class="mdi mdi-export me-1"></i>Exporter
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="exportResults('pdf')">
              <i class="mdi mdi-file-pdf me-2"></i>PDF Officiel</a></li>
            <li><a class="dropdown-item" href="#" onclick="exportResults('excel')">
              <i class="mdi mdi-file-excel me-2"></i>Excel Détaillé</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Résultats Container -->
<div id="resultsContainer" style="display: none;">
  <!-- KPIs Résultats -->
  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Total Votes</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2" id="totalVotes">0</h4>
                <small class="text-info" id="totalVotesPercent">0%</small>
              </div>
            </div>
            <span class="badge bg-label-primary rounded p-2">
              <i class="mdi mdi-vote-outline mdi-24px"></i>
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
              <span>Participation</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2" id="participationRate">0%</h4>
                <small class="text-success" id="participationTrend">+0%</small>
              </div>
            </div>
            <span class="badge bg-label-success rounded p-2">
              <i class="mdi mdi-account-check-outline mdi-24px"></i>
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
              <span>Bureaux Traités</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2" id="processedStations">0</h4>
                <small class="text-warning" id="stationsProgress">0%</small>
              </div>
            </div>
            <span class="badge bg-label-warning rounded p-2">
              <i class="mdi mdi-progress-check mdi-24px"></i>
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
              <span>Statut</span>
              <div class="d-flex align-items-end mt-2">
                <h6 class="mb-0 me-2" id="electionStatus">En cours</h6>
                <small class="text-info" id="lastUpdate">Mis à jour</small>
              </div>
            </div>
            <span class="badge bg-label-info rounded p-2">
              <i class="mdi mdi-information-outline mdi-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques et Résultats -->
  <div class="row mb-4">
    <!-- Graphique Principal -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-pie me-2"></i>Répartition des Votes
          </h5>
          <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-primary active" onclick="switchChart('pie')">Camembert</button>
            <button type="button" class="btn btn-outline-primary" onclick="switchChart('bar')">Barres</button>
            <button type="button" class="btn btn-outline-primary" onclick="switchChart('donut')">Donut</button>
          </div>
        </div>
        <div class="card-body">
          <div id="resultsChart"></div>
        </div>
      </div>
    </div>

    <!-- Classement -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-trophy me-2"></i>Classement
          </h5>
        </div>
        <div class="card-body">
          <div id="candidateRanking">
            <!-- Dynamically populated -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Résultats par Bureau -->
  <div class="card">
    <div class="card-header border-bottom">
      <h5 class="card-title mb-3">
        <i class="mdi mdi-table me-2"></i>Résultats Détaillés par Bureau de Vote
      </h5>
      <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
        <div class="col-md-4">
          <select id="stationFilter" class="form-select">
            <option value="">Tous les bureaux</option>
          </select>
        </div>
        <div class="col-md-4">
          <select id="statusFilter" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="pending">En attente</option>
            <option value="submitted">Soumis</option>
            <option value="validated">Validé</option>
            <option value="published">Publié</option>
          </select>
        </div>
        <div class="col-md-4">
          <div class="btn-group w-100">
            <button type="button" class="btn btn-primary" onclick="consolidateResults()" id="consolidateBtn">
              <i class="mdi mdi-merge me-1"></i>Consolider
            </button>
            <button type="button" class="btn btn-success" onclick="publishResults()" id="publishBtn" disabled>
              <i class="mdi mdi-publish me-1"></i>Publier
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card-datatable table-responsive">
      <table class="datatables-results table border-top" id="resultsTable">
        <thead>
          <tr>
            <th>Bureau</th>
            <th>Inscrits</th>
            <th>Votants</th>
            <th>Participation</th>
            <th>Votes Valides</th>
            <th>Votes Nuls</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- Message d'attente -->
<div id="emptyState" class="text-center py-5">
  <div class="misc-wrapper">
    <div class="mt-3">
      <i class="mdi mdi-poll mdi-72px text-muted mb-3"></i>
      <h4 class="mb-2 mx-2">Sélectionnez une élection</h4>
      <p class="mb-4 mx-2">Choisissez une élection dans la liste ci-dessus pour afficher les résultats</p>
    </div>
  </div>
</div>

<!-- Modal Détails Bureau -->
<div class="modal fade" id="stationDetailsModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-vote-outline me-2"></i>Détails du Bureau de Vote
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="stationDetailsContent">
          <!-- Dynamically populated -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-primary" onclick="validateStationResults()">
          <i class="mdi mdi-check me-1"></i>Valider les Résultats
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script>
$(function () {
  'use strict';

  var resultsChart;
  var resultsTable;
  var currentElectionId = null;

  // Initialize Select2
  $('.select2').select2({
    placeholder: 'Sélectionner',
    allowClear: true
  });

  // Load results for selected election
  window.loadResults = function() {
    var electionId = $('#electionSelect').val();
    if (!electionId) {
      Swal.fire({
        icon: 'warning',
        title: 'Attention',
        text: 'Veuillez sélectionner une élection'
      });
      return;
    }

    currentElectionId = electionId;
    
    // Show loading
    Swal.fire({
      title: 'Chargement...',
      text: 'Récupération des résultats en cours',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // Load election results
    $.ajax({
      url: "{{ route('results.election', '') }}/" + electionId,
      method: 'GET',
      success: function(response) {
        Swal.close();
        displayResults(response);
        $('#emptyState').hide();
        $('#resultsContainer').show();
        $('#refreshBtn, #exportBtn').prop('disabled', false);
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Erreur',
          text: 'Impossible de charger les résultats'
        });
      }
    });
  };

  // Display results
  function displayResults(data) {
    // Update KPIs
    $('#totalVotes').text(data.stats.total_votes.toLocaleString());
    $('#totalVotesPercent').text('100%');
    $('#participationRate').text(data.stats.participation_rate + '%');
    $('#participationTrend').text('+' + data.stats.participation_trend + '%');
    $('#processedStations').text(data.stats.processed_stations);
    $('#stationsProgress').text(Math.round((data.stats.processed_stations / data.stats.total_stations) * 100) + '%');
    $('#electionStatus').text(data.election.status);
    $('#lastUpdate').text('Il y a ' + data.stats.last_update);

    // Update chart
    updateChart(data.candidates);
    
    // Update ranking
    updateRanking(data.candidates);
    
    // Update table
    updateResultsTable(data.stations);
    
    // Update filters
    updateFilters(data.stations);
  }

  // Update chart
  function updateChart(candidates) {
    var chartData = candidates.map(function(candidate) {
      return {
        name: candidate.name,
        y: candidate.votes,
        color: candidate.color || getRandomColor()
      };
    });

    var options = {
      series: chartData.map(c => c.y),
      labels: chartData.map(c => c.name),
      colors: chartData.map(c => c.color),
      chart: {
        type: 'pie',
        height: 350
      },
      plotOptions: {
        pie: {
          donut: {
            size: '0%'
          }
        }
      },
      dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
          return opts.w.config.series[opts.seriesIndex].toLocaleString() + ' votes (' + val.toFixed(1) + '%)';
        }
      },
      legend: {
        position: 'bottom'
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val.toLocaleString() + ' votes';
          }
        }
      }
    };

    if (resultsChart) {
      resultsChart.destroy();
    }
    
    resultsChart = new ApexCharts(document.querySelector("#resultsChart"), options);
    resultsChart.render();
  }

  // Update ranking
  function updateRanking(candidates) {
    var sortedCandidates = candidates.sort((a, b) => b.votes - a.votes);
    var html = '';
    
    sortedCandidates.forEach(function(candidate, index) {
      var position = index + 1;
      var badgeClass = position === 1 ? 'bg-warning' : position === 2 ? 'bg-secondary' : position === 3 ? 'bg-info' : 'bg-light';
      var percentage = ((candidate.votes / sortedCandidates.reduce((sum, c) => sum + c.votes, 0)) * 100).toFixed(1);
      
      html += '<div class="d-flex align-items-center mb-3">' +
        '<span class="badge ' + badgeClass + ' rounded-pill me-3" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">' + position + '</span>' +
        '<div class="flex-grow-1">' +
        '<div class="d-flex justify-content-between align-items-center">' +
        '<span class="fw-semibold">' + candidate.name + '</span>' +
        '<span class="badge bg-label-primary">' + percentage + '%</span>' +
        '</div>' +
        '<div class="progress mt-1" style="height: 6px;">' +
        '<div class="progress-bar" style="width: ' + percentage + '%; background-color: ' + (candidate.color || '#007bff') + '"></div>' +
        '</div>' +
        '<small class="text-muted">' + candidate.votes.toLocaleString() + ' votes</small>' +
        '</div>' +
        '</div>';
    });
    
    $('#candidateRanking').html(html);
  }

  // Update results table
  function updateResultsTable(stations) {
    if (resultsTable) {
      resultsTable.destroy();
    }

    resultsTable = $('#resultsTable').DataTable({
      data: stations,
      columns: [
        { 
          data: 'name',
          render: function(data, type, row) {
            return '<div class="d-flex flex-column">' +
              '<span class="fw-semibold">' + row.code + '</span>' +
              '<small class="text-muted">' + data + '</small>' +
              '</div>';
          }
        },
        { 
          data: 'registered_voters',
          render: function(data) {
            return data.toLocaleString();
          }
        },
        { 
          data: 'total_votes',
          render: function(data) {
            return data.toLocaleString();
          }
        },
        { 
          data: 'participation_rate',
          render: function(data) {
            var colorClass = data > 70 ? 'success' : data > 50 ? 'warning' : 'danger';
            return '<span class="badge bg-label-' + colorClass + '">' + data + '%</span>';
          }
        },
        { 
          data: 'valid_votes',
          render: function(data) {
            return data.toLocaleString();
          }
        },
        { 
          data: 'invalid_votes',
          render: function(data) {
            return data.toLocaleString();
          }
        },
        { 
          data: 'status',
          render: function(data) {
            var colors = {
              'pending': 'warning',
              'submitted': 'info',
              'validated': 'success',
              'published': 'primary'
            };
            var labels = {
              'pending': 'En attente',
              'submitted': 'Soumis',
              'validated': 'Validé',
              'published': 'Publié'
            };
            return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + 
                   (labels[data] || data) + '</span>';
          }
        },
        {
          data: null,
          orderable: false,
          render: function(data, type, row) {
            return '<div class="dropdown">' +
              '<button class="btn btn-sm btn-icon btn-secondary" data-bs-toggle="dropdown">' +
              '<i class="mdi mdi-dots-vertical"></i>' +
              '</button>' +
              '<ul class="dropdown-menu dropdown-menu-end">' +
              '<li><a class="dropdown-item" href="#" onclick="viewStationDetails(' + row.id + ')">Voir détails</a></li>' +
              '<li><a class="dropdown-item" href="#" onclick="validateStation(' + row.id + ')">Valider</a></li>' +
              '<li><a class="dropdown-item" href="#" onclick="editStationResults(' + row.id + ')">Modifier</a></li>' +
              '</ul>' +
              '</div>';
          }
        }
      ],
      order: [[0, 'asc']],
      language: {
        search: '',
        searchPlaceholder: 'Rechercher...'
      }
    });
  }

  // Update filters
  function updateFilters(stations) {
    var stationOptions = '<option value="">Tous les bureaux</option>';
    stations.forEach(function(station) {
      stationOptions += '<option value="' + station.id + '">' + station.code + ' - ' + station.name + '</option>';
    });
    $('#stationFilter').html(stationOptions);
  }

  // Switch chart type
  window.switchChart = function(type) {
    $('.btn-group .btn').removeClass('active');
    $('button[onclick="switchChart(\'' + type + '\')"]').addClass('active');
    
    if (resultsChart && currentElectionId) {
      // Update chart type and re-render
      var newOptions = {
        chart: {
          type: type === 'donut' ? 'donut' : type === 'bar' ? 'bar' : 'pie'
        }
      };
      
      if (type === 'donut') {
        newOptions.plotOptions = {
          pie: {
            donut: {
              size: '70%'
            }
          }
        };
      }
      
      resultsChart.updateOptions(newOptions);
    }
  };

  // Refresh results
  window.refreshResults = function() {
    if (currentElectionId) {
      loadResults();
    }
  };

  // Export results
  window.exportResults = function(format) {
    if (!currentElectionId) return;
    
    var url = "{{ route('results.export', '') }}/" + currentElectionId + "?format=" + format;
    window.open(url, '_blank');
  };

  // Consolidate results
  window.consolidateResults = function() {
    if (!currentElectionId) return;
    
    Swal.fire({
      title: 'Consolider les résultats',
      text: 'Cette action va consolider tous les résultats validés. Continuer?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Oui, consolider',
      cancelButtonText: 'Annuler'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "{{ route('results.consolidate', '') }}/" + currentElectionId,
          method: 'GET',
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Succès',
              text: 'Résultats consolidés avec succès'
            });
            $('#publishBtn').prop('disabled', false);
            refreshResults();
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Erreur',
              text: 'Erreur lors de la consolidation'
            });
          }
        });
      }
    });
  };

  // Publish results
  window.publishResults = function() {
    if (!currentElectionId) return;
    
    Swal.fire({
      title: 'Publier les résultats',
      text: 'Cette action rendra les résultats publics et définitifs. Continuer?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Oui, publier',
      cancelButtonText: 'Annuler'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "{{ route('results.publish', '') }}/" + currentElectionId,
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Succès',
              text: 'Résultats publiés avec succès'
            });
            refreshResults();
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Erreur',
              text: 'Erreur lors de la publication'
            });
          }
        });
      }
    });
  };

  // View station details
  window.viewStationDetails = function(stationId) {
    // Load and show station details modal
    $('#stationDetailsModal').modal('show');
  };

  // Validate station
  window.validateStation = function(stationId) {
    Swal.fire({
      title: 'Valider les résultats',
      text: 'Confirmer la validation des résultats de ce bureau?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Valider',
      cancelButtonText: 'Annuler'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "{{ route('results.validate', ['election' => '', 'station' => '']) }}".replace('', currentElectionId).replace('', stationId),
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Succès',
              text: 'Résultats validés'
            });
            refreshResults();
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Erreur',
              text: 'Erreur lors de la validation'
            });
          }
        });
      }
    });
  };

  // Helper function for random colors
  function getRandomColor() {
    var colors = ['#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8', '#6f42c1', '#e83e8c', '#fd7e14'];
    return colors[Math.floor(Math.random() * colors.length)];
  }

  // Filter handlers
  $('#stationFilter, #statusFilter').on('change', function() {
    if (resultsTable) {
      resultsTable.draw();
    }
  });
});
</script>
@endsection
