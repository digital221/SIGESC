@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Légalisation - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-certificate text-primary me-1"></i>
        Dashboard Légalisation
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des légalisations de documents</p>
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
          <li><a class="dropdown-item" href="?type=academic">Académiques</a></li>
          <li><a class="dropdown-item" href="?type=commercial">Commerciaux</a></li>
          <li><a class="dropdown-item" href="?type=personal">Personnels</a></li>
        </ul>
      </div>
      <a href="{{ route('legalizations.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Demande
      </a>
      <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes et notifications -->
  @if(isset($stats['urgent_pending']) && $stats['urgent_pending'] > 0)
  <div class="alert alert-warning alert-dismissible mb-4" role="alert">
    <i class="mdi mdi-alert-circle me-2"></i>
    <strong>Attention !</strong> {{ $stats['urgent_pending'] }} demande(s) de légalisation urgente(s) en attente.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des demandes -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-certificate text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('legalizations.index') }}">Voir toutes les demandes</a></li>
                <li><a class="dropdown-item" href="{{ route('legalizations.create') }}">Nouvelle demande</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Demandes</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $stats['growth_percentage'] ?? 0 }}% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- En cours de traitement -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-clock-outline text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En Cours</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['in_progress'] ?? 0) }}</h3>
          <small class="text-warning fw-semibold">
            <i class="mdi mdi-alert-circle"></i> 
            {{ $stats['urgent_pending'] ?? 0 }} urgente(s)
          </small>
        </div>
      </div>
    </div>

    <!-- Légalisées -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-check-circle text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Légalisées</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['legalized'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            Taux: {{ $stats['total'] > 0 ? round(($stats['legalized'] / $stats['total']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Revenus générés -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-currency-usd text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Revenus Générés</span>
          <h3 class="card-title text-info mb-2">{{ number_format($stats['total_revenue'] ?? 0) }} FCFA</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            Ce mois: {{ number_format($stats['monthly_revenue'] ?? 0) }} FCFA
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
            Évolution des Légalisations (12 derniers mois)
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
    <!-- Types de documents -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-file-multiple text-warning me-2"></i>
            Types de Documents
          </h5>
        </div>
        <div class="card-body">
          <div id="documentTypeChart"></div>
        </div>
      </div>
    </div>

    <!-- Performance agents -->
    <div class="col-lg-6 col-12 mb-4">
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
              <a href="{{ route('legalizations.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouvelle Demande
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('legalizations.index', ['status' => 'pending']) }}" class="btn btn-warning w-100">
                <i class="mdi mdi-clock-outline me-2"></i>
                Traiter les Attentes
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('legalizations.index', ['urgent' => 1]) }}" class="btn btn-danger w-100">
                <i class="mdi mdi-alert-circle me-2"></i>
                Demandes Urgentes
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
// Graphiques ApexCharts
const monthlyData = [35, 42, 38, 51, 45, 57, 63, 59, 68, 72, 65, 78];
const statusData = [245, 85, 425, 18, 12];
const documentTypeData = [185, 142, 98, 75, 45];

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Légalisations',
    data: monthlyData
  }],
  chart: {
    type: 'line',
    height: 300,
    toolbar: { show: true }
  },
  colors: ['#696cff'],
  dataLabels: { enabled: false },
  stroke: { curve: 'smooth', width: 3 },
  xaxis: {
    categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
  },
  grid: { borderColor: '#f1f1f1' }
};

const monthlyEvolutionChart = new ApexCharts(document.querySelector('#monthlyEvolutionChart'), monthlyEvolutionOptions);
monthlyEvolutionChart.render();

// Graphique répartition par statut
const statusDistributionOptions = {
  series: statusData,
  chart: { type: 'donut', height: 300 },
  labels: ['En attente', 'En cours', 'Légalisée', 'Rejetée', 'Annulée'],
  colors: ['#696cff', '#ffab00', '#71dd37', '#ff3e1d', '#8592a3'],
  legend: { position: 'bottom' }
};

const statusDistributionChart = new ApexCharts(document.querySelector('#statusDistributionChart'), statusDistributionOptions);
statusDistributionChart.render();

// Graphique types de documents
const documentTypeOptions = {
  series: documentTypeData,
  chart: { type: 'pie', height: 300 },
  labels: ['Académiques', 'Commerciaux', 'Personnels', 'Juridiques', 'Autres'],
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d'],
  legend: { position: 'bottom' }
};

const documentTypeChart = new ApexCharts(document.querySelector('#documentTypeChart'), documentTypeOptions);
documentTypeChart.render();

// Graphique performance agents
const agentPerformanceOptions = {
  series: [{
    name: 'Légalisations traitées',
    data: [145, 128, 112, 98]
  }],
  chart: { type: 'bar', height: 300, horizontal: true },
  colors: ['#696cff'],
  xaxis: { categories: ['Agent A', 'Agent B', 'Agent C', 'Agent D'] }
};

const agentPerformanceChart = new ApexCharts(document.querySelector('#agentPerformanceChart'), agentPerformanceOptions);
agentPerformanceChart.render();

// Changement de type de graphique
document.addEventListener('DOMContentLoaded', function() {
  const chartTypeRadios = document.querySelectorAll('input[name="chart-type"]');
  
  chartTypeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      if (this.checked) {
        monthlyEvolutionChart.updateOptions({
          chart: { type: this.id === 'line-chart' ? 'line' : 'bar' }
        });
      }
    });
  });
});

function exportData() {
  Swal.fire({
    title: 'Exporter les données',
    text: 'Export en cours...',
    icon: 'success'
  });
}
</script>
@endsection
