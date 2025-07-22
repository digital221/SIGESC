<!-- Modal d'instructions pour impression recto-verso -->
<div class="modal fade" id="duplexInstructionsModal" tabindex="-1" aria-labelledby="duplexInstructionsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="duplexInstructionsModalLabel">
          <i class="mdi mdi-information-outline me-1"></i>Instructions pour l'impression recto-verso
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-primary" role="alert">
          <div class="d-flex gap-3">
            <div class="flex-shrink-0">
              <i class="mdi mdi-information-outline mdi-36px"></i>
            </div>
            <div>
              <h6 class="alert-heading fw-bold mb-1">Impression en deux étapes</h6>
              <p>
                Votre imprimante Zebra ZXP Series 1 ne dispose pas du module d'impression recto-verso automatique.
                L'impression des cartes consulaires doit donc se faire en deux étapes distinctes.
              </p>
            </div>
          </div>
        </div>

        <div class="timeline mt-4">
          <div class="timeline-item timeline-item-primary mb-4">
            <span class="timeline-indicator timeline-indicator-primary">
              <i class="mdi mdi-numeric-1"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Impression du Recto</h6>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div>
                  <p class="mb-3">
                    Commencez par imprimer le recto (face avant) de toutes vos cartes.
                  </p>
                  <ol class="mb-3">
                    <li class="mb-1">Assurez-vous que le bac d'alimentation contient suffisamment de cartes vierges</li>
                    <li class="mb-1">Sur l'écran d'impression, sélectionnez "Recto seulement"</li>
                    <li class="mb-1">Cliquez sur "Imprimer" pour lancer l'impression du recto</li>
                    <li class="mb-1">Attendez que toutes les cartes soient imprimées et récupérez-les dans le bac de sortie</li>
                  </ol>
                </div>
                <div class="text-end">
                  <img src="{{ asset('images/card-front-instruction.jpg') }}" alt="Instruction recto" class="img-fluid rounded" style="max-width: 200px;">
                </div>
              </div>
            </div>
          </div>

          <div class="timeline-item timeline-item-success mb-4">
            <span class="timeline-indicator timeline-indicator-success">
              <i class="mdi mdi-numeric-2"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Préparation des cartes pour le verso</h6>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div>
                  <div class="alert alert-warning">
                    <h6 class="alert-heading mb-1">Attention à l'orientation</h6>
                    <p class="mb-0">L'orientation correcte des cartes est essentielle pour l'impression du verso !</p>
                  </div>
                  <p class="my-3">Suivez ces étapes avec précaution :</p>
                  <ol>
                    <li class="mb-1">Prenez toutes les cartes avec le recto imprimé</li>
                    <li class="mb-1">Retournez-les <strong>de haut en bas</strong> (et non de gauche à droite)</li>
                    <li class="mb-1">Placez-les dans le bac d'alimentation</li>
                    <li class="mb-1">Vérifiez que le bord qui était en haut lors de l'impression du recto entre en premier dans l'imprimante</li>
                  </ol>
                </div>
                <div class="text-end">
                  <img src="{{ asset('images/card-flip-instruction.jpg') }}" alt="Instruction retournement" class="img-fluid rounded" style="max-width: 200px;">
                </div>
              </div>
            </div>
          </div>

          <div class="timeline-item timeline-item-info mb-4">
            <span class="timeline-indicator timeline-indicator-info">
              <i class="mdi mdi-numeric-3"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Impression du Verso</h6>
              </div>
              <div class="d-flex justify-content-between flex-wrap mb-2">
                <div>
                  <p class="mb-3">
                    Procédez maintenant à l'impression du verso des cartes.
                  </p>
                  <ol class="mb-3">
                    <li class="mb-1">Retournez à la page d'impression</li>
                    <li class="mb-1">Sélectionnez "Verso seulement"</li>
                    <li class="mb-1">Cliquez sur "Imprimer" pour lancer l'impression du verso</li>
                    <li class="mb-1">Récupérez vos cartes complètes dans le bac de sortie</li>
                  </ol>
                </div>
                <div class="text-end">
                  <img src="{{ asset('images/card-back-instruction.jpg') }}" alt="Instruction verso" class="img-fluid rounded" style="max-width: 200px;">
                </div>
              </div>
            </div>
          </div>

          <div class="timeline-item timeline-item-dark">
            <span class="timeline-indicator timeline-indicator-dark">
              <i class="mdi mdi-check"></i>
            </span>
            <div class="timeline-event">
              <div class="timeline-header border-bottom mb-3">
                <h6 class="mb-0">Vérification finale</h6>
              </div>
              <div class="d-flex justify-content-between flex-wrap">
                <div>
                  <p>Avant de remettre les cartes aux citoyens :</p>
                  <ul>
                    <li>Vérifiez que le recto et le verso sont correctement alignés</li>
                    <li>Vérifiez que toutes les informations sont lisibles</li>
                    <li>Assurez-vous que le code QR au verso est scannable</li>
                    <li>Laissez sécher l'encre pendant 15-20 secondes avant manipulation</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card mt-4 border-warning">
          <div class="card-header bg-warning text-white">
            <h5 class="mb-0">Résolution des problèmes courants</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Problème</th>
                    <th>Solution</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Le verso est imprimé à l'envers</td>
                    <td>Vérifiez que vous avez retourné la carte de <strong>haut en bas</strong>, pas de gauche à droite</td>
                  </tr>
                  <tr>
                    <td>L'imprimante émet un bip d'erreur</td>
                    <td>Vérifiez qu'il reste suffisamment de ruban et de cartes dans les bacs</td>
                  </tr>
                  <tr>
                    <td>L'impression est incomplète ou floue</td>
                    <td>Nettoyez les têtes d'impression avec une carte de nettoyage</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="mdi mdi-close me-1"></i>Fermer
        </button>
        <a href="#" id="printInstructions" class="btn btn-primary">
          <i class="mdi mdi-printer me-1"></i>Imprimer ces instructions
        </a>
      </div>
    </div>
  </div>
</div>
