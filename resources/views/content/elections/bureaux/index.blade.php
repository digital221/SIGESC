@extends('layouts/layoutMaster')

@section('title', 'Bureaux de Vote - Gestion Élections')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- Header avec statistiques -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-office-building me-2"></i>Bureaux de Vote
        </h5>
        <div class="d-flex gap-2">
          @can('elections.bureaux.create')
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBureauModal">
            <i class="mdi mdi-plus me-1"></i>Nouveau Bureau
          </button>
          @endcan
          <button type="button" class="btn btn-info" onclick="window.location.href='{{ route('elections.bureaux.carte') }}'">
            <i class="mdi mdi-map me-1"></i>Carte
          </button>
          <button type="button" class="btn btn-success" onclick="window.location.href='{{ route('elections.bureaux.dashboard') }}'">
            <i class="mdi mdi-chart-line me-1"></i>Dashboard
          </button>
        </div>
      </div>
      
      <!-- KPIs -->
      <div class="card-body">
        <div class="row g-3 mb-4">
          <div class="col-md-3">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="mdi mdi-office-building"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Total Bureaux</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{ number_format($stats['total_bureaux']) }}</h6>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="mdi mdi-check-circle"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Bureaux Ouverts</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{ number_format($stats['bureaux_ouverts']) }}</h6>
                  <small class="text-success fw-semibold">
                    <i class="mdi mdi-arrow-up"></i>
                    {{ $stats['total_bureaux'] > 0 ? round(($stats['bureaux_ouverts'] / $stats['total_bureaux']) * 100, 1) : 0 }}%
                  </small>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="mdi mdi-account-group"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Électeurs Inscrits</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{ number_format($stats['electeurs_inscrits']) }}</h6>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-3">
            <div class="d-flex align-items-center">
              <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="mdi mdi-vote"></i>
                </span>
              </div>
              <div>
                <small class="text-muted d-block">Votes Enregistrés</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{ number_format($stats['votes_enregistres']) }}</h6>
                  <small class="text-info fw-semibold">
                    {{ $stats['electeurs_inscrits'] > 0 ? round(($stats['votes_enregistres'] / $stats['electeurs_inscrits']) * 100, 1) : 0 }}%
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <form method="GET" action="{{ route('elections.bureaux.index') }}" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Scrutin</label>
            <select name="scrutin_id" class="form-select">
              <option value="">Tous les scrutins</option>
              @foreach($scrutins as $scrutin)
                <option value="{{ $scrutin->id }}" {{ request('scrutin_id') == $scrutin->id ? 'selected' : '' }}>
                  {{ $scrutin->title }}
                </option>
              @endforeach
            </select>
          </div>
          
          <div class="col-md-2">
            <label class="form-label">Pays</label>
            <select name="pays" class="form-select">
              <option value="">Tous les pays</option>
              @foreach($stats['par_pays'] as $pays => $count)
                <option value="{{ $pays }}" {{ request('pays') == $pays ? 'selected' : '' }}>
                  {{ $pays }} ({{ $count }})
                </option>
              @endforeach
            </select>
          </div>
          
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select">
              <option value="">Tous les statuts</option>
              <option value="preparation" {{ request('status') == 'preparation' ? 'selected' : '' }}>Préparation</option>
              <option value="ouvert" {{ request('status') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
              <option value="ferme" {{ request('status') == 'ferme' ? 'selected' : '' }}>Fermé</option>
              <option value="suspendu" {{ request('status') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
            </select>
          </div>
          
          <div class="col-md-3">
            <label class="form-label">Recherche</label>
            <input type="text" name="search" class="form-control" placeholder="Nom, adresse, ville..." value="{{ request('search') }}">
          </div>
          
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-magnify"></i>
              </button>
              <a href="{{ route('elections.bureaux.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-refresh"></i>
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Liste des bureaux -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Liste des Bureaux ({{ $bureaux->total() }})</h5>
        <div class="d-flex gap-2">
          @can('elections.bureaux.export')
          <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-download me-1"></i>Export
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('elections.bureaux.export', ['format' => 'excel'] + request()->all()) }}">Excel</a></li>
              <li><a class="dropdown-item" href="{{ route('elections.bureaux.export', ['format' => 'csv'] + request()->all()) }}">CSV</a></li>
              <li><a class="dropdown-item" href="{{ route('elections.bureaux.export', ['format' => 'pdf'] + request()->all()) }}">PDF</a></li>
            </ul>
          </div>
          @endcan
        </div>
      </div>
      
      <div class="card-datatable table-responsive">
        <table class="datatables-bureaux table table-sm">
          <thead>
            <tr>
              <th>Bureau</th>
              <th>Localisation</th>
              <th>Capacité</th>
              <th>Électeurs</th>
              <th>Statut</th>
              <th>Participation</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bureaux as $bureau)
            <tr>
              <td>
                <div class="d-flex flex-column">
                  <h6 class="mb-0">{{ $bureau->nom }}</h6>
                  <small class="text-muted">{{ $bureau->code_bureau }}</small>
                </div>
              </td>
              <td>
                <div class="d-flex flex-column">
                  <span>{{ $bureau->ville }}, {{ $bureau->pays }}</span>
                  <small class="text-muted">{{ Str::limit($bureau->adresse, 30) }}</small>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <span class="badge bg-label-info me-1">{{ number_format($bureau->capacite_max) }}</span>
                  @if($bureau->taux_occupation > 90)
                    <i class="mdi mdi-alert text-warning" title="Capacité critique"></i>
                  @endif
                </div>
              </td>
              <td>
                <div class="d-flex flex-column">
                  <span>{{ number_format($bureau->electeurs_inscrits) }}</span>
                  <small class="text-muted">{{ number_format($bureau->total_votes_cast) }} votes</small>
                </div>
              </td>
              <td>
                <span class="badge bg-label-{{ $bureau->status_color }}">
                  {{ $bureau->status_display }}
                </span>
              </td>
              <td>
                @php
                  $participation = $bureau->getTauxParticipation();
                  $color = $participation >= 70 ? 'success' : ($participation >= 50 ? 'warning' : 'danger');
                @endphp
                <div class="d-flex align-items-center">
                  <span class="text-{{ $color }} fw-semibold">{{ $participation }}%</span>
                  <div class="progress ms-2" style="width: 60px; height: 6px;">
                    <div class="progress-bar bg-{{ $color }}" style="width: {{ $participation }}%"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="mdi mdi-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('elections.bureaux.show', $bureau) }}">
                      <i class="mdi mdi-eye-outline me-1"></i> Voir
                    </a>
                    @can('elections.bureaux.edit')
                    <a class="dropdown-item" href="{{ route('elections.bureaux.edit', $bureau) }}">
                      <i class="mdi mdi-pencil-outline me-1"></i> Modifier
                    </a>
                    @endcan
                    @can('elections.bureaux.manage')
                    @if($bureau->status === 'preparation')
                    <button class="dropdown-item" onclick="ouvrirBureau({{ $bureau->id }})">
                      <i class="mdi mdi-play-circle-outline me-1"></i> Ouvrir
                    </button>
                    @elseif($bureau->status === 'ouvert')
                    <button class="dropdown-item" onclick="fermerBureau({{ $bureau->id }})">
                      <i class="mdi mdi-stop-circle-outline me-1"></i> Fermer
                    </button>
                    @endif
                    <button class="dropdown-item" onclick="assignerAgents({{ $bureau->id }})">
                      <i class="mdi mdi-account-plus-outline me-1"></i> Assigner Agents
                    </button>
                    @endcan
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      
      <!-- Pagination -->
      <div class="card-footer">
        {{ $bureaux->appends(request()->query())->links() }}
      </div>
    </div>
  </div>
</div>

<!-- Modal Création Bureau -->
@can('elections.bureaux.create')
<div class="modal fade" id="createBureauModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Nouveau Bureau de Vote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('elections.bureaux.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Scrutin *</label>
              <select name="scrutin_id" class="form-select" required>
                <option value="">Sélectionner un scrutin</option>
                @foreach($scrutins as $scrutin)
                  <option value="{{ $scrutin->id }}">{{ $scrutin->title }}</option>
                @endforeach
              </select>
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Code Bureau *</label>
              <input type="text" name="code_bureau" class="form-control" required>
            </div>
            
            <div class="col-12">
              <label class="form-label">Nom du Bureau *</label>
              <input type="text" name="nom" class="form-control" required>
            </div>
            
            <div class="col-12">
              <label class="form-label">Adresse *</label>
              <textarea name="adresse" class="form-control" rows="2" required></textarea>
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Ville *</label>
              <input type="text" name="ville" class="form-control" required>
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Pays *</label>
              <input type="text" name="pays" class="form-control" required>
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Code Postal</label>
              <input type="text" name="code_postal" class="form-control">
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Latitude</label>
              <input type="number" name="latitude" class="form-control" step="any">
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Longitude</label>
              <input type="number" name="longitude" class="form-control" step="any">
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Capacité Maximum *</label>
              <input type="number" name="capacite_max" class="form-control" required min="1" max="2000">
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Heure Ouverture *</label>
              <input type="time" name="heure_ouverture" class="form-control" required>
            </div>
            
            <div class="col-md-4">
              <label class="form-label">Heure Fermeture *</label>
              <input type="time" name="heure_fermeture" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Créer Bureau</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endcan

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // DataTable
  $('.datatables-bureaux').DataTable({
    responsive: true,
    pageLength: 25,
    order: [[0, 'asc']],
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
    },
    columnDefs: [
      { orderable: false, targets: [6] }
    ]
  });
});

// Fonctions de gestion des bureaux
function ouvrirBureau(bureauId) {
  if (confirm('Êtes-vous sûr de vouloir ouvrir ce bureau de vote ?')) {
    fetch(`/elections/bureaux/${bureauId}/ouvrir`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        toastr.success(data.message);
        location.reload();
      } else {
        toastr.error(data.message);
      }
    })
    .catch(error => {
      toastr.error('Erreur lors de l\'ouverture du bureau');
    });
  }
}

function fermerBureau(bureauId) {
  if (confirm('Êtes-vous sûr de vouloir fermer ce bureau de vote ?')) {
    fetch(`/elections/bureaux/${bureauId}/fermer`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        toastr.success(data.message);
        location.reload();
      } else {
        toastr.error(data.message);
      }
    })
    .catch(error => {
      toastr.error('Erreur lors de la fermeture du bureau');
    });
  }
}

function assignerAgents(bureauId) {
  // Ouvrir modal d'assignation d'agents
  // À implémenter selon les besoins
  alert('Fonctionnalité d\'assignation d\'agents à implémenter');
}
</script>
@endsection
