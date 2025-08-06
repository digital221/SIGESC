@extends('layouts/contentNavbarLayout')

@section('title', 'Tableau de bord - Citoyens')

@section('page-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📊 Tableau de bord - Citoyens</h5>
        <small class="text-muted float-end">Statistiques et aperçu</small>
      </div>
    </div>
  </div>
</div>

<!-- Statistics Cards -->
<div class="row">
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-primary rounded">
              <i class="mdi mdi-account-group mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Total Citoyens</span>
        <h3 class="card-title mb-2">{{ number_format($totalCitizens) }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> +{{ number_format($recentCitizens) }} ce mois
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-success rounded">
              <i class="mdi mdi-check-circle mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Citoyens Actifs</span>
        <h3 class="card-title mb-2">{{ number_format($activeCitizens) }}</h3>
        <small class="text-muted fw-semibold">
          {{ $totalCitizens > 0 ? round(($activeCitizens / $totalCitizens) * 100, 1) : 0 }}% du total
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-warning rounded">
              <i class="mdi mdi-alert-circle mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Passeports Expirés</span>
        <h3 class="card-title mb-2">{{ number_format($expiredPassports) }}</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-clock-outline"></i> {{ number_format($expiringSoon) }} expirent bientôt
        </small>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-info rounded">
              <i class="mdi mdi-account-plus mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Nouveaux (30j)</span>
        <h3 class="card-title mb-2">{{ number_format($recentCitizens) }}</h3>
        <small class="text-info fw-semibold">
          <i class="mdi mdi-calendar"></i> Ce mois
        </small>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Citizens by Nationality -->
  <div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Citoyens par Nationalité</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="citizensByCountry" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="mdi mdi-dots-vertical mdi-20px"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="citizensByCountry">
            <a class="dropdown-item" href="{{ route('citizens.index') }}">Voir tous</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        @forelse($citizensByCountry as $country)
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="mdi mdi-earth mdi-20px"></i>
              </span>
            </div>
            <div class="d-flex flex-column">
              <span class="fw-semibold">{{ $country->nationality ?: 'Non spécifié' }}</span>
              <small class="text-muted">{{ number_format($country->count) }} citoyen(s)</small>
            </div>
          </div>
          <div class="badge bg-label-primary">{{ $country->count }}</div>
        </div>
        @empty
        <p class="text-muted text-center">Aucune donnée disponible</p>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Recent Citizens -->
  <div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Derniers Citoyens</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="recentCitizens" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="mdi mdi-dots-vertical mdi-20px"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentCitizens">
            <a class="dropdown-item" href="{{ route('citizens.index') }}">Voir tous</a>
            <a class="dropdown-item" href="{{ route('citizens.create') }}">Nouveau citoyen</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        @forelse($latestCitizens as $citizen)
        <div class="d-flex align-items-center mb-3">
          <div class="avatar flex-shrink-0 me-3">
            @if($citizen->photo)
            <img src="{{ asset('storage/' . $citizen->photo) }}" alt="Avatar" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;">
            @else
            <span class="avatar-initial rounded-circle bg-label-primary">
              {{ strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)) }}
            </span>
            @endif
          </div>
          <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
            <div class="me-2">
              <h6 class="mb-0">{{ $citizen->first_name }} {{ $citizen->last_name }}</h6>
              <small class="text-muted">{{ $citizen->created_at->format('d/m/Y') }}</small>
            </div>
            <div class="user-progress d-flex align-items-center gap-1">
              <span class="badge bg-label-{{ $citizen->is_active ? 'success' : 'secondary' }}">
                {{ $citizen->is_active ? 'Actif' : 'Inactif' }}
              </span>
            </div>
          </div>
        </div>
        @empty
        <p class="text-muted text-center">Aucun citoyen récent</p>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Citizens Registration Chart -->
  <div class="col-md-12 col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header">
        <h5 class="card-title m-0 me-2">Évolution des Inscriptions</h5>
        <small class="text-muted">12 derniers mois</small>
      </div>
      <div class="card-body">
        <div id="citizensChart"></div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title m-0">Actions Rapides</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('citizens.create') }}" class="btn btn-primary d-flex align-items-center w-100">
              <i class="mdi mdi-account-plus me-2"></i>
              Nouveau Citoyen
            </a>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('citizens.index') }}" class="btn btn-outline-primary d-flex align-items-center w-100">
              <i class="mdi mdi-format-list-bulleted me-2"></i>
              Liste Complète
            </a>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('citizens.expired-passports') }}" class="btn btn-outline-warning d-flex align-items-center w-100">
              <i class="mdi mdi-alert-circle me-2"></i>
              Passeports Expirés
            </a>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('reports.citizens') }}" class="btn btn-outline-info d-flex align-items-center w-100">
              <i class="mdi mdi-chart-line me-2"></i>
              Rapports
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Citizens registration chart
  const citizensData = @json($citizensByMonth);
  
  if (citizensData.length > 0) {
    const chartOptions = {
      series: [{
        name: 'Nouveaux citoyens',
        data: citizensData.map(item => item.count)
      }],
      chart: {
        type: 'line',
        height: 300,
        toolbar: {
          show: false
        }
      },
      stroke: {
        curve: 'smooth',
        width: 3
      },
      colors: ['#696cff'],
      xaxis: {
        categories: citizensData.map(item => item.month),
        labels: {
          style: {
            fontSize: '12px'
          }
        }
      },
      yaxis: {
        labels: {
          style: {
            fontSize: '12px'
          }
        }
      },
      grid: {
        borderColor: '#f1f1f1'
      },
      tooltip: {
        y: {
          formatter: function(val) {
            return val + ' citoyen(s)'
          }
        }
      }
    };

    const chart = new ApexCharts(document.querySelector("#citizensChart"), chartOptions);
    chart.render();
  } else {
    document.querySelector("#citizensChart").innerHTML = '<p class="text-muted text-center">Aucune donnée disponible</p>';
  }
});
</script>
@endsection
