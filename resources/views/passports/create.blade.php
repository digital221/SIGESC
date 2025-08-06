@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvelle Demande - Passeports & Cartes d\'Identité - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête avec indicateur de progression -->
  <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h4 class="mb-1 text-white">
            <i class="mdi mdi-passport me-2"></i>
            Nouvelle Demande de Passeport / Carte d'Identité
          </h4>
          <p class="mb-0 opacity-75">Formulaire de demande avec signature électronique et upload de documents</p>
        </div>
        <div class="text-end">
          <div class="d-flex align-items-center mb-2">
            <span class="badge bg-white text-primary me-2" id="progress-badge">Étape 1/5</span>
            <button type="button" class="btn btn-sm btn-outline-light" id="help-toggle">
              <i class="mdi mdi-help-circle-outline"></i> Aide
            </button>
          </div>
          <div class="progress" style="height: 6px; background: rgba(255,255,255,0.2);">
            <div class="progress-bar bg-white" id="main-progress" style="width: 0%"></div>
          </div>
          <small class="opacity-75" id="progress-text">0% complété</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Aide contextuelle -->
  <div class="card mb-4" id="help-section" style="display: none;">
    <div class="card-body bg-light">
      <div class="d-flex align-items-start">
        <i class="mdi mdi-information-outline text-info me-2" style="font-size: 1.5rem;"></i>
        <div>
          <h6 class="mb-2">Instructions pour la demande de passeport/carte d'identité</h6>
          <ul class="mb-0 small">
            <li><strong>Étape 1 :</strong> Sélectionnez le type de document et le type de demande</li>
            <li><strong>Étape 2 :</strong> Recherchez et sélectionnez le citoyen demandeur</li>
            <li><strong>Étape 3 :</strong> Remplissez les informations spécifiques</li>
            <li><strong>Étape 4 :</strong> Uploadez les documents requis</li>
            <li><strong>Étape 5 :</strong> Signez électroniquement le formulaire</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <form id="passportForm" action="{{ route('passports.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <!-- Étape 1: Type de document -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-numeric-1-circle text-primary me-2"></i>
        Type de Document et Demande
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="document_type" class="form-label">Type de document <span class="text-danger">*</span></label>
            <select class="form-select" id="document_type" name="document_type" required>
              <option value="">Sélectionnez le type</option>
              <option value="passport">Passeport</option>
              <option value="national_id">Carte d'identité nationale</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label for="request_type" class="form-label">Type de demande <span class="text-danger">*</span></label>
            <select class="form-select" id="request_type" name="request_type" required>
              <option value="">Sélectionnez le type</option>
              <option value="new">Nouveau document</option>
              <option value="renewal">Renouvellement</option>
              <option value="replacement">Remplacement (perte/vol)</option>
              <option value="correction">Correction d'erreur</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_urgent" name="is_urgent" value="1">
              <label class="form-check-label" for="is_urgent">
                <i class="mdi mdi-clock-fast text-warning"></i> Demande urgente (+30€)
              </label>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="alert alert-info mb-0" id="fee-info">
              <strong>Frais calculés :</strong> <span id="calculated-fee">0€</span>
              <br><small>Délai : <span id="processing-time">-</span></small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Étape 2: Citoyen -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-numeric-2-circle text-primary me-2"></i>
        Informations du Demandeur
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-8 mb-3">
            <label for="citizen_search" class="form-label">Rechercher un citoyen <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="citizen_search" placeholder="Nom, téléphone ou email...">
            <div id="search-results" class="mt-2" style="display: none;"></div>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Citoyen sélectionné</label>
            <div id="selected-citizen" class="border rounded p-3 bg-light">
              <p class="text-muted mb-0">Aucun citoyen sélectionné</p>
            </div>
            <input type="hidden" id="citizen_id" name="citizen_id">
          </div>
        </div>
      </div>
    </div>

    <!-- Étape 3: Informations spécifiques -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-numeric-3-circle text-primary me-2"></i>
        Informations Spécifiques
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="previous_document_number" class="form-label">Numéro du document précédent</label>
            <input type="text" class="form-control" id="previous_document_number" name="previous_document_number">
          </div>
          <div class="col-md-6 mb-3">
            <label for="previous_document_expiry" class="form-label">Date d'expiration précédente</label>
            <input type="date" class="form-control" id="previous_document_expiry" name="previous_document_expiry">
          </div>
        </div>
        <div class="mb-3">
          <label for="reason_for_request" class="form-label">Motif de la demande</label>
          <textarea class="form-control" id="reason_for_request" name="reason_for_request" rows="3"></textarea>
        </div>
      </div>
    </div>

    <!-- Étape 4: Documents -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-numeric-4-circle text-primary me-2"></i>
        Documents Requis
      </h5>
      <div class="card-body">
        <div class="border-dashed border-2 border-primary rounded p-4 text-center mb-4" id="drop-zone">
          <i class="mdi mdi-cloud-upload text-primary" style="font-size: 3rem;"></i>
          <h6 class="mt-2 mb-1">Glissez vos fichiers ici</h6>
          <p class="text-muted mb-2">PDF, JPG, PNG, DOC - Max 10MB</p>
          <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;">
          <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('documents').click()">
            <i class="mdi mdi-file-plus me-1"></i> Sélectionner
          </button>
        </div>
        <div id="uploaded-files"></div>
      </div>
    </div>

    <!-- Étape 5: Signature -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-numeric-5-circle text-primary me-2"></i>
        Signature Électronique
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-8 mb-3">
            <label class="form-label">Signature <span class="text-danger">*</span></label>
            <div class="border rounded bg-light">
              <canvas id="signature-pad" width="600" height="200"></canvas>
            </div>
            <div class="mt-2">
              <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-signature">
                <i class="mdi mdi-eraser me-1"></i> Effacer
              </button>
            </div>
            <input type="hidden" id="signature_data" name="signature_data">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Aperçu</label>
            <div class="border rounded p-3 bg-light" id="signature-preview" style="min-height: 120px;">
              <p class="text-muted text-center mb-0">Aucune signature</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Soumission -->
    <div class="card mb-4">
      <div class="card-body text-center">
        <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
          <i class="mdi mdi-arrow-left me-1"></i> Retour
        </button>
        <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
          <i class="mdi mdi-send me-1"></i> Soumettre
        </button>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
let signaturePad;
let selectedCitizen = null;

document.addEventListener('DOMContentLoaded', function() {
  initSignaturePad();
  initEventListeners();
  updateProgress();
});

function initSignaturePad() {
  const canvas = document.getElementById('signature-pad');
  if (canvas) {
    signaturePad = new SignaturePad(canvas);
    signaturePad.addEventListener('endStroke', updateProgress);
  }
}

function initEventListeners() {
  // Toggle aide
  document.getElementById('help-toggle')?.addEventListener('click', function() {
    const helpSection = document.getElementById('help-section');
    helpSection.style.display = helpSection.style.display === 'none' ? 'block' : 'none';
  });

  // Calcul des frais
  ['document_type', 'request_type', 'is_urgent'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', calculateFees);
  });

  // Recherche citoyen
  let searchTimeout;
  document.getElementById('citizen_search')?.addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchCitizens(e.target.value), 300);
  });

  // Signature
  document.getElementById('clear-signature')?.addEventListener('click', function() {
    signaturePad?.clear();
    updateProgress();
  });

  // Upload
  document.getElementById('documents')?.addEventListener('change', function(e) {
    handleFileUpload(e.target.files);
  });

  // Progress
  document.getElementById('passportForm')?.addEventListener('input', updateProgress);
}

function calculateFees() {
  const documentType = document.getElementById('document_type')?.value;
  const requestType = document.getElementById('request_type')?.value;
  const isUrgent = document.getElementById('is_urgent')?.checked;

  let baseFee = 0;
  let processingTime = '';

  if (documentType === 'passport') {
    switch (requestType) {
      case 'new':
      case 'renewal':
        baseFee = 75;
        processingTime = '10-15 jours';
        break;
      case 'replacement':
        baseFee = 85;
        processingTime = '15-20 jours';
        break;
      case 'correction':
        baseFee = 50;
        processingTime = '5-10 jours';
        break;
    }
  } else if (documentType === 'national_id') {
    switch (requestType) {
      case 'new':
      case 'renewal':
        baseFee = 25;
        processingTime = '5-10 jours';
        break;
      case 'replacement':
        baseFee = 35;
        processingTime = '10-15 jours';
        break;
      case 'correction':
        baseFee = 20;
        processingTime = '3-7 jours';
        break;
    }
  }

  const totalFee = baseFee + (isUrgent ? 30 : 0);
  
  document.getElementById('calculated-fee').textContent = `${totalFee}€`;
  document.getElementById('processing-time').textContent = processingTime;
  
  updateProgress();
}

async function searchCitizens(query) {
  if (query.length < 2) return;

  try {
    const response = await fetch(`/api/citizens/search?q=${encodeURIComponent(query)}`);
    const citizens = await response.json();
    displaySearchResults(citizens);
  } catch (error) {
    console.error('Erreur de recherche:', error);
  }
}

function displaySearchResults(citizens) {
  const resultsDiv = document.getElementById('search-results');
  
  if (citizens.length === 0) {
    resultsDiv.innerHTML = '<div class="alert alert-info">Aucun citoyen trouvé</div>';
  } else {
    const html = citizens.map(citizen => `
      <div class="border rounded p-2 mb-2" style="cursor: pointer;" onclick="selectCitizen(${citizen.id}, '${citizen.first_name}', '${citizen.last_name}', '${citizen.phone || ''}')">
        <h6 class="mb-0">${citizen.first_name} ${citizen.last_name}</h6>
        <small class="text-muted">${citizen.phone || citizen.email || 'N/A'}</small>
      </div>
    `).join('');
    resultsDiv.innerHTML = html;
  }
  
  resultsDiv.style.display = 'block';
}

function selectCitizen(id, firstName, lastName, phone) {
  selectedCitizen = { id, firstName, lastName, phone };
  
  document.getElementById('citizen_id').value = id;
  document.getElementById('selected-citizen').innerHTML = `
    <h6 class="mb-0">${firstName} ${lastName}</h6>
    <small class="text-muted">${phone || 'N/A'}</small>
  `;
  
  document.getElementById('search-results').style.display = 'none';
  updateProgress();
}

function handleFileUpload(files) {
  const container = document.getElementById('uploaded-files');
  
  Array.from(files).forEach(file => {
    if (validateFile(file)) {
      const fileDiv = document.createElement('div');
      fileDiv.className = 'border rounded p-2 mb-2 d-flex justify-content-between align-items-center';
      fileDiv.innerHTML = `
        <div>
          <i class="mdi mdi-file-document me-1"></i>
          <span>${file.name}</span>
          <small class="text-muted ms-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove(); updateProgress();">
          <i class="mdi mdi-close"></i>
        </button>
      `;
      container.appendChild(fileDiv);
    }
  });
  
  updateProgress();
}

function validateFile(file) {
  const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'application/msword'];
  const maxSize = 10 * 1024 * 1024; // 10MB

  if (!allowedTypes.includes(file.type)) {
    alert(`Format non autorisé: ${file.name}`);
    return false;
  }

  if (file.size > maxSize) {
    alert(`Fichier trop volumineux: ${file.name}`);
    return false;
  }

  return true;
}

function updateProgress() {
  let progress = 0;
  let step = 1;

  // Étape 1: Type de document (20%)
  if (document.getElementById('document_type')?.value && document.getElementById('request_type')?.value) {
    progress += 20;
    step = 2;
  }

  // Étape 2: Citoyen sélectionné (25%)
  if (selectedCitizen) {
    progress += 25;
    step = 3;
  }

  // Étape 3: Informations (15%)
  if (document.getElementById('reason_for_request')?.value) {
    progress += 15;
    step = 4;
  }

  // Étape 4: Documents (25%)
  const uploadedFiles = document.getElementById('uploaded-files')?.children.length || 0;
  if (uploadedFiles > 0) {
    progress += 25;
    step = 5;
  }

  // Étape 5: Signature (15%)
  if (signaturePad && !signaturePad.isEmpty()) {
    progress += 15;
    document.getElementById('signature_data').value = signaturePad.toDataURL();
  }

  // Mise à jour de l'affichage
  document.getElementById('main-progress').style.width = `${progress}%`;
  document.getElementById('progress-text').textContent = `${progress}% complété`;
  document.getElementById('progress-badge').textContent = `Étape ${step}/5`;
  
  // Activation du bouton submit
  const submitBtn = document.getElementById('submit-btn');
  if (submitBtn) {
    submitBtn.disabled = progress < 85;
  }
}
</script>
@endpush
