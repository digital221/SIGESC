@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier l\'enregistrement ' . $record->record_number)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">
              <i class="bx bx-edit-alt me-2"></i>
              Modifier l'enregistrement {{ $record->record_number }}
            </h5>
            <small class="text-muted">{{ $record->type_display }} - Statut: {{ $record->status_display }}</small>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('civil-status.show', $record) }}" class="btn btn-outline-info">
              <i class="bx bx-show me-1"></i>
              Voir
            </a>
            <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary">
              <i class="bx bx-arrow-back me-1"></i>
              Retour à la liste
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Formulaire -->
  <form action="{{ route('civil-status.update', $record) }}" method="POST" id="civilStatusForm">
    @csrf
    @method('PUT')
    
    <div class="row">
      <!-- Informations principales -->
      <div class="col-md-8">
        <!-- Informations générales -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-info-circle me-2"></i>
              Informations générales
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Type d'enregistrement</label>
                <input type="text" class="form-control" value="{{ $record->type_display }}" disabled>
                <small class="text-muted">Le type ne peut pas être modifié après création</small>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Numéro d'enregistrement</label>
                <input type="text" class="form-control" value="{{ $record->record_number }}" disabled>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Citoyen lié (optionnel)</label>
                <select name="citizen_id" class="form-select" id="citizenSelect">
                  <option value="">Sélectionner un citoyen</option>
                  @foreach($citizens as $citizen)
                    <option value="{{ $citizen->id }}" 
                            data-card="{{ $citizen->consular_card_number ?? '' }}"
                            {{ $record->citizen_id == $citizen->id ? 'selected' : '' }}>
                      {{ $citizen->first_name }} {{ $citizen->last_name }}
                      @if($citizen->consular_card_number)
                        ({{ $citizen->consular_card_number }})
                      @endif
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Numéro de carte consulaire (optionnel)</label>
                <input type="text" name="consular_card_number" class="form-control" id="consularCardNumber" 
                       placeholder="Ex: SEN-2025-001" value="{{ old('consular_card_number', $record->consular_card_number) }}">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Date de l'événement <span class="text-danger">*</span></label>
                <input type="date" name="event_date" class="form-control" required 
                       value="{{ old('event_date', $record->event_date->format('Y-m-d')) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Lieu de l'événement <span class="text-danger">*</span></label>
                <input type="text" name="event_place" class="form-control" required placeholder="Ville, région" 
                       value="{{ old('event_place', $record->event_place) }}">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Pays <span class="text-danger">*</span></label>
                <input type="text" name="event_country" class="form-control" required 
                       value="{{ old('event_country', $record->event_country) }}">
              </div>
            </div>
          </div>
        </div>

        <!-- Informations du demandeur -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-user me-2"></i>
              Informations du demandeur
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Prénom <span class="text-danger">*</span></label>
                <input type="text" name="applicant_first_name" class="form-control" required 
                       value="{{ old('applicant_first_name', $record->applicant_first_name) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="applicant_last_name" class="form-control" required 
                       value="{{ old('applicant_last_name', $record->applicant_last_name) }}">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="applicant_email" class="form-control" 
                       value="{{ old('applicant_email', $record->applicant_email) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="applicant_phone" class="form-control" 
                       value="{{ old('applicant_phone', $record->applicant_phone) }}">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Adresse</label>
              <textarea name="applicant_address" class="form-control" rows="2" 
                        placeholder="Adresse complète du demandeur">{{ old('applicant_address', $record->applicant_address) }}</textarea>
            </div>
          </div>
        </div>

        <!-- Détails spécifiques selon le type -->
        <div class="card mb-4" id="specificDetails">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-detail me-2"></i>
              <span id="specificDetailsTitle">Détails de l'acte</span>
            </h6>
          </div>
          <div class="card-body" id="specificDetailsContent">
            <!-- Le contenu sera généré par JavaScript selon le type -->
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-md-4">
        <!-- Statut -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-info-circle me-2"></i>
              Statut de l'enregistrement
            </h6>
          </div>
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <span class="badge bg-label-{{ $record->status_color }} me-2">{{ $record->status_display }}</span>
              @if($record->status !== 'draft')
                <small class="text-muted">Modification limitée</small>
              @endif
            </div>
            
            @if($record->status !== 'draft')
              <div class="alert alert-warning">
                <i class="bx bx-info-circle me-1"></i>
                <small>Seuls certains champs peuvent être modifiés après soumission.</small>
              </div>
            @endif
          </div>
        </div>

        <!-- Livraison -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-package me-2"></i>
              Modalités de livraison
            </h6>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Méthode de livraison <span class="text-danger">*</span></label>
              <select name="delivery_method" class="form-select" required onchange="toggleDeliveryAddress(this.value)">
                <option value="pickup" {{ old('delivery_method', $record->delivery_method) === 'pickup' ? 'selected' : '' }}>Retrait au consulat</option>
                <option value="mail" {{ old('delivery_method', $record->delivery_method) === 'mail' ? 'selected' : '' }}>Envoi postal</option>
                <option value="diplomatic_bag" {{ old('delivery_method', $record->delivery_method) === 'diplomatic_bag' ? 'selected' : '' }}>Valise diplomatique</option>
              </select>
            </div>
            
            <div class="mb-3" id="deliveryAddressGroup" style="display: {{ in_array($record->delivery_method, ['mail', 'diplomatic_bag']) ? 'block' : 'none' }};">
              <label class="form-label">Adresse de livraison</label>
              <textarea name="delivery_address" class="form-control" rows="3" 
                        placeholder="Adresse complète pour l'envoi">{{ old('delivery_address', $record->delivery_address) }}</textarea>
            </div>
          </div>
        </div>

        <!-- Frais -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-money me-2"></i>
              Frais consulaires
            </h6>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Montant (€)</label>
              <input type="number" name="fees_amount" class="form-control" min="0" step="0.01" 
                     value="{{ old('fees_amount', $record->fees_amount) }}">
              <small class="text-muted">Laisser 0 si gratuit ou exonéré</small>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="card">
          <div class="card-body">
            <button type="submit" class="btn btn-primary w-100 mb-2">
              <i class="bx bx-save me-1"></i>
              Enregistrer les modifications
            </button>
            <a href="{{ route('civil-status.show', $record) }}" class="btn btn-outline-secondary w-100">
              <i class="bx bx-x me-1"></i>
              Annuler
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
// Auto-remplissage du numéro de carte consulaire
document.getElementById('citizenSelect').addEventListener('change', function() {
  const selectedOption = this.options[this.selectedIndex];
  const cardNumber = selectedOption.getAttribute('data-card');
  document.getElementById('consularCardNumber').value = cardNumber || '';
});

// Affichage conditionnel de l'adresse de livraison
function toggleDeliveryAddress(method) {
  const addressGroup = document.getElementById('deliveryAddressGroup');
  if (method === 'mail' || method === 'diplomatic_bag') {
    addressGroup.style.display = 'block';
    addressGroup.querySelector('textarea').required = true;
  } else {
    addressGroup.style.display = 'none';
    addressGroup.querySelector('textarea').required = false;
  }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
  const deliveryMethod = document.querySelector('select[name="delivery_method"]').value;
  toggleDeliveryAddress(deliveryMethod);
  updateFormFields('{{ $record->type }}');
});

// Mise à jour des champs selon le type
function updateFormFields(type) {
  const title = document.getElementById('specificDetailsTitle');
  const content = document.getElementById('specificDetailsContent');
  const existingDetails = @json($record->record_details ?? []);
  
  let html = '';
  
  switch(type) {
    case 'birth':
      title.textContent = 'Détails de la naissance';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Prénom de l'enfant <span class="text-danger">*</span></label>
            <input type="text" name="record_details[child_first_name]" class="form-control" required 
                   value="${existingDetails.child_first_name || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de l'enfant <span class="text-danger">*</span></label>
            <input type="text" name="record_details[child_last_name]" class="form-control" required 
                   value="${existingDetails.child_last_name || ''}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Sexe <span class="text-danger">*</span></label>
            <select name="record_details[child_gender]" class="form-select" required>
              <option value="">Sélectionner</option>
              <option value="M" ${existingDetails.child_gender === 'M' ? 'selected' : ''}>Masculin</option>
              <option value="F" ${existingDetails.child_gender === 'F' ? 'selected' : ''}>Féminin</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Heure de naissance</label>
            <input type="time" name="record_details[birth_time]" class="form-control" 
                   value="${existingDetails.birth_time || ''}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom du père</label>
            <input type="text" name="record_details[father_name]" class="form-control" 
                   value="${existingDetails.father_name || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de la mère</label>
            <input type="text" name="record_details[mother_name]" class="form-control" 
                   value="${existingDetails.mother_name || ''}">
          </div>
        </div>
      `;
      break;
      
    case 'marriage':
      title.textContent = 'Détails du mariage';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de l'époux <span class="text-danger">*</span></label>
            <input type="text" name="record_details[husband_name]" class="form-control" required 
                   value="${existingDetails.husband_name || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de l'épouse <span class="text-danger">*</span></label>
            <input type="text" name="record_details[wife_name]" class="form-control" required 
                   value="${existingDetails.wife_name || ''}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance époux</label>
            <input type="date" name="record_details[husband_birth_date]" class="form-control" 
                   value="${existingDetails.husband_birth_date || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance épouse</label>
            <input type="date" name="record_details[wife_birth_date]" class="form-control" 
                   value="${existingDetails.wife_birth_date || ''}">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Témoins</label>
          <textarea name="record_details[witnesses]" class="form-control" rows="2" 
                    placeholder="Noms des témoins">${existingDetails.witnesses || ''}</textarea>
        </div>
      `;
      break;
      
    case 'death':
      title.textContent = 'Détails du décès';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom du défunt <span class="text-danger">*</span></label>
            <input type="text" name="record_details[deceased_name]" class="form-control" required 
                   value="${existingDetails.deceased_name || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="record_details[birth_date]" class="form-control" 
                   value="${existingDetails.birth_date || ''}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Heure du décès</label>
            <input type="time" name="record_details[death_time]" class="form-control" 
                   value="${existingDetails.death_time || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Cause du décès</label>
            <input type="text" name="record_details[cause_of_death]" class="form-control" 
                   value="${existingDetails.cause_of_death || ''}">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nom du déclarant</label>
          <input type="text" name="record_details[declarant_name]" class="form-control" 
                 value="${existingDetails.declarant_name || ''}">
        </div>
      `;
      break;
      
    case 'transcription':
      title.textContent = 'Détails de la transcription';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Type d'acte à transcrire <span class="text-danger">*</span></label>
            <select name="record_details[original_type]" class="form-select" required>
              <option value="">Sélectionner</option>
              <option value="birth" ${existingDetails.original_type === 'birth' ? 'selected' : ''}>Acte de naissance</option>
              <option value="marriage" ${existingDetails.original_type === 'marriage' ? 'selected' : ''}>Acte de mariage</option>
              <option value="death" ${existingDetails.original_type === 'death' ? 'selected' : ''}>Acte de décès</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Pays d'origine <span class="text-danger">*</span></label>
            <input type="text" name="record_details[origin_country]" class="form-control" required 
                   value="${existingDetails.origin_country || ''}">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Numéro de l'acte original</label>
            <input type="text" name="record_details[original_number]" class="form-control" 
                   value="${existingDetails.original_number || ''}">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de l'acte original</label>
            <input type="date" name="record_details[original_date]" class="form-control" 
                   value="${existingDetails.original_date || ''}">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Autorité émettrice</label>
          <input type="text" name="record_details[issuing_authority]" class="form-control" 
                 value="${existingDetails.issuing_authority || ''}">
        </div>
      `;
      break;
  }
  
  content.innerHTML = html;
}
</script>
@endsection
