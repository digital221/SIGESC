@extends('layouts.app')

@section('title', 'Template: ' . $cardTemplate->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-id-card me-2"></i>
                            {{ $cardTemplate->name }}
                            <span class="badge bg-{{ $cardTemplate->is_active ? 'success' : 'secondary' }} ms-2">
                                {{ $cardTemplate->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </h4>
                        <div class="d-flex gap-2">
                            <a href="{{ route('card-templates.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>
                                Retour à la liste
                            </a>
                            @can('edit_templates')
                            <a href="{{ route('card-templates.edit', $cardTemplate) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i>
                                Modifier
                            </a>
                            @endcan
                            @can('delete_templates')
                            <button class="btn btn-danger btn-sm" onclick="deleteTemplate({{ $cardTemplate->id }})">
                                <i class="fas fa-trash me-1"></i>
                                Supprimer
                            </button>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Informations principales -->
                        <div class="col-lg-8">
                            <div class="row">
                                <!-- Informations de base -->
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Informations de base
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td><strong>Nom:</strong></td>
                                                    <td>{{ $cardTemplate->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Type:</strong></td>
                                                    <td>
                                                        <span class="badge bg-{{ $cardTemplate->template_type === 'consular' ? 'primary' : ($cardTemplate->template_type === 'diplomatic' ? 'success' : 'info') }}">
                                                            {{ ucfirst($cardTemplate->template_type) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Version:</strong></td>
                                                    <td>
                                                        <span class="badge bg-light text-dark">v{{ $cardTemplate->version ?? '1.0' }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Statut:</strong></td>
                                                    <td>
                                                        <span class="badge bg-{{ $cardTemplate->is_active ? 'success' : 'secondary' }}">
                                                            {{ $cardTemplate->is_active ? 'Actif' : 'Inactif' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fichiers -->
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="fas fa-file-image me-2"></i>
                                                Fichiers
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <strong>Recto:</strong>
                                                @if($cardTemplate->front_template)
                                                <div class="d-flex align-items-center mt-1">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <span class="me-2">Disponible</span>
                                                    <a href="{{ Storage::url($cardTemplate->front_template) }}" 
                                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                                @else
                                                <div class="d-flex align-items-center mt-1">
                                                    <i class="fas fa-times-circle text-danger me-2"></i>
                                                    <span>Aucun fichier</span>
                                                </div>
                                                @endif
                                            </div>

                                            <div>
                                                <strong>Verso:</strong>
                                                @if($cardTemplate->back_template)
                                                <div class="d-flex align-items-center mt-1">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <span class="me-2">Disponible</span>
                                                    <a href="{{ Storage::url($cardTemplate->back_template) }}" 
                                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                                @else
                                                <div class="d-flex align-items-center mt-1">
                                                    <i class="fas fa-times-circle text-danger me-2"></i>
                                                    <span>Aucun fichier</span>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                @if($cardTemplate->description)
                                <div class="col-12 mb-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="fas fa-align-left me-2"></i>
                                                Description
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $cardTemplate->description }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Aperçu des fichiers -->
                                @if($cardTemplate->front_template || $cardTemplate->back_template)
                                <div class="col-12 mb-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="fas fa-images me-2"></i>
                                                Aperçu des fichiers
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @if($cardTemplate->front_template)
                                                <div class="col-md-6 mb-3">
                                                    <h6>Recto</h6>
                                                    <div class="border rounded p-2 text-center" style="min-height: 200px;">
                                                        @if(in_array(pathinfo($cardTemplate->front_template, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                                        <img src="{{ Storage::url($cardTemplate->front_template) }}" 
                                                             alt="Recto" class="img-fluid" style="max-height: 180px;">
                                                        @else
                                                        <div class="d-flex align-items-center justify-content-center h-100">
                                                            <div class="text-center">
                                                                <i class="fas fa-file-alt fa-3x text-muted mb-2"></i>
                                                                <p class="text-muted">{{ strtoupper(pathinfo($cardTemplate->front_template, PATHINFO_EXTENSION)) }}</p>
                                                                <a href="{{ Storage::url($cardTemplate->front_template) }}" 
                                                                   target="_blank" class="btn btn-sm btn-primary">
                                                                    Ouvrir
                                                                </a>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif

                                                @if($cardTemplate->back_template)
                                                <div class="col-md-6 mb-3">
                                                    <h6>Verso</h6>
                                                    <div class="border rounded p-2 text-center" style="min-height: 200px;">
                                                        @if(in_array(pathinfo($cardTemplate->back_template, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                                        <img src="{{ Storage::url($cardTemplate->back_template) }}" 
                                                             alt="Verso" class="img-fluid" style="max-height: 180px;">
                                                        @else
                                                        <div class="d-flex align-items-center justify-content-center h-100">
                                                            <div class="text-center">
                                                                <i class="fas fa-file-alt fa-3x text-muted mb-2"></i>
                                                                <p class="text-muted">{{ strtoupper(pathinfo($cardTemplate->back_template, PATHINFO_EXTENSION)) }}</p>
                                                                <a href="{{ Storage::url($cardTemplate->back_template) }}" 
                                                                   target="_blank" class="btn btn-sm btn-primary">
                                                                    Ouvrir
                                                                </a>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="col-lg-4">
                            <!-- Métadonnées -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-clock me-2"></i>
                                        Métadonnées
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td><strong>Créé par:</strong></td>
                                            <td>
                                                @if($cardTemplate->creator)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user text-muted me-1"></i>
                                                    {{ $cardTemplate->creator->name }}
                                                </div>
                                                @else
                                                <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Créé le:</strong></td>
                                            <td>{{ $cardTemplate->created_at->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Modifié par:</strong></td>
                                            <td>
                                                @if($cardTemplate->updater)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user text-muted me-1"></i>
                                                    {{ $cardTemplate->updater->name }}
                                                </div>
                                                @else
                                                <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Modifié le:</strong></td>
                                            <td>{{ $cardTemplate->updated_at->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Utilisation -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Utilisation
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <h4 class="text-primary">{{ $cardTemplate->consularCards->count() }}</h4>
                                        <p class="text-muted mb-0">Cartes utilisant ce template</p>
                                    </div>
                                    @if($cardTemplate->consularCards->count() > 0)
                                    <hr>
                                    <div class="d-grid">
                                        <a href="{{ route('consular-cards.index', ['template_id' => $cardTemplate->id]) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-list me-1"></i>
                                            Voir les cartes
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions rapides -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-bolt me-2"></i>
                                        Actions rapides
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        @can('create_cards')
                                        <a href="{{ route('consular-cards.create', ['template_id' => $cardTemplate->id]) }}" 
                                           class="btn btn-success btn-sm">
                                            <i class="fas fa-plus me-1"></i>
                                            Créer une carte avec ce template
                                        </a>
                                        @endcan
                                        
                                        @can('edit_templates')
                                        <button class="btn btn-outline-primary btn-sm" onclick="duplicateTemplate({{ $cardTemplate->id }})">
                                            <i class="fas fa-copy me-1"></i>
                                            Dupliquer ce template
                                        </button>
                                        @endcan
                                        
                                        <button class="btn btn-outline-info btn-sm" onclick="exportTemplate({{ $cardTemplate->id }})">
                                            <i class="fas fa-download me-1"></i>
                                            Exporter
                                        </button>
                                        
                                        @can('edit_templates')
                                        <button class="btn btn-outline-warning btn-sm" onclick="toggleStatus({{ $cardTemplate->id }})">
                                            <i class="fas fa-toggle-{{ $cardTemplate->is_active ? 'on' : 'off' }} me-1"></i>
                                            {{ $cardTemplate->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configuration avancée -->
                    @if($cardTemplate->dimensions || $cardTemplate->colors || $cardTemplate->fonts || $cardTemplate->styles || $cardTemplate->security_features)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-cogs me-2"></i>
                                        Configuration avancée
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @if($cardTemplate->dimensions)
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <h6>Dimensions</h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode(json_decode($cardTemplate->dimensions), JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif

                                        @if($cardTemplate->colors)
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <h6>Couleurs</h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode(json_decode($cardTemplate->colors), JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif

                                        @if($cardTemplate->fonts)
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <h6>Polices</h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode(json_decode($cardTemplate->fonts), JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif

                                        @if($cardTemplate->styles)
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <h6>Styles</h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode(json_decode($cardTemplate->styles), JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif

                                        @if($cardTemplate->security_features)
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <h6>Sécurité</h6>
                                            <pre class="bg-light p-2 rounded"><code>{{ json_encode(json_decode($cardTemplate->security_features), JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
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

function duplicateTemplate(templateId) {
    if (confirm('Voulez-vous créer une copie de ce template ?')) {
        // Rediriger vers la page de création avec les données pré-remplies
        window.location.href = `/card-templates/create?duplicate=${templateId}`;
    }
}

function exportTemplate(templateId) {
    // Créer un lien de téléchargement
    const link = document.createElement('a');
    link.href = `/card-templates/${templateId}/export`;
    link.download = `template_${templateId}.json`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function toggleStatus(templateId) {
    const currentStatus = {{ $cardTemplate->is_active ? 'true' : 'false' }};
    const action = currentStatus ? 'désactiver' : 'activer';
    
    if (confirm(`Voulez-vous ${action} ce template ?`)) {
        fetch(`/card-templates/${templateId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                is_active: !currentStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la mise à jour du statut');
        });
    }
}
</script>
@endpush

@push('styles')
<style>
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.table-borderless td {
    border: none;
    padding: 0.5rem 0;
}

pre {
    font-size: 0.75rem;
    max-height: 200px;
    overflow-y: auto;
}

.badge {
    font-size: 0.75rem;
}

.btn {
    border-radius: 6px;
}

.img-fluid {
    border-radius: 6px;
}

.border {
    border-color: #dee2e6 !important;
}

.text-center h4 {
    font-weight: 700;
}

.d-grid .btn {
    border-radius: 6px;
}
</style>
@endpush
