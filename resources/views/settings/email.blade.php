@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Email')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js')}}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Configuration Email']
    ]" />

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-email-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">📧 Configuration Email SIGESC</h4>
                                <p class="text-muted mb-0">Paramètres de messagerie et notifications email</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" id="testEmailBtn">
                                <i class="mdi mdi-email-send-outline me-1"></i>
                                Tester Email
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-align-top mb-4">
                <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.index') }}">
                            <i class="bx bx-cog me-1"></i>{{ __('Général') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.consulate') }}">
                            <i class="bx bx-building me-1"></i>{{ __('Consulat') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.modules') }}">
                            <i class="bx bx-grid-alt me-1"></i>{{ __('Modules') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('settings.email') }}">
                            <i class="bx bx-envelope me-1"></i>{{ __('Email') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.security') }}">
                            <i class="bx bx-shield me-1"></i>{{ __('Sécurité') }}
                        </a>
                    </li>
                </ul>

                <!-- Email Configuration Form -->
                <form id="emailForm" method="POST" action="{{ route('settings.email.update') }}">
                    @csrf
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Configuration SMTP</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mail_mailer" class="form-label">Driver de messagerie</label>
                                    <select class="form-select" id="mail_mailer" name="mail_mailer">
                                        <option value="smtp" {{ (old('mail_mailer', $settings['mail_mailer'] ?? 'smtp') == 'smtp') ? 'selected' : '' }}>SMTP</option>
                                        <option value="sendmail" {{ (old('mail_mailer', $settings['mail_mailer'] ?? '') == 'sendmail') ? 'selected' : '' }}>Sendmail</option>
                                        <option value="mailgun" {{ (old('mail_mailer', $settings['mail_mailer'] ?? '') == 'mailgun') ? 'selected' : '' }}>Mailgun</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mail_host" class="form-label">Serveur SMTP</label>
                                    <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                           value="{{ old('mail_host', $settings['mail_host'] ?? 'smtp.gmail.com') }}" 
                                           placeholder="smtp.gmail.com">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mail_port" class="form-label">Port SMTP</label>
                                    <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                           value="{{ old('mail_port', $settings['mail_port'] ?? '587') }}" 
                                           placeholder="587">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mail_encryption" class="form-label">Chiffrement</label>
                                    <select class="form-select" id="mail_encryption" name="mail_encryption">
                                        <option value="tls" {{ (old('mail_encryption', $settings['mail_encryption'] ?? 'tls') == 'tls') ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ (old('mail_encryption', $settings['mail_encryption'] ?? '') == 'ssl') ? 'selected' : '' }}>SSL</option>
                                        <option value="" {{ (old('mail_encryption', $settings['mail_encryption'] ?? '') == '') ? 'selected' : '' }}>Aucun</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mail_username" class="form-label">Nom d'utilisateur</label>
                                    <input type="email" class="form-control" id="mail_username" name="mail_username" 
                                           value="{{ old('mail_username', $settings['mail_username'] ?? '') }}" 
                                           placeholder="votre-email@gmail.com">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mail_password" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                           value="{{ old('mail_password', $settings['mail_password'] ?? '') }}" 
                                           placeholder="••••••••••••">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Configuration des expéditeurs</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mail_from_address" class="form-label">Adresse expéditeur</label>
                                    <input type="email" class="form-control" id="mail_from_address" name="mail_from_address" 
                                           value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}" 
                                           placeholder="noreply@consulat-senegal.fr">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mail_from_name" class="form-label">Nom expéditeur</label>
                                    <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" 
                                           value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}" 
                                           placeholder="SIGESC - Consulat du Sénégal">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Notifications Email</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" 
                                               {{ (old('email_notifications', $settings['email_notifications'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_notifications">
                                            Notifications email activées
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="email_on_card_status" name="email_on_card_status" 
                                               {{ (old('email_on_card_status', $settings['email_on_card_status'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_on_card_status">
                                            Email changement statut carte
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="email_on_appointment" name="email_on_appointment" 
                                               {{ (old('email_on_appointment', $settings['email_on_appointment'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_on_appointment">
                                            Email rappel rendez-vous
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="mdi mdi-content-save me-1"></i>
                            Enregistrer la configuration
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="mdi mdi-refresh me-1"></i>
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Test Email Modal -->
    <div class="modal fade" id="testEmailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test de configuration email</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="testEmailForm">
                        <div class="mb-3">
                            <label for="test_email" class="form-label">Adresse email de test</label>
                            <input type="email" class="form-control" id="test_email" name="test_email" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="sendTestEmail">Envoyer test</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Test email button
    $('#testEmailBtn').click(function() {
        $('#testEmailModal').modal('show');
    });

    // Send test email
    $('#sendTestEmail').click(function() {
        var email = $('#test_email').val();
        if (!email) {
            alert('Veuillez saisir une adresse email');
            return;
        }

        $.ajax({
            url: '{{ route("settings.email.test") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                email: email
            },
            success: function(response) {
                if (response.success) {
                    alert('Email de test envoyé avec succès !');
                    $('#testEmailModal').modal('hide');
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors de l\'envoi de l\'email de test');
            }
        });
    });
});
</script>
@endsection
