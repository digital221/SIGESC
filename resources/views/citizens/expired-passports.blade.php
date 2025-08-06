@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Passeports Expirés')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">⚠️ Passeports Expirés et Expirant</h4>
                            <p class="text-muted mb-0">Suivi des passeports nécessitant un renouvellement</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('citizens.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-danger rounded-circle">
                                <i class="mdi mdi-alert-circle mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['expired'] }}</h5>
                            <small>Passeports expirés</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-clock-alert mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['expiring_soon'] }}</h5>
                            <small>Expirent dans 6 mois</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-account-group mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['total'] }}</h5>
                            <small>Total citoyens</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expired Passports -->
    @if($expiredCitizens->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 text-danger">
                    <i class="mdi mdi-alert-circle me-2"></i>Passeports expirés ({{ $expiredCitizens->count() }})
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="expiredTable" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Citoyen</th>
                                <th>Numéro de passeport</th>
                                <th>Date d'expiration</th>
                                <th>Expiré depuis</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiredCitizens as $citizen)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                @if($citizen->photo_path)
                                                    <img src="{{ Storage::url($citizen->photo_path) }}" alt="Photo"
                                                        class="rounded-circle">
                                                @else
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $citizen->first_name }} {{ $citizen->last_name }}</h6>
                                                <small class="text-muted">{{ $citizen->citizen_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $citizen->passport_number }}</span>
                                    </td>
                                    <td>
                                        <span class="text-danger fw-medium">
                                            {{ \Carbon\Carbon::parse($citizen->passport_expiry)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-danger">
                                            {{ \Carbon\Carbon::parse($citizen->passport_expiry)->diffForHumans() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('citizens.show', $citizen) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye me-1"></i>Voir
                                            </a>
                                            <a href="{{ route('citizens.edit', $citizen) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="mdi mdi-pencil me-1"></i>Modifier
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Expiring Soon -->
    @if($expiringSoon->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 text-warning">
                    <i class="mdi mdi-clock-alert me-2"></i>Passeports expirant dans 6 mois ({{ $expiringSoon->count() }})
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="expiringSoonTable" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Citoyen</th>
                                <th>Numéro de passeport</th>
                                <th>Date d'expiration</th>
                                <th>Expire dans</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiringSoon as $citizen)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                @if($citizen->photo_path)
                                                    <img src="{{ Storage::url($citizen->photo_path) }}" alt="Photo"
                                                        class="rounded-circle">
                                                @else
                                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                                        {{ strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $citizen->first_name }} {{ $citizen->last_name }}</h6>
                                                <small class="text-muted">{{ $citizen->citizen_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $citizen->passport_number }}</span>
                                    </td>
                                    <td>
                                        <span class="text-warning fw-medium">
                                            {{ \Carbon\Carbon::parse($citizen->passport_expiry)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-warning">
                                            {{ \Carbon\Carbon::parse($citizen->passport_expiry)->diffForHumans() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('citizens.show', $citizen) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye me-1"></i>Voir
                                            </a>
                                            <a href="{{ route('citizens.edit', $citizen) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="mdi mdi-pencil me-1"></i>Modifier
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    @if($expiredCitizens->count() == 0 && $expiringSoon->count() == 0)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="mdi mdi-check-circle mdi-48px text-success mb-3"></i>
                <h6 class="text-muted">Aucun passeport expiré ou expirant</h6>
                <p class="text-muted mb-3">Tous les passeports sont valides !</p>
                <a href="{{ route('citizens.index') }}" class="btn btn-primary">
                    <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste des citoyens
                </a>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initialize DataTables
                $('#expiredTable, #expiringSoonTable').DataTable({
                    responsive: true,
                    language: {
                        url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
                    },
                    order: [[2, 'desc']], // Sort by expiry date
                    columnDefs: [
                        { orderable: false, targets: [4] } // Disable sorting for actions column
                    ]
                });
            });
        </script>
    @endpush
@endsection
