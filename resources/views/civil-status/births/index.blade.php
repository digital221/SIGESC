@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Déclarations de Naissance')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-success rounded-circle">
                                    <i class="mdi mdi-baby-face-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Déclarations de Naissance</h4>
                                <p class="text-muted mb-0">Gestion des déclarations de naissance consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="mdi mdi-arrow-left me-1"></i>État Civil
                            </a>
                            <a href="{{ route('civil-status.births.create') }}" class="btn btn-success">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle déclaration
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-baby-face-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h5 class="card-title mb-0">{{ $records->total() ?? 0 }}</h5>
                                    <small class="text-muted">Total déclarations</small>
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
                                        <i class="mdi mdi-clock-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h5 class="card-title mb-0">{{ $records->where('status', 'pending')->count() ?? 0 }}</h5>
                                    <small class="text-muted">En attente</small>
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
                                        <i class="mdi mdi-check-circle-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h5 class="card-title mb-0">{{ $records->where('status', 'registered')->count() ?? 0 }}</h5>
                                    <small class="text-muted">Enregistrées</small>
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
                                        <i class="mdi mdi-calendar-month-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="card-info">
                                    <h5 class="card-title mb-0">{{ $records->where('created_at', '>=', now()->startOfMonth())->count() ?? 0 }}</h5>
                                    <small class="text-muted">Ce mois</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-filter-outline me-2"></i>Filtres
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('civil-status.births.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="status" name="status">
                                        <option value="">Tous les statuts</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                        <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>Validée</option>
                                        <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Enregistrée</option>
                                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                    </select>
                                    <label for="status">Statut</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" placeholder="Rechercher...">
                                    <label for="search">Rechercher (nom, prénom, numéro...)</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="mdi mdi-magnify me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-refresh"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Liste des déclarations de naissance</h5>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="mdi mdi-export me-1"></i>Exporter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-excel-outline me-2"></i>Excel</a></li>
                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-pdf-outline me-2"></i>PDF</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="birthsTable">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Enfant</th>
                                    <th>Parents</th>
                                    <th>Date de naissance</th>
                                    <th>Lieu</th>
                                    <th>Statut</th>
                                    <th>Date de création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $record)
                                    <tr>
                                        <td>
                                            <span class="fw-medium">{{ $record->record_number ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <div class="avatar-initial bg-label-success rounded-circle">
                                                        <i class="mdi mdi-baby-face-outline"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="fw-medium">
                                                        {{ $record->record_details['child_first_name'] ?? '' }} 
                                                        {{ $record->record_details['child_last_name'] ?? '' }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $record->record_details['child_gender'] == 'M' ? 'Masculin' : 'Féminin' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <small>
                                                <strong>Père:</strong> {{ $record->record_details['father_first_name'] ?? '' }} {{ $record->record_details['father_last_name'] ?? '' }}<br>
                                                <strong>Mère:</strong> {{ $record->record_details['mother_first_name'] ?? '' }} {{ $record->record_details['mother_last_name'] ?? '' }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $record->record_details['birth_date'] ? \Carbon\Carbon::parse($record->record_details['birth_date'])->format('d/m/Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            <small>{{ $record->record_details['birth_place'] ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $statusConfig = [
                                                    'draft' => ['class' => 'bg-label-secondary', 'text' => 'Brouillon'],
                                                    'pending' => ['class' => 'bg-label-warning', 'text' => 'En attente'],
                                                    'validated' => ['class' => 'bg-label-info', 'text' => 'Validée'],
                                                    'registered' => ['class' => 'bg-label-success', 'text' => 'Enregistrée'],
                                                    'delivered' => ['class' => 'bg-label-primary', 'text' => 'Livrée'],
                                                ];
                                                $status = $statusConfig[$record->status] ?? ['class' => 'bg-label-secondary', 'text' => $record->status];
                                            @endphp
                                            <span class="badge {{ $status['class'] }}">{{ $status['text'] }}</span>
                                        </td>
                                        <td>
                                            {{ $record->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('civil-status.births.show', $record->id) }}">
                                                            <i class="mdi mdi-eye-outline me-2"></i>Voir
                                                        </a>
                                                    </li>
                                                    @if($record->status === 'draft')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('civil-status.births.edit', $record->id) }}">
                                                                <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if(in_array($record->status, ['pending', 'validated']))
                                                        <li>
                                                            <button type="button" class="dropdown-item" onclick="validateRecord({{ $record->id }})">
                                                                <i class="mdi mdi-check-circle-outline me-2"></i>Valider
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item" onclick="registerRecord({{ $record->id }})">
                                                                <i class="mdi mdi-bookmark-outline me-2"></i>Enregistrer
                                                            </button>
                                                        </li>
                                                    @endif
                                                    @if($record->status === 'draft')
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger" onclick="deleteRecord({{ $record->id }})">
                                                                <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="mdi mdi-baby-face-outline mdi-48px text-muted mb-2"></i>
                                                <h6 class="text-muted">Aucune déclaration de naissance trouvée</h6>
                                                <p class="text-muted mb-3">Commencez par créer une nouvelle déclaration</p>
                                                <a href="{{ route('civil-status.births.create') }}" class="btn btn-success">
                                                    <i class="mdi mdi-plus me-1"></i>Nouvelle déclaration
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($records->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $records->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function() {
                // Initialize DataTable
                $('#birthsTable').DataTable({
                    responsive: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
                    },
                    order: [[6, 'desc']], // Order by creation date
                    columnDefs: [
                        { orderable: false, targets: [7] } // Disable ordering on actions column
                    ]
                });

                // Initialize Select2
                $('.form-select').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });
            });

            // Validate record function
            function validateRecord(recordId) {
                if (confirm('Êtes-vous sûr de vouloir valider cette déclaration ?')) {
                    fetch(`/civil-status/births/${recordId}/validate`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            notes: 'Validation automatique'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue');
                    });
                }
            }

            // Register record function
            function registerRecord(recordId) {
                if (confirm('Êtes-vous sûr de vouloir enregistrer cette déclaration ?')) {
                    fetch(`/civil-status/births/${recordId}/register`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue');
                    });
                }
            }

            // Delete record function
            function deleteRecord(recordId) {
                if (confirm('Êtes-vous sûr de vouloir supprimer cette déclaration ? Cette action est irréversible.')) {
                    fetch(`/civil-status/births/${recordId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            alert('Erreur lors de la suppression');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue');
                    });
                }
            }
        </script>
    @endpush
@endsection
