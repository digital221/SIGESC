@extends('layouts.app')

@section('title', 'Production des Cartes Consulaires')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-1">🏭 Production des Cartes Consulaires</h1>
                            <p class="text-muted mb-0">Génération et gestion des cartes de production haute qualité</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary" onclick="refreshStats()">
                                <i class="mdi mdi-refresh"></i> Actualiser
                            </button>
                            <button class="btn btn-success" onclick="exportAll()">
                                <i class="mdi mdi-download"></i> Exporter tout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="mdi mdi-credit-card-check mdi-36px"></i>
                    </div>
                    <h4 class="mb-1" id="approved-count">{{ $cards->total() }}</h4>
                    <p class="text-muted mb-0">Cartes approuvées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="mdi mdi-image mdi-36px"></i>
                    </div>
                    <h4 class="mb-1" id="generated-count">0</h4>
                    <p class="text-muted mb-0">Images générées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="mdi mdi-printer mdi-36px"></i>
                    </div>
                    <h4 class="mb-1" id="ready-count">0</h4>
                    <p class="text-muted mb-0">Prêtes à imprimer</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="mdi mdi-clock-outline mdi-36px"></i>
                    </div>
                    <h4 class="mb-1" id="processing-count">0</h4>
                    <p class="text-muted mb-0">En traitement</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions en lot -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Actions en lot</h5>
                            <p class="text-muted mb-0">Sélectionnez les cartes pour les traiter en lot</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-secondary btn-sm" onclick="selectAll()">
                                <i class="mdi mdi-checkbox-marked"></i> Tout sélectionner
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="deselectAll()">
                                <i class="mdi mdi-checkbox-blank-outline"></i> Tout désélectionner
                            </button>
                            <button class="btn btn-primary btn-sm" onclick="generateSelected()" disabled id="generate-selected-btn">
                                <i class="mdi mdi-image-multiple"></i> Générer sélectionnées
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des cartes -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Cartes approuvées pour production</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="50">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="select-all-checkbox">
                                        </div>
                                    </th>
                                    <th>Carte</th>
                                    <th>Citoyen</th>
                                    <th>Statut</th>
                                    <th>Template</th>
                                    <th>Images</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cards as $card)
                                <tr data-card-id="{{ $card->id }}">
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input card-checkbox" type="checkbox" value="{{ $card->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="mdi mdi-credit-card"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $card->card_number }}</h6>
                                                <small class="text-muted">{{ $card->created_at->format('d/m/Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0">{{ $card->citizen->full_name }}</h6>
                                            <small class="text-muted">{{ $card->citizen->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ ucfirst($card->status) }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $card->template->name ?? 'Standard' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <span class="badge bg-light text-dark image-status" data-card-id="{{ $card->id }}" data-side="front">
                                                <i class="mdi mdi-image-outline"></i> Recto
                                            </span>
                                            <span class="badge bg-light text-dark image-status" data-card-id="{{ $card->id }}" data-side="back">
                                                <i class="mdi mdi-image-outline"></i> Verso
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-outline-primary btn-sm" onclick="previewCard({{ $card->id }})">
                                                <i class="mdi mdi-eye"></i> Aperçu
                                            </button>
                                            <button class="btn btn-outline-success btn-sm" onclick="generateCard({{ $card->id }})">
                                                <i class="mdi mdi-image"></i> Générer
                                            </button>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="downloadCard({{ $card->id }}, 'front')">
                                                        <i class="mdi mdi-download"></i> Télécharger recto
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="downloadCard({{ $card->id }}, 'back')">
                                                        <i class="mdi mdi-download"></i> Télécharger verso
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" onclick="customizeCard({{ $card->id }})">
                                                        <i class="mdi mdi-palette"></i> Personnaliser
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="mdi mdi-credit-card-off mdi-48px mb-3"></i>
                                            <p>Aucune carte approuvée pour production</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($cards->hasPages())
                <div class="card-footer bg-white">
                    {{ $cards->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu de la carte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Recto</h6>
                        <div class="border rounded p-3 bg-light">
                            <iframe id="front-preview" style="width: 100%; height: 300px; border: none;"></iframe>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Verso</h6>
                        <div class="border rounded p-3 bg-light">
                            <iframe id="back-preview" style="width: 100%; height: 300px; border: none;"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="generateCurrentCard()">Générer les images</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de progression -->
<div class="modal fade" id="progressModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Génération en cours...</h5>
            </div>
            <div class="modal-body">
                <div class="progress mb-3">
                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <div id="progress-text">Initialisation...</div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.image-status.generated {
    background-color: #d4edda !important;
    color: #155724 !important;
}

.card-checkbox:checked ~ .card {
    background-color: #f8f9fa;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
@endpush

@push('scripts')
<script>
let currentCardId = null;
let selectedCards = [];

// Gestion de la sélection
$(document).ready(function() {
    // Checkbox principal
    $('#select-all-checkbox').change(function() {
        $('.card-checkbox').prop('checked', this.checked);
        updateSelectedCards();
    });
    
    // Checkboxes individuelles
    $('.card-checkbox').change(function() {
        updateSelectedCards();
    });
    
    // Vérifier les images existantes
    checkExistingImages();
});

function updateSelectedCards() {
    selectedCards = $('.card-checkbox:checked').map(function() {
        return parseInt($(this).val());
    }).get();
    
    $('#generate-selected-btn').prop('disabled', selectedCards.length === 0);
    
    // Mettre à jour le checkbox principal
    const totalCheckboxes = $('.card-checkbox').length;
    const checkedCheckboxes = $('.card-checkbox:checked').length;
    
    $('#select-all-checkbox').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
    $('#select-all-checkbox').prop('checked', checkedCheckboxes === totalCheckboxes);
}

function selectAll() {
    $('.card-checkbox').prop('checked', true);
    updateSelectedCards();
}

function deselectAll() {
    $('.card-checkbox').prop('checked', false);
    updateSelectedCards();
}

// Aperçu d'une carte
function previewCard(cardId) {
    currentCardId = cardId;
    
    $('#front-preview').attr('src', `/production/cards/${cardId}/preview/front`);
    $('#back-preview').attr('src', `/production/cards/${cardId}/preview/back`);
    
    $('#previewModal').modal('show');
}

// Générer une carte individuelle
function generateCard(cardId) {
    showProgress('Génération de la carte...');
    
    $.ajax({
        url: `/production/cards/${cardId}/generate-all`,
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            hideProgress();
            
            if (response.success) {
                updateImageStatus(cardId, 'generated');
                showNotification('Carte générée avec succès!', 'success');
                updateStats();
            } else {
                showNotification('Erreur: ' + response.error, 'error');
            }
        },
        error: function(xhr) {
            hideProgress();
            showNotification('Erreur lors de la génération', 'error');
        }
    });
}

// Générer les cartes sélectionnées
function generateSelected() {
    if (selectedCards.length === 0) return;
    
    showProgress('Génération des cartes sélectionnées...');
    
    $.ajax({
        url: '/production/cards/batch-generate',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            card_ids: selectedCards
        },
        success: function(response) {
            hideProgress();
            
            // Mettre à jour les statuts
            response.results.forEach(function(result) {
                updateImageStatus(result.card_id, 'generated');
            });
            
            showNotification(`${response.generated} cartes générées avec succès!`, 'success');
            
            if (response.errors > 0) {
                showNotification(`${response.errors} erreurs rencontrées`, 'warning');
            }
            
            updateStats();
            deselectAll();
        },
        error: function(xhr) {
            hideProgress();
            showNotification('Erreur lors de la génération en lot', 'error');
        }
    });
}

// Télécharger une carte
function downloadCard(cardId, side) {
    window.open(`/production/cards/${cardId}/download/${side}`, '_blank');
}

// Personnaliser une carte
function customizeCard(cardId) {
    window.location.href = `/production/cards/${cardId}/design`;
}

// Exporter toutes les cartes
function exportAll() {
    showProgress('Export de toutes les cartes...');
    
    $.ajax({
        url: '/production/cards/export-all',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            hideProgress();
            
            if (response.success) {
                // Créer et télécharger le fichier JSON
                const dataStr = JSON.stringify(response.data, null, 2);
                const dataBlob = new Blob([dataStr], {type: 'application/json'});
                const url = URL.createObjectURL(dataBlob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `cartes_export_${new Date().toISOString().split('T')[0]}.json`;
                link.click();
                
                showNotification(`${response.generated} cartes exportées!`, 'success');
            } else {
                showNotification('Erreur lors de l\'export', 'error');
            }
        },
        error: function(xhr) {
            hideProgress();
            showNotification('Erreur lors de l\'export', 'error');
        }
    });
}

// Vérifier les images existantes
function checkExistingImages() {
    $('.image-status').each(function() {
        const cardId = $(this).data('card-id');
        const side = $(this).data('side');
        const element = $(this);
        
        // Vérifier si l'image existe
        const img = new Image();
        img.onload = function() {
            element.removeClass('bg-light text-dark').addClass('bg-success text-white generated');
            element.find('i').removeClass('mdi-image-outline').addClass('mdi-check');
        };
        img.src = `/assets/img/cards/${cardId}_${side}.png`;
    });
}

// Mettre à jour le statut des images
function updateImageStatus(cardId, status) {
    $(`.image-status[data-card-id="${cardId}"]`).each(function() {
        if (status === 'generated') {
            $(this).removeClass('bg-light text-dark').addClass('bg-success text-white generated');
            $(this).find('i').removeClass('mdi-image-outline').addClass('mdi-check');
        }
    });
}

// Afficher la progression
function showProgress(text) {
    $('#progress-text').text(text);
    $('.progress-bar').css('width', '0%');
    $('#progressModal').modal('show');
    
    // Animation de progression
    let progress = 0;
    const interval = setInterval(function() {
        progress += Math.random() * 10;
        if (progress > 90) progress = 90;
        $('.progress-bar').css('width', progress + '%');
    }, 200);
    
    $('#progressModal').data('interval', interval);
}

// Masquer la progression
function hideProgress() {
    const interval = $('#progressModal').data('interval');
    if (interval) clearInterval(interval);
    
    $('.progress-bar').css('width', '100%');
    setTimeout(function() {
        $('#progressModal').modal('hide');
    }, 500);
}

// Afficher une notification
function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'warning' ? 'alert-warning' : 'alert-danger';
    
    const alert = $(`
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(alert);
    
    setTimeout(function() {
        alert.alert('close');
    }, 5000);
}

// Mettre à jour les statistiques
function updateStats() {
    // Compter les images générées
    const generatedCount = $('.image-status.generated').length / 2; // Divisé par 2 car recto + verso
    $('#generated-count').text(generatedCount);
    $('#ready-count').text(generatedCount);
}

// Actualiser les statistiques
function refreshStats() {
    location.reload();
}

// Générer la carte actuelle depuis le modal
function generateCurrentCard() {
    if (currentCardId) {
        $('#previewModal').modal('hide');
        generateCard(currentCardId);
    }
}
</script>
@endpush
