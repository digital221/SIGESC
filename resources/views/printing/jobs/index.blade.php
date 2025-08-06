@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Tâches d\'Impression')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-info rounded-circle">
                                    <i class="mdi mdi-printer mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">🖨️ Tâches d'Impression</h4>
                                <p class="text-muted mb-0">Gestion de la file d'impression des cartes consulaires</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('printing.printers') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-printer-settings me-1"></i>Gérer les imprimantes
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-printer mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['total_jobs']) }}</h5>
                                    <small class="text-muted">Total Tâches</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-warning rounded-circle">
                                        <i class="mdi mdi-clock-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['pending_jobs']) }}</h5>
                                    <small class="text-muted">En Attente</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-printer-pos mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['processing_jobs']) }}</h5>
                                    <small class="text-muted">En Cours</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-check-circle mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['completed_jobs']) }}</h5>
                                    <small class="text-muted">Terminées</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-filter me-2"></i>Filtres
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('printing.jobs.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="search" name="search" class="form-control"
                                        placeholder="Rechercher..." value="{{ request('search') }}">
                                    <label for="search">Rechercher</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="status" name="status" class="form-select">
                                        <option value="">Tous les statuts</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En
                                            attente</option>
                                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                            En cours</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                            Terminé</option>
                                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échoué
                                        </option>
                                    </select>
                                    <label for="status">Statut</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="printer_id" name="printer_id" class="form-select">
                                        <option value="">Toutes les imprimantes</option>
                                        @foreach($printers as $printer)
                                            <option value="{{ $printer->id }}" {{ request('printer_id') == $printer->id ? 'selected' : '' }}>
                                                {{ $printer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="printer_id">Imprimante</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="user_id" name="user_id" class="form-select">
                                        <option value="">Tous les utilisateurs</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="user_id">Utilisateur</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="date_from" name="date_from" class="form-control"
                                        value="{{ request('date_from') }}">
                                    <label for="date_from">Date début</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-magnify"></i>
                                    </button>
                                    @if(request()->hasAny(['search', 'status', 'printer_id', 'user_id', 'date_from', 'date_to']))
                                        <a href="{{ route('printing.jobs') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-refresh"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Print Jobs Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">File d'Impression</h5>
                    <span class="badge bg-primary">{{ $jobs->total() }} tâche(s)</span>
                </div>
                <div class="card-body">
                    @if($jobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tâche</th>
                                        <th>Imprimante</th>
                                        <th>Utilisateur</th>
                                        <th>Progression</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $job)
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-0">{{ $job->name }}</h6>
                                                    @if($job->description)
                                                        <small class="text-muted">{{ Str::limit($job->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($job->printer)
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-2">
                                                            <div class="avatar-initial bg-label-info rounded-circle">
                                                                <i class="mdi mdi-printer mdi-16px"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <span class="fw-medium">{{ $job->printer->name }}</span><br>
                                                            <small class="text-muted">{{ $job->printer->model }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Non assignée</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($job->user)
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-2">
                                                            <div class="avatar-initial bg-label-primary rounded-circle">
                                                                {{ strtoupper(substr($job->user->name, 0, 2)) }}
                                                            </div>
                                                        </div>
                                                        <span>{{ $job->user->name }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Système</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="small">{{ $job->printed_cards }}/{{ $job->total_cards }}</span>
                                                        <span class="small">{{ $job->progress_percentage }}%</span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar" role="progressbar"
                                                            style="width: {{ $job->progress_percentage }}%"
                                                            aria-valuenow="{{ $job->progress_percentage }}" aria-valuemin="0"
                                                            aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'pending' => ['class' => 'bg-warning', 'icon' => 'mdi-clock-outline', 'text' => 'En attente'],
                                                        'processing' => ['class' => 'bg-info', 'icon' => 'mdi-printer-pos', 'text' => 'En cours'],
                                                        'completed' => ['class' => 'bg-success', 'icon' => 'mdi-check-circle', 'text' => 'Terminé'],
                                                        'failed' => ['class' => 'bg-danger', 'icon' => 'mdi-alert-circle', 'text' => 'Échoué'],
                                                    ];
                                                    $config = $statusConfig[$job->status] ?? $statusConfig['pending'];
                                                @endphp
                                                <span class="badge {{ $config['class'] }}">
                                                    <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="fw-medium">{{ $job->created_at->format('d/m/Y') }}</span><br>
                                                    <small class="text-muted">{{ $job->created_at->format('H:i') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if($job->status === 'pending')
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="processJob({{ $job->id }})">
                                                                <i class="mdi mdi-play me-1"></i>Démarrer
                                                            </a>
                                                        @endif
                                                        @if(in_array($job->status, ['pending', 'processing']))
                                                            <a class="dropdown-item text-danger" href="javascript:void(0);"
                                                                onclick="cancelJob({{ $job->id }})">
                                                                <i class="mdi mdi-stop me-1"></i>Annuler
                                                            </a>
                                                        @endif
                                                        @if($job->error_message)
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="showError('{{ addslashes($job->error_message) }}')">
                                                                <i class="mdi mdi-alert-circle me-1"></i>Voir l'erreur
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($jobs->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $jobs->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="mdi mdi-printer-off mdi-48px text-muted mb-2"></i>
                                <h6 class="text-muted">Aucune tâche d'impression trouvée</h6>
                                <p class="text-muted mb-0">
                                    @if(request()->hasAny(['search', 'status', 'printer_id', 'user_id', 'date_from', 'date_to']))
                                        Aucune tâche ne correspond à vos critères de recherche.
                                    @else
                                        Aucune tâche d'impression n'a encore été créée.
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function processJob(jobId) {
                if (confirm('Êtes-vous sûr de vouloir démarrer cette tâche d\'impression ?')) {
                    fetch(`/printing/jobs/${jobId}/process`, {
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

            function cancelJob(jobId) {
                if (confirm('Êtes-vous sûr de vouloir annuler cette tâche d\'impression ?')) {
                    fetch(`/printing/jobs/${jobId}/cancel`, {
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

            function showError(errorMessage) {
                alert('Erreur: ' + errorMessage);
            }
        </script>
    @endpush
@endsection
