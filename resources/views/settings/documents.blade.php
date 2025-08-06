@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration des Documents')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            <i class="bx bx-file me-2"></i>{{ __('Configuration des Documents') }}
          </h5>
          <small class="text-muted">{{ __('Gestion des types de documents, formats autorisés et paramètres d\'archivage') }}</small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Retour aux Paramètres') }}
          </a>
        </div>
      </div>
    </div>

    <!-- Navigation Settings -->
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.index') }}">
          <i class="bx bx-cog me-1"></i>{{ __('Général') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.modules') }}">
          <i class="bx bx-grid-alt me-1"></i>{{ __('Modules') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.workflows') }}">
          <i class="bx bx-git-branch me-1"></i>{{ __('Workflows') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="{{ route('settings.documents') }}">
          <i class="bx bx-file me-1"></i>{{ __('Documents') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.permissions') }}">
          <i class="bx bx-shield me-1"></i>{{ __('Permissions') }}
        </a>
      </li>
    </ul>

    <form id="documentsForm" method="POST" action="{{ route('settings.documents.update') }}">
      @csrf

      <!-- Types de Documents -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-category me-2"></i>{{ __('Types de Documents par Module') }}
          </h6>
        </div>
        <div class="card-body">
          @foreach($documentTypes as $module => $types)
          <div class="module-section mb-4">
            <h6 class="text-primary mb-3">
              <i class="bx {{ $module == 'consular_cards' ? 'bx-id-card' : ($module == 'visas' ? 'bx-passport' : 'bx-file-blank') }} me-2"></i>
              {{ __(ucfirst(str_replace('_', ' ', $module))) }}
            </h6>
            <div class="row">
              @foreach($types as $typeKey => $type)
              <div class="col-md-6 col-lg-4 mb-3">
                <div class="card border">
                  <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="document_type_{{ $module }}_{{ $typeKey }}_enabled" 
                               id="document_type_{{ $module }}_{{ $typeKey }}_enabled" 
                               value="1" {{ $type['enabled'] ? 'checked' : '' }}>
                        <label class="form-check-label fw-medium" for="document_type_{{ $module }}_{{ $typeKey }}_enabled">
                          {{ $type['name'] }}
                        </label>
                      </div>
                      <span class="badge bg-light text-dark">{{ strtoupper($type['extension']) }}</span>
                    </div>
                    <small class="text-muted d-block mb-2">{{ $type['description'] }}</small>
                    <div class="row g-2">
                      <div class="col-6">
                        <label class="form-label small">{{ __('Taille Max (MB)') }}</label>
                        <input type="number" class="form-control form-control-sm" 
                               name="document_type_{{ $module }}_{{ $typeKey }}_max_size" 
                               value="{{ $type['max_size'] }}" min="1" max="50" step="0.5">
                      </div>
                      <div class="col-6">
                        <label class="form-label small">{{ __('Obligatoire') }}</label>
                        <select class="form-select form-select-sm" 
                                name="document_type_{{ $module }}_{{ $typeKey }}_required">
                          <option value="0" {{ !$type['required'] ? 'selected' : '' }}>{{ __('Non') }}</option>
                          <option value="1" {{ $type['required'] ? 'selected' : '' }}>{{ __('Oui') }}</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @if(!$loop->last)<hr>@endif
          @endforeach
        </div>
      </div>

      <!-- Formats Autorisés -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-extension me-2"></i>{{ __('Formats de Fichiers Autorisés') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Documents') }}</h6>
              <div class="format-group">
                @foreach(['pdf', 'doc', 'docx', 'odt'] as $format)
                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" 
                         name="allowed_formats_documents[]" 
                         id="format_doc_{{ $format }}" 
                         value="{{ $format }}" {{ in_array($format, $allowedFormats['documents']) ? 'checked' : '' }}>
                  <label class="form-check-label" for="format_doc_{{ $format }}">
                    <span class="badge bg-secondary me-2">{{ strtoupper($format) }}</span>
                    {{ $format == 'pdf' ? 'Adobe PDF' : ($format == 'odt' ? 'OpenDocument Text' : 'Microsoft Word') }}
                  </label>
                </div>
                @endforeach
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Images') }}</h6>
              <div class="format-group">
                @foreach(['jpg', 'jpeg', 'png', 'webp'] as $format)
                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" 
                         name="allowed_formats_images[]" 
                         id="format_img_{{ $format }}" 
                         value="{{ $format }}" {{ in_array($format, $allowedFormats['images']) ? 'checked' : '' }}>
                  <label class="form-check-label" for="format_img_{{ $format }}">
                    <span class="badge bg-info me-2">{{ strtoupper($format) }}</span>
                    {{ $format == 'jpg' || $format == 'jpeg' ? 'JPEG Image' : ($format == 'png' ? 'PNG Image' : 'WebP Image') }}
                  </label>
                </div>
                @endforeach
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Taille Max Globale (MB)') }}</label>
              <input type="number" class="form-control" name="global_max_file_size" 
                     value="{{ old('global_max_file_size', '10') }}" min="1" max="100" step="0.5">
              <small class="text-muted">{{ __('Limite par fichier individuel') }}</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Nombre Max de Fichiers') }}</label>
              <input type="number" class="form-control" name="max_files_per_request" 
                     value="{{ old('max_files_per_request', '5') }}" min="1" max="20">
              <small class="text-muted">{{ __('Par demande/dossier') }}</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">{{ __('Scan Antivirus') }}</label>
              <select class="form-select" name="antivirus_scan_enabled">
                <option value="0">{{ __('Désactivé') }}</option>
                <option value="1" selected>{{ __('Activé') }}</option>
              </select>
              <small class="text-muted">{{ __('Scanner les fichiers uploadés') }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Archivage et Rétention -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-archive me-2"></i>{{ __('Archivage et Rétention') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Durées de Rétention') }}</h6>
              @foreach(['consular_cards' => '10 ans', 'visas' => '5 ans', 'legalization' => '7 ans', 'civil_status' => '50 ans'] as $module => $defaultPeriod)
              <div class="mb-3">
                <label class="form-label">{{ __(ucfirst(str_replace('_', ' ', $module))) }}</label>
                <div class="input-group">
                  <input type="number" class="form-control" 
                         name="retention_{{ $module }}_years" 
                         value="{{ old('retention_' . $module . '_years', explode(' ', $defaultPeriod)[0]) }}" 
                         min="1" max="100">
                  <span class="input-group-text">{{ __('années') }}</span>
                </div>
              </div>
              @endforeach
            </div>
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Options d\'Archivage') }}</h6>
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="auto_archive_enabled" 
                       id="auto_archive_enabled" value="1" checked>
                <label class="form-check-label" for="auto_archive_enabled">
                  {{ __('Archivage Automatique') }}
                </label>
              </div>
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="compress_archived_files" 
                       id="compress_archived_files" value="1" checked>
                <label class="form-check-label" for="compress_archived_files">
                  {{ __('Compression des Archives') }}
                </label>
              </div>
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="backup_before_delete" 
                       id="backup_before_delete" value="1" checked>
                <label class="form-check-label" for="backup_before_delete">
                  {{ __('Sauvegarde avant Suppression') }}
                </label>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ __('Emplacement de Stockage') }}</label>
                <select class="form-select" name="storage_location">
                  <option value="local" selected>{{ __('Stockage Local') }}</option>
                  <option value="s3">{{ __('Amazon S3') }}</option>
                  <option value="azure">{{ __('Azure Blob Storage') }}</option>
                  <option value="google">{{ __('Google Cloud Storage') }}</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sécurité des Documents -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-shield-check me-2"></i>{{ __('Sécurité des Documents') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="encrypt_stored_files" 
                       id="encrypt_stored_files" value="1" checked>
                <label class="form-check-label" for="encrypt_stored_files">
                  {{ __('Chiffrement des Fichiers') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Chiffrer les fichiers stockés sur le serveur') }}</small>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="watermark_documents" 
                       id="watermark_documents" value="1">
                <label class="form-check-label" for="watermark_documents">
                  {{ __('Filigrane Automatique') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Ajouter un filigrane aux documents générés') }}</small>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="digital_signature_required" 
                       id="digital_signature_required" value="1">
                <label class="form-check-label" for="digital_signature_required">
                  {{ __('Signature Numérique Obligatoire') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Exiger une signature numérique pour les documents officiels') }}</small>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="audit_document_access" 
                       id="audit_document_access" value="1" checked>
                <label class="form-check-label" for="audit_document_access">
                  {{ __('Audit des Accès') }}
                </label>
              </div>
              <small class="text-muted">{{ __('Enregistrer tous les accès aux documents') }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">{{ __('Enregistrer la Configuration') }}</h6>
                  <small class="text-muted">{{ __('Les modifications affecteront tous les nouveaux uploads') }}</small>
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-info" onclick="testUploadSettings()">
                    <i class="bx bx-test-tube me-1"></i>{{ __('Tester') }}
                  </button>
                  <button type="button" class="btn btn-outline-warning" onclick="resetToDefaults()">
                    <i class="bx bx-refresh me-1"></i>{{ __('Réinitialiser') }}
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>{{ __('Enregistrer') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du formulaire
    const form = document.getElementById('documentsForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            // Ajouter les checkboxes non cochées avec la valeur 0
            const checkboxes = form.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                if (!checkbox.checked) {
                    formData.append(checkbox.name, '0');
                }
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: '{{ __("OK") }}'
                    });
                } else {
                    Swal.fire({
                        title: '{{ __("Erreur") }}',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: '{{ __("OK") }}'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: '{{ __("Erreur") }}',
                    text: '{{ __("Une erreur est survenue lors de la sauvegarde") }}',
                    icon: 'error',
                    confirmButtonText: '{{ __("OK") }}'
                });
            });
        });
    }

    // Mise à jour automatique des tailles max
    document.querySelectorAll('input[name$="_max_size"]').forEach(input => {
        input.addEventListener('change', function() {
            const globalMax = parseFloat(document.querySelector('input[name="global_max_file_size"]').value);
            if (parseFloat(this.value) > globalMax) {
                this.value = globalMax;
                showToast('{{ __("La taille ne peut pas dépasser la limite globale") }}', 'warning');
            }
        });
    });
});

function testUploadSettings() {
    Swal.fire({
        title: '{{ __("Test des Paramètres d\'Upload") }}',
        html: `
            <div class="text-start">
                <h6>{{ __("Configuration Actuelle") }}</h6>
                <ul class="list-unstyled">
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Taille max globale") }}: ${document.querySelector('input[name="global_max_file_size"]').value} MB</li>
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Fichiers max par demande") }}: ${document.querySelector('input[name="max_files_per_request"]').value}</li>
                    <li><i class="bx bx-check text-success me-2"></i>{{ __("Antivirus") }}: ${document.querySelector('select[name="antivirus_scan_enabled"]').value == '1' ? 'Activé' : 'Désactivé'}</li>
                </ul>
                <hr>
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>{{ __("Les paramètres semblent corrects. Testez avec un vrai fichier après sauvegarde.") }}
                </div>
            </div>
        `,
        icon: 'info',
        confirmButtonText: '{{ __("Fermer") }}'
    });
}

function resetToDefaults() {
    Swal.fire({
        title: '{{ __("Réinitialiser les Documents") }}',
        text: '{{ __("Êtes-vous sûr de vouloir réinitialiser tous les paramètres de documents par défaut ?") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("Oui, réinitialiser") }}',
        cancelButtonText: '{{ __("Annuler") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Réinitialiser les valeurs par défaut
            document.querySelector('input[name="global_max_file_size"]').value = '10';
            document.querySelector('input[name="max_files_per_request"]').value = '5';
            document.querySelector('select[name="antivirus_scan_enabled"]').value = '1';
            document.querySelector('select[name="storage_location"]').value = 'local';
            
            // Réinitialiser les durées de rétention
            document.querySelector('input[name="retention_consular_cards_years"]').value = '10';
            document.querySelector('input[name="retention_visas_years"]').value = '5';
            document.querySelector('input[name="retention_legalization_years"]').value = '7';
            document.querySelector('input[name="retention_civil_status_years"]').value = '50';
            
            // Réinitialiser les checkboxes
            document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                const defaultChecked = ['auto_archive_enabled', 'compress_archived_files', 'backup_before_delete', 'encrypt_stored_files', 'audit_document_access'];
                checkbox.checked = defaultChecked.includes(checkbox.name);
            });
            
            Swal.fire({
                title: '{{ __("Réinitialisé") }}',
                text: '{{ __("Les paramètres de documents ont été réinitialisés. N\'oubliez pas de sauvegarder.") }}',
                icon: 'success',
                confirmButtonText: '{{ __("OK") }}'
            });
        }
    });
}

function showToast(message, type = 'info') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
    
    Toast.fire({
        icon: type,
        title: message
    });
}
</script>

<style>
.format-group .form-check {
    padding: 0.5rem;
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    margin-bottom: 0.5rem;
    transition: all 0.2s ease;
}

.format-group .form-check:hover {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.format-group .form-check-input:checked + .form-check-label {
    color: #0d6efd;
    font-weight: 500;
}

.module-section {
    border-left: 3px solid #e9ecef;
    padding-left: 1rem;
}

.module-section h6 {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .nav-pills {
        flex-direction: column;
    }
    
    .format-group {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
