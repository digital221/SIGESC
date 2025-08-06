@extends('layouts/contentLayoutMaster')

@section('title', 'Modifier Document - GED')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/quill.css') }}">
@endsection

@section('page-style')
<style>
.document-preview {
    border: 1px solid #e7eaf3;
    border-radius: 0.5rem;
    padding: 1rem;
    background: #f8f9fa;
    margin-bottom: 1rem;
}
.version-info {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 1rem;
}
.file-upload-area {
    border: 2px dashed #d9dee3;
    border-radius: 0.5rem;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    background: #f8f9fa;
}
.file-upload-area:hover, .file-upload-area.dragover {
    border-color: #696cff;
    background-color: #f0f2ff;
}
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-pencil-outline me-2"></i>
            Modifier le document
          </h4>
          <p class="text-muted mb-0">{{ $document->title ?? 'Document GED' }}</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('document-management.show', $document->id ?? 1) }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-eye me-1"></i>
            Voir
          </a>
          <a href="{{ route('document-management.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>
            Retour
          </a>
        </div>
      </div>
    </div>

    <!-- Informations sur la version -->
    <div class="version-info">
      <div class="d-flex align-items-center">
        <i class="mdi mdi-information-outline me-2 text-warning"></i>
        <div>
          <strong>Version actuelle: {{ $document->version ?? '1.0' }}</strong>
          <br>
          <small class="text-muted">
            Dernière modification: {{ $document->updated_at ? $document->updated_at->format('d/m/Y à H:i') : 'Jamais' }}
          </small>
        </div>
      </div>
    </div>

    <form id="editDocumentForm" action="{{ route('document-management.update', $document->id ?? 1) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      
      <div class="row">
        <!-- Colonne principale -->
        <div class="col-lg-8">
          <!-- Informations principales -->
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="mdi mdi-information-outline me-2"></i>
                Informations principales
              </h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-8 mb-3">
                  <label class="form-label">Titre du document <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="title" id="title" 
                         value="{{ $document->title ?? 'Document de test' }}" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Type de document <span class="text-danger">*</span></label>
                  <select class="form-select" name="document_type" id="document_type" required>
                    <option value="contract" {{ ($document->document_type ?? 'report') === 'contract' ? 'selected' : '' }}>Contrat</option>
                    <option value="report" {{ ($document->document_type ?? 'report') === 'report' ? 'selected' : '' }}>Rapport</option>
                    <option value="certificate" {{ ($document->document_type ?? 'report') === 'certificate' ? 'selected' : '' }}>Certificat</option>
                    <option value="form" {{ ($document->document_type ?? 'report') === 'form' ? 'selected' : '' }}>Formulaire</option>
                    <option value="correspondence" {{ ($document->document_type ?? 'report') === 'correspondence' ? 'selected' : '' }}>Correspondance</option>
                    <option value="procedure" {{ ($document->document_type ?? 'report') === 'procedure' ? 'selected' : '' }}>Procédure</option>
                    <option value="other" {{ ($document->document_type ?? 'report') === 'other' ? 'selected' : '' }}>Autre</option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Catégorie</label>
                  <select class="form-select" name="category_id" id="category_id">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories ?? [] as $category)
                      <option value="{{ $category->id }}" {{ ($document->category_id ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Langue</label>
                  <select class="form-select" name="language" id="language">
                    <option value="fr" {{ ($document->language ?? 'fr') === 'fr' ? 'selected' : '' }}>Français</option>
                    <option value="en" {{ ($document->language ?? 'fr') === 'en' ? 'selected' : '' }}>Anglais</option>
                    <option value="es" {{ ($document->language ?? 'fr') === 'es' ? 'selected' : '' }}>Espagnol</option>
                    <option value="ar" {{ ($document->language ?? 'fr') === 'ar' ? 'selected' : '' }}>Arabe</option>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Description</label>
                <div id="descriptionEditor" style="height: 150px;"></div>
                <textarea name="description" id="description" class="d-none">{{ $document->description ?? 'Description du document de test pour la GED SIGESC.' }}</textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Mots-clés</label>
                  <input type="text" class="form-control" name="keywords" id="keywords" 
                         value="{{ $document->keywords ?? 'document, ged, sigesc' }}"
                         placeholder="Séparez les mots-clés par des virgules">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Auteur</label>
                  <input type="text" class="form-control" name="author" id="author" 
                         value="{{ $document->author ?? 'Système SIGESC' }}">
                </div>
              </div>
            </div>
          </div>

          <!-- Fichier actuel -->
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="mdi mdi-file-outline me-2"></i>
                Fichier du document
              </h5>
            </div>
            <div class="card-body">
              <div class="document-preview">
                <div class="d-flex align-items-center">
                  <div class="me-3">
                    <i class="mdi mdi-file-pdf-box mdi-36px text-danger"></i>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1">{{ $document->original_filename ?? 'document-test.pdf' }}</h6>
                    <div class="d-flex align-items-center">
                      <span class="text-muted me-3">{{ $document->file_size ? number_format($document->file_size / 1024, 0) . ' KB' : '2.5 MB' }}</span>
                      <span class="badge bg-label-secondary">{{ strtoupper($document->file_extension ?? 'PDF') }}</span>
                    </div>
                  </div>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary">
                      <i class="mdi mdi-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success">
                      <i class="mdi mdi-download"></i>
                    </button>
                  </div>
                </div>
              </div>

              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="replaceFile">
                <label class="form-check-label" for="replaceFile">
                  Remplacer le fichier (créera une nouvelle version)
                </label>
              </div>

              <div id="fileReplaceArea" style="display: none;">
                <div class="file-upload-area">
                  <i class="mdi mdi-cloud-upload-outline mdi-48px text-muted mb-3"></i>
                  <h5 class="text-muted mb-2">Nouveau fichier</h5>
                  <input type="file" class="form-control d-none" name="file">
                  <button type="button" class="btn btn-primary">
                    <i class="mdi mdi-folder-outline me-1"></i>
                    Choisir un fichier
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Colonne latérale -->
        <div class="col-lg-4">
          <!-- Classification -->
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="mdi mdi-shield-outline me-2"></i>
                Classification
              </h5>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label">Niveau <span class="text-danger">*</span></label>
                <select class="form-select" name="classification_level" required>
                  <option value="public" {{ ($document->classification_level ?? 'internal') === 'public' ? 'selected' : '' }}>🟢 Public</option>
                  <option value="internal" {{ ($document->classification_level ?? 'internal') === 'internal' ? 'selected' : '' }}>🔵 Interne</option>
                  <option value="confidential" {{ ($document->classification_level ?? 'internal') === 'confidential' ? 'selected' : '' }}>🟡 Confidentiel</option>
                  <option value="secret" {{ ($document->classification_level ?? 'internal') === 'secret' ? 'selected' : '' }}>🟠 Secret</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Priorité</label>
                <select class="form-select" name="priority">
                  <option value="low" {{ ($document->priority ?? 'medium') === 'low' ? 'selected' : '' }}>Faible</option>
                  <option value="medium" {{ ($document->priority ?? 'medium') === 'medium' ? 'selected' : '' }}>Moyenne</option>
                  <option value="high" {{ ($document->priority ?? 'medium') === 'high' ? 'selected' : '' }}>Élevée</option>
                  <option value="urgent" {{ ($document->priority ?? 'medium') === 'urgent' ? 'selected' : '' }}>Urgente</option>
                </select>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_confidential" id="is_confidential" 
                       {{ ($document->is_confidential ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_confidential">
                  Document confidentiel
                </label>
              </div>
            </div>
          </div>

          <!-- Affectation -->
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="mdi mdi-account-group-outline me-2"></i>
                Affectation
              </h5>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label">Département</label>
                <select class="form-select" name="department_id">
                  <option value="">Sélectionner</option>
                  @foreach($departments ?? [] as $department)
                    <option value="{{ $department->id }}" {{ ($document->department_id ?? '') == $department->id ? 'selected' : '' }}>
                      {{ $department->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Poste consulaire</label>
                <select class="form-select" name="consular_post_id">
                  <option value="">Sélectionner</option>
                  @foreach($consularPosts ?? [] as $post)
                    <option value="{{ $post->id }}" {{ ($document->consular_post_id ?? '') == $post->id ? 'selected' : '' }}>
                      {{ $post->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">
                <i class="mdi mdi-cog-outline me-2"></i>
                Actions
              </h5>
            </div>
            <div class="card-body">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                  <i class="mdi mdi-content-save me-1"></i>
                  Sauvegarder
                </button>
                
                <button type="button" class="btn btn-outline-secondary">
                  <i class="mdi mdi-content-save-outline me-1"></i>
                  Brouillon
                </button>

                <button type="button" class="btn btn-outline-success">
                  <i class="mdi mdi-send me-1"></i>
                  Soumettre
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
@endsection

@section('page-script')
<script>
let quillEditor;

$(document).ready(function() {
    // Select2
    $('.form-select').select2({
        theme: 'bootstrap-5'
    });

    // Quill Editor
    quillEditor = new Quill('#descriptionEditor', {
        theme: 'snow',
        placeholder: 'Décrivez le document...'
    });

    // Charger le contenu existant
    const existingDescription = $('#description').val();
    if (existingDescription) {
        quillEditor.root.innerHTML = existingDescription;
    }

    // Checkbox pour remplacer le fichier
    $('#replaceFile').on('change', function() {
        if (this.checked) {
            $('#fileReplaceArea').slideDown();
        } else {
            $('#fileReplaceArea').slideUp();
        }
    });

    // Soumission du formulaire
    $('#editDocumentForm').on('submit', function() {
        $('#description').val(quillEditor.root.innerHTML);
    });
});
</script>
@endsection
