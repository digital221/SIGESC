@extends('layouts/contentLayoutMaster')

@section('title', 'Actes de Décès - État Civil')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/civil-status-deaths.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header border-bottom">
        <h5 class="card-title mb-3">
          <i class="mdi mdi-cross-outline me-2"></i>Actes de Décès
        </h5>
        <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
          <div class="col-md-4 col-12 mb-3 mb-md-0">
            <select id="death_status_filter" class="form-select text-capitalize">
              <option value="">Tous les statuts</option>
              <option value="brouillon">Brouillon</option>
              <option value="soumis">Soumis</option>
              <option value="en_examen">En examen</option>
              <option value="approuve">Approuvé</option>
              <option value="rejete">Rejeté</option>
              <option value="finalise">Finalisé</option>
            </select>
          </div>
          <div class="col-md-4 col-12 mb-3 mb-md-0">
            <select id="death_year_filter" class="form-select">
              <option value="">Toutes les années</option>
              @for($year = date('Y'); $year >= 1900; $year--)
                <option value="{{ $year }}">{{ $year }}</option>
              @endfor
            </select>
          </div>
          <div class="col-md-4 col-12">
            <div class="btn-group w-100" role="group">
              <a href="{{ route('civil-status.deaths.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus me-1"></i>Nouvel Acte
              </a>
              <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">Toggle Dropdown</span>
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="exportDeaths('excel')">
                  <i class="mdi mdi-file-excel me-1"></i>Exporter Excel
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="exportDeaths('pdf')">
                  <i class="mdi mdi-file-pdf me-1"></i>Exporter PDF
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="printDeaths()">
                  <i class="mdi mdi-printer me-1"></i>Imprimer
                </a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      
      <div class="card-datatable table-responsive">
        <table class="datatables-deaths table border-top">
          <thead>
            <tr>
              <th></th>
              <th>Référence</th>
              <th>Nom complet</th>
              <th>Date de décès</th>
              <th>Lieu de décès</th>
              <th>Cause du décès</th>
              <th>Âge au décès</th>
              <th>Statut</th>
              <th>Date création</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Les données seront chargées via AJAX -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal de détails rapides -->
<div class="modal fade" id="deathDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-cross-outline me-2"></i>Détails de l'Acte de Décès
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="deathDetailsContent">
          <!-- Contenu chargé dynamiquement -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
        <a href="#" id="deathDetailsEditBtn" class="btn btn-primary">
          <i class="mdi mdi-pencil me-1"></i>Modifier
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal de validation -->
<div class="modal fade" id="deathValidationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-check-circle-outline me-2"></i>Validation de l'Acte
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="deathValidationForm">
          <div class="mb-3">
            <label class="form-label">Action à effectuer</label>
            <select class="form-select" name="action" required>
              <option value="">Sélectionner une action</option>
              <option value="approve">Approuver l'acte</option>
              <option value="reject">Rejeter l'acte</option>
              <option value="request_correction">Demander une correction</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Commentaire</label>
            <textarea class="form-control" name="comment" rows="3" placeholder="Commentaire optionnel..."></textarea>
          </div>
          <input type="hidden" name="death_id" id="validationDeathId">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" form="deathValidationForm" class="btn btn-primary">
          <i class="mdi mdi-check me-1"></i>Valider
        </button>
      </div>
    </div>
  </div>
</div>

@endsection
