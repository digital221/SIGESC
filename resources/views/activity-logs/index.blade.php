@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Logs d\'Activité')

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
                                    <i class="mdi mdi-history mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">📋 Logs d'Activité</h4>
                                <p class="text-muted mb-0">Historique des actions effectuées dans le système</p>
                            </div>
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

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-history mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['total_logs']) }}</h5>
                                    <small class="text-muted">Total Logs</small>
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
                                        <i class="mdi mdi-calendar-today mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['today_logs']) }}</h5>
                                    <small class="text-muted">Aujourd'hui</small>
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
                                        <i class="mdi mdi-calendar-week mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['this_week_logs']) }}</h5>
                                    <small class="text-muted">Cette Semaine</small>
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
                                        <i class="mdi mdi-calendar-month mdi-24px"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ number_format($stats['this_month_logs']) }}</h5>
                                    <small class="text-muted">Ce Mois</small>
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
                    <form method="GET" action="{{ route('activity-logs.index') }}">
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
                                    <select id="action" name="action" class="form-select">
                                        <option value="">Toutes les actions</option>
                                        @foreach($actions as $action)
                                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                                {{ ucfirst($action) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="action">Action</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating form-floating-outline">
                                    <select id="model_type" name="model_type" class="form-select">
                                        <option value="">Tous les types</option>
                                        @foreach($modelTypes as $modelType)
                                            <option value="{{ $modelType }}" {{ request('model_type') == $modelType ? 'selected' : '' }}>
                                                {{ class_basename($modelType) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="model_type">Type</label>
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
                                    @if(request()->hasAny(['search', 'action', 'model_type', 'user_id', 'date_from', 'date_to']))
                                        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary">
                                            <i class="mdi mdi-refresh"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Activity Logs Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Historique des Activités</h5>
                    <span class="badge bg-primary">{{ $logs->total() }} log(s)</span>
                </div>
                <div class="card-body">
                    @if($logs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date/Heure</th>
                                        <th>Utilisateur</th>
                                        <th>Action</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>IP</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logs as $log)
                                        <tr>
                                            <td>
                                                <div>
                                                    <span class="fw-medium">{{ $log->created_at->format('d/m/Y') }}</span><br>
                                                    <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($log->user)
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-2">
                                                            <div class="avatar-initial bg-label-primary rounded-circle">
                                                                {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <span class="fw-medium">{{ $log->user->name }}</span><br>
                                                            <small class="text-muted">{{ $log->user->email }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Système</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $actionConfig = [
                                                        'create' => ['class' => 'bg-success', 'icon' => 'mdi-plus'],
                                                        'update' => ['class' => 'bg-warning', 'icon' => 'mdi-pencil'],
                                                        'delete' => ['class' => 'bg-danger', 'icon' => 'mdi-delete'],
                                                        'approve' => ['class' => 'bg-success', 'icon' => 'mdi-check'],
                                                        'reject' => ['class' => 'bg-danger', 'icon' => 'mdi-close'],
                                                        'print' => ['class' => 'bg-info', 'icon' => 'mdi-printer'],
                                                        'view' => ['class' => 'bg-secondary', 'icon' => 'mdi-eye'],
                                                    ];
                                                    $config = $actionConfig[$log->action] ?? ['class' => 'bg-primary', 'icon' => 'mdi-information'];
                                                @endphp
                                                <span class="badge {{ $config['class'] }}">
                                                    <i class="mdi {{ $config['icon'] }} me-1"></i>{{ ucfirst($log->action) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-label-info">{{ class_basename($log->model_type) }}</span>
                                            </td>
                                            <td>
                                                <div style="max-width: 300px;">
                                                    {{ Str::limit($log->description, 100) }}
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $log->ip_address ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('activity-logs.show', $log) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="mdi mdi-eye me-1"></i>Détails
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($logs->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $logs->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="mdi mdi-history mdi-48px text-muted mb-2"></i>
                                <h6 class="text-muted">Aucun log d'activité trouvé</h6>
                                <p class="text-muted mb-0">
                                    @if(request()->hasAny(['search', 'action', 'model_type', 'user_id', 'date_from', 'date_to']))
                                        Aucun log ne correspond à vos critères de recherche.
                                    @else
                                        Aucune activité n'a encore été enregistrée dans le système.
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
