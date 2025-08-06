@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Rapport Cartes Consulaires')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">💳 Rapport des Cartes Consulaires</h4>
                            <p class="text-muted mb-0">Analyse détaillée des cartes consulaires émises</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour aux rapports
                            </a>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#filterModal">
                                <i class="mdi mdi-filter-variant me-1"></i>Filtres
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-download me-1"></i>Exporter
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('reports.export', 'pdf') }}">
                                            <i class="mdi mdi-file-pdf-box me-2"></i>PDF
                                        </a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.export', 'excel') }}">
                                            <i class="mdi mdi-file-excel me-2"></i>Excel
                                        </a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.export', 'csv') }}">
                                            <i class="mdi mdi-file-delimited me-2"></i>CSV
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['total']) }}</h3>
                            <p class="text-muted mb-0">Total</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-credit-card mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['pending']) }}</h3>
                            <p class="text-muted mb-0">En attente</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-clock-outline mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['approved']) }}</h3>
                            <p class="text-muted mb-0">Approuvées</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-check-circle mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['printed']) }}</h3>
                            <p class="text-muted mb-0">Imprimées</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-printer mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['delivered']) }}</h3>
                            <p class="text-muted mb-0">Livrées</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-package-variant mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['rejected']) }}</h3>
                            <p class="text-muted mb-0">Rejetées</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-danger rounded-circle">
                                <i class="mdi mdi-close-circle mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Liste des cartes consulaires</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Citoyen</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th>Date de demande</th>
                                    <th>Date d'expiration</th>
                                    <th>Validité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cards as $card)
                                    <tr>
                                        <td>
                                            <strong>{{ $card->card_number ?? 'N/A' }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($card->citizen->first_name ?? 'N', 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $card->citizen->first_name ?? 'N/A' }} {{ $card->citizen->last_name ?? '' }}</h6>
                                                    <small class="text-muted">{{ $card->citizen->email ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-label-info">{{ $card->card_type ?? 'Standard' }}</span>
                                        </td>
                                        <td>
                                            @switch($card->status)
                                                @case('pending')
                                                    <span class="badge bg-label-warning">En attente</span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-label-success">Approuvée</span>
                                                    @break
                                                @case('printed')
                                                    <span class="badge bg-label-info">Imprimée</span>
                                                    @break
                                                @case('delivered')
                                                    <span class="badge bg-label-primary">Livrée</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-label-danger">Rejetée</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-label-secondary">{{ $card->status }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $card->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($card->expiry_date)
                                                {{ \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">Non définie</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($card->expiry_date)
                                                @php
                                                    $expiryDate = \Carbon\Carbon::parse($card->expiry_date);
                                                    $daysUntilExpiry = $expiryDate->diffInDays(\Carbon\Carbon::now(), false);
                                                @endphp
                                                @if($daysUntilExpiry > 0)
                                                    <span class="badge bg-label-danger">Expirée</span>
                                                @elseif($daysUntilExpiry > -30)
                                                    <span class="badge bg-label-warning">Expire bientôt</span>
                                                @else
                                                    <span class="badge bg-label-success">Valide</span>
                                                @endif
                                            @else
                                                <span class="badge bg-label-secondary">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('consular-cards.show', $card->id) }}">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('consular-cards.edit', $card->id) }}">
                                                        <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                    </a>
                                                    @if($card->status == 'approved')
                                                        <a class="dropdown-item" href="javascript:void(0);" onclick="printCard({{ $card->id }})">
                                                            <i class="mdi mdi-printer me-2"></i>Imprimer
                                                        </a>
                                                    @endif
                                                    @if($card->status == 'printed')
                                                        <a class="dropdown-item" href="javascript:void(0);" onclick="markAsDelivered({{ $card->id }})">
                                                            <i class="mdi mdi-package-variant me-2"></i>Marquer livrée
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $cards->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="mdi mdi-filter-variant me-2"></i>Filtres avancés
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('reports.cards') }}">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Date de début</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date de fin</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Statut</label>
                                <select name="status" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvée</option>
                                    <option value="printed" {{ request('status') == 'printed' ? 'selected' : '' }}>Imprimée</option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetée</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Type de carte</label>
                                <select name="card_type" class="form-select">
                                    <option value="">Tous les types</option>
                                    <option value="standard" {{ request('card_type') == 'standard' ? 'selected' : '' }}>Standard</option>
                                    <option value="premium" {{ request('card_type') == 'premium' ? 'selected' : '' }}>Premium</option>
                                    <option value="urgent" {{ request('card_type') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="{{ route('reports.cards') }}" class="btn btn-outline-warning">Effacer</a>
                        <button type="submit" class="btn btn-primary">Appliquer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function printCard(cardId) {
                // TODO: Implement print functionality
                alert('Fonctionnalité d\'impression en cours de développement');
            }

            function markAsDelivered(cardId) {
                if (confirm('Marquer cette carte comme livrée ?')) {
                    // TODO: Implement delivery marking
                    alert('Fonctionnalité de livraison en cours de développement');
                }
            }
        </script>
    @endpush
@endsection
