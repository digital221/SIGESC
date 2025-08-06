@extends('layouts/contentLayoutMaster')

@section('title', 'Détails Document - GED')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
@endsection

@section('page-style')
<style>
.document-viewer {
    border: 1px solid #e7eaf3;
    border-radius: 0.5rem;
    height: 600px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
.version-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
.timeline-item {
    position: relative;
    padding-left: 2rem;
    padding-bottom: 1.5rem;
}
.timeline-item::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e7eaf3;
}
.timeline-item:last-child::before {
    bottom: 1rem;
}
.timeline-dot {
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    background: #696cff;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #e7eaf3;
}
.access-level-badge {
    font-size: 0.7rem;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
}
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête avec actions -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-file-document-outline me-2"></i>
            {{ $document->title ?? 'Document GED' }}
          </h4>
          <div class="d-flex align-items-center">
            <span class="badge bg-label-{{ $document->status_color ?? 'secondary' }} me-2">
              {{ $document->status_display ?? 'Brouillon' }}
            </span>
            <span class="badge bg-label-info me-2">
              Version {{ $document->version ?? '1.0' }}
            </span>
            <span class="text-muted">
              Créé le {{ $document->created_at ? $document->created_at->format('d/m/Y à H:i') : now()->format('d/m/Y à H:i') }}
            </span>
          </div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('document-management.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>
            Retour
          </a>
          @can('edit documents')
          <a href="{{ route('document-management.edit', $document->id ?? 1) }}" class="btn btn-outline-primary">
            <i class="mdi mdi-pencil me-1"></i>
            Modifier
          </a>
          @endcan
          <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog me-1"></i>
              Actions
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#" onclick="downloadDocument()">
                <i class="mdi mdi-download me-2"></i>Télécharger
              </a></li>
              <li><a class="dropdown-item" href="#" onclick="shareDocument()">
                <i class="mdi mdi-share me-2"></i>Partager
              </a></li>
              <li><a class="dropdown-item" href="#" onclick="printDocument()">
                <i class="mdi mdi-printer me-2"></i>Imprimer
              </a></li>
              <li><hr class="dropdown-divider"></li>
              @can('manage documents')
              <li><a class="dropdown-item" href="#" onclick="archiveDocument()">
                <i class="mdi mdi-archive me-2"></i>Archiver
              </a></li>
              <li><a class="dropdown-item text-danger" href="#" onclick="deleteDocument()">
                <i class="mdi mdi-delete me-2"></i>Supprimer
              </a></li>
              @endcan
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Colonne principale - Visualisation du document -->
      <div class="col-lg-8">
        <!-- Visualiseur de document -->
        <div class="card mb-4">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-eye-outline me-2"></i>
              Aperçu du document
            </h5>
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-secondary" onclick="zoomOut()">
                <i class="mdi mdi-magnify-minus"></i>
              </button>
              <span class="btn btn-sm btn-outline-secondary" id="zoomLevel">100%</span>
              <button class="btn btn-sm btn-outline-secondary" onclick="zoomIn()">
                <i class="mdi mdi-magnify-plus"></i>
              </button>
              <button class="btn btn-sm btn-outline-secondary" onclick="toggleFullscreen()">
                <i class="mdi mdi-fullscreen"></i>
              </button>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="document-viewer" id="documentViewer">
              <div class="text-center">
                <i class="mdi mdi-file-document-outline mdi-48px text-muted mb-3"></i>
                <h5 class="text-muted">{{ $document->original_filename ?? 'document.pdf' }}</h5>
                <p class="text-muted mb-3">
                  {{ $document->file_size ? number_format($document->file_size / 1024, 0) . ' KB' : '2.5 MB' }}
                </p>
                <button class="btn btn-primary" onclick="loadDocument()">
                  <i class="mdi mdi-eye me-1"></i>
                  Visualiser le document
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Commentaires -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-comment-multiple-outline me-2"></i>
              Commentaires ({{ $document->comments_count ?? 0 }})
            </h5>
          </div>
          <div class="card-body">
            @if(($document->comments_count ?? 0) > 0)
            <div class="mb-4">
              <!-- Exemple de commentaire -->
              <div class="d-flex mb-3">
                <div class="avatar avatar-sm me-3">
                  <span class="avatar-initial rounded-circle bg-label-primary">JD</span>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between align-items-start">
                    <h6 class="mb-1">Jean Dupont</h6>
                    <small class="text-muted">Il y a 2 heures</small>
                  </div>
                  <p class="mb-2">Ce document nécessite une révision de la section 3. Les informations semblent obsolètes.</p>
                  <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary">
                      <i class="mdi mdi-thumb-up me-1"></i>2
                    </button>
                    <button class="btn btn-sm btn-outline-secondary">Répondre</button>
                  </div>
                </div>
              </div>
            </div>
            @endif

            <!-- Nouveau commentaire -->
            <div class="d-flex">
              <div class="avatar avatar-sm me-3">
                <span class="avatar-initial rounded-circle bg-label-success">
                  {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </span>
              </div>
              <div class="flex-grow-1">
                <textarea class="form-control" rows="3" placeholder="Ajouter un commentaire..."></textarea>
                <div class="d-flex justify-content-end mt-2">
                  <button class="btn btn-sm btn-primary">
                    <i class="mdi mdi-send me-1"></i>
                    Publier
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Colonne latérale - Informations et historique -->
      <div class="col-lg-4">
        <!-- Informations du document -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations
            </h5>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-5 fw-medium">Type:</div>
              <div class="col-7">
                <span class="badge bg-label-secondary">
                  {{ $document->document_type_display ?? 'Rapport' }}
                </span>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Catégorie:</div>
              <div class="col-7">{{ $document->category->name ?? 'Documents généraux' }}</div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Auteur:</div>
              <div class="col-7">{{ $document->author ?? 'Non spécifié' }}</div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Langue:</div>
              <div class="col-7">
                <span class="badge bg-label-info">{{ strtoupper($document->language ?? 'FR') }}</span>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Classification:</div>
              <div class="col-7">
                <span class="access-level-badge bg-label-warning">
                  {{ $document->classification_level_display ?? 'Interne' }}
                </span>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Priorité:</div>
              <div class="col-7">
                <span class="badge bg-label-{{ $document->priority_color ?? 'secondary' }}">
                  {{ $document->priority_display ?? 'Moyenne' }}
                </span>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Taille:</div>
              <div class="col-7">{{ $document->file_size ? number_format($document->file_size / 1024, 0) . ' KB' : '2.5 MB' }}</div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Créé par:</div>
              <div class="col-7">{{ $document->createdBy->name ?? 'Système' }}</div>
            </div>
            <div class="row mb-3">
              <div class="col-5 fw-medium">Modifié:</div>
              <div class="col-7">{{ $document->updated_at ? $document->updated_at->format('d/m/Y') : 'Jamais' }}</div>
            </div>
            @if($document->expiry_date ?? false)
            <div class="row mb-3">
              <div class="col-5 fw-medium">Expiration:</div>
              <div class="col-7 text-warning">{{ $document->expiry_date->format('d/m/Y') }}</div>
            </div>
            @endif
          </div>
        </div>

        <!-- Mots-clés -->
        @if($document->keywords ?? false)
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-tag-multiple-outline me-2"></i>
              Mots-clés
            </h5>
          </div>
          <div class="card-body">
            <div class="d-flex flex-wrap gap-1">
              @foreach(explode(',', $document->keywords ?? 'document,ged,sigesc') as $keyword)
              <span class="badge bg-label-primary">{{ trim($keyword) }}</span>
              @endforeach
            </div>
          </div>
        </div>
        @endif

        <!-- Statistiques d'accès -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-chart-line me-2"></i>
              Statistiques
            </h5>
          </div>
          <div class="card-body">
            <div class="row text-center">
              <div class="col-4">
                <div class="d-flex flex-column">
                  <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded bg-label-primary">
                      <i class="mdi mdi-eye mdi-20px"></i>
                    </span>
                  </div>
                  <span class="fw-medium">{{ $document->view_count ?? 15 }}</span>
                  <small class="text-muted">Vues</small>
                </div>
              </div>
              <div class="col-4">
                <div class="d-flex flex-column">
                  <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded bg-label-success">
                      <i class="mdi mdi-download mdi-20px"></i>
                    </span>
                  </div>
                  <span class="fw-medium">{{ $document->download_count ?? 8 }}</span>
                  <small class="text-muted">Téléchargements</small>
                </div>
              </div>
              <div class="col-4">
                <div class="d-flex flex-column">
                  <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded bg-label-info">
                      <i class="mdi mdi-share mdi-20px"></i>
                    </span>
                  </div>
                  <span class="fw-medium">{{ $document->share_count ?? 3 }}</span>
                  <small class="text-muted">Partages</small>
                </div>
              </div>
            </div>

            <!-- Graphique d'accès -->
            <div class="mt-4">
              <div id="accessChart"></div>
            </div>
          </div>
        </div>

        <!-- Historique des versions -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-history me-2"></i>
              Historique
            </h5>
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Document créé</h6>
                  <p class="text-muted mb-1">Version 1.0 uploadée</p>
                  <small class="text-muted">{{ $document->created_at ? $document->created_at->format('d/m/Y à H:i') : 'Aujourd\'hui à 10:30' }}</small>
                </div>
              </div>
              
              <div class="timeline-item">
                <div class="timeline-dot bg-success"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Statut modifié</h6>
                  <p class="text-muted mb-1">Passage en révision</p>
                  <small class="text-muted">{{ $document->updated_at ? $document->updated_at->format('d/m/Y à H:i') : 'Aujourd\'hui à 14:15' }}</small>
                </div>
              </div>

              <div class="timeline-item">
                <div class="timeline-dot bg-info"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Commentaire ajouté</h6>
                  <p class="text-muted mb-1">Par Jean Dupont</p>
                  <small class="text-muted">Aujourd'hui à 16:45</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Partage et permissions -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-account-multiple-outline me-2"></i>
              Accès partagé
            </h5>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span>Partage public</span>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="publicShare">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Partager avec:</label>
              <div class="input-group">
                <input type="email" class="form-control" placeholder="Email utilisateur">
                <button class="btn btn-outline-primary" type="button">
                  <i class="mdi mdi-plus"></i>
                </button>
              </div>
            </div>

            <!-- Liste des utilisateurs avec accès -->
            <div class="d-flex align-items-center mb-2">
              <div class="avatar avatar-xs me-2">
                <span class="avatar-initial rounded-circle bg-label-primary">JD</span>
              </div>
              <div class="flex-grow-1">
                <small class="fw-medium">Jean Dupont</small>
                <br>
                <small class="text-muted">Lecture seule</small>
              </div>
              <button class="btn btn-sm btn-outline-secondary">
                <i class="mdi mdi-cog"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals -->
@include('content.document-management.partials.modals')
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('page-script')
<script>
let currentZoom = 100;

$(document).ready(function() {
    initializeCharts();
});

function initializeCharts() {
    // Graphique d'accès
    const accessChartOptions = {
        series: [{
            name: 'Accès',
            data: [2, 5, 3, 8, 4, 6, 9, 7, 5, 8, 6, 4]
        }],
        chart: {
            type: 'area',
            height: 100,
            sparkline: {
                enabled: true
            }
        },
        colors: ['#696cff'],
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: 'vertical',
                shadeIntensity: 0.4,
                gradientToColors: ['#696cff'],
                inverseColors: false,
                opacityFrom: 0.8,
                opacityTo: 0.2
            }
        },
        stroke: {
            width: 2,
            curve: 'smooth'
        },
        tooltip: {
            enabled: false
        }
    };

    const accessChart = new ApexCharts(document.querySelector('#accessChart'), accessChartOptions);
    accessChart.render();
}

function loadDocument() {
    // Simulation du chargement du document
    const viewer = document.getElementById('documentViewer');
    viewer.innerHTML = `
        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
        </div>
    `;
    
    setTimeout(() => {
        viewer.innerHTML = `
            <iframe src="/assets/sample-document.pdf" 
                    width="100%" height="100%" 
                    style="border: none;">
            </iframe>
        `;
    }, 2000);
}

function zoomIn() {
    if (currentZoom < 200) {
        currentZoom += 25;
        updateZoom();
    }
}

function zoomOut() {
    if (currentZoom > 50) {
        currentZoom -= 25;
        updateZoom();
    }
}

function updateZoom() {
    document.getElementById('zoomLevel').textContent = currentZoom + '%';
    // Appliquer le zoom au document
    const iframe = document.querySelector('#documentViewer iframe');
    if (iframe) {
        iframe.style.transform = `scale(${currentZoom / 100})`;
    }
}

function toggleFullscreen() {
    const viewer = document.getElementById('documentViewer');
    if (!document.fullscreenElement) {
        viewer.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}

function downloadDocument() {
    // Simulation du téléchargement
    const link = document.createElement('a');
    link.href = '/storage/documents/sample-document.pdf';
    link.download = '{{ $document->original_filename ?? "document.pdf" }}';
    link.click();
    
    // Notification
    toastr.success('Téléchargement démarré');
}

function shareDocument() {
    // Ouvrir modal de partage
    $('#shareModal').modal('show');
}

function printDocument() {
    window.print();
}

function archiveDocument() {
    Swal.fire({
        title: 'Archiver le document ?',
        text: 'Le document sera déplacé vers les archives.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Archiver',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // AJAX pour archiver
            toastr.success('Document archivé avec succès');
        }
    });
}

function deleteDocument() {
    Swal.fire({
        title: 'Supprimer le document ?',
        text: 'Cette action est irréversible !',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Supprimer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            // AJAX pour supprimer
            window.location.href = '{{ route("document-management.index") }}';
        }
    });
}
</script>
@endsection
