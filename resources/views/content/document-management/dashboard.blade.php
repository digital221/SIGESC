@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard GED - SIGESC')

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
        <i class="mdi mdi-folder-multiple text-primary me-1"></i>
        Dashboard GED
      </h4>
      <p class="text-muted mb-0">Gestion électronique des documents - Analytics avancés</p>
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
          <li><a class="dropdown-item" href="?category=administrative">Administratifs</a></li>
          <li><a class="dropdown-item" href="?category=legal">Juridiques</a></li>
          <li><a class="dropdown-item" href="?category=personal">Personnels</a></li>
        </ul>
      </div>
      <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouveau Document
      </a>
      <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total des documents -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-file-multiple text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('document-management.index') }}">Voir tous les documents</a></li>
                <li><a class="dropdown-item" href="{{ route('documents.create') }}">Nouveau document</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Documents</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +{{ $stats['growth_percentage'] ?? 0 }}% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Documents actifs -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-file-check text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Documents Actifs</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['active'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-check-circle"></i> 
            Taux: {{ $stats['total'] > 0 ? round(($stats['active'] / $stats['total']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>

    <!-- Documents partagés -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-share-variant text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Documents Partagés</span>
          <h3 class="card-title text-info mb-2">{{ number_format($stats['shared'] ?? 0) }}</h3>
          <small class="text-info fw-semibold">
            <i class="mdi mdi-share-variant"></i> 
            {{ $stats['shared_this_month'] ?? 0 }} ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Espace utilisé -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-harddisk text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Espace Utilisé</span>
          <h3 class="card-title text-warning mb-2">{{ $stats['storage_used'] ?? '0 GB' }}</h3>
          <small class="text-warning fw-semibold">
            <i class="mdi mdi-database"></i> 
            sur {{ $stats['storage_total'] ?? '100 GB' }}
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
            Évolution des Documents (12 derniers mois)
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

    <!-- Répartition par catégorie -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-success me-2"></i>
            Répartition par Catégorie
          </h5>
        </div>
        <div class="card-body">
          <div id="categoryDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques secondaires -->
  <div class="row mb-4">
    <!-- Types de fichiers -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-file-chart text-warning me-2"></i>
            Types de Fichiers
          </h5>
        </div>
        <div class="card-body">
          <div id="fileTypeChart"></div>
        </div>
      </div>
    </div>

    <!-- Activité utilisateurs -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group text-primary me-2"></i>
            Activité Utilisateurs
          </h5>
        </div>
        <div class="card-body">
          <div id="userActivityChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableaux de données -->
  <div class="row mb-4">
    <!-- Documents récents -->
    <div class="col-lg-12 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-file-clock text-info me-2"></i>
            Documents Récents
          </h5>
          <a href="{{ route('document-management.index') }}" class="btn btn-sm btn-outline-primary">
            Voir tout
          </a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Document</th>
                  <th>Catégorie</th>
                  <th>Type</th>
                  <th>Taille</th>
                  <th>Créé par</th>
                  <th>Date</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Les données seront chargées dynamiquement -->
                <tr>
                  <td colspan="8" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                      <span class="visually-hidden">Chargement...</span>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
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
              <a href="{{ route('documents.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouveau Document
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-info w-100" onclick="searchDocuments()">
                <i class="mdi mdi-magnify me-2"></i>
                Recherche Avancée
              </button>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-warning w-100" onclick="manageCategories()">
                <i class="mdi mdi-folder-cog me-2"></i>
                Gérer Catégories
              </button>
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
const monthlyData = [125, 142, 138, 165, 158, 178, 195, 182, 205, 218, 198, 235];
const categoryData = [385, 242, 198, 145, 85];
const fileTypeData = [285, 185, 142, 98, 75, 45];

// Graphique évolution mensuelle
const monthlyEvolutionOptions = {
  series: [{
    name: 'Documents ajoutés',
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

// Graphique répartition par catégorie
const categoryDistributionOptions = {
  series: categoryData,
  chart: { type: 'donut', height: 300 },
  labels: ['Administratifs', 'Juridiques', 'Personnels', 'Techniques', 'Autres'],
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d'],
  legend: { position: 'bottom' }
};

const categoryDistributionChart = new ApexCharts(document.querySelector('#categoryDistributionChart'), categoryDistributionOptions);
categoryDistributionChart.render();

// Graphique types de fichiers
const fileTypeOptions = {
  series: fileTypeData,
  chart: { type: 'pie', height: 300 },
  labels: ['PDF', 'Word', 'Excel', 'Images', 'PowerPoint', 'Autres'],
  colors: ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#ff3e1d', '#8592a3'],
  legend: { position: 'bottom' }
};

const fileTypeChart = new ApexCharts(document.querySelector('#fileTypeChart'), fileTypeOptions);
fileTypeChart.render();

// Graphique activité utilisateurs
const userActivityOptions = {
  series: [{
    name: 'Documents créés',
    data: [45, 38, 32, 28, 22]
  }],
  chart: { type: 'bar', height: 300, horizontal: true },
  colors: ['#696cff'],
  xaxis: { categories: ['User A', 'User B', 'User C', 'User D', 'User E'] }
};

const userActivityChart = new ApexCharts(document.querySelector('#userActivityChart'), userActivityOptions);
userActivityChart.render();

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

  // Charger les documents récents
  loadRecentDocuments();
});

function loadRecentDocuments() {
  const tbody = document.querySelector('tbody');
  setTimeout(() => {
    tbody.innerHTML = `
      <tr>
        <td><span class="fw-semibold">Rapport_Mensuel_2024.pdf</span></td>
        <td><span class="badge bg-primary">Administratif</span></td>
        <td>PDF</td>
        <td>2.5 MB</td>
        <td>Admin User</td>
        <td>15/12/2024</td>
        <td><span class="badge bg-success">Actif</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
      <tr>
        <td><span class="fw-semibold">Contrat_Service.docx</span></td>
        <td><span class="badge bg-warning">Juridique</span></td>
        <td>Word</td>
        <td>1.2 MB</td>
        <td>Legal User</td>
        <td>14/12/2024</td>
        <td><span class="badge bg-info">Partagé</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
    `;
  }, 1500);
}

function searchDocuments() {
  Swal.fire({
    title: 'Recherche avancée',
    text: 'Fonctionnalité en cours de développement',
    icon: 'info'
  });
}

function manageCategories() {
  Swal.fire({
    title: 'Gestion des catégories',
    text: 'Fonctionnalité en cours de développement',
    icon: 'info'
  });
}

function exportData() {
  Swal.fire({
    title: 'Exporter les données',
    text: 'Export en cours...',
    icon: 'success'
  });
}
</script>
@endsection
