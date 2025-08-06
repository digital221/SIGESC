<!-- Modal pour actions rapides -->
<div class="modal fade" id="voterActionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="voterActionModalTitle">Action sur l'électeur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="voterActionForm">
          <input type="hidden" id="actionVoterId" name="voter_id">
          <input type="hidden" id="actionType" name="action_type">
          
          <div id="reasonField" class="mb-3" style="display: none;">
            <label for="actionReason" class="form-label">Motif <span class="text-danger">*</span></label>
            <textarea class="form-control" id="actionReason" name="reason" rows="3" placeholder="Expliquez le motif de cette action..."></textarea>
          </div>
          
          <div class="mb-3">
            <label for="actionNotes" class="form-label">Notes (optionnel)</label>
            <textarea class="form-control" id="actionNotes" name="notes" rows="2" placeholder="Notes additionnelles..."></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="confirmActionBtn">Confirmer</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de détails rapides -->
<div class="modal fade" id="voterDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Détails de l'électeur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="voterDetailsContent">
        <!-- Contenu chargé dynamiquement -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-primary" id="editVoterBtn">Modifier</button>
      </div>
    </div>
  </div>
</div>

<script>
// Fonctions pour les modals
function suspendVoter(voterId) {
  showActionModal(voterId, 'suspend', 'Suspendre l\'électeur', 'btn-warning', true);
}

function activateVoter(voterId) {
  showActionModal(voterId, 'activate', 'Réactiver l\'électeur', 'btn-success', false);
}

function showActionModal(voterId, action, title, btnClass, requireReason) {
  $('#actionVoterId').val(voterId);
  $('#actionType').val(action);
  $('#voterActionModalTitle').text(title);
  
  // Afficher/masquer le champ motif
  if (requireReason) {
    $('#reasonField').show();
    $('#actionReason').prop('required', true);
  } else {
    $('#reasonField').hide();
    $('#actionReason').prop('required', false);
  }
  
  // Changer la classe du bouton
  $('#confirmActionBtn').removeClass('btn-primary btn-warning btn-success btn-danger').addClass(btnClass);
  
  $('#voterActionModal').modal('show');
}

// Gestionnaire de confirmation d'action
$(document).on('click', '#confirmActionBtn', function() {
  const voterId = $('#actionVoterId').val();
  const action = $('#actionType').val();
  const reason = $('#actionReason').val();
  const notes = $('#actionNotes').val();
  
  // Validation
  if ($('#actionReason').prop('required') && !reason.trim()) {
    $('#actionReason').addClass('is-invalid');
    return;
  }
  
  // Préparer les données
  let data = {
    _token: '{{ csrf_token() }}',
    notes: notes
  };
  
  if (action === 'suspend') {
    data.suspension_reason = reason;
  } else if (action === 'reject') {
    data.rejection_reason = reason;
  }
  
  // Envoyer la requête
  $.ajax({
    url: `/elections/voters/${voterId}/${action}`,
    type: 'POST',
    data: data,
    success: function(response) {
      if (response.success) {
        $('#voterActionModal').modal('hide');
        Swal.fire({
          title: 'Succès !',
          text: response.message,
          icon: 'success'
        });
        loadVoters();
      }
    },
    error: function(xhr) {
      Swal.fire({
        title: 'Erreur',
        text: xhr.responseJSON?.message || 'Erreur lors de l\'action',
        icon: 'error'
      });
    }
  });
});

// Réinitialiser le formulaire quand le modal se ferme
$('#voterActionModal').on('hidden.bs.modal', function() {
  $('#voterActionForm')[0].reset();
  $('#actionReason').removeClass('is-invalid');
});

// Fonction pour afficher les détails rapides
function showVoterDetails(voterId) {
  $.ajax({
    url: `/elections/voters/${voterId}`,
    type: 'GET',
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    },
    success: function(response) {
      $('#voterDetailsContent').html(response);
      $('#voterDetailsModal').modal('show');
    },
    error: function(xhr) {
      Swal.fire({
        title: 'Erreur',
        text: 'Impossible de charger les détails',
        icon: 'error'
      });
    }
  });
}
</script>
