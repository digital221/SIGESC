@extends('layouts.app')

@section('title', 'Templates de Cartes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-id-card me-2"></i>
                            Templates de Cartes
                        </h4>
                        <div class="d-flex gap-2">
                            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                                <i class="fas fa-filter me-1"></i>
                                Filtres
                            </button>
                            @can('create_templates')
                            <a href="{{ route('card-templates.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i>
                                Nouveau Template
                            </a>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filtres rapides -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="typeFilter">
                                <option value="">Tous les types</option>
                                <option value="consular">Consulaire</option>
                                <option value="diplomatic">Diplomatique</option>
                                <option value="service">Service</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="statusFilter">
                                <option value="">Tous les statuts</option>
                                <option value="1">Actifs</option>
                                <option value="0">Inactifs</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Rechercher par nom...">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-secondary btn-sm w-100" id="resetFilters">
                                <i class="fas fa-undo me-1"></i>
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $templates->total() }}</h5>
                                    <p class="card-text">Total Templates</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $templates->where('is_active', true)->count() }}</h5>
                                    <p class="card-text">Actifs</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $templates->where('template_type', 'consular')->count() }}</h5>
                                    <p class="card-text">Consulaires</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $templates->where('is_active', false)->count() }}</h5>
                                    <p class="card-text">Inactifs</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table des templates -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Version</th>
                                    <th>Statut</th>
                                    <th>Fichiers</th>
                                    <th>Créé par</th>
                                    <th>Date création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $template)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-id-card text-primary me-2"></i>
                                            <div>
                                                <strong>{{ $template->name }}</strong>
                                                @if($template->description)
                                                <br><small class="text-muted">{{ Str::limit($template->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $template->template_type === 'consular' ? 'primary' : ($template->template_type === 'diplomatic' ? 'success' : 'info') }}">
                                            {{ ucfirst($template->template_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">v{{ $template->version ?? '1.0' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $template->is_active ? 'success' : 'secondary' }}">
                                            {{ $template->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            @if($template->front_template)
                                            <span class="badge bg-info" title="Fichier recto disponible">
                                                <i class="fas fa-file-image"></i> Recto
                                            </span>
                                            @endif
                                            @if($template->back_template)
                                            <span class="badge bg-info" title="Fichier verso disponible">
                                                <i class="fas fa-file-image"></i> Verso
                                            </span>
                                            @endif
                                            @if(!$template->front_template && !$template->back_template)
                                            <span class="badge bg-warning">Aucun fichier</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($template->creator)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user text-muted me-1"></i>
                                            {{ $template->creator->name }}
                                        </div>
                                        @else
                                        <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $template->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('card-templates.show', $template) }}" class="btn btn-outline-primary btn-sm" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @can('edit_templates')
                                            <a href="{{ route('card-templates.edit', $template) }}" class="btn btn-outline-warning btn-sm" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endcan
                                            @can('delete_templates')
                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteTemplate({{ $template->id }})" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>Aucun template trouvé</p>
                                            @can('create_templates')
                                            <a href="{{ route('card-templates.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>
                                                Créer le premier template
                                            </a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($templates->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $templates->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de filtres avancés -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filtres avancés</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="advancedFilterForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type de template</label>
                            <select class="form-select" name="type">
                                <option value="">Tous</option>
                                <option value="consular">Consulaire</option>
                                <option value="diplomatic">Diplomatique</option>
                                <option value="service">Service</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" name="active">
                                <option value="">Tous</option>
                                <option value="1">Actifs</option>
                                <option value="0">Inactifs</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Recherche</label>
                        <input type="text" class="form-control" name="search" placeholder="Nom du template...">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de création (depuis)</label>
                            <input type="date" class="form-control" name="date_from">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de création (jusqu'à)</label>
                            <input type="date" class="form-control" name="date_to">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="applyAdvancedFilters()">Appliquer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtres rapides
    const typeFilter = document.getElementById('typeFilter');
    const statusFilter = document.getElementById('statusFilter');
    const searchInput = document.getElementById('searchInput');
    const resetFilters = document.getElementById('resetFilters');

    // Appliquer les filtres
    function applyFilters() {
        const params = new URLSearchParams();
        
        if (typeFilter.value) params.append('type', typeFilter.value);
        if (statusFilter.value) params.append('active', statusFilter.value);
        if (searchInput.value) params.append('search', searchInput.value);
        
        const url = new URL(window.location.href);
        url.search = params.toString();
        window.location.href = url.toString();
    }

    // Event listeners
    typeFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(applyFilters, 500);
    });

    resetFilters.addEventListener('click', function() {
        window.location.href = window.location.pathname;
    });

    // Récupérer les valeurs actuelles des filtres depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('type')) typeFilter.value = urlParams.get('type');
    if (urlParams.get('active')) statusFilter.value = urlParams.get('active');
    if (urlParams.get('search')) searchInput.value = urlParams.get('search');
});

// Fonction pour supprimer un template
function deleteTemplate(templateId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce template ? Cette action est irréversible.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/card-templates/${templateId}`;
        form.style.display = 'none';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Filtres avancés
function applyAdvancedFilters() {
    const form = document.getElementById('advancedFilterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams();
    
    for (const [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    const url = new URL(window.location.href);
    url.search = params.toString();
    window.location.href = url.toString();
}
</script>
@endpush

@push('styles')
<style>
.card {
    border: none;
    border-radius: 10px;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.875rem;
}

.badge {
    font-size: 0.75rem;
}

.btn-group .btn {
    border-radius: 4px;
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.table-responsive {
    border-radius: 8px;
}

.card-body .card {
    border: 1px solid rgba(0,0,0,0.125);
}

.form-select-sm, .form-control-sm {
    font-size: 0.875rem;
}
</style>
@endpush
