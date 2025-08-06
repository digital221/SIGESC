@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier Agent Électoral - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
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
            <i class="mdi mdi-pencil me-2"></i>Modifier Agent Électoral
          </h5>
          <p class="text-muted mb-0">{{ $agent->first_name ?? 'Prénom' }} {{ $agent->last_name ?? 'Nom' }}</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('electoral_agents.show', $agent ?? 1) }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>Retour
          </a>
        </div>
      </div>
    </div>

    <!-- Formulaire -->
    <form id="editAgentForm" action="{{ route('electoral_agents.update', $agent ?? 1) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      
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
              <label class="form-label">Prénom <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                     name="first_name" value="{{ old('first_name', $agent->first_name ?? '') }}" required>
              @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                     name="last_name" value="{{ old('last_name', $agent->last_name ?? '') }}" required>
              @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" 
                     name="email" value="{{ old('email', $agent->email ?? '') }}" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Téléphone <span class="text-danger">*</span></label>
              <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                     name="phone" value="{{ old('phone', $agent->phone ?? '') }}" required>
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Date de naissance</label>
              <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                     name="date_of_birth" value="{{ old('date_of_birth', isset($agent->date_of_birth) ? $agent->date_of_birth->format('Y-m-d') : '') }}">
              @error('date_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Nationalité</label>
              <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                     name="nationality" value="{{ old('nationality', $agent->nationality ?? 'Sénégalaise') }}">
              @error('nationality')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Adresse</label>
              <textarea class="form-control @error('address') is-invalid @enderror" 
                        name="address" rows="3">{{ old('address', $agent->address ?? '') }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Rôle et affectation -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-badge-account-outline me-2"></i>Rôle et Affectation
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Élection <span class="text-danger">*</span></label>
              <select class="form-select select2 @error('election_id') is-invalid @enderror" 
                      name="election_id" required>
                <option value="">Sélectionner</option>
                @foreach($elections ?? [] as $election)
                  <option value="{{ $election->id }}" 
                    {{ old('election_id', $agent->election_id ?? '') == $election->id ? 'selected' : '' }}>
                    {{ $election->title }}
                  </option>
                @endforeach
              </select>
              @error('election_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Rôle <span class="text-danger">*</span></label>
              <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                <option value="">Sélectionner</option>
                <option value="president" {{ old('role', $agent->role ?? '') == 'president' ? 'selected' : '' }}>Président</option>
                <option value="secretary" {{ old('role', $agent->role ?? '') == 'secretary' ? 'selected' : '' }}>Secrétaire</option>
                <option value="assessor" {{ old('role', $agent->role ?? '') == 'assessor' ? 'selected' : '' }}>Assesseur</option>
                <option value="security" {{ old('role', $agent->role ?? '') == 'security' ? 'selected' : '' }}>Sécurité</option>
              </select>
              @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Bureau de vote</label>
              <select class="form-select select2 @error('voting_station_id') is-invalid @enderror" 
                      name="voting_station_id">
                <option value="">Aucun</option>
                @foreach($votingStations ?? [] as $station)
                  <option value="{{ $station->id }}" 
                    {{ old('voting_station_id', $agent->voting_station_id ?? '') == $station->id ? 'selected' : '' }}>
                    {{ $station->name }}
                  </option>
                @endforeach
              </select>
              @error('voting_station_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Statut</label>
              <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="assigned" {{ old('status', $agent->status ?? 'assigned') == 'assigned' ? 'selected' : '' }}>Assigné</option>
                <option value="present" {{ old('status', $agent->status ?? '') == 'present' ? 'selected' : '' }}>Présent</option>
                <option value="absent" {{ old('status', $agent->status ?? '') == 'absent' ? 'selected' : '' }}>Absent</option>
                <option value="training" {{ old('status', $agent->status ?? '') == 'training' ? 'selected' : '' }}>Formation</option>
                <option value="available" {{ old('status', $agent->status ?? '') == 'available' ? 'selected' : '' }}>Disponible</option>
              </select>
              @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Compétences -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-school-outline me-2"></i>Compétences
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Niveau d'éducation</label>
              <select class="form-select @error('education_level') is-invalid @enderror" name="education_level">
                <option value="">Non spécifié</option>
                <option value="primary" {{ old('education_level', $agent->education_level ?? '') == 'primary' ? 'selected' : '' }}>Primaire</option>
                <option value="secondary" {{ old('education_level', $agent->education_level ?? '') == 'secondary' ? 'selected' : '' }}>Secondaire</option>
                <option value="university" {{ old('education_level', $agent->education_level ?? '') == 'university' ? 'selected' : '' }}>Universitaire</option>
              </select>
              @error('education_level')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Profession</label>
              <input type="text" class="form-control @error('profession') is-invalid @enderror" 
                     name="profession" value="{{ old('profession', $agent->profession ?? '') }}">
              @error('profession')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Expérience électorale</label>
              <textarea class="form-control @error('electoral_experience') is-invalid @enderror" 
                        name="electoral_experience" rows="3">{{ old('electoral_experience', $agent->electoral_experience ?? '') }}</textarea>
              @error('electoral_experience')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Documents -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title mb-0">
            <i class="mdi mdi-file-document-outline me-2"></i>Documents
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Photo</label>
              @if(isset($agent->photo) && $agent->photo)
                <div class="mb-2">
                  <img src="{{ Storage::url($agent->photo) }}" alt="Photo" class="img-thumbnail" style="max-width: 150px;">
                </div>
              @endif
              <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                     name="photo" accept="image/*">
              @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Pièce d'identité</label>
              @if(isset($agent->id_document) && $agent->id_document)
                <div class="mb-2">
                  <a href="{{ Storage::url($agent->id_document) }}" target="_blank" class="btn btn-sm btn-outline-info">
                    <i class="mdi mdi-eye me-1"></i>Voir document
                  </a>
                </div>
              @endif
              <input type="file" class="form-control @error('id_document') is-invalid @enderror" 
                     name="id_document" accept="image/*,.pdf">
              @error('id_document')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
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
              <label class="form-label">Disponible du</label>
              <input type="date" class="form-control @error('available_from') is-invalid @enderror" 
                     name="available_from" value="{{ old('available_from', isset($agent->available_from) ? $agent->available_from->format('Y-m-d') : '') }}">
              @error('available_from')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Disponible jusqu'au</label>
              <input type="date" class="form-control @error('available_until') is-invalid @enderror" 
                     name="available_until" value="{{ old('available_until', isset($agent->available_until) ? $agent->available_until->format('Y-m-d') : '') }}">
              @error('available_until')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Notes</label>
              <textarea class="form-control @error('availability_notes') is-invalid @enderror" 
                        name="availability_notes" rows="3">{{ old('availability_notes', $agent->availability_notes ?? '') }}</textarea>
              @error('availability_notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <a href="{{ route('electoral_agents.show', $agent ?? 1) }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-arrow-left me-1"></i>Annuler
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="mdi mdi-check me-1"></i>Mettre à jour
            </button>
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
  // Select2
  $('.select2').select2({
    placeholder: 'Sélectionner...',
    allowClear: true
  });

  // Validation
  $('#editAgentForm').on('submit', function(e) {
    const submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i>Mise à jour...');
  });
});
</script>
@endsection
