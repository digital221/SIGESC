@extends('layouts/contentNavbarLayout')

@section('title', __('Légalisations par Type'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête avec Filtres -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            <i class="bx bx-category me-2"></i>{{ __('Légalisations par Type') }}
          </h5>
          <small class="text-muted">{{ __('Filtrage et analyse par type de légalisation') }}</small>
        </div>
        <div class="d-flex gap-2">
          @can('legalization.create')
          <a href="{{ route('legalizations.create') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus me-1"></i>{{ __('Nouvelle Légalisation') }}
          </a>
          @endcan
          <a href="{{ route('legalizations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Vue Générale') }}
          </a>
        </div>
      </div>
    </div>

    <!-- Statistiques par Type -->
    <div class="row mb-4">
      @php
        $typeStats = [
          'birth_certificate' => ['icon' => 'bx-user', 'color' => 'primary', 'label' => 'Actes de Naissance'],
          'marriage_certificate' => ['icon' => 'bx-heart', 'color' => 'success', 'label' => 'Actes de Mariage'],
          'death_certificate' => ['icon' => 'bx-cross', 'color' => 'dark', 'label' => 'Actes de Décès'],
          'diploma' => ['icon' => 'bx-book', 'color' => 'info', 'label' => 'Diplômes'],
          'power_of_attorney' => ['icon' => 'bx-file-blank', 'color' => 'warning', 'label' => 'Procurations'],
          'commercial_document' => ['icon' => 'bx-briefcase', 'color' => 'secondary', 'label' => 'Documents Commerciaux'],
          'other' => ['icon' => 'bx-dots-horizontal-rounded', 'color' => 'light', 'label' => 'Autres']
        ];
      @endphp

      @foreach($typeStats as $type => $config)
      @php
        $count = $legalizations->where('legalization_type', $type)->count();
        $percentage = $legalizations->count() > 0 ? round(($count / $legalizations->count()) * 100, 1) : 0;
      @endphp
      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="avatar avatar-md mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-{{ $config['color'] }}">
                <i class="bx {{ $config['icon'] }} bx-sm"></i>
              </span>
            </div>
            <span class="d-block mb-1 text-nowrap">{{ __($config['label']) }}</span>
            <h3 class="card-title mb-1">{{ $count }}</h3>
            <small class="text-{{ $config['color'] }}">{{ $percentage }}%</small>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Filtres Avancés -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">
          <i class="bx bx-filter-alt me-2"></i>{{ __('Filtres Avancés') }}
        </h6>
      </div>
      <div class="card-body">
        <form id="filterForm" class="row g-3">
          <div class="col-md-3">
            <label class="form-label" for="filter_type">{{ __('Type de Légalisation') }}</label>
            <select class="form-select select2" id="filter_type" name="type">
              <option value="">{{ __('Tous les types') }}</option>
              <option value="birth_certificate" {{ request('type') == 'birth_certificate' ? 'selected' : '' }}>{{ __('Acte de Naissance') }}</option>
              <option value="marriage_certificate" {{ request('type') == 'marriage_certificate' ? 'selected' : '' }}>{{ __('Acte de Mariage') }}</option>
              <option value="death_certificate" {{ request('type') == 'death_certificate' ? 'selected' : '' }}>{{ __('Acte de Décès') }}</option>
              <option value="diploma" {{ request('type') == 'diploma' ? 'selected' : '' }}>{{ __('Diplôme') }}</option>
              <option value="power_of_attorney" {{ request('type') == 'power_of_attorney' ? 'selected' : '' }}>{{ __('Procuration') }}</option>
              <option value="commercial_document" {{ request('type') == 'commercial_document' ? 'selected' : '' }}>{{ __('Document Commercial') }}</option>
              <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>{{ __('Autre') }}</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="filter_category">{{ __('Catégorie') }}</label>
            <select class="form-select select2" id="filter_category" name="category">
              <option value="">{{ __('Toutes les catégories') }}</option>
              <option value="civil_status" {{ request('category') == 'civil_status' ? 'selected' : '' }}>{{ __('État Civil') }}</option>
              <option value="educational" {{ request('category') == 'educational' ? 'selected' : '' }}>{{ __('Éducation') }}</option>
              <option value="legal" {{ request('category') == 'legal' ? 'selected' : '' }}>{{ __('Juridique') }}</option>
              <option value="commercial" {{ request('category') == 'commercial' ? 'selected' : '' }}>{{ __('Commercial') }}</option>
              <option value="medical" {{ request('category') == 'medical' ? 'selected' : '' }}>{{ __('Médical') }}</option>
              <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>{{ __('Autre') }}</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="filter_status">{{ __('Statut') }}</label>
            <select class="form-select select2" id="filter_status" name="status">
              <option value="">{{ __('Tous les statuts') }}</option>
              <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>{{ __('Brouillon') }}</option>
              <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>{{ __('Soumis') }}</option>
              <option value="document_received" {{ request('status') == 'document_received' ? 'selected' : '' }}>{{ __('Document Reçu') }}</option>
              <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>{{ __('En Examen') }}</option>
              <option value="translation_in_progress" {{ request('status') == 'translation_in_progress' ? 'selected' : '' }}>{{ __('En Traduction') }}</option>
              <option value="ready_for_legalization" {{ request('status') == 'ready_for_legalization' ? 'selected' : '' }}>{{ __('Prêt pour Légalisation') }}</option>
              <option value="legalized" {{ request('status') == 'legalized' ? 'selected' : '' }}>{{ __('Légalisé') }}</option>
              <option value="ready_for_collection" {{ request('status') == 'ready_for_collection' ? 'selected' : '' }}>{{ __('Prêt pour Collecte') }}</option>
              <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('Finalisé') }}</option>
              <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('Rejeté') }}</option>
              <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('Annulé') }}</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="filter_search">{{ __('Recherche') }}</label>
            <input type="text" class="form-control" id="filter_search" name="search" placeholder="{{ __('Numéro, nom, email...') }}" value="{{ request('search') }}">
          </div>
          <div class="col-12">
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bx bx-search me-1"></i>{{ __('Filtrer') }}
              </button>
              <a href="{{ route('legalizations.by-type') }}" class="btn btn-outline-secondary">
                <i class="bx bx-refresh me-1"></i>{{ __('Réinitialiser') }}
              </a>
              <button type="button" class="btn btn-outline-info" onclick="exportData()">
                <i class="bx bx-download me-1"></i>{{ __('Exporter') }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Tableau des Légalisations -->
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
          <i class="bx bx-list-ul me-2"></i>{{ __('Liste des Légalisations') }}
          <span class="badge bg-primary ms-2">{{ $legalizations->total() }}</span>
        </h6>
        <div class="d-flex gap-2">
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="selectAll()">
              <i class="bx bx-check-square me-1"></i>{{ __('Tout Sélectionner') }}
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="deselectAll()">
              <i class="bx bx-square me-1"></i>{{ __('Désélectionner') }}
            </button>
          </div>
        </div>
      </div>
      <div class="card-datatable table-responsive">
        <table class="datatables-legalizations table table-hover" id="legalizationsTable">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAllCheckbox" class="form-check-input"></th>
              <th>{{ __('N° Demande') }}</th>
              <th>{{ __('Type') }}</th>
              <th>{{ __('Catégorie') }}</th>
              <th>{{ __('Demandeur') }}</th>
              <th>{{ __('Destination') }}</th>
              <th>{{ __('Statut') }}</th>
              <th>{{ __('Montant') }}</th>
              <th>{{ __('Urgence') }}</th>
              <th>{{ __('Date Création') }}</th>
              <th>{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse($legalizations as $legalization)
            <tr>
              <td>
                <input type="checkbox" class="form-check-input row-checkbox" value="{{ $legalization->id }}">
              </td>
              <td>
                <a href="{{ route('legalizations.show', $legalization) }}" class="text-decoration-none">
                  <strong>{{ $legalization->application_number }}</strong>
                </a>
              </td>
              <td>
                <span class="badge bg-info">
                  {{ $legalization->legalization_type_display }}
                </span>
              </td>
              <td>
                <span class="badge bg-secondary">
                  {{ $legalization->document_category_display }}
                </span>
              </td>
              <td>
                <div>
                  <strong>{{ $legalization->applicant_name ?: __('Non renseigné') }}</strong>
                  @if($legalization->applicant_email)
                  <br><small class="text-muted">{{ $legalization->applicant_email }}</small>
                  @endif
                </div>
              </td>
              <td>{{ $legalization->destination_country ?: __('Non renseigné') }}</td>
              <td>
                <span class="badge bg-{{ $legalization->status_color }}">
                  {{ $legalization->status_display }}
                </span>
              </td>
              <td>
                <strong>{{ number_format($legalization->total_amount, 2) }}€</strong>
                @if($legalization->payment_status == 'paid')
                <i class="bx bx-check-circle text-success ms-1" title="{{ __('Payé') }}"></i>
                @endif
              </td>
              <td>
                @if($legalization->is_urgent)
                <span class="badge bg-danger">
                  <i class="bx bx-time me-1"></i>{{ __('URGENT') }}
                </span>
                @else
                <span class="text-muted">{{ __('Normal') }}</span>
                @endif
              </td>
              <td>{{ $legalization->created_at->format('d/m/Y H:i') }}</td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('legalizations.show', $legalization) }}">
                      <i class="bx bx-show me-2"></i>{{ __('Voir Détails') }}
                    </a>
                    @can('legalization.edit')
                    <a class="dropdown-item" href="{{ route('legalizations.edit', $legalization) }}">
                      <i class="bx bx-edit-alt me-2"></i>{{ __('Modifier') }}
                    </a>
                    @endcan
                    
                    @if(!in_array($legalization->status, ['completed', 'cancelled', 'rejected']))
                    <div class="dropdown-divider"></div>
                    
                    @if($legalization->status == 'submitted' && auth()->user()->can('legalization.receive'))
                    <a class="dropdown-item text-info" href="#" onclick="receiveDocument({{ $legalization->id }})">
                      <i class="bx bx-download me-2"></i>{{ __('Recevoir Document') }}
                    </a>
                    @endif

                    @if($legalization->status == 'document_received' && auth()->user()->can('legalization.review'))
                    <a class="dropdown-item text-primary" href="#" onclick="startReview({{ $legalization->id }})">
                      <i class="bx bx-search-alt me-2"></i>{{ __('Commencer Examen') }}
                    </a>
                    @endif

                    @if($legalization->status == 'ready_for_legalization' && auth()->user()->can('legalization.legalize'))
                    <a class="dropdown-item text-success" href="#" onclick="legalize({{ $legalization->id }})">
                      <i class="bx bx-check-circle me-2"></i>{{ __('Légaliser') }}
                    </a>
                    @endif

                    @if(in_array($legalization->status, ['submitted', 'document_received', 'under_review']) && auth()->user()->can('legalization.reject'))
                    <a class="dropdown-item text-danger" href="#" onclick="reject({{ $legalization->id }})">
                      <i class="bx bx-x-circle me-2"></i>{{ __('Rejeter') }}
                    </a>
                    @endif
                    @endif
                  </div>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="11" class="text-center py-4">
                <div class="empty-state">
                  <i class="bx bx-search bx-lg text-muted mb-3"></i>
                  <h6 class="text-muted">{{ __('Aucune légalisation trouvée') }}</h6>
                  <p class="text-muted">{{ __('Essayez de modifier vos critères de recherche') }}</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      @if($legalizations->hasPages())
      <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
          <div class="text-muted">
            {{ __('Affichage de') }} {{ $legalizations->firstItem() }} {{ __('à') }} {{ $legalizations->lastItem() }} 
            {{ __('sur') }} {{ $legalizations->total() }} {{ __('résultats') }}
          </div>
          {{ $legalizations->appends(request()->query())->links() }}
        </div>
      </div>
      @endif
    </div>
  </div>
</div>

<!-- Modals pour Actions Workflow -->
@include('legalizations.partials.modals')
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser Select2
    if (document.querySelector('.select2')) {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    }

    // Initialiser DataTables
    if (document.getElementById('legalizationsTable')) {
        $('#legalizationsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[9, 'desc']], // Trier par date de création
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
            },
            columnDefs: [
                { orderable: false, targets: [0, 10] }, // Désactiver le tri sur checkbox et actions
                { searchable: false, targets: [0, 10] }
            ],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        });
    }

    // Gestion de la sélection multiple
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            rowCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }

    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
            selectAllCheckbox.checked = checkedCount === rowCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < rowCheckboxes.length;
        });
    });
});

// Fonctions pour la sélection
function selectAll() {
    document.querySelectorAll('.row-checkbox').forEach(checkbox => {
        checkbox.checked = true;
    });
    document.getElementById('selectAllCheckbox').checked = true;
}

function deselectAll() {
    document.querySelectorAll('.row-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('selectAllCheckbox').checked = false;
    document.getElementById('selectAllCheckbox').indeterminate = false;
}

// Fonction d'export
function exportData() {
    const selectedIds = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        Swal.fire({
            title: '{{ __("Aucune sélection") }}',
            text: '{{ __("Veuillez sélectionner au moins une légalisation à exporter") }}',
            icon: 'warning',
            confirmButtonText: '{{ __("OK") }}'
        });
        return;
    }

    // Créer un formulaire pour l'export
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("legalizations.export") }}';
    
    // Ajouter le token CSRF
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);

    // Ajouter les IDs sélectionnés
    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

// Fonctions pour les actions workflow (reprises de show.blade.php)
function receiveDocument(id) {
    Swal.fire({
        title: '{{ __("Recevoir le Document") }}',
        text: '{{ __("Confirmez-vous la réception du document ?") }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '{{ __("Oui, recevoir") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/receive-document`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function startReview(id) {
    Swal.fire({
        title: '{{ __("Commencer l\'Examen") }}',
        input: 'textarea',
        inputLabel: '{{ __("Notes d\'examen (optionnel)") }}',
        inputPlaceholder: '{{ __("Ajoutez vos observations...") }}',
        showCancelButton: true,
        confirmButtonText: '{{ __("Commencer") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#007bff'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/start-review`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    notes: result.value || ''
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function legalize(id) {
    Swal.fire({
        title: '{{ __("Légaliser le Document") }}',
        text: '{{ __("Confirmez-vous la légalisation de ce document ?") }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '{{ __("Oui, légaliser") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/legalize`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}

function reject(id) {
    Swal.fire({
        title: '{{ __("Rejeter la Demande") }}',
        input: 'textarea',
        inputLabel: '{{ __("Motif du rejet") }}',
        inputPlaceholder: '{{ __("Expliquez pourquoi cette demande est rejetée...") }}',
        inputValidator: (value) => {
            if (!value) {
                return '{{ __("Le motif du rejet est obligatoire") }}';
            }
        },
        showCancelButton: true,
        confirmButtonText: '{{ __("Rejeter") }}',
        cancelButtonText: '{{ __("Annuler") }}',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/legalizations/${id}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reason: result.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('{{ __("Erreur") }}', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('{{ __("Erreur") }}', '{{ __("Une erreur est survenue") }}', 'error');
            });
        }
    });
}
</script>
@endsection
