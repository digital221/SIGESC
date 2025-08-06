@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration du Système')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/js/notification-templates.js') }}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Configuration du Système']
    ]" />
    
    @php
        // Chargement des devises et fuseaux horaires
        $currencies = include(resource_path('data/currencies.php'));
        $timezones = include(resource_path('data/timezones.php'));
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-primary rounded-circle">
                                    <i class="mdi mdi-cog-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">⚙️ Configuration du Système SIGESC</h4>
                                <p class="text-muted mb-0">Paramètres généraux et configuration du consulat/ambassade</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour au tableau de bord
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-alert-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('settings.consulate.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Section 1: Configuration du Consulat -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-office-building-outline me-2"></i>
                            Configuration du Consulat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            
                            <!-- Logo Upload -->
                            <div class="col-12">
                                <div class="card border border-primary">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-4">
                                            <div class="position-relative d-inline-block">
                                                <img id="logo-preview" src="@consulateLogo" alt="Logo du consulat"
                                                    class="rounded border border-3 border-white shadow"
                                                    style="width: 120px; height: 120px; object-fit: contain; background: white;">
                                                <div class="position-absolute bottom-0 end-0">
                                                    <span class="badge bg-primary rounded-pill p-2">
                                                        <i class="mdi mdi-image mdi-16px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <h5 class="mb-2 text-primary">Logo du consulat</h5>
                                        <p class="text-muted mb-3">Téléchargez le logo officiel de votre consulat<br>
                                            <small class="text-muted">(Formats acceptés: JPG, PNG, SVG - Taille max:
                                                2MB)</small>
                                        </p>

                                        <input type="file" id="logo" name="logo"
                                            class="form-control @error('logo') is-invalid @enderror" accept="image/*"
                                            style="display: none;">
                                        <button type="button" class="btn btn-primary btn-lg"
                                            onclick="document.getElementById('logo').click()">
                                            <i class="mdi mdi-image me-2"></i>Choisir un logo
                                        </button>
                                        @error('logo')
                                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Nom du consulat"
                                        value="{{ old('name', $settings['name']) }}"
                                        required>
                                    <label for="name">Nom du consulat *</label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="code" name="code"
                                        class="form-control @error('code') is-invalid @enderror"
                                        placeholder="Code consulaire"
                                        value="{{ old('code', $settings['code']) }}"
                                        required maxlength="10" style="text-transform: uppercase;">
                                    <label for="code">Code consulaire * <small>(ex: CGSNY, CGPAR)</small></label>
                                    <div class="form-text">
                                        <i class="mdi mdi-information-outline me-1"></i>
                                        Code utilisé pour générer les numéros consulaires (format: CODE/XXXXX/ANNÉE)
                                    </div>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror"
                                        required>
                                        <option value="">Sélectionner le type</option>
                                        <option value="consulat" {{ old('type', $settings['type']) == 'consulat' ? 'selected' : '' }}>Consulat</option>
                                        <option value="ambassade" {{ old('type', $settings['type']) == 'ambassade' ? 'selected' : '' }}>Ambassade</option>
                                        <option value="consulat_general" {{ old('type', $settings['type']) == 'consulat_general' ? 'selected' : '' }}>Consulat Général</option>
                                    </select>
                                    <label for="type">Type d'établissement *</label>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="city" name="city"
                                        class="form-control @error('city') is-invalid @enderror" placeholder="Ville"
                                        value="{{ old('city', $settings['city']) }}"
                                        required>
                                    <label for="city">Ville *</label>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <x-country-select
                                    name="country"
                                    label="Pays"
                                    :required="true"
                                    :value="old('country', $settings['country'])"
                                    placeholder="Sélectionner le pays du consulat"
                                />
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="address" name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Adresse complète" style="height: 100px;"
                                        required>{{ old('address', $settings['address']) }}</textarea>
                                    <label for="address">Adresse complète *</label>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="emergency_phone" name="emergency_phone" class="form-control" value="{{ old('emergency_phone', $settings['emergency_phone'] ?? '') }}" />
                                    <label for="emergency_phone">Numéro d'urgence consulat</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Informations de contact -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-phone me-2"></i>
                            Informations de contact
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="tel" id="phone" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="Téléphone principal"
                                        value="{{ old('phone', $settings['phone']) }}"
                                        required>
                                    <label for="phone">Téléphone principal *</label>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="tel" id="fax" name="fax"
                                        class="form-control @error('fax') is-invalid @enderror" placeholder="Fax"
                                        value="{{ old('fax', $settings['fax']) }}">
                                    <label for="fax">Fax</label>
                                    @error('fax')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Email principal"
                                        value="{{ old('email', $settings['email']) }}"
                                        required>
                                    <label for="email">Email principal *</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="url" id="website" name="website"
                                        class="form-control @error('website') is-invalid @enderror" placeholder="Site web"
                                        value="{{ old('website', $settings['website']) }}">
                                    <label for="website">Site web</label>
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Responsable -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-account-tie me-2"></i>
                            Responsable du consulat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="consul_name" name="consul_name" class="form-control"
                                        value="{{ $settings['consul_name'] ?? '' }}" required />
                                    <label for="consul_name">Nom du Consul</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="consul_title" name="consul_title" class="form-control"
                                        value="{{ $settings['consul_title'] ?? '' }}" required />
                                    <label for="consul_title">Titre du Consul</label>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Signature du Consul</h5>
                                    </div>
                                    <div class="card-body">
                                        @if(isset($settings['consul_signature_path']))
                                            <div class="mb-3">
                                                <label class="form-label">Signature actuelle</label>
                                                <div class="border rounded p-3 bg-light">
                                                    <img src="{{ Storage::url($settings['consul_signature_path']) }}"
                                                         alt="Signature du Consul"
                                                         class="img-fluid"
                                                         style="max-height: 150px;">
                                                </div>
                                            </div>
                                        @endif
                                        <div class="mb-3">
                                            <label for="consul_signature" class="form-label">Nouvelle signature</label>
                                            <input type="file" class="form-control" id="consul_signature" name="consul_signature"
                                                accept="image/jpeg,image/png,image/jpg">
                                            <div class="form-text">
                                                Formats acceptés : JPG, JPEG, PNG. Taille maximale : 2MB
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section: Paramètres Système -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="mdi mdi-cog-outline me-2"></i>
                            Paramètres Système
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Paramètres Système -->
                            <div class="col-12">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="app_name" name="app_name" class="form-control" 
                                                value="{{ old('app_name', config('app.name', 'SIGESC')) }}" />
                                            <label for="app_name">Nom de l'application</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" id="app_version" name="app_version" class="form-control" 
                                                value="1.0.0" readonly />
                                            <label for="app_version">Version</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="default_language" name="default_language" class="form-select">
                                                <option value="fr" {{ old('default_language', config('app.locale')) === 'fr' ? 'selected' : '' }}>Français</option>
                                                <option value="en" {{ old('default_language', config('app.locale')) === 'en' ? 'selected' : '' }}>English</option>
                                                <option value="ar" {{ old('default_language', config('app.locale')) === 'ar' ? 'selected' : '' }}>العربية</option>
                                                <option value="es" {{ old('default_language', config('app.locale')) === 'es' ? 'selected' : '' }}>Español</option>
                                                <option value="pt" {{ old('default_language', config('app.locale')) === 'pt' ? 'selected' : '' }}>Português</option>
                                            </select>
                                            <label for="default_language">Langue par défaut</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="default_timezone" name="default_timezone" class="form-select select2">
                                                @foreach($timezones as $region => $list)
                                                    <optgroup label="{{ $region }}">
                                                        @foreach($list as $timezone => $name)
                                                            <option value="{{ $timezone }}" {{ old('default_timezone', config('app.timezone')) === $timezone ? 'selected' : '' }}>{{ $name }} ({{ $timezone }})</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                            <label for="default_timezone">Fuseau horaire</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="date_format" name="date_format" class="form-select">
                                                <option value="DD/MM/YYYY" {{ old('date_format', 'DD/MM/YYYY') === 'DD/MM/YYYY' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                                <option value="MM/DD/YYYY" {{ old('date_format', 'DD/MM/YYYY') === 'MM/DD/YYYY' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                                <option value="YYYY-MM-DD" {{ old('date_format', 'DD/MM/YYYY') === 'YYYY-MM-DD' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                                <option value="DD-MM-YYYY" {{ old('date_format', 'DD/MM/YYYY') === 'DD-MM-YYYY' ? 'selected' : '' }}>DD-MM-YYYY</option>
                                                <option value="DD.MM.YYYY" {{ old('date_format', 'DD/MM/YYYY') === 'DD.MM.YYYY' ? 'selected' : '' }}>DD.MM.YYYY</option>
                                            </select>
                                            <label for="date_format">Format de date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <select id="currency" name="currency" class="form-select select2">
                                                @foreach($currencies as $code => $currency)
                                                    <option value="{{ $code }}" {{ old('currency', 'XOF') === $code ? 'selected' : '' }}>{{ $currency['name'] }} ({{ $currency['symbol'] }} - {{ $code }})</option>
                                                @endforeach
                                            </select>
                                            <label for="currency">Devise</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Section -->
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="mdi mdi-information-outline me-2"></i>Information
                            </h6>
                            <p class="mb-0">
                                Ces informations seront utilisées dans tous les documents officiels et communications du
                                système.
                                Assurez-vous qu'elles sont exactes et à jour.
                            </p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save me-1"></i>Enregistrer la configuration
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Initialisation des Select2 pour les listes complètes
                $('#default_timezone').select2({
                    placeholder: 'Sélectionnez un fuseau horaire',
                    dropdownParent: $('#default_timezone').parent(),
                    allowClear: true,
                    templateResult: formatTimezone,
                    templateSelection: formatTimezoneSelection
                });
                
                $('#currency').select2({
                    placeholder: 'Sélectionnez une devise',
                    dropdownParent: $('#currency').parent(),
                    allowClear: true,
                    templateResult: formatCurrency,
                    templateSelection: formatCurrencySelection
                });
                
                // Formatage des options de fuseau horaire
                function formatTimezone(timezone) {
                    if (!timezone.id) return timezone.text;
                    return $('<span><strong>' + timezone.text.split(' (')[0] + '</strong> <small>(' + timezone.id + ')</small></span>');
                }
                
                function formatTimezoneSelection(timezone) {
                    if (!timezone.id) return timezone.text;
                    return timezone.text.split(' (')[0];
                }
                
                // Formatage des options de devise
                function formatCurrency(currency) {
                    if (!currency.id) return currency.text;
                    var parts = currency.text.match(/(.+) \((.+) - (.+)\)/);
                    if (!parts) return currency.text;
                    
                    var name = parts[1];
                    var symbol = parts[2];
                    var code = parts[3];
                    
                    return $('<span><strong>' + name + '</strong> <small>' + symbol + ' (' + code + ')</small></span>');
                }
                
                function formatCurrencySelection(currency) {
                    if (!currency.id) return currency.text;
                    var parts = currency.text.match(/(.+) \((.+) - (.+)\)/);
                    if (!parts) return currency.text;
                    
                    var name = parts[1];
                    var symbol = parts[2];
                    var code = parts[3];
                    
                    return code + ' - ' + symbol;
                }
                
                // Logo preview with validation
                document.getElementById('logo').addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    const preview = document.getElementById('logo-preview');

                    if (file) {
                        // Validate file type
                        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/svg+xml'];
                        if (!validTypes.includes(file.type)) {
                            alert('Veuillez sélectionner un fichier image valide (JPG, PNG, SVG)');
                            this.value = '';
                            return;
                        }

                        // Validate file size (2MB max)
                        if (file.size > 2 * 1024 * 1024) {
                            alert('La taille du fichier ne doit pas dépasser 2MB');
                            this.value = '';
                            return;
                        }

                        // Show preview
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            preview.src = e.target.result;
                            preview.style.border = '3px solid #28a745';
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Auto-format code field to uppercase
                document.getElementById('code').addEventListener('input', function(e) {
                    this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '');
                });

                // Form submission
                document.querySelector('form').addEventListener('submit', function (e) {
                    // Show loading state
                    const submitBtn = document.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Enregistrement en cours...';
                    submitBtn.disabled = true;
                });
            });
        </script>
    @endpush
@endsection
