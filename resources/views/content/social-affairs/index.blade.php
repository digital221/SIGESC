@extends('layouts/contentNavbarLayout')

@section('title', 'Affaires Sociales - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold py-3 mb-2">
        <span class="text-muted fw-light">Services Consulaires /</span> Affaires Sociales
      </h4>
      <p class="text-muted mb-0">Gestion des cas d'assistance sociale et de rapatriement</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('social-affairs.dashboard') }}" class="btn btn-outline-primary">
        <i class="mdi mdi-chart-line me-1"></i> Dashboard
      </a>
      @can('create_social_cases')
      <a href="{{ route('social-affairs.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus me-1"></i> Nouveau cas
      </a>
      @endcan
    </div>
  </div>

  <!-- Statistiques -->
  <div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div class="content-left">
              <span class="text-heading">Total des cas</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2">{{ $stats['total'] }}</h4>
              </div>
              <small class="mb-0">Tous statuts confondus</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="mdi mdi-folder-multiple-outline mdi-24px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div class="content-left">
              <span class="text-heading">En attente</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2 text-warning">{{ $stats['pending'] }}</h4>
              </div>
              <small class="mb-0">Nécessitent une action</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-warning">
                <i class="mdi mdi-clock-outline mdi-24px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div class="content-left">
              <span class="text-heading">Cas urgents</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2 text-danger">{{ $stats['urgent'] }}</h4>
              </div>
              <small class="mb-0">Priorité maximale</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-danger">
                <i class="mdi mdi-alert-circle-outline mdi-24px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div class="content-left">
              <span class="text-heading">Terminés ce mois</span>
              <div class="d-flex align-items-center my-1">
                <h4 class="mb-0 me-2 text-success">{{ $stats['completed_this_month'] }}</h4>
              </div>
              <small class="mb-0">{{ date('F Y') }}</small>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-success">
                <i class="mdi mdi-check-circle-outline mdi-24px"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres -->
  <div class="card mb-4">
    <div class="card-header">
      <h5 class="card-title mb-0">Filtres de recherche</h5>
    </div>
    <div class="card-body">
      <form id="filters-form" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Recherche</label>
          <input type="text" class="form-control" name="search" placeholder="Numéro, nom..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
          <label class="form-label">Statut</label>
          <select class="form-select select2" name="status">
            <option value="">Tous les statuts</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
            <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>En examen</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En cours</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Type</label>
          <select class="form-select select2" name="case_type">
            <option value="">Tous les types</option>
            <option value="assistance" {{ request('case_type') == 'assistance' ? 'selected' : '' }}>Assistance</option>
            <option value="repatriation" {{ request('case_type') == 'repatriation' ? 'selected' : '' }}>Rapatriement</option>
            <option value="emergency_aid" {{ request('case_type') == 'emergency_aid' ? 'selected' : '' }}>Aide d'urgence</option>
            <option value="social_support" {{ request('case_type') == 'social_support' ? 'selected' : '' }}>Soutien social</option>
            <option value="medical_assistance" {{ request('case_type') == 'medical_assistance' ? 'selected' : '' }}>Assistance médicale</option>
            <option value="legal_aid" {{ request('case_type') == 'legal_aid' ? 'selected' : '' }}>Aide juridique</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Priorité</label>
          <select class="form-select select2" name="priority">
            <option value="">Toutes priorités</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Faible</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Moyenne</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Élevée</option>
            <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgente</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Assigné à</label>
          <select class="form-select select2" name="assigned_to">
            <option value="">Tous les agents</option>
            @foreach($users as $user)
            <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-1">
          <label class="form-label">&nbsp;</label>
          <div class="d-grid">
            <button type="submit" class="btn btn-primary">
              <i class="mdi mdi-magnify"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Table -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Liste des affaires sociales</h5>
      <button class="btn btn-outline-secondary btn-sm" onclick="window.location.reload()">
        <i class="mdi mdi-refresh"></i> Actualiser
      </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Numéro</th>
              <th>Citoyen</th>
              <th>Type</th>
              <th>Priorité</th>
              <th>Statut</th>
              <th>Assigné à</th>
              <th>Créé le</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($socialCases as $case)
            <tr>
              <td>
                <a href="{{ route('social-affairs.show', $case) }}" class="fw-medium text-primary">
                  {{ $case->case_number }}
                </a>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-2">
                    <span class="avatar-initial rounded-circle bg-label-primary">
                      {{ strtoupper(substr($case->citizen->first_name, 0, 1)) }}{{ strtoupper(substr($case->citizen->last_name, 0, 1)) }}
                    </span>
                  </div>
                  <div>
                    <h6 class="mb-0">{{ $case->citizen->first_name }} {{ $case->citizen->last_name }}</h6>
                    <small class="text-muted">{{ $case->citizen->email }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge bg-label-info">{{ $case->case_type_display }}</span>
              </td>
              <td>
                <span class="badge bg-{{ $case->priority_color }}">{{ $case->priority_display }}</span>
              </td>
              <td>
                <span class="badge bg-{{ $case->status_color }}">{{ $case->status_display }}</span>
              </td>
              <td>
                @if($case->assignedTo)
                <small>{{ $case->assignedTo->name }}</small>
                @else
                <span class="text-muted">Non assigné</span>
                @endif
              </td>
              <td>
                <small>{{ $case->created_at->format('d/m/Y H:i') }}</small>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="mdi mdi-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('social-affairs.show', $case) }}">
                      <i class="mdi mdi-eye-outline me-1"></i> Voir
                    </a>
                    @can('edit_social_cases')
                    <a class="dropdown-item" href="{{ route('social-affairs.edit', $case) }}">
                      <i class="mdi mdi-pencil-outline me-1"></i> Modifier
                    </a>
                    @endcan
                  </div>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center py-4">
                <div class="d-flex flex-column align-items-center">
                  <i class="mdi mdi-folder-open-outline mdi-48px text-muted mb-2"></i>
                  <h6 class="text-muted">Aucune affaire sociale trouvée</h6>
                  @can('create_social_cases')
                  <a href="{{ route('social-affairs.create') }}" class="btn btn-primary mt-2">
                    <i class="mdi mdi-plus me-1"></i> Nouveau cas
                  </a>
                  @endcan
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      @if($socialCases->hasPages())
      <div class="d-flex justify-content-center mt-3">
        {{ $socialCases->links() }}
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  $('.select2').select2({
    allowClear: true
  });
  
  $('#filters-form').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const params = new URLSearchParams();
    
    for (let [key, value] of formData.entries()) {
      if (value.trim() !== '') {
        params.append(key, value);
      }
    }
    
    const url = new URL(window.location.href);
    url.search = params.toString();
    window.location.href = url.toString();
  });
});
</script>
@endsection
