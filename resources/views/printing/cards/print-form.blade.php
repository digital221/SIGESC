@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Impression de carte consulaire')

@section('content')
<!-- Inclusion du modal d'instructions d'impression recto-verso -->
@include('printing.cards._duplex-instructions-modal')

@push('page-scripts')
<script>
    $(document).ready(function() {
        // Chargement des aperçus de carte
        const cardId = {{ $card->id }};
        loadCardPreviews(cardId);
        
        // Gestion du bouton d'aperçu
        $('#previewCardBtn').on('click', function() {
            loadCardPreviews(cardId, true); // Force le rechargement avec true
        });
        
        // Fonction pour charger les aperçus des cartes
        function loadCardPreviews(cardId, forceReload = false) {
            $('.card-front-preview, .card-back-preview').each(function() {
                const previewContainer = $(this);
                
                // Afficher l'indicateur de chargement
                previewContainer.html('<div class="text-center text-muted loading-placeholder">'+
                    '<i class="mdi mdi-refresh mdi-spin mdi-36px mb-2"></i>'+
                    '<p>Chargement de l\'aperçu...</p></div>');
                
                // Appel à l'API d'aperçu
                $.ajax({
                    url: '/printing/cards/' + cardId + '/preview',
                    method: 'GET',
                    cache: forceReload ? false : true, // Ne pas utiliser le cache si forceReload est vrai
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    // Spécifier qu'on attend du JSON
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && (response.frontImage || response.backImage)) {
                            // Déterminer s'il s'agit du recto ou du verso en fonction de la classe du conteneur
                            const isFront = previewContainer.hasClass('card-front-preview');
                            
                            // Obtenir l'URL de l'image en fonction du côté
                            const imageUrl = isFront ? response.frontImage : response.backImage;
                            
                            // Ajouter un timestamp pour éviter le cache du navigateur si forceReload est vrai
                            const imageUrlWithCache = forceReload ? 
                                imageUrl + '?t=' + new Date().getTime() : 
                                imageUrl;
                            
                            // Créer une image avec l'URL retournée
                            const img = $('<img>', {
                                src: imageUrlWithCache,
                                alt: 'Aperçu de la carte ' + (isFront ? 'recto' : 'verso'),
                                class: 'img-fluid border rounded',
                                style: 'max-height: 200px; object-fit: contain;'
                            });
                            
                            // Vider le conteneur et ajouter l'image
                            previewContainer.empty().append(img);
                        } else {
                            // Afficher un message d'erreur
                            previewContainer.html('<div class="text-center text-muted">'+
                                '<i class="mdi mdi-credit-card-outline mdi-48px mb-2"></i>'+
                                '<p>Aperçu non disponible</p>'+
                                '<small>' + (response.message || 'Erreur lors du chargement de l\'aperçu') + '</small></div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur AJAX:', status, error, xhr);
                        // Afficher un message d'erreur
                        let errorMsg = 'Erreur lors du chargement de l\'aperçu';
                        
                        // Détecter une redirection vers la page de connexion
                        if (xhr.responseText && xhr.responseText.includes('/login')) {
                            errorMsg = 'Vous n\'êtes plus connecté. Veuillez rafraîchir la page et vous reconnecter.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        
                        previewContainer.html('<div class="text-center text-muted">'+
                            '<i class="mdi mdi-alert-circle-outline mdi-48px mb-2 text-danger"></i>'+
                            '<p>Impossible de charger l\'aperçu</p>'+
                            '<small>' + errorMsg + '</small>'+
                            '<div class="mt-2"><button class="btn btn-sm btn-outline-primary reload-preview">Réessayer</button></div></div>');
                            
                        // Ajouter un gestionnaire pour le bouton de rechargement
                        $('.reload-preview').on('click', function(e) {
                            e.preventDefault();
                            loadCardPreviews(cardId, true);
                        });
                    }
                });
            });
        }
        
        // Activer les explications pour l'impression recto-verso manuelle
        $('#print_side_both').on('change', function() {
            if ($(this).is(':checked')) {
                $('#duplex-warning').slideDown();
            }
        });
        
        $('#print_side_front, #print_side_back').on('change', function() {
            if ($(this).is(':checked')) {
                $('#duplex-warning').slideUp();
            }
        });
        
        // Vérifier l'état initial
        if ($('#print_side_both').is(':checked')) {
            $('#duplex-warning').show();
        } else {
            $('#duplex-warning').hide();
        }
        
        // Gérer l'impression des instructions
        $('#printInstructions').on('click', function(e) {
            e.preventDefault();
            const modalContent = $('.modal-body').html();
            const printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>Instructions d\'impression recto-verso</title>');
            printWindow.document.write('<link href="{{ asset("assets/vendor/css/core.css") }}" rel="stylesheet">');
            printWindow.document.write('<link href="{{ asset("assets/css/demo.css") }}" rel="stylesheet">');
            printWindow.document.write('</head><body class="p-5">');
            printWindow.document.write('<h2 class="mb-4">Instructions d\'impression recto-verso</h2>');
            printWindow.document.write(modalContent);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            
            // Déclencher l'impression après le chargement complet
            printWindow.onload = function() {
                printWindow.print();
                // printWindow.close(); // Option: fermer automatiquement après l'impression
            };
        });
    });
</script>
@endpush
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">🖨 Impression de Carte Consulaire</h4>
                            <p class="text-muted mb-0">Impression de la carte #{{ $card->card_number ?? 'Non attribué' }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('consular-cards.show', $card->id) }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour aux détails
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerte flash pour afficher les messages -->    
    @if(session('success'))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible" role="alert">
                    <h6 class="alert-heading d-flex align-items-center fw-bold mb-1">
                        <i class="mdi mdi-check-circle-outline me-2"></i>Succès
                    </h6>
                    <p class="mb-0">{{ session('success') }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <h6 class="alert-heading d-flex align-items-center fw-bold mb-1">
                        <i class="mdi mdi-alert-circle-outline me-2"></i>Erreur
                    </h6>
                    <p class="mb-0">{{ session('error') }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="mdi mdi-credit-card me-2"></i>Carte à imprimer</h5>
                    <div class="card-subtitle text-muted">{{ optional($printers->where('is_default', true)->first())->model ?? 'Imprimante non définie' }}</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('printing.cards.print', $card->id) }}">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-12 mb-3">
                                <h6 class="fw-bold">Aperçus</h6>
                                <p class="text-muted">Visualisez le recto et le verso de la carte à imprimer</p>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between border-bottom">
                                        <h6 class="card-title m-0">Recto</h6>
                                    </div>
                                    <div class="card-body text-center p-0">
                                        <div class="d-flex justify-content-center align-items-center py-4" style="height: 220px; background-color: #f9f9f9;">
                                            <div class="card-front-preview" data-card-id="{{ $card->id }}">
                                                <!-- Conteneur de l'aperçu du recto -->
                                                <div class="text-center text-muted loading-placeholder">
                                                    <i class="mdi mdi-refresh mdi-spin mdi-36px mb-2"></i>
                                                    <p>Chargement de l'aperçu...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between border-bottom">
                                        <h6 class="card-title m-0">Verso</h6>
                                    </div>
                                    <div class="card-body text-center p-0">
                                        <div class="d-flex justify-content-center align-items-center py-4" style="height: 220px; background-color: #f9f9f9;">
                                            <div class="card-back-preview" data-card-id="{{ $card->id }}">
                                                <!-- Conteneur de l'aperçu du verso -->
                                                <div class="text-center text-muted loading-placeholder">
                                                    <i class="mdi mdi-refresh mdi-spin mdi-36px mb-2"></i>
                                                    <p>Chargement de l'aperçu...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <h6 class="fw-bold">Options d'impression</h6>
                                <p class="text-muted">Sélectionnez l'imprimante et les paramètres d'impression</p>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-floating mb-0">
                                    <select id="printer_id" name="printer_id" class="form-select" aria-label="Sélection d'imprimante">
                                        @forelse($printers as $printer)
                                            <option value="{{ $printer->id }}" 
                                                {{ $printer->is_default ? 'selected' : '' }}>
                                                {{ $printer->name }} ({{ $printer->model }})
                                            </option>
                                        @empty
                                            <option value="" disabled>Aucune imprimante disponible</option>
                                        @endforelse
                                    </select>
                                    <label for="printer_id">Imprimante</label>
                                    @error('printer_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label d-block">Côté à imprimer</label>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="print_side" 
                                        id="print_side_both" value="both" checked>
                                    <label class="form-check-label" for="print_side_both">
                                        Complète (recto-verso)
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="print_side" 
                                        id="print_side_front" value="front">
                                    <label class="form-check-label" for="print_side_front">
                                        Recto
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="print_side" 
                                        id="print_side_back" value="back">
                                    <label class="form-check-label" for="print_side_back">
                                        Verso
                                    </label>
                                </div>
                                @error('print_side')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info border-0 my-4" id="duplex-warning" style="display: none;">
                            <h6 class="alert-heading mb-2 d-flex align-items-center">
                                <i class="mdi mdi-alert-circle-outline me-2"></i>
                                Impression recto-verso manuelle
                            </h6>
                            <p class="mb-2">
                                Votre imprimante ne prend pas en charge l'impression recto-verso automatique. 
                                Le recto et le verso seront imprimés séparément.
                            </p>
                            <p class="mb-1">Veuillez suivre les instructions à l'écran pour retourner manuellement la carte.</p>
                            <button type="button" class="btn btn-sm btn-outline-info mt-2" data-bs-toggle="modal" data-bs-target="#duplexInstructionsModal">
                                <i class="mdi mdi-file-document-outline me-1"></i>
                                Voir les instructions détaillées
                            </button>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-12 d-flex flex-wrap gap-2 justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    <span class="mdi mdi-printer-outline me-1"></span>
                                    Imprimer
                                </button>
                                
                                @if($card->citizen && $card->citizen->phone)
                                <button type="button" id="sendWhatsAppBtn" class="btn btn-success">
                                    <span class="mdi mdi-whatsapp me-1"></span>
                                    Envoyer par WhatsApp
                                </button>
                                @else
                                <button type="button" class="btn btn-success" disabled title="Le citoyen n'a pas de numéro de téléphone">
                                    <span class="mdi mdi-whatsapp me-1"></span>
                                    Envoyer par WhatsApp
                                </button>
                                @endif
                                
                                <button type="button" id="previewCardBtn" class="btn btn-info">
                                    <span class="mdi mdi-magnify-plus-outline me-1"></span>
                                    Aperçu
                                </button>
                                
                                <a href="{{ route('consular-cards.show', $card->id) }}" class="btn btn-secondary">
                                    <span class="mdi mdi-eye-outline me-1"></span>
                                    Détails
                                </a>
                                
                                <a href="{{ route('consular-cards.index') }}" class="btn btn-outline-secondary">
                                    <span class="mdi mdi-close me-1"></span>
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <!-- Informations de la carte -->
            <div class="card card-action mb-4">
                <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0"><i class="mdi mdi-card-bulleted-outline me-2"></i>Informations</h5>
                    <div class="card-actions">
                        <span class="badge bg-label-{{ $card->status_color }}">{{ $card->status_label }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-label-primary rounded p-2 me-2"><i class="mdi mdi-pound-box mdi-20px"></i></span>
                            <div>
                                <h6 class="mb-0 text-muted">Numéro de carte</h6>
                                <span>{{ $card->card_number }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-label-success rounded p-2 me-2"><i class="mdi mdi-account mdi-20px"></i></span>
                            <div>
                                <h6 class="mb-0 text-muted">Citoyen</h6>
                                <span>{{ $card->citizen->full_name }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-label-warning rounded p-2 me-2"><i class="mdi mdi-calendar-check mdi-20px"></i></span>
                            <div>
                                <h6 class="mb-0 text-muted">Validité</h6>
                                <span>Du {{ $card->issue_date->format('d/m/Y') }} au {{ $card->expiry_date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($card->approved_by)
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-label-info rounded p-2 me-2"><i class="mdi mdi-check-decagram mdi-20px"></i></span>
                            <div>
                                <h6 class="mb-0 text-muted">Approbation</h6>
                                <span>{{ optional($card->approvedBy)->name }} - {{ $card->approved_at ? $card->approved_at->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Actions rapides -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Actions rapides</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('consular-cards.show', $card->id) }}" class="btn btn-outline-primary d-flex align-items-center">
                            <i class="mdi mdi-eye-outline me-2"></i>
                            <span>Voir les détails</span>
                        </a>
                        <a href="{{ route('consular-cards.edit', $card->id) }}" class="btn btn-outline-secondary d-flex align-items-center">
                            <i class="mdi mdi-pencil-outline me-2"></i>
                            <span>Modifier</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Historique d'impression -->
            @if($recentJobs->isNotEmpty())
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0"><i class="mdi mdi-history me-2"></i>Historique d'impression</h5>
                    <div class="badge bg-label-primary rounded-pill">{{ $recentJobs->count() }}</div>
                </div>
                
                <div class="card-body px-0 pb-1">
                    <ul class="list-group list-group-flush">
                        @foreach($recentJobs as $job)
                        <li class="list-group-item px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-label-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'info') }} me-2">
                                        <i class="mdi {{ $job->status === 'completed' ? 'mdi-check' : ($job->status === 'failed' ? 'mdi-alert' : 'mdi-clock-outline') }} me-1"></i>
                                        {{ ucfirst($job->status) }}
                                    </span>
                                    <span>{{ $job->name }}</span>
                                </div>
                                <small class="text-muted">{{ $job->created_at->diffForHumans() }}</small>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

<!-- Modal d'aperçu de la carte -->
<div class="modal fade" id="previewCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu de la carte consulaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="card-title m-0">Recto</h6>
                            </div>
                            <div class="card-body p-0 d-flex justify-content-center">
                                <img id="frontPreviewImg" src="" alt="Recto de la carte" class="img-fluid card-preview-image">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="card-title m-0">Verso</h6>
                            </div>
                            <div class="card-body p-0 d-flex justify-content-center">
                                <img id="backPreviewImg" src="" alt="Verso de la carte" class="img-fluid card-preview-image">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title m-0">Informations</h6>
                            </div>
                            <div class="card-body pt-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Numéro:</strong> <span id="previewCardNumber"></span></p>
                                        <p class="mb-1"><strong>Citoyen:</strong> <span id="previewCitizenName"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Date d'émission:</strong> <span id="previewIssueDate"></span></p>
                                        <p class="mb-1"><strong>Date d'expiration:</strong> <span id="previewExpiryDate"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast pour les notifications -->
<div class="bs-toast toast toast-placement-ex m-2 bg-primary top-0 end-0" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class="mdi mdi-bell-outline me-2"></i>
        <div class="me-auto fw-semibold" id="toastTitle">Notification</div>
        <small>À l'instant</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body" id="toastMessage"></div>
</div>

@section('page-script')
<script>
    // Ajouter du CSS pour la modal d'aperçu
    document.head.insertAdjacentHTML('beforeend', `
        <style>
            .card-preview-image {
                max-height: 300px;
                width: auto;
            }
            
            .bs-toast {
                position: fixed;
                z-index: 1090;
            }
        </style>
    `);
    document.addEventListener('DOMContentLoaded', function() {
        const printerSelect = document.getElementById('printer_id');
        const printSideBoth = document.getElementById('print_side_both');
        const duplexWarning = document.getElementById('duplex-warning');
        
        // Liste des imprimantes qui supportent l'impression recto-verso
        const duplexPrinters = @json($printers->filter(function($printer) {
            return isset($printer->settings['duplex']) && $printer->settings['duplex'] === true;
        })->pluck('id'));
        
        // Fonction pour vérifier si l'imprimante sélectionnée supporte l'impression recto-verso
        function checkDuplexSupport() {
            const selectedPrinterId = printerSelect.value;
            const supportsDuplex = duplexPrinters.includes(parseInt(selectedPrinterId));
            
            if (printSideBoth.checked && !supportsDuplex) {
                duplexWarning.style.display = 'block';
            } else {
                duplexWarning.style.display = 'none';
            }
        }
        
        // Vérifier au chargement de la page
        checkDuplexSupport();
        
        // Vérifier quand l'imprimante change
        printerSelect.addEventListener('change', checkDuplexSupport);
        
        // Vérifier quand l'option d'impression change
        const printSideOptions = document.querySelectorAll('input[name="print_side"]');
        printSideOptions.forEach(option => {
            option.addEventListener('change', checkDuplexSupport);
        });
        
        // Initialisation de la modal d'aperçu
        const previewModal = new bootstrap.Modal(document.getElementById('previewCardModal'));
        
        // Toast pour les notifications
        const toastEl = document.querySelector('.bs-toast');
        const toast = toastEl ? new bootstrap.Toast(toastEl) : null;
        
        // Fonction pour afficher les notifications
        function showToast(title, message, type = 'primary') {
            if (!toast) return;
            
            const toastElement = document.querySelector('.bs-toast');
            toastElement.classList.remove('bg-primary', 'bg-success', 'bg-danger', 'bg-warning');
            toastElement.classList.add(`bg-${type}`);
            document.getElementById('toastTitle').textContent = title;
            document.getElementById('toastMessage').textContent = message;
            toast.show();
        }
        
        // Bouton d'envoi WhatsApp
        const sendWhatsAppBtn = document.getElementById('sendWhatsAppBtn');
        if (sendWhatsAppBtn) {
            sendWhatsAppBtn.addEventListener('click', function() {
                const button = this;
                const originalText = button.innerHTML;
                
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Envoi en cours...';
                
                fetch('{{ route("printing.cards.send-whatsapp", $card->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    showToast('Succès', data.message, 'success');
                })
                .catch(error => {
                    let errorMessage = 'Une erreur est survenue lors de l\'envoi';
                    showToast('Erreur', errorMessage, 'danger');
                })
                .finally(() => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                });
            });
        }
        
        // Bouton de prévisualisation
        const previewCardBtn = document.getElementById('previewCardBtn');
        if (previewCardBtn) {
            previewCardBtn.addEventListener('click', function() {
                const button = this;
                const originalText = button.innerHTML;
                
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Chargement...';
                
                fetch('{{ route("printing.cards.preview", $card->id) }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mise à jour des images
                        const frontPreviewImg = document.getElementById('frontPreviewImg');
                        const backPreviewImg = document.getElementById('backPreviewImg');
                        
                        if (data.frontImage) {
                            frontPreviewImg.src = data.frontImage;
                            frontPreviewImg.closest('.card').style.display = 'block';
                        } else {
                            frontPreviewImg.closest('.card').style.display = 'none';
                        }
                        
                        if (data.backImage) {
                            backPreviewImg.src = data.backImage;
                            backPreviewImg.closest('.card').style.display = 'block';
                        } else {
                            backPreviewImg.closest('.card').style.display = 'none';
                        }
                        
                        // Mise à jour des infos de la carte
                        document.getElementById('previewCardNumber').textContent = data.card.card_number;
                        document.getElementById('previewCitizenName').textContent = data.card.citizen_name;
                        document.getElementById('previewIssueDate').textContent = data.card.issue_date || 'Non définie';
                        document.getElementById('previewExpiryDate').textContent = data.card.expiry_date || 'Non définie';
                        
                        // Afficher la modal
                        previewModal.show();
                    } else {
                        showToast('Erreur', data.message, 'danger');
                    }
                })
                .catch(error => {
                    let errorMessage = 'Une erreur est survenue lors du chargement de l\'aperçu';
                    showToast('Erreur', errorMessage, 'danger');
                })
                .finally(() => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                });
            });
        }
    });
</script>
@endsection
