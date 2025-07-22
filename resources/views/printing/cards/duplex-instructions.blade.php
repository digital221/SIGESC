@extends('layouts.app')

@section('title', 'Instructions pour impression recto-verso')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Impression /</span> Instructions recto-verso
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Instructions pour l'impression recto-verso manuelle</h5>
                    <small class="text-muted float-end">Zebra ZXP Series 1</small>
                </div>
                <div class="card-body">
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

                    <div class="timeline mt-5">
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
                                            <td>Mauvais alignement recto-verso</td>
                                            <td>
                                                <ul class="mb-0">
                                                    <li>Assurez-vous que les cartes sont retournées de haut en bas, et non de gauche à droite</li>
                                                    <li>Vérifiez que le guide du bac d'alimentation est bien ajusté à la largeur des cartes</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Couleurs pâles ou manquantes</td>
                                            <td>
                                                <ul class="mb-0">
                                                    <li>Vérifiez le niveau d'encre/ruban de l'imprimante</li>
                                                    <li>Lancez un nettoyage des têtes d'impression</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Impression incomplète</td>
                                            <td>
                                                <ul class="mb-0">
                                                    <li>Vérifiez que le format de carte est correctement défini (86mm x 54mm)</li>
                                                    <li>Assurez-vous que la conception reste dans les marges de sécurité</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Bourrage papier</td>
                                            <td>
                                                <ul class="mb-0">
                                                    <li>Ouvrez l'imprimante et retirez doucement la carte coincée</li>
                                                    <li>Vérifiez qu'il n'y a pas de poussière ou de débris dans le mécanisme</li>
                                                    <li>N'utilisez que des cartes propres et non pliées</li>
                                                </ul>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
