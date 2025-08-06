@extends('layouts/contentNavbarLayout')

@section('title', 'Demande de Visa #' . $visa->application_number . ' - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="py-3 mb-0">
      <span class="text-muted fw-light">SIGESC / Visas /</span> {{ $visa->application_number }}
    </h4>
    <div>
      <a href="{{ route('visas.index') }}" class="btn btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Retour
      </a>
      @if(in_array($visa->status, ['draft', 'additional_docs_required']))
        <a href="{{ route('visas.edit', $visa) }}" class="btn btn-primary">
          <i class="bx bx-edit me-1"></i> Modifier
        </a>
      @endif
    </div>
  </div>

  <div class="row">
    <!-- Informations principales -->
    <div class="col-lg-8">
      <!-- Statut et actions -->
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Statut de la Demande</h5>
          <span class="badge bg-{{ $visa->status_color }} fs-6">{{ $visa->status_display }}</span>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Numéro:</strong> {{ $visa->application_number }}</p>
              <p><strong>Type:</strong> {{ $visa->visa_type_display }}</p>
              <p><strong>Catégorie:</strong> {{ $visa->visa_category_display }}</p>
              <p><strong>Créé le:</strong> {{ $visa->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6">
              <p><strong>Poste consulaire:</strong> {{ $visa->consularPost->name ?? 'N/A' }}</p>
              <p><strong>Créé par:</strong> {{ $visa->creator->name ?? 'N/A' }}</p>
              @if($visa->reviewed_by)
                <p><strong>Examiné par:</strong> {{ $visa->reviewer->name ?? 'N/A' }}</p>
              @endif
              @if($visa->approved_by)
                <p><strong>Traité par:</strong> {{ $visa->approver->name ?? 'N/A' }}</p>
              @endif
            </div>
          </div>
          
          <!-- Actions selon le statut -->
          <div class="mt-3">
            @if($visa->canBeReviewed())
              <button type="button" class="btn btn-warning me-2" onclick="reviewVisa()">
                <i class="bx bx-search me-1"></i> Examiner
              </button>
            @endif
            @if($visa->canBeApproved())
              <button type="button" class="btn btn-success me-2" onclick="approveVisa()">
                <i class="bx bx-check me-1"></i> Approuver
              </button>
            @endif
            @if($visa->canBeRejected())
              <button type="button" class="btn btn-danger me-2" onclick="rejectVisa()">
                <i class="bx bx-x me-1"></i> Rejeter
              </button>
            @endif
            @if($visa->canScheduleInterview())
              <button type="button" class="btn btn-primary me-2" onclick="scheduleInterview()">
                <i class="bx bx-calendar me-1"></i> Programmer Entretien
              </button>
            @endif
            @if($visa->canBeIssued())
              <button type="button" class="btn btn-success me-2" onclick="issueVisa()">
                <i class="bx bx-award me-1"></i> Émettre Visa
              </button>
            @endif
            @if($visa->canBeCollected())
              <button type="button" class="btn btn-dark me-2" onclick="collectVisa()">
                <i class="bx bx-package me-1"></i> Marquer comme Récupéré
              </button>
            @endif
          </div>
        </div>
      </div>

      <!-- Informations du demandeur -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0"><i class="bx bx-user me-2"></i>Informations du Demandeur</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Nom complet:</strong> {{ $visa->full_applicant_name }}</p>
              @if($visa->applicant_maiden_name)
                <p><strong>Nom de jeune fille:</strong> {{ $visa->applicant_maiden_name }}</p>
              @endif
              <p><strong>Date de naissance:</strong> {{ $visa->applicant_birth_date->format('d/m/Y') }}</p>
              <p><strong>Lieu de naissance:</strong> {{ $visa->applicant_birth_place }}</p>
              <p><strong>Nationalité:</strong> {{ $visa->applicant_nationality }}</p>
              <p><strong>Genre:</strong> {{ $visa->applicant_gender }}</p>
            </div>
            <div class="col-md-6">
              <p><strong>Email:</strong> {{ $visa->applicant_email }}</p>
              <p><strong>Téléphone:</strong> {{ $visa->applicant_phone }}</p>
              <p><strong>Adresse:</strong><br>{{ $visa->applicant_address }}</p>
              <p><strong>Ville:</strong> {{ $visa->applicant_city }}</p>
              <p><strong>Pays:</strong> {{ $visa->applicant_country }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations passeport -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0"><i class="bx bx-id-card me-2"></i>Informations Passeport</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Numéro:</strong> {{ $visa->applicant_passport_number }}</p>
              <p><strong>Date d'émission:</strong> {{ $visa->applicant_passport_issue_date->format('d/m/Y') }}</p>
              <p><strong>Date d'expiration:</strong> {{ $visa->applicant_passport_expiry_date->format('d/m/Y') }}</p>
            </div>
            <div class="col-md-6">
              <p><strong>Autorité d'émission:</strong> {{ $visa->applicant_passport_issuing_authority }}</p>
              @php
                $daysUntilExpiry = now()->diffInDays($visa->applicant_passport_expiry_date, false);
              @endphp
              @if($daysUntilExpiry < 180)
                <div class="alert alert-warning mt-2">
                  <i class="bx bx-info-circle me-1"></i>
                  Passeport expire dans {{ abs($daysUntilExpiry) }} jours
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Détails du voyage -->
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0"><i class="bx bx-world me-2"></i>Détails du Voyage</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Date d'arrivée prévue:</strong> {{ $visa->intended_arrival_date->format('d/m/Y') }}</p>
              @if($visa->intended_departure_date)
                <p><strong>Date de départ prévue:</strong> {{ $visa->intended_departure_date->format('d/m/Y') }}</p>
              @endif
              @if($visa->duration_days)
                <p><strong>Durée:</strong> {{ $visa->duration_days }} jours</p>
              @endif
            </div>
            <div class="col-md-6">
              @if($visa->estimated_expenses)
                <p><strong>Dépenses estimées:</strong> {{ number_format($visa->estimated_expenses, 2) }} €</p>
              @endif
              @if($visa->financial_support)
                <p><strong>Financement:</strong> {{ ucfirst($visa->financial_support) }}</p>
              @endif
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <p><strong>Objet du voyage:</strong></p>
              <p class="text-muted">{{ $visa->travel_purpose }}</p>
            </div>
          </div>
        </div>
      </div>

      @if($visa->status_notes || $visa->decision_reason)
        <!-- Notes et commentaires -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-note me-2"></i>Notes et Commentaires</h5>
          </div>
          <div class="card-body">
            @if($visa->status_notes)
              <div class="mb-3">
                <h6>Notes de traitement:</h6>
                <p class="text-muted">{{ $visa->status_notes }}</p>
              </div>
            @endif
            @if($visa->decision_reason)
              <div class="mb-3">
                <h6>Motif de décision:</h6>
                <p class="text-muted">{{ $visa->decision_reason }}</p>
              </div>
            @endif
          </div>
        </div>
      @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- Informations visa (si émis) -->
      @if($visa->status === 'issued' || $visa->status === 'collected')
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-award me-2"></i>Informations Visa</h5>
          </div>
          <div class="card-body">
            <p><strong>Numéro de visa:</strong> {{ $visa->visa_number }}</p>
            <p><strong>Date d'émission:</strong> {{ $visa->visa_issue_date->format('d/m/Y') }}</p>
            <p><strong>Date d'expiration:</strong> {{ $visa->visa_expiry_date->format('d/m/Y') }}</p>
            <p><strong>Nombre d'entrées:</strong> {{ $visa->visa_entries }}</p>
            @if($visa->status === 'collected')
              <hr>
              <p><strong>Récupéré le:</strong> {{ $visa->delivered_at->format('d/m/Y H:i') }}</p>
              <p><strong>Récupéré par:</strong> {{ $visa->delivered_to }}</p>
            @endif
          </div>
        </div>
      @endif

      <!-- Entretien (si programmé) -->
      @if($visa->interview_date)
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-calendar me-2"></i>Entretien</h5>
          </div>
          <div class="card-body">
            <p><strong>Date:</strong> {{ $visa->interview_date->format('d/m/Y H:i') }}</p>
            @if($visa->interview_notes)
              <p><strong>Notes:</strong></p>
              <p class="text-muted">{{ $visa->interview_notes }}</p>
            @endif
          </div>
        </div>
      @endif

      <!-- Liaison carte consulaire -->
      @if($visa->citizen || $visa->consular_card_number)
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-link me-2"></i>Liaison Carte Consulaire</h5>
          </div>
          <div class="card-body">
            @if($visa->citizen)
              <p><strong>Citoyen:</strong> {{ $visa->citizen->first_name }} {{ $visa->citizen->last_name }}</p>
              <p><strong>Email:</strong> {{ $visa->citizen->email }}</p>
            @endif
            @if($visa->consular_card_number)
              <p><strong>Carte consulaire:</strong> {{ $visa->consular_card_number }}</p>
            @endif
          </div>
        </div>
      @endif

      <!-- Informations système -->
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0"><i class="bx bx-info-circle me-2"></i>Informations Système</h5>
        </div>
        <div class="card-body">
          <p><strong>Département:</strong> {{ $visa->department->name ?? 'N/A' }}</p>
          <p><strong>Poste consulaire:</strong> {{ $visa->consularPost->name ?? 'N/A' }}</p>
          <p><strong>Langue principale:</strong> {{ strtoupper($visa->primary_language ?? 'FR') }}</p>
          <p><strong>Créé le:</strong> {{ $visa->created_at->format('d/m/Y H:i') }}</p>
          <p><strong>Modifié le:</strong> {{ $visa->updated_at->format('d/m/Y H:i') }}</p>
          @if($visa->reviewed_at)
            <p><strong>Examiné le:</strong> {{ $visa->reviewed_at->format('d/m/Y H:i') }}</p>
          @endif
          @if($visa->approved_at)
            <p><strong>Traité le:</strong> {{ $visa->approved_at->format('d/m/Y H:i') }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals pour les actions -->
@include('visas.partials.modals')

@endsection

@push('scripts')
<script>
function reviewVisa() {
  $('#reviewModal').modal('show');
}

function approveVisa() {
  $('#approveModal').modal('show');
}

function rejectVisa() {
  $('#rejectModal').modal('show');
}

function scheduleInterview() {
  $('#interviewModal').modal('show');
}

function issueVisa() {
  $('#issueModal').modal('show');
}

function collectVisa() {
  $('#collectModal').modal('show');
}

// Gestion des formulaires AJAX
$('.ajax-form').on('submit', function(e) {
  e.preventDefault();
  const form = $(this);
  const action = form.data('action');
  
  $.ajax({
    url: form.attr('action'),
    method: 'POST',
    data: form.serialize(),
    success: function(response) {
      if (response.success) {
        location.reload();
      } else {
        alert('Erreur: ' + response.message);
      }
    },
    error: function(xhr) {
      const response = xhr.responseJSON;
      alert('Erreur: ' + (response?.message || 'Une erreur est survenue'));
    }
  });
});
</script>
@endpush
