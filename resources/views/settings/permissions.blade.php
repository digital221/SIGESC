@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration des Permissions')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- En-tête -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">
            <i class="bx bx-shield me-2"></i>{{ __('Configuration des Permissions') }}
          </h5>
          <small class="text-muted">{{ __('Gestion des rôles, permissions et sécurité d\'accès par module') }}</small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i>{{ __('Retour aux Paramètres') }}
          </a>
        </div>
      </div>
    </div>

    <!-- Navigation Settings -->
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.index') }}">
          <i class="bx bx-cog me-1"></i>{{ __('Général') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.modules') }}">
          <i class="bx bx-grid-alt me-1"></i>{{ __('Modules') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.workflows') }}">
          <i class="bx bx-git-branch me-1"></i>{{ __('Workflows') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('settings.documents') }}">
          <i class="bx bx-file me-1"></i>{{ __('Documents') }}
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="{{ route('settings.permissions') }}">
          <i class="bx bx-shield me-1"></i>{{ __('Permissions') }}
        </a>
      </li>
    </ul>

    <form id="permissionsForm" method="POST" action="{{ route('settings.permissions.update') }}">
      @csrf

      <!-- Rôles et Permissions par Module -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-user-check me-2"></i>{{ __('Matrice des Permissions par Module') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th width="20%">{{ __('Module / Action') }}</th>
                  <th width="15%" class="text-center">
                    <i class="bx bx-crown text-warning me-1"></i>{{ __('Admin') }}
                  </th>
                  <th width="15%" class="text-center">
                    <i class="bx bx-user-voice text-info me-1"></i>{{ __('Superviseur') }}
                  </th>
                  <th width="15%" class="text-center">
                    <i class="bx bx-user text-primary me-1"></i>{{ __('Employé') }}
                  </th>
                  <th width="15%" class="text-center">
                    <i class="bx bx-user-circle text-secondary me-1"></i>{{ __('Invité') }}
                  </th>
                  <th width="20%">{{ __('Description') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach($permissionMatrix as $module => $actions)
                <tr class="table-secondary">
                  <td colspan="6" class="fw-bold">
                    <i class="bx {{ $module == 'consular_cards' ? 'bx-id-card' : ($module == 'visas' ? 'bx-passport' : 'bx-file-blank') }} me-2"></i>
                    {{ __(ucfirst(str_replace('_', ' ', $module))) }}
                  </td>
                </tr>
                @foreach($actions as $action => $permissions)
                <tr>
                  <td class="ps-4">
                    <i class="bx bx-{{ $action == 'view' ? 'show' : ($action == 'create' ? 'plus' : ($action == 'edit' ? 'edit' : ($action == 'delete' ? 'trash' : 'cog'))) }} me-2 text-muted"></i>
                    {{ __(ucfirst(str_replace('_', ' ', $action))) }}
                  </td>
                  @foreach(['admin', 'supervisor', 'employee', 'guest'] as $role)
                  <td class="text-center">
                    <div class="form-check form-switch d-flex justify-content-center">
                      <input class="form-check-input" type="checkbox" 
                             name="permission_{{ $module }}_{{ $action }}_{{ $role }}" 
                             id="permission_{{ $module }}_{{ $action }}_{{ $role }}" 
                             value="1" {{ $permissions[$role] ? 'checked' : '' }}
                             {{ $role == 'admin' ? 'checked disabled' : '' }}>
                    </div>
                  </td>
                  @endforeach
                  <td class="small text-muted">
                    {{ $permissions['description'] ?? __('Permission pour') . ' ' . __(str_replace('_', ' ', $action)) }}
                  </td>
                </tr>
                @endforeach
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Permissions Spéciales -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-key me-2"></i>{{ __('Permissions Spéciales') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($specialPermissions as $category => $permissions)
            <div class="col-md-6 mb-4">
              <h6 class="text-primary mb-3">
                <i class="bx bx-{{ $category == 'system' ? 'cog' : ($category == 'security' ? 'shield' : 'users') }} me-2"></i>
                {{ __(ucfirst($category)) }}
              </h6>
              @foreach($permissions as $permKey => $permission)
              <div class="card border mb-3">
                <div class="card-body p-3">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                      <h6 class="mb-1">{{ $permission['name'] }}</h6>
                      <small class="text-muted">{{ $permission['description'] }}</small>
                    </div>
                    <span class="badge bg-{{ $permission['level'] == 'critical' ? 'danger' : ($permission['level'] == 'high' ? 'warning' : 'info') }}">
                      {{ __(ucfirst($permission['level'])) }}
                    </span>
                  </div>
                  <div class="row g-2">
                    @foreach(['admin', 'supervisor', 'employee'] as $role)
                    <div class="col-4">
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="special_{{ $category }}_{{ $permKey }}_{{ $role }}" 
                               id="special_{{ $category }}_{{ $permKey }}_{{ $role }}" 
                               value="1" {{ $permission['roles'][$role] ? 'checked' : '' }}
                               {{ $role == 'admin' && $permission['level'] == 'critical' ? 'checked disabled' : '' }}>
                        <label class="form-check-label small" for="special_{{ $category }}_{{ $permKey }}_{{ $role }}">
                          {{ __(ucfirst($role)) }}
                        </label>
                      </div>
                    </div>
                    @endforeach
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Paramètres de Sécurité -->
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="mb-0">
            <i class="bx bx-shield-check me-2"></i>{{ __('Paramètres de Sécurité') }}
          </h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Authentification') }}</h6>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="two_factor_required" 
                         id="two_factor_required" value="1">
                  <label class="form-check-label" for="two_factor_required">
                    {{ __('Authentification à Deux Facteurs Obligatoire') }}
                  </label>
                </div>
                <small class="text-muted">{{ __('Exiger 2FA pour tous les utilisateurs') }}</small>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ __('Durée de Session (minutes)') }}</label>
                <input type="number" class="form-control" name="session_timeout" 
                       value="{{ old('session_timeout', '120') }}" min="15" max="480">
              </div>
              <div class="mb-3">
                <label class="form-label">{{ __('Tentatives de Connexion Max') }}</label>
                <input type="number" class="form-control" name="max_login_attempts" 
                       value="{{ old('max_login_attempts', '5') }}" min="3" max="10">
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <h6 class="text-muted mb-3">{{ __('Contrôle d\'Accès') }}</h6>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="ip_whitelist_enabled" 
                         id="ip_whitelist_enabled" value="1">
                  <label class="form-check-label" for="ip_whitelist_enabled">
                    {{ __('Liste Blanche d\'IP') }}
                  </label>
                </div>
                <small class="text-muted">{{ __('Restreindre l\'accès à certaines IP') }}</small>
              </div>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="department_isolation" 
                         id="department_isolation" value="1" checked>
                  <label class="form-check-label" for="department_isolation">
                    {{ __('Isolation par Département') }}
                  </label>
                </div>
                <small class="text-muted">{{ __('Les utilisateurs ne voient que leur département') }}</small>
              </div>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="audit_all_actions" 
                         id="audit_all_actions" value="1" checked>
                  <label class="form-check-label" for="audit_all_actions">
                    {{ __('Audit Complet') }}
                  </label>
                </div>
                <small class="text-muted">{{ __('Enregistrer toutes les actions utilisateur') }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Gestion des Rôles Personnalisés -->
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">
            <i class="bx bx-user-plus me-2"></i>{{ __('Rôles Personnalisés') }}
          </h6>
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCustomRole()">
            <i class="bx bx-plus me-1"></i>{{ __('Ajouter un Rôle') }}
          </button>
        </div>
        <div class="card-body">
          <div id="customRolesContainer">
            @foreach($customRoles as $index => $role)
            <div class="custom-role-item border rounded p-3 mb-3" data-index="{{ $index }}">
              <div class="row align-items-center">
                <div class="col-md-3 mb-2">
                  <label class="form-label small">{{ __('Nom du Rôle') }}</label>
                  <input type="text" class="form-control form-control-sm" 
                         name="custom_roles[{{ $index }}][name]" 
                         value="{{ $role['name'] }}" required>
                </div>
                <div class="col-md-4 mb-2">
                  <label class="form-label small">{{ __('Description') }}</label>
                  <input type="text" class="form-control form-control-sm" 
                         name="custom_roles[{{ $index }}][description]" 
                         value="{{ $role['description'] }}">
                </div>
                <div class="col-md-3 mb-2">
                  <label class="form-label small">{{ __('Niveau d\'Accès') }}</label>
                  <select class="form-select form-select-sm" name="custom_roles[{{ $index }}][level]">
                    <option value="low" {{ $role['level'] == 'low' ? 'selected' : '' }}>{{ __('Faible') }}</option>
                    <option value="medium" {{ $role['level'] == 'medium' ? 'selected' : '' }}>{{ __('Moyen') }}</option>
                    <option value="high" {{ $role['level'] == 'high' ? 'selected' : '' }}>{{ __('Élevé') }}</option>
                  </select>
                </div>
                <div class="col-md-2 mb-2 text-end">
                  <button type="button" class="btn btn-outline-danger btn-sm" 
                          onclick="removeCustomRole({{ $index }})">
                    <i class="bx bx-trash"></i>
                  </button>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @if(empty($customRoles))
          <div class="text-center text-muted py-4">
            <i class="bx bx-user-plus display-4 d-block mb-2"></i>
            <p>{{ __('Aucun rôle personnalisé défini') }}</p>
            <small>{{ __('Cliquez sur "Ajouter un Rôle" pour créer un rôle personnalisé') }}</small>
          </div>
          @endif
        </div>
      </div>

      <!-- Actions -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">{{ __('Enregistrer la Configuration') }}</h6>
                  <small class="text-muted">{{ __('Les modifications de permissions prendront effet immédiatement') }}</small>
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-outline-info" onclick="previewPermissions()">
                    <i class="bx bx-show me-1"></i>{{ __('Aperçu') }}
                  </button>
                  <button type="button" class="btn btn-outline-warning" onclick="resetToDefaults()">
                    <i class="bx bx-refresh me-1"></i>{{ __('Réinitialiser') }}
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>{{ __('Enregistrer') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('page-script')
<script>
let customRoleIndex = {{ count($customRoles ?? []) }};

document.addEventListener('DOMContentLoaded', function() {
    // Gestion du formulaire
    const form = document.getElementById('permissionsForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            // Ajouter les checkboxes non cochées avec la valeur 0
            const checkboxes = form.querySelectorAll('input[type="checkbox"]:not(:disabled)');
            checkboxes.forEach(checkbox => {
                if (!checkbox.checked) {
                    formData.append(checkbox.name, '0');
                }
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '{{ __("Succès") }}',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: '{{ __("OK") }}'
                    });
                } else {
                    Swal.fire({
                        title: '{{ __("Erreur") }}',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: '{{ __("OK") }}'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: '{{ __("Erreur") }}',
                    text: '{{ __("Une erreur est survenue lors de la sauvegarde") }}',
                    icon: 'error',
                    confirmButtonText: '{{ __("OK") }}'
                });
            });
        });
    }
});

function addCustomRole() {
    const container = document.getElementById('customRolesContainer');
    const emptyMessage = container.querySelector('.text-center');
    if (emptyMessage) {
        emptyMessage.remove();
    }
    
    const roleHtml = `
        <div class="custom-role-item border rounded p-3 mb-3" data-index="${customRoleIndex}">
            <div class="row align-items-center">
                <div class="col-md-3 mb-2">
                    <label class="form-label small">{{ __('Nom du Rôle') }}</label>
                    <input type="text" class="form-control form-control-sm" 
                           name="custom_roles[${customRoleIndex}][name]" 
                           placeholder="{{ __('Ex: Consultant') }}" required>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label small">{{ __('Description') }}</label>
                    <input type="text" class="form-control form-control-sm" 
                           name="custom_roles[${customRoleIndex}][description]" 
                           placeholder="{{ __('Description du rôle') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label small">{{ __('Niveau d\'Accès') }}</label>
                    <select class="form-select form-select-sm" name="custom_roles[${customRoleIndex}][level]">
                        <option value="low">{{ __('Faible') }}</option>
                        <option value="medium" selected>{{ __('Moyen') }}</option>
                        <option value="high">{{ __('Élevé') }}</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" 
                            onclick="removeCustomRole(${customRoleIndex})">
                        <i class="bx bx-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', roleHtml);
    customRoleIndex++;
}

function removeCustomRole(index) {
    const roleItem = document.querySelector(`.custom-role-item[data-index="${index}"]`);
    if (roleItem) {
        roleItem.remove();
        
        // Si plus de rôles, afficher le message vide
        const container = document.getElementById('customRolesContainer');
        if (container.children.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="bx bx-user-plus display-4 d-block mb-2"></i>
                    <p>{{ __('Aucun rôle personnalisé défini') }}</p>
                    <small>{{ __('Cliquez sur "Ajouter un Rôle" pour créer un rôle personnalisé') }}</small>
                </div>
            `;
        }
    }
}

function previewPermissions() {
    const adminCount = document.querySelectorAll('input[name*="_admin"]:checked').length;
    const supervisorCount = document.querySelectorAll('input[name*="_supervisor"]:checked').length;
    const employeeCount = document.querySelectorAll('input[name*="_employee"]:checked').length;
    
    Swal.fire({
        title: '{{ __("Aperçu des Permissions") }}',
        html: `
            <div class="text-start">
                <h6>{{ __("Répartition des Permissions") }}</h6>
                <div class="row text-center mb-3">
                    <div class="col-3">
                        <div class="badge bg-warning fs-6">${adminCount}</div>
                        <div class="small">Admin</div>
                    </div>
                    <div class="col-3">
                        <div class="badge bg-info fs-6">${supervisorCount}</div>
                        <div class="small">Superviseur</div>
                    </div>
                    <div class="col-3">
                        <div class="badge bg-primary fs-6">${employeeCount}</div>
                        <div class="small">Employé</div>
                    </div>
                    <div class="col-3">
                        <div class="badge bg-secondary fs-6">${document.querySelectorAll('.custom-role-item').length}</div>
                        <div class="small">Personnalisés</div>
                    </div>
                </div>
                <hr>
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>{{ __("Configuration semble cohérente. Vérifiez les permissions critiques.") }}
                </div>
            </div>
        `,
        icon: 'info',
        confirmButtonText: '{{ __("Fermer") }}'
    });
}

function resetToDefaults() {
    Swal.fire({
        title: '{{ __("Réinitialiser les Permissions") }}',
        text: '{{ __("Êtes-vous sûr de vouloir réinitialiser toutes les permissions par défaut ?") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("Oui, réinitialiser") }}',
        cancelButtonText: '{{ __("Annuler") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Réinitialiser les permissions par défaut
            document.querySelectorAll('input[type="checkbox"]:not(:disabled)').forEach(checkbox => {
                // Logique par défaut : Admin tout, Superviseur lecture/écriture, Employé lecture
                const isAdmin = checkbox.name.includes('_admin');
                const isSupervisor = checkbox.name.includes('_supervisor');
                const isEmployee = checkbox.name.includes('_employee');
                const isView = checkbox.name.includes('_view');
                
                if (isAdmin) {
                    checkbox.checked = true;
                } else if (isSupervisor) {
                    checkbox.checked = !checkbox.name.includes('_delete');
                } else if (isEmployee) {
                    checkbox.checked = isView;
                } else {
                    checkbox.checked = false;
                }
            });
            
            // Réinitialiser les paramètres de sécurité
            document.querySelector('input[name="session_timeout"]').value = '120';
            document.querySelector('input[name="max_login_attempts"]').value = '5';
            document.querySelector('input[name="department_isolation"]').checked = true;
            document.querySelector('input[name="audit_all_actions"]').checked = true;
            
            // Supprimer les rôles personnalisés
            document.getElementById('customRolesContainer').innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="bx bx-user-plus display-4 d-block mb-2"></i>
                    <p>{{ __('Aucun rôle personnalisé défini') }}</p>
                    <small>{{ __('Cliquez sur "Ajouter un Rôle" pour créer un rôle personnalisé') }}</small>
                </div>
            `;
            
            Swal.fire({
                title: '{{ __("Réinitialisé") }}',
                text: '{{ __("Les permissions ont été réinitialisées. N\'oubliez pas de sauvegarder.") }}',
                icon: 'success',
                confirmButtonText: '{{ __("OK") }}'
            });
        }
    });
}
</script>

<style>
.table th, .table td {
    vertical-align: middle;
}

.form-check-input:disabled {
    opacity: 0.7;
}

.custom-role-item {
    background: #f8f9fa;
    transition: all 0.2s ease;
}

.custom-role-item:hover {
    background: #e9ecef;
    border-color: #dee2e6 !important;
}

.badge {
    font-size: 0.75em;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .nav-pills {
        flex-direction: column;
    }
}
</style>
@endsection
