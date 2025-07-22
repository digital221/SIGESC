@extends('layouts.contentLayoutMaster')

@section('title', 'Monitoring des connexions')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Administration /</span> Monitoring des connexions
  </h4>

  <div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar bg-label-primary rounded me-3">
              <i class="mdi mdi-account-outline mdi-20px"></i>
            </div>
            <div>
              <h5 class="mb-0">{{ $stats['total_users'] }}</h5>
              <small>Utilisateurs totaux</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar bg-label-success rounded me-3">
              <i class="mdi mdi-shield-account-outline mdi-20px"></i>
            </div>
            <div>
              <h5 class="mb-0">{{ $stats['active_sessions'] }}</h5>
              <small>Sessions actives</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar bg-label-info rounded me-3">
              <i class="mdi mdi-login-variant mdi-20px"></i>
            </div>
            <div>
              <h5 class="mb-0">{{ $stats['logins_today'] }}</h5>
              <small>Connexions aujourd'hui</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar bg-label-danger rounded me-3">
              <i class="mdi mdi-alert-circle-outline mdi-20px"></i>
            </div>
            <div>
              <h5 class="mb-0">{{ $stats['failed_attempts'] }}</h5>
              <small>Echecs (7 jours)</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Filtres -->
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <h5 class="mb-0">Filtres</h5>
          <button class="btn btn-sm btn-text" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <i class="mdi mdi-chevron-down"></i>
          </button>
        </div>
        <div class="collapse show" id="filterCollapse">
          <div class="card-body">
            <form action="{{ route('admin.login-monitoring.index') }}" method="GET" class="row g-3">
              <div class="col-md-3">
                <label for="user_id" class="form-label">Utilisateur</label>
                <select id="user_id" name="user_id" class="form-select">
                  <option value="">Tous les utilisateurs</option>
                  @foreach($users as $user)
                  <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->email }})
                  </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-3">
                <label for="status" class="form-label">Statut</label>
                <select id="status" name="status" class="form-select">
                  <option value="">Tous les statuts</option>
                  <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Connexions réussies</option>
                  <option value="logout" {{ request('status') == 'logout' ? 'selected' : '' }}>Déconnexions</option>
                  <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échecs de connexion</option>
                </select>
              </div>

              <div class="col-md-3">
                <label for="device" class="form-label">Appareil</label>
                <select id="device" name="device" class="form-select">
                  <option value="">Tous les appareils</option>
                  <option value="desktop" {{ request('device') == 'desktop' ? 'selected' : '' }}>Ordinateur</option>
                  <option value="mobile" {{ request('device') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                  <option value="tablet" {{ request('device') == 'tablet' ? 'selected' : '' }}>Tablette</option>
                </select>
              </div>

              <div class="col-md-3">
                <label for="ip_address" class="form-label">Adresse IP</label>
                <input type="text" id="ip_address" name="ip_address" class="form-control" value="{{ request('ip_address') }}" placeholder="Ex: 192.168.1.1">
              </div>

              <div class="col-md-3">
                <label for="date_from" class="form-label">Date début</label>
                <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
              </div>

              <div class="col-md-3">
                <label for="date_to" class="form-label">Date fin</label>
                <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
              </div>

              <div class="col-md-6 d-flex align-items-end">
                <div class="btn-group">
                  <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-filter-outline me-1"></i> Filtrer
                  </button>
                  <a href="{{ route('activity.logs') }}" class="btn btn-outline-secondary">
                    <i class="mdi mdi-refresh me-1"></i> Réinitialiser
                  </a>
                  <a href="{{ route('activity.logs.export') }}?{{ http_build_query(request()->query()) }}" class="btn btn-outline-success">
                    <i class="mdi mdi-file-export-outline me-1"></i> Exporter CSV
                  </a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Tableau des connexions -->
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Historique des connexions</h5>
          <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
            <i class="mdi mdi-delete-outline me-1"></i> Vider l'historique
          </button>
        </div>
        <div class="table-responsive text-nowrap">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Utilisateur</th>
                <th>Adresse IP</th>
                <th>Appareil / Navigateur</th>
                <th>Localisation</th>
                <th>Statut</th>
                <th>Date et heure</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($logs as $log)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                      <span class="avatar-initial rounded-circle bg-label-primary">
                        {{ substr($log->user->name ?? 'U', 0, 1) }}
                      </span>
                    </div>
                    <div>
                      <strong>{{ $log->user->name ?? 'Inconnu' }}</strong>
                      <div class="small text-muted">{{ $log->user->email ?? 'N/A' }}</div>
                    </div>
                  </div>
                </td>
                <td>
                  <span>{{ $log->ip_address }}</span>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    @if($log->device_type == 'mobile')
                      <i class="mdi mdi-cellphone me-2 text-info"></i>
                    @elseif($log->device_type == 'tablet')
                      <i class="mdi mdi-tablet me-2 text-warning"></i>
                    @else
                      <i class="mdi mdi-monitor me-2 text-primary"></i>
                    @endif
                    <div>
                      <span>{{ $log->device_type }}</span>
                      <div class="small text-muted">{{ $log->browser }} / {{ $log->platform }}</div>
                    </div>
                  </div>
                </td>
                <td>{{ $log->location ?? 'Inconnue' }}</td>
                <td>
                  @if($log->status == 'success')
                    @if($log->is_current)
                      <span class="badge bg-label-success">Session active</span>
                    @else
                      <span class="badge bg-label-primary">Connexion réussie</span>
                    @endif
                  @elseif($log->status == 'logout')
                    <span class="badge bg-label-secondary">Déconnexion</span>
                  @elseif($log->status == 'failed')
                    <span class="badge bg-label-danger">Échec de connexion</span>
                  @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                <td>
                  <form action="{{ route('activity.logs.destroy', $log->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-text text-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?')">
                      <i class="mdi mdi-delete"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center py-4">
                  <div class="text-muted">
                    <i class="mdi mdi-information-outline mdi-24px mb-2"></i>
                    <p>Aucun historique de connexion trouvé.</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">
          <div class="d-flex justify-content-center">
            {{ $logs->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmation pour vider l'historique -->
<div class="modal fade" id="clearHistoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Vider l'historique des connexions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning">
          <i class="mdi mdi-alert-outline"></i>
          Cette action supprimera définitivement tous les enregistrements d'historique de connexion, à l'exception des sessions actuellement actives.
        </div>
        <p>Êtes-vous sûr de vouloir continuer ?</p>
        
        <form action="{{ route('activity.logs.clear') }}" method="POST" id="clearHistoryForm">
          @csrf
          <input type="hidden" name="confirm" value="confirm">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-danger" onclick="document.getElementById('clearHistoryForm').submit()">
          <i class="mdi mdi-delete-outline me-1"></i> Vider l'historique
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
