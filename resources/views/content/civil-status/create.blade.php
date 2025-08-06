@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvelle Demande - État Civil')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- Header avec informations utilisateur -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="avatar avatar-lg me-3">
            <img src="{{ auth()->user()->avatar ?? asset('assets/img/avatars/1.png') }}" alt="Avatar" class="rounded-circle">
          </div>
          <div>
            <h5 class="mb-0">{{ auth()->user()->name }}</h5>
            <small class="text-muted">{{ auth()->user()->email }}</small>
            <div class="mt-1">
              <span class="badge bg-label-primary">{{ auth()->user()->roles->first()->name ?? 'Utilisateur' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Formulaire principal -->
    <div class="card">
      <div class="card-header">
        <h4 class="card-title mb-0">
          <i class="mdi mdi-certificate text-primary me-2"></i>
          Nouvelle Demande d'État Civil
        </h4>
        <p class="card-subtitle text-muted mb-0">Sélectionnez le type de service d'état civil souhaité</p>
      </div>
      <div class="card-body">
        
        <!-- Section 1: Type de Service -->
        <div class="row g-3 mb-4">
          <div class="col-12">
            <h6 class="text-primary mb-3">
              <i class="mdi mdi-format-list-bulleted me-1"></i>
              Type de Service
            </h6>
          </div>
          
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <select class="form-select @error('service_type') is-invalid @enderror" id="service_type" name="service_type" required>
                <option value="">Choisir un service</option>
                <option value="births">Acte de Naissance</option>
                <option value="marriages">Acte de Mariage</option>
                <option value="deaths">Acte de Décès</option>
                <option value="recognitions">Reconnaissance</option>
                <option value="corrections">Correction d'Acte</option>
                <option value="late-declarations">Déclaration Tardive</option>
                <option value="transcriptions">Transcription</option>
                <option value="extracts">Extrait d'Acte</option>
              </select>
              <label for="service_type">Type de Service *</label>
            </div>
            @error('service_type')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <select class="form-select @error('urgency') is-invalid @enderror" id="urgency" name="urgency">
                <option value="normal">Normal (5-7 jours)</option>
                <option value="urgent">Urgent (2-3 jours)</option>
                <option value="express">Express (24h)</option>
              </select>
              <label for="urgency">Niveau d'Urgence</label>
            </div>
            @error('urgency')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Section 2: Informations Demandeur -->
        <div class="row g-3 mb-4">
          <div class="col-12">
            <h6 class="text-primary mb-3">
              <i class="mdi mdi-account me-1"></i>
              Informations du Demandeur
            </h6>
          </div>
          
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <input type="text" class="form-control @error('requester_first_name') is-invalid @enderror" 
                     id="requester_first_name" name="requester_first_name" 
                     value="{{ old('requester_first_name') }}" required>
              <label for="requester_first_name">Prénom *</label>
            </div>
            @error('requester_first_name')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <input type="text" class="form-control @error('requester_last_name') is-invalid @enderror" 
                     id="requester_last_name" name="requester_last_name" 
                     value="{{ old('requester_last_name') }}" required>
              <label for="requester_last_name">Nom de Famille *</label>
            </div>
            @error('requester_last_name')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <input type="email" class="form-control @error('requester_email') is-invalid @enderror" 
                     id="requester_email" name="requester_email" 
                     value="{{ old('requester_email') }}" required>
              <label for="requester_email">Email *</label>
            </div>
            @error('requester_email')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <input type="tel" class="form-control @error('requester_phone') is-invalid @enderror" 
                     id="requester_phone" name="requester_phone" 
                     value="{{ old('requester_phone') }}">
              <label for="requester_phone">Téléphone</label>
            </div>
            @error('requester_phone')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Section 3: Relation avec la Personne Concernée -->
        <div class="row g-3 mb-4">
          <div class="col-12">
            <h6 class="text-primary mb-3">
              <i class="mdi mdi-account-group me-1"></i>
              Relation avec la Personne Concernée
            </h6>
          </div>
          
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
              <select class="form-select @error('relationship') is-invalid @enderror" id="relationship" name="relationship" required>
                <option value="">Choisir la relation</option>
                <option value="self">Moi-même</option>
                <option value="parent">Parent</option>
                <option value="child">Enfant</option>
                <option value="spouse">Conjoint(e)</option>
                <option value="sibling">Frère/Sœur</option>
                <option value="grandparent">Grand-parent</option>
                <option value="grandchild">Petit-enfant</option>
                <option value="legal_representative">Représentant légal</option>
                <option value="other">Autre</option>
              </select>
              <label for="relationship">Relation *</label>
            </div>
            @error('relationship')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6" id="other_relationship_div" style="display: none;">
            <div class="form-floating form-floating-outline">
              <input type="text" class="form-control @error('other_relationship') is-invalid @enderror" 
                     id="other_relationship" name="other_relationship" 
                     value="{{ old('other_relationship') }}">
              <label for="other_relationship">Préciser la relation</label>
            </div>
            @error('other_relationship')
              <div class="form-text text-danger">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Informations importantes -->
        <div class="alert alert-info">
          <div class="d-flex align-items-start">
            <i class="mdi mdi-information-outline me-2 mt-1"></i>
            <div>
              <h6 class="alert-heading mb-1">Informations importantes</h6>
              <p class="mb-0">Après avoir sélectionné le type de service, vous serez redirigé vers le formulaire spécialisé correspondant. Assurez-vous d'avoir tous les documents requis avant de continuer.</p>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-between align-items-center mt-4">
          <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>Retour au Dashboard
          </a>
          <button type="button" id="continueBtn" class="btn btn-primary" disabled>
            <i class="mdi mdi-arrow-right me-1"></i>Continuer
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceTypeSelect = document.getElementById('service_type');
    const relationshipSelect = document.getElementById('relationship');
    const otherRelationshipDiv = document.getElementById('other_relationship_div');
    const continueBtn = document.getElementById('continueBtn');

    // Gestion de l'affichage du champ "Autre relation"
    relationshipSelect.addEventListener('change', function() {
        if (this.value === 'other') {
            otherRelationshipDiv.style.display = 'block';
        } else {
            otherRelationshipDiv.style.display = 'none';
        }
        checkFormValidity();
    });

    // Vérification de la validité du formulaire
    function checkFormValidity() {
        const serviceType = serviceTypeSelect.value;
        const relationship = relationshipSelect.value;
        
        if (serviceType && relationship) {
            continueBtn.disabled = false;
        } else {
            continueBtn.disabled = true;
        }
    }

    serviceTypeSelect.addEventListener('change', checkFormValidity);
    relationshipSelect.addEventListener('change', checkFormValidity);

    // Redirection vers le formulaire spécialisé
    continueBtn.addEventListener('click', function() {
        const serviceType = serviceTypeSelect.value;
        if (serviceType) {
            // Construire l'URL vers le formulaire spécialisé
            const url = `{{ route('civil-status.index') }}/${serviceType}/create`;
            
            // Collecter les données du formulaire pour les passer en paramètres
            const params = new URLSearchParams({
                requester_first_name: document.getElementById('requester_first_name').value,
                requester_last_name: document.getElementById('requester_last_name').value,
                requester_email: document.getElementById('requester_email').value,
                requester_phone: document.getElementById('requester_phone').value,
                relationship: relationshipSelect.value,
                other_relationship: document.getElementById('other_relationship').value,
                urgency: document.getElementById('urgency').value
            });
            
            window.location.href = `${url}?${params.toString()}`;
        }
    });

    // Auto-save functionality
    const formInputs = document.querySelectorAll('input, select');
    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            const formData = {};
            formInputs.forEach(inp => {
                formData[inp.name] = inp.value;
            });
            localStorage.setItem('civil_status_form_data', JSON.stringify(formData));
        });
    });

    // Restore form data
    const savedData = localStorage.getItem('civil_status_form_data');
    if (savedData) {
        const formData = JSON.parse(savedData);
        Object.keys(formData).forEach(key => {
            const input = document.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = formData[key];
                if (input.type === 'select-one') {
                    input.dispatchEvent(new Event('change'));
                }
            }
        });
        checkFormValidity();
    }
});
</script>
@endsection
