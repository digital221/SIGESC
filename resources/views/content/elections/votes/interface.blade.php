@extends('layouts/layoutMaster')

@section('title', 'Interface de Vote - Bureau ' . $bureau->nom)

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-style')
<style>
.vote-interface {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  padding: 20px 0;
}

.vote-card {
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  border: none;
}

.candidate-card {
  border: 2px solid #e9ecef;
  border-radius: 10px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.candidate-card:hover {
  border-color: #007bff;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.candidate-card.selected {
  border-color: #28a745;
  background-color: #f8fff9;
}

.candidate-number {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  font-weight: bold;
  color: white;
}

.stats-card {
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  border: none;
}

.electeur-info {
  background: #f8f9fa;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 20px;
}

.vote-timer {
  font-size: 1.2em;
  font-weight: bold;
  color: #dc3545;
}
</style>
@endsection

@section('content')
<div class="vote-interface">
  <div class="container-fluid">
    <!-- Header avec informations bureau -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card vote-card">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="mb-1">
                  <i class="mdi mdi-vote text-primary me-2"></i>
                  Interface de Vote - {{ $bureau->nom }}
                </h4>
                <p class="mb-0 text-muted">
                  <i class="mdi mdi-map-marker me-1"></i>{{ $bureau->adresse_complete }}
                  <span class="mx-2">•</span>
                  <i class="mdi mdi-calendar me-1"></i>{{ $scrutin->election_date->format('d/m/Y') }}
                  <span class="mx-2">•</span>
                  <i class="mdi mdi-account me-1"></i>Agent: {{ $agent->user->name }}
                </p>
              </div>
              <div class="col-md-4 text-end">
                <div class="vote-timer" id="voteTimer">
                  <i class="mdi mdi-clock-outline me-1"></i>
                  <span id="currentTime"></span>
                </div>
                <small class="text-muted d-block">
                  Ouverture: {{ $bureau->heure_ouverture }} - Fermeture: {{ $bureau->heure_fermeture }}
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Panneau de gauche - Statistiques et vérification électeur -->
      <div class="col-lg-4">
        <!-- Statistiques temps réel -->
        <div class="card stats-card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-chart-line me-2"></i>Statistiques Temps Réel
            </h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-6">
                <div class="d-flex align-items-center">
                  <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-primary">
                      <i class="mdi mdi-account-group"></i>
                    </span>
                  </div>
                  <div>
                    <small class="text-muted d-block">Inscrits</small>
                    <h6 class="mb-0" id="electeursInscrits">{{ number_format($stats['electeurs_inscrits']) }}</h6>
                  </div>
                </div>
              </div>
              
              <div class="col-6">
                <div class="d-flex align-items-center">
                  <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-success">
                      <i class="mdi mdi-vote"></i>
                    </span>
                  </div>
                  <div>
                    <small class="text-muted d-block">Votes</small>
                    <h6 class="mb-0" id="votesEnregistres">{{ number_format($stats['votes_enregistres']) }}</h6>
                  </div>
                </div>
              </div>
              
              <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Participation</span>
                  <span class="fw-semibold text-success" id="tauxParticipation">{{ $stats['taux_participation'] }}%</span>
                </div>
                <div class="progress mt-1" style="height: 6px;">
                  <div class="progress-bar bg-success" id="progressParticipation" style="width: {{ $stats['taux_participation'] }}%"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Vérification électeur -->
        <div class="card vote-card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-account-search me-2"></i>Vérification Électeur
            </h5>
          </div>
          <div class="card-body">
            <form id="verificationForm">
              <div class="mb-3">
                <label class="form-label">Numéro d'Électeur</label>
                <div class="input-group">
                  <input type="text" id="numeroElecteur" class="form-control form-control-lg" placeholder="Saisir le numéro..." autofocus>
                  <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-magnify"></i>
                  </button>
                </div>
              </div>
            </form>
            
            <!-- Informations électeur -->
            <div id="electeurInfo" class="electeur-info d-none">
              <div class="d-flex align-items-center mb-3">
                <div class="avatar me-3">
                  <span class="avatar-initial rounded-circle bg-success">
                    <i class="mdi mdi-check"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-0" id="electeurNom"></h6>
                  <small class="text-muted" id="electeurDetails"></small>
                </div>
              </div>
              
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <small class="text-muted d-block">Âge</small>
                  <span id="electeurAge"></span>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Sexe</small>
                  <span id="electeurSexe"></span>
                </div>
              </div>
              
              <div class="mb-3">
                <small class="text-muted d-block">Adresse</small>
                <span id="electeurAdresse"></span>
              </div>
              
              <button type="button" class="btn btn-success w-100" id="procederVote">
                <i class="mdi mdi-vote me-1"></i>Procéder au Vote
              </button>
            </div>
            
            <!-- Message d'erreur -->
            <div id="electeurError" class="alert alert-danger d-none">
              <i class="mdi mdi-alert-circle me-1"></i>
              <span id="errorMessage"></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Panneau de droite - Interface de vote -->
      <div class="col-lg-8">
        <div class="card vote-card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="mdi mdi-ballot me-2"></i>Bulletin de Vote - {{ $scrutin->title }}
            </h5>
          </div>
          <div class="card-body">
            <!-- Instructions -->
            <div class="alert alert-info mb-4">
              <i class="mdi mdi-information me-2"></i>
              <strong>Instructions:</strong> Sélectionnez un candidat en cliquant sur sa carte, puis confirmez votre choix.
            </div>

            <!-- Liste des candidats -->
            <div id="candidatesList" class="row g-3">
              @foreach($candidats as $candidat)
              <div class="col-md-6">
                <div class="candidate-card p-3" data-candidate-id="{{ $candidat->id }}" onclick="selectCandidate({{ $candidat->id }})">
                  <div class="d-flex align-items-center">
                    <div class="candidate-number me-3" style="background-color: {{ $candidat->couleur_bulletin ?? '#007bff' }}">
                      {{ $candidat->numero_bulletin }}
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-1">{{ $candidat->nom }} {{ $candidat->prenom }}</h6>
                      <p class="mb-1 text-muted">{{ $candidat->parti_politique }}</p>
                      @if($candidat->slogan)
                      <small class="text-primary fst-italic">"{{ $candidat->slogan }}"</small>
                      @endif
                    </div>
                    @if($candidat->photo)
                    <div class="candidate-photo ms-2">
                      <img src="{{ Storage::url($candidat->photo) }}" alt="{{ $candidat->nom_complet }}" class="rounded" width="50" height="50">
                    </div>
                    @endif
                  </div>
                </div>
              </div>
              @endforeach
            </div>

            <!-- Boutons d'action -->
            <div class="row mt-4">
              <div class="col-md-6">
                <button type="button" class="btn btn-outline-secondary w-100" id="annulerVote" disabled>
                  <i class="mdi mdi-close me-1"></i>Annuler
                </button>
              </div>
              <div class="col-md-6">
                <button type="button" class="btn btn-success w-100" id="confirmerVote" disabled>
                  <i class="mdi mdi-check me-1"></i>Confirmer le Vote
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmationModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmation du Vote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <div class="mb-3">
          <i class="mdi mdi-vote text-success" style="font-size: 48px;"></i>
        </div>
        <h6 class="mb-2">Confirmez-vous ce vote ?</h6>
        <div class="alert alert-warning">
          <strong>Électeur:</strong> <span id="confirmElecteurNom"></span><br>
          <strong>Candidat choisi:</strong> <span id="confirmCandidatNom"></span>
        </div>
        <p class="text-muted small">Cette action est irréversible.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-success" id="finaliserVote">
          <i class="mdi mdi-check me-1"></i>Confirmer le Vote
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
let currentElecteur = null;
let selectedCandidate = null;

$(document).ready(function() {
  // Mise à jour de l'heure
  updateTime();
  setInterval(updateTime, 1000);
  
  // Mise à jour des statistiques
  updateStats();
  setInterval(updateStats, 30000); // Toutes les 30 secondes
  
  // Focus sur le champ numéro électeur
  $('#numeroElecteur').focus();
});

// Vérification électeur
$('#verificationForm').on('submit', function(e) {
  e.preventDefault();
  
  const numeroElecteur = $('#numeroElecteur').val().trim();
  if (!numeroElecteur) {
    showError('Veuillez saisir un numéro d\'électeur');
    return;
  }
  
  verifierElecteur(numeroElecteur);
});

function verifierElecteur(numeroElecteur) {
  $.ajax({
    url: '{{ route("elections.votes.verifier-electeur") }}',
    method: 'POST',
    data: {
      numero_electeur: numeroElecteur,
      bureau_id: {{ $bureau->id }},
      _token: '{{ csrf_token() }}'
    },
    beforeSend: function() {
      $('#verificationForm button').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i>');
    },
    success: function(response) {
      if (response.success) {
        showElecteurInfo(response.electeur);
        hideError();
      } else {
        showError(response.message);
        hideElecteurInfo();
      }
    },
    error: function() {
      showError('Erreur lors de la vérification');
      hideElecteurInfo();
    },
    complete: function() {
      $('#verificationForm button').prop('disabled', false).html('<i class="mdi mdi-magnify"></i>');
    }
  });
}

function showElecteurInfo(electeur) {
  currentElecteur = electeur;
  
  $('#electeurNom').text(electeur.nom_complet);
  $('#electeurDetails').text(`N° ${electeur.numero_electeur}`);
  $('#electeurAge').text(electeur.age + ' ans');
  $('#electeurSexe').text(electeur.sexe);
  $('#electeurAdresse').text(electeur.adresse);
  
  $('#electeurInfo').removeClass('d-none');
  $('#candidatesList').removeClass('opacity-50');
}

function hideElecteurInfo() {
  currentElecteur = null;
  $('#electeurInfo').addClass('d-none');
  $('#candidatesList').addClass('opacity-50');
  resetVote();
}

function showError(message) {
  $('#errorMessage').text(message);
  $('#electeurError').removeClass('d-none');
}

function hideError() {
  $('#electeurError').addClass('d-none');
}

// Sélection candidat
function selectCandidate(candidateId) {
  if (!currentElecteur) {
    Swal.fire('Attention', 'Veuillez d\'abord vérifier un électeur', 'warning');
    return;
  }
  
  // Désélectionner tous les candidats
  $('.candidate-card').removeClass('selected');
  
  // Sélectionner le candidat cliqué
  $(`.candidate-card[data-candidate-id="${candidateId}"]`).addClass('selected');
  
  selectedCandidate = candidateId;
  
  // Activer les boutons
  $('#annulerVote, #confirmerVote').prop('disabled', false);
}

// Annuler vote
$('#annulerVote').on('click', function() {
  resetVote();
});

function resetVote() {
  $('.candidate-card').removeClass('selected');
  selectedCandidate = null;
  $('#annulerVote, #confirmerVote').prop('disabled', true);
}

// Confirmer vote
$('#confirmerVote').on('click', function() {
  if (!currentElecteur || !selectedCandidate) {
    Swal.fire('Erreur', 'Électeur ou candidat non sélectionné', 'error');
    return;
  }
  
  // Récupérer les informations du candidat sélectionné
  const candidatCard = $(`.candidate-card[data-candidate-id="${selectedCandidate}"]`);
  const candidatNom = candidatCard.find('h6').text();
  
  $('#confirmElecteurNom').text(currentElecteur.nom_complet);
  $('#confirmCandidatNom').text(candidatNom);
  
  $('#confirmationModal').modal('show');
});

// Finaliser vote
$('#finaliserVote').on('click', function() {
  enregistrerVote();
});

function enregistrerVote() {
  $.ajax({
    url: '{{ route("elections.votes.enregistrer") }}',
    method: 'POST',
    data: {
      electeur_id: currentElecteur.id,
      candidat_id: selectedCandidate,
      bureau_id: {{ $bureau->id }},
      scrutin_id: {{ $scrutin->id }},
      _token: '{{ csrf_token() }}'
    },
    beforeSend: function() {
      $('#finaliserVote').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i>Enregistrement...');
    },
    success: function(response) {
      if (response.success) {
        $('#confirmationModal').modal('hide');
        
        Swal.fire({
          title: 'Vote Enregistré !',
          text: `Vote confirmé avec succès. Hash: ${response.hash_vote}`,
          icon: 'success',
          timer: 3000,
          showConfirmButton: false
        });
        
        // Réinitialiser l'interface
        setTimeout(() => {
          resetInterface();
          updateStats();
        }, 3000);
        
      } else {
        Swal.fire('Erreur', response.message, 'error');
      }
    },
    error: function() {
      Swal.fire('Erreur', 'Erreur lors de l\'enregistrement du vote', 'error');
    },
    complete: function() {
      $('#finaliserVote').prop('disabled', false).html('<i class="mdi mdi-check me-1"></i>Confirmer le Vote');
    }
  });
}

function resetInterface() {
  $('#numeroElecteur').val('').focus();
  hideElecteurInfo();
  hideError();
  resetVote();
}

// Procéder au vote (bouton dans les infos électeur)
$('#procederVote').on('click', function() {
  $('#candidatesList').removeClass('opacity-50');
  $('html, body').animate({
    scrollTop: $('#candidatesList').offset().top - 100
  }, 500);
});

// Mise à jour de l'heure
function updateTime() {
  const now = new Date();
  const timeString = now.toLocaleTimeString('fr-FR');
  $('#currentTime').text(timeString);
}

// Mise à jour des statistiques
function updateStats() {
  $.ajax({
    url: '{{ route("elections.bureaux.statistiques-temps-reel") }}',
    data: { bureau_id: {{ $bureau->id }} },
    success: function(response) {
      if (response.bureaux_details && response.bureaux_details.length > 0) {
        const bureau = response.bureaux_details.find(b => b.id === {{ $bureau->id }});
        if (bureau) {
          $('#votesEnregistres').text(bureau.votes.toLocaleString());
          $('#tauxParticipation').text(bureau.participation + '%');
          $('#progressParticipation').css('width', bureau.participation + '%');
        }
      }
    }
  });
}

// Raccourcis clavier
$(document).on('keydown', function(e) {
  // Échap pour annuler
  if (e.key === 'Escape') {
    if ($('#confirmationModal').hasClass('show')) {
      $('#confirmationModal').modal('hide');
    } else {
      resetVote();
    }
  }
  
  // Entrée pour confirmer
  if (e.key === 'Enter' && selectedCandidate && currentElecteur) {
    $('#confirmerVote').click();
  }
  
  // Chiffres pour sélectionner candidat
  if (e.key >= '1' && e.key <= '9' && currentElecteur) {
    const numero = parseInt(e.key);
    const candidat = $(`.candidate-card`).eq(numero - 1);
    if (candidat.length) {
      const candidateId = candidat.data('candidate-id');
      selectCandidate(candidateId);
    }
  }
});
</script>
@endsection
