<!-- Modal Évaluation Performance -->
<div class="modal fade" id="performanceModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-star me-2"></i>Évaluation de Performance
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="performanceForm">
        @csrf
        <div class="modal-body">
          <!-- Informations de l'agent -->
          <div class="card mb-4">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="avatar avatar-lg me-3">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    <i class="mdi mdi-account mdi-24px"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0" id="agentName">Agent sélectionné</h6>
                  <small class="text-muted" id="agentRole">Rôle</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Critères d'évaluation -->
          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label">Ponctualité</label>
              <div class="rating-container">
                <div class="rating" data-criterion="punctuality">
                  <input type="radio" name="punctuality" value="5" id="punct5">
                  <label for="punct5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="punctuality" value="4" id="punct4">
                  <label for="punct4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="punctuality" value="3" id="punct3">
                  <label for="punct3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="punctuality" value="2" id="punct2">
                  <label for="punct2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="punctuality" value="1" id="punct1">
                  <label for="punct1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Respect des horaires</small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Professionnalisme</label>
              <div class="rating-container">
                <div class="rating" data-criterion="professionalism">
                  <input type="radio" name="professionalism" value="5" id="prof5">
                  <label for="prof5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="professionalism" value="4" id="prof4">
                  <label for="prof4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="professionalism" value="3" id="prof3">
                  <label for="prof3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="professionalism" value="2" id="prof2">
                  <label for="prof2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="professionalism" value="1" id="prof1">
                  <label for="prof1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Attitude et comportement</small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Compétence Technique</label>
              <div class="rating-container">
                <div class="rating" data-criterion="technical_skills">
                  <input type="radio" name="technical_skills" value="5" id="tech5">
                  <label for="tech5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="technical_skills" value="4" id="tech4">
                  <label for="tech4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="technical_skills" value="3" id="tech3">
                  <label for="tech3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="technical_skills" value="2" id="tech2">
                  <label for="tech2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="technical_skills" value="1" id="tech1">
                  <label for="tech1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Maîtrise des procédures</small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Communication</label>
              <div class="rating-container">
                <div class="rating" data-criterion="communication">
                  <input type="radio" name="communication" value="5" id="comm5">
                  <label for="comm5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="communication" value="4" id="comm4">
                  <label for="comm4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="communication" value="3" id="comm3">
                  <label for="comm3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="communication" value="2" id="comm2">
                  <label for="comm2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="communication" value="1" id="comm1">
                  <label for="comm1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Relation avec les électeurs</small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Travail d'Équipe</label>
              <div class="rating-container">
                <div class="rating" data-criterion="teamwork">
                  <input type="radio" name="teamwork" value="5" id="team5">
                  <label for="team5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="teamwork" value="4" id="team4">
                  <label for="team4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="teamwork" value="3" id="team3">
                  <label for="team3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="teamwork" value="2" id="team2">
                  <label for="team2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="teamwork" value="1" id="team1">
                  <label for="team1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Collaboration avec l'équipe</small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Respect des Procédures</label>
              <div class="rating-container">
                <div class="rating" data-criterion="procedures">
                  <input type="radio" name="procedures" value="5" id="proc5">
                  <label for="proc5" title="Excellent"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="procedures" value="4" id="proc4">
                  <label for="proc4" title="Très bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="procedures" value="3" id="proc3">
                  <label for="proc3" title="Bien"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="procedures" value="2" id="proc2">
                  <label for="proc2" title="Moyen"><i class="mdi mdi-star"></i></label>
                  <input type="radio" name="procedures" value="1" id="proc1">
                  <label for="proc1" title="Insuffisant"><i class="mdi mdi-star"></i></label>
                </div>
                <small class="text-muted">Application des règles</small>
              </div>
            </div>
          </div>

          <!-- Score global calculé -->
          <div class="mt-4">
            <div class="card bg-light">
              <div class="card-body text-center">
                <h4 class="mb-2">Score Global</h4>
                <div class="d-flex justify-content-center align-items-center">
                  <div class="progress me-3" style="width: 200px; height: 8px;">
                    <div class="progress-bar" id="globalScore" role="progressbar" style="width: 0%"></div>
                  </div>
                  <span class="h5 mb-0" id="scoreText">0%</span>
                </div>
                <small class="text-muted mt-2 d-block" id="scoreLabel">Aucune évaluation</small>
              </div>
            </div>
          </div>

          <!-- Commentaires -->
          <div class="mt-4">
            <label class="form-label">Commentaires et Recommandations</label>
            <textarea class="form-control" name="comments" rows="4" placeholder="Observations, points forts, axes d'amélioration..."></textarea>
          </div>

          <!-- Actions recommandées -->
          <div class="mt-3">
            <label class="form-label">Actions Recommandées</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="actions[]" value="training" id="actionTraining">
              <label class="form-check-label" for="actionTraining">
                Formation complémentaire
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="actions[]" value="promotion" id="actionPromotion">
              <label class="form-check-label" for="actionPromotion">
                Promotion/Responsabilités supplémentaires
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="actions[]" value="warning" id="actionWarning">
              <label class="form-check-label" for="actionWarning">
                Avertissement/Mise en garde
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="actions[]" value="reassignment" id="actionReassignment">
              <label class="form-check-label" for="actionReassignment">
                Réaffectation
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save me-1"></i>Enregistrer l'Évaluation
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.rating {
  display: flex;
  flex-direction: row-reverse;
  justify-content: flex-end;
}

.rating input {
  display: none;
}

.rating label {
  cursor: pointer;
  width: 25px;
  height: 25px;
  display: block;
  background: transparent;
  color: #ccc;
  font-size: 20px;
  line-height: 1;
  transition: color 0.2s;
}

.rating label:hover,
.rating label:hover ~ label,
.rating input:checked ~ label {
  color: #ffc107;
}

.rating-container {
  text-align: center;
}
</style>

<script>
$(document).ready(function() {
  // Calcul du score global en temps réel
  $('input[type="radio"]').on('change', function() {
    calculateGlobalScore();
  });

  function calculateGlobalScore() {
    const criteria = ['punctuality', 'professionalism', 'technical_skills', 'communication', 'teamwork', 'procedures'];
    let totalScore = 0;
    let ratedCriteria = 0;

    criteria.forEach(criterion => {
      const value = $(`input[name="${criterion}"]:checked`).val();
      if (value) {
        totalScore += parseInt(value);
        ratedCriteria++;
      }
    });

    if (ratedCriteria > 0) {
      const averageScore = totalScore / ratedCriteria;
      const percentage = (averageScore / 5) * 100;
      
      $('#globalScore').css('width', percentage + '%');
      $('#scoreText').text(Math.round(percentage) + '%');
      
      // Couleur et label selon le score
      const progressBar = $('#globalScore');
      progressBar.removeClass('bg-danger bg-warning bg-info bg-success');
      
      if (percentage >= 80) {
        progressBar.addClass('bg-success');
        $('#scoreLabel').text('Excellent');
      } else if (percentage >= 60) {
        progressBar.addClass('bg-info');
        $('#scoreLabel').text('Bien');
      } else if (percentage >= 40) {
        progressBar.addClass('bg-warning');
        $('#scoreLabel').text('Moyen');
      } else {
        progressBar.addClass('bg-danger');
        $('#scoreLabel').text('Insuffisant');
      }
    } else {
      $('#globalScore').css('width', '0%');
      $('#scoreText').text('0%');
      $('#scoreLabel').text('Aucune évaluation');
    }
  }

  // Soumission du formulaire d'évaluation
  $('#performanceForm').on('submit', function(e) {
    e.preventDefault();
    
    const agentId = $('#performanceModal').data('agent-id');
    const formData = $(this).serialize();
    
    $.post(`/electoral-agents/${agentId}/rate-performance`, formData)
      .done(function(response) {
        if (response.success) {
          $('#performanceModal').modal('hide');
          toastr.success('Évaluation enregistrée avec succès');
          $('#agentsTable').DataTable().ajax.reload();
          
          // Réinitialiser le formulaire
          $('#performanceForm')[0].reset();
          calculateGlobalScore();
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

  // Réinitialisation du modal à la fermeture
  $('#performanceModal').on('hidden.bs.modal', function() {
    $('#performanceForm')[0].reset();
    calculateGlobalScore();
  });

  // Chargement des informations de l'agent
  $('#performanceModal').on('show.bs.modal', function() {
    const agentId = $(this).data('agent-id');
    
    // Charger les informations de l'agent
    $.get(`/electoral-agents/${agentId}`)
      .done(function(agent) {
        $('#agentName').text(agent.first_name + ' ' + agent.last_name);
        $('#agentRole').text(agent.role);
      });
  });
});
</script>
