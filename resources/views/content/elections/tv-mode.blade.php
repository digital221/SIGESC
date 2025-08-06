<!DOCTYPE html>
<html lang="fr" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets') }}/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>{{ $scrutin->title }} - Mode TV | SIGESC</title>
  <meta name="description" content="Résultats en temps réel - {{ $scrutin->title }}" />
  <meta name="keywords" content="élections, résultats, temps réel, SIGESC" />
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/materialdesignicons.css') }}" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />

  <!-- Custom TV Mode CSS -->
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow: hidden;
      font-family: 'Inter', sans-serif;
    }
    
    .tv-container {
      height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 20px;
      box-sizing: border-box;
    }
    
    .tv-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 20px 30px;
      margin-bottom: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .tv-content {
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      height: calc(100vh - 140px);
    }
    
    .tv-panel {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    
    .tv-panel.full-width {
      grid-column: 1 / -1;
    }
    
    .candidat-card {
      display: flex;
      align-items: center;
      padding: 15px;
      margin-bottom: 15px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 15px;
      border-left: 5px solid;
      transition: all 0.3s ease;
      animation: slideInRight 0.5s ease;
    }
    
    .candidat-card:hover {
      transform: translateX(5px);
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .candidat-photo {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
      border: 3px solid #fff;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    
    .candidat-info {
      flex: 1;
    }
    
    .candidat-nom {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 5px;
      color: #2c3e50;
    }
    
    .candidat-parti {
      font-size: 14px;
      color: #7f8c8d;
      margin-bottom: 8px;
    }
    
    .candidat-votes {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .vote-count {
      font-size: 20px;
      font-weight: 700;
      color: #2c3e50;
    }
    
    .vote-percentage {
      font-size: 16px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      background: rgba(52, 152, 219, 0.1);
      color: #3498db;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 25px;
    }
    
    .stat-card {
      text-align: center;
      padding: 20px;
      background: linear-gradient(135deg, #3498db, #2980b9);
      border-radius: 15px;
      color: white;
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }
    
    .stat-value {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 5px;
    }
    
    .stat-label {
      font-size: 14px;
      opacity: 0.9;
    }
    
    .chart-container {
      height: 300px;
      margin-top: 20px;
    }
    
    .zone-result {
      margin-bottom: 20px;
      padding: 15px;
      background: rgba(236, 240, 241, 0.5);
      border-radius: 10px;
    }
    
    .zone-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #2c3e50;
    }
    
    .zone-candidat {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 0;
      border-bottom: 1px solid rgba(189, 195, 199, 0.3);
    }
    
    .zone-candidat:last-child {
      border-bottom: none;
    }
    
    .live-indicator {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #e74c3c;
      font-weight: 600;
    }
    
    .live-dot {
      width: 8px;
      height: 8px;
      background: #e74c3c;
      border-radius: 50%;
      animation: pulse 1.5s infinite;
    }
    
    @keyframes pulse {
      0% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.5; transform: scale(1.2); }
      100% { opacity: 1; transform: scale(1); }
    }
    
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    .auto-refresh {
      position: fixed;
      top: 20px;
      right: 20px;
      background: rgba(46, 204, 113, 0.9);
      color: white;
      padding: 10px 15px;
      border-radius: 25px;
      font-size: 12px;
      font-weight: 600;
      z-index: 1000;
    }
    
    .title-animation {
      background: linear-gradient(45deg, #3498db, #9b59b6, #e74c3c, #f39c12);
      background-size: 400% 400%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: gradient 3s ease infinite;
    }
    
    @keyframes gradient {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>

<body>
  <!-- Auto-refresh indicator -->
  <div class="auto-refresh">
    <i class="mdi mdi-refresh"></i> Mise à jour automatique
  </div>

  <div class="tv-container">
    <!-- Header -->
    <div class="tv-header">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h1 class="mb-2 title-animation">{{ $scrutin->title }}</h1>
          <div class="d-flex align-items-center gap-3">
            <span class="live-indicator">
              <span class="live-dot"></span>
              RÉSULTATS EN TEMPS RÉEL
            </span>
            <span class="text-muted">
              <i class="mdi mdi-calendar"></i>
              {{ $scrutin->election_date->format('d/m/Y') }}
            </span>
            <span class="text-muted">
              <i class="mdi mdi-clock"></i>
              Dernière MAJ: {{ $derniere_maj->format('H:i:s') }}
            </span>
          </div>
        </div>
        <div class="col-md-4 text-end">
          <img src="{{ asset('assets/img/logo-sigesc.png') }}" alt="SIGESC" height="60" class="me-3">
          <img src="{{ asset('assets/img/logo-senegal.png') }}" alt="République du Sénégal" height="60">
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="tv-content">
      <!-- Statistiques générales -->
      <div class="tv-panel">
        <h3 class="mb-4">
          <i class="mdi mdi-chart-line text-primary"></i>
          Statistiques Générales
        </h3>
        
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['total_electeurs']) }}</div>
            <div class="stat-label">Électeurs inscrits</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['total_votes']) }}</div>
            <div class="stat-label">Votes exprimés</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['taux_participation'], 1) }}%</div>
            <div class="stat-label">Taux de participation</div>
          </div>
          <div class="stat-card">
            <div class="stat-value">{{ $stats['bureaux_fermes'] }}/{{ $stats['bureaux_total'] }}</div>
            <div class="stat-label">Bureaux fermés</div>
          </div>
        </div>

        <!-- Graphique en secteurs -->
        <div class="chart-container">
          <div id="pieChart"></div>
        </div>
      </div>

      <!-- Résultats par candidat -->
      <div class="tv-panel">
        <h3 class="mb-4">
          <i class="mdi mdi-account-group text-success"></i>
          Résultats par Candidat
        </h3>
        
        <div class="candidats-list">
          @foreach($resultats as $index => $candidat)
            <div class="candidat-card" style="border-left-color: {{ $candidat['couleur_representant'] }}; animation-delay: {{ $index * 0.1 }}s">
              @if($candidat['photo_candidat'])
                <img src="{{ $candidat['photo_candidat'] }}" alt="{{ $candidat['nom_complet'] }}" class="candidat-photo">
              @else
                <div class="candidat-photo d-flex align-items-center justify-content-center" style="background: {{ $candidat['couleur_representant'] }}20;">
                  <i class="mdi mdi-account text-muted"></i>
                </div>
              @endif
              
              <div class="candidat-info">
                <div class="candidat-nom">
                  N°{{ $candidat['numero_bulletin'] }} - {{ $candidat['nom_complet'] }}
                </div>
                @if($candidat['parti_politique'])
                  <div class="candidat-parti">{{ $candidat['parti_politique'] }}</div>
                @endif
                <div class="candidat-votes">
                  <span class="vote-count">{{ number_format($candidat['votes']) }}</span>
                  <span class="vote-percentage">{{ $candidat['pourcentage'] }}%</span>
                </div>
              </div>
              
              @if($candidat['logo_parti'])
                <img src="{{ $candidat['logo_parti'] }}" alt="Logo" style="width: 40px; height: 40px; object-fit: contain;">
              @endif
            </div>
          @endforeach
        </div>
      </div>

      <!-- Résultats par zone -->
      <div class="tv-panel full-width">
        <h3 class="mb-4">
          <i class="mdi mdi-earth text-info"></i>
          Résultats par Zone Géographique
        </h3>
        
        <div class="row">
          @foreach($resultats_zones as $zone)
            <div class="col-md-6 col-lg-4">
              <div class="zone-result">
                <div class="zone-title">
                  <i class="mdi mdi-map-marker"></i>
                  {{ $zone['pays'] }}
                  <span class="text-muted">({{ number_format($zone['total_votes']) }} votes)</span>
                </div>
                
                @foreach($zone['candidats']->take(3) as $candidat)
                  <div class="zone-candidat">
                    <span>{{ $candidat['candidat'] }}</span>
                    <span>
                      <strong>{{ number_format($candidat['votes']) }}</strong>
                      <small class="text-muted">({{ $candidat['pourcentage'] }}%)</small>
                    </span>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

  <script>
    // Configuration du graphique en secteurs
    const chartData = @json($graphique_data);
    
    const pieChartOptions = {
      series: chartData.data,
      chart: {
        type: 'pie',
        height: 280,
        animations: {
          enabled: true,
          easing: 'easeinout',
          speed: 800,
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
      labels: chartData.labels,
      colors: chartData.backgroundColor,
      legend: {
        show: false
      },
      dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
          return chartData.pourcentages[opts.seriesIndex] + '%';
        },
        style: {
          fontSize: '14px',
          fontWeight: 'bold',
          colors: ['#fff']
        },
        dropShadow: {
          enabled: true
        }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '45%'
          },
          expandOnClick: false
        }
      },
      tooltip: {
        y: {
          formatter: function (val, opts) {
            return val.toLocaleString() + ' votes (' + chartData.pourcentages[opts.seriesIndex] + '%)';
          }
        }
      }
    };

    // Initialiser le graphique
    const pieChart = new ApexCharts(document.querySelector("#pieChart"), pieChartOptions);
    pieChart.render();

    // Auto-refresh toutes les 30 secondes
    setInterval(function() {
      location.reload();
    }, 30000);

    // Animation des cartes candidats au chargement
    document.addEventListener('DOMContentLoaded', function() {
      const cards = document.querySelectorAll('.candidat-card');
      cards.forEach((card, index) => {
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateX(0)';
        }, index * 100);
      });
    });

    // Effet de survol sur les statistiques
    document.querySelectorAll('.stat-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px) scale(1.05)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });
  </script>
</body>
</html>
