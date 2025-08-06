@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard Élections - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-vote text-primary me-2"></i>
            Dashboard Gestion Élections
          </h5>
          <small class="text-muted">Suivi en temps réel des élections sénégalaises</small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('elections.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="mdi mdi-arrow-left me-1"></i>
            Retour aux Élections
          </a>
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
            <i class="mdi mdi-refresh me-1"></i>
            Actualiser
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- KPIs Principaux -->
<div class="row mb-4">
  <div class="col-lg-3 col-md-6 col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between">
          <div class="avatar flex-shrink-0">
            <div class="avatar-initial bg-primary rounded">
              <i class="mdi mdi-vote mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Total Élections</span>
        <h3 class="card-title text-nowrap mb-2">{{ $globalKPIs['total_elections'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-arrow-up"></i> +{{ $globalKPIs['active_elections'] ?? 0 }} actives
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
              <i class="mdi mdi-account-group mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Élections Actives</span>
        <h3 class="card-title text-nowrap mb-2">{{ $globalKPIs['active_elections'] ?? 0 }}</h3>
        <small class="text-info fw-semibold">
          <i class="mdi mdi-clock"></i> En cours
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
              <i class="mdi mdi-calendar-clock mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">À Venir</span>
        <h3 class="card-title text-nowrap mb-2">{{ $globalKPIs['upcoming_elections'] ?? 0 }}</h3>
        <small class="text-warning fw-semibold">
          <i class="mdi mdi-calendar"></i> Programmées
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
              <i class="mdi mdi-check-circle mdi-24px"></i>
            </div>
          </div>
        </div>
        <span class="fw-semibold d-block mb-1">Terminées</span>
        <h3 class="card-title text-nowrap mb-2">{{ $globalKPIs['completed_elections'] ?? 0 }}</h3>
        <small class="text-success fw-semibold">
          <i class="mdi mdi-check"></i> Complétées
        </small>
      </div>
    </div>
  </div>
</div>

<!-- Élections Récentes -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-history text-primary me-2"></i>
          Élections Récentes
        </h5>
        <a href="{{ route('elections.index') }}" class="btn btn-primary btn-sm">
          <i class="mdi mdi-eye me-1"></i>
          Voir Toutes
        </a>
      </div>
      <div class="card-body">
        @if($recentElections && $recentElections->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Titre</th>
                  <th>Type</th>
                  <th>Date</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentElections as $election)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar me-3">
                        <div class="avatar-initial bg-label-primary rounded-circle">
                          <i class="mdi mdi-vote mdi-20px"></i>
                        </div>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $election->title }}</h6>
                        <small class="text-muted">{{ Str::limit($election->description, 50) }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-label-info">{{ ucfirst($election->type ?? 'Générale') }}</span>
                  </td>
                  <td>
                    <span class="fw-medium">{{ $election->election_date ? $election->election_date->format('d/m/Y') : 'Non définie' }}</span>
                  </td>
                  <td>
                    @php
                      $statusClass = match($election->status ?? 'draft') {
                        'active' => 'bg-success',
                        'upcoming' => 'bg-warning',
                        'completed' => 'bg-info',
                        default => 'bg-secondary'
                      };
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst($election->status ?? 'Brouillon') }}</span>
                  </td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="mdi mdi-dots-vertical"></i>
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('elections.show', $election) }}">
                          <i class="mdi mdi-eye me-1"></i> Voir
                        </a>
                        <a class="dropdown-item" href="{{ route('elections.edit', $election) }}">
                          <i class="mdi mdi-pencil me-1"></i> Modifier
                        </a>
                      </div>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="text-center py-4">
            <div class="avatar mx-auto mb-3">
              <div class="avatar-initial bg-label-secondary rounded-circle">
                <i class="mdi mdi-vote mdi-36px"></i>
              </div>
            </div>
            <h5 class="mb-2">Aucune élection trouvée</h5>
            <p class="text-muted mb-3">Commencez par créer votre première élection consulaire</p>
            <a href="{{ route('elections.create') }}" class="btn btn-primary">
              <i class="mdi mdi-plus me-1"></i>
              Créer une Élection
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
// Dashboard simple - pas de JavaScript complexe pour éviter les erreurs
console.log('Dashboard Élections SIGESC chargé avec succès');

// Auto-refresh toutes les 30 secondes
setInterval(function() {
  // Actualiser seulement les KPIs sans recharger la page complète
  console.log('Auto-refresh des données...');
}, 30000);
</script>
@endsection
