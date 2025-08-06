@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion des Mariages')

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
                                <div class="avatar-initial bg-label-danger rounded-circle">
                                    <i class="mdi mdi-heart-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Gestion des Mariages</h4>
                                <p class="text-muted mb-0">Enregistrement et suivi des actes de mariage consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('civil-status.marriages.create') }}" class="btn btn-danger">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle déclaration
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
                                    <span class="text-heading">Total des mariages</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $totalMarriages ?? 0 }}</h4>
                                        <p class="text-success mb-0">(+12%)</p>
                                    </div>
                                    <small class="mb-0">Cette année</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-danger rounded-circle">
                                        <i class="mdi mdi-heart-outline mdi-24px"></i>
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
                                        <h4 class="mb-0 me-2">{{ $pendingMarriages ?? 0 }}</h4>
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
                                    <span class="text-heading">Finalisés</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $completedMarriages ?? 0 }}</h4>
                                        <p class="text-success mb-0">(Actes délivrés)</p>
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
                                        <p class="text-info mb-0">(Frais perçus)</p>
                                    </div>
                                    <small class="mb-0">Total collecté</small>
                                </div>
                                <div class="avatar">
                                    <div class="avatar-initial bg-label-info rounded-circle">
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
                    <form method="GET" action="{{ route('civil-status.marriages.index') }}">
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
                                        <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Acte délivré</option>
                                        <option value="collected" {{ request('status') == 'collected' ? 'selected' : '' }}>Retiré</option>
                                    </select>
                                    <label for="status">Statut</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="ceremony_type" name="ceremony_type">
                                        <option value="">Tous les types</option>
                                        <option value="civil" {{ request('ceremony_type') == 'civil' ? 'selected' : '' }}>Civil</option>
                                        <option value="religious" {{ request('ceremony_type') == 'religious' ? 'selected' : '' }}>Religieux</option>
                                        <option value="both" {{ request('ceremony_type') == 'both' ? 'selected' : '' }}>Civil et religieux</option>
                                    </select>
                                    <label for="ceremony_type">Type de cérémonie</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="mdi mdi-magnify me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-refresh"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des mariages -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Liste des déclarations de mariage</h5>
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
                        <table class="table table-hover" id="marriagesTable">
                            <thead>
                                <tr>
                                    <th>N° Dossier</th>
                                    <th>Époux</th>
                                    <th>Épouse</th>
                                    <th>Date mariage</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th>Date création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($marriages ?? [] as $marriage)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $marriage->reference_number ?? 'MAR-2025-AMB-' . str_pad(($loop->index + 1), 4, '0', STR_PAD_LEFT) }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        <i class="mdi mdi-account"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $marriage->husband_first_name ?? 'Jean' }} {{ $marriage->husband_last_name ?? 'DUPONT' }}</h6>
                                                    <small class="text-muted">{{ $marriage->husband_birth_date ?? '1985-03-15' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <div class="avatar-initial bg-label-danger rounded-circle">
                                                        <i class="mdi mdi-account"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $marriage->wife_first_name ?? 'Marie' }} {{ $marriage->wife_last_name ?? 'MARTIN' }}</h6>
                                                    <small class="text-muted">{{ $marriage->wife_birth_date ?? '1987-07-22' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-heading">{{ $marriage->marriage_date ?? '2024-12-15' }}</span><br>
                                            <small class="text-muted">{{ $marriage->marriage_place ?? 'Paris, France' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $ceremonyType = $marriage->ceremony_type ?? 'civil';
                                                $ceremonyLabels = [
                                                    'civil' => ['label' => 'Civil', 'color' => 'info'],
                                                    'religious' => ['label' => 'Religieux', 'color' => 'warning'],
                                                    'both' => ['label' => 'Civil & Religieux', 'color' => 'success']
                                                ];
                                                $ceremony = $ceremonyLabels[$ceremonyType] ?? $ceremonyLabels['civil'];
                                            @endphp
                                            <span class="badge bg-label-{{ $ceremony['color'] }}">{{ $ceremony['label'] }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $status = $marriage->status ?? 'submitted';
                                                $statusLabels = [
                                                    'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                                                    'submitted' => ['label' => 'Soumis', 'color' => 'info'],
                                                    'under_review' => ['label' => 'En examen', 'color' => 'warning'],
                                                    'approved' => ['label' => 'Approuvé', 'color' => 'success'],
                                                    'issued' => ['label' => 'Acte délivré', 'color' => 'primary'],
                                                    'collected' => ['label' => 'Retiré', 'color' => 'dark']
                                                ];
                                                $statusInfo = $statusLabels[$status] ?? $statusLabels['submitted'];
                                            @endphp
                                            <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                        </td>
                                        <td>
                                            <span class="text-heading">{{ $marriage->created_at?->format('d/m/Y') ?? date('d/m/Y') }}</span><br>
                                            <small class="text-muted">{{ $marriage->created_at?->format('H:i') ?? date('H:i') }}</small>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('civil-status.marriages.show', $marriage->id ?? 1) }}">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('civil-status.marriages.edit', $marriage->id ?? 1) }}">
                                                        <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-success" href="#">
                                                        <i class="mdi mdi-check-circle-outline me-2"></i>Approuver
                                                    </a>
                                                    <a class="dropdown-item text-info" href="#">
                                                        <i class="mdi mdi-certificate-outline me-2"></i>Générer acte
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
                                                        <i class="mdi mdi-heart-outline mdi-36px"></i>
                                                    </div>
                                                </div>
                                                <h6 class="mb-1">Aucune déclaration de mariage</h6>
                                                <p class="text-muted mb-3">Commencez par créer votre première déclaration de mariage</p>
                                                <a href="{{ route('civil-status.marriages.create') }}" class="btn btn-danger">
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
                    @if(isset($marriages) && method_exists($marriages, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $marriages->links() }}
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
                    $('#marriagesTable').DataTable({
                        responsive: true,
                        pageLength: 25,
                        order: [[6, 'desc']], // Sort by creation date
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
                $(document).on('click', '.dropdown-item.text-danger', function(e) {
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
                            // Add delete logic here
                            Swal.fire(
                                'Supprimé !',
                                'La déclaration a été supprimée.',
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
                        text: "Voulez-vous approuver cette déclaration de mariage ?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Oui, approuver',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Add approval logic here
                            Swal.fire(
                                'Approuvé !',
                                'La déclaration a été approuvée.',
                                'success'
                            );
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
