@extends('layouts/contentNavbarLayout')

@section('title', 'Ajouter un Agent Électoral - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/dropzone/dropzone.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-plus me-2"></i>Ajouter un Agent Électoral
          </h5>
          <p class="text-muted mb-0">Enregistrement d'un nouvel agent pour les élections</p>
        </div>
        <div>
          <a href="{{ route('electoral_agents.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
          </a>
        </div>
      </div>
    </div>

    <!-- Formulaire principal -->
    <form id="createAgentForm" action="{{ route('electoral_agents.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      
      <!-- Informations personnelles -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-account-outline me-2"></i>Informations Personnelles
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                       id="first_name" name="first_name" value="{{ old('first_name') }}" 
                       placeholder="Prénom" required>
                <label for="first_name">Prénom *</label>
                @error('first_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                       id="last_name" name="last_name" value="{{ old('last_name') }}" 
                       placeholder="Nom de famille" required>
                <label for="last_name">Nom de famille *</label>
                @error('last_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" 
                       placeholder="Email" required>
                <label for="email">Email *</label>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                       id="phone" name="phone" value="{{ old('phone') }}" 
                       placeholder="Téléphone" required>
                <label for="phone">Téléphone *</label>
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                       id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" 
                       placeholder="Date de naissance">
                <label for="date_of_birth">Date de naissance</label>
                @error('date_of_birth')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror" 
                       id="place_of_birth" name="place_of_birth" value="{{ old('place_of_birth') }}" 
                       placeholder="Lieu de naissance">
                <label for="place_of_birth">Lieu de naissance</label>
                @error('place_of_birth')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                       id="nationality" name="nationality" value="{{ old('nationality', 'Sénégalaise') }}" 
                       placeholder="Nationalité">
                <label for="nationality">Nationalité</label>
                @error('nationality')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control @error('id_number') is-invalid @enderror" 
                       id="id_number" name="id_number" value="{{ old('id_number') }}" 
                       placeholder="Numéro CNI/Passeport">
                <label for="id_number">Numéro CNI/Passeport</label>
                @error('id_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-12">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" name="address" placeholder="Adresse complète" 
                          style="height: 100px;">{{ old('address') }}</textarea>
                <label for="address">Adresse complète</label>
                @error('address')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 2: Rôle et affectation électorale -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-badge-account-outline me-2 text-info"></i>
            Rôle et affectation électorale
          </h5>
          <p class="card-subtitle text-muted mb-0">Attribution des responsabilités et assignation</p>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('election_id') is-invalid @enderror" 
                        id="election_id" name="election_id" required>
                  <option value="">Sélectionner une élection</option>
                  <option value="1" {{ old('election_id') == '1' ? 'selected' : '' }}>
                    Élection Présidentielle 2024 - 24/02/2024
                  </option>
                  <option value="2" {{ old('election_id') == '2' ? 'selected' : '' }}>
                    Élections Législatives 2024 - 17/11/2024
                  </option>
                  <option value="3" {{ old('election_id') == '3' ? 'selected' : '' }}>
                    Élections Locales 2024 - 23/01/2024
                  </option>
                </select>
                <label for="election_id">Élection *</label>
                @error('election_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                  <option value="">Sélectionner un rôle</option>
                  <option value="president" {{ old('role') == 'president' ? 'selected' : '' }}>Président de bureau</option>
                  <option value="vice_president" {{ old('role') == 'vice_president' ? 'selected' : '' }}>Vice-président</option>
                  <option value="secretary" {{ old('role') == 'secretary' ? 'selected' : '' }}>Secrétaire</option>
                  <option value="assessor" {{ old('role') == 'assessor' ? 'selected' : '' }}>Assesseur</option>
                  <option value="security" {{ old('role') == 'security' ? 'selected' : '' }}>Agent de sécurité</option>
                  <option value="technical" {{ old('role') == 'technical' ? 'selected' : '' }}>Support technique</option>
                  <option value="observer" {{ old('role') == 'observer' ? 'selected' : '' }}>Observateur interne</option>
                </select>
                <label for="role">Rôle électoral *</label>
                @error('role')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <select class="form-select @error('voting_station_id') is-invalid @enderror" 
                        id="voting_station_id" name="voting_station_id">
                  <option value="">Assigner plus tard</option>
                  <option value="1" {{ old('voting_station_id') == '1' ? 'selected' : '' }}>
                    Bureau Central - Ambassade Paris
                  </option>
                  <option value="2" {{ old('voting_station_id') == '2' ? 'selected' : '' }}>
                    Bureau Annexe - Consulat Lyon
                  </option>
                  <option value="3" {{ old('voting_station_id') == '3' ? 'selected' : '' }}>
                    Bureau Mobile - Marseille
                  </option>
                </select>
                <label for="voting_station_id">Bureau de vote</label>
                @error('voting_station_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
                  </option>
                @endforeach
              </select>
              @error('voting_station_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Statut initial</label>
              <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="assigned" {{ old('status', 'assigned') == 'assigned' ? 'selected' : '' }}>Assigné</option>
                <option value="training" {{ old('status') == 'training' ? 'selected' : '' }}>En formation</option>
                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Disponible</option>
              </select>
              @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Compétences et formation -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-school-outline me-2"></i>Compétences et Formation
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Niveau d'éducation</label>
              <select class="form-select @error('education_level') is-invalid @enderror" name="education_level">
                <option value="">Non spécifié</option>
                <option value="primary" {{ old('education_level') == 'primary' ? 'selected' : '' }}>Primaire</option>
                <option value="secondary" {{ old('education_level') == 'secondary' ? 'selected' : '' }}>Secondaire</option>
                <option value="university" {{ old('education_level') == 'university' ? 'selected' : '' }}>Universitaire</option>
                <option value="postgraduate" {{ old('education_level') == 'postgraduate' ? 'selected' : '' }}>Post-universitaire</option>
              </select>
              @error('education_level')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Profession</label>
              <input type="text" class="form-control @error('profession') is-invalid @enderror" 
                     name="profession" value="{{ old('profession') }}">
              @error('profession')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Expérience électorale antérieure</label>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_electoral_experience" 
                       id="hasExperience" {{ old('has_electoral_experience') ? 'checked' : '' }}>
                <label class="form-check-label" for="hasExperience">
                  A déjà participé à des élections en tant qu'agent
                </label>
              </div>
              <textarea class="form-control @error('electoral_experience') is-invalid @enderror" 
                        name="electoral_experience" rows="3" 
                        placeholder="Détails de l'expérience électorale (élections, rôles, années...)">{{ old('electoral_experience') }}</textarea>
              @error('electoral_experience')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Compétences spéciales</label>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="languages" 
                           id="skillLanguages" {{ in_array('languages', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillLanguages">Multilingue</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="technology" 
                           id="skillTechnology" {{ in_array('technology', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillTechnology">Compétences IT</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="leadership" 
                           id="skillLeadership" {{ in_array('leadership', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillLeadership">Leadership</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="communication" 
                           id="skillCommunication" {{ in_array('communication', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillCommunication">Communication</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="conflict_resolution" 
                           id="skillConflict" {{ in_array('conflict_resolution', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillConflict">Résolution de conflits</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="skills[]" value="first_aid" 
                           id="skillFirstAid" {{ in_array('first_aid', old('skills', [])) ? 'checked' : '' }}>
                    <label class="form-check-label" for="skillFirstAid">Premiers secours</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Documents et photo -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-file-document-outline me-2"></i>Documents et Photo
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Photo d'identité</label>
              <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                     name="photo" accept="image/*">
              <div class="form-text">Format JPG, PNG. Taille max: 2MB</div>
              @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Pièce d'identité (scan)</label>
              <input type="file" class="form-control @error('id_document') is-invalid @enderror" 
                     name="id_document" accept="image/*,.pdf">
              <div class="form-text">CNI, Passeport. Format JPG, PNG, PDF. Taille max: 5MB</div>
              @error('id_document')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Documents supplémentaires</label>
              <div id="documentDropzone" class="dropzone">
                <div class="dz-message">
                  <i class="mdi mdi-cloud-upload mdi-48px text-muted mb-3"></i>
                  <h5>Glissez-déposez les fichiers ici ou cliquez pour sélectionner</h5>
                  <p class="text-muted">CV, certificats, attestations de formation...</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Disponibilité -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-calendar-clock me-2"></i>Disponibilité
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Disponible à partir du</label>
              <input type="date" class="form-control @error('available_from') is-invalid @enderror" 
                     name="available_from" value="{{ old('available_from') }}">
              @error('available_from')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Disponible jusqu'au</label>
              <input type="date" class="form-control @error('available_until') is-invalid @enderror" 
                     name="available_until" value="{{ old('available_until') }}">
              @error('available_until')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Contraintes de disponibilité</label>
              <textarea class="form-control @error('availability_notes') is-invalid @enderror" 
                        name="availability_notes" rows="3" 
                        placeholder="Horaires préférés, jours non disponibles, contraintes particulières...">{{ old('availability_notes') }}</textarea>
              @error('availability_notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Boutons d'action -->
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <a href="{{ route('electoral_agents.index') }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-arrow-left me-1"></i>Annuler
            </a>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-primary" id="saveAsDraft">
                <i class="mdi mdi-content-save-outline me-1"></i>Sauvegarder comme brouillon
              </button>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-account-plus me-1"></i>Créer l'Agent
              </button>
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
$(document).ready(function() {
  // Initialisation Select2
  $('.select2').select2({
    placeholder: 'Sélectionner...',
    allowClear: true
  });

  // Initialisation Flatpickr pour les dates
  $('.flatpickr-date').flatpickr({
    dateFormat: 'Y-m-d',
    locale: 'fr'
  });

  // Initialisation Dropzone
  Dropzone.autoDiscover = false;
  const documentDropzone = new Dropzone("#documentDropzone", {
    url: "{{ route('electoral_agents.upload.documents') }}",
    paramName: "documents",
    maxFilesize: 10,
    acceptedFiles: ".pdf,.doc,.docx,.jpg,.jpeg,.png",
    addRemoveLinks: true,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    dictDefaultMessage: "Glissez-déposez les fichiers ici ou cliquez pour sélectionner",
    dictRemoveFile: "Supprimer",
    dictCancelUpload: "Annuler",
    dictUploadCanceled: "Upload annulé",
    dictInvalidFileType: "Type de fichier non autorisé",
    dictFileTooBig: "Fichier trop volumineux (max 10MB)"
  });

  // Filtrage des bureaux de vote selon l'élection
  $('#electionSelect').on('change', function() {
    const electionId = $(this).val();
    const votingStationSelect = $('#votingStationSelect');
    
    if (electionId) {
      $.get(`/elections/${electionId}/voting-stations`)
        .done(function(stations) {
          votingStationSelect.empty().append('<option value="">Sélectionner un bureau</option>');
          stations.forEach(station => {
            votingStationSelect.append(
              `<option value="${station.id}">${station.name} - ${station.address}</option>`
            );
          });
        });
    } else {
      votingStationSelect.empty().append('<option value="">Assigner plus tard</option>');
    }
  });

  // Validation du formulaire
  $('#createAgentForm').on('submit', function(e) {
    e.preventDefault();
    
    // Validation côté client
    if (!validateForm()) {
      return false;
    }
    
    // Soumission avec indicateur de chargement
    const submitBtn = $(this).find('button[type="submit"]');
    const originalText = submitBtn.html();
    
    submitBtn.prop('disabled', true)
             .html('<i class="mdi mdi-loading mdi-spin me-1"></i>Création en cours...');
    
    // Soumission du formulaire
    this.submit();
  });

  // Sauvegarde comme brouillon
  $('#saveAsDraft').on('click', function() {
    const form = $('#createAgentForm');
    
    // Ajouter un champ hidden pour indiquer le statut brouillon
    $('<input>').attr({
      type: 'hidden',
      name: 'save_as_draft',
      value: '1'
    }).appendTo(form);
    
    form.submit();
  });

  // Validation des champs obligatoires
  function validateForm() {
    let isValid = true;
    const requiredFields = ['first_name', 'last_name', 'email', 'phone', 'election_id', 'role'];
    
    requiredFields.forEach(field => {
      const input = $(`[name="${field}"]`);
      if (!input.val().trim()) {
        input.addClass('is-invalid');
        isValid = false;
      } else {
        input.removeClass('is-invalid').addClass('is-valid');
      }
    });
    
    // Validation email
    const email = $('[name="email"]').val();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailRegex.test(email)) {
      $('[name="email"]').addClass('is-invalid');
      isValid = false;
    }
    
    if (!isValid) {
      toastr.error('Veuillez remplir tous les champs obligatoires correctement');
    }
    
    return isValid;
  }

  // Auto-sauvegarde toutes les 2 minutes
  setInterval(function() {
    const formData = $('#createAgentForm').serialize();
    
    $.post('{{ route("electoral_agents.autosave") }}', formData + '&_token={{ csrf_token() }}')
      .done(function(response) {
        if (response.success) {
          toastr.info('Brouillon sauvegardé automatiquement', '', {
            timeOut: 2000,
            positionClass: 'toast-bottom-right'
          });
        }
      });
  }, 120000); // 2 minutes
});
</script>
@endsection
