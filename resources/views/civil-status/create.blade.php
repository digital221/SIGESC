@extends('layouts/contentNavbarLayout')

@section('title', 'Nouvel enregistrement - État Civil')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Advanced Header with Progress -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="card-header border-0 pb-0">
          <div class="d-flex justify-content-between align-items-start w-100">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center mb-2">
                <i class="bx bx-file-blank me-2 fs-4"></i>
                <h4 class="mb-0 text-white">Nouvel enregistrement d'état civil</h4>
                <span class="badge bg-light text-dark ms-3" id="formStep">Étape 1/4</span>
              </div>
              <p class="mb-3 text-white-50">Créer un nouvel enregistrement de type {{ ucfirst($type) }}</p>
              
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
              
              <a href="{{ route('civil-status.index') }}" class="btn btn-outline-light">
                <i class="bx bx-arrow-back me-1"></i>
                Retour
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Formulaire -->
  <form action="{{ route('civil-status.store') }}" method="POST" id="civilStatusForm">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    
    <div class="row">
      <!-- Informations générales -->
      <div class="col-md-8">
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
                <select name="type" class="form-select" onchange="updateFormFields(this.value)">
                  <option value="birth" {{ $type === 'birth' ? 'selected' : '' }}>Déclaration de naissance</option>
                  <option value="marriage" {{ $type === 'marriage' ? 'selected' : '' }}>Acte de mariage</option>
                  <option value="death" {{ $type === 'death' ? 'selected' : '' }}>Acte de décès</option>
                  <option value="transcription" {{ $type === 'transcription' ? 'selected' : '' }}>Transcription d'acte</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Citoyen lié (optionnel)</label>
                <select name="citizen_id" class="form-select" id="citizenSelect">
                  <option value="">Sélectionner un citoyen</option>
                  @foreach($citizens as $citizen)
                    <option value="{{ $citizen->id }}" data-card="{{ $citizen->consular_card_number ?? '' }}">
                      {{ $citizen->first_name }} {{ $citizen->last_name }}
                      @if($citizen->consular_card_number)
                        ({{ $citizen->consular_card_number }})
                      @endif
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Numéro de carte consulaire (optionnel)</label>
                <input type="text" name="consular_card_number" class="form-control" id="consularCardNumber" placeholder="Ex: SEN-2025-001">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Date de l'événement <span class="text-danger">*</span></label>
                <input type="date" name="event_date" class="form-control" required value="{{ old('event_date') }}">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-8 mb-3">
                <label class="form-label">Lieu de l'événement <span class="text-danger">*</span></label>
                <input type="text" name="event_place" class="form-control" required placeholder="Ville, région" value="{{ old('event_place') }}">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Pays <span class="text-danger">*</span></label>
                <input type="text" name="event_country" class="form-control" required value="{{ old('event_country', 'Sénégal') }}">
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
                <input type="text" name="applicant_first_name" class="form-control" required value="{{ old('applicant_first_name') }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="applicant_last_name" class="form-control" required value="{{ old('applicant_last_name') }}">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="applicant_email" class="form-control" value="{{ old('applicant_email') }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="applicant_phone" class="form-control" value="{{ old('applicant_phone') }}">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Adresse</label>
              <textarea name="applicant_address" class="form-control" rows="2" placeholder="Adresse complète du demandeur">{{ old('applicant_address') }}</textarea>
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

        <!-- Advanced Document Upload Section -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-cloud-upload me-2"></i>
              Documents justificatifs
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
                  <small class="text-muted">Formats acceptés: PDF, JPG, PNG, DOC, DOCX (max 5MB par fichier)</small>
                </div>
              </div>
            </div>

            <!-- File Preview Area -->
            <div id="filePreviewArea" class="row" style="display: none;"></div>

            <!-- Document Checklist -->
            <div class="mt-4">
              <h6 class="mb-3">
                <i class="bx bx-list-check me-2"></i>
                Documents requis selon le type d'acte
              </h6>
              <div id="documentChecklist" class="row">
                <!-- Checklist will be populated by JavaScript -->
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
                    Signez dans la zone à gauche avec votre souris ou votre doigt sur mobile.
                  </small>
                </div>
              </div>
            </div>
            <input type="hidden" id="signatureData" name="signature_data">
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-md-4">
        <!-- Progress Summary -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-chart-pie me-2"></i>
              Résumé de progression
            </h6>
          </div>
          <div class="card-body">
            <div class="progress-summary">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">Informations générales</small>
                <span class="badge bg-light text-dark" id="generalInfoProgress">0%</span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">Détails spécifiques</small>
                <span class="badge bg-light text-dark" id="specificDetailsProgress">0%</span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">Documents</small>
                <span class="badge bg-light text-dark" id="documentsProgress">0%</span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <small class="text-muted">Signature</small>
                <span class="badge bg-light text-dark" id="signatureProgress">0%</span>
              </div>
              <div class="text-center">
                <div class="progress mb-2" style="height: 8px;">
                  <div class="progress-bar bg-gradient-primary" id="overallProgress" style="width: 0%;"></div>
                </div>
                <small class="text-muted">Progression globale: <span id="overallPercentage">0%</span></small>
              </div>
            </div>
          </div>
        </div>

        <!-- Automatic Calculations -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="mb-0">
              <i class="bx bx-calculator me-2"></i>
              Calculs automatiques
            </h6>
          </div>
          <div class="card-body">
            <div class="calculation-item d-flex justify-content-between align-items-center mb-3">
              <div>
                <small class="text-muted">Frais consulaires</small>
                <div class="fw-bold text-primary" id="calculatedFees">25€</div>
              </div>
              <i class="bx bx-money text-primary"></i>
            </div>
            <div class="calculation-item d-flex justify-content-between align-items-center mb-3">
              <div>
                <small class="text-muted">Délai de traitement</small>
                <div class="fw-bold text-info" id="processingTime">10-15 jours</div>
              </div>
              <i class="bx bx-time text-info"></i>
            </div>
            <div class="calculation-item d-flex justify-content-between align-items-center mb-3">
              <div>
                <small class="text-muted">Numéro généré</small>
                <div class="fw-bold text-success" id="generatedNumber">EC-2025-AMB-0001</div>
              </div>
              <i class="bx bx-hash text-success"></i>
            </div>
            <div class="calculation-item d-flex justify-content-between align-items-center">
              <div>
                <small class="text-muted">Validité</small>
                <div class="fw-bold text-warning" id="validityPeriod">Permanente</div>
              </div>
              <i class="bx bx-calendar text-warning"></i>
            </div>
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
                <option value="pickup" {{ old('delivery_method', 'pickup') === 'pickup' ? 'selected' : '' }}>Retrait au consulat</option>
                <option value="mail" {{ old('delivery_method') === 'mail' ? 'selected' : '' }}>Envoi postal</option>
                <option value="diplomatic_bag" {{ old('delivery_method') === 'diplomatic_bag' ? 'selected' : '' }}>Valise diplomatique</option>
              </select>
            </div>
            
            <div class="mb-3" id="deliveryAddressGroup" style="display: none;">
              <label class="form-label">Adresse de livraison</label>
              <textarea name="delivery_address" class="form-control" rows="3" placeholder="Adresse complète pour l'envoi">{{ old('delivery_address') }}</textarea>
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
              <input type="number" name="fees_amount" class="form-control" min="0" step="0.01" value="{{ old('fees_amount', '0') }}">
              <small class="text-muted">Laisser 0 si gratuit ou exonéré</small>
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
                <li>Remplissez tous les champs obligatoires (*)</li>
                <li>Uploadez les documents justificatifs</li>
                <li>Signez électroniquement le formulaire</li>
                <li>Vérifiez les calculs automatiques</li>
              </ul>
            </div>
            
            <button type="submit" name="action" value="draft" class="btn btn-outline-secondary w-100 mb-2">
              <i class="bx bx-save me-1"></i>
              Enregistrer en brouillon
            </button>
            <button type="submit" name="action" value="submit" class="btn btn-primary w-100" id="submitButton" disabled>
              <i class="bx bx-send me-1"></i>
              Soumettre pour validation
            </button>
            
            <div class="mt-3 text-center">
              <small class="text-muted">Progression requise: <span class="fw-bold text-primary">80%</span> minimum</small>
            </div>
          </div>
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
        class AdvancedCivilStatusForm {
            constructor() {
                this.uploadedFiles = [];
                this.signaturePad = null;
                this.autoSaveInterval = null;
                this.formType = '{{ $type }}';
                this.init();
            }

            init() {
                this.initializeSignaturePad();
                this.setupEventListeners();
                this.setupAutoSave();
                this.setupKeyboardShortcuts();
                this.updateFormFields(this.formType);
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
                // Citizen selection
                const citizenSelect = document.getElementById('citizenSelect');
                if (citizenSelect) {
                    citizenSelect.addEventListener('change', (e) => {
                        const selectedOption = e.target.options[e.target.selectedIndex];
                        const cardNumber = selectedOption.getAttribute('data-card');
                        document.getElementById('consularCardNumber').value = cardNumber || '';
                        this.updateProgress();
                    });
                }

                // Delivery method
                const deliveryMethod = document.querySelector('select[name="delivery_method"]');
                if (deliveryMethod) {
                    deliveryMethod.addEventListener('change', (e) => {
                        this.toggleDeliveryAddress(e.target.value);
                    });
                    this.toggleDeliveryAddress(deliveryMethod.value);
                }

                // Form inputs for progress tracking
                const formInputs = document.querySelectorAll('input, select, textarea');
                formInputs.forEach(input => {
                    input.addEventListener('input', () => this.updateProgress());
                    input.addEventListener('change', () => this.updateProgress());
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

                // Type change
                const typeSelect = document.querySelector('select[name="type"]');
                if (typeSelect) {
                    typeSelect.addEventListener('change', (e) => {
                        this.updateFormFields(e.target.value);
                        this.updateCalculations();
                        this.updateDocumentChecklist(e.target.value);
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
                if (!document.getElementById('autoSaveToggle').checked) return;

                const formData = new FormData(document.getElementById('civilStatusForm'));
                const data = {};
                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }

                localStorage.setItem('civil_status_form_draft', JSON.stringify(data));
                
                // Show save indicator
                const indicator = document.getElementById('autoSaveIndicator');
                const text = document.getElementById('autoSaveText');
                indicator.classList.remove('d-none');
                indicator.classList.add('d-flex');
                text.textContent = '✓ Sauvegardé';
                
                setTimeout(() => {
                    indicator.classList.add('d-none');
                    indicator.classList.remove('d-flex');
                }, 2000);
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
                if (helpPanel.style.display === 'none') {
                    helpPanel.style.display = 'block';
                } else {
                    helpPanel.style.display = 'none';
                }
            }

            toggleDeliveryAddress(method) {
                const addressGroup = document.getElementById('deliveryAddressGroup');
                if (method === 'mail' || method === 'diplomatic_bag') {
                    addressGroup.style.display = 'block';
                    addressGroup.querySelector('textarea').required = true;
                } else {
                    addressGroup.style.display = 'none';
                    addressGroup.querySelector('textarea').required = false;
                }
            }

            updateProgress() {
                let totalProgress = 0;
                let generalInfo = 0;
                let specificDetails = 0;
                let documents = 0;
                let signature = 0;

                // General info progress (40%)
                const requiredGeneralFields = document.querySelectorAll('#civilStatusForm input[required], #civilStatusForm select[required]');
                let filledGeneralFields = 0;
                requiredGeneralFields.forEach(field => {
                    if (field.value.trim() !== '') filledGeneralFields++;
                });
                generalInfo = requiredGeneralFields.length > 0 ? (filledGeneralFields / requiredGeneralFields.length) * 100 : 0;

                // Specific details progress (25%)
                const specificInputs = document.querySelectorAll('#specificDetailsContent input, #specificDetailsContent select');
                let filledSpecificFields = 0;
                specificInputs.forEach(field => {
                    if (field.value.trim() !== '') filledSpecificFields++;
                });
                specificDetails = specificInputs.length > 0 ? (filledSpecificFields / specificInputs.length) * 100 : 0;

                // Documents progress (25%)
                documents = this.uploadedFiles.length > 0 ? Math.min((this.uploadedFiles.length / 3) * 100, 100) : 0;

                // Signature progress (10%)
                signature = (this.signaturePad && !this.signaturePad.isEmpty()) ? 100 : 0;

                // Calculate total progress
                totalProgress = (generalInfo * 0.4) + (specificDetails * 0.25) + (documents * 0.25) + (signature * 0.1);

                // Update UI
                document.getElementById('generalInfoProgress').textContent = Math.round(generalInfo) + '%';
                document.getElementById('specificDetailsProgress').textContent = Math.round(specificDetails) + '%';
                document.getElementById('documentsProgress').textContent = Math.round(documents) + '%';
                document.getElementById('signatureProgress').textContent = Math.round(signature) + '%';
                document.getElementById('overallProgress').style.width = totalProgress + '%';
                document.getElementById('overallPercentage').textContent = Math.round(totalProgress) + '%';
                document.getElementById('progressBar').style.width = totalProgress + '%';
                document.getElementById('progressText').textContent = Math.round(totalProgress) + '%';

                // Update step indicator
                let step = 1;
                if (generalInfo > 50) step = 2;
                if (specificDetails > 50) step = 3;
                if (documents > 0 || signature > 0) step = 4;
                document.getElementById('formStep').textContent = `Étape ${step}/4`;

                // Enable/disable submit button
                const submitButton = document.getElementById('submitButton');
                if (submitButton) {
                    submitButton.disabled = totalProgress < 80;
                }
            }

            updateCalculations() {
                const type = document.querySelector('select[name="type"]').value;
                let fees = 25;
                let processingTime = '10-15 jours';
                let validity = 'Permanente';

                switch(type) {
                    case 'birth':
                        fees = 25;
                        processingTime = '10-15 jours';
                        break;
                    case 'marriage':
                        fees = 30;
                        processingTime = '15-20 jours';
                        break;
                    case 'death':
                        fees = 20;
                        processingTime = '5-10 jours';
                        break;
                    case 'transcription':
                        fees = 35;
                        processingTime = '20-25 jours';
                        break;
                }

                document.getElementById('calculatedFees').textContent = fees + '€';
                document.getElementById('processingTime').textContent = processingTime;
                document.getElementById('validityPeriod').textContent = validity;
                document.querySelector('input[name="fees_amount"]').value = fees;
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

            updateDocumentChecklist(type) {
                const checklist = document.getElementById('documentChecklist');
                let documents = [];

                switch(type) {
                    case 'birth':
                        documents = [
                            { name: 'Déclaration de naissance', icon: 'bx-file' },
                            { name: 'Pièce d\'identité des parents', icon: 'bx-id-card' },
                            { name: 'Certificat médical', icon: 'bx-health' }
                        ];
                        break;
                    case 'marriage':
                        documents = [
                            { name: 'Acte de naissance des époux', icon: 'bx-file' },
                            { name: 'Certificat de célibat', icon: 'bx-heart' },
                            { name: 'Pièces d\'identité', icon: 'bx-id-card' }
                        ];
                        break;
                    case 'death':
                        documents = [
                            { name: 'Certificat de décès', icon: 'bx-file' },
                            { name: 'Pièce d\'identité du défunt', icon: 'bx-id-card' },
                            { name: 'Acte de naissance', icon: 'bx-file-blank' }
                        ];
                        break;
                    case 'transcription':
                        documents = [
                            { name: 'Acte original à transcrire', icon: 'bx-file' },
                            { name: 'Traduction certifiée', icon: 'bx-book' },
                            { name: 'Apostille ou légalisation', icon: 'bx-certification' }
                        ];
                        break;
                }

                checklist.innerHTML = documents.map(doc => `
                    <div class="col-md-6 mb-2">
                        <div class="d-flex align-items-center">
                            <i class="bx ${doc.icon} text-primary me-2"></i>
                            <small class="text-muted">${doc.name}</small>
                        </div>
                    </div>
                `).join('');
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
                const maxSize = 5 * 1024 * 1024; // 5MB
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                
                if (file.size > maxSize) {
                    alert(`Le fichier ${file.name} est trop volumineux (max 5MB)`);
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
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="advancedCivilForm.removeFile('${file.name}')">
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

        // Global functions for compatibility
        function updateFormFields(type) {
  const title = document.getElementById('specificDetailsTitle');
  const content = document.getElementById('specificDetailsContent');
  
  let html = '';
  
  switch(type) {
    case 'birth':
      title.textContent = 'Détails de la naissance';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Prénom de l'enfant <span class="text-danger">*</span></label>
            <input type="text" name="record_details[child_first_name]" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de l'enfant <span class="text-danger">*</span></label>
            <input type="text" name="record_details[child_last_name]" class="form-control" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Sexe <span class="text-danger">*</span></label>
            <select name="record_details[child_gender]" class="form-select" required>
              <option value="">Sélectionner</option>
              <option value="M">Masculin</option>
              <option value="F">Féminin</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Heure de naissance</label>
            <input type="time" name="record_details[birth_time]" class="form-control">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom du père</label>
            <input type="text" name="record_details[father_name]" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de la mère</label>
            <input type="text" name="record_details[mother_name]" class="form-control">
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
            <input type="text" name="record_details[husband_name]" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom de l'épouse <span class="text-danger">*</span></label>
            <input type="text" name="record_details[wife_name]" class="form-control" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance époux</label>
            <input type="date" name="record_details[husband_birth_date]" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance épouse</label>
            <input type="date" name="record_details[wife_birth_date]" class="form-control">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Témoins</label>
          <textarea name="record_details[witnesses]" class="form-control" rows="2" placeholder="Noms des témoins"></textarea>
        </div>
      `;
      break;
      
    case 'death':
      title.textContent = 'Détails du décès';
      html = `
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom du défunt <span class="text-danger">*</span></label>
            <input type="text" name="record_details[deceased_name]" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="record_details[birth_date]" class="form-control">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Heure du décès</label>
            <input type="time" name="record_details[death_time]" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Cause du décès</label>
            <input type="text" name="record_details[cause_of_death]" class="form-control">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nom du déclarant</label>
          <input type="text" name="record_details[declarant_name]" class="form-control">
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
              <option value="birth">Acte de naissance</option>
              <option value="marriage">Acte de mariage</option>
              <option value="death">Acte de décès</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Pays d'origine <span class="text-danger">*</span></label>
            <input type="text" name="record_details[origin_country]" class="form-control" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Numéro de l'acte original</label>
            <input type="text" name="record_details[original_number]" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date de l'acte original</label>
            <input type="date" name="record_details[original_date]" class="form-control">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Autorité émettrice</label>
          <input type="text" name="record_details[issuing_authority]" class="form-control">
        </div>
      `;
      break;
  }
  
  content.innerHTML = html;
  
  // Update document checklist and calculations if advanced form is initialized
  if (window.advancedCivilForm) {
    window.advancedCivilForm.updateDocumentChecklist(type);
    window.advancedCivilForm.updateCalculations();
    window.advancedCivilForm.updateProgress();
  }
}

        // Initialize the advanced form
        let advancedCivilForm;
        $(document).ready(function() {
            advancedCivilForm = new AdvancedCivilStatusForm();
            window.advancedCivilForm = advancedCivilForm;
            
            // Setup file upload handlers
            advancedCivilForm.setupFileUpload();
            
            // Load saved draft if exists
            const savedDraft = localStorage.getItem('civil_status_form_draft');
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
                    advancedCivilForm.updateProgress();
                }, 100);
            }
        });
    </script>
@endpush
