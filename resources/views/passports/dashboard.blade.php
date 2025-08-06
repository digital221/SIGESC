@extends('layouts.contentNavbarLayout')

@section('title', 'Dashboard Passeports & Cartes d\'Identité - SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="fw-bold mb-2">📘 Dashboard Passeports & Cartes d'Identité</h2>
                            <p class="mb-0 opacity-75">Vue d'ensemble complète de tous les documents d'identité SIGESC</p>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-success mb-2">
                                <i class="mdi mdi-circle me-1"></i>LIVE
                            </div>
                            <div class="small">{{ now()->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 fw-bold text-primary">{{ $stats['total'] ?? 0 }}</div>
                    <div class="text-muted">Total Documents</div>
                    <div class="small text-success">
                        <i class="mdi mdi-trending-up me-1"></i>
                        +{{ $stats['this_month'] ?? 0 }} ce mois
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 fw-bold text-success">{{ $stats['approved'] ?? 0 }}</div>
                    <div class="text-muted">Approuvés</div>
                    <div class="small text-info">
                        {{ number_format(($stats['approved'] ?? 0) / max(($stats['total'] ?? 1), 1) * 100, 1) }}% du total
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</div>
                    <div class="text-muted">En Attente</div>
                    <div class="small text-warning">
                        <i class="mdi mdi-clock me-1"></i>
                        {{ $stats['avg_processing_days'] ?? 0 }} jours moyen
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 fw-bold text-info">{{ number_format($stats['total_revenue'] ?? 0) }} FCFA</div>
                    <div class="text-muted">Revenus Total</div>
                    <div class="small text-success">
                        <i class="mdi mdi-cash me-1"></i>
                        +{{ number_format($stats['monthly_revenue'] ?? 0) }} ce mois
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Charts Column -->
        <div class="col-md-8">
            <!-- Monthly Evolution Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">📈 Évolution Mensuelle des Demandes</h5>
                </div>
                <div class="card-body">
                    <div id="monthlyEvolutionChart" style="height: 300px;"></div>
                </div>
            </div>

            <!-- Status Distribution Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">📊 Répartition par Statut</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div id="statusChart" style="height: 300px;"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="mt-4">
                                @foreach($statusDistribution ?? [] as $status)
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="d-flex align-items-center">
                                            <span class="badge bg-{{ $status['status'] === 'Approuvé' ? 'success' : ($status['status'] === 'En attente' ? 'warning' : 'secondary') }} me-2"></span>
                                            {{ $status['status'] }}
                                        </span>
                                        <strong>{{ $status['count'] }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Document Type Distribution -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">📋 Types de Documents</h5>
                </div>
                <div class="card-body">
                    <div id="documentTypeChart" style="height: 300px;"></div>
                </div>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card mb-4" style="background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%); color: white;">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">⚡ Actions Rapides</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('passports.create') }}" class="btn btn-light">
                            <i class="mdi mdi-plus me-2"></i>Nouvelle Demande
                        </a>
                        <a href="{{ route('passports.by-type', 'passport') }}" class="btn btn-outline-light">
                            <i class="mdi mdi-passport me-2"></i>Passeports
                        </a>
                        <a href="{{ route('passports.by-type', 'national_id') }}" class="btn btn-outline-light">
                            <i class="mdi mdi-card-account-details me-2"></i>Cartes d'Identité
                        </a>
                        <a href="{{ route('passports.index', ['status' => 'pending']) }}" class="btn btn-outline-light">
                            <i class="mdi mdi-clock me-2"></i>En Attente
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">🕒 Demandes Récentes</h6>
                </div>
                <div class="card-body">
                    @forelse($recentApplications ?? [] as $application)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold">{{ $application->first_name }} {{ $application->last_name }}</div>
                                <small class="text-muted">
                                    {{ ucfirst(str_replace('_', ' ', $application->document_type)) }} • 
                                    {{ $application->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                <span class="badge bg-{{ $application->status === 'approved' ? 'success' : ($application->status === 'pending' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="mdi mdi-passport display-1 text-muted"></i>
                            <p class="text-muted">Aucune demande récente</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Agent Performance -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">👥 Performance des Agents</h6>
                </div>
                <div class="card-body">
                    @forelse($agentPerformance ?? [] as $agent)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold">{{ $agent['agent_name'] }}</div>
                                <small class="text-muted">Dossiers traités</small>
                            </div>
                            <div class="text-end">
                                <strong class="text-primary">{{ $agent['processed_count'] }}</strong>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="mdi mdi-account-group display-1 text-muted"></i>
                            <p class="text-muted">Aucune donnée de performance</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Revenue Evolution -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">💰 Évolution des Revenus</h6>
                </div>
                <div class="card-body">
                    <div id="revenueChart" style="height: 200px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    initializeCharts();
    setInterval(refreshDashboard, 60000); // Refresh every minute
});

function initializeCharts() {
    // Monthly Evolution Chart
    const monthlyData = @json($monthlyEvolution ?? []);
    const monthlyOptions = {
        series: [{
            name: 'Demandes',
            data: monthlyData.map(item => item.count)
        }],
        chart: {
            type: 'area',
            height: 300,
            toolbar: { show: false }
        },
        colors: ['#28a745'],
        stroke: { curve: 'smooth', width: 2 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3
            }
        },
        xaxis: {
            categories: monthlyData.map(item => item.month)
        },
        yaxis: {
            title: { text: 'Nombre de demandes' }
        }
    };
    new ApexCharts(document.querySelector("#monthlyEvolutionChart"), monthlyOptions).render();

    // Status Distribution Chart
    const statusData = @json($statusDistribution ?? []);
    const statusOptions = {
        series: statusData.map(item => item.count),
        chart: {
            type: 'donut',
            height: 300
        },
        labels: statusData.map(item => item.status),
        colors: ['#28a745', '#ffc107', '#6c757d', '#dc3545'],
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        legend: { show: false }
    };
    new ApexCharts(document.querySelector("#statusChart"), statusOptions).render();

    // Document Type Chart
    const documentTypeData = @json($documentTypeDistribution ?? []);
    const documentTypeOptions = {
        series: [{
            name: 'Documents',
            data: documentTypeData.map(item => item.count)
        }],
        chart: {
            type: 'bar',
            height: 300,
            toolbar: { show: false }
        },
        colors: ['#007bff'],
        xaxis: {
            categories: documentTypeData.map(item => item.type)
        },
        yaxis: {
            title: { text: 'Nombre de documents' }
        }
    };
    new ApexCharts(document.querySelector("#documentTypeChart"), documentTypeOptions).render();

    // Revenue Chart
    const revenueData = @json($revenueEvolution ?? []);
    const revenueOptions = {
        series: [{
            name: 'Revenus (FCFA)',
            data: revenueData.map(item => item.revenue)
        }],
        chart: {
            type: 'line',
            height: 200,
            toolbar: { show: false }
        },
        colors: ['#17a2b8'],
        stroke: { curve: 'smooth', width: 3 },
        xaxis: {
            categories: revenueData.map(item => item.month)
        },
        yaxis: {
            labels: {
                formatter: function(val) {
                    return new Intl.NumberFormat('fr-FR').format(val) + ' FCFA';
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#revenueChart"), revenueOptions).render();
}

function refreshDashboard() {
    // Auto-refresh functionality
    fetch('/passports/dashboard/refresh', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update statistics cards
            Object.keys(data.stats).forEach(key => {
                const element = document.querySelector(`[data-stat="${key}"]`);
                if (element) {
                    element.textContent = data.stats[key];
                }
            });
        }
    })
    .catch(error => {
        console.error('Dashboard refresh error:', error);
    });
}
</script>
@endsection
