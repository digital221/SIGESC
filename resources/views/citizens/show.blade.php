@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Détails du Citoyen')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">👤 Détails du Citoyen</h4>
                            <p class="text-muted mb-0">Informations complètes et cartes consulaires</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('citizens.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <a href="{{ route('citizens.edit', $citizen) }}" class="btn btn-primary">
                                <i class="mdi mdi-pencil me-1"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations personnelles -->
        <div class="col-xl-4 col-lg-5 col-md-5">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="user-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            @if($citizen->photo_path)
                                <img class="img-fluid rounded mb-3 pt-1 mt-4" src="{{ Storage::url($citizen->photo_path) }}"
                                    height="120" width="120" alt="Photo du citoyen"
                                    style="cursor: pointer;"
                                    onclick="showDocument('{{ Storage::url($citizen->photo_path) }}', false)"
                                    title="Cliquez pour agrandir" />
                            @else
                                <div class="avatar avatar-xl mb-3">
                                    <div class="avatar-initial bg-label-primary rounded-circle fs-2">
                                        {{ strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)) }}
                                    </div>
                                </div>
                            @endif
                            <div class="user-info text-center">
                                <h4 class="mb-2">{{ $citizen->first_name }} {{ $citizen->last_name }}</h4>
                                <div class="mb-2">
                                    @if($citizen->registration_number)
                                        <span class="badge bg-label-primary fs-6 mb-1">{{ $citizen->registration_number }}</span><br>
                                    @endif
                                    <span class="badge bg-label-secondary">{{ $citizen->citizen_code }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around flex-wrap mt-4 pt-3 pb-4 border-bottom">
                        <div class="d-flex align-items-start me-4 mt-3 gap-2">
                            <span class="badge bg-label-primary p-2 rounded">
                                <i class="mdi mdi-credit-card mdi-20px"></i>
                            </span>
                            <div>
                                <p class="mb-0 fw-medium">{{ $citizen->consularCards->count() }}</p>
                                <small>Cartes</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mt-3 gap-2">
                            <span class="badge bg-label-primary p-2 rounded">
                                <i class="mdi mdi-calendar mdi-20px"></i>
                            </span>
                            <div>
                                <p class="mb-0 fw-medium">{{ \Carbon\Carbon::parse($citizen->date_of_birth)->age }}</p>
                                <small>Ans</small>
                            </div>
                        </div>
                    </div>
                    <h5 class="pb-2 border-bottom mb-4">Détails</h5>
                    <div class="info-container">
                        <ul class="list-unstyled">
                            @if($citizen->registration_number)
                                <li class="mb-3">
                                    <span class="fw-medium me-2">Numéro consulaire:</span>
                                    <span class="badge bg-primary">{{ $citizen->registration_number }}</span>
                                </li>
                            @endif
                            <li class="mb-3">
                                <span class="fw-medium me-2">Nom complet:</span>
                                <span>{{ $citizen->first_name }} {{ $citizen->last_name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Email:</span>
                                <span>{{ $citizen->email ?? 'Non renseigné' }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Téléphone:</span>
                                <span>{{ $citizen->phone ?? 'Non renseigné' }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Date de naissance:</span>
                                <span>{{ \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Lieu de naissance:</span>
                                <span>{{ $citizen->place_of_birth }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Nationalité:</span>
                                <span>{{ $citizen->nationality }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Sexe:</span>
                                <span>{{ $citizen->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Groupe sanguin:</span>
                                <span class="badge bg-label-danger">{{ $citizen->blood_group ?? 'Non renseigné' }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Statut:</span>
                                <span id="citizen-status-badge" class="badge bg-label-{{ $citizen->is_active ? 'success' : 'warning' }}">
                                    {{ $citizen->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                                @can('edit_citizens')
                                    <button type="button" class="btn btn-sm btn-outline-{{ $citizen->is_active ? 'warning' : 'success' }} ms-2" 
                                            onclick="toggleCitizenStatus({{ $citizen->id }}, {{ $citizen->is_active ? 'false' : 'true' }})">
                                        <i class="mdi mdi-{{ $citizen->is_active ? 'pause' : 'play' }} me-1"></i>
                                        {{ $citizen->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                @endcan
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations détaillées -->
        <div class="col-xl-8 col-lg-7 col-md-7">
            <!-- Informations d'identité -->
            <div class="card mb-4">
                <h5 class="card-header">📋 Informations d'identité</h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Numéro de passeport</label>
                                <p class="form-control-static">{{ $citizen->passport_number ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Date d'émission du passeport</label>
                                <p class="form-control-static">{{ $citizen->passport_issue_date ? \Carbon\Carbon::parse($citizen->passport_issue_date)->format('d/m/Y') : 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Date d'expiration du passeport</label>
                                <p class="form-control-static">
                                    @if($citizen->passport_expiry)
                                        {{ \Carbon\Carbon::parse($citizen->passport_expiry)->format('d/m/Y') }}
                                        @if(\Carbon\Carbon::parse($citizen->passport_expiry)->isPast())
                                            <span class="badge bg-label-danger ms-2">Expiré</span>
                                        @elseif(
                                            \Carbon\Carbon::parse($citizen->passport_expiry)->isFuture() &&
                                            \Carbon\Carbon::now()->diffInMonths(\Carbon\Carbon::parse($citizen->passport_expiry), false) < 6
                                        )
                                            <span class="badge bg-label-warning ms-2">Expire bientôt</span>
                                        @endif
                                    @else
                                        Non renseigné
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Lieu d'émission</label>
                                <p class="form-control-static">{{ $citizen->passport_issue_place ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Document scanné</label>
                                <p class="form-control-static">
                                    @if($citizen->passport_scan_path)
                                        @php
                                            $fileExtension = pathinfo($citizen->passport_scan_path, PATHINFO_EXTENSION);
                                            $isPdf = strtolower($fileExtension) === 'pdf';
                                            $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png']);
                                        @endphp
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="showDocument('{{ Storage::url($citizen->passport_scan_path) }}', {{ $isPdf ? 'true' : 'false' }})">
                                            <i class="mdi mdi-{{ $isPdf ? 'file-pdf-box' : 'image' }} me-1"></i>Voir le document
                                        </button>
                                        <a href="{{ Storage::url($citizen->passport_scan_path) }}" download class="btn btn-sm btn-outline-secondary ms-1">
                                            <i class="mdi mdi-download me-1"></i>Télécharger
                                        </a>
                                    @else
                                        <span class="text-muted">Aucun document scanné</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Numéro CNI</label>
                                <p class="form-control-static">{{ $citizen->cni_number ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Profession</label>
                                <p class="form-control-static">{{ $citizen->profession ?? 'Non renseignée' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations familiales -->
            <div class="card mb-4">
                <h5 class="card-header">👨‍👩‍👧‍👦 Informations familiales</h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Nom du père</label>
                                <p class="form-control-static">{{ $citizen->father_name ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Nom de la mère</label>
                                <p class="form-control-static">{{ $citizen->mother_name ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Statut matrimonial</label>
                                <p class="form-control-static">
                                    @if($citizen->marital_status)
                                        @switch($citizen->marital_status)
                                            @case('single')
                                                Célibataire
                                                @break
                                            @case('married')
                                                Marié(e)
                                                @break
                                            @case('divorced')
                                                Divorcé(e)
                                                @break
                                            @case('widowed')
                                                Veuf/Veuve
                                                @break
                                            @default
                                                {{ $citizen->marital_status }}
                                        @endswitch
                                    @else
                                        Non renseigné
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Contact d'urgence</label>
                                <p class="form-control-static">
                                    @if($citizen->emergency_contact_name)
                                        {{ $citizen->emergency_contact_name }}
                                        @if($citizen->emergency_contact_phone)
                                            <br><small class="text-muted">{{ $citizen->emergency_contact_phone }}</small>
                                        @endif
                                    @else
                                        Non renseigné
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Adresse -->
            <div class="card mb-4">
                <h5 class="card-header">🏠 Adresse de résidence</h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Adresse complète</label>
                                <p class="form-control-static">{{ $citizen->address ?? 'Non renseignée' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Adresse à l'étranger</label>
                                <p class="form-control-static">{{ $citizen->address_abroad ?? 'Non renseignée' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Code postal</label>
                                <p class="form-control-static">{{ $citizen->postal_code ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Pays de résidence</label>
                                <p class="form-control-static">{{ $citizen->country ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cartes consulaires -->
            <div class="card">
                <h5 class="card-header d-flex justify-content-between align-items-center">
                    🎫 Cartes consulaires
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary">{{ $citizen->consularCards->count() }}</span>
                        @if($citizen->consularCards->whereIn('status', ['pending', 'approved', 'printed', 'delivered'])->count() == 0)
                            <button type="button" class="btn btn-sm btn-success" onclick="createCardAutomatic({{ $citizen->id }})">
                                <i class="mdi mdi-plus me-1"></i>Créer carte automatique
                            </button>
                        @endif
                    </div>
                </h5>
                <div class="card-body">
                    @if($citizen->consularCards->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Date de demande</th>
                                        <th>Validité</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($citizen->consularCards as $card)
                                        <tr>
                                            <td>
                                                <span class="fw-medium">{{ $card->card_number ?? 'Non attribué' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-capitalize">{{ $card->card_type }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'mdi-clock-outline', 'text' => 'En attente'],
                                                        'approved' => ['class' => 'bg-success text-white', 'icon' => 'mdi-check-circle', 'text' => 'Approuvée'],
                                                        'printed' => ['class' => 'bg-info text-white', 'icon' => 'mdi-printer', 'text' => 'Imprimée'],
                                                        'delivered' => ['class' => 'bg-primary text-white', 'icon' => 'mdi-truck-delivery', 'text' => 'Livrée'],
                                                        'rejected' => ['class' => 'bg-danger text-white', 'icon' => 'mdi-close-circle', 'text' => 'Rejetée'],
                                                    ];
                                                    $config = $statusConfig[$card->status] ?? $statusConfig['pending'];
                                                @endphp
                                                <span class="badge {{ $config['class'] }}">
                                                    <i class="mdi {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <span>{{ $card->created_at->format('d/m/Y') }}</span><br>
                                                <small class="text-muted">{{ $card->created_at->diffForHumans() }}</small>
                                            </td>
                                            <td>
                                                @if($card->expiry_date)
                                                    <span>{{ \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') }}</span><br>
                                                    <small class="text-muted">
                                                        @if(\Carbon\Carbon::parse($card->expiry_date)->isPast())
                                                            <span class="text-danger">Expirée</span>
                                                        @else
                                                            Expire dans {{ \Carbon\Carbon::parse($card->expiry_date)->diffForHumans() }}
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="text-muted">Non définie</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown">
                                                        <i class="mdi mdi-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('consular-cards.show', $card) }}">
                                                            <i class="mdi mdi-eye-outline me-2"></i>Voir détails
                                                        </a>
                                                        @if($card->status === 'pending')
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="approveCard({{ $card->id }})">
                                                                <i class="mdi mdi-check me-2"></i>Approuver
                                                            </a>
                                                        @endif
                                                        @if($card->status === 'approved')
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                onclick="printCard({{ $card->id }})">
                                                                <i class="mdi mdi-printer me-2"></i>Imprimer
                                                            </a>
                                                            <a class="dropdown-item" href="{{ route('consular-cards.print-card', $card) }}">
                                                                <i class="mdi mdi-printer-3d me-2"></i>Impression recto-verso
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="mdi mdi-credit-card-off mdi-48px text-muted mb-3"></i>
                            <h6 class="text-muted">Aucune carte consulaire</h6>
                            <p class="text-muted mb-3">Ce citoyen n'a pas encore de carte consulaire.</p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-success" onclick="createCardAutomatic({{ $citizen->id }})">
                                    <i class="mdi mdi-magic-staff me-1"></i>Créer automatiquement
                                </button>
                                <a href="{{ route('consular-cards.create', ['citizen_id' => $citizen->id]) }}"
                                    class="btn btn-outline-primary">
                                    <i class="mdi mdi-plus me-1"></i>Créer manuellement
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Communication WhatsApp -->
            @if($citizen->phone)
            <div class="card">
                <h5 class="card-header d-flex align-items-center">
                    <i class="bx bxl-whatsapp me-2 text-success"></i>
                    Communication WhatsApp
                    <span class="badge bg-success ms-2">{{ $citizen->phone }}</span>
                </h5>
                <div class="card-body">
                    <div class="row">
                        <!-- Envoi de message personnalisé -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="mdi mdi-message-text me-1"></i>
                                        Message personnalisé
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form id="customMessageForm">
                                        @csrf
                                        <input type="hidden" name="citizen_id" value="{{ $citizen->id }}">
                                        <div class="mb-3">
                                            <label for="custom_message" class="form-label">Message</label>
                                            <textarea class="form-control" id="custom_message" name="message" rows="4" 
                                                      placeholder="Tapez votre message personnalisé..." required></textarea>
                                            <div class="form-text">Maximum 1000 caractères</div>
                                        </div>
                                        <button type="button" class="btn btn-success" onclick="sendCustomMessage()">
                                            <i class="bx bxl-whatsapp me-1"></i>
                                            Envoyer le message
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Demande de documents -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="mdi mdi-file-document-plus me-1"></i>
                                        Demande de documents
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form id="documentRequestForm">
                                        @csrf
                                        <input type="hidden" name="citizen_id" value="{{ $citizen->id }}">
                                        <div class="mb-3">
                                            <label for="document_type" class="form-label">Type de document</label>
                                            <select class="form-select" id="document_type" name="document_type" required>
                                                <option value="">Sélectionnez un document</option>
                                                <option value="passport_copy">Copie du passeport</option>
                                                <option value="birth_certificate">Acte de naissance</option>
                                                <option value="residence_proof">Justificatif de domicile</option>
                                                <option value="photo_identity">Photo d'identité</option>
                                                <option value="marriage_certificate">Certificat de mariage</option>
                                                <option value="divorce_certificate">Certificat de divorce</option>
                                                <option value="other">Autre document</option>
                                            </select>
                                        </div>
                                        <div class="mb-3" id="other_document_div" style="display: none;">
                                            <label for="other_document" class="form-label">Précisez le document</label>
                                            <input type="text" class="form-control" id="other_document" name="other_document" 
                                                   placeholder="Nom du document demandé">
                                        </div>
                                        <div class="mb-3">
                                            <label for="request_reason" class="form-label">Motif de la demande</label>
                                            <textarea class="form-control" id="request_reason" name="reason" rows="2" 
                                                      placeholder="Pourquoi ce document est-il nécessaire ?" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="deadline" class="form-label">Délai souhaité</label>
                                            <select class="form-select" id="deadline" name="deadline">
                                                <option value="urgent">Urgent (24h)</option>
                                                <option value="normal" selected>Normal (3-5 jours)</option>
                                                <option value="flexible">Flexible (1-2 semaines)</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-warning" onclick="sendDocumentRequest()">
                                            <i class="mdi mdi-file-document-plus me-1"></i>
                                            Demander le document
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Messages rapides -->
                    <div class="mt-4">
                        <h6 class="mb-3">
                            <i class="mdi mdi-lightning-bolt me-1"></i>
                            Messages rapides
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="sendQuickMessage('status_update')">
                                <i class="mdi mdi-information me-1"></i>
                                Mise à jour du statut
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="sendQuickMessage('appointment_reminder')">
                                <i class="mdi mdi-calendar me-1"></i>
                                Rappel de rendez-vous
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="sendQuickMessage('card_ready')">
                                <i class="mdi mdi-credit-card me-1"></i>
                                Carte prête
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="sendQuickMessage('missing_documents')">
                                <i class="mdi mdi-file-alert me-1"></i>
                                Documents manquants
                            </button>
                        </div>
                    </div>
                    
                    <!-- Historique des messages -->
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">
                                <i class="mdi mdi-history me-1"></i>
                                Historique des messages
                            </h6>
                            <a href="{{ route('citizens.whatsapp-history', $citizen) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="mdi mdi-eye me-1"></i>
                                Voir tout
                            </a>
                        </div>
                        <div id="message-history">
                            <!-- L'historique sera chargé ici via AJAX -->
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <p class="text-muted mt-2 mb-0">Chargement de l'historique...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-4">
                    <i class="mdi mdi-phone-off mdi-48px text-muted mb-3"></i>
                    <h6 class="text-muted">Communication WhatsApp indisponible</h6>
                    <p class="text-muted mb-3">Ce citoyen n'a pas de numéro de téléphone renseigné.</p>
                    <a href="{{ route('citizens.edit', $citizen) }}" class="btn btn-outline-primary">
                        <i class="mdi mdi-pencil me-1"></i>
                        Ajouter un numéro
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal pour afficher le document -->
    <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalLabel">
                        <i class="mdi mdi-file-document me-2"></i>Document scanné
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" style="min-height: 400px;">
                    <div id="documentContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <a id="documentDownloadBtn" href="#" download class="btn btn-primary">
                        <i class="mdi mdi-download me-1"></i>Télécharger
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function showDocument(url, isPdf) {
                const modal = new bootstrap.Modal(document.getElementById('documentModal'));
                const documentContent = document.getElementById('documentContent');
                const downloadBtn = document.getElementById('documentDownloadBtn');

                // Set download link
                downloadBtn.href = url;

                // Clear previous content
                documentContent.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>';

                if (isPdf) {
                    // For PDF files, use iframe
                    documentContent.innerHTML = `
                        <iframe src="${url}"
                                style="width: 100%; height: 70vh; border: none;"
                                frameborder="0">
                            <p>Votre navigateur ne peut pas afficher ce PDF.
                               <a href="${url}" target="_blank">Cliquez ici pour le télécharger</a>
                            </p>
                        </iframe>
                    `;
                } else {
                    // For images, use img tag
                    const img = new Image();
                    img.onload = function() {
                        documentContent.innerHTML = `
                            <img src="${url}"
                                 class="img-fluid"
                                 style="max-height: 70vh; cursor: zoom-in;"
                                 onclick="window.open('${url}', '_blank')"
                                 alt="Document scanné">
                        `;
                    };
                    img.onerror = function() {
                        documentContent.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="mdi mdi-alert-circle me-2"></i>
                                Impossible de charger le document.
                                <a href="${url}" target="_blank">Cliquez ici pour l'ouvrir dans un nouvel onglet</a>
                            </div>
                        `;
                    };
                    img.src = url;
                }

                modal.show();
            }

            function approveCard(cardId) {
                if (confirm('Êtes-vous sûr de vouloir approuver cette carte?')) {
                    fetch(`/consular-cards/${cardId}/approve`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('Erreur lors de l\'approbation');
                            }
                        });
                }
            }

            function printCard(cardId) {
                if (confirm('Envoyer cette carte en impression?')) {
                    fetch(`/consular-cards/${cardId}/print`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('Erreur lors de l\'envoi en impression');
                            }
                        });
                }
            }

                        function createCardAutomatic(citizenId) {
                // Show loading state
                const button = event.target;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Création...';
                button.disabled = true;

                // Check CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    alert('Erreur: Token CSRF manquant');
                    button.innerHTML = originalText;
                    button.disabled = false;
                    return;
                }

                fetch(`/citizens/${citizenId}/create-card-automatic`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Show success message with card details
                        const message = `✅ Carte créée avec succès!\n\n` +
                                      `📋 Numéro: ${data.card.card_number}\n` +
                                      `🎫 Type: ${data.card.card_type}\n` +
                                      `📅 Validité: ${data.card.validity_years} ans\n` +
                                      `📆 Expire le: ${data.card.expiry_date}\n\n` +
                                      `Voulez-vous voir les détails de la carte?`;

                        if (confirm(message)) {
                            window.location.href = data.redirect_url;
                        } else {
                            location.reload();
                        }
                    } else {
                        // Show error message
                        let errorMessage = '❌ Erreur lors de la création de la carte:\n\n' + data.message;

                        if (data.existing_card) {
                            errorMessage += `\n\nCarte existante: ${data.existing_card}`;
                        }

                        if (data.missing_fields) {
                            errorMessage += '\n\nInformations manquantes:\n• ' + data.missing_fields.join('\n• ');
                        }

                        alert(errorMessage);

                        // Reset button
                        button.innerHTML = originalText;
                        button.disabled = false;
                    }
                                })
                .catch(error => {
                    console.error('Error creating card:', error);

                    let errorMsg = '❌ Erreur lors de la création de la carte';
                    if (error.message.includes('HTTP')) {
                        errorMsg += '\n\nDétails: ' + error.message;
                    }

                    alert(errorMsg);

                    // Reset button
                    button.innerHTML = originalText;
                    button.disabled = false;
                });
            }

            // Gestion du changement de type de document
            document.getElementById('document_type')?.addEventListener('change', function() {
                const otherDiv = document.getElementById('other_document_div');
                if (this.value === 'other') {
                    otherDiv.style.display = 'block';
                    document.getElementById('other_document').required = true;
                } else {
                    otherDiv.style.display = 'none';
                    document.getElementById('other_document').required = false;
                }
            });

            // Fonction pour envoyer un message personnalisé
            function sendCustomMessage() {
                const form = document.getElementById('customMessageForm');
                const formData = new FormData(form);
                const btn = event.target;
                const originalText = btn.innerHTML;
                
                const message = document.getElementById('custom_message').value.trim();
                if (!message) {
                    alert('Veuillez saisir un message.');
                    return;
                }
                
                btn.disabled = true;
                btn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Envoi...';
                
                fetch('{{ route("citizens.send-whatsapp-message", $citizen) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        message: message,
                        type: 'custom'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Message envoyé avec succès!');
                        document.getElementById('custom_message').value = '';
                        loadMessageHistory();
                    } else {
                        alert('❌ Erreur: ' + (data.message || 'Impossible d\'envoyer le message'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Erreur lors de l\'envoi du message');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }

            // Fonction pour envoyer une demande de document
            function sendDocumentRequest() {
                const form = document.getElementById('documentRequestForm');
                const formData = new FormData(form);
                const btn = event.target;
                const originalText = btn.innerHTML;
                
                const documentType = document.getElementById('document_type').value;
                const reason = document.getElementById('request_reason').value.trim();
                
                if (!documentType || !reason) {
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }
                
                btn.disabled = true;
                btn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Envoi...';
                
                const requestData = {
                    document_type: documentType,
                    other_document: document.getElementById('other_document').value,
                    reason: reason,
                    deadline: document.getElementById('deadline').value,
                    type: 'document_request'
                };
                
                fetch('{{ route("citizens.send-document-request", $citizen) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Demande de document envoyée avec succès!');
                        form.reset();
                        document.getElementById('other_document_div').style.display = 'none';
                        loadMessageHistory();
                    } else {
                        alert('❌ Erreur: ' + (data.message || 'Impossible d\'envoyer la demande'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Erreur lors de l\'envoi de la demande');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }

            // Fonction pour envoyer un message rapide
            function sendQuickMessage(type) {
                const btn = event.target;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Envoi...';
                
                fetch('{{ route("citizens.send-quick-message", $citizen) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        type: type
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Message envoyé avec succès!');
                        loadMessageHistory();
                    } else {
                        alert('❌ Erreur: ' + (data.message || 'Impossible d\'envoyer le message'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Erreur lors de l\'envoi du message');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }

            // Fonction pour charger l'historique des messages
            function loadMessageHistory() {
                const historyDiv = document.getElementById('message-history');
                if (!historyDiv) return;
                
                fetch('{{ route("citizens.whatsapp-messages", $citizen) }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.messages.length > 0) {
                            let html = '<div class="list-group list-group-flush">';
                            data.messages.forEach(message => {
                                const statusIcon = message.status === 'sent' ? 'check-circle text-success' : 
                                                 message.status === 'failed' ? 'close-circle text-danger' : 
                                                 'clock-outline text-warning';
                                const statusText = message.status === 'sent' ? 'Envoyé' : 
                                                 message.status === 'failed' ? 'Échec' : 'En attente';
                                
                                html += `
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <p class="mb-1">${message.message.substring(0, 100)}${message.message.length > 100 ? '...' : ''}</p>
                                                <small class="text-muted">${message.created_at}</small>
                                            </div>
                                            <span class="badge bg-light text-dark">
                                                <i class="mdi mdi-${statusIcon} me-1"></i>${statusText}
                                            </span>
                                        </div>
                                    </div>
                                `;
                            });
                            html += '</div>';
                            historyDiv.innerHTML = html;
                        } else {
                            historyDiv.innerHTML = `
                                <div class="text-center py-3">
                                    <i class="mdi mdi-message-outline mdi-24px text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Aucun message envoyé</p>
                                </div>
                            `;
                        }
                    } else {
                        historyDiv.innerHTML = `
                            <div class="text-center py-3">
                                <i class="mdi mdi-alert-circle mdi-24px text-danger mb-2"></i>
                                <p class="text-danger mb-0">Erreur lors du chargement</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading message history:', error);
                    historyDiv.innerHTML = `
                        <div class="text-center py-3">
                            <i class="mdi mdi-alert-circle mdi-24px text-danger mb-2"></i>
                            <p class="text-danger mb-0">Erreur lors du chargement</p>
                        </div>
                    `;
                });
            }

            // Fonction pour changer le statut du citoyen
            function toggleCitizenStatus(citizenId, newStatus) {
                const statusBadge = document.getElementById('citizen-status-badge');
                const toggleBtn = event.target.closest('button');
                const originalBtnText = toggleBtn.innerHTML;
                
                // Confirmation
                const action = newStatus ? 'activer' : 'désactiver';
                const confirmMessage = `Êtes-vous sûr de vouloir ${action} ce citoyen ?`;
                
                if (!newStatus) {
                    confirmMessage += '\n\nAttention : Cela désactivera également toutes ses cartes consulaires actives.';
                }
                
                if (!confirm(confirmMessage)) {
                    return;
                }
                
                // Désactiver le bouton pendant la requête
                toggleBtn.disabled = true;
                toggleBtn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Traitement...';
                
                fetch(`/citizens/${citizenId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        is_active: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mettre à jour le badge de statut
                        statusBadge.className = `badge bg-label-${data.status_class}`;
                        statusBadge.textContent = data.status_text;
                        
                        // Mettre à jour le bouton
                        const newBtnClass = data.status ? 'btn-outline-warning' : 'btn-outline-success';
                        const newIcon = data.status ? 'pause' : 'play';
                        const newText = data.status ? 'Désactiver' : 'Activer';
                        
                        toggleBtn.className = `btn btn-sm ${newBtnClass} ms-2`;
                        toggleBtn.innerHTML = `<i class="mdi mdi-${newIcon} me-1"></i>${newText}`;
                        toggleBtn.setAttribute('onclick', `toggleCitizenStatus(${citizenId}, ${!data.status})`);
                        
                        // Afficher un message de succès
                        showToast('Succès', data.message, 'success');
                        
                        // Recharger la page après 2 secondes pour mettre à jour toutes les informations
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        showToast('Erreur', data.message || 'Erreur lors du changement de statut', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Erreur', 'Erreur lors du changement de statut', 'error');
                })
                .finally(() => {
                    toggleBtn.disabled = false;
                    if (toggleBtn.innerHTML.includes('Traitement')) {
                        toggleBtn.innerHTML = originalBtnText;
                    }
                });
            }
            
            // Fonction pour afficher les toasts
            function showToast(title, message, type = 'info') {
                // Créer le toast s'il n'existe pas
                let toastContainer = document.querySelector('.toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }
                
                const toastId = 'toast-' + Date.now();
                const iconClass = type === 'success' ? 'mdi-check-circle text-success' : 
                                type === 'error' ? 'mdi-alert-circle text-danger' : 
                                'mdi-information text-primary';
                
                const toastHtml = `
                    <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header">
                            <i class="mdi ${iconClass} me-2"></i>
                            <strong class="me-auto">${title}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            ${message}
                        </div>
                    </div>
                `;
                
                toastContainer.insertAdjacentHTML('beforeend', toastHtml);
                
                const toastElement = document.getElementById(toastId);
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
                
                // Supprimer le toast après qu'il soit caché
                toastElement.addEventListener('hidden.bs.toast', () => {
                    toastElement.remove();
                });
            }

            // Charger l'historique au chargement de la page
            @if($citizen->phone)
            document.addEventListener('DOMContentLoaded', function() {
                loadMessageHistory();
            });
            @endif
        </script>
    @endpush
@endsection
