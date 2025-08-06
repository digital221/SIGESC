<!-- Modal Activation Élection -->
<div class="modal fade" id="activateElectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Activer l'Élection</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-success rounded-circle">
              <i class="mdi mdi-check-circle mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Activer cette élection ?</h4>
          <p class="text-muted">
            Cette action rendra l'élection active et permettra :
          </p>
          <ul class="list-unstyled text-start">
            <li><i class="mdi mdi-check text-success me-2"></i> Inscription des électeurs</li>
            <li><i class="mdi mdi-check text-success me-2"></i> Configuration des bureaux de vote</li>
            <li><i class="mdi mdi-check text-success me-2"></i> Ajout de candidats</li>
            <li><i class="mdi mdi-check text-success me-2"></i> Notifications automatiques</li>
          </ul>
        </div>
        <div class="alert alert-warning">
          <i class="mdi mdi-alert-outline me-2"></i>
          Une fois activée, certains paramètres ne pourront plus être modifiés.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-success" id="confirmActivateElection">
          <i class="mdi mdi-check me-1"></i> Activer l'Élection
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Démarrage Vote -->
<div class="modal fade" id="startVotingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Démarrer le Vote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-primary rounded-circle">
              <i class="mdi mdi-play-circle mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Ouvrir les urnes ?</h4>
          <p class="text-muted">
            Cette action démarrera officiellement le processus de vote.
          </p>
        </div>
        
        <div class="row mb-3">
          <div class="col-md-6">
            <div class="card bg-light">
              <div class="card-body text-center py-3">
                <i class="mdi mdi-account-group mdi-24px text-primary mb-2"></i>
                <h6 class="mb-1">Électeurs Inscrits</h6>
                <span class="badge bg-label-primary" id="votersCount">0</span>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card bg-light">
              <div class="card-body text-center py-3">
                <i class="mdi mdi-office-building mdi-24px text-info mb-2"></i>
                <h6 class="mb-1">Bureaux Prêts</h6>
                <span class="badge bg-label-info" id="stationsCount">0</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="alert alert-info">
          <i class="mdi mdi-information-outline me-2"></i>
          Les électeurs recevront une notification automatique avec les informations de leur bureau de vote.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="confirmStartVoting">
          <i class="mdi mdi-play me-1"></i> Démarrer le Vote
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Finalisation Élection -->
<div class="modal fade" id="completeElectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Terminer l'Élection</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-warning rounded-circle">
              <i class="mdi mdi-stop-circle mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Fermer les urnes ?</h4>
          <p class="text-muted">
            Cette action fermera définitivement les urnes et démarrera la compilation des résultats.
          </p>
        </div>
        
        <div class="alert alert-warning">
          <i class="mdi mdi-alert-outline me-2"></i>
          <strong>Attention :</strong> Cette action est irréversible. Assurez-vous que tous les bureaux de vote ont terminé leurs opérations.
        </div>
        
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="confirmAllStationsReported">
          <label class="form-check-label" for="confirmAllStationsReported">
            Je confirme que tous les bureaux de vote ont transmis leurs résultats
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-warning" id="confirmCompleteElection" disabled>
          <i class="mdi mdi-stop me-1"></i> Terminer l'Élection
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Annulation Élection -->
<div class="modal fade" id="cancelElectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Annuler l'Élection</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-danger rounded-circle">
              <i class="mdi mdi-cancel mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Annuler cette élection ?</h4>
          <p class="text-muted">
            Cette action annulera définitivement l'élection.
          </p>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Motif d'annulation <span class="text-danger">*</span></label>
          <textarea class="form-control" id="cancellationReason" rows="3" placeholder="Veuillez préciser le motif de l'annulation..." required></textarea>
        </div>
        
        <div class="alert alert-danger">
          <i class="mdi mdi-alert-circle-outline me-2"></i>
          <strong>Attention :</strong> Cette action est irréversible et enverra des notifications à tous les électeurs inscrits.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-danger" id="confirmCancelElection">
          <i class="mdi mdi-cancel me-1"></i> Annuler l'Élection
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppression Élection -->
<div class="modal fade" id="deleteElectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Supprimer l'Élection</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-danger rounded-circle">
              <i class="mdi mdi-delete mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Supprimer définitivement ?</h4>
          <p class="text-muted">
            Cette action supprimera définitivement l'élection et toutes les données associées.
          </p>
        </div>
        
        <div class="alert alert-danger">
          <i class="mdi mdi-alert-circle-outline me-2"></i>
          <strong>Attention :</strong> Cette action est irréversible ! Toutes les données (électeurs, candidats, résultats) seront perdues.
        </div>
        
        <div class="mb-3">
          <label class="form-label">Pour confirmer, tapez "SUPPRIMER" :</label>
          <input type="text" class="form-control" id="deleteConfirmation" placeholder="SUPPRIMER">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteElection" disabled>
          <i class="mdi mdi-delete me-1"></i> Supprimer Définitivement
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Export Résultats -->
<div class="modal fade" id="exportResultsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Exporter les Résultats</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <div class="avatar avatar-lg mx-auto mb-3">
            <div class="avatar-initial bg-info rounded-circle">
              <i class="mdi mdi-download mdi-36px"></i>
            </div>
          </div>
          <h4 class="mb-2">Exporter les Résultats</h4>
          <p class="text-muted">
            Choisissez le format et les données à exporter.
          </p>
        </div>
        
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Format d'export</label>
            <select class="form-select" id="exportFormat">
              <option value="pdf">PDF (Rapport officiel)</option>
              <option value="excel">Excel (Données détaillées)</option>
              <option value="csv">CSV (Données brutes)</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Niveau de détail</label>
            <select class="form-select" id="exportDetail">
              <option value="summary">Résumé général</option>
              <option value="detailed">Détaillé par bureau</option>
              <option value="complete">Complet avec votes</option>
            </select>
          </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Données à inclure</label>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="includeVoterTurnout" checked>
            <label class="form-check-label" for="includeVoterTurnout">
              Taux de participation
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="includeStationResults" checked>
            <label class="form-check-label" for="includeStationResults">
              Résultats par bureau
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="includeIncidents">
            <label class="form-check-label" for="includeIncidents">
              Incidents signalés
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="includeCharts">
            <label class="form-check-label" for="includeCharts">
              Graphiques et diagrammes
            </label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-info" id="confirmExportResults">
          <i class="mdi mdi-download me-1"></i> Générer l'Export
        </button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Modal Activation - Validation checkbox
  $('#confirmAllStationsReported').on('change', function() {
    $('#confirmCompleteElection').prop('disabled', !this.checked);
  });
  
  // Modal Suppression - Validation texte
  $('#deleteConfirmation').on('input', function() {
    const isValid = $(this).val().toUpperCase() === 'SUPPRIMER';
    $('#confirmDeleteElection').prop('disabled', !isValid);
  });
  
  // Gestionnaires d'événements pour les confirmations
  $('#confirmActivateElection').on('click', function() {
    const electionId = $(this).data('election-id');
    if (electionId) {
      activateElection(electionId);
      $('#activateElectionModal').modal('hide');
    }
  });
  
  $('#confirmStartVoting').on('click', function() {
    const electionId = $(this).data('election-id');
    if (electionId) {
      startVoting(electionId);
      $('#startVotingModal').modal('hide');
    }
  });
  
  $('#confirmCompleteElection').on('click', function() {
    const electionId = $(this).data('election-id');
    if (electionId) {
      completeElection(electionId);
      $('#completeElectionModal').modal('hide');
    }
  });
  
  $('#confirmCancelElection').on('click', function() {
    const electionId = $(this).data('election-id');
    const reason = $('#cancellationReason').val();
    if (electionId && reason.trim()) {
      cancelElection(electionId, reason);
      $('#cancelElectionModal').modal('hide');
    } else {
      Swal.fire({
        title: 'Motif requis',
        text: 'Veuillez préciser le motif d\'annulation.',
        icon: 'warning',
        customClass: {
          confirmButton: 'btn btn-warning'
        }
      });
    }
  });
  
  $('#confirmDeleteElection').on('click', function() {
    const electionId = $(this).data('election-id');
    if (electionId) {
      deleteElection(electionId);
      $('#deleteElectionModal').modal('hide');
    }
  });
  
  $('#confirmExportResults').on('click', function() {
    const electionId = $(this).data('election-id');
    const format = $('#exportFormat').val();
    const detail = $('#exportDetail').val();
    const options = {
      includeVoterTurnout: $('#includeVoterTurnout').is(':checked'),
      includeStationResults: $('#includeStationResults').is(':checked'),
      includeIncidents: $('#includeIncidents').is(':checked'),
      includeCharts: $('#includeCharts').is(':checked')
    };
    
    if (electionId) {
      exportElectionResults(electionId, format, detail, options);
      $('#exportResultsModal').modal('hide');
    }
  });
});

// Fonctions pour ouvrir les modals avec les bonnes données
function openActivateModal(electionId, electionName) {
  $('#confirmActivateElection').data('election-id', electionId);
  $('#activateElectionModal .modal-title').text(`Activer "${electionName}"`);
  $('#activateElectionModal').modal('show');
}

function openStartVotingModal(electionId, electionName, votersCount, stationsCount) {
  $('#confirmStartVoting').data('election-id', electionId);
  $('#startVotingModal .modal-title').text(`Démarrer le vote - "${electionName}"`);
  $('#votersCount').text(votersCount);
  $('#stationsCount').text(stationsCount);
  $('#startVotingModal').modal('show');
}

function openCompleteModal(electionId, electionName) {
  $('#confirmCompleteElection').data('election-id', electionId);
  $('#completeElectionModal .modal-title').text(`Terminer "${electionName}"`);
  $('#confirmAllStationsReported').prop('checked', false);
  $('#confirmCompleteElection').prop('disabled', true);
  $('#completeElectionModal').modal('show');
}

function openCancelModal(electionId, electionName) {
  $('#confirmCancelElection').data('election-id', electionId);
  $('#cancelElectionModal .modal-title').text(`Annuler "${electionName}"`);
  $('#cancellationReason').val('');
  $('#cancelElectionModal').modal('show');
}

function openDeleteModal(electionId, electionName) {
  $('#confirmDeleteElection').data('election-id', electionId);
  $('#deleteElectionModal .modal-title').text(`Supprimer "${electionName}"`);
  $('#deleteConfirmation').val('');
  $('#confirmDeleteElection').prop('disabled', true);
  $('#deleteElectionModal').modal('show');
}

function openExportModal(electionId, electionName) {
  $('#confirmExportResults').data('election-id', electionId);
  $('#exportResultsModal .modal-title').text(`Exporter les résultats - "${electionName}"`);
  $('#exportResultsModal').modal('show');
}
</script>
