@extends('layouts/contentNavbarLayout')

@section('title', 'Détails du certificat - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('content')
<div class="row gy-6">
  <!-- En-tête avec informations principales -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h4 class="card-title mb-1">
            <i class="mdi mdi-certificate-outline me-2 text-primary"></i>
            Certificat {{ $certificate->certificate_number }}
          </h4>
          <p class="text-muted mb-0">{{ $certificate->certificate_type_display }}</p>
        </div>
        <div class="d-flex gap-2">
          <span class="badge bg-label-{{ $certificate->status_color }} fs-6 px-3 py-2">
            {{ $certificate->status_display }}
          </span>
          @can('consular-certificates.edit')
          @if(in_array($certificate->status, ['draft', 'submitted']))
          <a href="{{ route('consular-certificates.edit', $certificate) }}" class="btn btn-outline-primary">
            <i class="mdi mdi-pencil me-1"></i>Modifier
          </a>
          @endif
          @endcan
        </div>
      </div>
    </div>
  </div>

  <!-- Informations du demandeur -->
  <div class="col-lg-8">
    <div class="row gy-4">
      <!-- Informations personnelles -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-account-outline me-2"></i>
              Informations du demandeur
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex align-items-center mb-3">
                  <div class="avatar avatar-lg me-3">
                    <div class="avatar-initial bg-label-primary rounded-circle">
                      {{ substr($certificate->applicant_first_name, 0, 1) }}{{ substr($certificate->applicant_last_name, 0, 1) }}
                    </div>
                  </div>
                  <div>
                    <h6 class="mb-0">{{ $certificate->applicant_first_name }} {{ $certificate->applicant_last_name }}</h6>
                    <small class="text-muted">{{ $certificate->applicant_email }}</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Téléphone</label>
                  <p class="mb-0">{{ $certificate->applicant_phone }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Date de naissance</label>
                  <p class="mb-0">{{ $certificate->applicant_birth_date ? \Carbon\Carbon::parse($certificate->applicant_birth_date)->format('d/m/Y') : 'Non renseignée' }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Lieu de naissance</label>
                  <p class="mb-0">{{ $certificate->applicant_birth_place ?? 'Non renseigné' }}</p>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-muted">Adresse</label>
                  <p class="mb-0">{{ $certificate->applicant_address ?? 'Non renseignée' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Détails du certificat -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-file-certificate-outline me-2"></i>
              Détails du certificat
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label text-muted">Type</label>
                  <p class="mb-0">
                    <span class="badge bg-label-info">{{ $certificate->certificate_type_display }}</span>
                  </p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label text-muted">Urgence</label>
                  <p class="mb-0">
                    <span class="badge bg-label-{{ $certificate->urgency == 'express' ? 'danger' : ($certificate->urgency == 'urgent' ? 'warning' : 'secondary') }}">
                      {{ ucfirst($certificate->urgency ?? 'normal') }}
                    </span>
                  </p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label text-muted">Date de création</label>
                  <p class="mb-0">{{ $certificate->created_at->format('d/m/Y à H:i') }}</p>
                </div>
              </div>
              @if($certificate->purpose)
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-muted">Objet de la demande</label>
                  <p class="mb-0">{{ $certificate->purpose }}</p>
                </div>
              </div>
              @endif
              @if($certificate->notes)
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-muted">Notes</label>
                  <div class="alert alert-info mb-0">
                    {{ $certificate->notes }}
                  </div>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Workflow et historique -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-timeline-outline me-2"></i>
              Historique du workflow
            </h5>
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="timeline-item {{ $certificate->created_at ? 'completed' : '' }}">
                <div class="timeline-marker bg-success"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Demande créée</h6>
                  <p class="text-muted mb-0">{{ $certificate->created_at->format('d/m/Y à H:i') }}</p>
                </div>
              </div>
              
              @if($certificate->submitted_at)
              <div class="timeline-item completed">
                <div class="timeline-marker bg-info"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Demande soumise</h6>
                  <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($certificate->submitted_at)->format('d/m/Y à H:i') }}</p>
                </div>
              </div>
              @endif
              
              @if($certificate->reviewed_at)
              <div class="timeline-item completed">
                <div class="timeline-marker bg-warning"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Examen en cours</h6>
                  <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($certificate->reviewed_at)->format('d/m/Y à H:i') }}</p>
                  @if($certificate->reviewedBy)
                  <small class="text-muted">Par {{ $certificate->reviewedBy->name }}</small>
                  @endif
                </div>
              </div>
              @endif
              
              @if($certificate->approved_at)
              <div class="timeline-item completed">
                <div class="timeline-marker bg-success"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Demande approuvée</h6>
                  <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($certificate->approved_at)->format('d/m/Y à H:i') }}</p>
                  @if($certificate->approvedBy)
                  <small class="text-muted">Par {{ $certificate->approvedBy->name }}</small>
                  @endif
                </div>
              </div>
              @endif
              
              @if($certificate->issued_at)
              <div class="timeline-item completed">
                <div class="timeline-marker bg-primary"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Certificat émis</h6>
                  <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($certificate->issued_at)->format('d/m/Y à H:i') }}</p>
                  @if($certificate->issuedBy)
                  <small class="text-muted">Par {{ $certificate->issuedBy->name }}</small>
                  @endif
                </div>
              </div>
              @endif
              
              @if($certificate->collected_at)
              <div class="timeline-item completed">
                <div class="timeline-marker bg-dark"></div>
                <div class="timeline-content">
                  <h6 class="mb-1">Certificat collecté</h6>
                  <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($certificate->collected_at)->format('d/m/Y à H:i') }}</p>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Documents attachés -->
      @if($certificate->documents && count($certificate->documents) > 0)
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-file-multiple-outline me-2"></i>
              Documents attachés ({{ count($certificate->documents) }})
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              @foreach($certificate->documents as $document)
              <div class="col-md-6">
                <div class="d-flex align-items-center p-3 border rounded">
                  <div class="avatar me-3">
                    <div class="avatar-initial bg-label-secondary rounded">
                      <i class="mdi mdi-file-outline mdi-24px"></i>
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-0">{{ $document['name'] ?? 'Document' }}</h6>
                    <small class="text-muted">{{ $document['size'] ?? 'Taille inconnue' }}</small>
                  </div>
                  <div>
                    <a href="{{ $document['url'] ?? '#' }}" class="btn btn-sm btn-outline-primary" target="_blank">
                      <i class="mdi mdi-download me-1"></i>Télécharger
                    </a>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
      @endif

      <!-- Signature -->
      @if($certificate->signature_data)
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-draw me-2"></i>
              Signature du demandeur
            </h5>
          </div>
          <div class="card-body text-center">
            <img src="{{ $certificate->signature_data }}" alt="Signature" class="img-fluid border rounded" style="max-height: 150px;">
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>

  <!-- Panneau latéral - Actions et informations -->
  <div class="col-lg-4">
    <div class="row gy-4">
      <!-- Actions rapides -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-lightning-bolt-outline me-2"></i>
              Actions rapides
            </h5>
          </div>
          <div class="card-body">
            <div class="d-grid gap-2">
              @can('consular-certificates.review')
              @if($certificate->status == 'submitted')
              <button class="btn btn-info" onclick="reviewCertificate({{ $certificate->id }})">
                <i class="mdi mdi-eye-check me-1"></i>Examiner la demande
              </button>
              @endif
              @endcan
              
              @can('consular-certificates.approve')
              @if($certificate->status == 'under_review')
              <button class="btn btn-success" onclick="approveCertificate({{ $certificate->id }})">
                <i class="mdi mdi-check me-1"></i>Approuver
              </button>
              <button class="btn btn-danger" onclick="rejectCertificate({{ $certificate->id }})">
                <i class="mdi mdi-close me-1"></i>Rejeter
              </button>
              @endif
              @endcan
              
              @can('consular-certificates.issue')
              @if($certificate->status == 'approved')
              <button class="btn btn-primary" onclick="issueCertificate({{ $certificate->id }})">
                <i class="mdi mdi-certificate me-1"></i>Émettre le certificat
              </button>
              @endif
              @endcan
              
              @can('consular-certificates.collect')
              @if($certificate->status == 'issued')
              <button class="btn btn-warning" onclick="collectCertificate({{ $certificate->id }})">
                <i class="mdi mdi-hand-back-right me-1"></i>Marquer comme collecté
              </button>
              @endif
              @endcan
              
              @if(in_array($certificate->status, ['issued', 'collected']))
              <button class="btn btn-outline-secondary" onclick="printCertificate({{ $certificate->id }})">
                <i class="mdi mdi-printer me-1"></i>Imprimer le certificat
              </button>
              @endif
              
              <button class="btn btn-outline-info" onclick="sendNotification({{ $certificate->id }})">
                <i class="mdi mdi-whatsapp me-1"></i>Notifier le demandeur
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations financières -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-currency-eur me-2"></i>
              Informations financières
            </h5>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <span>Frais de base:</span>
              <strong>{{ number_format($certificate->base_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Frais d'urgence:</span>
              <strong>{{ number_format($certificate->urgency_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Frais consulaires:</span>
              <strong>{{ number_format($certificate->consular_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <strong>Total:</strong>
              <strong class="text-primary fs-5">{{ number_format($certificate->total_fees ?? 0, 0, ',', ' ') }}€</strong>
            </div>
            <div class="mt-3">
              <span class="badge bg-label-{{ $certificate->payment_status == 'paid' ? 'success' : 'warning' }} w-100">
                {{ $certificate->payment_status == 'paid' ? 'Payé' : 'En attente de paiement' }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations système -->
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="mdi mdi-information-outline me-2"></i>
              Informations système
            </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label text-muted">Créé par</label>
              <p class="mb-0">{{ $certificate->createdBy->name ?? 'Système' }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Département</label>
              <p class="mb-0">{{ $certificate->department->name ?? 'Non assigné' }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Poste consulaire</label>
              <p class="mb-0">{{ $certificate->consularPost->name ?? 'Non assigné' }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Dernière modification</label>
              <p class="mb-0">{{ $certificate->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals pour actions -->
@include('content.consular-certificates.partials.action-modals')

@endsection

@section('page-script')
<script>
// Actions AJAX pour workflow
function reviewCertificate(id) {
  if (confirm('Voulez-vous examiner cette demande de certificat ?')) {
    fetch(`/consular-certificates/${id}/review`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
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

function approveCertificate(id) {
  if (confirm('Voulez-vous approuver cette demande de certificat ?')) {
    fetch(`/consular-certificates/${id}/approve`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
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

function rejectCertificate(id) {
  const reason = prompt('Motif du rejet (optionnel):');
  if (reason !== null) {
    fetch(`/consular-certificates/${id}/reject`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ reason: reason })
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

function issueCertificate(id) {
  if (confirm('Voulez-vous émettre ce certificat ?')) {
    fetch(`/consular-certificates/${id}/issue`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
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

function collectCertificate(id) {
  if (confirm('Marquer ce certificat comme collecté ?')) {
    fetch(`/consular-certificates/${id}/collect`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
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

function printCertificate(id) {
  window.open(`/consular-certificates/${id}/print`, '_blank');
}

function sendNotification(id) {
  if (confirm('Envoyer une notification WhatsApp au demandeur ?')) {
    fetch(`/consular-certificates/${id}/notify`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Notification envoyée avec succès!');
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
  padding-left: 2rem;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 1rem;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e7e7ff;
}

.timeline-item {
  position: relative;
  margin-bottom: 2rem;
}

.timeline-marker {
  position: absolute;
  left: -2.5rem;
  top: 0.25rem;
  width: 1rem;
  height: 1rem;
  border-radius: 50%;
  border: 2px solid #fff;
  box-shadow: 0 0 0 2px #e7e7ff;
}

.timeline-item.completed .timeline-marker {
  box-shadow: 0 0 0 2px currentColor;
}

.timeline-content h6 {
  color: #5a5fe7;
  font-weight: 600;
}
</style>
@endsection
