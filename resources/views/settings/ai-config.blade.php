@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Intelligence Artificielle')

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
            ['label' => 'Intelligence Artificielle']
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
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-robot mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🤖 Configuration Intelligence Artificielle</h4>
                                <p class="text-muted mb-0">Configuration des APIs IA pour les insights, recommandations et analyses automatiques</p>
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
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="mdi mdi-cog-outline me-2"></i>Configuration des APIs IA
                    </h5>
                </div>
                <div class="card-body">
                    <form id="aiConfigForm" method="POST" action="{{ route('settings.ai-config.update') }}">
                        @csrf
                        
                        <!-- Activation générale de l'IA -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border border-info">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <h6 class="card-title mb-1">
                                                    <i class="mdi mdi-power text-info me-2"></i>Activation de l'Intelligence Artificielle
                                                </h6>
                                                <p class="text-muted mb-0">Activer ou désactiver toutes les fonctionnalités IA dans SIGESC</p>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="ai_enabled" name="ai_enabled" value="1" 
                                                    {{ (isset($settings['ai_enabled']) && $settings['ai_enabled']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="ai_enabled">
                                                    <span class="switch-label">Activé</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Configuration du Provider IA -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="ai_provider" class="form-label">
                                    <i class="mdi mdi-cloud-outline me-1"></i>Provider IA
                                </label>
                                <select class="form-select" id="ai_provider" name="ai_provider" required>
                                    <option value="openai" {{ (isset($settings['ai_provider']) && $settings['ai_provider'] == 'openai') ? 'selected' : '' }}>
                                        OpenAI (ChatGPT)
                                    </option>
                                    <option value="anthropic" {{ (isset($settings['ai_provider']) && $settings['ai_provider'] == 'anthropic') ? 'selected' : '' }}>
                                        Anthropic (Claude)
                                    </option>
                                    <option value="deepseek" {{ (isset($settings['ai_provider']) && $settings['ai_provider'] == 'deepseek') ? 'selected' : '' }}>
                                        DeepSeek
                                    </option>
                                </select>
                                <div class="form-text">Choisissez le fournisseur d'IA à utiliser</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="ai_model" class="form-label">
                                    <i class="mdi mdi-brain me-1"></i>Modèle IA
                                </label>
                                <select class="form-select" id="ai_model" name="ai_model" required>
                                    <!-- Options dynamiques selon le provider -->
                                </select>
                                <div class="form-text">Modèle spécifique à utiliser</div>
                            </div>
                        </div>

                        <!-- Clé API -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="ai_api_key" class="form-label">
                                    <i class="mdi mdi-key-variant me-1"></i>Clé API
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="ai_api_key" name="ai_api_key" 
                                        placeholder="Entrez votre clé API..." 
                                        value="{{ isset($settings['ai_api_key']) ? '••••••••••••••••' : '' }}">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleApiKey">
                                        <i class="mdi mdi-eye-outline"></i>
                                    </button>
                                    <button class="btn btn-outline-info" type="button" id="testConnection">
                                        <i class="mdi mdi-connection me-1"></i>Tester
                                    </button>
                                </div>
                                <div class="form-text">Clé API pour accéder au service IA sélectionné</div>
                                <div id="connectionStatus" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Paramètres avancés -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="ai_max_tokens" class="form-label">
                                    <i class="mdi mdi-format-text me-1"></i>Tokens maximum
                                </label>
                                <input type="number" class="form-control" id="ai_max_tokens" name="ai_max_tokens" 
                                    min="100" max="4000" value="{{ $settings['ai_max_tokens'] ?? 1000 }}">
                                <div class="form-text">Nombre maximum de tokens par requête</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="ai_temperature" class="form-label">
                                    <i class="mdi mdi-thermometer me-1"></i>Température
                                </label>
                                <input type="number" class="form-control" id="ai_temperature" name="ai_temperature" 
                                    min="0" max="2" step="0.1" value="{{ $settings['ai_temperature'] ?? 0.7 }}">
                                <div class="form-text">Créativité des réponses (0 = précis, 2 = créatif)</div>
                            </div>
                        </div>

                        <!-- Fonctionnalités IA -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i class="mdi mdi-feature-search-outline me-2"></i>Fonctionnalités IA disponibles
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="ai_insights_enabled" name="ai_insights_enabled" value="1"
                                                {{ (isset($settings['ai_insights_enabled']) && $settings['ai_insights_enabled']) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ai_insights_enabled">
                                                <strong>Insights IA</strong><br>
                                                <small class="text-muted">Analyses prédictives et recommandations</small>
                                            </label>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="ai_recommendations_enabled" name="ai_recommendations_enabled" value="1"
                                                {{ (isset($settings['ai_recommendations_enabled']) && $settings['ai_recommendations_enabled']) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ai_recommendations_enabled">
                                                <strong>Recommandations automatiques</strong><br>
                                                <small class="text-muted">Suggestions d'optimisation des workflows</small>
                                            </label>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="ai_anomaly_detection_enabled" name="ai_anomaly_detection_enabled" value="1"
                                                {{ (isset($settings['ai_anomaly_detection_enabled']) && $settings['ai_anomaly_detection_enabled']) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ai_anomaly_detection_enabled">
                                                <strong>Détection d'anomalies</strong><br>
                                                <small class="text-muted">Identification automatique des patterns suspects</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="ai_auto_assignment_enabled" name="ai_auto_assignment_enabled" value="1"
                                                {{ (isset($settings['ai_auto_assignment_enabled']) && $settings['ai_auto_assignment_enabled']) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ai_auto_assignment_enabled">
                                                <strong>Attribution automatique</strong><br>
                                                <small class="text-muted">Assignation intelligente des tâches aux agents</small>
                                            </label>
                                        </div>
                                        
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="ai_summary_enabled" name="ai_summary_enabled" value="1"
                                                {{ (isset($settings['ai_summary_enabled']) && $settings['ai_summary_enabled']) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ai_summary_enabled">
                                                <strong>Résumés d'activité IA</strong><br>
                                                <small class="text-muted">Génération automatique de rapports synthétiques</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="mdi mdi-restore me-1"></i>Réinitialiser
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-check me-1"></i>Sauvegarder la configuration
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuration des modèles par provider
    const modelsByProvider = {
        openai: [
            { value: 'gpt-4', text: 'GPT-4 (Recommandé)' },
            { value: 'gpt-4-turbo', text: 'GPT-4 Turbo' },
            { value: 'gpt-3.5-turbo', text: 'GPT-3.5 Turbo' }
        ],
        anthropic: [
            { value: 'claude-3-opus-20240229', text: 'Claude 3 Opus (Recommandé)' },
            { value: 'claude-3-sonnet-20240229', text: 'Claude 3 Sonnet' },
            { value: 'claude-3-haiku-20240307', text: 'Claude 3 Haiku' }
        ],
        deepseek: [
            { value: 'deepseek-chat', text: 'DeepSeek Chat (Recommandé)' },
            { value: 'deepseek-coder', text: 'DeepSeek Coder' }
        ]
    };

    const providerSelect = document.getElementById('ai_provider');
    const modelSelect = document.getElementById('ai_model');
    const apiKeyInput = document.getElementById('ai_api_key');
    const toggleApiKeyBtn = document.getElementById('toggleApiKey');
    const testConnectionBtn = document.getElementById('testConnection');
    const connectionStatus = document.getElementById('connectionStatus');

    // Mettre à jour les modèles selon le provider
    function updateModels() {
        const provider = providerSelect.value;
        const models = modelsByProvider[provider] || [];
        
        modelSelect.innerHTML = '';
        models.forEach(model => {
            const option = document.createElement('option');
            option.value = model.value;
            option.textContent = model.text;
            modelSelect.appendChild(option);
        });
    }

    // Initialiser les modèles
    updateModels();
    
    // Écouter les changements de provider
    providerSelect.addEventListener('change', updateModels);

    // Toggle visibilité clé API
    toggleApiKeyBtn.addEventListener('click', function() {
        const type = apiKeyInput.type === 'password' ? 'text' : 'password';
        apiKeyInput.type = type;
        
        const icon = this.querySelector('i');
        icon.className = type === 'password' ? 'mdi mdi-eye-outline' : 'mdi mdi-eye-off-outline';
    });

    // Test de connexion
    testConnectionBtn.addEventListener('click', function() {
        const provider = providerSelect.value;
        const apiKey = apiKeyInput.value;
        const model = modelSelect.value;

        if (!apiKey) {
            showConnectionStatus('error', 'Veuillez entrer une clé API');
            return;
        }

        // Désactiver le bouton pendant le test
        testConnectionBtn.disabled = true;
        testConnectionBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Test en cours...';

        fetch('{{ route("settings.ai-test") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                provider: provider,
                api_key: apiKey,
                model: model
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showConnectionStatus('success', data.message);
            } else {
                showConnectionStatus('error', data.message);
            }
        })
        .catch(error => {
            showConnectionStatus('error', 'Erreur de connexion: ' + error.message);
        })
        .finally(() => {
            // Réactiver le bouton
            testConnectionBtn.disabled = false;
            testConnectionBtn.innerHTML = '<i class="mdi mdi-connection me-1"></i>Tester';
        });
    });

    // Afficher le statut de connexion
    function showConnectionStatus(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        connectionStatus.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    // Soumission du formulaire
    document.getElementById('aiConfigForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            showAlert('error', 'Erreur lors de la sauvegarde: ' + error.message);
        });
    });

    // Afficher les alertes
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Insérer l'alerte au début du contenu
        const content = document.querySelector('.card-body');
        content.insertAdjacentHTML('afterbegin', alertHtml);
        
        // Faire défiler vers le haut
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Réinitialiser le formulaire
    window.resetForm = function() {
        if (confirm('Êtes-vous sûr de vouloir réinitialiser la configuration IA ?')) {
            document.getElementById('aiConfigForm').reset();
            updateModels();
        }
    };
});
</script>
@endpush
