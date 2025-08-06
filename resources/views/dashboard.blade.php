@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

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
  <!-- Congratulations card -->
  <div class="col-md-12 col-lg-4">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title mb-1">Tableau de Bord Administrateur 🎯</h4>
        <p class="pb-0">Vue d'ensemble SIGESC</p>
        <h4 class="text-primary mb-1">{{ number_format($stats['total_revenue'] ?? 0) }}€</h4>
        <p class="mb-2 pb-1">{{ $stats['growth_percentage'] ?? 0 }}% de croissance 📈</p>
        <div class="d-flex gap-2">
          <a href="{{ route('settings.index') }}" class="btn btn-sm btn-primary">Paramètres</a>
          <a href="#" onclick="exportDashboard()" class="btn btn-sm btn-outline-primary">Export</a>
        </div>
      </div>
      <img src="{{asset('assets/img/icons/misc/triangle-light.png')}}" class="scaleX-n1-rtl position-absolute bottom-0 end-0" width="166" alt="triangle background">
      <img src="{{asset('assets/img/logosn.png')}}" class="scaleX-n1-rtl position-absolute bottom-0 end-0 me-4 mb-4 pb-2" width="83" alt="SIGESC Logo">
    </div>
  </div>
  <!--/ Congratulations card -->

  <!-- Transactions -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Vue d'Ensemble des Services</h5>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
              <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
              <a class="dropdown-item" href="javascript:void(0);">Share</a>
              <a class="dropdown-item" href="javascript:void(0);">Update</a>
            </div>
          </div>
        </div>
        <p class="mt-3"><span class="fw-medium">Total {{ $stats['growth_percentage'] ?? 0 }}% croissance</span> 😎 ce mois</p>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3 col-6">
            <a href="{{ route('consular-cards.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-primary rounded shadow">
                      <i class="mdi mdi-card-account-details mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">Cartes Consulaires</div>
                    <h5 class="mb-0">{{ $stats['cards_stats']['total'] ?? 0 }}</h5>
                    <small class="text-muted">{{ $stats['cards_stats']['pending'] ?? 0 }} en attente</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <a href="{{ route('consular-cards.create') }}" class="btn btn-xs btn-primary" onclick="event.stopPropagation()">Créer</a>
                    <a href="{{ route('consular-cards.dashboard') }}" class="btn btn-xs btn-outline-primary" onclick="event.stopPropagation()">Stats</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 col-6">
            <a href="{{ route('citizens.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-success rounded shadow">
                      <i class="mdi mdi-account-group mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">Citoyens</div>
                    <h5 class="mb-0">{{ number_format($stats['total_citizens'] ?? 0) }}</h5>
                    <small class="text-warning">{{ $stats['expired_passports'] ?? 0 }} passeports expirés</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <a href="{{ route('citizens.create') }}" class="btn btn-xs btn-success" onclick="event.stopPropagation()">Ajouter</a>
                    <a href="{{ route('citizens.index', ['filter' => 'expired']) }}" class="btn btn-xs btn-outline-warning" onclick="event.stopPropagation()">Expirés</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 col-6">
            <a href="{{ route('visas.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-warning rounded shadow">
                      <i class="mdi mdi-passport mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">Visas</div>
                    <h5 class="mb-0">{{ $stats['visas_stats']['total'] ?? 0 }}</h5>
                    <small class="text-muted">{{ $stats['visas_stats']['pending'] ?? 0 }} en attente</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <a href="{{ route('visas.create') }}" class="btn btn-xs btn-warning" onclick="event.stopPropagation()">Créer</a>
                    <a href="{{ route('visas.dashboard') }}" class="btn btn-xs btn-outline-warning" onclick="event.stopPropagation()">Stats</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-3 col-6">
            <a href="{{ route('civil-status.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-info rounded shadow">
                      <i class="mdi mdi-file-document mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">État Civil</div>
                    <h5 class="mb-0">{{ $stats['civil_status_stats']['total'] ?? 0 }}</h5>
                    <small class="text-muted">{{ $stats['civil_status_stats']['pending'] ?? 0 }} en attente</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <div class="dropdown">
                      <button class="btn btn-xs btn-info dropdown-toggle" type="button" data-bs-toggle="dropdown" onclick="event.stopPropagation()">
                        Créer
                      </button>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('civil-status.births.create') }}"><i class="mdi mdi-baby-face-outline me-1"></i>Naissance</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.marriages.create') }}"><i class="mdi mdi-heart-outline me-1"></i>Mariage</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.deaths.create') }}"><i class="mdi mdi-flower-outline me-1"></i>Décès</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.recognitions.create') }}"><i class="mdi mdi-account-child-outline me-1"></i>Reconnaissance</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.corrections.create') }}"><i class="mdi mdi-pencil-outline me-1"></i>Rectification</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.late-declarations.create') }}"><i class="mdi mdi-clock-alert-outline me-1"></i>Déclaration tardive</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.transcriptions.create') }}"><i class="mdi mdi-file-replace-outline me-1"></i>Transcription</a></li>
                        <li><a class="dropdown-item" href="{{ route('civil-status.extracts.create') }}"><i class="mdi mdi-file-copy-outline me-1"></i>Extrait</a></li>
                      </ul>
                    </div>
                    <a href="{{ route('civil-status.dashboard') }}" class="btn btn-xs btn-outline-info" onclick="event.stopPropagation()">Stats</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
        
        <!-- Ajouter une ligne pour Légalisation et autres services -->
        <div class="row g-3 mt-2">
          <div class="col-md-3 col-6">
            <a href="{{ route('legalizations.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-secondary rounded shadow">
                      <i class="mdi mdi-certificate mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">Légalisations</div>
                    <h5 class="mb-0">{{ $stats['legalization_stats']['total'] ?? 0 }}</h5>
                    <small class="text-muted">{{ $stats['legalization_stats']['pending'] ?? 0 }} en attente</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <a href="{{ route('legalizations.create') }}" class="btn btn-xs btn-secondary" onclick="event.stopPropagation()">Créer</a>
                    <a href="{{ route('legalizations.dashboard') }}" class="btn btn-xs btn-outline-secondary" onclick="event.stopPropagation()">Stats</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
          
          <div class="col-md-3 col-6">
            <a href="{{ route('settings.index') }}" class="text-decoration-none">
              <div class="card h-100 cursor-pointer hover-shadow">
                <div class="card-body d-flex align-items-center">
                  <div class="avatar">
                    <div class="avatar-initial bg-dark rounded shadow">
                      <i class="mdi mdi-cog mdi-24px"></i>
                    </div>
                  </div>
                  <div class="ms-3">
                    <div class="small mb-1">Administration</div>
                    <h5 class="mb-0">{{ $stats['total_users'] ?? 0 }}</h5>
                    <small class="text-muted">utilisateurs actifs</small>
                  </div>
                </div>
                <div class="card-footer p-2">
                  <div class="d-flex gap-1">
                    <a href="{{ route('users.create') }}" class="btn btn-xs btn-dark" onclick="event.stopPropagation()">Utilisateur</a>
                    <a href="{{ route('settings.modules') }}" class="btn btn-xs btn-outline-dark" onclick="event.stopPropagation()">Modules</a>
                  </div>
                </div>
              </div>
            </a>
          </div>
          
          <div class="col-md-3 col-6">
            <div class="card h-100">
              <div class="card-body d-flex align-items-center">
                <div class="avatar">
                  <div class="avatar-initial bg-danger rounded shadow">
                    <i class="mdi mdi-alert-circle mdi-24px"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <div class="small mb-1">Tâches Urgentes</div>
                  <h5 class="mb-0">{{ $stats['urgent_tasks'] ?? 0 }}</h5>
                  <small class="text-danger">nécessitent attention</small>
                </div>
              </div>

            </div>
          </div>
          
          <div class="col-md-3 col-6">
            <div class="card h-100">
              <div class="card-body d-flex align-items-center">
                <div class="avatar">
                  <div class="avatar-initial bg-success rounded shadow">
                    <i class="mdi mdi-currency-eur mdi-24px"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <div class="small mb-1">Revenus Totaux</div>
                  <h5 class="mb-0">{{ number_format($stats['total_revenue'] ?? 0) }}€</h5>
                  <small class="text-success">+{{ $stats['growth_percentage'] ?? 0 }}% ce mois</small>
                </div>
              </div>

            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
  <!--/ Transactions -->

  <!-- Weekly Overview Chart -->
  <div class="col-xl-4 col-md-6">
    <div class="card">
      <div class="card-header">
        <div class="d-flex justify-content-between">
          <h5 class="mb-1">Aperçu Hebdomadaire</h5>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="weeklyOverviewDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="weeklyOverviewDropdown">
              <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
              <a class="dropdown-item" href="javascript:void(0);">Share</a>
              <a class="dropdown-item" href="javascript:void(0);">Update</a>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div id="weeklyOverviewChart"></div>
        <div class="mt-1 mt-md-3">
          <div class="d-flex align-items-center gap-3">
            <h3 class="mb-0">45%</h3>
            <p class="mb-0">Vos performances consulaires sont {{ $weeklyPerformance ?? '45' }}% 😎 meilleures que le mois dernier</p>
          </div>
          <div class="d-grid mt-3 mt-md-4">
            <button class="btn btn-primary" type="button">Details</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Weekly Overview Chart -->

  <!-- Total Earnings -->
  <div class="col-xl-4 col-md-6">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Revenus Totaux</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="totalEarnings" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="mdi mdi-dots-vertical mdi-24px"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="totalEarnings">
            <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="mb-3 mt-md-3 mb-md-5">
          <div class="d-flex align-items-center">
            <h2 class="mb-0">{{ $monthlyRevenue ?? '24,895' }}€</h2>
            <span class="text-success ms-2 fw-medium">
              <i class="mdi mdi-menu-up mdi-24px"></i>
              <small>10%</small>
            </span>
          </div>
          <small class="mt-1">Comparé à {{ $lastYearRevenue ?? '84,325' }}€ l'année dernière</small>
        </div>
        <ul class="p-0 m-0">
          <li class="d-flex mb-4 pb-md-2">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/misc/zipcar.png')}}" alt="zipcar" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Cartes Consulaires</h6>
                <p class="mb-0">Service principal</p>
              </div>
              <div>
                <h6 class="mb-2">{{ $consularCardsRevenue ?? '24,895' }}€</h6>
                <div class="progress bg-label-primary" style="height: 4px;">
                  <div class="progress-bar bg-primary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </li>
          <li class="d-flex mb-4 pb-md-2">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/misc/bitbank.png')}}" alt="bitbank" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Visas</h6>
                <p class="mb-0">Demandes de visa</p>
              </div>
              <div>
                <h6 class="mb-2">{{ $visasRevenue ?? '8,650' }}€</h6>
                <div class="progress bg-label-info" style="height: 4px;">
                  <div class="progress-bar bg-info" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </li>
          <li class="d-flex mb-md-3">
            <div class="avatar flex-shrink-0 me-3">
              <img src="{{asset('assets/img/icons/misc/aviato.png')}}" alt="aviato" class="rounded">
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">État Civil</h6>
                <p class="mb-0">Actes d'état civil</p>
              </div>
              <div>
                <h6 class="mb-2">{{ $civilStatusRevenue ?? '1,245' }}€</h6>
                <div class="progress bg-label-secondary" style="height: 4px;">
                  <div class="progress-bar bg-secondary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!--/ Total Earnings -->

  <!-- Four Cards -->
  <div class="col-xl-4 col-md-6">
    <div class="row gy-4">
      <!-- Total Profit line chart -->
      <div class="col-sm-6">
        <div class="card h-100">
          <div class="card-header pb-0">
            <h4 class="mb-0">$86.4k</h4>
          </div>
          <div class="card-body">
            <div id="totalProfitLineChart" class="mb-3"></div>
            <h6 class="text-center mb-0">Total Profit</h6>
          </div>
        </div>
      </div>
      <!--/ Total Profit line chart -->
      <!-- Total Profit Weekly Project -->
      <div class="col-sm-6">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div class="avatar">
              <div class="avatar-initial bg-secondary rounded-circle shadow">
                <i class="mdi mdi-poll mdi-24px"></i>
              </div>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" id="totalProfitID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="mdi mdi-dots-vertical mdi-24px"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end" aria-labelledby="totalProfitID">
                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                <a class="dropdown-item" href="javascript:void(0);">Update</a>
              </div>
            </div>
          </div>
          <div class="card-body mt-mg-1">
            <h6 class="mb-2">Total Profit</h6>
            <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
              <h4 class="mb-0 me-2">$25.6k</h4>
              <small class="text-success mt-1">+42%</small>
            </div>
            <small>Weekly Project</small>
          </div>
        </div>
      </div>
      <!--/ Total Profit Weekly Project -->
      <!-- New Yearly Project -->
      <div class="col-sm-6">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div class="avatar">
              <div class="avatar-initial bg-primary rounded-circle shadow-sm">
                <i class="mdi mdi-wallet-travel mdi-24px"></i>
              </div>
            </div>
            <div class="dropdown">
              <button class="btn p-0" type="button" id="newProjectID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="mdi mdi-dots-vertical mdi-24px"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end" aria-labelledby="newProjectID">
                <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                <a class="dropdown-item" href="javascript:void(0);">Share</a>
                <a class="dropdown-item" href="javascript:void(0);">Update</a>
              </div>
            </div>
          </div>
          <div class="card-body mt-mg-1">
            <h6 class="mb-2">New Project</h6>
            <div class="d-flex flex-wrap align-items-center mb-2 pb-1">
              <h4 class="mb-0 me-2">862</h4>
              <small class="text-danger mt-1">-18%</small>
            </div>
            <small>Yearly Project</small>
          </div>
        </div>
      </div>
      <!--/ New Yearly Project -->
      <!-- Sessions chart -->
      <div class="col-sm-6">
        <div class="card h-100">
          <div class="card-header pb-0">
            <h4 class="mb-0">2,856</h4>
          </div>
          <div class="card-body">
            <div id="sessionsColumnChart" class="mb-3"></div>
            <h6 class="text-center mb-0">Sessions</h6>
          </div>
        </div>
      </div>
      <!--/ Sessions chart -->
    </div>
  </div>
  <!--/ Total Earning -->

  <!-- Sales by Countries -->
  <div class="col-xl-4 col-md-6">
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">Sales by Countries</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="saleStatus" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="mdi mdi-dots-vertical mdi-24px"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="saleStatus">
            <a class="dropdown-item" href="javascript:void(0);">Last 28 Days</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Month</a>
            <a class="dropdown-item" href="javascript:void(0);">Last Year</a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-success rounded-circle">US</div>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1">
                <h6 class="mb-0">$8,656k</h6>
                <i class="mdi mdi-chevron-up mdi-24px text-success"></i>
                <small class="text-success">25.8%</small>
              </div>
              <small>United states of america</small>
            </div>
          </div>
          <div class="text-end">
            <h6 class="mb-0">894k</h6>
            <small>Sales</small>
          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <span class="avatar-initial bg-label-danger rounded-circle">UK</span>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1">
                <h6 class="mb-0">$2,415k</h6>
                <i class="mdi mdi-chevron-down mdi-24px text-danger"></i>
                <small class="text-danger">6.2%</small>
              </div>
              <small>United Kingdom</small>
            </div>
          </div>
          <div class="text-end">
            <h6 class="mb-0">645k</h6>
            <small>Sales</small>
          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <span class="avatar-initial bg-label-warning rounded-circle">IN</span>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1">
                <h6 class="mb-0">865k</h6>
                <i class="mdi mdi-chevron-up mdi-24px text-success"></i>
                <small class="text-success"> 12.4%</small>
              </div>
              <small>India</small>
            </div>
          </div>
          <div class="text-end">
            <h6 class="mb-0">148k</h6>
            <small>Sales</small>
          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <span class="avatar-initial bg-label-secondary rounded-circle">JA</span>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1">
                <h6 class="mb-0">$745k</h6>
                <i class="mdi mdi-chevron-down mdi-24px text-danger"></i>
                <small class="text-danger">11.9%</small>
              </div>
              <small>Japan</small>
            </div>
          </div>
          <div class="text-end">
            <h6 class="mb-0">86k</h6>
            <small>Sales</small>
          </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <span class="avatar-initial bg-label-danger rounded-circle">KO</span>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1">
                <h6 class="mb-0">$45k</h6>
                <i class="mdi mdi-chevron-up mdi-24px text-success"></i>
                <small class="text-success">16.2%</small>
              </div>
              <small>Korea</small>
            </div>
          </div>
          <div class="text-end">
            <h6 class="mb-0">42k</h6>
            <small>Sales</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Sales by Countries -->

  <!-- Deposit / Withdraw -->
  <div class="col-xl-8">
    <div class="card h-100">
      <div class="card-body row g-2">
        <div class="col-12 col-md-6 card-separator pe-0 pe-md-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h5 class="m-0 me-2">Deposit</h5>
            <a class="fw-medium" href="javascript:void(0);">View all</a>
          </div>
          <div class="pt-2">
            <ul class="p-0 m-0">
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/gumroad.png')}}" class="img-fluid" alt="gumroad" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Gumroad Account</h6>
                    <small>Sell UI Kit</small>
                  </div>
                  <h6 class="text-success mb-0">+$4,650</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/mastercard-2.png')}}" class="img-fluid" alt="mastercard" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Mastercard</h6>
                    <small>Wallet deposit</small>
                  </div>
                  <h6 class="text-success mb-0">+$92,705</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/stripes.png')}}" class="img-fluid" alt="stripes" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Stripe Account</h6>
                    <small>iOS Application</small>
                  </div>
                  <h6 class="text-success mb-0">+$957</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/american-bank.png')}}" class="img-fluid" alt="american" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">American Bank</h6>
                    <small>Bank Transfer</small>
                  </div>
                  <h6 class="text-success mb-0">+$6,837</h6>
                </div>
              </li>
              <li class="d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/citi.png')}}" class="img-fluid" alt="citi" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Bank Account</h6>
                    <small>Wallet deposit</small>
                  </div>
                  <h6 class="text-success mb-0">+$446</h6>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-12 col-md-6 ps-0 ps-md-3 mt-3 mt-md-2">
          <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h5 class="m-0 me-2">Withdraw</h5>
            <a class="fw-medium" href="javascript:void(0);">View all</a>
          </div>
          <div class="pt-2">
            <ul class="p-0 m-0">
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/brands/google.png')}}" class="img-fluid" alt="google" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Google Adsense</h6>
                    <small>Paypal deposit</small>
                  </div>
                  <h6 class="text-danger mb-0">-$145</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/brands/github.png')}}" class="img-fluid" alt="github" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Github Enterprise</h6>
                    <small>Security &amp; compliance</small>
                  </div>
                  <h6 class="text-danger mb-0">-$1870</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/brands/slack.png')}}" class="img-fluid" alt="slack" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Upgrade Slack Plan</h6>
                    <small>Debit card deposit</small>
                  </div>
                  <h6 class="text-danger mb-0">$450</h6>
                </div>
              </li>
              <li class="d-flex mb-4 align-items-center pb-2">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/payments/digital-ocean.png')}}" class="img-fluid" alt="digital" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Digital Ocean</h6>
                    <small>Cloud Hosting</small>
                  </div>
                  <h6 class="text-danger mb-0">-$540</h6>
                </div>
              </li>
              <li class="d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                  <img src="{{asset('assets/img/icons/brands/aws.png')}}" class="img-fluid" alt="aws" height="30" width="30">
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">AWS Account</h6>
                    <small>Choosing a Cloud Platform</small>
                  </div>
                  <h6 class="text-danger mb-0">-$21</h6>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Deposit / Withdraw -->

  <!-- Data Tables -->
  <div class="col-12">
    <div class="card">
      <div class="table-responsive">
        <table class="table">
          <thead class="table-light">
            <tr>
              <th class="text-truncate">User</th>
              <th class="text-truncate">Email</th>
              <th class="text-truncate">Role</th>
              <th class="text-truncate">Age</th>
              <th class="text-truncate">Salary</th>
              <th class="text-truncate">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/1.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Jordan Stevenson</h6>
                    <small class="text-truncate">@amiccoo</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">susanna.Lind57@gmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-laptop mdi-24px text-danger me-1"></i> Admin</td>
              <td class="text-truncate">24</td>
              <td class="text-truncate">34500$</td>
              <td><span class="badge bg-label-warning rounded-pill">Pending</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/3.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Benedetto Rossiter</h6>
                    <small class="text-truncate">@brossiter15</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">estelle.Bailey10@gmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-pencil-outline text-info mdi-24px me-1"></i> Editor</td>
              <td class="text-truncate">29</td>
              <td class="text-truncate">64500$</td>
              <td><span class="badge bg-label-success rounded-pill">Active</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/2.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Bentlee Emblin</h6>
                    <small class="text-truncate">@bemblinf</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">milo86@hotmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-cog-outline text-warning mdi-24px me-1"></i> Author</td>
              <td class="text-truncate">44</td>
              <td class="text-truncate">94500$</td>
              <td><span class="badge bg-label-success rounded-pill">Active</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/5.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Bertha Biner</h6>
                    <small class="text-truncate">@bbinerh</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">lonnie35@hotmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-pencil-outline text-info mdi-24px me-1"></i> Editor</td>
              <td class="text-truncate">19</td>
              <td class="text-truncate">4500$</td>
              <td><span class="badge bg-label-warning rounded-pill">Pending</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/4.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Beverlie Krabbe</h6>
                    <small class="text-truncate">@bkrabbe1d</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">ahmad_Collins@yahoo.com</td>
              <td class="text-truncate"><i class="mdi mdi-chart-donut mdi-24px text-success me-1"></i> Maintainer</td>
              <td class="text-truncate">22</td>
              <td class="text-truncate">10500$</td>
              <td><span class="badge bg-label-success rounded-pill">Active</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/7.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Bradan Rosebotham</h6>
                    <small class="text-truncate">@brosebothamz</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">tillman.Gleason68@hotmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-pencil-outline text-info mdi-24px me-1"></i> Editor</td>
              <td class="text-truncate">50</td>
              <td class="text-truncate">99500$</td>
              <td><span class="badge bg-label-warning rounded-pill">Pending</span></td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/6.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Bree Kilday</h6>
                    <small class="text-truncate">@bkildayr</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">otho21@gmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-account-outline mdi-24px text-primary me-1"></i> Subscriber</td>
              <td class="text-truncate">23</td>
              <td class="text-truncate">23500$</td>
              <td><span class="badge bg-label-success rounded-pill">Active</span></td>
            </tr>
            <tr class="border-transparent">
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <img src="{{asset('assets/img/avatars/1.png')}}" alt="Avatar" class="rounded-circle">
                  </div>
                  <div>
                    <h6 class="mb-0 text-truncate">Breena Gallemore</h6>
                    <small class="text-truncate">@bgallemore6</small>
                  </div>
                </div>
              </td>
              <td class="text-truncate">florencio.Little@hotmail.com</td>
              <td class="text-truncate"><i class="mdi mdi-account-outline mdi-24px text-primary me-1"></i> Subscriber</td>
              <td class="text-truncate">33</td>
              <td class="text-truncate">20500$</td>
              <td><span class="badge bg-label-secondary rounded-pill">Inactive</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!--/ Data Tables -->
</div>
@endsection

<style>
.cursor-pointer {
  cursor: pointer;
}

.hover-shadow {
  transition: all 0.3s ease;
}

.hover-shadow:hover {
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
  transform: translateY(-2px);
}

.btn-xs {
  padding: 0.25rem 0.5rem;
  font-size: 0.75rem;
  line-height: 1.2;
}

.card-footer {
  background-color: rgba(var(--bs-body-color-rgb), 0.03);
  border-top: 1px solid rgba(var(--bs-border-color-rgb), 0.125);
}

.stats-card {
  transition: all 0.2s ease-in-out;
}

.stats-card:hover {
  transform: translateY(-1px);
}

.admin-dashboard .card {
  border-radius: 0.5rem;
}

.admin-dashboard .avatar-initial {
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>

<script>
// Fonctions JavaScript pour le dashboard administrateur SIGESC
function exportDashboard() {
  window.open('/dashboard?export=pdf', '_blank');
}

function showUrgentTasks() {
  // Afficher les tâches urgentes
  Swal.fire({
    title: 'Tâches Urgentes',
    html: '<div class="text-start"><ul><li>Cartes consulaires expirées: {{ $stats["cards_stats"]["expired"] ?? 0 }}</li><li>Visas en attente: {{ $stats["visas_stats"]["pending"] ?? 0 }}</li><li>Documents à valider: {{ $stats["urgent_tasks"] ?? 0 }}</li></ul></div>',
    icon: 'warning',
    confirmButtonText: 'Voir détails',
    showCancelButton: true,
    cancelButtonText: 'Fermer'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '/dashboard/urgent-tasks';
    }
  });
}

function refreshUrgentTasks() {
  // Actualiser les tâches urgentes via AJAX
  $.get('/dashboard?ajax=1', function(data) {
    if (data.stats) {
      location.reload();
    }
  }).fail(function() {
    toastr.error('Erreur lors de l\'actualisation');
  });
}

function exportRevenue() {
  window.open('/dashboard/export-revenue?format=excel', '_blank');
}

function showRevenueDetails() {
  Swal.fire({
    title: 'Détails des Revenus',
    html: '<div class="text-start"><ul><li>Cartes consulaires: {{ $stats["cards_stats"]["revenue"] ?? 0 }}€</li><li>Visas: {{ $stats["visas_stats"]["revenue"] ?? 0 }}€</li><li>État civil: {{ $stats["civil_status_stats"]["revenue"] ?? 0 }}€</li><li>Légalisations: {{ $stats["legalization_stats"]["revenue"] ?? 0 }}€</li></ul></div>',
    icon: 'info',
    confirmButtonText: 'Export détaillé',
    showCancelButton: true,
    cancelButtonText: 'Fermer'
  }).then((result) => {
    if (result.isConfirmed) {
      exportRevenue();
    }
  });
}

// Actualisation automatique des statistiques toutes les 5 minutes
setInterval(function() {
  if (document.visibilityState === 'visible') {
    $.get('/dashboard?ajax=1', function(data) {
      updateDashboardStats(data);
    }).fail(function() {
      console.log('Erreur actualisation dashboard');
    });
  }
}, 300000); // 5 minutes

function updateDashboardStats(data) {
  if (data.stats) {
    // Mettre à jour les compteurs sans recharger la page
    // Cette fonction peut être étendue pour mettre à jour tous les éléments
    console.log('Stats mises à jour', data.stats);
  }
}

// Gestion des clics sur les cartes avec actions rapides
$(document).ready(function() {
  // Empêcher la propagation des clics sur les boutons d'action
  $('.card-footer .btn').on('click', function(e) {
    e.stopPropagation();
  });
  
  // Gestion des tooltips pour les actions rapides
  $('[data-bs-toggle="tooltip"]').tooltip();
  
  // Animation des cartes au survol
  $('.hover-shadow').hover(
    function() {
      $(this).addClass('shadow-lg');
    },
    function() {
      $(this).removeClass('shadow-lg');
    }
  );
});

// Fonctions utilitaires pour les actions rapides
function quickCreateCard() {
  window.location.href = '{{ route("consular-cards.create") }}';
}

function quickCreateVisa() {
  window.location.href = '{{ route("visas.create") }}';
}

// Fonction supprimée - remplacée par le menu déroulant des services d'État civil

function quickCreateLegalization() {
  window.location.href = '{{ route("legalizations.create") }}';
}

// Recherche globale (si implémentée)
function globalSearch(query) {
  if (query.length > 2) {
    $.get('/dashboard/search', { q: query }, function(data) {
      // Afficher les résultats de recherche
      console.log('Résultats recherche:', data);
    });
  }
}
</script>
