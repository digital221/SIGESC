@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Rapport Citoyens')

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
                            <h4 class="card-title mb-1">👥 Rapport des Citoyens</h4>
                            <p class="text-muted mb-0">Analyse détaillée des citoyens enregistrés dans le système</p>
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
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['total']) }}</h3>
                            <p class="text-muted mb-0">Total citoyens</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-account-group mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['this_month']) }}</h3>
                            <p class="text-muted mb-0">Ce mois</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-calendar-month mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['with_cards']) }}</h3>
                            <p class="text-muted mb-0">Avec cartes</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-credit-card mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format($stats['without_cards']) }}</h3>
                            <p class="text-muted mb-0">Sans cartes</p>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-account-alert mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Citizens Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Liste des citoyens</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom complet</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Date de naissance</th>
                                    <th>Cartes</th>
                                    <th>Date d'inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($citizens as $citizen)
                                    <tr>
                                        <td>{{ $citizen->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($citizen->first_name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $citizen->first_name }} {{ $citizen->last_name }}</h6>
                                                    <small
                                                        class="text-muted">{{ $citizen->nationality ?? 'Sénégalaise' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $citizen->email }}</td>
                                        <td>{{ $citizen->phone }}</td>
                                        <td>{{ $citizen->date_of_birth ? \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            @if($citizen->consularCards->count() > 0)
                                                <span class="badge bg-label-success">{{ $citizen->consularCards->count() }}</span>
                                            @else
                                                <span class="badge bg-label-warning">0</span>
                                            @endif
                                        </td>
                                        <td>{{ $citizen->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('citizens.show', $citizen->id) }}">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('citizens.edit', $citizen->id) }}">
                                                        <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                    </a>
                                                    @if($citizen->consularCards->count() == 0)
                                                        <a class="dropdown-item"
                                                            href="{{ route('consular-cards.create', ['citizen_id' => $citizen->id]) }}">
                                                            <i class="mdi mdi-credit-card-plus me-2"></i>Créer carte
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
                        {{ $citizens->links() }}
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
                <form method="GET" action="{{ route('reports.citizens') }}">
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
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Avec cartes</label>
                                <select name="has_cards" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="yes" {{ request('has_cards') == 'yes' ? 'selected' : '' }}>Avec cartes
                                    </option>
                                    <option value="no" {{ request('has_cards') == 'no' ? 'selected' : '' }}>Sans cartes
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="{{ route('reports.citizens') }}" class="btn btn-outline-warning">Effacer</a>
                        <button type="submit" class="btn btn-primary">Appliquer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // No additional scripts needed for basic pagination
        </script>
    @endpush
@endsection
