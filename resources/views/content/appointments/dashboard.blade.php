@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Rendez-vous & Accueil - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec filtres -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-calendar-clock text-primary me-1"></i>
        Dashboard Rendez-vous & Accueil
      </h4>
      <p class="text-muted mb-0">Gestion temps réel des créneaux et analytics d'accueil</p>
    </div>
    <div class="d-flex gap-2">
      <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-filter-variant me-1"></i> Filtres
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="?period=today">Aujourd'hui</a></li>
          <li><a class="dropdown-item" href="?period=week">Cette semaine</a></li>
          <li><a class="dropdown-item" href="?period=month">Ce mois</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="?service=visa">Visas</a></li>
          <li><a class="dropdown-item" href="?service=passport">Passeports</a></li>
          <li><a class="dropdown-item" href="?service=civil_status">État Civil</a></li>
        </ul>
      </div>
      <button type="button" class="btn btn-outline-info" onclick="refreshDashboard()">
        <i class="mdi mdi-refresh me-1"></i> Actualiser
      </button>
      <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouveau RDV
      </a>
      <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Liste complète
      </a>
    </div>
  </div>

  <!-- Alertes temps réel -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="alert alert-info alert-dismissible" role="alert">
        <i class="mdi mdi-information me-2"></i>
        <strong>Temps réel :</strong> {{ $stats['today'] }} rendez-vous programmés aujourd'hui, {{ $stats['upcoming'] }} à venir.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  </div>

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total rendez-vous -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-calendar-multiple text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('appointments.index') }}">Voir tous les RDV</a></li>
                <li><a class="dropdown-item" href="{{ route('appointments.create') }}">Nouveau RDV</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total Rendez-vous</span>
          <h3 class="card-title text-primary mb-2">{{ number_format($stats['total']) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            {{ $stats['today'] }} aujourd'hui
          </small>
        </div>
      </div>
    </div>

    <!-- RDV à venir -->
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
                <li><a class="dropdown-item" href="{{ route('appointments.index', ['status' => 'scheduled']) }}">Voir les RDV programmés</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">À Venir</span>
          <h3 class="card-title text-warning mb-2">{{ number_format($stats['upcoming']) }}</h3>
          <small class="text-info fw-semibold">
            <i class="mdi mdi-calendar-today"></i> 
            Prochaines 24h
          </small>
        </div>
      </div>
    </div>

    <!-- RDV terminés -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-check-circle text-success" style="font-size: 2.5rem;"></i>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                <i class="mdi mdi-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('appointments.index', ['status' => 'completed']) }}">Voir les RDV terminés</a></li>
              </ul>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Terminés</span>
          <h3 class="card-title text-success mb-2">{{ number_format($stats['completed']) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            Taux de réussite élevé
          </small>
        </div>
      </div>
    </div>

    <!-- Absences (No-show) -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-account-off text-danger" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Absences</span>
          <h3 class="card-title text-danger mb-2">{{ number_format($stats['no_show']) }}</h3>
          <small class="text-muted fw-semibold">
            <i class="mdi mdi-information"></i> 
            Taux: {{ $stats['total'] > 0 ? round(($stats['no_show'] / $stats['total']) * 100, 1) : 0 }}%
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques et Analytics -->
  <div class="row mb-4">
    <!-- Planning temps réel -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-calendar-today text-primary me-2"></i>
            Planning Temps Réel - {{ now()->format('d/m/Y') }}
          </h5>
          <div class="btn-group btn-group-sm" role="group">
            <input type="radio" class="btn-check" name="view-type" id="timeline-view" checked>
            <label class="btn btn-outline-primary" for="timeline-view">Timeline</label>
            <input type="radio" class="btn-check" name="view-type" id="grid-view">
            <label class="btn btn-outline-primary" for="grid-view">Grille</label>
          </div>
        </div>
        <div class="card-body">
          <div id="appointmentsTimeline"></div>
        </div>
      </div>
    </div>

    <!-- Répartition par service -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-success me-2"></i>
            Répartition par Service
          </h5>
        </div>
        <div class="card-body">
          <div id="serviceDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques secondaires -->
  <div class="row mb-4">
    <!-- Évolution hebdomadaire -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-warning me-2"></i>
            Évolution Hebdomadaire
          </h5>
        </div>
        <div class="card-body">
          <div id="weeklyEvolutionChart"></div>
        </div>
      </div>
    </div>

    <!-- Taux de présence -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-bar text-info me-2"></i>
            Taux de Présence par Créneau
          </h5>
        </div>
        <div class="card-body">
          <div id="attendanceRateChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableaux de données -->
  <div class="row mb-4">
    <!-- RDV du jour -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-calendar-today text-primary me-2"></i>
            Rendez-vous d'Aujourd'hui
          </h5>
          <span class="badge bg-primary">{{ $stats['today'] }}</span>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-hover">
              <thead>
                <tr>
                  <th>Heure</th>
                  <th>Citoyen</th>
                  <th>Service</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Les données seront chargées via AJAX -->
                <tr>
                  <td colspan="5" class="text-center py-3">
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

    <!-- Créneaux disponibles -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-clock-plus text-success me-2"></i>
            Créneaux Disponibles
          </h5>
          <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshSlots()">
            <i class="mdi mdi-refresh"></i>
          </button>
        </div>
        <div class="card-body">
          <div id="availableSlots">
            <!-- Les créneaux seront chargés via AJAX -->
            <div class="text-center py-3">
              <div class="spinner-border spinner-border-sm text-success" role="status">
                <span class="visually-hidden">Chargement...</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Actions rapides et outils -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-lightning-bolt text-warning me-2"></i>
            Actions Rapides & Outils
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <a href="{{ route('appointments.create') }}" class="btn btn-primary w-100">
                <i class="mdi mdi-plus me-2"></i>
                Nouveau Rendez-vous
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-warning w-100" onclick="checkInMode()">
                <i class="mdi mdi-qrcode-scan me-2"></i>
                Mode Check-in
              </button>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-info w-100" onclick="manageSlots()">
                <i class="mdi mdi-calendar-edit me-2"></i>
                Gérer Créneaux
              </button>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <button type="button" class="btn btn-success w-100" onclick="exportPlanning()">
                <i class="mdi mdi-download me-2"></i>
                Exporter Planning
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
const serviceStats = @json($serviceStats ?? []);

// Graphique répartition par service
const serviceDistributionOptions = {
  series: Object.values(serviceStats),
  chart: {
    type: 'donut',
    height: 300
  },
  labels: Object.keys(serviceStats).map(key => {
    const labels = {
      'visa': 'Visas',
      'consular_card': 'Cartes Consulaires',
      'civil_status': 'État Civil',
      'legalization': 'Légalisations',
      'passport': 'Passeports',
      'general_inquiry': 'Renseignements'
    };
    return labels[key] || key;
  }),
  colors: ['#696cff', '#8592a3', '#71dd37', '#ff3e1d', '#ffab00', '#03c3ec'],
  legend: {
    position: 'bottom'
  }
};

const serviceDistributionChart = new ApexCharts(document.querySelector('#serviceDistributionChart'), serviceDistributionOptions);
serviceDistributionChart.render();

// Graphique évolution hebdomadaire (données simulées pour l'exemple)
const weeklyData = [
  { day: 'Lun', appointments: 25 },
  { day: 'Mar', appointments: 32 },
  { day: 'Mer', appointments: 28 },
  { day: 'Jeu', appointments: 35 },
  { day: 'Ven', appointments: 30 },
  { day: 'Sam', appointments: 15 },
  { day: 'Dim', appointments: 8 }
];

const weeklyEvolutionOptions = {
  series: [{
    name: 'Rendez-vous',
    data: weeklyData.map(item => item.appointments)
  }],
  chart: {
    type: 'line',
    height: 300,
    toolbar: {
      show: false
    }
  },
  colors: ['#ffab00'],
  dataLabels: {
    enabled: false
  },
  stroke: {
    curve: 'smooth',
    width: 3
  },
  xaxis: {
    categories: weeklyData.map(item => item.day)
  },
  grid: {
    borderColor: '#f1f1f1'
  }
};

const weeklyEvolutionChart = new ApexCharts(document.querySelector('#weeklyEvolutionChart'), weeklyEvolutionOptions);
weeklyEvolutionChart.render();

// Graphique taux de présence par créneau
const attendanceData = [
  { time: '08:00', rate: 85 },
  { time: '09:00', rate: 92 },
  { time: '10:00', rate: 88 },
  { time: '11:00', rate: 95 },
  { time: '14:00', rate: 90 },
  { time: '15:00', rate: 87 },
  { time: '16:00', rate: 82 }
];

const attendanceRateOptions = {
  series: [{
    name: 'Taux de présence (%)',
    data: attendanceData.map(item => item.rate)
  }],
  chart: {
    type: 'bar',
    height: 300,
    toolbar: {
      show: false
    }
  },
  colors: ['#03c3ec'],
  xaxis: {
    categories: attendanceData.map(item => item.time)
  },
  yaxis: {
    min: 0,
    max: 100
  },
  grid: {
    borderColor: '#f1f1f1'
  }
};

const attendanceRateChart = new ApexCharts(document.querySelector('#attendanceRateChart'), attendanceRateOptions);
attendanceRateChart.render();

// Fonctions JavaScript
function refreshDashboard() {
  Swal.fire({
    title: 'Actualisation...',
    text: 'Mise à jour des données en cours',
    allowOutsideClick: false,
    showConfirmButton: false,
    willOpen: () => {
      Swal.showLoading();
    }
  });
  
  setTimeout(() => {
    location.reload();
  }, 2000);
}

function checkInMode() {
  Swal.fire({
    title: 'Mode Check-in',
    text: 'Activer le mode check-in par QR Code ?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Activer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      // Rediriger vers la page de check-in
      window.open('/appointments/checkin-mode', '_blank');
    }
  });
}

function manageSlots() {
  window.location.href = '/appointments/manage-slots';
}

function exportPlanning() {
  Swal.fire({
    title: 'Exporter le planning',
    text: 'Choisissez le format d\'export',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'PDF',
    cancelButtonText: 'Excel'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '{{ route("appointments.index") }}?export=pdf';
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      window.location.href = '{{ route("appointments.index") }}?export=excel';
    }
  });
}

function refreshSlots() {
  // Actualiser les créneaux disponibles via AJAX
  const slotsContainer = document.getElementById('availableSlots');
  slotsContainer.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-success" role="status"></div></div>';
  
  // Simulation d'un appel AJAX
  setTimeout(() => {
    slotsContainer.innerHTML = `
      <div class="row">
        <div class="col-6 mb-2">
          <div class="badge bg-success w-100 p-2">09:30 - Disponible</div>
        </div>
        <div class="col-6 mb-2">
          <div class="badge bg-success w-100 p-2">11:00 - Disponible</div>
        </div>
        <div class="col-6 mb-2">
          <div class="badge bg-success w-100 p-2">14:30 - Disponible</div>
        </div>
        <div class="col-6 mb-2">
          <div class="badge bg-success w-100 p-2">16:00 - Disponible</div>
        </div>
      </div>
    `;
  }, 1000);
}

// Chargement initial des données
document.addEventListener('DOMContentLoaded', function() {
  // Charger les RDV du jour
  loadTodayAppointments();
  
  // Actualisation automatique toutes les 5 minutes
  setInterval(refreshSlots, 300000);
});

function loadTodayAppointments() {
  // Simulation du chargement des RDV du jour
  const tbody = document.querySelector('tbody');
  setTimeout(() => {
    tbody.innerHTML = `
      <tr>
        <td><span class="badge bg-primary">09:00</span></td>
        <td>Jean Dupont</td>
        <td><span class="badge bg-info">Visa</span></td>
        <td><span class="badge bg-success">Confirmé</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
      <tr>
        <td><span class="badge bg-primary">10:30</span></td>
        <td>Marie Martin</td>
        <td><span class="badge bg-warning">Passeport</span></td>
        <td><span class="badge bg-warning">En attente</span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary">
            <i class="mdi mdi-eye"></i>
          </button>
        </td>
      </tr>
    `;
  }, 1500);
}
</script>
@endsection
