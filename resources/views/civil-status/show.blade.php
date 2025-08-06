@extends('layouts/contentNavbarLayout')

@section('title', 'Enregistrement ' . $record->record_number)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">
              <i class="bx bx-file-blank me-2"></i>
              {{ $record->type_display }} - {{ $record->record_number }}
            </h5>
            <small class="text-muted">
              Créé le {{ $record->created_at->format('d/m/Y à H:i') }} par {{ $record->creator->name }}
            </small>
          </div>
          <div class="d-flex gap-2">
            @if($record->status === 'draft')
              <a href="{{ route('civil-status.edit', $record) }}" class="btn btn-outline-primary">
                <i class="bx bx-edit-alt me-1"></i>
                Modifier
              </a>
            @endif
            <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary">
              <i class="bx bx-arrow-back me-1"></i>
              Retour à la liste
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Informations principales -->
    <div class="col-md-8">
      <!-- Statut et actions -->
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">
            <i class="bx bx-info-circle me-2"></i>
            Statut et actions
          </h6>
          <span class="badge bg-label-{{ $record->status_color }} fs-6">{{ $record->status_display }}</span>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="d-flex flex-column gap-2">
                @if($record->canBeValidated())
                  <button class="btn btn-warning" onclick="validateRecord({{ $record->id }})">
                    <i class="bx bx-check me-1"></i>
                    Valider l'enregistrement
                  </button>
                @endif
                
                @if($record->status === 'validated')
                  <button class="btn btn-info" onclick="registerRecord({{ $record->id }})">
                    <i class="bx bx-registered me-1"></i>
                    Enregistrer officiellement
                  </button>
                @endif
                
                @if($record->canBeDelivered())
                  <button class="btn btn-success" onclick="deliverRecord({{ $record->id }})">
                    <i class="bx bx-package me-1"></i>
                    Marquer comme livré
                  </button>
                @endif
              </div>
            </div>
            <div class="col-md-6">
              @if($record->validated_at)
                <div class="d-flex flex-column">
                  <small class="text-muted">Validé le</small>
                  <strong>{{ $record->validated_at->format('d/m/Y à H:i') }}</strong>
                  <small class="text-muted">par {{ $record->validator->name ?? 'N/A' }}</small>
                </div>
              @endif
              
              @if($record->delivered_at)
                <div class="d-flex flex-column mt-2">
                  <small class="text-muted">Livré le</small>
                  <strong>{{ $record->delivered_at->format('d/m/Y à H:i') }}</strong>
                  <small class="text-muted">à {{ $record->delivered_to }}</small>
                </div>
              @endif
            </div>
          </div>
          
          @if($record->validation_notes)
            <div class="mt-3">
              <small class="text-muted">Notes de validation :</small>
              <div class="alert alert-info mt-1">{{ $record->validation_notes }}</div>
            </div>
          @endif
        </div>
      </div>

      <!-- Informations générales -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-info-circle me-2"></i>
            Informations générales
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <td class="text-muted">Type :</td>
                  <td><strong>{{ $record->type_display }}</strong></td>
                </tr>
                <tr>
                  <td class="text-muted">Numéro :</td>
                  <td><strong>{{ $record->record_number }}</strong></td>
                </tr>
                <tr>
                  <td class="text-muted">Date de l'événement :</td>
                  <td><strong>{{ $record->event_date->format('d/m/Y') }}</strong></td>
                </tr>
                <tr>
                  <td class="text-muted">Lieu :</td>
                  <td><strong>{{ $record->event_place }}</strong></td>
                </tr>
                <tr>
                  <td class="text-muted">Pays :</td>
                  <td><strong>{{ $record->event_country }}</strong></td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-borderless">
                @if($record->citizen)
                  <tr>
                    <td class="text-muted">Citoyen lié :</td>
                    <td><strong>{{ $record->citizen->first_name }} {{ $record->citizen->last_name }}</strong></td>
                  </tr>
                @endif
                @if($record->consular_card_number)
                  <tr>
                    <td class="text-muted">Carte consulaire :</td>
                    <td><strong>{{ $record->consular_card_number }}</strong></td>
                  </tr>
                @endif
                <tr>
                  <td class="text-muted">Poste consulaire :</td>
                  <td><strong>{{ $record->consularPost->name }}</strong></td>
                </tr>
                <tr>
                  <td class="text-muted">Langue principale :</td>
                  <td><strong>{{ strtoupper($record->primary_language) }}</strong></td>
                </tr>
                @if($record->secondary_language)
                  <tr>
                    <td class="text-muted">Langue secondaire :</td>
                    <td><strong>{{ strtoupper($record->secondary_language) }}</strong></td>
                  </tr>
                @endif
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations du demandeur -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-user me-2"></i>
            Informations du demandeur
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <table class="table table-borderless">
                <tr>
                  <td class="text-muted">Nom complet :</td>
                  <td><strong>{{ $record->full_applicant_name }}</strong></td>
                </tr>
                @if($record->applicant_email)
                  <tr>
                    <td class="text-muted">Email :</td>
                    <td><strong>{{ $record->applicant_email }}</strong></td>
                  </tr>
                @endif
                @if($record->applicant_phone)
                  <tr>
                    <td class="text-muted">Téléphone :</td>
                    <td><strong>{{ $record->applicant_phone }}</strong></td>
                  </tr>
                @endif
              </table>
            </div>
            <div class="col-md-6">
              @if($record->applicant_address)
                <div>
                  <small class="text-muted">Adresse :</small>
                  <div class="mt-1">{{ $record->applicant_address }}</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Détails spécifiques -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-detail me-2"></i>
            Détails de l'acte
          </h6>
        </div>
        <div class="card-body">
          @if($record->record_details)
            <div class="row">
              @foreach($record->record_details as $key => $value)
                @if($value)
                  <div class="col-md-6 mb-2">
                    <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }} :</small>
                    <div><strong>{{ $value }}</strong></div>
                  </div>
                @endif
              @endforeach
            </div>
          @else
            <p class="text-muted">Aucun détail spécifique enregistré.</p>
          @endif
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
      <!-- Livraison -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-package me-2"></i>
            Livraison
          </h6>
        </div>
        <div class="card-body">
          <table class="table table-borderless table-sm">
            <tr>
              <td class="text-muted">Méthode :</td>
              <td>
                <strong>
                  @switch($record->delivery_method)
                    @case('pickup')
                      Retrait au consulat
                      @break
                    @case('mail')
                      Envoi postal
                      @break
                    @case('diplomatic_bag')
                      Valise diplomatique
                      @break
                    @default
                      {{ $record->delivery_method }}
                  @endswitch
                </strong>
              </td>
            </tr>
            @if($record->delivery_address)
              <tr>
                <td class="text-muted">Adresse :</td>
                <td>{{ $record->delivery_address }}</td>
              </tr>
            @endif
            @if($record->delivered_at)
              <tr>
                <td class="text-muted">Livré le :</td>
                <td><strong>{{ $record->delivered_at->format('d/m/Y H:i') }}</strong></td>
              </tr>
              <tr>
                <td class="text-muted">Reçu par :</td>
                <td><strong>{{ $record->delivered_to }}</strong></td>
              </tr>
            @endif
          </table>
        </div>
      </div>

      <!-- Frais -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-money me-2"></i>
            Frais consulaires
          </h6>
        </div>
        <div class="card-body">
          <table class="table table-borderless table-sm">
            <tr>
              <td class="text-muted">Montant :</td>
              <td><strong>{{ number_format($record->fees_amount, 2) }} €</strong></td>
            </tr>
            <tr>
              <td class="text-muted">Statut paiement :</td>
              <td>
                <span class="badge bg-label-{{ $record->payment_status === 'paid' ? 'success' : ($record->payment_status === 'exempted' ? 'info' : 'warning') }}">
                  @switch($record->payment_status)
                    @case('paid')
                      Payé
                      @break
                    @case('exempted')
                      Exonéré
                      @break
                    @default
                      En attente
                  @endswitch
                </span>
              </td>
            </tr>
            @if($record->payment_date)
              <tr>
                <td class="text-muted">Date de paiement :</td>
                <td><strong>{{ $record->payment_date->format('d/m/Y') }}</strong></td>
              </tr>
            @endif
            @if($record->payment_reference)
              <tr>
                <td class="text-muted">Référence :</td>
                <td><strong>{{ $record->payment_reference }}</strong></td>
              </tr>
            @endif
          </table>
        </div>
      </div>

      <!-- Historique -->
      <div class="card">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-history me-2"></i>
            Historique
          </h6>
        </div>
        <div class="card-body">
          <div class="timeline">
            <div class="timeline-item">
              <div class="timeline-point timeline-point-primary"></div>
              <div class="timeline-content">
                <h6 class="mb-0">Création</h6>
                <small class="text-muted">{{ $record->created_at->format('d/m/Y H:i') }}</small>
                <p class="mb-0">Par {{ $record->creator->name }}</p>
              </div>
            </div>
            
            @if($record->validated_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-warning"></div>
                <div class="timeline-content">
                  <h6 class="mb-0">Validation</h6>
                  <small class="text-muted">{{ $record->validated_at->format('d/m/Y H:i') }}</small>
                  <p class="mb-0">Par {{ $record->validator->name ?? 'N/A' }}</p>
                </div>
              </div>
            @endif
            
            @if($record->status === 'registered')
              <div class="timeline-item">
                <div class="timeline-point timeline-point-info"></div>
                <div class="timeline-content">
                  <h6 class="mb-0">Enregistrement</h6>
                  <small class="text-muted">{{ $record->updated_at->format('d/m/Y H:i') }}</small>
                  <p class="mb-0">Acte enregistré officiellement</p>
                </div>
              </div>
            @endif
            
            @if($record->delivered_at)
              <div class="timeline-item">
                <div class="timeline-point timeline-point-success"></div>
                <div class="timeline-content">
                  <h6 class="mb-0">Livraison</h6>
                  <small class="text-muted">{{ $record->delivered_at->format('d/m/Y H:i') }}</small>
                  <p class="mb-0">Livré à {{ $record->delivered_to }}</p>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal de validation -->
<div class="modal fade" id="validateModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Valider l'enregistrement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="validateForm">
          <div class="mb-3">
            <label class="form-label">Notes de validation (optionnel)</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Commentaires sur la validation..."></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-warning" onclick="confirmValidation()">Valider</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
function validateRecord(recordId) {
  $('#validateModal').modal('show');
}

function confirmValidation() {
  const notes = document.querySelector('#validateForm textarea[name="notes"]').value;
  
  fetch(`/civil-status/{{ $record->id }}/validate`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({ notes })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      $('#validateModal').modal('hide');
      location.reload();
    } else {
      alert('Erreur: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Une erreur est survenue');
  });
}

function registerRecord(recordId) {
  if (confirm('Êtes-vous sûr de vouloir enregistrer officiellement cet acte ?')) {
    fetch(`/civil-status/{{ $record->id }}/register`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}

function deliverRecord(recordId) {
  const deliveredTo = prompt('Nom de la personne qui récupère le document:', '{{ $record->full_applicant_name }}');
  if (deliveredTo) {
    fetch(`/civil-status/{{ $record->id }}/deliver`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({ delivered_to: deliveredTo })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Erreur: ' + data.message);
      }
    });
  }
}
</script>

<style>
.timeline {
  position: relative;
  padding-left: 30px;
}

.timeline-item {
  position: relative;
  padding-bottom: 20px;
}

.timeline-item:not(:last-child)::before {
  content: '';
  position: absolute;
  left: -21px;
  top: 20px;
  height: calc(100% - 10px);
  width: 2px;
  background-color: #e0e0e0;
}

.timeline-point {
  position: absolute;
  left: -25px;
  top: 5px;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background-color: #696cff;
}

.timeline-point-primary { background-color: #696cff; }
.timeline-point-warning { background-color: #ffab00; }
.timeline-point-info { background-color: #03c3ec; }
.timeline-point-success { background-color: #71dd37; }

.timeline-content h6 {
  font-size: 0.9rem;
  margin-bottom: 2px;
}

.timeline-content small {
  font-size: 0.75rem;
}

.timeline-content p {
  font-size: 0.8rem;
  color: #6c757d;
}
</style>
@endsection
