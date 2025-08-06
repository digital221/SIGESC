@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Demande d\'Extrait')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/dropzone/dropzone.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/dropzone/dropzone.js'
])
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-lg me-3">
                            <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                <i class="mdi mdi-file-document-plus-outline mdi-36px text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="card-title text-white mb-1">Nouvelle Demande d'Extrait</h4>
                            <p class="card-text mb-0 opacity-75">
                                Demande d'extrait d'acte d'état civil - Service SIGESC
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading">
                <i class="mdi mdi-alert-circle-outline me-2"></i>Erreurs de validation
            </h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Information sur les tarifs -->
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="mdi mdi-information-outline me-2"></i>Tarifs des extraits
        </h6>
        <div class="row">
            <div class="col-md-4">
                <strong>Extrait simple :</strong> 2 000 FCFA
            </div>
            <div class="col-md-4">
                <strong>Copie intégrale :</strong> 3 000 FCFA
            </div>
            <div class="col-md-4">
                <strong>Traitement urgent :</strong> +50%
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.extracts.store') }}" enctype="multipart/form-data" id="extractForm">
        @csrf

        <!-- Section 1: Type de demande -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-outline me-2"></i>
                    Type de demande
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Type d'acte -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('document_type') is-invalid @enderror" 
                                    id="document_type" name="document_type" required>
                                <option value="">Sélectionner le type d'acte</option>
                                <option value="naissance" {{ old('document_type') == 'naissance' ? 'selected' : '' }}>Acte de naissance</option>
                                <option value="mariage" {{ old('document_type') == 'mariage' ? 'selected' : '' }}>Acte de mariage</option>
                                <option value="deces" {{ old('document_type') == 'deces' ? 'selected' : '' }}>Acte de décès</option>
                            </select>
                            <label for="document_type">Type d'acte *</label>
                            @error('document_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type d'extrait -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('extract_type') is-invalid @enderror" 
                                    id="extract_type" name="extract_type" required>
                                <option value="">Sélectionner le type d'extrait</option>
                                <option value="simple" {{ old('extract_type') == 'simple' ? 'selected' : '' }}>Extrait simple</option>
                                <option value="integral" {{ old('extract_type') == 'integral' ? 'selected' : '' }}>Copie intégrale</option>
                                <option value="multilingual" {{ old('extract_type') == 'multilingual' ? 'selected' : '' }}>Extrait multilingue</option>
                            </select>
                            <label for="extract_type">Type d'extrait *</label>
                            @error('extract_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nombre d'exemplaires -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" value="{{ old('quantity', 1) }}" 
                                   min="1" max="10" required>
                            <label for="quantity">Nombre d'exemplaires *</label>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Traitement urgent -->
                    <div class="col-md-6">
                        <div class="form-check form-switch mt-4">
                            <input class="form-check-input" type="checkbox" id="is_urgent" name="is_urgent" 
                                   {{ old('is_urgent') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_urgent">
                                <i class="mdi mdi-fire text-danger me-1"></i>
                                Traitement urgent (+50% du tarif)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Informations de la personne concernée -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-outline me-2"></i>
                    Personne concernée par l'acte
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('subject_first_name') is-invalid @enderror" 
                                   id="subject_first_name" name="subject_first_name" 
                                   value="{{ old('subject_first_name') }}" placeholder="Prénom(s)" required>
                            <label for="subject_first_name">Prénom(s) *</label>
                            @error('subject_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('subject_last_name') is-invalid @enderror" 
                                   id="subject_last_name" name="subject_last_name" 
                                   value="{{ old('subject_last_name') }}" placeholder="Nom" required>
                            <label for="subject_last_name">Nom *</label>
                            @error('subject_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance/événement -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control @error('subject_birth_date') is-invalid @enderror" 
                                   id="subject_birth_date" name="subject_birth_date" 
                                   value="{{ old('subject_birth_date') }}" required>
                            <label for="subject_birth_date">Date de naissance/événement *</label>
                            @error('subject_birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance/événement -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('subject_birth_place') is-invalid @enderror" 
                                   id="subject_birth_place" name="subject_birth_place" 
                                   value="{{ old('subject_birth_place') }}" placeholder="Lieu" required>
                            <label for="subject_birth_place">Lieu de naissance/événement *</label>
                            @error('subject_birth_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom du père -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                   id="father_name" name="father_name" 
                                   value="{{ old('father_name') }}" placeholder="Nom du père">
                            <label for="father_name">Nom du père</label>
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom de la mère -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                   id="mother_name" name="mother_name" 
                                   value="{{ old('mother_name') }}" placeholder="Nom de la mère">
                            <label for="mother_name">Nom de la mère</label>
                            @error('mother_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Informations du demandeur -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-circle-outline me-2"></i>
                    Informations du demandeur
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) demandeur -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('requester_first_name') is-invalid @enderror" 
                                   id="requester_first_name" name="requester_first_name" 
                                   value="{{ old('requester_first_name') }}" placeholder="Prénom(s)" required>
                            <label for="requester_first_name">Prénom(s) du demandeur *</label>
                            @error('requester_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom demandeur -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control @error('requester_last_name') is-invalid @enderror" 
                                   id="requester_last_name" name="requester_last_name" 
                                   value="{{ old('requester_last_name') }}" placeholder="Nom" required>
                            <label for="requester_last_name">Nom du demandeur *</label>
                            @error('requester_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Relation avec la personne concernée -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <select class="form-select @error('relationship') is-invalid @enderror" 
                                    id="relationship" name="relationship" required>
                                <option value="">Sélectionner la relation</option>
                                <option value="self" {{ old('relationship') == 'self' ? 'selected' : '' }}>Moi-même</option>
                                <option value="parent" {{ old('relationship') == 'parent' ? 'selected' : '' }}>Parent</option>
                                <option value="child" {{ old('relationship') == 'child' ? 'selected' : '' }}>Enfant</option>
                                <option value="spouse" {{ old('relationship') == 'spouse' ? 'selected' : '' }}>Conjoint(e)</option>
                                <option value="legal_representative" {{ old('relationship') == 'legal_representative' ? 'selected' : '' }}>Représentant légal</option>
                                <option value="other" {{ old('relationship') == 'other' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="relationship">Relation avec la personne *</label>
                            @error('relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="tel" class="form-control @error('requester_phone') is-invalid @enderror" 
                                   id="requester_phone" name="requester_phone" 
                                   value="{{ old('requester_phone') }}" placeholder="Téléphone" required>
                            <label for="requester_phone">Téléphone *</label>
                            @error('requester_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input type="email" class="form-control @error('requester_email') is-invalid @enderror" 
                                   id="requester_email" name="requester_email" 
                                   value="{{ old('requester_email') }}" placeholder="Email">
                            <label for="requester_email">Email</label>
                            @error('requester_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <textarea class="form-control @error('requester_address') is-invalid @enderror" 
                                      id="requester_address" name="requester_address" 
                                      placeholder="Adresse" style="height: 100px">{{ old('requester_address') }}</textarea>
                            <label for="requester_address">Adresse</label>
                            @error('requester_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Documents justificatifs -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-multiple-outline me-2"></i>
                    Documents justificatifs
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Pièce d'identité du demandeur -->
                    <div class="col-md-6">
                        <label class="form-label">Pièce d'identité du demandeur *</label>
                        <input type="file" class="form-control @error('requester_id') is-invalid @enderror" 
                               id="requester_id" name="requester_id" 
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Passeport, CNI, permis de conduire</small>
                        @error('requester_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Justificatif de relation -->
                    <div class="col-md-6">
                        <label class="form-label">Justificatif de relation</label>
                        <input type="file" class="form-control @error('relationship_proof') is-invalid @enderror" 
                               id="relationship_proof" name="relationship_proof" 
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Si vous n'êtes pas la personne concernée</small>
                        @error('relationship_proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Procuration -->
                    <div class="col-md-6">
                        <label class="form-label">Procuration</label>
                        <input type="file" class="form-control @error('power_of_attorney') is-invalid @enderror" 
                               id="power_of_attorney" name="power_of_attorney" 
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Si vous agissez pour le compte d'autrui</small>
                        @error('power_of_attorney')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Autres documents -->
                    <div class="col-md-6">
                        <label class="form-label">Autres documents</label>
                        <input type="file" class="form-control @error('other_documents') is-invalid @enderror" 
                               id="other_documents" name="other_documents[]" 
                               accept=".pdf,.jpg,.jpeg,.png" multiple>
                        <small class="text-muted">Documents complémentaires</small>
                        @error('other_documents')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 5: Récapitulatif et paiement -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-calculator me-2"></i>
                    Récapitulatif et coût
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div id="cost-breakdown">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Coût unitaire :</span>
                                <span id="unit-cost">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Quantité :</span>
                                <span id="quantity-display">1</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total :</span>
                                <span id="subtotal">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Traitement urgent :</span>
                                <span id="urgent-fee">0 FCFA</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total à payer :</strong>
                                <strong id="total-cost" class="text-primary">-</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating">
                            <select class="form-select @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">Mode de paiement</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Carte bancaire</option>
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Virement</option>
                                <option value="mobile" {{ old('payment_method') == 'mobile' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                            <label for="payment_method">Mode de paiement *</label>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Motif de la demande -->
                <div class="mt-3">
                    <div class="form-floating">
                        <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                  id="purpose" name="purpose" 
                                  placeholder="Motif de la demande" style="height: 80px">{{ old('purpose') }}</textarea>
                        <label for="purpose">Motif de la demande (optionnel)</label>
                        @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('civil-status.extracts.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary" id="save-draft">
                                    <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-info">
                                    <i class="mdi mdi-check me-2"></i>Enregistrer la demande
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pricing configuration
    const pricing = {
        simple: 2000,
        integral: 3000,
        multilingual: 4000
    };

    // Calculate cost function
    function calculateCost() {
        const extractType = document.getElementById('extract_type').value;
        const quantity = parseInt(document.getElementById('quantity').value) || 1;
        const isUrgent = document.getElementById('is_urgent').checked;

        if (!extractType) {
            document.getElementById('unit-cost').textContent = '-';
            document.getElementById('subtotal').textContent = '-';
            document.getElementById('total-cost').textContent = '-';
            return;
        }

        const unitCost = pricing[extractType] || 0;
        const subtotal = unitCost * quantity;
        const urgentFee = isUrgent ? subtotal * 0.5 : 0;
        const total = subtotal + urgentFee;

        document.getElementById('unit-cost').textContent = unitCost.toLocaleString() + ' FCFA';
        document.getElementById('quantity-display').textContent = quantity;
        document.getElementById('subtotal').textContent = subtotal.toLocaleString() + ' FCFA';
        document.getElementById('urgent-fee').textContent = urgentFee.toLocaleString() + ' FCFA';
        document.getElementById('total-cost').textContent = total.toLocaleString() + ' FCFA';
    }

    // Event listeners for cost calculation
    document.getElementById('extract_type').addEventListener('change', calculateCost);
    document.getElementById('quantity').addEventListener('input', calculateCost);
    document.getElementById('is_urgent').addEventListener('change', calculateCost);

    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('.form-select').select2({
            placeholder: 'Sélectionner une option',
            allowClear: true
        });
    }

    // Auto-save functionality
    const form = document.getElementById('extractForm');
    let autoSaveTimer;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            console.log('Auto-saving extract form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);

    // Save draft functionality
    document.getElementById('save-draft').addEventListener('click', function() {
        const formData = new FormData(form);
        formData.append('is_draft', '1');
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Brouillon sauvegardé avec succès');
            } else {
                alert('Erreur lors de la sauvegarde du brouillon');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la sauvegarde');
        });
    });

    // Initial cost calculation
    calculateCost();
});
</script>
@endsection
