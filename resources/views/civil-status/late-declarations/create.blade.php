@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Nouvelle Déclaration Tardive')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-clock-alert-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🇸🇳 Nouvelle Déclaration Tardive</h4>
                                <p class="text-muted mb-0">Déclaration d'acte au-delà du délai légal</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-label-primary me-2">Étape 1/4</span>
                                <div class="progress" style="width: 120px; height: 6px;">
                                    <div class="progress-bar" role="progressbar" style="width: 25%"></div>
                                </div>
                                <span class="ms-2 text-muted">25%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('civil-status.late-declarations.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-lg-8">
                        <!-- Informations générales -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-primary rounded-circle">
                                            <i class="mdi mdi-information-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Informations générales</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select" id="declaration_type" name="declaration_type" required>
                                                <option value="">Sélectionner le type</option>
                                                <option value="birth">Naissance tardive</option>
                                                <option value="marriage">Mariage tardif</option>
                                                <option value="death">Décès tardif</option>
                                                <option value="recognition">Reconnaissance tardive</option>
                                            </select>
                                            <label for="declaration_type">Type de déclaration *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="event_date" name="event_date" required>
                                            <label for="event_date">Date de l'événement *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="event_location" name="event_location" required>
                                            <label for="event_location">Lieu de l'événement *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="delay_days" name="delay_days" readonly>
                                            <label for="delay_days">Retard (en jours)</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="delay_reason" name="delay_reason" style="height: 120px" required></textarea>
                                            <label for="delay_reason">Motif du retard *</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du demandeur -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-success rounded-circle">
                                            <i class="mdi mdi-account-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Informations du demandeur</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="applicant_first_name" name="applicant_first_name" required>
                                            <label for="applicant_first_name">Prénom *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="applicant_last_name" name="applicant_last_name" required>
                                            <label for="applicant_last_name">Nom de famille *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-select" id="relationship_to_subject" name="relationship_to_subject" required>
                                                <option value="">Lien avec la personne concernée</option>
                                                <option value="self">Moi-même</option>
                                                <option value="parent">Parent</option>
                                                <option value="spouse">Conjoint(e)</option>
                                                <option value="child">Enfant</option>
                                                <option value="sibling">Frère/Sœur</option>
                                                <option value="legal_representative">Représentant légal</option>
                                                <option value="other">Autre</option>
                                            </select>
                                            <label for="relationship_to_subject">Qualité du demandeur *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="applicant_phone" name="applicant_phone" required>
                                            <label for="applicant_phone">Téléphone *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="applicant_email" name="applicant_email" required>
                                            <label for="applicant_email">Email *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="applicant_nationality" name="applicant_nationality" value="Sénégalaise" required>
                                            <label for="applicant_nationality">Nationalité *</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="applicant_address" name="applicant_address" style="height: 80px" required></textarea>
                                            <label for="applicant_address">Adresse complète *</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails spécifiques -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-warning rounded-circle">
                                            <i class="mdi mdi-file-document-outline mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Détails spécifiques</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Détails pour naissance tardive -->
                                <div id="birth-details" class="declaration-details d-none">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="child_first_name" name="child_first_name">
                                                <label for="child_first_name">Prénom de l'enfant</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="child_last_name" name="child_last_name">
                                                <label for="child_last_name">Nom de l'enfant</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select" id="child_gender" name="child_gender">
                                                    <option value="">Sexe</option>
                                                    <option value="male">Masculin</option>
                                                    <option value="female">Féminin</option>
                                                </select>
                                                <label for="child_gender">Sexe</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="time" class="form-control" id="birth_time" name="birth_time">
                                                <label for="birth_time">Heure de naissance</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Détails pour mariage tardif -->
                                <div id="marriage-details" class="declaration-details d-none">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="spouse1_name" name="spouse1_name">
                                                <label for="spouse1_name">Nom du premier époux</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="spouse2_name" name="spouse2_name">
                                                <label for="spouse2_name">Nom du second époux</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Détails pour décès tardif -->
                                <div id="death-details" class="declaration-details d-none">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="deceased_name" name="deceased_name">
                                                <label for="deceased_name">Nom du défunt</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="date" class="form-control" id="deceased_birth_date" name="deceased_birth_date">
                                                <label for="deceased_birth_date">Date de naissance du défunt</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Message par défaut -->
                                <div id="no-type-selected" class="text-center py-4">
                                    <div class="avatar avatar-lg mx-auto mb-3">
                                        <div class="avatar-initial bg-label-secondary rounded-circle">
                                            <i class="mdi mdi-information-outline mdi-36px"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-1">Sélectionnez un type de déclaration</h6>
                                    <p class="text-muted mb-0">Choisissez le type pour afficher les champs spécifiques</p>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-initial bg-label-info rounded-circle">
                                            <i class="mdi mdi-paperclip mdi-20px"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Documents justificatifs</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    <div class="form-text">
                                        <i class="mdi mdi-information-outline me-1"></i>
                                        Formats acceptés : PDF, JPG, PNG, DOC, DOCX. Taille max : 5MB par fichier.
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">Documents requis :</h6>
                                    <ul class="mb-0">
                                        <li>Justificatifs prouvant l'événement</li>
                                        <li>Pièces d'identité des personnes concernées</li>
                                        <li>Justification du retard</li>
                                        <li>Témoignages (si disponibles)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Résumé -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-calculator me-2"></i>
                                    Résumé de la demande
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Numéro de référence</span>
                                    <span class="fw-bold text-primary">DT-2025-AMB-0001</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Frais consulaires</span>
                                    <span class="fw-bold text-success">40€</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Frais de retard</span>
                                    <span class="fw-bold text-warning">15€</span>
                                </div>
                                <hr>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-heading">Total à payer</span>
                                    <span class="fw-bold text-primary h5 mb-0">55€</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="text-muted">Délai de traitement</span>
                                    <span class="fw-medium">20-30 jours</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-muted">Validité</span>
                                    <span class="fw-medium">Permanente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-cog-outline me-2"></i>
                                    Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-send-outline me-2"></i>Soumettre la demande
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="saveDraft()">
                                        <i class="mdi mdi-content-save-edit-outline me-2"></i>Sauvegarder brouillon
                                    </button>
                                    <a href="{{ route('civil-status.late-declarations.index') }}" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-arrow-left me-2"></i>Retour à la liste
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('page-script')
        <script>
            $(document).ready(function() {
                $('.form-select').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });

                $('#event_date').flatpickr({
                    dateFormat: 'Y-m-d',
                    maxDate: 'today'
                });

                $('#declaration_type').on('change', function() {
                    const type = $(this).val();
                    $('.declaration-details').addClass('d-none');
                    $('#no-type-selected').removeClass('d-none');

                    if (type) {
                        $('#no-type-selected').addClass('d-none');
                        $(`#${type}-details`).removeClass('d-none');
                    }
                });
            });

            function saveDraft() {
                Swal.fire({
                    title: 'Sauvegarder comme brouillon',
                    text: 'Voulez-vous sauvegarder cette déclaration comme brouillon ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#17a2b8',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, sauvegarder',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Brouillon sauvegardé !',
                            'Votre déclaration a été sauvegardée comme brouillon.',
                            'success'
                        );
                    }
                });
            }
        </script>
    @endpush
@endsection
