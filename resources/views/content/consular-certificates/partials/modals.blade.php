<!-- Modal pour examiner un certificat -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reviewModalLabel">
          <i class="mdi mdi-eye-check me-2"></i>Examiner la demande
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Voulez-vous commencer l'examen de cette demande de certificat ?</p>
        <div class="alert alert-info">
          <i class="mdi mdi-information me-2"></i>
          Cette action changera le statut de la demande à "En examen" et vous assignera comme responsable.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-info" id="confirmReview">Commencer l'examen</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour approuver un certificat -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="approveModalLabel">
          <i class="mdi mdi-check-circle me-2"></i>Approuver la demande
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Voulez-vous approuver cette demande de certificat ?</p>
        <div class="mb-3">
          <label for="approvalNotes" class="form-label">Notes d'approbation (optionnel)</label>
          <textarea class="form-control" id="approvalNotes" rows="3" placeholder="Commentaires ou instructions particulières..."></textarea>
        </div>
        <div class="alert alert-success">
          <i class="mdi mdi-check-circle me-2"></i>
          Une fois approuvée, la demande pourra être émise et imprimée.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-success" id="confirmApprove">Approuver</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour rejeter un certificat -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rejectModalLabel">
          <i class="mdi mdi-close-circle me-2"></i>Rejeter la demande
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Pourquoi souhaitez-vous rejeter cette demande ?</p>
        <div class="mb-3">
          <label for="rejectionReason" class="form-label">Motif du rejet <span class="text-danger">*</span></label>
          <textarea class="form-control" id="rejectionReason" rows="4" placeholder="Veuillez préciser le motif du rejet..." required></textarea>
          <div class="form-text">Ce motif sera communiqué au demandeur.</div>
        </div>
        <div class="alert alert-warning">
          <i class="mdi mdi-alert me-2"></i>
          Cette action est définitive. Le demandeur devra soumettre une nouvelle demande.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-danger" id="confirmReject">Rejeter</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour émettre un certificat -->
<div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="issueModalLabel">
          <i class="mdi mdi-certificate me-2"></i>Émettre le certificat
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Voulez-vous émettre ce certificat ?</p>
        <div class="mb-3">
          <label for="issueNotes" class="form-label">Notes d'émission (optionnel)</label>
          <textarea class="form-control" id="issueNotes" rows="2" placeholder="Commentaires particuliers..."></textarea>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="printImmediately" checked>
          <label class="form-check-label" for="printImmediately">
            Imprimer immédiatement après émission
          </label>
        </div>
        <div class="alert alert-primary">
          <i class="mdi mdi-information me-2"></i>
          Le certificat sera généré et prêt pour impression ou collecte.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="confirmIssue">Émettre</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour marquer comme collecté -->
<div class="modal fade" id="collectModal" tabindex="-1" aria-labelledby="collectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="collectModalLabel">
          <i class="mdi mdi-hand-back-right me-2"></i>Marquer comme collecté
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Confirmer la collecte de ce certificat ?</p>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="collectedBy" class="form-label">Collecté par</label>
            <input type="text" class="form-control" id="collectedBy" placeholder="Nom de la personne">
          </div>
          <div class="col-md-6">
            <label for="collectedDate" class="form-label">Date de collecte</label>
            <input type="datetime-local" class="form-control" id="collectedDate" value="{{ now()->format('Y-m-d\TH:i') }}">
          </div>
        </div>
        <div class="mt-3">
          <label for="collectionNotes" class="form-label">Notes de collecte (optionnel)</label>
          <textarea class="form-control" id="collectionNotes" rows="2" placeholder="Commentaires sur la collecte..."></textarea>
        </div>
        <div class="alert alert-success mt-3">
          <i class="mdi mdi-check me-2"></i>
          Cette action finalisera le processus de traitement du certificat.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-warning" id="confirmCollect">Confirmer collecte</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal pour actions rapides -->
<div class="modal fade" id="quickActionsModal" tabindex="-1" aria-labelledby="quickActionsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="quickActionsModalLabel">
          <i class="mdi mdi-lightning-bolt me-2"></i>Actions rapides
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body text-center">
                <i class="mdi mdi-certificate-outline mdi-36px text-primary mb-3"></i>
                <h6>Nouveau Certificat</h6>
                <p class="text-muted small">Créer une nouvelle demande de certificat</p>
                <a href="{{ route('consular-certificates.create') }}" class="btn btn-primary btn-sm">
                  <i class="mdi mdi-plus me-1"></i>Créer
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body text-center">
                <i class="mdi mdi-magnify mdi-36px text-info mb-3"></i>
                <h6>Recherche Avancée</h6>
                <p class="text-muted small">Rechercher des certificats par critères</p>
                <button class="btn btn-info btn-sm" onclick="toggleAdvancedSearch()">
                  <i class="mdi mdi-filter me-1"></i>Rechercher
                </button>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body text-center">
                <i class="mdi mdi-file-excel mdi-36px text-success mb-3"></i>
                <h6>Export Excel</h6>
                <p class="text-muted small">Exporter la liste complète</p>
                <button class="btn btn-success btn-sm" onclick="exportData('excel')">
                  <i class="mdi mdi-download me-1"></i>Exporter
                </button>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body text-center">
                <i class="mdi mdi-chart-line mdi-36px text-warning mb-3"></i>
                <h6>Dashboard</h6>
                <p class="text-muted small">Voir les statistiques détaillées</p>
                <a href="{{ route('consular-certificates.dashboard') }}" class="btn btn-warning btn-sm">
                  <i class="mdi mdi-chart-line me-1"></i>Voir
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script>
// Variables globales pour les modals
let currentCertificateId = null;

// Fonctions pour ouvrir les modals avec l'ID du certificat
function openReviewModal(certificateId) {
  currentCertificateId = certificateId;
  new bootstrap.Modal(document.getElementById('reviewModal')).show();
}

function openApproveModal(certificateId) {
  currentCertificateId = certificateId;
  new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function openRejectModal(certificateId) {
  currentCertificateId = certificateId;
  new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function openIssueModal(certificateId) {
  currentCertificateId = certificateId;
  new bootstrap.Modal(document.getElementById('issueModal')).show();
}

function openCollectModal(certificateId) {
  currentCertificateId = certificateId;
  new bootstrap.Modal(document.getElementById('collectModal')).show();
}

// Gestionnaires d'événements pour les confirmations
document.getElementById('confirmReview')?.addEventListener('click', function() {
  if (currentCertificateId) {
    reviewCertificate(currentCertificateId);
    bootstrap.Modal.getInstance(document.getElementById('reviewModal')).hide();
  }
});

document.getElementById('confirmApprove')?.addEventListener('click', function() {
  if (currentCertificateId) {
    const notes = document.getElementById('approvalNotes').value;
    approveCertificate(currentCertificateId, notes);
    bootstrap.Modal.getInstance(document.getElementById('approveModal')).hide();
  }
});

document.getElementById('confirmReject')?.addEventListener('click', function() {
  const reason = document.getElementById('rejectionReason').value.trim();
  if (!reason) {
    alert('Veuillez préciser le motif du rejet.');
    return;
  }
  if (currentCertificateId) {
    rejectCertificate(currentCertificateId, reason);
    bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
  }
});

document.getElementById('confirmIssue')?.addEventListener('click', function() {
  if (currentCertificateId) {
    const notes = document.getElementById('issueNotes').value;
    const printImmediately = document.getElementById('printImmediately').checked;
    issueCertificate(currentCertificateId, notes, printImmediately);
    bootstrap.Modal.getInstance(document.getElementById('issueModal')).hide();
  }
});

document.getElementById('confirmCollect')?.addEventListener('click', function() {
  if (currentCertificateId) {
    const collectedBy = document.getElementById('collectedBy').value;
    const collectedDate = document.getElementById('collectedDate').value;
    const notes = document.getElementById('collectionNotes').value;
    collectCertificate(currentCertificateId, collectedBy, collectedDate, notes);
    bootstrap.Modal.getInstance(document.getElementById('collectModal')).hide();
  }
});

// Fonction pour toggle la recherche avancée
function toggleAdvancedSearch() {
  const searchForm = document.querySelector('.card-body form');
  if (searchForm) {
    searchForm.scrollIntoView({ behavior: 'smooth' });
    searchForm.querySelector('input[name="search"]')?.focus();
  }
  bootstrap.Modal.getInstance(document.getElementById('quickActionsModal')).hide();
}
</script>
