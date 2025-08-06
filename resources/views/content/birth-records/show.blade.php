@extends('layouts/contentLayoutMaster')

@section('title', 'Détails Acte de Naissance - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/birth-records-show.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Actes de Naissance /</span> 
  <span class="fw-medium">{{ $birthRecord->registre_reference }}</span>
</h4>

<div class="row">
  <!-- Birth Record Details -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <!-- Birth Record Information -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Informations de l'Acte</h5>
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
        <div class="row">
          <!-- Registre Information -->
          <div class="col-12">
            <h6 class="text-muted">Informations du Registre</h6>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Référence Registre</label>
            <p class="mb-0 fw-medium">{{ $birthRecord->registre_reference }}</p>
          </div>
          <div class="col-sm-3 mb-3">
            <label class="form-label text-muted small">Année</label>
            <p class="mb-0">{{ $birthRecord->annee_registre }}</p>
          </div>
          <div class="col-sm-3 mb-3">
            <label class="form-label text-muted small">Numéro</label>
            <p class="mb-0">{{ $birthRecord->numero_registre }}</p>
          </div>
          @if($birthRecord->numero_registre_lettres)
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Numéro en Lettres</label>
            <p class="mb-0">{{ $birthRecord->numero_registre_lettres }}</p>
          </div>
          @endif

          <hr class="my-4">

          <!-- Child Information -->
          <div class="col-12">
            <h6 class="text-muted">Informations de l'Enfant</h6>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Prénom</label>
            <p class="mb-0 fw-medium">{{ $birthRecord->prenom_enfant }}</p>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Nom</label>
            <p class="mb-0 fw-medium">{{ $birthRecord->nom_enfant }}</p>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Date de Naissance</label>
            <p class="mb-0">{{ $birthRecord->date_naissance->format('d/m/Y') }}</p>
          </div>
          @if($birthRecord->heure_naissance)
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Heure de Naissance</label>
            <p class="mb-0">{{ $birthRecord->heure_naissance }}</p>
          </div>
          @endif
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Sexe</label>
            <p class="mb-0">
              @if($birthRecord->sexe === 'masculin')
                <i class="mdi mdi-human-male text-primary me-1"></i>Masculin
              @else
                <i class="mdi mdi-human-female text-pink me-1"></i>Féminin
              @endif
            </p>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Lieu de Naissance</label>
            <p class="mb-0">{{ $birthRecord->lieu_naissance }}</p>
          </div>

          <hr class="my-4">

          <!-- Parents Information -->
          <div class="col-12">
            <h6 class="text-muted">Informations des Parents</h6>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Père</label>
            <p class="mb-0">
              @if($birthRecord->prenom_pere && $birthRecord->nom_pere)
                {{ $birthRecord->prenom_pere }} {{ $birthRecord->nom_pere }}
              @else
                <span class="text-muted">Non renseigné</span>
              @endif
            </p>
          </div>
          <div class="col-sm-6 mb-3">
            <label class="form-label text-muted small">Mère</label>
            <p class="mb-0 fw-medium">{{ $birthRecord->prenom_mere }} {{ $birthRecord->nom_mere }}</p>
          </div>

          <hr class="my-4">

          <!-- Geographic Information -->
          <div class="col-12">
            <h6 class="text-muted">Informations Géographiques</h6>
          </div>
          @if($birthRecord->centre)
          <div class="col-12 mb-3">
            <label class="form-label text-muted small">Centre d'État Civil</label>
            <p class="mb-0">{{ $birthRecord->centre }}</p>
          </div>
          @endif
          <div class="col-sm-4 mb-3">
            <label class="form-label text-muted small">Commune</label>
            <p class="mb-0">{{ $birthRecord->commune ?? 'Non renseigné' }}</p>
          </div>
          <div class="col-sm-4 mb-3">
            <label class="form-label text-muted small">Ville</label>
            <p class="mb-0">{{ $birthRecord->ville ?? 'Non renseigné' }}</p>
          </div>
          <div class="col-sm-4 mb-3">
            <label class="form-label text-muted small">Région</label>
            <p class="mb-0">{{ $birthRecord->region ?? 'Non renseigné' }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- OCR Data (if available) -->
    @if($birthRecord->ocr_data)
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Données OCR</h5>
        <small class="text-muted">Confiance: {{ number_format($birthRecord->ocr_confidence, 1) }}%</small>
      </div>
      <div class="card-body">
        <div class="alert alert-info" role="alert">
          <h6 class="alert-heading">Extraction Automatique</h6>
          <p class="mb-0">Ces données ont été extraites automatiquement du document scanné avec un niveau de confiance de {{ number_format($birthRecord->ocr_confidence, 1) }}%.</p>
        </div>
        <pre class="bg-light p-3 rounded"><code>{{ json_encode(json_decode($birthRecord->ocr_data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
      </div>
    </div>
    @endif

    <!-- Workflow History -->
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Historique des Actions</h5>
      </div>
      <div class="card-body">
        <div class="timeline timeline-advance">
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-success">
              <i class="mdi mdi-plus"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Acte Créé</h6>
                <small class="text-muted">{{ $birthRecord->created_at->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-2">Acte créé par <strong>{{ $birthRecord->ajoutePar->name ?? 'Système' }}</strong></p>
              <div class="d-flex align-items-center">
                <div class="avatar avatar-sm me-2">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ substr($birthRecord->ajoutePar->name ?? 'S', 0, 1) }}
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $birthRecord->ajoutePar->name ?? 'Système' }}</h6>
                  <small class="text-muted">{{ $birthRecord->ajoutePar->email ?? 'system@sigesc.sn' }}</small>
                </div>
              </div>
            </div>
          </div>

          @if($birthRecord->statut === 'valide' && $birthRecord->validePar)
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="mdi mdi-check"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Acte Validé</h6>
                <small class="text-muted">{{ $birthRecord->valide_le->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-2">Acte validé par <strong>{{ $birthRecord->validePar->name }}</strong></p>
              @if($birthRecord->notes_validation)
              <div class="alert alert-success" role="alert">
                <strong>Notes de validation:</strong><br>
                {{ $birthRecord->notes_validation }}
              </div>
              @endif
              <div class="d-flex align-items-center">
                <div class="avatar avatar-sm me-2">
                  <span class="avatar-initial rounded-circle bg-label-success">
                    {{ substr($birthRecord->validePar->name, 0, 1) }}
                  </span>
                </div>
                <div>
                  <h6 class="mb-0">{{ $birthRecord->validePar->name }}</h6>
                  <small class="text-muted">{{ $birthRecord->validePar->email }}</small>
                </div>
              </div>
            </div>
          </div>
          @endif

          @if($birthRecord->statut === 'rejete')
          <div class="timeline-item">
            <span class="timeline-indicator timeline-indicator-danger">
              <i class="mdi mdi-close"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Acte Rejeté</h6>
                <small class="text-muted">{{ $birthRecord->valide_le->format('d/m/Y à H:i') }}</small>
              </div>
              <p class="mb-2">Acte rejeté par <strong>{{ $birthRecord->validePar->name }}</strong></p>
              @if($birthRecord->notes_validation)
              <div class="alert alert-danger" role="alert">
                <strong>Raison du rejet:</strong><br>
                {{ $birthRecord->notes_validation }}
              </div>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Actions & QR Code -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    <!-- Actions Card -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          @can('edit_birth_records')
          <a href="{{ route('birth-records.edit', $birthRecord) }}" class="btn btn-primary">
            <i class="mdi mdi-pencil-outline me-1"></i>
            Modifier l'Acte
          </a>
          @endcan

          @if($birthRecord->statut === 'valide')
            @can('generate_birth_record_pdf')
            <a href="{{ route('birth-records.pdf', $birthRecord) }}" class="btn btn-success" target="_blank">
              <i class="mdi mdi-file-pdf-box me-1"></i>
              Télécharger PDF
            </a>
            @endcan
          @endif

          @if($birthRecord->statut === 'en_attente')
            @can('validate_birth_records')
            <button type="button" class="btn btn-success validate-record" data-id="{{ $birthRecord->id }}">
              <i class="mdi mdi-check me-1"></i>
              Valider l'Acte
            </button>
            <button type="button" class="btn btn-danger reject-record" data-id="{{ $birthRecord->id }}">
              <i class="mdi mdi-close me-1"></i>
              Rejeter l'Acte
            </button>
            @endcan
          @endif

          @can('export_birth_records')
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-export-variant me-1"></i>
              Exporter
            </button>
            <ul class="dropdown-menu w-100">
              <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-excel-outline me-2"></i>Excel</a></li>
              <li><a class="dropdown-item" href="#"><i class="mdi mdi-file-pdf-box me-2"></i>PDF</a></li>
              <li><a class="dropdown-item" href="#"><i class="mdi mdi-printer me-2"></i>Imprimer</a></li>
            </ul>
          </div>
          @endcan

          @can('delete_birth_records')
          <button type="button" class="btn btn-outline-danger delete-record" data-id="{{ $birthRecord->id }}">
            <i class="mdi mdi-delete-outline me-1"></i>
            Supprimer
          </button>
          @endcan
        </div>
      </div>
    </div>

    <!-- QR Code Verification -->
    @if($birthRecord->statut === 'valide')
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Vérification QR Code</h5>
      </div>
      <div class="card-body text-center">
        <div class="mb-3">
          <div id="qrcode" class="d-inline-block"></div>
        </div>
        <p class="text-muted small mb-3">Scannez ce QR code pour vérifier l'authenticité de l'acte</p>
        <div class="input-group">
          <input type="text" class="form-control" value="{{ $birthRecord->qr_code_verification_url }}" readonly>
          <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('{{ $birthRecord->qr_code_verification_url }}')">
            <i class="mdi mdi-content-copy"></i>
          </button>
        </div>
      </div>
    </div>
    @endif

    <!-- Statistics Card -->
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Statistiques</h5>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-primary">
                <i class="mdi mdi-calendar"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Créé le</h6>
              <small class="text-muted">{{ $birthRecord->created_at->format('d/m/Y') }}</small>
            </div>
          </div>
        </div>

        @if($birthRecord->updated_at != $birthRecord->created_at)
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-info">
                <i class="mdi mdi-update"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Modifié le</h6>
              <small class="text-muted">{{ $birthRecord->updated_at->format('d/m/Y') }}</small>
            </div>
          </div>
        </div>
        @endif

        @if($birthRecord->valide_le)
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-success">
                <i class="mdi mdi-check-circle"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Validé le</h6>
              <small class="text-muted">{{ $birthRecord->valide_le->format('d/m/Y') }}</small>
            </div>
          </div>
        </div>
        @endif

        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-2">
              <span class="avatar-initial rounded-circle bg-label-warning">
                <i class="mdi mdi-eye"></i>
              </span>
            </div>
            <div>
              <h6 class="mb-0">Consultations</h6>
              <small class="text-muted">{{ rand(1, 50) }} fois</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Validation Modal -->
<div class="modal fade" id="validateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-2">Valider l'Acte</h3>
          <p class="text-muted">Confirmez-vous la validation de cet acte de naissance ?</p>
        </div>
        <form id="validateForm" class="row g-3" onsubmit="return false">
          <div class="col-12">
            <label class="form-label" for="validation_notes">Notes de validation (optionnel)</label>
            <textarea id="validation_notes" name="validation_notes" class="form-control" rows="3" 
                      placeholder="Commentaires sur la validation..."></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-success me-sm-3 me-1">Valider</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-2">Rejeter l'Acte</h3>
          <p class="text-muted">Indiquez la raison du rejet de cet acte</p>
        </div>
        <form id="rejectForm" class="row g-3" onsubmit="return false">
          <div class="col-12">
            <label class="form-label" for="rejection_reason">Raison du rejet *</label>
            <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" 
                      placeholder="Indiquez la raison du rejet..." required></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-danger me-sm-3 me-1">Rejeter</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@push('page-script')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
  // Generate QR Code
  @if($birthRecord->statut === 'valide')
  QRCode.toCanvas(document.getElementById('qrcode'), '{{ $birthRecord->qr_code_verification_url }}', {
    width: 150,
    margin: 2,
    color: {
      dark: '#000000',
      light: '#FFFFFF'
    }
  });
  @endif

  // Copy to clipboard function
  function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
      Swal.fire({
        icon: 'success',
        title: 'Copié!',
        text: 'URL copiée dans le presse-papiers',
        timer: 2000,
        showConfirmButton: false
      });
    });
  }
</script>
@endpush
@endsection
