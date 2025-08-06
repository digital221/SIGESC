@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard État Civil - SIGESC')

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
        <i class="mdi mdi-file-document text-primary me-1"></i>
        Dashboard État Civil
      </h4>
      <p class="text-muted mb-0">Analytics avancés et gestion des actes d'état civil</p>
    </div>
    <div class="d-flex gap-2">
      <!-- Dropdown pour créer un nouvel acte -->
      <div class="btn-group">
        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="mdi mdi-plus me-1"></i> Nouvel Acte
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('civil-status.births.create') }}">
            <i class="mdi mdi-baby me-2"></i> Acte de Naissance
          </a></li>
          <li><a class="dropdown-item" href="{{ route('civil-status.marriages.create') }}">
            <i class="mdi mdi-heart me-2"></i> Acte de Mariage
          </a></li>
          <li><a class="dropdown-item" href="{{ route('civil-status.deaths.create') }}">
            <i class="mdi mdi-cross me-2"></i> Acte de Décès
          </a></li>
          <li><a class="dropdown-item" href="{{ route('civil-status.recognitions.create') }}">
            <i class="mdi mdi-account-check me-2"></i> Reconnaissance
          </a></li>
        </ul>
      </div>
      <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des actes -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-file-document text-primary" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Actes</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $stats['growth_percentage'] ?? 0 }}% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Naissances -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-baby text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Naissances</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['births'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-baby"></i> 
            {{ $stats['births_this_month'] ?? 0 }} ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Mariages -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-heart text-danger" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Mariages</span>
          <h3 class="card-title text-danger mb-2">{{ number_format($stats['marriages'] ?? 0) }}</h3>
          <small class="text-danger fw-semibold">
            <i class="mdi mdi-heart"></i> 
            {{ $stats['marriages_this_month'] ?? 0 }} ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Décès -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-cross text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Décès</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['deaths'] ?? 0) }}</h3>
          <small class="text-warning fw-semibold">
            <i class="mdi mdi-cross"></i> 
            {{ $stats['deaths_this_month'] ?? 0 }} ce mois
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques -->
  <div class="row mb-4">
    <!-- Évolution mensuelle -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Évolution des Actes (12 derniers mois)
          </h5>
        </div>
        <div class="card-body">
          <div id="monthlyEvolutionChart"></div>
        </div>
      </div>
    </div>

    <!-- Répartition par type -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-success me-2"></i>
            Répartition par Type
          </h5>
        </div>
        <div class="card-body">
          <div id="typeDistributionChart"></div>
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
            Actions Rapides par Service
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('civil-status.births.create') }}" class="btn btn-success w-100">
                <i class="mdi mdi-baby me-2"></i>
                Naissance
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('civil-status.marriages.create') }}" class="btn btn-danger w-100">
                <i class="mdi mdi-heart me-2"></i>
                Mariage
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('civil-status.deaths.create') }}" class="btn btn-warning w-100">
                <i class="mdi mdi-cross me-2"></i>
                Décès
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('civil-status.recognitions.create') }}" class="btn btn-info w-100">
                <i class="mdi mdi-account-check me-2"></i>
                Reconnaissance
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <a href="{{ route('civil-status.corrections.create') }}" class="btn btn-secondary w-100">
                <i class="mdi mdi-pencil me-2"></i>
                Correction
              </a>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <button type="button" class="btn btn-primary w-100" onclick="exportData()">
                <i class="mdi mdi-download me-2"></i>
                Export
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
const monthlyData = [45, 52, 48, 61, 55, 67, 73, 69, 78, 82, 75, 88];
const typeData = [785, 265, 85, 85, 45, 35];

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Total actes',
    data: monthlyData
  }],
  chart: {
    type: 'line',
    height: 300
  },
  colors: ['#696cff'],
  xaxis: {
    categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
  }
};

const monthlyEvolutionChart = new ApexCharts(document.querySelector('#monthlyEvolutionChart'), monthlyEvolutionOptions);
monthlyEvolutionChart.render();

// Graphique répartition par type
const typeDistributionOptions = {
  series: typeData,
  chart: {
    type: 'donut',
    height: 300
  },
  labels: ['Naissances', 'Mariages', 'Décès', 'Reconnaissances', 'Corrections', 'Autres'],
  colors: ['#71dd37', '#ff3e1d', '#ffab00', '#03c3ec', '#8592a3', '#696cff']
};

const typeDistributionChart = new ApexCharts(document.querySelector('#typeDistributionChart'), typeDistributionOptions);
typeDistributionChart.render();

function exportData() {
  Swal.fire({
    title: 'Exporter les données',
    text: 'Export en cours...',
    icon: 'success'
  });
}
</script>
@endsection
