@extends('layouts/contentNavbarLayout')

@section('title', 'SENID - Nouvelle Carte Consulaire')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">🆕 Nouvelle Carte Consulaire</h4>
                            <p class="text-muted mb-0">Créer une nouvelle demande de carte d'identité consulaire</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <a href="{{ route('citizens.create') }}" class="btn btn-outline-primary">
                                <i class="mdi mdi-account-plus me-1"></i>Nouveau Citoyen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-credit-card-plus me-2"></i>Informations de la carte
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('consular-cards.store') }}" id="createCardForm">
                        @csrf

                        <div class="row g-3">
                            <!-- Citizen Search Section -->
                            <div class="col-12">
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-account-search me-2"></i>Recherche de Citoyen
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Search Input -->
                                        <div class="form-floating form-floating-outline mb-3">
                                            <input type="text" id="citizen_search" class="form-control"
                                                placeholder="Rechercher par nom, téléphone, passeport, ou CIN..."
                                                autocomplete="off" />
                                            <label for="citizen_search">Rechercher un citoyen</label>
                                        </div>

                                        <!-- Search Help Text -->
                                        <div class="form-text mb-3">
                                            <i class="mdi mdi-information-outline me-1"></i>
                                            Tapez le nom, prénom, téléphone, numéro de passeport ou CIN pour rechercher
                                        </div>

                                        <!-- Search Results -->
                                        <div id="search_results" style="display: none;">
                                            <h6 class="text-muted mb-2">Résultats de recherche :</h6>
                                            <div id="search_results_content"></div>
                                        </div>

                                        <!-- Selected Citizen -->
                                        <div id="selected_citizen" style="display: none;">
                                            <h6 class="text-success mb-2">
                                                <i class="mdi mdi-check-circle me-1"></i>Citoyen sélectionné :
                                            </h6>
                                            <div id="selected_citizen_content"></div>
                                        </div>

                                        <!-- Hidden Input for Selected Citizen -->
                                        <input type="hidden" id="citizen_id" name="citizen_id"
                                            value="{{ old('citizen_id') }}" />
                                        @error('citizen_id')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Duplicate Check Alert -->
                            <div class="col-12">
                                <div id="duplicate_alert" class="alert alert-warning" style="display: none;">
                                    <div class="d-flex align-items-start">
                                        <i class="mdi mdi-alert-circle me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <strong>Attention - Cartes existantes détectées !</strong>
                                            <div id="duplicate_details" class="mt-2"></div>
                                            <div class="mt-3">
                                                <button type="button" class="btn btn-sm btn-outline-warning"
                                                    id="view_existing_cards">
                                                    <i class="mdi mdi-eye me-1"></i>Voir les cartes existantes
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success ms-2"
                                                    id="continue_anyway">
                                                    <i class="mdi mdi-check me-1"></i>Continuer quand même
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Validity Information (Read-only) -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="validity_info" name="validity_info" class="form-control"
                                        value="Calculée automatiquement" readonly />
                                    <label for="validity_info">Durée de validité</label>
                                </div>
                                <div class="form-text" id="validity_details">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    <span id="validity_text">Durée configurée dans les paramètres système</span>
                                </div>
                            </div>

                            <!-- Card Type (Hidden, always standard) -->
                            <input type="hidden" id="card_type" name="card_type" value="standard" />

                            <!-- Notes -->
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="notes" name="notes"
                                        class="form-control @error('notes') is-invalid @enderror"
                                        placeholder="Notes ou commentaires"
                                        style="height: 100px;">{{ old('notes') }}</textarea>
                                    <label for="notes">Notes (optionnel)</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">
                                    <i class="mdi mdi-note-text-outline me-1"></i>
                                    Ajoutez des notes ou commentaires sur cette demande
                                </div>
                            </div>

                            <!-- Information Card -->
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="mdi mdi-information-outline me-2"></i>
                                    <div>
                                        <strong>Information :</strong> La carte sera créée avec le statut "En attente" et
                                        devra être approuvée avant impression.
                                        Un numéro de carte unique sera automatiquement généré lors de la création.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="mt-4 d-flex justify-content-between">
                            <div>
                                <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-1"></i>Annuler
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary" id="submit_btn" disabled>
                                    <i class="mdi mdi-check me-1"></i>Créer la carte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Cards Modal -->
    <div class="modal fade" id="existingCardsModal" tabindex="-1" aria-labelledby="existingCardsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="existingCardsModalLabel">
                        <i class="mdi mdi-credit-card-multiple me-2"></i>Cartes Existantes
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="existing_cards_content">
                    <!-- Content loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                let searchTimeout = null;
                let selectedCitizen = null;
                let duplicateCheckAllowed = false;

                // Search functionality
                $('#citizen_search').on('input', function () {
                    const query = $(this).val().trim();

                    // Clear previous timeout
                    if (searchTimeout) {
                        clearTimeout(searchTimeout);
                    }

                    // Clear previous results and selection
                    $('#search_results').hide();
                    $('#selected_citizen').hide();
                    $('#duplicate_alert').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn').prop('disabled', true);
                    selectedCitizen = null;
                    duplicateCheckAllowed = false;

                    if (query.length >= 2) {
                        // Show loading
                        $('#search_results_content').html(`
                                                                            <div class="text-center py-3">
                                                                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                                                    <span class="visually-hidden">Recherche...</span>
                                                                                </div>
                                                                                <span class="ms-2">Recherche en cours...</span>
                                                                            </div>
                                                                        `);
                        $('#search_results').show();

                        // Debounce search
                        searchTimeout = setTimeout(() => {
                            searchCitizens(query);
                        }, 300);
                    }
                });

                // Search citizens with duplicate check
                function searchCitizens(query) {
                    fetch(`/ajax/citizens/search?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                displaySearchResults(data.citizens);
                            } else {
                                $('#search_results_content').html(`
                                                                                    <div class="alert alert-warning mb-0">
                                                                                        <i class="mdi mdi-alert me-1"></i>
                                                                                        ${data.message || 'Erreur lors de la recherche'}
                                                                                    </div>
                                                                                `);
                            }
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                            $('#search_results_content').html(`
                                                                                <div class="alert alert-danger mb-0">
                                                                                    <i class="mdi mdi-alert-circle me-1"></i>
                                                                                    Erreur lors de la recherche. Veuillez réessayer.
                                                                                </div>
                                                                            `);
                        });
                }

                // Display search results
                function displaySearchResults(citizens) {
                    if (citizens.length === 0) {
                        $('#search_results_content').html(`
                                                                            <div class="alert alert-info mb-0">
                                                                                <i class="mdi mdi-information-outline me-1"></i>
                                                                                Aucun citoyen trouvé.
                                                                                <a href="{{ route('citizens.create') }}" class="alert-link">Créer un nouveau citoyen</a>
                                                                            </div>
                                                                        `);
                        return;
                    }

                    let html = '<div class="list-group">';
                    citizens.forEach(citizen => {
                        const hasActiveCards = citizen.active_cards_count > 0;
                        const cardClass = hasActiveCards ? 'border-warning' : 'border-light';
                        const cardIcon = hasActiveCards ? 'mdi-alert-circle text-warning' : 'mdi-account text-primary';

                        html += `
                                                                            <div class="list-group-item list-group-item-action ${cardClass}"
                                                                                 data-citizen-id="${citizen.id}"
                                                                                 style="cursor: pointer;">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar avatar-sm me-3">
                                                                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                                                                            ${citizen.initials}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <div class="d-flex justify-content-between align-items-start">
                                                                                            <div>
                                                                                                <h6 class="mb-1">${citizen.full_name}</h6>
                                                                                                <p class="mb-1 text-muted">
                                                                                                    <small>
                                                                                                        <strong>Code:</strong> ${citizen.citizen_code} |
                                                                                                        <strong>Tél:</strong> ${citizen.phone || 'N/A'} |
                                                                                                        <strong>Email:</strong> ${citizen.email || 'N/A'}
                                                                                                    </small>
                                                                                                </p>
                                                                                                ${citizen.passport_number ? `<p class="mb-0 text-muted"><small><strong>Passeport:</strong> ${citizen.passport_number}</small></p>` : ''}
                                                                                                ${citizen.identity_card_number ? `<p class="mb-0 text-muted"><small><strong>CIN:</strong> ${citizen.identity_card_number}</small></p>` : ''}
                                                                                            </div>
                                                                                            <div class="text-end">
                                                                                                <i class="mdi ${cardIcon} mdi-24px"></i>
                                                                                                ${hasActiveCards ? `<div class="badge bg-warning text-dark mt-1">${citizen.active_cards_count} carte(s)</div>` : ''}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        `;
                    });
                    html += '</div>';

                    $('#search_results_content').html(html);

                    // Add click handlers
                    $('.list-group-item[data-citizen-id]').click(function () {
                        const citizenId = $(this).data('citizen-id');
                        const citizen = citizens.find(c => c.id === citizenId);
                        selectCitizen(citizen);
                    });
                }

                // Select citizen and check for duplicates
                function selectCitizen(citizen) {
                    selectedCitizen = citizen;
                    $('#citizen_id').val(citizen.id);

                    // Hide search results
                    $('#search_results').hide();

                    // Show selected citizen
                    $('#selected_citizen_content').html(`
                                                                        <div class="card border-success">
                                                                            <div class="card-body">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar avatar-lg me-3">
                                                                                        <div class="avatar-initial bg-label-success rounded-circle">
                                                                                            ${citizen.initials}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="mb-1">${citizen.full_name}</h5>
                                                                                        <p class="mb-1 text-muted">
                                                                                            <strong>Code:</strong> ${citizen.citizen_code} |
                                                                                            <strong>Téléphone:</strong> ${citizen.phone || 'Non renseigné'}
                                                                                        </p>
                                                                                        <p class="mb-0 text-muted">
                                                                                            <strong>Email:</strong> ${citizen.email || 'Non renseigné'} |
                                                                                            <strong>Date de naissance:</strong> ${citizen.date_of_birth || 'Non renseignée'}
                                                                                        </p>
                                                                                    </div>
                                                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                                                                                        <i class="mdi mdi-close"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    `);
                    $('#selected_citizen').show();

                    // Check for duplicates
                    if (citizen.active_cards_count > 0) {
                        checkDuplicates(citizen);
                    } else {
                        // No duplicates, enable submit
                        $('#submit_btn').prop('disabled', false);
                    }
                }

                // Check for duplicate cards
                function checkDuplicates(citizen) {
                    fetch(`/ajax/citizens/${citizen.id}/cards`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.cards.length > 0) {
                                displayDuplicateAlert(data.cards);
                            } else {
                                $('#submit_btn').prop('disabled', false);
                            }
                        })
                        .catch(error => {
                            console.error('Duplicate check error:', error);
                            $('#submit_btn').prop('disabled', false);
                        });
                }

                // Display duplicate alert
                function displayDuplicateAlert(cards) {
                    const activeCards = cards.filter(card => ['pending', 'approved', 'printed', 'delivered'].includes(card.status));

                    if (activeCards.length === 0) {
                        $('#submit_btn').prop('disabled', false);
                        return;
                    }

                    let html = `
                                                                        <p>Ce citoyen possède <strong>${activeCards.length} carte(s) consulaire(s) active(s)</strong> :</p>
                                                                        <ul class="mb-0">
                                                                    `;

                    activeCards.forEach(card => {
                        const statusBadge = getStatusBadge(card.status);
                        html += `
                                                                            <li>
                                                                                <strong>${card.card_number}</strong> - ${statusBadge}
                                                                                (Créée le ${card.created_at})
                                                                                ${card.expiry_date ? ` - Expire le ${card.expiry_date}` : ''}
                                                                            </li>
                                                                        `;
                    });

                    html += '</ul>';

                    $('#duplicate_details').html(html);
                    $('#duplicate_alert').show();

                    // Store cards for modal
                    $('#existing_cards_content').html(generateCardsTable(activeCards));
                }

                // Get status badge HTML
                function getStatusBadge(status) {
                    const badges = {
                        'pending': '<span class="badge bg-warning">En attente</span>',
                        'approved': '<span class="badge bg-success">Approuvée</span>',
                        'printed': '<span class="badge bg-info">Imprimée</span>',
                        'delivered': '<span class="badge bg-primary">Livrée</span>'
                    };
                    return badges[status] || `<span class="badge bg-secondary">${status}</span>`;
                }

                // Generate cards table for modal
                function generateCardsTable(cards) {
                    let html = `
                                                                        <div class="table-responsive">
                                                                            <table class="table table-hover">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Numéro</th>
                                                                                        <th>Statut</th>
                                                                                        <th>Créée le</th>
                                                                                        <th>Expire le</th>
                                                                                        <th>Actions</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                    `;

                    cards.forEach(card => {
                        html += `
                                                                            <tr>
                                                                                <td><strong>${card.card_number}</strong></td>
                                                                                <td>${getStatusBadge(card.status)}</td>
                                                                                <td>${card.created_at}</td>
                                                                                <td>${card.expiry_date || 'Non définie'}</td>
                                                                                <td>
                                                                                    <a href="/consular-cards/${card.id}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                                                        <i class="mdi mdi-eye me-1"></i>Voir
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        `;
                    });

                    html += `
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    `;

                    return html;
                }

                // Event handlers for duplicate alert
                $('#view_existing_cards').click(function () {
                    $('#existingCardsModal').modal('show');
                });

                $('#continue_anyway').click(function () {
                    duplicateCheckAllowed = true;
                    $('#submit_btn').prop('disabled', false);
                    $('#duplicate_alert').removeClass('alert-warning').addClass('alert-info');
                    $('#duplicate_details').prepend(`
                                                                        <div class="alert alert-success alert-sm mb-2">
                                                                            <i class="mdi mdi-check me-1"></i>
                                                                            Vous avez choisi de continuer malgré l'existence de cartes actives.
                                                                        </div>
                                                                    `);
                });

                // Clear selection function
                window.clearSelection = function () {
                    $('#citizen_search').val('');
                    $('#search_results').hide();
                    $('#selected_citizen').hide();
                    $('#duplicate_alert').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn').prop('disabled', true);
                    selectedCitizen = null;
                    duplicateCheckAllowed = false;
                };

                // Form validation
                $('#createCardForm').on('submit', function (e) {
                    const citizenId = $('#citizen_id').val();

                    if (!citizenId) {
                        e.preventDefault();
                        alert('Veuillez sélectionner un citoyen.');
                        $('#citizen_search').focus();
                        return false;
                    }

                    if (selectedCitizen && selectedCitizen.active_cards_count > 0 && !duplicateCheckAllowed) {
                        e.preventDefault();
                        alert('Ce citoyen possède déjà des cartes actives. Veuillez confirmer que vous souhaitez continuer.');
                        return false;
                    }
                });

                // Load card validity settings
                fetch('/ajax/settings/card-validity')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const years = data.validity_years || 10;
                            const expiryDate = new Date();
                            expiryDate.setFullYear(expiryDate.getFullYear() + years);

                            $('#validity_info').val(`${years} an${years > 1 ? 's' : ''} (jusqu'au ${expiryDate.toLocaleDateString('fr-FR')})`);
                            $('#validity_text').text(`Toutes les cartes consulaires sont valides ${years} an${years > 1 ? 's' : ''}`);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading validity settings:', error);
                        $('#validity_info').val('10 ans');
                        $('#validity_text').text('Durée par défaut : 10 ans');
                    });
            });
        </script>
    @endpush
@endsection
