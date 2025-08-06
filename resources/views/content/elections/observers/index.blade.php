@extends('layouts/contentLayoutMaster')

@section('title', 'Observateurs Électoraux - Élections SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('content')
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Observateurs</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['total'] ?? 0 }}</h4>
              <small class="text-info">(+5 cette semaine)</small>
            </div>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="mdi mdi-account-eye-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Accrédités</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['accredited'] ?? 0 }}</h4>
              <small class="text-success">({{ $stats['accreditation_rate'] ?? 0 }}%)</small>
            </div>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="mdi mdi-check-circle-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>En Attente</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['pending'] ?? 0 }}</h4>
              <small class="text-warning">(À traiter)</small>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="mdi mdi-clock-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Organisations</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $stats['organizations'] ?? 0 }}</h4>
              <small class="text-info">partenaires</small>
            </div>
          </div>
          <span class="badge bg-label-info rounded p-2">
            <i class="mdi mdi-domain mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Header avec actions -->
<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title mb-3">
      <i class="mdi mdi-account-eye-outline me-2"></i>Gestion des Observateurs Électoraux
    </h5>
    <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
      <div class="col-md-3">
        <select id="ObserverStatus" class="form-select">
          <option value="">Tous les statuts</option>
          <option value="pending">En attente</option>
          <option value="accredited">Accrédité</option>
          <option value="rejected">Rejeté</option>
          <option value="suspended">Suspendu</option>
        </select>
      </div>
      <div class="col-md-3">
        <select id="ObserverType" class="form-select">
          <option value="">Tous les types</option>
          <option value="international">International</option>
          <option value="national">National</option>
          <option value="local">Local</option>
          <option value="media">Média</option>
        </select>
      </div>
      <div class="col-md-3">
        <select id="ObserverOrganization" class="form-select">
          <option value="">Toutes organisations</option>
          @foreach($organizations ?? [] as $org)
            <option value="{{ $org }}">{{ $org }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addObserverModal">
            <i class="mdi mdi-plus me-1"></i>Nouvel Observateur
          </button>
          <button type="button" class="btn btn-label-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="mdi mdi-export me-1"></i>Actions
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="bulkAccreditation()">
              <i class="mdi mdi-check-all me-2"></i>Accréditation en masse</a></li>
            <li><a class="dropdown-item" href="#" onclick="generateBadges()">
              <i class="mdi mdi-card-account-details me-2"></i>Générer badges</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('observers.export', ['format' => 'excel']) }}">
              <i class="mdi mdi-file-excel me-2"></i>Exporter Excel</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="card-datatable table-responsive">
    <table class="datatables-observers table border-top">
      <thead>
        <tr>
          <th>Photo</th>
          <th>Nom Complet</th>
          <th>Organisation</th>
          <th>Type</th>
          <th>Contact</th>
          <th>Statut</th>
          <th>Accréditation</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Modal Nouvel Observateur -->
<div class="modal fade" id="addObserverModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-account-eye-outline me-2"></i>Nouvel Observateur Électoral
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="addObserverForm" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Prénom <span class="text-danger">*</span></label>
              <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nom <span class="text-danger">*</span></label>
              <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Téléphone <span class="text-danger">*</span></label>
              <input type="tel" name="phone" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Organisation <span class="text-danger">*</span></label>
              <input type="text" name="organization" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Type d'Observateur <span class="text-danger">*</span></label>
              <select name="type" class="form-select" required>
                <option value="">Sélectionner</option>
                <option value="international">International</option>
                <option value="national">National</option>
                <option value="local">Local</option>
                <option value="media">Média</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nationalité</label>
              <input type="text" name="nationality" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Numéro de Passeport/CNI</label>
              <input type="text" name="document_number" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Adresse Complète</label>
              <textarea name="address" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Photo d'Identité</label>
              <input type="file" name="photo" class="form-control" accept="image/*">
              <div class="form-text">Format JPG/PNG, max 2MB</div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Lettre d'Accréditation</label>
              <input type="file" name="accreditation_letter" class="form-control" accept=".pdf,.doc,.docx">
              <div class="form-text">Format PDF/DOC, max 5MB</div>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Zones d'Observation Souhaitées</label>
              <select name="observation_areas[]" class="form-select select2" multiple>
                @foreach($votingStations ?? [] as $station)
                  <option value="{{ $station->id }}">{{ $station->code }} - {{ $station->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Expérience et Qualifications</label>
              <textarea name="experience" class="form-control" rows="3" placeholder="Décrivez l'expérience de l'observateur en matière d'observation électorale..."></textarea>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Commentaires/Notes</label>
              <textarea name="notes" class="form-control" rows="2" placeholder="Notes additionnelles..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save me-1"></i>Enregistrer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Accréditation -->
<div class="modal fade" id="accreditationModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Accréditation Observateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="accreditationForm">
        <div class="modal-body">
          <input type="hidden" id="observer_id" name="observer_id">
          <div class="mb-3">
            <label class="form-label">Décision d'Accréditation</label>
            <select name="status" class="form-select" required>
              <option value="">Sélectionner</option>
              <option value="accredited">Approuver</option>
              <option value="rejected">Rejeter</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Commentaires</label>
            <textarea name="comments" class="form-control" rows="3"></textarea>
          </div>
          <div class="mb-3" id="accreditationDetails" style="display: none;">
            <label class="form-label">Numéro d'Accréditation</label>
            <input type="text" name="accreditation_number" class="form-control" placeholder="AUTO-GÉNÉRÉ">
            <div class="form-text">Laissez vide pour génération automatique</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Confirmer</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script>
$(function () {
  'use strict';

  var dt_observers = $('.datatables-observers').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('observers.index') }}",
      data: function (d) {
        d.status = $('#ObserverStatus').val();
        d.type = $('#ObserverType').val();
        d.organization = $('#ObserverOrganization').val();
      }
    },
    columns: [
      { data: 'photo' },
      { data: 'full_name' },
      { data: 'organization' },
      { data: 'type' },
      { data: 'contact' },
      { data: 'status' },
      { data: 'accreditation' },
      { data: 'actions' }
    ],
    columnDefs: [
      {
        targets: 0,
        render: function (data, type, full) {
          if (data) {
            return '<div class="avatar avatar-sm me-3">' +
              '<img src="' + data + '" alt="Avatar" class="rounded-circle">' +
              '</div>';
          }
          return '<div class="avatar avatar-sm me-3">' +
            '<span class="avatar-initial rounded-circle bg-label-primary">' + 
            (full.first_name ? full.first_name.charAt(0) : 'O') + '</span>' +
            '</div>';
        }
      },
      {
        targets: 1,
        render: function (data, type, full) {
          return '<div class="d-flex flex-column">' +
            '<span class="fw-semibold">' + data + '</span>' +
            '<small class="text-muted">' + (full.nationality || 'Non spécifié') + '</small>' +
            '</div>';
        }
      },
      {
        targets: 3,
        render: function (data) {
          var colors = {
            'international': 'primary',
            'national': 'success',
            'local': 'info',
            'media': 'warning'
          };
          var labels = {
            'international': 'International',
            'national': 'National',
            'local': 'Local',
            'media': 'Média'
          };
          return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + 
                 (labels[data] || data) + '</span>';
        }
      },
      {
        targets: 4,
        render: function (data, type, full) {
          return '<div class="d-flex flex-column">' +
            '<span class="fw-semibold">' + (full.email || '') + '</span>' +
            '<small class="text-muted">' + (full.phone || '') + '</small>' +
            '</div>';
        }
      },
      {
        targets: 5,
        render: function (data) {
          var colors = {
            'pending': 'warning',
            'accredited': 'success',
            'rejected': 'danger',
            'suspended': 'secondary'
          };
          var labels = {
            'pending': 'En attente',
            'accredited': 'Accrédité',
            'rejected': 'Rejeté',
            'suspended': 'Suspendu'
          };
          return '<span class="badge bg-label-' + (colors[data] || 'secondary') + '">' + 
                 (labels[data] || data) + '</span>';
        }
      },
      {
        targets: 6,
        render: function (data, type, full) {
          if (full.status === 'accredited' && data) {
            return '<div class="d-flex flex-column">' +
              '<span class="badge bg-success mb-1">' + data + '</span>' +
              '<button class="btn btn-xs btn-outline-primary" onclick="generateBadge(' + full.id + ')">' +
              '<i class="mdi mdi-card-account-details me-1"></i>Badge' +
              '</button>' +
              '</div>';
          }
          return '<span class="text-muted">Non applicable</span>';
        }
      },
      {
        targets: -1,
        searchable: false,
        orderable: false,
        render: function (data, type, full) {
          var actions = '<div class="dropdown">' +
            '<button class="btn btn-sm btn-icon btn-secondary" data-bs-toggle="dropdown">' +
            '<i class="mdi mdi-dots-vertical"></i>' +
            '</button>' +
            '<ul class="dropdown-menu dropdown-menu-end">' +
            '<li><a class="dropdown-item" href="#" onclick="viewObserver(' + full.id + ')">Voir détails</a></li>';
          
          if (full.status === 'pending') {
            actions += '<li><a class="dropdown-item" href="#" onclick="processAccreditation(' + full.id + ')">Traiter accréditation</a></li>';
          }
          
          if (full.status === 'accredited') {
            actions += '<li><a class="dropdown-item" href="#" onclick="generateBadge(' + full.id + ')">Générer badge</a></li>' +
              '<li><a class="dropdown-item" href="#" onclick="suspendObserver(' + full.id + ')">Suspendre</a></li>';
          }
          
          actions += '<li><hr class="dropdown-divider"></li>' +
            '<li><a class="dropdown-item" href="#" onclick="editObserver(' + full.id + ')">Modifier</a></li>' +
            '<li><a class="dropdown-item text-danger" href="#" onclick="deleteObserver(' + full.id + ')">Supprimer</a></li>' +
            '</ul>' +
            '</div>';
          
          return actions;
        }
      }
    ],
    order: [[1, 'asc']],
    language: {
      search: '',
      searchPlaceholder: 'Rechercher...'
    }
  });

  // Initialize Select2
  $('.select2').select2({
    placeholder: 'Sélectionner',
    allowClear: true
  });

  // Filtres
  $('#ObserverStatus, #ObserverType, #ObserverOrganization').on('change', function () {
    dt_observers.draw();
  });

  // Form submission
  $('#addObserverForm').on('submit', function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    $.ajax({
      url: "{{ route('observers.store') }}",
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        $('#addObserverModal').modal('hide');
        dt_observers.ajax.reload();
        
        Swal.fire({
          icon: 'success',
          title: 'Succès!',
          text: 'Observateur ajouté avec succès'
        });
        
        $('#addObserverForm')[0].reset();
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Erreur!',
          text: 'Une erreur est survenue'
        });
      }
    });
  });

  // Accréditation form
  $('#accreditationForm').on('submit', function(e) {
    e.preventDefault();
    
    var observerId = $('#observer_id').val();
    
    $.ajax({
      url: "{{ route('observers.accredit', '') }}/" + observerId,
      method: 'POST',
      data: $(this).serialize(),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        $('#accreditationModal').modal('hide');
        dt_observers.ajax.reload();
        
        Swal.fire({
          icon: 'success',
          title: 'Succès!',
          text: 'Accréditation traitée avec succès'
        });
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Erreur!',
          text: 'Une erreur est survenue'
        });
      }
    });
  });

  // Show/hide accreditation details
  $('select[name="status"]').on('change', function() {
    if ($(this).val() === 'accredited') {
      $('#accreditationDetails').show();
    } else {
      $('#accreditationDetails').hide();
    }
  });
});

// Global functions
function processAccreditation(observerId) {
  $('#observer_id').val(observerId);
  $('#accreditationModal').modal('show');
}

function generateBadge(observerId) {
  window.open("{{ route('observers.badge', '') }}/" + observerId, '_blank');
}

function viewObserver(observerId) {
  window.location.href = "{{ route('observers.show', '') }}/" + observerId;
}

function editObserver(observerId) {
  // Implement edit functionality
  console.log('Edit observer:', observerId);
}

function suspendObserver(observerId) {
  Swal.fire({
    title: 'Confirmer la suspension',
    text: 'Êtes-vous sûr de vouloir suspendre cet observateur?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, suspendre',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      // Implement suspend functionality
      console.log('Suspend observer:', observerId);
    }
  });
}

function deleteObserver(observerId) {
  Swal.fire({
    title: 'Confirmer la suppression',
    text: 'Cette action est irréversible!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    confirmButtonClass: 'btn btn-danger'
  }).then((result) => {
    if (result.isConfirmed) {
      // Implement delete functionality
      console.log('Delete observer:', observerId);
    }
  });
}

function bulkAccreditation() {
  // Implement bulk accreditation
  console.log('Bulk accreditation');
}

function generateBadges() {
  // Implement bulk badge generation
  console.log('Generate badges');
}
</script>
@endsection
