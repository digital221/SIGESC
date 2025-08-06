@extends('layouts/contentNavbarLayout')

@section('title', 'Demandes de Légalisation')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">
            <i class="bx bx-certification me-2"></i>
            Demandes de Légalisation
          </h5>
          @can('legalizations.create')
          <a href="{{ route('legalizations.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i>
            Nouvelle Demande
          </a>
          @endcan
        </div>
      </div>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <div class="avatar-initial bg-primary rounded">
                <i class="bx bx-file-blank"></i>
              </div>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total</span>
          <h3 class="card-title text-nowrap mb-2">{{ $stats['total'] }}</h3>
          <small class="text-primary fw-semibold">
            <i class="bx bx-up-arrow-alt"></i>
            Toutes demandes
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
                <i class="bx bx-time-five"></i>
              </div>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En Attente</span>
          <h3 class="card-title text-nowrap mb-2">{{ $stats['pending'] }}</h3>
          <small class="text-warning fw-semibold">
            <i class="bx bx-time-five"></i>
            En traitement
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
                <i class="bx bx-check-circle"></i>
              </div>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Terminées</span>
          <h3 class="card-title text-nowrap mb-2">{{ $stats['completed'] }}</h3>
          <small class="text-success fw-semibold">
            <i class="bx bx-check"></i>
            Finalisées
          </small>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <div class="avatar-initial bg-danger rounded">
                <i class="bx bx-x-circle"></i>
              </div>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Rejetées</span>
          <h3 class="card-title text-nowrap mb-2">{{ $stats['rejected'] }}</h3>
          <small class="text-danger fw-semibold">
            <i class="bx bx-x"></i>
            Non conformes
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- Type Statistics -->
  @if(!empty($typeStats))
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="bx bx-pie-chart-alt me-2"></i>
            Répartition par Type de Légalisation
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($typeStats as $type => $count)
            <div class="col-lg-2 col-md-4 col-6 mb-3">
              <div class="d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                  <div class="avatar-initial bg-label-{{ ['apostille' => 'primary', 'consular_legalization' => 'success', 'authentication' => 'info', 'certification' => 'warning', 'translation_certification' => 'secondary'][$type] ?? 'primary' }} rounded">
                    <i class="bx {{ ['apostille' => 'bx-certification', 'consular_legalization' => 'bx-world', 'authentication' => 'bx-shield-check', 'certification' => 'bx-award', 'translation_certification' => 'bx-translate'][$type] ?? 'bx-file' }}"></i>
                  </div>
                </div>
                <div>
                  <div class="fw-semibold">{{ $count }}</div>
                  <small class="text-muted">
                    @switch($type)
                      @case('apostille') Apostille @break
                      @case('consular_legalization') Légalisation @break
                      @case('authentication') Authentification @break
                      @case('certification') Certification @break
                      @case('translation_certification') Traduction @break
                      @default {{ ucfirst($type) }}
                    @endswitch
                  </small>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Filters -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('legalizations.index') }}" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Recherche</label>
          <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Numéro, nom, email...">
        </div>
        <div class="col-md-2">
          <label class="form-label">Statut</label>
          <select class="form-select" name="status">
            <option value="">Tous les statuts</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
            <option value="document_received" {{ request('status') == 'document_received' ? 'selected' : '' }}>Document reçu</option>
            <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>En examen</option>
            <option value="translation_in_progress" {{ request('status') == 'translation_in_progress' ? 'selected' : '' }}>Traduction</option>
            <option value="ready_for_legalization" {{ request('status') == 'ready_for_legalization' ? 'selected' : '' }}>Prêt légalisation</option>
            <option value="legalized" {{ request('status') == 'legalized' ? 'selected' : '' }}>Légalisé</option>
            <option value="ready_for_collection" {{ request('status') == 'ready_for_collection' ? 'selected' : '' }}>Prêt collecte</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Type</label>
          <select class="form-select" name="legalization_type">
            <option value="">Tous les types</option>
            <option value="apostille" {{ request('legalization_type') == 'apostille' ? 'selected' : '' }}>Apostille</option>
            <option value="consular_legalization" {{ request('legalization_type') == 'consular_legalization' ? 'selected' : '' }}>Légalisation consulaire</option>
            <option value="authentication" {{ request('legalization_type') == 'authentication' ? 'selected' : '' }}>Authentification</option>
            <option value="certification" {{ request('legalization_type') == 'certification' ? 'selected' : '' }}>Certification</option>
            <option value="translation_certification" {{ request('legalization_type') == 'translation_certification' ? 'selected' : '' }}>Certification traduction</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Poste consulaire</label>
          <select class="form-select" name="consular_post_id">
            <option value="">Tous les postes</option>
            @foreach($consularPosts as $post)
            <option value="{{ $post->id }}" {{ request('consular_post_id') == $post->id ? 'selected' : '' }}>
              {{ $post->name }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Urgent</label>
          <select class="form-select" name="urgent_only">
            <option value="">Tous</option>
            <option value="1" {{ request('urgent_only') ? 'selected' : '' }}>Urgent uniquement</option>
          </select>
        </div>
        <div class="col-md-1">
          <label class="form-label">&nbsp;</label>
          <div>
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-search"></i>
            </button>
            <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary">
              <i class="bx bx-x"></i>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Legalizations List -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Liste des Demandes</h5>
      <small class="text-muted">{{ $legalizations->total() }} demande(s)</small>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Numéro</th>
            <th>Demandeur</th>
            <th>Type</th>
            <th>Document</th>
            <th>Statut</th>
            <th>Urgent</th>
            <th>Créé le</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($legalizations as $legalization)
          <tr>
            <td>
              <strong>{{ $legalization->application_number }}</strong>
              <br>
              <small class="text-muted">{{ $legalization->consularPost->name }}</small>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-semibold">{{ $legalization->full_name }}</span>
                <small class="text-muted">{{ $legalization->applicant_email }}</small>
              </div>
            </td>
            <td>
              <span class="badge bg-label-{{ ['apostille' => 'primary', 'consular_legalization' => 'success', 'authentication' => 'info', 'certification' => 'warning', 'translation_certification' => 'secondary'][$legalization->legalization_type] ?? 'primary' }}">
                {{ $legalization->legalization_type_display }}
              </span>
              <br>
              <small class="text-muted">{{ $legalization->document_category_display }}</small>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span>{{ $legalization->document_title }}</span>
                <small class="text-muted">{{ $legalization->document_language }}</small>
              </div>
            </td>
            <td>
              <span class="badge bg-{{ $legalization->status_color }}">
                {{ $legalization->status_display }}
              </span>
            </td>
            <td>
              @if($legalization->is_urgent)
                <span class="badge bg-danger">
                  <i class="bx bx-time"></i> Urgent
                </span>
              @else
                <span class="badge bg-secondary">Normal</span>
              @endif
            </td>
            <td>
              {{ $legalization->created_at->format('d/m/Y') }}
              <br>
              <small class="text-muted">{{ $legalization->created_at->format('H:i') }}</small>
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu">
                  @can('legalizations.view')
                  <a class="dropdown-item" href="{{ route('legalizations.show', $legalization) }}">
                    <i class="bx bx-show me-1"></i> Voir
                  </a>
                  @endcan
                  
                  @can('legalizations.edit')
                  @if(in_array($legalization->status, ['draft', 'submitted']))
                  <a class="dropdown-item" href="{{ route('legalizations.edit', $legalization) }}">
                    <i class="bx bx-edit-alt me-1"></i> Modifier
                  </a>
                  @endif
                  @endcan

                  <!-- Workflow Actions -->
                  @if($legalization->status === 'draft')
                    @can('legalizations.create')
                    <button class="dropdown-item workflow-action" 
                            data-action="submit" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.submit', $legalization) }}">
                      <i class="bx bx-send me-1"></i> Soumettre
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'submitted')
                    @can('legalizations.receive-document')
                    <button class="dropdown-item workflow-action" 
                            data-action="receive-document" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.receive-document', $legalization) }}">
                      <i class="bx bx-download me-1"></i> Recevoir Document
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'document_received')
                    @can('legalizations.start-review')
                    <button class="dropdown-item workflow-action" 
                            data-action="start-review" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.start-review', $legalization) }}">
                      <i class="bx bx-search me-1"></i> Commencer Examen
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'under_review' && $legalization->translation_required)
                    @can('legalizations.start-translation')
                    <button class="dropdown-item workflow-action" 
                            data-action="start-translation" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.start-translation', $legalization) }}">
                      <i class="bx bx-translate me-1"></i> Commencer Traduction
                    </button>
                    @endcan
                  @endif

                  @if(in_array($legalization->status, ['under_review', 'translation_in_progress']))
                    @can('legalizations.ready-for-legalization')
                    <button class="dropdown-item workflow-action" 
                            data-action="ready-for-legalization" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.ready-for-legalization', $legalization) }}">
                      <i class="bx bx-check me-1"></i> Prêt Légalisation
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'ready_for_legalization')
                    @can('legalizations.legalize')
                    <button class="dropdown-item workflow-action" 
                            data-action="legalize" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.legalize', $legalization) }}">
                      <i class="bx bx-certification me-1"></i> Légaliser
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'legalized')
                    @can('legalizations.ready-for-collection')
                    <button class="dropdown-item workflow-action" 
                            data-action="ready-for-collection" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.ready-for-collection', $legalization) }}">
                      <i class="bx bx-package me-1"></i> Prêt Collecte
                    </button>
                    @endcan
                  @endif

                  @if($legalization->status === 'ready_for_collection')
                    @can('legalizations.complete')
                    <button class="dropdown-item workflow-action" 
                            data-action="complete" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.complete', $legalization) }}">
                      <i class="bx bx-check-circle me-1"></i> Terminer
                    </button>
                    @endcan
                  @endif

                  @if(!in_array($legalization->status, ['completed', 'rejected', 'cancelled']))
                    <div class="dropdown-divider"></div>
                    @can('legalizations.reject')
                    <button class="dropdown-item text-danger workflow-action" 
                            data-action="reject" 
                            data-id="{{ $legalization->id }}"
                            data-url="{{ route('legalizations.reject', $legalization) }}">
                      <i class="bx bx-x me-1"></i> Rejeter
                    </button>
                    @endcan
                  @endif

                  @can('legalizations.delete')
                  @if($legalization->status === 'draft')
                  <div class="dropdown-divider"></div>
                  <form action="{{ route('legalizations.destroy', $legalization) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')">
                      <i class="bx bx-trash me-1"></i> Supprimer
                    </button>
                  </form>
                  @endif
                  @endcan
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="bx bx-file-blank display-4 text-muted mb-2"></i>
                <p class="text-muted mb-0">Aucune demande de légalisation trouvée</p>
                @can('legalizations.create')
                <a href="{{ route('legalizations.create') }}" class="btn btn-primary mt-2">
                  <i class="bx bx-plus me-1"></i>
                  Créer une demande
                </a>
                @endcan
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    @if($legalizations->hasPages())
    <div class="card-footer">
      {{ $legalizations->links() }}
    </div>
    @endif
  </div>
</div>

@include('legalizations.partials.modals')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Workflow actions
    document.querySelectorAll('.workflow-action').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const action = this.dataset.action;
            const url = this.dataset.url;
            const id = this.dataset.id;
            
            // Show appropriate modal for actions that need input
            if (action === 'reject') {
                showRejectModal(id, url);
            } else if (action === 'legalize') {
                showLegalizeModal(id, url);
            } else if (action === 'start-review') {
                showReviewModal(id, url);
            } else {
                // Simple confirmation for other actions
                if (confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                    performWorkflowAction(url, {});
                }
            }
        });
    });
    
    function performWorkflowAction(url, data = {}) {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                showAlert('success', data.message);
                // Reload page to update status
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Une erreur est survenue');
        });
    }
    
    function showAlert(type, message) {
        // Create and show alert (you can customize this based on your alert system)
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Insert alert at the top of the container
        const container = document.querySelector('.container-xxl');
        container.insertAdjacentHTML('afterbegin', alertHtml);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            const alert = container.querySelector('.alert');
            if (alert) {
                alert.remove();
            }
        }, 5000);
    }
    
    // Modal functions (will be implemented in the modals partial)
    window.showRejectModal = function(id, url) {
        const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
        document.getElementById('rejectForm').dataset.url = url;
        modal.show();
    };
    
    window.showLegalizeModal = function(id, url) {
        const modal = new bootstrap.Modal(document.getElementById('legalizeModal'));
        document.getElementById('legalizeForm').dataset.url = url;
        modal.show();
    };
    
    window.showReviewModal = function(id, url) {
        const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
        document.getElementById('reviewForm').dataset.url = url;
        modal.show();
    };
});
</script>
@endpush
