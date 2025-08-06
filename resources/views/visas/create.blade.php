@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvelle Demande de Visa - SIGESC')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/signature-pad/signature-pad.css')}}" />
    <style>
        .auto-save-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        .conditional-field {
            display: none;
            animation: fadeIn 0.3s ease-in;
        }
        .conditional-field.show {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .upload-zone {
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-zone:hover {
            border-color: #0056b3;
            background-color: #f8f9fa;
        }
        .upload-zone.dragover {
            border-color: #28a745;
            background-color: #d4edda;
        }
        .file-preview {
            max-width: 100px;
            max-height: 100px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .progress-indicator {
            background: linear-gradient(90deg, #28a745 var(--progress, 0%), #e9ecef var(--progress, 0%));
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        .calculation-result {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .field-help {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        .signature-pad {
            border: 2px dashed #ddd;
            border-radius: 8px;
            cursor: crosshair;
        }
    </style>
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/dropzone/dropzone.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/signature-pad/signature-pad.js')}}"></script>
@endsection

@section('content')
    <!-- Auto-save Indicator -->
    <div id="autoSaveIndicator" class="auto-save-indicator" style="display: none;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i>
            <span id="autoSaveText">Sauvegarde automatique...</span>
        </div>
    </div>
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Enhanced Header with Progress -->
  <div class="card mb-4">
    <div class="card-header">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            🚀 <span class="text-muted fw-light">SIGESC / Visas /</span> Nouvelle Demande Avancée
          </h4>
          <p class="text-muted mb-0">Formulaire intelligent avec validation temps réel et sauvegarde automatique</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-info" id="toggleHelp" title="Aide contextuelle (F1)">
            <i class="bx bx-help-circle me-1"></i>Aide
          </button>
          <button type="button" class="btn btn-outline-warning" id="autoSaveToggle" title="Sauvegarde automatique">
            <i class="bx bx-save me-1"></i>Auto-save: ON
          </button>
          <a href="{{ route('visas.index') }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i> Retour
          </a>
        </div>
      </div>
    </div>
    <div class="card-body p-2">
      <!-- Progress Indicator -->
      <div class="d-flex justify-content-between align-items-center mb-2">
        <small class="text-muted">Progression du formulaire</small>
        <small class="text-muted"><span id="progressPercent">0</span>% complété</small>
      </div>
      <div class="progress-indicator" id="formProgress" style="--progress: 0%"></div>
    </div>
  </div>

  <form action="{{ route('visas.store') }}" method="POST" id="visaForm" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="form_data" id="formDataJson">
    <input type="hidden" name="auto_saved" id="autoSavedFlag" value="0">
    
    <!-- Type de visa -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bx bx-file me-2"></i>Type de Visa</h5>
        <div class="badge bg-primary" id="section1Status">Étape 1/5</div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="visa_type" class="form-label">Type de visa <span class="text-danger">*</span></label>
            <select class="form-select @error('visa_type') is-invalid @enderror" id="visa_type" name="visa_type" required data-validation="required">
              <option value="">Sélectionner le type</option>
              <option value="tourist" data-fee="50" data-duration="30" {{ old('visa_type', $visaType) == 'tourist' ? 'selected' : '' }}>Tourisme (50€ - 30j max)</option>
              <option value="business" data-fee="75" data-duration="90" {{ old('visa_type', $visaType) == 'business' ? 'selected' : '' }}>Affaires (75€ - 90j max)</option>
              <option value="family" data-fee="40" data-duration="60" {{ old('visa_type', $visaType) == 'family' ? 'selected' : '' }}>Visite familiale (40€ - 60j max)</option>
              <option value="student" data-fee="100" data-duration="365" {{ old('visa_type', $visaType) == 'student' ? 'selected' : '' }}>Études (100€ - 1 an max)</option>
              <option value="work" data-fee="150" data-duration="365" {{ old('visa_type', $visaType) == 'work' ? 'selected' : '' }}>Travail (150€ - 1 an max)</option>
              <option value="transit" data-fee="25" data-duration="7" {{ old('visa_type', $visaType) == 'transit' ? 'selected' : '' }}>Transit (25€ - 7j max)</option>
              <option value="medical" data-fee="60" data-duration="90" {{ old('visa_type', $visaType) == 'medical' ? 'selected' : '' }}>Médical (60€ - 90j max)</option>
              <option value="other" data-fee="80" data-duration="30" {{ old('visa_type', $visaType) == 'other' ? 'selected' : '' }}>Autre (80€ - 30j max)</option>
            </select>
            @error('visa_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="field-help">
              <i class="bx bx-info-circle me-1"></i>Les frais et durées sont calculés automatiquement
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <label for="visa_category" class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select class="form-select @error('visa_category') is-invalid @enderror" id="visa_category" name="visa_category" required>
              <option value="">Sélectionner la catégorie</option>
              <option value="short_stay" {{ old('visa_category') == 'short_stay' ? 'selected' : '' }}>Court séjour</option>
              <option value="long_stay" {{ old('visa_category') == 'long_stay' ? 'selected' : '' }}>Long séjour</option>
              <option value="multiple_entry" {{ old('visa_category') == 'multiple_entry' ? 'selected' : '' }}>Entrées multiples</option>
            </select>
            @error('visa_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="duration_days" class="form-label">Durée (jours)</label>
            <input type="number" class="form-control @error('duration_days') is-invalid @enderror" 
                   id="duration_days" name="duration_days" value="{{ old('duration_days') }}" 
                   min="1" max="365" placeholder="Ex: 30">
            @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="intended_arrival_date" class="form-label">Date d'arrivée prévue <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('intended_arrival_date') is-invalid @enderror" 
                   id="intended_arrival_date" name="intended_arrival_date" value="{{ old('intended_arrival_date') }}" required>
            @error('intended_arrival_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="intended_departure_date" class="form-label">Date de départ prévue</label>
            <input type="date" class="form-control @error('intended_departure_date') is-invalid @enderror" 
                   id="intended_departure_date" name="intended_departure_date" value="{{ old('intended_departure_date') }}">
            @error('intended_departure_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        
        <!-- Automatic Calculations -->
        <div id="calculationSection" class="calculation-result" style="display: none;">
          <div class="row">
            <div class="col-md-3">
              <div class="text-center">
                <h6 class="mb-1">💰 Frais de visa</h6>
                <h4 id="calculatedFee">0€</h4>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h6 class="mb-1">⏱️ Délai de traitement</h6>
                <h4 id="processingTime">-</h4>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h6 class="mb-1">📅 Durée max séjour</h6>
                <h4 id="maxDuration">-</h4>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h6 class="mb-1">🎯 Taux d'approbation</h6>
                <h4 id="approvalRate">-</h4>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Conditional Fields for Business Visa -->
        <div id="businessFields" class="conditional-field mt-3">
          <div class="alert alert-info">
            <i class="bx bx-info-circle me-2"></i>
            <strong>Visa d'affaires :</strong> Documents supplémentaires requis
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="company_name" class="form-label">Nom de l'entreprise</label>
              <input type="text" class="form-control" id="company_name" name="company_name" 
                     placeholder="Nom de l'entreprise invitante">
            </div>
            <div class="col-md-6 mb-3">
              <label for="business_purpose" class="form-label">Objet du voyage</label>
              <select class="form-select" id="business_purpose" name="business_purpose">
                <option value="">Sélectionner l'objet</option>
                <option value="meeting">Réunion d'affaires</option>
                <option value="conference">Conférence/Séminaire</option>
                <option value="negotiation">Négociation commerciale</option>
                <option value="training">Formation professionnelle</option>
                <option value="other">Autre</option>
              </select>
            </div>
          </div>
        </div>
        
        <!-- Conditional Fields for Student Visa -->
        <div id="studentFields" class="conditional-field mt-3">
          <div class="alert alert-warning">
            <i class="bx bx-graduation-cap me-2"></i>
            <strong>Visa d'études :</strong> Justificatifs académiques obligatoires
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="institution_name" class="form-label">Établissement d'accueil</label>
              <input type="text" class="form-control" id="institution_name" name="institution_name" 
                     placeholder="Nom de l'université/école">
            </div>
            <div class="col-md-6 mb-3">
              <label for="study_level" class="form-label">Niveau d'études</label>
              <select class="form-select" id="study_level" name="study_level">
                <option value="">Sélectionner le niveau</option>
                <option value="bachelor">Licence/Bachelor</option>
                <option value="master">Master</option>
                <option value="phd">Doctorat/PhD</option>
                <option value="language">Cours de langue</option>
                <option value="other">Autre formation</option>
              </select>
            </div>
          </div>
        </div>
        
        <!-- Conditional Fields for Medical Visa -->
        <div id="medicalFields" class="conditional-field mt-3">
          <div class="alert alert-danger">
            <i class="bx bx-plus-medical me-2"></i>
            <strong>Visa médical :</strong> Certificats médicaux requis
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="medical_facility" class="form-label">Établissement médical</label>
              <input type="text" class="form-control" id="medical_facility" name="medical_facility" 
                     placeholder="Hôpital/Clinique de destination">
            </div>
            <div class="col-md-6 mb-3">
              <label for="treatment_type" class="form-label">Type de traitement</label>
              <input type="text" class="form-control" id="treatment_type" name="treatment_type" 
                     placeholder="Nature du traitement médical">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Documents Required -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bx bx-file-document me-2"></i>Documents Requis</h5>
        <div class="badge bg-info" id="section2Status">Étape 2/5</div>
      </div>
      <div class="card-body">
        <!-- Upload Zone -->
        <div class="upload-zone" id="documentUploadZone">
          <div class="text-center">
            <i class="bx bx-cloud-upload" style="font-size: 3rem; color: #007bff;"></i>
            <h5 class="mt-3">Glissez-déposez vos documents ici</h5>
            <p class="text-muted">ou cliquez pour sélectionner les fichiers</p>
            <button type="button" class="btn btn-primary" id="selectFilesBtn">
              <i class="bx bx-plus me-1"></i>Sélectionner les fichiers
            </button>
            <input type="file" id="documentFiles" name="documents[]" multiple 
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;">
          </div>
          <div class="mt-3">
            <small class="text-muted">
              <i class="bx bx-info-circle me-1"></i>
              Formats acceptés : PDF, JPG, PNG, DOC, DOCX (max 5MB par fichier)
            </small>
          </div>
        </div>
        
        <!-- Required Documents Checklist -->
        <div class="mt-4">
          <h6 class="mb-3">📋 Documents obligatoires :</h6>
          <div class="row">
            <div class="col-md-6">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_passport">
                <label class="form-check-label" for="doc_passport">
                  🛂 Copie du passeport (pages principales)
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_photo">
                <label class="form-check-label" for="doc_photo">
                  📸 Photo d'identité récente
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_application">
                <label class="form-check-label" for="doc_application">
                  📝 Formulaire de demande signé
                </label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_financial">
                <label class="form-check-label" for="doc_financial">
                  💰 Justificatifs financiers
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_accommodation">
                <label class="form-check-label" for="doc_accommodation">
                  🏨 Réservation d'hébergement
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="doc_insurance">
                <label class="form-check-label" for="doc_insurance">
                  🛡️ Assurance voyage
                </label>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Uploaded Files Preview -->
        <div id="uploadedFiles" class="mt-4" style="display: none;">
          <h6 class="mb-3">📁 Fichiers téléchargés :</h6>
          <div id="filesList" class="row">
            <!-- Files will be displayed here -->
          </div>
        </div>
      </div>
    </div>

    <!-- Informations du demandeur -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bx bx-user me-2"></i>Informations du Demandeur</h5>
        <div class="badge bg-success" id="section3Status">Étape 3/5</div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_first_name') is-invalid @enderror" 
                   id="applicant_first_name" name="applicant_first_name" value="{{ old('applicant_first_name') }}" required>
            @error('applicant_first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_last_name" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_last_name') is-invalid @enderror" 
                   id="applicant_last_name" name="applicant_last_name" value="{{ old('applicant_last_name') }}" required>
            @error('applicant_last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_maiden_name" class="form-label">Nom de jeune fille</label>
            <input type="text" class="form-control @error('applicant_maiden_name') is-invalid @enderror" 
                   id="applicant_maiden_name" name="applicant_maiden_name" value="{{ old('applicant_maiden_name') }}">
            @error('applicant_maiden_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="applicant_birth_date" class="form-label">Date de naissance <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_birth_date') is-invalid @enderror" 
                   id="applicant_birth_date" name="applicant_birth_date" value="{{ old('applicant_birth_date') }}" required>
            @error('applicant_birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_birth_place" class="form-label">Lieu de naissance <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_birth_place') is-invalid @enderror" 
                   id="applicant_birth_place" name="applicant_birth_place" value="{{ old('applicant_birth_place') }}" required>
            @error('applicant_birth_place')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_nationality" class="form-label">Nationalité <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_nationality') is-invalid @enderror" 
                   id="applicant_nationality" name="applicant_nationality" value="{{ old('applicant_nationality') }}" required>
            @error('applicant_nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="applicant_gender" class="form-label">Genre <span class="text-danger">*</span></label>
            <select class="form-select @error('applicant_gender') is-invalid @enderror" id="applicant_gender" name="applicant_gender" required>
              <option value="">Sélectionner</option>
              <option value="M" {{ old('applicant_gender') == 'M' ? 'selected' : '' }}>Masculin</option>
              <option value="F" {{ old('applicant_gender') == 'F' ? 'selected' : '' }}>Féminin</option>
              <option value="Other" {{ old('applicant_gender') == 'Other' ? 'selected' : '' }}>Autre</option>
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
                   id="applicant_passport_number" name="applicant_passport_number" value="{{ old('applicant_passport_number') }}" required>
            @error('applicant_passport_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_passport_issue_date" class="form-label">Date d'émission <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_passport_issue_date') is-invalid @enderror" 
                   id="applicant_passport_issue_date" name="applicant_passport_issue_date" value="{{ old('applicant_passport_issue_date') }}" required>
            @error('applicant_passport_issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_passport_expiry_date" class="form-label">Date d'expiration <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('applicant_passport_expiry_date') is-invalid @enderror" 
                   id="applicant_passport_expiry_date" name="applicant_passport_expiry_date" value="{{ old('applicant_passport_expiry_date') }}" required>
            @error('applicant_passport_expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="applicant_passport_issuing_authority" class="form-label">Autorité d'émission <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_passport_issuing_authority') is-invalid @enderror" 
                   id="applicant_passport_issuing_authority" name="applicant_passport_issuing_authority" value="{{ old('applicant_passport_issuing_authority') }}" required>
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
                      id="applicant_address" name="applicant_address" rows="2" required>{{ old('applicant_address') }}</textarea>
            @error('applicant_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_city" class="form-label">Ville <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_city') is-invalid @enderror" 
                   id="applicant_city" name="applicant_city" value="{{ old('applicant_city') }}" required>
            @error('applicant_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_postal_code" class="form-label">Code postal</label>
            <input type="text" class="form-control @error('applicant_postal_code') is-invalid @enderror" 
                   id="applicant_postal_code" name="applicant_postal_code" value="{{ old('applicant_postal_code') }}">
            @error('applicant_postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_country" class="form-label">Pays <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_country') is-invalid @enderror" 
                   id="applicant_country" name="applicant_country" value="{{ old('applicant_country') }}" required>
            @error('applicant_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="applicant_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
            <input type="tel" class="form-control @error('applicant_phone') is-invalid @enderror" 
                   id="applicant_phone" name="applicant_phone" value="{{ old('applicant_phone') }}" required>
            @error('applicant_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="applicant_email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('applicant_email') is-invalid @enderror" 
                   id="applicant_email" name="applicant_email" value="{{ old('applicant_email') }}" required>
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
                      placeholder="Décrivez l'objet de votre voyage...">{{ old('travel_purpose') }}</textarea>
            @error('travel_purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="estimated_expenses" class="form-label">Dépenses estimées (€)</label>
            <input type="number" class="form-control @error('estimated_expenses') is-invalid @enderror" 
                   id="estimated_expenses" name="estimated_expenses" value="{{ old('estimated_expenses') }}" 
                   min="0" step="0.01">
            @error('estimated_expenses')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="citizen_id" class="form-label">Citoyen enregistré</label>
            <select class="form-select @error('citizen_id') is-invalid @enderror" id="citizen_id" name="citizen_id">
              <option value="">Sélectionner un citoyen</option>
              @foreach($citizens as $citizen)
                <option value="{{ $citizen->id }}" {{ old('citizen_id') == $citizen->id ? 'selected' : '' }}>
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
          <a href="{{ route('visas.index') }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i> Annuler
          </a>
          <div>
            <button type="submit" name="status" value="draft" class="btn btn-outline-primary me-2">
              <i class="bx bx-save me-1"></i> Sauvegarder en brouillon
            </button>
            <button type="submit" name="status" value="submitted" class="btn btn-primary">
              <i class="bx bx-check me-1"></i> Soumettre la demande
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
// Advanced Form Management System
class AdvancedVisaForm {
  constructor() {
    this.autoSaveEnabled = true;
    this.autoSaveInterval = 30000; // 30 seconds
    this.formData = {};
    this.uploadedFiles = [];
    this.init();
  }

  init() {
    this.setupEventListeners();
    this.setupAutoSave();
    this.setupFileUpload();
    this.setupConditionalFields();
    this.setupRealTimeValidation();
    this.setupKeyboardShortcuts();
    this.updateProgress();
  }

  // Event Listeners Setup
  setupEventListeners() {
    // Visa type change - trigger calculations and conditional fields
    $('#visa_type').on('change', (e) => {
      this.handleVisaTypeChange(e.target.value);
      this.calculateFees();
      this.updateProgress();
    });

    // Date validation
    $('#intended_arrival_date').on('change', (e) => {
      this.validateDates();
      this.updateProgress();
    });

    // Real-time form validation
    $('input, select, textarea').on('input change', (e) => {
      this.validateField(e.target);
      this.updateProgress();
    });

    // Help toggle
    $('#toggleHelp').on('click', () => {
      $('.field-help').toggle();
    });

    // Auto-save toggle
    $('#autoSaveToggle').on('click', () => {
      this.toggleAutoSave();
    });
  }

  // Auto-save functionality
  setupAutoSave() {
    if (this.autoSaveEnabled) {
      setInterval(() => {
        this.autoSave();
      }, this.autoSaveInterval);
    }
  }

  autoSave() {
    const formData = this.collectFormData();
    
    // Show auto-save indicator
    $('#autoSaveIndicator').show();
    $('#autoSaveText').text('Sauvegarde en cours...');

    // Simulate auto-save (in real app, this would be an AJAX call)
    setTimeout(() => {
      localStorage.setItem('visa_form_draft', JSON.stringify(formData));
      $('#autoSaveText').text('✓ Sauvegardé automatiquement');
      
      setTimeout(() => {
        $('#autoSaveIndicator').fadeOut();
      }, 2000);
    }, 1000);
  }

  // File Upload System
  setupFileUpload() {
    const uploadZone = $('#documentUploadZone');
    const fileInput = $('#documentFiles');

    // Click to select files
    $('#selectFilesBtn, #documentUploadZone').on('click', () => {
      fileInput.click();
    });

    // Drag and drop
    uploadZone.on('dragover', (e) => {
      e.preventDefault();
      uploadZone.addClass('dragover');
    });

    uploadZone.on('dragleave', () => {
      uploadZone.removeClass('dragover');
    });

    uploadZone.on('drop', (e) => {
      e.preventDefault();
      uploadZone.removeClass('dragover');
      const files = e.originalEvent.dataTransfer.files;
      this.handleFiles(files);
    });

    // File input change
    fileInput.on('change', (e) => {
      this.handleFiles(e.target.files);
    });
  }

  handleFiles(files) {
    Array.from(files).forEach(file => {
      if (this.validateFile(file)) {
        this.uploadedFiles.push(file);
        this.displayFilePreview(file);
      }
    });
    this.updateProgress();
  }

  validateFile(file) {
    const maxSize = 5 * 1024 * 1024; // 5MB
    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    if (file.size > maxSize) {
      alert(`Le fichier ${file.name} est trop volumineux (max 5MB)`);
      return false;
    }

    if (!allowedTypes.includes(file.type)) {
      alert(`Format de fichier non supporté: ${file.name}`);
      return false;
    }

    return true;
  }

  displayFilePreview(file) {
    $('#uploadedFiles').show();
    const fileId = 'file_' + Date.now();
    
    const fileHtml = `
      <div class="col-md-3 mb-3" id="${fileId}">
        <div class="card">
          <div class="card-body text-center p-2">
            <i class="bx bx-file" style="font-size: 2rem; color: #007bff;"></i>
            <h6 class="mt-2 mb-1" style="font-size: 0.8rem;">${file.name}</h6>
            <small class="text-muted">${(file.size / 1024).toFixed(1)} KB</small>
            <br>
            <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="advancedForm.removeFile('${fileId}')">
              <i class="bx bx-trash"></i>
            </button>
          </div>
        </div>
      </div>
    `;
    
    $('#filesList').append(fileHtml);
  }

  removeFile(fileId) {
    $(`#${fileId}`).remove();
    if ($('#filesList').children().length === 0) {
      $('#uploadedFiles').hide();
    }
    this.updateProgress();
  }

  // Conditional Fields Management
  setupConditionalFields() {
    // Hide all conditional fields initially
    $('.conditional-field').removeClass('show');
  }

  handleVisaTypeChange(visaType) {
    // Hide all conditional fields
    $('.conditional-field').removeClass('show');
    
    // Show relevant conditional fields
    switch(visaType) {
      case 'business':
        $('#businessFields').addClass('show');
        break;
      case 'student':
        $('#studentFields').addClass('show');
        break;
      case 'medical':
        $('#medicalFields').addClass('show');
        break;
    }
  }

  // Real-time Calculations
  calculateFees() {
    const selectedOption = $('#visa_type option:selected');
    const fee = selectedOption.data('fee') || 0;
    const duration = selectedOption.data('duration') || 0;
    
    if (fee > 0) {
      $('#calculationSection').show();
      $('#calculatedFee').text(fee + '€');
      $('#maxDuration').text(duration + ' jours');
      $('#processingTime').text('5-10 jours ouvrés');
      $('#approvalRate').text('85%');
    } else {
      $('#calculationSection').hide();
    }
  }

  // Real-time Validation
  setupRealTimeValidation() {
    $('input[required], select[required]').on('blur', (e) => {
      this.validateField(e.target);
    });
  }

  validateField(field) {
    const $field = $(field);
    const value = $field.val();
    const isRequired = $field.attr('required') !== undefined;
    
    // Remove existing validation classes
    $field.removeClass('is-valid is-invalid');
    
    if (isRequired && !value) {
      $field.addClass('is-invalid');
      return false;
    } else if (value) {
      $field.addClass('is-valid');
      return true;
    }
    
    return true;
  }

  validateDates() {
    const arrivalDate = $('#intended_arrival_date').val();
    const departureDate = $('#intended_departure_date').val();
    
    if (arrivalDate) {
      $('#intended_departure_date').attr('min', arrivalDate);
      
      if (departureDate && new Date(departureDate) <= new Date(arrivalDate)) {
        $('#intended_departure_date').addClass('is-invalid');
        return false;
      } else {
        $('#intended_departure_date').removeClass('is-invalid').addClass('is-valid');
      }
    }
    
    return true;
  }

  // Progress Tracking
  updateProgress() {
    const totalFields = $('input[required], select[required]').length;
    const completedFields = $('input[required]:valid, select[required]:valid').length;
    const uploadedFilesCount = this.uploadedFiles.length;
    
    // Add file upload to progress (minimum 3 files expected)
    const expectedFiles = 3;
    const fileProgress = Math.min(uploadedFilesCount / expectedFiles, 1);
    
    const progress = ((completedFields / totalFields) * 0.8 + fileProgress * 0.2) * 100;
    
    $('#formProgress').css('--progress', progress + '%');
    $('#progressPercent').text(Math.round(progress));
  }

  // Keyboard Shortcuts
  setupKeyboardShortcuts() {
    $(document).on('keydown', (e) => {
      // F1 - Toggle help
      if (e.key === 'F1') {
        e.preventDefault();
        $('#toggleHelp').click();
      }
      
      // Ctrl+S - Manual save
      if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        this.autoSave();
      }
    });
  }

  // Utility Methods
  collectFormData() {
    const data = {};
    $('#visaForm').find('input, select, textarea').each(function() {
      const $this = $(this);
      data[$this.attr('name')] = $this.val();
    });
    return data;
  }

  toggleAutoSave() {
    this.autoSaveEnabled = !this.autoSaveEnabled;
    const status = this.autoSaveEnabled ? 'ON' : 'OFF';
    $('#autoSaveToggle').html(`<i class="bx bx-save me-1"></i>Auto-save: ${status}`);
  }
}

// Initialize the advanced form
let advancedForm;
$(document).ready(function() {
  advancedForm = new AdvancedVisaForm();
  
  // Load saved draft if exists
  const savedDraft = localStorage.getItem('visa_form_draft');
  if (savedDraft) {
    const data = JSON.parse(savedDraft);
    // Populate form with saved data
    Object.keys(data).forEach(key => {
      $(`[name="${key}"]`).val(data[key]);
    });
    
    // Show notification
    $('#autoSaveIndicator').show();
    $('#autoSaveText').text('✓ Brouillon restauré');
    setTimeout(() => {
      $('#autoSaveIndicator').fadeOut();
    }, 3000);
  }
});
</script>
@endpush
