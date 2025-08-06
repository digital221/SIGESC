<!-- Modal Affectation Agent -->
<div class="modal fade" id="assignModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-account-plus me-2"></i>Affecter un Agent
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="assignForm">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Bureau de Vote <span class="text-danger">*</span></label>
            <select class="form-select" name="voting_station_id" required>
              <option value="">Sélectionner un bureau</option>
              @foreach($votingStations ?? [] as $station)
                <option value="{{ $station->id }}" data-capacity="{{ $station->capacity }}" data-assigned="{{ $station->assigned_agents_count ?? 0 }}">
                  {{ $station->name }} - {{ $station->address }}
                  <small>({{ $station->assigned_agents_count ?? 0 }}/{{ $station->capacity }} agents)</small>
                </option>
              @endforeach
            </select>
            <div class="form-text">Choisissez le bureau où affecter cet agent</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Rôle dans le Bureau</label>
            <select class="form-select" name="role">
              <option value="president">Président</option>
              <option value="secretary">Secrétaire</option>
              <option value="assessor">Assesseur</option>
              <option value="security">Sécurité</option>
              <option value="observer">Observateur</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Date de Début</label>
            <input type="date" class="form-control" name="start_date" value="{{ date('Y-m-d') }}">
          </div>

          <div class="mb-3">
            <label class="form-label">Horaires</label>
            <div class="row">
              <div class="col-6">
                <label class="form-label small">Début</label>
                <input type="time" class="form-control" name="start_time" value="08:00">
              </div>
              <div class="col-6">
                <label class="form-label small">Fin</label>
                <input type="time" class="form-control" name="end_time" value="18:00">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="send_notification" id="sendNotification" checked>
              <label class="form-check-label" for="sendNotification">
                Envoyer une notification à l'agent
              </label>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Instructions Spéciales</label>
            <textarea class="form-control" name="instructions" rows="3" placeholder="Instructions particulières pour cet agent..."></textarea>
          </div>

          <!-- Informations sur la capacité du bureau -->
          <div class="alert alert-info d-none" id="capacityAlert">
            <i class="mdi mdi-information me-2"></i>
            <span id="capacityText"></span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-account-plus me-1"></i>Affecter l'Agent
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Vérification de la capacité du bureau
  $('select[name="voting_station_id"]').on('change', function() {
    const selectedOption = $(this).find('option:selected');
    const capacity = parseInt(selectedOption.data('capacity'));
    const assigned = parseInt(selectedOption.data('assigned'));
    
    if (capacity && assigned !== undefined) {
      const remaining = capacity - assigned;
      const alertDiv = $('#capacityAlert');
      const textSpan = $('#capacityText');
      
      if (remaining <= 0) {
        alertDiv.removeClass('alert-info alert-warning').addClass('alert-danger').removeClass('d-none');
        textSpan.text(`⚠️ Ce bureau a atteint sa capacité maximale (${assigned}/${capacity} agents)`);
      } else if (remaining <= 2) {
        alertDiv.removeClass('alert-info alert-danger').addClass('alert-warning').removeClass('d-none');
        textSpan.text(`⚠️ Capacité bientôt atteinte : ${remaining} place(s) restante(s) (${assigned}/${capacity} agents)`);
      } else {
        alertDiv.removeClass('alert-warning alert-danger').addClass('alert-info').removeClass('d-none');
        textSpan.text(`✓ Capacité disponible : ${remaining} place(s) libres (${assigned}/${capacity} agents)`);
      }
    } else {
      $('#capacityAlert').addClass('d-none');
    }
  });

  // Soumission du formulaire d'affectation
  $('#assignForm').on('submit', function(e) {
    e.preventDefault();
    
    const agentId = $('#assignModal').data('agent-id');
    const formData = $(this).serialize();
    
    $.post(`/electoral-agents/${agentId}/assign`, formData)
      .done(function(response) {
        if (response.success) {
          $('#assignModal').modal('hide');
          toastr.success('Agent affecté avec succès');
          $('#agentsTable').DataTable().ajax.reload();
          
          // Réinitialiser le formulaire
          $('#assignForm')[0].reset();
          $('#capacityAlert').addClass('d-none');
        } else {
          toastr.error(response.message || 'Erreur lors de l\'affectation');
        }
      })
      .fail(function(xhr) {
        const errors = xhr.responseJSON?.errors;
        if (errors) {
          Object.keys(errors).forEach(key => {
            toastr.error(errors[key][0]);
          });
        } else {
          toastr.error('Erreur lors de l\'affectation');
        }
      });
  });

  // Réinitialisation du modal à la fermeture
  $('#assignModal').on('hidden.bs.modal', function() {
    $('#assignForm')[0].reset();
    $('#capacityAlert').addClass('d-none');
  });
});
</script>
