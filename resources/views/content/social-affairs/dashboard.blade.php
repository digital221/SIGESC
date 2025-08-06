@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Affaires Sociales - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec filtres -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-account-heart text-primary me-1"></i>
        Dashboard Affaires Sociales
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des cas d'assistance sociale</p>
    </div>
    <div class="d-flex gap-2">
      <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-filter-variant me-1"></i> Filtres
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="?period=7">7 derniers jours</a></li>
          <li><a class="dropdown-item" href="?period=30">30 derniers jours</a></li>
          <li><a class="dropdown-item" href="?period=90">3 derniers mois</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="?case_type=assistance">Assistance sociale</a></li>
          <li><a class="dropdown-item" href="?case_type=repatriation">Rapatriements</a></li>
          <li><a class="dropdown-item" href="?case_type=emergency_aid">Aide d'urgence</a></li>
        </ul>
      </div>
      <a href="{{ route('social-affairs.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouveau Cas
      </a>
      <a href="{{ route('social-affairs.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes et notifications -->
  @if($stats['urgent_cases'] > 0)
  <div class="alert alert-warning alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-alert-circle me-2"></i>
    <strong>Attention !</strong> {{ $stats['urgent_cases'] }} cas urgent(s) nécessitent une intervention immédiate.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  @if($stats['overdue_cases'] > 0)
  <div class="alert alert-danger alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-clock-alert me-2"></i>
    <strong>Retard !</strong> {{ $stats['overdue_cases'] }} cas dépassent le délai normal de traitement.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des cas -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-folder-account text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('social-affairs.index') }}">Voir tous les cas</a></li>
                <li><a class="dropdown-item" href="{{ route('social-affairs.create') }}">Nouveau cas</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total des Cas</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total_cases']) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            {{ $stats['completed_this_month'] }} résolus ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Cas en attente -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-clock-outline text-warning" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('social-affairs.index', ['status' => 'pending']) }}">Voir les cas en attente</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En Attente</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['pending_cases']) }}</h3>
          <small class="text-{{ $stats['urgent_cases'] > 0 ? 'danger' : 'muted' }} fw-semibold">
            <i class="mdi mdi-alert-circle"></i> 
            {{ $stats['urgent_cases'] }} urgent(s)
          </small>
        </div>
      </div>
    </div>

    <!-- Montant total demandé -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-currency-usd text-success" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">Rapport financier</a></li>
                <li><a class="dropdown-item" href="#">Exporter</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Montant Demandé</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['total_amount_requested'], 0, ',', ' ') }} FCFA</h3>
          <small class="text-info fw-semibold">
            <i class="mdi mdi-check-circle"></i> 
            {{ number_format($stats['total_amount_approved'], 0, ',', ' ') }} FCFA approuvé
          </small>
        </div>
      </div>
    </div>

    <!-- Délai moyen -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-timer-outline text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Délai Moyen</span>
          <h3 class="card-title text-info mb-2">{{ round($stats['avg_resolution_time']) }} jours</h3>
          <small class="text-{{ $stats['overdue_cases'] > 0 ? 'danger' : 'success' }} fw-semibold">
            <i class="mdi mdi-{{ $stats['overdue_cases'] > 0 ? 'alert-circle' : 'check-circle' }}"></i> 
            {{ $stats['overdue_cases'] }} en retard
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques et Analytics -->
  <div class="row mb-4">
    <!-- Évolution mensuelle -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Évolution des Cas (12 derniers mois)
          </h5>
          <div class="btn-group btn-group-sm" role="group">
            <input type="radio" class="btn-check" name="chart-type" id="line-chart" checked>
            <label class="btn btn-outline-primary" for="line-chart">Ligne</label>
            <input type="radio" class="btn-check" name="chart-type" id="bar-chart">
            <label class="btn btn-outline-primary" for="bar-chart">Barres</label>
          </div>
        </div>
        <div class="card-body">
          <div id="monthlyEvolutionChart"></div>
        </div>
      </div>
    </div>

    <!-- Répartition par statut -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-success me-2"></i>
            Répartition par Statut
          </h5>
        </div>
        <div class="card-body">
          <div id="statusDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques secondaires -->
  <div class="row mb-4">
    <!-- Types de cas -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-pie text-warning me-2"></i>
            Types de Cas
          </h5>
        </div>
        <div class="card-body">
          <div id="caseTypeChart"></div>
        </div>
      </div>
    </div>

    <!-- Priorités -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut-variant text-info me-2"></i>
            Répartition par Priorité
          </h5>
        </div>
        <div class="card-body">
          <div id="priorityChart"></div>
        </div>
      </div>
    </div>

    <!-- Performance agents -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group text-primary me-2"></i>
            Performance Agents
          </h5>
        </div>
        <div class="card-body">
          <div id="agentPerformanceChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableaux de données -->
  <div class="row mb-4">
    <!-- Cas récents nécessitant attention -->
    <div class="col-lg-12 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-alert-circle text-danger me-2"></i>
            Cas Nécessitant une Attention ({{ count($recentCases) }})
          </h5>
          <a href="{{ route('social-affairs.index', ['priority' => 'high']) }}" class="btn btn-sm btn-outline-primary">
            Voir tout
          </a>
        </div>
        <div class="card-body">
          @if($recentCases->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>N° Dossier</th>
                    <th>Bénéficiaire</th>
                    <th>Type de Cas</th>
                    <th>Priorité</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Agent</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($recentCases as $case)
                  <tr>
                    <td>
                      <span class="fw-semibold">{{ $case->case_number }}</span>
                      <br><small class="text-muted">{{ $case->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                      {{ $case->citizen->first_name ?? 'N/A' }} {{ $case->citizen->last_name ?? '' }}
                      @if($case->citizen)
                        <br><small class="text-muted">{{ $case->citizen->card_number }}</small>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-info">
                        {{ ucfirst(str_replace('_', ' ', $case->case_type)) }}
                      </span>
                    </td>
                    <td>
                      <span class="badge bg-{{ $case->priority === 'high' ? 'danger' : ($case->priority === 'medium' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($case->priority) }}
                      </span>
                    </td>
                    <td>
                      <span class="fw-semibold">{{ number_format($case->amount_requested, 0, ',', ' ') }} FCFA</span>
                    </td>
                    <td>
                      <span class="badge bg-warning">
                        {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                      </span>
                    </td>
                    <td>
                      {{ $case->assignedTo->name ?? 'Non assigné' }}
                    </td>
                    <td>
                      <a href="{{ route('social-affairs.show', $case) }}" class="btn btn-sm btn-outline-primary">
                        <i class="mdi mdi-eye"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-4">
              <i class="mdi mdi-check-circle text-success" style="font-size: 3rem;"></i>
              <p class="text-muted mt-2">Aucun cas nécessitant une attention particulière</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Actions rapides -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-lightning-bolt text-warning me-2"></i>
            Actions Rapides
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('social-affairs.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouveau Cas Social
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('social-affairs.index', ['status' => 'submitted']) }}" class="btn btn-warning w-100">
                <i class="mdi mdi-clock-outline me-2"></i>
                Traiter les Soumissions
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('social-affairs.index', ['priority' => 'high']) }}" class="btn btn-danger w-100">
                <i class="mdi mdi-alert-circle me-2"></i>
                Cas Urgents
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-success w-100" onclick="exportData()">
                <i class="mdi mdi-download me-2"></i>
                Exporter Données
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
// Configuration des graphiques ApexCharts
const monthlyData = @json($chartData['monthly_evolution']);
const statusData = @json($chartData['by_status']);
const caseTypeData = @json($chartData['by_type']);
const priorityData = @json($chartData['priority_distribution']);

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Cas sociaux',
    data: monthlyData.map(item => item.count)
  }],
  chart: {
    type: 'line',
    height: 300,
    toolbar: {
      show: true
    }
  },
  colors: ['#696cff'],
  dataLabels: {
    enabled: false
  },
  stroke: {
    curve: 'smooth',
    width: 3
  },
  xaxis: {
    categories: monthlyData.map(item => item.month)
  },
  grid: {
    borderColor: '#f1f1f1'
  }
};

const monthlyEvolutionChart = new ApexCharts(document.querySelector('#monthlyEvolutionChart'), monthlyEvolutionOptions);
monthlyEvolutionChart.render();

// Graphique répartition par statut
const statusDistributionOptions = {
  series: statusData.map(item => item.count),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: statusData.map(item => item.status),
  colors: ['#696cff', '#8592a3', '#71dd37', '#ff3e1d', '#ffab00'],
  legend: {
    position: 'bottom'
  }
};

const statusDistributionChart = new ApexCharts(document.querySelector('#statusDistributionChart'), statusDistributionOptions);
statusDistributionChart.render();

// Graphique types de cas
const caseTypeOptions = {
  series: caseTypeData.map(item => item.count),
  chart: {
    type: 'pie',
    height: 300
  },
  labels: caseTypeData.map(item => item.case_type),
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00'],
  legend: {
    position: 'bottom'
  }
};

const caseTypeChart = new ApexCharts(document.querySelector('#caseTypeChart'), caseTypeOptions);
caseTypeChart.render();

// Graphique priorités
const priorityOptions = {
  series: priorityData.map(item => item.count),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: priorityData.map(item => item.priority),
  colors: ['#ff3e1d', '#ffab00', '#8592a3'],
  legend: {
    position: 'bottom'
  }
};

const priorityChart = new ApexCharts(document.querySelector('#priorityChart'), priorityOptions);
priorityChart.render();

// Fonction d'export des données
function exportData() {
  Swal.fire({
    title: 'Exporter les données',
    text: 'Choisissez le format d\'export',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Excel',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '{{ route("social-affairs.exportExcel") }}';
    }
  });
}

// Changement de type de graphique pour l'évolution mensuelle
document.addEventListener('DOMContentLoaded', function() {
  const chartTypeRadios = document.querySelectorAll('input[name="chart-type"]');
  
  chartTypeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      if (this.checked) {
        monthlyEvolutionChart.updateOptions({
          chart: {
            type: this.id === 'line-chart' ? 'line' : 'bar'
          }
        });
      }
    });
  });
});
</script>
@endsection
