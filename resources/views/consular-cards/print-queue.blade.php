@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - File d\'Impression')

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
                            <h4 class="card-title mb-1">🖨️ File d'Impression</h4>
                            <p class="text-muted mb-0">Cartes approuvées prêtes pour l'impression</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            @if($cards->where('status', 'approved')->count() > 0)
                                <button type="button" class="btn btn-primary" onclick="printAllApproved()">
                                    <i class="mdi mdi-printer me-1"></i>Imprimer tout
                                </button>
                            @endif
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
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-check-circle mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $cards->where('status', 'approved')->count() }}</h5>
                            <small>Prêtes à imprimer</small>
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
                                <i class="mdi mdi-printer mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $cards->where('status', 'printed')->count() }}</h5>
                            <small>Imprimées</small>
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
                            <div class="avatar-initial bg-label-warning rounded-circle">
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

    <!-- Print Queue Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">File d'impression</h5>
            <div class="btn-group" role="group">
                <input type="radio" class="btn-check" name="print_filter" id="all_print" value="all" checked>
                <label class="btn btn-outline-primary" for="all_print">Toutes</label>

                <input type="radio" class="btn-check" name="print_filter" id="approved_print" value="approved">
                <label class="btn btn-outline-success" for="approved_print">À imprimer</label>

                <input type="radio" class="btn-check" name="print_filter" id="printed_print" value="printed">
                <label class="btn btn-outline-info" for="printed_print">Imprimées</label>
            </div>
        </div>
        <div class="card-body">
            @if($cards->count() > 0)
                <div class="table-responsive">
                    <table id="printQueueTable" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Citoyen</th>
                                <th>Type de carte</th>
                                <th>Statut</th>
                                <th>Date d'approbation</th>
                                <th>Validité</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                                <tr data-status="{{ $card->status }}">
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
                                                <small class="text-muted">{{ $card->card_number ?? 'Non attribué' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($card->status === 'approved')
                                            <span class="badge bg-label-success">
                                                <i class="mdi mdi-check-circle me-1"></i>Prête à imprimer
                                            </span>
                                        @elseif($card->status === 'printed')
                                            <span class="badge bg-label-info">
                                                <i class="mdi mdi-printer me-1"></i>Imprimée
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($card->approved_at)
                                            <span>{{ $card->approved_at->format('d/m/Y H:i') }}</span><br>
                                            <small class="text-muted">{{ $card->approved_at->diffForHumans() }}</small>
                                        @else
                                            <span class="text-muted">Non définie</span>
                                        @endif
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
                                            @if($card->status === 'approved')
                                                <button type="button" class="btn btn-sm btn-primary"
                                                     onclick="printCard({{ $card->id }})">
                                                    <i class="mdi mdi-printer me-1"></i>Imprimer
                                                </button>
                                                
                                                <!-- Bouton d'impression recto-verso -->
                                                <a href="{{ route('printing.cards.print-form', ['card' => $card->id]) }}" class="btn btn-sm btn-info">
                                                    <i class="mdi mdi-printer-3d me-1"></i>Recto-verso
                                                </a>
                                            @elseif($card->status === 'printed')
                                                <button type="button" class="btn btn-sm btn-success"
                                                    onclick="deliverCard({{ $card->id }})">
                                                    <i class="mdi mdi-truck-delivery me-1"></i>Livrer
                                                </button>
                                            @endif
                                            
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
                    <i class="mdi mdi-printer-off mdi-48px text-muted mb-3"></i>
                    <h6 class="text-muted">Aucune carte en file d'impression</h6>
                    <p class="text-muted mb-3">Aucune carte approuvée n'est en attente d'impression.</p>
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
                const table = $('#printQueueTable').DataTable({
                    responsive: true,
                    language: {
                        url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
                    },
                    order: [[3, 'desc']], // Sort by approval date
                    columnDefs: [
                        { orderable: false, targets: [5] } // Disable sorting for actions column
                    ]
                });

                // Status filter
                $('input[name="print_filter"]').change(function () {
                    const status = $(this).val();
                    if (status === 'all') {
                        table.column(2).search('').draw();
                    } else {
                        const statusText = {
                            'approved': 'Prête à imprimer',
                            'printed': 'Imprimée'
                        };
                        table.column(2).search(statusText[status] || status).draw();
                    }
                });
            });

            function printCard(cardId) {
                if (confirm('Envoyer cette carte en impression?')) {
                    fetch(`/consular-cards/${cardId}/print`, {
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
                                alert('Erreur lors de l\'envoi en impression');
                            }
                        });
                }
            }

            function deliverCard(cardId) {
                if (confirm('Marquer cette carte comme livrée?')) {
                    fetch(`/consular-cards/${cardId}/deliver`, {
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
                                alert('Erreur lors de la mise à jour');
                            }
                        });
                }
            }

            function printAllApproved() {
                if (confirm('Envoyer toutes les cartes approuvées en impression?')) {
                    const approvedCards = document.querySelectorAll('tr[data-status="approved"]');
                    let promises = [];

                    approvedCards.forEach(row => {
                        const cardId = row.querySelector('button[onclick*="printCard"]').onclick.toString().match(/\d+/)[0];
                        promises.push(
                            fetch(`/consular-cards/${cardId}/print`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Content-Type': 'application/json',
                                }
                            })
                        );
                    });

                    Promise.all(promises)
                        .then(() => {
                            alert('Toutes les cartes ont été envoyées en impression');
                            location.reload();
                        })
                        .catch(() => {
                            alert('Erreur lors de l\'impression de certaines cartes');
                            location.reload();
                        });
                }
            }
        </script>
    @endpush
@endsection
