@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Rapports & Analytics - SIGESC')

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
        <i class="mdi mdi-chart-line text-primary me-1"></i>
        Dashboard Rapports & Analytics
      </h4>
      <p class="text-muted mb-0">Analytics avancés et rapports globaux de tous les services consulaires</p>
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
          <li><a class="dropdown-item" href="?module=all">Tous les modules</a></li>
          <li><a class="dropdown-item" href="?module=consular_cards">Cartes consulaires</a></li>
          <li><a class="dropdown-item" href="?module=visas">Visas</a></li>
        </ul>
      </div>
      <button class="btn btn-primary" onclick="exportReports()">
        <i class="mdi mdi-download me-1"></i> Exporter
      </button>
      <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Tous les rapports
      </a>
    </div>
  </div>

  <!-- Alertes système -->
  @if(isset($alerts) && count($alerts) > 0)
  <div class="row mb-4">
    @foreach($alerts as $alert)
    <div class="col-md-4 mb-2">
      <div class="alert alert-{{ $alert['type'] === 'warning' ? 'warning' : ($alert['type'] === 'info' ? 'info' : 'success') }} alert-dismissible" role="alert">
        <i class="mdi mdi-{{ $alert['type'] === 'warning' ? 'alert-circle' : ($alert['type'] === 'info' ? 'information' : 'check-circle') }} me-2"></i>
        <strong>{{ $alert['count'] }}</strong> {{ $alert['message'] }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
    @endforeach
  </div>
  @endif

  <!-- KPIs Globaux -->
  <div class="row mb-4">
    <!-- Rapports générés -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-file-chart text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="#">Détails</a>
                <a class="dropdown-item" href="#">Exporter</a>
              </div>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Rapports Générés</span>
          <h3 class="card-title mb-2">{{ number_format($globalStats['total_reports_generated'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +15.2% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Modules actifs -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-view-module text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Modules Actifs</span>
          <h3 class="card-title mb-2">{{ $globalStats['active_modules'] ?? 0 }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-check-circle"></i> 
            100% opérationnels
          </small>
        </div>
      </div>
    </div>

    <!-- Revenus totaux -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-currency-usd text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Revenus Totaux</span>
          <h3 class="card-title mb-2">{{ number_format($globalStats['total_revenue'] ?? 0) }} FCFA</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $chartsData['revenue_trends']['growth_rate'] ?? 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Efficacité -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-speedometer text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Efficacité</span>
          <h3 class="card-title mb-2">{{ $globalStats['processing_efficiency'] ?? 0 }}%</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-arrow-up"></i> 
            Excellent
          </small>
        </div>
      </div>
    </div>

    <!-- Satisfaction -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-star text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Satisfaction</span>
          <h3 class="card-title mb-2">{{ $globalStats['user_satisfaction'] ?? 0 }}/5</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-heart"></i> 
            Très bien
          </small>
        </div>
      </div>
    </div>

    <!-- Uptime système -->
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-server text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Uptime Système</span>
          <h3 class="card-title mb-2">{{ $globalStats['system_uptime'] ?? 0 }}%</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-check-circle"></i> 
            Stable
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques principaux -->
  <div class="row mb-4">
    <!-- Évolution mensuelle -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Évolution Mensuelle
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

    <!-- Distribution des services -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-info me-2"></i>
            Distribution des Services
          </h5>
        </div>
        <div class="card-body">
          <div id="serviceDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Analytics par module -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-view-module text-primary me-2"></i>
            Analytics par Module
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            @if(isset($moduleAnalytics))
            @foreach($moduleAnalytics as $module => $data)
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <div class="border rounded p-3 h-100">
                <div class="d-flex align-items-center mb-2">
                  <i class="mdi mdi-{{ $module === 'consular_cards' ? 'card-account-details' : ($module === 'visas' ? 'airplane' : ($module === 'civil_status' ? 'file-document' : ($module === 'legalization' ? 'certificate' : 'file-multiple'))) }} text-primary me-2"></i>
                  <span class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $module)) }}</span>
                </div>
                <div class="mb-1">
                  <small class="text-muted">Demandes</small>
                  <div class="fw-semibold">{{ number_format($data['count']) }}</div>
                </div>
                <div class="mb-1">
                  <small class="text-muted">Revenus</small>
                  <div class="fw-semibold">{{ number_format($data['revenue']) }} FCFA</div>
                </div>
                <div>
                  <small class="text-success">
                    <i class="mdi mdi-trending-up"></i> +{{ $data['growth'] }}%
                  </small>
                </div>
              </div>
            </div>
            @endforeach
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Rapports populaires et Performance agents -->
  <div class="row mb-4">
    <!-- Rapports les plus consultés -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-eye text-info me-2"></i>
            Rapports les Plus Consultés
          </h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-borderless">
              <tbody>
                @if(isset($popularReports))
                @foreach($popularReports as $report)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <i class="mdi mdi-file-chart text-primary me-2"></i>
                      <div>
                        <div class="fw-semibold">{{ $report['name'] }}</div>
                        <small class="text-muted">{{ ucfirst($report['type']) }}</small>
                      </div>
                    </div>
                  </td>
                  <td class="text-end">
                    <span class="badge bg-primary">{{ $report['views'] }} vues</span>
                  </td>
                </tr>
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Performance des agents -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-star text-warning me-2"></i>
            Performance des Agents
          </h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-borderless">
              <tbody>
                @if(isset($agentPerformance))
                @foreach($agentPerformance as $agent)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial bg-primary">{{ substr($agent['name'], -1) }}</span>
                      </div>
                      <div>
                        <div class="fw-semibold">{{ $agent['name'] }}</div>
                        <small class="text-muted">{{ $agent['processed'] }} traités</small>
                      </div>
                    </div>
                  </td>
                  <td class="text-end">
                    <div class="fw-semibold">{{ $agent['efficiency'] }}%</div>
                    <div class="text-warning">
                      @for($i = 1; $i <= 5; $i++)
                        <i class="mdi mdi-star{{ $i <= floor($agent['rating']) ? '' : '-outline' }}"></i>
                      @endfor
                    </div>
                  </td>
                </tr>
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Temps de traitement -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-clock-outline text-success me-2"></i>
            Temps de Traitement par Service
          </h5>
        </div>
        <div class="card-body">
          <div id="processingTimesChart"></div>
        </div>
      </div>
    </div>
  </div>

</div>

@section('page-script')
<script>
// Données pour les graphiques
const monthlyData = @json($chartsData['monthly_evolution'] ?? []);
const serviceData = @json($chartsData['service_distribution'] ?? []);
const processingData = @json($chartsData['processing_times'] ?? []);

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: monthlyData.datasets || [
    {
      name: 'Demandes traitées',
      data: [120, 135, 142, 158, 167, 189, 201, 225, 234, 248, 267, 289]
    },
    {
      name: 'Revenus (K FCFA)',
      data: [850, 920, 1050, 1180, 1250, 1340, 1420, 1580, 1650, 1720, 1890, 2100]
    }
  ],
  chart: {
    type: 'line',
    height: 350,
    toolbar: {
      show: true
    }
  },
  colors: ['#696cff', '#03c3ec'],
  xaxis: {
    categories: monthlyData.labels || ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
  },
  stroke: {
    curve: 'smooth',
    width: 3
  },
  markers: {
    size: 6
  },
  legend: {
    position: 'top'
  }
};

const monthlyEvolutionChart = new ApexCharts(document.querySelector('#monthlyEvolutionChart'), monthlyEvolutionOptions);
monthlyEvolutionChart.render();

// Graphique distribution des services
const serviceDistributionOptions = {
  series: serviceData.data || [45.2, 28.7, 14.3, 8.1, 3.7],
  chart: {
    type: 'donut',
    height: 300
  },
  labels: serviceData.labels || ['Cartes Consulaires', 'Visas', 'État Civil', 'Légalisation', 'Certificats'],
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d'],
  legend: {
    position: 'bottom'
  },
  plotOptions: {
    pie: {
      donut: {
        size: '60%'
      }
    }
  }
};

const serviceDistributionChart = new ApexCharts(document.querySelector('#serviceDistributionChart'), serviceDistributionOptions);
serviceDistributionChart.render();

// Graphique temps de traitement
const processingTimesOptions = {
  series: [
    {
      name: 'Temps moyen (jours)',
      data: Object.values(processingData).map(item => item.avg) || [3.2, 7.8, 2.1, 4.5]
    },
    {
      name: 'Objectif (jours)',
      data: Object.values(processingData).map(item => item.target) || [5.0, 10.0, 3.0, 7.0]
    }
  ],
  chart: {
    type: 'bar',
    height: 300
  },
  colors: ['#71dd37', '#ff3e1d'],
  xaxis: {
    categories: Object.keys(processingData).map(key => key.replace('_', ' ').toUpperCase()) || ['CARTES', 'VISAS', 'ÉTAT CIVIL', 'LÉGALISATION']
  },
  legend: {
    position: 'top'
  }
};

const processingTimesChart = new ApexCharts(document.querySelector('#processingTimesChart'), processingTimesOptions);
processingTimesChart.render();

// Fonction d'export
function exportReports() {
  Swal.fire({
    title: 'Exporter les rapports',
    text: 'Choisissez le format d\'export',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Excel',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '{{ route("reports.index") }}?export=excel';
    }
  });
}

// Changement de type de graphique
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
@endsection
