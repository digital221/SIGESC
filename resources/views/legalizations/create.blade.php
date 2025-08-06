@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvelle Demande de Légalisation')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Advanced Header with Progress -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white;">
        <div class="card-header border-0 pb-0">
          <div class="d-flex justify-content-between align-items-start w-100">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center mb-2">
                <i class="bx bx-certification me-2 fs-4"></i>
                <h4 class="mb-0 text-white">Nouvelle Demande de Légalisation</h4>
                <span class="badge bg-light text-dark ms-3" id="formStep">Étape 1/5</span>
              </div>
              <p class="mb-3 text-white-50">Créer une nouvelle demande de légalisation de document</p>
              
              <!-- Progress Bar -->
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-white-75">Progression du formulaire</small>
                  <small class="text-white-75" id="progressText">0%</small>
                </div>
                <div class="progress" style="height: 6px; background: rgba(255,255,255,0.2);">
                  <div class="progress-bar bg-success" id="progressBar" style="width: 0%; transition: width 0.3s ease;"></div>
                </div>
              </div>
            </div>
            
            <div class="d-flex gap-2">
              <!-- Help Toggle -->
              <button type="button" class="btn btn-outline-light btn-sm" id="helpToggle" title="Aide contextuelle (F1)">
                <i class="bx bx-help-circle"></i>
              </button>
              
              <!-- Auto-save Toggle -->
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="autoSaveToggle" checked>
                <label class="form-check-label text-white-75" for="autoSaveToggle">Auto-save</label>
              </div>
              
              <!-- Auto-save Indicator -->
              <div id="autoSaveIndicator" class="d-none align-items-center">
                <div class="spinner-border spinner-border-sm text-light me-2" role="status"></div>
                <small class="text-white-75" id="autoSaveText">Sauvegarde...</small>
              </div>
              
              <a href="{{ route('legalizations.index') }}" class="btn btn-outline-light">
                <i class="bx bx-arrow-back me-1"></i>
                Retour
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form -->
  <form action="{{ route('legalizations.store') }}" method="POST" id="legalizationForm">
    @csrf
    
    <!-- Type et Catégorie -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-category me-2"></i>
          Type de Légalisation
        </h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="legalization_type" class="form-label">Type de légalisation <span class="text-danger">*</span></label>
            <select class="form-select @error('legalization_type') is-invalid @enderror" id="legalization_type" name="legalization_type" required>
              <option value="">Sélectionner le type</option>
              <option value="apostille" {{ old('legalization_type') == 'apostille' ? 'selected' : '' }}>Apostille</option>
              <option value="consular_legalization" {{ old('legalization_type') == 'consular_legalization' ? 'selected' : '' }}>Légalisation consulaire</option>
              <option value="authentication" {{ old('legalization_type') == 'authentication' ? 'selected' : '' }}>Authentification</option>
              <option value="certification" {{ old('legalization_type') == 'certification' ? 'selected' : '' }}>Certification</option>
              <option value="translation_certification" {{ old('legalization_type') == 'translation_certification' ? 'selected' : '' }}>Certification de traduction</option>
            </select>
            @error('legalization_type')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="document_category" class="form-label">Catégorie de document <span class="text-danger">*</span></label>
            <select class="form-select @error('document_category') is-invalid @enderror" id="document_category" name="document_category" required>
              <option value="">Sélectionner la catégorie</option>
              <option value="civil_status" {{ old('document_category') == 'civil_status' ? 'selected' : '' }}>État civil</option>
              <option value="educational" {{ old('document_category') == 'educational' ? 'selected' : '' }}>Éducatif</option>
              <option value="commercial" {{ old('document_category') == 'commercial' ? 'selected' : '' }}>Commercial</option>
              <option value="judicial" {{ old('document_category') == 'judicial' ? 'selected' : '' }}>Judiciaire</option>
              <option value="administrative" {{ old('document_category') == 'administrative' ? 'selected' : '' }}>Administratif</option>
              <option value="medical" {{ old('document_category') == 'medical' ? 'selected' : '' }}>Médical</option>
              <option value="other" {{ old('document_category') == 'other' ? 'selected' : '' }}>Autre</option>
            </select>
            @error('document_category')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Informations du Demandeur -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-user me-2"></i>
          Informations du Demandeur
        </h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="applicant_first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_first_name') is-invalid @enderror" 
                   id="applicant_first_name" name="applicant_first_name" value="{{ old('applicant_first_name') }}" required>
            @error('applicant_first_name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="applicant_last_name" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_last_name') is-invalid @enderror" 
                   id="applicant_last_name" name="applicant_last_name" value="{{ old('applicant_last_name') }}" required>
            @error('applicant_last_name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <label for="applicant_address" class="form-label">Adresse <span class="text-danger">*</span></label>
            <textarea class="form-control @error('applicant_address') is-invalid @enderror" 
                      id="applicant_address" name="applicant_address" rows="2" required>{{ old('applicant_address') }}</textarea>
            @error('applicant_address')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="applicant_city" class="form-label">Ville <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_city') is-invalid @enderror" 
                   id="applicant_city" name="applicant_city" value="{{ old('applicant_city') }}" required>
            @error('applicant_city')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_country" class="form-label">Pays <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('applicant_country') is-invalid @enderror" 
                   id="applicant_country" name="applicant_country" value="{{ old('applicant_country') }}" required>
            @error('applicant_country')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="applicant_phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
            <input type="tel" class="form-control @error('applicant_phone') is-invalid @enderror" 
                   id="applicant_phone" name="applicant_phone" value="{{ old('applicant_phone') }}" required>
            @error('applicant_phone')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="applicant_email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('applicant_email') is-invalid @enderror" 
                   id="applicant_email" name="applicant_email" value="{{ old('applicant_email') }}" required>
            @error('applicant_email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="applicant_nationality" class="form-label">Nationalité</label>
            <input type="text" class="form-control @error('applicant_nationality') is-invalid @enderror" 
                   id="applicant_nationality" name="applicant_nationality" value="{{ old('applicant_nationality') }}">
            @error('applicant_nationality')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Informations du Document -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-file me-2"></i>
          Informations du Document
        </h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-8 mb-3">
            <label for="document_title" class="form-label">Titre du document <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('document_title') is-invalid @enderror" 
                   id="document_title" name="document_title" value="{{ old('document_title') }}" 
                   placeholder="Ex: Acte de naissance, Diplôme, Contrat..." required>
            @error('document_title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4 mb-3">
            <label for="document_language" class="form-label">Langue du document <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('document_language') is-invalid @enderror" 
                   id="document_language" name="document_language" value="{{ old('document_language') }}" 
                   placeholder="Ex: Français, Anglais..." required>
            @error('document_language')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="intended_use" class="form-label">Usage prévu <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('intended_use') is-invalid @enderror" 
                   id="intended_use" name="intended_use" value="{{ old('intended_use') }}" 
                   placeholder="Ex: Mariage, Études, Travail..." required>
            @error('intended_use')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="destination_country" class="form-label">Pays de destination <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('destination_country') is-invalid @enderror" 
                   id="destination_country" name="destination_country" value="{{ old('destination_country') }}" 
                   placeholder="Ex: États-Unis, Canada..." required>
            @error('destination_country')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="number_of_copies" class="form-label">Nombre de copies <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('number_of_copies') is-invalid @enderror" 
                   id="number_of_copies" name="number_of_copies" value="{{ old('number_of_copies', 1) }}" 
                   min="1" max="10" required>
            @error('number_of_copies')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="priority_level" class="form-label">Priorité <span class="text-danger">*</span></label>
            <select class="form-select @error('priority_level') is-invalid @enderror" id="priority_level" name="priority_level" required>
              <option value="normal" {{ old('priority_level', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
              <option value="high" {{ old('priority_level') == 'high' ? 'selected' : '' }}>Élevé</option>
              <option value="urgent" {{ old('priority_level') == 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
            @error('priority_level')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-3 mb-3">
            <div class="form-check mt-4">
              <input class="form-check-input @error('translation_required') is-invalid @enderror" 
                     type="checkbox" id="translation_required" name="translation_required" value="1" 
                     {{ old('translation_required') ? 'checked' : '' }}>
              <label class="form-check-label" for="translation_required">
                Traduction requise
              </label>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="form-check mt-4">
              <input class="form-check-input @error('is_urgent') is-invalid @enderror" 
                     type="checkbox" id="is_urgent" name="is_urgent" value="1" 
                     {{ old('is_urgent') ? 'checked' : '' }}>
              <label class="form-check-label" for="is_urgent">
                <span class="badge bg-danger">Urgent</span>
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Advanced Document Upload Section -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-cloud-upload me-2"></i>
          Documents à légaliser
          <span class="badge bg-primary ms-2" id="uploadedCount">0 fichier(s)</span>
        </h6>
      </div>
      <div class="card-body">
        <!-- Upload Zone -->
        <div class="upload-zone border-2 border-dashed border-primary rounded p-4 text-center mb-4" 
             id="uploadZone" 
             style="transition: all 0.3s ease; cursor: pointer;"
             ondrop="dropHandler(event)" 
             ondragover="dragOverHandler(event)"
             ondragenter="dragEnterHandler(event)"
             ondragleave="dragLeaveHandler(event)">
          <div class="upload-content">
            <i class="bx bx-cloud-upload display-4 text-primary mb-3"></i>
            <h5 class="mb-2">Glissez vos documents ici</h5>
            <p class="text-muted mb-3">ou cliquez pour sélectionner des fichiers</p>
            <button type="button" class="btn btn-primary" onclick="document.getElementById('fileInput').click()">
              <i class="bx bx-plus me-1"></i>Sélectionner des fichiers
            </button>
            <input type="file" id="fileInput" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;" onchange="handleFileSelect(event)">
            <div class="mt-3">
              <small class="text-muted">Formats acceptés: PDF, JPG, PNG, DOC, DOCX (max 10MB par fichier)</small>
            </div>
          </div>
        </div>

        <!-- File Preview Area -->
        <div id="filePreviewArea" class="row" style="display: none;"></div>

        <!-- Document Requirements -->
        <div class="mt-4">
          <h6 class="mb-3">
            <i class="bx bx-list-check me-2"></i>
            Documents requis pour la légalisation
          </h6>
          <div id="documentRequirements" class="row">
            <div class="col-md-6 mb-2">
              <div class="d-flex align-items-center">
                <i class="bx bx-file text-primary me-2"></i>
                <small class="text-muted">Document original ou copie certifiée</small>
              </div>
            </div>
            <div class="col-md-6 mb-2">
              <div class="d-flex align-items-center">
                <i class="bx bx-id-card text-primary me-2"></i>
                <small class="text-muted">Pièce d'identité du demandeur</small>
              </div>
            </div>
            <div class="col-md-6 mb-2">
              <div class="d-flex align-items-center">
                <i class="bx bx-book text-primary me-2"></i>
                <small class="text-muted">Traduction certifiée (si nécessaire)</small>
              </div>
            </div>
            <div class="col-md-6 mb-2">
              <div class="d-flex align-items-center">
                <i class="bx bx-receipt text-primary me-2"></i>
                <small class="text-muted">Justificatif de paiement</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Electronic Signature Section -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-edit me-2"></i>
          Signature électronique du demandeur
          <span class="badge bg-success ms-2" id="signatureStatus" style="display: none;">✓ Signée</span>
        </h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-8">
            <div class="signature-pad-container border rounded p-3 mb-3" style="background: #f8f9fa;">
              <canvas id="signaturePad" width="500" height="200" style="border: 1px dashed #dee2e6; background: white; cursor: crosshair;"></canvas>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature">
                <i class="bx bx-eraser me-1"></i>Effacer
              </button>
              <button type="button" class="btn btn-primary btn-sm" id="saveSignature">
                <i class="bx bx-save me-1"></i>Sauvegarder
              </button>
            </div>
          </div>
          <div class="col-md-4">
            <div class="signature-preview border rounded p-3" style="background: #f8f9fa; min-height: 200px;">
              <h6 class="mb-3">Aperçu de la signature</h6>
              <div id="signaturePreview" class="text-center text-muted">
                <i class="bx bx-edit display-4 mb-2"></i>
                <p>Aucune signature</p>
              </div>
            </div>
            <div class="mt-3">
              <small class="text-muted">
                <i class="bx bx-info-circle me-1"></i>
                En signant, vous certifiez l'authenticité des informations fournies.
              </small>
            </div>
          </div>
        </div>
        <input type="hidden" id="signatureData" name="signature_data">
      </div>
    </div>

    <!-- Informations Administratives -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-building me-2"></i>
          Informations Administratives
        </h6>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="department_id" class="form-label">Département <span class="text-danger">*</span></label>
            <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
              <option value="">Sélectionner le département</option>
              @foreach($departments as $department)
              <option value="{{ $department->id }}" {{ old('department_id', 4) == $department->id ? 'selected' : '' }}>
                {{ $department->name }}
              </option>
              @endforeach
            </select>
            @error('department_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="consular_post_id" class="form-label">Poste consulaire <span class="text-danger">*</span></label>
            <select class="form-select @error('consular_post_id') is-invalid @enderror" id="consular_post_id" name="consular_post_id" required>
              <option value="">Sélectionner le poste</option>
              @foreach($consularPosts as $post)
              <option value="{{ $post->id }}" {{ old('consular_post_id', auth()->user()->consular_post_id) == $post->id ? 'selected' : '' }}>
                {{ $post->name }}
              </option>
              @endforeach
            </select>
            @error('consular_post_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <label for="base_fee" class="form-label">Frais de base (€)</label>
            <input type="number" class="form-control @error('base_fee') is-invalid @enderror" 
                   id="base_fee" name="base_fee" value="{{ old('base_fee', 25.00) }}" 
                   min="0" step="0.01">
            @error('base_fee')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="translation_fee" class="form-label">Frais traduction (€)</label>
            <input type="number" class="form-control @error('translation_fee') is-invalid @enderror" 
                   id="translation_fee" name="translation_fee" value="{{ old('translation_fee', 0) }}" 
                   min="0" step="0.01">
            @error('translation_fee')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-3 mb-3">
            <label for="urgency_fee" class="form-label">Frais urgence (€)</label>
            <input type="number" class="form-control @error('urgency_fee') is-invalid @enderror" 
                   id="urgency_fee" name="urgency_fee" value="{{ old('urgency_fee', 0) }}" 
                   min="0" step="0.01">
            @error('urgency_fee')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Total (€)</label>
            <input type="text" class="form-control" id="total_display" value="25.00" readonly>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="card">
      <div class="card-body">
        <!-- Help Panel (Initially Hidden) -->
        <div id="helpPanel" class="alert alert-info mb-3" style="display: none;">
          <h6><i class="bx bx-help-circle me-2"></i>Aide contextuelle</h6>
          <ul class="mb-0 small">
            <li>Sélectionnez le type de légalisation approprié</li>
            <li>Remplissez toutes les informations du demandeur</li>
            <li>Uploadez les documents à légaliser</li>
            <li>Signez électroniquement la demande</li>
            <li>Vérifiez les frais calculés automatiquement</li>
          </ul>
        </div>
        
        <div class="d-flex justify-content-between">
          <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-x me-1"></i>
            Annuler
          </a>
          <div>
            <button type="submit" name="action" value="draft" class="btn btn-outline-primary me-2">
              <i class="bx bx-save me-1"></i>
              Enregistrer en brouillon
            </button>
            <button type="submit" name="action" value="submit" class="btn btn-primary" id="submitButton" disabled>
              <i class="bx bx-send me-1"></i>
              Créer la Demande
            </button>
          </div>
        </div>
        
        <div class="mt-3 text-center">
          <small class="text-muted">Progression requise: <span class="fw-bold text-primary">85%</span> minimum</small>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
    <!-- SignaturePad Library -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    
    <script>
        class AdvancedLegalizationForm {
            constructor() {
                this.uploadedFiles = [];
                this.signaturePad = null;
                this.autoSaveInterval = null;
                this.init();
            }

            init() {
                this.initializeSignaturePad();
                this.setupEventListeners();
                this.setupAutoSave();
                this.setupKeyboardShortcuts();
                this.updateProgress();
                this.updateCalculations();
            }

            initializeSignaturePad() {
                const canvas = document.getElementById('signaturePad');
                if (canvas) {
                    this.signaturePad = new SignaturePad(canvas, {
                        backgroundColor: 'rgba(255, 255, 255, 0)',
                        penColor: 'rgb(0, 0, 0)'
                    });
                    
                    this.signaturePad.addEventListener('endStroke', () => {
                        this.updateProgress();
                    });
                }
            }

            setupEventListeners() {
                // Form inputs for progress tracking
                const formInputs = document.querySelectorAll('input, select, textarea');
                formInputs.forEach(input => {
                    input.addEventListener('input', () => {
                        this.updateProgress();
                        this.updateCalculations();
                    });
                    input.addEventListener('change', () => {
                        this.updateProgress();
                        this.updateCalculations();
                    });
                });

                // Help toggle
                document.getElementById('helpToggle')?.addEventListener('click', () => {
                    this.toggleHelp();
                });

                // Auto-save toggle
                document.getElementById('autoSaveToggle')?.addEventListener('change', (e) => {
                    if (e.target.checked) {
                        this.startAutoSave();
                    } else {
                        this.stopAutoSave();
                    }
                });

                // Signature controls
                document.getElementById('clearSignature')?.addEventListener('click', () => {
                    this.clearSignature();
                });

                document.getElementById('saveSignature')?.addEventListener('click', () => {
                    this.saveSignature();
                });

                // Fee calculation
                const feeInputs = ['base_fee', 'translation_fee', 'urgency_fee'];
                feeInputs.forEach(id => {
                    const input = document.getElementById(id);
                    if (input) {
                        input.addEventListener('input', () => this.calculateTotal());
                    }
                });

                // Translation and urgency checkboxes
                const translationRequired = document.getElementById('translation_required');
                const isUrgent = document.getElementById('is_urgent');
                
                if (translationRequired) {
                    translationRequired.addEventListener('change', (e) => {
                        const translationFee = document.getElementById('translation_fee');
                        if (e.target.checked) {
                            translationFee.value = '15.00';
                        } else {
                            translationFee.value = '0';
                        }
                        this.calculateTotal();
                    });
                }

                if (isUrgent) {
                    isUrgent.addEventListener('change', (e) => {
                        const urgencyFee = document.getElementById('urgency_fee');
                        if (e.target.checked) {
                            urgencyFee.value = '20.00';
                        } else {
                            urgencyFee.value = '0';
                        }
                        this.calculateTotal();
                    });
                }
            }

            setupAutoSave() {
                this.startAutoSave();
            }

            startAutoSave() {
                this.stopAutoSave();
                this.autoSaveInterval = setInterval(() => {
                    this.saveFormData();
                }, 30000); // Every 30 seconds
            }

            stopAutoSave() {
                if (this.autoSaveInterval) {
                    clearInterval(this.autoSaveInterval);
                    this.autoSaveInterval = null;
                }
            }

            saveFormData() {
                if (!document.getElementById('autoSaveToggle')?.checked) return;

                const formData = new FormData(document.getElementById('legalizationForm'));
                const data = {};
                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }

                localStorage.setItem('legalization_form_draft', JSON.stringify(data));
                
                // Show save indicator
                const indicator = document.getElementById('autoSaveIndicator');
                const text = document.getElementById('autoSaveText');
                if (indicator && text) {
                    indicator.classList.remove('d-none');
                    indicator.classList.add('d-flex');
                    text.textContent = '✓ Sauvegardé';
                    
                    setTimeout(() => {
                        indicator.classList.add('d-none');
                        indicator.classList.remove('d-flex');
                    }, 2000);
                }
            }

            setupKeyboardShortcuts() {
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'F1') {
                        e.preventDefault();
                        this.toggleHelp();
                    }
                    if (e.ctrlKey && e.key === 's') {
                        e.preventDefault();
                        this.saveFormData();
                    }
                });
            }

            toggleHelp() {
                const helpPanel = document.getElementById('helpPanel');
                if (helpPanel) {
                    if (helpPanel.style.display === 'none') {
                        helpPanel.style.display = 'block';
                    } else {
                        helpPanel.style.display = 'none';
                    }
                }
            }

            updateProgress() {
                let totalProgress = 0;
                let typeProgress = 0;
                let applicantProgress = 0;
                let documentProgress = 0;
                let uploadProgress = 0;
                let signatureProgress = 0;

                // Type and category progress (15%)
                const typeFields = ['legalization_type', 'document_category'];
                let filledTypeFields = 0;
                typeFields.forEach(fieldName => {
                    const field = document.querySelector(`[name="${fieldName}"]`);
                    if (field && field.value.trim() !== '') filledTypeFields++;
                });
                typeProgress = (filledTypeFields / typeFields.length) * 100;

                // Applicant progress (25%)
                const applicantFields = ['applicant_first_name', 'applicant_last_name', 'applicant_email', 'applicant_phone', 'applicant_city', 'applicant_country'];
                let filledApplicantFields = 0;
                applicantFields.forEach(fieldName => {
                    const field = document.querySelector(`[name="${fieldName}"]`);
                    if (field && field.value.trim() !== '') filledApplicantFields++;
                });
                applicantProgress = (filledApplicantFields / applicantFields.length) * 100;

                // Document details progress (25%)
                const documentFields = ['document_title', 'document_language', 'intended_use', 'destination_country', 'number_of_copies'];
                let filledDocumentFields = 0;
                documentFields.forEach(fieldName => {
                    const field = document.querySelector(`[name="${fieldName}"]`);
                    if (field && field.value.trim() !== '') filledDocumentFields++;
                });
                documentProgress = (filledDocumentFields / documentFields.length) * 100;

                // Upload progress (25%)
                uploadProgress = this.uploadedFiles.length > 0 ? Math.min((this.uploadedFiles.length / 2) * 100, 100) : 0;

                // Signature progress (10%)
                signatureProgress = (this.signaturePad && !this.signaturePad.isEmpty()) ? 100 : 0;

                // Calculate total progress
                totalProgress = (typeProgress * 0.15) + (applicantProgress * 0.25) + (documentProgress * 0.25) + (uploadProgress * 0.25) + (signatureProgress * 0.1);

                // Update UI
                const updateElement = (id, value) => {
                    const element = document.getElementById(id);
                    if (element) element.textContent = Math.round(value) + '%';
                };

                updateElement('typeProgress', typeProgress);
                updateElement('applicantProgress', applicantProgress);
                updateElement('documentProgress', documentProgress);
                updateElement('uploadProgress', uploadProgress);
                updateElement('signatureProgress', signatureProgress);
                updateElement('overallPercentage', totalProgress);
                updateElement('progressText', totalProgress);

                const progressBar = document.getElementById('progressBar');
                const overallProgressBar = document.getElementById('overallProgress');
                if (progressBar) progressBar.style.width = totalProgress + '%';
                if (overallProgressBar) overallProgressBar.style.width = totalProgress + '%';

                // Update step indicator
                let step = 1;
                if (typeProgress > 50) step = 2;
                if (applicantProgress > 50) step = 3;
                if (documentProgress > 50) step = 4;
                if (uploadProgress > 0 || signatureProgress > 0) step = 5;
                
                const stepElement = document.getElementById('formStep');
                if (stepElement) stepElement.textContent = `Étape ${step}/5`;

                // Enable/disable submit button
                const submitButton = document.getElementById('submitButton');
                if (submitButton) {
                    submitButton.disabled = totalProgress < 85;
                }
            }

            updateCalculations() {
                const legalizationType = document.querySelector('select[name="legalization_type"]')?.value;
                const documentCategory = document.querySelector('select[name="document_category"]')?.value;
                
                let baseFee = 25;
                let processingTime = '5-10 jours';
                
                // Calculate fees based on type and category
                switch(legalizationType) {
                    case 'apostille':
                        baseFee = 25;
                        processingTime = '5-7 jours';
                        break;
                    case 'consular_legalization':
                        baseFee = 35;
                        processingTime = '7-10 jours';
                        break;
                    case 'authentication':
                        baseFee = 20;
                        processingTime = '3-5 jours';
                        break;
                    case 'certification':
                        baseFee = 30;
                        processingTime = '5-8 jours';
                        break;
                    case 'translation_certification':
                        baseFee = 40;
                        processingTime = '10-15 jours';
                        break;
                }

                // Adjust based on category
                switch(documentCategory) {
                    case 'educational':
                        baseFee += 5;
                        break;
                    case 'commercial':
                        baseFee += 10;
                        break;
                    case 'judicial':
                        baseFee += 15;
                        break;
                }

                // Update UI
                const calculatedBaseFeeElement = document.getElementById('calculatedBaseFee');
                const processingTimeElement = document.getElementById('processingTime');
                const baseFeeInput = document.getElementById('base_fee');
                
                if (calculatedBaseFeeElement) calculatedBaseFeeElement.textContent = baseFee + '€';
                if (processingTimeElement) processingTimeElement.textContent = processingTime;
                if (baseFeeInput) baseFeeInput.value = baseFee;
                
                this.calculateTotal();
            }

            calculateTotal() {
                const baseFee = parseFloat(document.getElementById('base_fee')?.value) || 0;
                const translationFee = parseFloat(document.getElementById('translation_fee')?.value) || 0;
                const urgencyFee = parseFloat(document.getElementById('urgency_fee')?.value) || 0;
                const total = baseFee + translationFee + urgencyFee;
                
                const totalDisplay = document.getElementById('total_display');
                if (totalDisplay) {
                    totalDisplay.value = total.toFixed(2);
                }
            }

            clearSignature() {
                if (this.signaturePad) {
                    this.signaturePad.clear();
                    document.getElementById('signaturePreview').innerHTML = `
                        <i class="bx bx-edit display-4 mb-2"></i>
                        <p>Aucune signature</p>
                    `;
                    document.getElementById('signatureStatus').style.display = 'none';
                    document.getElementById('signatureData').value = '';
                    this.updateProgress();
                }
            }

            saveSignature() {
                if (this.signaturePad && !this.signaturePad.isEmpty()) {
                    const dataURL = this.signaturePad.toDataURL();
                    document.getElementById('signatureData').value = dataURL;
                    document.getElementById('signaturePreview').innerHTML = `
                        <img src="${dataURL}" alt="Signature" style="max-width: 100%; height: auto; border: 1px solid #dee2e6;">
                    `;
                    document.getElementById('signatureStatus').style.display = 'inline-block';
                    this.updateProgress();
                }
            }

            // File upload handlers
            setupFileUpload() {
                // Add drag and drop handlers
                window.dropHandler = (ev) => {
                    ev.preventDefault();
                    const files = ev.dataTransfer.files;
                    this.handleFiles(files);
                    document.getElementById('uploadZone').classList.remove('border-success');
                };

                window.dragOverHandler = (ev) => {
                    ev.preventDefault();
                };

                window.dragEnterHandler = (ev) => {
                    ev.preventDefault();
                    document.getElementById('uploadZone').classList.add('border-success');
                };

                window.dragLeaveHandler = (ev) => {
                    ev.preventDefault();
                    document.getElementById('uploadZone').classList.remove('border-success');
                };

                window.handleFileSelect = (event) => {
                    this.handleFiles(event.target.files);
                };
            }

            handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (this.validateFile(file)) {
                        this.uploadedFiles.push(file);
                        this.displayFile(file);
                    }
                });
                this.updateProgress();
                document.getElementById('uploadedCount').textContent = `${this.uploadedFiles.length} fichier(s)`;
            }

            validateFile(file) {
                const maxSize = 10 * 1024 * 1024; // 10MB
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                
                if (file.size > maxSize) {
                    alert(`Le fichier ${file.name} est trop volumineux (max 10MB)`);
                    return false;
                }
                
                if (!allowedTypes.includes(file.type)) {
                    alert(`Le format du fichier ${file.name} n'est pas supporté`);
                    return false;
                }
                
                return true;
            }

            displayFile(file) {
                const previewArea = document.getElementById('filePreviewArea');
                previewArea.style.display = 'block';
                
                const fileDiv = document.createElement('div');
                fileDiv.className = 'col-md-6 mb-3';
                fileDiv.innerHTML = `
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-file text-primary me-2"></i>
                                    <div>
                                        <div class="fw-bold small">${file.name}</div>
                                        <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="advancedLegalizationForm.removeFile('${file.name}')">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                previewArea.appendChild(fileDiv);
            }

            removeFile(fileName) {
                this.uploadedFiles = this.uploadedFiles.filter(file => file.name !== fileName);
                const previewArea = document.getElementById('filePreviewArea');
                const fileCards = previewArea.querySelectorAll('.card');
                
                fileCards.forEach(card => {
                    if (card.textContent.includes(fileName)) {
                        card.parentElement.remove();
                    }
                });
                
                if (this.uploadedFiles.length === 0) {
                    previewArea.style.display = 'none';
                }
                
                this.updateProgress();
                document.getElementById('uploadedCount').textContent = `${this.uploadedFiles.length} fichier(s)`;
            }
        }

        // Initialize the advanced form
        let advancedLegalizationForm;
        $(document).ready(function() {
            advancedLegalizationForm = new AdvancedLegalizationForm();
            window.advancedLegalizationForm = advancedLegalizationForm;
            
            // Setup file upload handlers
            advancedLegalizationForm.setupFileUpload();
            
            // Load saved draft if exists
            const savedDraft = localStorage.getItem('legalization_form_draft');
            if (savedDraft) {
                const data = JSON.parse(savedDraft);
                // Populate form with saved data
                Object.keys(data).forEach(key => {
                    const field = $(`[name="${key}"]`);
                    if (field.length) {
                        field.val(data[key]);
                    }
                });
                
                // Show notification
                $('#autoSaveIndicator').removeClass('d-none').addClass('d-flex');
                $('#autoSaveText').text('✓ Brouillon restauré');
                setTimeout(() => {
                    $('#autoSaveIndicator').addClass('d-none').removeClass('d-flex');
                }, 3000);
                
                // Update progress after loading
                setTimeout(() => {
                    advancedLegalizationForm.updateProgress();
                    advancedLegalizationForm.updateCalculations();
                }, 100);
            }
        });
    </script>
@endpush
