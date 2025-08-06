@extends('layouts/contentNavbarLayout')

@section('title', 'Digitalisation Acte de Naissance - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/bs-stepper/bs-stepper.scss',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/bs-stepper/bs-stepper.js',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: 'Sélectionner...',
        allowClear: true
    });

    // Initialize date picker
    $('.flatpickr-date').flatpickr({
        dateFormat: 'Y-m-d',
        locale: 'fr'
    });

    // Initialize stepper
    const wizardNumbered = document.querySelector('.wizard-numbered');
    if (wizardNumbered) {
        const numberedStepper = new Stepper(wizardNumbered);
        
        // Next/Previous buttons
        $(wizardNumbered).find('.btn-next').on('click', function() {
            numberedStepper.next();
        });
        
        $(wizardNumbered).find('.btn-prev').on('click', function() {
            numberedStepper.previous();
        });
    }

    // Form validation and submission
    $('#birthRecordForm').on('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Enregistrer l\'acte ?',
            text: 'Voulez-vous enregistrer cet acte de naissance ?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Enregistrer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header moderne -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-file-document-plus-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Digitalisation Acte de Naissance</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Transcription fidèle des registres papier historiques - Service SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('birth-records.index') }}" class="btn btn-outline-light">
                                <i class="mdi mdi-arrow-left me-1"></i>
                                Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row">
  <!-- Birth Record Form -->
  <div class="col-xl-8 col-lg-7 col-md-7">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Informations de l'Acte de Naissance</h5>
        <small class="text-muted float-end">Saisie manuelle ou assistée par OCR</small>
      </div>
      <div class="card-body">
        <form id="birthRecordForm" method="POST" action="{{ route('birth-records.store') }}" enctype="multipart/form-data">
          @csrf
          
          <!-- Progress Steps -->
          <div class="bs-stepper wizard-numbered mt-2">
            <div class="bs-stepper-header">
              <div class="step" data-target="#registre-info">
                <button type="button" class="step-trigger">
                  <span class="bs-stepper-circle">1</span>
                  <span class="bs-stepper-label mt-1">
                    <span class="bs-stepper-title">Registre</span>
                    <span class="bs-stepper-subtitle">Informations du registre</span>
                  </span>
                </button>
              </div>
              <div class="line">
                <i class="mdi mdi-chevron-right"></i>
              </div>
              <div class="step" data-target="#enfant-info">
                <button type="button" class="step-trigger">
                  <span class="bs-stepper-circle">2</span>
                  <span class="bs-stepper-label mt-1">
                    <span class="bs-stepper-title">Enfant</span>
                    <span class="bs-stepper-subtitle">Identité de l'enfant</span>
                  </span>
                </button>
              </div>
              <div class="line">
                <i class="mdi mdi-chevron-right"></i>
              </div>
              <div class="step" data-target="#parents-info">
                <button type="button" class="step-trigger">
                  <span class="bs-stepper-circle">3</span>
                  <span class="bs-stepper-label mt-1">
                    <span class="bs-stepper-title">Parents</span>
                    <span class="bs-stepper-subtitle">Informations des parents</span>
                  </span>
                </button>
              </div>
              <div class="line">
                <i class="mdi mdi-chevron-right"></i>
              </div>
              <div class="step" data-target="#localisation-info">
                <button type="button" class="step-trigger">
                  <span class="bs-stepper-circle">4</span>
                  <span class="bs-stepper-label mt-1">
                    <span class="bs-stepper-title">Localisation</span>
                    <span class="bs-stepper-subtitle">Informations géographiques</span>
                  </span>
                </button>
              </div>
            </div>
            <div class="bs-stepper-content">
              <!-- Step 1: Registre Information -->
              <div id="registre-info" class="content">
                <div class="content-header mb-3">
                  <h6 class="mb-0">Informations du Registre</h6>
                  <small>Saisissez les informations d'identification du registre</small>
                </div>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="number" id="annee_registre" name="annee_registre" class="form-control" 
                             placeholder="2020" min="1960" max="{{ date('Y') }}" value="{{ old('annee_registre', date('Y')) }}" required />
                      <label for="annee_registre">Année du Registre *</label>
                    </div>
                    @error('annee_registre')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="number" id="numero_registre" name="numero_registre" class="form-control" 
                             placeholder="1" min="1" value="{{ old('numero_registre') }}" required />
                      <label for="numero_registre">Numéro du Registre *</label>
                    </div>
                    <div class="form-text">Numéro séquentiel dans l'année</div>
                    @error('numero_registre')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="numero_registre_lettres" name="numero_registre_lettres" class="form-control" 
                             placeholder="Un" value="{{ old('numero_registre_lettres') }}" />
                      <label for="numero_registre_lettres">Numéro en Lettres (optionnel)</label>
                    </div>
                    <div class="form-text">Transcription en lettres du numéro si mentionnée dans le registre</div>
                  </div>
                </div>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev" disabled>
                    <i class="mdi mdi-arrow-left me-sm-1"></i>
                    <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                  </button>
                  <button class="btn btn-primary btn-next">
                    <span class="align-middle d-sm-inline-block d-none me-sm-1">Suivant</span>
                    <i class="mdi mdi-arrow-right"></i>
                  </button>
                </div>
              </div>

              <!-- Step 2: Child Information -->
              <div id="enfant-info" class="content">
                <div class="content-header mb-3">
                  <h6 class="mb-0">Informations de l'Enfant</h6>
                  <small>Identité complète de l'enfant</small>
                </div>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="prenom_enfant" name="prenom_enfant" class="form-control" 
                             placeholder="Amadou" value="{{ old('prenom_enfant') }}" required />
                      <label for="prenom_enfant">Prénom de l'Enfant *</label>
                    </div>
                    @error('prenom_enfant')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="nom_enfant" name="nom_enfant" class="form-control" 
                             placeholder="FALL" value="{{ old('nom_enfant') }}" required />
                      <label for="nom_enfant">Nom de l'Enfant *</label>
                    </div>
                    @error('nom_enfant')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="date_naissance" name="date_naissance" class="form-control flatpickr-date" 
                             placeholder="jj/mm/aaaa" value="{{ old('date_naissance') }}" required />
                      <label for="date_naissance">Date de Naissance *</label>
                    </div>
                    @error('date_naissance')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="time" id="heure_naissance" name="heure_naissance" class="form-control" 
                             value="{{ old('heure_naissance') }}" />
                      <label for="heure_naissance">Heure de Naissance (optionnel)</label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <select id="sexe" name="sexe" class="form-select" required>
                        <option value="">Sélectionner le sexe</option>
                        <option value="masculin" {{ old('sexe') == 'masculin' ? 'selected' : '' }}>Masculin</option>
                        <option value="feminin" {{ old('sexe') == 'feminin' ? 'selected' : '' }}>Féminin</option>
                      </select>
                      <label for="sexe">Sexe *</label>
                    </div>
                    @error('sexe')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="lieu_naissance" name="lieu_naissance" class="form-control" 
                             placeholder="Dakar" value="{{ old('lieu_naissance') }}" required />
                      <label for="lieu_naissance">Lieu de Naissance *</label>
                    </div>
                    @error('lieu_naissance')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev">
                    <i class="mdi mdi-arrow-left me-sm-1"></i>
                    <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                  </button>
                  <button class="btn btn-primary btn-next">
                    <span class="align-middle d-sm-inline-block d-none me-sm-1">Suivant</span>
                    <i class="mdi mdi-arrow-right"></i>
                  </button>
                </div>
              </div>

              <!-- Step 3: Parents Information -->
              <div id="parents-info" class="content">
                <div class="content-header mb-3">
                  <h6 class="mb-0">Informations des Parents</h6>
                  <small>Identité du père et de la mère</small>
                </div>
                <div class="row g-3">
                  <!-- Père -->
                  <div class="col-12">
                    <h6 class="fw-semibold">Informations du Père</h6>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="prenom_pere" name="prenom_pere" class="form-control" 
                             placeholder="Ibrahim" value="{{ old('prenom_pere') }}" />
                      <label for="prenom_pere">Prénom du Père</label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="nom_pere" name="nom_pere" class="form-control" 
                             placeholder="FALL" value="{{ old('nom_pere') }}" />
                      <label for="nom_pere">Nom du Père</label>
                    </div>
                  </div>
                  
                  <!-- Mère -->
                  <div class="col-12 mt-4">
                    <h6 class="fw-semibold">Informations de la Mère *</h6>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="prenom_mere" name="prenom_mere" class="form-control" 
                             placeholder="Fatou" value="{{ old('prenom_mere') }}" required />
                      <label for="prenom_mere">Prénom de la Mère *</label>
                    </div>
                    @error('prenom_mere')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="nom_mere" name="nom_mere" class="form-control" 
                             placeholder="DIOP" value="{{ old('nom_mere') }}" required />
                      <label for="nom_mere">Nom de la Mère *</label>
                    </div>
                    @error('nom_mere')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev">
                    <i class="mdi mdi-arrow-left me-sm-1"></i>
                    <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                  </button>
                  <button class="btn btn-primary btn-next">
                    <span class="align-middle d-sm-inline-block d-none me-sm-1">Suivant</span>
                    <i class="mdi mdi-arrow-right"></i>
                  </button>
                </div>
              </div>

              <!-- Step 4: Location Information -->
              <div id="localisation-info" class="content">
                <div class="content-header mb-3">
                  <h6 class="mb-0">Informations Géographiques</h6>
                  <small>Centre d'état civil et localisation administrative</small>
                </div>
                <div class="row g-3">
                  <div class="col-12">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="centre" name="centre" class="form-control" 
                             placeholder="Centre d'État Civil de Dakar" value="{{ old('centre') }}" />
                      <label for="centre">Centre d'État Civil</label>
                    </div>
                    <div class="form-text">Centre où l'acte a été enregistré</div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="commune" name="commune" class="form-control" 
                             placeholder="Dakar" value="{{ old('commune') }}" />
                      <label for="commune">Commune</label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="ville" name="ville" class="form-control" 
                             placeholder="Dakar" value="{{ old('ville') }}" />
                      <label for="ville">Ville</label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <input type="text" id="region" name="region" class="form-control" 
                             placeholder="Dakar" value="{{ old('region') }}" />
                      <label for="region">Région</label>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-floating form-floating-outline">
                      <select id="statut" name="statut" class="form-select">
                        <option value="brouillon" {{ old('statut', 'brouillon') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                        <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En Attente de Validation</option>
                      </select>
                      <label for="statut">Statut Initial</label>
                    </div>
                    <div class="form-text">Statut initial de l'acte</div>
                  </div>
                </div>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev">
                    <i class="mdi mdi-arrow-left me-sm-1"></i>
                    <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                  </button>
                  <button type="submit" class="btn btn-success">
                    <i class="mdi mdi-check me-sm-1"></i>
                    <span class="align-middle d-sm-inline-block d-none">Enregistrer l'Acte</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- OCR Assistant & Preview -->
  <div class="col-xl-4 col-lg-5 col-md-5">
    <!-- OCR Upload Card -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Assistant OCR</h5>
        <span class="badge bg-label-info">Optionnel</span>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label for="ocr_document" class="form-label">Document Scanné (PDF)</label>
          <input class="form-control" type="file" id="ocr_document" accept=".pdf" />
          <div class="form-text">Téléchargez un PDF scanné pour extraction automatique des données</div>
        </div>
        <button type="button" class="btn btn-outline-primary w-100" id="processOcr" disabled>
          <i class="mdi mdi-eye-outline me-1"></i>
          Extraire les Données
        </button>
        
        <!-- OCR Results -->
        <div id="ocrResults" class="mt-3" style="display: none;">
          <div class="alert alert-success" role="alert">
            <h6 class="alert-heading mb-1">Extraction Réussie!</h6>
            <p class="mb-0">Données extraites avec <span id="ocrConfidence"></span>% de confiance.</p>
          </div>
          <button type="button" class="btn btn-sm btn-outline-success w-100" id="applyOcrData">
            <i class="mdi mdi-check-all me-1"></i>
            Appliquer les Données
          </button>
        </div>
      </div>
    </div>

    <!-- Preview Card -->
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Aperçu de l'Acte</h5>
      </div>
      <div class="card-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-xl">
            <span class="avatar-initial rounded-circle bg-label-primary">
              <i class="mdi mdi-file-document-outline mdi-24px"></i>
            </span>
          </div>
        </div>
        
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-2">
              <span class="fw-medium me-2">Référence:</span>
              <span id="preview-reference">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Enfant:</span>
              <span id="preview-child">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Date:</span>
              <span id="preview-date">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Sexe:</span>
              <span id="preview-gender">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Lieu:</span>
              <span id="preview-place">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Mère:</span>
              <span id="preview-mother">-</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Père:</span>
              <span id="preview-father">-</span>
            </li>
          </ul>
        </div>
        
        <div class="d-grid gap-2 mt-3">
          <button type="button" class="btn btn-outline-secondary btn-sm" id="previewPdf" disabled>
            <i class="mdi mdi-file-pdf-box me-1"></i>
            Aperçu PDF
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
