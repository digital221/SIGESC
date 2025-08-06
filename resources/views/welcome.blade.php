<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGESC - Système de gestion des cartes consulaires</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />

    <style>
        .senegal-flag {
            background: linear-gradient(to right, #00853f 33.33%, #fecb00 33.33%, #fecb00 66.66%, #ce1126 66.66%);
            height: 4px;
            width: 100%;
        }

        .hero-section {
            background: linear-gradient(135deg, #00853f 0%, #ce1126 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .feature-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .brand-logo {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
        }

        .stats-section {
            background: #f8f9fa;
            padding: 80px 0;
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="mb-4">
                        <h1 class="display-4 fw-bold mb-3 brand-logo">
                            🇸🇳 SIGESC
                        </h1>
                        <div class="senegal-flag mb-4"></div>
                        <h2 class="h3 mb-4">Système de gestion des cartes d'identité consulaires sénégalaises</h2>
                        <p class="lead mb-4">
                            Une solution moderne et sécurisée pour la gestion des cartes consulaires des citoyens
                            sénégalais à l'étranger.
                        </p>
                        <div class="d-flex gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                                    <i class="bx bx-tachometer me-2"></i>
                                    Tableau de bord
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                                    <i class="bx bx-log-in me-2"></i>
                                    Se connecter
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                                        <i class="bx bx-user-plus me-2"></i>
                                        S'inscrire
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <div class="card bg-white bg-opacity-10 backdrop-blur border-0">
                            <div class="card-body p-5">
                                <i class="bx bx-credit-card display-1 text-white mb-3"></i>
                                <h3 class="text-white mb-3">Gestion digitale</h3>
                                <p class="text-white-50">
                                    Modernisation complète du processus de délivrance des cartes consulaires
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark mb-3">Fonctionnalités principales</h2>
                    <p class="lead text-muted">
                        SIGESC offre une suite complète d'outils pour la gestion efficace des cartes consulaires
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-user-circle display-4 text-primary"></i>
                            </div>
                            <h5 class="card-title">Gestion des citoyens</h5>
                            <p class="card-text text-muted">
                                Enregistrement et suivi complet des citoyens sénégalais à l'étranger
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-credit-card display-4 text-success"></i>
                            </div>
                            <h5 class="card-title">Cartes consulaires</h5>
                            <p class="card-text text-muted">
                                Processus complet de demande, validation et délivrance des cartes
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-building display-4 text-warning"></i>
                            </div>
                            <h5 class="card-title">Gestion consulaire</h5>
                            <p class="card-text text-muted">
                                Solution dédiée pour la gestion efficace de votre consulat
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-printer display-4 text-info"></i>
                            </div>
                            <h5 class="card-title">Impression sécurisée</h5>
                            <p class="card-text text-muted">
                                Système d'impression avec codes QR et sécurisation avancée
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-bar-chart-alt-2 display-4 text-danger"></i>
                            </div>
                            <h5 class="card-title">Rapports & Statistiques</h5>
                            <p class="card-text text-muted">
                                Tableaux de bord et rapports détaillés en temps réel
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bx bx-shield-check display-4 text-secondary"></i>
                            </div>
                            <h5 class="card-title">Sécurité avancée</h5>
                            <p class="card-text text-muted">
                                Authentification 2FA, chiffrement et audit complet
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <i class="bx bx-building display-4 text-primary mb-3"></i>
                            <h3 class="fw-bold">1</h3>
                            <p class="text-muted">Consulat actif</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <i class="bx bx-user display-4 text-success mb-3"></i>
                            <h3 class="fw-bold">{{ number_format(\App\Models\Citizen::count()) }}</h3>
                            <p class="text-muted">Citoyens enregistrés</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <i class="bx bx-credit-card display-4 text-warning mb-3"></i>
                            <h3 class="fw-bold">{{ number_format(\App\Models\ConsularCard::count()) }}</h3>
                            <p class="text-muted">Cartes émises</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 bg-transparent">
                        <div class="card-body">
                            <i class="bx bx-world display-4 text-info mb-3"></i>
                            <h3 class="fw-bold">1</h3>
                            <p class="text-muted">Pays couvert</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="brand-logo">🇸🇳 SIGESC</h5>
                    <p class="text-white-50">
                        Système de gestion des cartes d'identité consulaires sénégalaises
                    </p>
                    <p class="text-white-50 small">
                        Développé par <a href="https://www.digitalfactory.sn" target="_blank"
                            class="text-white text-decoration-none fw-medium">
                            <strong>Digital Factory</strong>
                        </a>
                    </p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <p class="text-white-50 mb-2">
                        © {{ date('Y') }} République du Sénégal - Tous droits réservés
                    </p>
                    <p class="text-white-50 small mb-0">
                        <a href="mailto:infos@digitalfactory.sn" class="text-white-50 text-decoration-none">
                            <i class="bx bx-envelope me-1"></i>infos@digitalfactory.sn
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
</body>

</html>
