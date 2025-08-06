@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Gestion des Rôles et Permissions')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
@endsection

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Résumé des rôles et accès</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rôle</th>
                                    <th>Catégorie</th>
                                    <th>Accès principaux</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="fw-bold">admin</span> <span class="badge bg-danger">Rôle système</span></td>
                                    <td>Administrateur</td>
                                    <td>Tous les accès (utilisateurs, cartes, citoyens, paramètres, suppression, etc.)</td>
                                </tr>
                                <tr>
                                    <td><span class="fw-bold">supervisor</span></td>
                                    <td>Superviseur</td>
                                    <td>Voir utilisateurs, voir/créer/éditer cartes et citoyens, voir paramètres</td>
                                </tr>
                                <tr>
                                    <td><span class="fw-bold">agent</span></td>
                                    <td>Agent</td>
                                    <td>Voir/créer/éditer cartes et citoyens</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="card-title mb-1">🔐 Gestion des Rôles & Permissions</h4>
                        <p class="text-muted mb-0">Attribuez des rôles et des permissions aux utilisateurs</p>
                    </div>
                    <div class="d-flex gap-2">
                        @can('manage_users')
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                                <i class="mdi mdi-plus me-1"></i> Nouveau rôle
                            </button>
                        @endcan
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i> Retour aux utilisateurs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom du rôle</th>
                                    <th>Catégorie</th>
                                    <th>Permissions</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    <tr>
                                        <td>
                                            {{ $role->name }}
                                            @if($role->name === 'admin')
                                                <span class="badge bg-danger">Rôle système</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($role->name === 'admin')
                                                Administrateur
                                            @elseif($role->name === 'supervisor')
                                                Superviseur
                                            @elseif($role->name === 'agent')
                                                Agent
                                            @else
                                                Personnalisé
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                            $permissionLabels = [
                                                'view_users' => 'Voir les utilisateurs',
                                                'create_users' => 'Créer des utilisateurs',
                                                'edit_users' => 'Modifier les utilisateurs',
                                                'delete_users' => 'Supprimer les utilisateurs',
                                                'manage_users' => 'Gérer les utilisateurs',
                                                'view_cards' => 'Voir les cartes',
                                                'create_cards' => 'Créer des cartes',
                                                'edit_cards' => 'Modifier les cartes',
                                                'delete_cards' => 'Supprimer les cartes',
                                                'manage_cards' => 'Gérer les cartes',
                                                'approve_cards' => 'Approuver les cartes',
                                                'view_citizens' => 'Voir les citoyens',
                                                'create_citizens' => 'Créer des citoyens',
                                                'edit_citizens' => 'Modifier les citoyens',
                                                'delete_citizens' => 'Supprimer les citoyens',
                                                'manage_citizens' => 'Gérer les citoyens',
                                                'view_settings' => 'Voir les paramètres',
                                                'manage_settings' => 'Gérer les paramètres',
                                            ];
                                            @endphp
                                            @foreach($role->permissions as $permission)
                                                <span class="badge bg-primary me-1">
                                                    {{ $permissionLabels[$permission->name] ?? $permission->name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @can('manage_users')
                                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                                    data-bs-target="#editRoleModal{{ $role->id }}"
                                                    @if($role->name === 'admin') disabled @endif>
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <form action="{{ route('users.roles.destroy', $role) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Supprimer ce rôle ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        @if($role->name === 'admin') disabled @endif>
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- Modal édition rôle -->
                                    <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('users.roles.update', $role) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Modifier le rôle</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="role_name_{{ $role->id }}" class="form-label">Nom du
                                                                rôle</label>
                                                            <input type="text" class="form-control"
                                                                id="role_name_{{ $role->id }}" name="name"
                                                                value="{{ $role->name }}" required
                                                                @if($role->name === 'admin') disabled @endif>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Permissions</label>
                                                            <div class="row">
                                                                @foreach($permissions as $permission)
                                                                    <div class="col-6">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                name="permissions[]" value="{{ $permission->name }}"
                                                                                id="edit_perm_{{ $role->id }}_{{ $permission->id }}"
                                                                                {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}
                                                                                @if($role->name === 'admin') disabled @endif>
                                                                            <label class="form-check-label"
                                                                                for="edit_perm_{{ $role->id }}_{{ $permission->id }}">
                                                                                {{ $permissionLabels[$permission->name] ?? $permission->name }}
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary"
                                                            data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary"
                                                            @if($role->name === 'admin') disabled @endif>Enregistrer</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Aucun rôle trouvé.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal création rôle -->
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('users.roles.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Créer un nouveau rôle</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="role_name" class="form-label">Nom du rôle</label>
                            <input type="text" class="form-control" id="role_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Permissions</label>
                            <div class="row">
                                @foreach($permissions as $permission)
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                {{ $permissionLabels[$permission->name] ?? $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
