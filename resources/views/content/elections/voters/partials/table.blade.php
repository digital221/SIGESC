<!-- Voters Table -->
<div class="table-responsive">
  <table class="table table-hover">
    <thead class="table-light">
      <tr>
        <th>ID Électeur</th>
        <th>Nom Complet</th>
        <th>Email</th>
        <th>Bureau de Vote</th>
        <th>Statut</th>
        <th>Date d'inscription</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($voters as $voter)
      <tr>
        <td>
          <span class="fw-semibold">{{ $voter->voter_id }}</span>
        </td>
        <td>
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm me-3">
              <div class="avatar-initial bg-label-primary rounded-circle">
                {{ strtoupper(substr($voter->first_name, 0, 1) . substr($voter->last_name, 0, 1)) }}
              </div>
            </div>
            <div>
              <h6 class="mb-0">{{ $voter->first_name }} {{ $voter->last_name }}</h6>
              <small class="text-muted">{{ $voter->nationality }}</small>
            </div>
          </div>
        </td>
        <td>
          <span>{{ $voter->email }}</span>
          @if($voter->phone)
          <br><small class="text-muted">{{ $voter->phone }}</small>
          @endif
        </td>
        <td>
          @if($voter->votingStation)
          <span class="badge bg-label-info">{{ $voter->votingStation->name }}</span>
          @else
          <span class="badge bg-label-warning">Non assigné</span>
          @endif
        </td>
        <td>
          @switch($voter->status)
            @case('active')
              <span class="badge bg-label-success">
                <i class="mdi mdi-check-circle mdi-12px me-1"></i>
                Actif
              </span>
              @break
            @case('pending')
              <span class="badge bg-label-warning">
                <i class="mdi mdi-clock-outline mdi-12px me-1"></i>
                En attente
              </span>
              @break
            @case('suspended')
              <span class="badge bg-label-secondary">
                <i class="mdi mdi-pause-circle mdi-12px me-1"></i>
                Suspendu
              </span>
              @break
            @case('rejected')
              <span class="badge bg-label-danger">
                <i class="mdi mdi-cancel mdi-12px me-1"></i>
                Rejeté
              </span>
              @break
            @default
              <span class="badge bg-label-dark">{{ ucfirst($voter->status) }}</span>
          @endswitch
        </td>
        <td>
          <span>{{ $voter->created_at->format('d/m/Y') }}</span>
          <br><small class="text-muted">{{ $voter->created_at->format('H:i') }}</small>
        </td>
        <td>
          <div class="dropdown">
            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
              <i class="mdi mdi-dots-vertical"></i>
            </button>
            <div class="dropdown-menu">
              @can('view_voters')
              <a class="dropdown-item" href="{{ route('elections.voters.show', $voter) }}">
                <i class="mdi mdi-eye-outline me-2"></i>
                Voir détails
              </a>
              @endcan
              
              @can('edit_voters')
              <a class="dropdown-item" href="{{ route('elections.voters.edit', $voter) }}">
                <i class="mdi mdi-pencil-outline me-2"></i>
                Modifier
              </a>
              @endcan
              
              @if($voter->status === 'pending')
                @can('manage_voters')
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-success" href="javascript:void(0);" onclick="approveVoter({{ $voter->id }})">
                  <i class="mdi mdi-check-circle-outline me-2"></i>
                  Approuver
                </a>
                <a class="dropdown-item text-warning" href="javascript:void(0);" onclick="rejectVoter({{ $voter->id }})">
                  <i class="mdi mdi-cancel me-2"></i>
                  Rejeter
                </a>
                @endcan
              @endif
              
              @if($voter->status === 'active')
                @can('manage_voters')
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-warning" href="javascript:void(0);" onclick="suspendVoter({{ $voter->id }})">
                  <i class="mdi mdi-pause-circle-outline me-2"></i>
                  Suspendre
                </a>
                @endcan
              @endif
              
              @if($voter->status === 'suspended')
                @can('manage_voters')
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-success" href="javascript:void(0);" onclick="activateVoter({{ $voter->id }})">
                  <i class="mdi mdi-play-circle-outline me-2"></i>
                  Réactiver
                </a>
                @endcan
              @endif
              
              @can('delete_voters')
              <div class="dropdown-divider"></div>
              <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteVoter({{ $voter->id }})">
                <i class="mdi mdi-delete-outline me-2"></i>
                Supprimer
              </a>
              @endcan
            </div>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" class="text-center py-4">
          <div class="d-flex flex-column align-items-center">
            <i class="mdi mdi-account-search mdi-48px text-muted mb-2"></i>
            <h6 class="text-muted">Aucun électeur trouvé</h6>
            <p class="text-muted mb-0">Aucun électeur ne correspond aux critères de recherche</p>
            @can('create_voters')
            <a href="{{ route('elections.voters.create') }}" class="btn btn-primary btn-sm mt-3">
              <i class="mdi mdi-plus mdi-16px me-1"></i>
              Ajouter un électeur
            </a>
            @endcan
          </div>
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Pagination -->
@if($voters->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
  <div>
    <p class="text-muted small mb-0">
      Affichage de {{ $voters->firstItem() }} à {{ $voters->lastItem() }} sur {{ $voters->total() }} résultats
    </p>
  </div>
  <div>
    {{ $voters->appends(request()->query())->links() }}
  </div>
</div>
@endif
