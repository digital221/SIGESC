@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Mon Profil')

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
  <div class="row">
    <div class="col-md-12">
    <!-- Header -->
    <div class="card mb-4">
      <div class="card-header">
      <div class="d-flex align-items-center">
        <div class="avatar me-3">
        <div class="avatar-initial bg-label-primary rounded-circle">
          <i class="mdi mdi-account-cog mdi-24px"></i>
        </div>
        </div>
        <div>
        <h4 class="card-title mb-1">🇸🇳 Paramètres du Profil</h4>
        <p class="text-muted mb-0">Gérez vos informations personnelles et préférences</p>
        </div>
      </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
      <a class="nav-link active" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#account-tab">
        <i class="mdi mdi-account-outline mdi-20px me-1"></i>Compte
      </a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#security-tab">
        <i class="mdi mdi-lock-outline mdi-20px me-1"></i>Sécurité
      </a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="javascript:void(0);" data-bs-toggle="tab" data-bs-target="#notifications-tab">
        <i class="mdi mdi-bell-outline mdi-20px me-1"></i>Notifications
      </a>
      </li>

    </ul>

    <div class="tab-content">
      <!-- Account Tab -->
      <div class="tab-pane fade show active" id="account-tab">
      <div class="card mb-4">
        <h4 class="card-header">Informations du Profil</h4>
        <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4 mb-4">
          <img src="{{asset('assets/img/avatars/1.png')}}" alt="user-avatar" class="d-block w-px-120 h-px-120 rounded" id="uploadedAvatar" />
          <div class="button-wrapper">
          <label for="upload" class="btn btn-primary me-2 mb-3" tabindex="0">
            <span class="d-none d-sm-block">Changer la photo</span>
            <i class="mdi mdi-tray-arrow-up d-block d-sm-none"></i>
            <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg" />
          </label>
          <button type="button" class="btn btn-outline-danger account-image-reset mb-3">
            <i class="mdi mdi-reload d-block d-sm-none"></i>
            <span class="d-none d-sm-block">Réinitialiser</span>
          </button>
          <div class="text-muted small">Formats acceptés: JPG, PNG. Taille max: 2MB</div>
          </div>
        </div>

        <form method="patch" action="{{ route('profile.update') }}">
          @csrf
          @method('patch')

          <div class="row gy-4">
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
                 value="{{ old('name', $user->name) }}" required autofocus />
            <label for="name">Nom complet</label>
            @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                 value="{{ old('email', $user->email) }}" required />
            <label for="email">Email</label>
            @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input type="text" class="form-control" id="phone" name="phone"
                 value="{{ old('phone', $user->phone) }}" />
            <label for="phone">Téléphone</label>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input type="text" class="form-control" id="position" name="position"
                 value="{{ old('position', $user->position) }}" />
            <label for="position">Poste</label>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <select id="consulate_id" name="consulate_id" class="form-select">
              <option value="">Aucun consulat assigné</option>
              {{-- Consulate options removed for single consulate system --}}
            </select>
            <label for="consulate_id">Consulat</label>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <select id="role" name="role" class="form-select">
              <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
              <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
              <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>Agent consulaire</option>
            </select>
            <label for="role">Rôle</label>
            </div>
          </div>
          </div>

          <h5 class="fw-semibold mt-5 mb-4">Préférences générales</h5>
          <div class="row gy-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
              <select id="language" name="language" class="form-select">
                <option value="fr" selected>Français</option>
                <option value="en">English</option>
                <option value="ar">العربية</option>
              </select>
              <label for="language">Langue</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
              <select id="timezone" name="timezone" class="form-select">
                <option value="Africa/Dakar" selected>Dakar (GMT+0)</option>
                <option value="Europe/Paris">Paris (GMT+1)</option>
                <option value="America/New_York">New York (GMT-5)</option>
              </select>
              <label for="timezone">Fuseau horaire</label>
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
              <select id="theme" name="theme" class="form-select">
                <option value="light" selected>Clair</option>
                <option value="dark">Sombre</option>
                <option value="auto">Automatique</option>
              </select>
              <label for="theme">Thème</label>
              </div>
            </div>
            <div class="col-md-12 mt-2">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="notifications_enabled" name="notifications_enabled" checked>
                <label class="form-check-label" for="notifications_enabled">Activer les notifications</label>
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

      <!-- Security Tab -->
      <div class="tab-pane fade" id="security-tab">
      <div class="card mb-4">
        <h4 class="card-header">Changer le mot de passe</h4>
        <div class="card-body">
        <form method="post" action="{{ route('password.update') }}">
          @csrf
          @method('put')

          <div class="row gy-4">
          <div class="col-12">
            <div class="form-floating form-floating-outline">
            <input class="form-control @error('current_password') is-invalid @enderror" type="password"
                 id="current_password" name="current_password" required />
            <label for="current_password">Mot de passe actuel</label>
            @error('current_password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input class="form-control @error('password') is-invalid @enderror" type="password"
                 id="password" name="password" required />
            <label for="password">Nouveau mot de passe</label>
            @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating form-floating-outline">
            <input class="form-control @error('password_confirmation') is-invalid @enderror" type="password"
                 id="password_confirmation" name="password_confirmation" required />
            <label for="password_confirmation">Confirmer le mot de passe</label>
            @error('password_confirmation')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
            </div>
          </div>
          </div>

          <div class="mt-4">
          <button type="submit" class="btn btn-primary me-2">
            <i class="mdi mdi-lock-reset me-1"></i>Changer le mot de passe
          </button>
          </div>
        </form>
        </div>
      </div>

      <!-- Two Factor Authentication -->
      <div class="card mb-4">
        <h4 class="card-header">Authentification à deux facteurs</h4>
        <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div>
          <h6 class="mb-1">Authentification à deux facteurs (2FA)</h6>
          <p class="text-muted mb-0">Ajoutez une couche de sécurité supplémentaire à votre compte</p>
          </div>
          <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="two_factor_enabled"
               {{ $user->two_factor_enabled ? 'checked' : '' }} />
          <label class="form-check-label" for="two_factor_enabled"></label>
          </div>
        </div>

        @if($user->two_factor_enabled)
        <div class="alert alert-success mt-3">
        <i class="mdi mdi-shield-check me-2"></i>
        L'authentification à deux facteurs est activée sur votre compte.
        </div>
      @else
        <div class="alert alert-info mt-3">
        <i class="mdi mdi-information me-2"></i>
        Activez l'authentification à deux facteurs pour sécuriser davantage votre compte.
        </div>
      @endif
        </div>
      </div>

      <!-- Login History -->
      <div class="card">
        <h4 class="card-header">Historique des connexions</h4>
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-borderless">
          <thead class="table-light">
            <tr>
            <th>Appareil</th>
            <th>Localisation</th>
            <th>Date</th>
            <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @forelse($loginHistory as $log)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                @if($log->device_type == 'mobile')
                  <i class="mdi mdi-cellphone me-2 text-info"></i>
                @elseif($log->device_type == 'tablet')
                  <i class="mdi mdi-tablet me-2 text-warning"></i>
                @else
                  <i class="mdi mdi-monitor me-2 text-primary"></i>
                @endif
                <span>{{ $log->browser }} sur {{ $log->platform }}</span>
                </div>
              </td>
              <td>
                {{ $log->location ?? 'Localisation inconnue' }}
                <div class="small text-muted">IP: {{ $log->ip_address }}</div>
              </td>
              <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}</td>
              <td>
                @if($log->is_current)
                <span class="badge bg-label-success">Actuelle</span>
                @elseif($log->status == 'failed')
                <span class="badge bg-label-danger">Échec</span>
                @else
                <span class="badge bg-label-secondary">Terminée</span>
                @endif
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center py-3">
                <div class="text-muted">
                  <i class="mdi mdi-information-outline mdi-24px"></i>
                  <p class="mb-0">Aucun historique de connexion disponible</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
          </table>
        </div>
        </div>
      </div>
      </div>

      <!-- Notifications Tab -->
      <div class="tab-pane fade" id="notifications-tab">
      <div class="card">
        <h4 class="card-header">Préférences de notification</h4>
        <div class="card-body">
        <div class="row gy-4">
          <div class="col-12">
          <h6>Notifications par email</h6>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="email_new_cards" checked />
            <label class="form-check-label" for="email_new_cards">
            Nouvelles demandes de cartes
            </label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="email_status_changes" checked />
            <label class="form-check-label" for="email_status_changes">
            Changements de statut des cartes
            </label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="email_system_updates" />
            <label class="form-check-label" for="email_system_updates">
            Mises à jour du système
            </label>
          </div>
          </div>

          <div class="col-12">
          <h6>Notifications push</h6>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="push_urgent_cards" checked />
            <label class="form-check-label" for="push_urgent_cards">
            Cartes urgentes
            </label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="push_deadlines" checked />
            <label class="form-check-label" for="push_deadlines">
            Échéances importantes
            </label>
          </div>
          </div>
        </div>

        <div class="mt-4">
          <button type="button" class="btn btn-primary me-2">
          <i class="mdi mdi-check me-1"></i>Sauvegarder les préférences
          </button>
        </div>
        </div>
      </div>
      </div>

      <!-- Preferences Tab -->

    </div>

    <!-- Delete Account -->
    <div class="card mt-4">
      <h5 class="card-header text-danger">Zone de danger</h5>
      <div class="card-body">
      <div class="mb-3">
        <div class="alert alert-warning">
        <h6 class="alert-heading mb-1">Êtes-vous sûr de vouloir supprimer votre compte?</h6>
        <p class="mb-0">Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées.</p>
        </div>
      </div>

      <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte? Cette action est irréversible.')">
        @csrf
        @method('delete')

        <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="confirm_deletion" id="confirm_deletion" required />
        <label class="form-check-label" for="confirm_deletion">
          Je confirme la suppression de mon compte
        </label>
        </div>

        <button type="submit" class="btn btn-danger">
        <i class="mdi mdi-delete me-1"></i>Supprimer le compte
        </button>
      </form>
      </div>
    </div>
    </div>
  </div>

  @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
    // Handle file upload
    const uploadInput = document.getElementById('upload');
    const uploadedAvatar = document.getElementById('uploadedAvatar');
    const resetButton = document.querySelector('.account-image-reset');

    if (uploadInput) {
    uploadInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
      uploadedAvatar.src = e.target.result;
      };
      reader.readAsDataURL(file);
      }
    });
    }

    if (resetButton) {
    resetButton.addEventListener('click', function() {
      uploadedAvatar.src = '{{asset("assets/img/avatars/1.png")}}';
      uploadInput.value = '';
    });
    }

    // Handle 2FA toggle
    const twoFactorToggle = document.getElementById('two_factor_enabled');
    if (twoFactorToggle) {
    twoFactorToggle.addEventListener('change', function() {
      if (this.checked) {
      // Enable 2FA
      fetch('/profile/two-factor-authentication', {
      method: 'POST',
      headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Content-Type': 'application/json',
      }
      })
      .then(response => response.json())
      .then(data => {
      if (data.success) {
      location.reload();
      }
      });
      } else {
      // Disable 2FA
      if (confirm('Êtes-vous sûr de vouloir désactiver l\'authentification à deux facteurs?')) {
      fetch('/profile/two-factor-authentication', {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      }
      })
      .then(response => response.json())
      .then(data => {
      if (data.success) {
        location.reload();
      }
      });
      } else {
      this.checked = true;
      }
      }
    });
    }
    });
    </script>
  @endpush
@endsection
