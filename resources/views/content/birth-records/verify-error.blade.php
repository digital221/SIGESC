@extends('layouts/blankLayout')

@section('title', 'Erreur de Vérification - SIGESC')

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}" />
<style>
.verification-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
}

.verification-card {
  max-width: 500px;
  width: 100%;
  margin: 2rem;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.verification-header {
  background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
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

.error-content {
  text-align: center;
  padding: 2rem;
}

.error-icon {
  width: 100px;
  height: 100px;
  background: #f8d7da;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
}

.verification-footer {
  background: #f8f9fa;
  padding: 1.5rem;
  text-align: center;
  border-radius: 0 0 0.5rem 0.5rem;
}

.retry-button {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 1000;
}
</style>
@endsection

@section('content')
<div class="verification-container">
  <div class="card verification-card">
    <!-- Header -->
    <div class="verification-header">
      <div class="verification-logo">
        <i class="mdi mdi-shield-alert mdi-36px"></i>
      </div>
      <h3 class="mb-2">Erreur de Vérification</h3>
      <p class="mb-0">République du Sénégal - SIGESC</p>
    </div>

    <!-- Content -->
    <div class="error-content">
      <div class="error-icon">
        <i class="mdi mdi-alert-circle mdi-48px text-danger"></i>
      </div>
      
      <h4 class="mb-3 text-danger">Document Non Trouvé</h4>
      
      <div class="alert alert-danger" role="alert">
        <strong>{{ $message }}</strong>
      </div>
      
      @if(isset($reference))
      <div class="mb-4">
        <h6 class="text-muted">Référence recherchée :</h6>
        <code class="bg-light p-2 rounded">{{ $reference }}</code>
      </div>
      @endif
      
      <div class="mb-4">
        <h6 class="mb-3">Causes possibles :</h6>
        <ul class="list-unstyled text-start">
          <li class="mb-2">
            <i class="mdi mdi-close-circle text-danger me-2"></i>
            Le QR code scanné est endommagé ou incorrect
          </li>
          <li class="mb-2">
            <i class="mdi mdi-close-circle text-danger me-2"></i>
            L'acte n'a pas encore été validé par les autorités
          </li>
          <li class="mb-2">
            <i class="mdi mdi-close-circle text-danger me-2"></i>
            La référence saisie manuellement contient des erreurs
          </li>
          <li class="mb-2">
            <i class="mdi mdi-close-circle text-danger me-2"></i>
            L'acte a été supprimé ou archivé
          </li>
        </ul>
      </div>
      
      <div class="d-grid gap-2">
        <button type="button" class="btn btn-primary" onclick="history.back()">
          <i class="mdi mdi-arrow-left me-1"></i>
          Retour
        </button>
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#helpModal">
          <i class="mdi mdi-help-circle me-1"></i>
          Besoin d'Aide ?
        </button>
      </div>
    </div>

    <!-- Footer -->
    <div class="verification-footer">
      <p class="text-muted small mb-2">
        Vérification effectuée le {{ now()->format('d/m/Y à H:i') }}
      </p>
      
      <p class="text-muted small mb-0">
        <strong>SIGESC</strong> - Système Intégré de Gestion des Services Consulaires<br>
        République du Sénégal - Ministère des Affaires Étrangères
      </p>
    </div>
  </div>

  <!-- Retry Button -->
  <button type="button" class="btn btn-light retry-button" onclick="location.reload()">
    <i class="mdi mdi-refresh me-1"></i>
    Réessayer
  </button>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-help-circle text-primary me-2"></i>
          Comment Vérifier un Acte de Naissance ?
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-4">
          <h6 class="mb-2">
            <i class="mdi mdi-qrcode me-2"></i>
            Avec un QR Code
          </h6>
          <p class="small text-muted mb-0">
            Scannez le QR code présent sur l'acte de naissance officiel avec votre smartphone ou utilisez une application de lecture QR code.
          </p>
        </div>
        
        <div class="mb-4">
          <h6 class="mb-2">
            <i class="mdi mdi-keyboard me-2"></i>
            Saisie Manuelle
          </h6>
          <p class="small text-muted mb-2">
            Saisissez manuellement la référence dans le format suivant :
          </p>
          <code class="bg-light p-2 rounded d-block text-center">AAAA-NNNN</code>
          <p class="small text-muted mt-2 mb-0">
            Exemple : 2020-0001 (Année-Numéro sur 4 chiffres)
          </p>
        </div>
        
        <div class="alert alert-info" role="alert">
          <h6 class="alert-heading">
            <i class="mdi mdi-information me-2"></i>
            Information Importante
          </h6>
          <p class="mb-0 small">
            Seuls les actes de naissance validés par les autorités compétentes peuvent être vérifiés via ce système.
          </p>
        </div>
        
        <div class="mb-3">
          <h6 class="mb-2">Contact Support</h6>
          <p class="small text-muted mb-2">
            Si le problème persiste, contactez le support technique :
          </p>
          <ul class="small text-muted">
            <li>Email : support@sigesc.sn</li>
            <li>Téléphone : +221 33 XXX XX XX</li>
            <li>Horaires : Lun-Ven 8h-17h</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Compris</button>
      </div>
    </div>
  </div>
</div>

<!-- Manual Verification Modal -->
<div class="modal fade" id="manualVerificationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-keyboard me-2"></i>
          Vérification Manuelle
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="manualVerificationForm">
          <div class="mb-3">
            <label for="manualReference" class="form-label">Référence de l'Acte</label>
            <input type="text" class="form-control" id="manualReference" placeholder="2020-0001" 
                   pattern="[0-9]{4}-[0-9]{4}" maxlength="9" required>
            <div class="form-text">Format : AAAA-NNNN (Année-Numéro)</div>
          </div>
          
          <div class="alert alert-warning" role="alert">
            <small>
              <i class="mdi mdi-alert me-1"></i>
              Assurez-vous de saisir exactement la référence telle qu'elle apparaît sur l'acte officiel.
            </small>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="submitManualVerification">
          <i class="mdi mdi-magnify me-1"></i>
          Vérifier
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Format input as user types
  $('#manualReference').on('input', function() {
    let value = $(this).val().replace(/[^0-9]/g, '');
    if (value.length > 4) {
      value = value.substring(0, 4) + '-' + value.substring(4, 8);
    }
    $(this).val(value);
  });

  // Handle manual verification
  $('#submitManualVerification').on('click', function() {
    const reference = $('#manualReference').val();
    
    if (!reference || !reference.match(/^[0-9]{4}-[0-9]{4}$/)) {
      Swal.fire({
        icon: 'error',
        title: 'Format Incorrect',
        text: 'Veuillez saisir la référence au format AAAA-NNNN',
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
      return;
    }

    // Extract year and number
    const parts = reference.split('-');
    const year = parts[0];
    const number = parseInt(parts[1]);

    // Redirect to verification URL
    window.location.href = `/verify/birth-record/${year}/${number}`;
  });

  // Keyboard shortcuts
  $(document).on('keydown', function(e) {
    // Escape to go back
    if (e.key === 'Escape') {
      if ($('.modal.show').length === 0) {
        history.back();
      }
    }
    
    // F5 to retry
    if (e.key === 'F5') {
      e.preventDefault();
      location.reload();
    }
    
    // Ctrl + M for manual verification
    if (e.ctrlKey && e.key === 'm') {
      e.preventDefault();
      $('#manualVerificationModal').modal('show');
    }
  });

  // Show help modal automatically after 5 seconds
  setTimeout(function() {
    if (!sessionStorage.getItem('helpShown')) {
      $('#helpModal').modal('show');
      sessionStorage.setItem('helpShown', 'true');
    }
  }, 5000);

  // Track error for analytics
  if (typeof gtag !== 'undefined') {
    gtag('event', 'birth_record_verification_error', {
      'event_category': 'verification',
      'event_label': '{{ $reference ?? "unknown" }}',
      'value': 1
    });
  }

  console.log('Birth Record Verification Error page loaded');
});
</script>
@endpush
@endsection
