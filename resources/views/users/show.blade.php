@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de l\'Utilisateur')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">👤 {{ $user->name }}</h4>
                                <p class="text-muted mb-0">Détails du compte utilisateur</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil me-1"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>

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
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Nom complet</label>
                                        <div class="fw-medium">{{ $user->name }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Adresse email</label>
                                        <div class="fw-medium">
                                            {{ $user->email }}
                                            @if($user->email_verified_at)
                                                <span class="badge bg-success ms-2">
                                                    <i class="mdi mdi-check-circle me-1"></i>Vérifié
                                                </span>
                                            @else
                                                <span class="badge bg-warning ms-2">
                                                    <i class="mdi mdi-alert-circle me-1"></i>Non vérifié
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Téléphone</label>
                                        <div class="fw-medium">
                                            @if($user->phone)
                                                {{ $user->phone }}
                                            @else
                                                <span class="text-muted">Non renseigné</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Poste/Fonction</label>
                                        <div class="fw-medium">
                                            @if($user->position)
                                                {{ $user->position }}
                                            @else
                                                <span class="text-muted">Non renseigné</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Rôle</label>
                                        <div>
                                            @php
                                                $roleConfig = [
                                                    'admin' => ['class' => 'bg-danger', 'icon' => 'mdi-shield-crown', 'text' => 'Administrateur'],
                                                    'supervisor' => ['class' => 'bg-warning', 'icon' => 'mdi-account-supervisor', 'text' => 'Superviseur'],
                                                    'agent' => ['class' => 'bg-info', 'icon' => 'mdi-account', 'text' => 'Agent'],
                                                ];
                                                $config = $roleConfig[$user->role] ?? $roleConfig['agent'];
                                            @endphp
                                            <span class="badge {{ $config['class'] }}">
                                                <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Statut</label>
                                        <div>
                                            @if($user->is_active)
                                                <span class="badge bg-success">
                                                    <i class="mdi mdi-check-circle me-1"></i>Actif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="mdi mdi-pause-circle me-1"></i>Inactif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activité récente -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-history me-2"></i>Activité récente
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-point timeline-point-primary">
                                        <i class="mdi mdi-account-plus"></i>
                                    </div>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="timeline-title">Compte créé</h6>
                                            <small class="text-muted">{{ $user->created_at->format('d/m/Y à H:i') }}</small>
                                        </div>
                                        <p class="timeline-text">Le compte utilisateur a été créé dans le système.</p>
                                    </div>
                                </div>

                                @if($user->last_login_at)
                                    <div class="timeline-item">
                                        <div class="timeline-point timeline-point-success">
                                            <i class="mdi mdi-login"></i>
                                        </div>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="timeline-title">Dernière connexion</h6>
                                                <small
                                                    class="text-muted">{{ $user->last_login_at->format('d/m/Y à H:i') }}</small>
                                            </div>
                                            <p class="timeline-text">
                                                Connexion depuis l'adresse IP : {{ $user->last_login_ip ?? 'Non disponible' }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if($user->updated_at != $user->created_at)
                                    <div class="timeline-item">
                                        <div class="timeline-point timeline-point-warning">
                                            <i class="mdi mdi-pencil"></i>
                                        </div>
                                        <div class="timeline-event">
                                            <div class="timeline-header">
                                                <h6 class="timeline-title">Dernière modification</h6>
                                                <small class="text-muted">{{ $user->updated_at->format('d/m/Y à H:i') }}</small>
                                            </div>
                                            <p class="timeline-text">Les informations du compte ont été mises à jour.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations système -->
                <div class="col-lg-4">
                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-lightning-bolt me-2"></i>Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-warning">
                                    <i class="mdi mdi-pencil me-1"></i>Modifier
                                </a>
                                @if($user->id !== auth()->id())
                                    @if($user->is_active)
                                        <button type="button" class="btn btn-outline-warning"
                                            onclick="toggleUserStatus({{ $user->id }}, false)">
                                            <i class="mdi mdi-pause me-1"></i>Désactiver
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-outline-success"
                                            onclick="toggleUserStatus({{ $user->id }}, true)">
                                            <i class="mdi mdi-play me-1"></i>Activer
                                        </button>
                                    @endif
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                            <i class="mdi mdi-delete me-1"></i>Supprimer
                                        </button>
                                    </form>
                                @endif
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
                                            <span class="text-success">{{ $user->email_verified_at->format('d/m/Y') }}</span>
                                        @else
                                            <span class="text-warning">Non vérifié</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">2FA activé :</span>
                                    <span class="fw-medium">
                                        @if($user->two_factor_enabled)
                                            <span class="text-success">Oui</span>
                                        @else
                                            <span class="text-muted">Non</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Permissions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-shield-account me-2"></i>Permissions
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $permissions = [
                                    'admin' => [
                                        'Gestion complète du système',
                                        'Création et suppression d\'utilisateurs',
                                        'Configuration système',
                                        'Accès aux rapports avancés',
                                        'Gestion des sauvegardes'
                                    ],
                                    'supervisor' => [
                                        'Validation des demandes',
                                        'Supervision des agents',
                                        'Accès aux rapports',
                                        'Gestion des cartes consulaires'
                                    ],
                                    'agent' => [
                                        'Saisie des citoyens',
                                        'Création des demandes',
                                        'Consultation des données',
                                        'Impression des documents'
                                    ]
                                ];
                                $userPermissions = $permissions[$user->role] ?? [];
                            @endphp

                            @if(count($userPermissions) > 0)
                                <ul class="list-unstyled mb-0">
                                    @foreach($userPermissions as $permission)
                                        <li class="mb-2">
                                            <i class="mdi mdi-check-circle text-success me-2"></i>
                                            <small>{{ $permission }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted mb-0">Aucune permission spécifique définie.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleUserStatus(userId, status) {
                const action = status ? 'activer' : 'désactiver';

                if (confirm(`Êtes-vous sûr de vouloir ${action} cet utilisateur ?`)) {
                    fetch(`/users/${userId}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ is_active: status })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('Erreur: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Une erreur est survenue');
                        });
                }
            }
        </script>
    @endpush
@endsection
