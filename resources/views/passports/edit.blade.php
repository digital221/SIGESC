@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Demande - ' . $passport->application_number . ' - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC / Passeports & Cartes d'Identité /</span> 
        Modifier {{ $passport->application_number }}
      </h4>
      <div class="mt-2">
        <span class="badge bg-{{ $passport->status_color }} me-2">{{ $passport->status_label }}</span>
        @if($passport->is_urgent)
          <span class="badge bg-warning">URGENT</span>
        @endif
      </div>
    </div>
    <div>
      <a href="{{ route('passports.show', $passport) }}" class="btn btn-outline-secondary me-2">
        <i class="mdi mdi-arrow-left me-1"></i> Retour aux détails
      </a>
    </div>
  </div>

  @if($passport->status !== 'draft' && $passport->status !== 'submitted')
    <div class="alert alert-warning mb-4">
      <i class="mdi mdi-alert-circle me-1"></i>
      <strong>Attention :</strong> Cette demande a le statut "{{ $passport->status_label }}". 
      Certaines modifications peuvent ne pas être autorisées selon le workflow.
    </div>
  @endif

  <form action="{{ route('passports.update', $passport) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <!-- Informations de base -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-file-document-outline text-primary me-2"></i>
        Informations de Base
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="document_type" class="form-label">Type de document <span class="text-danger">*</span></label>
            <select class="form-select @error('document_type') is-invalid @enderror" 
                    id="document_type" name="document_type" required
                    {{ $passport->status !== 'draft' ? 'disabled' : '' }}>
              <option value="">Sélectionnez le type</option>
              <option value="passport" {{ $passport->document_type === 'passport' ? 'selected' : '' }}>
                Passeport
              </option>
              <option value="national_id" {{ $passport->document_type === 'national_id' ? 'selected' : '' }}>
                Carte d'identité nationale
              </option>
            </select>
            @error('document_type')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if($passport->status !== 'draft')
              <input type="hidden" name="document_type" value="{{ $passport->document_type }}">
            @endif
          </div>
          <div class="col-md-6 mb-3">
            <label for="request_type" class="form-label">Type de demande <span class="text-danger">*</span></label>
            <select class="form-select @error('request_type') is-invalid @enderror" 
                    id="request_type" name="request_type" required
                    {{ $passport->status !== 'draft' ? 'disabled' : '' }}>
              <option value="">Sélectionnez le type</option>
              <option value="new" {{ $passport->request_type === 'new' ? 'selected' : '' }}>
                Nouveau document
              </option>
              <option value="renewal" {{ $passport->request_type === 'renewal' ? 'selected' : '' }}>
                Renouvellement
              </option>
              <option value="replacement" {{ $passport->request_type === 'replacement' ? 'selected' : '' }}>
                Remplacement (perte/vol)
              </option>
              <option value="correction" {{ $passport->request_type === 'correction' ? 'selected' : '' }}>
                Correction d'erreur
              </option>
            </select>
            @error('request_type')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if($passport->status !== 'draft')
              <input type="hidden" name="request_type" value="{{ $passport->request_type }}">
            @endif
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_urgent" name="is_urgent" value="1" 
                     {{ $passport->is_urgent ? 'checked' : '' }}
                     {{ $passport->status !== 'draft' && $passport->status !== 'submitted' ? 'disabled' : '' }}>
              <label class="form-check-label" for="is_urgent">
                <i class="mdi mdi-clock-fast text-warning"></i> Demande urgente (+30€)
              </label>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="alert alert-info mb-0" id="fee-info">
              <strong>Frais calculés :</strong> <span id="calculated-fee">{{ $passport->total_fees }}€</span>
              <br><small>Délai : <span id="processing-time">-</span></small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Informations du demandeur -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-account-circle text-info me-2"></i>
        Informations du Demandeur
      </h5>
      <div class="card-body">
        @if($passport->citizen)
          <div class="alert alert-success">
            <div class="d-flex align-items-center">
              <div class="avatar avatar-sm me-3">
                <span class="avatar-initial rounded-circle bg-success">
                  {{ strtoupper(substr($passport->citizen->first_name, 0, 1)) }}
                </span>
              </div>
              <div>
                <h6 class="mb-0">{{ $passport->citizen->full_name }}</h6>
                <small>{{ $passport->citizen->phone ?? $passport->citizen->email ?? 'N/A' }}</small>
              </div>
            </div>
          </div>
          <input type="hidden" name="citizen_id" value="{{ $passport->citizen_id }}">
        @else
          <div class="alert alert-warning">
            <i class="mdi mdi-alert-circle me-1"></i>
            Aucun citoyen associé à cette demande. Veuillez contacter l'administrateur.
          </div>
        @endif
      </div>
    </div>

    <!-- Informations spécifiques -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-information-outline text-warning me-2"></i>
        Informations Spécifiques
      </h5>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="previous_document_number" class="form-label">Numéro du document précédent</label>
            <input type="text" class="form-control @error('previous_document_number') is-invalid @enderror" 
                   id="previous_document_number" name="previous_document_number" 
                   value="{{ old('previous_document_number', $passport->previous_document_number) }}"
                   placeholder="Si renouvellement ou remplacement">
            @error('previous_document_number')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="previous_document_expiry" class="form-label">Date d'expiration du document précédent</label>
            <input type="date" class="form-control @error('previous_document_expiry') is-invalid @enderror" 
                   id="previous_document_expiry" name="previous_document_expiry" 
                   value="{{ old('previous_document_expiry', $passport->previous_document_expiry?->format('Y-m-d')) }}">
            @error('previous_document_expiry')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="reason_for_request" class="form-label">Motif de la demande</label>
            <textarea class="form-control @error('reason_for_request') is-invalid @enderror" 
                      id="reason_for_request" name="reason_for_request" rows="3" 
                      placeholder="Expliquez brièvement le motif de votre demande...">{{ old('reason_for_request', $passport->reason_for_request) }}</textarea>
            @error('reason_for_request')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Documents existants -->
    @if($passport->documents && count($passport->documents) > 0)
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-paperclip text-success me-2"></i>
          Documents Actuels
          <span class="badge bg-primary ms-2">{{ count($passport->documents) }}</span>
        </h5>
        <div class="card-body">
          <div class="row">
            @foreach($passport->documents as $index => $document)
              <div class="col-md-6 mb-3">
                <div class="border rounded p-3">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                      <i class="mdi mdi-file-document text-primary me-2" style="font-size: 1.5rem;"></i>
                      <div>
                        <h6 class="mb-0">{{ $document['name'] ?? 'Document ' . ($index + 1) }}</h6>
                        <small class="text-muted">
                          {{ isset($document['size']) ? number_format($document['size'] / 1024, 0) . ' KB' : 'Taille inconnue' }}
                        </small>
                      </div>
                    </div>
                    <div>
                      <button type="button" class="btn btn-sm btn-outline-danger" 
                              onclick="removeDocument({{ $index }})">
                        <i class="mdi mdi-close"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <!-- Ajouter de nouveaux documents -->
    <div class="card mb-4">
      <h5 class="card-header">
        <i class="mdi mdi-file-plus text-info me-2"></i>
        Ajouter de Nouveaux Documents
      </h5>
      <div class="card-body">
        <div class="border-dashed border-2 border-primary rounded p-4 text-center mb-3">
          <i class="mdi mdi-cloud-upload text-primary" style="font-size: 3rem;"></i>
          <h6 class="mt-2 mb-1">Glissez vos nouveaux fichiers ici ou cliquez pour sélectionner</h6>
          <p class="text-muted mb-2">Formats acceptés: PDF, JPG, PNG, DOC - Taille max: 10MB par fichier</p>
          <input type="file" id="new_documents" name="new_documents[]" multiple 
                 accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;">
          <button type="button" class="btn btn-outline-primary" 
                  onclick="document.getElementById('new_documents').click()">
            <i class="mdi mdi-file-plus me-1"></i> Sélectionner des fichiers
          </button>
        </div>
        <div id="new-uploaded-files"></div>
      </div>
    </div>

    <!-- Signature électronique -->
    @if($passport->signature_data)
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-draw text-success me-2"></i>
          Signature Électronique Actuelle
        </h5>
        <div class="card-body">
          <div class="row">
            <div class="col-md-8">
              <div class="text-center mb-3">
                <div class="border rounded p-3 bg-light d-inline-block">
                  <img src="{{ $passport->signature_data }}" alt="Signature actuelle" 
                       style="max-width: 300px; max-height: 150px;">
                </div>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="update_signature" name="update_signature" value="1">
                <label class="form-check-label" for="update_signature">
                  Mettre à jour la signature
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="alert alert-info">
                <i class="mdi mdi-information-outline me-1"></i>
                <strong>Signature actuelle</strong><br>
                <small>Capturée le {{ $passport->created_at->format('d/m/Y à H:i') }}</small>
              </div>
            </div>
          </div>
          
          <!-- Nouvelle signature (cachée par défaut) -->
          <div id="new-signature-section" style="display: none;" class="mt-4">
            <hr>
            <h6 class="mb-3">Nouvelle signature</h6>
            <div class="row">
              <div class="col-md-8 mb-3">
                <div class="border rounded bg-light">
                  <canvas id="signature-pad" width="600" height="200"></canvas>
                </div>
                <div class="mt-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-signature">
                    <i class="mdi mdi-eraser me-1"></i> Effacer
                  </button>
                </div>
                <input type="hidden" id="new_signature_data" name="new_signature_data">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Aperçu nouvelle signature</label>
                <div class="border rounded p-3 bg-light" id="signature-preview" style="min-height: 120px;">
                  <p class="text-muted text-center mb-0">Aucune nouvelle signature</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

    <!-- Actions -->
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div>
            <a href="{{ route('passports.show', $passport) }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-arrow-left me-1"></i> Annuler
            </a>
          </div>
          <div>
            @if($passport->status === 'draft')
              <button type="submit" name="action" value="save" class="btn btn-outline-primary me-2">
                <i class="mdi mdi-content-save me-1"></i> Sauvegarder
              </button>
              <button type="submit" name="action" value="submit" class="btn btn-primary">
                <i class="mdi mdi-send me-1"></i> Sauvegarder et Soumettre
              </button>
            @else
              <button type="submit" name="action" value="save" class="btn btn-primary">
                <i class="mdi mdi-content-save me-1"></i> Sauvegarder les modifications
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
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
let signaturePad;

document.addEventListener('DOMContentLoaded', function() {
  initEventListeners();
  calculateFees();
});

function initEventListeners() {
  // Toggle nouvelle signature
  document.getElementById('update_signature')?.addEventListener('change', function() {
    const section = document.getElementById('new-signature-section');
    if (this.checked) {
      section.style.display = 'block';
      initSignaturePad();
    } else {
      section.style.display = 'none';
      if (signaturePad) {
        signaturePad.clear();
      }
    }
  });

  // Calcul des frais
  ['document_type', 'request_type', 'is_urgent'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', calculateFees);
  });

  // Upload de nouveaux fichiers
  document.getElementById('new_documents')?.addEventListener('change', function(e) {
    handleFileUpload(e.target.files);
  });
}

function initSignaturePad() {
  const canvas = document.getElementById('signature-pad');
  if (canvas && !signaturePad) {
    signaturePad = new SignaturePad(canvas);
    
    signaturePad.addEventListener('endStroke', function() {
      updateSignaturePreview();
    });

    document.getElementById('clear-signature')?.addEventListener('click', function() {
      signaturePad.clear();
      updateSignaturePreview();
    });
  }
}

function updateSignaturePreview() {
  const preview = document.getElementById('signature-preview');
  const hiddenInput = document.getElementById('new_signature_data');
  
  if (signaturePad && !signaturePad.isEmpty()) {
    const dataURL = signaturePad.toDataURL();
    preview.innerHTML = `<img src="${dataURL}" style="max-width: 100%; max-height: 100px;">`;
    hiddenInput.value = dataURL;
  } else {
    preview.innerHTML = '<p class="text-muted text-center mb-0">Aucune nouvelle signature</p>';
    hiddenInput.value = '';
  }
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
}

function handleFileUpload(files) {
  const container = document.getElementById('new-uploaded-files');
  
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
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()">
          <i class="mdi mdi-close"></i>
        </button>
      `;
      container.appendChild(fileDiv);
    }
  });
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

function removeDocument(index) {
  if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
    // Créer un input hidden pour marquer le document à supprimer
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'remove_documents[]';
    input.value = index;
    document.querySelector('form').appendChild(input);
    
    // Masquer visuellement le document
    event.target.closest('.col-md-6').style.display = 'none';
  }
}
</script>
@endpush
