@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Transcriptions d\'Actes')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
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
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-file-document-multiple-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Transcriptions d'Actes Étrangers</h4>
                                <p class="text-muted mb-0">Gestion des transcriptions d'actes d'état civil étrangers dans les registres sénégalais</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('civil-status.transcriptions.create') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle transcription
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-export me-1"></i>Exporter
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="exportData('excel')">
                                        <i class="mdi mdi-file-excel me-2"></i>Excel
                                    </a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportData('pdf')">
                                        <i class="mdi mdi-file-pdf-box me-2"></i>PDF
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-file-document-multiple-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block mb-1">Total</span>
                                    <h3 class="card-title mb-2">156</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-clock-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block mb-1">En attente</span>
                                    <h3 class="card-title mb-2">23</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-check-circle-outline mdi-20px"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block mb-1">Transcrites</span>
                                    <h3 class="card-title mb-2">118</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-cash-multiple mdi-20px"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block mb-1">Revenus</span>
                                    <h3 class="card-title mb-2">5,460€</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="filter_status" class="form-label">Statut</label>
                            <select class="form-select" id="filter_status">
                                <option value="">Tous les statuts</option>
                                <option value="draft">Brouillon</option>
                                <option value="submitted">Soumis</option>
                                <option value="under_review">En examen</option>
                                <option value="approved">Approuvé</option>
                                <option value="transcribed">Transcrit</option>
                                <option value="rejected">Rejeté</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_type" class="form-label">Type d'acte</label>
                            <select class="form-select" id="filter_type">
                                <option value="">Tous les types</option>
                                <option value="birth">Naissance</option>
                                <option value="marriage">Mariage</option>
                                <option value="death">Décès</option>
                                <option value="divorce">Divorce</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_country" class="form-label">Pays d'origine</label>
                            <select class="form-select" id="filter_country">
                                <option value="">Tous les pays</option>
                                <option value="FR">France</option>
                                <option value="ES">Espagne</option>
                                <option value="IT">Italie</option>
                                <option value="US">États-Unis</option>
                                <option value="CA">Canada</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="filter_search" placeholder="Nom, référence...">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" onclick="applyFilters()">
                                <i class="mdi mdi-filter me-1"></i>Appliquer les filtres
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                                <i class="mdi mdi-filter-remove me-1"></i>Réinitialiser
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card">
                <div class="card-datatable table-responsive">
                    <table class="datatables-transcriptions table border-top" id="transcriptionsTable">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Demandeur</th>
                                <th>Type d'acte</th>
                                <th>Pays d'origine</th>
                                <th>Date événement</th>
                                <th>Statut</th>
                                <th>Frais</th>
                                <th>Date création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $transcriptions = [
                                    [
                                        'id' => 1,
                                        'reference' => 'TR-2025-AMB-0001',
                                        'applicant_name' => 'Amadou FALL',
                                        'act_type' => 'birth',
                                        'origin_country' => 'France',
                                        'event_date' => '1985-03-15',
                                        'status' => 'transcribed',
                                        'fees' => 35.00,
                                        'created_at' => '2025-01-15'
                                    ],
                                    [
                                        'id' => 2,
                                        'reference' => 'TR-2025-AMB-0002',
                                        'applicant_name' => 'Fatou DIOP',
                                        'act_type' => 'marriage',
                                        'origin_country' => 'Espagne',
                                        'event_date' => '2020-06-20',
                                        'status' => 'under_review',
                                        'fees' => 40.00,
                                        'created_at' => '2025-01-18'
                                    ],
                                    [
                                        'id' => 3,
                                        'reference' => 'TR-2025-AMB-0003',
                                        'applicant_name' => 'Moussa SARR',
                                        'act_type' => 'death',
                                        'origin_country' => 'Italie',
                                        'event_date' => '2024-11-10',
                                        'status' => 'submitted',
                                        'fees' => 30.00,
                                        'created_at' => '2025-01-20'
                                    ]
                                ];

                                $statusLabels = [
                                    'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                                    'submitted' => ['label' => 'Soumis', 'color' => 'info'],
                                    'under_review' => ['label' => 'En examen', 'color' => 'warning'],
                                    'approved' => ['label' => 'Approuvé', 'color' => 'primary'],
                                    'transcribed' => ['label' => 'Transcrit', 'color' => 'success'],
                                    'rejected' => ['label' => 'Rejeté', 'color' => 'danger']
                                ];

                                $typeLabels = [
                                    'birth' => ['label' => 'Naissance', 'icon' => 'mdi-baby-face-outline', 'color' => 'success'],
                                    'marriage' => ['label' => 'Mariage', 'icon' => 'mdi-heart-outline', 'color' => 'danger'],
                                    'death' => ['label' => 'Décès', 'icon' => 'mdi-account-remove-outline', 'color' => 'dark'],
                                    'divorce' => ['label' => 'Divorce', 'icon' => 'mdi-heart-broken-outline', 'color' => 'warning']
                                ];
                            @endphp

                            @foreach($transcriptions as $transcription)
                                @php
                                    $statusInfo = $statusLabels[$transcription['status']] ?? $statusLabels['draft'];
                                    $typeInfo = $typeLabels[$transcription['act_type']] ?? $typeLabels['birth'];
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-2">
                                                <div class="avatar-initial bg-label-primary rounded-circle">
                                                    <i class="mdi mdi-file-document-outline mdi-20px"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="fw-medium">{{ $transcription['reference'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $transcription['applicant_name'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $typeInfo['color'] }}">
                                            <i class="{{ $typeInfo['icon'] }} me-1"></i>{{ $typeInfo['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($transcription['origin_country'] === 'France')
                                                <span class="fi fi-fr me-2"></span>
                                            @elseif($transcription['origin_country'] === 'Espagne')
                                                <span class="fi fi-es me-2"></span>
                                            @elseif($transcription['origin_country'] === 'Italie')
                                                <span class="fi fi-it me-2"></span>
                                            @endif
                                            {{ $transcription['origin_country'] }}
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($transcription['event_date'])->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $statusInfo['color'] }}">{{ $statusInfo['label'] }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium text-success">{{ number_format($transcription['fees'], 2) }}€</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($transcription['created_at'])->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('civil-status.transcriptions.show', $transcription['id']) }}">
                                                    <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                </a></li>
                                                <li><a class="dropdown-item" href="{{ route('civil-status.transcriptions.edit', $transcription['id']) }}">
                                                    <i class="mdi mdi-pencil-outline me-2"></i>Modifier
                                                </a></li>
                                                @if($transcription['status'] === 'submitted')
                                                    <li><a class="dropdown-item text-info" href="#" onclick="startReview({{ $transcription['id'] }})">
                                                        <i class="mdi mdi-eye-outline me-2"></i>Commencer examen
                                                    </a></li>
                                                @endif
                                                @if($transcription['status'] === 'under_review')
                                                    <li><a class="dropdown-item text-success" href="#" onclick="approveTranscription({{ $transcription['id'] }})">
                                                        <i class="mdi mdi-check-circle-outline me-2"></i>Approuver
                                                    </a></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="rejectTranscription({{ $transcription['id'] }})">
                                                        <i class="mdi mdi-close-circle-outline me-2"></i>Rejeter
                                                    </a></li>
                                                @endif
                                                @if($transcription['status'] === 'approved')
                                                    <li><a class="dropdown-item text-primary" href="#" onclick="transcribeAct({{ $transcription['id'] }})">
                                                        <i class="mdi mdi-file-document-plus-outline me-2"></i>Transcrire
                                                    </a></li>
                                                @endif
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="#" onclick="generatePDF({{ $transcription['id'] }})">
                                                    <i class="mdi mdi-file-pdf-box me-2"></i>Générer PDF
                                                </a></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteTranscription({{ $transcription['id'] }})">
                                                    <i class="mdi mdi-delete-outline me-2"></i>Supprimer
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function() {
                // Initialize DataTable
                $('#transcriptionsTable').DataTable({
                    responsive: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                    },
                    order: [[7, 'desc']], // Sort by creation date
                    columnDefs: [
                        { targets: [8], orderable: false } // Actions column
                    ]
                });

                // Initialize select2
                $('.form-select').select2({
                    theme: 'bootstrap-5'
                });
            });

            // Filter functions
            function applyFilters() {
                const status = $('#filter_status').val();
                const type = $('#filter_type').val();
                const country = $('#filter_country').val();
                const search = $('#filter_search').val();

                // Apply filters to DataTable
                const table = $('#transcriptionsTable').DataTable();
                
                if (status) table.column(5).search(status);
                if (type) table.column(2).search(type);
                if (country) table.column(3).search(country);
                if (search) table.search(search);
                
                table.draw();

                toastr.success('Filtres appliqués avec succès');
            }

            function resetFilters() {
                $('#filter_status, #filter_type, #filter_country').val('').trigger('change');
                $('#filter_search').val('');
                
                const table = $('#transcriptionsTable').DataTable();
                table.search('').columns().search('').draw();

                toastr.info('Filtres réinitialisés');
            }

            // Workflow actions
            function startReview(id) {
                Swal.fire({
                    title: 'Commencer l\'examen',
                    text: 'Voulez-vous commencer l\'examen de cette transcription ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#17a2b8',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, commencer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Examen commencé !',
                            'L\'examen de la transcription a été commencé.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function approveTranscription(id) {
                Swal.fire({
                    title: 'Approuver la transcription',
                    text: 'Voulez-vous approuver cette transcription ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, approuver',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Transcription approuvée !',
                            'La transcription a été approuvée avec succès.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function rejectTranscription(id) {
                Swal.fire({
                    title: 'Rejeter la transcription',
                    input: 'textarea',
                    inputLabel: 'Motif du rejet',
                    inputPlaceholder: 'Veuillez préciser le motif du rejet...',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Rejeter',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Transcription rejetée !',
                            'La transcription a été rejetée.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function transcribeAct(id) {
                Swal.fire({
                    title: 'Transcrire l\'acte',
                    text: 'Voulez-vous procéder à la transcription de cet acte ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6f42c1',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, transcrire',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Acte transcrit !',
                            'L\'acte a été transcrit avec succès.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            function deleteTranscription(id) {
                Swal.fire({
                    title: 'Supprimer la transcription',
                    text: 'Cette action est irréversible !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Supprimé !',
                            'La transcription a été supprimée.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }

            // Utility functions
            function generatePDF(id) {
                Swal.fire(
                    'PDF généré !',
                    'Le document PDF a été généré avec succès.',
                    'success'
                );
            }

            function exportData(format) {
                Swal.fire({
                    title: 'Export en cours...',
                    text: 'Génération du fichier ' + format.toUpperCase(),
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                setTimeout(() => {
                    Swal.fire(
                        'Export terminé !',
                        'Le fichier ' + format.toUpperCase() + ' a été généré.',
                        'success'
                    );
                }, 2000);
            }
        </script>
    @endpush
@endsection
