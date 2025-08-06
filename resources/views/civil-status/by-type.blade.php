@extends('layouts/contentNavbarLayout')

@section('title', ucfirst($type) . ' - État Civil')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">
              @switch($type)
                @case('birth')
                  <i class="bx bx-baby-carriage me-2"></i>
                  Déclarations de naissance
                  @break
                @case('marriage')
                  <i class="bx bx-heart me-2"></i>
                  Actes de mariage
                  @break
                @case('death')
                  <i class="bx bx-cross me-2"></i>
                  Actes de décès
                  @break
                @case('transcription')
                  <i class="bx bx-transfer me-2"></i>
                  Transcriptions d'actes
                  @break
                @default
                  <i class="bx bx-file-blank me-2"></i>
                  {{ ucfirst($type) }}
              @endswitch
            </h5>
            <small class="text-muted">{{ $records->total() }} enregistrement(s) trouvé(s)</small>
          </div>
          <div class="d-flex gap-2">
            @php
              $createRoutes = [
                'birth' => 'civil-status.births.create',
                'marriage' => 'civil-status.marriages.create',
                'death' => 'civil-status.deaths.create',
                'recognition' => 'civil-status.recognitions.create',
                'correction' => 'civil-status.corrections.create',
                'late_declaration' => 'civil-status.late-declarations.create',
                'transcription' => 'civil-status.transcriptions.create',
                'extract' => 'civil-status.extracts.create'
              ];
              $labels = [
                'birth' => 'naissance',
                'marriage' => 'mariage',
                'death' => 'décès',
                'recognition' => 'reconnaissance',
                'correction' => 'rectification',
                'late_declaration' => 'déclaration tardive',
                'transcription' => 'transcription',
                'extract' => 'extrait'
              ];
            @endphp
            <a href="{{ route($createRoutes[$type] ?? 'civil-status.births.create') }}" class="btn btn-primary">
              <i class="bx bx-plus me-1"></i>
              Nouveau(elle) {{ $labels[$type] ?? $type }}
            </a>
            <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary">
              <i class="bx bx-arrow-back me-1"></i>
              Tous les types
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filtres et recherche -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('civil-status.' . $type . 's.index') }}" class="row g-3">
        <div class="col-md-4">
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
        <div class="col-md-6">
          <label class="form-label">Recherche</label>
          <input type="text" name="search" class="form-control" placeholder="Numéro, nom du demandeur..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" class="btn btn-primary me-2">
            <i class="bx bx-search me-1"></i>
            Filtrer
          </button>
          <a href="{{ route('civil-status.' . $type . 's.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-x"></i>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Statistiques rapides -->
  <div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
      <div class="card">
        <div class="card-body p-3">
          <div class="d-flex align-items-center">
            <div class="avatar flex-shrink-0 me-3">
              <i class="bx bx-file-blank bx-sm text-primary"></i>
            </div>
            <div>
              <small class="text-muted d-block">Total</small>
              <h6 class="mb-0">{{ $records->total() }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="card">
        <div class="card-body p-3">
          <div class="d-flex align-items-center">
            <div class="avatar flex-shrink-0 me-3">
              <i class="bx bx-time-five bx-sm text-warning"></i>
            </div>
            <div>
              <small class="text-muted d-block">En attente</small>
              <h6 class="mb-0">{{ $records->where('status', 'submitted')->count() + $records->where('status', 'validated')->count() }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="card">
        <div class="card-body p-3">
          <div class="d-flex align-items-center">
            <div class="avatar flex-shrink-0 me-3">
              <i class="bx bx-check-circle bx-sm text-success"></i>
            </div>
            <div>
              <small class="text-muted d-block">Livrés</small>
              <h6 class="mb-0">{{ $records->where('status', 'delivered')->count() }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="card">
        <div class="card-body p-3">
          <div class="d-flex align-items-center">
            <div class="avatar flex-shrink-0 me-3">
              <i class="bx bx-calendar bx-sm text-info"></i>
            </div>
            <div>
              <small class="text-muted d-block">Ce mois</small>
              <h6 class="mb-0">{{ $records->where('created_at', '>=', now()->startOfMonth())->count() }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Liste des enregistrements -->
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">
        @switch($type)
          @case('birth')
            Déclarations de naissance
            @break
          @case('marriage')
            Actes de mariage
            @break
          @case('death')
            Actes de décès
            @break
          @case('transcription')
            Transcriptions d'actes
            @break
        @endswitch
      </h5>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" onclick="exportData()">
          <i class="bx bx-export me-1"></i>
          Exporter
        </button>
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Numéro</th>
            <th>
              @switch($type)
                @case('birth')
                  Enfant
                  @break
                @case('marriage')
                  Époux/Épouse
                  @break
                @case('death')
                  Défunt
                  @break
                @case('transcription')
                  Type d'acte
                  @break
                @default
                  Détails
              @endswitch
            </th>
            <th>Demandeur</th>
            <th>Date événement</th>
            <th>Statut</th>
            <th>Créé le</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($records as $record)
          <tr>
            <td>
              <strong>{{ $record->record_number }}</strong>
              @if($record->consular_card_number)
                <br><small class="text-muted">{{ $record->consular_card_number }}</small>
              @endif
            </td>
            <td>
              @switch($type)
                @case('birth')
                  @if(isset($record->record_details['child_first_name']))
                    <strong>{{ $record->record_details['child_first_name'] }} {{ $record->record_details['child_last_name'] ?? '' }}</strong>
                    @if(isset($record->record_details['child_gender']))
                      <br><small class="text-muted">{{ $record->record_details['child_gender'] === 'M' ? 'Masculin' : 'Féminin' }}</small>
                    @endif
                  @else
                    <span class="text-muted">Non renseigné</span>
                  @endif
                  @break
                @case('marriage')
                  @if(isset($record->record_details['husband_name']) || isset($record->record_details['wife_name']))
                    <div class="d-flex flex-column">
                      @if(isset($record->record_details['husband_name']))
                        <small><strong>Époux:</strong> {{ $record->record_details['husband_name'] }}</small>
                      @endif
                      @if(isset($record->record_details['wife_name']))
                        <small><strong>Épouse:</strong> {{ $record->record_details['wife_name'] }}</small>
                      @endif
                    </div>
                  @else
                    <span class="text-muted">Non renseigné</span>
                  @endif
                  @break
                @case('death')
                  @if(isset($record->record_details['deceased_name']))
                    <strong>{{ $record->record_details['deceased_name'] }}</strong>
                    @if(isset($record->record_details['cause_of_death']))
                      <br><small class="text-muted">{{ $record->record_details['cause_of_death'] }}</small>
                    @endif
                  @else
                    <span class="text-muted">Non renseigné</span>
                  @endif
                  @break
                @case('transcription')
                  @if(isset($record->record_details['original_type']))
                    <span class="badge bg-label-info">
                      @switch($record->record_details['original_type'])
                        @case('birth')
                          Naissance
                          @break
                        @case('marriage')
                          Mariage
                          @break
                        @case('death')
                          Décès
                          @break
                        @default
                          {{ ucfirst($record->record_details['original_type']) }}
                      @endswitch
                    </span>
                    @if(isset($record->record_details['origin_country']))
                      <br><small class="text-muted">{{ $record->record_details['origin_country'] }}</small>
                    @endif
                  @else
                    <span class="text-muted">Non renseigné</span>
                  @endif
                  @break
              @endswitch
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
                <span>{{ $record->event_date->format('d/m/Y') }}</span>
                <small class="text-muted">{{ $record->event_place }}</small>
              </div>
            </td>
            <td>
              <span class="badge bg-label-{{ $record->status_color }}">{{ $record->status_display }}</span>
            </td>
            <td>{{ $record->created_at->format('d/m/Y') }}</td>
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
                @switch($type)
                  @case('birth')
                    <i class="bx bx-baby-carriage bx-lg text-muted mb-2"></i>
                    <span class="text-muted">Aucune déclaration de naissance trouvée</span>
                    @break
                  @case('marriage')
                    <i class="bx bx-heart bx-lg text-muted mb-2"></i>
                    <span class="text-muted">Aucun acte de mariage trouvé</span>
                    @break
                  @case('death')
                    <i class="bx bx-cross bx-lg text-muted mb-2"></i>
                    <span class="text-muted">Aucun acte de décès trouvé</span>
                    @break
                  @case('transcription')
                    <i class="bx bx-transfer bx-lg text-muted mb-2"></i>
                    <span class="text-muted">Aucune transcription trouvée</span>
                    @break
                @endswitch
                <a href="{{ route($createRoutes[$type] ?? 'civil-status.births.create') }}" class="btn btn-sm btn-primary mt-2">
                  Créer le premier enregistrement
                </a>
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

function exportData() {
  // Placeholder pour l'export - à implémenter selon les besoins
  alert('Fonctionnalité d\'export en cours de développement');
}
</script>
@endsection
