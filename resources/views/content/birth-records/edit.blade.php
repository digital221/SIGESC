@extends('layouts/contentLayoutMaster')

@section('title', 'Modifier Acte de Naissance - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/birth-records-edit.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Actes de Naissance /</span> 
  <span class="fw-medium">Modifier {{ $birthRecord->registre_reference }}</span>
</h4>

<div class="row">
  <!-- Edit Form -->
  <div class="col-xl-8 col-lg-7 col-md-7">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Modifier l'Acte de Naissance</h5>
        <div class="card-header-elements">
          @if($birthRecord->statut === 'valide')
            <span class="badge bg-success">Validé</span>
          @elseif($birthRecord->statut === 'en_attente')
            <span class="badge bg-warning">En Attente</span>
          @elseif($birthRecord->statut === 'rejete')
            <span class="badge bg-danger">Rejeté</span>
          @else
            <span class="badge bg-secondary">Brouillon</span>
          @endif
        </div>
      </div>
      <div class="card-body">
        <form id="editBirthRecordForm" method="POST" action="{{ route('birth-records.update', $birthRecord) }}">
          @csrf
          @method('PUT')
          
          <!-- Alert for validated records -->
          @if($birthRecord->statut === 'valide')
          <div class="alert alert-warning" role="alert">
            <h6 class="alert-heading">Acte Validé</h6>
            <p class="mb-0">Cet acte a été validé. Les modifications nécessiteront une nouvelle validation.</p>
          </div>
          @endif

          <!-- Registre Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold">Informations du Registre</h6>
              <hr class="mt-2 mb-3">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="annee_registre">Année du Registre *</label>
              <input type="number" id="annee_registre" name="annee_registre" class="form-control" 
                     value="{{ old('annee_registre', $birthRecord->annee_registre) }}" 
                     min="1960" max="{{ date('Y') }}" required />
              @error('annee_registre')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="numero_registre">Numéro du Registre *</label>
              <input type="number" id="numero_registre" name="numero_registre" class="form-control" 
                     value="{{ old('numero_registre', $birthRecord->numero_registre) }}" 
                     min="1" required />
              @error('numero_registre')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="numero_registre_lettres">Numéro en Lettres</label>
              <input type="text" id="numero_registre_lettres" name="numero_registre_lettres" class="form-control" 
                     value="{{ old('numero_registre_lettres', $birthRecord->numero_registre_lettres) }}" />
            </div>
          </div>

          <!-- Child Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold">Informations de l'Enfant</h6>
              <hr class="mt-2 mb-3">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="prenom_enfant">Prénom de l'Enfant *</label>
              <input type="text" id="prenom_enfant" name="prenom_enfant" class="form-control" 
                     value="{{ old('prenom_enfant', $birthRecord->prenom_enfant) }}" required />
              @error('prenom_enfant')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="nom_enfant">Nom de l'Enfant *</label>
              <input type="text" id="nom_enfant" name="nom_enfant" class="form-control" 
                     value="{{ old('nom_enfant', $birthRecord->nom_enfant) }}" required />
              @error('nom_enfant')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="date_naissance">Date de Naissance *</label>
              <input type="text" id="date_naissance" name="date_naissance" class="form-control flatpickr-date" 
                     value="{{ old('date_naissance', $birthRecord->date_naissance->format('d/m/Y')) }}" required />
              @error('date_naissance')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="heure_naissance">Heure de Naissance</label>
              <input type="time" id="heure_naissance" name="heure_naissance" class="form-control" 
                     value="{{ old('heure_naissance', $birthRecord->heure_naissance) }}" />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="sexe">Sexe *</label>
              <select id="sexe" name="sexe" class="form-select" required>
                <option value="">Sélectionner le sexe</option>
                <option value="masculin" {{ old('sexe', $birthRecord->sexe) == 'masculin' ? 'selected' : '' }}>Masculin</option>
                <option value="feminin" {{ old('sexe', $birthRecord->sexe) == 'feminin' ? 'selected' : '' }}>Féminin</option>
              </select>
              @error('sexe')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="lieu_naissance">Lieu de Naissance *</label>
              <input type="text" id="lieu_naissance" name="lieu_naissance" class="form-control" 
                     value="{{ old('lieu_naissance', $birthRecord->lieu_naissance) }}" required />
              @error('lieu_naissance')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Parents Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold">Informations des Parents</h6>
              <hr class="mt-2 mb-3">
            </div>
            
            <!-- Father -->
            <div class="col-12 mb-3">
              <h6 class="fw-medium">Père</h6>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="prenom_pere">Prénom du Père</label>
              <input type="text" id="prenom_pere" name="prenom_pere" class="form-control" 
                     value="{{ old('prenom_pere', $birthRecord->prenom_pere) }}" />
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="nom_pere">Nom du Père</label>
              <input type="text" id="nom_pere" name="nom_pere" class="form-control" 
                     value="{{ old('nom_pere', $birthRecord->nom_pere) }}" />
            </div>
            
            <!-- Mother -->
            <div class="col-12 mb-3 mt-3">
              <h6 class="fw-medium">Mère *</h6>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="prenom_mere">Prénom de la Mère *</label>
              <input type="text" id="prenom_mere" name="prenom_mere" class="form-control" 
                     value="{{ old('prenom_mere', $birthRecord->prenom_mere) }}" required />
              @error('prenom_mere')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="nom_mere">Nom de la Mère *</label>
              <input type="text" id="nom_mere" name="nom_mere" class="form-control" 
                     value="{{ old('nom_mere', $birthRecord->nom_mere) }}" required />
              @error('nom_mere')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Geographic Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold">Informations Géographiques</h6>
              <hr class="mt-2 mb-3">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label" for="centre">Centre d'État Civil</label>
              <input type="text" id="centre" name="centre" class="form-control" 
                     value="{{ old('centre', $birthRecord->centre) }}" />
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="commune">Commune</label>
              <input type="text" id="commune" name="commune" class="form-control" 
                     value="{{ old('commune', $birthRecord->commune) }}" />
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="ville">Ville</label>
              <input type="text" id="ville" name="ville" class="form-control" 
                     value="{{ old('ville', $birthRecord->ville) }}" />
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" for="region">Région</label>
              <input type="text" id="region" name="region" class="form-control" 
                     value="{{ old('region', $birthRecord->region) }}" />
            </div>
          </div>

          <!-- Status and Notes -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="fw-semibold">Statut et Notes</h6>
              <hr class="mt-2 mb-3">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="statut">Statut</label>
              <select id="statut" name="statut" class="form-select">
                <option value="brouillon" {{ old('statut', $birthRecord->statut) == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                <option value="en_attente" {{ old('statut', $birthRecord->statut) == 'en_attente' ? 'selected' : '' }}>En Attente de Validation</option>
                @if($birthRecord->statut === 'valide')
                <option value="valide" selected>Validé</option>
                @endif
                @if($birthRecord->statut === 'rejete')
                <option value="rejete" selected>Rejeté</option>
                @endif
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label" for="notes_modification">Notes de Modification</label>
              <textarea id="notes_modification" name="notes_modification" class="form-control" rows="3" 
                        placeholder="Indiquez les raisons de cette modification...">{{ old('notes_modification') }}</textarea>
              <div class="form-text">Ces notes seront ajoutées à l'historique de l'acte</div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary me-2">
                <i class="mdi mdi-content-save me-1"></i>
                Enregistrer les Modifications
              </button>
              <a href="{{ route('birth-records.show', $birthRecord) }}" class="btn btn-label-secondary me-2">
                <i class="mdi mdi-arrow-left me-1"></i>
                Annuler
              </a>
              <button type="button" class="btn btn-label-info" id="previewChanges">
                <i class="mdi mdi-eye me-1"></i>
                Aperçu des Modifications
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5">
    <!-- Current Information -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Informations Actuelles</h5>
      </div>
      <div class="card-body">
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-2">
              <span class="fw-medium me-2">Référence:</span>
              <span>{{ $birthRecord->registre_reference }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Enfant:</span>
              <span>{{ $birthRecord->prenom_enfant }} {{ $birthRecord->nom_enfant }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Date:</span>
              <span>{{ $birthRecord->date_naissance->format('d/m/Y') }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Sexe:</span>
              <span>{{ ucfirst($birthRecord->sexe) }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Lieu:</span>
              <span>{{ $birthRecord->lieu_naissance }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Mère:</span>
              <span>{{ $birthRecord->prenom_mere }} {{ $birthRecord->nom_mere }}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-2">Père:</span>
              <span>{{ $birthRecord->prenom_pere ? $birthRecord->prenom_pere . ' ' . $birthRecord->nom_pere : 'Non renseigné' }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Change History -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Historique des Modifications</h5>
      </div>
      <div class="card-body">
        <div class="timeline timeline-advance">
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-success">
              <i class="mdi mdi-plus"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-2">
                <h6 class="mb-0">Création</h6>
                <small class="text-muted">{{ $birthRecord->created_at->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-0">Acte créé par {{ $birthRecord->ajoutePar->name ?? 'Système' }}</p>
            </div>
          </div>

          @if($birthRecord->updated_at != $birthRecord->created_at)
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-info">
              <i class="mdi mdi-pencil"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-2">
                <h6 class="mb-0">Dernière Modification</h6>
                <small class="text-muted">{{ $birthRecord->updated_at->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-0">Modifié par {{ Auth::user()->name }}</p>
            </div>
          </div>
          @endif

          @if($birthRecord->statut === 'valide' && $birthRecord->validePar)
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="mdi mdi-check"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-2">
                <h6 class="mb-0">Validation</h6>
                <small class="text-muted">{{ $birthRecord->valide_le->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-0">Validé par {{ $birthRecord->validePar->name }}</p>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Actions Rapides</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <button type="button" class="btn btn-outline-primary btn-sm" id="autoFillLocation">
            <i class="mdi mdi-map-marker me-1"></i>
            Auto-compléter Localisation
          </button>
          <button type="button" class="btn btn-outline-info btn-sm" id="validateNames">
            <i class="mdi mdi-account-check me-1"></i>
            Vérifier Noms
          </button>
          <button type="button" class="btn btn-outline-warning btn-sm" id="checkDuplicates">
            <i class="mdi mdi-content-duplicate me-1"></i>
            Vérifier Doublons
          </button>
          <hr>
          <a href="{{ route('birth-records.show', $birthRecord) }}" class="btn btn-outline-secondary btn-sm">
            <i class="mdi mdi-eye me-1"></i>
            Voir l'Acte
          </a>
          @if($birthRecord->statut === 'valide')
          <a href="{{ route('birth-records.pdf', $birthRecord) }}" class="btn btn-outline-success btn-sm" target="_blank">
            <i class="mdi mdi-file-pdf-box me-1"></i>
            Télécharger PDF
          </a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Preview Changes Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aperçu des Modifications</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="changesPreview">
          <!-- Changes will be populated here -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-primary" id="confirmChanges">Confirmer les Modifications</button>
      </div>
    </div>
  </div>
</div>
@endsection
