@extends('layouts/contentLayoutMaster')

@section('title', 'Déclarations Tardives - État Civil')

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
<script src="{{asset('assets/js/civil-status-late-declarations.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header border-bottom">
        <h5 class="card-title mb-3">
          <i class="mdi mdi-clock-alert-outline me-2"></i>Déclarations Tardives
        </h5>
        <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
          <div class="col-md-3 col-12 mb-3 mb-md-0">
            <select id="late_declaration_status_filter" class="form-select text-capitalize">
              <option value="">Tous les statuts</option>
              <option value="brouillon">Brouillon</option>
              <option value="soumis">Soumis</option>
              <option value="en_examen">En examen</option>
              <option value="approuve">Approuvé</option>
              <option value="rejete">Rejeté</option>
              <option value="finalise">Finalisé</option>
            </select>
          </div>
          <div class="col-md-3 col-12 mb-3 mb-md-0">
            <select id="late_declaration_type_filter" class="form-select">
              <option value="">Tous les types</option>
              <option value="naissance">Naissance tardive</option>
              <option value="mariage">Mariage tardif</option>
              <option value="deces">Décès tardif</option>
            </select>
          </div>
          <div class="col-md-3 col-12 mb-3 mb-md-0">
            <select id="late_declaration_delay_filter" class="form-select">
              <option value="">Tous les délais</option>
              <option value="moins_1_an">Moins d'1 an</option>
              <option value="1_5_ans">1 à 5 ans</option>
              <option value="plus_5_ans">Plus de 5 ans</option>
            </select>
          </div>
          <div class="col-md-3 col-12">
            <div class="btn-group w-100" role="group">
              <a href="{{ route('civil-status.late-declarations.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus me-1"></i>Nouvelle Déclaration
              </a>
              <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">Toggle Dropdown</span>
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="exportLateDeclarations('excel')">
                  <i class="mdi mdi-file-excel me-1"></i>Exporter Excel
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="exportLateDeclarations('pdf')">
                  <i class="mdi mdi-file-pdf me-1"></i>Exporter PDF
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="printLateDeclarations()">
                  <i class="mdi mdi-printer me-1"></i>Imprimer
                </a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      
      <div class="card-datatable table-responsive">
        <table class="datatables-late-declarations table border-top">
          <thead>
            <tr>
              <th></th>
              <th>Référence</th>
              <th>Type</th>
              <th>Nom/Sujet</th>
              <th>Date événement</th>
              <th>Délai de retard</th>
              <th>Motif du retard</th>
              <th>Statut</th>
              <th>Date demande</th>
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
<div class="modal fade" id="lateDeclarationDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-clock-alert-outline me-2"></i>Détails de la Déclaration Tardive
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="lateDeclarationDetailsContent">
          <!-- Contenu chargé dynamiquement -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
        <a href="#" id="lateDeclarationDetailsEditBtn" class="btn btn-primary">
          <i class="mdi mdi-pencil me-1"></i>Modifier
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal de validation -->
<div class="modal fade" id="lateDeclarationValidationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-check-circle-outline me-2"></i>Validation de la Déclaration
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="lateDeclarationValidationForm">
          <div class="mb-3">
            <label class="form-label">Action à effectuer</label>
            <select class="form-select" name="action" required>
              <option value="">Sélectionner une action</option>
              <option value="approve">Approuver la déclaration</option>
              <option value="reject">Rejeter la déclaration</option>
              <option value="request_documents">Demander des documents</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Commentaire</label>
            <textarea class="form-control" name="comment" rows="3" placeholder="Commentaire optionnel..."></textarea>
          </div>
          <input type="hidden" name="late_declaration_id" id="validationLateDeclarationId">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" form="lateDeclarationValidationForm" class="btn btn-primary">
          <i class="mdi mdi-check me-1"></i>Valider
        </button>
      </div>
    </div>
  </div>
</div>

@endsection
