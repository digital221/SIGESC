@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion des Déclarations Tardives')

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
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-clock-alert-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Gestion des Déclarations Tardives</h4>
                                <p class="text-muted mb-0">Déclarations d'actes au-delà du délai légal</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.late-declarations.create') }}" class="btn btn-info">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle déclaration tardive
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">Total déclarations</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $totalDeclarations ?? 0 }}</h4>
                                        <p class="text-info mb-0">(Cette année)</p>
                                    </div>
                                    <small class="mb-0">Demandes enregistrées</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-clock-alert-outline mdi-24px"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">En cours</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $pendingDeclarations ?? 0 }}</h4>
                                        <p class="text-warning mb-0">(En traitement)</p>
                                    </div>
                                    <small class="mb-0">Dossiers à traiter</small>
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

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">Approuvées</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $approvedDeclarations ?? 0 }}</h4>
                                        <p class="text-success mb-0">(Validées)</p>
                                    </div>
                                    <small class="mb-0">Ce mois-ci</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-check-circle-outline mdi-24px"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">Retard moyen</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $averageDelay ?? 0 }}</h4>
                                        <p class="text-danger mb-0">jours</p>
                                    </div>
                                    <small class="mb-0">Délai de déclaration</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-danger rounded-circle">
                                        <i class="mdi mdi-timer-sand mdi-24px"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres et recherche -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-filter-outline me-2"></i>
                        Filtres et recherche
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('civil-status.late-declarations.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" 
                                           placeholder="Rechercher par nom, numéro...">
                                    <label for="search">Recherche</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="status" name="status">
                                        <option value="">Tous les statuts</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
                                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>En examen</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                                    </select>
                                    <label for="status">Statut</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="declaration_type" name="declaration_type">
                                        <option value="">Tous les types</option>
                                        <option value="birth" {{ request('declaration_type') == 'birth' ? 'selected' : '' }}>Naissance tardive</option>
                                        <option value="marriage" {{ request('declaration_type') == 'marriage' ? 'selected' : '' }}>Mariage tardif</option>
                                        <option value="death" {{ request('declaration_type') == 'death' ? 'selected' : '' }}>Décès tardif</option>
                                        <option value="recognition" {{ request('declaration_type') == 'recognition' ? 'selected' : '' }}>Reconnaissance tardive</option>
                                    </select>
                                    <label for="declaration_type">Type de déclaration</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="mdi mdi-magnify me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('civil-status.late-declarations.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-refresh"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des déclarations tardives -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des déclarations tardives</h5>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="mdi mdi-export me-1"></i>Exporter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-excel me-2"></i>Excel</a></li>
                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-pdf-box me-2"></i>PDF</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="lateDeclarationsTable">
                            <thead>
                                <tr>
                                    <th>N° Dossier</th>
                                    <th>Demandeur</th>
                                    <th>Type</th>
                                    <th>Date événement</th>
                                    <th>Retard</th>
                                    <th>Date demande</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lateDeclarations ?? [] as $declaration)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $declaration->reference_number ?? 'DT-2025-AMB-' . str_pad(($loop->index + 1), 4, '0', STR_PAD_LEFT) }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <div class="avatar-initial bg-label-info rounded-circle">
                                                        <i class="mdi mdi-account-outline"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $declaration->applicant_first_name ?? 'Fatou' }} {{ $declaration->applicant_last_name ?? 'NDIAYE' }}</h6>
                                                    <small class="text-muted">{{ $declaration->applicant_phone ?? '+33 6 98 76 54 32' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $declType = $declaration->declaration_type ?? 'birth';
                                                $declTypeLabels = [
                                                    'birth' => ['label' => 'Naissance', 'color' => 'success', 'icon' => 'mdi-baby-face-outline'],
                                                    'marriage' => ['label' => 'Mariage', 'color' => 'danger', 'icon' => 'mdi-heart-outline'],
                                                    'death' => ['label' => 'Décès', 'color' => 'dark', 'icon' => 'mdi-account-remove-outline'],
                                                    'recognition' => ['label' => 'Reconnaissance', 'color' => 'info', 'icon' => 'mdi-account-check-outline']
                                                ];
                                                $declTypeInfo = $declTypeLabels[$declType] ?? $declTypeLabels['birth'];
                                            @endphp
                                            <div class="d-flex align-items-center">
                                                <i class="mdi {{ $declTypeInfo['icon'] }} me-2 text-{{ $declTypeInfo['color'] }}"></i>
                                                <span class="badge bg-label-{{ $declTypeInfo['color'] }}">{{ $declTypeInfo['label'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-heading">{{ $declaration->event_date ?? '10/12/2024' }}</span><br>
                                            <small class="text-muted">{{ $declaration->event_location ?? 'Paris, France' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $delayDays = $declaration->delay_days ?? 45;
                                                $delayColor = $delayDays > 90 ? 'danger' : ($delayDays > 60 ? 'warning' : 'info');
                                            @endphp
                                            <span class="badge bg-label-{{ $delayColor }}">{{ $delayDays }} jours</span>
                                        </td>
                                        <td>
                                            <span class="text-heading">{{ $declaration->created_at?->format('d/m/Y') ?? '20/01/2025' }}</span><br>
                                            <small class="text-muted">{{ $declaration->created_at?->format('H:i') ?? '14:30' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $status = $declaration->status ?? 'submitted';
                                                $statusLabels = [
                                                    'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                                                    'submitted' => ['label' => 'Soumis', 'color' => 'info'],
                                                    'under_review' => ['label' => 'En examen', 'color' => 'warning'],
                                                    'approved' => ['label' => 'Approuvé', 'color' => 'success'],
                                                    'rejected' => ['label' => 'Rejeté', 'color' => 'danger'],
                                                    'completed' => ['label' => 'Terminé', 'color' => 'dark']
                                                ];
                                                $statusInfo = $statusLabels[$status] ?? $statusLabels['submitted'];
                                            @endphp
                                            <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('civil-status.late-declarations.show', $declaration->id ?? 1) }}">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('civil-status.late-declarations.edit', $declaration->id ?? 1) }}">
                                                        <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-success" href="#">
                                                        <i class="mdi mdi-check-circle-outline me-2"></i>Approuver
                                                    </a>
                                                    <a class="dropdown-item text-danger" href="#">
                                                        <i class="mdi mdi-close-circle-outline me-2"></i>Rejeter
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#">
                                                        <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="avatar avatar-lg mb-3">
                                                    <div class="avatar-initial bg-label-secondary rounded-circle">
                                                        <i class="mdi mdi-clock-alert-outline mdi-36px"></i>
                                                    </div>
                                                </div>
                                                <h6 class="mb-1">Aucune déclaration tardive</h6>
                                                <p class="text-muted mb-3">Commencez par créer votre première déclaration tardive</p>
                                                <a href="{{ route('civil-status.late-declarations.create') }}" class="btn btn-info">
                                                    <i class="mdi mdi-plus me-1"></i>Nouvelle déclaration tardive
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($lateDeclarations) && method_exists($lateDeclarations, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $lateDeclarations->links() }}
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
                if ($.fn.DataTable) {
                    $('#lateDeclarationsTable').DataTable({
                        responsive: true,
                        pageLength: 25,
                        order: [[5, 'desc']], // Sort by request date
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                        },
                        columnDefs: [
                            { orderable: false, targets: [7] } // Disable sorting on actions column
                        ]
                    });
                }

                // Initialize Select2
                $('.form-select').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });

                // Confirmation for delete actions
                $(document).on('click', '.dropdown-item.text-danger:contains("Supprimer")', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Êtes-vous sûr ?',
                        text: "Cette action ne peut pas être annulée !",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Oui, supprimer !',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire(
                                'Supprimé !',
                                'La déclaration tardive a été supprimée.',
                                'success'
                            );
                        }
                    });
                });

                // Workflow actions
                $(document).on('click', '.dropdown-item.text-success', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Approuver la déclaration',
                        text: "Voulez-vous approuver cette déclaration tardive ?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Oui, approuver',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire(
                                'Approuvé !',
                                'La déclaration tardive a été approuvée.',
                                'success'
                            );
                        }
                    });
                });

                // Reject action
                $(document).on('click', '.dropdown-item.text-danger:contains("Rejeter")', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Rejeter la déclaration',
                        text: "Voulez-vous rejeter cette déclaration tardive ?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Oui, rejeter',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire(
                                'Rejeté !',
                                'La déclaration tardive a été rejetée.',
                                'success'
                            );
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
