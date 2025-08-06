@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier l\'Imprimante')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-warning rounded-circle">
                                    <i class="mdi mdi-printer-settings mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🖨️ Modifier l'Imprimante</h4>
                                <p class="text-muted mb-0">Modification de la configuration de {{ $printer->name }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('printing.printers') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h6 class="alert-heading">
                        <i class="mdi mdi-alert-circle me-2"></i>Erreurs de validation
                    </h6>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('printers.update', $printer) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Informations générales -->
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-information me-2"></i>Informations générales
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="name" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Nom de l'imprimante" value="{{ old('name', $printer->name) }}"
                                                required>
                                            <label for="name">Nom de l'imprimante *</label>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="model" name="model"
                                                class="form-control @error('model') is-invalid @enderror"
                                                placeholder="Modèle" value="{{ old('model', $printer->model) }}" required>
                                            <label for="model">Modèle *</label>
                                            @error('model')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <select id="driver" name="driver"
                                                class="form-select @error('driver') is-invalid @enderror" required>
                                                <option value="">Sélectionner un pilote</option>
                                                <option value="cups" {{ old('driver', $printer->driver) == 'cups' ? 'selected' : '' }}>CUPS (Linux/Mac)</option>
                                                <option value="windows" {{ old('driver', $printer->driver) == 'windows' ? 'selected' : '' }}>Windows</option>
                                                <option value="network" {{ old('driver', $printer->driver) == 'network' ? 'selected' : '' }}>Réseau</option>
                                            </select>
                                            <label for="driver">Pilote d'impression *</label>
                                            @error('driver')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="ip_address" name="ip_address"
                                                class="form-control @error('ip_address') is-invalid @enderror"
                                                placeholder="192.168.1.100"
                                                value="{{ old('ip_address', $printer->ip_address) }}">
                                            <label for="ip_address">Adresse IP</label>
                                            @error('ip_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating form-floating-outline">
                                            <input type="number" id="port" name="port"
                                                class="form-control @error('port') is-invalid @enderror" placeholder="9100"
                                                value="{{ old('port', $printer->port) }}" min="1" max="65535">
                                            <label for="port">Port</label>
                                            @error('port')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Authentification (optionnelle) -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-lock me-2"></i>Authentification (optionnelle)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="username" name="username"
                                                class="form-control @error('username') is-invalid @enderror"
                                                placeholder="Nom d'utilisateur"
                                                value="{{ old('username', $printer->username) }}">
                                            <label for="username">Nom d'utilisateur</label>
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="password" id="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Laisser vide pour conserver">
                                            <label for="password">Mot de passe</label>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="mdi mdi-information me-1"></i>
                                        Laissez le mot de passe vide pour conserver l'actuel. Ces informations ne sont
                                        nécessaires que si l'imprimante nécessite une authentification.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configuration -->
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-cog me-2"></i>Configuration
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', $printer->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Imprimante active
                                        </label>
                                    </div>
                                    <small class="text-muted">L'imprimante sera disponible pour l'impression</small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_default" name="is_default"
                                            value="1" {{ old('is_default', $printer->is_default) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_default">
                                            Imprimante par défaut
                                        </label>
                                    </div>
                                    <small class="text-muted">Cette imprimante sera sélectionnée automatiquement</small>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-chart-line me-2"></i>Statistiques
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Tâches totales :</span>
                                        <span class="fw-medium">{{ $printer->printJobs()->count() }}</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">En attente :</span>
                                        <span
                                            class="fw-medium">{{ $printer->printJobs()->where('status', 'pending')->count() }}</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Terminées :</span>
                                        <span
                                            class="fw-medium">{{ $printer->printJobs()->where('status', 'completed')->count() }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Créée le :</span>
                                        <span class="fw-medium">{{ $printer->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Aide -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-help-circle me-2"></i>Aide
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="text-primary">Configuration réseau</h6>
                                    <small class="text-muted">
                                        Pour une imprimante réseau, renseignez l'adresse IP et le port (généralement 9100
                                        pour les imprimantes HP).
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-primary">Pilotes</h6>
                                    <ul class="small text-muted mb-0">
                                        <li><strong>CUPS :</strong> Pour Linux et macOS</li>
                                        <li><strong>Windows :</strong> Pour Windows</li>
                                        <li><strong>Réseau :</strong> Impression directe via IP</li>
                                    </ul>
                                </div>

                                <div>
                                    <h6 class="text-primary">Test de connexion</h6>
                                    <small class="text-muted">
                                        Vous pouvez tester la connexion depuis la liste des imprimantes.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="mdi mdi-information me-1"></i>
                                    Les champs marqués d'un astérisque (*) sont obligatoires.
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('printing.printers') }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-close me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="mdi mdi-content-save me-1"></i>Mettre à jour l'imprimante
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            // Auto-fill port based on driver selection
            document.getElementById('driver').addEventListener('change', function () {
                const portField = document.getElementById('port');
                const ipField = document.getElementById('ip_address');

                switch (this.value) {
                    case 'cups':
                        if (!portField.value) portField.value = '631';
                        break;
                    case 'network':
                        if (!portField.value) portField.value = '9100';
                        break;
                    case 'windows':
                        // Don't auto-clear existing values for Windows
                        break;
                    default:
                        if (!portField.value) portField.value = '9100';
                }
            });

            // Form validation
            document.querySelector('form').addEventListener('submit', function (e) {
                const driver = document.getElementById('driver').value;
                const ipAddress = document.getElementById('ip_address').value;

                if ((driver === 'network' || driver === 'cups') && !ipAddress) {
                    e.preventDefault();
                    alert('L\'adresse IP est requise pour ce type de pilote.');
                    document.getElementById('ip_address').focus();
                    return false;
                }

                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Mise à jour...';
                submitBtn.disabled = true;
            });
        </script>
    @endpush
@endsection
