@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Demande #' . $visa->application_number . ' - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="py-3 mb-0">
      <span class="text-muted fw-light">SIGESC / Visas /</span> Modifier {{ $visa->application_number }}
    </h4>
    <div>
      <a href="{{ route('visas.show', $visa) }}" class="btn btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Retour
      </a>
    </div>
  </div>

  @if($visa->status === 'additional_docs_required')
    <div class="alert alert-warning mb-4">
      <i class="bx bx-info-circle me-2"></i>
      Cette demande nécessite des documents supplémentaires. Veuillez compléter les informations manquantes.
    </div>
  @endif

  <form action="{{ route('visas.update', $visa) }}" method="POST" id="visaEditForm">
    @csrf
    @method('PUT')
    
    <!-- Type de visa -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-file me-2"></i>Type de Visa</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="visa_type" class="form-label">Type de visa <span class="text-danger">*</span></label>
            <select class="form-select @error('visa_type') is-invalid @enderror" id="visa_type" name="visa_type" required>
              <option value="">Sélectionner le type</option>
              <option value="tourist" {{ old('visa_type', $visa->visa_type) == 'tourist' ? 'selected' : '' }}>Tourisme</option>
              <option value="business" {{ old('visa_type', $visa->visa_type) == 'business' ? 'selected' : '' }}>Affaires</option>
              <option value="family" {{ old('visa_type', $visa->visa_type) == 'family' ? 'selected' : '' }}>Visite familiale</option>
              <option value="student" {{ old('visa_type', $visa->visa_type) == 'student' ? 'selected' : '' }}>Études</option>
              <option value="work" {{ old('visa_type', $visa->visa_type) == 'work' ? 'selected' : '' }}>Travail</option>
              <option value="transit" {{ old('visa_type', $visa->visa_type) == 'transit' ? 'selected' : '' }}>Transit</option>
              <option value="medical" {{ old('visa_type', $visa->visa_type) == 'medical' ? 'selected' : '' }}>Médical</option>
              <option value="other" {{ old('visa_type', $visa->visa_type) == 'other' ? 'selected' : '' }}>Autre</option>
            </select>
            @error('visa_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="visa_category" class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select class="form-select @error('visa_category') is-invalid @enderror" id="visa_category" name="visa_category" required>
              <option value="">Sélectionner la catégorie</option>
              <option value="short_stay" {{ old('visa_category', $visa->visa_category) == 'short_stay' ? 'selected' : '' }}>Court séjour</option>
              <option value="long_stay" {{ old('visa_category', $visa->visa_category) == 'long_stay' ? 'selected' : '' }}>Long séjour</option>
              <option value="multiple_entry" {{ old('visa_category', $visa->visa_category) == 'multiple_entry' ? 'selected' : '' }}>Entrées multiples</option>
            </select>
            @error('visa_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="duration_days" class="form-label">Durée (jours)</label>
            <input type="number" class="form-control @error('duration_days') is-invalid @enderror" 
                   id="duration_days" name="duration_days" value="{{ old('duration_days', $visa->duration_days) }}" 
                   min="1" max="365" placeholder="Ex: 30">
            @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="intended_arrival_date" class="form-label">Date d'arrivée prévue <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('intended_arrival_date') is-invalid @enderror" 
                   id="intended_arrival_date" name="intended_arrival_date" 
                   value="{{ old('intended_arrival_date', $visa->intended_arrival_date?->format('Y-m-d')) }}" required>
            @error('intended_arrival_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="intended_departure_date" class="form-label">Date de départ prévue</label>
            <input type="date" class="form-control @error('intended_departure_date') is-invalid @enderror" 
                   id="intended_departure_date" name="intended_departure_date" 
                   value="{{ old('intended_departure_date', $visa->intended_departure_date?->format('Y-m-d')) }}">
            @error('intended_departure_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Informations du demandeur -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-user me-2"></i>Informations du Demandeur</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_first_name') is-invalid @enderror" 
                   id="applicant_first_name" name="applicant_first_name" 
                   value="{{ old('applicant_first_name', $visa->applicant_first_name) }}" required>
            @error('applicant_first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_last_name" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_last_name') is-invalid @enderror" 
                   id="applicant_last_name" name="applicant_last_name" 
                   value="{{ old('applicant_last_name', $visa->applicant_last_name) }}" required>
            @error('applicant_last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_maiden_name" class="form-label">Nom de jeune fille</label>
            <input type="text" class="form-control @error('applicant_maiden_name') is-invalid @enderror" 
                   id="applicant_maiden_name" name="applicant_maiden_name" 
                   value="{{ old('applicant_maiden_name', $visa->applicant_maiden_name) }}">
            @error('applicant_maiden_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="applicant_birth_date" class="form-label">Date de naissance <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_birth_date') is-invalid @enderror" 
                   id="applicant_birth_date" name="applicant_birth_date" 
                   value="{{ old('applicant_birth_date', $visa->applicant_birth_date?->format('Y-m-d')) }}" required>
            @error('applicant_birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_birth_place" class="form-label">Lieu de naissance <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_birth_place') is-invalid @enderror" 
                   id="applicant_birth_place" name="applicant_birth_place" 
                   value="{{ old('applicant_birth_place', $visa->applicant_birth_place) }}" required>
            @error('applicant_birth_place')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_nationality" class="form-label">Nationalité <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_nationality') is-invalid @enderror" 
                   id="applicant_nationality" name="applicant_nationality" 
                   value="{{ old('applicant_nationality', $visa->applicant_nationality) }}" required>
            @error('applicant_nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_gender" class="form-label">Genre <span class="text-danger">*</span></label>
            <select class="form-select @error('applicant_gender') is-invalid @enderror" id="applicant_gender" name="applicant_gender" required>
              <option value="">Sélectionner</option>
              <option value="M" {{ old('applicant_gender', $visa->applicant_gender) == 'M' ? 'selected' : '' }}>Masculin</option>
              <option value="F" {{ old('applicant_gender', $visa->applicant_gender) == 'F' ? 'selected' : '' }}>Féminin</option>
              <option value="Other" {{ old('applicant_gender', $visa->applicant_gender) == 'Other' ? 'selected' : '' }}>Autre</option>
            </select>
            @error('applicant_gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Informations passeport -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-id-card me-2"></i>Informations Passeport</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_passport_number" class="form-label">Numéro de passeport <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_passport_number') is-invalid @enderror" 
                   id="applicant_passport_number" name="applicant_passport_number" 
                   value="{{ old('applicant_passport_number', $visa->applicant_passport_number) }}" required>
            @error('applicant_passport_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_passport_issue_date" class="form-label">Date d'émission <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_passport_issue_date') is-invalid @enderror" 
                   id="applicant_passport_issue_date" name="applicant_passport_issue_date" 
                   value="{{ old('applicant_passport_issue_date', $visa->applicant_passport_issue_date?->format('Y-m-d')) }}" required>
            @error('applicant_passport_issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_passport_expiry_date" class="form-label">Date d'expiration <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_passport_expiry_date') is-invalid @enderror" 
                   id="applicant_passport_expiry_date" name="applicant_passport_expiry_date" 
                   value="{{ old('applicant_passport_expiry_date', $visa->applicant_passport_expiry_date?->format('Y-m-d')) }}" required>
            @error('applicant_passport_expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="applicant_passport_issuing_authority" class="form-label">Autorité d'émission <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_passport_issuing_authority') is-invalid @enderror" 
                   id="applicant_passport_issuing_authority" name="applicant_passport_issuing_authority" 
                   value="{{ old('applicant_passport_issuing_authority', $visa->applicant_passport_issuing_authority) }}" required>
            @error('applicant_passport_issuing_authority')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Coordonnées -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-map me-2"></i>Coordonnées</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="applicant_address" class="form-label">Adresse <span class="text-danger">*</span></label>
            <textarea class="form-control @error('applicant_address') is-invalid @enderror" 
                      id="applicant_address" name="applicant_address" rows="2" required>{{ old('applicant_address', $visa->applicant_address) }}</textarea>
            @error('applicant_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_city" class="form-label">Ville <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_city') is-invalid @enderror" 
                   id="applicant_city" name="applicant_city" 
                   value="{{ old('applicant_city', $visa->applicant_city) }}" required>
            @error('applicant_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_postal_code" class="form-label">Code postal</label>
            <input type="text" class="form-control @error('applicant_postal_code') is-invalid @enderror" 
                   id="applicant_postal_code" name="applicant_postal_code" 
                   value="{{ old('applicant_postal_code', $visa->applicant_postal_code) }}">
            @error('applicant_postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_country" class="form-label">Pays <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_country') is-invalid @enderror" 
                   id="applicant_country" name="applicant_country" 
                   value="{{ old('applicant_country', $visa->applicant_country) }}" required>
            @error('applicant_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="applicant_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
            <input type="tel" class="form-control @error('applicant_phone') is-invalid @enderror" 
                   id="applicant_phone" name="applicant_phone" 
                   value="{{ old('applicant_phone', $visa->applicant_phone) }}" required>
            @error('applicant_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="applicant_email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('applicant_email') is-invalid @enderror" 
                   id="applicant_email" name="applicant_email" 
                   value="{{ old('applicant_email', $visa->applicant_email) }}" required>
            @error('applicant_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Voyage -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-world me-2"></i>Détails du Voyage</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="travel_purpose" class="form-label">Objet du voyage <span class="text-danger">*</span></label>
            <textarea class="form-control @error('travel_purpose') is-invalid @enderror" 
                      id="travel_purpose" name="travel_purpose" rows="3" required 
                      placeholder="Décrivez l'objet de votre voyage...">{{ old('travel_purpose', $visa->travel_purpose) }}</textarea>
            @error('travel_purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="estimated_expenses" class="form-label">Dépenses estimées (€)</label>
            <input type="number" class="form-control @error('estimated_expenses') is-invalid @enderror" 
                   id="estimated_expenses" name="estimated_expenses" 
                   value="{{ old('estimated_expenses', $visa->estimated_expenses) }}" 
                   min="0" step="0.01">
            @error('estimated_expenses')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="citizen_id" class="form-label">Citoyen enregistré</label>
            <select class="form-select @error('citizen_id') is-invalid @enderror" id="citizen_id" name="citizen_id">
              <option value="">Sélectionner un citoyen</option>
              @foreach($citizens as $citizen)
                <option value="{{ $citizen->id }}" {{ old('citizen_id', $visa->citizen_id) == $citizen->id ? 'selected' : '' }}>
                  {{ $citizen->first_name }} {{ $citizen->last_name }}
                </option>
              @endforeach
            </select>
            @error('citizen_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Boutons d'action -->
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <a href="{{ route('visas.show', $visa) }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i> Annuler
          </a>
          <div>
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-save me-1"></i> Enregistrer les modifications
            </button>
            @if($visa->status === 'draft')
              <button type="submit" name="status" value="submitted" class="btn btn-success ms-2">
                <i class="bx bx-check me-1"></i> Soumettre la demande
              </button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  // Validation des dates
  $('#intended_arrival_date').on('change', function() {
    const arrivalDate = $(this).val();
    if (arrivalDate) {
      $('#intended_departure_date').attr('min', arrivalDate);
    }
  });
  
  // Auto-complétion des champs quand un citoyen est sélectionné
  $('#citizen_id').on('change', function() {
    const citizenId = $(this).val();
    if (citizenId) {
      // Ici on pourrait faire un appel AJAX pour récupérer les données du citoyen
    }
  });
});
</script>
@endpush
