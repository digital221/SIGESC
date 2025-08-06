@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion des Imprimantes')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-printer-settings mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🖨️ Gestion des Imprimantes</h4>
                                <p class="text-muted mb-0">Configuration et gestion des imprimantes du système</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('printing.jobs.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="mdi mdi-format-list-bulleted me-1"></i>File d'impression
                            </a>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPrinterModal">
                                <i class="mdi mdi-plus me-1"></i>Ajouter une imprimante
                            </button>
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
                                        <i class="mdi mdi-printer mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['total_printers']) }}</h5>
                                    <small class="text-muted">Total Imprimantes</small>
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
                                        <i class="mdi mdi-check-circle mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['active_printers']) }}</h5>
                                    <small class="text-muted">Actives</small>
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
                                        <i class="mdi mdi-pause-circle mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['inactive_printers']) }}</h5>
                                    <small class="text-muted">Inactives</small>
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
                                        <i class="mdi mdi-star mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">
                                        @if($stats['default_printer'])
                                            {{ $stats['default_printer']->name }}
                                        @else
                                            Aucune
                                        @endif
                                    </h6>
                                    <small class="text-muted">Par Défaut</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-filter me-2"></i>Filtres
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('printing.printers') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="search" name="search" class="form-control"
                                        placeholder="Rechercher..." value="{{ request('search') }}">
                                    <label for="search">Rechercher</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <select id="status" name="status" class="form-select">
                                        <option value="">Tous les statuts</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <label for="status">Statut</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <select id="driver" name="driver" class="form-select">
                                        <option value="">Tous les pilotes</option>
                                        @foreach($drivers as $driver)
                                            <option value="{{ $driver }}" {{ request('driver') == $driver ? 'selected' : '' }}>
                                                {{ ucfirst($driver) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="driver">Pilote</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-magnify"></i>
                                    </button>
                                    @if(request()->hasAny(['search', 'status', 'driver']))
                                        <a href="{{ route('printing.printers') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-refresh"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Printers Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des Imprimantes</h5>
                    <span class="badge bg-primary">{{ $printers->total() }} imprimante(s)</span>
                </div>
                <div class="card-body">
                    @if($printers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Imprimante</th>
                                        <th>Connexion</th>
                                        <th>Pilote</th>
                                        <th>Tâches</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($printers as $printer)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-3">
                                                        <div class="avatar-initial bg-label-info rounded-circle">
                                                            <i class="mdi mdi-printer mdi-20px"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">
                                                            {{ $printer->name }}
                                                            @if($printer->is_default)
                                                                <span class="badge bg-warning ms-1">
                                                                    <i class="mdi mdi-star mdi-12px"></i>
                                                                </span>
                                                            @endif
                                                        </h6>
                                                        <small class="text-muted">{{ $printer->model }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($printer->ip_address)
                                                    <div>
                                                        <span class="fw-medium">{{ $printer->ip_address }}</span>
                                                        @if($printer->port)
                                                            <span class="text-muted">:{{ $printer->port }}</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-muted">Locale</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-label-secondary">{{ ucfirst($printer->driver) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-label-info me-2">{{ $printer->print_jobs_count }}</span>
                                                    @if($printer->pending_jobs_count > 0)
                                                        <span class="badge bg-warning">{{ $printer->pending_jobs_count }} en attente</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'online' => ['class' => 'bg-success', 'icon' => 'mdi-check-circle', 'text' => 'En ligne'],
                                                        'offline' => ['class' => 'bg-danger', 'icon' => 'mdi-close-circle', 'text' => 'Hors ligne'],
                                                        'inactive' => ['class' => 'bg-secondary', 'icon' => 'mdi-pause-circle', 'text' => 'Inactive'],
                                                    ];
                                                    $config = $statusConfig[$printer->status] ?? $statusConfig['offline'];
                                                @endphp
                                                <span class="badge {{ $config['class'] }}">
                                                    <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('printers.show', $printer) }}">
                                                            <i class="mdi mdi-eye me-1"></i>Voir détails
                                                        </a>
                                                        <a class="dropdown-item" href="{{ route('printers.edit', $printer) }}">
                                                            <i class="mdi mdi-pencil me-1"></i>Modifier
                                                        </a>
                                                        @if(!$printer->is_default)
                                                            <div class="dropdown-divider"></div>
                                                            <form action="{{ route('printers.destroy', $printer) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette imprimante ?')">
                                                                    <i class="mdi mdi-delete me-1"></i>Supprimer
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($printers->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $printers->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="mdi mdi-printer-off mdi-48px text-muted mb-2"></i>
                                <h6 class="text-muted">Aucune imprimante trouvée</h6>
                                <p class="text-muted mb-3">
                                    @if(request()->hasAny(['search', 'status', 'driver']))
                                        Aucune imprimante ne correspond à vos critères de recherche.
                                    @else
                                        Aucune imprimante n'a encore été configurée.
                                    @endif
                                </p>
                                <a href="{{ route('printers.create') }}" class="btn btn-primary">
                                    <i class="mdi mdi-plus me-1"></i>Ajouter la première imprimante
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajout d'Imprimante -->
    <div class="modal fade" id="addPrinterModal" tabindex="-1" aria-labelledby="addPrinterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPrinterModalLabel">
                        <i class="mdi mdi-printer-plus me-2"></i>Ajouter une imprimante
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="printerForm" method="POST" action="{{ route('printers.store') }}">
                        @csrf
                        <!-- Informations générales -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="mdi mdi-information me-2"></i>Informations générales
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="name" name="name" class="form-control" 
                                                placeholder="Nom de l'imprimante" required>
                                            <label for="name">Nom de l'imprimante *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="model" name="model" class="form-control"
                                                placeholder="Modèle" required>
                                            <label for="model">Modèle *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <select id="driver" name="driver" class="form-select" required>
                                                <option value="">Sélectionner un pilote</option>
                                                <option value="cups">CUPS (Linux/Mac)</option>
                                                <option value="windows">Windows</option>
                                                <option value="network">Réseau</option>
                                                <option value="zebra">Zebra ZXP Series</option>
                                            </select>
                                            <label for="driver">Pilote d'impression *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="ip_address" name="ip_address" class="form-control"
                                                placeholder="192.168.1.100">
                                            <label for="ip_address">Adresse IP</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <input type="number" id="port" name="port" class="form-control" 
                                                placeholder="9100" value="9100" min="1" max="65535">
                                            <label for="port">Port</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Configuration -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="mdi mdi-cog me-2"></i>Configuration
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                                value="1" checked>
                                            <label class="form-check-label" for="is_active">
                                                Imprimante active
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="is_default" name="is_default"
                                                value="1">
                                            <label class="form-check-label" for="is_default">
                                                Imprimante par défaut
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="duplex" name="settings[duplex]"
                                                value="1">
                                            <label class="form-check-label" for="duplex">
                                                Support recto-verso
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="savePrinter">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Soumettre le formulaire via le bouton Enregistrer
            document.getElementById('savePrinter').addEventListener('click', function() {
                document.getElementById('printerForm').submit();
            });

            // Mettre à jour le port en fonction du pilote sélectionné
            document.getElementById('driver').addEventListener('change', function() {
                const portInput = document.getElementById('port');
                switch(this.value) {
                    case 'cups':
                        portInput.value = '631';
                        break;
                    case 'network':
                    case 'zebra':
                        portInput.value = '9100';
                        break;
                    case 'windows':
                        portInput.value = '445';
                        break;
                    default:
                        portInput.value = '9100';
                }
            });
        });
    </script>
    @endpush
@endsection
