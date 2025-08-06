@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Dashboard Exécutif')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
@endsection

@section('page-script')
    <script>
        // Configuration globale pour les graphiques
        const chartColors = {
            primary: '#696cff',
            success: '#71dd37',
            warning: '#ffab00',
            info: '#03c3ec',
            danger: '#ff3e1d',
            secondary: '#8592a3'
        };

        // Données des graphiques (passées depuis le contrôleur)
        const chartData = @json($charts_data ?? []);
        
        // Variables globales pour les graphiques
        let monthlyActivityChart, moduleDistributionChart, revenueChart, statusChart;
        
        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
            setupEventListeners();
            startRealTimeUpdates();
        });
        
        // Initialisation des graphiques ApexCharts
        function initializeCharts() {
            // Graphique d'évolution mensuelle
            const monthlyActivityOptions = {
                series: [{
                    name: 'Demandes traitées',
                    data: chartData.monthlyActivity?.series || [12, 18, 25, 32, 28, 35, 42, 38, 45, 52, 48, 55]
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: true,
                            zoom: true,
                            zoomin: true,
                            zoomout: true,
                            pan: true,
                            reset: true
                        }
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                xaxis: {
                    categories: chartData.monthlyActivity?.categories || ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
                },
                yaxis: {
                    title: {
                        text: 'Nombre de demandes'
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.3,
                        stops: [0, 90, 100]
                    }
                },
                colors: [chartColors.primary],
                tooltip: {
                    x: {
                        format: 'MMM yyyy'
                    }
                }
            };
            monthlyActivityChart = new ApexCharts(document.querySelector('#monthlyActivityChart'), monthlyActivityOptions);
            monthlyActivityChart.render();
            
            // Graphique de distribution par module
            const moduleDistributionOptions = {
                series: chartData.moduleDistribution?.series || [45, 30, 15, 10],
                chart: {
                    type: 'donut',
                    height: 250
                },
                labels: chartData.moduleDistribution?.labels || ['Cartes Consulaires', 'Visas', 'État Civil', 'Légalisation'],
                colors: [chartColors.primary, chartColors.success, chartColors.info, chartColors.warning],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                    }
                                }
                            }
                        }
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + ' demandes'
                        }
                    }
                }
            };
            moduleDistributionChart = new ApexCharts(document.querySelector('#moduleDistributionChart'), moduleDistributionOptions);
            moduleDistributionChart.render();
            
            // Graphique d'évolution des revenus
            const revenueOptions = {
                series: [{
                    name: 'Revenus (€)',
                    data: chartData.revenueEvolution?.series || [1200, 1800, 2100, 2800, 2400, 3200, 3800, 3500, 4200, 4800, 4500, 5200]
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '60%'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: chartData.revenueEvolution?.categories || ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
                },
                yaxis: {
                    title: {
                        text: 'Revenus (€)'
                    }
                },
                colors: [chartColors.info],
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + '€'
                        }
                    }
                }
            };
            revenueChart = new ApexCharts(document.querySelector('#revenueChart'), revenueOptions);
            revenueChart.render();
            
            // Graphique des statuts
            const statusOptions = {
                series: chartData.statusDistribution?.series || [35, 45, 20],
                chart: {
                    type: 'pie',
                    height: 300
                },
                labels: chartData.statusDistribution?.labels || ['En cours', 'Approuvés', 'Finalisés'],
                colors: [chartColors.warning, chartColors.success, chartColors.primary],
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + ' demandes'
                        }
                    }
                }
            };
            statusChart = new ApexCharts(document.querySelector('#statusChart'), statusOptions);
            statusChart.render();
        }
        
        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Auto-refresh toutes les 30 secondes
            setInterval(refreshDashboard, 30000);
        }
        
        // Démarrage des mises à jour temps réel
        function startRealTimeUpdates() {
            // Simulation de mises à jour temps réel
            setInterval(function() {
                updateKPIs();
            }, 10000);
        }
        
        // Fonctions d'interaction
        function applyFilters() {
            const period = document.getElementById('periodFilter').value;
            const module = document.getElementById('moduleFilter').value;
            const status = document.getElementById('statusFilter').value;
            
            // Afficher un loader
            showLoader();
            
            // Appel AJAX pour récupérer les données filtrées
            fetch(`{{ route('dashboard') }}?ajax=1&period=${period}&module=${module}&status=${status}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                updateDashboardData(data);
                hideLoader();
                showNotification('Filtres appliqués avec succès', 'success');
            })
            .catch(error => {
                console.error('Erreur:', error);
                hideLoader();
                showNotification('Erreur lors de l\'application des filtres', 'error');
            });
        }
        
        function resetFilters() {
            document.getElementById('periodFilter').value = '30d';
            document.getElementById('moduleFilter').value = 'all';
            document.getElementById('statusFilter').value = 'all';
            applyFilters();
        }
        
        function refreshDashboard() {
            location.reload();
        }
        
        function exportDashboard() {
            window.open(`{{ route('dashboard') }}?export=pdf`, '_blank');
        }
        
        function updateChart(type) {
            // Mise à jour des graphiques selon le type
            showNotification(`Vue ${type} sélectionnée`, 'info');
        }
        
        function exportChart(chartType) {
            let chart;
            switch(chartType) {
                case 'activity':
                    chart = monthlyActivityChart;
                    break;
                case 'module':
                    chart = moduleDistributionChart;
                    break;
                case 'revenue':
                    chart = revenueChart;
                    break;
                case 'status':
                    chart = statusChart;
                    break;
            }
            
            if (chart) {
                chart.dataURI().then(({imgURI, blob}) => {
                    const link = document.createElement('a');
                    link.href = imgURI;
                    link.download = `sigesc-${chartType}-chart.png`;
                    link.click();
                });
            }
        }
        
        // Fonctions utilitaires
        function updateDashboardData(data) {
            // Mettre à jour les KPIs
            if (data.stats) {
                updateKPICards(data.stats);
            }
            
            // Mettre à jour les graphiques
            if (data.chartData) {
                updateCharts(data.chartData);
            }
        }
        
        function updateKPICards(stats) {
            // Animation des compteurs
            animateCounter('.total-citizens', stats.total_citizens || 0);
            animateCounter('.approved-requests', stats.approved_requests || 0);
            animateCounter('.pending-requests', stats.pending_requests || 0);
            animateCounter('.total-revenue', stats.total_revenue || 0);
        }
        
        function animateCounter(selector, targetValue) {
            const element = document.querySelector(selector);
            if (!element) return;
            
            const startValue = parseInt(element.textContent.replace(/[^0-9]/g, '')) || 0;
            const duration = 1000;
            const startTime = performance.now();
            
            function updateCounter(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const currentValue = Math.floor(startValue + (targetValue - startValue) * progress);
                
                element.textContent = new Intl.NumberFormat().format(currentValue);
                
                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }
            
            requestAnimationFrame(updateCounter);
        }
        
        function updateCharts(chartData) {
            if (chartData.monthlyActivity) {
                monthlyActivityChart.updateSeries([{
                    data: chartData.monthlyActivity.series
                }]);
            }
            
            if (chartData.moduleDistribution) {
                moduleDistributionChart.updateSeries(chartData.moduleDistribution.series);
            }
            
            if (chartData.revenueEvolution) {
                revenueChart.updateSeries([{
                    data: chartData.revenueEvolution.series
                }]);
            }
            
            if (chartData.statusDistribution) {
                statusChart.updateSeries(chartData.statusDistribution.series);
            }
        }
        
        function updateKPIs() {
            // Simulation de mise à jour des KPIs
            const elements = document.querySelectorAll('.badge');
            elements.forEach(el => {
                if (Math.random() > 0.8) {
                    el.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => {
                        el.classList.remove('animate__animated', 'animate__pulse');
                    }, 1000);
                }
            });
        }
        
        function showLoader() {
            // Afficher un indicateur de chargement
            const loader = document.createElement('div');
            loader.id = 'dashboard-loader';
            loader.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
            loader.style.backgroundColor = 'rgba(0,0,0,0.5)';
            loader.style.zIndex = '9999';
            loader.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>';
            document.body.appendChild(loader);
        }
        
        function hideLoader() {
            const loader = document.getElementById('dashboard-loader');
            if (loader) {
                loader.remove();
            }
        }
        
        function showNotification(message, type = 'info') {
            // Créer une notification toast
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            // Ajouter au container de notifications
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'toast-container position-fixed top-0 end-0 p-3';
                document.body.appendChild(container);
            }
            
            container.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            // Supprimer après affichage
            toast.addEventListener('hidden.bs.toast', () => {
                toast.remove();
            });
        }
        
        function showNotifications() {
            showNotification('Aucune nouvelle notification', 'info');
        }
        
        function showHelp() {
            showNotification('Aide contextuelle disponible dans chaque module', 'info');
        }
    </script>
@endsection

@section('content')
<!-- Dashboard Header avec filtres avancés -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            <img src="{{asset('assets/img/icons/misc/senegal-flag.png')}}" alt="Sénégal" width="40" height="26" class="me-3">
                            <div>
                                <h3 class="text-white mb-1">Dashboard Exécutif SIGESC 🇸🇳</h3>
                                <p class="text-white-50 mb-0">Système Intégré de Gestion des Services Consulaires - Vue d'ensemble temps réel</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="me-4">
                                <h4 class="text-white mb-0">{{ number_format($stats['total_requests'] ?? 0) }}</h4>
                                <small class="text-white-75">Demandes totales</small>
                            </div>
                            <div class="me-4">
                                <h4 class="text-white mb-0">{{ number_format($stats['total_revenue'] ?? 0) }}€</h4>
                                <small class="text-white-75">Revenus générés</small>
                            </div>
                            <div>
                                <h4 class="text-white mb-0">{{ $stats['growth_percentage'] ?? 0 }}%</h4>
                                <small class="text-white-75">Croissance mensuelle</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="mdi mdi-filter-variant me-1"></i>Filtres avancés
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 300px;">
                                <form id="dashboardFilters">
                                    <div class="mb-3">
                                        <label class="form-label">Période</label>
                                        <select class="form-select" id="periodFilter">
                                            <option value="7d">7 derniers jours</option>
                                            <option value="30d" selected>30 derniers jours</option>
                                            <option value="90d">90 derniers jours</option>
                                            <option value="1y">1 an</option>
                                            <option value="all">Toutes les données</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Module</label>
                                        <select class="form-select" id="moduleFilter">
                                            <option value="all">Tous les modules</option>
                                            <option value="cards">Cartes Consulaires</option>
                                            <option value="visas">Visas</option>
                                            <option value="civil_status">État Civil</option>
                                            <option value="legalization">Légalisation</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Statut</label>
                                        <select class="form-select" id="statusFilter">
                                            <option value="all">Tous les statuts</option>
                                            <option value="pending">En attente</option>
                                            <option value="approved">Approuvés</option>
                                            <option value="completed">Finalisés</option>
                                        </select>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="applyFilters()">Appliquer</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">Reset</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <button class="btn btn-outline-light ms-2" onclick="exportDashboard()">
                            <i class="mdi mdi-download me-1"></i>Export
                        </button>
                        <button class="btn btn-outline-light ms-2" onclick="refreshDashboard()">
                            <i class="mdi mdi-refresh me-1"></i>Actualiser
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KPI Cards Avancées -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-primary rounded">
                                <i class="mdi mdi-account-multiple mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">Total Citoyens</p>
                            <h4 class="mb-0">{{ number_format($stats['total_citizens'] ?? 0) }}</h4>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                            <i class="mdi mdi-dots-vertical"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{ route('citizens.index') }}">Voir tous</a>
                            <a class="dropdown-item" href="{{ route('citizens.create') }}">Ajouter</a>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <small class="text-success me-2">+12%</small>
                    <small class="text-muted">vs mois dernier</small>
                </div>
                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar bg-primary" style="width: 75%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-success rounded">
                                <i class="mdi mdi-check-circle mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">Demandes Approuvées</p>
                            <h4 class="mb-0">{{ number_format($stats['approved_requests'] ?? 0) }}</h4>
                        </div>
                    </div>
                    <div class="badge bg-success rounded-pill">{{ round(($stats['approved_requests'] ?? 0) / max(($stats['total_requests'] ?? 1), 1) * 100) }}%</div>
                </div>
                <div class="d-flex align-items-center">
                    <small class="text-success me-2">+8.2%</small>
                    <small class="text-muted">taux d'approbation</small>
                </div>
                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar bg-success" style="width: {{ round(($stats['approved_requests'] ?? 0) / max(($stats['total_requests'] ?? 1), 1) * 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-warning rounded">
                                <i class="mdi mdi-clock-outline mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">En Attente</p>
                            <h4 class="mb-0">{{ number_format($stats['pending_requests'] ?? 0) }}</h4>
                        </div>
                    </div>
                    <div class="badge bg-warning rounded-pill">{{ round(($stats['pending_requests'] ?? 0) / max(($stats['total_requests'] ?? 1), 1) * 100) }}%</div>
                </div>
                <div class="d-flex align-items-center">
                    <small class="text-warning me-2">3.2j</small>
                    <small class="text-muted">délai moyen</small>
                </div>
                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar bg-warning" style="width: {{ round(($stats['pending_requests'] ?? 0) / max(($stats['total_requests'] ?? 1), 1) * 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-info rounded">
                                <i class="mdi mdi-currency-eur mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">Revenus Totaux</p>
                            <h4 class="mb-0">{{ number_format($stats['total_revenue'] ?? 0) }}€</h4>
                        </div>
                    </div>
                    <div class="badge bg-info rounded-pill">+{{ $stats['growth_percentage'] ?? 0 }}%</div>
                </div>
                <div class="d-flex align-items-center">
                    <small class="text-info me-2">{{ number_format(($stats['total_revenue'] ?? 0) / max(($stats['total_requests'] ?? 1), 1)) }}€</small>
                    <small class="text-muted">revenu moyen</small>
                </div>
                <div class="progress mt-2" style="height: 4px;">
                    <div class="progress-bar bg-info" style="width: 85%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques Analytics Avancés -->
<div class="row mb-4">
    <!-- Évolution Mensuelle -->
    <div class="col-xl-8 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Évolution de l'Activité</h5>
                    <p class="text-muted small mb-0">Demandes traitées par mois - Tous modules</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="mdi mdi-chart-line me-1"></i>Options
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" onclick="updateChart('monthly')">Vue mensuelle</a>
                        <a class="dropdown-item" onclick="updateChart('weekly')">Vue hebdomadaire</a>
                        <a class="dropdown-item" onclick="updateChart('daily')">Vue quotidienne</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" onclick="exportChart('activity')">Exporter PNG</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="monthlyActivityChart"></div>
            </div>
        </div>
    </div>
    
    <!-- Distribution par Module -->
    <div class="col-xl-4 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Répartition par Module</h5>
                <p class="text-muted small mb-0">Distribution des demandes</p>
            </div>
            <div class="card-body">
                <div id="moduleDistributionChart"></div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="badge bg-primary rounded me-2" style="width: 8px; height: 8px;"></div>
                            <span class="text-muted small">Cartes Consulaires</span>
                        </div>
                        <span class="fw-medium">{{ $stats['cards']['total'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="badge bg-success rounded me-2" style="width: 8px; height: 8px;"></div>
                            <span class="text-muted small">Visas</span>
                        </div>
                        <span class="fw-medium">{{ $stats['visas']['total'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="badge bg-info rounded me-2" style="width: 8px; height: 8px;"></div>
                            <span class="text-muted small">État Civil</span>
                        </div>
                        <span class="fw-medium">{{ $stats['civil_status']['total'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="badge bg-warning rounded me-2" style="width: 8px; height: 8px;"></div>
                            <span class="text-muted small">Légalisation</span>
                        </div>
                        <span class="fw-medium">{{ $stats['legalization']['total'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenus et Performance -->
<div class="row mb-4">
    <!-- Évolution des Revenus -->
    <div class="col-xl-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Évolution des Revenus</h5>
                <p class="text-muted small mb-0">Revenus générés par mois (€)</p>
            </div>
            <div class="card-body">
                <div id="revenueChart"></div>
            </div>
        </div>
    </div>
    
    <!-- Statuts Globaux -->
    <div class="col-xl-6 col-12 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Statuts des Demandes</h5>
                <p class="text-muted small mb-0">Répartition par statut - Temps réel</p>
            </div>
            <div class="card-body">
                <div id="statusChart"></div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Modules et Actions Rapides -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Accès Rapide aux Modules</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="d-flex align-items-center p-3 bg-label-primary rounded">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-primary rounded">
                                    <i class="mdi mdi-credit-card mdi-24px"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">Cartes Consulaires</h6>
                                <small class="text-muted">{{ $stats['cards']['total'] ?? 0 }} demandes</small>
                            </div>
                            <a href="{{ route('consular-cards.dashboard') }}" class="btn btn-sm btn-primary">Voir</a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="d-flex align-items-center p-3 bg-label-success rounded">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-success rounded">
                                    <i class="mdi mdi-airplane mdi-24px"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">Visas</h6>
                                <small class="text-muted">{{ $stats['visas']['total'] ?? 0 }} demandes</small>
                            </div>
                            <a href="{{ route('visas.dashboard') }}" class="btn btn-sm btn-success">Voir</a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="d-flex align-items-center p-3 bg-label-info rounded">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-info rounded">
                                    <i class="mdi mdi-file-document mdi-24px"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">État Civil</h6>
                                <small class="text-muted">{{ $stats['civil_status']['total'] ?? 0 }} actes</small>
                            </div>
                            <a href="{{ route('civil-status.dashboard') }}" class="btn btn-sm btn-info">Voir</a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="d-flex align-items-center p-3 bg-label-warning rounded">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-warning rounded">
                                    <i class="mdi mdi-certificate mdi-24px"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">Légalisation</h6>
                                <small class="text-muted">{{ $stats['legalization']['total'] ?? 0 }} documents</small>
                            </div>
                            <a href="{{ route('legalizations.dashboard') }}" class="btn btn-sm btn-warning">Voir</a>
                        </div>
                    </div>
                </div>
                
                <!-- Actions Rapides -->
                <hr class="my-3">
                <div class="row g-2">
                    <div class="col-md-2 col-6">
                        <a href="{{ route('citizens.create') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="mdi mdi-account-plus me-1"></i>Nouveau citoyen
                        </a>
                    </div>
                    <div class="col-md-2 col-6">
                        <a href="{{ route('printing.jobs.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="mdi mdi-printer me-1"></i>File impression
                        </a>
                    </div>
                    <div class="col-md-2 col-6">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="mdi mdi-chart-line me-1"></i>Rapports
                        </a>
                    </div>
                    <div class="col-md-2 col-6">
                        <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="mdi mdi-cog me-1"></i>Paramètres
                        </a>
                    </div>
                    <div class="col-md-2 col-6">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="showNotifications()">
                            <i class="mdi mdi-bell me-1"></i>Notifications
                        </button>
                    </div>
                    <div class="col-md-2 col-6">
                        <button class="btn btn-outline-success btn-sm w-100" onclick="showHelp()">
                            <i class="mdi mdi-help-circle me-1"></i>Aide
                        </button>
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
                            <h3 class="mb-0">{{ $stats['growth_percentage'] ?? 0 }}%</h3>
                            <p class="mb-0">Performance {{ ($stats['growth_percentage'] ?? 0) >= 0 ? '📈' : '📉' }} par rapport au
                                mois dernier</p>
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
