@extends('layouts/contentNavbarLayout')

@section('title', 'Détails Agent Électoral - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/swiper/swiper.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/swiper/swiper.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- En-tête avec actions -->
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title mb-0">
            <i class="mdi mdi-account-details me-2"></i>Profil Agent Électoral
          </h5>
          <p class="text-muted mb-0">{{ $agent->first_name ?? 'Prénom' }} {{ $agent->last_name ?? 'Nom' }}</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('electoral_agents.index') }}" class="btn btn-outline-secondary">
            <i class="mdi mdi-arrow-left me-1"></i>Retour
          </a>
          <a href="{{ route('electoral_agents.edit', $agent ?? 1) }}" class="btn btn-primary">
            <i class="mdi mdi-pencil me-1"></i>Modifier
          </a>
          <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog me-1"></i>Actions
            </button>
            <ul class="dropdown-menu">
              <li><button class="dropdown-item" onclick="assignToStation({{ $agent->id ?? 1 }})">
                <i class="mdi mdi-map-marker-plus me-2"></i>Assigner Bureau
              </button></li>
              <li><button class="dropdown-item" onclick="markPresent({{ $agent->id ?? 1 }})">
                <i class="mdi mdi-check-circle me-2"></i>Marquer Présent
              </button></li>
              <li><button class="dropdown-item" onclick="ratePerformance({{ $agent->id ?? 1 }})">
                <i class="mdi mdi-star me-2"></i>Évaluer Performance
              </button></li>
              <li><hr class="dropdown-divider"></li>
              <li><button class="dropdown-item" onclick="generateBadge({{ $agent->id ?? 1 }})">
                <i class="mdi mdi-card-account-details me-2"></i>Générer Badge
              </button></li>
              <li><button class="dropdown-item" onclick="downloadProfile({{ $agent->id ?? 1 }})">
                <i class="mdi mdi-download me-2"></i>Télécharger Profil
              </button></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Profil principal -->
  <div class="col-lg-4 col-12">
    <div class="card mb-4">
      <div class="card-body text-center">
        <div class="avatar avatar-xl mx-auto mb-3">
          @if(isset($agent->photo) && $agent->photo)
            <img src="{{ Storage::url($agent->photo) }}" alt="Photo" class="rounded-circle">
          @else
            <span class="avatar-initial rounded-circle bg-label-primary fs-2">
              {{ substr($agent->first_name ?? 'A', 0, 1) }}{{ substr($agent->last_name ?? 'B', 0, 1) }}
            </span>
          @endif
        </div>
        <h5 class="mb-1">{{ $agent->first_name ?? 'Prénom' }} {{ $agent->last_name ?? 'Nom' }}</h5>
        <p class="text-muted mb-3">{{ ucfirst($agent->role ?? 'assessor') }}</p>
        
        <!-- Statut et badges -->
        <div class="mb-3">
          @php
            $statusColors = [
              'assigned' => 'primary',
              'present' => 'success', 
              'absent' => 'danger',
              'training' => 'warning',
              'available' => 'info',
              'completed' => 'dark'
            ];
            $statusLabels = [
              'assigned' => 'Assigné',
              'present' => 'Présent',
              'absent' => 'Absent', 
              'training' => 'En formation',
              'available' => 'Disponible',
              'completed' => 'Mission terminée'
            ];
          @endphp
          <span class="badge bg-label-{{ $statusColors[$agent->status ?? 'assigned'] ?? 'secondary' }} me-2">
            {{ $statusLabels[$agent->status ?? 'assigned'] ?? 'Non défini' }}
          </span>
          @if(isset($agent->performance_rating) && $agent->performance_rating)
            <span class="badge bg-label-warning">
              <i class="mdi mdi-star me-1"></i>{{ $agent->performance_rating }}/5
            </span>
          @endif
        </div>

        <!-- Informations de contact -->
        <div class="text-start">
          <div class="d-flex align-items-center mb-2">
            <i class="mdi mdi-email-outline me-2 text-muted"></i>
            <span>{{ $agent->email ?? 'email@example.com' }}</span>
          </div>
          <div class="d-flex align-items-center mb-2">
            <i class="mdi mdi-phone me-2 text-muted"></i>
            <span>{{ $agent->phone ?? '+221 XX XXX XX XX' }}</span>
          </div>
          @if(isset($agent->address) && $agent->address)
            <div class="d-flex align-items-center mb-2">
              <i class="mdi mdi-map-marker me-2 text-muted"></i>
              <span>{{ $agent->address }}</span>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="card-title mb-0">Statistiques</h6>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
          <span class="text-muted">Présences</span>
          <span class="fw-medium">{{ $agent->attendance_count ?? 0 }}/{{ $agent->total_sessions ?? 0 }}</span>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span class="text-muted">Taux de présence</span>
          <span class="fw-medium text-success">{{ $agent->attendance_rate ?? 0 }}%</span>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span class="text-muted">Évaluations</span>
          <span class="fw-medium">{{ $agent->evaluations_count ?? 0 }}</span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-muted">Note moyenne</span>
          <div>
            @for($i = 1; $i <= 5; $i++)
              <i class="mdi mdi-star{{ ($agent->performance_rating ?? 0) >= $i ? '' : '-outline' }} text-warning"></i>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Détails complets -->
  <div class="col-lg-8 col-12">
    <!-- Navigation par onglets -->
    <div class="nav-align-top mb-4">
      <ul class="nav nav-pills mb-3" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-info">
            <i class="mdi mdi-account-outline me-1"></i>Informations
          </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-assignment">
            <i class="mdi mdi-map-marker me-1"></i>Affectation
          </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-performance">
            <i class="mdi mdi-chart-line me-1"></i>Performance
          </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-documents">
            <i class="mdi mdi-file-document me-1"></i>Documents
          </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-history">
            <i class="mdi mdi-history me-1"></i>Historique
          </button>
        </li>
      </ul>

      <div class="tab-content">
        <!-- Onglet Informations -->
        <div class="tab-pane fade show active" id="navs-info">
          <div class="card">
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label text-muted">Prénom</label>
                  <p class="fw-medium">{{ $agent->first_name ?? 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Nom</label>
                  <p class="fw-medium">{{ $agent->last_name ?? 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Date de naissance</label>
                  <p class="fw-medium">{{ isset($agent->date_of_birth) ? $agent->date_of_birth->format('d/m/Y') : 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Lieu de naissance</label>
                  <p class="fw-medium">{{ $agent->place_of_birth ?? 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Nationalité</label>
                  <p class="fw-medium">{{ $agent->nationality ?? 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Numéro CNI/Passeport</label>
                  <p class="fw-medium">{{ $agent->id_number ?? 'Non renseigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Niveau d'éducation</label>
                  <p class="fw-medium">{{ ucfirst($agent->education_level ?? 'Non spécifié') }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Profession</label>
                  <p class="fw-medium">{{ $agent->profession ?? 'Non renseigné' }}</p>
                </div>
                @if(isset($agent->skills) && $agent->skills)
                  <div class="col-12">
                    <label class="form-label text-muted">Compétences</label>
                    <div>
                      @foreach(json_decode($agent->skills, true) ?? [] as $skill)
                        <span class="badge bg-label-info me-1 mb-1">{{ ucfirst(str_replace('_', ' ', $skill)) }}</span>
                      @endforeach
                    </div>
                  </div>
                @endif
                @if(isset($agent->electoral_experience) && $agent->electoral_experience)
                  <div class="col-12">
                    <label class="form-label text-muted">Expérience électorale</label>
                    <p class="fw-medium">{{ $agent->electoral_experience }}</p>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Affectation -->
        <div class="tab-pane fade" id="navs-assignment">
          <div class="card">
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label text-muted">Élection</label>
                  <p class="fw-medium">{{ $agent->election->title ?? 'Non assigné' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Rôle</label>
                  <p class="fw-medium">
                    @php
                      $roleLabels = [
                        'president' => 'Président de bureau',
                        'vice_president' => 'Vice-président',
                        'secretary' => 'Secrétaire',
                        'assessor' => 'Assesseur',
                        'security' => 'Agent de sécurité',
                        'technical' => 'Support technique',
                        'observer' => 'Observateur interne'
                      ];
                    @endphp
                    {{ $roleLabels[$agent->role ?? 'assessor'] ?? ucfirst($agent->role ?? 'Non défini') }}
                  </p>
                </div>
                @if(isset($agent->votingStation))
                  <div class="col-12">
                    <label class="form-label text-muted">Bureau de vote assigné</label>
                    <div class="card border">
                      <div class="card-body">
                        <h6 class="mb-2">{{ $agent->votingStation->name }}</h6>
                        <p class="text-muted mb-2">{{ $agent->votingStation->address }}</p>
                        <div class="d-flex justify-content-between">
                          <small class="text-muted">Capacité: {{ $agent->votingStation->capacity ?? 'Non définie' }}</small>
                          <small class="text-muted">Agents: {{ $agent->votingStation->agents_count ?? 0 }}</small>
                        </div>
                      </div>
                    </div>
                  </div>
                @else
                  <div class="col-12">
                    <div class="alert alert-warning">
                      <i class="mdi mdi-alert me-2"></i>Aucun bureau de vote assigné
                    </div>
                  </div>
                @endif
                <div class="col-md-6">
                  <label class="form-label text-muted">Disponible du</label>
                  <p class="fw-medium">{{ isset($agent->available_from) ? $agent->available_from->format('d/m/Y') : 'Non défini' }}</p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted">Disponible jusqu'au</label>
                  <p class="fw-medium">{{ isset($agent->available_until) ? $agent->available_until->format('d/m/Y') : 'Non défini' }}</p>
                </div>
                @if(isset($agent->availability_notes) && $agent->availability_notes)
                  <div class="col-12">
                    <label class="form-label text-muted">Notes de disponibilité</label>
                    <p class="fw-medium">{{ $agent->availability_notes }}</p>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Performance -->
        <div class="tab-pane fade" id="navs-performance">
          <div class="card">
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-4">
                  <div class="card border">
                    <div class="card-body text-center">
                      <h4 class="text-primary">{{ $agent->performance_rating ?? 0 }}/5</h4>
                      <p class="text-muted mb-0">Note moyenne</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card border">
                    <div class="card-body text-center">
                      <h4 class="text-success">{{ $agent->attendance_rate ?? 0 }}%</h4>
                      <p class="text-muted mb-0">Taux présence</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card border">
                    <div class="card-body text-center">
                      <h4 class="text-info">{{ $agent->evaluations_count ?? 0 }}</h4>
                      <p class="text-muted mb-0">Évaluations</p>
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div id="performanceChart"></div>
                </div>
                @if(isset($agent->evaluations) && $agent->evaluations->count() > 0)
                  <div class="col-12">
                    <h6>Dernières évaluations</h6>
                    @foreach($agent->evaluations->take(3) as $evaluation)
                      <div class="card border mb-2">
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-start">
                            <div>
                              <h6 class="mb-1">{{ $evaluation->title ?? 'Évaluation' }}</h6>
                              <p class="text-muted mb-2">{{ $evaluation->comments ?? 'Aucun commentaire' }}</p>
                              <small class="text-muted">{{ $evaluation->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="text-end">
                              <div class="mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                  <i class="mdi mdi-star{{ $evaluation->rating >= $i ? '' : '-outline' }} text-warning"></i>
                                @endfor
                              </div>
                              <small class="text-muted">{{ $evaluation->evaluator->name ?? 'Anonyme' }}</small>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Documents -->
        <div class="tab-pane fade" id="navs-documents">
          <div class="card">
            <div class="card-body">
              <div class="row g-3">
                @if(isset($agent->photo) && $agent->photo)
                  <div class="col-md-6">
                    <div class="card border">
                      <div class="card-body text-center">
                        <i class="mdi mdi-camera mdi-24px text-primary mb-2"></i>
                        <h6>Photo d'identité</h6>
                        <a href="{{ Storage::url($agent->photo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                          <i class="mdi mdi-eye me-1"></i>Voir
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
                @if(isset($agent->id_document) && $agent->id_document)
                  <div class="col-md-6">
                    <div class="card border">
                      <div class="card-body text-center">
                        <i class="mdi mdi-card-account-details mdi-24px text-info mb-2"></i>
                        <h6>Pièce d'identité</h6>
                        <a href="{{ Storage::url($agent->id_document) }}" target="_blank" class="btn btn-sm btn-outline-info">
                          <i class="mdi mdi-download me-1"></i>Télécharger
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
                @if(isset($agent->documents) && $agent->documents)
                  @foreach(json_decode($agent->documents, true) ?? [] as $document)
                    <div class="col-md-6">
                      <div class="card border">
                        <div class="card-body text-center">
                          <i class="mdi mdi-file-document mdi-24px text-success mb-2"></i>
                          <h6>{{ $document['name'] ?? 'Document' }}</h6>
                          <a href="{{ Storage::url($document['path']) }}" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="mdi mdi-download me-1"></i>Télécharger
                          </a>
                        </div>
                      </div>
                    </div>
                  @endforeach
                @endif
                @if((!isset($agent->photo) || !$agent->photo) && (!isset($agent->id_document) || !$agent->id_document) && (!isset($agent->documents) || !$agent->documents))
                  <div class="col-12">
                    <div class="alert alert-info">
                      <i class="mdi mdi-information me-2"></i>Aucun document disponible
                    </div>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Historique -->
        <div class="tab-pane fade" id="navs-history">
          <div class="card">
            <div class="card-body">
              <div class="timeline timeline-advance">
                @forelse($agent->activities ?? [] as $activity)
                  <div class="timeline-item">
                    <span class="timeline-indicator timeline-indicator-{{ $activity['color'] ?? 'primary' }}">
                      <i class="mdi mdi-{{ $activity['icon'] ?? 'information' }}"></i>
                    </span>
                    <div class="timeline-event">
                      <div class="timeline-header">
                        <h6 class="mb-0">{{ $activity['title'] ?? 'Activité' }}</h6>
                        <small class="text-muted">{{ $activity['date'] ?? 'Date inconnue' }}</small>
                      </div>
                      <p class="mb-0">{{ $activity['description'] ?? 'Aucune description' }}</p>
                    </div>
                  </div>
                @empty
                  <div class="timeline-item">
                    <span class="timeline-indicator timeline-indicator-secondary">
                      <i class="mdi mdi-account-plus"></i>
                    </span>
                    <div class="timeline-event">
                      <div class="timeline-header">
                        <h6 class="mb-0">Agent créé</h6>
                        <small class="text-muted">{{ isset($agent->created_at) ? $agent->created_at->format('d/m/Y H:i') : 'Date inconnue' }}</small>
                      </div>
                      <p class="mb-0">Enregistrement initial de l'agent électoral</p>
                    </div>
                  </div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals d'actions -->
@include('content.elections.electoral-agents.modals.assign')
@include('content.elections.electoral-agents.modals.attendance')
@include('content.elections.electoral-agents.modals.performance')

@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialisation du graphique de performance
  initializePerformanceChart();
});

function initializePerformanceChart() {
  const performanceOptions = {
    series: [{
      name: 'Performance',
      data: [4.2, 4.5, 3.8, 4.7, 4.3, 4.8]
    }],
    chart: {
      type: 'line',
      height: 300,
      toolbar: { show: false }
    },
    colors: ['#7367f0'],
    xaxis: {
      categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun']
    },
    yaxis: {
      min: 0,
      max: 5,
      title: { text: 'Note /5' }
    },
    stroke: {
      curve: 'smooth',
      width: 3
    },
    markers: {
      size: 6
    }
  };

  if (document.querySelector("#performanceChart")) {
    new ApexCharts(document.querySelector("#performanceChart"), performanceOptions).render();
  }
}

// Fonctions d'actions
function assignToStation(agentId) {
  $('#assignModal').modal('show');
  $('#assignModal').data('agent-id', agentId);
}

function markPresent(agentId) {
  $.post(`/electoral-agents/${agentId}/mark-present`, { _token: '{{ csrf_token() }}' })
    .done(function(response) {
      if (response.success) {
        toastr.success('Agent marqué comme présent');
        location.reload();
      }
    });
}

function ratePerformance(agentId) {
  $('#performanceModal').modal('show');
  $('#performanceModal').data('agent-id', agentId);
}

function generateBadge(agentId) {
  window.open(`/electoral-agents/${agentId}/badge`, '_blank');
}

function downloadProfile(agentId) {
  window.open(`/electoral-agents/${agentId}/profile-pdf`, '_blank');
}
</script>
@endsection
