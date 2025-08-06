@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Cartes Consulaires')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        body,
        .table,
        .card,
        .btn,
        .badge {
            font-family: 'Inter', Arial, sans-serif !important;
        }

        #cardsTable tbody tr {
            transition: box-shadow 0.2s, background 0.2s;
            border-bottom: 1px solid #f0f1f6;
        }

        #cardsTable tbody tr:hover {
            background: #f3f6fd;
            box-shadow: 0 2px 12px 0 rgba(80, 112, 255, 0.07);
            z-index: 2;
            position: relative;
        }

        #cardsTable .badge {
            transition: transform 0.2s, box-shadow 0.2s;
            font-size: 0.95em;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        #cardsTable .badge:hover {
            transform: scale(1.08);
            box-shadow: 0 2px 8px 0 rgba(80, 112, 255, 0.10);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            border: 1px solid #e3e7ed;
            color: #6366f1;
            transition: background 0.2s, box-shadow 0.2s, color 0.2s;
            font-weight: 600;
        }

        .btn-glass:hover {
            background: rgba(99, 102, 241, 0.1);
            color: #4f46e5;
            box-shadow: 0 2px 8px 0 rgba(99, 102, 241, 0.10);
        }

        #cardsTable th {
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 3;
            border-bottom: 2px solid #e3e7ed;
        }

        .btn .mdi {
            transition: transform 0.2s;
        }

        .btn:hover .mdi {
            transform: scale(1.2) rotate(-8deg);
        }

        .avatar.avatar-sm {
            width: 36px;
            height: 36px;
            font-size: 1.1em;
        }

        /* Force accessibility compliance for visible modals */
        .modal.show[aria-hidden="true"] {
            /* Override Bootstrap's aria-hidden when modal is visible */
        }

        .modal[style*="display: block"][aria-hidden="true"] {
            /* Additional override for inline styles */
        }

        /* Ensure focus is always visible in modals */
        .modal .btn:focus,
        .modal .form-control:focus,
        .modal .form-select:focus {
            outline: 2px solid #0d6efd !important;
            outline-offset: 2px !important;
        }

        #cardsTable td,
        #cardsTable th {
            vertical-align: middle;
        }
    </style>
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">🇸🇳 Gestion des Cartes Consulaires</h4>
                            <p class="text-muted mb-0">Suivi et gestion des cartes d'identité consulaires sénégalaises</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#filterModal">
                                <i class="mdi mdi-filter-variant me-1"></i>Filtres
                            </button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#createCardModal">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle carte
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-credit-card mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['total'] }}</h5>
                            <small>Total des cartes</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-clock-outline mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['pending'] }}</h5>
                            <small>En attente</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-check-circle mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['approved'] }}</h5>
                            <small>Approuvées</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-truck-delivery mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['delivered'] }}</h5>
                            <small>Livrées</small>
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
            <form method="GET" action="{{ route('consular-cards.index') }}">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input type="text" id="search" name="search" class="form-control" placeholder="Rechercher..."
                                value="{{ request('search') }}">
                            <label for="search">Rechercher par nom, numéro de carte...</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-floating form-floating-outline">
                            <select id="status" name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvée
                                </option>
                                <option value="printed" {{ request('status') == 'printed' ? 'selected' : '' }}>Imprimée
                                </option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée
                                </option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetée
                                </option>
                            </select>
                            <label for="status">Statut</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-floating form-floating-outline">
                            <select id="card_type" name="card_type" class="form-select">
                                <option value="">Tous les types</option>
                                <option value="standard" {{ request('card_type') == 'standard' ? 'selected' : '' }}>Standard
                                </option>
                                <option value="urgent" {{ request('card_type') == 'urgent' ? 'selected' : '' }}>Urgente
                                </option>
                                <option value="replacement" {{ request('card_type') == 'replacement' ? 'selected' : '' }}>
                                    Remplacement</option>
                            </select>
                            <label for="card_type">Type</label>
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
                            @if(request()->hasAny(['search', 'status', 'card_type', 'date_from']))
                                <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-refresh"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            <!-- Quick Status Filters -->
            <div class="d-flex flex-wrap gap-2">
                <input type="radio" class="btn-check" name="status_filter" id="all" value="all" checked>
                <label class="btn btn-outline-primary" for="all">
                    Toutes <span class="badge bg-primary ms-1">{{ $stats['total'] }}</span>
                </label>

                <input type="radio" class="btn-check" name="status_filter" id="pending" value="pending">
                <label class="btn btn-outline-warning" for="pending">
                    En attente <span class="badge bg-warning ms-1">{{ $stats['pending'] }}</span>
                </label>

                <input type="radio" class="btn-check" name="status_filter" id="approved" value="approved">
                <label class="btn btn-outline-success" for="approved">
                    Approuvées <span class="badge bg-success ms-1">{{ $stats['approved'] }}</span>
                </label>

                <input type="radio" class="btn-check" name="status_filter" id="delivered" value="delivered">
                <label class="btn btn-outline-info" for="delivered">
                    Livrées <span class="badge bg-info ms-1">{{ $stats['delivered'] }}</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Cards Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Cartes consulaires</h5>
                <small class="text-muted">Liste des cartes consulaires enregistrées</small>
            </div>
            <a href="{{ route('consular-cards.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus me-1"></i>Nouvelle carte
            </a>
        </div>
        <div class="card-body">
            @if($cards->count() > 0)
                <div class="table-responsive">
                    <table id="cardsTable" class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Numéro</th>
                                <th>Citoyen</th>
                                <th>Type de carte</th>
                                <th>Date de demande</th>
                                <th>Validité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                                <tr>
                                    <td class="fw-medium">{{ $card->card_number ?? 'Non attribué' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                @if($card->citizen->photo_path)
                                                    <img src="{{ Storage::url($card->citizen->photo_path) }}" alt=" Photo"
                                                        class="rounded-circle">
                                                @else
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($card->citizen->first_name, 0, 1) . substr($card->citizen->last_name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $card->citizen->first_name }} {{ $card->citizen->last_name }}
                                                </h6>
                                                <small class="text-muted">{{ $card->citizen->citizen_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium text-capitalize">{{ $card->card_type ?? 'Standard' }}</span><br>
                                        <small class="text-muted">Carte consulaire</small>
                                    </td>
                                    <td>
                                        <span>{{ $card->created_at->format('d/m/Y') }}</span><br>
                                            <small class="text-muted">{{ $card->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        @if($card->expiry_date)
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') }}</span><br>
                                                <small class="text-muted">
                                                    @if(\Carbon\Carbon::parse($card->expiry_date)->isPast())
                                                        <span class="text-danger">Expirée</span>
                                                    @else
                                                        Expire dans {{ \Carbon\Carbon::parse($card->expiry_date)->diffForHumans() }}
                                                    @endif
                                                </small>
                                        @else
                                                <span class="text-muted">Non définie</span>
                                            @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusConfig = [
                                                'pending' => ['class' => 'bg-label-warning', 'icon' => 'mdi-clock-outline', 'text' => 'En attente'],
                                                'approved' => ['class' => 'bg-label-success', 'icon' => 'mdi-check-circle', 'text' => 'Approuvée'],
                                                'printed' => ['class' => 'bg-label-info', 'icon' => 'mdi-printer', 'text' => 'Imprimée'],
                                                'delivered' => ['class' => 'bg-label-primary', 'icon' => 'mdi-truck-delivery', 'text' => 'Livrée'],
                                                'rejected' => ['class' => 'bg-label-danger', 'icon' => 'mdi-close-circle', 'text' => 'Rejetée'],
                                                'expired' => ['class' => 'bg-label-secondary', 'icon' => 'mdi-calendar-remove', 'text' => 'Expirée'],
                                                'revoked' => ['class' => 'bg-label-dark', 'icon' => 'mdi-cancel', 'text' => 'Révoquée'],
                                            ];
                                            $config = $statusConfig[$card->status] ?? $statusConfig['pending'];
                                        @endphp
                                        <span class="badge {{ $config['class'] }} px-3 py-2"
                                            style="font-size:0.95em;font-weight:600;">
                                            <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            @if($card->status === 'pending')
                                                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 btn-glass"
                                                    onclick="approveCard({{ $card->id }})">
                                                    <i class="mdi mdi-check me-1"></i>APPROUVER
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 btn-glass"
                                                    onclick="rejectCard({{ $card->id }})">
                                                    <i class="mdi mdi-close me-1"></i>REJETER
                                                </button>
                                            @endif
                                            <a href="{{ route('consular-cards.show', $card) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-glass">
                                                <i class="mdi mdi-eye me-1"></i>VOIR
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="mdi mdi-check-circle-outline mdi-48px text-success mb-3"></i>
                    <p class="mb-0">Aucune carte consulaire trouvée.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Create Card Modal -->
    <div class="modal fade" id="createCardModal" tabindex="-1" aria-labelledby="createCardModalLabel">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCardModalLabel">
                        <i class="mdi mdi-credit-card-plus me-2"></i>Nouvelle carte consulaire
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createCardForm" method="POST" action="{{ route('consular-cards.store') }}">
                    @csrf
                    <div class="modal-body">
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
                                            <input type="text" id="citizen_search_modal" class="form-control"
                                                placeholder="Rechercher par nom, téléphone, passeport, ou CIN..."
                                                autocomplete="off" />
                                            <label for="citizen_search_modal">Rechercher un citoyen</label>
                                        </div>

                                        <!-- Search Help Text -->
                                        <div class="form-text mb-3">
                                            <i class="mdi mdi-information-outline me-1"></i>
                                            Tapez le nom, prénom, téléphone, numéro de passeport ou CIN pour rechercher
                                        </div>

                                        <!-- Search Results -->
                                        <div id="search_results_modal" style="display: none;">
                                            <h6 class="text-muted mb-2">Résultats de recherche :</h6>
                                            <div id="search_results_content_modal"></div>
                                        </div>

                                        <!-- Selected Citizen -->
                                        <div id="selected_citizen_modal" style="display: none;">
                                            <h6 class="text-success mb-2">
                                                <i class="mdi mdi-check-circle me-1"></i>Citoyen sélectionné :
                                            </h6>
                                            <div id="selected_citizen_content_modal"></div>
                                        </div>

                                        <!-- Hidden Input for Selected Citizen -->
                                        <input type="hidden" id="citizen_id" name="citizen_id" />
                                    </div>
                                </div>
                            </div>

                            <!-- Duplicate Check Alert -->
                            <div class="col-12">
                                <div id="duplicate_alert_modal" class="alert alert-warning" style="display: none;">
                                    <div class="d-flex align-items-start">
                                        <i class="mdi mdi-alert-circle me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <strong>Attention - Cartes existantes détectées !</strong>
                                            <div id="duplicate_details_modal" class="mt-2"></div>
                                            <div class="mt-3">
                                                <button type="button" class="btn btn-sm btn-outline-warning"
                                                    id="view_existing_cards_modal">
                                                    <i class="mdi mdi-eye me-1"></i>Voir les cartes existantes
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success ms-2"
                                                    id="continue_anyway_modal">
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
                                    <input type="text" id="validity_info_modal" name="validity_info_modal"
                                        class="form-control" value="Calculée automatiquement" readonly />
                                    <label for="validity_info_modal">Durée de validité</label>
                                </div>
                                <div class="form-text" id="validity_details_modal">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    <span id="validity_text_modal">Durée configurée dans les paramètres système</span>
                                </div>
                            </div>

                            <!-- Card Type (Hidden, always standard) -->
                            <input type="hidden" id="card_type" name="card_type" value="standard" />

                            <!-- Notes -->
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="notes_modal" name="notes" class="form-control"
                                        placeholder="Notes ou commentaires" style="height: 100px;"></textarea>
                                    <label for="notes_modal">Notes (optionnel)</label>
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="{{ route('citizens.create') }}" class="btn btn-outline-primary me-auto">
                            <i class="mdi mdi-account-plus me-1"></i>Nouveau Citoyen
                        </a>
                        <button type="submit" class="btn btn-primary" id="submit_btn_modal" disabled>
                            <i class="mdi mdi-check me-1"></i>Créer la carte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">
                        <i class="mdi mdi-filter-variant me-2"></i>Filtres avancés
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date de début</label>
                            <input type="date" id="filter_date_from" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de fin</label>
                            <input type="date" id="filter_date_to" class="form-control" />
                        </div>
                        <div class="col-12">
                            <label class="form-label">Type de carte</label>
                            <select id="filter_card_type" class="form-select">
                                <option value="">Tous les types</option>
                                <option value="standard">Standard</option>
                                <option value="urgent">Urgente</option>
                                <option value="replacement">Remplacement</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">Effacer</button>
                    <button type="button" class="btn btn-primary" onclick="applyFilters()">Appliquer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Details Modal -->
    <div class="modal fade" id="cardDetailsModal" tabindex="-1" aria-labelledby="cardDetailsModalLabel">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cardDetailsModalLabel">
                        <i class="mdi mdi-credit-card me-2"></i>Détails de la carte
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="cardDetailsContent">
                    <!-- Content will be loaded dynamically -->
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
            // Intercept Bootstrap Modal methods to prevent aria-hidden issues
            (function () {
                const originalSetAttribute = Element.prototype.setAttribute;
                Element.prototype.setAttribute = function (name, value) {
                    // Prevent setting aria-hidden="true" on visible modals
                    if (name === 'aria-hidden' && value === 'true' && this.classList.contains('modal')) {
                        if (this.style.display === 'block' || this.classList.contains('show')) {
                            console.log('🚫 Blocked aria-hidden="true" on visible modal:', this.id);
                            return; // Don't set the attribute
                        }
                    }
                    return originalSetAttribute.call(this, name, value);
                };
            })();

            $(document).ready(function () {
                // Initialize DataTable
                const table = $('#cardsTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tout"]],
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    language: {
                        url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
                    },
                    order: [[3, 'desc']], // Sort by date de demande
                    columnDefs: [
                        { orderable: false, targets: [6] } // Disable sorting for actions column
                    ],
                    drawCallback: function (settings) {
                        // Réinitialiser les tooltips après chaque redraw
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    }
                });

                // Filtre par statut
                $('#statusFilter').on('change', function () {
                    const val = $(this).val();
                    if (val) {
                        // Recherche par le texte français du statut
                        const statusText = {
                            'pending': 'En attente',
                            'approved': 'Approuvée',
                            'printed': 'Imprimée',
                            'delivered': 'Livrée',
                            'rejected': 'Rejetée',
                            'expired': 'Expirée',
                            'revoked': 'Révoquée'
                        };
                        table.column(5).search(statusText[val] || val).draw();
                    } else {
                        table.column(5).search('').draw();
                    }
                });

                // Fix ARIA accessibility issues with modals - More robust approach
                $('#filterModal').on('show.bs.modal', function () {
                    // Remove aria-hidden when modal is showing
                    $(this).removeAttr('aria-hidden');
                    // Force removal with a slight delay to override Bootstrap
                    setTimeout(() => {
                        $(this).removeAttr('aria-hidden');
                    }, 10);
                });

                $('#filterModal').on('shown.bs.modal', function () {
                    // Ensure aria-hidden is removed after modal is fully shown
                    $(this).removeAttr('aria-hidden');
                });

                $('#filterModal').on('hidden.bs.modal', function () {
                    // Add aria-hidden back when modal is hidden
                    $(this).attr('aria-hidden', 'true');
                });

                $('#createCardModal').on('show.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    setTimeout(() => {
                        $(this).removeAttr('aria-hidden');
                    }, 10);
                });

                $('#createCardModal').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                });

                $('#createCardModal').on('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });

                // Also fix the card details modal
                $('#cardDetailsModal').on('show.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                    setTimeout(() => {
                        $(this).removeAttr('aria-hidden');
                    }, 10);
                });

                $('#cardDetailsModal').on('shown.bs.modal', function () {
                    $(this).removeAttr('aria-hidden');
                });

                $('#cardDetailsModal').on('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });

                // Ultimate fix: Aggressive MutationObserver to prevent aria-hidden on open modals
                const observeModalAria = (modalId) => {
                    const modal = document.getElementById(modalId);
                    if (modal) {
                        // Immediate fix on page load
                        if (modal.style.display === 'block' && modal.hasAttribute('aria-hidden')) {
                            modal.removeAttribute('aria-hidden');
                        }

                        const observer = new MutationObserver((mutations) => {
                            mutations.forEach((mutation) => {
                                if (mutation.type === 'attributes') {
                                    // Check both aria-hidden and style changes
                                    if (mutation.attributeName === 'aria-hidden' || mutation.attributeName === 'style') {
                                        // Force removal if modal is visible
                                        if (modal.style.display === 'block' || modal.classList.contains('show')) {
                                            if (modal.hasAttribute('aria-hidden')) {
                                                modal.removeAttribute('aria-hidden');
                                                console.log(`🔧 Removed aria-hidden from ${modalId}`);
                                            }
                                        }
                                    }
                                }
                            });
                        });

                        observer.observe(modal, {
                            attributes: true,
                            attributeFilter: ['aria-hidden', 'style', 'class']
                        });

                        // Also observe class changes for 'show' class
                        const classObserver = new MutationObserver((mutations) => {
                            mutations.forEach((mutation) => {
                                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                                    if (modal.classList.contains('show') && modal.hasAttribute('aria-hidden')) {
                                        modal.removeAttribute('aria-hidden');
                                        console.log(`🔧 Removed aria-hidden from ${modalId} (class change)`);
                                    }
                                }
                            });
                        });

                        classObserver.observe(modal, {
                            attributes: true,
                            attributeFilter: ['class']
                        });
                    }
                };

                // Apply the observer to all modals
                observeModalAria('filterModal');
                observeModalAria('createCardModal');
                observeModalAria('cardDetailsModal');

                // Additional periodic check every 100ms for stubborn cases
                setInterval(() => {
                    ['filterModal', 'createCardModal', 'cardDetailsModal'].forEach(modalId => {
                        const modal = document.getElementById(modalId);
                        if (modal && (modal.style.display === 'block' || modal.classList.contains('show'))) {
                            if (modal.hasAttribute('aria-hidden')) {
                                modal.removeAttribute('aria-hidden');
                                console.log(`🔧 Periodic fix: Removed aria-hidden from ${modalId}`);
                            }
                        }
                    });
                }, 100);

                // Modal Card Creation with Search Functionality
                let searchTimeoutModal = null;
                let selectedCitizenModal = null;
                let duplicateCheckAllowedModal = false;

                // Search functionality in modal
                $('#citizen_search_modal').on('input', function () {
                    const query = $(this).val().trim();

                    // Clear previous timeout
                    if (searchTimeoutModal) {
                        clearTimeout(searchTimeoutModal);
                    }

                    // Clear previous results and selection
                    $('#search_results_modal').hide();
                    $('#selected_citizen_modal').hide();
                    $('#duplicate_alert_modal').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn_modal').prop('disabled', true);
                    selectedCitizenModal = null;
                    duplicateCheckAllowedModal = false;

                    if (query.length >= 2) {
                        // Show loading
                        $('#search_results_content_modal').html(`
                                                                                                                            <div class="text-center py-3">
                                                                                                                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                                                                                                    <span class="visually-hidden">Recherche...</span>
                                                                                                                                </div>
                                                                                                                                <span class="ms-2">Recherche en cours...</span>
                                                                                                                            </div>
                                                                                                                        `);
                        $('#search_results_modal').show();

                        // Debounce search
                        searchTimeoutModal = setTimeout(() => {
                            searchCitizensModal(query);
                        }, 300);
                    }
                });

                // Search citizens with duplicate check (modal version)
                function searchCitizensModal(query) {
                    fetch(`/ajax/citizens/search?q=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        credentials: 'include'
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                displaySearchResultsModal(data.citizens);
                            } else {
                                $('#search_results_content_modal').html(`
                                                                                                                                                                                                            <div class="alert alert-warning mb-0">
                                                                                                                                                                                                                <i class="mdi mdi-alert me-1"></i>
                                                                                                                                                                                                                ${data.message || 'Erreur lors de la recherche'}
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        `);
                            }
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                            $('#search_results_content_modal').html(`
                                                                                                                                                <div class="alert alert-danger mb-0">
                                                                                                                                                    <i class="mdi mdi-alert-circle me-1"></i>
                                                                                                                                                    <strong>Erreur lors de la recherche</strong><br>
                                                                                                                                                    <small>Détails : ${error.message || 'Erreur de connexion au serveur'}</small><br>
                                                                                                                                                    <small class="text-muted">Vérifiez votre connexion et réessayez.</small>
                                                                                                                                                </div>
                                                                                                                                            `);
                        });
                }

                // Display search results (modal version)
                function displaySearchResultsModal(citizens) {
                    if (citizens.length === 0) {
                        $('#search_results_content_modal').html(`
                                                                                                                                                                                    <div class="alert alert-info border-0 d-flex align-items-center" role="alert">
                                                                                                                                                                                        <div class="avatar avatar-sm me-3">
                                                                                                                                                                                            <div class="avatar-initial bg-label-info rounded-circle">
                                                                                                                                                                                                <i class="mdi mdi-account-plus mdi-20px"></i>
                                                                                                                                                                                            </div>
                                                                                                                                                                                        </div>
                                                                                                                                                                                        <div class="flex-grow-1">
                                                                                                                                                                                            <h6 class="alert-heading mb-1">Aucun citoyen trouvé</h6>
                                                                                                                                                                                            <p class="mb-2">Aucun citoyen ne correspond à votre recherche.</p>
                                                                                                                                                                                            <div class="d-flex gap-2">
                                                                                                                                                                                                                                        <button type="button" class="btn btn-sm btn-primary" onclick="createCitizenWithSearchData()">
                                                                                                                                                                                            <i class="mdi mdi-account-plus me-1"></i>Créer un nouveau citoyen
                                                                                                                                                                                        </button>
                                                                                                                                                                                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSearchModal()">
                                                                                                                                                                                                    <i class="mdi mdi-refresh me-1"></i>Nouvelle recherche
                                                                                                                                                                                                </button>
                                                                                                                                                                                            </div>
                                                                                                                                                                                        </div>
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
                                                                                                                                                                                                         data-citizen-id="${citizen.id}" style="cursor: pointer;">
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

                    $('#search_results_content_modal').html(html);

                    // Add click handlers
                    $('.list-group-item[data-citizen-id]').click(function () {
                        const citizenId = $(this).data('citizen-id');
                        const citizen = citizens.find(c => c.id === citizenId);
                        selectCitizenModal(citizen);
                    });
                }

                // Select citizen and check for duplicates (modal version)
                function selectCitizenModal(citizen) {
                    selectedCitizenModal = citizen;
                    $('#citizen_id').val(citizen.id);

                    // Hide search results
                    $('#search_results_modal').hide();

                    // Show selected citizen
                    $('#selected_citizen_content_modal').html(`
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
                                                                                                                                                                                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelectionModal()">
                                                                                                                                                                                                                <i class="mdi mdi-close"></i>
                                                                                                                                                                                                            </button>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </div>
                                                                                                                                                                                            `);
                    $('#selected_citizen_modal').show();

                    // Check for duplicates
                    if (citizen.active_cards_count > 0) {
                        checkDuplicatesModal(citizen);
                    } else {
                        // No duplicates, enable submit
                        $('#submit_btn_modal').prop('disabled', false);
                    }
                }

                // Check for duplicate cards (modal version)
                function checkDuplicatesModal(citizen) {
                    fetch(`/ajax/citizens/${citizen.id}/cards`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        credentials: 'include'
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.cards.length > 0) {
                                displayDuplicateAlertModal(data.cards);
                            } else {
                                $('#submit_btn_modal').prop('disabled', false);
                            }
                        })
                        .catch(error => {
                            console.error('Duplicate check error:', error);
                            $('#submit_btn_modal').prop('disabled', false);
                        });
                }

                // Display duplicate alert (modal version)
                function displayDuplicateAlertModal(cards) {
                    const activeCards = cards.filter(card => ['pending', 'approved', 'printed', 'delivered'].includes(card.status));

                    if (activeCards.length === 0) {
                        $('#submit_btn_modal').prop('disabled', false);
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

                    $('#duplicate_details_modal').html(html);
                    $('#duplicate_alert_modal').show();
                }

                // Event handlers for duplicate alert (modal version)
                $('#view_existing_cards_modal').click(function () {
                    if (selectedCitizenModal && selectedCitizenModal.active_cards_count > 0) {
                        // Load and show existing cards
                        fetch(`/api/citizens/${selectedCitizenModal.id}/cards`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    $('#existing_cards_content').html(generateCardsTableModal(data.cards));
                                    $('#existingCardsModal').modal('show');
                                }
                            })
                            .catch(error => {
                                console.error('Error loading existing cards:', error);
                            });
                    }
                });

                $('#continue_anyway_modal').click(function () {
                    duplicateCheckAllowedModal = true;
                    $('#submit_btn_modal').prop('disabled', false);
                    $('#duplicate_alert_modal').removeClass('alert-warning').addClass('alert-info');
                    $('#duplicate_details_modal').prepend(`
                                                                                                                                                                                        <div class="alert alert-success alert-sm mb-2">
                                                                                                                                                                                            <i class="mdi mdi-check me-1"></i>
                                                                                                                                                                                            Vous avez choisi de continuer malgré l'existence de cartes actives.
                                                                                                                                                                                        </div>
                                                                                                                                                                                    `);
                });

                // Generate cards table for modal
                function generateCardsTableModal(cards) {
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
                                                                                                                                                                                                    <button class="btn btn-sm btn-outline-secondary" onclick="printCard(${card.id})">
                                                                                                                                                                                                        <i class="mdi mdi-printer me-1"></i>Imprimer
                                                                                                                                                                                                    </button>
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

                // Clear selection function (modal version)
                window.clearSelectionModal = function () {
                    $('#citizen_search_modal').val('');
                    $('#search_results_modal').hide();
                    $('#selected_citizen_modal').hide();
                    $('#duplicate_alert_modal').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn_modal').prop('disabled', true);
                    selectedCitizenModal = null;
                    duplicateCheckAllowedModal = false;
                };

                // Clear search function (modal version)
                window.clearSearchModal = function () {
                    $('#citizen_search_modal').val('').focus();
                    $('#search_results_modal').hide();
                    $('#selected_citizen_modal').hide();
                    $('#duplicate_alert_modal').hide();
                    $('#citizen_id').val('');
                    $('#submit_btn_modal').prop('disabled', true);
                    selectedCitizenModal = null;
                    duplicateCheckAllowedModal = false;
                };

                // Smart citizen creation with search data pre-fill
                window.createCitizenWithSearchData = function () {
                    const searchQuery = $('#citizen_search_modal').val().trim();

                    if (searchQuery) {
                        // Try to parse the search query to extract useful information
                        const searchData = parseSearchQuery(searchQuery);

                        // Build URL with query parameters for pre-filling
                        let createUrl = '{{ route("citizens.create") }}';
                        const params = new URLSearchParams();

                        if (searchData.name) {
                            params.append('suggested_name', searchData.name);
                        }
                        if (searchData.phone) {
                            params.append('suggested_phone', searchData.phone);
                        }
                        if (searchData.email) {
                            params.append('suggested_email', searchData.email);
                        }

                        if (params.toString()) {
                            createUrl += '?' + params.toString();
                        }

                        // Open in new tab and show helpful message
                        window.open(createUrl, '_blank');

                        // Show helpful message in modal
                        $('#search_results_content_modal').html(`
                                                                                                                                                                            <div class="alert alert-success border-0 d-flex align-items-center" role="alert">
                                                                                                                                                                                <div class="avatar avatar-sm me-3">
                                                                                                                                                                                    <div class="avatar-initial bg-label-success rounded-circle">
                                                                                                                                                                                        <i class="mdi mdi-check mdi-20px"></i>
                                                                                                                                                                                    </div>
                                                                                                                                                                                </div>
                                                                                                                                                                                <div class="flex-grow-1">
                                                                                                                                                                                    <h6 class="alert-heading mb-1">Page de création ouverte</h6>
                                                                                                                                                                                    <p class="mb-2">La page de création de citoyen s'est ouverte dans un nouvel onglet avec vos données de recherche pré-remplies.</p>
                                                                                                                                                                                    <p class="mb-0"><small class="text-muted">Après avoir créé le citoyen, revenez ici et recherchez-le pour créer sa carte.</small></p>
                                                                                                                                                                                </div>
                                                                                                                                                                            </div>
                                                                                                                                                                        `);
                    } else {
                        window.open('{{ route("citizens.create") }}', '_blank');
                    }
                };

                // Parse search query to extract useful information
                function parseSearchQuery(query) {
                    const data = {};

                    // Check if it looks like an email
                    const emailRegex = /\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/;
                    const emailMatch = query.match(emailRegex);
                    if (emailMatch) {
                        data.email = emailMatch[0];
                    }

                    // Check if it looks like a phone number (various formats)
                    const phoneRegex = /(\+?[0-9]{1,4}[\s-]?)?[\(\[]?[0-9]{2,3}[\)\]]?[\s-]?[0-9]{3,4}[\s-]?[0-9]{3,4}/;
                    const phoneMatch = query.match(phoneRegex);
                    if (phoneMatch) {
                        data.phone = phoneMatch[0].replace(/[\s\-\(\)\[\]]/g, '');
                    }

                    // If it doesn't look like email or phone, treat as name
                    if (!emailMatch && !phoneMatch && query.length > 2) {
                        // Clean up the name (remove extra spaces, capitalize)
                        data.name = query.replace(/\s+/g, ' ').trim()
                            .split(' ')
                            .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                            .join(' ');
                    }

                    return data;
                }

                // Form validation (modal version)
                $('#createCardForm').on('submit', function (e) {
                    const citizenId = $('#citizen_id').val();

                    if (!citizenId) {
                        e.preventDefault();
                        alert('Veuillez sélectionner un citoyen.');
                        $('#citizen_search_modal').focus();
                        return false;
                    }

                    if (selectedCitizenModal && selectedCitizenModal.active_cards_count > 0 && !duplicateCheckAllowedModal) {
                        e.preventDefault();
                        alert('Ce citoyen possède déjà des cartes actives. Veuillez confirmer que vous souhaitez continuer.');
                        return false;
                    }
                });

                // Load card validity settings for modal
                fetch('/ajax/settings/card-validity', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    credentials: 'include'
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const years = data.validity_years || 10;
                            const expiryDate = new Date();
                            expiryDate.setFullYear(expiryDate.getFullYear() + years);

                            $('#validity_info_modal').val(`${years} an${years > 1 ? 's' : ''} (jusqu'au ${expiryDate.toLocaleDateString('fr-FR')})`);
                            $('#validity_text_modal').text(`Toutes les cartes consulaires sont valides ${years} an${years > 1 ? 's' : ''}`);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading validity settings:', error);
                        $('#validity_info_modal').val('10 ans');
                        $('#validity_text_modal').text('Durée par défaut : 10 ans');
                    });
            });

            // Fonction améliorée pour afficher les détails d'une carte
            function viewCard(cardId) {
                // Afficher un loader
                Swal.fire({
                    title: 'Chargement...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Charger les détails de la carte
                fetch(`/consular-cards/${cardId}/details`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Fermer le loader
                            Swal.close();

                            // Afficher les détails dans le modal
                            $('#cardDetailsContent').html(data.html);
                            const modal = new bootstrap.Modal(document.getElementById('cardDetailsModal'));
                            modal.show();
                        } else {
                            throw new Error(data.message || 'Erreur lors du chargement des détails');
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: error.message,
                            confirmButtonText: 'OK'
                        });
                    });
            }

            // Fonction améliorée pour approuver une carte
            function approveCard(cardId) {
                Swal.fire({
                    title: 'Confirmer l\'approbation',
                    text: 'Êtes-vous sûr de vouloir approuver cette carte ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, approuver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Afficher un loader
                        Swal.fire({
                            title: 'Traitement en cours...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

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
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: 'La carte a été approuvée avec succès',
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    throw new Error(data.message || 'Erreur lors de l\'approbation');
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: error.message,
                                    confirmButtonText: 'OK'
                                });
                            });
                    }
                });
            }

            // Fonction améliorée pour rejeter une carte
            function rejectCard(cardId) {
                Swal.fire({
                    title: 'Raison du rejet',
                    input: 'textarea',
                    inputPlaceholder: 'Entrez la raison du rejet...',
                    inputAttributes: {
                        'aria-label': 'Raison du rejet'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Rejeter',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'La raison du rejet est requise';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Afficher un loader
                        Swal.fire({
                            title: 'Traitement en cours...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`/consular-cards/${cardId}/reject`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ reason: result.value })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: 'La carte a été rejetée avec succès',
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    throw new Error(data.message || 'Erreur lors du rejet');
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: error.message,
                                    confirmButtonText: 'OK'
                                });
                            });
                    }
                });
            }

            function printCard(cardId) {
                // Créer une modale pour choisir entre impression standard et recto-verso
                const modalHtml = `
                    <div class="modal fade" id="printOptionsModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Options d'impression</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Choisissez une méthode d'impression pour cette carte :</p>
                                    <div class="d-grid gap-3">
                                        <button id="standardPrintBtn" class="btn btn-primary">
                                            <i class="mdi mdi-printer me-2"></i>Impression standard
                                        </button>
                                        <a href="/printing/cards/${cardId}" class="btn btn-info">
                                            <i class="mdi mdi-printer-3d me-2"></i>Impression recto-verso
                                            <span class="badge bg-light text-info ms-1">Nouveau</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Ajouter la modale au DOM s'il n'existe pas déjà
                if (!document.getElementById('printOptionsModal')) {
                    document.body.insertAdjacentHTML('beforeend', modalHtml);
                    
                    // Configurer le bouton d'impression standard
                    document.getElementById('standardPrintBtn').addEventListener('click', function() {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('printOptionsModal'));
                        modal.hide();
                        
                        // Envoi de la méthode d'impression standard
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
                    });
                }
                
                // Afficher la modale
                const modal = new bootstrap.Modal(document.getElementById('printOptionsModal'));
                modal.show();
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
                                location.reload();
                            } else {
                                alert('Erreur lors de la mise à jour');
                            }
                        });
                }
            }

            function editCard(cardId) {
                // Redirect to edit page or open edit modal
                window.location.href = `/consular-cards/${cardId}/edit`;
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
                                location.reload();
                            } else {
                                alert('Erreur lors de la suppression');
                            }
                        });
                }
            }

            function clearFilters() {
                document.getElementById('filter_date_from').value = '';
                document.getElementById('filter_date_to').value = '';
                document.getElementById('filter_card_type').value = '';
                applyFilters();
            }

            function applyFilters() {
                // Apply filters to DataTable
                const table = $('#cardsTable').DataTable();

                // Get filter values
                const dateFrom = document.getElementById('filter_date_from').value;
                const dateTo = document.getElementById('filter_date_to').value;
                const cardType = document.getElementById('filter_card_type').value;

                // Apply filters
                if (cardType) {
                    table.column(1).search(cardType).draw();
                } else {
                    table.column(1).search('').draw();
                }

                // Close modal with aggressive ARIA cleanup
                const modalElement = document.getElementById('filterModal');
                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    // Remove aria-hidden before hiding
                    modalElement.removeAttribute('aria-hidden');

                    // Hide the modal
                    modal.hide();

                    // Force cleanup after hide
                    setTimeout(() => {
                        if (modalElement.style.display !== 'block' && !modalElement.classList.contains('show')) {
                            modalElement.setAttribute('aria-hidden', 'true');
                        }
                    }, 300);
                }
            }

            // Initialisation des modals avec des animations
            document.addEventListener('DOMContentLoaded', function () {
                // Ajouter des classes d'animation aux modals
                const modals = document.querySelectorAll('.modal');
                modals.forEach(modal => {
                    modal.classList.add('fade-scale');
                });

                // Ajouter le CSS pour les animations
                const style = document.createElement('style');
                style.textContent = `
                                                                                                            .fade-scale {
                                                                                                                transform: scale(0.7);
                                                                                                                opacity: 0;
                                                                                                                transition: all 0.3s ease-in-out;
                                                                                                            }
                                                                                                            .fade-scale.show {
                                                                                                                transform: scale(1);
                                                                                                                opacity: 1;
                                                                                                            }
                                                                                                            .modal-backdrop {
                                                                                                                opacity: 0;
                                                                                                                transition: opacity 0.3s ease-in-out;
                                                                                                            }
                                                                                                            .modal-backdrop.show {
                                                                                                                opacity: 0.5;
                                                                                                            }
                                                                                                        `;
                document.head.appendChild(style);
            });
        </script>
    @endpush
@endsection
