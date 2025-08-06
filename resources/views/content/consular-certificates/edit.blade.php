@extends('layouts/contentNavbarLayout')

@section('title', 'Modifier le certificat - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
@endsection

@section('content')
<div class="row gy-6">
  <!-- En-tête -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-pencil me-2 text-primary"></i>
            Modifier le certificat {{ $certificate->certificate_number }}
          </h4>
          <p class="text-muted mb-0">{{ $certificate->certificate_type_display }} - {{ $certificate->status_display }}</p>
        </div>
        <div>
          <span class="badge bg-label-{{ $certificate->status_color }} fs-6 px-3 py-2">
            {{ $certificate->status_display }}
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Formulaire de modification -->
  <div class="col-lg-8">
    <form action="{{ route('consular-certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      
      <!-- Section 1: Type de certificat -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="mdi mdi-file-certificate-outline me-2"></i>
            Type de certificat
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label required">Type de certificat</label>
              <select name="certificate_type" id="certificateType" class="form-select select2" required {{ $certificate->status != 'draft' ? 'disabled' : '' }}>
                <option value="">Sélectionner un type</option>
                <option value="life" {{ $certificate->certificate_type == 'life' ? 'selected' : '' }}>Certificat de vie</option>
                <option value="residence" {{ $certificate->certificate_type == 'residence' ? 'selected' : '' }}>Certificat de résidence</option>
                <option value="celibacy" {{ $certificate->certificate_type == 'celibacy' ? 'selected' : '' }}>Certificat de célibat</option>
                <option value="nationality" {{ $certificate->certificate_type == 'nationality' ? 'selected' : '' }}>Certificat de nationalité</option>
                <option value="custom" {{ $certificate->certificate_type == 'custom' ? 'selected' : '' }}>Certificat de coutume</option>
                <option value="non_registration" {{ $certificate->certificate_type == 'non_registration' ? 'selected' : '' }}>Certificat de non-inscription</option>
                <option value="signature" {{ $certificate->certificate_type == 'signature' ? 'selected' : '' }}>Certificat de signature</option>
                <option value="medical" {{ $certificate->certificate_type == 'medical' ? 'selected' : '' }}>Certificat médical consulaire</option>
              </select>
              @error('certificate_type')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Urgence</label>
              <select name="urgency" class="form-select" {{ $certificate->status != 'draft' ? 'disabled' : '' }}>
                <option value="normal" {{ $certificate->urgency == 'normal' ? 'selected' : '' }}>Normal (10-15 jours)</option>
                <option value="urgent" {{ $certificate->urgency == 'urgent' ? 'selected' : '' }}>Urgent (5-7 jours) +20€</option>
                <option value="express" {{ $certificate->urgency == 'express' ? 'selected' : '' }}>Express (2-3 jours) +50€</option>
              </select>
            </div>
            @if($certificate->purpose || $certificate->status == 'draft')
            <div class="col-12">
              <label class="form-label">Objet de la demande</label>
              <textarea name="purpose" class="form-control" rows="3" {{ $certificate->status != 'draft' ? 'readonly' : '' }}>{{ old('purpose', $certificate->purpose) }}</textarea>
            </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Section 2: Informations du demandeur -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="mdi mdi-account-outline me-2"></i>
            Informations du demandeur
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label required">Prénom(s)</label>
              <input type="text" name="applicant_first_name" class="form-control" required value="{{ old('applicant_first_name', $certificate->applicant_first_name) }}" {{ $certificate->status != 'draft' ? 'readonly' : '' }}>
              @error('applicant_first_name')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label required">Nom de famille</label>
              <input type="text" name="applicant_last_name" class="form-control" required value="{{ old('applicant_last_name', $certificate->applicant_last_name) }}" {{ $certificate->status != 'draft' ? 'readonly' : '' }}>
              @error('applicant_last_name')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label required">Date de naissance</label>
              <input type="date" name="applicant_birth_date" class="form-control" required value="{{ old('applicant_birth_date', $certificate->applicant_birth_date) }}" {{ $certificate->status != 'draft' ? 'readonly' : '' }}>
              @error('applicant_birth_date')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label required">Lieu de naissance</label>
              <input type="text" name="applicant_birth_place" class="form-control" required value="{{ old('applicant_birth_place', $certificate->applicant_birth_place) }}" {{ $certificate->status != 'draft' ? 'readonly' : '' }}>
              @error('applicant_birth_place')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label required">Email</label>
              <input type="email" name="applicant_email" class="form-control" required value="{{ old('applicant_email', $certificate->applicant_email) }}">
              @error('applicant_email')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label required">Téléphone</label>
              <input type="tel" name="applicant_phone" class="form-control" required value="{{ old('applicant_phone', $certificate->applicant_phone) }}">
              @error('applicant_phone')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label required">Adresse actuelle</label>
              <textarea name="applicant_address" class="form-control" rows="3" required>{{ old('applicant_address', $certificate->applicant_address) }}</textarea>
              @error('applicant_address')
              <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Section 3: Notes administratives (visible seulement pour les superviseurs/admins) -->
      @canany(['consular-certificates.review', 'consular-certificates.approve'])
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="mdi mdi-note-text-outline me-2"></i>
            Notes administratives
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Notes internes</label>
              <textarea name="notes" class="form-control" rows="4" placeholder="Notes pour le traitement de la demande...">{{ old('notes', $certificate->notes) }}</textarea>
            </div>
            @if($certificate->rejection_reason)
            <div class="col-12">
              <label class="form-label text-danger">Motif de rejet</label>
              <div class="alert alert-danger">
                {{ $certificate->rejection_reason }}
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
      @endcanany

      <!-- Section 4: Signature (si modifiable) -->
      @if($certificate->status == 'draft')
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="mdi mdi-draw me-2"></i>
            Signature électronique
          </h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Signature du demandeur</label>
              @if($certificate->signature_data)
              <div class="mb-3">
                <p class="text-muted">Signature actuelle :</p>
                <img src="{{ $certificate->signature_data }}" alt="Signature actuelle" class="img-fluid border rounded mb-2" style="max-height: 100px;">
              </div>
              @endif
              <div class="signature-container">
                <canvas id="signaturePad" class="signature-pad border rounded" width="600" height="200"></canvas>
                <input type="hidden" name="signature_data" id="signatureData" value="{{ $certificate->signature_data }}">
              </div>
              <div class="mt-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSignature()">
                  <i class="mdi mdi-eraser me-1"></i>Effacer
                </button>
                @if($certificate->signature_data)
                <button type="button" class="btn btn-outline-info btn-sm" onclick="restoreSignature()">
                  <i class="mdi mdi-restore me-1"></i>Restaurer signature originale
                </button>
                @endif
                <small class="text-muted ms-3">Signez dans le cadre ci-dessus</small>
              </div>
            </div>
          </div>
        </div>
      </div>
      @elseif($certificate->signature_data)
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="mdi mdi-draw me-2"></i>
            Signature du demandeur
          </h5>
        </div>
        <div class="card-body text-center">
          <img src="{{ $certificate->signature_data }}" alt="Signature" class="img-fluid border rounded" style="max-height: 150px;">
          <p class="text-muted mt-2 mb-0">Signature enregistrée le {{ $certificate->created_at->format('d/m/Y à H:i') }}</p>
        </div>
      </div>
      @endif

      <!-- Boutons d'action -->
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('consular-certificates.show', $certificate) }}" class="btn btn-outline-secondary">
              <i class="mdi mdi-arrow-left me-1"></i>Retour aux détails
            </a>
            <div class="d-flex gap-2">
              @if($certificate->status == 'draft')
              <button type="submit" name="action" value="save" class="btn btn-outline-primary">
                <i class="mdi mdi-content-save me-1"></i>Sauvegarder
              </button>
              <button type="submit" name="action" value="submit" class="btn btn-primary">
                <i class="mdi mdi-send me-1"></i>Sauvegarder et soumettre
              </button>
              @else
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-content-save me-1"></i>Mettre à jour
              </button>
              @endif
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- Panneau latéral - Informations -->
  <div class="col-lg-4">
    <div class="row gy-4">
      <!-- Informations sur le statut -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations
            </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label text-muted">Statut actuel</label>
              <p class="mb-0">
                <span class="badge bg-label-{{ $certificate->status_color }}">{{ $certificate->status_display }}</span>
              </p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Créé le</label>
              <p class="mb-0">{{ $certificate->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Dernière modification</label>
              <p class="mb-0">{{ $certificate->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
            @if($certificate->status != 'draft')
            <div class="alert alert-info">
              <i class="mdi mdi-information-outline me-2"></i>
              <small>
                @if($certificate->status == 'submitted')
                Ce certificat a été soumis. Seules les coordonnées et notes administratives peuvent être modifiées.
                @else
                Ce certificat est en cours de traitement. Modifications limitées.
                @endif
              </small>
            </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Calculs financiers -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-calculator me-2"></i>
              Calculs financiers
            </h5>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <span>Frais de base:</span>
              <strong id="baseFee">{{ number_format($certificate->base_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Frais d'urgence:</span>
              <strong id="urgencyFee">{{ number_format($certificate->urgency_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Frais consulaires:</span>
              <strong id="consularFee">{{ number_format($certificate->consular_fees ?? 5, 0, ',', ' ') }}€</strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <strong>Total:</strong>
              <strong class="text-primary" id="totalFee">{{ number_format($certificate->total_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
          </div>
        </div>
      </div>

      <!-- Historique rapide -->
      @if($certificate->status != 'draft')
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-timeline-outline me-2"></i>
              Historique rapide
            </h5>
          </div>
          <div class="card-body">
            <div class="timeline-sm">
              <div class="timeline-item">
                <small class="text-muted">{{ $certificate->created_at->format('d/m/Y H:i') }}</small>
                <p class="mb-0">Demande créée</p>
              </div>
              @if($certificate->submitted_at)
              <div class="timeline-item">
                <small class="text-muted">{{ \Carbon\Carbon::parse($certificate->submitted_at)->format('d/m/Y H:i') }}</small>
                <p class="mb-0">Demande soumise</p>
              </div>
              @endif
              @if($certificate->reviewed_at)
              <div class="timeline-item">
                <small class="text-muted">{{ \Carbon\Carbon::parse($certificate->reviewed_at)->format('d/m/Y H:i') }}</small>
                <p class="mb-0">Examen démarré</p>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
let signaturePad;
const originalSignature = @json($certificate->signature_data);

document.addEventListener('DOMContentLoaded', function() {
  // Initialize signature pad if editable
  @if($certificate->status == 'draft')
  const canvas = document.getElementById('signaturePad');
  if (canvas) {
    signaturePad = new SignaturePad(canvas, {
      backgroundColor: 'rgba(255, 255, 255, 0)',
      penColor: 'rgb(0, 0, 0)'
    });

    signaturePad.addEventListener('endStroke', function() {
      document.getElementById('signatureData').value = signaturePad.toDataURL();
    });

    // Load existing signature if available
    if (originalSignature) {
      const img = new Image();
      img.onload = function() {
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0);
      };
      img.src = originalSignature;
    }
  }
  @endif

  // Initialize Select2
  $('.select2').select2();

  // Certificate type and urgency change handlers
  document.getElementById('certificateType').addEventListener('change', updateCalculations);
  document.querySelector('[name="urgency"]').addEventListener('change', updateCalculations);
});

function clearSignature() {
  if (signaturePad) {
    signaturePad.clear();
    document.getElementById('signatureData').value = '';
  }
}

function restoreSignature() {
  if (signaturePad && originalSignature) {
    const img = new Image();
    img.onload = function() {
      signaturePad.clear();
      const ctx = signaturePad.canvas.getContext('2d');
      ctx.drawImage(img, 0, 0);
      document.getElementById('signatureData').value = originalSignature;
    };
    img.src = originalSignature;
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

  const baseFee = baseFees[certificateType] || 0;
  const urgencyFee = urgencyFees[urgency] || 0;
  const consularFee = 5;
  const total = baseFee + urgencyFee + consularFee;

  document.getElementById('baseFee').textContent = baseFee.toLocaleString('fr-FR') + '€';
  document.getElementById('urgencyFee').textContent = urgencyFee.toLocaleString('fr-FR') + '€';
  document.getElementById('totalFee').textContent = total.toLocaleString('fr-FR') + '€';
}
</script>

<style>
.signature-pad {
  border: 2px dashed #ddd;
  cursor: crosshair;
}

.timeline-sm .timeline-item {
  border-left: 2px solid #e7e7ff;
  padding-left: 1rem;
  margin-bottom: 1rem;
  position: relative;
}

.timeline-sm .timeline-item::before {
  content: '';
  position: absolute;
  left: -5px;
  top: 0.5rem;
  width: 8px;
  height: 8px;
  background: #696cff;
  border-radius: 50%;
}
</style>
@endsection
