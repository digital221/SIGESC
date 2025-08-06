@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de la Carte')

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">📄 Détails de la Carte Consulaire</h4>
                            <p class="text-muted mb-0">Informations complètes de la carte
                                #{{ $consularCard->card_number ?? 'Non attribué' }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editCardModal">
                                <i class="mdi mdi-swap-horizontal me-1"></i>CHANGER STATUT
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Card Information -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-credit-card me-2"></i>Informations de la carte
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Numéro de carte</label>
                                <p class="fw-medium">{{ $consularCard->card_number ?? 'Non attribué' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Type de carte</label>
                                <p class="fw-medium text-capitalize">{{ $consularCard->card_type ?? 'Standard' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Statut</label>
                                <div>
                                    @php
                                        $statusConfig = [
                                            'pending' => ['class' => 'bg-label-warning', 'icon' => 'mdi-clock-outline', 'text' => 'En attente'],
                                            'approved' => ['class' => 'bg-label-success', 'icon' => 'mdi-check-circle', 'text' => 'Approuvée'],
                                            'printed' => ['class' => 'bg-label-info', 'icon' => 'mdi-printer', 'text' => 'Imprimée'],
                                            'delivered' => ['class' => 'bg-label-primary', 'icon' => 'mdi-truck-delivery', 'text' => 'Livrée'],
                                            'rejected' => ['class' => 'bg-label-danger', 'icon' => 'mdi-close-circle', 'text' => 'Rejetée'],
                                        ];
                                        $config = $statusConfig[$consularCard->status] ?? $statusConfig['pending'];
                                    @endphp
                                    <span class="badge {{ $config['class'] }} fs-6">
                                        <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Date de demande</label>
                                <p class="fw-medium">{{ $consularCard->created_at->format('d/m/Y à H:i') }}</p>
                                <small class="text-muted">{{ $consularCard->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Valide jusqu'au</label>
                                @if($consularCard->expiry_date)
                                    <p class="fw-medium">
                                        {{ \Carbon\Carbon::parse($consularCard->expiry_date)->format('d/m/Y') }}
                                    </p>
                                    <small class="text-muted">
                                        @if(\Carbon\Carbon::parse($consularCard->expiry_date)->isPast())
                                            <span class="text-danger">Expirée</span>
                                        @else
                                            Expire dans {{ \Carbon\Carbon::parse($consularCard->expiry_date)->diffForHumans() }}
                                        @endif
                                    </small>
                                @else
                                    <p class="text-muted">Non définie</p>
                                @endif
                            </div>
                            @if($consularCard->rejection_reason)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Raison du rejet</label>
                                    <p class="text-danger">{{ $consularCard->rejection_reason }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($consularCard->notes)
                        <div class="mt-3">
                            <label class="form-label text-muted">Notes</label>
                            <p>{{ $consularCard->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Citizen Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-account me-2"></i>Informations du citoyen
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center mb-3">
                                @if(isset($consularCard->citizen) && $consularCard->citizen)
                                    @if($consularCard->citizen->photo_path && Storage::disk('public')->exists($consularCard->citizen->photo_path))
                                        <img src="{{ Storage::url($consularCard->citizen->photo_path) }}" alt="Photo"
                                            class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <div class="avatar avatar-xl">
                                            <div class="avatar-initial bg-label-primary rounded-circle fs-2">
                                                {{ isset($consularCard->citizen->first_name) && isset($consularCard->citizen->last_name) ? 
                                                   strtoupper(substr($consularCard->citizen->first_name, 0, 1) . substr($consularCard->citizen->last_name, 0, 1)) : 
                                                   'NC' }}
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-warning">Données citoyen indisponibles</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-9">
                            @if(isset($consularCard->citizen) && $consularCard->citizen)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Nom complet</label>
                                            <p class="fw-medium">{{ $consularCard->citizen->first_name ?? 'Non renseigné' }}
                                                {{ $consularCard->citizen->last_name ?? '' }}
                                            </p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Code citoyen</label>
                                            <p class="fw-medium">{{ $consularCard->citizen->citizen_code ?? 'Non renseigné' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Date de naissance</label>
                                            <p>
                                            @if(isset($consularCard->citizen->date_of_birth) && $consularCard->citizen->date_of_birth)
                                                {{ \Carbon\Carbon::parse($consularCard->citizen->date_of_birth)->format('d/m/Y') }}
                                            @else
                                                Non renseignée
                                            @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Email</label>
                                            <p>{{ $consularCard->citizen->email ?? 'Non renseigné' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Téléphone</label>
                                            <p>{{ $consularCard->citizen->phone ?? 'Non renseigné' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Nationalité</label>
                                            <p>{{ $consularCard->citizen->nationality ?? 'Non renseignée' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-danger">
                                    <h5><i class="mdi mdi-alert-circle-outline"></i> Erreur de liaison</h5>
                                    <p>Aucune information citoyen n'est disponible pour cette carte. Veuillez contacter l'administrateur système.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3">
                        @if(isset($consularCard->citizen) && $consularCard->citizen)
                            <a href="{{ route('citizens.show', $consularCard->citizen) }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-eye me-1"></i>Voir le profil complet
                            </a>
                        @else
                            <button class="btn btn-outline-secondary" disabled>
                                <i class="mdi mdi-eye-off me-1"></i>Profil citoyen non disponible
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Timeline -->
        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-lightning-bolt me-2"></i>Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($consularCard->status === 'draft')
                            <button type="button" class="btn btn-primary" onclick="submitCard({{ $consularCard->id }})">
                                <i class="mdi mdi-send me-1"></i>Soumettre
                            </button>
                        @elseif($consularCard->status === 'submitted')
                            <button type="button" class="btn btn-success" onclick="validateCard({{ $consularCard->id }})">
                                <i class="mdi mdi-check-circle me-1"></i>Valider
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard({{ $consularCard->id }})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        @elseif($consularCard->status === 'validated')
                            <button type="button" class="btn btn-success" onclick="approveCard({{ $consularCard->id }})">
                                <i class="mdi mdi-check-all me-1"></i>Approuver
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard({{ $consularCard->id }})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        @elseif($consularCard->status === 'pending')
                            <button type="button" class="btn btn-success" onclick="approveCard({{ $consularCard->id }})">
                                <i class="mdi mdi-check me-1"></i>Approuver
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard({{ $consularCard->id }})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        @elseif($consularCard->status === 'approved')
                            <button type="button" class="btn btn-primary" onclick="printCard({{ $consularCard->id }})">
                                <i class="mdi mdi-printer me-2"></i>Imprimer la carte
                            </button>
                            
                            <!-- Bouton pour l'impression avancée recto-verso -->
                            <a href="{{ route('printing.cards.print-form', ['card' => $consularCard->id]) }}" class="btn btn-info ms-2">
                                <i class="mdi mdi-printer-3d me-2"></i>Impression recto-verso
                                <span class="badge bg-white text-info">Nouveau</span>
                            </a>
                        @elseif($consularCard->status === 'printed')
                            <button type="button" class="btn btn-success" onclick="deliverCard({{ $consularCard->id }})">
                                <i class="mdi mdi-truck-delivery me-1"></i>Marquer comme livrée
                            </button>
                        @endif

                        @if(in_array($consularCard->status, ['approved', 'printed', 'delivered']))
                            <a href="{{ route('consular-cards.print-card', $consularCard) }}" target="_blank"
                                class="btn btn-outline-info">
                                <i class="mdi mdi-printer-outline me-1"></i>Imprimer la carte
                            </a>
                        @endif

                        <button type="button" class="btn btn-outline-danger" onclick="deleteCard({{ $consularCard->id }})">
                            <i class="mdi mdi-trash-can me-1"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-timeline me-2"></i>Historique
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-primary"></div>
                            <div class="timeline-event">
                                <div class="timeline-header">
                                    <h6 class="mb-0">Demande créée</h6>
                                    <small class="text-muted">{{ $consularCard->created_at->format('d/m/Y à H:i') }}</small>
                                </div>
                                <p class="mb-0">Demande de carte consulaire initiée</p>
                            </div>
                        </div>

                        @if($consularCard->approved_at)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-success"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Carte approuvée</h6>
                                        <small
                                            class="text-muted">{{ $consularCard->approved_at->format('d/m/Y à H:i') }}</small>
                                    </div>
                                    <p class="mb-0">
                                        Approuvée par {{ $consularCard->approvedBy->name ?? 'Système' }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($consularCard->printed_at)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-info"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Carte imprimée</h6>
                                        <small class="text-muted">{{ $consularCard->printed_at->format('d/m/Y à H:i') }}</small>
                                    </div>
                                    <p class="mb-0">
                                        Imprimée par {{ $consularCard->printedBy->name ?? 'Système' }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($consularCard->delivered_at)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-primary"></div>
                                <div class="timeline-event">
                                    <div class="timeline-header">
                                        <h6 class="mb-0">Carte livrée</h6>
                                        <small
                                            class="text-muted">{{ $consularCard->delivered_at->format('d/m/Y à H:i') }}</small>
                                    </div>
                                    <p class="mb-0">
                                        Livrée par {{ $consularCard->deliveredBy->name ?? 'Système' }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'édition -->
    <div class="modal fade" id="editCardModal" tabindex="-1" aria-labelledby="editCardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCardModalLabel">
                        <i class="mdi mdi-swap-horizontal me-2"></i>Changer le Statut de la Carte
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editCardForm">
                    <div class="modal-body">
                        @csrf
                        @method('PUT')
                        
                        <!-- Statut -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" {{ $consularCard->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="pending" {{ $consularCard->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="validated" {{ $consularCard->status === 'validated' ? 'selected' : '' }}>Validée</option>
                                <option value="approved" {{ $consularCard->status === 'approved' ? 'selected' : '' }}>Approuvée</option>
                                <option value="rejected" {{ $consularCard->status === 'rejected' ? 'selected' : '' }}>Rejetée</option>
                                <option value="printed" {{ $consularCard->status === 'printed' ? 'selected' : '' }}>Imprimée</option>
                                <option value="delivered" {{ $consularCard->status === 'delivered' ? 'selected' : '' }}>Livrée</option>
                                <option value="expired" {{ $consularCard->status === 'expired' ? 'selected' : '' }}>Expirée</option>
                                <option value="cancelled" {{ $consularCard->status === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        
                        <!-- Raison (pour rejet/annulation) -->
                        <div class="mb-3" id="reasonField" style="display: none;">
                            <label for="reason" class="form-label">Raison du rejet/annulation</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Expliquez la raison...">{{ $consularCard->rejection_reason }}</textarea>
                        </div>
                        
                        <!-- Type de carte -->
                        <div class="mb-3">
                            <label for="card_type" class="form-label">Type de carte</label>
                            <select class="form-select" id="card_type" name="card_type">
                                <option value="standard" {{ $consularCard->card_type === 'standard' ? 'selected' : '' }}>Standard</option>
                                <option value="premium" {{ $consularCard->card_type === 'premium' ? 'selected' : '' }}>Premium</option>
                                <option value="diplomatic" {{ $consularCard->card_type === 'diplomatic' ? 'selected' : '' }}>Diplomatique</option>
                            </select>
                        </div>
                        
                        <!-- Date d'expiration -->
                        <div class="mb-3">
                            <label for="expiry_date" class="form-label">Date d'expiration</label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" 
                                   value="{{ $consularCard->expiry_date ? $consularCard->expiry_date->format('Y-m-d') : '' }}">
                        </div>
                        
                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Notes additionnelles...">{{ $consularCard->notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save me-1"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Zone de notifications -->
    <div id="notificationArea" class="position-fixed top-0 end-0 p-3" style="z-index: 1055;"></div>

    @push('scripts')
        <script>
            function submitCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir soumettre cette carte?')) {
                    fetch(`/consular-cards/${cardId}/submit`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Carte soumise avec succès!', 'success');
                                // Mettre à jour l'interface dynamiquement
                                if (data.card) {
                                    updatePageContent(data.card);
                                } else {
                                    // Si pas de données carte, mettre à jour juste les boutons pour le statut 'submitted'
                                    updateActionButtons('submitted');
                                    updateStatusBadge('submitted');
                                }
                            } else {
                                showNotification(data.message || 'Erreur lors de la soumission', 'error');
                            }
                        })
                        .catch(error => {
                            showNotification('Erreur lors de la soumission', 'error');
                        });
                }
            }

            function validateCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir valider cette carte?')) {
                    fetch(`/consular-cards/${cardId}/validate`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Carte validée avec succès!', 'success');
                                // Mettre à jour l'interface dynamiquement
                                if (data.card) {
                                    updatePageContent(data.card);
                                } else {
                                    // Si pas de données carte, mettre à jour juste les boutons pour le statut 'validated'
                                    updateActionButtons('validated');
                                    updateStatusBadge('validated');
                                }
                            } else {
                                showNotification(data.message || 'Erreur lors de la validation', 'error');
                            }
                        })
                        .catch(error => {
                            showNotification('Erreur lors de la validation', 'error');
                        });
                }
            }

            function approveCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir approuver cette carte?')) {
                    fetch(`/consular-cards/${cardId}/approve`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Carte approuvée avec succès!', 'success');
                                // Mettre à jour l'interface dynamiquement
                                if (data.card) {
                                    updatePageContent(data.card);
                                } else {
                                    updateActionButtons('approved');
                                    updateStatusBadge('approved');
                                }
                            } else {
                                showNotification(data.message || 'Erreur lors de l\'approbation', 'error');
                            }
                        });
                }
            }

            function rejectCard(cardId) {
                const reason = prompt('Raison du rejet:');
                if (reason) {
                    fetch(`/consular-cards/${cardId}/reject`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ reason: reason })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Carte rejetée avec succès', 'success');
                                // Mettre à jour l'interface dynamiquement
                                if (data.card) {
                                    updatePageContent(data.card);
                                } else {
                                    updateActionButtons('rejected');
                                    updateStatusBadge('rejected');
                                }
                            } else {
                                showNotification('Erreur lors du rejet', 'error');
                            }
                        });
                }
            }

            function printCard(cardId) {
                if (confirm('Envoyer cette carte en impression?')) {
                    fetch(`/consular-cards/${cardId}/print`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('Erreur lors de l\'envoi en impression');
                            }
                        });
                }
            }

            function deliverCard(cardId) {
                if (confirm('Marquer cette carte comme livrée?')) {
                    fetch(`/consular-cards/${cardId}/deliver`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification('Carte marquée comme livrée!', 'success');
                                // Mettre à jour l'interface dynamiquement
                                if (data.card) {
                                    updatePageContent(data.card);
                                } else {
                                    updateActionButtons('delivered');
                                    updateStatusBadge('delivered');
                                }
                            } else {
                                showNotification('Erreur lors de la livraison', 'error');
                            }
                        });
                }
            }

            function deleteCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir supprimer cette carte? Cette action est irréversible.')) {
                    fetch(`/consular-cards/${cardId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = '/consular-cards';
                            } else {
                                alert('Erreur lors de la suppression');
                            }
                        });
                }
            }

            // Gestion du modal d'édition
            document.addEventListener('DOMContentLoaded', function() {
                const statusSelect = document.getElementById('status');
                const reasonField = document.getElementById('reasonField');
                const editForm = document.getElementById('editCardForm');
                const modal = new bootstrap.Modal(document.getElementById('editCardModal'));
                
                // Afficher/masquer le champ raison selon le statut
                statusSelect.addEventListener('change', function() {
                    if (this.value === 'rejected' || this.value === 'cancelled') {
                        reasonField.style.display = 'block';
                        document.getElementById('reason').required = true;
                    } else {
                        reasonField.style.display = 'none';
                        document.getElementById('reason').required = false;
                    }
                });
                
                // Déclencher l'événement au chargement
                statusSelect.dispatchEvent(new Event('change'));
                
                // Gestion de la soumission du formulaire
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(editForm);
                    const data = Object.fromEntries(formData.entries());
                    
                    // Ajouter le token CSRF
                    data._token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    data._method = 'PUT';
                    
                    fetch(`/consular-cards/{{ $consularCard->id }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': data._token,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            modal.hide();
                            showNotification('Carte mise à jour avec succès!', 'success');
                            
                            // Mettre à jour les éléments de la page dynamiquement
                            updatePageContent(data.card);
                        } else {
                            showNotification(data.message || 'Erreur lors de la mise à jour', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showNotification('Erreur lors de la mise à jour', 'error');
                    });
                });
            });
            
            // Fonction pour afficher les notifications
            function showNotification(message, type = 'info') {
                const notificationArea = document.getElementById('notificationArea');
                const notification = document.createElement('div');
                
                const alertClass = {
                    'success': 'alert-success',
                    'error': 'alert-danger',
                    'warning': 'alert-warning',
                    'info': 'alert-info'
                }[type] || 'alert-info';
                
                const icon = {
                    'success': 'mdi-check-circle',
                    'error': 'mdi-alert-circle',
                    'warning': 'mdi-alert',
                    'info': 'mdi-information'
                }[type] || 'mdi-information';
                
                notification.className = `alert ${alertClass} alert-dismissible fade show`;
                notification.innerHTML = `
                    <i class="mdi ${icon} me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                notificationArea.appendChild(notification);
                
                // Supprimer automatiquement après 5 secondes
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 5000);
            }
            
            // Fonction pour mettre à jour le contenu de la page dynamiquement
            function updatePageContent(card) {
                // Mettre à jour le badge de statut
                updateStatusBadge(card.status);
                
                // Mettre à jour les boutons d'actions rapides
                updateActionButtons(card.status);
                
                // Mettre à jour les informations de la carte
                updateCardInfo(card);
            }
            
            // Mettre à jour le badge de statut
            function updateStatusBadge(status) {
                const statusBadge = document.querySelector('.badge');
                if (statusBadge) {
                    const statusConfig = {
                        'draft': { class: 'bg-secondary', text: 'Brouillon' },
                        'pending': { class: 'bg-warning', text: 'En attente' },
                        'submitted': { class: 'bg-info', text: 'Soumise' },
                        'validated': { class: 'bg-primary', text: 'Validée' },
                        'approved': { class: 'bg-success', text: 'Approuvée' },
                        'rejected': { class: 'bg-danger', text: 'Rejetée' },
                        'printed': { class: 'bg-info', text: 'Imprimée' },
                        'delivered': { class: 'bg-success', text: 'Livrée' },
                        'expired': { class: 'bg-dark', text: 'Expirée' },
                        'cancelled': { class: 'bg-danger', text: 'Annulée' },
                        'renewed': { class: 'bg-success', text: 'Renouvelée' }
                    };
                    
                    const config = statusConfig[status] || { class: 'bg-secondary', text: status };
                    statusBadge.className = `badge ${config.class}`;
                    statusBadge.textContent = config.text;
                }
            }
            
            // Mettre à jour les boutons d'actions rapides
            function updateActionButtons(status) {
                const actionsContainer = document.querySelector('.card-body .d-grid');
                if (!actionsContainer) return;
                
                // Vider les boutons existants (sauf le bouton Supprimer)
                const deleteButton = actionsContainer.querySelector('button[onclick^="deleteCard"]');
                actionsContainer.innerHTML = '';
                
                // Générer les nouveaux boutons selon le statut
                const cardId = {{ $consularCard->id }};
                let buttonsHTML = '';
                
                switch(status) {
                    case 'draft':
                        buttonsHTML = `
                            <button type="button" class="btn btn-primary" onclick="submitCard(${cardId})">
                                <i class="mdi mdi-send me-1"></i>Soumettre
                            </button>
                        `;
                        break;
                        
                    case 'submitted':
                        buttonsHTML = `
                            <button type="button" class="btn btn-success" onclick="validateCard(${cardId})">
                                <i class="mdi mdi-check-circle me-1"></i>Valider
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard(${cardId})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        `;
                        break;
                        
                    case 'validated':
                        buttonsHTML = `
                            <button type="button" class="btn btn-success" onclick="approveCard(${cardId})">
                                <i class="mdi mdi-check-all me-1"></i>Approuver
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard(${cardId})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        `;
                        break;
                        
                    case 'pending':
                        buttonsHTML = `
                            <button type="button" class="btn btn-success" onclick="approveCard(${cardId})">
                                <i class="mdi mdi-check me-1"></i>Approuver
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectCard(${cardId})">
                                <i class="mdi mdi-close me-1"></i>Rejeter
                            </button>
                        `;
                        break;
                        
                    case 'approved':
                        buttonsHTML = `
                            <button type="button" class="btn btn-primary" onclick="printCard(${cardId})">
                                <i class="mdi mdi-printer me-2"></i>Imprimer la carte
                            </button>
                            <a href="/printing/cards/print-form/card/${cardId}" class="btn btn-info ms-2">
                                <i class="mdi mdi-printer-3d me-2"></i>Impression recto-verso
                                <span class="badge bg-white text-info">Nouveau</span>
                            </a>
                        `;
                        break;
                        
                    case 'printed':
                        buttonsHTML = `
                            <button type="button" class="btn btn-success" onclick="deliverCard(${cardId})">
                                <i class="mdi mdi-truck-delivery me-1"></i>Marquer comme livrée
                            </button>
                        `;
                        break;
                }
                
                // Ajouter les boutons d'impression pour les cartes approuvées/imprimées/livrées
                if (['approved', 'printed', 'delivered'].includes(status)) {
                    buttonsHTML += `
                        <a href="/consular-cards/${cardId}/print-card" target="_blank" class="btn btn-outline-info">
                            <i class="mdi mdi-printer-outline me-1"></i>Imprimer la carte
                        </a>
                    `;
                }
                
                // Ajouter le bouton Supprimer
                buttonsHTML += `
                    <button type="button" class="btn btn-outline-danger" onclick="deleteCard(${cardId})">
                        <i class="mdi mdi-trash-can me-1"></i>Supprimer
                    </button>
                `;
                
                actionsContainer.innerHTML = buttonsHTML;
            }
            
            // Mettre à jour les informations de la carte
            function updateCardInfo(card) {
                // Mettre à jour la date d'expiration si elle a changé
                const expiryDateElement = document.querySelector('td:contains("Date d\'expiration") + td');
                if (expiryDateElement && card.expiry_date) {
                    const expiryDate = new Date(card.expiry_date).toLocaleDateString('fr-FR');
                    expiryDateElement.textContent = expiryDate;
                }
                
                // Mettre à jour le type de carte si il a changé
                const cardTypeElement = document.querySelector('td:contains("Type de carte") + td');
                if (cardTypeElement && card.card_type) {
                    const typeText = card.card_type === 'standard' ? 'Standard' : 'Diplomatique';
                    cardTypeElement.textContent = typeText;
                }
                
                // Mettre à jour les notes si elles ont changé
                const notesElement = document.querySelector('td:contains("Notes") + td');
                if (notesElement && card.notes !== undefined) {
                    notesElement.textContent = card.notes || 'Aucune note';
                }
            }
            
            // Notifications en temps réel (si WebSocket/Pusher est configuré)
            // Vous pouvez ajouter ici la logique pour écouter les événements en temps réel
        </script>
    @endpush

    @push('styles')
        <style>
            .timeline {
                position: relative;
                padding-left: 1.5rem;
            }

            .timeline::before {
                content: '';
                position: absolute;
                left: 0.5rem;
                top: 0;
                bottom: 0;
                width: 2px;
                background: #e7eaf3;
            }

            .timeline-item {
                position: relative;
                margin-bottom: 1.5rem;
            }

            .timeline-point {
                position: absolute;
                left: -1rem;
                top: 0.25rem;
                width: 0.75rem;
                height: 0.75rem;
                border-radius: 50%;
                border: 2px solid #fff;
                box-shadow: 0 0 0 2px #e7eaf3;
            }

            .timeline-point-primary {
                background: #696cff;
            }

            .timeline-point-success {
                background: #71dd37;
            }

            .timeline-point-info {
                background: #03c3ec;
            }

            .timeline-point-warning {
                background: #ffab00;
            }

            .timeline-event {
                padding-left: 1rem;
            }

            .timeline-header {
                margin-bottom: 0.25rem;
            }
        </style>
    @endpush
@endsection
