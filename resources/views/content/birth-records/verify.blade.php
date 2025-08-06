@extends('layouts/blankLayout')

@section('title', 'Vérification Acte de Naissance - SIGESC')

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}" />
<style>
.verification-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.verification-card {
  max-width: 500px;
  width: 100%;
  margin: 2rem;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.verification-header {
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
  color: white;
  padding: 2rem;
  text-align: center;
  border-radius: 0.5rem 0.5rem 0 0;
}

.verification-logo {
  width: 80px;
  height: 80px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem;
}

.info-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f8f9fa;
}

.info-row:last-child {
  border-bottom: none;
}

.info-label {
  font-weight: 600;
  color: #6c757d;
  font-size: 0.875rem;
}

.info-value {
  font-weight: 500;
  color: #495057;
  text-align: right;
}

.verification-footer {
  background: #f8f9fa;
  padding: 1.5rem;
  text-align: center;
  border-radius: 0 0 0.5rem 0.5rem;
}

.qr-badge {
  display: inline-flex;
  align-items: center;
  background: #e9ecef;
  padding: 0.5rem 1rem;
  border-radius: 50px;
  font-size: 0.875rem;
  color: #6c757d;
}

.print-button {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 1000;
}

@media print {
  .print-button {
    display: none;
  }
  
  .verification-container {
    background: white !important;
    min-height: auto;
  }
  
  .verification-card {
    box-shadow: none;
    margin: 0;
  }
}
</style>
@endsection

@section('content')
<div class="verification-container">
  <div class="card verification-card">
    <!-- Header -->
    <div class="verification-header">
      <div class="verification-logo">
        <i class="mdi mdi-shield-check mdi-36px"></i>
      </div>
      <h3 class="mb-2">Acte de Naissance Vérifié</h3>
      <p class="mb-0">République du Sénégal - SIGESC</p>
    </div>

    <!-- Content -->
    <div class="card-body p-4">
      <!-- Verification Status -->
      <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
        <i class="mdi mdi-check-circle me-2"></i>
        <div>
          <strong>Document Authentique</strong><br>
          <small>Cet acte de naissance est officiel et vérifié par les autorités sénégalaises.</small>
        </div>
      </div>

      <!-- Birth Record Information -->
      <div class="mb-4">
        <h5 class="mb-3">Informations de l'Acte</h5>
        
        <div class="info-row">
          <span class="info-label">Référence Registre</span>
          <span class="info-value fw-bold text-primary">{{ $birthRecord->registre_reference }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Année du Registre</span>
          <span class="info-value">{{ $birthRecord->annee_registre }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Numéro du Registre</span>
          <span class="info-value">{{ $birthRecord->numero_registre }}</span>
        </div>
      </div>

      <!-- Child Information -->
      <div class="mb-4">
        <h5 class="mb-3">Informations de l'Enfant</h5>
        
        <div class="info-row">
          <span class="info-label">Prénom</span>
          <span class="info-value fw-bold">{{ $birthRecord->prenom_enfant }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Nom</span>
          <span class="info-value fw-bold">{{ $birthRecord->nom_enfant }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Date de Naissance</span>
          <span class="info-value">{{ $birthRecord->date_naissance->format('d/m/Y') }}</span>
        </div>
        
        @if($birthRecord->heure_naissance)
        <div class="info-row">
          <span class="info-label">Heure de Naissance</span>
          <span class="info-value">{{ $birthRecord->heure_naissance }}</span>
        </div>
        @endif
        
        <div class="info-row">
          <span class="info-label">Sexe</span>
          <span class="info-value">
            @if($birthRecord->sexe === 'masculin')
              <i class="mdi mdi-human-male text-primary me-1"></i>Masculin
            @else
              <i class="mdi mdi-human-female text-pink me-1"></i>Féminin
            @endif
          </span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Lieu de Naissance</span>
          <span class="info-value">{{ $birthRecord->lieu_naissance }}</span>
        </div>
      </div>

      <!-- Parents Information -->
      <div class="mb-4">
        <h5 class="mb-3">Informations des Parents</h5>
        
        <div class="info-row">
          <span class="info-label">Mère</span>
          <span class="info-value fw-medium">{{ $birthRecord->prenom_mere }} {{ $birthRecord->nom_mere }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Père</span>
          <span class="info-value">
            @if($birthRecord->prenom_pere && $birthRecord->nom_pere)
              {{ $birthRecord->prenom_pere }} {{ $birthRecord->nom_pere }}
            @else
              <span class="text-muted">Non renseigné</span>
            @endif
          </span>
        </div>
      </div>

      <!-- Geographic Information -->
      @if($birthRecord->centre || $birthRecord->commune || $birthRecord->ville || $birthRecord->region)
      <div class="mb-4">
        <h5 class="mb-3">Informations Géographiques</h5>
        
        @if($birthRecord->centre)
        <div class="info-row">
          <span class="info-label">Centre d'État Civil</span>
          <span class="info-value">{{ $birthRecord->centre }}</span>
        </div>
        @endif
        
        @if($birthRecord->commune)
        <div class="info-row">
          <span class="info-label">Commune</span>
          <span class="info-value">{{ $birthRecord->commune }}</span>
        </div>
        @endif
        
        @if($birthRecord->ville)
        <div class="info-row">
          <span class="info-label">Ville</span>
          <span class="info-value">{{ $birthRecord->ville }}</span>
        </div>
        @endif
        
        @if($birthRecord->region)
        <div class="info-row">
          <span class="info-label">Région</span>
          <span class="info-value">{{ $birthRecord->region }}</span>
        </div>
        @endif
      </div>
      @endif

      <!-- Validation Information -->
      <div class="mb-4">
        <h5 class="mb-3">Informations de Validation</h5>
        
        <div class="info-row">
          <span class="info-label">Statut</span>
          <span class="info-value">
            <span class="badge bg-success">Validé</span>
          </span>
        </div>
        
        @if($birthRecord->valide_le)
        <div class="info-row">
          <span class="info-label">Validé le</span>
          <span class="info-value">{{ $birthRecord->valide_le->format('d/m/Y à H:i') }}</span>
        </div>
        @endif
        
        @if($birthRecord->validePar)
        <div class="info-row">
          <span class="info-label">Validé par</span>
          <span class="info-value">{{ $birthRecord->validePar->name }}</span>
        </div>
        @endif
        
        <div class="info-row">
          <span class="info-label">Créé le</span>
          <span class="info-value">{{ $birthRecord->created_at->format('d/m/Y à H:i') }}</span>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="verification-footer">
      <div class="qr-badge mb-3">
        <i class="mdi mdi-qrcode me-2"></i>
        Vérifié via QR Code
      </div>
      
      <p class="text-muted small mb-2">
        Cette vérification a été effectuée le {{ now()->format('d/m/Y à H:i') }}
      </p>
      
      <p class="text-muted small mb-0">
        <strong>SIGESC</strong> - Système Intégré de Gestion des Services Consulaires<br>
        République du Sénégal - Ministère des Affaires Étrangères
      </p>
    </div>
  </div>

  <!-- Print Button -->
  <button type="button" class="btn btn-primary print-button" onclick="window.print()">
    <i class="mdi mdi-printer me-1"></i>
    Imprimer
  </button>
</div>

<!-- Security Warning Modal -->
<div class="modal fade" id="securityModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title">
          <i class="mdi mdi-shield-alert text-warning me-2"></i>
          Information Importante
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info" role="alert">
          <h6 class="alert-heading">Utilisation des Informations</h6>
          <p class="mb-0">
            Les informations affichées sont confidentielles et ne doivent être utilisées que dans le cadre légal approprié. 
            Toute utilisation frauduleuse est passible de sanctions pénales.
          </p>
        </div>
        
        <h6 class="mb-2">Conseils de Sécurité :</h6>
        <ul class="small text-muted">
          <li>Vérifiez toujours l'URL de cette page</li>
          <li>Ne partagez pas ce lien avec des tiers non autorisés</li>
          <li>Signalez toute tentative de fraude aux autorités</li>
          <li>Cette vérification est valide uniquement pour ce document</li>
        </ul>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Show security modal after 3 seconds
  setTimeout(function() {
    $('#securityModal').modal('show');
  }, 3000);

  // Track verification for analytics
  if (typeof gtag !== 'undefined') {
    gtag('event', 'birth_record_verification', {
      'event_category': 'verification',
      'event_label': '{{ $birthRecord->registre_reference }}',
      'value': 1
    });
  }

  // Prevent right-click context menu (basic protection)
  $(document).on('contextmenu', function(e) {
    e.preventDefault();
    return false;
  });

  // Prevent text selection (basic protection)
  $(document).on('selectstart dragstart', function(e) {
    e.preventDefault();
    return false;
  });

  // Keyboard shortcuts
  $(document).on('keydown', function(e) {
    // Ctrl + P to print
    if (e.ctrlKey && e.key === 'p') {
      e.preventDefault();
      window.print();
    }
    
    // Escape to close modal
    if (e.key === 'Escape') {
      $('.modal.show').modal('hide');
    }
  });

  console.log('Birth Record Verification page loaded');
});
</script>
@endpush
@endsection
