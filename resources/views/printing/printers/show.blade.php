@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails de l\'Imprimante')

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
                                <h4 class="card-title mb-1">🖨️ {{ $printer->name }}</h4>
                                <p class="text-muted mb-0">Détails et configuration de l'imprimante</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('printing.printers') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <a href="{{ route('printers.edit', $printer) }}" class="btn btn-warning">
                                <i class="mdi mdi-pencil me-1"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>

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
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Nom de l'imprimante</label>
                                        <div class="fw-medium">{{ $printer->name }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Modèle</label>
                                        <div class="fw-medium">{{ $printer->model }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Pilote</label>
                                        <div>
                                            <span class="badge bg-label-secondary">{{ ucfirst($printer->driver) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Adresse IP</label>
                                        <div class="fw-medium">
                                            @if($printer->ip_address)
                                                {{ $printer->ip_address }}
                                                @if($printer->port)
                                                    <span class="text-muted">:{{ $printer->port }}</span>
                                                @endif
                                            @else
                                                <span class="text-muted">Locale</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Statut</label>
                                        <div>
                                            @php
                                                $statusConfig = [
                                                    'online' => ['class' => 'bg-success', 'icon' => 'mdi-check-circle', 'text' => 'En ligne'],
                                                    'offline' => ['class' => 'bg-danger', 'icon' => 'mdi-close-circle', 'text' => 'Hors ligne'],
                                                    'inactive' => ['class' => 'bg-secondary', 'icon' => 'mdi-pause-circle', 'text' => 'Inactive'],
                                                ];
                                                $config = $statusConfig[$printer->status] ?? $statusConfig['offline'];
                                            @endphp
                                            <span class="badge {{ $config['class'] }}">
                                                <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                            </span>
                                            @if($printer->is_default)
                                                <span class="badge bg-warning ms-2">
                                                    <i class="mdi mdi-star me-1"></i>Par défaut
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($printer->username)
                                <hr>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Nom d'utilisateur</label>
                                            <div class="fw-medium">{{ $printer->username }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Mot de passe</label>
                                            <div class="fw-medium">
                                                @if($printer->password)
                                                    <span class="text-muted">••••••••</span>
                                                @else
                                                    <span class="text-muted">Non configuré</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tâches d'impression récentes -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="mdi mdi-format-list-bulleted me-2"></i>Tâches d'impression récentes
                            </h5>
                            <a href="{{ route('printing.jobs', ['printer_id' => $printer->id]) }}"
                                class="btn btn-sm btn-outline-primary">
                                Voir toutes les tâches
                            </a>
                        </div>
                        <div class="card-body">
                            @if($printer->printJobs && $printer->printJobs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Tâche</th>
                                                <th>Progression</th>
                                                <th>Statut</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($printer->printJobs as $job)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <span class="fw-medium">{{ $job->name }}</span>
                                                            @if($job->description)
                                                                <br><small
                                                                    class="text-muted">{{ Str::limit($job->description, 40) }}</small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <small>{{ $job->printed_cards }}/{{ $job->total_cards }}</small>
                                                            <div class="progress mt-1" style="height: 4px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    style="width: {{ $job->progress_percentage }}%">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statusConfig = [
                                                                'pending' => ['class' => 'bg-warning', 'text' => 'En attente'],
                                                                'processing' => ['class' => 'bg-info', 'text' => 'En cours'],
                                                                'completed' => ['class' => 'bg-success', 'text' => 'Terminé'],
                                                                'failed' => ['class' => 'bg-danger', 'text' => 'Échoué'],
                                                            ];
                                                            $config = $statusConfig[$job->status] ?? $statusConfig['pending'];
                                                        @endphp
                                                        <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
                                                    </td>
                                                    <td>
                                                        <small>{{ $job->created_at->format('d/m/Y H:i') }}</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="mdi mdi-printer-off mdi-48px text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Aucune tâche d'impression pour cette imprimante</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Statistiques et actions -->
                <div class="col-lg-4">
                    <!-- Statistiques -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-chart-line me-2"></i>Statistiques
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-label-primary rounded-circle">
                                                <i class="mdi mdi-format-list-bulleted mdi-16px"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $printer->printJobs()->count() }}</h6>
                                            <small class="text-muted">Total tâches</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-label-warning rounded-circle">
                                                <i class="mdi mdi-clock-outline mdi-16px"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">
                                                {{ $printer->printJobs()->where('status', 'pending')->count() }}</h6>
                                            <small class="text-muted">En attente</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-label-info rounded-circle">
                                                <i class="mdi mdi-printer-pos mdi-16px"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">
                                                {{ $printer->printJobs()->where('status', 'processing')->count() }}</h6>
                                            <small class="text-muted">En cours</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-label-success rounded-circle">
                                                <i class="mdi mdi-check-circle mdi-16px"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">
                                                {{ $printer->printJobs()->where('status', 'completed')->count() }}</h6>
                                            <small class="text-muted">Terminées</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-lightning-bolt me-2"></i>Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-info" onclick="testConnection()">
                                    <i class="mdi mdi-wifi me-1"></i>Tester la connexion
                                </button>
                                <a href="{{ route('printing.jobs', ['printer_id' => $printer->id]) }}"
                                    class="btn btn-outline-primary">
                                    <i class="mdi mdi-format-list-bulleted me-1"></i>Voir les tâches
                                </a>
                                <a href="{{ route('printers.edit', $printer) }}" class="btn btn-outline-warning">
                                    <i class="mdi mdi-pencil me-1"></i>Modifier
                                </a>
                                @if(!$printer->is_default && $printer->printJobs()->whereIn('status', ['pending', 'processing'])->count() == 0)
                                    <form action="{{ route('printers.destroy', $printer) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette imprimante ?')">
                                            <i class="mdi mdi-delete me-1"></i>Supprimer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Informations système -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="mdi mdi-information me-2"></i>Informations système
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Créée le :</span>
                                    <span class="fw-medium">{{ $printer->created_at->format('d/m/Y à H:i') }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Modifiée le :</span>
                                    <span class="fw-medium">{{ $printer->updated_at->format('d/m/Y à H:i') }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">ID :</span>
                                    <span class="fw-medium">#{{ $printer->id }}</span>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Active :</span>
                                    <span class="fw-medium">
                                        @if($printer->is_active)
                                            <span class="text-success">Oui</span>
                                        @else
                                            <span class="text-danger">Non</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function testConnection() {
                const btn = event.target;
                const originalText = btn.innerHTML;

                // Show loading state
                btn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Test en cours...';
                btn.disabled = true;

                // Simulate connection test (in real implementation, this would be an AJAX call)
                setTimeout(() => {
                    // Simulate random success/failure for demo
                    const isSuccess = Math.random() > 0.3;

                    if (isSuccess) {
                        btn.innerHTML = '<i class="mdi mdi-check-circle me-1"></i>Connexion OK';
                        btn.className = 'btn btn-success';

                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success alert-dismissible fade show mt-3';
                        alert.innerHTML = `
                                    <i class="mdi mdi-check-circle me-2"></i>
                                    Connexion à l'imprimante réussie !
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                `;
                        btn.parentElement.appendChild(alert);
                    } else {
                        btn.innerHTML = '<i class="mdi mdi-close-circle me-1"></i>Connexion échouée';
                        btn.className = 'btn btn-danger';

                        // Show error message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-danger alert-dismissible fade show mt-3';
                        alert.innerHTML = `
                                    <i class="mdi mdi-alert-circle me-2"></i>
                                    Impossible de se connecter à l'imprimante. Vérifiez la configuration réseau.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                `;
                        btn.parentElement.appendChild(alert);
                    }

                    // Reset button after 3 seconds
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.className = 'btn btn-outline-info';
                        btn.disabled = false;

                        // Remove alerts
                        const alerts = btn.parentElement.querySelectorAll('.alert');
                        alerts.forEach(alert => alert.remove());
                    }, 3000);
                }, 2000);
            }
        </script>
    @endpush
@endsection
