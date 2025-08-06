@extends('layouts/contentNavbarLayout')

@section('title', __('Modifier la Légalisation'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
          <i class="bx bx-edit-alt me-2"></i>{{ __('Modifier la Légalisation') }}
          <span class="badge bg-primary ms-2">{{ $legalization->application_number }}</span>
        </h5>
        <div>
          <a href="{{ route('legalizations.show', $legalization) }}" class="btn btn-outline-info btn-sm">
            <i class="bx bx-show me-1"></i>{{ __('Voir Détails') }}
          </a>
          <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Retour') }}
          </a>
        </div>
      </div>

      <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
          <h6 class="alert-heading mb-1">{{ __('Erreurs de validation') }}</h6>
          <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <form action="{{ route('legalizations.update', $legalization) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <!-- Statut et Informations Générales -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="card border-start border-info border-3">
                <div class="card-body">
                  <h6 class="card-title text-info">
                    <i class="bx bx-info-circle me-2"></i>{{ __('Informations Générales') }}
                  </h6>
                  <div class="row">
                    <div class="col-12 mb-3">
                      <label class="form-label">{{ __('Statut Actuel') }}</label>
                      <div>
                        <span class="badge bg-{{ $legalization->status_color }} fs-6">
                          {{ $legalization->status_display }}
                        </span>
                      </div>
                    </div>
                    <div class="col-12 mb-3">
                      <label class="form-label">{{ __('Date de Création') }}</label>
                      <input type="text" class="form-control" value="{{ $legalization->created_at->format('d/m/Y H:i') }}" readonly>
                    </div>
                    <div class="col-12">
                      <label class="form-label">{{ __('Dernière Mise à Jour') }}</label>
                      <input type="text" class="form-control" value="{{ $legalization->updated_at->format('d/m/Y H:i') }}" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border-start border-warning border-3">
                <div class="card-body">
                  <h6 class="card-title text-warning">
                    <i class="bx bx-time me-2"></i>{{ __('Urgence et Priorité') }}
                  </h6>
                  <div class="row">
                    <div class="col-12 mb-3">
                      <label class="form-label" for="is_urgent">{{ __('Demande Urgente') }}</label>
                      <select class="form-select" id="is_urgent" name="is_urgent" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                        <option value="0" {{ !$legalization->is_urgent ? 'selected' : '' }}>{{ __('Non') }}</option>
                        <option value="1" {{ $legalization->is_urgent ? 'selected' : '' }}>{{ __('Oui') }}</option>
                      </select>
                    </div>
                    <div class="col-12 mb-3" id="urgency_reason_group" style="{{ !$legalization->is_urgent ? 'display: none;' : '' }}">
                      <label class="form-label" for="urgency_reason">{{ __('Motif d\'Urgence') }}</label>
                      <textarea class="form-control" id="urgency_reason" name="urgency_reason" rows="2" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('urgency_reason', $legalization->urgency_reason) }}</textarea>
                    </div>
                    <div class="col-12">
                      <label class="form-label" for="expected_completion_date">{{ __('Date d\'Achèvement Prévue') }}</label>
                      <input type="text" class="form-control flatpickr-date" id="expected_completion_date" name="expected_completion_date" value="{{ old('expected_completion_date', $legalization->expected_completion_date?->format('Y-m-d')) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Informations du Demandeur -->
          <div class="card mb-4">
            <div class="card-header">
              <h6 class="mb-0">
                <i class="bx bx-user me-2"></i>{{ __('Informations du Demandeur') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="applicant_name">{{ __('Nom Complet') }}</label>
                  <input type="text" class="form-control" id="applicant_name" name="applicant_name" value="{{ old('applicant_name', $legalization->applicant_name) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="applicant_email">{{ __('Email') }}</label>
                  <input type="email" class="form-control" id="applicant_email" name="applicant_email" value="{{ old('applicant_email', $legalization->applicant_email) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="applicant_phone">{{ __('Téléphone') }}</label>
                  <input type="text" class="form-control" id="applicant_phone" name="applicant_phone" value="{{ old('applicant_phone', $legalization->applicant_phone) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="applicant_nationality">{{ __('Nationalité') }}</label>
                  <input type="text" class="form-control" id="applicant_nationality" name="applicant_nationality" value="{{ old('applicant_nationality', $legalization->applicant_nationality) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label" for="applicant_address">{{ __('Adresse Complète') }}</label>
                  <textarea class="form-control" id="applicant_address" name="applicant_address" rows="2" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('applicant_address', $legalization->applicant_address) }}</textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Détails du Document -->
          <div class="card mb-4">
            <div class="card-header">
              <h6 class="mb-0">
                <i class="bx bx-file me-2"></i>{{ __('Détails du Document') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="legalization_type">{{ __('Type de Légalisation') }}</label>
                  <select class="form-select" id="legalization_type" name="legalization_type" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="">{{ __('Sélectionner le type') }}</option>
                    <option value="birth_certificate" {{ old('legalization_type', $legalization->legalization_type) == 'birth_certificate' ? 'selected' : '' }}>{{ __('Acte de Naissance') }}</option>
                    <option value="marriage_certificate" {{ old('legalization_type', $legalization->legalization_type) == 'marriage_certificate' ? 'selected' : '' }}>{{ __('Acte de Mariage') }}</option>
                    <option value="death_certificate" {{ old('legalization_type', $legalization->legalization_type) == 'death_certificate' ? 'selected' : '' }}>{{ __('Acte de Décès') }}</option>
                    <option value="diploma" {{ old('legalization_type', $legalization->legalization_type) == 'diploma' ? 'selected' : '' }}>{{ __('Diplôme') }}</option>
                    <option value="power_of_attorney" {{ old('legalization_type', $legalization->legalization_type) == 'power_of_attorney' ? 'selected' : '' }}>{{ __('Procuration') }}</option>
                    <option value="commercial_document" {{ old('legalization_type', $legalization->legalization_type) == 'commercial_document' ? 'selected' : '' }}>{{ __('Document Commercial') }}</option>
                    <option value="other" {{ old('legalization_type', $legalization->legalization_type) == 'other' ? 'selected' : '' }}>{{ __('Autre') }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="document_category">{{ __('Catégorie') }}</label>
                  <select class="form-select" id="document_category" name="document_category" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="">{{ __('Sélectionner la catégorie') }}</option>
                    <option value="civil_status" {{ old('document_category', $legalization->document_category) == 'civil_status' ? 'selected' : '' }}>{{ __('État Civil') }}</option>
                    <option value="educational" {{ old('document_category', $legalization->document_category) == 'educational' ? 'selected' : '' }}>{{ __('Éducation') }}</option>
                    <option value="legal" {{ old('document_category', $legalization->document_category) == 'legal' ? 'selected' : '' }}>{{ __('Juridique') }}</option>
                    <option value="commercial" {{ old('document_category', $legalization->document_category) == 'commercial' ? 'selected' : '' }}>{{ __('Commercial') }}</option>
                    <option value="medical" {{ old('document_category', $legalization->document_category) == 'medical' ? 'selected' : '' }}>{{ __('Médical') }}</option>
                    <option value="other" {{ old('document_category', $legalization->document_category) == 'other' ? 'selected' : '' }}>{{ __('Autre') }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="destination_country">{{ __('Pays de Destination') }}</label>
                  <input type="text" class="form-control" id="destination_country" name="destination_country" value="{{ old('destination_country', $legalization->destination_country) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="document_language">{{ __('Langue du Document') }}</label>
                  <select class="form-select" id="document_language" name="document_language" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="">{{ __('Sélectionner la langue') }}</option>
                    <option value="french" {{ old('document_language', $legalization->document_language) == 'french' ? 'selected' : '' }}>{{ __('Français') }}</option>
                    <option value="english" {{ old('document_language', $legalization->document_language) == 'english' ? 'selected' : '' }}>{{ __('Anglais') }}</option>
                    <option value="arabic" {{ old('document_language', $legalization->document_language) == 'arabic' ? 'selected' : '' }}>{{ __('Arabe') }}</option>
                    <option value="spanish" {{ old('document_language', $legalization->document_language) == 'spanish' ? 'selected' : '' }}>{{ __('Espagnol') }}</option>
                    <option value="other" {{ old('document_language', $legalization->document_language) == 'other' ? 'selected' : '' }}>{{ __('Autre') }}</option>
                  </select>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label" for="document_description">{{ __('Description du Document') }}</label>
                  <textarea class="form-control" id="document_description" name="document_description" rows="3" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('document_description', $legalization->document_description) }}</textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Informations Financières -->
          <div class="card mb-4">
            <div class="card-header">
              <h6 class="mb-0">
                <i class="bx bx-euro me-2"></i>{{ __('Informations Financières') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label" for="base_fee">{{ __('Frais de Base') }} (€)</label>
                  <input type="number" step="0.01" class="form-control" id="base_fee" name="base_fee" value="{{ old('base_fee', $legalization->base_fee) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label" for="urgency_fee">{{ __('Frais d\'Urgence') }} (€)</label>
                  <input type="number" step="0.01" class="form-control" id="urgency_fee" name="urgency_fee" value="{{ old('urgency_fee', $legalization->urgency_fee) }}" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label" for="total_amount">{{ __('Montant Total') }} (€)</label>
                  <input type="number" step="0.01" class="form-control bg-light" id="total_amount" name="total_amount" value="{{ old('total_amount', $legalization->total_amount) }}" readonly>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="payment_status">{{ __('Statut de Paiement') }}</label>
                  <select class="form-select" id="payment_status" name="payment_status" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="pending" {{ old('payment_status', $legalization->payment_status) == 'pending' ? 'selected' : '' }}>{{ __('En Attente') }}</option>
                    <option value="paid" {{ old('payment_status', $legalization->payment_status) == 'paid' ? 'selected' : '' }}>{{ __('Payé') }}</option>
                    <option value="refunded" {{ old('payment_status', $legalization->payment_status) == 'refunded' ? 'selected' : '' }}>{{ __('Remboursé') }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="payment_method">{{ __('Méthode de Paiement') }}</label>
                  <select class="form-select" id="payment_method" name="payment_method" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="">{{ __('Sélectionner la méthode') }}</option>
                    <option value="cash" {{ old('payment_method', $legalization->payment_method) == 'cash' ? 'selected' : '' }}>{{ __('Espèces') }}</option>
                    <option value="card" {{ old('payment_method', $legalization->payment_method) == 'card' ? 'selected' : '' }}>{{ __('Carte Bancaire') }}</option>
                    <option value="bank_transfer" {{ old('payment_method', $legalization->payment_method) == 'bank_transfer' ? 'selected' : '' }}>{{ __('Virement Bancaire') }}</option>
                    <option value="check" {{ old('payment_method', $legalization->payment_method) == 'check' ? 'selected' : '' }}>{{ __('Chèque') }}</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Notes et Observations -->
          <div class="card mb-4">
            <div class="card-header">
              <h6 class="mb-0">
                <i class="bx bx-note me-2"></i>{{ __('Notes et Observations') }}
              </h6>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label" for="internal_notes">{{ __('Notes Internes') }}</label>
                  <textarea class="form-control" id="internal_notes" name="internal_notes" rows="3" {{ in_array($legalization->status, ['completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('internal_notes', $legalization->internal_notes) }}</textarea>
                  <small class="form-text text-muted">{{ __('Ces notes ne sont visibles que par le personnel consulaire') }}</small>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label" for="rejection_reason">{{ __('Motif de Rejet') }}</label>
                  <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="2" {{ $legalization->status != 'rejected' ? 'readonly' : '' }}>{{ old('rejection_reason', $legalization->rejection_reason) }}</textarea>
                  <small class="form-text text-muted">{{ __('À remplir uniquement en cas de rejet') }}</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Boutons d'Action -->
          <div class="row">
            <div class="col-12">
              <div class="d-flex justify-content-between">
                <div>
                  <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>{{ __('Annuler') }}
                  </a>
                </div>
                <div>
                  @if(!in_array($legalization->status, ['completed', 'cancelled']))
                  <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>{{ __('Enregistrer les Modifications') }}
                  </button>
                  @endif
                  <a href="{{ route('legalizations.show', $legalization) }}" class="btn btn-info">
                    <i class="bx bx-show me-1"></i>{{ __('Voir Détails') }}
                  </a>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser Flatpickr pour les dates
    if (document.querySelector('.flatpickr-date')) {
        flatpickr('.flatpickr-date', {
            dateFormat: 'Y-m-d',
            locale: 'fr'
        });
    }

    // Initialiser Select2
    if (document.querySelector('.select2')) {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    }

    // Gestion de l'urgence
    const isUrgentSelect = document.getElementById('is_urgent');
    const urgencyReasonGroup = document.getElementById('urgency_reason_group');
    
    if (isUrgentSelect) {
        isUrgentSelect.addEventListener('change', function() {
            if (this.value == '1') {
                urgencyReasonGroup.style.display = 'block';
                document.getElementById('urgency_reason').required = true;
            } else {
                urgencyReasonGroup.style.display = 'none';
                document.getElementById('urgency_reason').required = false;
                document.getElementById('urgency_reason').value = '';
            }
        });
    }

    // Calcul automatique du montant total
    const baseFeeInput = document.getElementById('base_fee');
    const urgencyFeeInput = document.getElementById('urgency_fee');
    const totalAmountInput = document.getElementById('total_amount');

    function calculateTotal() {
        const baseFee = parseFloat(baseFeeInput.value) || 0;
        const urgencyFee = parseFloat(urgencyFeeInput.value) || 0;
        const total = baseFee + urgencyFee;
        totalAmountInput.value = total.toFixed(2);
    }

    if (baseFeeInput && urgencyFeeInput) {
        baseFeeInput.addEventListener('input', calculateTotal);
        urgencyFeeInput.addEventListener('input', calculateTotal);
        
        // Calcul initial
        calculateTotal();
    }

    // Validation du formulaire
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    title: '{{ __("Erreur de validation") }}',
                    text: '{{ __("Veuillez remplir tous les champs obligatoires") }}',
                    icon: 'error',
                    confirmButtonText: '{{ __("OK") }}'
                });
            }
        });
    }
});
</script>
@endsection
