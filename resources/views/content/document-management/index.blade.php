@extends('layouts/contentLayoutMaster')

@section('title', 'Gestion Électronique de Documents (GED)')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('page-style')
<style>
.document-card {
    transition: all 0.3s ease;
    border: 1px solid #e7eaf3;
}
.document-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 25px 0 rgba(0,0,0,0.1);
}
.classification-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
</style>
@endsection

@section('content')
<div class="row">
  <!-- En-tête avec statistiques -->
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-folder-multiple-outline me-2"></i>
            Gestion Électronique de Documents
          </h4>
          <p class="text-muted mb-0">Gérez, organisez et sécurisez tous vos documents consulaires</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('documents.create') }}" class="btn btn-primary">
            <i class="mdi mdi-upload me-1"></i>
            Nouveau Document
          </a>
          <button type="button" class="btn btn-outline-secondary" id="advancedSearchBtn">
            <i class="mdi mdi-magnify-plus-outline me-1"></i>
            Recherche Avancée
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques rapides -->
  <div class="col-12 mb-4">
    <div class="row">
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card document-card">
          <div class="card-body text-center">
            <div class="avatar mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="mdi mdi-file-document-multiple-outline mdi-24px"></i>
              </span>
            </div>
            <span class="d-block text-nowrap">Total Documents</span>
            <h4 class="card-title text-nowrap mb-0" id="totalDocuments">{{ $stats['total'] ?? 0 }}</h4>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card document-card">
          <div class="card-body text-center">
            <div class="avatar mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-success">
                <i class="mdi mdi-check-circle-outline mdi-24px"></i>
              </span>
            </div>
            <span class="d-block text-nowrap">Approuvés</span>
            <h4 class="card-title text-nowrap mb-0" id="approvedDocuments">{{ $stats['approved'] ?? 0 }}</h4>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card document-card">
          <div class="card-body text-center">
            <div class="avatar mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-warning">
                <i class="mdi mdi-clock-outline mdi-24px"></i>
              </span>
            </div>
            <span class="d-block text-nowrap">En Attente</span>
            <h4 class="card-title text-nowrap mb-0" id="pendingDocuments">{{ $stats['pending'] ?? 0 }}</h4>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card document-card">
          <div class="card-body text-center">
            <div class="avatar mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-danger">
                <i class="mdi mdi-alert-circle-outline mdi-24px"></i>
              </span>
            </div>
            <span class="d-block text-nowrap">Expirant Bientôt</span>
            <h4 class="card-title text-nowrap mb-0" id="expiringDocuments">{{ $stats['expiring'] ?? 0 }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Recherche</label>
            <div class="input-group">
              <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
              <input type="text" class="form-control" id="searchInput" placeholder="Rechercher dans les documents...">
            </div>
          </div>
          <div class="col-md-2">
            <label class="form-label">Type</label>
            <select class="form-select" id="typeFilter">
              <option value="">Tous</option>
              <option value="contract">Contrat</option>
              <option value="report">Rapport</option>
              <option value="certificate">Certificat</option>
              <option value="form">Formulaire</option>
              <option value="other">Autre</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" id="statusFilter">
              <option value="">Tous</option>
              <option value="draft">Brouillon</option>
              <option value="pending">En Attente</option>
              <option value="under_review">En Révision</option>
              <option value="approved">Approuvé</option>
              <option value="published">Publié</option>
              <option value="archived">Archivé</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Classification</label>
            <select class="form-select" id="classificationFilter">
              <option value="">Toutes</option>
              <option value="public">Public</option>
              <option value="internal">Interne</option>
              <option value="confidential">Confidentiel</option>
              <option value="secret">Secret</option>
              <option value="top_secret">Top Secret</option>
            </select>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="button" class="btn btn-primary" id="applyFilters">
              <i class="mdi mdi-filter me-1"></i>
              Filtrer
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Liste des documents -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="mdi mdi-file-document-multiple-outline me-2"></i>
          Documents
        </h5>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="mdi mdi-export me-1"></i>
            Exporter
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="exportData('excel')">
              <i class="mdi mdi-file-excel me-2"></i>Excel
            </a></li>
            <li><a class="dropdown-item" href="#" onclick="exportData('pdf')">
              <i class="mdi mdi-file-pdf-box me-2"></i>PDF
            </a></li>
          </ul>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover" id="documentsTable">
            <thead>
              <tr>
                <th>Document</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Classification</th>
                <th>Taille</th>
                <th>Créé le</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($documents ?? [] as $document)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="me-3">
                      @php
                        $iconClass = match($document->file_extension ?? 'unknown') {
                          'pdf' => 'mdi-file-pdf-box text-danger',
                          'doc', 'docx' => 'mdi-file-word-box text-primary',
                          'xls', 'xlsx' => 'mdi-file-excel-box text-success',
                          default => 'mdi-file-document-outline text-secondary'
                        };
                      @endphp
                      <i class="mdi {{ $iconClass }} mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $document->title ?? 'Document sans titre' }}</h6>
                      <small class="text-muted">{{ $document->document_number ?? 'N/A' }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge bg-label-secondary">{{ ucfirst($document->document_type ?? 'N/A') }}</span>
                </td>
                <td>
                  @php
                    $statusColors = [
                      'draft' => 'secondary',
                      'pending' => 'warning',
                      'under_review' => 'info',
                      'approved' => 'success',
                      'published' => 'primary',
                      'archived' => 'dark',
                      'rejected' => 'danger'
                    ];
                    $statusColor = $statusColors[$document->status ?? 'draft'] ?? 'secondary';
                  @endphp
                  <span class="badge bg-label-{{ $statusColor }}">
                    {{ ucfirst(str_replace('_', ' ', $document->status ?? 'draft')) }}
                  </span>
                </td>
                <td>
                  @php
                    $classificationColors = [
                      'public' => 'success',
                      'internal' => 'info',
                      'confidential' => 'warning',
                      'secret' => 'danger',
                      'top_secret' => 'dark'
                    ];
                    $classColor = $classificationColors[$document->classification_level ?? 'internal'] ?? 'info';
                  @endphp
                  <span class="badge bg-label-{{ $classColor }} classification-badge">
                    {{ ucfirst(str_replace('_', ' ', $document->classification_level ?? 'internal')) }}
                  </span>
                </td>
                <td>{{ number_format(($document->file_size ?? 0) / 1024, 1) }} KB</td>
                <td>{{ $document->created_at ? $document->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                      <i class="mdi mdi-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="{{ route('documents.show', $document->id) }}">
                        <i class="mdi mdi-eye me-2"></i>Voir
                      </a></li>
                      <li><a class="dropdown-item" href="{{ route('documents.download', $document->id) }}">
                        <i class="mdi mdi-download me-2"></i>Télécharger
                      </a></li>
                      <li><a class="dropdown-item" href="{{ route('documents.edit', $document->id) }}">
                        <i class="mdi mdi-pencil me-2"></i>Modifier
                      </a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger" href="#" onclick="deleteDocument({{ $document->id }})">
                        <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                      </a></li>
                    </ul>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <div class="empty-state">
                    <i class="mdi mdi-file-document-multiple-outline mdi-48px text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun document trouvé</h5>
                    <p class="text-muted">Commencez par uploader votre premier document</p>
                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                      <i class="mdi mdi-upload me-1"></i>
                      Uploader un Document
                    </a>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if(isset($documents) && $documents->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4">
          <div>
            <p class="text-muted mb-0">
              Affichage de {{ $documents->firstItem() }} à {{ $documents->lastItem() }} 
              sur {{ $documents->total() }} documents
            </p>
          </div>
          <div>
            {{ $documents->links() }}
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialiser DataTable
    $('#documentsTable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
        },
        columnDefs: [
            { orderable: false, targets: -1 }
        ]
    });

    // Filtres
    $('#applyFilters').on('click', function() {
        applyFilters();
    });

    // Recherche en temps réel
    $('#searchInput').on('keyup', function() {
        var table = $('#documentsTable').DataTable();
        table.search(this.value).draw();
    });
});

function applyFilters() {
    var filters = {
        type: $('#typeFilter').val(),
        status: $('#statusFilter').val(),
        classification: $('#classificationFilter').val()
    };

    // Appliquer les filtres via AJAX
    $.ajax({
        url: '{{ route("documents.index") }}',
        method: 'GET',
        data: filters,
        success: function(response) {
            // Recharger la table avec les résultats filtrés
            location.reload();
        }
    });
}

function deleteDocument(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Cette action ne peut pas être annulée !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/documents/' + id,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire('Supprimé !', 'Le document a été supprimé.', 'success');
                    location.reload();
                },
                error: function() {
                    Swal.fire('Erreur !', 'Une erreur est survenue.', 'error');
                }
            });
        }
    });
}

function exportData(format) {
    window.location.href = '/documents/export/' + format;
}
</script>
@endsection
