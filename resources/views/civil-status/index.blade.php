@extends('layouts/contentNavbarLayout')

@section('title', 'État Civil - SIGESC')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">
            <i class="bx bx-file-blank me-2"></i>
            État Civil - Tous les enregistrements
          </h5>
          <div>
            <div class="dropdown">
              <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bx bx-plus me-1"></i>
                Nouvel enregistrement
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('civil-status.births.create') }}"><i class="mdi mdi-baby-face-outline me-1"></i>Naissance</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.marriages.create') }}"><i class="mdi mdi-heart-outline me-1"></i>Mariage</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.deaths.create') }}"><i class="mdi mdi-flower-outline me-1"></i>Décès</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.recognitions.create') }}"><i class="mdi mdi-account-child-outline me-1"></i>Reconnaissance</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.corrections.create') }}"><i class="mdi mdi-pencil-outline me-1"></i>Rectification</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.late-declarations.create') }}"><i class="mdi mdi-clock-alert-outline me-1"></i>Déclaration tardive</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.transcriptions.create') }}"><i class="mdi mdi-file-replace-outline me-1"></i>Transcription</a></li>
                <li><a class="dropdown-item" href="{{ route('civil-status.extracts.create') }}"><i class="mdi mdi-file-copy-outline me-1"></i>Extrait</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistiques -->
  <div class="row mb-4">
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-file-blank bx-sm text-primary"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Total</span>
          <h3 class="card-title mb-2">{{ number_format($stats['total']) }}</h3>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-time-five bx-sm text-warning"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">En attente</span>
          <h3 class="card-title mb-2">{{ number_format($stats['pending']) }}</h3>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-baby-carriage bx-sm text-success"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Naissances</span>
          <h3 class="card-title mb-2">{{ number_format($stats['births']) }}</h3>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-heart bx-sm text-danger"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Mariages</span>
          <h3 class="card-title mb-2">{{ number_format($stats['marriages']) }}</h3>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-cross bx-sm text-secondary"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Décès</span>
          <h3 class="card-title mb-2">{{ number_format($stats['deaths']) }}</h3>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar flex-shrink-0">
              <i class="bx bx-transfer bx-sm text-info"></i>
            </div>
          </div>
          <span class="fw-semibold d-block mb-1">Transcriptions</span>
          <h3 class="card-title mb-2">{{ number_format($stats['transcriptions']) }}</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('civil-status.index') }}" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Type d'enregistrement</label>
          <select name="type" class="form-select">
            <option value="">Tous les types</option>
            <option value="birth" {{ request('type') == 'birth' ? 'selected' : '' }}>Déclarations de naissance</option>
            <option value="marriage" {{ request('type') == 'marriage' ? 'selected' : '' }}>Actes de mariage</option>
            <option value="death" {{ request('type') == 'death' ? 'selected' : '' }}>Actes de décès</option>
            <option value="transcription" {{ request('type') == 'transcription' ? 'selected' : '' }}>Transcriptions</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Statut</label>
          <select name="status" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Soumis</option>
            <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>Validé</option>
            <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Enregistré</option>
            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livré</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Recherche</label>
          <input type="text" name="search" class="form-control" placeholder="Numéro, nom du demandeur..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" class="btn btn-primary me-2">
            <i class="bx bx-search me-1"></i>
            Filtrer
          </button>
          <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-x"></i>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Liste des enregistrements -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Enregistrements d'état civil</h5>
      <small class="text-muted">{{ $records->total() }} enregistrement(s)</small>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Numéro</th>
            <th>Type</th>
            <th>Demandeur</th>
            <th>Événement</th>
            <th>Statut</th>
            <th>Date de création</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($records as $record)
          <tr>
            <td>
              <strong>{{ $record->record_number }}</strong>
              @if($record->consular_card_number)
                <br><small class="text-muted">Carte: {{ $record->consular_card_number }}</small>
              @endif
            </td>
            <td>
              <span class="badge bg-label-primary">{{ $record->type_display }}</span>
            </td>
            <td>
              <div class="d-flex flex-column">
                <strong>{{ $record->full_applicant_name }}</strong>
                @if($record->applicant_email)
                  <small class="text-muted">{{ $record->applicant_email }}</small>
                @endif
              </div>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span>{{ $record->event_place }}</span>
                <small class="text-muted">{{ $record->event_date->format('d/m/Y') }}</small>
              </div>
            </td>
            <td>
              <span class="badge bg-label-{{ $record->status_color }}">{{ $record->status_display }}</span>
            </td>
            <td>{{ $record->created_at->format('d/m/Y H:i') }}</td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('civil-status.show', $record) }}">
                    <i class="bx bx-show me-1"></i> Voir
                  </a>
                  @if($record->status === 'draft')
                    <a class="dropdown-item" href="{{ route('civil-status.edit', $record) }}">
                      <i class="bx bx-edit-alt me-1"></i> Modifier
                    </a>
                  @endif
                  @if($record->canBeValidated())
                    <a class="dropdown-item text-warning" href="#" onclick="validateRecord({{ $record->id }})">
                      <i class="bx bx-check me-1"></i> Valider
                    </a>
                  @endif
                  @if($record->status === 'validated')
                    <a class="dropdown-item text-info" href="#" onclick="registerRecord({{ $record->id }})">
                      <i class="bx bx-registered me-1"></i> Enregistrer
                    </a>
                  @endif
                  @if($record->canBeDelivered())
                    <a class="dropdown-item text-success" href="#" onclick="deliverRecord({{ $record->id }})">
                      <i class="bx bx-package me-1"></i> Livrer
                    </a>
                  @endif
                  @if($record->status === 'draft')
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#" onclick="deleteRecord({{ $record->id }})">
                      <i class="bx bx-trash me-1"></i> Supprimer
                    </a>
                  @endif
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="bx bx-file-blank bx-lg text-muted mb-2"></i>
                <span class="text-muted">Aucun enregistrement trouvé</span>
                <div class="dropdown">
                  <button class="btn btn-sm btn-primary dropdown-toggle mt-2" type="button" data-bs-toggle="dropdown">
                    Créer le premier enregistrement
                  </button>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('civil-status.births.create') }}"><i class="mdi mdi-baby-face-outline me-1"></i>Naissance</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.marriages.create') }}"><i class="mdi mdi-heart-outline me-1"></i>Mariage</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.deaths.create') }}"><i class="mdi mdi-flower-outline me-1"></i>Décès</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.recognitions.create') }}"><i class="mdi mdi-account-child-outline me-1"></i>Reconnaissance</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.corrections.create') }}"><i class="mdi mdi-pencil-outline me-1"></i>Rectification</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.late-declarations.create') }}"><i class="mdi mdi-clock-alert-outline me-1"></i>Déclaration tardive</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.transcriptions.create') }}"><i class="mdi mdi-file-replace-outline me-1"></i>Transcription</a></li>
                    <li><a class="dropdown-item" href="{{ route('civil-status.extracts.create') }}"><i class="mdi mdi-file-copy-outline me-1"></i>Extrait</a></li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    @if($records->hasPages())
    <div class="card-footer">
      {{ $records->appends(request()->query())->links() }}
    </div>
    @endif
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
let currentRecordId = null;

function validateRecord(recordId) {
  currentRecordId = recordId;
  $('#validateModal').modal('show');
}

function confirmValidation() {
  const notes = document.querySelector('#validateForm textarea[name="notes"]').value;
  
  fetch(`/civil-status/${currentRecordId}/validate`, {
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
  if (confirm('Êtes-vous sûr de vouloir enregistrer cet acte ?')) {
    fetch(`/civil-status/${recordId}/register`, {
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
  const deliveredTo = prompt('Nom de la personne qui récupère le document:');
  if (deliveredTo) {
    fetch(`/civil-status/${recordId}/deliver`, {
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

function deleteRecord(recordId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?')) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/civil-status/${recordId}`;
    
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'DELETE';
    
    const tokenInput = document.createElement('input');
    tokenInput.type = 'hidden';
    tokenInput.name = '_token';
    tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    form.appendChild(methodInput);
    form.appendChild(tokenInput);
    document.body.appendChild(form);
    form.submit();
  }
}
</script>
@endsection
