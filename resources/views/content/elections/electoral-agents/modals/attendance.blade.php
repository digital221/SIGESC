<!-- Modal Gestion Présence -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-clock-check me-2"></i>Gestion des Présences
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Informations de l'agent -->
        <div class="card mb-3">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar avatar-md me-3">
                <span class="avatar-initial rounded-circle bg-label-primary">
                  <i class="mdi mdi-account mdi-20px"></i>
                </span>
              </div>
              <div>
                <h6 class="mb-0" id="attendanceAgentName">Agent sélectionné</h6>
                <small class="text-muted" id="attendanceAgentStation">Bureau de vote</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Statut actuel -->
        <div class="mb-3">
          <label class="form-label">Statut Actuel</label>
          <div class="d-flex align-items-center">
            <span class="badge me-2" id="currentStatus">Non défini</span>
            <small class="text-muted" id="statusTime">Dernière mise à jour</small>
          </div>
        </div>

        <!-- Actions rapides -->
        <div class="mb-4">
          <label class="form-label">Actions Rapides</label>
          <div class="d-grid gap-2">
            <button type="button" class="btn btn-success" id="markPresentBtn">
              <i class="mdi mdi-check-circle me-2"></i>Marquer Présent
            </button>
            <button type="button" class="btn btn-warning" id="markAbsentBtn">
              <i class="mdi mdi-close-circle me-2"></i>Marquer Absent
            </button>
            <button type="button" class="btn btn-info" id="checkOutBtn">
              <i class="mdi mdi-logout me-2"></i>Enregistrer Sortie
            </button>
          </div>
        </div>

        <!-- Formulaire détaillé -->
        <form id="attendanceForm">
          @csrf
          <div class="mb-3">
            <label class="form-label">Type d'Événement</label>
            <select class="form-select" name="event_type" required>
              <option value="">Sélectionner un type</option>
              <option value="arrival">Arrivée</option>
              <option value="departure">Départ</option>
              <option value="break_start">Début de pause</option>
              <option value="break_end">Fin de pause</option>
              <option value="absence">Absence</option>
              <option value="late_arrival">Arrivée tardive</option>
              <option value="early_departure">Départ anticipé</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Heure</label>
            <input type="datetime-local" class="form-control" name="event_time" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Motif (optionnel)</label>
            <textarea class="form-control" name="reason" rows="2" placeholder="Raison de l'absence, retard, etc."></textarea>
          </div>

          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="notify_supervisor" id="notifySupervisor">
              <label class="form-check-label" for="notifySupervisor">
                Notifier le superviseur
              </label>
            </div>
          </div>
        </form>

        <!-- Historique des présences (dernières 5) -->
        <div class="mt-4">
          <h6>Historique Récent</h6>
          <div class="timeline" id="attendanceHistory">
            <!-- Les entrées seront chargées dynamiquement -->
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="submit" form="attendanceForm" class="btn btn-primary">
          <i class="mdi mdi-content-save me-1"></i>Enregistrer
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.timeline {
  position: relative;
  padding-left: 20px;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 8px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e3e6ea;
}

.timeline-item {
  position: relative;
  margin-bottom: 15px;
  padding-left: 25px;
}

.timeline-item::before {
  content: '';
  position: absolute;
  left: -7px;
  top: 5px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #fff;
  border: 2px solid #007bff;
}

.timeline-item.success::before {
  border-color: #28a745;
}

.timeline-item.warning::before {
  border-color: #ffc107;
}

.timeline-item.danger::before {
  border-color: #dc3545;
}
</style>

<script>
$(document).ready(function() {
  let currentAgentId = null;

  // Initialiser l'heure actuelle
  const now = new Date();
  const localDateTime = now.getFullYear() + '-' + 
    String(now.getMonth() + 1).padStart(2, '0') + '-' + 
    String(now.getDate()).padStart(2, '0') + 'T' + 
    String(now.getHours()).padStart(2, '0') + ':' + 
    String(now.getMinutes()).padStart(2, '0');
  $('input[name="event_time"]').val(localDateTime);

  // Actions rapides
  $('#markPresentBtn').on('click', function() {
    $('select[name="event_type"]').val('arrival');
    $('input[name="event_time"]').val(localDateTime);
    $('#attendanceForm').submit();
  });

  $('#markAbsentBtn').on('click', function() {
    $('select[name="event_type"]').val('absence');
    $('input[name="event_time"]').val(localDateTime);
    $('#attendanceForm').submit();
  });

  $('#checkOutBtn').on('click', function() {
    $('select[name="event_type"]').val('departure');
    $('input[name="event_time"]').val(localDateTime);
    $('#attendanceForm').submit();
  });

  // Soumission du formulaire
  $('#attendanceForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!currentAgentId) {
      toastr.error('Aucun agent sélectionné');
      return;
    }
    
    const formData = $(this).serialize();
    const eventType = $('select[name="event_type"]').val();
    
    let url;
    switch(eventType) {
      case 'arrival':
        url = `/electoral-agents/${currentAgentId}/mark-present`;
        break;
      case 'absence':
        url = `/electoral-agents/${currentAgentId}/mark-absent`;
        break;
      case 'departure':
        url = `/electoral-agents/${currentAgentId}/check-out`;
        break;
      default:
        url = `/electoral-agents/${currentAgentId}/attendance`;
        break;
    }
    
    $.post(url, formData)
      .done(function(response) {
        if (response.success) {
          $('#attendanceModal').modal('hide');
          toastr.success('Présence enregistrée avec succès');
          $('#agentsTable').DataTable().ajax.reload();
          
          // Réinitialiser le formulaire
          $('#attendanceForm')[0].reset();
          $('input[name="event_time"]').val(localDateTime);
        } else {
          toastr.error(response.message || 'Erreur lors de l\'enregistrement');
        }
      })
      .fail(function(xhr) {
        const errors = xhr.responseJSON?.errors;
        if (errors) {
          Object.keys(errors).forEach(key => {
            toastr.error(errors[key][0]);
          });
        } else {
          toastr.error('Erreur lors de l\'enregistrement');
        }
      });
  });

  // Chargement des données à l'ouverture du modal
  $('#attendanceModal').on('show.bs.modal', function() {
    const agentId = $(this).data('agent-id');
    currentAgentId = agentId;
    
    if (agentId) {
      loadAgentAttendanceData(agentId);
    }
  });

  function loadAgentAttendanceData(agentId) {
    // Charger les informations de l'agent
    $.get(`/electoral-agents/${agentId}`)
      .done(function(agent) {
        $('#attendanceAgentName').text(agent.first_name + ' ' + agent.last_name);
        $('#attendanceAgentStation').text(agent.voting_station ? agent.voting_station.name : 'Non affecté');
        
        // Mettre à jour le statut actuel
        updateCurrentStatus(agent.status, agent.last_activity_at);
        
        // Charger l'historique des présences
        loadAttendanceHistory(agentId);
      })
      .fail(function() {
        toastr.error('Impossible de charger les données de l\'agent');
      });
  }

  function updateCurrentStatus(status, lastActivity) {
    const statusBadge = $('#currentStatus');
    const statusTime = $('#statusTime');
    
    statusBadge.removeClass('bg-label-success bg-label-warning bg-label-danger bg-label-secondary');
    
    switch(status) {
      case 'active':
        statusBadge.addClass('bg-label-success').text('Présent');
        break;
      case 'inactive':
        statusBadge.addClass('bg-label-secondary').text('Inactif');
        break;
      case 'training':
        statusBadge.addClass('bg-label-warning').text('En Formation');
        break;
      case 'suspended':
        statusBadge.addClass('bg-label-danger').text('Suspendu');
        break;
      default:
        statusBadge.addClass('bg-label-secondary').text('Non défini');
        break;
    }
    
    if (lastActivity) {
      statusTime.text('Dernière activité: ' + new Date(lastActivity).toLocaleString());
    } else {
      statusTime.text('Aucune activité enregistrée');
    }
  }

  function loadAttendanceHistory(agentId) {
    $.get(`/electoral-agents/${agentId}/attendance-history`)
      .done(function(history) {
        const historyContainer = $('#attendanceHistory');
        historyContainer.empty();
        
        if (history.length === 0) {
          historyContainer.html('<p class="text-muted">Aucun historique disponible</p>');
          return;
        }
        
        history.forEach(function(item) {
          const itemClass = getTimelineItemClass(item.event_type);
          const eventIcon = getEventIcon(item.event_type);
          const eventTime = new Date(item.event_time).toLocaleString();
          
          const historyItem = `
            <div class="timeline-item ${itemClass}">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-1">
                    <i class="${eventIcon} me-1"></i>
                    ${getEventLabel(item.event_type)}
                  </h6>
                  <small class="text-muted">${eventTime}</small>
                  ${item.reason ? `<p class="mb-0 mt-1"><small>${item.reason}</small></p>` : ''}
                </div>
              </div>
            </div>
          `;
          
          historyContainer.append(historyItem);
        });
      })
      .fail(function() {
        $('#attendanceHistory').html('<p class="text-danger">Erreur lors du chargement de l\'historique</p>');
      });
  }

  function getTimelineItemClass(eventType) {
    switch(eventType) {
      case 'arrival':
      case 'break_end':
        return 'success';
      case 'break_start':
      case 'late_arrival':
        return 'warning';
      case 'absence':
      case 'early_departure':
        return 'danger';
      default:
        return '';
    }
  }

  function getEventIcon(eventType) {
    switch(eventType) {
      case 'arrival':
        return 'mdi mdi-login';
      case 'departure':
        return 'mdi mdi-logout';
      case 'break_start':
        return 'mdi mdi-pause';
      case 'break_end':
        return 'mdi mdi-play';
      case 'absence':
        return 'mdi mdi-close-circle';
      case 'late_arrival':
        return 'mdi mdi-clock-alert';
      case 'early_departure':
        return 'mdi mdi-clock-fast';
      default:
        return 'mdi mdi-clock';
    }
  }

  function getEventLabel(eventType) {
    switch(eventType) {
      case 'arrival':
        return 'Arrivée';
      case 'departure':
        return 'Départ';
      case 'break_start':
        return 'Début de pause';
      case 'break_end':
        return 'Fin de pause';
      case 'absence':
        return 'Absence';
      case 'late_arrival':
        return 'Arrivée tardive';
      case 'early_departure':
        return 'Départ anticipé';
      default:
        return 'Événement';
    }
  }

  // Réinitialisation du modal à la fermeture
  $('#attendanceModal').on('hidden.bs.modal', function() {
    $('#attendanceForm')[0].reset();
    $('input[name="event_time"]').val(localDateTime);
    currentAgentId = null;
  });
});

// Fonction globale pour ouvrir le modal depuis l'extérieur
function openAttendanceModal(agentId) {
  $('#attendanceModal').data('agent-id', agentId).modal('show');
}
</script>
