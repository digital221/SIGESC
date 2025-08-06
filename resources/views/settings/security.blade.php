@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Sécurité')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js')}}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Configuration Sécurité']
    ]" />

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-danger rounded-circle">
                                    <i class="mdi mdi-shield-check-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🔒 Configuration Sécurité SIGESC</h4>
                                <p class="text-muted mb-0">Paramètres de sécurité et authentification</p>
                            </div>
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
                        <a class="nav-link" href="{{ route('settings.email') }}">
                            <i class="bx bx-envelope me-1"></i>{{ __('Email') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('settings.security') }}">
                            <i class="bx bx-shield me-1"></i>{{ __('Sécurité') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.backup') }}">
                            <i class="bx bx-cloud-upload me-1"></i>{{ __('Sauvegarde') }}
                        </a>
                    </li>
                </ul>

                <!-- Security Configuration Form -->
                <form id="securityForm" method="POST" action="{{ route('settings.security.update') }}">
                    @csrf
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Authentification et Mots de passe</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password_min_length" class="form-label">Longueur minimale du mot de passe</label>
                                    <input type="number" class="form-control" id="password_min_length" name="password_min_length" 
                                           value="{{ old('password_min_length', $settings['password_min_length'] ?? '8') }}" 
                                           min="6" max="20">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password_expiry_days" class="form-label">Expiration mot de passe (jours)</label>
                                    <input type="number" class="form-control" id="password_expiry_days" name="password_expiry_days" 
                                           value="{{ old('password_expiry_days', $settings['password_expiry_days'] ?? '90') }}" 
                                           min="30" max="365">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="password_require_uppercase" name="password_require_uppercase" 
                                               {{ (old('password_require_uppercase', $settings['password_require_uppercase'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="password_require_uppercase">
                                            Exiger des majuscules
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="password_require_numbers" name="password_require_numbers" 
                                               {{ (old('password_require_numbers', $settings['password_require_numbers'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="password_require_numbers">
                                            Exiger des chiffres
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="password_require_symbols" name="password_require_symbols" 
                                               {{ (old('password_require_symbols', $settings['password_require_symbols'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="password_require_symbols">
                                            Exiger des symboles
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Authentification à deux facteurs (2FA)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="two_factor_enabled" name="two_factor_enabled" 
                                               {{ (old('two_factor_enabled', $settings['two_factor_enabled'] ?? '0') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="two_factor_enabled">
                                            Activer l'authentification à deux facteurs
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="two_factor_required_admin" name="two_factor_required_admin" 
                                               {{ (old('two_factor_required_admin', $settings['two_factor_required_admin'] ?? '0') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="two_factor_required_admin">
                                            Obligatoire pour les administrateurs
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Sessions et Connexions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="session_timeout" class="form-label">Timeout de session (minutes)</label>
                                    <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                                           value="{{ old('session_timeout', $settings['session_timeout'] ?? '120') }}" 
                                           min="15" max="480">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="max_login_attempts" class="form-label">Tentatives de connexion max</label>
                                    <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                                           value="{{ old('max_login_attempts', $settings['max_login_attempts'] ?? '5') }}" 
                                           min="3" max="10">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="lockout_duration" class="form-label">Durée de verrouillage (minutes)</label>
                                    <input type="number" class="form-control" id="lockout_duration" name="lockout_duration" 
                                           value="{{ old('lockout_duration', $settings['lockout_duration'] ?? '15') }}" 
                                           min="5" max="60">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="concurrent_sessions_limit" name="concurrent_sessions_limit" 
                                               {{ (old('concurrent_sessions_limit', $settings['concurrent_sessions_limit'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="concurrent_sessions_limit">
                                            Limiter les sessions concurrentes
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Audit et Logs</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="log_user_activities" name="log_user_activities" 
                                               {{ (old('log_user_activities', $settings['log_user_activities'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="log_user_activities">
                                            Journaliser les activités utilisateur
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="log_failed_logins" name="log_failed_logins" 
                                               {{ (old('log_failed_logins', $settings['log_failed_logins'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="log_failed_logins">
                                            Journaliser les échecs de connexion
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="log_data_changes" name="log_data_changes" 
                                               {{ (old('log_data_changes', $settings['log_data_changes'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="log_data_changes">
                                            Journaliser les modifications de données
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="log_retention_days" class="form-label">Rétention des logs (jours)</label>
                                    <input type="number" class="form-control" id="log_retention_days" name="log_retention_days" 
                                           value="{{ old('log_retention_days', $settings['log_retention_days'] ?? '365') }}" 
                                           min="30" max="1095">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Restrictions d'accès</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="ip_whitelist_enabled" name="ip_whitelist_enabled" 
                                               {{ (old('ip_whitelist_enabled', $settings['ip_whitelist_enabled'] ?? '0') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="ip_whitelist_enabled">
                                            Activer la liste blanche d'IP
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="allowed_ips" class="form-label">Adresses IP autorisées (une par ligne)</label>
                                    <textarea class="form-control" id="allowed_ips" name="allowed_ips" rows="3" 
                                              placeholder="192.168.1.1&#10;10.0.0.1">{{ old('allowed_ips', $settings['allowed_ips'] ?? '') }}</textarea>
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
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Toggle IP whitelist fields
    $('#ip_whitelist_enabled').change(function() {
        if ($(this).is(':checked')) {
            $('#allowed_ips').prop('disabled', false);
        } else {
            $('#allowed_ips').prop('disabled', true);
        }
    });

    // Initialize state
    $('#ip_whitelist_enabled').trigger('change');
});
</script>
@endsection
