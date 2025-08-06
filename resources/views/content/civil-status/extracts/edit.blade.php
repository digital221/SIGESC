@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier Demande d\'Extrait')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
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
                                    <i class="mdi mdi-pencil-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Modifier Demande d'Extrait</h4>
                                <p class="card-text mb-0 opacity-75">
                                    #{{ $extract->reference_number ?? 'EXT-2025-001' }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @switch($extract->status ?? 'draft')
                                @case('draft')
                                    <span class="badge bg-light text-dark fs-6">Brouillon</span>
                                    @break
                                @case('submitted')
                                    <span class="badge bg-info fs-6">Soumis</span>
                                    @break
                                @case('processing')
                                    <span class="badge bg-warning fs-6">En traitement</span>
                                    @break
                                @case('ready')
                                    <span class="badge bg-success fs-6">Prêt</span>
                                    @break
                                @case('delivered')
                                    <span class="badge bg-primary fs-6">Livré</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6">{{ $extract->status ?? 'Brouillon' }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading">
                <i class="mdi mdi-alert-circle-outline me-2"></i>Erreurs de validation
            </h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('civil-status.extracts.update', $extract->id ?? 1) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Section 1: Type d'extrait -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-document-outline me-2"></i>
                    Type d'extrait demandé
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Type d'acte -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('document_type') is-invalid @enderror" 
                                    id="document_type" name="document_type" required>
                                <option value="">Sélectionner le type d'acte</option>
                                <option value="naissance" {{ old('document_type', $extract->document_type ?? 'naissance') == 'naissance' ? 'selected' : '' }}>Acte de naissance</option>
                                <option value="mariage" {{ old('document_type', $extract->document_type ?? 'naissance') == 'mariage' ? 'selected' : '' }}>Acte de mariage</option>
                                <option value="deces" {{ old('document_type', $extract->document_type ?? 'naissance') == 'deces' ? 'selected' : '' }}>Acte de décès</option>
                                <option value="reconnaissance" {{ old('document_type', $extract->document_type ?? 'naissance') == 'reconnaissance' ? 'selected' : '' }}>Acte de reconnaissance</option>
                            </select>
                            <label for="document_type">Type d'acte *</label>
                            @error('document_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type d'extrait -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('extract_type') is-invalid @enderror" 
                                    id="extract_type" name="extract_type" required>
                                <option value="">Sélectionner le type d'extrait</option>
                                <option value="copie_integrale" {{ old('extract_type', $extract->extract_type ?? 'copie_integrale') == 'copie_integrale' ? 'selected' : '' }}>Copie intégrale</option>
                                <option value="extrait_avec_filiation" {{ old('extract_type', $extract->extract_type ?? 'copie_integrale') == 'extrait_avec_filiation' ? 'selected' : '' }}>Extrait avec filiation</option>
                                <option value="extrait_sans_filiation" {{ old('extract_type', $extract->extract_type ?? 'copie_integrale') == 'extrait_sans_filiation' ? 'selected' : '' }}>Extrait sans filiation</option>
                                <option value="extrait_plurilingue" {{ old('extract_type', $extract->extract_type ?? 'copie_integrale') == 'extrait_plurilingue' ? 'selected' : '' }}>Extrait plurilingue</option>
                            </select>
                            <label for="extract_type">Type d'extrait *</label>
                            @error('extract_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nombre de copies -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" min="1" max="10" class="form-control @error('copies_count') is-invalid @enderror" 
                                   id="copies_count" name="copies_count" 
                                   value="{{ old('copies_count', $extract->copies_count ?? '1') }}" 
                                   placeholder="Nombre de copies" required>
                            <label for="copies_count">Nombre de copies *</label>
                            @error('copies_count')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Urgence -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('urgency') is-invalid @enderror" 
                                    id="urgency" name="urgency" required>
                                <option value="">Sélectionner l'urgence</option>
                                <option value="normale" {{ old('urgency', $extract->urgency ?? 'normale') == 'normale' ? 'selected' : '' }}>Normale (7-10 jours)</option>
                                <option value="rapide" {{ old('urgency', $extract->urgency ?? 'normale') == 'rapide' ? 'selected' : '' }}>Rapide (3-5 jours)</option>
                                <option value="urgente" {{ old('urgency', $extract->urgency ?? 'normale') == 'urgente' ? 'selected' : '' }}>Urgente (24-48h)</option>
                            </select>
                            <label for="urgency">Niveau d'urgence *</label>
                            @error('urgency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Informations de la personne concernée -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-outline me-2"></i>
                    Informations de la personne concernée
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Prénom(s) -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('person_first_name') is-invalid @enderror" 
                                   id="person_first_name" name="person_first_name" 
                                   value="{{ old('person_first_name', $extract->person_first_name ?? 'Aminata') }}" 
                                   placeholder="Prénom(s)" required>
                            <label for="person_first_name">Prénom(s) *</label>
                            @error('person_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('person_last_name') is-invalid @enderror" 
                                   id="person_last_name" name="person_last_name" 
                                   value="{{ old('person_last_name', $extract->person_last_name ?? 'DIALLO') }}" 
                                   placeholder="Nom" required>
                            <label for="person_last_name">Nom *</label>
                            @error('person_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date de naissance/événement -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('event_date') is-invalid @enderror" 
                                   id="event_date" name="event_date" 
                                   value="{{ old('event_date', $extract->event_date ?? '1995-06-15') }}" required>
                            <label for="event_date">Date de naissance/événement *</label>
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lieu de naissance/événement -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('event_place') is-invalid @enderror" 
                                   id="event_place" name="event_place" 
                                   value="{{ old('event_place', $extract->event_place ?? 'Dakar, Sénégal') }}" 
                                   placeholder="Lieu" required>
                            <label for="event_place">Lieu de naissance/événement *</label>
                            @error('event_place')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom du père -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                   id="father_name" name="father_name" 
                                   value="{{ old('father_name', $extract->father_name ?? 'Mamadou DIALLO') }}" 
                                   placeholder="Nom du père">
                            <label for="father_name">Nom du père</label>
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom de la mère -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('mother_name') is-invalid @enderror" 
                                   id="mother_name" name="mother_name" 
                                   value="{{ old('mother_name', $extract->mother_name ?? 'Aïssatou FALL') }}" 
                                   placeholder="Nom de la mère">
                            <label for="mother_name">Nom de la mère</label>
                            @error('mother_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Informations du demandeur -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-account-voice me-2"></i>
                    Informations du demandeur
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Nom complet demandeur -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('requester_name') is-invalid @enderror" 
                                   id="requester_name" name="requester_name" 
                                   value="{{ old('requester_name', $extract->requester_name ?? 'Aminata DIALLO') }}" 
                                   placeholder="Nom complet" required>
                            <label for="requester_name">Nom complet du demandeur *</label>
                            @error('requester_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lien avec la personne concernée -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('requester_relationship') is-invalid @enderror" 
                                    id="requester_relationship" name="requester_relationship" required>
                                <option value="">Sélectionner le lien</option>
                                <option value="interesse" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'interesse' ? 'selected' : '' }}>Intéressé(e)</option>
                                <option value="pere" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'pere' ? 'selected' : '' }}>Père</option>
                                <option value="mere" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'mere' ? 'selected' : '' }}>Mère</option>
                                <option value="conjoint" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'conjoint' ? 'selected' : '' }}>Conjoint(e)</option>
                                <option value="enfant" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                                <option value="avocat" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'avocat' ? 'selected' : '' }}>Avocat</option>
                                <option value="notaire" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'notaire' ? 'selected' : '' }}>Notaire</option>
                                <option value="autre" {{ old('requester_relationship', $extract->requester_relationship ?? 'interesse') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="requester_relationship">Lien avec la personne *</label>
                            @error('requester_relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email demandeur -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" class="form-control @error('requester_email') is-invalid @enderror" 
                                   id="requester_email" name="requester_email" 
                                   value="{{ old('requester_email', $extract->requester_email ?? 'aminata.diallo@email.com') }}" 
                                   placeholder="Email">
                            <label for="requester_email">Email du demandeur</label>
                            @error('requester_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Téléphone demandeur -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="tel" class="form-control @error('requester_phone') is-invalid @enderror" 
                                   id="requester_phone" name="requester_phone" 
                                   value="{{ old('requester_phone', $extract->requester_phone ?? '+221 77 123 45 67') }}" 
                                   placeholder="Téléphone" required>
                            <label for="requester_phone">Téléphone du demandeur *</label>
                            @error('requester_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse demandeur -->
                    <div class="col-md-12">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('requester_address') is-invalid @enderror" 
                                   id="requester_address" name="requester_address" 
                                   value="{{ old('requester_address', $extract->requester_address ?? 'Plateau, Dakar') }}" 
                                   placeholder="Adresse" required>
                            <label for="requester_address">Adresse du demandeur *</label>
                            @error('requester_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Motif et utilisation -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-help-circle-outline me-2"></i>
                    Motif et utilisation
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Motif de la demande -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('purpose') is-invalid @enderror" 
                                    id="purpose" name="purpose" required>
                                <option value="">Sélectionner le motif</option>
                                <option value="mariage" {{ old('purpose', $extract->purpose ?? 'mariage') == 'mariage' ? 'selected' : '' }}>Mariage</option>
                                <option value="passeport" {{ old('purpose', $extract->purpose ?? 'mariage') == 'passeport' ? 'selected' : '' }}>Demande de passeport</option>
                                <option value="cni" {{ old('purpose', $extract->purpose ?? 'mariage') == 'cni' ? 'selected' : '' }}>Carte d'identité</option>
                                <option value="scolarite" {{ old('purpose', $extract->purpose ?? 'mariage') == 'scolarite' ? 'selected' : '' }}>Scolarité</option>
                                <option value="emploi" {{ old('purpose', $extract->purpose ?? 'mariage') == 'emploi' ? 'selected' : '' }}>Emploi</option>
                                <option value="succession" {{ old('purpose', $extract->purpose ?? 'mariage') == 'succession' ? 'selected' : '' }}>Succession</option>
                                <option value="juridique" {{ old('purpose', $extract->purpose ?? 'mariage') == 'juridique' ? 'selected' : '' }}>Procédure juridique</option>
                                <option value="autre" {{ old('purpose', $extract->purpose ?? 'mariage') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <label for="purpose">Motif de la demande *</label>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Mode de livraison -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('delivery_method') is-invalid @enderror" 
                                    id="delivery_method" name="delivery_method" required>
                                <option value="">Sélectionner le mode</option>
                                <option value="retrait_guichet" {{ old('delivery_method', $extract->delivery_method ?? 'retrait_guichet') == 'retrait_guichet' ? 'selected' : '' }}>Retrait au guichet</option>
                                <option value="courrier_simple" {{ old('delivery_method', $extract->delivery_method ?? 'retrait_guichet') == 'courrier_simple' ? 'selected' : '' }}>Courrier simple</option>
                                <option value="courrier_recommande" {{ old('delivery_method', $extract->delivery_method ?? 'retrait_guichet') == 'courrier_recommande' ? 'selected' : '' }}>Courrier recommandé</option>
                                <option value="coursier" {{ old('delivery_method', $extract->delivery_method ?? 'retrait_guichet') == 'coursier' ? 'selected' : '' }}>Coursier</option>
                            </select>
                            <label for="delivery_method">Mode de livraison *</label>
                            @error('delivery_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Précisions supplémentaires -->
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                                      id="additional_notes" name="additional_notes" 
                                      placeholder="Précisions" style="height: 100px">{{ old('additional_notes', $extract->additional_notes ?? '') }}</textarea>
                            <label for="additional_notes">Précisions supplémentaires</label>
                            @error('additional_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                            <div class="d-flex gap-2">
                                <a href="{{ route('civil-status.extracts.show', $extract->id ?? 1) }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-arrow-left me-2"></i>Retour aux détails
                                </a>
                                <a href="{{ route('civil-status.extracts.index') }}" class="btn btn-outline-info">
                                    <i class="mdi mdi-format-list-bulleted me-2"></i>Liste des extraits
                                </a>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="mdi mdi-content-save-outline me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="mdi mdi-check me-2"></i>Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('.form-select').select2({
            placeholder: 'Sélectionner une option',
            allowClear: true
        });
    }

    // Calculate fees based on extract type and urgency
    const extractTypeSelect = document.getElementById('extract_type');
    const urgencySelect = document.getElementById('urgency');
    const copiesInput = document.getElementById('copies_count');
    
    function calculateFees() {
        const extractType = extractTypeSelect.value;
        const urgency = urgencySelect.value;
        const copies = parseInt(copiesInput.value) || 1;
        
        let baseFee = 0;
        let urgencyMultiplier = 1;
        
        // Base fees by extract type
        switch(extractType) {
            case 'copie_integrale':
                baseFee = 2000;
                break;
            case 'extrait_avec_filiation':
                baseFee = 1500;
                break;
            case 'extrait_sans_filiation':
                baseFee = 1000;
                break;
            case 'extrait_plurilingue':
                baseFee = 3000;
                break;
        }
        
        // Urgency multipliers
        switch(urgency) {
            case 'rapide':
                urgencyMultiplier = 1.5;
                break;
            case 'urgente':
                urgencyMultiplier = 2;
                break;
        }
        
        const totalFee = baseFee * urgencyMultiplier * copies;
        
        // Display calculated fee (if fee display element exists)
        const feeDisplay = document.getElementById('calculated-fee');
        if (feeDisplay) {
            feeDisplay.textContent = `${totalFee.toLocaleString()} FCFA`;
        }
    }
    
    // Listen for changes
    extractTypeSelect.addEventListener('change', calculateFees);
    urgencySelect.addEventListener('change', calculateFees);
    copiesInput.addEventListener('input', calculateFees);
    
    // Initial calculation
    calculateFees();

    // Auto-save functionality
    const form = document.querySelector('form');
    let autoSaveTimer;
    
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            console.log('Auto-saving extract form data...');
            // Implement auto-save logic here
        }, 2000);
    }
    
    // Monitor form changes for auto-save
    form.addEventListener('input', autoSave);
    form.addEventListener('change', autoSave);
});
</script>
@endsection
