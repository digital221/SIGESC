@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier la Carte')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">✏️ Modifier la Carte Consulaire</h4>
                            <p class="text-muted mb-0">Modification de la carte
                                #{{ $consularCard->card_number ?? 'Non attribué' }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.show', $consularCard) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour aux détails
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-pencil me-2"></i>Informations de la carte
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('consular-cards.update', $consularCard) }}" id="editCardForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Citizen Selection -->
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <select id="citizen_id" name="citizen_id"
                                        class="form-select @error('citizen_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner un citoyen</option>
                                        @foreach($citizens as $citizen)
                                            <option value="{{ $citizen->id }}" {{ $consularCard->citizen_id == $citizen->id ? 'selected' : '' }}>
                                                {{ $citizen->first_name }} {{ $citizen->last_name }} -
                                                {{ $citizen->citizen_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="citizen_id">Citoyen *</label>
                                    @error('citizen_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Card Type -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="card_type" name="card_type"
                                        class="form-select @error('card_type') is-invalid @enderror" required>
                                        <option value="">Sélectionner le type</option>
                                        <option value="standard" {{ $consularCard->card_type == 'standard' ? 'selected' : '' }}>
                                            Carte standard
                                        </option>
                                        <option value="urgent" {{ $consularCard->card_type == 'urgent' ? 'selected' : '' }}>
                                            Carte urgente
                                        </option>
                                        <option value="replacement" {{ $consularCard->card_type == 'replacement' ? 'selected' : '' }}>
                                            Carte de remplacement
                                        </option>
                                    </select>
                                    <label for="card_type">Type de carte *</label>
                                    @error('card_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Issue Date -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="issue_date" name="issue_date"
                                        class="form-control @error('issue_date') is-invalid @enderror"
                                        value="{{ old('issue_date', $consularCard->issue_date ? $consularCard->issue_date->format('Y-m-d') : '') }}" />
                                    <label for="issue_date">Date d'émission</label>
                                    @error('issue_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Expiry Date -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="expiry_date" name="expiry_date"
                                        class="form-control @error('expiry_date') is-invalid @enderror"
                                        value="{{ old('expiry_date', $consularCard->expiry_date ? $consularCard->expiry_date->format('Y-m-d') : '') }}" />
                                    <label for="expiry_date">Date d'expiration</label>
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="recalculate_expiry"
                                        name="recalculate_expiry" value="1">
                                    <label class="form-check-label" for="recalculate_expiry">
                                        Recalculer automatiquement selon le type de carte
                                    </label>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="status" name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ $consularCard->status == 'pending' ? 'selected' : '' }}>
                                            En attente
                                        </option>
                                        <option value="approved" {{ $consularCard->status == 'approved' ? 'selected' : '' }}>
                                            Approuvée
                                        </option>
                                        <option value="rejected" {{ $consularCard->status == 'rejected' ? 'selected' : '' }}>
                                            Rejetée
                                        </option>
                                        <option value="printed" {{ $consularCard->status == 'printed' ? 'selected' : '' }}>
                                            Imprimée
                                        </option>
                                        <option value="delivered" {{ $consularCard->status == 'delivered' ? 'selected' : '' }}>
                                            Livrée
                                        </option>
                                        <option value="expired" {{ $consularCard->status == 'expired' ? 'selected' : '' }}>
                                            Expirée
                                        </option>
                                        <option value="revoked" {{ $consularCard->status == 'revoked' ? 'selected' : '' }}>
                                            Révoquée
                                        </option>
                                    </select>
                                    <label for="status">Statut *</label>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Rejection Reason (shown only if status is rejected) -->
                            <div class="col-md-6" id="rejection_reason_container"
                                style="display: {{ $consularCard->status == 'rejected' ? 'block' : 'none' }};">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="rejection_reason" name="rejection_reason"
                                        class="form-control @error('rejection_reason') is-invalid @enderror"
                                        value="{{ old('rejection_reason', $consularCard->rejection_reason) }}"
                                        placeholder="Raison du rejet" />
                                    <label for="rejection_reason">Raison du rejet</label>
                                    @error('rejection_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="notes" name="notes"
                                        class="form-control @error('notes') is-invalid @enderror"
                                        placeholder="Notes ou commentaires"
                                        style="height: 100px;">{{ old('notes', $consularCard->notes) }}</textarea>
                                    <label for="notes">Notes</label>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Current Information Display -->
                            <div class="col-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Informations actuelles</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <small class="text-muted">Numéro de carte:</small>
                                                <p class="mb-1">{{ $consularCard->card_number ?? 'Non attribué' }}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted">Date de création:</small>
                                                <p class="mb-1">{{ $consularCard->created_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted">Dernière modification:</small>
                                                <p class="mb-1">{{ $consularCard->updated_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="mt-4 d-flex justify-content-between">
                            <div>
                                <a href="{{ route('consular-cards.show', $consularCard) }}"
                                    class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-1"></i>Annuler
                                </a>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                    <i class="mdi mdi-trash-can me-1"></i>Supprimer
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-check me-1"></i>Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="mdi mdi-alert-circle me-2"></i>Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer cette carte consulaire ?</p>
                    <p class="text-muted mb-0">Cette action est irréversible et supprimera définitivement :</p>
                    <ul class="text-muted">
                        <li>Toutes les informations de la carte</li>
                        <li>L'historique des modifications</li>
                        <li>Les données associées</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" onclick="deleteCard()">
                        <i class="mdi mdi-trash-can me-1"></i>Supprimer définitivement
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initialize Select2
                $('#citizen_id').select2({
                    placeholder: 'Rechercher un citoyen...',
                    allowClear: true
                });

                // Show/hide rejection reason based on status
                $('#status').change(function () {
                    const status = $(this).val();
                    const rejectionContainer = $('#rejection_reason_container');
                    const rejectionInput = $('#rejection_reason');

                    if (status === 'rejected') {
                        rejectionContainer.show();
                        rejectionInput.attr('required', true);
                    } else {
                        rejectionContainer.hide();
                        rejectionInput.attr('required', false);
                        rejectionInput.val('');
                    }
                });

                // Form validation
                $('#editCardForm').on('submit', function (e) {
                    const status = $('#status').val();
                    const rejectionReason = $('#rejection_reason').val();

                    if (status === 'rejected' && !rejectionReason.trim()) {
                        e.preventDefault();
                        alert('Veuillez indiquer la raison du rejet.');
                        $('#rejection_reason').focus();
                        return false;
                    }
                });
            });

            function confirmDelete() {
                const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
                modal.show();
            }

            function deleteCard() {
                fetch(`/consular-cards/{{ $consularCard->id }}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = '/consular-cards';
                        } else {
                            alert('Erreur lors de la suppression');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Erreur lors de la suppression');
                    });
            }
        </script>
    @endpush
@endsection
