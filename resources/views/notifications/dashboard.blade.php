@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Notifications - SIGESC')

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
  <!-- En-tête avec actions -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC /</span> 
        <i class="mdi mdi-bell-ring text-primary me-1"></i>
        Dashboard Notifications
      </h4>
      <p class="text-muted mb-0">Analytics et gestion avancée des notifications système</p>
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
          <li><a class="dropdown-item" href="?type=system">Système</a></li>
          <li><a class="dropdown-item" href="?type=info">Information</a></li>
          <li><a class="dropdown-item" href="?type=warning">Avertissement</a></li>
        </ul>
      </div>
      <button class="btn btn-primary" onclick="createNotification()">
        <i class="mdi mdi-plus me-1"></i> Nouvelle Notification
      </button>
      <a href="{{ route('notifications.index') }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-format-list-bulleted me-1"></i> Toutes les notifications
      </a>
    </div>
  </div>

  <!-- KPIs Principaux -->
  <div class="row mb-4">
    <!-- Total envoyées -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-send text-primary" style="font-size: 2.5rem;"></i>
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
          <span class="fw-semibold d-block mb-1">Total Envoyées</span>
          <h3 class="card-title mb-2">{{ number_format($stats['total_sent'] ?? 0) }}</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-trending-up"></i> 
            +12.8% ce mois
          </small>
        </div>
      </div>
    </div>

    <!-- Taux de livraison -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-check-circle text-success" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Taux de Livraison</span>
          <h3 class="card-title mb-2">{{ $stats['delivery_rate'] ?? 0 }}%</h3>
          <small class="text-success fw-semibold">
            <i class="mdi mdi-arrow-up"></i> 
            +{{ $chartsData['delivery_rates']['improvement'] ?? 0 }}% vs semaine dernière
          </small>
        </div>
      </div>
    </div>

    <!-- Taux de lecture -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-eye text-info" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Taux de Lecture</span>
          <h3 class="card-title mb-2">{{ $stats['read_rate'] ?? 0 }}%</h3>
          <small class="text-info fw-semibold">
            <i class="mdi mdi-information"></i> 
            {{ number_format($stats['read'] ?? 0) }} lues
          </small>
        </div>
      </div>
    </div>

    <!-- En attente -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="mdi mdi-clock-outline text-warning" style="font-size: 2.5rem;"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En Attente</span>
          <h3 class="card-title mb-2">{{ number_format($stats['pending'] ?? 0) }}</h3>
          <small class="text-warning fw-semibold">
            <i class="mdi mdi-alert-circle"></i> 
            {{ number_format($stats['failed'] ?? 0) }} échecs
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Graphiques principaux -->
  <div class="row mb-4">
    <!-- Activité quotidienne -->
    <div class="col-lg-8 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-line text-primary me-2"></i>
            Activité Quotidienne
          </h5>
          <div class="btn-group btn-group-sm" role="group">
            <input type="radio" class="btn-check" name="activity-chart" id="activity-line" checked>
            <label class="btn btn-outline-primary" for="activity-line">Ligne</label>
            <input type="radio" class="btn-check" name="activity-chart" id="activity-bar">
            <label class="btn btn-outline-primary" for="activity-bar">Barres</label>
          </div>
        </div>
        <div class="card-body">
          <div id="dailyActivityChart"></div>
        </div>
      </div>
    </div>

    <!-- Distribution par type -->
    <div class="col-lg-4 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-chart-donut text-info me-2"></i>
            Distribution par Type
          </h5>
        </div>
        <div class="card-body">
          <div id="typeDistributionChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Analytics par type et Performance de livraison -->
  <div class="row mb-4">
    <!-- Analytics par type -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-tag-multiple text-primary me-2"></i>
            Analytics par Type
          </h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-borderless">
              <thead>
                <tr>
                  <th>Type</th>
                  <th>Nombre</th>
                  <th>Taux de lecture</th>
                  <th>Priorité</th>
                </tr>
              </thead>
              <tbody>
                @if(isset($typeAnalytics))
                @foreach($typeAnalytics as $type => $data)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <i class="mdi mdi-{{ $type === 'system' ? 'cog' : ($type === 'info' ? 'information' : ($type === 'success' ? 'check-circle' : ($type === 'warning' ? 'alert-circle' : 'close-circle'))) }} text-{{ $type === 'system' ? 'primary' : ($type === 'info' ? 'info' : ($type === 'success' ? 'success' : ($type === 'warning' ? 'warning' : 'danger'))) }} me-2"></i>
                      <span class="fw-semibold">{{ ucfirst($type) }}</span>
                    </div>
                  </td>
                  <td>{{ number_format($data['count']) }}</td>
                  <td>
                    <div class="progress" style="height: 6px;">
                      <div class="progress-bar" style="width: {{ $data['read_rate'] }}%"></div>
                    </div>
                    <small>{{ $data['read_rate'] }}%</small>
                  </td>
                  <td>
                    <span class="badge bg-{{ $data['priority'] === 'urgent' ? 'danger' : ($data['priority'] === 'high' ? 'warning' : 'info') }}">
                      {{ ucfirst($data['priority']) }}
                    </span>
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

    <!-- Performance de livraison -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-truck-delivery text-success me-2"></i>
            Performance de Livraison
          </h5>
        </div>
        <div class="card-body">
          <div id="deliveryPerformanceChart"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Templates populaires et Activité récente -->
  <div class="row mb-4">
    <!-- Templates les plus utilisés -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-file-document-multiple text-warning me-2"></i>
            Templates les Plus Utilisés
          </h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-borderless">
              <tbody>
                @if(isset($popularTemplates))
                @foreach($popularTemplates as $template)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial bg-{{ $template['type'] === 'success' ? 'success' : ($template['type'] === 'warning' ? 'warning' : 'info') }}">
                          <i class="mdi mdi-{{ $template['type'] === 'success' ? 'check' : ($template['type'] === 'warning' ? 'alert' : 'information') }}"></i>
                        </span>
                      </div>
                      <div>
                        <div class="fw-semibold">{{ $template['name'] }}</div>
                        <small class="text-muted">{{ ucfirst($template['type']) }}</small>
                      </div>
                    </div>
                  </td>
                  <td class="text-end">
                    <span class="fw-semibold">{{ number_format($template['usage']) }}</span>
                    <small class="text-muted d-block">utilisations</small>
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

    <!-- Activité récente -->
    <div class="col-lg-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-clock-outline text-info me-2"></i>
            Activité Récente
          </h5>
        </div>
        <div class="card-body">
          <div class="activity-timeline">
            @if(isset($recentActivity))
            @foreach($recentActivity as $activity)
            <div class="d-flex align-items-center mb-3">
              <div class="avatar avatar-sm me-3">
                <span class="avatar-initial bg-{{ $activity['type'] === 'sent' ? 'primary' : ($activity['type'] === 'error' ? 'danger' : ($activity['type'] === 'read' ? 'success' : 'info')) }}">
                  <i class="mdi mdi-{{ $activity['type'] === 'sent' ? 'send' : ($activity['type'] === 'error' ? 'alert-circle' : ($activity['type'] === 'read' ? 'eye' : 'plus')) }}"></i>
                </span>
              </div>
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $activity['action'] }}</div>
                <small class="text-muted">
                  @if($activity['count'] > 1)
                    {{ $activity['count'] }} éléments
                  @endif
                  • Il y a {{ $activity['time'] }}
                </small>
              </div>
            </div>
            @endforeach
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Engagement des utilisateurs -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-group text-primary me-2"></i>
            Engagement des Utilisateurs
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <div class="border rounded p-3 text-center">
                <i class="mdi mdi-account-multiple text-primary mb-2" style="font-size: 2rem;"></i>
                <div class="fw-semibold h4 mb-1">{{ number_format($chartsData['user_engagement']['active_users'] ?? 0) }}</div>
                <small class="text-muted">Utilisateurs Actifs</small>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <div class="border rounded p-3 text-center">
                <i class="mdi mdi-clock-outline text-info mb-2" style="font-size: 2rem;"></i>
                <div class="fw-semibold h4 mb-1">{{ $chartsData['user_engagement']['avg_read_time'] ?? 0 }}s</div>
                <small class="text-muted">Temps de Lecture Moyen</small>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <div class="border rounded p-3 text-center">
                <i class="mdi mdi-cursor-pointer text-success mb-2" style="font-size: 2rem;"></i>
                <div class="fw-semibold h4 mb-1">{{ $chartsData['user_engagement']['click_through_rate'] ?? 0 }}%</div>
                <small class="text-muted">Taux de Clic</small>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
              <div class="border rounded p-3 text-center">
                <i class="mdi mdi-account-remove text-warning mb-2" style="font-size: 2rem;"></i>
                <div class="fw-semibold h4 mb-1">{{ $chartsData['user_engagement']['unsubscribe_rate'] ?? 0 }}%</div>
                <small class="text-muted">Taux de Désabonnement</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

@section('page-script')
<script>
// Données pour les graphiques
const dailyData = @json($chartsData['daily_notifications'] ?? []);
const typeData = @json($chartsData['type_distribution'] ?? []);
const deliveryData = @json($deliveryStats ?? []);

// Graphique activité quotidienne
const dailyActivityOptions = {
  series: dailyData.datasets || [
    {
      name: 'Envoyées',
      data: [234, 267, 189, 298, 345, 156, 123]
    },
    {
      name: 'Lues',
      data: [198, 223, 156, 245, 289, 134, 98]
    }
  ],
  chart: {
    type: 'line',
    height: 350,
    toolbar: {
      show: true
    }
  },
  colors: ['#696cff', '#71dd37'],
  xaxis: {
    categories: dailyData.labels || ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']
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

const dailyActivityChart = new ApexCharts(document.querySelector('#dailyActivityChart'), dailyActivityOptions);
dailyActivityChart.render();

// Graphique distribution par type
const typeDistributionOptions = {
  series: typeData.data || [28.8, 39.3, 17.9, 10.6, 3.4],
  chart: {
    type: 'donut',
    height: 300
  },
  labels: typeData.labels || ['Système', 'Info', 'Succès', 'Avertissement', 'Erreur'],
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

const typeDistributionChart = new ApexCharts(document.querySelector('#typeDistributionChart'), typeDistributionOptions);
typeDistributionChart.render();

// Graphique performance de livraison
const deliveryPerformanceOptions = {
  series: [
    {
      name: 'Taux de livraison (%)',
      data: [
        deliveryData.email_delivery || 92.8,
        deliveryData.push_delivery || 96.1,
        deliveryData.sms_delivery || 89.3,
        deliveryData.in_app_delivery || 99.2
      ]
    }
  ],
  chart: {
    type: 'bar',
    height: 300,
    horizontal: true
  },
  colors: ['#71dd37'],
  xaxis: {
    categories: ['Email', 'Push', 'SMS', 'In-App']
  },
  plotOptions: {
    bar: {
      borderRadius: 4
    }
  }
};

const deliveryPerformanceChart = new ApexCharts(document.querySelector('#deliveryPerformanceChart'), deliveryPerformanceOptions);
deliveryPerformanceChart.render();

// Fonction pour créer une nouvelle notification
function createNotification() {
  Swal.fire({
    title: 'Nouvelle Notification',
    text: 'Redirection vers le formulaire de création',
    icon: 'info',
    showCancelButton: true,
    confirmButtonText: 'Créer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '{{ route("notifications.index") }}?action=create';
    }
  });
}

// Changement de type de graphique
document.addEventListener('DOMContentLoaded', function() {
  const chartTypeRadios = document.querySelectorAll('input[name="activity-chart"]');
  
  chartTypeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      if (this.checked) {
        dailyActivityChart.updateOptions({
          chart: {
            type: this.id === 'activity-line' ? 'line' : 'bar'
          }
        });
      }
    });
  });
});
</script>
@endsection
@endsection
