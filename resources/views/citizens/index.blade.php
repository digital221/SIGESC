@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Liste des Citoyens')



@section('content')
    <!-- Toast pour les notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="cardToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="mdi mdi-alert-circle-outline me-2 text-primary"></i>
                <strong class="me-auto" id="cardToastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body" id="cardToastMessage">
                Message de notification
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-account-group mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Citoyens Sénégalais</h4>
                                <p class="text-muted mb-0">Gestion des citoyens enregistrés au consulat</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('citizens.expired-passports') }}" class="btn btn-outline-warning">
                                <i class="mdi mdi-alert-circle me-1"></i>Passeports Expirés
                            </a>
                            <a href="{{ route('citizens.create') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus me-1"></i>Nouveau Citoyen
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-account-multiple mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $citizens->total() }}</h5>
                                    <small class="text-muted">Total Citoyens</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-passport mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $citizens->where('passport_expiry', '>', now())->count() }}</h5>
                                    <small class="text-muted">Passeports Valides</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-clock-alert mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">
                                        {{ $citizens->where('passport_expiry', '<=', now()->addMonths(6))->count() }}
                                    </h5>
                                    <small class="text-muted">Expirent Bientôt</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-card-account-details mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $citizens->sum('consular_cards_count') }}</h5>
                                    <small class="text-muted">Cartes Consulaires</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-magnify me-2"></i>Recherche et Filtres
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('citizens.index') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="search" name="search" class="form-control"
                                        placeholder="Rechercher..." value="{{ request('search') }}">
                                    <label for="search">Rechercher par nom, email, passeport...</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="passport_status" name="passport_status" class="form-select">
                                        <option value="">Tous</option>
                                        <option value="valid" {{ request('passport_status') == 'valid' ? 'selected' : '' }}>
                                            Valide</option>
                                        <option value="expiring" {{ request('passport_status') == 'expiring' ? 'selected' : '' }}>Expire bientôt</option>
                                        <option value="expired" {{ request('passport_status') == 'expired' ? 'selected' : '' }}>Expiré</option>
                                    </select>
                                    <label for="passport_status">Passeport</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="has_cards" name="has_cards" class="form-select">
                                        <option value="">Tous</option>
                                        <option value="yes" {{ request('has_cards') == 'yes' ? 'selected' : '' }}>Avec cartes
                                        </option>
                                        <option value="no" {{ request('has_cards') == 'no' ? 'selected' : '' }}>Sans cartes
                                        </option>
                                    </select>
                                    <label for="has_cards">Cartes</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="date_from" name="date_from" class="form-control"
                                        value="{{ request('date_from') }}">
                                    <label for="date_from">Date début</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-magnify"></i>
                                    </button>
                                    @if(request()->hasAny(['search', 'passport_status', 'has_cards', 'date_from']))
                                        <a href="{{ route('citizens.index') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-refresh"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Citizens Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des Citoyens</h5>
                    <span class="badge bg-primary">{{ $citizens->total() }} citoyen(s)</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Photo</th>
                                    <th>Nom Complet</th>
                                    <th>Numéros d'identification</th>
                                    <th>Passeport</th>
                                    <th>Date de Naissance</th>
                                    <th>Cartes</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($citizens as $citizen)
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-sm">
                                                @if($citizen->photo_path)
                                                    <img src="{{ Storage::url($citizen->photo_path) }}" alt="Photo"
                                                        class="rounded-circle">
                                                @else
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0">
                                                    <a href="{{ route('citizens.show', $citizen) }}"
                                                        class="text-decoration-none">
                                                        {{ $citizen->first_name }} {{ $citizen->last_name }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">{{ $citizen->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                @if($citizen->registration_number)
                                                    <span
                                                        class="badge bg-label-primary mb-1">{{ $citizen->registration_number }}</span>
                                                @endif
                                                <span class="badge bg-label-info">{{ $citizen->citizen_code }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-medium">{{ $citizen->passport_number }}</span>
                                                <br>
                                                <small class="text-muted">
                                                    Exp: {{ \Carbon\Carbon::parse($citizen->passport_expiry)->format('d/m/Y') }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') }}
                                            <br>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($citizen->date_of_birth)->age }}
                                                ans</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-label-primary">{{ $citizen->consular_cards_count }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <!-- Statut du citoyen -->
                                                <span class="badge bg-label-{{ $citizen->is_active ? 'success' : 'warning' }}">
                                                    <i class="mdi mdi-{{ $citizen->is_active ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                                    {{ $citizen->is_active ? 'Actif' : 'Inactif' }}
                                                </span>
                                                
                                                <!-- Statut du passeport -->
                                                @if(\Carbon\Carbon::parse($citizen->passport_expiry)->isPast())
                                                    <span class="badge bg-danger" style="font-size: 0.7rem;">
                                                        <i class="mdi mdi-alert-circle me-1"></i>Passeport Expiré
                                                    </span>
                                                @elseif(\Carbon\Carbon::parse($citizen->passport_expiry)->diffInMonths() <= 6)
                                                    <span class="badge bg-warning" style="font-size: 0.7rem;">
                                                        <i class="mdi mdi-clock-alert me-1"></i>Expire Bientôt
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                    data-bs-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('citizens.show', $citizen) }}">
                                                        <i class="mdi mdi-eye me-1"></i>Voir
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('citizens.edit', $citizen) }}">
                                                        <i class="mdi mdi-pencil me-1"></i>Modifier
                                                    </a>
                                                    @if(($citizen->cards && ($citizen->cards->where('status', 'approved')->count() > 0 || $citizen->cards->where('status', 'printed')->count() > 0)) || ($citizen->hasApprovedOrPrintedCard ?? false))
                                                    <a class="dropdown-item" href="javascript:void(0)" onclick="previewCitizenCard({{ $citizen->id }})">
                                                        <i class="mdi mdi-credit-card-scan me-1"></i>Aperçu de la carte
                                                    </a>
                                                    @endif
                                                    
                                                    @can('edit_citizens')
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-{{ $citizen->is_active ? 'warning' : 'success' }}" 
                                                       href="javascript:void(0)" 
                                                       onclick="toggleCitizenStatusFromList({{ $citizen->id }}, {{ $citizen->is_active ? 'false' : 'true' }}, this)">
                                                        <i class="mdi mdi-{{ $citizen->is_active ? 'pause' : 'play' }} me-1"></i>
                                                        {{ $citizen->is_active ? 'Désactiver' : 'Activer' }}
                                                    </a>
                                                    @endcan
                                                    
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="confirmDelete('{{ route('citizens.destroy', $citizen) }}')">
                                                        <i class="mdi mdi-delete me-1"></i>Supprimer
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="mdi mdi-account-off mdi-48px text-muted mb-2"></i>
                                                <h6 class="text-muted">Aucun citoyen enregistré</h6>
                                                <p class="text-muted mb-3">Commencez par ajouter votre premier citoyen</p>
                                                <a href="{{ route('citizens.create') }}" class="btn btn-primary">
                                                    <i class="mdi mdi-plus me-1"></i>Ajouter un Citoyen
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($citizens->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $citizens->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'aperçu de carte consulaire -->
    <div class="modal fade" id="previewCardModal" tabindex="-1" aria-labelledby="previewCardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewCardModalLabel"><i class="mdi mdi-credit-card-scan me-2"></i>Aperçu de la carte consulaire</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-2" id="previewCardLoading">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement de l'aperçu...</p>
                    </div>
                    <div class="row" id="previewCardContent" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="mdi mdi-credit-card-outline me-1"></i>Recto de la carte</h6>
                                </div>
                                <div class="card-body text-center">
                                    <img id="frontCardImage" src="" alt="Recto de la carte" class="img-fluid mb-2" style="max-height: 250px;">
                                    <div id="frontCardMissing" class="alert alert-warning" style="display: none;">
                                        <i class="mdi mdi-alert-outline me-1"></i>L'image du recto de la carte n'est pas disponible
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="mdi mdi-credit-card-outline me-1"></i>Verso de la carte</h6>
                                </div>
                                <div class="card-body text-center">
                                    <img id="backCardImage" src="" alt="Verso de la carte" class="img-fluid mb-2" style="max-height: 250px;">
                                    <div id="backCardMissing" class="alert alert-warning" style="display: none;">
                                        <i class="mdi mdi-alert-outline me-1"></i>L'image du verso de la carte n'est pas disponible
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="mdi mdi-information-outline me-1"></i>Informations de la carte</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Numéro de carte :</strong> <span id="cardNumber">-</span></p>
                                            <p><strong>Nom du citoyen :</strong> <span id="cardCitizenName">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Date d'émission :</strong> <span id="cardIssueDate">-</span></p>
                                            <p><strong>Date d'expiration :</strong> <span id="cardExpiryDate">-</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="previewCardError" style="display: none;" class="alert alert-danger">
                        <i class="mdi mdi-alert-circle-outline me-2"></i>
                        <span id="previewCardErrorMessage">Une erreur est survenue lors du chargement de l'aperçu.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="mdi mdi-alert-circle-outline mdi-48px text-warning mb-3"></i>
                        <h6>Êtes-vous sûr de vouloir supprimer ce citoyen ?</h6>
                        <p class="text-muted">Cette action est irréversible.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Delete confirmation
            function confirmDelete(url) {
                document.getElementById('deleteForm').action = url;
                new bootstrap.Modal(document.getElementById('deleteModal')).show();
            }
        </script>
    @endpush
@endsection

@push('scripts')
<script>
    // Fonction pour afficher l'aperçu de la carte d'un citoyen
    function previewCitizenCard(citizenId) {
        // Initialiser et afficher le modal
        $('#previewCardContent').hide();
        $('#previewCardError').hide();
        $('#previewCardLoading').show();
        
        const previewModal = new bootstrap.Modal(document.getElementById('previewCardModal'));
        previewModal.show();
        
        // Récupérer les détails de la carte active du citoyen
        fetch(`/citizens/${citizenId}/card-preview`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur lors de la récupération des informations de la carte');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Mettre à jour les images
                if (data.frontImage) {
                    $('#frontCardImage').attr('src', data.frontImage).show();
                    $('#frontCardMissing').hide();
                } else {
                    $('#frontCardImage').hide();
                    $('#frontCardMissing').show();
                }
                
                if (data.backImage) {
                    $('#backCardImage').attr('src', data.backImage).show();
                    $('#backCardMissing').hide();
                } else {
                    $('#backCardImage').hide();
                    $('#backCardMissing').show();
                }
                
                // Mettre à jour les informations de la carte
                $('#cardNumber').text(data.card.card_number || 'Non attribué');
                $('#cardCitizenName').text(data.card.citizen_name || 'Inconnu');
                $('#cardIssueDate').text(data.card.issue_date || 'Non définie');
                $('#cardExpiryDate').text(data.card.expiry_date || 'Non définie');
                
                // Afficher le contenu et cacher le loader
                $('#previewCardLoading').hide();
                $('#previewCardContent').show();
            } else {
                throw new Error(data.message || 'Erreur lors de la récupération des informations de la carte');
            }
        })
        .catch(error => {
            // Afficher l'erreur
            $('#previewCardLoading').hide();
            $('#previewCardErrorMessage').text(error.message);
            $('#previewCardError').show();
            
            // Afficher une notification toast
            $('#cardToastTitle').text('Erreur');
            $('#cardToastMessage').text(error.message);
            const cardToast = new bootstrap.Toast(document.getElementById('cardToast'));
            cardToast.show();
        });
    }
    
    // Fonction pour changer le statut du citoyen depuis la liste
    function toggleCitizenStatusFromList(citizenId, newStatus, element) {
        const action = newStatus ? 'activer' : 'désactiver';
        let confirmMessage = `Êtes-vous sûr de vouloir ${action} ce citoyen ?`;
        
        if (!newStatus) {
            confirmMessage += '\n\nAttention : Cela désactivera également toutes ses cartes consulaires actives.';
        }
        
        if (!confirm(confirmMessage)) {
            return;
        }
        
        // Désactiver l'élément pendant la requête
        const originalText = element.innerHTML;
        element.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Traitement...';
        element.style.pointerEvents = 'none';
        
        fetch(`/citizens/${citizenId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                is_active: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Afficher un message de succès
                showToastNotification('Succès', data.message, 'success');
                
                // Recharger la page après 1.5 secondes pour mettre à jour la liste
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showToastNotification('Erreur', data.message || 'Erreur lors du changement de statut', 'error');
                // Restaurer l'élément en cas d'erreur
                element.innerHTML = originalText;
                element.style.pointerEvents = 'auto';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToastNotification('Erreur', 'Erreur lors du changement de statut', 'error');
            // Restaurer l'élément en cas d'erreur
            element.innerHTML = originalText;
            element.style.pointerEvents = 'auto';
        });
    }
    
    // Fonction pour afficher les notifications toast
    function showToastNotification(title, message, type = 'info') {
        // Utiliser le toast existant ou en créer un nouveau
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }
        
        const toastId = 'toast-' + Date.now();
        const iconClass = type === 'success' ? 'mdi-check-circle text-success' : 
                        type === 'error' ? 'mdi-alert-circle text-danger' : 
                        'mdi-information text-primary';
        
        const toastHtml = `
            <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="mdi ${iconClass} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Supprimer le toast après qu'il soit caché
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    // Initialiser les toasts
    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            return new bootstrap.Toast(toastEl, {
                autohide: true,
                delay: 5000
            })
        })
    });
</script>
@endpush
