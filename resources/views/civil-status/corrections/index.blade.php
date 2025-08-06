@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion des Corrections')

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
                                <div class="avatar-initial bg-label-warning rounded-circle">
                                    <i class="mdi mdi-file-edit-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Gestion des Corrections</h4>
                                <p class="text-muted mb-0">Correction d'actes d'état civil</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.corrections.create') }}" class="btn btn-warning">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle correction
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
                                    <span class="text-heading">Total corrections</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $totalCorrections ?? 0 }}</h4>
                                        <p class="text-warning mb-0">(Cette année)</p>
                                    </div>
                                    <small class="mb-0">Demandes enregistrées</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-file-edit-outline mdi-24px"></i>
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
                                        <h4 class="mb-0 me-2">{{ $pendingCorrections ?? 0 }}</h4>
                                        <p class="text-info mb-0">(En traitement)</p>
                                    </div>
                                    <small class="mb-0">Dossiers à traiter</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-info rounded-circle">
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
                                        <h4 class="mb-0 me-2">{{ $approvedCorrections ?? 0 }}</h4>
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
                                    <span class="text-heading">Revenus</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ number_format($totalRevenue ?? 0) }}€</h4>
                                        <p class="text-primary mb-0">(Frais perçus)</p>
                                    </div>
                                    <small class="mb-0">Total collecté</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-currency-eur mdi-24px"></i>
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
                    <form method="GET" action="{{ route('civil-status.corrections.index') }}">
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
                                    <select class="form-select" id="document_type" name="document_type">
                                        <option value="">Tous les types d'acte</option>
                                        <option value="birth" {{ request('document_type') == 'birth' ? 'selected' : '' }}>Acte de naissance</option>
                                        <option value="marriage" {{ request('document_type') == 'marriage' ? 'selected' : '' }}>Acte de mariage</option>
                                        <option value="death" {{ request('document_type') == 'death' ? 'selected' : '' }}>Acte de décès</option>
                                        <option value="recognition" {{ request('document_type') == 'recognition' ? 'selected' : '' }}>Acte de reconnaissance</option>
                                    </select>
                                    <label for="document_type">Type d'acte</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="mdi mdi-magnify me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('civil-status.corrections.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-refresh"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des corrections -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des demandes de correction</h5>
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
                        <table class="table table-hover" id="correctionsTable">
                            <thead>
                                <tr>
                                    <th>N° Dossier</th>
                                    <th>Demandeur</th>
                                    <th>Type d'acte</th>
                                    <th>Type de correction</th>
                                    <th>Date demande</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($corrections ?? [] as $correction)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $correction->reference_number ?? 'COR-2025-AMB-' . str_pad(($loop->index + 1), 4, '0', STR_PAD_LEFT) }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                                        <i class="mdi mdi-account-outline"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $correction->applicant_first_name ?? 'Ousmane' }} {{ $correction->applicant_last_name ?? 'DIALLO' }}</h6>
                                                    <small class="text-muted">{{ $correction->applicant_phone ?? '+33 6 12 34 56 78' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $docType = $correction->document_type ?? 'birth';
                                                $docTypeLabels = [
                                                    'birth' => ['label' => 'Naissance', 'color' => 'success', 'icon' => 'mdi-baby-face-outline'],
                                                    'marriage' => ['label' => 'Mariage', 'color' => 'danger', 'icon' => 'mdi-heart-outline'],
                                                    'death' => ['label' => 'Décès', 'color' => 'dark', 'icon' => 'mdi-account-remove-outline'],
                                                    'recognition' => ['label' => 'Reconnaissance', 'color' => 'info', 'icon' => 'mdi-account-check-outline']
                                                ];
                                                $docTypeInfo = $docTypeLabels[$docType] ?? $docTypeLabels['birth'];
                                            @endphp
                                            <div class="d-flex align-items-center">
                                                <i class="mdi {{ $docTypeInfo['icon'] }} me-2 text-{{ $docTypeInfo['color'] }}"></i>
                                                <span class="badge bg-label-{{ $docTypeInfo['color'] }}">{{ $docTypeInfo['label'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $corrType = $correction->correction_type ?? 'material_error';
                                                $corrTypeLabels = [
                                                    'material_error' => ['label' => 'Erreur matérielle', 'color' => 'warning'],
                                                    'omission' => ['label' => 'Omission', 'color' => 'info'],
                                                    'addition' => ['label' => 'Addition', 'color' => 'success'],
                                                    'rectification' => ['label' => 'Rectification', 'color' => 'primary']
                                                ];
                                                $corrTypeInfo = $corrTypeLabels[$corrType] ?? $corrTypeLabels['material_error'];
                                            @endphp
                                            <span class="badge bg-label-{{ $corrTypeInfo['color'] }}">{{ $corrTypeInfo['label'] }}</span>
                                        </td>
                                        <td>
                                            <span class="text-heading">{{ $correction->created_at?->format('d/m/Y') ?? '15/01/2025' }}</span><br>
                                            <small class="text-muted">{{ $correction->created_at?->format('H:i') ?? '10:30' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $status = $correction->status ?? 'submitted';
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
                                                    <a class="dropdown-item" href="{{ route('civil-status.corrections.show', $correction->id ?? 1) }}">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('civil-status.corrections.edit', $correction->id ?? 1) }}">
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
                                        <td colspan="7" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="avatar avatar-lg mb-3">
                                                    <div class="avatar-initial bg-label-secondary rounded-circle">
                                                        <i class="mdi mdi-file-edit-outline mdi-36px"></i>
                                                    </div>
                                                </div>
                                                <h6 class="mb-1">Aucune demande de correction</h6>
                                                <p class="text-muted mb-3">Commencez par créer votre première demande de correction</p>
                                                <a href="{{ route('civil-status.corrections.create') }}" class="btn btn-warning">
                                                    <i class="mdi mdi-plus me-1"></i>Nouvelle correction
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($corrections) && method_exists($corrections, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $corrections->links() }}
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
                    $('#correctionsTable').DataTable({
                        responsive: true,
                        pageLength: 25,
                        order: [[4, 'desc']], // Sort by request date
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                        },
                        columnDefs: [
                            { orderable: false, targets: [6] } // Disable sorting on actions column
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
                                'La demande de correction a été supprimée.',
                                'success'
                            );
                        }
                    });
                });

                // Workflow actions
                $(document).on('click', '.dropdown-item.text-success', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Approuver la correction',
                        text: "Voulez-vous approuver cette demande de correction ?",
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
                                'La demande de correction a été approuvée.',
                                'success'
                            );
                        }
                    });
                });

                // Reject action
                $(document).on('click', '.dropdown-item.text-danger:contains("Rejeter")', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Rejeter la correction',
                        text: "Voulez-vous rejeter cette demande de correction ?",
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
                                'La demande de correction a été rejetée.',
                                'success'
                            );
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
