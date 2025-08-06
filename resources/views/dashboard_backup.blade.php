@extends('layouts/contentNavbarLayout')
@section('title', 'Dashboard - Analytics')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
@endsection

@section('page-style')
<style>
  /* Dashboard Cards Avancés */
  .dashboard-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border-radius: 16px;
    overflow: hidden;
  }
  
  .dashboard-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
  }
  
  /* Indicateur Temps Réel */
  .real-time-indicator {
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1);
    background-size: 200% 200%;
    color: white;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: 600;
    animation: gradientShift 3s ease infinite, pulse 2s infinite;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  @keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.05); }
  }
  
  /* KPI Cards Premium */
  .kpi-card {
    border-radius: 20px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    overflow: hidden;
  }
  
  .kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
  }
  
  .kpi-card:hover::before {
    left: 100%;
  }
  
  .kpi-card:hover {
    transform: scale(1.03) rotateY(5deg);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
  }
  
  .kpi-value {
    font-weight: 800;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    font-size: 2rem;
    animation: countUp 0.8s ease-out;
  }
  
  @keyframes countUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  /* Graphiques et Charts */
  .chart-container {
    min-height: 350px;
    position: relative;
    border-radius: 12px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    padding: 15px;
  }
  
  .chart-legend {
    background: rgba(255,255,255,0.9);
    border-radius: 12px;
    padding: 15px;
    backdrop-filter: blur(10px);
  }
  
  .legend-item {
    padding: 15px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    border: 2px solid transparent;
  }
  
  .legend-item:hover {
    background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
    transform: translateY(-3px) scale(1.02);
    border-color: rgba(105, 108, 255, 0.3);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }
  
  .legend-color {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    margin: 0 auto 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
  }
  
  .legend-item:hover .legend-color {
    transform: scale(1.2);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }
  
  .legend-label {
    font-size: 0.75rem;
    color: #6c757d;
    display: block;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .legend-value {
    font-weight: 700;
    color: #495057;
    font-size: 1.2rem;
    margin-top: 5px;
  }
  
  /* Widgets Avancés */
  .widget-item {
    border-radius: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 1px solid rgba(0,0,0,0.05);
  }
  
  .widget-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }
  
  /* Notifications */
  .notification-item {
    padding: 15px;
    border-radius: 12px;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
  }
  
  .notification-item:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-left-color: #696cff;
    transform: translateX(5px);
  }
  
  /* Performance Metrics */
  .performance-metrics .progress {
    border-radius: 20px;
    background: #e9ecef;
    transition: stroke-dashoffset 0.35s;
    transform-origin: 50% 50%;
}
.real-time-indicator {
    position: relative;
    display: inline-block;
}
.real-time-indicator::after {
    content: '';
    position: absolute;
    top: 0;
    right: -5px;
    width: 8px;
    height: 8px;
    background: #71dd37;
    border-radius: 50%;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(113, 221, 55, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(113, 221, 55, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(113, 221, 55, 0); }
}
.weather-widget {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
}
.notification-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ff3e1d;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/toastr/toastr.js') }}"></script>
@endsection

@section('page-script')
<script>
// Configuration globale avancée
const chartColors = {
    primary: '#696cff',
    success: '#71dd37',
    warning: '#ffab00',
    info: '#03c3ec',
    danger: '#ff3e1d',
    secondary: '#8592a3',
    gradients: {
        primary: ['#696cff', '#5a67d8'],
        success: ['#71dd37', '#38a169'],
        warning: ['#ffab00', '#ed8936'],
        info: ['#03c3ec', '#0bc5ea']
    }
};

// Données des graphiques et état global
const chartData = @json($charts_data ?? []);
const dashboardStats = @json($stats ?? []);
let charts = {};
let realTimeInterval;
let notificationCount = 0;

// Initialisation complète au chargement
document.addEventListener('DOMContentLoaded', function() {
    initializeAdvancedDashboard();
    setupRealTimeUpdates();
    initializeFilters();
    setupNotifications();
    startPerformanceMonitoring();
});

// Initialisation avancée du dashboard
function initializeAdvancedDashboard() {
    initializeAdvancedCharts();
    initializeKPIAnimations();
    setupAdvancedInteractions();
    initializeProgressRings();
    setupExportFunctions();
    initializeWeatherWidget();
}

// Graphiques avancés avec animations et interactions
function initializeAdvancedCharts() {
    // Graphique d'évolution avec gradient et animations
    const evolutionOptions = {
        series: [{
            name: 'Demandes Traitées',
            data: chartData.monthlyActivity?.series || [12, 18, 25, 32, 28, 35, 42, 38, 45, 52, 48, 55]
        }, {
            name: 'Revenus (k€)',
            data: chartData.revenueEvolution?.series || [15, 22, 30, 38, 33, 42, 50, 45, 55, 62, 58, 65]
        }],
        chart: {
            type: 'area',
            height: 350,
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
                speed: 1000,
                animateGradually: {
                    enabled: true,
                    delay: 150
                },
                dynamicAnimation: {
                    enabled: true,
                    speed: 350
                }
            }
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: [3, 3]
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
        xaxis: {
            categories: chartData.monthlyActivity?.categories || ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc']
        },
        yaxis: [{
            title: { text: 'Demandes' },
            labels: { formatter: function(val) { return Math.round(val); } }
        }, {
            opposite: true,
            title: { text: 'Revenus (k€)' },
            labels: { formatter: function(val) { return val + 'k€'; } }
        }],
        colors: [chartColors.primary, chartColors.success],
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function(val, opts) {
                    if (opts.seriesIndex === 0) return val + ' demandes';
                    return val + 'k€';
                }
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'left'
        }
    };
    charts.evolution = new ApexCharts(document.querySelector('#evolutionChart'), evolutionOptions);
    charts.evolution.render();

    // Graphique de distribution avancé
    const distributionOptions = {
        series: chartData.moduleDistribution?.series || [45, 30, 15, 10],
        chart: {
            type: 'donut',
            height: 300,
           // Initialisation avancée du dashboard
    initializeAdvancedDashboard();
    
    // Actualisation automatique intelligente
    let refreshInterval = setInterval(function() {
        refreshDashboardData();
    }, 5000); // Toutes les 5 secondes
    
    // Pause/reprise de l'actualisation selon la visibilité
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(refreshInterval);
        } else {
            refreshInterval = setInterval(refreshDashboardData, 5000);
        }
    });
    
    // Gestion avancée des filtres avec debounce
    let filterTimeout;
    $('#period-filter, #module-filter, #status-filter').on('change', function() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(applyAdvancedFilters, 300);
    });
    
    // Export PDF Avancé
    window.exportToPDF = function() {
        Swal.fire({
            title: 'Export PDF Avancé',
            html: `
                <div class="text-start">
                    <p>Génération du rapport PDF avec :</p>
                    <ul>
                        <li>📊 Graphiques interactifs</li>
                        <li>📈 Statistiques détaillées</li>
                        <li>🎯 KPIs temps réel</li>
                        <li>📋 Données filtrées</li>
                    </ul>
                </div>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Générer PDF',
            cancelButtonText: 'Annuler',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch('/dashboard/export-pdf', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        period: $('#period-filter').val(),
                        module: $('#module-filter').val(),
                        status: $('#status-filter').val(),
                        include_charts: true,
                        include_kpis: true
                    })
                })
                .then(response => {
                    if (!response.ok) throw new Error('Erreur réseau');
                    return response.blob();
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `dashboard-sigesc-${moment().format('YYYY-MM-DD-HHmm')}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    return true;
                })
                .catch(error => {
                    console.error('Erreur export PDF:', error);
                    Swal.showValidationMessage('Erreur lors de l\'export PDF');
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                toastr.success('📄 Rapport PDF généré avec succès!', 'Export Réussi');
            }
        });
    };
    
    // Export Excel Avancé
    window.exportToExcel = function() {
        const loadingToast = toastr.info('📊 Génération du rapport Excel...', 'Export en cours', {
            timeOut: 0,
            extendedTimeOut: 0
        });
        
        const data = {
            period: $('#period-filter').val(),
            module: $('#module-filter').val(),
            post: $('#post-filter').val(),
            include_details: true,
            include_charts_data: true,
            include_agents_data: true
        };
        
        fetch('/dashboard/export-excel', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) throw new Error('Erreur réseau');
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `dashboard-sigesc-${moment().format('YYYY-MM-DD-HHmm')}.xlsx`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            toastr.clear(loadingToast);
            toastr.success('📈 Rapport Excel téléchargé!', 'Export Réussi');
        })
        .catch(error => {
            console.error('Erreur export Excel:', error);
            toastr.clear(loadingToast);
            toastr.error('❌ Erreur lors de l\'export Excel', 'Erreur');
        });
    };
    
    // Recherche Intelligente
    let searchTimeout;
    $('#intelligent-search').on('input', function() {
        const query = $(this).val().trim();
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            $('#search-results').hide();
            return;
        }
        
        searchTimeout = setTimeout(() => {
            performIntelligentSearch(query);
        }, 300);
    });
    
    function performIntelligentSearch(query) {
        fetch('/dashboard/search', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ query: query })
        })
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data.results);
        })
        .catch(error => {
            console.error('Erreur recherche:', error);
        });
    }
    
    function displaySearchResults(results) {
        const resultsContainer = $('#search-results');
        resultsContainer.empty();
        
        if (results.length === 0) {
            resultsContainer.html('<div class="search-result-item text-muted">Aucun résultat trouvé</div>');
        } else {
            results.forEach(result => {
                const item = $(`
                    <div class="search-result-item" onclick="selectSearchResult('${result.type}', '${result.id}')">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <div class="avatar-initial bg-${result.color} rounded">
                                    <i class="mdi mdi-${result.icon} mdi-16px"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-0">${result.title}</h6>
                                <small class="text-muted">${result.subtitle}</small>
                            </div>
                        </div>
                    </div>
                `);
                resultsContainer.append(item);
            });
        }
        
        resultsContainer.show();
    }
    
    window.selectSearchResult = function(type, id) {
        $('#search-results').hide();
        // Rediriger vers le détail selon le type
        switch(type) {
            case 'citizen':
                window.location.href = `/citizens/${id}`;
                break;
            case 'card':
                window.location.href = `/consular-cards/${id}`;
                break;
            case 'visa':
                window.location.href = `/visas/${id}`;
                break;
            case 'civil_status':
                window.location.href = `/civil-status/${id}`;
                break;
            case 'legalization':
                window.location.href = `/legalizations/${id}`;
                break;
        }
    };
    
    window.clearSearch = function() {
        $('#intelligent-search').val('');
        $('#search-results').hide();
    };
    
    // Gestion des vues agents
    window.switchAgentView = function(view) {
        $('.agent-view').hide();
        $('.btn-group .btn').removeClass('active');
        
        $(`button[onclick="switchAgentView('${view}')"]`).addClass('active');
        $(`#agent${view.charAt(0).toUpperCase() + view.slice(1)}View`).show();
        
        if (view === 'performance') {
            initializeAgentPerformanceChart();
        } else if (view === 'workload') {
            initializeAgentWorkloadChart();
        }
    };
    
    // Filtres de tâches
    window.filterTasks = function(filter) {
        $('.btn-group .btn').removeClass('active');
        $(`button[onclick="filterTasks('${filter}')"]`).addClass('active');
        
        // Filtrer les tâches selon le critère
        $('.timeline-item').each(function() {
            const $item = $(this);
            let show = true;
            
            switch(filter) {
                case 'urgent':
                    show = $item.hasClass('urgent') || $item.find('.badge-danger').length > 0;
                    break;
                case 'today':
                    show = $item.find('.timeline-content').text().includes('Aujourd\'hui');
                    break;
                case 'pending':
                    show = $item.find('.badge-warning').length > 0;
                    break;
            }
            
            $item.toggle(show);
        });
    };
    
    // Insights IA
    window.showAIInsights = function() {
        Swal.fire({
            title: '🤖 Insights Intelligence Artificielle',
            html: `
                <div class="text-start">
                    <h6>📊 Analyse Prédictive</h6>
                    <ul class="list-unstyled mb-3">
                        <li>• Pic d'activité prévu: <strong>Mardi 15h-17h</strong></li>
                        <li>• Surcharge détectée: <strong>Service Visas</strong></li>
                        <li>• Optimisation suggérée: <strong>+2 agents</strong></li>
                    </ul>
                    
                    <h6>⚠️ Anomalies Détectées</h6>
                    <ul class="list-unstyled mb-3">
                        <li>• Délai inhabituel: <strong>Légalisations (+40%)</strong></li>
                        <li>• Pattern suspect: <strong>3 demandes similaires</strong></li>
                        <li>• Document manquant: <strong>CC-2025-AMB-0123</strong></li>
                    </ul>
                    
                    <h6>💡 Recommandations</h6>
                    <ul class="list-unstyled">
                        <li>• Réassigner 5 dossiers vers Agent Martin</li>
                        <li>• Programmer rappel renouvellement (12 citoyens)</li>
                        <li>• Optimiser workflow État Civil</li>
                    </ul>
                </div>
            `,
            icon: 'info',
            width: 600,
            confirmButtonText: 'Appliquer Recommandations',
            showCancelButton: true,
            cancelButtonText: 'Fermer'
        }).then((result) => {
            if (result.isConfirmed) {
                toastr.success('🤖 Recommandations IA appliquées!', 'IA Activée');
                // Appliquer les recommandations IA
                applyAIRecommendations();
            }
        });
    };
    
    function applyAIRecommendations() {
        // Simuler l'application des recommandations IA
        setTimeout(() => {
            toastr.info('🔄 Réassignation des dossiers...', 'IA en cours');
        }, 1000);
        
        setTimeout(() => {
            toastr.info('📅 Programmation des rappels...', 'IA en cours');
        }, 2000);
        
        setTimeout(() => {
            toastr.success('✅ Optimisations appliquées!', 'IA Terminée');
            refreshDashboardData();
        }, 3000);
    }
    
    // Graphique de performance temps réel
    const performanceOptions = {
        chart: {
            type: 'line',
            height: 200,
            animations: {
                enabled: true,
                easing: 'linear',
                dynamicAnimation: {
                    speed: 1000
                }
            },
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        colors: [chartColors.info],
        series: [{
            name: 'Performance',
            data: generateTimeSeriesData()
        }],
        xaxis: {
            type: 'datetime',
            range: 300000 // 5 minutes
        },
        yaxis: {
            max: 100,
            min: 0
        },
        legend: { show: false }
    };
    
    // Fonction pour générer des données de série temporelle
    function generateTimeSeriesData() {
        const data = [];
        const now = new Date().getTime();
        
        for (let i = 30; i >= 0; i--) {
            data.push({
                x: now - (i * 10000), // Points toutes les 10 secondes
                y: Math.floor(Math.random() * (100 - 60 + 1)) + 60 // Performance entre 60-100%
            });
        }
        
        return data;
    }
    charts.performance = new ApexCharts(document.querySelector('#performanceChart'), performanceOptions);
    charts.performance.render();

    // Graphique heatmap des activités
    const heatmapOptions = {
        series: generateHeatmapData(),
        chart: {
            type: 'heatmap',
            height: 250
        },
        colors: [chartColors.primary],
        title: {
            text: 'Activité par Heure et Jour'
        },
        xaxis: {
            categories: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']
        },
        yaxis: {
            categories: ['8h', '10h', '12h', '14h', '16h', '18h']
        }
    };
    charts.heatmap = new ApexCharts(document.querySelector('#heatmapChart'), heatmapOptions);
    charts.heatmap.render();
}

// Animations KPI avancées
function initializeKPIAnimations() {
    const kpiElements = document.querySelectorAll('.kpi-value');
    kpiElements.forEach(element => {
        const targetValue = parseInt(element.textContent.replace(/[^0-9]/g, ''));
        animateCounter(element, 0, targetValue, 2000);
    });
}

// Animation de compteur avancée
function animateCounter(element, start, end, duration) {
    const startTime = performance.now();
    const range = end - start;
    
    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        const currentValue = Math.floor(start + (range * easeOutQuart));
        
        element.textContent = new Intl.NumberFormat('fr-FR').format(currentValue);
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        }
    }
    
    requestAnimationFrame(updateCounter);
}

// Interactions avancées
function setupAdvancedInteractions() {
    // Hover effects sur les cartes
    document.querySelectorAll('.dashboard-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('animate__animated', 'animate__pulse');
        });
        
        card.addEventListener('mouseleave', function() {
            this.classList.remove('animate__animated', 'animate__pulse');
        });
    });
    
    // Click effects
    document.querySelectorAll('.kpi-card').forEach(card => {
        card.addEventListener('click', function() {
            this.classList.add('animate__animated', 'animate__heartBeat');
            setTimeout(() => {
                this.classList.remove('animate__animated', 'animate__heartBeat');
            }, 1000);
        });
    });
}

// Anneaux de progression
function initializeProgressRings() {
    const rings = document.querySelectorAll('.progress-ring-circle');
    rings.forEach(ring => {
        const radius = ring.r.baseVal.value;
        const circumference = radius * 2 * Math.PI;
        const percent = ring.dataset.percent || 0;
        
        ring.style.strokeDasharray = `${circumference} ${circumference}`;
        ring.style.strokeDashoffset = circumference;
        
        const offset = circumference - percent / 100 * circumference;
        ring.style.strokeDashoffset = offset;
    });
}

// Mises à jour temps réel
function setupRealTimeUpdates() {
    realTimeInterval = setInterval(() => {
        updateRealTimeData();
        updateNotifications();
        updatePerformanceChart();
    }, 5000);
}

// Mise à jour des données temps réel
function updateRealTimeData() {
    // Simuler des mises à jour de données
    const elements = document.querySelectorAll('.real-time-value');
    elements.forEach(element => {
        const currentValue = parseInt(element.textContent.replace(/[^0-9]/g, ''));
        const variation = Math.floor(Math.random() * 10) - 5;
        const newValue = Math.max(0, currentValue + variation);
        
        if (newValue !== currentValue) {
            element.textContent = new Intl.NumberFormat('fr-FR').format(newValue);
            element.classList.add('animate__animated', 'animate__flash');
            setTimeout(() => {
                element.classList.remove('animate__animated', 'animate__flash');
            }, 1000);
        }
    });
}

// Mise à jour du graphique de performance
function updatePerformanceChart() {
    if (charts.performance) {
        const newData = generateRealTimeData();
        charts.performance.updateSeries([{
            data: newData
        }]);
    }
}

// Génération de données temps réel
function generateRealTimeData() {
    const data = [];
    const now = new Date().getTime();
    
    for (let i = 299; i >= 0; i--) {
        data.push({
            x: now - i * 1000,
            y: Math.floor(Math.random() * 100)
        });
    }
    
    return data;
}

// Génération de données heatmap
function generateHeatmapData() {
    const series = [];
    const hours = ['8h', '10h', '12h', '14h', '16h', '18h'];
    
    hours.forEach(hour => {
        const data = [];
        for (let i = 0; i < 7; i++) {
            data.push({
                x: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'][i],
                y: Math.floor(Math.random() * 100)
            });
        }
        series.push({
            name: hour,
            data: data
        });
    });
    
    return series;
}

// Système de notifications avancé
function setupNotifications() {
    // Notifications toast
    toastr.options = {
        closeButton: true,
        debug: false,
        newestOnTop: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        preventDuplicates: false,
        onclick: null,
        showDuration: '300',
        hideDuration: '1000',
        timeOut: '5000',
        extendedTimeOut: '1000',
        showEasing: 'swing',
        hideEasing: 'linear',
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut'
    };
}

// Mise à jour des notifications
function updateNotifications() {
    if (Math.random() > 0.95) { // 5% de chance
        notificationCount++;
        const notifications = [
            { type: 'success', message: 'Nouvelle demande de carte consulaire approuvée' },
            { type: 'info', message: 'Mise à jour des statistiques disponible' },
            { type: 'warning', message: 'File d\'attente d\'impression en cours' },
            { type: 'error', message: 'Erreur de connexion temporaire' }
        ];
        
        const notification = notifications[Math.floor(Math.random() * notifications.length)];
        toastr[notification.type](notification.message);
        
        // Mettre à jour le badge de notification
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            badge.textContent = notificationCount;
            badge.classList.add('animate__animated', 'animate__bounce');
            setTimeout(() => {
                badge.classList.remove('animate__animated', 'animate__bounce');
            }, 1000);
        }
    }
}

// Filtres avancés
function initializeFilters() {
    // Initialiser Select2
    $('.filter-select').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });
    
    // Initialiser Flatpickr
    $('.date-picker').flatpickr({
        mode: 'range',
        dateFormat: 'Y-m-d',
        locale: 'fr'
    });
}

// Fonctions d'export avancées
function setupExportFunctions() {
    window.exportToPDF = function() {
        Swal.fire({
            title: 'Export en cours...',
            text: 'Génération du rapport PDF',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        setTimeout(() => {
            window.open(`{{ route('dashboard') }}?export=pdf`, '_blank');
            Swal.close();
            toastr.success('Rapport PDF généré avec succès');
        }, 2000);
    };
    
    window.exportToExcel = function() {
        toastr.info('Export Excel en cours...');
        window.open(`{{ route('dashboard') }}?export=excel`, '_blank');
    };
    
    window.exportChartImage = function(chartId) {
        if (charts[chartId]) {
            charts[chartId].dataURI().then(({imgURI}) => {
                const link = document.createElement('a');
                link.href = imgURI;
                link.download = `sigesc-${chartId}-chart.png`;
                link.click();
                toastr.success('Graphique exporté');
            });
        }
    };
}

// Widget météo
function initializeWeatherWidget() {
    // Simuler des données météo
    const weatherData = {
        temperature: Math.floor(Math.random() * 30) + 10,
        condition: ['Ensoleillé', 'Nuageux', 'Pluvieux'][Math.floor(Math.random() * 3)],
        humidity: Math.floor(Math.random() * 50) + 30
    };
    
    const weatherElement = document.querySelector('.weather-info');
    if (weatherElement) {
        weatherElement.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="mdi mdi-weather-sunny mdi-24px me-2"></i>
                <div>
                    <div class="fw-bold">${weatherData.temperature}°C</div>
                    <small>${weatherData.condition}</small>
                </div>
            </div>
        `;
    }
}

// Monitoring des performances
function startPerformanceMonitoring() {
    setInterval(() => {
        const performance = {
            memory: (performance.memory?.usedJSHeapSize / 1048576).toFixed(2) || 'N/A',
            timing: performance.timing.loadEventEnd - performance.timing.navigationStart
        };
        
        console.log('Dashboard Performance:', performance);
    }, 30000);
}

// Fonctions utilitaires
function refreshDashboard() {
    Swal.fire({
        title: 'Actualisation...',
        text: 'Mise à jour des données',
        timer: 1500,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        location.reload();
    });
}

function showFullScreen() {
    if (document.documentElement.requestFullscreen) {
        document.documentElement.requestFullscreen();
    }
}

// Nettoyage à la fermeture
window.addEventListener('beforeunload', function() {
    if (realTimeInterval) {
        clearInterval(realTimeInterval);
    }
});
</script>
@endsection

@section('content')
<div class="row gy-6">
  <!-- Barre de Recherche Intelligente & Filtres -->
  <div class="col-12">
    <div class="card dashboard-card mb-4">
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <!-- Recherche Intelligente -->
          <div class="col-md-4">
            <label class="form-label">🔍 Recherche Intelligente</label>
            <div class="search-container">
              <div class="input-group">
                <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
                <input type="text" class="form-control" id="intelligent-search" 
                       placeholder="Rechercher citoyen, dossier, numéro..." 
                       autocomplete="off">
                <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                  <i class="mdi mdi-close"></i>
                </button>
              </div>
              <div id="search-results" class="search-results" style="display: none;"></div>
            </div>
          </div>
          
          <!-- Filtres Avancés -->
          <div class="col-md-2">
            <label class="form-label">Période</label>
            <select class="form-select" id="period-filter">
              <option value="7">7 jours</option>
              <option value="30" selected>30 jours</option>
              <option value="90">90 jours</option>
              <option value="365">1 an</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Module</label>
            <select class="form-select" id="module-filter">
              <option value="">Tous</option>
              <option value="cards">Cartes</option>
              <option value="visas">Visas</option>
              <option value="civil_status">État Civil</option>
              <option value="legalization">Légalisation</option>
              <option value="certificates">Certificats</option>
              <option value="appointments">RDV</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Poste</label>
            <select class="form-select" id="post-filter">
              <option value="">Tous postes</option>
              <option value="paris">Paris</option>
              <option value="newyork">New York</option>
              <option value="madrid">Madrid</option>
              <option value="london">Londres</option>
            </select>
          </div>
          <div class="col-md-2">
            <div class="d-grid gap-2">
              <button class="btn btn-primary" onclick="applyAdvancedFilters()">
                <i class="mdi mdi-filter mdi-16px me-1"></i>Filtrer
              </button>
              <button class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                <i class="mdi mdi-refresh mdi-16px me-1"></i>Reset
              </button>
            </div>
          </div>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="javascript:exportToPDF()"><i class="mdi mdi-file-pdf me-2"></i>PDF</a></li>
            <li><a class="dropdown-item" href="javascript:exportToExcel()"><i class="mdi mdi-file-excel me-2"></i>Excel</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row gy-6">
  <!-- Carte de Bienvenue Avancée -->
  <div class="col-md-12 col-lg-4">
    <div class="card dashboard-card" style="background: linear-gradient(135deg, #696cff 0%, #5a67d8 100%); color: white;">
      <div class="card-body position-relative">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h4 class="card-title mb-1 text-white">SIGESC Dashboard 🚀</h4>
            <p class="pb-0 text-white-50">Système Intégré de Gestion Consulaire</p>
          </div>
          <div class="position-relative">
            <i class="mdi mdi-bell-outline mdi-24px text-white"></i>
            <span class="notification-badge">0</span>
          </div>
        </div>
        <div class="d-flex align-items-center mb-3">
          <div class="me-3">
            <h3 class="mb-0 text-white kpi-value">{{ number_format($stats['total_requests'] ?? 0) }}</h3>
            <small class="text-white-50">Total Demandes</small>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center">
              <span class="badge bg-success me-2">{{ ($stats['growth_percentage'] ?? 0) }}%</span>
              <small class="text-white-50">Croissance mensuelle</small>
            </div>
          </div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="d-flex align-items-center">
              <i class="mdi mdi-trending-up mdi-20px text-success me-2"></i>
              <div>
                <div class="text-white fw-bold real-time-value">{{ $stats['approved_requests'] ?? 0 }}</div>
                <small class="text-white-50">Approuvés</small>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="d-flex align-items-center">
              <i class="mdi mdi-clock-outline mdi-20px text-warning me-2"></i>
              <div>
                <div class="text-white fw-bold real-time-value">{{ $stats['pending_requests'] ?? 0 }}</div>
                <small class="text-white-50">En attente</small>
              </div>
            </div>
          </div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('consular-cards.index') }}" class="btn btn-light btn-sm flex-grow-1">Services</a>
          <button class="btn btn-outline-light btn-sm" onclick="showFullScreen()"><i class="mdi mdi-fullscreen"></i></button>
        </div>
        <img src="{{asset('assets/img/icons/misc/triangle-light.png')}}" class="position-absolute bottom-0 end-0 opacity-25" width="120" alt="background">
      </div>
    </div>
  </div>
  <!--/ Carte de Bienvenue Avancée -->

  <!-- KPIs Temps Réel Avancés -->
  <div class="col-lg-8">
    <div class="card dashboard-card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title m-0 me-2">KPIs Temps Réel <span class="real-time-indicator">LIVE</span></h5>
            <small class="text-muted">Mise à jour automatique toutes les 5 secondes</small>
          </div>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="kpiDropdown" data-bs-toggle="dropdown">
              <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:refreshDashboard();"><i class="mdi mdi-refresh me-2"></i>Actualiser</a>
              <a class="dropdown-item" href="javascript:exportToPDF();"><i class="mdi mdi-file-pdf me-2"></i>Export PDF</a>
              <a class="dropdown-item" href="javascript:exportToExcel();"><i class="mdi mdi-file-excel me-2"></i>Export Excel</a>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-3 col-6">
            <div class="kpi-card p-3 text-center" style="background: linear-gradient(135deg, #696cff 0%, #5a67d8 100%);">
              <div class="avatar avatar-lg mx-auto mb-2">
                <div class="avatar-initial bg-white text-primary rounded">
                  <i class="mdi mdi-card-account-details mdi-36px"></i>
                </div>
              </div>
              <h4 class="mb-1 text-white kpi-value">{{ number_format($stats['cards']['total'] ?? 0) }}</h4>
              <p class="mb-2 text-white-50">Cartes Consulaires</p>
              <div class="d-flex justify-content-between text-white-50 small">
                <span>Approuvées: {{ $stats['cards']['approved'] ?? 0 }}</span>
                <span class="badge bg-success">+{{ $stats['cards']['current_month'] ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="kpi-card p-3 text-center" style="background: linear-gradient(135deg, #71dd37 0%, #38a169 100%);">
              <div class="avatar avatar-lg mx-auto mb-2">
                <div class="avatar-initial bg-white text-success rounded">
                  <i class="mdi mdi-passport mdi-36px"></i>
                </div>
              </div>
              <h4 class="mb-1 text-white kpi-value">{{ number_format($stats['visas']['total'] ?? 0) }}</h4>
              <p class="mb-2 text-white-50">Visas</p>
              <div class="d-flex justify-content-between text-white-50 small">
                <span>Émis: {{ $stats['visas']['approved'] ?? 0 }}</span>
                <span class="badge bg-info">+{{ $stats['visas']['current_month'] ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="kpi-card p-3 text-center" style="background: linear-gradient(135deg, #ffab00 0%, #ed8936 100%);">
              <div class="avatar avatar-lg mx-auto mb-2">
                <div class="avatar-initial bg-white text-warning rounded">
                  <i class="mdi mdi-file-document mdi-36px"></i>
                </div>
              </div>
              <h4 class="mb-1 text-white kpi-value">{{ number_format($stats['civil_status']['total'] ?? 0) }}</h4>
              <p class="mb-2 text-white-50">État Civil</p>
              <div class="d-flex justify-content-between text-white-50 small">
                <span>Complétés: {{ $stats['civil_status']['approved'] ?? 0 }}</span>
                <span class="badge bg-primary">+{{ $stats['civil_status']['current_month'] ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="kpi-card p-3 text-center" style="background: linear-gradient(135deg, #03c3ec 0%, #0bc5ea 100%);">
              <div class="avatar avatar-lg mx-auto mb-2">
                <div class="avatar-initial bg-white text-info rounded">
                  <i class="mdi mdi-stamp mdi-36px"></i>
                </div>
              </div>
              <h4 class="mb-1 text-white kpi-value">{{ number_format($stats['legalization']['total'] ?? 0) }}</h4>
              <p class="mb-2 text-white-50">Légalisation</p>
              <div class="d-flex justify-content-between text-white-50 small">
                <span>Légalisés: {{ $stats['legalization']['approved'] ?? 0 }}</span>
                <span class="badge bg-warning">+{{ $stats['legalization']['current_month'] ?? 0 }}</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Métriques Avancées -->
        <div class="row g-3 mt-3">
          <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-light rounded">
              <div class="avatar me-3">
                <div class="avatar-initial bg-success rounded">
                  <i class="mdi mdi-currency-eur mdi-24px"></i>
                </div>
              </div>
              <div>
                <h6 class="mb-0">Revenus Totaux</h6>
                <h4 class="mb-0 text-success">{{ number_format($stats['total_revenue'] ?? 0) }}€</h4>
                <small class="text-muted">Ce mois</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-light rounded">
              <div class="avatar me-3">
                <div class="avatar-initial bg-info rounded">
                  <i class="mdi mdi-account-group mdi-24px"></i>
                </div>
              </div>
              <div>
                <h6 class="mb-0">Citoyens Enregistrés</h6>
                <h4 class="mb-0 text-info">{{ number_format($stats['total_citizens'] ?? 0) }}</h4>
                <small class="text-muted">Total</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-light rounded">
              <div class="avatar me-3">
                <div class="avatar-initial bg-warning rounded">
                  <i class="mdi mdi-printer mdi-24px"></i>
                </div>
              </div>
              <div>
                <h6 class="mb-0">File d'Impression</h6>
                <h4 class="mb-0 text-warning">{{ number_format($stats['print_queue'] ?? 0) }}</h4>
                <small class="text-muted">En attente</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ KPIs Temps Réel Avancés -->

  <!-- Graphiques Analytics Avancés -->
  <div class="col-xl-8 col-md-6">
    <div class="card dashboard-card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title m-0">Analytics Avancés <span class="badge bg-primary ms-2">Temps Réel</span></h5>
            <small class="text-muted">Évolution des services consulaires sur 12 mois</small>
          </div>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-sm btn-outline-primary active" onclick="switchChart('evolution')">Évolution</button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchChart('performance')">Performance</button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchChart('heatmap')">Heatmap</button>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Évolution Mensuelle -->

  <!-- Widgets Avancés -->
  <div class="col-xl-4 col-md-6">
    <div class="card dashboard-card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0">Widgets Temps Réel</h5>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
              <i class="mdi mdi-cog mdi-20px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="javascript:toggleWidget('weather');">Météo</a>
              <a class="dropdown-item" href="javascript:toggleWidget('notifications');">Notifications</a>
              <a class="dropdown-item" href="javascript:toggleWidget('performance');">Performance</a>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body">
        <!-- Widget Météo Simulation -->
        <div id="weatherWidget" class="widget-item mb-4">
          <div class="d-flex align-items-center justify-content-between p-3 bg-gradient-primary rounded">
            <div class="text-white">
              <h6 class="mb-1">Paris, France</h6>
              <div class="d-flex align-items-center">
                <i class="mdi mdi-weather-sunny mdi-24px me-2"></i>
                <span class="h4 mb-0">22°C</span>
              </div>
              <small class="opacity-75">Ensoleillé</small>
            </div>
            <div class="text-white text-end">
              <div class="small">Humidité: 65%</div>
              <div class="small">Vent: 12 km/h</div>
            </div>
          </div>
        </div>
        
        <!-- Widget Notifications Temps Réel -->
        <div id="notificationsWidget" class="widget-item mb-4">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="mb-0">Notifications <span class="badge bg-danger">{{ $stats['notifications_count'] ?? 3 }}</span></h6>
            <button class="btn btn-sm btn-outline-primary" onclick="markAllAsRead();">Tout marquer lu</button>
          </div>
          <div class="notification-list">
            <div class="notification-item d-flex align-items-start mb-3">
              <div class="avatar avatar-sm me-3">
                <div class="avatar-initial bg-warning rounded">
                  <i class="mdi mdi-alert mdi-16px"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-1">Demande urgente</h6>
                <p class="mb-1 small text-muted">Visa d'affaires en attente de validation</p>
                <small class="text-muted">Il y a 5 minutes</small>
              </div>
            </div>
            <div class="notification-item d-flex align-items-start mb-3">
              <div class="avatar avatar-sm me-3">
                <div class="avatar-initial bg-success rounded">
                  <i class="mdi mdi-check mdi-16px"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-1">Carte approuvée</h6>
                <p class="mb-1 small text-muted">Carte consulaire CC-2025-AMB-0045 prête</p>
                <small class="text-muted">Il y a 12 minutes</small>
              </div>
            </div>
            <div class="notification-item d-flex align-items-start">
              <div class="avatar avatar-sm me-3">
                <div class="avatar-initial bg-info rounded">
                  <i class="mdi mdi-information mdi-16px"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-1">Mise à jour système</h6>
                <p class="mb-1 small text-muted">SIGESC v2.1.0 disponible</p>
                <small class="text-muted">Il y a 1 heure</small>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Widget Performance Système -->
        <div id="performanceWidget" class="widget-item">
          <h6 class="mb-3">Performance Système</h6>
          <div class="performance-metrics">
            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
              <span class="small">CPU</span>
              <div class="d-flex align-items-center">
                <div class="progress me-2" style="width: 100px; height: 6px;">
                  <div class="progress-bar bg-success" style="width: 45%"></div>
                </div>
                <span class="small text-muted">45%</span>
              </div>
            </div>
            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
              <span class="small">Mémoire</span>
              <div class="d-flex align-items-center">
                <div class="progress me-2" style="width: 100px; height: 6px;">
                  <div class="progress-bar bg-warning" style="width: 68%"></div>
                </div>
                <span class="small text-muted">68%</span>
              </div>
            </div>
            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
              <span class="small">Stockage</span>
              <div class="d-flex align-items-center">
                <div class="progress me-2" style="width: 100px; height: 6px;">
                  <div class="progress-bar bg-info" style="width: 32%"></div>
                </div>
                <span class="small text-muted">32%</span>
              </div>
            </div>
            <div class="metric-item d-flex justify-content-between align-items-center">
              <span class="small">Réseau</span>
              <div class="d-flex align-items-center">
                <div class="progress me-2" style="width: 100px; height: 6px;">
                  <div class="progress-bar bg-primary" style="width: 23%"></div>
                </div>
                <span class="small text-muted">23%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Distribution par Module -->

  <!-- Suivi Agents & Services -->
  <div class="col-xl-8">
    <div class="card dashboard-card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0">👥 Suivi Agents & Services</h5>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-sm btn-outline-primary active" onclick="switchAgentView('status')">Statut</button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchAgentView('performance')">Performance</button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchAgentView('workload')">Charge</button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <!-- Vue Statut Agents -->
        <div id="agentStatusView" class="agent-view">
          <div class="row g-3 mb-4">
            <div class="col-md-3">
              <div class="d-flex align-items-center p-3 bg-success-subtle rounded">
                <div class="avatar me-3">
                  <div class="avatar-initial bg-success rounded">
                    <i class="mdi mdi-account-check mdi-24px"></i>
                  </div>
                </div>
                <div>
                  <h6 class="mb-0 text-success">Agents Connectés</h6>
                  <h4 class="mb-0">{{ $stats['agents_online'] ?? 12 }}</h4>
                  <small class="text-muted">sur {{ $stats['total_agents'] ?? 18 }}</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="d-flex align-items-center p-3 bg-warning-subtle rounded">
                <div class="avatar me-3">
                  <div class="avatar-initial bg-warning rounded">
                    <i class="mdi mdi-account-clock mdi-24px"></i>
                  </div>
                </div>
                <div>
                  <h6 class="mb-0 text-warning">Agents Occupés</h6>
                  <h4 class="mb-0">{{ $stats['agents_busy'] ?? 8 }}</h4>
                  <small class="text-muted">charge élevée</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="d-flex align-items-center p-3 bg-info-subtle rounded">
                <div class="avatar me-3">
                  <div class="avatar-initial bg-info rounded">
                    <i class="mdi mdi-clock-outline mdi-24px"></i>
                  </div>
                </div>
                <div>
                  <h6 class="mb-0 text-info">Temps Moyen</h6>
                  <h4 class="mb-0">{{ $stats['avg_processing_time'] ?? '2.3h' }}</h4>
                  <small class="text-muted">par dossier</small>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="d-flex align-items-center p-3 bg-primary-subtle rounded">
                <div class="avatar me-3">
                  <div class="avatar-initial bg-primary rounded">
                    <i class="mdi mdi-chart-line mdi-24px"></i>
                  </div>
                </div>
                <div>
                  <h6 class="mb-0 text-primary">Productivité</h6>
                  <h4 class="mb-0">{{ $stats['productivity_score'] ?? 87 }}%</h4>
                  <small class="text-muted">ce mois</small>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Liste des Agents -->
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Agent</th>
                  <th>Statut</th>
                  <th>Département</th>
                  <th>Dossiers Traités</th>
                  <th>Performance</th>
                  <th>Dernière Activité</th>
                </tr>
              </thead>
              <tbody>
                @foreach($stats['agents_list'] ?? [] as $agent)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2">
                        <div class="avatar-initial bg-{{ $agent['status_color'] ?? 'primary' }} rounded">
                          {{ substr($agent['name'] ?? 'A', 0, 1) }}
                        </div>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $agent['name'] ?? 'Agent' }}</h6>
                        <small class="text-muted">{{ $agent['role'] ?? 'Employee' }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-{{ $agent['status_color'] ?? 'success' }}">{{ $agent['status'] ?? 'En ligne' }}</span>
                  </td>
                  <td>{{ $agent['department'] ?? 'Cartes Consulaires' }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <span class="me-2">{{ $agent['processed_today'] ?? 0 }}</span>
                      <div class="progress" style="width: 60px; height: 4px;">
                        <div class="progress-bar bg-primary" style="width: {{ $agent['progress'] ?? 0 }}%"></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <span class="me-2">{{ $agent['performance'] ?? 85 }}%</span>
                      <i class="mdi mdi-trending-{{ ($agent['performance'] ?? 85) >= 80 ? 'up text-success' : 'down text-danger' }} mdi-16px"></i>
                    </div>
                  </td>
                  <td>
                    <small class="text-muted">{{ $agent['last_activity'] ?? 'Il y a 5 min' }}</small>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Vue Performance (cachée par défaut) -->
        <div id="agentPerformanceView" class="agent-view" style="display: none;">
          <div id="agentPerformanceChart"></div>
        </div>
        
        <!-- Vue Charge de Travail (cachée par défaut) -->
        <div id="agentWorkloadView" class="agent-view" style="display: none;">
          <div id="agentWorkloadChart"></div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Suivi Agents & Services -->
  
  <!-- Tâches Urgentes Timeline -->
  <div class="col-xl-4">
    <div class="card dashboard-card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0">⏰ Tâches Urgentes</h5>
          <span class="badge bg-danger">{{ $stats['urgent_tasks_count'] ?? 8 }}</span>
        </div>
      </div>
      <div class="card-body">
        <!-- Filtres Rapides -->
        <div class="btn-group w-100 mb-3" role="group">
          <button type="button" class="btn btn-sm btn-outline-danger active" onclick="filterTasks('urgent')">Urgent</button>
          <button type="button" class="btn btn-sm btn-outline-warning" onclick="filterTasks('today')">Aujourd'hui</button>
          <button type="button" class="btn btn-sm btn-outline-info" onclick="filterTasks('pending')">En attente</button>
        </div>
        
        <!-- Timeline des Tâches -->
        <div class="timeline-container">
          @foreach($stats['urgent_tasks'] ?? [] as $task)
          <div class="timeline-item {{ $task['priority'] ?? 'normal' }}">
            <div class="timeline-marker bg-{{ $task['color'] ?? 'danger' }}"></div>
            <div class="timeline-content">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <h6 class="mb-0">{{ $task['title'] ?? 'Tâche urgente' }}</h6>
                <span class="badge bg-{{ $task['color'] ?? 'danger' }}">{{ $task['priority'] ?? 'Urgent' }}</span>
              </div>
              <p class="mb-1 small text-muted">{{ $task['description'] ?? 'Description de la tâche' }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                  <i class="mdi mdi-account mdi-12px me-1"></i>{{ $task['assigned_to'] ?? 'Non assigné' }}
                </small>
                <small class="text-muted">{{ $task['due_date'] ?? 'Aujourd\'hui' }}</small>
              </div>
              @if($task['ai_suggested'] ?? false)
              <div class="mt-1">
                <span class="badge bg-primary"><i class="mdi mdi-robot mdi-12px me-1"></i>IA</span>
              </div>
              @endif
            </div>
          </div>
          @endforeach
        </div>
        
        <!-- Actions Rapides -->
        <div class="d-grid gap-2 mt-3">
          <button class="btn btn-sm btn-primary" onclick="showTaskManager()">Gestionnaire de tâches</button>
          <button class="btn btn-sm btn-outline-primary" onclick="assignAITasks()">Assignation IA</button>
        </div>
      </div>
    </div>
  </div>
  <!--/ Tâches Urgentes Timeline -->

  <!-- Activités Récentes -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Activités Récentes</h5>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
      </div>
      <div class="card-body">
        @if(!empty($recent_activities))
          <div class="list-group list-group-flush">
            @foreach($recent_activities as $activity)
            <div class="list-group-item d-flex align-items-center px-0">
              <div class="avatar avatar-sm me-3">
                <div class="avatar-initial bg-{{ $activity['color'] ?? 'primary' }} rounded-circle">
                  <i class="mdi mdi-{{ $activity['icon'] ?? 'information' }} mdi-20px"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0">{{ $activity['description'] ?? 'Activité' }}</h6>
                <small class="text-muted">{{ $activity['time'] ?? 'Il y a quelques minutes' }}</small>
              </div>
              <span class="badge bg-{{ $activity['color'] ?? 'primary' }}">{{ $activity['module'] ?? 'SIGESC' }}</span>
            </div>
            @endforeach
          </div>
        @else
          <div class="text-center py-4">
            <i class="mdi mdi-information-outline mdi-48px text-muted mb-3"></i>
            <p class="text-muted">Aucune activité récente</p>
          </div>
        @endif
      </div>
    </div>
  </div>
  <!--/ Activités Récentes -->
</div>
</div>
@endsection
