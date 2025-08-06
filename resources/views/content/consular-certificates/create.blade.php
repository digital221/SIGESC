@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouveau Certificat Consulaire')

@section('vendor-style')
{{-- Styles vendor supprimés car fichiers inexistants --}}
@endsection

@section('vendor-script')
{{-- Scripts vendor supprimés car fichiers inexistants --}}
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <div class="avatar-initial bg-white bg-opacity-20 rounded">
                                    <i class="mdi mdi-certificate-outline mdi-36px text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title text-white mb-1">Nouveau Certificat Consulaire</h4>
                                <p class="card-text mb-0 opacity-75">
                                    Créer une nouvelle demande de certificat consulaire - Service SIGESC
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark fs-6">Brouillon</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire principal -->
    <div class="row">
        <div class="col-12">
            <form id="certificateForm" action="{{ route('consular-certificates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Section 1: Type de certificat -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-primary rounded">
                                <i class="mdi mdi-file-certificate-outline mdi-20px"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Type de certificat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select name="certificate_type" id="certificateType" class="form-select" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="life">Certificat de vie</option>
                                        <option value="residence">Certificat de résidence</option>
                                        <option value="celibacy">Certificat de célibat</option>
                                        <option value="nationality">Certificat de nationalité</option>
                                        <option value="custom">Certificat de coutume</option>
                                        <option value="non_registration">Certificat de non-inscription</option>
                                        <option value="signature">Certificat de signature</option>
                                        <option value="medical">Certificat médical consulaire</option>
                                    </select>
                                    <label for="certificateType">Type de certificat *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select name="urgency" id="urgency" class="form-select">
                                        <option value="normal">Normal (10-15 jours)</option>
                                        <option value="urgent">Urgent (5-7 jours) +20€</option>
                                        <option value="express">Express (2-3 jours) +50€</option>
                                    </select>
                                    <label for="urgency">Urgence</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations du demandeur -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-info rounded">
                                <i class="mdi mdi-account-outline mdi-20px"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Informations du demandeur</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" name="applicant_first_name" id="applicantFirstName" class="form-control" placeholder="Prénom(s)" required>
                                    <label for="applicantFirstName">Prénom(s) *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" name="applicant_last_name" id="applicantLastName" class="form-control" placeholder="Nom de famille" required>
                                    <label for="applicantLastName">Nom de famille *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" name="applicant_birth_date" id="applicantBirthDate" class="form-control" required>
                                    <label for="applicantBirthDate">Date de naissance *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" name="applicant_birth_place" id="applicantBirthPlace" class="form-control" placeholder="Lieu de naissance" required>
                                    <label for="applicantBirthPlace">Lieu de naissance *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" name="applicant_email" id="applicantEmail" class="form-control" placeholder="Email" required>
                                    <label for="applicantEmail">Email *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="tel" name="applicant_phone" id="applicantPhone" class="form-control" placeholder="Téléphone" required>
                                    <label for="applicantPhone">Téléphone *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea name="applicant_address" id="applicantAddress" class="form-control" placeholder="Adresse actuelle" rows="3" required></textarea>
                                    <label for="applicantAddress">Adresse actuelle *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Signature électronique -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-success rounded">
                                <i class="mdi mdi-draw mdi-20px"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Signature électronique</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label fw-medium">Signature du demandeur *</label>
                                    <div class="border rounded p-3 bg-light" style="min-height: 200px;">
                                        <canvas id="signaturePad" class="w-100" width="600" height="200" style="border: 2px dashed #ddd; border-radius: 8px; cursor: crosshair; background: white;"></canvas>
                                        <input type="hidden" name="signature_data" id="signatureData">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted">
                                            <i class="mdi mdi-information-outline me-1"></i>
                                            Signez dans le cadre ci-dessus avec votre souris ou votre doigt
                                        </small>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSignature()">
                                            <i class="mdi mdi-eraser me-1"></i>Effacer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('consular-certificates.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary" onclick="saveDraft()">
                                    <i class="mdi mdi-content-save me-2"></i>Sauvegarder brouillon
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="mdi mdi-send me-2"></i>Soumettre la demande
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
    </form>
  </div>

  <!-- Panneau latéral - Calculs -->
  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="mdi mdi-calculator me-2"></i>
          Calculs automatiques
        </h5>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
          <span>Frais de base:</span>
          <strong id="baseFee">0€</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>Frais d'urgence:</span>
          <strong id="urgencyFee">0€</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>Frais consulaires:</span>
          <strong id="consularFee">5€</strong>
        </div>
        <hr>
        <div class="d-flex justify-content-between">
          <strong>Total:</strong>
          <strong class="text-primary" id="totalFee">5€</strong>
        </div>
        <div class="mt-3">
          <small class="text-muted">
            <i class="mdi mdi-clock-outline me-1"></i>
            Délai estimé: <span id="estimatedDelay">10-15 jours</span>
          </small>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
let signaturePad;

document.addEventListener('DOMContentLoaded', function() {
  // Initialize signature pad
  const canvas = document.getElementById('signaturePad');
  signaturePad = new SignaturePad(canvas, {
    backgroundColor: 'rgba(255, 255, 255, 0)',
    penColor: 'rgb(0, 0, 0)'
  });

  signaturePad.addEventListener('endStroke', function() {
    document.getElementById('signatureData').value = signaturePad.toDataURL();
  });

  // Initialize Select2
  $('.select2').select2();

  // Certificate type change handler
  document.getElementById('certificateType').addEventListener('change', function(e) {
    updateCertificateType(e.target.value);
  });

  // Urgency change handler
  document.querySelector('[name="urgency"]').addEventListener('change', function() {
    updateCalculations();
  });
});

function clearSignature() {
  signaturePad.clear();
  document.getElementById('signatureData').value = '';
}

function updateCertificateType(type) {
  const fees = {
    life: 25,
    residence: 30,
    celibacy: 20,
    nationality: 35,
    custom: 40,
    non_registration: 25,
    signature: 15,
    medical: 50
  };

  if (type && fees[type]) {
    document.getElementById('baseFee').textContent = fees[type] + '€';
    updateCalculations();
  }
}

function updateCalculations() {
  const certificateType = document.getElementById('certificateType').value;
  const urgency = document.querySelector('[name="urgency"]').value;

  const baseFees = {
    life: 25, residence: 30, celibacy: 20, nationality: 35,
    custom: 40, non_registration: 25, signature: 15, medical: 50
  };

  const urgencyFees = {
    normal: 0,
    urgent: 20,
    express: 50
  };

  const delays = {
    normal: '10-15 jours',
    urgent: '5-7 jours',
    express: '2-3 jours'
  };

  const baseFee = baseFees[certificateType] || 0;
  const urgencyFee = urgencyFees[urgency] || 0;
  const consularFee = 5;
  const total = baseFee + urgencyFee + consularFee;

  document.getElementById('baseFee').textContent = baseFee + '€';
  document.getElementById('urgencyFee').textContent = urgencyFee + '€';
  document.getElementById('totalFee').textContent = total + '€';
  document.getElementById('estimatedDelay').textContent = delays[urgency] || '10-15 jours';
}

function saveDraft() {
  const formData = new FormData(document.getElementById('certificateForm'));
  const data = Object.fromEntries(formData.entries());
  localStorage.setItem('certificateDraft', JSON.stringify(data));
  
  // Show success message
  const toast = document.createElement('div');
  toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed top-0 end-0 m-3';
  toast.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">Brouillon sauvegardé avec succès!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  `;
  document.body.appendChild(toast);
  new bootstrap.Toast(toast).show();
}
</script>
@endsection
