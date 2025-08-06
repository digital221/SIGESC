@extends('layouts/contentNavbarLayout')

@section('title', 'Gestion des Candidats - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-star text-primary me-2"></i>
            Gestion des Candidats
          </h5>
          <small class="text-muted">Gérer les candidats aux élections consulaires</small>
        </div>
        <div class="d-flex gap-2">
          @can('create_candidates')
          <a href="{{ route('candidates.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus me-1"></i>
            Nouveau Candidat
          </a>
          @endcan
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog me-1"></i>
              Actions
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('candidates.dashboard') }}">
                <i class="mdi mdi-chart-line me-1"></i> Dashboard
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#" onclick="exportCandidates('excel')">
                <i class="mdi mdi-file-excel me-1"></i> Export Excel
              </a></li>
              <li><a class="dropdown-item" href="#" onclick="exportCandidates('pdf')">
                <i class="mdi mdi-file-pdf me-1"></i> Export PDF
              </a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Filtres -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Élection</label>
            <select class="form-select select2" id="filter-election">
              <option value="">Toutes les élections</option>
              @foreach($elections ?? [] as $election)
                <option value="{{ $election->id }}">{{ $election->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select class="form-select" id="filter-status">
              <option value="">Tous les statuts</option>
              <option value="pending">En attente</option>
              <option value="approved">Approuvé</option>
              <option value="rejected">Rejeté</option>
              <option value="withdrawn">Retiré</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Poste consulaire</label>
            <select class="form-select" id="filter-consular-post">
              <option value="">Tous les postes</option>
              @foreach($consularPosts ?? [] as $post)
                <option value="{{ $post->id }}">{{ $post->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-primary w-100" onclick="applyFilters()">
                <i class="mdi mdi-filter me-1"></i>
                Filtrer
              </button>
              <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                <i class="mdi mdi-filter-remove me-1"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau des candidats -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="candidatesTable" class="table table-hover">
            <thead>
              <tr>
                <th>Candidat</th>
                <th>Élection</th>
                <th>Poste</th>
                <th>Statut</th>
                <th>Date de candidature</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($candidates ?? [] as $candidate)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar me-3">
                      @if($candidate->photo)
                        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Photo" class="rounded-circle">
                      @else
                        <div class="avatar-initial bg-label-primary rounded-circle">
                          <i class="mdi mdi-account mdi-20px"></i>
                        </div>
                      @endif
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $candidate->first_name }} {{ $candidate->last_name }}</h6>
                      <small class="text-muted">{{ $candidate->email }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="fw-medium">{{ $candidate->election->title ?? 'N/A' }}</span>
                  <br>
                  <small class="text-muted">{{ $candidate->position ?? 'Candidat général' }}</small>
                </td>
                <td>
                  <span class="badge bg-label-info">{{ $candidate->consular_post ?? 'N/A' }}</span>
                </td>
                <td>
                  @php
                    $statusClass = match($candidate->status ?? 'pending') {
                      'approved' => 'bg-success',
                      'rejected' => 'bg-danger',
                      'withdrawn' => 'bg-warning',
                      default => 'bg-secondary'
                    };
                    $statusText = match($candidate->status ?? 'pending') {
                      'approved' => 'Approuvé',
                      'rejected' => 'Rejeté',
                      'withdrawn' => 'Retiré',
                      default => 'En attente'
                    };
                  @endphp
                  <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                </td>
                <td>
                  <span class="fw-medium">{{ $candidate->created_at ? $candidate->created_at->format('d/m/Y') : 'N/A' }}</span>
                  <br>
                  <small class="text-muted">{{ $candidate->created_at ? $candidate->created_at->format('H:i') : '' }}</small>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('candidates.show', $candidate) }}">
                        <i class="mdi mdi-eye me-1"></i> Voir
                      </a>
                      @can('edit_candidates')
                      <a class="dropdown-item" href="{{ route('candidates.edit', $candidate) }}">
                        <i class="mdi mdi-pencil me-1"></i> Modifier
                      </a>
                      @endcan
                      @can('manage_candidates')
                      @if($candidate->status === 'pending')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-success" href="#" onclick="approveCandidate({{ $candidate->id }})">
                        <i class="mdi mdi-check me-1"></i> Approuver
                      </a>
                      <a class="dropdown-item text-danger" href="#" onclick="rejectCandidate({{ $candidate->id }})">
                        <i class="mdi mdi-close me-1"></i> Rejeter
                      </a>
                      @endif
                      @if($candidate->status === 'approved')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-warning" href="#" onclick="withdrawCandidate({{ $candidate->id }})">
                        <i class="mdi mdi-account-remove me-1"></i> Retirer
                      </a>
                      @endif
                      @endcan
                      @can('delete_candidates')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-danger" href="#" onclick="deleteCandidate({{ $candidate->id }})">
                        <i class="mdi mdi-delete me-1"></i> Supprimer
                      </a>
                      @endcan
                    </div>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-4">
                  <div class="d-flex flex-column align-items-center">
                    <div class="avatar mb-3">
                      <div class="avatar-initial bg-label-secondary rounded-circle">
                        <i class="mdi mdi-account-star mdi-36px"></i>
                      </div>
                    </div>
                    <h5 class="mb-2">Aucun candidat trouvé</h5>
                    <p class="text-muted mb-3">Commencez par ajouter votre premier candidat</p>
                    @can('create_candidates')
                    <a href="{{ route('candidates.create') }}" class="btn btn-primary">
                      <i class="mdi mdi-plus me-1"></i>
                      Ajouter un Candidat
                    </a>
                    @endcan
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialiser DataTable
  $('#candidatesTable').DataTable({
    responsive: true,
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    },
    order: [[4, 'desc']], // Trier par date de candidature
    columnDefs: [
      { orderable: false, targets: [0, 5] } // Désactiver le tri sur photo et actions
    ]
  });

  // Initialiser Select2
  $('.select2').select2({
    theme: 'bootstrap-5'
  });
});

// Fonctions de filtrage
function applyFilters() {
  const election = $('#filter-election').val();
  const status = $('#filter-status').val();
  const consularPost = $('#filter-consular-post').val();
  
  // Construire l'URL avec les filtres
  const params = new URLSearchParams();
  if (election) params.append('election', election);
  if (status) params.append('status', status);
  if (consularPost) params.append('consular_post', consularPost);
  
  const url = params.toString() ? `{{ route('candidates.index') }}?${params.toString()}` : `{{ route('candidates.index') }}`;
  window.location.href = url;
}

function resetFilters() {
  $('#filter-election').val('').trigger('change');
  $('#filter-status').val('');
  $('#filter-consular-post').val('');
  window.location.href = `{{ route('candidates.index') }}`;
}

// Actions sur les candidats
function approveCandidate(candidateId) {
  if (confirm('Êtes-vous sûr de vouloir approuver ce candidat ?')) {
    fetch(`/candidates/${candidateId}/approve`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function rejectCandidate(candidateId) {
  const reason = prompt('Raison du rejet (optionnel):');
  if (reason !== null) {
    fetch(`/candidates/${candidateId}/reject`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function withdrawCandidate(candidateId) {
  if (confirm('Êtes-vous sûr de vouloir retirer ce candidat ?')) {
    fetch(`/candidates/${candidateId}/withdraw`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function deleteCandidate(candidateId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer définitivement ce candidat ?')) {
    fetch(`/candidates/${candidateId}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

// Export des candidats
function exportCandidates(format) {
  const params = new URLSearchParams(window.location.search);
  params.append('format', format);
  
  window.open(`{{ route('candidates.index') }}/export?${params.toString()}`, '_blank');
}
</script>
@endsection
