@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Rapports & Analytics')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/js/reports.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">📊 Rapports & Analytics SIGESC</h4>
                            <p class="text-muted mb-0">Analyse des performances et statistiques du système consulaire</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#filterModal">
                                <i class="mdi mdi-filter-variant me-1"></i>Filtres
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-download me-1"></i>Exporter
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="javascript:void(0);" onclick="exportReport('pdf')">
                                            <i class="mdi mdi-file-pdf-box me-2"></i>PDF
                                        </a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0);" onclick="exportReport('excel')">
                                            <i class="mdi mdi-file-excel me-2"></i>Excel
                                        </a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0);" onclick="exportReport('csv')">
                                            <i class="mdi mdi-file-delimited me-2"></i>CSV
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format(\App\Models\ConsularCard::count()) }}</h3>
                            <p class="text-muted mb-0">Total cartes émises</p>
                            <small class="text-success">
                                <i class="mdi mdi-trending-up me-1"></i>+12% ce mois
                            </small>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-credit-card mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">{{ number_format(\App\Models\Citizen::count()) }}</h3>
                            <p class="text-muted mb-0">Citoyens enregistrés</p>
                            <small class="text-success">
                                <i class="mdi mdi-trending-up me-1"></i>+8% ce mois
                            </small>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-account-group mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">1</h3>
                            <p class="text-muted mb-0">Consulat actif</p>
                            <small class="text-info">
                                <i class="mdi mdi-information me-1"></i>Stable
                            </small>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-building mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-1">
                                {{ number_format(\App\Models\ConsularCard::where('status', 'pending')->count()) }}
                            </h3>
                            <p class="text-muted mb-0">En attente</p>
                            <small class="text-warning">
                                <i class="mdi mdi-clock-outline me-1"></i>À traiter
                            </small>
                        </div>
                        <div class="avatar">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-clock-outline mdi-24px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Monthly Trends -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Tendances mensuelles</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                            <i class="mdi mdi-dots-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="javascript:void(0);">Voir détails</a>
                            <a class="dropdown-item" href="javascript:void(0);">Exporter</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="monthlyTrendsChart"></div>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Répartition par statut</h5>
                </div>
                <div class="card-body">
                    <div id="statusDistributionChart"></div>
                    <div class="mt-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="badge bg-label-success rounded-pill me-2" style="width: 12px; height: 12px;"></div>
                            <span class="text-muted">Approuvées
                                ({{ \App\Models\ConsularCard::where('status', 'approved')->count() }})</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div class="badge bg-label-warning rounded-pill me-2" style="width: 12px; height: 12px;"></div>
                            <span class="text-muted">En attente
                                ({{ \App\Models\ConsularCard::where('status', 'pending')->count() }})</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div class="badge bg-label-primary rounded-pill me-2" style="width: 12px; height: 12px;"></div>
                            <span class="text-muted">Livrées
                                ({{ \App\Models\ConsularCard::where('status', 'delivered')->count() }})</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="badge bg-label-danger rounded-pill me-2" style="width: 12px; height: 12px;"></div>
                            <span class="text-muted">Rejetées
                                ({{ \App\Models\ConsularCard::where('status', 'rejected')->count() }})</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance du consulat -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Performance du consulat</h5>
                    <div class="d-flex gap-2">
                        <span class="badge bg-label-primary">{{ \App\Services\ConsulateConfigService::getName() }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div id="consulatePerformanceChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Reports Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Rapport détaillé des activités</h5>
                        <div class="d-flex gap-2">
                            <div class="btn-group btn-group-sm" role="group">
                                <input type="radio" class="btn-check" name="period" id="today" value="today">
                                <label class="btn btn-outline-primary" for="today">Aujourd'hui</label>

                                <input type="radio" class="btn-check" name="period" id="week" value="week" checked>
                                <label class="btn btn-outline-primary" for="week">7 jours</label>

                                <input type="radio" class="btn-check" name="period" id="month" value="month">
                                <label class="btn btn-outline-primary" for="month">30 jours</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="reportsTable" class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Nouvelles demandes</th>
                                    <th>Cartes approuvées</th>
                                    <th>Cartes livrées</th>
                                    <th>Taux de traitement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total_cards = \App\Models\ConsularCard::count();
                                    $approved_cards = \App\Models\ConsularCard::where('status', 'approved')->count();
                                    $delivered_cards = \App\Models\ConsularCard::where('status', 'delivered')->count();
                                    $pending_cards = \App\Models\ConsularCard::where('status', 'pending')->count();
                                    $rate = $total_cards > 0 ? round(($delivered_cards / $total_cards) * 100, 1) : 0;
                                @endphp

                                <tr>
                                    <td>{{ now()->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-label-info">{{ $pending_cards }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-success">{{ $approved_cards }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary">{{ $delivered_cards }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 60px; height: 6px;">
                                                <div class="progress-bar bg-{{ $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger') }}"
                                                    style="width: {{ $rate }}%"></div>
                                            </div>
                                            <span
                                                class="text-{{ $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger') }}">{{ $rate }}%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="javascript:void(0);">
                                                    <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0);">
                                                    <i class="mdi mdi-download me-2"></i>Exporter
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row">
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Performance du consulat</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-building mdi-16px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">{{ \App\Services\ConsulateConfigService::getName() }}</h6>
                            <small class="text-muted">{{ \App\Services\ConsulateConfigService::get('city') }},
                                {{ \App\Services\ConsulateConfigService::get('country') }}</small>
                        </div>
                        <div class="text-end">
                            <h6 class="mb-0">{{ \App\Models\ConsularCard::count() }}</h6>
                            <small class="text-muted">cartes</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-account-group mdi-16px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Citoyens enregistrés</h6>
                            <small class="text-muted">Total des inscriptions</small>
                        </div>
                        <div class="text-end">
                            <h6 class="mb-0">{{ \App\Models\Citizen::count() }}</h6>
                            <small class="text-muted">citoyens</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Activités récentes</h5>
                </div>
                <div class="card-body">
                    @foreach(\App\Models\ActivityLog::with('user')->latest()->limit(5)->get() as $activity)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-sm me-3">
                                <div
                                    class="avatar-initial bg-label-{{ $activity->action == 'create' ? 'success' : ($activity->action == 'update' ? 'warning' : 'danger') }} rounded-circle">
                                    <i
                                        class="mdi mdi-{{ $activity->action == 'create' ? 'plus' : ($activity->action == 'update' ? 'pencil' : 'delete') }} mdi-16px"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $activity->description }}</h6>
                                <small class="text-muted">{{ $activity->user->name ?? 'Système' }}</small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Alertes système</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-alert mdi-16px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Passeports expirés</h6>
                            <small
                                class="text-muted">{{ \App\Models\Citizen::where('passport_expiry', '<', now())->count() }}
                                citoyens</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-clock-outline mdi-16px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Demandes en attente</h6>
                            <small class="text-muted">{{ \App\Models\ConsularCard::where('status', 'pending')->count() }}
                                cartes</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-check-circle mdi-16px"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Système opérationnel</h6>
                            <small class="text-muted">Tous les services fonctionnent</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="mdi mdi-filter-variant me-2"></i>Filtres avancés
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Période</label>
                            <input type="text" id="dateRange" class="form-control" placeholder="Sélectionner une période" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Consulat</label>
                            <input type="text" class="form-control"
                                value="{{ \App\Services\ConsulateConfigService::getName() }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Statut</label>
                            <select id="filterStatus" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="pending">En attente</option>
                                <option value="approved">Approuvée</option>
                                <option value="printed">Imprimée</option>
                                <option value="delivered">Livrée</option>
                                <option value="rejected">Rejetée</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type de rapport</label>
                            <select id="reportType" class="form-select">
                                <option value="summary">Résumé</option>
                                <option value="detailed">Détaillé</option>
                                <option value="performance">Performance</option>
                                <option value="trends">Tendances</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">Effacer</button>
                    <button type="button" class="btn btn-primary" onclick="applyFilters()">Appliquer</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize date range picker
                if (document.getElementById('dateRange')) {
                    flatpickr('#dateRange', {
                        mode: 'range',
                        dateFormat: 'd/m/Y',
                        locale: 'fr'
                    });
                }

                // Initialize DataTable
                $('#reportsTable').DataTable({
                    responsive: true,
                    order: [[0, 'desc']],
                    language: {
                        url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
                    }
                });

                // Monthly Trends Chart
                const monthlyTrendsOptions = {
                    chart: {
                        type: 'line',
                        height: 300,
                        toolbar: { show: false }
                    },
                    series: [{
                        name: 'Cartes émises',
                        data: [30, 40, 35, 50, 49, 60, 70, 91, 125, 85, 95, 110]
                    }, {
                        name: 'Citoyens enregistrés',
                        data: [20, 30, 25, 40, 39, 50, 60, 81, 105, 75, 85, 100]
                    }],
                    colors: ['#696cff', '#03c3ec'],
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    xaxis: {
                        categories: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
                    },
                    legend: {
                        position: 'top'
                    }
                };
                new ApexCharts(document.querySelector('#monthlyTrendsChart'), monthlyTrendsOptions).render();

                // Status Distribution Chart
                const statusDistributionOptions = {
                    chart: {
                        type: 'donut',
                        height: 200
                    },
                    series: [
                                                      {{ \App\Models\ConsularCard::where('status', 'approved')->count() }},
                                                      {{ \App\Models\ConsularCard::where('status', 'pending')->count() }},
                                                      {{ \App\Models\ConsularCard::where('status', 'delivered')->count() }},
                        {{ \App\Models\ConsularCard::where('status', 'rejected')->count() }}
                    ],
                    labels: ['Approuvées', 'En attente', 'Livrées', 'Rejetées'],
                    colors: ['#71dd37', '#ffab00', '#696cff', '#ff3e1d'],
                    legend: {
                        show: false
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%'
                            }
                        }
                    }
                };
                new ApexCharts(document.querySelector('#statusDistributionChart'), statusDistributionOptions).render();

                // Consulate Performance Chart
                const consulatePerformanceOptions = {
                    chart: {
                        type: 'bar',
                        height: 300,
                        toolbar: { show: false }
                    },
                    series: [{
                        name: 'Cartes émises',
                        data: [{{ \App\Models\ConsularCard::count() }}]
                    }],
                    colors: ['#696cff'],
                    xaxis: {
                        categories: ['{{ \App\Services\ConsulateConfigService::get("city") }}']
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '55%',
                            borderRadius: 4
                        }
                    }
                };
                new ApexCharts(document.querySelector('#consulatePerformanceChart'), consulatePerformanceOptions).render();
            });

            // Export functions
            function exportReport(format) {
                const url = `/reports/export/${format}`;
                window.open(url, '_blank');
            }

            function exportConsulateReport(consulateId) {
                const url = `/reports/consulate/${consulateId}/export`;
                window.open(url, '_blank');
            }

            function viewConsulateReport(consulateId) {
                window.location.href = `/reports/consulate/${consulateId}`;
            }

            // Filter functions
            function clearFilters() {
                document.getElementById('dateRange').value = '';
                document.getElementById('filterStatus').value = '';
                document.getElementById('reportType').value = 'summary';
            }

            function applyFilters() {
                // Apply filters logic here
                bootstrap.Modal.getInstance(document.getElementById('filterModal')).hide();

                // Reload charts and tables with filtered data
                location.reload();
            }

            // Period filter
            document.querySelectorAll('input[name="period"]').forEach(radio => {
                radio.addEventListener('change', function () {
                    // Update table data based on selected period
                    console.log('Period changed to:', this.value);
                });
            });
        </script>
    @endpush
@endsection
