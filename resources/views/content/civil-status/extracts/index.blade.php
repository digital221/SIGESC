@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Extraits d\'Actes')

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
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-file-document-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Extraits d'Actes</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Gestion des demandes d'extraits d'actes d'état civil - Service SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.extracts.create') }}" class="btn btn-light">
                                <i class="mdi mdi-plus me-2"></i>Nouvelle demande
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Total demandes</span>
                            <div class="d-flex align-items-center my-1">
                                <h4 class="mb-0 me-2">{{ $statistics['total'] ?? 0 }}</h4>
                                <p class="text-success mb-0">(+12%)</p>
                            </div>
                            <small class="mb-0">Ce mois</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="mdi mdi-file-document-multiple mdi-26px"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">En attente</span>
                            <div class="d-flex align-items-center my-1">
                                <h4 class="mb-0 me-2">{{ $statistics['pending'] ?? 0 }}</h4>
                                <p class="text-warning mb-0">({{ $statistics['pending_percentage'] ?? 0 }}%)</p>
                            </div>
                            <small class="mb-0">À traiter</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="mdi mdi-clock-outline mdi-26px"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Prêts</span>
                            <div class="d-flex align-items-center my-1">
                                <h4 class="mb-0 me-2">{{ $statistics['ready'] ?? 0 }}</h4>
                                <p class="text-success mb-0">({{ $statistics['ready_percentage'] ?? 0 }}%)</p>
                            </div>
                            <small class="mb-0">À retirer</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="mdi mdi-check-circle-outline mdi-26px"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Livrés</span>
                            <div class="d-flex align-items-center my-1">
                                <h4 class="mb-0 me-2">{{ $statistics['delivered'] ?? 0 }}</h4>
                                <p class="text-info mb-0">({{ $statistics['delivered_percentage'] ?? 0 }}%)</p>
                            </div>
                            <small class="mb-0">Terminés</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="mdi mdi-truck-delivery-outline mdi-26px"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="mdi mdi-filter-outline me-2"></i>Filtres de recherche
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Type d'acte</label>
                    <select class="form-select" id="filter-type">
                        <option value="">Tous les types</option>
                        <option value="naissance">Naissance</option>
                        <option value="mariage">Mariage</option>
                        <option value="deces">Décès</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select" id="filter-status">
                        <option value="">Tous les statuts</option>
                        <option value="pending">En attente</option>
                        <option value="processing">En cours</option>
                        <option value="ready">Prêt</option>
                        <option value="delivered">Livré</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date de demande</label>
                    <input type="date" class="form-control" id="filter-date">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Actions</label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" id="apply-filters">
                            <i class="mdi mdi-magnify me-1"></i>Filtrer
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="reset-filters">
                            <i class="mdi mdi-refresh me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Liste des demandes d'extraits</h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bulkActionsModal">
                    <i class="mdi mdi-cog-outline me-1"></i>Actions groupées
                </button>
                <button type="button" class="btn btn-outline-success btn-sm" id="export-excel">
                    <i class="mdi mdi-file-excel-outline me-1"></i>Export Excel
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="extractsTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" class="form-check-input" id="select-all">
                            </th>
                            <th>Référence</th>
                            <th>Type d'acte</th>
                            <th>Demandeur</th>
                            <th>Date demande</th>
                            <th>Statut</th>
                            <th>Priorité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($extracts ?? [] as $extract)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input row-checkbox" value="{{ $extract->id }}">
                            </td>
                            <td>
                                <span class="fw-medium">{{ $extract->reference_number }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @switch($extract->document_type)
                                        @case('naissance')
                                            <i class="mdi mdi-baby-face-outline text-primary me-2"></i>
                                            <span class="badge bg-label-primary">Naissance</span>
                                            @break
                                        @case('mariage')
                                            <i class="mdi mdi-heart-outline text-success me-2"></i>
                                            <span class="badge bg-label-success">Mariage</span>
                                            @break
                                        @case('deces')
                                            <i class="mdi mdi-cross text-dark me-2"></i>
                                            <span class="badge bg-label-dark">Décès</span>
                                            @break
                                        @default
                                            <i class="mdi mdi-file-document-outline text-info me-2"></i>
                                            <span class="badge bg-label-info">Autre</span>
                                    @endswitch
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <div class="avatar-initial bg-label-secondary rounded-circle">
                                            {{ substr($extract->requester_name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <span class="fw-medium">{{ $extract->requester_name }}</span>
                                        <br><small class="text-muted">{{ $extract->requester_phone }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $extract->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td>
                                @switch($extract->status)
                                    @case('pending')
                                        <span class="badge bg-warning">En attente</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-info">En cours</span>
                                        @break
                                    @case('ready')
                                        <span class="badge bg-success">Prêt</span>
                                        @break
                                    @case('delivered')
                                        <span class="badge bg-primary">Livré</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $extract->status }}</span>
                                @endswitch
                            </td>
                            <td>
                                @if($extract->is_urgent)
                                    <span class="badge bg-danger">
                                        <i class="mdi mdi-fire me-1"></i>Urgent
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark">Normal</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="mdi mdi-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('civil-status.extracts.show', $extract->id) }}">
                                                <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('civil-status.extracts.edit', $extract->id) }}">
                                                <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-success" href="#" onclick="updateStatus({{ $extract->id }}, 'ready')">
                                                <i class="mdi mdi-check-circle-outline me-2"></i>Marquer prêt
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-primary" href="#" onclick="updateStatus({{ $extract->id }}, 'delivered')">
                                                <i class="mdi mdi-truck-delivery-outline me-2"></i>Marquer livré
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" onclick="deleteExtract({{ $extract->id }})">
                                                <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="mdi mdi-file-document-outline mdi-48px text-muted mb-2"></i>
                                    <h6 class="text-muted">Aucune demande d'extrait trouvée</h6>
                                    <p class="text-muted mb-3">Commencez par créer une nouvelle demande d'extrait</p>
                                    <a href="{{ route('civil-status.extracts.create') }}" class="btn btn-primary">
                                        <i class="mdi mdi-plus me-2"></i>Nouvelle demande
                                    </a>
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

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actions groupées</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Sélectionnez une action à appliquer aux éléments sélectionnés :</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-info" onclick="bulkAction('processing')">
                        <i class="mdi mdi-cog-outline me-2"></i>Marquer "En cours"
                    </button>
                    <button type="button" class="btn btn-outline-success" onclick="bulkAction('ready')">
                        <i class="mdi mdi-check-circle-outline me-2"></i>Marquer "Prêt"
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="bulkAction('delivered')">
                        <i class="mdi mdi-truck-delivery-outline me-2"></i>Marquer "Livré"
                    </button>
                    <hr>
                    <button type="button" class="btn btn-outline-danger" onclick="bulkAction('delete')">
                        <i class="mdi mdi-delete-outline me-2"></i>Supprimer sélectionnés
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable
    const table = $('#extractsTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[4, 'desc']], // Sort by date
        language: {
            url: '/assets/vendor/libs/datatables-bs5/fr.json'
        }
    });

    // Select all functionality
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Filter functionality
    document.getElementById('apply-filters').addEventListener('click', function() {
        const type = document.getElementById('filter-type').value;
        const status = document.getElementById('filter-status').value;
        const date = document.getElementById('filter-date').value;

        // Apply filters to DataTable
        table.columns(2).search(type);
        table.columns(5).search(status);
        if (date) {
            table.columns(4).search(date);
        }
        table.draw();
    });

    // Reset filters
    document.getElementById('reset-filters').addEventListener('click', function() {
        document.getElementById('filter-type').value = '';
        document.getElementById('filter-status').value = '';
        document.getElementById('filter-date').value = '';
        table.search('').columns().search('').draw();
    });

    // Export functionality
    document.getElementById('export-excel').addEventListener('click', function() {
        window.location.href = '{{ route("civil-status.extracts.export") }}';
    });
});

// Update status function
function updateStatus(id, status) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut ?')) {
        fetch(`/civil-status/extracts/${id}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut');
            }
        });
    }
}

// Delete extract function
function deleteExtract(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')) {
        fetch(`/civil-status/extracts/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        });
    }
}

// Bulk actions function
function bulkAction(action) {
    const selected = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('Veuillez sélectionner au moins un élément');
        return;
    }

    if (confirm(`Êtes-vous sûr de vouloir appliquer cette action à ${selected.length} élément(s) ?`)) {
        fetch('/civil-status/extracts/bulk-action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                action: action,
                ids: selected
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'action groupée');
            }
        });
    }
}
</script>
@endsection
