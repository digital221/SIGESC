@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Paramètres WhatsApp')

@section('content')
    <x-breadcrumb :items="[
            ['label' => 'Paramètres', 'route' => 'settings.index'],
            ['label' => 'WhatsApp']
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
                                    <i class="mdi mdi-whatsapp mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">📱 Configuration WhatsApp</h4>
                                <p class="text-muted mb-0">Paramétrez les notifications WhatsApp via UltraMsg</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour aux paramètres
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Configuration UltraMsg</h5>
                    <a href="{{ route('settings.whatsapp.history') }}" class="btn btn-sm btn-outline-primary">
                        <i class="mdi mdi-history me-1"></i>Historique des messages
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.whatsapp.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="instance_id" class="form-label">ID d'instance</label>
                                <input type="text" class="form-control @error('instance_id') is-invalid @enderror"
                                    id="instance_id" name="instance_id"
                                    value="{{ old('instance_id', config('ultramsg.instance_id')) }}"
                                    placeholder="Votre Instance ID UltraMsg">
                                @error('instance_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="token" class="form-label">Jeton d'accès</label>
                                <input type="password" class="form-control @error('token') is-invalid @enderror" id="token"
                                    name="token" value="{{ old('token', config('ultramsg.token') ? '********' : '') }}"
                                    placeholder="Votre Token UltraMsg">
                                @error('token')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="base_url" class="form-label">URL de base API</label>
                                <input type="url" class="form-control @error('base_url') is-invalid @enderror"
                                    id="base_url" name="base_url"
                                    value="{{ old('base_url', config('ultramsg.base_url')) }}"
                                    placeholder="https://api.ultramsg.com">
                                <small class="form-text text-muted">
                                    URL officielle de l'API UltraMsg (ne pas modifier sauf instruction spéciale)
                                </small>
                                @error('base_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="default_country_code" class="form-label">Code pays par défaut</label>
                                <input type="text" class="form-control @error('default_country_code') is-invalid @enderror"
                                    id="default_country_code" name="default_country_code"
                                    value="{{ old('default_country_code', config('ultramsg.notifications.default_country_code')) }}"
                                    placeholder="+221">
                                <small class="form-text text-muted">
                                    Code pays pour les numéros sans préfixe (ex: +221 pour Sénégal)
                                </small>
                                @error('default_country_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="test_phone_number" class="form-label">Numéro de téléphone de test (optionnel)</label>
                                <input type="tel" class="form-control @error('test_phone_number') is-invalid @enderror"
                                    id="test_phone_number" name="test_phone_number"
                                    value="{{ old('test_phone_number', config('ultramsg.test_phone_number')) }}"
                                    placeholder="+221701234567">
                                <small class="form-text text-muted">
                                    <i class="bx bx-info-circle me-1"></i>
                                    Numéro pour tester la configuration et recevoir les notifications d'admin. 
                                    Format international requis (ex: +221701234567 pour le Sénégal).
                                </small>
                                @error('test_phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="timeout" class="form-label">Timeout (secondes)</label>
                                <input type="number" class="form-control @error('timeout') is-invalid @enderror"
                                    id="timeout" name="timeout" min="10" max="120"
                                    value="{{ old('timeout', config('ultramsg.timeout', 30)) }}"
                                    placeholder="30">
                                <small class="form-text text-muted">
                                    Délai d'attente pour les requêtes API (recommandé: 30 secondes)
                                </small>
                                @error('timeout')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="priority" class="form-label">Priorité des messages</label>
                                <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority">
                                    <option value="1" {{ old('priority', config('ultramsg.priority', 1)) == 1 ? 'selected' : '' }}>1 - Très haute</option>
                                    <option value="2" {{ old('priority', config('ultramsg.priority', 1)) == 2 ? 'selected' : '' }}>2 - Haute</option>
                                    <option value="3" {{ old('priority', config('ultramsg.priority', 1)) == 3 ? 'selected' : '' }}>3 - Normale</option>
                                    <option value="4" {{ old('priority', config('ultramsg.priority', 1)) == 4 ? 'selected' : '' }}>4 - Basse</option>
                                    <option value="5" {{ old('priority', config('ultramsg.priority', 1)) == 5 ? 'selected' : '' }}>5 - Très basse</option>
                                </select>
                                <small class="form-text text-muted">
                                    Priorité d'envoi des messages (1 = plus haute priorité)
                                </small>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="notifications_enabled" value="0">
                                    <input class="form-check-input" type="checkbox" id="notifications_enabled"
                                        name="notifications_enabled" value="1" {{ config('ultramsg.notifications.enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="notifications_enabled">
                                        Activer les notifications WhatsApp
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Active/désactive l'envoi automatique de notifications
                                </small>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="debug_mode" value="0">
                                    <input class="form-check-input" type="checkbox" id="debug_mode"
                                        name="debug_mode" value="1" {{ old('debug_mode', config('ultramsg.debug_mode', false)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="debug_mode">
                                        Mode debug
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Active les logs détaillés pour le débogage
                                </small>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Enregistrer</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="testWhatsApp()">Tester la
                                connexion</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Configuration Status -->
            <div class="card mb-4">
                <h5 class="card-header d-flex align-items-center">
                    <i class="bx bx-info-circle me-2"></i>
                    État de la configuration
                </h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Paramètres principaux</h6>
                            <ul class="list-unstyled">
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge {{ config('ultramsg.instance_id') ? 'bg-success' : 'bg-danger' }} me-2">●</span>
                                    <strong>Instance ID:</strong> 
                                    <span class="ms-2">{{ config('ultramsg.instance_id') ? 'Configuré' : 'Non configuré' }}</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge {{ config('ultramsg.token') ? 'bg-success' : 'bg-danger' }} me-2">●</span>
                                    <strong>Token:</strong> 
                                    <span class="ms-2">{{ config('ultramsg.token') ? 'Configuré' : 'Non configuré' }}</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge bg-info me-2">●</span>
                                    <strong>URL API:</strong> 
                                    <span class="ms-2 text-muted">{{ config('ultramsg.base_url') }}</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge bg-info me-2">●</span>
                                    <strong>Code pays:</strong> 
                                    <span class="ms-2 text-muted">{{ config('ultramsg.notifications.default_country_code') }}</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge {{ config('ultramsg.test_phone_number') ? 'bg-success' : 'bg-secondary' }} me-2">●</span>
                                    <strong>Téléphone test:</strong> 
                                    <span class="ms-2">{{ config('ultramsg.test_phone_number') ?: 'Non configuré' }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Paramètres avancés</h6>
                            <ul class="list-unstyled">
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge bg-secondary me-2">●</span>
                                    <strong>Timeout:</strong> 
                                    <span class="ms-2 text-muted">{{ config('ultramsg.timeout', 30) }} secondes</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge bg-secondary me-2">●</span>
                                    <strong>Priorité:</strong> 
                                    <span class="ms-2 text-muted">{{ config('ultramsg.priority', 1) }}/5</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge {{ config('ultramsg.notifications.enabled') ? 'bg-success' : 'bg-warning' }} me-2">●</span>
                                    <strong>Notifications:</strong> 
                                    <span class="ms-2">{{ config('ultramsg.notifications.enabled') ? 'Activées' : 'Désactivées' }}</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <span class="badge {{ config('ultramsg.debug_mode') ? 'bg-warning' : 'bg-secondary' }} me-2">●</span>
                                    <strong>Mode debug:</strong> 
                                    <span class="ms-2">{{ config('ultramsg.debug_mode') ? 'Activé' : 'Désactivé' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    @if(config('ultramsg.instance_id') && config('ultramsg.token'))
                        <div class="alert alert-success d-flex align-items-center mt-3" role="alert">
                            <i class="bx bx-check-circle me-2"></i>
                            <div>
                                <strong>Configuration complète!</strong> Tous les paramètres requis sont configurés.
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning d-flex align-items-center mt-3" role="alert">
                            <i class="bx bx-error-circle me-2"></i>
                            <div>
                                <strong>Configuration incomplète!</strong> Veuillez configurer l'Instance ID et le Token.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Test d'envoi de message -->
            <div class="card">
                <h5 class="card-header d-flex align-items-center">
                    <i class="bx bx-message-square-dots me-2"></i>
                    Test d'envoi de message
                </h5>
                <div class="card-body">
                    @if(config('ultramsg.instance_id') && config('ultramsg.token'))
                        <div class="alert alert-info">
                            <i class="mdi mdi-information-outline me-2"></i>
                            Testez l'envoi de messages WhatsApp vers un numéro de téléphone.
                        </div>
                        
                        <form id="testMessageForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="test_phone" class="form-label">Numéro de téléphone</label>
                                        <input type="tel" class="form-control" id="test_phone" name="test_phone" 
                                               value="{{ config('ultramsg.test_phone_number') }}" 
                                               placeholder="+221 70 123 45 67" required>
                                        <div class="form-text">Format international recommandé (ex: +221701234567)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="message_template" class="form-label">Type de message</label>
                                        <select class="form-select" id="message_template" name="message_template">
                                            <option value="simple">Message simple</option>
                                            <option value="card_created">Test - Carte créée</option>
                                            <option value="card_approved">Test - Carte approuvée</option>
                                            <option value="card_printed">Test - Carte imprimée</option>
                                            <option value="card_delivered">Test - Carte remise</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3" id="custom_message_div">
                                <label for="custom_message" class="form-label">Message personnalisé</label>
                                <textarea class="form-control" id="custom_message" name="custom_message" rows="3" 
                                          placeholder="Tapez votre message de test ici...">🇸🇳 *SIGESC - Test de connexion*

✅ Ce message confirme que votre configuration WhatsApp fonctionne parfaitement !

📱 Numéro testé : {phone_number}
🕒 Heure du test : {current_time}

---
Consulat du Sénégal - Service Numérique</textarea>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary" onclick="sendTestMessage()">
                                    <i class="bx bx-send me-1"></i>
                                    Envoyer le test
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="previewMessage()">
                                    <i class="bx bx-show me-1"></i>
                                    Aperçu
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="mdi mdi-alert-outline me-2"></i>
                            <strong>Configuration requise :</strong> Veuillez d'abord configurer l'Instance ID et le Token pour pouvoir tester l'envoi de messages.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Message Templates -->
            <div class="card">
                <h5 class="card-header">Modèles de messages</h5>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="mdi mdi-information-outline me-2"></i>
                        Les modèles de messages utilisent des variables entre accolades qui seront remplacées
                        automatiquement.
                    </div>

                    <div class="accordion" id="templatesAccordion">
                        @foreach(config('ultramsg.templates') as $key => $template)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}"
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $loop->index }}">
                                        @switch($key)
                                            @case('card_created')
                                                Carte créée
                                                @break
                                            @case('card_approved')
                                                Carte approuvée
                                                @break
                                            @case('card_printed')
                                                Carte imprimée
                                                @break
                                            @case('card_delivered')
                                                Carte remise
                                                @break
                                            @case('card_expiring')
                                                Carte expirant
                                                @break
                                            @case('passport_expiring')
                                                Passeport expirant
                                                @break
                                            @default
                                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        @endswitch
                                    </button>
                                </h2>
                                <div id="collapse{{ $loop->index }}"
                                    class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                    aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#templatesAccordion">
                                    <div class="accordion-body">
                                        <pre class="mb-0">{{ $template }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            function testWhatsApp() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Test en cours...';

                fetch('{{ route("settings.whatsapp.test") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Test réussi!',
                                text: data.message,
                                confirmButtonColor: '#696cff'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Test échoué',
                                text: data.message || 'Impossible de se connecter à UltraMsg',
                                confirmButtonColor: '#696cff'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue lors du test',
                            confirmButtonColor: '#696cff'
                        });
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    });
            }

            // Gestion du changement de type de message
            document.getElementById('message_template').addEventListener('change', function() {
                const customDiv = document.getElementById('custom_message_div');
                const customTextarea = document.getElementById('custom_message');
                
                if (this.value === 'simple') {
                    customDiv.style.display = 'block';
                    customTextarea.value = `🇸🇳 *SIGESC - Test de connexion*

✅ Ce message confirme que votre configuration WhatsApp fonctionne parfaitement !

📱 Numéro testé : {phone_number}
🕒 Heure du test : {current_time}

---
Consulat du Sénégal - Service Numérique`;
                } else {
                    customDiv.style.display = 'none';
                }
            });

            // Fonction pour prévisualiser le message
            function previewMessage() {
                const template = document.getElementById('message_template').value;
                const phone = document.getElementById('test_phone').value;
                const customMessage = document.getElementById('custom_message').value;
                
                let messageContent = '';
                
                if (template === 'simple') {
                    messageContent = customMessage
                        .replace('{phone_number}', phone)
                        .replace('{current_time}', new Date().toLocaleString('fr-FR'));
                } else {
                    // Utiliser les templates prédéfinis
                    const templates = {
                        'card_created': `🇸🇳 *SIGESC - Consulat du Sénégal*

✅ Votre carte consulaire a été créée avec succès!

📋 *Détails:*
• Numéro: TEST/00123/2025
• Statut: En attente d'approbation

📍 Vous recevrez une nouvelle notification dès que votre carte sera approuvée.`,
                        'card_approved': `🇸🇳 *SIGESC - Consulat du Sénégal*

🎉 Bonne nouvelle! Votre carte consulaire a été approuvée.

📋 *Détails:*
• Numéro: TEST/00123/2025
• Date d'émission: ${new Date().toLocaleDateString('fr-FR')}
• Date d'expiration: ${new Date(Date.now() + 10*365*24*60*60*1000).toLocaleDateString('fr-FR')}

Votre carte est maintenant prête pour l'impression.`,
                        'card_printed': `🇸🇳 *SIGESC - Consulat du Sénégal*

🖨️ Votre carte consulaire a été imprimée avec succès!

📋 *Détails:*
• Numéro: TEST/00123/2025
• Statut: Prête pour récupération

📍 Vous pouvez maintenant venir récupérer votre carte au consulat.`,
                        'card_delivered': `🇸🇳 *SIGESC - Consulat du Sénégal*

✅ Votre carte consulaire vous a été remise avec succès!

📋 *Détails:*
• Numéro: TEST/00123/2025
• Date de remise: ${new Date().toLocaleDateString('fr-FR')}

🎉 Merci d'avoir utilisé nos services numériques.`
                    };
                    messageContent = templates[template] || 'Template non trouvé';
                }
                
                Swal.fire({
                    title: 'Aperçu du message',
                    html: `<div class="text-start" style="white-space: pre-line; font-family: monospace; background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #25d366;">${messageContent}</div>`,
                    icon: 'info',
                    confirmButtonText: 'Fermer',
                    confirmButtonColor: '#696cff',
                    width: '600px'
                });
            }

            // Fonction pour envoyer un message de test
            function sendTestMessage() {
                const btn = event.target;
                const originalText = btn.textContent;
                const phone = document.getElementById('test_phone').value;
                const template = document.getElementById('message_template').value;
                const customMessage = document.getElementById('custom_message').value;
                
                if (!phone.trim()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Numéro requis',
                        text: 'Veuillez saisir un numéro de téléphone',
                        confirmButtonColor: '#696cff'
                    });
                    return;
                }
                
                btn.disabled = true;
                btn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Envoi en cours...';
                
                fetch('{{ route("settings.whatsapp.test-message") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        phone: phone,
                        template: template,
                        custom_message: customMessage
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Message envoyé!',
                            html: `<div class="text-start"><strong>Destinataire:</strong> ${data.phone}<br><strong>Statut:</strong> ${data.status}<br><br><em>Vérifiez votre WhatsApp pour confirmer la réception.</em></div>`,
                            confirmButtonColor: '#696cff'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Échec d\'envoi',
                            text: data.message || 'Impossible d\'envoyer le message',
                            confirmButtonColor: '#696cff'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Une erreur est survenue lors de l\'envoi du message',
                        confirmButtonColor: '#696cff'
                    });
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bx bx-send me-1"></i>Envoyer le test';
                });
            }
        </script>
    @endpush
@endsection
