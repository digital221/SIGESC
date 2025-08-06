@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Cartes en Attente')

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
                            <h4 class="card-title mb-1">⏳ Cartes en Attente d'Approbation</h4>
                            <p class="text-muted mb-0">Cartes consulaires nécessitant une validation</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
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
                                <i class="mdi mdi-calendar mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $stats['today'] }}</h5>
                            <small>Aujourd'hui</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Cards Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Cartes en attente d'approbation</h5>
        </div>
        <div class="card-body">
            @if($cards->count() > 0)
                <div class="table-responsive">
                    <table id="pendingCardsTable" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Citoyen</th>
                                <th>Type de carte</th>
                                <th>Date de demande</th>
                                <th>Validité</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                @if($card->citizen->photo_path)
                                                    <img src="{{ Storage::url($card->citizen->photo_path) }}" alt="Photo"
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
                                        <div class="d-flex align-items-center">
                                            <i class="mdi mdi-credit-card me-2 text-primary"></i>
                                            <div>
                                                <span
                                                    class="fw-medium text-capitalize">{{ $card->card_type ?? 'Standard' }}</span><br>
                                                <small class="text-muted">Carte consulaire</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span>{{ $card->created_at->format('d/m/Y') }}</span><br>
                                        <small class="text-muted">{{ $card->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        @if($card->expiry_date)
                                            <span
                                                class="fw-medium">{{ \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') }}</span><br>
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
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-success"
                                                onclick="approveCard({{ $card->id }})">
                                                <i class="mdi mdi-check me-1"></i>Approuver
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="rejectCard({{ $card->id }})">
                                                <i class="mdi mdi-close me-1"></i>Rejeter
                                            </button>
                                            <a href="{{ route('consular-cards.show', $card) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye me-1"></i>Voir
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
                    <h6 class="text-muted">Aucune carte en attente</h6>
                    <p class="text-muted mb-3">Toutes les cartes ont été traitées !</p>
                    <a href="{{ route('consular-cards.index') }}" class="btn btn-primary">
                        <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initialize DataTable
                $('#pendingCardsTable').DataTable({
                    responsive: true,
                    language: {
                        url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
                    },
                    order: [[2, 'desc']], // Sort by date
                    columnDefs: [
                        { orderable: false, targets: [4] } // Disable sorting for actions column
                    ]
                });
            });

            function approveCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir approuver cette carte?')) {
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
                                location.reload();
                            } else {
                                alert(data.message || 'Erreur lors de l\'approbation');
                            }
                        });
                }
            }

            function rejectCard(cardId) {
                const reason = prompt('Raison du rejet:');
                if (reason) {
                    fetch(`/consular-cards/${cardId}/reject`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ reason: reason })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('Erreur lors du rejet');
                            }
                        });
                }
            }
        </script>
    @endpush
@endsection
