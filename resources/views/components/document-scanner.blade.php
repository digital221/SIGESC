@props([
    'inputId' => 'document_scan',
    'inputName' => 'document_scan',
    'title' => 'Scanner le document',
    'description' => 'Utilisez votre caméra pour scanner le document',
    'acceptedFormats' => '.pdf,.jpg,.jpeg,.png',
    'maxSize' => '5MB',
    'required' => false,
    'currentFile' => null
])

<div class="card border border-warning">
    <div class="card-header bg-label-warning">
        <h6 class="mb-0">
            <i class="mdi mdi-file-document-outline me-2"></i>
            {{ $title }} {{ $required ? '(OBLIGATOIRE)' : '(optionnel)' }}
        </h6>
    </div>
    <div class="card-body">
        <div class="text-center">
            @if($currentFile)
                <div class="mb-3">
                    <div class="alert alert-info">
                        <i class="mdi mdi-file-check me-2"></i>
                        Document actuel:
                        <a href="{{ Storage::url($currentFile) }}" target="_blank" class="fw-bold">
                            Voir le document
                        </a>
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <i class="mdi mdi-file-document-plus mdi-48px text-warning"></i>
            </div>

            <h6 class="mb-2">{{ $currentFile ? 'Remplacer le document' : $title }}</h6>
            <p class="text-muted mb-3">
                {{ $description }} {{ $required ? '(OBLIGATOIRE)' : '' }}<br>
                <small>(Formats acceptés: {{ str_replace(['.', ','], ['', ', '], strtoupper($acceptedFormats)) }} - Taille max: {{ $maxSize }})</small>
            </p>

            <!-- Hidden file input -->
            <input type="file"
                   id="{{ $inputId }}"
                   name="{{ $inputName }}"
                   class="form-control @error($inputName) is-invalid @enderror"
                   accept="{{ $acceptedFormats }}"
                   style="display: none;">

            <!-- Action buttons -->
            <div class="d-flex gap-2 justify-content-center mb-3">
                <button type="button" class="btn btn-warning" onclick="document.getElementById('{{ $inputId }}').click()">
                    <i class="mdi mdi-file-upload me-2"></i>Choisir fichier
                </button>
                <button type="button" class="btn btn-success" id="{{ $inputId }}_camera_btn">
                    <i class="mdi mdi-camera me-2"></i>Prendre photo
                </button>
                <button type="button" class="btn btn-info" id="{{ $inputId }}_scan_btn">
                    <i class="mdi mdi-scanner me-2"></i>Scanner document
                </button>
            </div>

            <!-- Preview area -->
            <div id="{{ $inputId }}_preview" class="mt-3" style="display: none;">
                <div class="alert alert-success">
                    <i class="mdi mdi-check-circle me-2"></i>
                    <span id="{{ $inputId }}_filename"></span>
                </div>
                <div id="{{ $inputId }}_image_preview" class="mt-2" style="display: none;">
                    <img id="{{ $inputId }}_img" src="" alt="Aperçu du document"
                         class="img-fluid rounded border" style="max-height: 200px;">
                </div>
            </div>

            @error($inputName)
                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputId = '{{ $inputId }}';
    const maxSizeBytes = {{ $maxSize === '5MB' ? '5 * 1024 * 1024' : '2 * 1024 * 1024' }};
    const acceptedTypes = {!! json_encode(explode(',', str_replace('.', '', $acceptedFormats))) !!};

    // File input handling
    document.getElementById(inputId).addEventListener('change', function(e) {
        handleFileSelection(e.target.files[0], inputId, maxSizeBytes, acceptedTypes);
    });

    // Camera button
    document.getElementById(inputId + '_camera_btn').addEventListener('click', function() {
        openCameraModal(inputId);
    });

    // Scanner button
    document.getElementById(inputId + '_scan_btn').addEventListener('click', function() {
        // Vérifier si nous sommes sur HTTP et pas localhost
        const isInsecureOrigin = window.location.protocol === 'http:' && 
                               window.location.hostname !== 'localhost' && 
                               window.location.hostname !== '127.0.0.1';
        
        if (isInsecureOrigin) {
            // Afficher un message d'erreur convivial avec des alternatives
            Swal.fire({
                title: 'Scan avancé impossible',
                html: `
                    <p>Votre navigateur ne peut pas accéder au scanner avancé car l'application est chargée via HTTP.</p>
                    <p>Alternatives :</p>
                    <ul class="text-start">
                        <li>Utilisez le bouton "Choisir fichier" pour télécharger un document existant</li>
                        <li>Prenez une photo du document avec votre appareil et téléchargez-la</li>
                        <li>Accédez à l'application via <code>https://</code> ou <code>localhost</code></li>
                    </ul>
                `,
                icon: 'info',
                confirmButtonText: 'Compris'
            });
        } else {
            openDocumentScanner(inputId);
        }
    });
});

function handleFileSelection(file, inputId, maxSizeBytes, acceptedTypes) {
    const preview = document.getElementById(inputId + '_preview');
    const filename = document.getElementById(inputId + '_filename');
    const imagePreview = document.getElementById(inputId + '_image_preview');
    const img = document.getElementById(inputId + '_img');

    if (file) {
        // Validate file type
        const fileExtension = file.name.split('.').pop().toLowerCase();
        const validTypes = acceptedTypes.concat(['pdf', 'jpg', 'jpeg', 'png']);

        if (!validTypes.includes(fileExtension)) {
            alert('Veuillez sélectionner un fichier valide (' + acceptedTypes.join(', ').toUpperCase() + ')');
            document.getElementById(inputId).value = '';
            return;
        }

        // Validate file size
        if (file.size > maxSizeBytes) {
            alert('La taille du fichier ne doit pas dépasser ' + (maxSizeBytes / (1024 * 1024)) + 'MB');
            document.getElementById(inputId).value = '';
            return;
        }

        filename.textContent = file.name;
        preview.style.display = 'block';

        // Show image preview for image files
        if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    } else {
        preview.style.display = 'none';
        imagePreview.style.display = 'none';
    }
}

function openCameraModal(inputId) {
    // Vérifier si nous sommes sur HTTP et pas localhost
    const isInsecureOrigin = window.location.protocol === 'http:' && 
                           window.location.hostname !== 'localhost' && 
                           window.location.hostname !== '127.0.0.1';
                    
    if (isInsecureOrigin) {
        // Afficher un message d'erreur convivial avec des alternatives
        Swal.fire({
            title: 'Accès à la caméra impossible',
            html: `
                <p>Votre navigateur ne peut pas accéder à la caméra car l'application est chargée via HTTP.</p>
                <p>Alternatives :</p>
                <ul class="text-start">
                    <li>Utilisez le bouton "Choisir fichier" pour télécharger une photo existante</li>
                    <li>Accédez à l'application via <code>https://</code> ou <code>localhost</code></li>
                    <li>Prenez une photo avec votre appareil photo et téléchargez-la</li>
                </ul>
            `,
            icon: 'info',
            confirmButtonText: 'Compris'
        });
        return;
    }
    
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        // Create modal
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('aria-labelledby', 'cameraModalLabel' + inputId);
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('role', 'dialog');
        modal.innerHTML = `
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cameraModalLabel${inputId}">
                            <i class="mdi mdi-camera me-2"></i>Prendre une photo du document
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="position-relative">
                            <video id="camera-video" autoplay style="width: 100%; max-width: 500px; border-radius: 8px;"></video>
                            <canvas id="camera-canvas" style="display: none;"></canvas>
                        </div>
                        <div class="mt-3">
                            <button type="button" class="btn btn-primary" id="capture-btn">
                                <i class="mdi mdi-camera me-2"></i>Capturer
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Annuler
                            </button>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="mdi mdi-information me-1"></i>
                                Positionnez le document dans le cadre et cliquez sur "Capturer"
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        const modalInstance = new bootstrap.Modal(modal, {
            backdrop: 'static',
            keyboard: true
        });

        // Prevent aria-hidden issues
        modal.addEventListener('shown.bs.modal', function() {
            this.removeAttribute('aria-hidden');
        });

        modalInstance.show();

        // Access camera
        navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 1280 },
                height: { ideal: 720 },
                facingMode: 'environment' // Use back camera if available
            }
        })
        .then(function(stream) {
            const video = modal.querySelector('#camera-video');
            video.srcObject = stream;

            // Capture button
            modal.querySelector('#capture-btn').addEventListener('click', function() {
                const canvas = modal.querySelector('#camera-canvas');
                const context = canvas.getContext('2d');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0);

                // Convert to blob and create file
                canvas.toBlob(function(blob) {
                    const file = new File([blob], 'document_scan_' + Date.now() + '.jpg', { type: 'image/jpeg' });

                    // Create a new FileList-like object
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    document.getElementById(inputId).files = dt.files;

                    // Trigger change event
                    document.getElementById(inputId).dispatchEvent(new Event('change'));

                    modalInstance.hide();
                }, 'image/jpeg', 0.8);
            });

            // Clean up when modal is closed
            modal.addEventListener('hidden.bs.modal', function() {
                stream.getTracks().forEach(track => track.stop());
                document.body.removeChild(modal);
            });
        })
        .catch(function(err) {
            console.error('Erreur d\'accès à la caméra:', err);
            alert('Impossible d\'accéder à la caméra. Veuillez vérifier les permissions.');
            modalInstance.hide();
        });
    } else {
        alert('Votre navigateur ne supporte pas l\'accès à la caméra.');
    }
}

function openDocumentScanner(inputId) {
    // Advanced document scanner with edge detection
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('aria-labelledby', 'scannerModalLabel' + inputId);
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('role', 'dialog');
        modal.innerHTML = `
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="scannerModalLabel${inputId}">
                            <i class="mdi mdi-scanner me-2"></i>Scanner de documents avancé
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="position-relative">
                                    <video id="scanner-video" autoplay style="width: 100%; border-radius: 8px;"></video>
                                    <canvas id="scanner-canvas" style="display: none;"></canvas>
                                    <!-- Document detection overlay -->
                                    <div id="document-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none;">
                                        <svg style="width: 100%; height: 100%;">
                                            <rect id="detection-rect" x="10%" y="10%" width="80%" height="80%"
                                                  fill="none" stroke="#00ff00" stroke-width="3" stroke-dasharray="10,5" opacity="0.8"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="mdi mdi-cog me-2"></i>Options de scan
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Qualité</label>
                                            <select id="quality-select" class="form-select">
                                                <option value="0.9">Haute qualité</option>
                                                <option value="0.8" selected>Qualité standard</option>
                                                <option value="0.6">Qualité réduite</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="auto-enhance" checked>
                                                <label class="form-check-label" for="auto-enhance">
                                                    Amélioration automatique
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="edge-detection">
                                                <label class="form-check-label" for="edge-detection">
                                                    Détection des bords
                                                </label>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary w-100" id="scanner-capture-btn">
                                            <i class="mdi mdi-camera me-2"></i>Scanner le document
                                        </button>
                                        <button type="button" class="btn btn-secondary w-100 mt-2" data-bs-dismiss="modal">
                                            Annuler
                                        </button>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="alert alert-info">
                                        <i class="mdi mdi-information me-2"></i>
                                        <strong>Conseils :</strong>
                                        <ul class="mb-0 mt-2">
                                            <li>Placez le document sur une surface plane</li>
                                            <li>Assurez-vous d'un bon éclairage</li>
                                            <li>Évitez les ombres</li>
                                            <li>Tenez l'appareil stable</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        const modalInstance = new bootstrap.Modal(modal, {
            backdrop: 'static',
            keyboard: true
        });

        // Prevent aria-hidden issues
        modal.addEventListener('shown.bs.modal', function() {
            this.removeAttribute('aria-hidden');
        });

        modalInstance.show();

        // Access camera with higher resolution for scanning
        navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 1920 },
                height: { ideal: 1080 },
                facingMode: 'environment'
            }
        })
        .then(function(stream) {
            const video = modal.querySelector('#scanner-video');
            video.srcObject = stream;

            // Scanner capture button
            modal.querySelector('#scanner-capture-btn').addEventListener('click', function() {
                const canvas = modal.querySelector('#scanner-canvas');
                const context = canvas.getContext('2d');
                const quality = parseFloat(modal.querySelector('#quality-select').value);
                const autoEnhance = modal.querySelector('#auto-enhance').checked;

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0);

                // Apply enhancements if enabled
                if (autoEnhance) {
                    enhanceDocument(canvas, context);
                }

                // Convert to blob and create file
                canvas.toBlob(function(blob) {
                    const file = new File([blob], 'document_scan_' + Date.now() + '.jpg', { type: 'image/jpeg' });

                    const dt = new DataTransfer();
                    dt.items.add(file);
                    document.getElementById(inputId).files = dt.files;

                    document.getElementById(inputId).dispatchEvent(new Event('change'));
                    modalInstance.hide();
                }, 'image/jpeg', quality);
            });

            modal.addEventListener('hidden.bs.modal', function() {
                stream.getTracks().forEach(track => track.stop());
                document.body.removeChild(modal);
            });
        })
        .catch(function(err) {
            console.error('Erreur d\'accès à la caméra:', err);
            alert('Impossible d\'accéder à la caméra pour le scanner.');
            modalInstance.hide();
        });
    } else {
        alert('Votre navigateur ne supporte pas cette fonctionnalité de scan avancé.');
    }
}

function enhanceDocument(canvas, context) {
    // Basic document enhancement
    const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
    const data = imageData.data;

    // Increase contrast and brightness
    for (let i = 0; i < data.length; i += 4) {
        // Increase contrast
        data[i] = Math.min(255, Math.max(0, (data[i] - 128) * 1.2 + 128));     // Red
        data[i + 1] = Math.min(255, Math.max(0, (data[i + 1] - 128) * 1.2 + 128)); // Green
        data[i + 2] = Math.min(255, Math.max(0, (data[i + 2] - 128) * 1.2 + 128)); // Blue

        // Increase brightness slightly
        data[i] = Math.min(255, data[i] + 10);
        data[i + 1] = Math.min(255, data[i + 1] + 10);
        data[i + 2] = Math.min(255, data[i + 2] + 10);
    }

    context.putImageData(imageData, 0, 0);
}
</script>
@endpush
