@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Démonstration Scanner de Documents')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <style>
        .demo-card {
            transition: transform 0.2s ease-in-out;
        }

        .demo-card:hover {
            transform: translateY(-2px);
        }

        .scanner-preview {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">📱 Scanner de Documents Avancé</h4>
                            <p class="text-muted mb-0">Démonstration des fonctionnalités de scan et traitement de documents
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-label-success">Fonctionnel</span>
                            <span class="badge bg-label-info">Version 2.0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Overview -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card demo-card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon text-primary">
                        <i class="mdi mdi-camera"></i>
                    </div>
                    <h5 class="card-title">Capture Photo</h5>
                    <p class="card-text">Prenez des photos directement avec votre caméra</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card demo-card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon text-success">
                        <i class="mdi mdi-scanner"></i>
                    </div>
                    <h5 class="card-title">Scanner Avancé</h5>
                    <p class="card-text">Scanner avec détection automatique et amélioration</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card demo-card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon text-warning">
                        <i class="mdi mdi-auto-fix"></i>
                    </div>
                    <h5 class="card-title">Optimisation Auto</h5>
                    <p class="card-text">Amélioration automatique de la qualité</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card demo-card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon text-info">
                        <i class="mdi mdi-file-multiple"></i>
                    </div>
                    <h5 class="card-title">Multi-formats</h5>
                    <p class="card-text">Support PDF, JPG, PNG avec validation</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Demo Sections -->
    <div class="row">
        <!-- Passport Scanner -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-passport me-2"></i>Scanner de Passeport
                    </h5>
                </div>
                <div class="card-body">
                    <x-document-scanner inputId="demo_passport" inputName="demo_passport" title="Scanner le passeport"
                        description="Démonstration du scan de passeport avec optimisation"
                        acceptedFormats=".pdf,.jpg,.jpeg,.png" maxSize="5MB" :required="false" />
                </div>
            </div>
        </div>

        <!-- Birth Certificate Scanner -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-certificate me-2"></i>Scanner d'Acte de Naissance
                    </h5>
                </div>
                <div class="card-body">
                    <x-document-scanner inputId="demo_birth_cert" inputName="demo_birth_cert"
                        title="Scanner l'acte de naissance"
                        description="Scan et traitement automatique des actes de naissance"
                        acceptedFormats=".pdf,.jpg,.jpeg,.png" maxSize="5MB" :required="false" />
                </div>
            </div>
        </div>

        <!-- CNI Scanner -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-card-account-details me-2"></i>Scanner de CNI
                    </h5>
                </div>
                <div class="card-body">
                    <x-document-scanner inputId="demo_cni" inputName="demo_cni" title="Scanner la CNI"
                        description="Numérisation de carte nationale d'identité" acceptedFormats=".jpg,.jpeg,.png"
                        maxSize="2MB" :required="false" />
                </div>
            </div>
        </div>

        <!-- Generic Document Scanner -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-file-document me-2"></i>Scanner Générique
                    </h5>
                </div>
                <div class="card-body">
                    <x-document-scanner inputId="demo_generic" inputName="demo_generic" title="Scanner un document"
                        description="Scanner tout type de document officiel" acceptedFormats=".pdf,.jpg,.jpeg,.png"
                        maxSize="5MB" :required="false" />
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-information me-2"></i>Instructions d'utilisation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle">
                                        <i class="mdi mdi-numeric-1"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1">Choisir fichier</h6>
                                    <p class="text-muted mb-0">Sélectionnez un fichier depuis votre appareil</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-success rounded-circle">
                                        <i class="mdi mdi-numeric-2"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1">Prendre photo</h6>
                                    <p class="text-muted mb-0">Utilisez votre caméra pour capturer le document</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="avatar me-3">
                                    <div class="avatar-initial bg-label-info rounded-circle">
                                        <i class="mdi mdi-numeric-3"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1">Scanner avancé</h6>
                                    <p class="text-muted mb-0">Utilisez le scanner avec optimisation automatique</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <h6 class="alert-heading">
                            <i class="mdi mdi-lightbulb-on me-2"></i>Conseils pour un scan optimal
                        </h6>
                        <ul class="mb-0">
                            <li><strong>Éclairage :</strong> Assurez-vous d'avoir un bon éclairage naturel ou artificiel
                            </li>
                            <li><strong>Stabilité :</strong> Tenez votre appareil stable ou utilisez un support</li>
                            <li><strong>Angle :</strong> Placez le document à plat et prenez la photo perpendiculairement
                            </li>
                            <li><strong>Cadrage :</strong> Incluez tout le document dans le cadre avec un peu de marge</li>
                            <li><strong>Qualité :</strong> Évitez les ombres et les reflets sur le document</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Technical Specifications -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-cog me-2"></i>Spécifications techniques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Formats supportés</h6>
                            <ul class="list-unstyled">
                                <li><i class="mdi mdi-check text-success me-2"></i>JPEG / JPG</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>PNG</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>PDF</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Fonctionnalités</h6>
                            <ul class="list-unstyled">
                                <li><i class="mdi mdi-check text-success me-2"></i>Auto-orientation EXIF</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>Optimisation contraste</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>Redimensionnement intelligent</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>Génération de miniatures</li>
                                <li><i class="mdi mdi-check text-success me-2"></i>Validation de fichiers</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Add demo-specific functionality
                console.log('📱 Document Scanner Demo loaded');

                // Show success message when files are processed
                document.addEventListener('change', function (e) {
                    if (e.target.type === 'file' && e.target.files.length > 0) {
                        const file = e.target.files[0];
                        console.log('📄 File selected:', file.name, 'Size:', (file.size / 1024 / 1024).toFixed(2) + 'MB');

                        // Show a toast notification (if you have a toast system)
                        if (typeof showToast === 'function') {
                            showToast('success', 'Document sélectionné', `${file.name} prêt pour traitement`);
                        }
                    }
                });

                // Add keyboard shortcuts
                document.addEventListener('keydown', function (e) {
                    // Ctrl/Cmd + U to trigger file upload on focused scanner
                    if ((e.ctrlKey || e.metaKey) && e.key === 'u') {
                        e.preventDefault();
                        const activeScanner = document.activeElement.closest('.card');
                        if (activeScanner) {
                            const fileInput = activeScanner.querySelector('input[type="file"]');
                            if (fileInput) {
                                fileInput.click();
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection
