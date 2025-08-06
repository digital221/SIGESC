@extends('layouts/contentLayoutMaster')

@section('title', 'Actes de Naissance Historiques - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/birth-records-list.js')}}"></script>
@endsection

@section('content')
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Actes</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="total-records">{{ $stats['total'] ?? 0 }}</h4>
              <small class="text-success">(+{{ $stats['this_month'] ?? 0 }})</small>
            </div>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="mdi mdi-file-document-outline mdi-24px"></i>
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
              <h4 class="mb-0 me-2" id="pending-records">{{ $stats['pending'] ?? 0 }}</h4>
              <small class="text-warning">({{ $stats['pending_percent'] ?? 0 }}%)</small>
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
            <span>Validés</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="validated-records">{{ $stats['validated'] ?? 0 }}</h4>
              <small class="text-success">({{ $stats['validated_percent'] ?? 0 }}%)</small>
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
            <span>Ce Mois</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="monthly-records">{{ $stats['this_month'] ?? 0 }}</h4>
              <small class="text-info">({{ date('M Y') }})</small>
            </div>
          </div>
          <span class="badge bg-label-info rounded p-2">
            <i class="mdi mdi-calendar-month mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Birth Records List Table -->
<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title mb-3">Actes de Naissance Historiques</h5>
    <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
      <div class="col-md-4 birth_record_status">
        <select id="BirthRecordStatus" class="form-select text-capitalize">
          <option value="">Tous les statuts</option>
          <option value="brouillon">Brouillon</option>
          <option value="en_attente">En Attente</option>
          <option value="valide">Validé</option>
          <option value="rejete">Rejeté</option>
        </select>
      </div>
      <div class="col-md-4 birth_record_year">
        <select id="BirthRecordYear" class="form-select">
          <option value="">Toutes les années</option>
          @for($year = date('Y'); $year >= 1960; $year--)
            <option value="{{ $year }}">{{ $year }}</option>
          @endfor
        </select>
      </div>
      <div class="col-md-4 birth_record_center">
        <select id="BirthRecordCenter" class="form-select">
          <option value="">Tous les centres</option>
          @foreach($centers ?? [] as $center)
            <option value="{{ $center }}">{{ $center }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-birth-records table border-top">
      <thead>
        <tr>
          <th></th>
          <th>Référence</th>
          <th>Enfant</th>
          <th>Date Naissance</th>
          <th>Parents</th>
          <th>Centre</th>
          <th>Statut</th>
          <th>Ajouté par</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Add Birth Record Modal -->
<div class="modal fade" id="addBirthRecordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-simple modal-add-new-birth-record">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-2">Ajouter un Acte de Naissance</h3>
          <p class="text-muted">Saisir les informations de l'acte de naissance historique</p>
        </div>
        <form id="addBirthRecordForm" class="row g-3" onsubmit="return false">
          <!-- Informations du Registre -->
          <div class="col-12">
            <h6 class="fw-semibold">Informations du Registre</h6>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="annee_registre">Année du Registre *</label>
            <input type="number" id="annee_registre" name="annee_registre" class="form-control" 
                   placeholder="2020" min="1960" max="{{ date('Y') }}" required />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="numero_registre">Numéro du Registre *</label>
            <input type="number" id="numero_registre" name="numero_registre" class="form-control" 
                   placeholder="1" min="1" required />
          </div>
          
          <!-- Informations de l'Enfant -->
          <div class="col-12 mt-4">
            <h6 class="fw-semibold">Informations de l'Enfant</h6>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="prenom_enfant">Prénom de l'Enfant *</label>
            <input type="text" id="prenom_enfant" name="prenom_enfant" class="form-control" 
                   placeholder="Amadou" required />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="nom_enfant">Nom de l'Enfant *</label>
            <input type="text" id="nom_enfant" name="nom_enfant" class="form-control" 
                   placeholder="FALL" required />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="date_naissance">Date de Naissance *</label>
            <input type="date" id="date_naissance" name="date_naissance" class="form-control" required />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="sexe">Sexe *</label>
            <select id="sexe" name="sexe" class="form-select" required>
              <option value="">Sélectionner</option>
              <option value="masculin">Masculin</option>
              <option value="feminin">Féminin</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label" for="lieu_naissance">Lieu de Naissance *</label>
            <input type="text" id="lieu_naissance" name="lieu_naissance" class="form-control" 
                   placeholder="Dakar" required />
          </div>
          
          <!-- Informations des Parents -->
          <div class="col-12 mt-4">
            <h6 class="fw-semibold">Informations des Parents</h6>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="prenom_pere">Prénom du Père</label>
            <input type="text" id="prenom_pere" name="prenom_pere" class="form-control" 
                   placeholder="Ibrahim" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="nom_pere">Nom du Père</label>
            <input type="text" id="nom_pere" name="nom_pere" class="form-control" 
                   placeholder="FALL" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="prenom_mere">Prénom de la Mère *</label>
            <input type="text" id="prenom_mere" name="prenom_mere" class="form-control" 
                   placeholder="Fatou" required />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="nom_mere">Nom de la Mère *</label>
            <input type="text" id="nom_mere" name="nom_mere" class="form-control" 
                   placeholder="DIOP" required />
          </div>
          
          <!-- Informations Géographiques -->
          <div class="col-12 mt-4">
            <h6 class="fw-semibold">Informations Géographiques</h6>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="centre">Centre d'État Civil</label>
            <input type="text" id="centre" name="centre" class="form-control" 
                   placeholder="Centre d'État Civil de Dakar" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="commune">Commune</label>
            <input type="text" id="commune" name="commune" class="form-control" 
                   placeholder="Dakar" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="ville">Ville</label>
            <input type="text" id="ville" name="ville" class="form-control" 
                   placeholder="Dakar" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="region">Région</label>
            <input type="text" id="region" name="region" class="form-control" 
                   placeholder="Dakar" />
          </div>
          
          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary me-sm-3 me-1">Enregistrer</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Actions Modals -->
<!-- Validate Modal -->
<div class="modal fade" id="validateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-enable-otp">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-2">Valider l'Acte</h3>
          <p class="text-muted">Confirmez-vous la validation de cet acte de naissance ?</p>
        </div>
        <form id="validateForm" class="row g-3" onsubmit="return false">
          <div class="col-12">
            <label class="form-label" for="validation_notes">Notes de validation (optionnel)</label>
            <textarea id="validation_notes" name="validation_notes" class="form-control" rows="3" 
                      placeholder="Commentaires sur la validation..."></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-success me-sm-3 me-1">Valider</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-enable-otp">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-2">Rejeter l'Acte</h3>
          <p class="text-muted">Indiquez la raison du rejet de cet acte</p>
        </div>
        <form id="rejectForm" class="row g-3" onsubmit="return false">
          <div class="col-12">
            <label class="form-label" for="rejection_reason">Raison du rejet *</label>
            <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" 
                      placeholder="Indiquez la raison du rejet..." required></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-danger me-sm-3 me-1">Rejeter</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Offcanvas to add birth record -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddBirthRecord" aria-labelledby="offcanvasAddBirthRecordLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasAddBirthRecordLabel" class="offcanvas-title">Ajouter un Acte</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <div class="ecommerce-customer-add">
      <form class="ecommerce-customer-add-form pt-0" id="ecommerceBirthRecordAddForm">
        <div class="ecommerce-customer-add-basic mb-3">
          <h6 class="mb-3">Informations de Base</h6>
          <div class="mb-3">
            <label class="form-label" for="ecommerce-customer-add-name">Prénom Enfant</label>
            <input type="text" class="form-control" id="ecommerce-customer-add-name" placeholder="Amadou" name="customerName" aria-label="Amadou" />
          </div>
          <div class="mb-3">
            <label class="form-label" for="ecommerce-customer-add-email">Nom Enfant</label>
            <input type="text" id="ecommerce-customer-add-email" class="form-control" placeholder="FALL" aria-label="FALL" name="customerEmail" />
          </div>
          <div class="mb-3">
            <label class="form-label" for="ecommerce-customer-add-contact">Date Naissance</label>
            <input type="date" id="ecommerce-customer-add-contact" class="form-control phone-mask" name="customerContact" aria-label="Date" />
          </div>
        </div>
        <div class="pt-3">
          <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Ajouter</button>
          <button type="reset" class="btn btn-label-danger" data-bs-dismiss="offcanvas">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
