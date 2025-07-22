@extends('layouts/contentNavbarLayout')

@section('title', 'SENID - Paramètres Système')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/js/notification-templates.js') }}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
            ['label' => 'Paramètres', 'route' => 'settings.index'],
            ['label' => 'Général']
        ]" />

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="mdi mdi-alert-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-cog-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">⚙️ Paramètres Système SENID</h4>
                                <p class="text-muted mb-0">Configuration générale du système consulaire</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour au tableau de bord
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">⚙️ Paramètres Système SENID</h4>
                            <p class="text-muted mb-0">Configuration générale du système consulaire</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-warning" onclick="resetToDefaults()">
                                <i class="mdi mdi-restore me-1"></i>Valeurs par défaut
                            </button>
                            <button type="button" class="btn btn-primary" onclick="saveAllSettings()">
                                <i class="mdi mdi-check me-1"></i>Sauvegarder tout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
        <li class="nav-item">
            <a class="nav-link active" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#general-tab">
                <i class="mdi mdi-cog-outline mdi-20px me-1"></i>Général
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('settings.consulate') }}">
                <i class="mdi mdi-office-building mdi-20px me-1"></i>Consulat
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#email-tab">
                <i class="mdi mdi-email-outline mdi-20px me-1"></i>Email
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#security-tab">
                <i class="mdi mdi-shield-outline mdi-20px me-1"></i>Sécurité
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#notifications-tab">
                <i class="mdi mdi-bell-outline mdi-20px me-1"></i>Notifications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#cards-tab">
                <i class="mdi mdi-credit-card-outline mdi-20px me-1"></i>Cartes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#backup-tab">
                <i class="mdi mdi-backup-restore mdi-20px me-1"></i>Sauvegarde
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('settings.whatsapp') }}">
                <i class="mdi mdi-whatsapp mdi-20px me-1"></i>WhatsApp
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab"
                data-bs-target="#notification-templates-tab">
                <i class="mdi mdi-email-edit-outline mdi-20px me-1"></i>Templates de notification
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Général -->
        <div class="tab-pane fade show active" id="general-tab">
            <div class="row">
                <div class="col-xl-8">
                    <div class="card mb-4">
                        <h4 class="card-header">Informations générales</h4>
                        <div class="card-body">
                            <form id="generalSettingsForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="app_name" name="app_name" class="form-control"
                                                value="SENID" readonly disabled />
                                            <label for="app_name">Nom de l'application</label>
                                        </div>
                                        <div class="form-text">Le nom de l'application ne peut pas être modifié</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="app_version" name="app_version" class="form-control"
                                                value="1.0.0" readonly />
                                            <label for="app_version">Version</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating form-floating-outline">
                                            <textarea id="app_description" name="app_description" class="form-control"
                                                style="height: 100px;">Système de gestion des cartes d'identité consulaires sénégalaises</textarea>
                                            <label for="app_description">Description</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="default_language" name="default_language" class="form-select">
                                                <option value="fr" selected>Français</option>
                                                <option value="en">English</option>
                                                <option value="ar">العربية</option>
                                            </select>
                                            <label for="default_language">Langue par défaut</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="default_timezone" name="default_timezone" class="form-select">
                                                <option value="Africa/Dakar" selected>Dakar (GMT+0)</option>
                                                <option value="Europe/Paris">Paris (GMT+1)</option>
                                                <option value="America/New_York">New York (GMT-5)</option>
                                            </select>
                                            <label for="default_timezone">Fuseau horaire</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="date_format" name="date_format" class="form-select">
                                                <option value="d/m/Y" selected>DD/MM/YYYY</option>
                                                <option value="m/d/Y">MM/DD/YYYY</option>
                                                <option value="Y-m-d">YYYY-MM-DD</option>
                                            </select>
                                            <label for="date_format">Format de date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="currency" name="currency" class="form-select">
                                                <option value="XOF" selected>Franc CFA (XOF)</option>
                                                <option value="EUR">Euro (EUR)</option>
                                                <option value="USD">Dollar US (USD)</option>
                                            </select>
                                            <label for="currency">Devise</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="mdi mdi-check me-1"></i>Sauvegarder
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="mdi mdi-reload me-1"></i>Réinitialiser
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card">
                        <h5 class="card-header">Logo de l'application</h5>
                        <div class="card-body text-center">
                            <img src="{{asset('assets/img/logosn.png')}}" alt="Logo SENID" class="img-fluid mb-3"
                                style="max-height: 120px;">
                            <div class="alert alert-info">
                                <i class="mdi mdi-information me-1"></i>
                                Le logo de l'application SENID ne peut pas être modifié
                            </div>
                            <div class="form-text mt-2">Logo officiel du système SENID</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Onglet Email -->
        <div class="tab-pane fade" id="email-tab">
            <div class="card">
                <h4 class="card-header">Configuration Email</h4>
                <div class="card-body">
                    <form id="emailSettingsForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="mail_driver" name="mail_driver" class="form-select">
                                        <option value="smtp" selected>SMTP</option>
                                        <option value="sendmail">Sendmail</option>
                                        <option value="mailgun">Mailgun</option>
                                        <option value="office365">Microsoft Office 365</option>
                                    </select>
                                    <label for="mail_driver">Driver Email</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="mail_host" name="mail_host" class="form-control"
                                        value="smtp.gmail.com" />
                                    <label for="mail_host">Serveur SMTP</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="mail_port" name="mail_port" class="form-control" value="587" />
                                    <label for="mail_port">Port SMTP</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="mail_encryption" name="mail_encryption" class="form-select">
                                        <option value="tls" selected>TLS</option>
                                        <option value="ssl">SSL</option>
                                        <option value="">Aucun</option>
                                    </select>
                                    <label for="mail_encryption">Chiffrement</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" id="mail_username" name="mail_username" class="form-control" />
                                    <label for="mail_username">Nom d'utilisateur</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="password" id="mail_password" name="mail_password" class="form-control" />
                                    <label for="mail_password">Mot de passe</label>
                                </div>
                            </div>
                            
                            <!-- Champs pour Office 365 OAuth -->
                            <div id="office365Fields" class="col-12" style="display: none;">
                                <div class="card my-3 border border-info">
                                    <div class="card-header bg-info-subtle">
                                        <h5 class="mb-0">
                                            <i class="mdi mdi-microsoft-office me-2"></i>Configuration Microsoft 365 OAuth
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">
                                            <h6><i class="mdi mdi-information-outline me-1"></i> Guide de configuration OAuth pour Microsoft 365</h6>
                                            <ol class="mb-0 ps-3">
                                                <li>Connectez-vous au <a href="https://portal.azure.com" target="_blank">portail Microsoft Entra ID</a> (anciennement Azure AD)</li>
                                                <li>Accédez à "Inscriptions d'applications" > "Nouvelle inscription"</li>
                                                <li>Nommez votre application et sélectionnez <strong>"Comptes dans cet annuaire d'organisation uniquement"</strong></li>
                                                <li>Dans "URI de redirection", sélectionnez <strong>"Web"</strong> et ajoutez l'URL suivant: <code>{{ url('/settings/oauth/callback') }}</code></li>
                                                <li>Une fois l'application créée, notez l'<strong>ID d'application (client)</strong> et l'<strong>ID d'annuaire (tenant)</strong></li>
                                                <li>Dans "Certificats & secrets", créez un nouveau <strong>secret client</strong> et notez sa valeur</li>
                                                <li>Dans "Autorisations d'API", ajoutez les permissions <strong>Microsoft Graph</strong>: <code>SMTP.Send</code>, <code>Mail.Send</code></li>
                                                <li>Cliquez sur "Accorder le consentement administrateur" pour ces autorisations</li>
                                            </ol>
                                        </div>
                                        
                                        <h6 class="mb-3"><i class="mdi mdi-key-outline me-1"></i>Identifiants OAuth</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="office365_tenant_id" name="office365_tenant_id" class="form-control" placeholder="11111111-1111-1111-1111-111111111111" />
                                                    <label for="office365_tenant_id">ID Tenant (Directory ID)</label>
                                                    <div class="form-text">Trouvé dans la page "Vue d'ensemble" de votre application</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="office365_client_id" name="office365_client_id" class="form-control" placeholder="22222222-2222-2222-2222-222222222222" />
                                                    <label for="office365_client_id">ID Client (Application ID)</label>
                                                    <div class="form-text">Trouvé dans la page "Vue d'ensemble" de votre application</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="password" id="office365_client_secret" name="office365_client_secret" class="form-control" />
                                                    <label for="office365_client_secret">Secret client</label>
                                                    <div class="form-text">Généré dans "Certificats & secrets". Copiez-le immédiatement car il n'est visible qu'une seule fois</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="office365_redirect_uri" name="office365_redirect_uri" class="form-control" value="{{ url('/settings/oauth/callback') }}" readonly />
                                                    <label for="office365_redirect_uri">URI de redirection</label>
                                                    <div class="form-text">Doit correspondre exactement à l'URI configuré dans Azure</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3"><i class="mdi mdi-email-outline me-1"></i>Configuration de l'envoi d'emails</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="email" id="office365_from_email" name="office365_from_email" class="form-control" />
                                                    <label for="office365_from_email">Adresse email d'envoi</label>
                                                    <div class="form-text">Email autorisé à envoyer des messages dans votre organisation</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" id="office365_from_name" name="office365_from_name" class="form-control" value="SENID - Consulat du Sénégal" />
                                                    <label for="office365_from_name">Nom d'affichage</label>
                                                    <div class="form-text">Le nom qui s'affichera comme expéditeur des emails</div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="alert alert-warning">
                                                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                                                    Après avoir enregistré cette configuration, cliquez sur le bouton "Tester la configuration" pour vérifier la connexion et authentifier l'application avec Microsoft 365.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="mdi mdi-check me-1"></i>Sauvegarder
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="testEmailConfig()">
                                <i class="mdi mdi-email-check me-1"></i>Tester la configuration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Onglet Sécurité -->
        <div class="tab-pane fade" id="security-tab">
            <div class="card">
                <h4 class="card-header">Paramètres de sécurité</h4>
                <div class="card-body">
                    <form id="securitySettingsForm" method="POST">                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="min_password_length" name="min_password_length"
                                        class="form-control" value="8" min="6" max="20" />
                                    <label for="min_password_length">Longueur minimale du mot de passe</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="session_lifetime" name="session_lifetime" class="form-control"
                                        value="120" min="30" />
                                    <label for="session_lifetime">Durée de session (minutes)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="max_login_attempts" name="max_login_attempts"
                                        class="form-control" value="5" min="3" />
                                    <label for="max_login_attempts">Tentatives de connexion maximales</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="require_uppercase"
                                        name="require_uppercase" checked />
                                    <label class="form-check-label" for="require_uppercase">Exiger des lettres
                                        majuscules</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="require_lowercase"
                                        name="require_lowercase" checked />
                                    <label class="form-check-label" for="require_lowercase">Exiger des lettres
                                        minuscules</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="require_numbers"
                                        name="require_numbers" checked />
                                    <label class="form-check-label" for="require_numbers">Exiger des chiffres</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="require_symbols"
                                        name="require_symbols" />
                                    <label class="form-check-label" for="require_symbols">Exiger des caractères
                                        spéciaux</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="force_https" name="force_https"
                                        checked />
                                    <label class="form-check-label" for="force_https">Forcer HTTPS</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="enable_2fa" name="enable_2fa" />
                                    <label class="form-check-label" for="enable_2fa">Activer l'authentification à deux
                                        facteurs</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-check me-1"></i>Sauvegarder
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Onglet Notifications -->
        <div class="tab-pane fade" id="notifications-tab">
            <div class="card">
                <h4 class="card-header">Paramètres des notifications</h4>
                <div class="card-body">
                    <form id="notificationsSettingsForm">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notify_new_citizen"
                                        name="notify_new_citizen" checked />
                                    <label class="form-check-label" for="notify_new_citizen">Notifier lors de l'inscription
                                        d'un nouveau citoyen</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notify_card_approved"
                                        name="notify_card_approved" checked />
                                    <label class="form-check-label" for="notify_card_approved">Notifier lors de
                                        l'approbation d'une carte</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notify_card_rejected"
                                        name="notify_card_rejected" checked />
                                    <label class="form-check-label" for="notify_card_rejected">Notifier lors du rejet d'une
                                        carte</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notify_system_alerts"
                                        name="notify_system_alerts" checked />
                                    <label class="form-check-label" for="notify_system_alerts">Notifier les alertes
                                        système</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-check me-1"></i>Sauvegarder
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Onglet Cartes -->
        <div class="tab-pane fade" id="cards-tab">
            <div class="card">
                <h4 class="card-header">Paramètres des cartes consulaires</h4>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="cardValidityForm" action="{{ route('settings.cards.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="card_validity_standard" name="card_validity_standard"
                                        class="form-control"
                                        value="{{ old('card_validity_standard', $settings['card_validity_standard']) }}"
                                        min="1" max="20" required />
                                    <label for="card_validity_standard">Validité standard (années)</label>
                                </div>
                                <div class="form-text">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Durée de validité par défaut des cartes consulaires
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="card_expiry_warning_days" name="card_expiry_warning_days"
                                        class="form-control"
                                        value="{{ old('card_expiry_warning_days', $settings['card_expiry_warning_days']) }}"
                                        min="1" max="365" required />
                                    <label for="card_expiry_warning_days">Alerte d'expiration (jours)</label>
                                </div>
                                <div class="form-text">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Nombre de jours avant l'expiration pour envoyer une alerte
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="number" id="card_renewal_period_days" name="card_renewal_period_days"
                                        class="form-control"
                                        value="{{ old('card_renewal_period_days', $settings['card_renewal_period_days']) }}"
                                        min="1" max="365" required />
                                    <label for="card_renewal_period_days">Période de renouvellement (jours)</label>
                                </div>
                                <div class="form-text">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    Période pendant laquelle une carte peut être renouvelée avant son expiration
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="auto_calculate_expiry" value="0" />
                                    <input class="form-check-input" type="checkbox" id="auto_calculate_expiry"
                                        name="auto_calculate_expiry" value="1" {{ old('auto_calculate_expiry', $settings['auto_calculate_expiry']) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="auto_calculate_expiry">Calculer automatiquement la
                                        date d'expiration</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="enable_expiry_notifications" value="0" />
                                    <input class="form-check-input" type="checkbox" id="enable_expiry_notifications"
                                        name="enable_expiry_notifications" value="1" {{ old('enable_expiry_notifications', $settings['enable_expiry_notifications']) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="enable_expiry_notifications">Activer les
                                        notifications d'expiration</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="allow_expired_card_renewal" value="0" />
                                    <input class="form-check-input" type="checkbox" id="allow_expired_card_renewal"
                                        name="allow_expired_card_renewal" value="1" {{ old('allow_expired_card_renewal', $settings['allow_expired_card_renewal']) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="allow_expired_card_renewal">Permettre le
                                        renouvellement des cartes expirées</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Sauvegarder les paramètres</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="cardSettingsMessage" class="mt-3" style="display: none;"></div>
        </div>
        <!-- Onglet Sauvegarde -->
        <div class="tab-pane fade" id="backup-tab">
            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <h5 class="card-header">Sauvegarde du système</h5>
                        <div class="card-body">
                            <form id="backupSettingsForm">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="enable_auto_backup"
                                                name="enable_auto_backup" checked />
                                            <label class="form-check-label" for="enable_auto_backup">Activer la sauvegarde
                                                automatique</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="backup_frequency" name="backup_frequency" class="form-select">
                                                <option value="daily">Quotidienne</option>
                                                <option value="weekly" selected>Hebdomadaire</option>
                                                <option value="monthly">Mensuelle</option>
                                            </select>
                                            <label for="backup_frequency">Fréquence de sauvegarde</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="number" id="backup_retention" name="backup_retention"
                                                class="form-control" value="30" min="1" />
                                            <label for="backup_retention">Conservation (jours)</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="mdi mdi-check me-1"></i>Sauvegarder
                                    </button>
                                    <button type="button" class="btn btn-outline-info" onclick="createBackup()">
                                        <i class="mdi mdi-backup-restore me-1"></i>Créer une sauvegarde
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card">
                        <h5 class="card-header">Sauvegardes récentes</h5>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">backup_2024_01_15.sql</h6>
                                        <small class="text-muted">15 janvier 2024 - 14:30</small>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary me-1"
                                            onclick="downloadBackup('backup_2024_01_15.sql')">
                                            <i class="mdi mdi-download"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="deleteBackup('backup_2024_01_15.sql')">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="notification-templates-tab">
            @include('notification_templates._table', ['templates' => $templates ?? []])
        </div>
    </div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Identifier tous les éléments
        const mailDriverSelect = document.getElementById('mail_driver');
        const office365Fields = document.getElementById('office365Fields');
        
        // Regrouper les champs standards SMTP
        const smtpFields = [
            document.querySelector('label[for="mail_host"]').closest('.col-md-6'),
            document.querySelector('label[for="mail_port"]').closest('.col-md-6'),
            document.querySelector('label[for="mail_encryption"]').closest('.col-md-6'),
            document.querySelector('label[for="mail_username"]').closest('.col-md-6'),
            document.querySelector('label[for="mail_password"]').closest('.col-md-6')
        ];
        
        // Fonction pour afficher/masquer les champs
        function toggleEmailFields() {
            if (mailDriverSelect.value === 'office365') {
                // Afficher uniquement les champs OAuth pour Office 365
                office365Fields.style.display = 'block';
                
                // Masquer les champs SMTP standards
                smtpFields.forEach(field => {
                    if (field) field.style.display = 'none';
                });
            } else {
                // Masquer la section OAuth d'Office 365
                office365Fields.style.display = 'none';
                
                // Afficher les champs SMTP standards
                smtpFields.forEach(field => {
                    if (field) field.style.display = '';
                });
            }
        }
        
        // Exécuter au chargement
        toggleEmailFields();
        
        // Ajouter l'écouteur d'événements pour les changements futurs
        mailDriverSelect.addEventListener('change', toggleEmailFields);
        
        // Gestion du formulaire de sécurité
        const securityForm = document.getElementById('securitySettingsForm');
        if (securityForm) {
            securityForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Récupérer les données du formulaire
                const formData = new FormData(securityForm);
                
                // Gérer les cases à cocher qui pourraient ne pas être cochées
                const checkboxes = ['require_uppercase', 'require_lowercase', 'require_numbers', 'require_symbols', 'force_https', 'enable_2fa'];
                checkboxes.forEach(name => {
                    if (!formData.has(name)) {
                        formData.append(name, '0');
                    }
                });
                
                // Envoyer les données au serveur via AJAX
                fetch('/settings/security', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Afficher un message de succès ou d'erreur
                    let alertClass = 'alert-success';
                    if (!data.success) {
                        alertClass = 'alert-danger';
                    }
                    
                    // Créer ou mettre à jour le message d'alerte
                    let messageDiv = document.getElementById('securitySettingsMessage');
                    if (!messageDiv) {
                        messageDiv = document.createElement('div');
                        messageDiv.id = 'securitySettingsMessage';
                        messageDiv.className = 'alert mt-3';
                        securityForm.after(messageDiv);
                    }
                    
                    messageDiv.className = 'alert ' + alertClass;
                    messageDiv.innerHTML = data.message;
                    messageDiv.style.display = 'block';
                    
                    // Scroll vers le message
                    messageDiv.scrollIntoView({ behavior: 'smooth' });
                    
                    // Masquer le message après 5 secondes
                    setTimeout(() => {
                        messageDiv.style.display = 'none';
                    }, 5000);
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue lors de l\'enregistrement des paramètres de sécurité.');
                });
            });
        }
    });
</script>
@endpush

@endsection
