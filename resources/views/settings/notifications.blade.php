@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Notifications')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Configuration Notifications']
    ]" />

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-bell-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🔔 Configuration Notifications SIGESC</h4>
                                <p class="text-muted mb-0">Paramètres des notifications système et utilisateur</p>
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
                        <a class="nav-link" href="{{ route('settings.email') }}">
                            <i class="bx bx-envelope me-1"></i>{{ __('Email') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('settings.notifications') }}">
                            <i class="bx bx-bell me-1"></i>{{ __('Notifications') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.whatsapp') }}">
                            <i class="bx bx-message me-1"></i>{{ __('WhatsApp') }}
                        </a>
                    </li>
                </ul>

                <!-- Notifications Configuration Form -->
                <form id="notificationsForm" method="POST" action="{{ route('settings.notifications.update') }}">
                    @csrf
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Notifications Email</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_new_application" name="notify_new_application" 
                                               {{ (old('notify_new_application', $settings['notify_new_application'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_new_application">
                                            Nouvelle demande
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_status_change" name="notify_status_change" 
                                               {{ (old('notify_status_change', $settings['notify_status_change'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_status_change">
                                            Changement de statut
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_document_ready" name="notify_document_ready" 
                                               {{ (old('notify_document_ready', $settings['notify_document_ready'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_document_ready">
                                            Document prêt
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_appointment_reminder" name="notify_appointment_reminder" 
                                               {{ (old('notify_appointment_reminder', $settings['notify_appointment_reminder'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_appointment_reminder">
                                            Rappel rendez-vous
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_payment_received" name="notify_payment_received" 
                                               {{ (old('notify_payment_received', $settings['notify_payment_received'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_payment_received">
                                            Paiement reçu
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notify_urgent_cases" name="notify_urgent_cases" 
                                               {{ (old('notify_urgent_cases', $settings['notify_urgent_cases'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_urgent_cases">
                                            Cas urgents
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Notifications WhatsApp</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="whatsapp_enabled" name="whatsapp_enabled" 
                                               {{ (old('whatsapp_enabled', $settings['whatsapp_enabled'] ?? '0') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="whatsapp_enabled">
                                            Notifications WhatsApp activées
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="whatsapp_status_updates" name="whatsapp_status_updates" 
                                               {{ (old('whatsapp_status_updates', $settings['whatsapp_status_updates'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="whatsapp_status_updates">
                                            Mises à jour de statut
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="whatsapp_appointments" name="whatsapp_appointments" 
                                               {{ (old('whatsapp_appointments', $settings['whatsapp_appointments'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="whatsapp_appointments">
                                            Rappels de rendez-vous
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Notifications Push (Navigateur)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="browser_notifications" name="browser_notifications" 
                                               {{ (old('browser_notifications', $settings['browser_notifications'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="browser_notifications">
                                            Notifications navigateur
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="desktop_notifications" name="desktop_notifications" 
                                               {{ (old('desktop_notifications', $settings['desktop_notifications'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="desktop_notifications">
                                            Notifications bureau
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="sound_notifications" name="sound_notifications" 
                                               {{ (old('sound_notifications', $settings['sound_notifications'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sound_notifications">
                                            Notifications sonores
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Fréquence et Timing</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="notification_frequency" class="form-label">Fréquence des notifications groupées</label>
                                    <select class="form-select" id="notification_frequency" name="notification_frequency">
                                        <option value="immediate" {{ (old('notification_frequency', $settings['notification_frequency'] ?? 'immediate') == 'immediate') ? 'selected' : '' }}>Immédiate</option>
                                        <option value="hourly" {{ (old('notification_frequency', $settings['notification_frequency'] ?? '') == 'hourly') ? 'selected' : '' }}>Toutes les heures</option>
                                        <option value="daily" {{ (old('notification_frequency', $settings['notification_frequency'] ?? '') == 'daily') ? 'selected' : '' }}>Quotidienne</option>
                                        <option value="weekly" {{ (old('notification_frequency', $settings['notification_frequency'] ?? '') == 'weekly') ? 'selected' : '' }}>Hebdomadaire</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quiet_hours_start" class="form-label">Début heures silencieuses</label>
                                    <input type="time" class="form-control" id="quiet_hours_start" name="quiet_hours_start" 
                                           value="{{ old('quiet_hours_start', $settings['quiet_hours_start'] ?? '22:00') }}">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="quiet_hours_end" class="form-label">Fin heures silencieuses</label>
                                    <input type="time" class="form-control" id="quiet_hours_end" name="quiet_hours_end" 
                                           value="{{ old('quiet_hours_end', $settings['quiet_hours_end'] ?? '08:00') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="reminder_advance_days" class="form-label">Rappel rendez-vous (jours à l'avance)</label>
                                    <input type="number" class="form-control" id="reminder_advance_days" name="reminder_advance_days" 
                                           value="{{ old('reminder_advance_days', $settings['reminder_advance_days'] ?? '1') }}" 
                                           min="0" max="7">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Templates de Messages</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="template_new_application" class="form-label">Nouvelle demande</label>
                                    <textarea class="form-control" id="template_new_application" name="template_new_application" rows="3" 
                                              placeholder="Votre demande #{reference} a été reçue...">{{ old('template_new_application', $settings['template_new_application'] ?? 'Votre demande #{reference} a été reçue et est en cours de traitement.') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="template_status_change" class="form-label">Changement de statut</label>
                                    <textarea class="form-control" id="template_status_change" name="template_status_change" rows="3" 
                                              placeholder="Le statut de votre demande #{reference} est maintenant...">{{ old('template_status_change', $settings['template_status_change'] ?? 'Le statut de votre demande #{reference} est maintenant : {status}') }}</textarea>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="template_document_ready" class="form-label">Document prêt</label>
                                    <textarea class="form-control" id="template_document_ready" name="template_document_ready" rows="3" 
                                              placeholder="Votre document #{reference} est prêt...">{{ old('template_document_ready', $settings['template_document_ready'] ?? 'Votre document #{reference} est prêt pour récupération.') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="template_appointment_reminder" class="form-label">Rappel rendez-vous</label>
                                    <textarea class="form-control" id="template_appointment_reminder" name="template_appointment_reminder" rows="3" 
                                              placeholder="Rappel : vous avez un rendez-vous le...">{{ old('template_appointment_reminder', $settings['template_appointment_reminder'] ?? 'Rappel : vous avez un rendez-vous le {date} à {time}.') }}</textarea>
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
                        <button type="button" class="btn btn-outline-info" id="testNotificationBtn">
                            <i class="mdi mdi-bell-ring me-1"></i>
                            Tester les notifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Test Notification Modal -->
    <div class="modal fade" id="testNotificationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test de notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="testNotificationForm">
                        <div class="mb-3">
                            <label for="test_notification_type" class="form-label">Type de notification</label>
                            <select class="form-select" id="test_notification_type" name="test_notification_type">
                                <option value="email">Email</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="browser">Navigateur</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="test_recipient" class="form-label">Destinataire</label>
                            <input type="text" class="form-control" id="test_recipient" name="test_recipient" 
                                   placeholder="email@example.com ou +221XXXXXXXXX">
                        </div>
                        <div class="mb-3">
                            <label for="test_message" class="form-label">Message de test</label>
                            <textarea class="form-control" id="test_message" name="test_message" rows="3" 
                                      placeholder="Message de test...">Ceci est un test de notification SIGESC.</textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="sendTestNotification">Envoyer test</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Test notification button
    $('#testNotificationBtn').click(function() {
        $('#testNotificationModal').modal('show');
    });

    // Send test notification
    $('#sendTestNotification').click(function() {
        var type = $('#test_notification_type').val();
        var recipient = $('#test_recipient').val();
        var message = $('#test_message').val();
        
        if (!recipient || !message) {
            alert('Veuillez remplir tous les champs');
            return;
        }

        $.ajax({
            url: '{{ route("settings.notifications.test") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: type,
                recipient: recipient,
                message: message
            },
            success: function(response) {
                if (response.success) {
                    alert('Notification de test envoyée avec succès !');
                    $('#testNotificationModal').modal('hide');
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors de l\'envoi de la notification de test');
            }
        });
    });

    // Update placeholder based on notification type
    $('#test_notification_type').change(function() {
        var type = $(this).val();
        var placeholder = '';
        
        switch(type) {
            case 'email':
                placeholder = 'email@example.com';
                break;
            case 'whatsapp':
                placeholder = '+221XXXXXXXXX';
                break;
            case 'browser':
                placeholder = 'ID utilisateur ou email';
                break;
        }
        
        $('#test_recipient').attr('placeholder', placeholder);
    });
});
</script>
@endsection
