@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Demande - ' . $passport->application_number . ' - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- En-tête -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">SIGESC / Passeports & Cartes d'Identité /</span> 
        {{ $passport->application_number }}
      </h4>
      <div class="mt-2">
        <span class="badge bg-{{ $passport->status_color }} me-2">{{ $passport->status_label }}</span>
        @if($passport->is_urgent)
          <span class="badge bg-warning">URGENT</span>
        @endif
        @if($passport->document_type === 'passport')
          <span class="badge bg-primary ms-2">
            <i class="mdi mdi-passport me-1"></i> Passeport
          </span>
        @else
          <span class="badge bg-info ms-2">
            <i class="mdi mdi-card-account-details me-1"></i> Carte d'identité
          </span>
        @endif
      </div>
    </div>
    <div>
      <a href="{{ route('passports.index') }}" class="btn btn-outline-secondary me-2">
        <i class="mdi mdi-arrow-left me-1"></i> Retour à la liste
      </a>
      @can('edit', $passport)
        <a href="{{ route('passports.edit', $passport) }}" class="btn btn-outline-primary me-2">
          <i class="mdi mdi-pencil-outline me-1"></i> Modifier
        </a>
      @endcan
      <div class="btn-group">
        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
          <i class="mdi mdi-cog me-1"></i> Actions
        </button>
        <ul class="dropdown-menu">
          @if($passport->status === 'submitted')
            @can('approve', $passport)
              <li><a class="dropdown-item text-success" href="javascript:void(0)" onclick="approvePassport({{ $passport->id }})">
                <i class="mdi mdi-check me-1"></i> Approuver
              </a></li>
              <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="rejectPassport({{ $passport->id }})">
                <i class="mdi mdi-close me-1"></i> Rejeter
              </a></li>
            @endcan
          @endif
          
          @if($passport->status === 'approved')
            @can('print', $passport)
              <li><a class="dropdown-item text-info" href="javascript:void(0)" onclick="printPassport({{ $passport->id }})">
                <i class="mdi mdi-printer me-1"></i> Marquer imprimé
              </a></li>
            @endcan
          @endif
          
          @if($passport->status === 'printed')
            @can('collect', $passport)
              <li><a class="dropdown-item text-primary" href="javascript:void(0)" onclick="collectPassport({{ $passport->id }})">
                <i class="mdi mdi-hand-extended me-1"></i> Marquer récupéré
              </a></li>
            @endcan
          @endif
          
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="#" onclick="window.print()">
            <i class="mdi mdi-printer-outline me-1"></i> Imprimer la fiche
          </a></li>
          <li><a class="dropdown-item" href="#">
            <i class="mdi mdi-download me-1"></i> Télécharger PDF
          </a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Informations principales -->
    <div class="col-lg-8 mb-4">
      <!-- Informations du demandeur -->
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-account-circle text-primary me-2"></i>
          Informations du Demandeur
        </h5>
        <div class="card-body">
          @if($passport->citizen)
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex align-items-center mb-3">
                  <div class="avatar avatar-lg me-3">
                    <span class="avatar-initial rounded-circle bg-label-primary" style="font-size: 1.5rem;">
                      {{ strtoupper(substr($passport->citizen->first_name, 0, 1)) }}
                    </span>
                  </div>
                  <div>
                    <h5 class="mb-0">{{ $passport->citizen->full_name }}</h5>
                    <small class="text-muted">{{ $passport->citizen->email ?? 'Email non renseigné' }}</small>
                  </div>
                </div>
                <div class="mb-2">
                  <strong>Téléphone :</strong> {{ $passport->citizen->phone ?? 'Non renseigné' }}
                </div>
                <div class="mb-2">
                  <strong>Date de naissance :</strong> 
                  {{ $passport->citizen->date_of_birth ? $passport->citizen->date_of_birth->format('d/m/Y') : 'Non renseignée' }}
                </div>
                <div class="mb-2">
                  <strong>Lieu de naissance :</strong> {{ $passport->citizen->place_of_birth ?? 'Non renseigné' }}
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <strong>Nationalité :</strong> {{ $passport->citizen->nationality ?? 'Non renseignée' }}
                </div>
                <div class="mb-2">
                  <strong>Adresse :</strong> {{ $passport->citizen->address ?? 'Non renseignée' }}
                </div>
                <div class="mb-2">
                  <strong>Profession :</strong> {{ $passport->citizen->profession ?? 'Non renseignée' }}
                </div>
                <div class="mb-2">
                  <strong>Statut :</strong> 
                  <span class="badge bg-{{ $passport->citizen->status === 'active' ? 'success' : 'secondary' }}">
                    {{ ucfirst($passport->citizen->status ?? 'Inconnu') }}
                  </span>
                </div>
              </div>
            </div>
          @else
            <div class="alert alert-warning">
              <i class="mdi mdi-alert-circle me-1"></i>
              Aucune information de citoyen associée à cette demande.
            </div>
          @endif
        </div>
      </div>

      <!-- Détails de la demande -->
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-file-document-outline text-info me-2"></i>
          Détails de la Demande
        </h5>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <strong>Numéro de demande :</strong>
                <div class="mt-1">
                  <code class="bg-light px-2 py-1 rounded">{{ $passport->application_number }}</code>
                </div>
              </div>
              <div class="mb-3">
                <strong>Type de document :</strong>
                <div class="mt-1">
                  @if($passport->document_type === 'passport')
                    <span class="badge bg-primary">
                      <i class="mdi mdi-passport me-1"></i> Passeport
                    </span>
                  @else
                    <span class="badge bg-info">
                      <i class="mdi mdi-card-account-details me-1"></i> Carte d'identité
                    </span>
                  @endif
                </div>
              </div>
              <div class="mb-3">
                <strong>Type de demande :</strong>
                <div class="mt-1">
                  <span class="badge bg-secondary">{{ ucfirst($passport->request_type) }}</span>
                </div>
              </div>
              <div class="mb-3">
                <strong>Urgence :</strong>
                <div class="mt-1">
                  @if($passport->is_urgent)
                    <span class="badge bg-warning">
                      <i class="mdi mdi-clock-fast me-1"></i> Urgent
                    </span>
                  @else
                    <span class="badge bg-light text-dark">Normal</span>
                  @endif
                </div>
              </div>
            </div>
            <div class="col-md-6">
              @if($passport->previous_document_number)
                <div class="mb-3">
                  <strong>Document précédent :</strong>
                  <div class="mt-1">{{ $passport->previous_document_number }}</div>
                </div>
              @endif
              @if($passport->previous_document_expiry)
                <div class="mb-3">
                  <strong>Expiration précédente :</strong>
                  <div class="mt-1">{{ $passport->previous_document_expiry->format('d/m/Y') }}</div>
                </div>
              @endif
              @if($passport->reason_for_request)
                <div class="mb-3">
                  <strong>Motif de la demande :</strong>
                  <div class="mt-1 text-muted">{{ $passport->reason_for_request }}</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Documents uploadés -->
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-paperclip text-warning me-2"></i>
          Documents Joints
          @if($passport->documents)
            <span class="badge bg-primary ms-2">{{ count($passport->documents) }}</span>
          @endif
        </h5>
        <div class="card-body">
          @if($passport->documents && count($passport->documents) > 0)
            <div class="row">
              @foreach($passport->documents as $document)
                <div class="col-md-6 mb-3">
                  <div class="border rounded p-3">
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center">
                        <i class="mdi mdi-file-document text-primary me-2" style="font-size: 1.5rem;"></i>
                        <div>
                          <h6 class="mb-0">{{ $document['name'] ?? 'Document' }}</h6>
                          <small class="text-muted">
                            {{ isset($document['size']) ? number_format($document['size'] / 1024, 0) . ' KB' : 'Taille inconnue' }}
                          </small>
                        </div>
                      </div>
                      <div>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                          <i class="mdi mdi-eye me-1"></i> Voir
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-secondary ms-1">
                          <i class="mdi mdi-download me-1"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-center py-4">
              <i class="mdi mdi-file-outline" style="font-size: 3rem; color: #ddd;"></i>
              <h6 class="mt-2 mb-1">Aucun document joint</h6>
              <p class="text-muted mb-0">Aucun document n'a été uploadé pour cette demande.</p>
            </div>
          @endif
        </div>
      </div>

      <!-- Signature électronique -->
      @if($passport->signature_data)
        <div class="card mb-4">
          <h5 class="card-header">
            <i class="mdi mdi-draw text-success me-2"></i>
            Signature Électronique
          </h5>
          <div class="card-body text-center">
            <div class="border rounded p-3 bg-light d-inline-block">
              <img src="{{ $passport->signature_data }}" alt="Signature" style="max-width: 300px; max-height: 150px;">
            </div>
            <div class="mt-2">
              <small class="text-muted">Signature capturée le {{ $passport->created_at->format('d/m/Y à H:i') }}</small>
            </div>
          </div>
        </div>
      @endif
    </div>

    <!-- Sidebar droite -->
    <div class="col-lg-4">
      <!-- Statut et workflow -->
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-timeline-check text-success me-2"></i>
          Suivi de la Demande
        </h5>
        <div class="card-body">
          <div class="timeline">
            <div class="timeline-item {{ $passport->status === 'draft' ? 'active' : 'completed' }}">
              <div class="timeline-marker bg-primary"></div>
              <div class="timeline-content">
                <h6 class="mb-1">Brouillon créé</h6>
                <small class="text-muted">{{ $passport->created_at->format('d/m/Y H:i') }}</small>
              </div>
            </div>
            
            <div class="timeline-item {{ $passport->status === 'submitted' ? 'active' : ($passport->submitted_at ? 'completed' : '') }}">
              <div class="timeline-marker bg-info"></div>
              <div class="timeline-content">
                <h6 class="mb-1">Demande soumise</h6>
                <small class="text-muted">
                  {{ $passport->submitted_at ? $passport->submitted_at->format('d/m/Y H:i') : 'En attente' }}
                </small>
              </div>
            </div>
            
            <div class="timeline-item {{ $passport->status === 'approved' ? 'active' : ($passport->approved_at ? 'completed' : '') }}">
              <div class="timeline-marker bg-success"></div>
              <div class="timeline-content">
                <h6 class="mb-1">Demande approuvée</h6>
                <small class="text-muted">
                  {{ $passport->approved_at ? $passport->approved_at->format('d/m/Y H:i') : 'En attente' }}
                </small>
              </div>
            </div>
            
            <div class="timeline-item {{ $passport->status === 'printed' ? 'active' : ($passport->printed_at ? 'completed' : '') }}">
              <div class="timeline-marker bg-warning"></div>
              <div class="timeline-content">
                <h6 class="mb-1">Document imprimé</h6>
                <small class="text-muted">
                  {{ $passport->printed_at ? $passport->printed_at->format('d/m/Y H:i') : 'En attente' }}
                </small>
              </div>
            </div>
            
            <div class="timeline-item {{ $passport->status === 'collected' ? 'active' : '' }}">
              <div class="timeline-marker bg-primary"></div>
              <div class="timeline-content">
                <h6 class="mb-1">Document récupéré</h6>
                <small class="text-muted">
                  {{ $passport->collected_at ? $passport->collected_at->format('d/m/Y H:i') : 'En attente' }}
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations financières -->
      <div class="card mb-4">
        <h5 class="card-header">
          <i class="mdi mdi-currency-eur text-info me-2"></i>
          Informations Financières
        </h5>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-2">
            <span>Frais de base :</span>
            <strong>{{ number_format($passport->base_fee, 0, ',', ' ') }}€</strong>
          </div>
          @if($passport->urgent_fee > 0)
            <div class="d-flex justify-content-between mb-2">
              <span>Frais d'urgence :</span>
              <strong>{{ number_format($passport->urgent_fee, 0, ',', ' ') }}€</strong>
            </div>
          @endif
          <hr>
          <div class="d-flex justify-content-between mb-3">
            <span class="fw-bold">Total :</span>
            <strong class="text-primary">{{ number_format($passport->total_fees, 0, ',', ' ') }}€</strong>
          </div>
          
          <div class="mb-3">
            <strong>Statut du paiement :</strong>
            <div class="mt-1">
              @if($passport->payment_status === 'paid')
                <span class="badge bg-success">
                  <i class="mdi mdi-check-circle me-1"></i> Payé
                </span>
              @elseif($passport->payment_status === 'pending')
                <span class="badge bg-warning">
                  <i class="mdi mdi-clock-outline me-1"></i> En attente
                </span>
              @else
                <span class="badge bg-danger">
                  <i class="mdi mdi-close-circle me-1"></i> Non payé
                </span>
              @endif
            </div>
          </div>
          
          @if($passport->payment_date)
            <div class="mb-2">
              <strong>Date de paiement :</strong>
              <div class="mt-1">{{ $passport->payment_date->format('d/m/Y H:i') }}</div>
            </div>
          @endif
          
          @if($passport->payment_method)
            <div class="mb-2">
              <strong>Méthode de paiement :</strong>
              <div class="mt-1">{{ ucfirst($passport->payment_method) }}</div>
            </div>
          @endif
        </div>
      </div>

      <!-- Informations système -->
      <div class="card">
        <h5 class="card-header">
          <i class="mdi mdi-information-outline text-secondary me-2"></i>
          Informations Système
        </h5>
        <div class="card-body">
          <div class="mb-2">
            <strong>Créé le :</strong>
            <div class="mt-1">{{ $passport->created_at->format('d/m/Y à H:i') }}</div>
          </div>
          <div class="mb-2">
            <strong>Modifié le :</strong>
            <div class="mt-1">{{ $passport->updated_at->format('d/m/Y à H:i') }}</div>
          </div>
          @if($passport->createdBy)
            <div class="mb-2">
              <strong>Créé par :</strong>
              <div class="mt-1">{{ $passport->createdBy->name }}</div>
            </div>
          @endif
          @if($passport->user)
            <div class="mb-2">
              <strong>Assigné à :</strong>
              <div class="mt-1">{{ $passport->user->name }}</div>
            </div>
          @endif
          <div class="mb-2">
            <strong>Poste consulaire :</strong>
            <div class="mt-1">{{ $passport->consularPost->name ?? 'Non défini' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals pour les actions (identiques à ceux de l'index) -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Approuver la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="approveForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes d'approbation</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Approuver</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Rejeter la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="rejectForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Motif de rejet <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" rows="3" placeholder="Motif obligatoire..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">Rejeter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Marquer comme imprimé</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="printForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes d'impression</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-info">Marquer imprimé</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="collectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Marquer comme récupéré</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="collectForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes de récupération</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Marquer récupéré</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let currentPassportId = {{ $passport->id }};

function approvePassport(id) {
  $('#approveModal').modal('show');
}

function rejectPassport(id) {
  $('#rejectModal').modal('show');
}

function printPassport(id) {
  $('#printModal').modal('show');
}

function collectPassport(id) {
  $('#collectModal').modal('show');
}

// Gestion des formulaires AJAX (identique à l'index)
$('#approveForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('approve', $(this).serialize());
});

$('#rejectForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('reject', $(this).serialize());
});

$('#printForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('print', $(this).serialize());
});

$('#collectForm').on('submit', function(e) {
  e.preventDefault();
  submitAction('collect', $(this).serialize());
});

function submitAction(action, data) {
  $.ajax({
    url: `/passports/${currentPassportId}/${action}`,
    method: 'POST',
    data: data + '&_token={{ csrf_token() }}',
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
}
</script>

<style>
.timeline {
  position: relative;
  padding-left: 30px;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 15px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e9ecef;
}

.timeline-item {
  position: relative;
  margin-bottom: 20px;
}

.timeline-marker {
  position: absolute;
  left: -37px;
  top: 5px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  border: 2px solid #fff;
  box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-item.active .timeline-marker {
  box-shadow: 0 0 0 2px #007bff;
}

.timeline-item.completed .timeline-marker {
  box-shadow: 0 0 0 2px #28a745;
}
</style>
@endpush
