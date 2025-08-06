@extends('layouts/layoutMaster')

@section('title', 'Dashboard Résultats - Gestion Élections')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- Header avec sélection scrutin -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-chart-box text-primary me-2"></i>Dashboard Résultats Électoraux
        </h5>
        <div class="d-flex gap-2">
          <select id="scrutinSelect" class="form-select" style="width: 250px;">
            @foreach($scrutins as $scrutin)
              <option value="{{ $scrutin->id }}" {{ request('scrutin_id') == $scrutin->id ? 'selected' : '' }}>
                {{ $scrutin->title }}
              </option>
            @endforeach
          </select>
          <button type="button" class="btn btn-info" id="modeTempsReel">
            <i class="mdi mdi-television me-1"></i>Mode TV
          </button>
          <button type="button" class="btn btn-success" id="exportResultats">
            <i class="mdi mdi-download me-1"></i>Export
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- KPIs Principaux -->
  <div class="col-12">
    <div class="row g-4 mb-4">
      <div class="col-lg-3 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="mdi mdi-vote"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Total Votes</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1" id="totalVotes">{{ number_format($stats['total_votes']) }}</h6>
                  <small class="text-success fw-semibold">
                    <i class="mdi mdi-arrow-up"></i>
                    <span id="evolutionVotes">+{{ $stats['votes_derniere_heure'] }}</span>
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="mdi mdi-account-group"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Participation</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1" id="tauxParticipation">{{ $stats['taux_participation_global'] }}%</h6>
                  <div class="progress ms-2" style="width: 60px; height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ $stats['taux_participation_global'] }}%"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="mdi mdi-office-building"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Bureaux Fermés</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1" id="bureauxFermes">{{ $stats['bureaux_fermes'] }}</h6>
                  <small class="text-muted">/ {{ $stats['bureaux_fermes'] + $stats['bureaux_ouverts'] }}</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="mdi mdi-alert-circle"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Incidents Actifs</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1" id="incidentsActifs">{{ $stats['incidents_actifs'] }}</h6>
                  @if($stats['incidents_actifs'] > 0)
                    <small class="text-warning fw-semibold">
                      <i class="mdi mdi-alert"></i>
                    </small>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques principaux -->
  <div class="col-12">
    <div class="row g-4 mb-4">
      <!-- Évolution des votes -->
      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between">
            <h5 class="card-title mb-0">Évolution des Votes</h5>
            <div class="dropdown">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="mdi mdi-calendar"></i> Période
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" data-period="1h">Dernière heure</a></li>
                <li><a class="dropdown-item" href="#" data-period="6h">6 dernières heures</a></li>
                <li><a class="dropdown-item" href="#" data-period="24h">24 dernières heures</a></li>
              </ul>
            </div>
          </div>
          <div class="card-body">
            <div id="evolutionVotesChart"></div>
          </div>
        </div>
      </div>

      <!-- Répartition par candidat -->
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <h5 class="card-title mb-0">Répartition Votes</h5>
          </div>
          <div class="card-body">
            <div id="repartitionChart"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Top candidats et bureaux actifs -->
  <div class="col-12">
    <div class="row g-4 mb-4">
      <!-- Top candidats -->
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Classement Candidats</h5>
            <span class="badge bg-label-primary">Top 10</span>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Rang</th>
                    <th>Candidat</th>
                    <th>Votes</th>
                    <th>%</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($topCandidats as $index => $candidat)
                  <tr>
                    <td>
                      <span class="badge bg-label-{{ $index < 3 ? ['success', 'warning', 'info'][$index] : 'secondary' }}">
                        {{ $index + 1 }}
                      </span>
                    </td>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="candidate-number me-2" style="width: 25px; height: 25px; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">
                          {{ $candidat->numero_bulletin }}
                        </div>
                        <div>
                          <div class="fw-semibold">{{ $candidat->nom }} {{ $candidat->prenom }}</div>
                          <small class="text-muted">{{ Str::limit($candidat->parti_politique, 20) }}</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="fw-semibold">{{ number_format($candidat->votes) }}</span>
                    </td>
                    <td>
                      <div class="d-flex align-items-center">
                        <span class="me-2">{{ number_format($candidat->pourcentage ?? 0, 1) }}%</span>
                        <div class="progress" style="width: 40px; height: 6px;">
                          <div class="progress-bar" style="width: {{ $candidat->pourcentage ?? 0 }}%"></div>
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

      <!-- Bureaux les plus actifs -->
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Bureaux les Plus Actifs</h5>
            <span class="badge bg-label-info">Top 10</span>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Bureau</th>
                    <th>Votes</th>
                    <th>Participation</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($bureauxActifs as $bureau)
                  <tr>
                    <td>
                      <div>
                        <div class="fw-semibold">{{ Str::limit($bureau->nom, 25) }}</div>
                        <small class="text-muted">{{ $bureau->ville ?? 'N/A' }}</small>
                      </div>
                    </td>
                    <td>
                      <span class="fw-semibold">{{ number_format($bureau->votes) }}</span>
                    </td>
                    <td>
                      @php
                        $participation = $bureau->participation ?? 0;
                        $color = $participation >= 70 ? 'success' : ($participation >= 50 ? 'warning' : 'danger');
                      @endphp
                      <div class="d-flex align-items-center">
                        <span class="text-{{ $color }} me-2">{{ number_format($participation, 1) }}%</span>
                        <div class="progress" style="width: 40px; height: 6px;">
                          <div class="progress-bar bg-{{ $color }}" style="width: {{ $participation }}%"></div>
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
    </div>
  </div>

  <!-- Détection d'anomalies -->
  @if(count($anomalies) > 0)
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title mb-0 text-warning">
          <i class="mdi mdi-alert-circle me-2"></i>Anomalies Détectées ({{ count($anomalies) }})
        </h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @foreach($anomalies as $anomalie)
          <div class="col-md-6">
            <div class="alert alert-warning mb-0">
              <div class="d-flex align-items-start">
                <i class="mdi mdi-alert-circle me-2 mt-1"></i>
                <div>
                  <h6 class="alert-heading mb-1">{{ $anomalie['type'] }}</h6>
                  <p class="mb-1">{{ $anomalie['description'] }}</p>
                  <small class="text-muted">{{ $anomalie['details'] }}</small>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Actions rapides -->
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Actions Rapides</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @can('elections.resultats.manage')
          <div class="col-md-3">
            <button type="button" class="btn btn-primary w-100" id="consoliderResultats">
              <i class="mdi mdi-check-circle me-1"></i>
              Consolider Résultats
            </button>
          </div>
          @endcan
          
          @can('elections.resultats.publish')
          <div class="col-md-3">
            <button type="button" class="btn btn-success w-100" id="publierResultats">
              <i class="mdi mdi-publish me-1"></i>
              Publier Résultats
            </button>
          </div>
          @endcan
          
          <div class="col-md-3">
            <button type="button" class="btn btn-info w-100" onclick="window.open('{{ route('elections.resultats.temps-reel', ['mode' => 'tv']) }}', '_blank')">
              <i class="mdi mdi-television me-1"></i>
              Mode TV
            </button>
          </div>
          
          <div class="col-md-3">
            <button type="button" class="btn btn-outline-secondary w-100" id="actualiserDonnees">
              <i class="mdi mdi-refresh me-1"></i>
              Actualiser
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Export des Résultats</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="exportForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Format d'export</label>
            <select name="format" class="form-select" required>
              <option value="pdf">PDF Officiel</option>
              <option value="excel">Excel</option>
              <option value="csv">CSV</option>
              <option value="json">JSON</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Type de rapport</label>
            <select name="type" class="form-select" required>
              <option value="complet">Rapport Complet</option>
              <option value="resume">Résumé Exécutif</option>
              <option value="par_bureau">Détail par Bureau</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-download me-1"></i>Télécharger
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
let evolutionChart, repartitionChart;
let currentScrutinId = {{ request('scrutin_id') ?: 'null' }};

$(document).ready(function() {
  initCharts();
  
  // Auto-refresh toutes les 30 secondes
  setInterval(updateDashboard, 30000);
  
  // Événements
  $('#scrutinSelect').on('change', function() {
    currentScrutinId = $(this).val();
    updateDashboard();
  });
  
  $('#exportResultats').on('click', function() {
    $('#exportModal').modal('show');
  });
  
  $('#actualiserDonnees').on('click', updateDashboard);
});

function initCharts() {
  // Graphique évolution des votes
  const evolutionOptions = {
    series: [{
      name: 'Votes',
      data: @json(array_values($evolution->toArray()))
    }],
    chart: {
      type: 'area',
      height: 300,
      toolbar: { show: false }
    },
    dataLabels: { enabled: false },
    stroke: {
      curve: 'smooth',
      width: 2
    },
    colors: ['#007bff'],
    fill: {
      type: 'gradient',
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.7,
        opacityTo: 0.3
      }
    },
    xaxis: {
      categories: @json(array_keys($evolution->toArray())),
      labels: {
        formatter: function(value) {
          return new Date(value).toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});
        }
      }
    },
    yaxis: {
      labels: {
        formatter: function(value) {
          return Math.round(value).toLocaleString();
        }
      }
    },
    tooltip: {
      x: {
        formatter: function(value) {
          return new Date(value).toLocaleString('fr-FR');
        }
      }
    }
  };
  
  evolutionChart = new ApexCharts(document.querySelector("#evolutionVotesChart"), evolutionOptions);
  evolutionChart.render();
  
  // Graphique répartition candidats
  const candidatsData = @json($topCandidats->take(5));
  const repartitionOptions = {
    series: candidatsData.map(c => c.votes),
    chart: {
      type: 'donut',
      height: 300
    },
    labels: candidatsData.map(c => `${c.nom} ${c.prenom}`),
    colors: ['#28a745', '#007bff', '#ffc107', '#dc3545', '#6c757d'],
    legend: {
      position: 'bottom',
      fontSize: '12px'
    },
    plotOptions: {
      pie: {
        donut: {
          size: '60%',
          labels: {
            show: true,
            total: {
              show: true,
              label: 'Total Votes',
              formatter: function(w) {
                return w.globals.seriesTotals.reduce((a, b) => a + b, 0).toLocaleString();
              }
            }
          }
        }
      }
    },
    tooltip: {
      y: {
        formatter: function(value) {
          return value.toLocaleString() + ' votes';
        }
      }
    }
  };
  
  repartitionChart = new ApexCharts(document.querySelector("#repartitionChart"), repartitionOptions);
  repartitionChart.render();
}

function updateDashboard() {
  const params = currentScrutinId ? `?scrutin_id=${currentScrutinId}` : '';
  
  // Actualiser les KPIs
  fetch(`{{ route('elections.votes.statistiques-temps-reel') }}${params}`)
    .then(response => response.json())
    .then(data => {
      $('#totalVotes').text(data.votes_total.toLocaleString());
      $('#evolutionVotes').text(`+${data.votes_derniere_heure}`);
      
      // Mettre à jour les graphiques
      updateCharts(data);
    })
    .catch(error => console.error('Erreur mise à jour:', error));
}

function updateCharts(data) {
  // Mettre à jour le graphique d'évolution
  if (data.evolution_horaire) {
    evolutionChart.updateSeries([{
      name: 'Votes',
      data: Object.values(data.evolution_horaire)
    }]);
    
    evolutionChart.updateOptions({
      xaxis: {
        categories: Object.keys(data.evolution_horaire)
      }
    });
  }
  
  // Mettre à jour le graphique de répartition
  if (data.repartition_candidats) {
    const topCandidats = data.repartition_candidats.slice(0, 5);
    repartitionChart.updateSeries(topCandidats.map(c => c.votes));
    repartitionChart.updateOptions({
      labels: topCandidats.map(c => `${c.nom} ${c.prenom}`)
    });
  }
}

// Actions rapides
$('#consoliderResultats').on('click', function() {
  if (!currentScrutinId) {
    toastr.error('Veuillez sélectionner un scrutin');
    return;
  }
  
  Swal.fire({
    title: 'Consolider les résultats ?',
    text: 'Cette action va finaliser les résultats du scrutin.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, consolider',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      consoliderResultats();
    }
  });
});

function consoliderResultats() {
  fetch('{{ route("elections.resultats.consolider") }}', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      scrutin_id: currentScrutinId
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      Swal.fire('Succès', data.message, 'success');
      updateDashboard();
    } else {
      Swal.fire('Erreur', data.message, 'error');
    }
  })
  .catch(error => {
    Swal.fire('Erreur', 'Erreur lors de la consolidation', 'error');
  });
}

$('#publierResultats').on('click', function() {
  if (!currentScrutinId) {
    toastr.error('Veuillez sélectionner un scrutin');
    return;
  }
  
  Swal.fire({
    title: 'Publier les résultats ?',
    text: 'Les résultats seront visibles publiquement.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Oui, publier',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      publierResultats();
    }
  });
});

function publierResultats() {
  fetch('{{ route("elections.resultats.publier") }}', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      scrutin_id: currentScrutinId
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        title: 'Résultats Publiés !',
        text: data.message,
        icon: 'success',
        confirmButtonText: 'Voir les résultats publics'
      }).then(() => {
        if (data.url_public) {
          window.open(data.url_public, '_blank');
        }
      });
    } else {
      Swal.fire('Erreur', data.message, 'error');
    }
  })
  .catch(error => {
    Swal.fire('Erreur', 'Erreur lors de la publication', 'error');
  });
}

// Export
$('#exportForm').on('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  formData.append('scrutin_id', currentScrutinId);
  
  const params = new URLSearchParams(formData).toString();
  const url = `{{ route('elections.resultats.export') }}?${params}`;
  
  window.open(url, '_blank');
  $('#exportModal').modal('hide');
});

// Changement de période pour l'évolution
$(document).on('click', '[data-period]', function(e) {
  e.preventDefault();
  const period = $(this).data('period');
  
  // Mettre à jour le graphique avec la nouvelle période
  // À implémenter selon les besoins
  console.log('Changement période:', period);
});
</script>
@endsection
