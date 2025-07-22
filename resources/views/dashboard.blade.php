@extends('layouts/contentNavbarLayout')

@section('title', 'SENID - Tableau de bord')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
    <script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

@section('content')
    <div class="row gy-4">
        <!-- Première ligne : Welcome card + Statistics Overview -->
        <div class="col-md-12 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{asset('assets/img/icons/misc/senegal-flag.png')}}" alt="Sénégal" width="30" height="20"
                            class="me-2">
                        <h4 class="card-title mb-0">Bienvenue sur SENID! 🇸🇳</h4>
                    </div>
                    <p class="pb-0">Système de gestion des cartes consulaires</p>
                    <h4 class="text-primary mb-1">{{ $stats['total_cards'] ?? 0 }}</h4>
                    <p class="mb-2 pb-1">Cartes émises ce mois 📋</p>
                    <a href="{{ route('consular-cards.index') }}" class="btn btn-sm btn-primary">Voir les cartes</a>
                </div>
                <img src="{{asset('assets/img/icons/misc/triangle-light.png')}}"
                    class="scaleX-n1-rtl position-absolute bottom-0 end-0" width="166" alt="triangle background">
                <img src="{{asset('assets/img/illustrations/trophy.png')}}"
                    class="scaleX-n1-rtl position-absolute bottom-0 end-0 me-4 mb-4 pb-2" width="83" alt="view cards">
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Aperçu des activités</h5>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="statsDropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-dots-vertical mdi-24px"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="statsDropdown">
                                <a class="dropdown-item" href="javascript:void(0);">Actualiser</a>
                                <a class="dropdown-item" href="{{ route('reports.index') }}">Rapport détaillé</a>
                                <a class="dropdown-item" href="javascript:void(0);">Exporter</a>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3"><span class="fw-medium">Croissance de {{ $stats['growth_percentage'] ?? 0 }}%</span> 📈
                        ce mois</p>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-primary rounded shadow">
                                        <i class="mdi mdi-account-multiple mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div class="small mb-1">Citoyens</div>
                                    <h5 class="mb-0">{{ number_format($stats['total_citizens'] ?? 0) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-success rounded shadow">
                                        <i class="mdi mdi-credit-card mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div class="small mb-1">Cartes actives</div>
                                    <h5 class="mb-0">{{ number_format($stats['active_cards'] ?? 0) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-warning rounded shadow">
                                        <i class="mdi mdi-clock-outline mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div class="small mb-1">En attente</div>
                                    <h5 class="mb-0">{{ number_format($stats['pending_cards'] ?? 0) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    <div class="avatar-initial bg-danger rounded shadow">
                                        <i class="mdi mdi-calendar-remove mdi-24px"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div class="small mb-1">Cartes expirées</div>
                                    <h5 class="mb-0">{{ number_format($stats['expired_cards'] ?? 0) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deuxième ligne : Actions rapides (toute la largeur) -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Actions rapides</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="d-grid">
                                <a href="{{ route('citizens.create') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="mdi mdi-account-plus mdi-20px mb-1"></i>
                                    <br><small>Nouveau citoyen</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-grid">
                                <a href="{{ route('consular-cards.pending') }}" class="btn btn-outline-warning btn-sm">
                                    <i class="mdi mdi-clock-outline mdi-20px mb-1"></i>
                                    <br><small>Cartes en attente</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-grid">
                                <a href="{{ route('printing.jobs.index') }}" class="btn btn-outline-info btn-sm">
                                    <i class="mdi mdi-printer mdi-20px mb-1"></i>
                                    <br><small>File d'impression</small>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="d-grid">
                                <a href="{{ route('reports.index') }}" class="btn btn-outline-success btn-sm">
                                    <i class="mdi mdi-chart-line mdi-20px mb-1"></i>
                                    <br><small>Rapports</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Troisième ligne : Performance du consulat + Status Cards -->
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Performance du consulat</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="consulatesPerf" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical mdi-24px"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="consulatesPerf">
                            <a class="dropdown-item" href="{{ route('settings.consulate') }}">Configuration</a>
                            <a class="dropdown-item" href="{{ route('reports.index') }}">Rapport mensuel</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($consulate_performance ?? null)
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-building mdi-16px"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <h6 class="mb-0">{{ $consulate_performance['cards_count'] }}</h6>
                                        <i
                                            class="mdi mdi-chevron-{{ $consulate_performance['trend'] === 'up' ? 'up' : 'down' }} mdi-24px text-{{ $consulate_performance['trend'] === 'up' ? 'success' : 'danger' }}"></i>
                                        <small
                                            class="text-{{ $consulate_performance['trend'] === 'up' ? 'success' : 'danger' }}">{{ $consulate_performance['percentage'] }}%</small>
                                    </div>
                                    <small>{{ $consulate_performance['name'] }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0">{{ $consulate_performance['citizens_count'] }}</h6>
                                <small>Citoyens</small>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="mdi mdi-building-outline mdi-48px text-muted"></i>
                            <p class="text-muted mt-2">Consulat non configuré</p>
                            <a href="{{ route('settings.consulate') }}" class="btn btn-sm btn-primary">Configurer le
                                consulat</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="col-xl-8">
            <div class="row gy-4">
                <!-- Première ligne de status cards -->
                <div class="col-sm-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-header pb-0">
                            <h4 class="mb-0 text-success">{{ number_format($stats['approved_cards'] ?? 0) }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-center mb-3">
                                <i class="mdi mdi-check-circle mdi-48px text-success"></i>
                            </div>
                            <h6 class="text-center mb-0">Cartes approuvées</h6>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="avatar">
                                <div class="avatar-initial bg-info rounded-circle shadow">
                                    <i class="mdi mdi-printer mdi-24px"></i>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="printedCardsID" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical mdi-24px"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="printedCardsID">
                                    <a class="dropdown-item" href="{{ route('printing.jobs.index') }}">Voir la file</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Actualiser</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body mt-mg-1">
                            <h6 class="mb-2">Cartes imprimées</h6>
                            <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                                <h4 class="mb-0 me-2">{{ number_format($stats['printed_cards'] ?? 0) }}</h4>
                                <small class="text-info mt-1">Aujourd'hui</small>
                            </div>
                            <small>File d'impression: {{ $stats['print_queue'] ?? 0 }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="avatar">
                                <div class="avatar-initial bg-warning rounded-circle shadow-sm">
                                    <i class="mdi mdi-alert mdi-24px"></i>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="expiredPassportsID" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical mdi-24px"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="expiredPassportsID">
                                    <a class="dropdown-item" href="{{ route('citizens.expired-passports') }}">Voir la
                                        liste</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Notifier</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body mt-mg-1">
                            <h6 class="mb-2">Passeports expirés</h6>
                            <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
                                <h4 class="mb-0 me-2 text-warning">{{ number_format($stats['expired_passports'] ?? 0) }}
                                </h4>
                                <small class="text-warning mt-1">⚠️</small>
                            </div>
                            <small>Nécessitent une attention</small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-header pb-0">
                            <h4 class="mb-0 text-primary">{{ number_format($stats['delivered_cards'] ?? 0) }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-center mb-3">
                                <i class="mdi mdi-truck-delivery mdi-48px text-primary"></i>
                            </div>
                            <h6 class="text-center mb-0">Cartes livrées</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Cards Chart - Élargi sur toute la largeur -->
        <div class="col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h5 class="mb-1">Cartes émises (7 jours)</h5>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="weeklyCardsDropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-dots-vertical mdi-24px"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="weeklyCardsDropdown">
                                <a class="dropdown-item" href="javascript:void(0);">Actualiser</a>
                                <a class="dropdown-item" href="javascript:void(0);">Partager</a>
                                <a class="dropdown-item" href="javascript:void(0);">Exporter</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="weeklyCardsChart"></div>
                    <div class="mt-1 mt-md-3">
                        <div class="d-flex align-items-center gap-3">
                            <h3 class="mb-0">{{ $stats['weekly_growth'] ?? 0 }}%</h3>
                            <p class="mb-0">Performance {{ $stats['weekly_growth'] >= 0 ? '📈' : '📉' }} par rapport à la
                                semaine dernière</p>
                        </div>
                        <div class="d-grid mt-3 mt-md-4">
                            <a href="{{ route('consular-cards.index') }}" class="btn btn-primary">Détails</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activités récentes - En bas sur toute la largeur -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Activités récentes</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="recentActivities" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical mdi-24px"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentActivities">
                            <a class="dropdown-item" href="{{ route('activity-logs.index') }}">Voir tout</a>
                            <a class="dropdown-item" href="javascript:void(0);">Actualiser</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        @forelse($recent_activities ?? [] as $activity)
                            <li class="d-flex mb-4 pb-md-2">
                                <div class="avatar flex-shrink-0 me-3">
                                    <div
                                        class="avatar-initial bg-label-{{ $activity['type'] === 'create' ? 'success' : ($activity['type'] === 'update' ? 'warning' : 'danger') }} rounded-circle">
                                        <i
                                            class="mdi mdi-{{ $activity['type'] === 'create' ? 'plus' : ($activity['type'] === 'update' ? 'pencil' : 'delete') }} mdi-20px"></i>
                                    </div>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">{{ $activity['description'] }}</h6>
                                        <small class="text-muted">{{ $activity['user'] ?? 'Système' }}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">{{ $activity['time'] }}</small>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-4">
                                <i class="mdi mdi-information-outline mdi-24px text-muted"></i>
                                <p class="text-muted mt-2">Aucune activité récente</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Graphique des cartes émises par semaine
            document.addEventListener('DOMContentLoaded', function () {
                const weeklyCardsChart = document.querySelector('#weeklyCardsChart');
                if (weeklyCardsChart) {
                    const weeklyCardsData = {!! json_encode($charts_data['weekly_cards'] ?? [10, 15, 8, 22, 18, 25, 30]) !!};

                    const weeklyCardsConfig = {
                        chart: {
                            height: 200,
                            type: 'line',
                            toolbar: { show: false }
                        },
                        series: [{
                            name: 'Cartes émises',
                            data: weeklyCardsData
                        }],
                        colors: ['#696cff'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        xaxis: {
                            categories: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']
                        },
                        grid: {
                            show: false
                        }
                    };
                    new ApexCharts(weeklyCardsChart, weeklyCardsConfig).render();
                }
            });
        </script>
    @endpush
@endsection
