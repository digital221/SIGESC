@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier le Cas - Affaires Sociales - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/editor.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/quill/katex.js')}}"></script>
<script src="{{asset('assets/vendor/libs/quill/quill.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold py-3 mb-2">
        <span class="text-muted fw-light">Affaires Sociales /</span> Modifier {{ $socialCase->case_number }}
      </h4>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-{{ $socialCase->status_color }} fs-6">{{ $socialCase->status_display }}</span>
        <span class="badge bg-{{ $socialCase->priority_color }}">{{ $socialCase->priority_display }}</span>
        @if($socialCase->is_confidential)
        <span class="badge bg-warning">
          <i class="mdi mdi-lock me-1"></i>Confidentiel
        </span>
        @endif
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('social-affairs.show', $socialCase) }}" class="btn btn-outline-secondary">
        <i class="mdi mdi-arrow-left me-1"></i> Retour
      </a>
      <button type="button" class="btn btn-outline-info" onclick="saveDraft()">
        <i class="mdi mdi-content-save-outline me-1"></i> Sauvegarder brouillon
      </button>
    </div>
  </div>

  @if($socialCase->status === 'rejected' || $socialCase->status === 'completed' || $socialCase->status === 'cancelled')
  <div class="alert alert-warning d-flex align-items-center" role="alert">
    <i class="mdi mdi-alert-circle-outline me-2"></i>
    <div>
      <strong>Attention :</strong> Ce cas a le statut "{{ $socialCase->status_display }}". 
      Les modifications sont limitées aux notes administratives uniquement.
    </div>
  </div>
  @endif

  <form id="edit-form" method="POST" action="{{ route('social-affairs.update', $socialCase) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
      <!-- Colonne principale -->
      <div class="col-lg-8">
        <!-- Section 1: Informations générales -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations générales
            </h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="title">Titre du cas *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title', $socialCase->title) }}" 
                       {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'readonly' : '' }} required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label" for="case_type">Type d'affaire *</label>
                <select class="form-select @error('case_type') is-invalid @enderror" 
                        id="case_type" name="case_type" 
                        {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }} required>
                  <option value="">Sélectionner un type</option>
                  <option value="assistance" {{ old('case_type', $socialCase->case_type) == 'assistance' ? 'selected' : '' }}>Assistance générale</option>
                  <option value="repatriation" {{ old('case_type', $socialCase->case_type) == 'repatriation' ? 'selected' : '' }}>Rapatriement</option>
                  <option value="emergency_aid" {{ old('case_type', $socialCase->case_type) == 'emergency_aid' ? 'selected' : '' }}>Aide d'urgence</option>
                  <option value="social_support" {{ old('case_type', $socialCase->case_type) == 'social_support' ? 'selected' : '' }}>Soutien social</option>
                  <option value="medical_assistance" {{ old('case_type', $socialCase->case_type) == 'medical_assistance' ? 'selected' : '' }}>Assistance médicale</option>
                  <option value="legal_aid" {{ old('case_type', $socialCase->case_type) == 'legal_aid' ? 'selected' : '' }}>Aide juridique</option>
                  <option value="family_reunification" {{ old('case_type', $socialCase->case_type) == 'family_reunification' ? 'selected' : '' }}>Regroupement familial</option>
                  <option value="other" {{ old('case_type', $socialCase->case_type) == 'other' ? 'selected' : '' }}>Autre</option>
                </select>
                @error('case_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="priority">Priorité *</label>
                <select class="form-select @error('priority') is-invalid @enderror" 
                        id="priority" name="priority" 
                        {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }} required>
                  <option value="low" {{ old('priority', $socialCase->priority) == 'low' ? 'selected' : '' }}>Faible</option>
                  <option value="medium" {{ old('priority', $socialCase->priority) == 'medium' ? 'selected' : '' }}>Moyenne</option>
                  <option value="high" {{ old('priority', $socialCase->priority) == 'high' ? 'selected' : '' }}>Élevée</option>
                  <option value="urgent" {{ old('priority', $socialCase->priority) == 'urgent' ? 'selected' : '' }}>Urgente</option>
                </select>
                @error('priority')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label" for="consular_post_id">Poste consulaire *</label>
                <select class="form-select @error('consular_post_id') is-invalid @enderror" 
                        id="consular_post_id" name="consular_post_id" 
                        {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }} required>
                  <option value="">Sélectionner un poste</option>
                  @foreach($consularPosts as $post)
                  <option value="{{ $post->id }}" {{ old('consular_post_id', $socialCase->consular_post_id) == $post->id ? 'selected' : '' }}>
                    {{ $post->name }}
                  </option>
                  @endforeach
                </select>
                @error('consular_post_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label" for="description">Description détaillée *</label>
              <div id="description-editor" style="height: 150px;">{!! old('description', $socialCase->description) !!}</div>
              <input type="hidden" name="description" id="description-input">
              @error('description')
              <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="mb-3">
              <label class="form-label" for="circumstances">Circonstances</label>
              <textarea class="form-control @error('circumstances') is-invalid @enderror" 
                        id="circumstances" name="circumstances" rows="3" 
                        {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('circumstances', $socialCase->circumstances) }}</textarea>
              @error('circumstances')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Section 2: Détails spécifiques -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-file-document-outline me-2"></i>
              Détails spécifiques
            </h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="amount_requested">Montant demandé</label>
                <div class="input-group">
                  <input type="number" class="form-control @error('amount_requested') is-invalid @enderror" 
                         id="amount_requested" name="amount_requested" step="0.01" min="0" 
                         value="{{ old('amount_requested', $socialCase->amount_requested) }}"
                         {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'readonly' : '' }}>
                  <select class="form-select" name="currency" style="max-width: 100px;" 
                          {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }}>
                    <option value="EUR" {{ old('currency', $socialCase->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                    <option value="USD" {{ old('currency', $socialCase->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                    <option value="XOF" {{ old('currency', $socialCase->currency) == 'XOF' ? 'selected' : '' }}>XOF</option>
                  </select>
                </div>
                @error('amount_requested')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label" for="assistance_details">Détails de l'assistance</label>
                <textarea class="form-control @error('assistance_details') is-invalid @enderror" 
                          id="assistance_details" name="assistance_details" rows="3"
                          {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'readonly' : '' }}>{{ old('assistance_details', $socialCase->assistance_details) }}</textarea>
                @error('assistance_details')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="is_urgent" name="is_urgent" value="1" 
                         {{ old('is_urgent', $socialCase->is_urgent) ? 'checked' : '' }}
                         {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }}>
                  <label class="form-check-label" for="is_urgent">
                    Cas urgent
                  </label>
                </div>
              </div>
              
              <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="is_confidential" name="is_confidential" value="1" 
                         {{ old('is_confidential', $socialCase->is_confidential) ? 'checked' : '' }}
                         {{ in_array($socialCase->status, ['rejected', 'completed', 'cancelled']) ? 'disabled' : '' }}>
                  <label class="form-check-label" for="is_confidential">
                    Cas confidentiel
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 3: Notes administratives -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-note-text-outline me-2"></i>
              Notes administratives
            </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label" for="admin_notes">Notes internes</label>
              <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                        id="admin_notes" name="admin_notes" rows="4" 
                        placeholder="Notes visibles uniquement par l'administration...">{{ old('admin_notes', $socialCase->admin_notes) }}</textarea>
              @error('admin_notes')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="text-muted">Ces notes ne sont visibles que par les administrateurs</small>
            </div>
            
            @can('assign_social_cases')
            <div class="mb-3">
              <label class="form-label" for="assigned_to">Assigné à</label>
              <select class="form-select @error('assigned_to') is-invalid @enderror" 
                      id="assigned_to" name="assigned_to">
                <option value="">Non assigné</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('assigned_to', $socialCase->assigned_to) == $user->id ? 'selected' : '' }}>
                  {{ $user->name }} ({{ $user->email }})
                </option>
                @endforeach
              </select>
              @error('assigned_to')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            @endcan
          </div>
        </div>
      </div>

      <!-- Colonne latérale -->
      <div class="col-lg-4">
        <!-- Informations du cas -->
        <div class="card mb-4">
          <div class="card-header">
            <h6 class="card-title mb-0">Informations du cas</h6>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <small class="text-muted">Numéro de cas:</small>
              <div class="fw-medium">{{ $socialCase->case_number }}</div>
            </div>
            
            <div class="mb-3">
              <small class="text-muted">Citoyen:</small>
              <div class="d-flex align-items-center">
                <div class="avatar avatar-sm me-2">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ strtoupper(substr($socialCase->citizen->first_name, 0, 1)) }}{{ strtoupper(substr($socialCase->citizen->last_name, 0, 1)) }}
                  </span>
                </div>
                <div>
                  <div class="fw-medium">{{ $socialCase->citizen->first_name }} {{ $socialCase->citizen->last_name }}</div>
                  <small class="text-muted">{{ $socialCase->citizen->email }}</small>
                </div>
              </div>
            </div>
            
            <div class="mb-3">
              <small class="text-muted">Créé le:</small>
              <div>{{ $socialCase->created_at->format('d/m/Y H:i') }}</div>
              <small class="text-muted">{{ $socialCase->created_at->diffForHumans() }}</small>
            </div>
            
            <div class="mb-3">
              <small class="text-muted">Dernière modification:</small>
              <div>{{ $socialCase->updated_at->format('d/m/Y H:i') }}</div>
              <small class="text-muted">{{ $socialCase->updated_at->diffForHumans() }}</small>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="card">
          <div class="card-header">
            <h6 class="card-title mb-0">Actions</h6>
          </div>
          <div class="card-body">
            <button type="submit" class="btn btn-primary w-100 mb-2">
              <i class="mdi mdi-content-save me-1"></i> Enregistrer les modifications
            </button>
            
            <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="resetForm()">
              <i class="mdi mdi-refresh me-1"></i> Réinitialiser
            </button>
            
            <a href="{{ route('social-affairs.show', $socialCase) }}" class="btn btn-outline-info w-100">
              <i class="mdi mdi-eye me-1"></i> Voir les détails
            </a>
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
let autoSaveInterval;
const AUTOSAVE_KEY = 'social_case_edit_{{ $socialCase->id }}';

$(document).ready(function() {
  initializeComponents();
  setupAutoSave();
  setupKeyboardShortcuts();
});

function initializeComponents() {
  // Select2
  $('#case_type, #priority, #consular_post_id, #assigned_to').select2({
    theme: 'bootstrap-5'
  });
  
  // Quill Editor
  @if(!in_array($socialCase->status, ['rejected', 'completed', 'cancelled']))
  quillEditor = new Quill('#description-editor', {
    theme: 'snow',
    modules: {
      toolbar: [
        ['bold', 'italic', 'underline'],
        ['link'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        ['clean']
      ]
    }
  });
  
  quillEditor.on('text-change', function() {
    $('#description-input').val(quillEditor.root.innerHTML);
  });
  @else
  $('#description-editor').html('{!! addslashes($socialCase->description) !!}');
  @endif
}

function setupAutoSave() {
  autoSaveInterval = setInterval(function() {
    saveDraft();
  }, 30000);
}

function setupKeyboardShortcuts() {
  $(document).keydown(function(e) {
    if (e.ctrlKey) {
      switch(e.which) {
        case 83: // Ctrl+S
          e.preventDefault();
          saveDraft();
          break;
        case 13: // Ctrl+Enter
          e.preventDefault();
          $('#edit-form').submit();
          break;
      }
    }
  });
}

function saveDraft() {
  const formData = {
    title: $('#title').val(),
    case_type: $('#case_type').val(),
    priority: $('#priority').val(),
    consular_post_id: $('#consular_post_id').val(),
    description: quillEditor ? quillEditor.root.innerHTML : $('#description-editor').html(),
    circumstances: $('#circumstances').val(),
    amount_requested: $('#amount_requested').val(),
    currency: $('select[name="currency"]').val(),
    assistance_details: $('#assistance_details').val(),
    is_urgent: $('#is_urgent').is(':checked'),
    is_confidential: $('#is_confidential').is(':checked'),
    admin_notes: $('#admin_notes').val(),
    assigned_to: $('#assigned_to').val(),
    timestamp: new Date().toISOString()
  };
  
  localStorage.setItem(AUTOSAVE_KEY, JSON.stringify(formData));
  
  toastr.info('Brouillon sauvegardé automatiquement', '', {
    timeOut: 2000,
    positionClass: 'toast-bottom-right'
  });
}

function resetForm() {
  if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les modifications non sauvegardées seront perdues.')) {
    location.reload();
  }
}

// Soumission du formulaire
$('#edit-form').on('submit', function(e) {
  if (quillEditor) {
    $('#description-input').val(quillEditor.root.innerHTML);
  }
  
  // Supprimer le brouillon après soumission réussie
  localStorage.removeItem(AUTOSAVE_KEY);
});
</script>
@endsection
