@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Modifier l\'Utilisateur')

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
                                    <i class="mdi mdi-account-edit mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">✏️ Modifier l'Utilisateur</h4>
                                <p class="text-muted mb-0">Modification du compte de {{ $user->name }}</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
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
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Informations personnelles -->
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account me-2"></i>Informations personnelles
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="name" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Nom complet" value="{{ old('name', $user->name) }}" required>
                                            <label for="name">Nom complet *</label>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="email" id="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Email" value="{{ old('email', $user->email) }}" required>
                                            <label for="email">Adresse email *</label>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="tel" id="phone" name="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="Téléphone" value="{{ old('phone', $user->phone) }}">
                                            <label for="phone">Téléphone</label>
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="position" name="position"
                                                class="form-control @error('position') is-invalid @enderror"
                                                placeholder="Poste" value="{{ old('position', $user->position) }}">
                                            <label for="position">Poste/Fonction</label>
                                            @error('position')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sécurité -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-lock me-2"></i>Sécurité
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="password" id="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Nouveau mot de passe">
                                            <label for="password">Nouveau mot de passe</label>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="password" id="password_confirmation" name="password_confirmation"
                                                class="form-control" placeholder="Confirmer le nouveau mot de passe">
                                            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="mdi mdi-information me-1"></i>
                                        Laissez vide pour conserver le mot de passe actuel. Le nouveau mot de passe doit
                                        contenir au moins 8 caractères.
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
                                    <div class="form-floating form-floating-outline">
                                        <select id="role" name="role"
                                            class="form-select @error('role') is-invalid @enderror" required>
                                            <option value="">Sélectionner un rôle</option>
                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                                Administrateur</option>
                                            <option value="supervisor" {{ old('role', $user->role) == 'supervisor' ? 'selected' : '' }}>Superviseur</option>
                                            <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>
                                                Agent</option>
                                        </select>
                                        <label for="role">Rôle *</label>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Compte actif
                                        </label>
                                    </div>
                                    <small class="text-muted">L'utilisateur pourra se connecter au système</small>
                                </div>
                            </div>
                        </div>

                        <!-- Informations système -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-information me-2"></i>Informations système
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">ID utilisateur :</span>
                                        <span class="fw-medium">#{{ $user->id }}</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Créé le :</span>
                                        <span class="fw-medium">{{ $user->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Modifié le :</span>
                                        <span class="fw-medium">{{ $user->updated_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Email vérifié :</span>
                                        <span class="fw-medium">
                                            @if($user->email_verified_at)
                                                <span
                                                    class="text-success">{{ $user->email_verified_at->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-warning">Non vérifié</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Dernière connexion :</span>
                                        <span class="fw-medium">
                                            @if($user->last_login_at)
                                                {{ $user->last_login_at->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">Jamais</span>
                                            @endif
                                        </span>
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
                                    <h6 class="text-primary">Rôles utilisateur</h6>
                                    <ul class="small text-muted mb-0">
                                        <li><strong>Administrateur :</strong> Accès complet au système</li>
                                        <li><strong>Superviseur :</strong> Gestion des agents et validation</li>
                                        <li><strong>Agent :</strong> Saisie et consultation des données</li>
                                    </ul>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-primary">Mot de passe</h6>
                                    <small class="text-muted">
                                        Laissez les champs vides pour conserver le mot de passe actuel.
                                    </small>
                                </div>

                                <div>
                                    <h6 class="text-primary">Statut</h6>
                                    <small class="text-muted">
                                        Un compte inactif ne peut pas se connecter au système.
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
                                <a href="{{ route('users.show', $user) }}" class="btn btn-outline-info">
                                    <i class="mdi mdi-eye me-1"></i>Voir détails
                                </a>
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                    <i class="mdi mdi-close me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="mdi mdi-content-save me-1"></i>Mettre à jour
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
            // Password strength indicator
            document.getElementById('password').addEventListener('input', function () {
                const password = this.value;

                // Remove existing strength indicator
                const existingIndicator = this.parentElement.querySelector('.password-strength');
                if (existingIndicator) {
                    existingIndicator.remove();
                }

                if (password.length > 0) {
                    const strength = getPasswordStrength(password);
                    const indicator = document.createElement('div');
                    indicator.className = 'password-strength mt-2';
                    indicator.innerHTML = `
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-${strength.color}" style="width: ${strength.percentage}%"></div>
                                </div>
                                <small class="text-${strength.color}">${strength.text}</small>
                            `;
                    this.parentElement.appendChild(indicator);
                }
            });

            function getPasswordStrength(password) {
                let score = 0;

                if (password.length >= 8) score++;
                if (password.match(/[a-z]/)) score++;
                if (password.match(/[A-Z]/)) score++;
                if (password.match(/[0-9]/)) score++;
                if (password.match(/[^a-zA-Z0-9]/)) score++;

                switch (score) {
                    case 0:
                    case 1:
                        return { percentage: 20, color: 'danger', text: 'Très faible' };
                    case 2:
                        return { percentage: 40, color: 'warning', text: 'Faible' };
                    case 3:
                        return { percentage: 60, color: 'info', text: 'Moyen' };
                    case 4:
                        return { percentage: 80, color: 'primary', text: 'Fort' };
                    case 5:
                        return { percentage: 100, color: 'success', text: 'Très fort' };
                    default:
                        return { percentage: 0, color: 'secondary', text: '' };
                }
            }

            // Form validation
            document.querySelector('form').addEventListener('submit', function (e) {
                const password = document.getElementById('password').value;
                const passwordConfirmation = document.getElementById('password_confirmation').value;

                if (password && password !== passwordConfirmation) {
                    e.preventDefault();
                    alert('Les mots de passe ne correspondent pas.');
                    document.getElementById('password_confirmation').focus();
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
