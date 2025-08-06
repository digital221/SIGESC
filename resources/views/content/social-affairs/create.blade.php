@extends('layouts/contentNavbarLayout')

@section('title', 'Nouveau Cas - Affaires Sociales - SIGESC')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/select2/select2.scss',
  'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
  'resources/assets/vendor/libs/quill/editor.scss',
  'resources/assets/vendor/libs/dropzone/dropzone.scss',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/select2/select2.js',
  'resources/assets/vendor/libs/flatpickr/flatpickr.js',
  'resources/assets/vendor/libs/quill/katex.js',
  'resources/assets/vendor/libs/quill/quill.js',
  'resources/assets/vendor/libs/dropzone/dropzone.js',
  'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-account-heart-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Nouvelle Affaire Sociale</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Créer une nouvelle demande d'assistance ou affaire sociale - Service SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark fs-6">Brouillon</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire principal -->
    <div class="row">
        <div class="col-12">
            <form id="social-case-form" action="{{ route('social-affairs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Section 1: Informations générales -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-warning rounded">
                                <i class="mdi mdi-information-outline mdi-20px"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="citizen_id" name="citizen_id" required>
                                        <option value="">Sélectionner un citoyen</option>
                                        @foreach($citizens as $citizen)
                                        <option value="{{ $citizen->id }}" data-email="{{ $citizen->email }}" data-phone="{{ $citizen->phone }}">
                                            {{ $citizen->first_name }} {{ $citizen->last_name }} - {{ $citizen->email }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <label for="citizen_id">Citoyen concerné *</label>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Recherchez par nom, prénom ou email
                                </small>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="consular_post_id" name="consular_post_id" required>
                                        <option value="">Sélectionner un poste</option>
                                        @foreach($consularPosts as $post)
                                        <option value="{{ $post->id }}">{{ $post->name }} - {{ $post->city }}, {{ $post->country }}</option>
                                        @endforeach
                                    </select>
                                    <label for="consular_post_id">Poste consulaire *</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="case_type" name="case_type" required>
                                        <option value="">Sélectionner le type</option>
                                        <option value="assistance">Assistance générale</option>
                                        <option value="repatriation">Rapatriement</option>
                                        <option value="emergency_aid">Aide d'urgence</option>
                                        <option value="social_support">Soutien social</option>
                                        <option value="medical_assistance">Assistance médicale</option>
                                        <option value="legal_aid">Aide juridique</option>
                                        <option value="family_reunification">Regroupement familial</option>
                                        <option value="other">Autre</option>
                                    </select>
                                    <label for="case_type">Type d'affaire *</label>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="priority" name="priority" required>
                                        <option value="medium">Moyenne</option>
                                        <option value="low">Faible</option>
                                        <option value="high">Élevée</option>
                                        <option value="urgent">Urgente</option>
                                    </select>
                                    <label for="priority">Priorité *</label>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <select class="form-select" id="department_id" name="department_id">
                                        <option value="">Aucun département spécifique</option>
                                        @foreach($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="department_id">Département (optionnel)</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control" id="title" name="title" placeholder="Résumé court de l'affaire sociale" required>
                                    <label for="title">Titre du cas *</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control" id="description" name="description" placeholder="Décrivez en détail la situation et la demande d'assistance" rows="4" required></textarea>
                                    <label for="description">Description détaillée *</label>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Décrivez en détail la situation et la demande d'assistance
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Détails spécifiques -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-info rounded">
                                <i class="mdi mdi-details mdi-20px"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Détails spécifiques</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control" id="circumstances" name="circumstances" placeholder="Décrivez les circonstances qui ont mené à cette demande d'assistance" rows="4"></textarea>
                                    <label for="circumstances">Circonstances détaillées</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <h6 class="card-title mb-0">
                                            <i class="mdi mdi-phone-alert me-2 text-danger"></i>
                                            Contact d'urgence
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" class="form-control" name="contact_info[emergency_name]" id="emergencyName" placeholder="Nom du contact d'urgence">
                                                    <label for="emergencyName">Nom du contact</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="tel" class="form-control" name="contact_info[emergency_phone]" id="emergencyPhone" placeholder="Téléphone d'urgence">
                                                    <label for="emergencyPhone">Téléphone</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="email" class="form-control" name="contact_info[emergency_email]" id="emergencyEmail" placeholder="Email d'urgence">
                                                    <label for="emergencyEmail">Email</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" class="form-control" name="contact_info[relationship]" id="emergencyRelation" placeholder="Relation avec le demandeur">
                                                    <label for="emergencyRelation">Relation</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="card-header bg-light">
                                        <h6 class="card-title mb-0">
                                            <i class="mdi mdi-account-group me-2 text-success"></i>
                                            Situation familiale
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <select class="form-select" name="family_situation[marital_status]" id="maritalStatus">
                                                        <option value="">Statut matrimonial</option>
                                                        <option value="single">Célibataire</option>
                                                        <option value="married">Marié(e)</option>
                                                        <option value="divorced">Divorcé(e)</option>
                                                        <option value="widowed">Veuf/Veuve</option>
                                                    </select>
                                                    <label for="maritalStatus">Statut matrimonial</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="number" class="form-control" name="family_situation[children_count]" id="childrenCount" placeholder="Nombre d'enfants" min="0">
                                                    <label for="childrenCount">Enfants</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="number" class="form-control" name="family_situation[dependents_count]" id="dependentsCount" placeholder="Personnes à charge" min="0">
                                                    <label for="dependentsCount">À charge</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <textarea class="form-control" name="family_situation[notes]" id="familyNotes" placeholder="Notes sur la situation familiale" rows="2"></textarea>
                                                    <label for="familyNotes">Notes</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" class="form-control" id="amount_requested" name="amount_requested" step="0.01" min="0" placeholder="0.00">
                                    <label for="amount_requested">Montant demandé (optionnel)</label>
                                </div>
                                <div class="mt-2">
                                    <div class="form-floating form-floating-outline">
                                        <select class="form-select" name="currency" id="currency">
                                            <option value="EUR">EUR - Euro</option>
                                            <option value="USD">USD - Dollar</option>
                                            <option value="XOF">XOF - Franc CFA</option>
                                        </select>
                                        <label for="currency">Devise</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control" id="assistance_details" name="assistance_details" placeholder="Précisez le type d'assistance demandée et les besoins spécifiques" rows="4"></textarea>
                                    <label for="assistance_details">Détails de l'assistance demandée</label>
                                </div>
                            </div>
                        </div>
      </div>
    </div>

                    <!-- Section 3: Documents justificatifs -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-file-document-multiple-outline me-2 text-primary"></i>
                                Documents justificatifs
                            </h5>
                            <p class="card-subtitle text-muted mb-0">Sélectionnez et téléchargez les documents nécessaires</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <!-- Documents requis -->
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="mdi mdi-clipboard-check me-2 text-success"></i>
                                                Documents requis
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check form-check-primary mb-3">
                                                <input class="form-check-input" type="checkbox" name="documents_required[]" value="identity_document" id="doc_identity">
                                                <label class="form-check-label" for="doc_identity">
                                                    <i class="mdi mdi-card-account-details me-2"></i>
                                                    Pièce d'identité
                                                </label>
                                            </div>
                                            <div class="form-check form-check-primary mb-3">
                                                <input class="form-check-input" type="checkbox" name="documents_required[]" value="proof_of_situation" id="doc_situation">
                                                <label class="form-check-label" for="doc_situation">
                                                    <i class="mdi mdi-file-document me-2"></i>
                                                    Justificatif de situation
                                                </label>
                                            </div>
                                            <div class="form-check form-check-primary mb-3">
                                                <input class="form-check-input" type="checkbox" name="documents_required[]" value="medical_certificate" id="doc_medical">
                                                <label class="form-check-label" for="doc_medical">
                                                    <i class="mdi mdi-medical-bag me-2"></i>
                                                    Certificat médical
                                                </label>
                                            </div>
                                            <div class="form-check form-check-primary mb-3">
                                                <input class="form-check-input" type="checkbox" name="documents_required[]" value="financial_statement" id="doc_financial">
                                                <label class="form-check-label" for="doc_financial">
                                                    <i class="mdi mdi-bank me-2"></i>
                                                    Relevé financier
                                                </label>
                                            </div>
                                            <div class="form-check form-check-primary">
                                                <input class="form-check-input" type="checkbox" name="documents_required[]" value="other_documents" id="doc_other">
                                                <label class="form-check-label" for="doc_other">
                                                    <i class="mdi mdi-file-plus me-2"></i>
                                                    Autres documents
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Zone de téléchargement -->
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="mdi mdi-cloud-upload me-2 text-info"></i>
                                                Téléchargement
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="dropzone border-2 border-dashed rounded-3 p-4 text-center" id="document-dropzone" style="border-color: #e7eef7 !important; background: #f8f9fa;">
                                                <div class="dz-message">
                                                    <div class="mb-3">
                                                        <i class="mdi mdi-cloud-upload text-primary" style="font-size: 3rem;"></i>
                                                    </div>
                                                    <h6 class="text-dark mb-2">Glissez vos fichiers ici</h6>
                                                    <p class="text-muted mb-2">ou <strong class="text-primary">cliquez pour sélectionner</strong></p>
                                                    <div class="mt-3">
                                                        <span class="badge bg-light-primary text-primary me-2">PDF</span>
                                                        <span class="badge bg-light-success text-success me-2">JPG</span>
                                                        <span class="badge bg-light-info text-info me-2">PNG</span>
                                                        <span class="badge bg-light-warning text-warning">DOC</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-2">Max 5MB par fichier</small>
                                                </div>
                                            </div>
                                            
                                            <!-- Liste des fichiers téléchargés -->
                                            <div class="mt-3" id="uploaded-files-list" style="display: none;">
                                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                    <i class="mdi mdi-check-circle me-2"></i>
                                                    <strong>Fichiers téléchargés avec succès !</strong>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Options avancées -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-cog-outline me-2 text-warning"></i>
                                Options avancées
                            </h5>
                            <p class="card-subtitle text-muted mb-0">Paramètres spéciaux et options de suivi</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <!-- Options de sécurité -->
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="mdi mdi-shield-check me-2 text-danger"></i>
                                                Sécurité
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check form-switch form-check-primary mb-3">
                                                <input class="form-check-input" type="checkbox" name="is_confidential" id="is_confidential">
                                                <label class="form-check-label" for="is_confidential">
                                                    <i class="mdi mdi-lock-outline me-2"></i>
                                                    <strong>Cas confidentiel</strong>
                                                </label>
                                                <div class="form-text text-muted mt-1">
                                                    <i class="mdi mdi-information-outline me-1"></i>
                                                    Restreindre l'accès aux personnes autorisées
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Options de suivi -->
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="mdi mdi-calendar-clock me-2 text-info"></i>
                                                Suivi
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check form-switch form-check-info mb-3">
                                                <input class="form-check-input" type="checkbox" name="requires_follow_up" id="requires_follow_up">
                                                <label class="form-check-label" for="requires_follow_up">
                                                    <i class="mdi mdi-bell-ring me-2"></i>
                                                    <strong>Nécessite un suivi</strong>
                                                </label>
                                                <div class="form-text text-muted mt-1">
                                                    <i class="mdi mdi-information-outline me-1"></i>
                                                    Programmer un suivi automatique
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section de suivi conditionnelle -->
                            <div class="row g-3 mt-2" id="follow-up-section" style="display: none;">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input type="text" class="form-control flatpickr-datetime" id="follow_up_date" name="follow_up_date" placeholder="Sélectionner une date">
                                        <label for="follow_up_date">
                                            <i class="mdi mdi-calendar me-1"></i>
                                            Date de suivi
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="mdi mdi-format-list-checks me-2 text-success"></i>
                                                Actions de suivi
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check form-check-success mb-2">
                                                <input class="form-check-input" type="checkbox" name="follow_up_actions[]" value="contact_citizen" id="follow_contact">
                                                <label class="form-check-label" for="follow_contact">
                                                    <i class="mdi mdi-phone me-2"></i>
                                                    Contacter le citoyen
                                                </label>
                                            </div>
                                            <div class="form-check form-check-success mb-2">
                                                <input class="form-check-input" type="checkbox" name="follow_up_actions[]" value="review_progress" id="follow_review">
                                                <label class="form-check-label" for="follow_review">
                                                    <i class="mdi mdi-chart-line me-2"></i>
                                                    Réviser le progrès
                                                </label>
                                            </div>
                                            <div class="form-check form-check-success">
                                                <input class="form-check-input" type="checkbox" name="follow_up_actions[]" value="update_status" id="follow_update">
                                                <label class="form-check-label" for="follow_update">
                                                    <i class="mdi mdi-update me-2"></i>
                                                    Mettre à jour le statut
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions du formulaire -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <!-- Actions secondaires -->
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-info" onclick="saveDraft()">
                                        <i class="mdi mdi-content-save-outline me-2"></i>
                                        Sauvegarder brouillon
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="previewForm()">
                                        <i class="mdi mdi-eye-outline me-2"></i>
                                        Aperçu
                                    </button>
                                </div>
                                
                                <!-- Actions principales -->
                                <div class="d-flex gap-2">
                                    <a href="{{ route('social-affairs.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-close me-2"></i>
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
                                        <i class="mdi mdi-check-circle me-2"></i>
                                        Créer le cas d'assistance
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div class="mt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Progression du formulaire</small>
                                    <small class="text-muted" id="progress-text">0% complété</small>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-primary" role="progressbar" id="form-progress" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
  </form>
</div>
@endsection

@section('page-script')
<script>
let quillEditor;
let autoSaveEnabled = true;
let autoSaveInterval;

$(document).ready(function() {
  initializeComponents();
  initializeAutoSave();
  initializeProgressTracking();
  initializeFormValidation();
});

function initializeComponents() {
  // Select2
  $('.select2').select2({
    allowClear: true
  });
  
  // Flatpickr
  $('.flatpickr-datetime').flatpickr({
    enableTime: true,
    dateFormat: "Y-m-d H:i",
    minDate: "today"
  });
  
  // Quill Editor
  quillEditor = new Quill('#description-editor', {
    theme: 'snow',
    placeholder: 'Décrivez en détail la situation...',
    modules: {
      toolbar: [
        ['bold', 'italic', 'underline'],
        ['blockquote', 'code-block'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        ['clean']
      ]
    }
  });
  
  quillEditor.on('text-change', function() {
    document.getElementById('description').value = quillEditor.root.innerHTML;
    updateProgress();
  });
  
  // Dropzone
  Dropzone.autoDiscover = false;
  const documentDropzone = new Dropzone("#document-dropzone", {
    url: "{{ route('social-affairs.store') }}",
    autoProcessQueue: false,
    maxFilesize: 5,
    acceptedFiles: ".pdf,.jpg,.jpeg,.png,.doc,.docx",
    addRemoveLinks: true,
    dictDefaultMessage: "Glissez vos fichiers ici ou cliquez pour sélectionner"
  });
  
  // Event listeners
  $('#case_type').on('change', updateProgress);
  $('#priority').on('change', updateProgress);
  $('#citizen_id').on('change', updateProgress);
  $('#title').on('input', updateProgress);
  $('#requires_follow_up').on('change', function() {
    $('#follow-up-section').toggle(this.checked);
  });
  
  // Form submission
  $('#social-case-form').on('submit', function(e) {
    e.preventDefault();
    submitForm();
  });
}

function initializeAutoSave() {
  autoSaveInterval = setInterval(function() {
    if (autoSaveEnabled) {
      autoSave();
    }
  }, 30000); // Auto-save every 30 seconds
}

function initializeProgressTracking() {
  updateProgress();
}

function initializeFormValidation() {
  // Real-time validation
  $('input[required], select[required]').on('change input', function() {
    validateField(this);
    updateProgress();
  });
}

function updateProgress() {
  const totalFields = 8; // Nombre de champs principaux
  let completedFields = 0;
  
  // Check required fields
  if ($('#citizen_id').val()) completedFields++;
  if ($('#consular_post_id').val()) completedFields++;
  if ($('#case_type').val()) completedFields++;
  if ($('#priority').val()) completedFields++;
  if ($('#title').val().trim()) completedFields++;
  if (quillEditor && quillEditor.getText().trim()) completedFields++;
  if ($('#circumstances').val().trim()) completedFields++;
  if ($('#assistance_details').val().trim()) completedFields++;
  
  const percentage = Math.round((completedFields / totalFields) * 100);
  
  $('#progress-bar').css('width', percentage + '%');
  $('#progress-percentage').text(percentage + '%');
  
  // Enable submit button if form is sufficiently complete (>= 75%)
  $('#submit-btn').prop('disabled', percentage < 75);
  
  // Update step indicator
  let currentStep = 1;
  if (completedFields >= 6) currentStep = 4;
  else if (completedFields >= 4) currentStep = 3;
  else if (completedFields >= 2) currentStep = 2;
  
  $('.card-body small:first').text(`Étape ${currentStep}/4: ${getStepName(currentStep)}`);
}

function getStepName(step) {
  const steps = {
    1: 'Informations générales',
    2: 'Détails spécifiques', 
    3: 'Documents',
    4: 'Finalisation'
  };
  return steps[step] || 'Informations générales';
}

function validateField(field) {
  const $field = $(field);
  const isValid = field.checkValidity();
  
  $field.removeClass('is-valid is-invalid');
  $field.addClass(isValid ? 'is-valid' : 'is-invalid');
}

function autoSave() {
  if (!autoSaveEnabled) return;
  
  const formData = new FormData($('#social-case-form')[0]);
  formData.append('_draft', '1');
  
  // Save to localStorage as backup
  const formObject = {};
  for (let [key, value] of formData.entries()) {
    if (key !== '_token' && key !== '_draft') {
      formObject[key] = value;
    }
  }
  
  localStorage.setItem('social_case_draft', JSON.stringify(formObject));
  
  $('#last-saved').text('Sauvegardé: ' + new Date().toLocaleTimeString());
}

function saveDraft() {
  const formData = new FormData($('#social-case-form')[0]);
  formData.append('_draft', '1');
  
  $.ajax({
    url: $('#social-case-form').attr('action'),
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
      Swal.fire('Brouillon sauvegardé !', 'Vos données ont été sauvegardées.', 'success');
      if (response.case_number) {
        window.location.href = `/social-affairs/${response.case_number}/edit`;
      }
    },
    error: function(xhr) {
      Swal.fire('Erreur !', 'Impossible de sauvegarder le brouillon.', 'error');
    }
  });
}

function submitForm() {
  // Update description from Quill
  document.getElementById('description').value = quillEditor.root.innerHTML;
  
  const formData = new FormData($('#social-case-form')[0]);
  
  $.ajax({
    url: $('#social-case-form').attr('action'),
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
      Swal.fire({
        title: 'Cas créé avec succès !',
        text: `Numéro de cas: ${response.case_number}`,
        icon: 'success',
        confirmButtonText: 'Voir le cas'
      }).then(() => {
        window.location.href = response.redirect;
      });
      
      // Clear localStorage
      localStorage.removeItem('social_case_draft');
    },
    error: function(xhr) {
      const errors = xhr.responseJSON?.errors;
      if (errors) {
        let errorMessage = 'Veuillez corriger les erreurs suivantes:\n';
        Object.keys(errors).forEach(key => {
          errorMessage += `- ${errors[key][0]}\n`;
        });
        Swal.fire('Erreurs de validation', errorMessage, 'error');
      } else {
        Swal.fire('Erreur !', xhr.responseJSON?.error || 'Erreur lors de la création', 'error');
      }
    }
  });
}

function toggleAutoSave() {
  autoSaveEnabled = !autoSaveEnabled;
  $('#autosave-status').text(autoSaveEnabled ? 'ON' : 'OFF');
  
  if (autoSaveEnabled) {
    autoSave();
  }
}

// Restore draft on page load
$(document).ready(function() {
  const savedDraft = localStorage.getItem('social_case_draft');
  if (savedDraft) {
    try {
      const draftData = JSON.parse(savedDraft);
      
      Swal.fire({
        title: 'Brouillon trouvé',
        text: 'Voulez-vous restaurer votre brouillon précédent ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Restaurer',
        cancelButtonText: 'Nouveau formulaire'
      }).then((result) => {
        if (result.isConfirmed) {
          // Restore form data
          Object.keys(draftData).forEach(key => {
            const element = $(`[name="${key}"]`);
            if (element.length) {
              element.val(draftData[key]).trigger('change');
            }
          });
          
          updateProgress();
        } else {
          localStorage.removeItem('social_case_draft');
        }
      });
    } catch (e) {
      localStorage.removeItem('social_case_draft');
    }
  }
});

// Keyboard shortcuts
$(document).keydown(function(e) {
  // Ctrl+S for save draft
  if (e.ctrlKey && e.keyCode === 83) {
    e.preventDefault();
    saveDraft();
  }
  
  // F1 for help
  if (e.keyCode === 112) {
    e.preventDefault();
    showHelp();
  }
});

function showHelp() {
  Swal.fire({
    title: 'Aide - Nouveau Cas',
    html: `
      <div class="text-start">
        <h6>Raccourcis clavier:</h6>
        <ul>
          <li><kbd>Ctrl+S</kbd> : Sauvegarder brouillon</li>
          <li><kbd>F1</kbd> : Afficher cette aide</li>
        </ul>
        
        <h6>Conseils:</h6>
        <ul>
          <li>Remplissez au minimum 75% du formulaire pour pouvoir soumettre</li>
          <li>L'auto-save fonctionne toutes les 30 secondes</li>
          <li>Les cas urgents sont automatiquement assignés</li>
        </ul>
      </div>
    `,
    icon: 'info'
  });
}
</script>
@endsection
